
<x-layout titulo="Módulos formativos">
   @auth
           <p class="mb-6">
       <a href="{{ route('modulos-formativos.create') }}"
          class="inline-block rounded bg-orange-500 px-4 py-2 font-semibold text-white no-underline hover:bg-orange-500">
           Añadir módulo formativo
       </a>
   </p>
   @endauth


   <div class="mb-4">
       <p><strong>{{ $totalModulos }}</strong> módulos · <strong>{{ number_format($totalHoras, 0, '', '') }}</strong> horas totales</p>
   </div>

   <ul class="grid gap-4 sm:grid-cols-2">
       @forelse ($modulosFormativos as $moduloFormativo)
           <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" />
       @empty
           <li>Todavía no hay Módulos formativos.</li>
       @endforelse
   </ul>
</x-layout>


