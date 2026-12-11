<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    @if(isset($title))
        {{ $title }} |
    @endif
    {{ setting('name') }} - {{ setting('description') }}
</title>
<meta name="description" content="@isset($subtitle){{ $subtitle }} @else {{ setting('description') }} @endisset" />

<link rel="icon" href="{{ asset(setting('favicon')) }}" sizes="any">
<link rel="icon" href="{{ asset(setting('favicon')) }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset(setting('favicon')) }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|aclonica:400" rel="stylesheet" />

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance

@if(str(request()->host())->contains(['funusantara.com']))
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-21P2Y99Y2Y"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-21P2Y99Y2Y');
</script>
@endif
