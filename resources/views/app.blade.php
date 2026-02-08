<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(settings('favicon'))
    <link rel="icon" type="image/x-icon" href="{{ Storage::url(settings('favicon')) }}">
    @endif

    @if(settings('default_og_image'))
    <meta property="og:image" content="{{ Storage::url(settings('default_og_image')) }}">
    @endif

    {{-- Font Links --}}
    @if(theme())
    @foreach(theme()->getFontLinks() as $fontLink)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $fontLink }}" rel="stylesheet">
    @endforeach
    @endif

    @if(settings('header_scripts'))
    {!! settings('header_scripts') !!}
    @endif

    @if(settings('google_analytics_id'))
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ settings('google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', '{{ settings('
            google_analytics_id ') }}');
    </script>
    @endif

    @vite('resources/js/app.js')
    @inertiaHead
</head>

<body>
    @inertia

    @if(settings('footer_scripts'))
    {!! settings('footer_scripts') !!}
    @endif
</body>

</html>