<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Create an audit log record.
     *
     * @param  string  $action  e.g. "page.created", "user.updated"
     * @param  Model|null  $subject  The entity that was changed
     * @param  array<string,mixed>  $meta  Extra structured info
     */
    public function log(string $action, ?Model $subject = null, ?string $message = null, array $meta = []): AuditLog
    {
        /** @var Authenticatable|null $user */
        $user = Auth::user();

        return AuditLog::create([
            'actor_user_id' => $user?->getAuthIdentifier(),
            'actor_email' => $user?->email ?? null,
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'subject_name' => $this->guessSubjectName($subject),
            'message' => $message,
            'meta' => $meta === [] ? null : $meta,
        ]);
    }

    private function guessSubjectName(?Model $subject): ?string
    {
        if (! $subject) {
            return null;
        }

        foreach (['title', 'name', 'email', 'slug'] as $attr) {
            if ($subject->getAttribute($attr)) {
                return (string) $subject->getAttribute($attr);
            }
        }

        return null;
    }
}

