{{-- The navy band under the clear header, as on Home, for the Partner pages. --}}
<section class="hero apply-band">
    <div class="wrap">
        <p class="crumbs">Partner / {{ $crumb }}</p>
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $lead }}</p>
        @if (! empty($network))@include('partner.network')@endif
        @isset($gets)
            <ul class="apply-gets">
                @foreach ($gets as [$icon, $t, $text])
                    <li><i>@include('partner.icon', ['name' => $icon])</i><div><b>{{ $t }}</b><span>{{ $text }}</span></div></li>
                @endforeach
            </ul>
        @endisset
    </div>
</section>
