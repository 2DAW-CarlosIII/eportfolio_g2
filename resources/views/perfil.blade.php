<x-layout :titulo="$id ? 'Perfil del usuario ' . $id : 'Mi perfil'">
        <h1 class="text-3xl font-bold mb-4">{{ $usuario->name }}</h1>
       <ul class="grid gap-4 sm:grid-cols-2">
       @forelse ($usuario->modulosMatriculados as $moduloFormativo)
           <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" />
       @empty
           <li>Todavía no hay Módulos formativos.</li>
       @endforelse
   </ul>
</x-layout>
