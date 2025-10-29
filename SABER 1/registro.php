<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripción - CodePath</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <nav class="main-nav">
            <a href="index.php" class="logo">CodePath</a>
            <div class="nav-links">
                <a href="cursos.php">Cursos</a>
                <a href="#">Para empresas</a>
                <a href="index.php" class="exit-button">Salir</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="registration-form-container">
            <h2 class="section-title">Inscripción</h2>
            <p class="form-subtitle">Completa tus datos para empezar a aprender.</p>
            
            <form action="procesar.php" method="POST" class="registration-form">
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="curso">Selecciona tu Curso</label>
                    <select id="curso" name="curso" required>
                        <option value="">-- Elige una opción --</option>
                        <option value="python">Python: De Cero a Héroe</option>
                        <option value="javascript">JavaScript: El Lenguaje de la Web</option>
                        <option value="java">Java: Potencia y Escalabilidad</option>
                        <option value="csharp">C#: Desarrollo de Videojuegos</option>
                        <option value="php">PHP y MySQL: El Dúo del Backend</option>
                        <option value="html-css">HTML5 y CSS3: Diseño Web Moderno</option>
                    </select>
                </div>
                <button type="submit" class="submit-button">INSCRIBIRME</button>
            </form>
        </div>
    </main>

    <footer class="main-footer">
        <p>Elaborado por Gustavo Rocamontes y Lucas López &copy; 2025</p>
    </footer>

</body>
</html>
