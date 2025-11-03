<!-- Language Switcher -->
<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="languageSwitcher" data-bs-toggle="dropdown" aria-expanded="false">
        {{ LaravelLocalization::getCurrentLocaleName() }}
    </button>
    <ul class="dropdown-menu" aria-labelledby="languageSwitcher">
        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <li>
                <a rel="alternate" hreflang="{{ $localeCode }}"
                   href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                   class="dropdown-item">
                   {{ $properties['native'] }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
