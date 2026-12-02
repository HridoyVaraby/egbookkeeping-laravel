@php
    $gaId = config('services.google_analytics.id', env('GOOGLE_ANALYTICS_ID'));
@endphp

@if(!empty($gaId))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaId) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($gaId));
    </script>
@endif
