<?php
// Requer a conexão e a sessão (garantidas em db.php)
require_once 'db.php';

// Se o ID do usuário não estiver na sessão, redireciona para o login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Mensagem flash para notificar o usuário
    $_SESSION['flash'] = [
        'type' => 'warning',
        'message' => 'Você precisa estar logado para acessar esta página.'
    ];
    header('Location: login.php');
    exit;
}
?>