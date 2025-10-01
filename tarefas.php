<?php
require_once 'auth_check.php';
$pagina_atual = 'tarefas';

$user_id = $_SESSION['user_id'];
$tarefas = [];
$status_options = ['pendente', 'em_andamento', 'concluida'];

// Lógica de Atualização de Status (MANTIDA)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $tarefa_id = filter_input(INPUT_POST, 'tarefa_id', FILTER_VALIDATE_INT);
    $novo_status = trim($_POST['novo_status'] ?? '');

    if ($tarefa_id !== false && in_array($novo_status, $status_options)) {
        $sql = "UPDATE tarefas SET status = ? WHERE id = ? AND user_id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sii", $novo_status, $tarefa_id, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status da tarefa atualizado!'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao atualizar status.'];
            }
            mysqli_stmt_close($stmt);
            header("Location: tarefas.php");
            exit;
        }
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Dados de atualização inválidos.'];
        header("Location: tarefas.php");
        exit;
    }
}


// Lógica de Listagem (MANTIDA)
$sql = "SELECT id, titulo, descricao, status, prazo FROM tarefas WHERE user_id = ? ORDER BY id DESC";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $tarefas[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Tarefas</title>
    <style>
        /* Cores: Lilás (#9370DB), Lilás Escuro (#8A2BE2), Cinza claro (#f5f5f5), Branco (#ffffff) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #94afebff; /* Fundo cinza claro */
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Estilo do Menu de Navegação */
        nav {
            background-color: #ffffff;
            padding: 10px 0;
            border-bottom: 2px solid #9370DB;
            text-align: center;
        }
        nav a {
            text-decoration: none;
            color: #555;
            padding: 0 15px;
            margin: 0 5px;
            transition: color 0.3s;
            font-weight: 500;
        }
        nav a:hover {
            color: #8A2BE2;
        }
        nav a.active {
            font-weight: 700;
            color: #9370DB;
        }

        /* Container Principal do Conteúdo */
        .content-container {
            flex-grow: 1;
            padding: 20px 50px; 
            max-width: 1200px;
            margin: 0 auto; 
            width: 100%;
        }
        h1 {
            color: #8A2BE2; /* Lilás para o título */
            border-bottom: 2px solid #D8BFD8; 
            padding-bottom: 5px;
            margin-bottom: 25px;
            font-size: 2.2em;
        }
        
        /* ESTILO DO ESTADO VAZIO (SEM TAREFAS) */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            margin-top: 50px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }
        .empty-state h2 {
            color: #555;
            font-size: 1.7em;
            margin-bottom: 15px;
        }
        .empty-state p {
            color: #888;
            font-size: 1.1em;
            margin-bottom: 30px;
        }
        .btn-primary {
            text-decoration: none;
            color: white;
            background-color: #28a745; /* Verde para ação primária (BOTÃO) */
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
            display: inline-block;
        }
        .btn-primary:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        /* Mensagens Flash */
        .flash-message { 
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: bold;
            border: 1px solid;
        }
        .flash-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .flash-warning { background-color: #fff3cd; color: #856404; border-color: #ffeeba; }
        .flash-error { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
        
        /* Tabelas de Tarefas */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        table th, table td {
            padding: 15px 12px;
            border: 1px solid #eee;
            text-align: left;
            vertical-align: middle;
        }
        table th {
            background-color: #9370DB; /* Lilás no cabeçalho da tabela */
            color: white;
            font-weight: 600;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9; 
        }
        table tr:hover {
            background-color: #efeff1;
        }
        /* Estilo para links de Ações */
        .action-link {
            text-decoration: none;
            color: #8A2BE2; /* Lilás para links de ação */
            margin-right: 10px;
            font-weight: 500;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .delete-link {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="content-container">
        <h1>Minhas Tarefas</h1>

        <?php 
        // Exibir mensagem flash se existir
        if (isset($_SESSION['flash'])): 
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
        ?>
            <div class="flash-message flash-<?= $flash['type']; ?>"><?= htmlspecialchars($flash['message']); ?></div>
        <?php endif; ?>

        <?php if (empty($tarefas)): ?>
            <div class="empty-state">
                <h2>O seu painel de tarefas está vazio!</h2>
                <p>Comece a se organizar hoje. Clique no botão abaixo para criar a sua primeira tarefa.</p>
                <a href="tarefa_nova.php" class="btn-primary">Criar Nova Tarefa</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th>Prazo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tarefas as $tarefa): ?>
                    <tr>
                        <td><?= htmlspecialchars($tarefa['titulo']); ?></td>
                        <td><?= nl2br(htmlspecialchars($tarefa['descricao'])); ?></td>
                        <td><?= !empty($tarefa['prazo']) ? date('d/m/Y', strtotime($tarefa['prazo'])) : 'N/A'; ?></td>
                        <td>
                            <form action="tarefas.php" method="post" style="display: inline;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="tarefa_id" value="<?= $tarefa['id']; ?>">
                                <select name="novo_status" onchange="this.form.submit()">
                                    <?php foreach ($status_options as $opt): ?>
                                        <option value="<?= $opt; ?>" <?= $tarefa['status'] == $opt ? 'selected' : ''; ?>>
                                            <?= ucfirst(str_replace('_', ' ', $opt)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="tarefa_editar.php?id=<?= $tarefa['id']; ?>" class="action-link">[Editar]</a>
                            <a href="tarefa_excluir.php?id=<?= $tarefa['id']; ?>" class="action-link delete-link" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">[Excluir]</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>