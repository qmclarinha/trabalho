<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

exigir_admin();

$conn = conectar($server, $user, $password, $db);

$clientes = consulta_todas($conn, "SELECT id, nome, email FROM usuarios WHERE email_verificado = 1 AND email IS NOT NULL ORDER BY nome");

$config = require __DIR__ . '/config_email.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>E-mails (ADM) - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Enviar e-mail aos clientes</h2>

        <?php mostrar_avisos(); ?>

        <?php if(!empty($config['modo_teste'])){ ?>
            <p class="aviso-teste">Modo de teste ligado: os e-mails não são enviados de verdade, são gravados na pasta <b>emails_teste</b>. Para enviar pelo Gmail, mude <b>modo_teste</b> para false em config_email.php.</p>
        <?php } ?>

        <form action="banco.php" method="POST" class="formulario">

            <select name="para" required>
                <option value="">Para quem?</option>
                <option value="todos">Todos os clientes (<?php echo count($clientes); ?>)</option>
                <?php foreach($clientes as $c){ ?>
                    <option value="<?php echo (int)$c['id']; ?>"><?php echo h($c['nome']); ?> — <?php echo h($c['email']); ?></option>
                <?php } ?>
            </select>

            <input type="text" name="assunto" placeholder="Assunto" maxlength="150" required>
            <textarea name="mensagem" placeholder="Mensagem" rows="6" required></textarea>
            <input type="submit" name="B13" value="Enviar e-mail" class="botao-form">

        </form>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
