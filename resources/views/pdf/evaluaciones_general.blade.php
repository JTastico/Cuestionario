<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte General de Evaluaciones</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #334155; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #1e293b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e293b; color: white; padding: 10px; text-transform: uppercase; font-size: 8px; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        .bg-gray { background: #f8fafc; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .promedio { background: #eff6ff; font-weight: bold; color: #1e40af; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 16px;">Consolidado General de Evaluaciones</h1>
        <p style="margin: 5px 0 0; color: #64748b; text-transform: uppercase; font-weight: bold;">Protocolo de Difusión e Impacto</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="text-align: left;">Proyecto</th>
                <th>D1</th>
                <th>D2</th>
                <th>D3</th>
                <th>D4</th>
                <th>D5</th>
                <th>D6</th>
                <th class="promedio">Gral.</th>
                <th>Evaluador</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evaluations as $ev)
            <tr>
                <td class="font-bold">{{ $ev->project_name }}</td>
                <td class="text-center">{{ number_format($ev->d1, 2) }}</td>
                <td class="text-center">{{ number_format($ev->d2, 2) }}</td>
                <td class="text-center">{{ number_format($ev->d3, 2) }}</td>
                <td class="text-center">{{ number_format($ev->d4, 2) }}</td>
                <td class="text-center">{{ number_format($ev->d5, 2) }}</td>
                <td class="text-center">{{ number_format($ev->d6, 2) }}</td>
                <td class="text-center promedio">{{ number_format($ev->general, 2) }}</td>
                <td>{{ $ev->evaluador_nombre }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>