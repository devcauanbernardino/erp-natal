{{-- Selo do status de uma ordem de produção, com ícone, nome amigável e cor.
     Reaproveita os estilos .status-carta do app.css (dourado, azul e verde).
     Uso: <x-status-ordem :status="$ordem->status" /> --}}
@props(['status'])
@php
    // Para cada status: [nome que aparece na tela, estilo, ícone (desenho SVG)]
    [$nome, $estilo, $icone] = match ($status) {
        'fabricando' => ['Fabricando', 'em_analise', '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3.5 17.5a1.4 1.4 0 0 0 2 2l5.8-5.8a4 4 0 0 0 5.4-5.4l-2.4 2.4-2-2 2.4-2.4Z"/>'],
        'pronta'     => ['Pronta',     'aprovada',   '<path d="m5 12.5 4.5 4.5L19 7.5"/>'],
        default      => ['Na fila',    'recebida',   '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'],
    };
@endphp
<span {{ $attributes->merge(['class' => "status-carta status-carta-{$estilo}"]) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">{!! $icone !!}</svg>
    {{ $nome }}
</span>
