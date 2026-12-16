<?php

namespace OhDear\StatamicAddon\Tests\Fixtures;

class OhDearApi
{
    /** @param array<int, array<string, mixed>> $checks */
    public static function monitor(array $checks = []): array
    {
        return [
            'id' => 1234,
            'team_id' => 1,
            'type' => 'http',
            'url' => 'https://example.com',
            'uses_https' => true,
            'sort_url' => 'example.com',
            'label' => 'example.com',
            'checks' => $checks ?: self::checks(),
        ];
    }

    public static function checks(): array
    {
        return [
            self::check('uptime', 'succeeded'),
            self::check('broken_links', 'failed'),
            self::check('mixed_content', 'succeeded'),
            self::check('certificate_health', 'warning'),
        ];
    }

    public static function check(string $type, ?string $result, bool $enabled = true, ?string $endedAt = '2026-12-16 09:55:00'): array
    {
        return [
            'id' => crc32($type),
            'type' => $type,
            'label' => $type,
            'enabled' => $enabled,
            'latest_run_ended_at' => $endedAt,
            'latest_run_result' => $result,
            'summary' => null,
        ];
    }

    public static function uptime(): array
    {
        return [
            ['datetime' => '2026-12-15 00:00:00', 'uptime_percentage' => 99.87],
            ['datetime' => '2026-12-16 00:00:00', 'uptime_percentage' => 100],
        ];
    }

    public static function downtime(): array
    {
        return [
            'data' => [
                ['id' => 1, 'started_at' => '2026-11-02 14:00:00', 'ended_at' => '2026-11-02 14:07:00'],
            ],
        ];
    }

    public static function brokenLinks(): array
    {
        return [
            'data' => [
                [
                    'status_code' => 404,
                    'crawled_url' => 'https://example.com/missing-page',
                    'relative_crawled_url' => '/missing-page',
                    'found_on_url' => 'https://example.com/blog',
                    'relative_found_on_url' => '/blog',
                    'link_text' => 'Read more',
                    'internal' => true,
                ],
            ],
            'meta' => ['current_page' => 1, 'last_page' => 1],
        ];
    }

    public static function mixedContent(): array
    {
        return [
            'data' => [
                [
                    'element_name' => 'img',
                    'mixed_content_url' => 'http://example.com/insecure-logo.png',
                    'found_on_url' => 'https://example.com/about',
                ],
            ],
        ];
    }

    public static function certificateHealth(): array
    {
        return [
            'certificate_details' => [
                'issuer' => 'Example Certificate Authority',
                'valid_from' => '2026-10-01 00:00:00',
                'valid_until' => '2026-12-30 00:00:00',
            ],
            'certificate_checks' => [
                ['type' => 'notFound', 'label' => 'Certificate is present', 'passed' => true],
                ['type' => 'expiresSoon', 'label' => 'Will not expire soon', 'passed' => false],
            ],
            'certificate_chain_issuers' => ['Example Root CA'],
        ];
    }
}
