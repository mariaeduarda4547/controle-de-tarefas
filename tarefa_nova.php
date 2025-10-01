<?php
require_once 'auth_check.php';
$pagina_atual = 'nova_tarefa';

$user_id = $_SESSION['user_id'];
$titulo = $descricao = $prazo = '';
$titulo_err = '';

// Processamento do Formulário (MANTIDO)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST["titulo"] ?? '');
    $descricao = trim($_POST["descricao"] ?? '');
    $prazo = trim($_POST["prazo"] ?? '');

    if (empty($titulo)) {
        $titulo_err = "O título é obrigatório.";
    }

    if (empty($titulo_err)) {
        $sql = "INSERT INTO tarefas (user_id, titulo, descricao, prazo) VALUES (?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            $param_prazo = !empty($prazo) ? $prazo : NULL;
            mysqli_stmt_bind_param($stmt, "isss", $user_id, $titulo, $descricao, $param_prazo);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tarefa criada com sucesso!'];
                header("Location: tarefas.php");
                exit;
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao criar tarefa. Tente novamente.'];
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar Nova Tarefa</title>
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
        /* Estilo dos Inputs e Textarea */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"], input[type="date"], textarea {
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
        /* Botão Criar (Mantido verde) */
        input[type="submit"] {
            background-color: #28a745;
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
            background-color: #218838;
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
            <h1>Criar Nova Tarefa</h1>
            
            <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="titulo">Título (Obrigatório):</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($titulo); ?>" required>
                <span class="error-message"><?= $titulo_err; ?></span>

                <label for="descricao">Descrição (Opcional):</label>
                <textarea id="descricao" name="descricao"><?= htmlspecialchars($descricao); ?></textarea>

                <label for="prazo">Prazo (Opcional):</label>
                <input type="date" id="prazo" name="prazo" value="<?= htmlspecialchars($prazo); ?>">
                
                <input type="submit" value="Criar Tarefa">
                <a href="tarefas.php" class="cancel-link">Cancelar e Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>