@props(['title' => 'Polo Norte', 'fundo' => 'fundo-claro.jpg', 'header' => true])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · ERP do Polo Norte</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Gochi+Hand&display=swap" rel="stylesheet">
    {{-- Fundo claro ou noturno: aplica a escolha salva (ou o modo do computador) ANTES de desenhar a página,
         para não piscar. O botão sol/lua troca depois (resources/js/app.js). --}}
    <script>
        (() => {
            const salvo = localStorage.getItem('tema');
            const escuro = salvo ? salvo === 'escuro' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.add(escuro ? 'tema-escuro' : 'tema-claro');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- fundo-padrao: com o fundo noturno ativo, o CSS troca a imagem pela versão escura (app.css) --}}
<body @class(['flex min-h-screen flex-col', 'fundo-padrao' => $fundo === 'fundo-claro.jpg'])
      style="background-image: url('{{ asset('images/' . $fundo) }}'); --fundo-escuro: url('{{ asset('images/fundo-escuro.jpg') }}')">
    {{-- Aviso de sucesso (toast): aparece no canto superior direito e some sozinho (animação em app.css) --}}
    @if (session('success'))
        <x-alerta tipo="sucesso" class="toast" role="status">{{ session('success') }}</x-alerta>
    @endif

    {{-- Modal "Tem certeza?" usado pelos botões de excluir (ver resources/js/app.js) --}}
    @auth
        <x-modal-confirmacao />
    @endauth

    {{-- Header flutuante: cartão de vidro fosco, preso ao topo ao rolar --}}
    @if ($header)
    <header class="sticky top-0 z-20 px-4 pt-4">
        <div class="barra-topo mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 bg-snow/85 px-5 py-3 backdrop-blur-md">
            <a href="/" class="group flex items-center gap-3">
                {{-- Selo do Polo Norte: floco de neve dentro de um círculo vermelho com aro dourado --}}
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-berry ring-2 ring-gold ring-offset-2 ring-offset-snow transition-transform group-hover:rotate-45">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-snow" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 2v20M3.3 7l17.4 10M3.3 17L20.7 7M12 2l-2 2m2-2l2 2m-2 18l-2-2m2 2l2-2"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-lg font-extrabold tracking-tight text-ink">Polo Norte</span>
                    <span class="block text-[11px] font-semibold uppercase tracking-[0.2em] text-muted">Oficina do Noel</span>
                </span>
            </a>

            {{-- Menu: cada link só aparece para quem pode acessar a rota.
                 O link da página atual fica destacado (request()->routeIs). --}}
            <div class="flex items-center gap-4">
                <nav class="flex items-center gap-1 text-sm font-semibold text-holly">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           @class(['nav-link', 'nav-link-ativo' => request()->routeIs('dashboard')])>Início</a>
                    @endauth
                        
                    @auth
                         <a href="{{ route('ordem-producao.index') }}"
                           @class(['nav-link', 'nav-link-ativo' => request()->routeIs('ordem-producao.*')])>Produção</a>
                    @endauth
                    @can ('isNoelOrMamaeNoel')
                        <a href="{{ route('criancas.index') }}"
                           @class(['nav-link', 'nav-link-ativo' => request()->routeIs('criancas.*')])>Crianças</a>
                    @endcan

                    @can ('isNoelOrMamaeNoel')
                        <a href="{{ route('cartas.index') }}"
                           @class(['nav-link', 'nav-link-ativo' => request()->routeIs('cartas.*')])>Cartas</a>
                    @endcan
                </nav>

                {{-- Troca a imagem de fundo entre a versão clara e a noturna --}}
                <button type="button" class="btn-tema" data-alternar-tema
                        aria-label="Alternar fundo claro/noturno" title="Alternar fundo claro/noturno">
                    <svg class="icone-lua h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
                    </svg>
                    <svg class="icone-sol h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                </button>

                {{-- Só aparece para quem está logado --}}
                @auth
                    <x-usuario-menu :personagem="auth()->user()->personagem" :nome="auth()->user()->name" :perfil="auth()->user()->perfil" />
                    <div class="flex items-center gap-3">
                        {{-- Logout é POST (não link), por causa do CSRF --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex cursor-pointer items-center gap-1.5 rounded-full border border-berry/30 px-3 py-1.5 text-sm font-semibold text-berry transition hover:bg-berry hover:text-snow">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                    <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>
                                </svg>
                                Sair
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>
    @endif

    <main @class(['mx-auto w-full max-w-5xl flex-1 px-4 py-8', 'flex flex-col justify-center' => ! $header])>
        {{ $slot }}
    </main>

    <footer class="pb-8 text-center text-sm font-semibold text-holly">
        ❄ Oficina do Papai Noel ❄
    </footer>
</body>
</html>
