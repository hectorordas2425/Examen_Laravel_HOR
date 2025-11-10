<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Categoría</title>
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
        }
        .badge {
            font-size: 1em;
            padding: 8px 12px;
        }
        .btn-primary {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container py-5">

        <div class="card shadow-lg">
            <div class="card-header text-center">
                <h2> Detalles de la Categoría</h2>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5><strong>ID:</strong></h5>
                        <p>{{ $categoria->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><strong>Nombre:</strong></h5>
                        <p>{{ $categoria->nombre }}</p>
                    </div>
                </div>

                <div class="mb-3">
                    <h5><strong>Descripción:</strong></h5>
                    <p>{{ $categoria->descripcion ?? 'Sin descripción' }}</p>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5><strong>Estado:</strong></h5>
                        @if($categoria->estado)
                            <span class="badge bg-success">Activa</span>
                        @else
                            <span class="badge bg-danger">Inactiva</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5><strong>Prioridad:</strong></h5>
                        <span class="badge bg-info text-dark">{{ $categoria->prioridad }}</span>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('categorias.index') }}" class="btn btn-primary">
                         Volver al listado
                    </a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
