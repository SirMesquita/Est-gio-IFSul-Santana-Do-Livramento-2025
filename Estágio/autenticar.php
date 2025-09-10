<?php
function verificaLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header('Location: index.php');
        exit();
    }
}
?>