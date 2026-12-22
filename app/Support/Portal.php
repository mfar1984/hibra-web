<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// What hibra.org asks the portal (portal.hibra.org) for: the partner levels as the admin
// set them, and the partners listed in the Partner Locator. Answers are kept for ten
// minutes; a missing answer is never kept, so the next visit asks again.
class Portal
{
    public const LEVELS = ['registered' => 'Registered', 'silver' => 'Silver', 'gold' => 'Gold', 'platinum' => 'Platinum'];

    // The levels in use, keyed by level, or null when the portal did not answer.
    public static function levels(): ?array
    {
        $levels = self::ask('portal.partner-levels', '/api/v1/partner-levels', 'levels');

        return $levels === null ? null : collect($levels)->keyBy('level')->all();
    }

    // The partners shown in the Partner Locator, or null when the portal did not answer.
    public static function partners(): ?array
    {
        return self::ask('portal.partners', '/api/v1/partners', 'partners');
    }

    // What the Threat Map shows, or null when the portal did not answer.
    public static function threatMap(): ?array
    {
        return self::ask('portal.threat-map', '/api/v1/threat-map', 'map');
    }

    // The four levels with one line each: what the level gives as the admin wrote it,
    // otherwise what it needs, otherwise plain wording.
    public static function ladder(): array
    {
        $levels = self::levels() ?? [];
        $out = [];
        foreach (self::LEVELS as $key => $name) {
            $l = $levels[$key] ?? null;
            if ($l && ! empty($l['benefits'])) {
                $text = implode(', ', $l['benefits']).'.';
            } elseif ($l && $key !== 'registered' && ($needs = self::needs($l))) {
                $text = 'Needs '.collect($needs)->join(', ', ' and ').'.';
            } elseif ($key === 'registered') {
                $text = 'Partner login, licence keys and the Marketing Kit.';
            } else {
                $text = 'Reached with more licences sold, trained staff and your own support.';
            }
            $out[] = ['level' => $key, 'name' => $l['name'] ?? $name, 'text' => $text];
        }

        return $out;
    }

    // What a level asks for, in words: an empty list when it asks for nothing.
    public static function needs(array $level): array
    {
        $n = $level['needs'] ?? [];

        return array_values(array_filter([
            ($n['licences_in_12_months'] ?? 0) > 0 ? $n['licences_in_12_months'].' licences sold in a year' : null,
            ($n['trained_staff'] ?? 0) > 0 ? $n['trained_staff'].' staff who passed Training' : null,
            ! empty($n['own_support']) ? 'your own first-line support for your customers' : null,
        ]));
    }

    private static function ask(string $cacheKey, string $path, string $field): ?array
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }
        $answer = rescue(function () use ($path, $field) {
            $r = Http::withToken((string) config('services.portal.key'))->acceptJson()->timeout(3)
                ->get(rtrim((string) config('services.portal.url'), '/').$path);
            $list = $r->successful() ? $r->json($field) : null;

            return is_array($list) ? $list : null;
        }, null, false);
        if ($answer !== null) {
            Cache::put($cacheKey, $answer, 600);
        }

        return $answer;
    }
}
