<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protocolo de Difusión Deep Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/protocolo.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container py-5">
    <form action="{{ route('guardar') }}" method="POST">
        @csrf
        
        <div class="header-section">
            <h1><i class="fas fa-rocket me-3"></i>CUESTIONARIO I+D+i+e</h1>
            <p>Actividades de investigación y desarrollo tecnológico</p>
        </div>

        <div style="max-width: 1200px; margin: 0 auto;">
            @if(session('mensaje'))
                <div class="alert alert-success w-100 text-center shadow-sm mb-4">{{ session('mensaje') }}</div>
            @endif

            <!-- Identification Section -->
            <div class="glass-card p-4 mb-4">
                <h4 class="section-title">Identificación General</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-user me-2"></i>Nombre del Encuestado</label>
                        <input type="text" name="nombre_encuestado" class="form-control" placeholder="Su nombre completo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-project-diagram me-2"></i>Nombre del Proyecto</label>
                        <input type="text" name="nombre_proyecto" class="form-control" placeholder="Nombre del proyecto">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fas fa-tasks me-2"></i>Estado del Proyecto</label>
                        <select name="estado" class="form-select" required>
                            <option value="Cerrado">Cerrado</option>
                            <option value="En Ejecución" selected>En Ejecución</option>
                            <option value="En proceso de cierre">En proceso de cierre</option>
                            <option value="Interrumpido">Interrumpido</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fas fa-dollar-sign me-2"></i>Monto Asignado</label>
                        <input type="number" step="0.01" name="monto_asignado" class="form-control" placeholder="S/.">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fas fa-file-alt me-2"></i>Resolución</label>
                        <input type="text" name="resolucion" class="form-control" placeholder="Número de resolución">
                    </div>
                </div>
            </div>

            <!-- CRL Section -->
            <div class="glass-card p-4 mb-4">
                <h4 class="section-title">Nivel de CRL (Commercial Readiness Level)</h4>
                <div class="row g-3">
                    @php
                    $crl_data = [
                        1 => "El conocimiento de las aplicaciones, los casos de uso y las limitaciones del mercado es limitado e incidental.",
                        2 => "Familiaridad superficial con aplicaciones potenciales. Investigación de fuentes secundarias. Ideas especulativas.",
                        3 => "Consideración inicial como producto. Hipótesis de producto 'hombre de paja'. Investigación primaria iniciada.",
                        4 => "Hipótesis de producto primario refinada. Propuesta de valor clara. Análisis competitivo básico y cadena de valor.",
                        5 => "Comprensión profunda de la aplicación. Modelo de costo-rendimiento. Relaciones con proveedores y socios establecidas.",
                        6 => "Necesidades del cliente documentadas. Optimización de diseño según requisitos de mercado. Asociaciones formadas.",
                        7 => "Diseño de producto completo. Acuerdos de suministro firmados. Certificaciones y cumplimiento normativo en marcha.",
                        8 => "Calificaciones del cliente completas. Productos iniciales fabricados y vendidos. Preparación para escala mayor.",
                        9 => "Despliegue generalizado logrado. Madurez total en el mercado."
                    ];
                    @endphp
                    @foreach($crl_data as $nivel => $detalle)
                    <div class="col-md-4 crl-card-wrapper">
                        <input type="radio" name="crl_nivel" id="crl_{{$nivel}}" value="{{$nivel}}" class="form-check-input" required>
                        <label for="crl_{{$nivel}}" class="card-selectable">
                            <div class="card-body">
                                <h5 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-chart-line me-2"></i>Nivel CRL {{$nivel}}
                                </h5>
                                <p class="card-text small text-muted mb-0">{{$detalle}}</p>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- OCDE Section -->
            <div class="glass-card p-4 mb-4">
                <h4 class="section-title">Área OCDE</h4>
                <div class="row g-3">
                    @php
                    $areas = [
                        ['Ciencias naturales', 'fa-microscope'],
                        ['Ingeniería, Tecnología', 'fa-gears'],
                        ['Ciencias médicas', 'fa-stethoscope'],
                        ['Ciencias agrícolas', 'fa-seedling'],
                        ['Ciencias sociales', 'fa-users'],
                        ['Humanidades', 'fa-book-open-reader']
                    ];
                    @endphp
                    @foreach($areas as $a)
                    <div class="col-md-2 col-6">
                        <input type="radio" name="area_ocde" value="{{$a[0]}}" id="ocde_{{Str::slug($a[0])}}" class="form-check-input" required>
                        <label for="ocde_{{Str::slug($a[0])}}" class="ocde-box">
                            <i class="fas {{$a[1]}}"></i>
                            <div class="fw-bold small">{{$a[0]}}</div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Questions Section - THE SHOWSTOPPER -->
            <div class="questions-container">
                <div class="questions-header">
                    <h5><i class="fas fa-clipboard-check me-2"></i>Protocolo de Difusión Deep Tech</h5>
                    <p>Evalúa tu proyecto según 6 dimensiones clave - Puntaje máximo: 210 puntos</p>
                </div>

            <div class="scale-legend">
                <div class="scale-legend-item">1: Muy deficiente</div>
                <div class="scale-legend-item">2: Deficiente</div>
                <div class="scale-legend-item">3: Regular</div>
                <div class="scale-legend-item">4: Aceptable</div>
                <div class="scale-legend-item">5: Bueno</div>
                <div class="scale-legend-item">6: Muy bueno</div>
                <div class="scale-legend-item">7: Excelente</div>
            </div>

            @php
            $preguntas = [
                "¿Llegó al público académico? (Encuestas, asistencia)",
                "¿Estrategias para emprendedores/empresa? (Convenios, gremios)",
                "¿Involucró locales? (Listas de participantes locales)",
                "¿Alcanzó medios nacionales? (Recortes de prensa, redes)",
                "¿Impacto internacional? (Congresos, métricas web)",
                "¿Materiales técnicamente precisos? (Revisión por pares)",
                "¿Diseño atractivo y profesional? (Ejemplares impresos)",
                "¿Recursos audiovisuales innovadores? (Videos, podcasts)",
                "¿Información clara y concisa? (Encuestas de percepción)",
                "¿Cumple estándares de accesibilidad? (Auditoría)",
                "¿Redes sociales como canal principal? (Engagement)",
                "¿Sitio web actualizado? (Capturas, registros)",
                "¿Boletín electrónico / Marketplace? (Tasa de apertura)",
                "¿Webinars realizados? (Grabaciones, asistencia)",
                "¿Revistas especializadas? (Citas, copias)",
                "¿Presentación en congresos nacionales?",
                "¿Seminarios o charlas propias?",
                "¿Ferias tecnológicas u otras?",
                "¿Divulgación para el público general?",
                "¿Atraer patrocinadores para eventos?",
                "¿Interés de la comunidad académica?",
                "¿Nuevas oportunidades de financiamiento?",
                "¿Publicaciones han generado citas?",
                "¿Stakeholders conocen avances?",
                "¿Reconocimiento institucional?",
                "¿Optimización de recursos financieros?",
                "¿Personal aprovechado en difusión?",
                "¿Herramientas gratuitas/bajo costo?",
                "¿Recursos tecnológicos apropiados?",
                "¿Evaluación constante de eficiencia?"
            ];
            @endphp

            <div class="questions-list">
                @foreach($preguntas as $idx => $p)
                <div class="question-row">
                    <div class="question-text">
                        <div class="question-badge">{{$idx + 1}}</div>
                        <div class="question-content">{{$p}}</div>
                    </div>
                    <div class="rating-group">
                        @for($i=7; $i>=1; $i--)
                        <div class="rating-option">
                            <input type="radio" name="p{{$idx+1}}" value="{{$i}}" required class="rating-input" id="q{{$idx+1}}_r{{$i}}">
                            <label for="q{{$idx+1}}_r{{$i}}" class="rating-label">{{$i}}</label>
                        </div>
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>
                    </div>

            <!-- Submit Button -->
            <div class="mt-5 mb-5">
                <button type="submit" class="submit-button w-100">
                    <span>
                        <i class="fas fa-paper-plane me-3"></i>
                        Finalizar y Guardar Protocolo de Difusión
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Add smooth scroll behavior
document.querySelectorAll('input[type="radio"]').forEach(input => {
    input.addEventListener('change', function() {
        // Add a subtle animation when selection is made
        this.parentElement.style.transform = 'scale(1.05)';
        setTimeout(() => {
            this.parentElement.style.transform = '';
        }, 200);
    });
});

