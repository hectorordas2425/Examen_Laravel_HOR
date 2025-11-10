<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Categorías</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(90deg, #007bff, #00a8ff);
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .btn-success {
            background: #28a745;
            border: none;
            transition: 0.3s;
        }

        .btn-success:hover {
            background: #218838;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            text-align: center;
            vertical-align: middle !important;
        }

        .form-control, .form-select {
            border-radius: 10px;
        }

        .alert {
            border-radius: 10px;
        }

        .table-hover tbody tr:hover {
            background-color: #e9f5ff;
        }

        h2 {
            font-weight: 600;
        }

        .btn-info {
            background-color: #0dcaf0;
            border: none;
        }

        .btn-info:hover {
            background-color: #0bb1d1;
        }
    </style>
</head>
<body>
    <div class="container py-5">

        <div class="card shadow-lg">
            <div class="card-header text-center py-3">
                <h2> Listado de Categorías</h2>
            </div>

            <div class="card-body p-4">
                <!-- Formulario para añadir nueva categoría -->
                <form action="{{ route('categorias.store') }}" method="POST" class="row g-3 mb-4 align-items-end">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Deportes" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" placeholder="Breve descripción">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="1">Activa</option>
                            <option value="0">Inactiva</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Prioridad</label>
                        <input type="number" name="prioridad" class="form-control" min="1" max="5" value="1">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-success">Añadir</button>
                    </div>
                </form>

                <!-- Tabla o mensaje -->
                @if($categorias->isEmpty())
                    <div class="alert alert-warning text-center">
                        No hay categorías registradas todavía 
                    </div>
                @else
                    <table class="table table-hover table-striped shadow-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $categoria)
                                <tr>
                                    <td>{{ $categoria->id }}</td>
                                    <td>{{ $categoria->nombre }}</td>
                                    <td>
                                        <a href="{{ route('categorias.show', $categoria->id) }}" class="btn btn-info btn-sm">
                                            Ver detalles
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
