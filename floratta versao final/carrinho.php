<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

exigir_login();

$conn = conectar($server, $user, $password, $db);

$itens = consulta_todas($conn, "SELECT carrinho.id AS id_carrinho, carrinho.quantidade, produtos.nome, produtos.preco
                                FROM carrinho
                                INNER JOIN produtos ON carrinho.id_produto = produtos.id
                                WHERE carrinho.cpf = ?", "s", $_SESSION['Cpf']);

$total = 0;
foreach($itens as $item){
    $total += $item['preco'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Carrinho - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Seu Carrinho</h2>

        <?php mostrar_avisos(); ?>

        <div class="formulario">

            <?php
            if(count($itens) > 0){

                foreach($itens as $item){
                    echo "<p>";
                    echo h($item['nome'])." — Qtd: ".(int)$item['quantidade']." — R$ ".number_format($item['preco'] * $item['quantidade'], 2, ',', '.');
                    echo "</p>";
                    echo "
                    <form action='banco.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='id_carrinho' value='".(int)$item['id_carrinho']."'>
                        <input type='submit' value='Remover' name='B6' class='botao-form'>
                    </form>
                    ";
                    echo "<br>";
                }

                echo "<h3>Total: R$ ".number_format($total, 2, ',', '.')."</h3>";
                echo "<a href='finalizar.php' class='botao'>Finalizar Compra</a>";

            } else {
                echo "<p>Carrinho vazio.</p>";
                echo "<a href='produtos.php' class='botao'>Ver plantas</a>";
            }
            ?>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
