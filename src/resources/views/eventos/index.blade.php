
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-8 px-4">
        <h1 class="text-3xl font-extrabold text-green-900">Explorar Reforestaciones</h1>
        @auth
            <a href="{{ route('eventos.create') }}" class="bg-green-700 text-white px-6 py-2 rounded-full font-bold hover:bg-green-800">
                + Proponer Evento
            </a>
        @endauth
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mb-10 mx-4 border border-gray-100">
        <form action="{{ route('eventos.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="buscar" placeholder="Buscar por título o lugar..." class="border p-2 rounded shadow-sm">
            <select name="terreno" class="border p-2 rounded">
                <option value="">Cualquier Terreno</option>
                <option value="Bosque">Bosque</option>
                <option value="Montaña">Montaña</option>
            </select>
            <select name="tipo" class="border p-2 rounded">
                <option value="">Cualquier Tipo</option>
                <option value="Plantación">Plantación</option>
                <option value="Mantenimiento">Mantenimiento</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white p-2 rounded font-bold hover:bg-black">Filtrar</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-4">
        @foreach($eventos as $evento)
            @include('components.evento-card', ['evento' => $evento])
        @endforeach
    </div>
</div>

