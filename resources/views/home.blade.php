@extends('layouts.app')

@section('content')
    {{-- Traffic from the internet reaches the flower; what is safe goes on to the network,
         what is not stops there. The only animation on the page that runs by itself. --}}
    <section class="hero">
        <canvas id="flow" aria-hidden="true"></canvas>
        <div class="wrap">
            <div class="copy">
                <h1><span>Every connection inspected.</span><span>Every threat stopped.</span></h1>
                <p>HibraOS is a next-generation firewall that protects, filters and connects your network, managed from one console.</p>
                <div class="cta"><a class="btn main" href="#">Get started</a><a class="btn line" href="#features">See features</a></div>
            </div>
        </div>
        <div class="legend"><span><i style="background:#8db4ff"></i>Allowed</span><span><i style="background:#ff6b6b"></i>Blocked</span></div>
    </section>

    <section class="feats" id="features">
        <div class="wrap">
            <h2>One system for the whole network</h2>
            <p class="lead">Firewall, threat prevention, filtering, VPN and internet lines, configured from a single web console, the command line or the API.</p>
            <div class="grid">
                @foreach ([
                    ['shield', 'Firewall and NAT', 'Rules by zone, device, user and application, with port forwards, 1:1 NAT and a rule tester.'],
                    ['radar', 'Threat prevention', 'Intrusion prevention, gateway antivirus, file blocking, threat feeds and DDoS protection.'],
                    ['filter', 'Web and DNS filtering', 'Category filtering, blocklists and encrypted DNS for every device on the network.'],
                    ['lock', 'VPN', 'WireGuard, OpenVPN and IPsec for remote staff and between sites.'],
                    ['network', 'Multi-WAN and high availability', 'Several lines with failover and load sharing, and a second unit that takes over.'],
                    ['chart', 'Visibility', 'Live traffic, reports, alerts and a full audit trail of every change.'],
                ] as [$icon, $title, $text])
                    <div class="card">@include('partials.icon', ['name' => $icon])<h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="about" id="contact">
        <div class="wrap">
            <h2>Contact</h2>
            <p class="lead">For quotations, demonstrations and support.</p>
            @php($m = config('site.manufacturer'))
            @php($d = config('site.developer'))
            <div class="cols">
                <div class="org">
                    <h4>Manufacturer</h4>
                    <p><strong>{{ $m['name'] }}</strong><br>({{ $m['registration'] }})@foreach ($m['address'] as $line)<br>{{ $line }}@endforeach</p>
                </div>
                <div class="org">
                    <h4>Get in touch</h4>
                    <p>Phone <a href="tel:{{ $m['phone_link'] }}">{{ $m['phone'] }}</a><br>WhatsApp <a href="{{ $m['whatsapp_link'] }}">{{ $m['whatsapp'] }}</a><br><a href="mailto:{{ $m['email'] }}">{{ $m['email'] }}</a></p>
                </div>
                <div class="org">
                    <h4>Developed by</h4>
                    <p><strong>{{ $d['name'] }}</strong>@foreach ($d['address'] as $line)<br>{{ $line }}@endforeach<br><a href="mailto:{{ $d['email'] }}">{{ $d['email'] }}</a></p>
                </div>
            </div>
        </div>
    </section>
@endsection
