<?php
// Inclui o arquivo de conexão, que também inicia a sessão
require_once 'db.php'; 

$pagina_atual = 'home';

// Verifica se o usuário já está logado. Se estiver, redireciona para a lista de tarefas.
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: tarefas.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gerenciamento de Tarefas</title>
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

        /* Container principal para centralizar conteúdo */
        .main-container {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Estilo do Painel Central */
        .panel {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        /* Títulos */
        .panel h1 {
            color: #8A2BE2; /* Lilás para o título principal */
            font-size: 2.5em;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .panel h2 {
            color: #6c757d; /* Cinza para o subtítulo */
            font-size: 1.2em;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 400;
        }

        /* Estilo dos Botões (Mantidos com cores funcionais) */
        .access-buttons a {
            text-decoration: none;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            margin: 0 10px;
            transition: background-color 0.3s, transform 0.2s;
            display: inline-block;
            font-weight: 600;
        }

        .btn-login {
            background-color: #28a745; /* Verde para Login */
        }
        .btn-login:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .btn-register {
            background-color: #054e9cff; /* Azul para Registro */
        }
        .btn-register:hover {
            background-color: #07509eff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="main-container">
        <div class="panel">
            <h1>Gerenciamento de Tarefas</h1>
            <h2>Organize seu dia, aumente sua produtividade.</h2>
            
            <div class="access-buttons">
                <a href="login.php" class="btn-login">Fazer Login</a>
                <a href="registrar.php" class="btn-register">Criar uma Conta</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($link); ?>