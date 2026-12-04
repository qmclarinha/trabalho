<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

$consulta = "SELECT * FROM produtos";
$resultado = banco($server, $user, $password, $db, $consulta);

$logado = isset($_SESSION['Logado']) && $_SESSION['Logado'] == 'ok';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Nossas Plantas</h2>

        <?php mostrar_avisos(); ?>

        <div class="produtos">

            <?php
            while($linha = $resultado->fetch_assoc()){
                echo "<div class='card'>";
                echo "<img src='imagens/".h($linha['imagem'])."' alt='".h($linha['nome'])."'>";
                echo "<h3>".h($linha['nome'])."</h3>";
                echo "<p class='descricao'>".h($linha['descricao'])."</p>";
                echo "<p class='preco'>R$ ".number_format($linha['preco'], 2, ',', '.')."</p>";

                if($logado){
                    echo "
                    <form action='banco.php' method='POST'>
                        <input type='hidden' name='id_produto' value='".(int)$linha['id']."'>
                        <label>Qtd:</label>
                        <input type='number' name='quantidade' value='1' min='1' max='99' style='width:60px;'>
                        <input type='submit' value='Adicionar ao carrinho' name='B5' class='botao-form'>
                    </form>
                    ";
                } else {
                    echo "<a href='login.php' class='botao'>Comprar</a>";
                }

                echo "</div>";
            }
            ?>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
