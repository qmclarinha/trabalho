<?php
if(!isset($_SESSION)) session_start();

include "cons.php";
require_once "dll.php";
require_once "email.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: index.php");
    exit();
}

$conn = conectar($server, $user, $password, $db);

if(isset($_POST['B1'])){

    $dados = [];
    foreach(['nome', 'cpf', 'email', 'endereco', 'bairro', 'cidade', 'estado', 'cep'] as $campo){
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }
    $dados['email'] = strtolower($dados['email']);

    if($dados['nome'] == '' || $dados['cpf'] == ''){
        voltar("cadastro1.php", "erro", "Preencha o nome e o CPF.");
    }
    if(!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || strlen($dados['email']) > 150){
        voltar("cadastro1.php", "erro", "Informe um e-mail válido.");
    }

    $existe = consulta_uma($conn, "SELECT 1 AS x FROM usuarios WHERE cpf = ? OR email = ? LIMIT 1", "ss", $dados['cpf'], $dados['email']);
    if($existe){
        voltar("cadastro1.php", "erro", "CPF ou e-mail já cadastrado.");
    }

    $_SESSION['Cadastro'] = $dados;
    header("Location: cadastro2.php");
    exit();
}

if(isset($_POST['B2'])){

    if(!isset($_SESSION['Cadastro'])){
        header("Location: cadastro1.php");
        exit();
    }

    $d = $_SESSION['Cadastro'];
    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if($login == '' || strlen($login) > 50){
        voltar("cadastro2.php", "erro", "Informe um login de até 50 caracteres.");
    }
    if(strlen($senha) < 6){
        voltar("cadastro2.php", "erro", "A senha precisa ter pelo menos 6 caracteres.");
    }
    if(consulta_uma($conn, "SELECT 1 AS x FROM login WHERE login = ?", "s", $login)){
        voltar("cadastro2.php", "erro", "Esse login já está em uso.");
    }

    $token = bin2hex(random_bytes(32));
    $hash_token = hash('sha256', $token);
    $hash_senha = password_hash($senha, PASSWORD_DEFAULT);

    $conn->begin_transaction();
    try {
        executar($conn, "INSERT INTO usuarios (nome, cpf, email, endereco, bairro, cidade, estado, cep, email_verificado, token_verificacao, token_expira, ultimo_envio)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR), NOW())",
                 "sssssssss", $d['nome'], $d['cpf'], $d['email'], $d['endereco'], $d['bairro'], $d['cidade'], $d['estado'], $d['cep'], $hash_token);
        $id_usuario = $conn->insert_id;

        executar($conn, "INSERT INTO login (login, senha, id_usuario) VALUES (?, ?, ?)", "ssi", $login, $hash_senha, $id_usuario);

        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        error_log('Floratta - erro no cadastro: ' . $e->getMessage());
        voltar("cadastro2.php", "erro", "Não foi possível concluir o cadastro. Confira os dados e tente novamente.");
    }

    unset($_SESSION['Cadastro']);
    $_SESSION['EmailPendente'] = $d['email'];
    $_SESSION['EmailEnviado'] = email_verificacao($d['email'], $d['nome'], $token);

    header("Location: aguardando.php");
    exit();
}

