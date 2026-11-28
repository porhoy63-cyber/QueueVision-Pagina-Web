<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar turno - QueueVision</title>
    <link rel="stylesheet" href="{{ asset('css/turnos.css') }}">
</head>
<body>
    <h1>Editar turno #{{ $turno->id }}</h1>

    <form action="{{ url('/turnos/' . $turno->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="cliente">Nombre del cliente:</label>
            <input type="text" id="cliente" name="cliente" value="{{ old('cliente', $turno->cliente) }}" maxlength="100" required>
            @error('cliente')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="servicio">Servicio / Fila:</label>
            <input type="text" id="servicio" name="servicio" value="{{ old('servicio', $turno->servicio) }}" maxlength="150" required>
            @error('servicio')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="{{ url('/turnos') }}">Volver al listado</a></p>
</body>
</html>