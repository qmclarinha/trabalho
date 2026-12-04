<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";

exigir_login();

if(!isset($_SESSION['NumeroPedido'])){
    header("Location: produtos.php");
    exit();
}

$numero = $_SESSION['NumeroPedido'];
$email_ok = $_SESSION['EmailCompra'] ?? false;
$email_destino = $_SESSION['EmailCompraDestino'] ?? '';

unset($_SESSION['NumeroPedido'], $_SESSION['EmailCompra'], $_SESSION['EmailCompraDestino']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Compra realizada - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Compra realizada com sucesso!</h2>

        <div class="formulario">

            <h3>Obrigada pela compra, <?php echo h($_SESSION['Nome']); ?>!</h3>

            <p><b>Número do pedido:</b> <?php echo (int)$numero; ?></p>

            <?php if($email_ok){ ?>
                <p>Enviamos o comprovante para <b><?php echo h($email_destino); ?></b>.</p>
            <?php } else { ?>
                <p>Não conseguimos enviar o comprovante por e-mail, mas sua compra foi registrada. Guarde o número do pedido.</p>
            <?php } ?>

            <a href="produtos.php" class="botao">Continuar Comprando</a>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
