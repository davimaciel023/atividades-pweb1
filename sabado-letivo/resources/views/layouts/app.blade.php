<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 12px; }
        .sucesso { background: #d4edda; padding: 8px; }
        .erro { color: #b00020; }
        footer { margin-top: 30px; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>
    @include('partials.menu')

    @if (session('sucesso'))
        <p class="sucesso">{{ session('sucesso') }}</p>
    @endif

    @yield('conteudo')

    <footer>Davi Maciel | Programação Web I</footer>
</body>
</html>
