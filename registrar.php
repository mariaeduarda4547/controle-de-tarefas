<?php
require_once 'db.php';

$nome = $email = $senha = '';
$nome_err = $email_err = $senha_err = '';
$pagina_atual = 'registrar';

// Processamento do Formulário (MANTIDO)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $senha = trim($_POST["senha"] ?? '');

    if (empty($nome)) { $nome_err = "O nome é obrigatório."; }
    if (empty($email)) { $email_err = "O email é obrigatório."; }
    if (empty($senha)) { $senha_err = "A senha é obrigatória."; }

    if (empty($nome_err) && empty($email_err) && empty($senha_err)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_err = "Email inválido.";
        } else {
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email;
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        $email_err = "Este email já está em uso.";
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    if (empty($nome_err) && empty($email_err) && empty($senha_err)) {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sss", $param_nome, $param_email, $param_senha_hash);

            $param_nome = $nome;
            $param_email = $email;
            $param_senha_hash = $senha_hash;

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Conta registrada com sucesso! Faça login.'];
                header("Location: login.php");
                exit;
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erro ao registrar. Tente novamente.'];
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
    <title>Registrar Conta</title>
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

        /* Container principal para centralizar conteúdo */
        .main-container {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        /* Estilo do Painel de Registro */
        .register-panel {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: left;
        }
        .register-panel h1 {
            color: #8A2BE2; /* Lilás no título */
            font-size: 2em;
            margin-bottom: 25px;
            border-bottom: 2px solid #D8BFD8;
            padding-bottom: 5px;
        }
        /* Estilo dos Inputs */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        /* Botão Registrar */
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
        .back-link a, .register-panel p a {
            color: #8A2BE2 !important; /* Lilás nos links */
        }
        .back-link {
            display: block;
            margin-top: 15px;
            font-size: 0.9em;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="main-container">
        <div class="register-panel">
            <h1>Registrar Conta</h1>
            <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome); ?>" required>
                <span class="error-message"><?= $nome_err; ?></span>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email); ?>" required>
                <span class="error-message"><?= $email_err; ?></span>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
                <span class="error-message"><?= $senha_err; ?></span>

                <input type="submit" value="Registrar">
            </form>

            <p style="margin-top: 20px; font-size: 0.9em;">
                Já tem uma conta? <a href="login.php" style="text-decoration: none;">Faça login aqui</a>.
            </p>

            <p class="back-link">
                <a href="index.php" style="color: #6c757d; text-decoration: none;">Voltar para o Início</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>