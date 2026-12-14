@props(['familiasProfesionales'])

<x-layout titulo="Listado de familias profesionales">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Familias profesionales</h1>
            @auth
                <x-bookme.boton href="{{ route('familias-profesionales.create') }}">
                    Nueva familia profesional
                </x-bookme.boton>
            @endauth
        </div>

        <div class="mb-6">
            <form action="{{ route('familias-profesionales.index') }}" method="GET" class="flex gap-2 mb-2">
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar familia profesional..."
                    class="border border-gray-300 rounded-md px-3 py-2 w-full max-w-md"
                >
                <x-bookme.boton type="submit">
                    Buscar
                </x-bookme.boton>
            </form>

            <p class="text-sm text-gray-600">
                Mostrando {{ $familiasProfesionales->count() }} familias profesionales.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($familiasProfesionales as $familia)
                <x-tarjeta-familia-profesional-listado :familia="$familia" :id="$familia->id" />
            @endforeach
        </div>
    </div>
</x-layout>
