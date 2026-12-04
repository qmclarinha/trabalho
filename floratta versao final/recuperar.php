<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";

$email_recuperacao = $_SESSION['RecuperarEmail'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Recuperar senha - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Recuperar senha</h2>

        <?php mostrar_avisos(); ?>

        <?php if($email_recuperacao == ''){ ?>

            <form action="banco.php" method="POST" class="formulario">

                <p>Informe o e-mail do seu cadastro. Vamos enviar um código de 6 números.</p>
                <input type="email" name="email" placeholder="Seu e-mail" maxlength="150" required>
                <input type="submit" name="B7" value="Enviar código" class="botao-form">

            </form>

        <?php } else { ?>

            <form action="banco.php" method="POST" class="formulario">

                <p>Digite o código enviado para <b><?php echo h($email_recuperacao); ?></b> e escolha a senha nova. O código vale por 15 minutos.</p>
                <input type="text" name="codigo" placeholder="Código de 6 números" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code" required>
                <input type="password" name="senha" placeholder="Senha nova (mínimo 6 caracteres)" minlength="6" required>
                <input type="password" name="confirmar" placeholder="Repita a senha nova" minlength="6" required>
                <input type="submit" name="B8" value="Trocar senha" class="botao-form">

            </form>

            <form action="banco.php" method="POST" class="formulario">

                <input type="hidden" name="email" value="<?php echo h($email_recuperacao); ?>">
                <input type="submit" name="B7" value="Reenviar código" class="botao-form">
                <input type="submit" name="B9" value="Usar outro e-mail" class="botao-form">

            </form>

        <?php } ?>

        <p class="links-form"><a href="login.php">Voltar ao login</a></p>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
