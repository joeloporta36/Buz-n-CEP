<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.T.P La Carpio - Iniciar Sesión</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

    <div class="card-container">
        <h1>Iniciar Sesión</h1>
        
        <form action="formulario.php" method="POST">
            <div class="form-group">
                <input type="email" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <input type="password" placeholder="Password" required>
            </div>

            <div class="links-secundarios">
                <a href="paginaprincipal.php">Inicio</a> |
                <a href="formulario.php">Buzón</a> |
                <a href="registro.php">Registrarse</a>
            </div>

            <div class="social-login">
                <a href="#" class="social-icon icon-google" title="Google">G</a>
                <a href="#" class="social-icon icon-facebook" title="Facebook">f</a>
            </div>

            <button type="submit" class="btn-primary">Iniciar Sesión</button>
        </form>
    </div>

</body>
</html>