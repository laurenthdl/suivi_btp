<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Suivi BTP — Mobile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .mobile-container { max-width: 480px; margin: 0 auto; }
        .touch-target { min-height: 48px; }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="mobile-container">
        @yield('content')
    </div>
</body>
</html>
