<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.T.P La Carpio - Registrarse</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

    <div class="card-container">
        <h1>Registrarse</h1>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <input type="email" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <input type="text" placeholder="Nombre" required>
            </div>
            
            <div class="form-group">
                <input type="password" placeholder="Crear contraseña" required>
            </div>

            <div style="margin-bottom: 25px;">
                <button type="submit" class="btn-primary">Registrarse</button>
            </div>

            <div class="links-secundarios">
                <a href="paginaprincipal.php">Inicio</a> |
                <a href="login.php">Iniciar Sesión</a> |
                <a href="formulario.php">Buzón</a>
            </div>
        </form>
    </div>

</body>
</html>