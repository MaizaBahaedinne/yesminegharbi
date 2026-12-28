<?php

namespace App\Libraries;

/**
 * Limits sensitive attempts (passwords, codes, emails) with the framework throttler.
 */
class AttemptLimiter
{
    /** Consumes one attempt; returns false once the limit is reached. */
    public static function allow(string $action, string $identity, int $max = 5, int $seconds = 900): bool
    {
        return service('throttler')->check(self::key($action, $identity), $max, $seconds);
    }

    /** Resets the counter, e.g. after a successful login. */
    public static function clear(string $action, string $identity): void
    {
        service('throttler')->remove(self::key($action, $identity));
    }

    private static function key(string $action, string $identity): string
    {
        return hash('sha256', $action . '|' . strtolower(trim($identity)));
    }
}
