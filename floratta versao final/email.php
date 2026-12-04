<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/dll.php';

function carregar_phpmailer()
{
    $autoload = __DIR__ . '/vendor/autoload.php';
    if(is_file($autoload)){
        require_once $autoload;
        return true;
    }

    $pasta = __DIR__ . '/PHPMailer/src/';
    if(is_file($pasta . 'PHPMailer.php')){
        require_once $pasta . 'Exception.php';
        require_once $pasta . 'PHPMailer.php';
        require_once $pasta . 'SMTP.php';
        return true;
    }

    return false;
}

function enviar_email($destino, $nome, $assunto, $html, $texto)
{
    $config = require __DIR__ . '/config_email.php';

    if(!empty($config['modo_teste'])){
        $pasta = __DIR__ . '/emails_teste';
        if(!is_dir($pasta)){
            mkdir($pasta, 0755, true);
        }
        $arquivo = $pasta . '/' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.html';
        $conteudo = "<meta charset='UTF-8'><p><b>Para:</b> " . h($nome) . " &lt;" . h($destino) . "&gt;<br>"
                  . "<b>Assunto:</b> " . h($assunto) . "</p><hr>" . $html;
        return file_put_contents($arquivo, $conteudo) !== false;
    }

    if(!carregar_phpmailer()){
        error_log('Floratta: PHPMailer não encontrado (rode "composer require phpmailer/phpmailer" na pasta do site).');
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['usuario'];
        $mail->Password   = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['usuario'], $config['nome']);
        $mail->addAddress($destino, $nome);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $html;
        $mail->AltBody = $texto;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Floratta - erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}

function email_verificacao($destino, $nome, $token)
{
    $link = url_base() . '/verificar.php?token=' . urlencode($token);
    $nomeH = h($nome);

    $html = "<p>Olá, <b>$nomeH</b>!</p>"
          . "<p>Para ativar sua conta na Floratta, confirme que este e-mail é seu:</p>"
          . "<p><a href='$link' style='background:#40916c;color:#fff;padding:10px 18px;text-decoration:none;border-radius:6px'>Confirmar meu e-mail</a></p>"
          . "<p>Ou copie e cole este endereço no navegador:<br>$link</p>"
          . "<p>O link vale por 24 horas. Se você não fez esse cadastro, ignore esta mensagem.</p>";

    $texto = "Olá, $nome! Para ativar sua conta na Floratta acesse: $link (válido por 24 horas). "
           . "Se você não fez esse cadastro, ignore esta mensagem.";

    return enviar_email($destino, $nome, 'Confirme seu e-mail - Floratta', $html, $texto);
}

function email_codigo_recuperacao($destino, $nome, $codigo)
{
    $nomeH = h($nome);

    $html = "<p>Olá, <b>$nomeH</b>!</p>"
          . "<p>Recebemos um pedido para trocar a senha da sua conta na Floratta.</p>"
          . "<p>Seu código de verificação é:</p>"
          . "<p style='font-size:28px;letter-spacing:6px'><b>$codigo</b></p>"
          . "<p>O código vale por 15 minutos. Se não foi você, ignore este e-mail: sua senha continua a mesma.</p>";

    $texto = "Olá, $nome! Seu código para trocar a senha na Floratta é: $codigo (vale 15 minutos). "
           . "Se não foi você, ignore este e-mail.";

    return enviar_email($destino, $nome, 'Código para recuperar sua senha - Floratta', $html, $texto);
}

function email_senha_alterada($destino, $nome)
{
    $quando = date('d/m/Y \à\s H:i');
    $nomeH = h($nome);

    $html = "<p>Olá, <b>$nomeH</b>!</p>"
          . "<p>A senha da sua conta na Floratta foi alterada em $quando.</p>"
          . "<p>Se não foi você, recupere a senha novamente pelo site o quanto antes.</p>";

    $texto = "Olá, $nome! A senha da sua conta na Floratta foi alterada em $quando. "
           . "Se não foi você, recupere a senha novamente pelo site.";

    return enviar_email($destino, $nome, 'Sua senha foi alterada - Floratta', $html, $texto);
}

function email_compra($destino, $nome, $numero, $itens, $pagamento, $total)
{
    $quando = date('d/m/Y \à\s H:i');
    $nomeH = h($nome);
    $totalFmt = 'R$ ' . number_format($total, 2, ',', '.');

    $linhasHtml = '';
    $linhasTexto = '';
    foreach($itens as $i){
        $sub = $i['preco'] * $i['quantidade'];
        $linhasHtml .= '<tr>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd">' . h($i['nome']) . '</td>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd;text-align:center">' . (int)$i['quantidade'] . '</td>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd;text-align:right">R$ ' . number_format($sub, 2, ',', '.') . '</td>'
            . '</tr>';
        $linhasTexto .= '- ' . $i['nome'] . ' (x' . (int)$i['quantidade'] . ') - R$ ' . number_format($sub, 2, ',', '.') . "\n";
    }

    $html = "<p>Olá, <b>$nomeH</b>!</p>"
          . "<p>Sua compra foi confirmada. Confira os detalhes:</p>"
          . "<p><b>Pedido:</b> #$numero<br><b>Data:</b> $quando<br><b>Pagamento:</b> " . h($pagamento) . "</p>"
          . "<table style='border-collapse:collapse;width:100%;max-width:520px'>"
          . "<tr style='background:#f0f0f0'><th style='padding:6px 10px;text-align:left'>Planta</th>"
          . "<th style='padding:6px 10px'>Qtd</th><th style='padding:6px 10px;text-align:right'>Subtotal</th></tr>"
          . $linhasHtml
          . "</table>"
          . "<p style='font-size:18px'><b>Total: $totalFmt</b></p>"
          . "<p>Obrigada por comprar na Floratta!</p>";

    $texto = "Olá, $nome!\n\nSua compra foi confirmada.\nPedido: #$numero\nData: $quando\nPagamento: $pagamento\n\n"
           . $linhasTexto . "\nTotal: $totalFmt\n\nObrigada por comprar na Floratta!";

    return enviar_email($destino, $nome, "Sua compra na Floratta - Pedido #$numero", $html, $texto);
}

function email_admin($destino, $nome, $assunto, $mensagem)
{
    $nomeH = h($nome);

    $html = "<p>Olá, <b>$nomeH</b>!</p>"
          . "<p>" . nl2br(h($mensagem)) . "</p>"
          . "<hr><p style='color:#777;font-size:12px'>Floratta - você recebeu este e-mail por ter cadastro em nosso site.</p>";

    $texto = "Olá, $nome!\n\n$mensagem\n\nFloratta";

    return enviar_email($destino, $nome, $assunto, $html, $texto);
}

?>
