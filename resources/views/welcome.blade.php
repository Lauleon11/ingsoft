<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ingeniería de Software - Principios de Diseño</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Nunito', sans-serif;
                background-color: #f8f9fa;
            }
            .card {
                transition: transform 0.3s;
                margin-bottom: 20px;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            .card:hover {
                transform: translateY(-5px);
            }
            .hero-section {
                background-color: #4a6fdc;
                color: white;
                padding: 60px 0;
                margin-bottom: 40px;
            }
        </style>
    </head>
    <body>
        <div class="hero-section">
            <div class="container text-center">
                <h1 class="display-4">Principios de Diseño en Ingeniería de Software</h1>
                <p class="lead">¿Qué te gustaría aprender hoy?</p>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title">Principios SOLID</h3>
                            <p class="card-text">Aprende sobre los 5 principios fundamentales para crear software mantenible y escalable.</p>
                            <a href="/solid" class="btn btn-primary">Explorar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title">Acoplamiento y Cohesión</h3>
                            <p class="card-text">Descubre cómo diseñar componentes con bajo acoplamiento y alta cohesión.</p>
                            <a href="/acoplamiento-cohesion" class="btn btn-primary">Explorar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title">Inyección de Dependencia</h3>
                            <p class="card-text">Comprende cómo implementar la inyección de dependencia para crear código más flexible.</p>
                            <a href="/inyeccion-dependencia" class="btn btn-primary">Explorar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-light text-center text-muted py-4 mt-5">
            <div class="container">
                <p>Ingeniería de Software - Principios de Diseño © {{ date('Y') }}</p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>