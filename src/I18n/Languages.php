<?php
declare(strict_types=1);

namespace App\I18n;

/**
 * Supported site languages (URL prefix => ICU locale).
 */
final class Languages
{
    public const DEFAULT = 'en';

    /**
     * @var array<string, string>
     */
    public const LOCALES = [
        'en' => 'en_US',
        'pt' => 'pt_BR',
        'es' => 'es_ES',
    ];

    /**
     * @var array<string, string>
     */
    public const LABELS = [
        'en' => 'English',
        'pt' => 'Português',
        'es' => 'Español',
    ];

    /**
     * Regex used by routes to restrict the {lang} URL element.
     */
    public static function routePattern(): string
    {
        return implode('|', array_keys(self::LOCALES));
    }

    public static function isSupported(?string $lang): bool
    {
        return $lang !== null && isset(self::LOCALES[$lang]);
    }

    public static function toLocale(?string $lang): string
    {
        return self::LOCALES[self::normalize($lang)];
    }

    /**
     * Returns the given language when supported, otherwise the default.
     */
    public static function normalize(?string $lang): string
    {
        return self::isSupported($lang) ? (string)$lang : self::DEFAULT;
    }

    /**
     * Swaps the language prefix of a path: "/pt/login" + "es" => "/es/login".
     */
    public static function switchPath(string $path, string $lang): string
    {
        $lang = self::normalize($lang);
        $pattern = '#^/(' . self::routePattern() . ')(?=/|$)#';
        if (preg_match($pattern, $path)) {
            return (string)preg_replace($pattern, '/' . $lang, $path, 1);
        }

        return '/' . $lang;
    }
}
