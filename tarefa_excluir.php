<?php
require_once 'auth_check.php';

$user_id = $_SESSION['user_id'];
$tarefa_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Redireciona se o ID for inválido ou não existir
if ($tarefa_id === false || $tarefa_id === null) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'ID de tarefa inválido.'];
    header("Location: tarefas.php");
    exit;
}

// Lógica de Exclusão: Garante que a tarefa pertence ao usuário logado
$sql = "DELETE FROM tarefas WHERE id = ? AND user_id = ?";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "ii", $tarefa_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        // mysqli_affected_rows() checa se alguma linha foi realmente deletada
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tarefa excluída com sucesso.'];
        } else {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Tarefa não encontrada ou acesso negado.'];
        }
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao excluir tarefa.'];
    }
    mysqli_stmt_close($stmt);
}

// Redireciona sempre para a lista de tarefas
header("Location: tarefas.php");
exit;
?>