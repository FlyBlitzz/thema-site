<?php
/**
 * @package         Articles Anywhere
 * @version         18.0.2
 * 
 * @author          Peter van Westen <info@regularlabs.com>
 * @link            https://regularlabs.com
 * @copyright       Copyright © 2026 Regular Labs All Rights Reserved
 * @license         GNU General Public License version 2 or later
 */

namespace RegularLabs\Plugin\System\ArticlesAnywhere\Debug;

defined('_JEXEC') or die;

use Joomla\Database\QueryInterface;

class Trace
{
    private static array $entries = [];

    public static function add(string $stage, array $payload = []): void
    {
        if ( ! self::isEnabled())
        {
            return;
        }

        $duration = $payload['duration_ms'] ?? null;
        unset($payload['duration_ms']);

        self::$entries[] = [
            'stage'       => $stage,
            'payload'     => self::normalize($payload),
            'time'        => microtime(true),
            'duration_ms' => is_null($duration) ? null : round((float) $duration, 3),
        ];
    }

    public static function all(): array
    {
        return self::$entries;
    }

    public static function isEnabled(): bool
    {
        if (defined('AA_DEV_TRACE'))
        {
            return (bool) AA_DEV_TRACE;
        }

        $value = getenv('AA_DEV_TRACE');

        if ($value === false)
        {
            return false;
        }

        return ! in_array(strtolower((string) $value), ['', '0', 'false', 'off', 'no'], true);
    }

    public static function measure(string $stage, callable $callback, array $payload = []): mixed
    {
        $started = microtime(true);
        $result  = $callback();

        self::add($stage, [
            ...$payload,
            'duration_ms' => (microtime(true) - $started) * 1000,
        ]);

        return $result;
    }

    public static function reset(): void
    {
        self::$entries = [];
    }

    private static function normalize(mixed $value): mixed
    {
        if ($value instanceof QueryInterface)
        {
            return trim((string) $value);
        }

        if (is_scalar($value) || is_null($value))
        {
            return $value;
        }

        if (is_array($value))
        {
            foreach ($value as $key => $sub_value)
            {
                $value[$key] = self::normalize($sub_value);
            }

            return $value;
        }

        if (is_object($value))
        {
            if (method_exists($value, '__toString'))
            {
                return (string) $value;
            }

            return self::normalize(get_object_vars($value));
        }

        return $value;
    }
}
