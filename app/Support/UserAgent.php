<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Reads the device, operating system and browser out of a User-Agent header.
 */
class UserAgent
{
    private const BOT_PATTERN = '/bot\b|bot[\/;)_-]|crawl|spider|slurp|curl|wget|python|httpclient|http-client|headless|lighthouse|facebookexternalhit|^whatsapp|preview|monitor|scan/i';

    /** Ordered so that browsers which also claim to be Chrome or Safari match first. */
    private const BROWSERS = [
        'Edge' => '/Edg(e|A|iOS)?\//',
        'Opera' => '/OPR\/|Opera/',
        'Samsung Internet' => '/SamsungBrowser\//',
        'Mi Browser' => '/MiuiBrowser\//',
        'UC Browser' => '/UCBrowser\//',
        'Instagram' => '/Instagram/',
        'Facebook' => '/FBAN|FBAV/',
        'Firefox' => '/Firefox\/|FxiOS\//',
        'Chrome' => '/Chrome\/|CriOS\//',
        'Safari' => '/Safari\//',
    ];

    public function __construct(private readonly string $value) {}

    public function isBot(): bool
    {
        return trim($this->value) === '' || preg_match(self::BOT_PATTERN, $this->value) === 1;
    }

    public function device(): string
    {
        return match (true) {
            preg_match('/iPad|Tablet/i', $this->value) === 1,
            str_contains($this->value, 'Android') && ! str_contains($this->value, 'Mobile') => 'Tablet',
            preg_match('/Mobi|iPhone|iPod|Android/i', $this->value) === 1 => 'Ponsel',
            default => 'Komputer',
        };
    }

    public function os(): string
    {
        return match (true) {
            preg_match('/(?:iPhone|CPU) OS (\d+)/', $this->value, $matches) === 1 => (str_contains($this->value, 'iPad') ? 'iPadOS ' : 'iOS ').$matches[1],
            // Chrome reports a frozen "Android 10; K", so that version carries no information.
            str_contains($this->value, 'Android 10; K') => 'Android',
            preg_match('/Android (\d+)/', $this->value, $matches) === 1 => 'Android '.$matches[1],
            str_contains($this->value, 'Android') => 'Android',
            // Windows 10 and 11 send the same version number.
            str_contains($this->value, 'Windows NT 10.0') => 'Windows 10/11',
            str_contains($this->value, 'Windows') => 'Windows',
            str_contains($this->value, 'Mac OS X') => 'macOS',
            str_contains($this->value, 'CrOS') => 'ChromeOS',
            str_contains($this->value, 'Linux') => 'Linux',
            default => 'Lainnya',
        };
    }

    public function browser(): string
    {
        return collect(self::BROWSERS)->search(fn (string $pattern): bool => Str::isMatch($pattern, $this->value)) ?: 'Lainnya';
    }
}
