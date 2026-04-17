<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

// 1. Configuración de la conexión
$host = "localhost";
$db_name = "utcam";
$username = "root"; // Ajusta si tienes contraseña
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
    exit;
}

// 2. Determinar el método de la petición
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    
    // CONSULTAR (Leer todos o uno solo)
    case 'GET':
        if (isset($_GET['matricula'])) {
            $stmt = $conn->prepare("SELECT * FROM alumnos WHERE matricula = ?");
            $stmt->execute([$_GET['matricula']]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $conn->prepare("SELECT * FROM alumnos");
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($resultado);
        break;

    // INSERTAR (Crear nuevo)
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data)) {
            $sql = "INSERT INTO alumnos (matricula, nombre, apaterno, amaterno, fecha_nacimiento, status) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $data['matricula'], $data['nombre'], $data['apaterno'], 
                $data['amaterno'], $data['fecha_nacimiento'], $data['status']
            ]);
            echo json_encode(["mensaje" => "Alumno registrado con éxito"]);
        }
        break;

    // ACTUALIZAR (Modificar existente)
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($_GET['matricula'])) {
            $sql = "UPDATE alumnos SET nombre=?, apaterno=?, amaterno=?, fecha_nacimiento=?, status=? 
                    WHERE matricula=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $data['nombre'], $data['apaterno'], $data['amaterno'], 
                $data['fecha_nacimiento'], $data['status'], $_GET['matricula']
            ]);
            echo json_encode(["mensaje" => "Datos actualizados"]);
        }
        break;

    // ELIMINAR
    case 'DELETE':
        if (isset($_GET['matricula'])) {
            $stmt = $conn->prepare("DELETE FROM alumnos WHERE matricula = ?");
            $stmt->execute([$_GET['matricula']]);
            echo json_encode(["mensaje" => "Alumno eliminado"]);
        }
        break;

    default:
        echo json_encode(["error" => "Método no permitido"]);
        break;
}
?>