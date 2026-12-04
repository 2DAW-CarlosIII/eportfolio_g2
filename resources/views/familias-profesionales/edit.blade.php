<x-layout :titulo="'Modificar familia profesional ' . $id">
    <x-formulario-familias-profesionales :id="$id" :familia="$familia" :metodo="'PUT'" :textoBoton="'Modificar familia profesional'" :route="route('familias-profesionales.update', $id)" :subtitulo="'Modifica tu familia profesional' "/>
</x-layout>
