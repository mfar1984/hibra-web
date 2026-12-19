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
                <div class="cta"><a class="btn main" href="{{ config('services.docs.url') }}/getting-started/" target="_blank" rel="noopener">Get started</a><a class="btn line" href="#features">See features</a></div>
            </div>
        </div>
        <div class="legend"><span><i style="background:#8db4ff"></i>Allowed</span><span><i style="background:#ff6b6b"></i>Blocked</span></div>
    </section>

    {{-- What the admin sees: the console, drawn from the real Overview page. --}}
    <section class="sec console-sec" id="features">
        <div class="wrap split">
            <div class="say rv">
                <h2>See what your network is doing, as it happens</h2>
                <p>One page tells you whether everything is healthy: each internet line, every device, what is being blocked and why. When something is wrong, it says what and where.</p>
                <ul class="ticks">
                    <li>Health check across lines, services and storage</li>
                    <li>Traffic by device, user and application</li>
                    <li>Every block explained, with the rule that made it</li>
                </ul>
            </div>
            <div class="screen rv" aria-hidden="true">
                <div class="s-top"><i></i><i></i><i></i><span>Overview</span></div>
                <div class="s-body">
                    <aside><b></b><b class="on"></b><b></b><b></b><b></b><b></b><b></b></aside>
                    <div class="s-main">
                        <div class="s-health"><span class="ok">Healthy</span><em>All 14 checks passed</em><span class="live-tag"><i></i>Live</span></div>
                        <div class="s-tiles">
                            <div><small>WAN 1 · PPPoE</small><strong>Up</strong><svg viewBox="0 0 100 24"><path d="M0 18 L10 15 L20 16 L30 9 L40 12 L50 6 L60 10 L70 5 L80 8 L90 4 L100 7"/></svg></div>
                            <div><small>WAN 2 · 5G</small><strong>Standby</strong><svg viewBox="0 0 100 24"><path d="M0 20 L20 20 L40 19 L60 20 L80 19 L100 20"/></svg></div>
                            <div><small>Devices</small><strong>48</strong><svg viewBox="0 0 100 24"><path d="M0 14 L15 13 L30 15 L45 11 L60 12 L75 9 L100 10"/></svg></div>
                            <div class="red"><small>Blocked today</small><strong id="blocked">1,206</strong><svg viewBox="0 0 100 24"><path d="M0 16 L12 12 L25 17 L37 6 L50 14 L62 9 L75 15 L87 5 L100 11"/></svg></div>
                        </div>
                        <div class="s-rows" id="feed">
                            <div><span class="dot r"></span>Blocked<em>Intrusion attempt on port 22</em><small>from 185.x.x.x</small></div>
                            <div><span class="dot r"></span>Blocked<em>Known malware site</em><small>laptop-finance</small></div>
                            <div><span class="dot b"></span>Allowed<em>Microsoft Teams</em><small>meeting-room</small></div>
                            <div><span class="dot r"></span>Blocked<em>Adult content category</em><small>guest Wi-Fi</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- The order a connection is handled in: a real sequence, so it is numbered. --}}
    <section class="sec path-sec">
        <div class="wrap">
            <h2>The path every connection takes</h2>
            <p class="lead rv">Each connection is checked in the same order, and the answer is written down, so you can always see why something was let through or stopped.</p>
            <ol class="path" id="path"><span class="pkt" aria-hidden="true"></span>
                <li><b>Arrives</b><span>On any line: fibre, PPPoE, cable, 4G or 5G.</span></li>
                <li><b>Identified</b><span>Which device, which person, which application.</span></li>
                <li><b>Checked</b><span>Against your rules, intrusion signatures and antivirus.</span></li>
                <li><b>Filtered</b><span>Websites and DNS, by category and by list.</span></li>
                <li class="end"><b>Delivered or stopped</b><span>With the reason recorded, and searchable later.</span></li>
            </ol>
        </div>
    </section>

    {{-- Three ways in: the commands and the request are the product's own. --}}
    <section class="sec ways-sec">
        <div class="wrap split rev">
            <div class="say">
                <h2>Manage it the way you work</h2>
                <p>The same settings, three ways in. Use the web console day to day, the command line over SSH when you prefer a terminal, and the API to connect HibraOS to your own systems.</p>
                <div class="tabs" role="tablist">
                    <button role="tab" aria-selected="true" data-tab="cli">Command line</button>
                    <button role="tab" aria-selected="false" data-tab="api">API</button>
                    <button role="tab" aria-selected="false" data-tab="ai">AI assistant</button>
                </div>
            </div>
            <div class="term rv">
                <pre data-pane="cli"><span class="p">hibra&gt;</span> show gateways status
<span class="d">NAME    LINE    STATE    LATENCY   LOSS</span>
WAN1    pppoe   <span class="g">up</span>       4 ms      0 %
WAN2    5g      <span class="y">standby</span>  31 ms     0 %

<span class="p">hibra&gt;</span> show attacks
<span class="d">TIME   KIND        SOURCE         ACTION</span>
09:14  port scan   185.x.x.x      <span class="r">blocked</span>
09:02  brute force 45.x.x.x       <span class="r">blocked</span></pre>
                <pre data-pane="api" hidden><span class="p">$</span> curl -H "Authorization: Bearer $KEY" \
    https://firewall.example/api/v1/devices

<span class="d">[</span>
  <span class="d">{</span> "name": "laptop-finance",
    "address": "192.168.1.24",
    "group": "Finance" <span class="d">},</span>
  <span class="d">...</span>
<span class="d">]</span></pre>
                <pre data-pane="ai" hidden><span class="p">you&gt;</span> why can't the meeting room reach Zoom?

<span class="g">assistant&gt;</span> The meeting-room device is in the
"Guests" group, and rule 12 blocks video
calls for that group. Moving the device
to "Staff" would allow it.

<span class="d">I have prepared the change. Review it
and apply it when you are ready.</span></pre>
            </div>
        </div>
    </section>

    {{-- What stays the admin's, beside the four steps from the box: both are decisions already built in. --}}
    <section class="sec own-sec">
        <div class="wrap duo">
            <div class="rv">
                <h2>Your network stays yours</h2>
                <div class="own">
                    <div><i>@include('partials.icon', ['name' => 'shield'])</i><h3>Never cut off</h3><p>A licence problem never stops your traffic. At most, updates wait.</p></div>
                    <div><i>@include('partials.icon', ['name' => 'lock'])</i><h3>Nothing shared unless you say so</h3><p>Threat-map data stays off until an administrator turns it on.</p></div>
                    <div><i>@include('partials.icon', ['name' => 'key'])</i><h3>Your own AI key</h3><p>Your provider, your key. It suggests changes; you apply them.</p></div>
                    <div><i>@include('partials.icon', ['name' => 'history'])</i><h3>Every change on record</h3><p>Who changed what and when. A bad update rolls back at the next start.</p></div>
                </div>
            </div>
            <div class="rv">
                <h2>From the box to a protected network</h2>
                <ol class="steps">
                    <li><b>Write the installer</b><span>Put the HibraOS ISO on a USB drive.</span></li>
                    <li><b>Install</b><span>Start from the USB drive and choose the model.</span></li>
                    <li><b>Connect the internet</b><span>DHCP, PPPoE, 4G or 5G, found by the setup guide.</span></li>
                    <li><b>Activate</b><span>Online, or offline by QR code. 30-day trial.</span></li>
                </ol>
            </div>
        </div>
    </section>

    <section class="band">
        <div class="wrap band-in">
            <div>
                <h2>Try HibraOS on your own hardware</h2>
                <p>Download the installer, then follow the guide from the first start.</p>
            </div>
            <div class="cta"><a class="btn main" href="#">Download HibraOS</a><a class="btn line" href="{{ config('services.docs.url') }}/getting-started/" target="_blank" rel="noopener">Read the guide</a></div>
        </div>
    </section>
@endsection
