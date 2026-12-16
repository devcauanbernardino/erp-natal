{{-- Paginação do sistema (substitui a padrão do Laravel, que fica em vendor/laravel/framework).
     Usada automaticamente por {{ $lista->links() }}. Estilos em resources/css/app.css (.paginacao). --}}
@if ($paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Navegação entre páginas">
        <p class="paginacao-info">
            Mostrando <strong>{{ $paginator->firstItem() }}</strong> a <strong>{{ $paginator->lastItem() }}</strong>
            de <strong>{{ $paginator->total() }}</strong>
        </p>

        <ul class="paginacao-lista">
            {{-- Anterior --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="paginacao-item paginacao-seta" aria-disabled="true" aria-label="Página anterior">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="paginacao-item paginacao-seta" aria-label="Página anterior">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </a>
                @endif
            </li>

            {{-- Números (e "..." quando há muitas páginas) --}}
            @foreach ($elements as $elemento)
                @if (is_string($elemento))
                    <li><span class="paginacao-reticencias" aria-hidden="true">{{ $elemento }}</span></li>
                @endif

                @if (is_array($elemento))
                    @foreach ($elemento as $pagina => $url)
                        <li>
                            @if ($pagina == $paginator->currentPage())
                                <span class="paginacao-item paginacao-atual" aria-current="page">{{ $pagina }}</span>
                            @else
                                <a href="{{ $url }}" class="paginacao-item" aria-label="Ir para a página {{ $pagina }}">{{ $pagina }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Próxima --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="paginacao-item paginacao-seta" aria-label="Próxima página">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                @else
                    <span class="paginacao-item paginacao-seta" aria-disabled="true" aria-label="Próxima página">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
