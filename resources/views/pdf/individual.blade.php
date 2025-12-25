<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Proyecto - {{ $proyecto->resolution }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #334155; line-height: 1.5; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4361ee; padding-bottom: 10px; }
        .header h1 { color: #1e293b; text-transform: uppercase; margin: 0; font-size: 18px; }
        .header p { color: #64748b; margin: 5px 0 0; font-weight: bold; font-size: 10px; letter-spacing: 1px; }
        
        .section-title { background: #f1f5f9; padding: 8px 15px; font-weight: bold; text-transform: uppercase; color: #4361ee; margin-top: 20px; border-left: 4px solid #4361ee; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; color: #94a3b8; font-size: 9px; text-transform: uppercase; padding: 5px 0; }
        td { padding: 8px 0; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        
        .badge { display: inline-block; padding: 4px 8px; border-radius: 5px; font-size: 9px; font-weight: bold; background: #e0e7ff; color: #4338ca; }
        .monto { font-family: 'Courier', monospace; font-weight: bold; color: #0f172a; }
        
        .ods-list { margin-top: 10px; }
        .ods-item { margin-bottom: 5px; padding-left: 10px; border-left: 2px solid #cbd5e1; }
        .ods-name { font-weight: bold; color: #1e293b; font-size: 10px; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Protocolo de Difusión e Impacto</h1>
        <p>REPORTE TÉCNICO DE PROYECTO DE INVESTIGACIÓN</p>
    </div>

    <div class="section-title">Información General</div>
    <table>
        <tr>
            <th width="70%">Nombre del Proyecto</th>
            <th width="30%">Resolución</th>
        </tr>
        <tr>
            <td style="font-weight: bold; font-size: 14px; color: #1e293b;">{{ $proyecto->name }}</td>
            <td><span class="badge">{{ $proyecto->resolution }}</span></td>
        </tr>
    </table>

    <table>
        <tr>
            <th>Investigador Principal</th>
            <th>Estado Actual</th>
            <th>Periodo</th>
        </tr>
        <tr>
            <td>{{ $proyecto->principal_researcher }}</td>
            <td>{{ $proyecto->status }}</td>
            <td>{{ $proyecto->init_date }} / {{ $proyecto->finish_date }}</td>
        </tr>
    </table>

    <div class="section-title">Indicadores de Madurez y Clasificación</div>
    <table>
        <tr>
            <th width="33%">Nivel TRL</th>
            <th width="33%">Nivel CRL</th>
            <th width="33%">Área OCDE</th>
        </tr>
        <tr>
            <td><strong>{{ $proyecto->trl?->name }}</strong><br><small>{{ $proyecto->trl?->description }}</small></td>
            <td><strong>{{ $proyecto->crl?->name }}</strong><br><small>{{ $proyecto->crl?->description }}</small></td>
            <td>{{ $proyecto->ocde?->name }}</td>
        </tr>
    </table>

    <div class="section-title">Análisis Financiero</div>
    <table>
        <tr>
            <th>Presupuesto Asignado</th>
            <th>Presupuesto Ejecutado</th>
            <th>% Ejecución</th>
        </tr>
        <tr>
            <td class="monto">S/ {{ number_format($proyecto->designated_amount, 2) }}</td>
            <td class="monto">S/ {{ number_format($proyecto->realized_amount, 2) }}</td>
            <td>
                @php $porcentaje = ($proyecto->realized_amount / $proyecto->designated_amount) * 100; @endphp
                <strong>{{ number_format($porcentaje, 1) }}%</strong>
            </td>
        </tr>
    </table>

    <div class="section-title">Objetivos de Desarrollo Sostenible (ODS)</div>
    <div class="ods-list">
        @foreach($proyecto->ods as $o)
            <div class="ods-item">
                <span class="ods-name">{{ $o->name }}</span>: 
                <span style="color: #64748b;">{{ $o->description }}</span>
            </div>
        @endforeach
    </div>

    <div class="footer">
        Documento generado automáticamente por el Sistema de Gestión de Proyectos - {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>