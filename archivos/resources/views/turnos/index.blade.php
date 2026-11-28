<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Turnos registrados - QueueVision</title>
    <link rel="stylesheet" href="{{ asset('css/turnos.css') }}">
</head>
<body>
    <h1>Turnos registrados</h1>

    <p><a href="{{ url('/turnos/crear') }}">Registrar nuevo turno</a></p>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($turnos as $turno)
                <tr>
                    <td>{{ $turno->id }}</td>
                    <td>{{ $turno->cliente }}</td>
                    <td>{{ $turno->servicio }}</td>
                    <td>{{ $turno->estado }}</td>
                    <td>
                        <a href="{{ url('/turnos/' . $turno->id . '/editar') }}">Editar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay turnos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>