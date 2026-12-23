<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdminAuditLogger
{
    private const SENSITIVE_CONTEXT_KEY = '/password|secret|token|credential|recovery|authorization|cookie|csrf|code/i';

    public function record(
        ?User $actor,
        string $event,
        ?Model $subject = null,
        array $context = [],
    ): AdminAuditLog {
        $request = request();

        return AdminAuditLog::create([
            'actor_id' => $actor?->getKey(),
            'event' => $event,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'context' => $this->sanitizeContext($context),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            'created_at' => now(),
        ]);
    }

    private function sanitizeContext(array $context): array
    {
        $safe = [];

        foreach ($context as $key => $value) {
            if (preg_match(self::SENSITIVE_CONTEXT_KEY, (string) $key)) {
                continue;
            }

            $safe[$key] = is_array($value)
                ? $this->sanitizeContext($value)
                : (is_scalar($value) || $value === null ? $value : null);
        }

        return $safe;
    }
}
