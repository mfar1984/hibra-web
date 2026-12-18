{{-- The foot of every page holds only what the main menu does not: the legal pages. --}}
<footer>
    <div class="wrap foot">
        <a class="wm" href="{{ url('/') }}"><svg width="28" height="27" viewBox="5 11.5 190 184" aria-hidden="true"><use href="#mark"/></svg><span>Hibra<b>OS</b></span></a>
        <nav class="legal-links" aria-label="Legal">
            @foreach (config('site.legal') as $page)
                <a href="#">{{ $page }}</a>
            @endforeach
        </nav>
    </div>
    <div class="wrap copy-line">
        © {{ date('Y') }} {{ config('site.manufacturer.name') }} HibraOS is developed by {{ config('site.developer.name') }}.
    </div>
</footer>
