<?php
if(!isset($_SESSION)) session_start();

$logado = isset($_SESSION['Logado']) && $_SESSION['Logado'] == 'ok';
$eh_admin = $logado && !empty($_SESSION['Admin']);
?>
<header>

    <div class="logo">
        Floratta
    </div>

    <nav>
        <a href="index.php">Início</a>
        <a href="produtos.php">Plantas</a>

        <?php if($logado){ ?>
            <a href="carrinho.php">Carrinho</a>
            <?php if($eh_admin){ ?>
                <a href="admin.php">Produtos (ADM)</a>
                <a href="admin_email.php">E-mails (ADM)</a>
            <?php } ?>
            <a href="sair.php">Sair</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="cadastro1.php">Cadastro</a>
        <?php } ?>
    </nav>

</header>
