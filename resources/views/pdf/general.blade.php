<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General de Proyectos</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #334155; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #1e293b; font-size: 16px; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #4361ee; color: white; padding: 8px; text-transform: uppercase; font-size: 8px; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        tr:nth-child(even) { background-color: #f8fafc; }
        
        .total-box { margin-top: 20px; padding: 15px; background: #f1f5f9; border-radius: 10px; }
        .total-item { display: inline-block; margin-right: 30px; }
        .total-label { font-size: 8px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .total-value { display: block; font-size: 14px; font-weight: black; color: #4361ee; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte Consolidado de Proyectos</h1>
        <p>Protocolo de Difusión e Impacto - Panel Administrativo</p>
    </div>

    <div class="total-box">
        <div class="total-item">
            <span class="total-label">Total Proyectos</span>
            <span class="total-value">{{ $proyectos->count() }}</span>
        </div>
        <div class="total-item">
            <span class="total-label">Inversión Total</span>
            <span class="total-value">S/ {{ number_format($proyectos->sum('designated_amount'), 2) }}</span>
        </div>
        <div class="total-item">
            <span class="total-label">Ejecución Promedio</span>
            <span class="total-value">
                @if($proyectos->sum('designated_amount') > 0)
                    {{ number_format(($proyectos->sum('realized_amount') / $proyectos->sum('designated_amount')) * 100, 1) }}%
                @else 0% @endif
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Resolución</th>
                <th>Proyecto</th>
                <th>Investigador</th>
                <th>Estado</th>
                <th class="text-center">TRL/CRL</th>
                <th class="text-right">Asignado</th>
                <th class="text-right">Ejecutado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $p)
            <tr>
                <td style="font-weight: bold;">{{ $p->resolution }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->principal_researcher }}</td>
                <td>{{ $p->status }}</td>
                <td class="text-center">{{ $p->trl?->name }} / {{ $p->crl?->name }}</td>
                <td class="text-right">S/ {{ number_format($p->designated_amount, 2) }}</td>
                <td class="text-right">S/ {{ number_format($p->realized_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>