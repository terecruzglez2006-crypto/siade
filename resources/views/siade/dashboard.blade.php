<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIADE - Panel Principal</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; color: #333; }
        h1 { color: #2c3e50; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .cct { color: #666; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>¡Sistema SIADE Conectado con Éxito! 🚀</h1>

    <div class="card">
        <h3>Escuelas registradas:</h3>
        <ul>
            @foreach($escuelas as $escuela)
                <li>
                    <strong>{{ $escuela->nom_escuela }}</strong> 
                    <span class="cct">(CCT: {{ $escuela->cct }} - {{ $escuela->niv_edu }})</span>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <h3>Inventario de Insumos (Desayunos):</h3>
        <ul>
            @foreach($inventario as $item)
                <li>
                    {{ $item->nombre_item ?? $item->descripcion ?? 'Item ID: ' . $item->id_item }} 
                    - Stock: {{ $item->stock ?? $item->cantidad ?? 'N/D' }}
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>