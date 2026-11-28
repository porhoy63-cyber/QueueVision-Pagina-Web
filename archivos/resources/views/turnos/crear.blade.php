<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar turno - QueueVision</title>
    <link rel="stylesheet" href="{{ asset('css/turnos.css') }}">
</head>
<body>
    <h1>Registrar un turno</h1>

    <form action="{{ url('/turnos') }}" method="POST">
        @csrf

        <div>
            <label for="cliente">Nombre del cliente:</label>
            <input type="text" id="cliente" name="cliente" value="{{ old('cliente') }}" maxlength="100" required>
            @error('cliente')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="servicio">Servicio / Fila:</label>
            <input type="text" id="servicio" name="servicio" value="{{ old('servicio') }}" maxlength="150" required>
            @error('servicio')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Registrar turno</button>
    </form>

    <p><a href="{{ url('/turnos') }}">Ver turnos registrados</a></p>
</body>
</html>