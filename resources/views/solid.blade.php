<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Principios SOLID</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Nunito', sans-serif;
                background-color: #f8f9fa;
            }
            .principle-card {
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
        </style>
    </head>
    <body>
        <div class="hero-section">
            <div class="container">
                <h1 class="display-4">Principios SOLID</h1>
                <p class="lead">Los 5 principios fundamentales para crear software mantenible y escalable</p>
                <a href="/" class="btn btn-light mt-3">Volver al inicio</a>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="principle-card card">
                        <div class="card-body">
                            <h2 class="card-title">S - Principio de Responsabilidad Única (SRP)</h2>
                            <p class="card-text">"Una clase debe tener una, y solo una, razón para cambiar".</p>
                            
                            <h5>Explicación:</h5>
                            <p>Este principio establece que cada clase debe tener una única responsabilidad o propósito. Si una clase tiene múltiples responsabilidades, se vuelve acoplada. Un cambio en una responsabilidad puede afectar o dañar la capacidad de la clase para cumplir con las otras.</p>
                            
                            <h5>Ejemplo:</h5>
                            <pre><code>// Mal ejemplo - Clase con múltiples responsabilidades
class Usuario {
    public function guardarUsuario($datos) {
        // Lógica para guardar en la base de datos
    }
    
    public function enviarEmail($mensaje) {
        // Lógica para enviar correo
    }
    
    public function generarReporte() {
        // Lógica para generar reportes
    }
}

// Buen ejemplo - Clases con responsabilidad única
class UsuarioRepository {
    public function guardarUsuario($datos) {
        // Lógica para guardar en la base de datos
    }
}

class EmailService {
    public function enviarEmail($mensaje) {
        // Lógica para enviar correo
    }
}

class ReporteService {
    public function generarReporte() {
        // Lógica para generar reportes
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="principle-card card">
                        <div class="card-body">
                            <h2 class="card-title">O - Principio de Abierto/Cerrado (OCP)</h2>
                            <p class="card-text">"Las entidades de software deben estar abiertas para su extensión, pero cerradas para su modificación".</p>
                            
                            <h5>Explicación:</h5>
                            <p>Este principio establece que deberías poder extender el comportamiento de una clase sin modificar su código. Esto se logra generalmente a través de la herencia o la implementación de interfaces.</p>
                            
                            <h5>Ejemplo:</h5>
                            <pre><code>// Mal ejemplo - Violación del OCP
class CalculadoraArea {
    public function calcularArea($figuras) {
        $area = 0;
        foreach ($figuras as $figura) {
            if ($figura->tipo == 'circulo') {
                $area += 3.14 * $figura->radio * $figura->radio;
            } else if ($figura->tipo == 'rectangulo') {
                $area += $figura->ancho * $figura->alto;
            }
            // Si añadimos un nuevo tipo de figura, tendríamos que modificar esta clase
        }
        return $area;
    }
}

// Buen ejemplo - Cumpliendo con OCP
interface Figura {
    public function calcularArea();
}

class Circulo implements Figura {
    private $radio;
    
    public function __construct($radio) {
        $this->radio = $radio;
    }
    
    public function calcularArea() {
        return 3.14 * $this->radio * $this->radio;
    }
}

class Rectangulo implements Figura {
    private $ancho;
    private $alto;
    
    public function __construct($ancho, $alto) {
        $this->ancho = $ancho;
        $this->alto = $alto;
    }
    
    public function calcularArea() {
        return $this->ancho * $this->alto;
    }
}

class CalculadoraArea {
    public function calcularArea($figuras) {
        $area = 0;
        foreach ($figuras as $figura) {
            $area += $figura->calcularArea();
        }
        return $area;
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="principle-card card">
                        <div class="card-body">
                            <h2 class="card-title">L - Principio de Sustitución de Liskov (LSP)</h2>
                            <p class="card-text">"Las clases derivadas deben poder sustituir a sus clases base sin alterar el comportamiento esperado".</p>
                            
                            <h5>Explicación:</h5>
                            <p>Este principio establece que los objetos de una superclase deberían poder ser reemplazados por objetos de una subclase sin afectar la funcionalidad del programa. Esto significa que una subclase debe comportarse de manera que no sorprenda a los usuarios de la superclase.</p>
                            
                            <h5>Ejemplo:</h5>
                            <pre><code>// Mal ejemplo - Violación del LSP
class Rectangulo {
    protected $ancho;
    protected $alto;
    
    public function setAncho($ancho) {
        $this->ancho = $ancho;
    }
    
    public function setAlto($alto) {
        $this->alto = $alto;
    }
    
    public function getArea() {
        return $this->ancho * $this->alto;
    }
}

class Cuadrado extends Rectangulo {
    // Un cuadrado siempre tiene lados iguales
    public function setAncho($ancho) {
        $this->ancho = $ancho;
        $this->alto = $ancho; // Esto viola LSP
    }
    
    public function setAlto($alto) {
        $this->alto = $alto;
        $this->ancho = $alto; // Esto viola LSP
    }
}

// Buen ejemplo - Cumpliendo con LSP
interface Forma {
    public function getArea();
}

class Rectangulo implements Forma {
    protected $ancho;
    protected $alto;
    
    public function __construct($ancho, $alto) {
        $this->ancho = $ancho;
        $this->alto = $alto;
    }
    
    public function getArea() {
        return $this->ancho * $this->alto;
    }
}

class Cuadrado implements Forma {
    protected $lado;
    
    public function __construct($lado) {
        $this->lado = $lado;
    }
    
    public function getArea() {
        return $this->lado * $this->lado;
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="principle-card card">
                        <div class="card-body">
                            <h2 class="card-title">I - Principio de Segregación de Interfaces (ISP)</h2>
                            <p class="card-text">"Los clientes no deberían verse forzados a depender de interfaces que no utilizan".</p>
                            
                            <h5>Explicación:</h5>
                            <p>Este principio establece que es mejor tener muchas interfaces específicas que una interfaz de propósito general. Las clases no deberían verse obligadas a implementar métodos que no utilizan.</p>
                            
                            <h5>Ejemplo:</h5>
                            <pre><code>// Mal ejemplo - Violación del ISP
interface Trabajador {
    public function trabajar();
    public function comer();
    public function dormir();
}

class Humano implements Trabajador {
    public function trabajar() {
        // Implementación
    }
    
    public function comer() {
        // Implementación
    }
    
    public function dormir() {
        // Implementación
    }
}

class Robot implements Trabajador {
    public function trabajar() {
        // Implementación
    }
    
    public function comer() {
        // Los robots no comen, pero deben implementar este método
        throw new Exception("Los robots no comen");
    }
    
    public function dormir() {
        // Los robots no duermen, pero deben implementar este método
        throw new Exception("Los robots no duermen");
    }
}

// Buen ejemplo - Cumpliendo con ISP
interface Trabajable {
    public function trabajar();
}

interface Comible {
    public function comer();
}

interface Dormible {
    public function dormir();
}

class Humano implements Trabajable, Comible, Dormible {
    public function trabajar() {
        // Implementación
    }
    
    public function comer() {
        // Implementación
    }
    
    public function dormir() {
        // Implementación
    }
}

class Robot implements Trabajable {
    public function trabajar() {
        // Implementación
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="principle-card card">
                        <div class="card-body">
                            <h2 class="card-title">D - Principio de Inversión de Dependencias (DIP)</h2>
                            <p class="card-text">"Los módulos de alto nivel no deberían depender de módulos de bajo nivel. Ambos deberían depender de abstracciones. Las abstracciones no deberían depender de los detalles. Los detalles deberían depender de las abstracciones".</p>
                            
                            <h5>Explicación:</h5>
                            <p>Este principio busca reducir el acoplamiento entre módulos de software. Sugiere que los componentes de alto nivel no deberían depender de componentes de bajo nivel, sino que ambos deberían depender de abstracciones.</p>
                            
                            <h5>Ejemplo:</h5>
                            <pre><code>// Mal ejemplo - Violación del DIP
class NotificacionEmail {
    public function enviar($mensaje) {
        // Lógica para enviar email
    }
}

class ServicioNotificacion {
    private $notificador;
    
    public function __construct() {
        $this->notificador = new NotificacionEmail(); // Dependencia directa
    }
    
    public function notificar($mensaje) {
        $this->notificador->enviar($mensaje);
    }
}

// Buen ejemplo - Cumpliendo con DIP
interface Notificador {
    public function enviar($mensaje);
}

class NotificacionEmail implements Notificador {
    public function enviar($mensaje) {
        // Lógica para enviar email
    }
}

class NotificacionSMS implements Notificador {
    public function enviar($mensaje) {
        // Lógica para enviar SMS
    }
}

class ServicioNotificacion {
    private $notificador;
    
    public function __construct(Notificador $notificador) {
        $this->notificador = $notificador; // Inyección de dependencia
    }
    
    public function notificar($mensaje) {
        $this->notificador->enviar($mensaje);
    }
}</code></pre>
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