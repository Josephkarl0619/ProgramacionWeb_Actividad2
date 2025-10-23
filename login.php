<?php
//session_start(); es una función interna de PHP. Activa el manejo de sesiones en el servidor:
session_start();

/**
 * Función: destruirCookie
 * Propósito: Elimina la cookie "usuario" si existe, para cerrar sesión persistente.
 */
function destruirCookie() {
    if (isset($_COOKIE["usuario"])) {                     // Verifica si la cookie está definida
        setcookie("usuario", "", time() - 3600, "/");     // La vence estableciendo tiempo en el pasado
        unset($_COOKIE["usuario"]);                       // Elimina la variable de la superglobal
    }
}

// Verificación de sesión activa o cookie persistente
if (
    (isset($_SESSION["usuario"]) && $_SESSION["usuario"] === "admin") ||       // Si hay sesión activa
    (isset($_COOKIE["usuario"]) && $_COOKIE["usuario"] === "admin")            // O cookie guardada
) {
    // Si no hay sesión pero sí cookie, se restaura la sesión a partir de la cookie
    if (!isset($_SESSION["usuario"]) && isset($_COOKIE["usuario"])) {
        $_SESSION["usuario"] = "admin";
    }

    // Redirige al usuario a la página principal si ya está autenticado
    header("Location: pantallainicio.php");
    exit;
}

// Verifica si el formulario se envió con método POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene y limpia los datos enviados
    //trim() elimina espacios en blanco al inicio y al final del texto ingresado.
    $usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

    $recordar = isset($_POST["recordar"]); // true si se marcó el checkbox

    // Valida credenciales de acceso
    if ($usuario === "admin" && $password === "1234") {
        $_SESSION["usuario"] = "admin"; // Crea sesión de usuario

        if ($recordar) {
            // Si marcó "Recordar sesión", crea cookie por 30 días
            setcookie("usuario", "admin", time() + 30 * 24 * 60 * 60, "/");
        } else {
            // Si no, elimina cookie previa
            destruirCookie();
        }

        // Redirige a página principal
        header("Location: pantallainicio.php");
        exit;
    } else {
        // Si credenciales incorrectas, redirige a página de error
        header("Location: error.php?msg=login_fail");
        exit;
    }
}
?>

<!-- Formulario de inicio de sesión -->
<h2>Iniciar sesión</h2>
<form method="POST" action="">
    Usuario: <input type="text" name="usuario"><br>
    Contraseña: <input type="password" name="password"><br>
    Recordar sesión: <input type="checkbox" name="recordar"><br>
    <input type="submit" value="Entrar">
</form>


