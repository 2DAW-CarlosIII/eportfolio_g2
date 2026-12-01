<header class="border-b-2">
    <div class="mx-auto max-w-5xl px-6 py-4 flex flex-col md:flex-row gap-2 md:gap-8 items-center">
        <x-bookme.logo />    
        <nav>
            <ul class="flex gap-4 text-sm md:text-base">
            <li>
                <a href="{{ route('familias-profesionales.index') }}" class="hover:text-orange-500">
                    Familias profesionales
                </a>
            </li>
                <li>
                    <a href="{{ route('ciclos-formativos.index') }}" class="hover:text-orange-500">
                        Ciclos formativos
                    </a>
                </li>  
                <li>
                    <a href="{{ route('modulos-formativos.index') }}" class="hover:text-orange-500">Modulos formativos</a>
                </li>
                <li>
                    <a href="{{ route('evidencias.index') }}" class="hover:text-orange-500">Listado Evidencias</a>
                </li>
            </ul>
        </nav>
        <div class="flex ml-0 md:ml-auto gap-2 md:gap-8 items-center">
            @auth
                <span class="text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-gray-900">Salir</button>
                </form>
            @endauth

            @guest
            
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Entrar</a>
                <x-bookme.boton primario :href="route('register')" >
                    Registrarse
                </x-bookme.boton>
            @endguest
        </div>
    </div>
</header>
