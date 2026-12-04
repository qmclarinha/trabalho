<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";

if(!isset($_SESSION['EmailPendente'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['EmailPendente'];
$enviado = $_SESSION['EmailEnviado'] ?? false;
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Confirme seu e-mail - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Confirme seu e-mail</h2>

        <div class="formulario">

            <?php if($enviado){ ?>
                <p>Enviamos um link de confirmação para <b><?php echo h($email); ?></b>.</p>
                <p>Abra a mensagem (olhe também o spam) e clique no link para ativar sua conta. O link vale por 24 horas.</p>
            <?php } else { ?>
                <p class="erro">Seu cadastro foi criado, mas não conseguimos enviar o e-mail para <b><?php echo h($email); ?></b>.</p>
                <p>Use o botão abaixo para tentar novamente.</p>
            <?php } ?>

            <a href="reenviar.php" class="botao">Reenviar e-mail</a>
            <a href="login.php" class="botao">Ir para o login</a>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
