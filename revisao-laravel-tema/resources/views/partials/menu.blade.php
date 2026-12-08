<nav class="site-nav" aria-label="Navegação principal">
    {{-- As rotas nomeadas evitam depender de endereços escritos manualmente. --}}
    <ul class="site-nav__list">
        <li><a class="site-nav__link" href="{{ route('inicio') }}">Início</a></li>
        <li><a class="site-nav__link" href="{{ route('sobre') }}">Sobre</a></li>
        <li><a class="site-nav__link" href="{{ route('contato') }}">Contato</a></li>
        <li><a class="site-nav__link" href="{{ route('veiculos.index') }}">Veículos</a></li>
        <li><a class="site-nav__link" href="{{ route('veiculos.create') }}">Cadastrar</a></li>
        <li><a class="site-nav__link" href="{{ route('veiculos.json') }}">JSON</a></li>
        <li><a class="site-nav__link" href="{{ route('vagas.index') }}">Vagas</a></li>
        <li><a class="site-nav__link" href="{{ route('admin.painel') }}">Administração</a></li>
    </ul>
</nav>
