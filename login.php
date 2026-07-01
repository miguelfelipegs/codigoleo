<?php
session_start();
require_once 'credenciais.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['user'] ?? '';
    $senha = $_POST['pass'] ?? '';

    if (
        $usuario === $credenciais['admin']['usuario'] &&
        $senha === $credenciais['admin']['senha']
    ) {
        $_SESSION['autenticado'] = true;
        $_SESSION['tipo'] = 'admin';
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit();
    } elseif (
        $usuario === $credenciais['root']['usuario'] &&
        $senha === $credenciais['root']['senha']
    ) {
        $_SESSION['autenticado'] = true;
        $_SESSION['tipo'] = 'root';
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit();
    } elseif (
        $usuario === $credenciais['moderador']['usuario'] &&
        $senha === $credenciais['moderador']['senha']
    ) {
        $_SESSION['autenticado'] = true;
        $_SESSION['tipo'] = 'moderador';
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit();
    } else {
        $erro = 'Credenciais inválidas.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Credenciais</title>
</head>
<body class="guest">

    <div class="header">

        <h1>Sistema de Acesso</h1>

        <nav>
            <form action="login.php" method="POST">
                <label for="user">Usuário:</label>
                <input type="text" id="user" name="user" required>
                <label for="pass">Senha:</label>
                <input type="password" id="pass" name="pass" required>

                <button type="submit">Entrar</button>

                <?php if (!empty($erro)): ?>
                    <span class="erro"><?php echo ($erro); ?></span>
                <?php endif; ?>
            </form>
        </nav>

    </div>

    <div class="container">

        <div class="sidebar">
            <h3>Menu</h3>
            <ul>
                <li>Faça login para continuar</li>
            </ul>
        </div>

        <div class="content">
            <h1>Conteúdo do miolo</h1>
        </div>

    </div>

</body>
</html>
