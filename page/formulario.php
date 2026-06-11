<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.T.P La Carpio - Buzón Digital</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

    <div class="card-container">
        <div class="header-colegio">
            <img class="escudo-jaguar" src="../assets/image/Captura de pantalla 2026-06-09 234116.png" alt="Jaguar C.T.P La Carpio">
            
        </div>

        <p class="descripcion">
            Utilice este formulario para enviar sus sugerencias, quejas, reclamos o consultas para mejorar nuestro colegio. Su aporte es valioso.
        </p>

        <form action="paginaprincipal.php" method="POST">
            <div class="form-group">
                <input type="text" placeholder="Su Nombre " require>
            </div>

            <div class="form-group">
                <input type="text" placeholder="Sección " require>
            </div>

            <div class="form-group">
                <input type="text" placeholder="Asunto" required>
            </div>

            <div class="form-group">
                <select required>
                    <option value="" disabled selected>Seleccione una Categoría</option>
                    <option value="sugerencia">Sugerencia</option>
                    <option value="queja">Queja</option>
                    <option value="reclamo">Reclamo</option>
                    <option value="felicitacion">Felicitación</option>
                    <option value="consulta">Consulta</option>
                </select>
            </div>

            <div class="form-group">
                <textarea placeholder="Su Mensaje" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn-primary">Enviar</button>
        </form>

        <div class="links-secundarios" style="margin-top: 20px;">
            <a href="paginaprincipal.php">Inicio</a> |
            <a href="login.php">Iniciar Sesión</a> |
            <a href="registro.php">Registrarse</a>
        </div>
    </div>

</body>
</html>