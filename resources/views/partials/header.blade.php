{{-- The header: clear over the hero, white once the page scrolls. Each menu opens a panel
     of its pages; on a phone the menu is a list that opens section by section. --}}
<header class="top" id="top">
    <div class="bar">
        <a class="wm" href="{{ url('/') }}" aria-label="HibraOS home">
            <svg width="32" height="31" viewBox="5 11.5 190 184" aria-hidden="true"><use href="#mark"/></svg><span>Hibra<b>OS</b></span>
        </a>
        <nav class="menu" id="menu" aria-label="Main">
            {{-- The documentation is a site of its own, so it opens beside this one. --}}
            @php($newTab = fn (string $href) => str_starts_with($href, config('services.docs.url')))
            @foreach (config('menu') as $item)
                <div>
                    <button type="button" aria-expanded="false">{{ $item['title'] }}</button>
                    <div class="panel">
                        <div class="in">
                            <div class="intro">
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['intro'] }}</p>
                                @isset($item['card'])
                                    <a class="cardlink" href="{{ $item['card']['href'] ?? '#' }}" @if ($newTab($item['card']['href'] ?? '')) target="_blank" rel="noopener" @endif><b>{{ $item['card']['title'] }}</b><span>{{ $item['card']['note'] }}</span></a>
                                @endisset
                                @isset($item['all'])
                                    <a class="all" href="{{ $item['all']['href'] }}" target="_blank" rel="noopener">{{ $item['all']['title'] }}</a>
                                @endisset
                            </div>
                            <div class="cols">
                                @foreach ($item['groups'] as $group)
                                    <div>
                                        <h4>{{ $group['heading'] }}</h4>
                                        <ul>
                                            @foreach ($group['links'] as $link)
                                                <li><a href="{{ isset($link['href']) ? url($link['href']) : '#' }}" @if ($newTab($link['href'] ?? '')) target="_blank" rel="noopener" @endif><i>@include('partials.icon', ['name' => $link['icon']])</i><span>{{ $link['title'] }}<small>{{ $link['note'] }}</small></span></a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="mob">
                <a class="live" href="{{ route('threat-map') }}"><i></i>Threat Map</a>
            </div>
        </nav>
        <div class="acts">
            <a class="live" href="{{ route('threat-map') }}" title="Attacks stopped by HibraOS firewalls, as they happen"><i></i>Threat Map</a>
            <button class="burger" id="burger" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
