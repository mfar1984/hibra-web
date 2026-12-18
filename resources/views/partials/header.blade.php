{{-- The header: clear over the hero, white once the page scrolls. Each menu opens a panel
     of its pages; on a phone the menu is a list that opens section by section. --}}
<header class="top" id="top">
    <div class="bar">
        <a class="wm" href="{{ url('/') }}" aria-label="HibraOS home">
            <svg width="32" height="31" viewBox="5 11.5 190 184" aria-hidden="true"><use href="#mark"/></svg><span>Hibra<b>OS</b></span>
        </a>
        <nav class="menu" id="menu" aria-label="Main">
            @foreach (config('menu') as $item)
                <div>
                    <button type="button" aria-expanded="false">{{ $item['title'] }}</button>
                    <div class="panel">
                        <div class="in">
                            <div class="intro">
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['intro'] }}</p>
                                @isset($item['card'])
                                    <a class="cardlink" href="#"><b>{{ $item['card']['title'] }}</b><span>{{ $item['card']['note'] }}</span></a>
                                @endisset
                            </div>
                            <div class="cols">
                                @foreach ($item['groups'] as $group)
                                    <div>
                                        <h4>{{ $group['heading'] }}</h4>
                                        <ul>
                                            @foreach ($group['links'] as $link)
                                                <li><a href="#"><i>@include('partials.icon', ['name' => $link['icon']])</i><span>{{ $link['title'] }}<small>{{ $link['note'] }}</small></span></a></li>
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
                <a class="live" href="#"><i></i>Threat Map</a>
                <a class="btn" href="#">Sign in</a>
            </div>
        </nav>
        <div class="acts">
            <a class="live" href="#" title="Attacks stopped by HibraOS firewalls, as they happen"><i></i>Threat Map</a>
            <a class="signin" href="#">Sign in</a>
            <button class="burger" id="burger" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
