@extends('layouts.app')

@section('title', 'Threat Map: attacks stopped by HibraOS firewalls')
@section('description', 'Where attacks on HibraOS firewalls came from in the last seven days, what kind they were and which ports they went for.')

@section('content')
<section class="hero apply-band tm">
    <div class="wrap">
        <h1>Threat Map</h1>
        <p class="lead">Attacks from the internet that HibraOS firewalls stopped in the last seven days, and where they came from.</p>

        @if ($map === null)
            <p class="tm-quiet">The figures could not be read just now. Please look again in a few minutes.</p>
        @else
            <dl class="tm-figs">
                <div><dt>Attacks stopped, 7 days</dt><dd>{{ number_format($map['hits'] ?? 0) }}</dd></div>
                <div><dt>Last 24 hours</dt><dd>{{ number_format($map['hits_today'] ?? 0) }}</dd></div>
                <div><dt>Attacking addresses</dt><dd>{{ number_format($map['sources'] ?? 0) }}</dd></div>
                <div><dt>Countries</dt><dd>{{ count($map['countries'] ?? []) }}</dd></div>
            </dl>
        @endif

        {{-- The drawing: lines travel from each country to the countries where firewalls stopped them.
             threatmap.js draws it; without JavaScript the lists below say the same. --}}
        <div class="tm-map" id="threat-map" aria-hidden="true"></div>
        <script type="application/json" id="threat-map-data">@json($drawn)</script>

        @if ($map !== null && ($map['hits'] ?? 0) === 0)
            <p class="tm-quiet">No attacks were reported in the last seven days.</p>
        @elseif ($map !== null)
            <div class="tm-cols">
                <div>
                    <h2>Where they came from</h2>
                    <ul class="tm-bars">@foreach ($countries as $b)<li><span>{{ $b['label'] }}</span><i style="width: {{ $b['width'] }}%"></i><em>{{ number_format($b['hits']) }}</em></li>@endforeach</ul>
                    @if ($targets)
                        <h2 class="tm-next">Where they were stopped</h2>
                        <ul class="tm-bars">@foreach ($targets as $b)<li><span>{{ $b['label'] }}</span><i class="tm-to" style="width: {{ $b['width'] }}%"></i><em>{{ number_format($b['hits']) }}</em></li>@endforeach</ul>
                    @endif
                </div>
                <div>
                    <h2>Kind of attack</h2>
                    <ul class="tm-bars">@foreach ($kinds as $b)<li><span>{{ $b['label'] }}</span><i style="width: {{ $b['width'] }}%"></i><em>{{ number_format($b['hits']) }}</em></li>@endforeach</ul>
                    @if ($ports)
                        <h2 class="tm-next">Ports they went for</h2>
                        <ul class="tm-bars">@foreach ($ports as $b)<li><span>{{ $b['label'] }}</span><i style="width: {{ $b['width'] }}%"></i><em>{{ number_format($b['hits']) }}</em></li>@endforeach</ul>
                    @endif
                </div>
                <div>
                    <h2>Seen most recently</h2>
                    <ul class="tm-feed">@foreach ($recent as $r)<li><small>{{ $r['when'] }}</small><span>{{ $r['country'] }}<br><small>{{ $r['what'] }}</small></span><em>{{ number_format($r['hits']) }}×</em></li>@endforeach</ul>
                </div>
            </div>
        @endif

        <p class="tm-note">Reported by firewalls whose administrators chose to share. A firewall shares nothing until its administrator reads what is sent and agrees; of a firewall only its country is shown here, never its owner or address. Updated every ten minutes.</p>
    </div>
</section>
@push('scripts')<script src="{{ asset('js/threatmap.js') }}?v={{ filemtime(public_path('js/threatmap.js')) }}" defer></script>@endpush
@endsection