if(isset($_POST['B3'])){

    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $l = consulta_uma($conn, "SELECT login.id, login.login, login.senha, login.admin, login.id_usuario,
                                     usuarios.nome, usuarios.cpf, usuarios.email_verificado
                              FROM login
                              INNER JOIN usuarios ON usuarios.id = login.id_usuario
                              WHERE login.login = ?", "s", $login);

    $senha_ok = false;
    if($l){
        if(password_verify($senha, $l['senha'])){
            $senha_ok = true;
        } elseif(strlen($l['senha']) == 32 && hash_equals($l['senha'], md5($senha))){
            $senha_ok = true;
            executar($conn, "UPDATE login SET senha = ? WHERE id = ?", "si", password_hash($senha, PASSWORD_DEFAULT), $l['id']);
        }
    }

    if(!$senha_ok){
        voltar("login.php", "erro", "Login ou senha incorretos.");
    }

    if(!$l['email_verificado']){
        $_SESSION['LinkReenviar'] = true;
        voltar("login.php", "erro", "Confirme seu e-mail antes de entrar.");
    }

    session_regenerate_id(true);
    $_SESSION['Logado'] = 'ok';
    $_SESSION['Login'] = $l['login'];
    $_SESSION['UsuarioId'] = $l['id_usuario'];
    $_SESSION['Cpf'] = $l['cpf'];
    $_SESSION['Nome'] = $l['nome'];
    $_SESSION['Admin'] = (int)$l['admin'];

    header("Location: " . ($l['admin'] ? "admin.php" : "produtos.php"));
    exit();
}

if(isset($_POST['B5'])){

    exigir_login();

    $cpf = $_SESSION['Cpf'];
    $id_produto = (int)($_POST['id_produto'] ?? 0);
    $quantidade = (int)($_POST['quantidade'] ?? 1);
    if($quantidade < 1) $quantidade = 1;
    if($quantidade > 99) $quantidade = 99;

    if(!consulta_uma($conn, "SELECT id FROM produtos WHERE id = ?", "i", $id_produto)){
        voltar("produtos.php", "erro", "Produto não encontrado.");
    }

    $item = consulta_uma($conn, "SELECT id FROM carrinho WHERE cpf = ? AND id_produto = ?", "si", $cpf, $id_produto);

    if($item){
        executar($conn, "UPDATE carrinho SET quantidade = quantidade + ? WHERE id = ?", "ii", $quantidade, $item['id']);
    } else {
        executar($conn, "INSERT INTO carrinho (cpf, id_produto, quantidade) VALUES (?, ?, ?)", "sii", $cpf, $id_produto, $quantidade);
    }

    header("Location: carrinho.php");
    exit();
}

if(isset($_POST['B6'])){

    exigir_login();

    executar($conn, "DELETE FROM carrinho WHERE id = ? AND cpf = ?", "is", (int)($_POST['id_carrinho'] ?? 0), $_SESSION['Cpf']);

    header("Location: carrinho.php");
    exit();
}

if(isset($_POST['B4'])){

    exigir_login();

    $cpf = $_SESSION['Cpf'];
    $login = $_SESSION['Login'];
    $pagamento = $_POST['pagamento'] ?? '';

    if(!in_array($pagamento, ['Pix', 'Cartão de crédito', 'Boleto'], true)){
        voltar("finalizar.php", "erro", "Escolha uma forma de pagamento.");
    }

    $itens = consulta_todas($conn, "SELECT carrinho.id_produto, carrinho.quantidade, produtos.nome, produtos.preco
                                    FROM carrinho
                                    INNER JOIN produtos ON carrinho.id_produto = produtos.id
                                    WHERE carrinho.cpf = ?", "s", $cpf);

    if(count($itens) == 0){
        header("Location: carrinho.php");
        exit();
    }

    $data = date('Y-m-d');
    $hora = date('H:i:s');
    $total = 0;

    $conn->begin_transaction();
    try {
        $ultimo = consulta_uma($conn, "SELECT COALESCE(MAX(numero), 1000) + 1 AS proximo FROM vendas");
        $numero = (int)$ultimo['proximo'];

        foreach($itens as $item){
            $valor = $item['preco'] * $item['quantidade'];
            $total += $valor;

            executar($conn, "INSERT INTO vendas (numero, login, cpf, id_produto, quantidade, valor, data, hora, pagamento)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                     "issiidsss", $numero, $login, $cpf, $item['id_produto'], $item['quantidade'], $valor, $data, $hora, $pagamento);
        }

        executar($conn, "DELETE FROM carrinho WHERE cpf = ?", "s", $cpf);
        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        error_log('Floratta - erro ao finalizar a compra: ' . $e->getMessage());
        voltar("finalizar.php", "erro", "Não foi possível finalizar a compra. Tente novamente.");
    }

    $cliente = consulta_uma($conn, "SELECT nome, email FROM usuarios WHERE id = ?", "i", $_SESSION['UsuarioId']);
    $_SESSION['EmailCompra'] = false;
    if($cliente && !empty($cliente['email'])){
        $_SESSION['EmailCompra'] = email_compra($cliente['email'], $cliente['nome'], $numero, $itens, $pagamento, $total);
        $_SESSION['EmailCompraDestino'] = $cliente['email'];
    }

    $_SESSION['NumeroPedido'] = $numero;

    header("Location: confirmar.php");
    exit();
}

if(isset($_POST['B7'])){

    $email = strtolower(trim($_POST['email'] ?? ''));

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        voltar("recuperar.php", "erro", "Informe um e-mail válido.");
    }

    $_SESSION['RecuperarEmail'] = $email;
    $aviso = "Se este e-mail estiver cadastrado, você receberá um código em instantes. Confira também a caixa de spam. Se acabou de pedir, aguarde 1 minuto para pedir de novo.";

    $recente = consulta_uma($conn, "SELECT 1 AS x FROM recuperacao WHERE email = ? AND criado > DATE_SUB(NOW(), INTERVAL 60 SECOND)", "s", $email);
    $usuario = consulta_uma($conn, "SELECT id, nome FROM usuarios WHERE email = ?", "s", $email);

    if($usuario && !$recente){

        $codigo = (string)random_int(100000, 999999);

        executar($conn, "DELETE FROM recuperacao WHERE email = ?", "s", $email);
        executar($conn, "INSERT INTO recuperacao (email, codigo, expira, tentativas) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 0)",
                 "ss", $email, hash('sha256', $codigo));

        if(!email_codigo_recuperacao($email, $usuario['nome'], $codigo)){
            executar($conn, "DELETE FROM recuperacao WHERE email = ?", "s", $email);
            unset($_SESSION['RecuperarEmail']);
            voltar("recuperar.php", "erro", "Não foi possível enviar o e-mail agora. Tente novamente mais tarde.");
        }
    }

    voltar("recuperar.php", "ok", $aviso);
}

if(isset($_POST['B8'])){

    if(!isset($_SESSION['RecuperarEmail'])){
        header("Location: recuperar.php");
        exit();
    }

    $email = $_SESSION['RecuperarEmail'];
    $codigo = trim($_POST['codigo'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if(!preg_match('/^[0-9]{6}$/', $codigo)){
        voltar("recuperar.php", "erro", "O código tem 6 números.");
    }
    if(strlen($senha) < 6){
        voltar("recuperar.php", "erro", "A senha nova precisa ter pelo menos 6 caracteres.");
    }
    if($senha !== $confirmar){
        voltar("recuperar.php", "erro", "As senhas não conferem.");
    }

    $pedido = consulta_uma($conn, "SELECT id, codigo, tentativas FROM recuperacao WHERE email = ? AND expira > NOW() ORDER BY id DESC LIMIT 1", "s", $email);

    if(!$pedido){
        voltar("recuperar.php", "erro", "Código inválido ou expirado. Peça um novo código.");
    }

    if($pedido['tentativas'] >= 5){
        executar($conn, "DELETE FROM recuperacao WHERE id = ?", "i", $pedido['id']);
        voltar("recuperar.php", "erro", "Muitas tentativas erradas. Peça um novo código.");
    }

    if(!hash_equals($pedido['codigo'], hash('sha256', $codigo))){
        executar($conn, "UPDATE recuperacao SET tentativas = tentativas + 1 WHERE id = ?", "i", $pedido['id']);
        voltar("recuperar.php", "erro", "Código incorreto.");
    }

    $usuario = consulta_uma($conn, "SELECT id, nome FROM usuarios WHERE email = ?", "s", $email);

    if($usuario){
        executar($conn, "UPDATE login SET senha = ? WHERE id_usuario = ?", "si", password_hash($senha, PASSWORD_DEFAULT), $usuario['id']);

        executar($conn, "UPDATE usuarios SET email_verificado = 1, token_verificacao = NULL, token_expira = NULL WHERE id = ?", "i", $usuario['id']);

        email_senha_alterada($email, $usuario['nome']);
    }

    executar($conn, "DELETE FROM recuperacao WHERE email = ?", "s", $email);
    unset($_SESSION['RecuperarEmail']);

    voltar("login.php", "ok", "Senha alterada com sucesso! Entre com a senha nova.");
}

if(isset($_POST['B9'])){
    unset($_SESSION['RecuperarEmail']);
    header("Location: recuperar.php");
    exit();
}

if(isset($_POST['B10'])){

    exigir_admin();

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = preco_valido($_POST['preco'] ?? '');

    if($nome == '' || strlen($nome) > 100 || strlen($descricao) > 255 || $preco === null){
        voltar("admin.php", "erro", "Informe um nome (até 100 letras), uma descrição (até 255) e um preço maior que zero.");
    }

    $imagem = salvar_imagem_produto($_FILES['imagem'] ?? null, $erro_imagem);
    if($imagem === false){
        voltar("admin.php", "erro", $erro_imagem);
    }
    if($imagem === ""){
        voltar("admin.php", "erro", "Envie a imagem do produto.");
    }

    executar($conn, "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)", "ssss", $nome, $descricao, $preco, $imagem);

    voltar("admin.php", "ok", "Produto cadastrado!");
}

if(isset($_POST['B11'])){

    exigir_admin();

    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = preco_valido($_POST['preco'] ?? '');

    $produto = consulta_uma($conn, "SELECT imagem FROM produtos WHERE id = ?", "i", $id);
    if(!$produto){
        voltar("admin.php", "erro", "Produto não encontrado.");
    }
    if($nome == '' || strlen($nome) > 100 || strlen($descricao) > 255 || $preco === null){
        voltar("admin.php?editar=".$id, "erro", "Informe um nome (até 100 letras), uma descrição (até 255) e um preço maior que zero.");
    }

    $imagem = salvar_imagem_produto($_FILES['imagem'] ?? null, $erro_imagem);
    if($imagem === false){
        voltar("admin.php?editar=".$id, "erro", $erro_imagem);
    }

    if($imagem !== ""){
        executar($conn, "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ? WHERE id = ?", "ssssi", $nome, $descricao, $preco, $imagem, $id);
        apagar_imagem_produto($produto['imagem']);
    } else {
        executar($conn, "UPDATE produtos SET nome = ?, descricao = ?, preco = ? WHERE id = ?", "sssi", $nome, $descricao, $preco, $id);
    }

    voltar("admin.php", "ok", "Produto atualizado!");
}

if(isset($_POST['B12'])){

    exigir_admin();

    $id = (int)($_POST['id'] ?? 0);
    $produto = consulta_uma($conn, "SELECT imagem FROM produtos WHERE id = ?", "i", $id);

    if($produto){
        $conn->begin_transaction();
        try {
            executar($conn, "DELETE FROM carrinho WHERE id_produto = ?", "i", $id);
            executar($conn, "DELETE FROM produtos WHERE id = ?", "i", $id);
            $conn->commit();
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            voltar("admin.php", "erro", "Esse produto já foi vendido e não pode ser excluído.");
        }
        apagar_imagem_produto($produto['imagem']);
    }

    voltar("admin.php", "ok", "Produto excluído.");
}

if(isset($_POST['B13'])){

    exigir_admin();

    $para = $_POST['para'] ?? '';
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if($assunto == '' || strlen($assunto) > 150 || $mensagem == ''){
        voltar("admin_email.php", "erro", "Preencha o assunto (até 150 letras) e a mensagem.");
    }

    if($para === 'todos'){
        $destinos = consulta_todas($conn, "SELECT nome, email FROM usuarios WHERE email_verificado = 1 AND email IS NOT NULL");
    } else {
        $destinos = consulta_todas($conn, "SELECT nome, email FROM usuarios WHERE id = ? AND email_verificado = 1 AND email IS NOT NULL", "i", (int)$para);
    }

    if(count($destinos) == 0){
        voltar("admin_email.php", "erro", "Nenhum destinatário com e-mail confirmado foi encontrado.");
    }

    $enviados = 0;
    foreach($destinos as $d){
        if(email_admin($d['email'], $d['nome'], $assunto, $mensagem)){
            $enviados++;
        }
    }

    if($enviados == 0){
        voltar("admin_email.php", "erro", "Não foi possível enviar os e-mails. Confira a configuração em config_email.php.");
    }

    voltar("admin_email.php", "ok", "E-mail enviado para $enviados de ".count($destinos)." destinatário(s).");
}

header("Location: index.php");
exit();
?>
