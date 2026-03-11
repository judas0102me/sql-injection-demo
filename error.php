<?php
$tipo = $_GET['tipo'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Error</title>
<style>
body{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
    font-family: Arial;
    background:#2c3e50;
}

.box{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    border-top:8px solid #e74c3c;
}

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
    <h2>❌ Credenciales Incorrectas</h2>
    <p>La autenticación falló.</p>
    <a href="index.html">Volver</a>
</div>

</body>
</html>