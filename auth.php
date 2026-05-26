<?php
//maneja el metodo del login (POST)
session_start();
require_once 'config.php';

header('content-type: application/json');
//nomas acepta el POST   
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'metodo no permitido']);
    exit;
}
//lee las entradas 
$correo = trim($_POST['correo'] ?? '');
$contraseña = trim($_POST['password'] ?? '');
// validacion
if (empty($correo) || empty($contraseña)){
    echo json_encode(['success' => false, 'message' => 'contraseña o correo invalidos']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'formato no valido para el correo']);
    exit;
}

$db = getDB();
$stmt = $db->prepare (
    "SELECT *
    FROM usuarios
    WHERE correo = ?"
);
$stmt->bind_param('s', $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'credenciales incorrectas']); 
    $stmt->close();
    $db->close();
    exit;
}
 
$usuario = $result->fetch_assoc();
$stmt->close();
$db->close();

if($usuario['password'] != $contraseña){
    echo json_encode(['success'=> false, 'message'=> 'credenciales incorrectas']);
    exit;
}

$_SESSION['user_id'] = $usuario['id'];
$_SESSION['user_nombre'] = $usuario['usuario'];
$_SESSION['user_correo'] = $usuario['correo'];
$_SESSION['numTel'] = $usuario['numTel'];

$_SESSION['permisos'] = ['tickets' => (int)$usuario['tickets'],
'llantas' => (int)$usuario['llantas'],
//'proyecto_argos' => (int)$usuario['acceso_proyecto_argos'],
//'balance_directivo' => (int)$usuario['acceso_balance_directivo']
];

echo json_encode([
    'success' => true,
    'message' => 'bienvenido, ' . htmlspecialchars($usuario['usuario']) . '!',
    'redirect' => 'index.php'
]);
exit;
?>