<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LessonAttachmentController extends Controller
{
    public function __invoke(Request $request, Course $course, Lesson $lesson): StreamedResponse
    {
        if (! $course->is_published && $request->user()?->isAdmin() !== true) {
            abort(404);
        }

        $lesson->loadMissing('module');

        if ($lesson->module?->course_id !== $course->id) {
            abort(404);
        }

        Gate::authorize('view', $lesson);

        if ($lesson->attachment_path === null || ! Storage::disk('local')->exists($lesson->attachment_path)) {
            abort(404);
        }

        return Storage::disk('local')->download(
            $lesson->attachment_path,
            $lesson->attachment_name ?? basename($lesson->attachment_path),
        );
    }
}
