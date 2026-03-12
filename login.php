<?php
session_start();

$conn = new mysqli("localhost", "root", "", "seguridad_demo");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios 
        WHERE usuario = '$usuario' 
        AND password = '$password'";


$result = $conn->query($sql);

$acceso = ($result->num_rows > 0);

if ($acceso) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['tipo'] = "vulnerable";

    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Acceso Vulnerable</title>
<style>
body{
    background: #2c3e50;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
    font-family: Arial;
}
.box{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    border-top:8px solid #e74c3c;
}
h1{ color:#e74c3c; }
a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#e74c3c;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>
<body>
<div class="box">
    <h1>❌ Credenciales Incorrectas</h1>
    <p>El acceso falló. Pero recuerda: esta versión es vulnerable a SQL Injection.</p>
    <a href="index.html">Volver</a>
</div>
</body>
</html>