<?php
// procesar.php - Procesa todas las acciones del CRUD
require_once 'config.php';

// Verificar que se envió una acción
if(!isset($_POST['accion'])) {
    header("Location: index.php");
    exit();
}

$accion = $_POST['accion'];
$empleado_id = intval($_POST['empleado_id'] ?? 0);

switch($accion) {
    case 'guardar':
        // Validar datos
        $datos = [
            'id' => $empleado_id,
            'nombre' => trim($_POST['nombre']),
            'apellido' => trim($_POST['apellido']),
            'cargo' => trim($_POST['cargo']),
            'salario' => floatval($_POST['salario']),
            'fecha_ingreso' => $_POST['fecha_ingreso'],
            'departamento' => $_POST['departamento']
        ];
        
        // Validaciones
        $errores = [];
        
        if(empty($datos['nombre'])) $errores[] = "El nombre es obligatorio";
        if(empty($datos['apellido'])) $errores[] = "El apellido es obligatorio";
        if(empty($datos['cargo'])) $errores[] = "El cargo es obligatorio";
        if($datos['salario'] <= 0) $errores[] = "El salario debe ser mayor a 0";
        if(empty($datos['departamento'])) $errores[] = "Seleccione un departamento";
        
        if(!empty($errores)) {
            $_SESSION['mensaje'] = "❌ " . implode("<br>❌ ", $errores);
            $_SESSION['tipo_mensaje'] = "error";
            
            // Mantener datos en formulario
            foreach($datos as $key => $value) {
                $_SESSION['form_data'][$key] = $value;
            }
            header("Location: index.php" . ($empleado_id ? "?editar=$empleado_id" : ""));
            exit();
        }
        
        // Guardar en base de datos
        if(guardarEmpleado($datos)) {
            // Limpiar datos del formulario después de guardar exitosamente
            unset($_SESSION['form_data']);
        } else {
            // Mantener datos si hay error
            foreach($datos as $key => $value) {
                $_SESSION['form_data'][$key] = $value;
            }
        }
        break;
        
    case 'eliminar':
        eliminarEmpleado($empleado_id);
        break;
}

// Redirigir al index
header("Location: index.php");
exit();
?>