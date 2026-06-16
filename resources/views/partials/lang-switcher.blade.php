@php
    $currentLocale = app()->getLocale();
    $locales = [
        'en' => __('lang.en'),
        'fr' => __('lang.fr'),
        'de' => __('lang.de'),
    ];
@endphp
<details class="lang-switcher{{ isset($class) ? ' ' . $class : '' }}" data-lang-switcher>
    <summary class="lang-switcher__toggle" aria-label="{{ __('lang.switcher_label') }}">
        <i class="fa-solid fa-globe" aria-hidden="true"></i>
        <span class="lang-switcher__current">{{ strtoupper($currentLocale) }}</span>
        <i class="fa-solid fa-chevron-down lang-switcher__caret" aria-hidden="true"></i>
    </summary>
    <ul class="lang-switcher__menu" role="listbox">
        @foreach ($locales as $code => $label)
            <li role="presentation">
                <a
                    href="{{ route('locale.switch', $code) }}"
                    class="lang-switcher__option {{ $currentLocale === $code ? 'is-active' : '' }}"
                    role="option"
                    lang="{{ $code }}"
                    hreflang="{{ $code }}"
                    aria-selected="{{ $currentLocale === $code ? 'true' : 'false' }}"
                >
                    <span class="lang-switcher__code">{{ strtoupper($code) }}</span>
                    <span class="lang-switcher__label">{{ $label }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</details>
