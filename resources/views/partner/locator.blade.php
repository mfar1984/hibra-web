@extends('layouts.app')

@section('title', 'HibraOS Partner Locator: find a partner near you')
@section('description', 'Find a HibraOS partner near you to sell, install and look after your firewall, in your country or anywhere in the world.')

@section('content')
@php
    $sales = config('site.emails.sales');
    $label = fn ($c) => $places['countries'][$c]['label'] ?? $c;
    $initials = fn ($n) => collect(preg_split('/\s+/', trim(preg_replace('/\b(sdn|bhd|berhad|ltd|llc|inc|gmbh|plc|pte|pty|co)\b\.?/i', '', $n))))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
    $typeNames = config('partners.types');
    $byCountry = $partners->countBy('country');
    $inRegion = collect($places['countries'])->filter(fn ($c) => $region === '' || $c['region'] === $region);
    $here = $visitor && $visitor === $country;
@endphp

{{-- The band: a faint world with every partner's town pinging, and links drawn to the
     visitor's country. Decoration only; locator.js draws it. --}}
<section class="hero apply-band pl-band">
    <div class="pl-bandmap" aria-hidden="true"></div>
    <div class="wrap">
        <p class="crumbs">Partner / Partner Locator</p>
        <h1>Find a HibraOS partner</h1>
        <p class="lead">Partners sell, install and look after HibraOS firewalls. Find one that covers your area.</p>
    </div>
</section>

<section class="apply-body">
  <div class="wrap">
    <div class="pl-box" id="locator">
        @if (! $answered)
            <div class="pl-empty">
                <h2>The partner list cannot be shown just now</h2>
                <p>Please try again in a moment, or write to <a href="mailto:{{ $sales }}">{{ $sales }}</a> and we will put you in touch with a partner near you.</p>
            </div>
        @else
        <form class="pl-sec pl-head" method="get" action="{{ route('partner.locator') }}">
            <div class="pl-title">
                <h2>Partners in <span data-where>{{ $where }}</span></h2>
                <p data-summary>@if ($count === 0)No partner here yet @elseif ($country !== ''){{ $count }} {{ $count === 1 ? 'partner' : 'partners' }} in {{ $where }}@else{{ $count }} {{ $count === 1 ? 'partner' : 'partners' }} in {{ $countriesShown }} {{ $countriesShown === 1 ? 'country' : 'countries' }}{{ $region !== '' ? ' in '.$region : '' }}@endif</p>
            </div>
            <div class="pl-selects">
                <label>Region
                    <select name="region" data-f="region">
                        <option value="">All regions</option>
                        @foreach ($places['regions'] as $r)<option @selected($region === $r)>{{ $r }}</option>@endforeach
                    </select>
                </label>
                <label>Country
                    <select name="country" data-f="country">
                        <option value="">{{ $region !== '' ? 'All countries in '.$region : 'All countries' }}</option>
                        @foreach ($inRegion as $name => $c)
                            <option value="{{ $name }}" @selected($country === $name)>{{ $c['label'] }}@if ($byCountry[$name] ?? 0) ({{ $byCountry[$name] }})@endif</option>
                        @endforeach
                    </select>
                </label>
            </div>
            @if ($state !== '')<input type="hidden" name="state" value="{{ $state }}" data-f="state">@endif
            <details class="pl-more" @if ($moreOpen) open @endif>
                <summary><span class="show">Show more filters +</span><span class="hide">Hide more filters −</span></summary>
                <div class="pl-ticks">
                    <fieldset><legend>Type</legend>
                        @foreach ($typeNames as $k => $t)<label><input type="checkbox" name="type[]" value="{{ $k }}" data-f="type" @checked(in_array($k, $typesOn, true))> {{ $t }}</label>@endforeach
                    </fieldset>
                    <fieldset><legend>Level</legend>
                        @foreach (\App\Support\Portal::LEVELS as $k => $n)<label><input type="checkbox" name="level[]" value="{{ $k }}" data-f="level" @checked(in_array($k, $levels, true))> {{ $levelNames[$k] ?? $n }}</label>@endforeach
                    </fieldset>
                </div>
            </details>
            <div class="pl-tags">
                <span class="pl-here" data-here @unless ($here) hidden @endunless>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>
                    <span>{{ $visitor ? $label($visitor) : '' }}, based on where you are</span>
                </span>
                <span class="pl-area" data-area @if ($state === '') hidden @endif>Showing <b data-area-name>{{ $state }}</b> · <a href="{{ route('partner.locator', ['country' => $country]) }}" data-clear-area>show all of <span data-area-country>{{ $country !== '' ? $label($country) : '' }}</span></a></span>
                <noscript><button class="btn blue">Show partners</button></noscript>
            </div>
        </form>

        <div class="pl-mapsec">
            <div class="pl-map" data-map><p class="pl-mapwait">Loading the map…</p></div>
            <div class="pl-key">
                <span><i class="k0"></i>No partner yet</span><span><i class="k1"></i>1</span><span><i class="k2"></i>2</span><span><i class="k3"></i>3 or more</span>
                <span data-key-here @unless ($visitor) hidden @endunless><i class="kh"></i>Where you are</span><span data-key-pin hidden><i class="kp"></i>Town with partners</span>
            </div>
            <p class="pl-credit">Map data: Natural Earth<span data-credit-osm hidden>; state borders © OpenStreetMap contributors (geoBoundaries)</span></p>
        </div>

        <div class="pl-sec pl-listsec">
            <h3 data-list-head @unless ($count) hidden @endunless>{{ $count === 1 ? 'One partner' : $count.' partners' }}, highest level first</h3>
            <ul class="pl-list">
                @foreach ($partners as $p)
                    <li class="pl-card" data-i="{{ $p['i'] }}" @unless (in_array($p['i'], $shown, true)) hidden @endunless>
                        <div class="pl-top">
                            <span class="pl-logo">@if (! empty($p['logo']) && preg_match('#^https?://#i', $p['logo']))<img src="{{ $p['logo'] }}" alt="{{ $p['name'] }}" loading="lazy">@else<b>{{ $initials($p['name']) }}</b>@endif</span>
                            <div class="pl-name">
                                <h4>{{ $p['name'] }}</h4>
                                <p class="pl-where"><i>@include('partner.icon', ['name' => 'map'])</i>{{ collect([$p['city'] ?? null, $p['state'] ?? null, isset($p['country']) ? $label($p['country']) : null])->filter()->join(', ') ?: 'Place not given' }}</p>
                            </div>
                            <span class="pl-lv lv-{{ $p['level'] }}">{{ $levelNames[$p['level']] ?? ($p['level_name'] ?? ucfirst($p['level'])) }}</span>
                        </div>
                        @if (! empty($p['activities']))
                            <p class="pl-does">{{ collect($p['activities'])->map(fn ($a) => $typeNames[$a] ?? null)->filter()->join(' · ') }}</p>
                        @endif
                        <div class="pl-links">
                            @if (! empty($p['phone']))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $p['phone']) }}"><i>@include('partner.icon', ['name' => 'phone'])</i>{{ $p['phone'] }}</a>@endif
                            @if (! empty($p['email']))<a href="mailto:{{ $p['email'] }}"><i>@include('partner.icon', ['name' => 'mail'])</i>{{ $p['email'] }}</a>@endif
                            @if (! empty($p['website']) && preg_match('#^https?://#i', $p['website']))<a href="{{ $p['website'] }}" rel="noopener nofollow" target="_blank"><i>@include('partner.icon', ['name' => 'globe'])</i>{{ preg_replace('#^https?://(www\.)?#i', '', rtrim($p['website'], '/')) }}</a>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="pl-none" data-none @if ($count) hidden @endif>
                <h4>No partner in <span data-none-where>{{ $where }}</span> yet</h4>
                <p>Write to <a href="mailto:{{ $sales }}">{{ $sales }}</a> and we will put you in touch with a partner who covers your area. Does your company sell and install networks? <a href="{{ route('partner.apply') }}">Become a partner</a>.</p>
            </div>
        </div>
        @endif
    </div>
  </div>
</section>

@if ($answered)
    <script type="application/json" id="locator-data">{!! json_encode([
        'maps' => asset('maps'), 'version' => is_file(public_path('maps/world.json')) ? filemtime(public_path('maps/world.json')) : 0,
        'visitor' => $visitor, 'region' => $region, 'country' => $country, 'state' => $state,
        'partners' => $partners->map(fn ($p) => [
            'i' => $p['i'], 'country' => $p['country'] ?? null, 'state' => $p['state'] ?? null, 'city' => $p['city'] ?? null,
            'lat' => is_numeric($p['lat'] ?? null) ? (float) $p['lat'] : null, 'lon' => is_numeric($p['lon'] ?? null) ? (float) $p['lon'] : null,
            'level' => $p['level'] ?? 'registered', 'activities' => array_values($p['activities'] ?? []),
        ])->values(),
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    @push('scripts')<script src="{{ asset('js/locator.js') }}?v={{ filemtime(public_path('js/locator.js')) }}" defer></script>@endpush
@endif
@endsection
