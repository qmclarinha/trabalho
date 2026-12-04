<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Entrar</h2>

        <?php mostrar_avisos(); ?>

        <form action="banco.php" method="POST" class="formulario">

            <input type="text" name="login" placeholder="Digite seu login" required>
            <input type="password" name="senha" placeholder="Digite sua senha" required>
            <input type="submit" name="B3" value="Entrar" class="botao-form">

        </form>

        <p class="links-form">
            <a href="recuperar.php">Esqueceu a senha?</a>
        </p>

        <p class="links-form">
            <a href="cadastro1.php">Cadastrar novo usuário</a>
        </p>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
