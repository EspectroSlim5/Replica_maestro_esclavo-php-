<?php
// config.php - Configuración de conexión

// Configuración de conexión MySQL - AJUSTA ESTAS IPs
define('DB_HOST', '192.168.100.20');    // IP del MAESTRO
define('DB_USER', 'app_web');            // Usuario MySQL
define('DB_PASS', '172542Mk');           // Contraseña MySQL  
define('DB_NAME', 'empresa_db');         // Nombre de la base

// Determinar IP del servidor actual
$server_ip = $_SERVER['SERVER_ADDR'] ?? $_SERVER['LOCAL_ADDR'] ?? gethostbyname(gethostname());
$es_master = ($server_ip == '192.168.100.20');

// Para mostrar en interfaz
$server_type = $es_master ? 'MAESTRO' : 'ESCLAVO';
$server_role = $es_master ? '(Escritura)' : '(Lectura)';

// Iniciar sesión para mensajes
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Crear conexión
function conectarMySQL() {
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("<div style='color: red; padding: 20px; border: 2px solid red; margin: 20px; max-width: 600px;'>
            <h3>⚠️ ERROR DE CONEXIÓN MYSQL</h3>
            <p><strong>Mensaje:</strong> {$conn->connect_error}</p>
            <p><strong>Detalles:</strong> " . DB_HOST . " | " . DB_USER . " | " . DB_NAME . "</p>
            <p><strong>Verifica:</strong></p>
            <ol>
                <li>MySQL está corriendo en " . DB_HOST . "</li>
                <li>Usuario '" . DB_USER . "' existe</li>
                <li>Base 'empresa_db' existe</li>
                <li>Contraseña es correcta</li>
                <li>Firewall permite puerto 3306</li>
            </ol>
            </div>");
    }
    
    $conn->set_charset("utf8");
    return $conn;
}

// Función para obtener empleados
function obtenerEmpleados($buscar = '') {
    $conn = conectarMySQL();
    $empleados = [];
    
    $sql = "SELECT id, nombre, apellido, cargo, salario, 
           DATE_FORMAT(fecha_ingreso, '%d/%m/%Y') as fecha_ingreso, 
           departamento FROM empleados";
    
    if(!empty($buscar)) {
        $sql .= " WHERE nombre LIKE ? OR apellido LIKE ? OR cargo LIKE ? OR departamento LIKE ?";
        $stmt = $conn->prepare($sql);
        $param = "%$buscar%";
        $stmt->bind_param("ssss", $param, $param, $param, $param);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql .= " ORDER BY id DESC";
        $result = $conn->query($sql);
    }
    
    while($row = $result->fetch_assoc()) {
        $empleados[] = $row;
    }
    
    $conn->close();
    return $empleados;
}

// Función para obtener un empleado específico
function obtenerEmpleado($id) {
    $conn = conectarMySQL();
    $sql = "SELECT * FROM empleados WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $empleado = $result->fetch_assoc();
    $conn->close();
    return $empleado;
}

// Función para guardar empleado
function guardarEmpleado($datos) {
    $conn = conectarMySQL();
    
    if($datos['id'] > 0) {
        // UPDATE
        $sql = "UPDATE empleados SET nombre=?, apellido=?, cargo=?, 
                salario=?, fecha_ingreso=?, departamento=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdssi", 
            $datos['nombre'],
            $datos['apellido'],
            $datos['cargo'],
            $datos['salario'],
            $datos['fecha_ingreso'],
            $datos['departamento'],
            $datos['id']
        );
        $accion = "actualizado";
    } else {
        // INSERT
        $sql = "INSERT INTO empleados (nombre, apellido, cargo, salario, 
                fecha_ingreso, departamento) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdss",
            $datos['nombre'],
            $datos['apellido'],
            $datos['cargo'],
            $datos['salario'],
            $datos['fecha_ingreso'],
            $datos['departamento']
        );
        $accion = "guardado";
    }
    
    $resultado = $stmt->execute();
    
    if($resultado) {
        $_SESSION['mensaje'] = "✅ Empleado $accion correctamente";
        $_SESSION['tipo_mensaje'] = "success";
        $_SESSION['ultimo_id'] = $conn->insert_id;
    } else {
        $_SESSION['mensaje'] = "❌ Error: " . $stmt->error;
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    $conn->close();
    return $resultado;
}

// Función para eliminar empleado
function eliminarEmpleado($id) {
    $conn = conectarMySQL();
    $sql = "DELETE FROM empleados WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $resultado = $stmt->execute();
    
    if($resultado) {
        $_SESSION['mensaje'] = "✅ Empleado eliminado correctamente";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "❌ Error al eliminar: " . $stmt->error;
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    $conn->close();
    return $resultado;
}

// Función para obtener estadísticas
function obtenerEstadisticas() {
    $conn = conectarMySQL();
    $sql = "SELECT COUNT(*) as total, 
           COALESCE(AVG(salario), 0) as promedio,
           COUNT(DISTINCT departamento) as departamentos,
           SUM(salario) as total_salarios FROM empleados";
    
    $result = $conn->query($sql);
    $estadisticas = $result->fetch_assoc();
    $conn->close();
    
    return $estadisticas;
}

// Función para obtener empleado para editar
function cargarParaEditar($id) {
    $empleado = obtenerEmpleado($id);
    if($empleado) {
        $_SESSION['empleado_editar'] = $empleado;
        return true;
    }
    return false;
}
?>