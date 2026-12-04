<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";
require_once "email.php";

$mensagem = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = strtolower(trim($_POST['email'] ?? ''));

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $mensagem = "Informe um e-mail válido.";
    } else {

        $conn = conectar($server, $user, $password, $db);

        $u = consulta_uma($conn, "SELECT id, nome FROM usuarios
                                  WHERE email = ? AND email_verificado = 0
                                  AND (ultimo_envio IS NULL OR ultimo_envio < DATE_SUB(NOW(), INTERVAL 60 SECOND))",
                          "s", $email);

        if($u){
            $token = bin2hex(random_bytes(32));

            executar($conn, "UPDATE usuarios SET token_verificacao = ?, token_expira = DATE_ADD(NOW(), INTERVAL 24 HOUR), ultimo_envio = NOW() WHERE id = ?",
                     "si", hash('sha256', $token), $u['id']);

            email_verificacao($email, $u['nome'], $token);
        }

        $mensagem = "Se existir um cadastro pendente com esse e-mail, enviamos um novo link. Se acabou de pedir, aguarde 1 minuto antes de tentar de novo.";
    }
}

$email_sugerido = $_SESSION['EmailPendente'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Reenviar confirmação - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Reenviar confirmação</h2>

        <?php
        if($mensagem != ""){
            echo "<p class='msg-ok'>".h($mensagem)."</p>";
        }
        ?>

        <form action="reenviar.php" method="POST" class="formulario">

            <input type="email" name="email" placeholder="Seu e-mail" maxlength="150" value="<?php echo h($email_sugerido); ?>" required>
            <input type="submit" value="Reenviar e-mail" class="botao-form">

        </form>

        <p class="links-form"><a href="login.php">Voltar ao login</a></p>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
