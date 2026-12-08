<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Estacionamento Campus')</title>
    @fonts
    {{-- Carrega o CSS e o JavaScript pelo manifesto gerado pelo Vite. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand" href="{{ route('inicio') }}">
                <span class="brand__mark" aria-hidden="true">EC</span>
                <span class="brand__text">
                    <strong>Estacionamento Campus</strong>
                    <small>Gestão de veículos</small>
                </span>
            </a>

            {{-- Mantém a navegação compartilhada em todas as páginas do sistema. --}}
            @include('partials.menu')
        </div>
    </header>

    <div class="site-shell">
        @if (session('sucesso'))
            {{-- A mensagem aparece depois de ações concluídas na requisição anterior. --}}
            <div class="alert" role="status"><strong>{{ session('sucesso') }}</strong></div>
        @endif

        <main class="page-card">
            @yield('conteudo')
        </main>

        <footer class="site-footer"><small>Feito por Gabriel Uaren</small></footer>
    </div>
</body>
</html>
