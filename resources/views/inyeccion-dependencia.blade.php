<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Inyección de Dependencia</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Nunito', sans-serif;
                background-color: #f8f9fa;
            }
            .concept-card {
                margin-bottom: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            .hero-section {
                background-color: #4a6fdc;
                color: white;
                padding: 40px 0;
                margin-bottom: 40px;
            }
            code {
                background-color: #f1f1f1;
                padding: 2px 5px;
                border-radius: 4px;
            }
            pre {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                border: 1px solid #e9ecef;
            }
            .diagram {
                max-width: 100%;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <div class="hero-section">
            <div class="container">
                <h1 class="display-4">Inyección de Dependencia</h1>
                <p class="lead">Un patrón de diseño que implementa la inversión de control para resolver dependencias</p>
                <a href="/" class="btn btn-light mt-3">Volver al inicio</a>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">¿Qué es la Inyección de Dependencia?</h2>
                            <p class="card-text">La inyección de dependencia es un patrón de diseño que permite eliminar las dependencias hardcodeadas y hace posible cambiar las dependencias, ya sea en tiempo de ejecución o en tiempo de compilación.</p>
                            
                            <p>Este patrón implementa el principio de inversión de dependencias (la D de SOLID) y ayuda a lograr un bajo acoplamiento entre componentes.</p>
                            
                            <h5>Beneficios de la Inyección de Dependencia:</h5>
                            <ul>
                                <li>Reduce el acoplamiento entre clases</li>
                                <li>Facilita las pruebas unitarias mediante el uso de mocks o stubs</li>
                                <li>Mejora la modularidad del código</li>
                                <li>Facilita la extensión y mantenimiento del código</li>
                                <li>Permite cambiar implementaciones sin modificar el código cliente</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">Tipos de Inyección de Dependencia</h2>
                            
                            <h5>1. Inyección por Constructor</h5>
                            <p>Las dependencias se proporcionan a través del constructor de la clase.</p>
                            <pre><code>class ServicioUsuario {
    private $repositorio;
    
    public function __construct(RepositorioUsuario $repositorio) {
        $this->repositorio = $repositorio; // Inyección por constructor
    }
    
    public function obtenerUsuario($id) {
        return $this->repositorio->encontrarPorId($id);
    }
}</code></pre>
                            
                            <h5>2. Inyección por Setter</h5>
                            <p>Las dependencias se proporcionan a través de métodos setter.</p>
                            <pre><code>class ServicioUsuario {
    private $repositorio;
    
    public function setRepositorio(RepositorioUsuario $repositorio) {
        $this->repositorio = $repositorio; // Inyección por setter
    }
    
    public function obtenerUsuario($id) {
        return $this->repositorio->encontrarPorId($id);
    }
}</code></pre>
                            
                            <h5>3. Inyección por Interfaz</h5>
                            <p>Las dependencias se proporcionan a través de métodos definidos en una interfaz que la clase implementa.</p>
                            <pre><code>interface RepositorioAware {
    public function setRepositorio(Repositorio $repositorio);
}

class ServicioUsuario implements RepositorioAware {
    private $repositorio;
    
    public function setRepositorio(Repositorio $repositorio) {
        $this->repositorio = $repositorio; // Inyección por interfaz
    }
    
    public function obtenerUsuario($id) {
        return $this->repositorio->encontrarPorId($id);
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">Contenedores de Inyección de Dependencia</h2>
                            <p class="card-text">Los contenedores de inyección de dependencia (DI Containers) son componentes de software que gestionan la creación y el ciclo de vida de los objetos y sus dependencias.</p>
                            
                            <h5>Características de los Contenedores DI:</h5>
                            <ul>
                                <li>Registro de dependencias</li>
                                <li>Resolución automática de dependencias</li>
                                <li>Gestión del ciclo de vida de los objetos (singleton, transient, etc.)</li>
                                <li>Configuración mediante código o archivos de configuración</li>
                            </ul>
                            
                            <h5>Ejemplo de Contenedor DI en Laravel:</h5>
                            <p>Laravel utiliza un contenedor de servicios para gestionar las dependencias de clases. Aquí hay un ejemplo de cómo se registra y resuelve una dependencia:</p>
                            
                            <pre><code>// Registrar una implementación en el contenedor
app()->bind('App\Contracts\RepositorioUsuario', 'App\Repositories\EloquentRepositorioUsuario');

// O usando una función de fábrica
app()->bind('servicio.usuario', function ($app) {
    return new ServicioUsuario(
        $app->make('App\Contracts\RepositorioUsuario')
    );
});

// Resolver desde el contenedor
$servicio = app()->make('servicio.usuario');

// Inyección automática en constructores de controladores
class UsuarioController extends Controller {
    private $servicio;
    
    public function __construct(ServicioUsuario $servicio) {
        $this->servicio = $servicio; // Laravel inyecta automáticamente
    }
    
    public function show($id) {
        return $this->servicio->obtenerUsuario($id);
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">Ejemplo Práctico: Sin vs Con Inyección de Dependencia</h2>
                            
                            <h5>Sin Inyección de Dependencia:</h5>
                            <pre><code>class ServicioNotificacion {
    public function enviarNotificacion($usuario, $mensaje) {
        $email = new ServicioEmail(); // Dependencia hardcodeada
        $email->enviar($usuario->email, $mensaje);
    }
}

// Uso
$servicio = new ServicioNotificacion();
$servicio->enviarNotificacion($usuario, "Hola mundo");

// Problemas:
// 1. No podemos cambiar fácilmente a otro método de notificación (SMS, push, etc.)
// 2. Difícil de probar - no podemos mockear ServicioEmail
// 3. Alto acoplamiento entre ServicioNotificacion y ServicioEmail</code></pre>
                            
                            <h5>Con Inyección de Dependencia:</h5>
                            <pre><code>interface Notificador {
    public function enviar($destinatario, $mensaje);
}

class NotificadorEmail implements Notificador {
    public function enviar($destinatario, $mensaje) {
        // Lógica para enviar email
    }
}

class NotificadorSMS implements Notificador {
    public function enviar($destinatario, $mensaje) {
        // Lógica para enviar SMS
    }
}

class ServicioNotificacion {
    private $notificador;
    
    public function __construct(Notificador $notificador) {
        $this->notificador = $notificador; // Inyección de dependencia
    }
    
    public function enviarNotificacion($usuario, $mensaje) {
        $this->notificador->enviar($usuario->contacto, $mensaje);
    }
}

// Uso
$emailNotificador = new NotificadorEmail();
$servicio = new ServicioNotificacion($emailNotificador);
$servicio->enviarNotificacion($usuario, "Hola mundo");

// Si queremos cambiar a SMS:
$smsNotificador = new NotificadorSMS();
$servicio = new ServicioNotificacion($smsNotificador);
$servicio->enviarNotificacion($usuario, "Hola mundo");

// Beneficios:
// 1. Podemos cambiar fácilmente el método de notificación
// 2. Fácil de probar - podemos mockear la interfaz Notificador
// 3. Bajo acoplamiento - ServicioNotificacion no depende de una implementación específica</code></pre>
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