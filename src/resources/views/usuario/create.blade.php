
<div class="max-w-md mx-auto my-12 bg-white shadow-2xl rounded-2xl overflow-hidden">
    <div class="bg-green-800 py-6 text-center text-white">
        <h2 class="text-2xl font-bold uppercase tracking-widest">Únete a Re-Fores-Ta</h2>
    </div>
    <form action="{{ route('usuario.store') }}" method="POST" class="p-8 space-y-4">
        @csrf
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">Nick Único</label>
            <input type="text" name="nick" class="w-full border-b-2 border-gray-300 focus:border-green-600 outline-none py-2" required>
        </div>
        <div class="flex gap-4">
            <div class="w-1/2">
                <label class="text-xs font-bold text-gray-500 uppercase">Nombre</label>
                <input type="text" name="name" class="w-full border-b-2 border-gray-300 focus:border-green-600 outline-none py-2" required>
            </div>
            <div class="w-1/2">
                <label class="text-xs font-bold text-gray-500 uppercase">Apellidos</label>
                <input type="text" name="last_name" class="w-full border-b-2 border-gray-300 focus:border-green-600 outline-none py-2" required>
            </div>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">Email</label>
            <input type="email" name="email" class="w-full border-b-2 border-gray-300 focus:border-green-600 outline-none py-2" required>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">Contraseña</label>
            <input type="password" name="password" class="w-full border-b-2 border-gray-300 focus:border-green-600 outline-none py-2" required>
        </div>
        <button type="submit" class="w-full bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-800 transition transform hover:-translate-y-1">
            CREAR CUENTA
        </button>
    </form>
</div>
