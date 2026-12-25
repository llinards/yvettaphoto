{{-- Google counts the first page here. The later ones, which open without a reload, it notices by their changed address. --}}
@if ($id = config('services.google_analytics.id'))
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ $id }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', @js($id));
  </script>
@endif
