<?php
require_once 'db.php'; 

$email = $senha = '';
$email_err = $senha_err = '';
$pagina_atual = 'login';

// Redireciona se já estiver logado
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: tarefas.php");
    exit;
}

// Processamento do Formulário (MANTIDO)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');
    $senha = trim($_POST["senha"] ?? '');

    if (empty($email)) { $email_err = "Por favor, insira o email."; }
    if (empty($senha)) { $senha_err = "Por favor, insira a senha."; }

    if (empty($email_err) && empty($senha_err)) {
        $sql = "SELECT id, nome, senha_hash FROM usuarios WHERE email = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);
                
                if (mysqli_num_rows($result) == 1) {
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    $hashed_password = $row['senha_hash'];
                    
                    if (password_verify($senha, $hashed_password)) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_id'] = $row['id'];
                        $_SESSION['username'] = $row['nome']; 
                        header("location: tarefas.php");
                        exit;
                    } else {
                        $senha_err = "A senha que você inseriu não é válida.";
                    }
                } else {
                    $email_err = "Não foi encontrada conta com este email.";
                }
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Oops! Algo deu errado no banco de dados.'];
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
    <title>Login</title>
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
        /* Estilo do Painel de Login */
        .login-panel {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: left;
        }
        .login-panel h1 {
            color: #8A2BE2; /* Lilás no título */
            font-size: 2em;
            margin-bottom: 25px;
            border-bottom: 2px solid #D8BFD8; /* Lilás mais claro para a linha */
            padding-bottom: 5px;
        }
        /* Estilo dos Inputs */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        /* Botão Entrar */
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
        .back-link a, .login-panel p a {
            color: #8A2BE2 !important; /* Lilás nos links */
        }
        .back-link {
            display: block;
            margin-top: 15px;
            font-size: 0.9em;
            text-align: center;
        }
        .flash-success { background-color: #e6e6fa; color: #8A2BE2; border-color: #D8BFD8; }
        .flash-error { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="main-container">
        <div class="login-panel">
            <h1>Login</h1>
            
            <?php 
            // Exibir mensagem flash se existir
            if (isset($_SESSION['flash'])): 
                $flash = $_SESSION['flash'];
                unset($_SESSION['flash']);
            ?>
                <div class="flash-<?= $flash['type']; ?>"><?= htmlspecialchars($flash['message']); ?></div>
            <?php endif; ?>

            <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email); ?>" required>
                <span class="error-message"><?= $email_err; ?></span>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
                <span class="error-message"><?= $senha_err; ?></span>

                <input type="submit" value="Entrar">
            </form>
            
            <p style="margin-top: 20px; font-size: 0.9em;">
                Ainda não tem conta? <a href="registrar.php" style="text-decoration: none;">Crie uma aqui</a>.
            </p>

            <p class="back-link">
                <a href="index.php" style="color: #6c757d; text-decoration: none;">Voltar para o Início</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>