// Progress indicator
let totalQuestions = 30;
let answeredQuestions = 0;

document.querySelectorAll('.rating-input').forEach(input => {
    input.addEventListener('change', function() {
        updateProgress();
    });
});

function updateProgress() {
    let answered = new Set();
    document.querySelectorAll('.rating-input:checked').forEach(input => {
        answered.add(input.name);
    });
    answeredQuestions = answered.size;
    
    // You can add a progress bar here if needed
    console.log(`Progreso: ${answeredQuestions}/${totalQuestions}`);
}

// Add parallax effect to background
document.addEventListener('mousemove', function(e) {
    const mouseX = e.clientX / window.innerWidth;
    const mouseY = e.clientY / window.innerHeight;
    
    document.body.style.backgroundPosition = `${mouseX * 50}px ${mouseY * 50}px`;
});

// Smooth reveal animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.question-row').forEach(row => {
    row.style.opacity = '0';
    row.style.transform = 'translateY(20px)';
    row.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(row);
});

// Form validation with custom messages
document.querySelector('form').addEventListener('submit', function(e) {
    let unanswered = [];
    
    for(let i = 1; i <= 30; i++) {
        let answered = document.querySelector(`input[name="p${i}"]:checked`);
        if(!answered) {
            unanswered.push(i);
        }
    }
    
    if(unanswered.length > 0) {
        e.preventDefault();
        alert(`Por favor responde todas las preguntas. Faltan: ${unanswered.length} pregunta(s).`);
        
        // Scroll to first unanswered question
        let firstUnanswered = document.querySelector(`.question-badge:contains("${unanswered[0]}")`);
        if(firstUnanswered) {
            firstUnanswered.closest('.question-row').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }
    }
});
</script>
</body>
</html>