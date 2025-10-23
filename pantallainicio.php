<?php
session_start();

// Función auxiliar para forzar la destrucción de la cookie de usuario
function destruirCookieUsuario() {
    if (isset($_COOKIE["usuario"])) {
        setcookie("usuario", "", time() - 3600, "/"); // Expira en el pasado
        unset($_COOKIE['usuario']);
    }
}

// --- Lógica de Cierre de Sesión ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cerrar_sesion"])) {
    destruirCookieUsuario();
    // Destruir la sesión
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// =========================================================================
// LÓGICA DE VERIFICACIÓN Y RESTAURACIÓN DE SESIÓN (Cumpliendo el Flujo)
// =========================================================================

$haySesion = (isset($_SESSION["usuario"]) && $_SESSION["usuario"] === "admin");
$hayCookie = (isset($_COOKIE["usuario"]) && $_COOKIE["usuario"] === "admin");

// 1. HaySesion = Verdadero
if ($haySesion) {
    
    if ($hayCookie) {
        // La sesión está activa Y hay cookie persistente -> ActualizaCookie()
        setcookie('usuario', 'admin', time() + 30*24*60*60, "/");
    } else {
        // La sesión está activa PERO NO hay cookie.
        // Esto ocurre cuando se loguea SIN marcar 'Recordar sesión'.
        // Aseguramos que NO haya una cookie persistente aquí por si acaso:
        destruirCookieUsuario();
    }

} elseif ($hayCookie) {
    // HaySesion = Falso, HayCookie = Verdadero (Restaurar sesión desde cookie)
    
    // ActualizaSesion() 
    $_SESSION["usuario"] = "admin"; 
    
    // ActualizaCookie() (Refrescar el tiempo de expiración)
    setcookie('usuario', 'admin', time() + 30*24*60*60, "/"); 

} else {
    // 2. Ni Sesión ni Cookie Válida (Acceso Denegado)
    
    // Limpieza de seguridad y redirección
    session_unset();
    session_destroy();
    header("Location: error.php");
    exit;
}
// Si llega aquí, el acceso es correcto.

?>

<h1>Bienvenido</h1>
<p>Sesión iniciada</p>
<form method="POST" action="">
    <button type="submit" name="cerrar_sesion">Cerrar sesión</button>
</form>