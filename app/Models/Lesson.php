<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $course_module_id
 * @property string $title
 * @property string $slug
 * @property string|null $summary
 * @property string|null $content
 * @property string|null $video_url
 * @property string|null $attachment_path
 * @property string|null $attachment_name
 * @property int $duration_minutes
 * @property bool $is_free_preview
 * @property int $sort_order
 * @property CarbonImmutable|Carbon|null $created_at
 * @property CarbonImmutable|Carbon|null $updated_at
 */
#[Fillable([
    'course_module_id',
    'title',
    'slug',
    'summary',
    'content',
    'video_url',
    'attachment_path',
    'attachment_name',
    'duration_minutes',
    'is_free_preview',
    'sort_order',
])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'is_free_preview' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CourseModule, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    /**
     * @return HasMany<LessonProgress, $this>
     */
    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * @return HasMany<LessonComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(LessonComment::class);
    }

    public function renderedContentHtml(): string
    {
        if ($this->content === null || trim($this->content) === '') {
            return '';
        }

        return Str::markdown($this->content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * @return 'youtube'|'vimeo'|'html5'|'none'
     */
    public function videoPlayerType(): string
    {
        $url = trim((string) $this->video_url);

        if ($url === '') {
            return 'none';
        }

        if ($this->extractYoutubeId($url) !== null) {
            return 'youtube';
        }

        if ($this->extractVimeoId($url) !== null) {
            return 'vimeo';
        }

        return 'html5';
    }

    public function videoEmbedUrl(): ?string
    {
        $url = trim((string) $this->video_url);

        if ($url === '') {
            return null;
        }

        $youtubeId = $this->extractYoutubeId($url);

        if ($youtubeId !== null) {
            return 'https://www.youtube.com/embed/'.$youtubeId.'?rel=0';
        }

        $vimeoId = $this->extractVimeoId($url);

        if ($vimeoId !== null) {
            return 'https://player.vimeo.com/video/'.$vimeoId;
        }

        return $url;
    }

    private function extractYoutubeId(string $url): ?string
    {
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    private function extractVimeoId(string $url): ?string
    {
        if (preg_match('~(?:player\.)?vimeo\.com/(?:video/)?(\d+)~', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
