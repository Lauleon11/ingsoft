<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Acoplamiento y Cohesión</title>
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
            .comparison-table {
                margin-top: 20px;
            }
            .comparison-table th, .comparison-table td {
                padding: 12px 15px;
            }
        </style>
    </head>
    <body>
        <div class="hero-section">
            <div class="container">
                <h1 class="display-4">Acoplamiento y Cohesión</h1>
                <p class="lead">Principios fundamentales para el diseño de componentes de software</p>
                <a href="/" class="btn btn-light mt-3">Volver al inicio</a>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">¿Qué es el Acoplamiento?</h2>
                            <p class="card-text">El acoplamiento se refiere al grado de dependencia entre módulos o componentes de software. Un bajo acoplamiento indica que un módulo es independiente de otros módulos.</p>
                            
                            <h5>Tipos de Acoplamiento (de menor a mayor):</h5>
                            <ul>
                                <li><strong>Acoplamiento de datos:</strong> Los módulos comparten datos a través de parámetros.</li>
                                <li><strong>Acoplamiento de estampado:</strong> Los módulos comparten estructuras de datos complejas.</li>
                                <li><strong>Acoplamiento de control:</strong> Un módulo controla el flujo de otro módulo.</li>
                                <li><strong>Acoplamiento externo:</strong> Los módulos dependen de protocolos, formatos o interfaces externas.</li>
                                <li><strong>Acoplamiento común:</strong> Los módulos comparten datos globales.</li>
                                <li><strong>Acoplamiento de contenido:</strong> Un módulo modifica o depende del funcionamiento interno de otro módulo.</li>
                            </ul>
                            
                            <h5>Ejemplo de Alto Acoplamiento:</h5>
                            <pre><code>class BaseDeDatos {
    public function conectar() {
        // Lógica de conexión
    }
    
    public function ejecutarConsulta($sql) {
        // Ejecutar consulta SQL
    }
}

class Usuario {
    private $db;
    
    public function __construct() {
        $this->db = new BaseDeDatos(); // Alto acoplamiento - dependencia directa
    }
    
    public function guardar($datos) {
        $this->db->conectar();
        $sql = "INSERT INTO usuarios...";
        $this->db->ejecutarConsulta($sql);
    }
}</code></pre>

                            <h5>Ejemplo de Bajo Acoplamiento:</h5>
                            <pre><code>interface ConexionBD {
    public function conectar();
    public function ejecutarConsulta($sql);
}

class MySQLConexion implements ConexionBD {
    public function conectar() {
        // Lógica de conexión MySQL
    }
    
    public function ejecutarConsulta($sql) {
        // Ejecutar consulta en MySQL
    }
}

class Usuario {
    private $db;
    
    public function __construct(ConexionBD $db) {
        $this->db = $db; // Bajo acoplamiento - inyección de dependencia
    }
    
    public function guardar($datos) {
        $this->db->conectar();
        $sql = "INSERT INTO usuarios...";
        $this->db->ejecutarConsulta($sql);
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">¿Qué es la Cohesión?</h2>
                            <p class="card-text">La cohesión se refiere al grado en que los elementos dentro de un módulo pertenecen juntos. Una alta cohesión indica que los elementos de un módulo están estrechamente relacionados y enfocados en una sola tarea.</p>
                            
                            <h5>Tipos de Cohesión (de mayor a menor):</h5>
                            <ul>
                                <li><strong>Cohesión funcional:</strong> Todos los elementos contribuyen a una única tarea bien definida.</li>
                                <li><strong>Cohesión secuencial:</strong> La salida de una parte sirve como entrada para otra parte.</li>
                                <li><strong>Cohesión comunicacional:</strong> Las partes operan sobre los mismos datos.</li>
                                <li><strong>Cohesión procedimental:</strong> Las partes siguen una secuencia específica de ejecución.</li>
                                <li><strong>Cohesión temporal:</strong> Las partes se ejecutan en el mismo momento.</li>
                                <li><strong>Cohesión lógica:</strong> Las partes están lógicamente relacionadas pero realizan funciones diferentes.</li>
                                <li><strong>Cohesión coincidente:</strong> Las partes no tienen relación significativa entre sí.</li>
                            </ul>
                            
                            <h5>Ejemplo de Baja Cohesión:</h5>
                            <pre><code>class Utilidades {
    public function calcularImpuestos($monto) {
        // Lógica para calcular impuestos
    }
    
    public function enviarEmail($destinatario, $mensaje) {
        // Lógica para enviar email
    }
    
    public function convertirMoneda($cantidad, $de, $a) {
        // Lógica para convertir moneda
    }
    
    public function validarDNI($dni) {
        // Lógica para validar DNI
    }
}</code></pre>

                            <h5>Ejemplo de Alta Cohesión:</h5>
                            <pre><code>class CalculadoraImpuestos {
    public function calcularIVA($monto) {
        // Lógica para calcular IVA
    }
    
    public function calcularISR($monto) {
        // Lógica para calcular ISR
    }
    
    public function calcularImpuestoTotal($monto) {
        // Lógica para calcular impuesto total
    }
}

class ServicioEmail {
    public function enviarEmail($destinatario, $mensaje) {
        // Lógica para enviar email
    }
    
    public function verificarDireccion($email) {
        // Lógica para verificar dirección de email
    }
}</code></pre>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12 mb-4">
                    <div class="concept-card card">
                        <div class="card-body">
                            <h2 class="card-title">Relación entre Acoplamiento y Cohesión</h2>
                            <p class="card-text">El objetivo del buen diseño de software es lograr <strong>bajo acoplamiento</strong> y <strong>alta cohesión</strong>.</p>
                            
                            <table class="table table-bordered comparison-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Característica</th>
                                        <th>Bajo Acoplamiento</th>
                                        <th>Alta Cohesión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Beneficios</td>
                                        <td>
                                            <ul>
                                                <li>Mayor reutilización</li>
                                                <li>Facilidad de mantenimiento</li>
                                                <li>Cambios localizados</li>
                                                <li>Facilidad para pruebas unitarias</li>
                                            </ul>
                                        </td>
                                        <td>
                                            <ul>
                                                <li>Mayor comprensibilidad</li>
                                                <li>Mayor mantenibilidad</li>
                                                <li>Mayor robustez</li>
                                                <li>Mayor reutilización</li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Técnicas para lograrlo</td>
                                        <td>
                                            <ul>
                                                <li>Inyección de dependencias</li>
                                                <li>Uso de interfaces</li>
                                                <li>Inversión de control</li>
                                                <li>Patrones de diseño (Factory, Strategy)</li>
                                            </ul>
                                        </td>
                                        <td>
                                            <ul>
                                                <li>Principio de Responsabilidad Única</li>
                                                <li>Encapsulamiento</li>
                                                <li>Organización por funcionalidad</li>
                                                <li>Refactorización constante</li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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