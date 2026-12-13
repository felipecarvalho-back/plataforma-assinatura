<?php

namespace App\Services\Certificates;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Notifications\CertificateIssuedNotification;
use Illuminate\Support\Str;

class CertificateService
{
    public function issueIfCompleted(User $user, Course $course): ?Certificate
    {
        $existing = Certificate::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        if ($course->lessons()->count() === 0 || $course->completionPercentageFor($user) < 100) {
            return null;
        }

        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'code' => $this->generateUniqueCode(),
            'workload_hours' => max(1, $course->estimated_hours),
            'issued_at' => now(),
        ]);

        $certificate->setRelation('course', $course);
        $user->notify(new CertificateIssuedNotification($certificate));

        return $certificate;
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'DS-'.now()->format('Y').'-'.Str::upper(Str::random(8));
        } while (Certificate::query()->where('code', $code)->exists());

        return $code;
    }
}
