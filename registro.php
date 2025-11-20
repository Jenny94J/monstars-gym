<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p class="lema">"Las excusas no te llevan a ningun lado, eres un TRIUNFADOR y lucha por tus SUEÑOS"</p>
                </div>
            </div>
        </header>
        
        <div class="card">
            <h2>Registro de Nuevo Usuario</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="registrar.php" method="POST" class="form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre_completo">Nombre Completo:</label>
                        <input type="text" id="nombre_completo" name="nombre_completo" required placeholder="Ej: Juan Pérez">
                    </div>
                    
                    <div class="form-group">
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad" required min="1" max="120" placeholder="Ej: 25">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" required placeholder="Ej: Av. Principal 123">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="tel" id="telefono" name="telefono" required placeholder="Ej: 0991234567">
                    </div>
                    
                    <div class="form-group">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" required placeholder="Ej: juan@email.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="peso">Peso (kg):</label>
                        <input type="number" id="peso" name="peso" required step="0.01" min="0" placeholder="Ej: 70.5">
                    </div>
                    
                    <div class="form-group">
                        <label for="talla">Talla (m):</label>
                        <input type="number" id="talla" name="talla" required step="0.01" min="0" placeholder="Ej: 1.75">
                    </div>
                </div>

                <div class="form-group">
                    <label for="cuota">Valor a Pagar Mensual ($):</label>
                    <input type="number" id="cuota" name="cuota" required step="0.01" min="0" placeholder="Ej: 30.00">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required placeholder="Crea una contraseña segura">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Registrar Usuario</button>
                    <a href="index.php" class="btn btn-secondary">Volver al Login</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
