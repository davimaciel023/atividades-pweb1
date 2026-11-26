<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') - Feira Digital</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #fdf8f0; color: #333; }
        nav { background: #2e7d32; padding: 12px 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: bold; }
        main { max-width: 800px; margin: 24px auto; padding: 0 16px; }
        h1, h2 { color: #2e7d32; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    @include('partials.menu')
    <main>@yield('conteudo')</main>
</body>
</html>
