<!DOCTYPE html>
<html>
<head>
    <title>Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Gestión de Proyectos</h2>
    <a href="{{ route('proyectos.create') }}" class="btn btn-success mb-3">Crear Proyecto</a>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nombre del Proyecto</th>
            <th>Presupuesto</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($proyectos as $proyecto)
        <tr>
            <td>{{ $proyecto->id }}</td>
            <td>{{ $proyecto->nombre_proyecto }}</td>
            <td>{{ $proyecto->presupuesto }}</td>
            <td>{{ $proyecto->estado_proyecto }}</td>
            <td>
                <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
                    <a class="btn btn-primary" href="{{ route('proyectos.edit', $proyecto->id) }}">Editar</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar proyecto?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
</body>
</html>
