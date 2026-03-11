<?php
session_start();

$conn = new mysqli("localhost", "root", "", "seguridad_demo");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? AND password = ?");
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$result = $stmt->get_result();

$acceso = ($result->num_rows > 0);

if ($acceso) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['tipo'] = "seguro";

    header("Location: dashboard.php");
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Resultado Login Seguro</title>
<style>

body{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
    font-family: Arial, sans-serif;
    background: #2c3e50;
}

.box{
    background:white;
    padding:40px;
    border-radius:12px;
    text-align:center;
    width:350px;
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
    border-top:8px solid #e74c3c;
    animation: fadeIn 0.5s ease-in-out;
}

h1{
    color:#e74c3c;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#e74c3c;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

a:hover{
    opacity:0.85;
}

@keyframes fadeIn{
    from{opacity:0; transform: translateY(-10px);}
    to{opacity:1; transform: translateY(0);}
}

</style>
</head>
<body>

<div class="box">
    <h1>❌ Credenciales Incorrectas</h1>
    <p>La inyección SQL no funcionó porque los datos fueron tratados como parámetros y no como código.</p>
    <a href="index.html">Volver</a>
</div>

</body>
</html>