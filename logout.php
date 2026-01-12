<?php
session_start();
session_destroy(); // Apaga tudo da memória
header('Location: index.php'); // Volta pro login
exit;
?>