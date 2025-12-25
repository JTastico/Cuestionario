<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Evaluación - {{ $evaluation->project_name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #1e293b; font-size: 12px; }
        .header { text-align: center; border-bottom: 3px solid #4361ee; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; color: #1e293b; }
        .project-card { background: #f8fafc; padding: 20px; border-radius: 15px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .score-grid { width: 100%; margin-top: 20px; }
        .score-box { background: #fff; border: 1px solid #e2e8f0; padding: 15px; text-align: center; border-radius: 10px; width: 30%; display: inline-block; margin: 1%; }
        .score-val { font-size: 20px; font-weight: bold; color: #4361ee; display: block; }
        .score-label { font-size: 9px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .total-box { margin-top: 30px; background: #1e293b; color: white; padding: 20px; text-align: center; border-radius: 15px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Protocolo de Evaluación de Impacto</div>
        <div style="font-size: 10px; color: #64748b; font-weight: bold; margin-top: 5px;">SISTEMA DE GESTIÓN DE INVESTIGACIÓN</div>
    </div>

    <div class="project-card">
        <div class="score-label">Proyecto Evaluado:</div>
        <div style="font-size: 16px; font-weight: bold; margin-bottom: 10px;">{{ $evaluation->project_name }}</div>
        <div class="score-label">Evaluador Responsable:</div>
        <div style="font-weight: bold;">
            {{ $evaluation->evaluador_nombre ?? 'Evaluador no asignado' }}
        </div>
    </div>

    <div style="font-weight: bold; text-transform: uppercase; color: #4361ee; border-left: 4px solid #4361ee; padding-left: 10px;">Resultados por Dimensión</div>
    
    <div class="score-grid">
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d1, 2) }}</span>
            <span class="score-label">Dimensión 1</span>
        </div>
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d2, 2) }}</span>
            <span class="score-label">Dimensión 2</span>
        </div>
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d3, 2) }}</span>
            <span class="score-label">Dimensión 3</span>
        </div>
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d4, 2) }}</span>
            <span class="score-label">Dimensión 4</span>
        </div>
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d5, 2) }}</span>
            <span class="score-label">Dimensión 5</span>
        </div>
        <div class="score-box">
            <span class="score-val">{{ number_format($evaluation->d6, 2) }}</span>
            <span class="score-label">Dimensión 6</span>
        </div>
    </div>

    <div class="total-box">
        <div class="score-label" style="color: #94a3b8;">Promedio General de Impacto</div>
        <div style="font-size: 32px; font-weight: bold;">{{ number_format($evaluation->general, 2) }}</div>
    </div>

</body>
</html>