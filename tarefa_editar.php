<?php
require_once 'auth_check.php';
$pagina_atual = 'tarefas';

$user_id = $_SESSION['user_id'];
$tarefa_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Redireciona se o ID for inválido ou não existir (MANTIDO)
if ($tarefa_id === false || $tarefa_id === null) {
    header("Location: tarefas.php");
    exit;
}

$titulo = $descricao = $prazo = $status = '';
$titulo_err = '';
$status_options = ['pendente', 'em_andamento', 'concluida'];

// PROCESSAMENTO DO FORMULÁRIO (POST) (MANTIDO)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST["titulo"] ?? '');
    $descricao = trim($_POST["descricao"] ?? '');
    $prazo = trim($_POST["prazo"] ?? '');
    $status = trim($_POST["status"] ?? '');

    if (empty($titulo)) {
        $titulo_err = "O título é obrigatório.";
    } elseif (!in_array($status, $status_options)) {
        $status = 'pendente';
    }

    if (empty($titulo_err)) {
        $sql = "UPDATE tarefas SET titulo = ?, descricao = ?, prazo = ?, status = ? WHERE id = ? AND user_id = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            $param_prazo = !empty($prazo) ? $prazo : NULL;
            mysqli_stmt_bind_param($stmt, "ssssii", $titulo, $descricao, $param_prazo, $status, $tarefa_id, $user_id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tarefa atualizada com sucesso!'];
                header("Location: tarefas.php");
                exit;
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao atualizar tarefa.'];
            }
            mysqli_stmt_close($stmt);
        }
    }

} else {
    // CARREGAMENTO DOS DADOS ATUAIS (GET) (MANTIDO)
    $sql = "SELECT titulo, descricao, prazo, status FROM tarefas WHERE id = ? AND user_id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $tarefa_id, $user_id);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) == 1) {
                $tarefa = mysqli_fetch_assoc($result);
                $titulo = $tarefa['titulo'];
                $descricao = $tarefa['descricao'];
                $prazo = $tarefa['prazo'];
                $status = $tarefa['status'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tarefa não encontrada ou acesso negado.'];
                header("Location: tarefas.php");
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarefa: <?= htmlspecialchars($titulo); ?></title>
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

        /* Container principal para centralizar o formulário */
        .main-container {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        /* Estilo do Painel do Formulário */
        .task-panel {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 550px; 
            width: 100%;
            text-align: left;
        }
        .task-panel h1 {
            color: #8A2BE2; /* Lilás no título */
            font-size: 2em;
            margin-bottom: 25px;
            border-bottom: 2px solid #D8BFD8;
            padding-bottom: 5px;
        }
        /* Estilo dos Inputs, Textarea e Select */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        /* Botão Salvar */
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }
        /* Mensagens de Erro */
        .error-message {
            display: block;
            color: #dc3545;
            margin-top: -15px;
            margin-bottom: 15px;
            font-size: 0.9em;
        }
        /* Link Cancelar/Voltar */
        .cancel-link {
            display: inline-block;
            margin-left: 15px;
            color: #8A2BE2; /* Lilás no link de cancelar */
            text-decoration: none;
            font-weight: 500;
        }
        .cancel-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="main-container">
        <div class="task-panel">
            <h1>Editar Tarefa: <?= htmlspecialchars($titulo); ?></h1>
            
            <form action="tarefa_editar.php?id=<?= $tarefa_id; ?>" method="post">
                <label for="titulo">Título (Obrigatório):</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($titulo); ?>" required>
                <span class="error-message"><?= $titulo_err; ?></span>

                <label for="descricao">Descrição (Opcional):</label>
                <textarea id="descricao" name="descricao"><?= htmlspecialchars($descricao); ?></textarea>

                <label for="prazo">Prazo (Opcional):</label>
                <input type="date" id="prazo" name="prazo" value="<?= htmlspecialchars($prazo); ?>">

                <label for="status">Status:</label>
                <select id="status" name="status">
                    <?php foreach ($status_options as $opt): ?>
                        <option value="<?= $opt; ?>" <?= $status == $opt ? 'selected' : ''; ?>>
                            <?= ucfirst(str_replace('_', ' ', $opt)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="submit" value="Salvar Alterações">
                <a href="tarefas.php" class="cancel-link">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>