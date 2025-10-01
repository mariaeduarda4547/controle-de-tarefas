<?php
// Requer o arquivo db.php para iniciar a sessão
require_once 'db.php'; 

// Limpa todas as variáveis de sessão
$_SESSION = array();

// Destrói a sessão.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Você saiu da sua conta.'];
header("Location: login.php");
exit;
?>