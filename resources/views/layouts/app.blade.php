<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Voting OSIS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>tailwind.config={theme:{extend:{colors:{background:'#f8f9ff',surface:'#f8f9ff','surface-low':'#eff4ff','surface-container':'#e5eeff','surface-high':'#dce9ff',primary:'#3525cd','primary-container':'#4f46e5','primary-fixed':'#e2dfff',secondary:'#006398','on-surface':'#0b1c30','on-surface-variant':'#464555','outline-variant':'#c7c4d8',error:'#ba1a1a','error-container':'#ffdad6'},fontFamily:{sans:['Plus Jakarta Sans','sans-serif']}}}}</script>
    <style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24} [x-cloak]{display:none}</style>
    @stack('head')
</head>
<body class="min-h-screen bg-background font-sans text-on-surface antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
