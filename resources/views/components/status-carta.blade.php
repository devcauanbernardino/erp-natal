{{-- Selo do status de uma carta, com ícone, nome amigável e cor (estilos .status-carta em app.css).
     Uso: <x-status-carta :status="$carta->status" /> --}}
@props(['status'])
@php
    // Para cada status: [nome que aparece na tela, ícone (desenho SVG)]
    [$nome, $icone] = match ($status) {
        'em_analise' => ['Em análise', '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>'],
        'aprovada'   => ['Aprovada',   '<path d="m5 12.5 4.5 4.5L19 7.5"/>'],
        'recusada'   => ['Recusada',   '<path d="M7 7l10 10M17 7 7 17"/>'],
        default      => ['Recebida',   '<rect x="3.5" y="6" width="17" height="12" rx="2"/><path d="m4 7 8 6 8-6"/>'],
    };
@endphp
<span {{ $attributes->merge(['class' => 'status-carta status-carta-' . ($status ?: 'recebida')]) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">{!! $icone !!}</svg>
    {{ $nome }}
</span>
