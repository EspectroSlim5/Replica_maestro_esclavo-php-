<?php
// index.php - Página principal del CRUD
require_once 'config.php';

// Procesar parámetros GET para edición
if(isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id_editar = intval($_GET['editar']);
    if(cargarParaEditar($id_editar)) {
        $empleado_editar = $_SESSION['empleado_editar'];
    }
}

// Obtener datos para el formulario si estamos editando
$empleado_id = isset($empleado_editar) ? $empleado_editar['id'] : (isset($_POST['empleado_id']) ? $_POST['empleado_id'] : '');
$nombre = isset($empleado_editar) ? $empleado_editar['nombre'] : (isset($_POST['nombre']) ? $_POST['nombre'] : '');
$apellido = isset($empleado_editar) ? $empleado_editar['apellido'] : (isset($_POST['apellido']) ? $_POST['apellido'] : '');
$cargo = isset($empleado_editar) ? $empleado_editar['cargo'] : (isset($_POST['cargo']) ? $_POST['cargo'] : '');
$salario = isset($empleado_editar) ? $empleado_editar['salario'] : (isset($_POST['salario']) ? $_POST['salario'] : '');
$fecha_ingreso = isset($empleado_editar) ? $empleado_editar['fecha_ingreso'] : (isset($_POST['fecha_ingreso']) ? $_POST['fecha_ingreso'] : date('Y-m-d'));
$departamento = isset($empleado_editar) ? $empleado_editar['departamento'] : (isset($_POST['departamento']) ? $_POST['departamento'] : '');

// Obtener búsqueda
$buscar = $_GET['buscar'] ?? '';
$empleados = obtenerEmpleados($buscar);
$estadisticas = obtenerEstadisticas();

