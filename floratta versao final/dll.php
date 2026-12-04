<?php

Function teste_login($sessao) {
   if($sessao != "ok"){
        header("Location: login.php");
        exit;
    }
}

Function banco($server, $user, $password, $db, $consulta)
{
    $banco = new mysqli($server, $user, $password, $db);
    $banco->set_charset("utf8mb4");
    if ($banco->connect_error) {
        echo "Falha de conexão referência: (".$banco->connect_errno.") - ".$banco->connect_error;
        exit();
    }
    if (!$resultado = $banco->query($consulta)) {
        echo "Falha na consulta referência: (".$banco->errno.") - ".$banco->error;
        exit();
    }
    $banco->close();
    return $resultado;
}

Function conectar($server, $user, $password, $db)
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($server, $user, $password, $db);
    $conn->set_charset("utf8mb4");
    return $conn;
}

Function executar($conn, $sql, $tipos = "", ...$valores)
{
    $stmt = $conn->prepare($sql);
    if($tipos !== ""){
        $stmt->bind_param($tipos, ...$valores);
    }
    $stmt->execute();
    return $stmt;
}

Function consulta_uma($conn, $sql, $tipos = "", ...$valores)
{
    $stmt = executar($conn, $sql, $tipos, ...$valores);
    $linha = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $linha ?: null;
}

Function consulta_todas($conn, $sql, $tipos = "", ...$valores)
{
    $stmt = executar($conn, $sql, $tipos, ...$valores);
    $linhas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $linhas;
}

Function h($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

Function voltar($pagina, $tipo = "", $texto = "")
{
    if($tipo == "erro") $_SESSION['Erro'] = $texto;
    if($tipo == "ok")   $_SESSION['Msg']  = $texto;
    header("Location: ".$pagina);
    exit();
}

Function mostrar_avisos()
{
    if(!empty($_SESSION['Erro'])){
        echo "<p class='erro'>".h($_SESSION['Erro']);
        if(!empty($_SESSION['LinkReenviar'])){
            echo " <a href='reenviar.php'>Reenviar e-mail de confirmação</a>";
        }
        echo "</p>";
    }
    if(!empty($_SESSION['Msg'])){
        echo "<p class='msg-ok'>".h($_SESSION['Msg'])."</p>";
    }
    unset($_SESSION['Erro'], $_SESSION['Msg'], $_SESSION['LinkReenviar']);
}

Function exigir_login()
{
    if(!isset($_SESSION['Logado']) || $_SESSION['Logado'] != 'ok'){
        header("Location: login.php");
        exit();
    }
}

Function exigir_admin()
{
    exigir_login();
    if(empty($_SESSION['Admin'])){
        header("Location: index.php");
        exit();
    }
}

Function url_base()
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $pasta = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return ($https ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].$pasta;
}

Function preco_valido($texto)
{
    $texto = str_replace(',', '.', trim($texto));
    if(!is_numeric($texto) || (float)$texto <= 0 || (float)$texto > 99999999){
        return null;
    }
    return number_format((float)$texto, 2, '.', '');
}

Function salvar_imagem_produto($arquivo, &$erro)
{
    $erro = "";

    if(!is_array($arquivo) || !isset($arquivo['error']) || is_array($arquivo['error'])){
        return "";
    }
    if($arquivo['error'] === UPLOAD_ERR_NO_FILE){
        return "";
    }
    if($arquivo['error'] === UPLOAD_ERR_INI_SIZE || $arquivo['error'] === UPLOAD_ERR_FORM_SIZE){
        $erro = "A imagem é maior que o limite permitido pelo servidor.";
        return false;
    }
    if($arquivo['error'] !== UPLOAD_ERR_OK){
        $erro = "Falha no envio da imagem (código ".$arquivo['error'].").";
        return false;
    }
    if($arquivo['size'] <= 0 || $arquivo['size'] > 2 * 1024 * 1024){
        $erro = "A imagem deve ter até 2 MB.";
        return false;
    }

    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($info, $arquivo['tmp_name']);
    finfo_close($info);

    if($mime === false || !isset($tipos[$mime])){
        $erro = "Formato inválido: use JPG, PNG ou WEBP.";
        return false;
    }

    $pasta = __DIR__.'/imagens/';
    if(!is_dir($pasta)){
        mkdir($pasta, 0755, true);
    }

    $nome = 'prod_'.bin2hex(random_bytes(8)).'.'.$tipos[$mime];

    if(!move_uploaded_file($arquivo['tmp_name'], $pasta.$nome)){
        $erro = "Não foi possível salvar a imagem na pasta imagens/.";
        return false;
    }
    return $nome;
}

Function apagar_imagem_produto($nome)
{
    if(strpos($nome, 'prod_') === 0){
        $arquivo = __DIR__.'/imagens/'.basename($nome);
        if(is_file($arquivo)){
            unlink($arquivo);
        }
    }
}

?>
