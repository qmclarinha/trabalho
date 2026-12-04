<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";

exigir_admin();

$conn = conectar($server, $user, $password, $db);

$editando = null;
if(isset($_GET['editar'])){
    $editando = consulta_uma($conn, "SELECT * FROM produtos WHERE id = ?", "i", (int)$_GET['editar']);
}

$produtos = consulta_todas($conn, "SELECT * FROM produtos ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos (ADM) - Floratta</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include "topo.php"; ?>

    <section class="destaques">

        <h2><?php echo $editando ? "Editar produto" : "Cadastrar produto"; ?></h2>

        <?php mostrar_avisos(); ?>

        <form action="banco.php" method="POST" enctype="multipart/form-data" class="formulario">

            <?php if($editando){ ?>
                <input type="hidden" name="id" value="<?php echo (int)$editando['id']; ?>">
            <?php } ?>

            <input type="text" name="nome" placeholder="Nome da planta" maxlength="100" value="<?php echo h($editando['nome'] ?? ''); ?>" required>
            <input type="text" name="preco" placeholder="Preço (ex.: 29,90)" value="<?php echo $editando ? h(number_format($editando['preco'], 2, ',', '')) : ''; ?>" required>
            <textarea name="descricao" placeholder="Descrição" maxlength="255" rows="3"><?php echo h($editando['descricao'] ?? ''); ?></textarea>

            <?php if($editando){ ?>
                <p>Imagem atual:</p>
                <img src="imagens/<?php echo h($editando['imagem']); ?>" alt="" class="miniatura">
                <label>Trocar imagem (opcional)</label>
                <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
                <input type="submit" name="B11" value="Salvar alterações" class="botao-form">
                <p class="links-form"><a href="admin.php">Cancelar edição</a></p>
            <?php } else { ?>
                <label>Imagem (JPG, PNG ou WEBP, até 2 MB)</label>
                <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required>
                <input type="submit" name="B10" value="Cadastrar produto" class="botao-form">
            <?php } ?>

        </form>

        <h2>Produtos cadastrados</h2>

        <div class="tabela-box">
            <table class="tabela">
                <tr>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Ações</th>
                </tr>

                <?php foreach($produtos as $p){ ?>
                    <tr>
                        <td><img src="imagens/<?php echo h($p['imagem']); ?>" alt="" class="miniatura"></td>
                        <td><?php echo h($p['nome']); ?></td>
                        <td>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></td>
                        <td>
                            <a href="admin.php?editar=<?php echo (int)$p['id']; ?>" class="botao-pequeno">Editar</a>

                            <form action="banco.php" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Excluir este produto?');">
                                <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                <input type="submit" name="B12" value="Excluir" class="botao-pequeno botao-perigo">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </section>

    <?php include "rodape.php"; ?>
</body>
</html>
