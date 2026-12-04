
<x-layout :titulo="'Modificar evidencia ' . $id">
    <x-formulario-evidencias :evidencia="$evidencia" :route="route('evidencias.update', $id)" :metodo="'PUT'" :textoBoton="'Modificar evidencia'" :subtitulo="'Edita los datos de la evidencia'"/>
</x-layout>
