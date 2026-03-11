<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit();
}

$usuario = $_SESSION['usuario'];
$tipo = $_SESSION['tipo'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body{
    margin:0;
    font-family: Arial;
    background: <?php echo $tipo == "seguro" ? "#1e8449" : "#2c3e50"; ?>;
    color:white;
}

.navbar{
    padding:15px;
    background: rgba(0,0,0,0.3);
    display:flex;
    justify-content:space-between;
}

.container{
    padding:40px;
}

.card{
    background:white;
    color:black;
    padding:30px;
    border-radius:10px;
    width:400px;
    margin:auto;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

button{
    margin-top:20px;
    padding:10px 20px;
    border:none;
    background:#e74c3c;
    color:white;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="navbar">
    <div>Bienvenido, <?php echo htmlspecialchars($usuario); ?></div>
    <div><a href="logout.php" style="color:white;text-decoration:none;">Cerrar sesión</a></div>
</div>

<div class="container">
    <div class="card">
        <h2>Panel de Control</h2>

        <?php if($tipo == "seguro"): ?>
            <p>Accediste usando autenticación segura con Prepared Statements.</p>
        <?php else: ?>
            <p>Accediste explotando una vulnerabilidad SQL Injection.</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>