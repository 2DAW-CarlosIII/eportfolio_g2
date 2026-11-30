<x-layout titulo="Nuevo módulo formativo">
    <x-formulario-modulos-formativos
        :metodo="'POST'" 
        :textoBoton="'Añadir módulo formativo'" 
        :route="route('modulos-formativos.store')" 
        :titulo="'Nuevo módulo formativo'"
        :subtitulo="'Rellena los campos y pulsa el botón para crear el módulo.'"
        />
</x-layout>
