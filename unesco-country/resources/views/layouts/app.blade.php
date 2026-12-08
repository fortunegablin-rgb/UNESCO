@php
    use App\Support\Site;

    if ($language = request()->route('language')) {
        app()->setLocale($language);
    }

    $org = Site::content()['org'];
    $contact = Site::content()['contact'];
    $meta = Site::content()['meta'];
    $currentLanguage = app()->getLocale();

    // Build language-switch URLs that preserve the current route.
    $currentRoute = request()->route();
    $routeName = $currentRoute?->getName();
    $routeParams = collect($currentRoute?->parameters() ?? [])->except('language')->all();
    $switchLanguageUrl = function (string $lang) use ($routeName, $routeParams) {
        try {
            return $routeName
                ? route($routeName, array_merge($routeParams, ['language' => $lang]))
                : url('/' . $lang);
        } catch (\Throwable) {
            return url('/' . $lang);
        }
    };
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLanguage) }}" class="h-full">
<head>
    {{-- Marks that scripting is available, so scroll-reveal styles only
         hide content when they can also reveal it again. --}}
    <script>document.documentElement.classList.add('js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0C4560">

    <title>@yield('title', $org['name'] . ' — ' . $org['tagline'])</title>
    <meta name="description" content="@yield('meta_description', $meta['default_description'])">
    <meta name="keywords" content="@yield('meta_keywords', $meta['keywords'])">
    <meta name="author" content="{{ $org['name'] }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ request()->url() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $org['name'] }}">
    <meta property="og:title" content="@yield('og_title', $org['name'] . ' — ' . $org['tagline'])">
    <meta property="og:description" content="@yield('og_description', $meta['default_description'])">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:locale" content="{{ $currentLanguage === 'fr' ? 'fr_FR' : 'en_ZW' }}">
    <meta property="og:image" content="@yield('og_image', asset('Logo_UNESCO_2021_blue.webp'))">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $org['name'])">
    <meta name="twitter:description" content="@yield('og_description', $meta['default_description'])">
    <meta name="twitter:image" content="@yield('og_image', asset('Logo_UNESCO_2021_blue.webp'))">

    <link rel="icon" href="{{ asset('unesco-icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('unesco-icon.png') }}">

    {{-- Structured data: the Commission as a government organisation --}}
    @hasSection('structured_data')
        <script type="application/ld+json">@yield('structured_data')</script>
    @else
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOrganization',
            'name' => $org['name'],
            'alternateName' => $org['abbreviation'],
            'description' => $meta['default_description'],
            'url' => url('/'),
            'logo' => asset('Logo_UNESCO_2021_blue.webp'),
            'foundingDate' => '1987-03-03',
            'parentOrganization' => ['@type' => 'GovernmentOrganization', 'name' => $org['ministry']],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => implode(', ', $contact['physical']),
                'postOfficeBoxNumber' => $contact['postal'][0] ?? null,
                'addressLocality' => 'Harare',
                'addressCountry' => 'ZW',
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'Zimbabwe'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endif

    @stack('head')

    {{-- Self-hosted web fonts: preload links + the @font-face block. Without
         this the typography silently falls back to Times / system sans. --}}
    {{ Vite::fonts() }}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-white font-sans text-slate-ink antialiased">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-navy focus:shadow-lift">
        {{ __('messages.ui.skip_to_content') }}
    </a>

    @include('components.header')

    @if ($currentLanguage === 'fr')
        {{-- Institutional content is approved in English; say so rather than
             silently serving English copy under a French URL. --}}
        <div class="border-b border-stone-deep bg-gold-tint" lang="fr">
            <div class="shell">
                <p class="flex flex-col gap-1 py-3 text-[13px] leading-relaxed text-slate-ink sm:flex-row sm:items-center sm:gap-3">
                    <span class="eyebrow shrink-0 text-gold">{{ __('messages.ui.information') }}</span>
                    <span>{{ __('messages.ui.french_notice') }}</span>
                    <a href="{{ route('home', ['language' => 'en']) }}"
                       hreflang="en"
                       class="focus-ring shrink-0 font-semibold text-unesco-deep underline decoration-gold underline-offset-2 hover:text-unesco">
                        {{ __('messages.ui.continue_in_english') }}
                    </a>
                </p>
            </div>
        </div>
    @endif

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('components.footer')
    @include('components.site-chatbot')

    @stack('scripts')
</body>
</html>
