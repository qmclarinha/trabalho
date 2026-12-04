<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";

if(!isset($_SESSION['Cadastro'])){
    header("Location: cadastro1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Login - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Crie seu Login</h2>

        <?php mostrar_avisos(); ?>

        <form action="banco.php" method="POST" class="formulario">

            <input type="text" name="login" placeholder="Crie um login" maxlength="50" required>
            <input type="password" name="senha" placeholder="Crie uma senha (mínimo 6 caracteres)" minlength="6" required>
            <input type="submit" name="B2" value="Finalizar Cadastro" class="botao-form">

        </form>

        <p class="links-form"><a href="cadastro1.php">← Voltar e corrigir meus dados</a></p>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
