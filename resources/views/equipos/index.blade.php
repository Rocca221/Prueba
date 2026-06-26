<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Laboratorio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">

    <h1 class="text-3xl font-bold text-gray-900 px-6 pt-6">Equipos del Laboratorio</h1>

    <h2 class="text-2xl font-bold text-gray-800 px-6 pt-6">Registrar nuevo equipo</h2>

    <form action="{{ route('equipos.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md border border-gray-100 p-6 m-6 space-y-4 max-w-2xl">
        @csrf

        <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Nombre/Tipo:</span>
            <input type="text" name="nombre" required class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </label>

        <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Número de serie:</span>
            <input type="text" name="numero_serie" required class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </label>

        <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Descripción:</span>
            <textarea name="descripcion" class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"></textarea>
        </label>

        <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Fotografía del equipo (jpg, png):</span>
            <input type="file" name="imagen" id="imagen" accept=".jpg,.jpeg,.png" class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </label>

        {{-- PARTE 3: select de aulas --}}
        <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Aula / Ubicación:</span>
            <select name="aula_id" class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
                <option value="">-- Sin asignar --</option>
                @foreach ($aulas as $aula)
                    <option value="{{ $aula->id }}">{{ $aula->nombre_sala }}</option>
                @endforeach
            </select>
        </label>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition">Guardar</button>
    </form>

    <hr class="border-gray-200">

    <h2 class="text-2xl font-bold text-gray-800 px-6 pt-6">Equipos registrados</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6 bg-gray-50">
        @forelse ($equipos as $equipo)
            <div class="bg-white rounded-xl shadow-md border border-gray-100 transition hover:shadow-lg overflow-hidden">

                {{-- Sección superior multimedia --}}
                @if ($equipo->imagen_ruta)
                    <img src="{{ asset($equipo->imagen_ruta) }}" alt="Foto de {{ $equipo->nombre }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                        <span class="text-sm text-gray-400 italic">Sin imagen registrada</span>
                    </div>
                @endif

                {{-- Cuerpo de información --}}
                <div class="p-4 space-y-2">
                    <h3 class="text-lg font-bold text-gray-800">{{ $equipo->nombre }}</h3>
                    <p class="text-sm text-gray-500">Serie: {{ $equipo->numero_serie }}</p>
                    <p class="text-sm text-gray-600">{{ $equipo->descripcion ?? 'Sin descripción' }}</p>

                    <span class="inline-block bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        {{ $equipo->aula ? $equipo->aula->nombre_sala : 'Sin asignar' }}
                    </span>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">⚠️ No hay equipos registrados en el sistema.</p>
        @endforelse
    </div>

</body>
</html>
