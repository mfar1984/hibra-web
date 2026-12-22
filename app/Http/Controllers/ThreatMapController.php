<?php

namespace App\Http\Controllers;

use App\Support\Portal;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

// The Threat Map: attacks from the internet that firewalls reported in the last seven days,
// after their administrators agreed to share them. The figures come from the portal; this
// site keeps nothing of its own, and of a firewall only the country it is in appears.
class ThreatMapController extends Controller
{
    public const KINDS = ['scan' => 'Port scan', 'bruteforce' => 'Password guessing', 'attack' => 'Attack', 'malware' => 'Malware', 'other' => 'Known bad address'];

    public const PORTS = [21 => 'FTP', 22 => 'SSH', 23 => 'Telnet', 25 => 'Mail', 53 => 'DNS', 80 => 'HTTP', 443 => 'HTTPS', 445 => 'File sharing', 1433 => 'SQL Server', 3306 => 'MySQL', 3389 => 'Remote desktop', 5900 => 'VNC'];

    public function show()
    {
        $map = Portal::threatMap();
        $names = self::names();
        $name = fn (?string $code) => $names[strtoupper((string) $code)] ?? 'Unknown';
        $bars = function (array $rows, callable $label, int $n) {
            $rows = array_slice($rows, 0, $n);
            $max = max(1, ...array_map(fn ($r) => (int) ($r['hits'] ?? 0), $rows ?: [['hits' => 1]]));

            return array_map(fn ($r) => ['label' => $label((string) ($r['key'] ?? '')), 'hits' => (int) ($r['hits'] ?? 0), 'width' => max(2, round(($r['hits'] ?? 0) / $max * 100))], $rows);
        };

        return view('threat-map', [
            'map' => $map,
            'countries' => $bars($map['countries'] ?? [], $name, 7),
            'kinds' => $bars($map['kinds'] ?? [], fn ($k) => self::KINDS[$k] ?? ucfirst($k), 5),
            'ports' => $bars($map['ports'] ?? [], fn ($p) => isset(self::PORTS[(int) $p]) ? $p.'  '.self::PORTS[(int) $p] : $p, 6),
            'recent' => array_map(fn ($r) => [
                'when' => rescue(fn () => Carbon::parse($r['at'] ?? null)->diffForHumans(null, true, true), '', false),
                'country' => $name($r['country'] ?? null),
                'what' => (self::KINDS[$r['kind'] ?? ''] ?? 'Attack').(empty($r['port']) ? '' : ', port '.(int) $r['port']),
                'hits' => (int) ($r['hits'] ?? 0),
            ], array_slice($map['recent'] ?? [], 0, 5)),
            'targets' => $bars($map['targets'] ?? [], $name, 5),
            // For the drawing: from which country to which, and how much. Nothing else.
            'drawn' => array_map(fn ($r) => ['f' => (string) ($r['from'] ?? ''), 't' => (string) ($r['to'] ?? ''), 'n' => (int) ($r['hits'] ?? 0)],
                array_slice($map['flows'] ?? array_map(fn ($c) => ['from' => $c['key'] ?? '', 'to' => '??', 'hits' => $c['hits'] ?? 0], $map['countries'] ?? []), 0, 40)),
        ]);
    }

    // Country code to name, from the map file the Partner Locator draws with.
    private static function names(): array
    {
        return Cache::rememberForever('maps.country-names', function () {
            $world = json_decode((string) @file_get_contents(public_path('maps/world.json')), true);

            return collect($world['countries'] ?? [])->mapWithKeys(fn ($c) => [$c['code'] => $c['label']])->all();
        });
    }
}
