<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

$ok = false;
$titulo = "Link inválido";
$mensagem = "Esse link de confirmação não é válido ou já foi utilizado.";

$token = $_GET['token'] ?? '';

if(preg_match('/^[a-f0-9]{64}$/', $token)){

    $conn = conectar($server, $user, $password, $db);

    $u = consulta_uma($conn, "SELECT id, token_expira > NOW() AS valido FROM usuarios WHERE token_verificacao = ? AND email_verificado = 0",
                      "s", hash('sha256', $token));

    if($u && !$u['valido']){
        $titulo = "Link expirado";
        $mensagem = "O link venceu. Peça um novo e-mail de confirmação.";
    } elseif($u){
        executar($conn, "UPDATE usuarios SET email_verificado = 1, token_verificacao = NULL, token_expira = NULL WHERE id = ?", "i", $u['id']);
        unset($_SESSION['EmailPendente'], $_SESSION['EmailEnviado']);
        $ok = true;
        $titulo = "E-mail confirmado!";
        $mensagem = "Sua conta está ativa. Agora é só fazer login.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Confirmar e-mail - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2><?php echo h($titulo); ?></h2>

        <div class="formulario">

            <p><?php echo h($mensagem); ?></p>

            <?php if($ok){ ?>
                <a href="login.php" class="botao">Fazer login</a>
            <?php } else { ?>
                <a href="reenviar.php" class="botao">Reenviar e-mail de confirmação</a>
            <?php } ?>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
