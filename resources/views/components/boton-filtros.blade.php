@php
    $estados = [
        'pendiente' => ['texto' => 'Ver evidencias pendientes', 'fondo' => '#EAB308', 'letra' => '#1F2937'],
        'validada'  => ['texto' => 'Ver evidencias validadas',  'fondo' => '#16A34A', 'letra' => '#FFFFFF'],
        'rechazada' => ['texto' => 'Ver evidencias rechazadas', 'fondo' => '#DC2626', 'letra' => '#FFFFFF'],
        'asignada'  => ['texto' => 'Ver evidencias asignadas',  'fondo' => '#2563EB', 'letra' => '#FFFFFF'],
    ];
@endphp

<div style="display: flex; flex-wrap: wrap; gap: 10px; margin: 16px 0;">
    <a href="{{ route('evidencias.index') }}"
       style="background: #6B7280; color: #FFFFFF; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
        Ver todas las evidencias
    </a>

    @foreach ($estados as $estado => $boton)
        <a href="{{ route('evidencias.index', ['estado' => $estado]) }}"
           style="background: {{ $boton['fondo'] }}; color: {{ $boton['letra'] }}; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
            {{ $boton['texto'] }}
        </a>
    @endforeach
</div>