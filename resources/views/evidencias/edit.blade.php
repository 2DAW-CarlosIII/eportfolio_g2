
<x-layout :titulo="'Modificar evidencia ' . $evidencia->id">
    <x-formulario-evidencias :evidencia="$evidencia" :route="route('evidencias.update', $evidencia->id)" :metodo="'PUT'" :textoBoton="'Modificar evidencia'" :subtitulo="'Edita los datos de la evidencia'"/>
</x-layout>
