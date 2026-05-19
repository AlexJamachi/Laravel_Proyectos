<!DOCTYPE html>
<html>
<head>
    <title>Crear Proyecto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Crear Proyecto</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong> Revisa los datos ingresados.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del Proyecto:</label>
            <input type="text" name="nombre_proyecto" class="form-control" placeholder="Nombre">
        </div>
        <div class="mb-3">
            <label>Presupuesto:</label>
            <input type="number" step="0.01" name="presupuesto" class="form-control" placeholder="Ej: 1500.50">
        </div>
        <div class="mb-3">
            <label>Estado del Proyecto:</label>
            <input type="text" name="estado_proyecto" class="form-control" placeholder="Ej: En Progreso">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
