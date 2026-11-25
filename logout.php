<?php
// Destruimos todos los datos que ingreso el usuario
session_start();
session_unset();
session_destroy();

header("Location: login.html"); // Redirige al login
exit;
?>