
<x-layout titulo="Módulos formativos">
   @auth
           <p class="mb-6">
       <a href="{{ route('modulos-formativos.create') }}"
          class="inline-block rounded bg-orange-500 px-4 py-2 font-semibold text-white no-underline hover:bg-orange-500">
           Añadir módulo formativo
       </a>
   </p>
   @endauth


   <ul class="grid gap-4 sm:grid-cols-2">
       @forelse ($modulosFormativos as $id => $moduloFormativo)
           <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$id" />
       @empty
           <li>Todavía no hay Módulos formativos.</li>
       @endforelse
   </ul>
</x-layout>


