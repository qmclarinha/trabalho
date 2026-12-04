<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

$consulta = "SELECT * FROM produtos LIMIT 3";
$resultado = banco($server, $user, $password, $db, $consulta);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="banner">
        <img src="imagens/banner.jpeg" alt="Banner Floratta">
        <div class="texto-banner">
            <h1>Transforme seu ambiente com plantas</h1>
            <p>
                Plantas lindas para decorar sua casa com vida,
                elegância e natureza.
            </p>
            <a href="produtos.php" class="botao-banner">
                Ver Plantas
            </a>
        </div>
    </section>

    <section class="destaques">

        <?php mostrar_avisos(); ?>

        <h2>Plantas em destaque</h2>

        <div class="produtos">

            <?php
            while($linha = $resultado->fetch_assoc()){
                echo "<div class='card'>";
                echo "<img src='imagens/".h($linha['imagem'])."' alt='".h($linha['nome'])."'>";
                echo "<h3>".h($linha['nome'])."</h3>";
                echo "<p class='descricao'>".h($linha['descricao'])."</p>";
                echo "<p class='preco'>R$ ".number_format($linha['preco'], 2, ',', '.')."</p>";
                echo "<a href='produtos.php' class='botao'>Comprar</a>";
                echo "</div>";
            }
            ?>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
