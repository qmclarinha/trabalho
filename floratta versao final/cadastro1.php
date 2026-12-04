<?php
if(!isset($_SESSION)) session_start();
require_once "dll.php";

$c = $_SESSION['Cadastro'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Cadastro de Usuário</h2>

        <?php mostrar_avisos(); ?>

        <form action="banco.php" method="POST" class="formulario">

            <input type="text" name="nome" placeholder="Nome completo" maxlength="100" value="<?php echo h($c['nome'] ?? ''); ?>" required>
            <input type="text" name="cpf" placeholder="CPF" maxlength="14" value="<?php echo h($c['cpf'] ?? ''); ?>" required>
            <input type="email" name="email" placeholder="E-mail (vamos enviar um link de confirmação)" maxlength="150" value="<?php echo h($c['email'] ?? ''); ?>" required>
            <input type="text" name="endereco" placeholder="Endereço" maxlength="100" value="<?php echo h($c['endereco'] ?? ''); ?>" required>
            <input type="text" name="bairro" placeholder="Bairro" maxlength="50" value="<?php echo h($c['bairro'] ?? ''); ?>" required>
            <input type="text" name="cidade" placeholder="Cidade" maxlength="50" value="<?php echo h($c['cidade'] ?? ''); ?>" required>
            <input type="text" name="estado" placeholder="Estado" maxlength="50" value="<?php echo h($c['estado'] ?? ''); ?>" required>
            <input type="text" name="cep" placeholder="CEP" maxlength="10" value="<?php echo h($c['cep'] ?? ''); ?>" required>
            <input type="submit" name="B1" value="Continuar" class="botao-form">

        </form>
    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
