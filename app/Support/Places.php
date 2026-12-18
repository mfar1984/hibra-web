<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

// Countries and regions for the Partner Locator, read from public/maps/world.json (built by
// tools/build-maps.py). Countries carry the names of config/countries.php.
class Places
{
    // ['regions' => [...], 'countries' => [name => ['code', 'label', 'region']], 'states' => [code => [names]]]
    public static function all(): array
    {
        $file = public_path('maps/world.json');

        return Cache::rememberForever('places.'.(is_file($file) ? filemtime($file) : 0), function () use ($file) {
            $m = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
            if (! is_array($m)) {
                return ['regions' => [], 'countries' => [], 'states' => []];
            }
            $countries = [];
            foreach ($m['countries'] as $name => $c) {
                $countries[$name] = ['code' => $c['code'], 'label' => $c['label'], 'region' => $c['region']];
            }
            uasort($countries, fn ($a, $b) => strcasecmp($a['label'], $b['label']));

            return ['regions' => $m['regions'], 'countries' => $countries, 'states' => $m['states'] ?? []];
        });
    }

    // The country of a two-letter code, as Cloudflare sends it in CF-IPCountry.
    public static function byCode(?string $code): ?string
    {
        $code = strtoupper(trim((string) $code));
        if (! preg_match('/^[A-Z]{2}$/', $code)) {
            return null;
        }
        foreach (self::all()['countries'] as $name => $c) {
            if ($c['code'] === $code) {
                return $name;
            }
        }

        return null;
    }

    public static function region(?string $country): ?string
    {
        return self::all()['countries'][$country]['region'] ?? null;
    }
}
