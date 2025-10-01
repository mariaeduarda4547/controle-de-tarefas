<?php
// Inicia a sessão no topo, antes de qualquer saída
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configurações do Banco de Dados
define('DB_SERVER', 'localhost');
// Mude para 'root' e senha vazia (o padrão do XAMPP/WAMP/Laragon)
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'minhas_tarefas');

// Tenta conectar ao MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Checa a conexão
if($link === false){
    // É importante parar a execução se a conexão falhar
    die("ERRO: Não foi possível conectar ao MySQL. " . mysqli_connect_error());
}
?>