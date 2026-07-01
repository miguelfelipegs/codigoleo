<?php
session_start();

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header('Location: login.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel — <?php echo ($_SESSION['tipo']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo ($_SESSION['tipo']); ?>">

    <div class="header">
        <h1>Olá, <?php echo ($_SESSION['usuario'] ?? ''); ?></h1>
        <nav>
            <a href="index.php">Configurações</a>
            <a href="logout.php">Sair</a>
        </nav>
    </div>

    <div class="container">
        <?php include $_SESSION['tipo'] . '.html'; ?>
    </div>

</body>
</html>
