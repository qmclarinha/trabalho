<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

exigir_login();

$conn = conectar($server, $user, $password, $db);

$itens = consulta_todas($conn, "SELECT carrinho.quantidade, produtos.nome, produtos.preco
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
    <title>Finalizar Compra - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2>Finalizar Compra</h2>

        <?php mostrar_avisos(); ?>

        <div class="formulario">

            <?php
            if(count($itens) == 0){
                echo "<p>Seu carrinho está vazio.</p>";
                echo "<a href='produtos.php' class='botao'>Ver plantas</a>";
            } else {
                echo "<h3>Resumo do pedido</h3>";
                foreach($itens as $item){
                    echo "<p>".h($item['nome'])." — Qtd: ".(int)$item['quantidade']." — R$ ".number_format($item['preco'] * $item['quantidade'], 2, ',', '.')."</p>";
                }
                echo "<h3>Total: R$ ".number_format($total, 2, ',', '.')."</h3>";
                echo "
                <form action='banco.php' method='POST'>
                    <select name='pagamento' required>
                        <option value=''>Forma de pagamento</option>
                        <option value='Pix'>Pix</option>
                        <option value='Cartão de crédito'>Cartão de crédito</option>
                        <option value='Boleto'>Boleto</option>
                    </select>
                    <input type='submit' name='B4' value='Confirmar Compra' class='botao-form'>
                </form>
                ";
            }
            ?>

        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
