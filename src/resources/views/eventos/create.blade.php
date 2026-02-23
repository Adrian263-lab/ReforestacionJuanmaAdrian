
<div class="max-w-3xl mx-auto my-10 bg-white p-8 rounded-lg shadow">
    <h1 class="text-2xl font-bold text-green-800 mb-6">Proponer Nuevo Evento de Reforestación</h1>
    
    <form action="{{ route('eventos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block font-bold">Título del Evento</label>
                <input type="text" name="titulo" class="w-full border p-2 rounded" placeholder="Ej: Reforestación Sierra Norte" required>
            </div>
            
            <div>
                <label class="block font-bold">Descripción</label>
                <textarea name="descripcion" class="w-full border p-2 rounded" rows="4" required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold">Ubicación</label>
                    <input type="text" name="ubicacion" class="w-full border p-2 rounded" placeholder="Localidad, Provincia" required>
                </div>
                <div>
                    <label class="block font-bold">Fecha del Evento</label>
                    <input type="datetime-local" name="fecha_evento" class="w-full border p-2 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold">Tipo de Terreno</label>
                    <select name="tipo_terreno" class="w-full border p-2 rounded">
                        <option value="Bosque">Bosque</option>
                        <option value="Ribera">Ribera</option>
                        <option value="Montaña">Montaña</option>
                        <option value="Urbano">Urbano</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold">Tipo de Evento</label>
                    <select name="tipo_evento" class="w-full border p-2 rounded">
                        <option value="Plantación">Plantación</option>
                        <option value="Limpieza">Limpieza de maleza</option>
                        <option value="Mantenimiento">Mantenimiento/Riego</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold">Imagen del lugar (Opcional)</label>
                <input type="file" name="imagen" class="w-full border p-2 rounded">
            </div>

            <button type="submit" class="bg-green-700 text-white font-bold py-3 rounded hover:bg-green-800 transition">
                Enviar para Aprobación
            </button>
        </div>
    </form>
</div>

