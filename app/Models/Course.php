<?php

namespace App\Models;

use App\Enums\CourseLevel;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property string $description
 * @property string $instructor_name
 * @property CourseLevel $level
 * @property string|null $thumbnail_url
 * @property int $estimated_hours
 * @property bool $is_published
 * @property bool $is_featured
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'category_id',
    'title',
    'slug',
    'summary',
    'description',
    'instructor_name',
    'level',
    'thumbnail_url',
    'estimated_hours',
    'is_published',
    'is_featured',
    'published_at',
])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => CourseLevel::class,
            'estimated_hours' => 'integer',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<CourseModule, $this>
     */
    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasManyThrough<Lesson, CourseModule, $this>
     */
    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, CourseModule::class);
    }

    /**
     * @return HasMany<Certificate, $this>
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function firstLesson(): ?Lesson
    {
        return $this->lessons()
            ->orderBy('course_modules.sort_order')
            ->orderBy('course_modules.id')
            ->orderBy('lessons.sort_order')
            ->orderBy('lessons.id')
            ->first();
    }

    public function completionPercentageFor(User $user): int
    {
        $totalLessons = $this->lessons()->count();

        if ($totalLessons === 0) {
            return 0;
        }

        $completedCount = LessonProgress::query()
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->whereIn('lesson_id', $this->lessons()->select('lessons.id'))
            ->count();

        return (int) min(100, round(($completedCount / $totalLessons) * 100));
    }

    public function coverImageUrl(): string
    {
        if ($this->thumbnail_url !== null && $this->thumbnail_url !== '') {
            if (str_starts_with($this->thumbnail_url, 'http://') || str_starts_with($this->thumbnail_url, 'https://') || str_starts_with($this->thumbnail_url, '/')) {
                return $this->thumbnail_url;
            }

            return asset('storage/'.$this->thumbnail_url);
        }

        $categorySlug = $this->relationLoaded('category') ? $this->category->slug : '';

        return match (true) {
            str_contains($categorySlug, 'front') => asset('images/course_livewire.jpg'),
            str_contains($categorySlug, 'devops') => asset('images/course_devops.jpg'),
            str_contains($categorySlug, 'dados') => asset('images/course_postgres.jpg'),
            default => asset('images/course_laravel.jpg'),
        };
    }
}