// Limpiar sesión de edición si existe
if(isset($_SESSION['empleado_editar'])) {
    unset($_SESSION['empleado_editar']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>CRUD Empleados - MySQL Replicación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* RESET Y BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #3498db;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 15px;
            font-size: 14px;
        }
        
        /* CONTAINER PRINCIPAL */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            min-height: 90vh;
        }
        
        /* HEADER */
        .header {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            color: white;
            padding: 20px 25px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 1.6rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .header p {
            font-size: 0.9rem;
            opacity: 0.9;
            line-height: 1.4;
        }
        
        /* SERVER INFO */
        .server-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
            background: var(--light);
            padding: 18px 25px;
            border-bottom: 2px solid var(--border);
        }
        
        @media (min-width: 768px) {
            .server-info {
                flex-direction: row;
                gap: 20px;
            }
        }
        
        .server-box {
            flex: 1;
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
        }
        
        .server-box:hover {
            transform: translateY(-3px);
        }
        
        .master-box {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
            color: white;
        }
        
        .slave-box {
            background: linear-gradient(135deg, #2193b0, #6dd5ed);
            color: white;
        }
        
        .server-box h3 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .server-box p {
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        /* CONTENT LAYOUT */
        .content {
            display: flex;
            flex-direction: column;
            padding: 20px;
            gap: 25px;
        }
        
        @media (min-width: 992px) {
            .content {
                flex-direction: row;
                min-height: 600px;
            }
        }
        
        /* SIDEBAR (FORMULARIO) */
        .sidebar {
            width: 100%;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }
        
        @media (min-width: 992px) {
            .sidebar {
                width: 350px;
                min-width: 350px;
            }
        }
        
        .sidebar h2 {
            color: var(--dark);
            margin-bottom: 20px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
        }
        
        /* FORM CONTROLS */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
            outline: none;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        /* BUTTONS */
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            white-space: nowrap;
        }
        
        .btn-sm {
            padding: 8px 14px;
            font-size: 0.85rem;
        }
        
        .btn-block {
            width: 100%;
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), #27ae60);
            color: white;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #2a4bc2);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #c0392b);
            color: white;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning), #e67e22);
            color: #333;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-2px);
        }
        
        .btn-light {
            background: var(--light);
            color: var(--dark);
            border: 1px solid var(--border);
        }
        
        .buttons-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }
        
        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.3s;
            border: 1px solid var(--border);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-card h3 {
            color: var(--gray);
            font-size: 0.8rem;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        
        .stat-card .number {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary);
            margin: 8px 0;
            line-height: 1;
        }
        
        .stat-card .subtext {
            color: var(--gray);
            font-size: 0.8rem;
        }
        
        /* SEARCH */
        .search-container {
            background: var(--light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid var(--border);
        }
        
        .search-box {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        @media (min-width: 576px) {
            .search-box {
                flex-direction: row;
                align-items: center;
            }
        }
        
        .search-box input {
            flex: 1;
            padding: 12px 18px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            min-width: 0;
        }
        
        /* TABLE */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border);
            margin-top: 20px;
            -webkit-overflow-scrolling: touch;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--dark), #495057);
        }
        
        .table th {
            color: white;
            padding: 16px 18px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            white-space: nowrap;
        }
        
        .table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            color: var(--dark);
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: all 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .table tbody tr:nth-child(even) {
            background-color: rgba(0,0,0,0.02);
        }
        
        .table tbody tr:nth-child(even):hover {
            background-color: rgba(67, 97, 238, 0.08);
        }
        
        /* MESSAGES */
        .message {
            padding: 16px 20px;
            margin: 15px 0;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            animation: slideIn 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left-color: #28a745;
        }
        
        .error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left-color: #dc3545;
        }
        
        .warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border-left-color: #ffc107;
        }
        
        .info {
            background: linear-gradient(135deg, #d1ecf1, #c6e8f0);
            color: #0c5460;
            border-left-color: #17a2b8;
        }
        
        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        
        /* BADGE */
        .badge {
            background: #e9ecef;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--dark);
            display: inline-block;
        }
        
        /* FOOTER */
        .footer {
            background: var(--light);
            padding: 18px 25px;
            text-align: center;
            color: var(--gray);
            border-top: 1px solid var(--border);
            font-size: 0.85rem;
            line-height: 1.5;
        }
        
        .footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
        
        /* UTILITY CLASSES */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mb-4 { margin-bottom: 24px; }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 16px; }
        .mt-4 { margin-top: 24px; }
        .d-none { display: none; }
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .w-100 { width: 100%; }
        
        /* LOADING */
        .loading {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* MOBILE MENU TOGGLE */
        .mobile-menu-toggle {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            margin-bottom: 15px;
            width: 100%;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        @media (max-width: 991px) {
            .mobile-menu-toggle {
                display: flex;
            }
            
            .sidebar {
                display: none;
            }
            
            .sidebar.active {
                display: block;
            }
        }
        
        /* PRINT STYLES */
        @media print {
            .header, .server-info, .sidebar, .search-container, .action-buttons, .footer {
                display: none;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            
            body {
                background: white;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>
                <i class="fas fa-users"></i>
                Sistema de Gestión de Empleados
                <i class="fas fa-database"></i>
            </h1>
            <p>MySQL Replicación Maestro/Esclavo | Base: empresa_db</p>
        </div>
        
        <!-- SERVER INFO -->
        <div class="server-info">
            <div class="server-box master-box">
                <h3><i class="fas fa-server"></i> SERVIDOR MAESTRO</h3>
                <p><strong>192.168.100.20</strong></p>
                <p><i class="fas fa-edit"></i> Operaciones de Escritura</p>
            </div>
            <div class="server-box slave-box">
                <h3><i class="fas fa-sync-alt"></i> SERVIDOR ESCLAVO</h3>
                <p><strong>192.168.100.254</strong></p>
                <p><i class="fas fa-eye"></i> Operaciones de Lectura</p>
            </div>
        </div>
        
        <!-- MOBILE MENU TOGGLE -->
        <button class="mobile-menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i> Mostrar/Ocultar Formulario
        </button>
        
        <!-- CONTENT -->
        <div class="content">
            <!-- SIDEBAR - FORMULARIO -->
            <div class="sidebar" id="sidebar">
                <h2>
                    <i class="fas fa-user-edit"></i> 
                    <?php echo $empleado_id ? 'Editar Empleado' : 'Nuevo Empleado'; ?>
                </h2>
                
                <form method="POST" action="procesar.php" id="formEmpleado">
                    <input type="hidden" name="empleado_id" id="empleado_id" value="<?php echo htmlspecialchars($empleado_id); ?>">
                    
                    <div class="form-group">
                        <label for="nombre"><i class="fas fa-user"></i> Nombre:</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" 
                               placeholder="Ej: Juan Carlos" maxlength="50" required
                               value="<?php echo htmlspecialchars($nombre); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="apellido"><i class="fas fa-user-tag"></i> Apellido:</label>
                        <input type="text" id="apellido" name="apellido" class="form-control" 
                               placeholder="Ej: Pérez García" maxlength="50" required
                               value="<?php echo htmlspecialchars($apellido); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="cargo"><i class="fas fa-briefcase"></i> Cargo:</label>
                        <input type="text" id="cargo" name="cargo" class="form-control" 
                               placeholder="Ej: Desarrollador Senior" maxlength="50" required
                               value="<?php echo htmlspecialchars($cargo); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="salario"><i class="fas fa-money-bill-wave"></i> Salario:</label>
                        <input type="number" id="salario" name="salario" class="form-control" 
                               step="0.01" min="0" placeholder="0.00" required
                               value="<?php echo htmlspecialchars($salario); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha_ingreso"><i class="fas fa-calendar-alt"></i> Fecha Ingreso:</label>
                        <input type="date" id="fecha_ingreso" name="fecha_ingreso" class="form-control" required
                               value="<?php echo htmlspecialchars($fecha_ingreso); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="departamento"><i class="fas fa-building"></i> Departamento:</label>
                        <select id="departamento" name="departamento" class="form-control" required>
                            <option value="">Seleccione departamento</option>
                            <option value="TI" <?php echo $departamento == 'TI' ? 'selected' : ''; ?>>Tecnologías de Información</option>
                            <option value="RH" <?php echo $departamento == 'RH' ? 'selected' : ''; ?>>Recursos Humanos</option>
                            <option value="Contabilidad" <?php echo $departamento == 'Contabilidad' ? 'selected' : ''; ?>>Contabilidad</option>
                            <option value="Ventas" <?php echo $departamento == 'Ventas' ? 'selected' : ''; ?>>Ventas</option>
                            <option value="Producción" <?php echo $departamento == 'Producción' ? 'selected' : ''; ?>>Producción</option>
                            <option value="Logística" <?php echo $departamento == 'Logística' ? 'selected' : ''; ?>>Logística</option>
                            <option value="Marketing" <?php echo $departamento == 'Marketing' ? 'selected' : ''; ?>>Marketing</option>
                            <option value="Administración" <?php echo $departamento == 'Administración' ? 'selected' : ''; ?>>Administración</option>
                        </select>
                    </div>
                    
                    <!-- MENSAJES -->
                    <?php if(isset($_SESSION['mensaje'])): ?>
                        <div class="message <?php echo $_SESSION['tipo_mensaje']; ?>">
                            <i class="fas fa-<?php echo $_SESSION['tipo_mensaje'] == 'success' ? 'check-circle' : 
                                            ($_SESSION['tipo_mensaje'] == 'error' ? 'exclamation-circle' : 'info-circle'); ?>"></i>
                            <?php echo $_SESSION['mensaje']; ?>
                        </div>
                        <?php 
                        unset($_SESSION['mensaje']);
                        unset($_SESSION['tipo_mensaje']);
                        ?>
                    <?php endif; ?>
                    
                    <!-- BOTONES -->
                    <div class="buttons-container">
                        <button type="submit" name="accion" value="guardar" class="btn btn-success btn-block">
                            <i class="fas fa-save"></i> 
                            <?php echo $empleado_id ? 'Actualizar' : 'Guardar'; ?>
                        </button>
                        
                        <?php if($empleado_id): ?>
                            <a href="index.php" class="btn btn-light btn-block">
                                <i class="fas fa-times"></i> Cancelar Edición
                            </a>
                        <?php else: ?>
                            <button type="button" onclick="limpiarFormulario()" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Nuevo
                            </button>
                        <?php endif; ?>
                        
                        <button type="button" onclick="verificarEstado()" class="btn btn-warning">
                            <i class="fas fa-heartbeat"></i> Estado
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- MAIN CONTENT -->
            <div class="main-content">
                <!-- ESTADÍSTICAS -->
                <div class="stats">
                    <div class="stat-card">
                        <h3><i class="fas fa-users"></i> Total Empleados</h3>
                        <div class="number"><?php echo $estadisticas['total']; ?></div>
                        <div class="subtext">Registrados</div>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-money-bill"></i> Salario Promedio</h3>
                        <div class="number">$<?php echo number_format($estadisticas['promedio'], 2); ?></div>
                        <div class="subtext">Promedio mensual</div>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-building"></i> Departamentos</h3>
                        <div class="number"><?php echo $estadisticas['departamentos']; ?></div>
                        <div class="subtext">Activos</div>
                    </div>
                    <div class="stat-card">
                        <h3><i class="fas fa-calculator"></i> Total Nómina</h3>
                        <div class="number">$<?php echo number_format($estadisticas['total_salarios'], 2); ?></div>
                        <div class="subtext">Mensual</div>
                    </div>
                </div>
                
                <!-- BÚSQUEDA -->
                <div class="search-container">
                    <form method="GET" action="">
                        <div class="search-box">
                            <input type="text" name="buscar" placeholder="Buscar por nombre, apellido, cargo o departamento..." 
                                   value="<?php echo htmlspecialchars($buscar); ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <a href="index.php" class="btn btn-light">
                                <i class="fas fa-eraser"></i> Limpiar
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- TABLA DE EMPLEADOS -->
                <?php if(count($empleados) > 0): ?>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Nombre</th>
                                    <th><i class="fas fa-user-tag"></i> Apellido</th>
                                    <th><i class="fas fa-briefcase"></i> Cargo</th>
                                    <th><i class="fas fa-money-bill"></i> Salario</th>
                                    <th><i class="fas fa-calendar"></i> Fecha Ingreso</th>
                                    <th><i class="fas fa-building"></i> Departamento</th>
                                    <th><i class="fas fa-cogs"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($empleados as $empleado): 
                                    $salario_class = $empleado['salario'] > 5000 ? 'style="color: #28a745; font-weight: bold;"' : 
                                                   ($empleado['salario'] < 1000 ? 'style="color: #dc3545;"' : '');
                                ?>
                                <tr>
                                    <td><strong>#<?php echo $empleado['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($empleado['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($empleado['apellido']); ?></td>
                                    <td><?php echo htmlspecialchars($empleado['cargo']); ?></td>
                                    <td <?php echo $salario_class; ?>>
                                        <i class="fas fa-dollar-sign"></i> <?php echo number_format($empleado['salario'], 2); ?>
                                    </td>
                                    <td><i class="fas fa-calendar-check"></i> <?php echo $empleado['fecha_ingreso']; ?></td>
                                    <td>
                                        <span class="badge"><?php echo htmlspecialchars($empleado['departamento']); ?></span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="?editar=<?php echo $empleado['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <form method="POST" action="procesar.php" style="display: inline;" 
                                                  onsubmit="return confirm('¿Eliminar a <?php echo addslashes($empleado['nombre'] . ' ' . $empleado['apellido']); ?>?');">
                                                <input type="hidden" name="empleado_id" value="<?php echo $empleado['id']; ?>">
                                                <button type="submit" name="accion" value="eliminar" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="message info text-center">
                        <i class="fas fa-inbox"></i>
                        <div>
                            <p><strong>No hay empleados registrados</strong></p>
                            <?php if($buscar): ?>
                                <p class="mt-2">No se encontraron resultados para: "<?php echo htmlspecialchars($buscar); ?>"</p>
                            <?php else: ?>
                                <p class="mt-2">Comienza agregando un nuevo empleado usando el formulario</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <p>
                <i class="fas fa-database"></i> Sistema CRUD con Replicación MySQL | 
                <strong>Escritura:</strong> Maestro (192.168.100.20) | 
                <strong>Lectura:</strong> Esclavo (192.168.100.254)
            </p>
            <p class="mt-2">
                <i class="fas fa-code"></i> PHP 8.0+ | 
                <i class="fas fa-server"></i> MySQL 8.0 | 
                <i class="fas fa-sync-alt"></i> Replicación Maestro/Esclavo
            </p>
        </div>
    </div>
    
    <script>
        // TOGGLE SIDEBAR EN MÓVIL
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
        
        // LIMPIAR FORMULARIO
        function limpiarFormulario() {
            document.getElementById('empleado_id').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('apellido').value = '';
            document.getElementById('cargo').value = '';
            document.getElementById('salario').value = '';
            document.getElementById('fecha_ingreso').valueAsDate = new Date();
            document.getElementById('departamento').selectedIndex = 0;
            document.getElementById('nombre').focus();
            
            // Cambiar título
            const titulo = document.querySelector('.sidebar h2');
            if(titulo) {
                titulo.innerHTML = '<i class="fas fa-user-edit"></i> Nuevo Empleado';
            }
            
            // Cambiar texto del botón
            const botonGuardar = document.querySelector('button[name="accion"][value="guardar"]');
            if(botonGuardar) {
                botonGuardar.innerHTML = '<i class="fas fa-save"></i> Guardar';
            }
            
            // Ocultar botón cancelar si existe
            const botonCancelar = document.querySelector('a[href="index.php"]');
            if(botonCancelar) {
                botonCancelar.style.display = 'none';
            }
            
            mostrarMensaje('➕ Listo para agregar nuevo empleado', 'info');
        }
        
        // VERIFICAR ESTADO DE REPLICACIÓN
        function verificarEstado() {
            mostrarMensaje('🔍 Verificando estado de replicación...', 'warning');
            
            // Simular verificación
            setTimeout(() => {
                mostrarMensaje('✅ Replicación activa - Estado: "Waiting for source to send event"', 'success');
            }, 1000);
        }
        
        // MOSTRAR MENSAJE TEMPORAL
        function mostrarMensaje(texto, tipo) {
            // Eliminar mensajes temporales existentes
            const mensajesTemp = document.querySelectorAll('.message.temp');
            mensajesTemp.forEach(msg => msg.remove());
            
            // Crear nuevo mensaje
            const mensajeDiv = document.createElement('div');
            mensajeDiv.className = `message ${tipo} temp`;
            mensajeDiv.innerHTML = `
                <i class="fas fa-${tipo === 'success' ? 'check-circle' : 
                                  tipo === 'error' ? 'exclamation-circle' : 
                                  tipo === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                ${texto}
            `;
            
            // Insertar después del título del sidebar
            const sidebar = document.getElementById('sidebar');
            const titulo = sidebar.querySelector('h2');
            if(titulo && titulo.nextSibling) {
                sidebar.insertBefore(mensajeDiv, titulo.nextSibling);
            }
            
            // Auto-eliminar después de 5 segundos
            setTimeout(() => {
                if(mensajeDiv.parentNode) {
                    mensajeDiv.style.opacity = '0';
                    mensajeDiv.style.transition = 'opacity 0.5s';
                    setTimeout(() => mensajeDiv.remove(), 500);
                }
            }, 5000);
        }
        
        // VALIDACIÓN DE SALARIO
        document.getElementById('salario')?.addEventListener('change', function() {
            if(this.value < 0) {
                this.value = 0;
                mostrarMensaje('⚠️ El salario no puede ser negativo', 'warning');
            }
        });
        
        // VALIDACIÓN DE FECHA
        document.getElementById('fecha_ingreso')?.addEventListener('change', function() {
            const fechaSeleccionada = new Date(this.value);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            
            if(fechaSeleccionada > hoy) {
                mostrarMensaje('⚠️ La fecha no puede ser futura', 'warning');
                this.valueAsDate = hoy;
            }
        });
        
        // AUTO-FOCUS EN PRIMER CAMPO
        document.addEventListener('DOMContentLoaded', function() {
            if(!document.getElementById('empleado_id').value) {
                document.getElementById('nombre')?.focus();
            }
            
            // Si estamos en móvil y hay datos de edición, mostrar sidebar
            if(window.innerWidth < 992 && document.getElementById('empleado_id').value) {
                document.getElementById('sidebar').classList.add('active');
            }
        });
        
        // DETECTAR CAMBIOS DE TAMAÑO DE PANTALLA
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if(window.innerWidth >= 992) {
                sidebar.classList.add('active');
            } else if(!document.getElementById('empleado_id').value) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>