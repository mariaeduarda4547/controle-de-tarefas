<?php
$logado = isset($_SESSION['user_id']);
// $pagina_atual deve ser definida em cada arquivo PHP que incluir este menu
?>

<nav>
    <?php if ($logado): ?>
        <a href="tarefas.php" style="<?= ($pagina_atual == 'tarefas' ? 'font-weight: bold;' : '') ?>">
            Minhas Tarefas
        </a>
        |
        <a href="tarefa_nova.php" style="<?= ($pagina_atual == 'nova_tarefa' ? 'font-weight: bold;' : '') ?>">
            Nova Tarefa
        </a>
        |
        <a href="logout.php">Sair (<?= htmlspecialchars($_SESSION['user_nome'] ?? 'Usuário') ?>)</a>
    <?php else: ?>
        <a href="login.php" style="<?= ($pagina_atual == 'login' ? 'font-weight: bold;' : '') ?>">
            Login
        </a>
        |
        <a href="registrar.php" style="<?= ($pagina_atual == 'registrar' ? 'font-weight: bold;' : '') ?>">
            Registrar
        </a>
    <?php endif; ?>
</nav>

<?php
// Exibe mensagens flash e as limpa
if (isset($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    $css_class = 'flash-' . $flash['type'];
    echo '<div class="flash-message ' . htmlspecialchars($css_class) . '">';
    echo htmlspecialchars($flash['message']);
    echo '</div>';
    unset($_SESSION['flash']);
endif;
?>