<?php
declare(strict_types=1);

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function saveAndNotify(array $values): bool
{
    // Keep this file outside the public document root and outside Git.
    $documentRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/\\');
    $configPath = getenv('FICTECH_CONFIG') ?: dirname(__DIR__) . '/fictech-config.php';
    if (!is_readable($configPath)) {
        throw new RuntimeException('Arquivo de configuração indisponível.');
    }
    $config = require $configPath;
    if (!is_array($config)) {
        throw new RuntimeException('Configuração inválida.');
    }
    foreach (['dsn', 'db_user', 'db_password', 'mail_to', 'mail_from'] as $key) {
        if (!isset($config[$key]) || !is_string($config[$key])) {
            throw new RuntimeException('Configuração incompleta.');
        }
    }
    foreach (['mail_to', 'mail_from'] as $key) {
        if (!filter_var($config[$key], FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $config[$key])) {
            throw new RuntimeException('Endereço de notificação inválido.');
        }
    }

    $database = new PDO($config['dsn'], $config['db_user'], $config['db_password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $insert = $database->prepare(
        'INSERT INTO mensagens (nome, email, assunto, conteudo) VALUES (:nome, :email, :assunto, :conteudo)'
    );
    $insert->execute($values);
    $messageId = $database->lastInsertId();

    $plainText = "Mensagem #{$messageId} recebida no portal FicTech\n\n"
        . "Nome: {$values['nome']}\nE-mail: {$values['email']}\n"
        . "Assunto: {$values['assunto']}\n\n{$values['conteudo']}";
    $mailHeaders = [
        'From' => $config['mail_from'],
        'Reply-To' => $values['email'],
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];

    // The message is already durable. A mail failure must never ask the visitor to submit it again.
    $accepted = false;
    try {
        $accepted = mail($config['mail_to'], "FicTech: nova mensagem #{$messageId}", chunk_split(base64_encode($plainText)), $mailHeaders) === true;
        if ($accepted) {
            $update = $database->prepare('UPDATE mensagens SET notificacao_aceita_em = CURRENT_TIMESTAMP WHERE id = :id');
            $update->execute(['id' => $messageId]);
        } else {
            error_log("FicTech: notificação da mensagem #{$messageId} recusada pelo servidor de e-mail.");
        }
    } catch (Throwable $exception) {
        error_log("FicTech: falha ao processar a notificação da mensagem #{$messageId}.");
    }

    return $accepted;
}

$values = ['nome' => '', 'email' => '', 'assunto' => '', 'conteudo' => ''];
$csrf = '';
$notice = '';
$error = '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'GET' && $method !== 'POST' && $method !== 'HEAD') {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit;
}

$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => $secure, 'use_strict_mode' => true])) {
    http_response_code(503);
    $error = 'O formulário está temporariamente indisponível. Tente novamente mais tarde.';
} else {
    $_SESSION['fictech_csrf'] = $_SESSION['fictech_csrf'] ?? bin2hex(random_bytes(32));
    $csrf = $_SESSION['fictech_csrf'];

    if ($method === 'POST') {
        $limits = ['nome' => 120, 'email' => 254, 'assunto' => 160, 'conteudo' => 5000];
        $valid = true;
        foreach ($limits as $field => $limit) {
            $input = $_POST[$field] ?? '';
            $value = is_string($input) && strlen($input) <= $limit * 4 ? trim($input) : '';
            if (!preg_match('/\A.{1,' . $limit . '}\z/us', $value) || strpos($value, "\0") !== false) {
                $valid = false;
                continue;
            }
            $values[$field] = $value;
        }

        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($csrf, $token)) {
            http_response_code(400);
            $error = 'A sessão deste formulário expirou. Confira os campos e envie novamente.';
        } elseif (!$valid || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)
            || preg_match('/[\r\n]/', $values['nome'] . $values['email'] . $values['assunto'])) {
            http_response_code(422);
            $error = 'Confira o e-mail, preencha os quatro campos e respeite o limite de cada campo.';
        } else {
            try {
                $accepted = saveAndNotify($values);
                unset($_SESSION['fictech_csrf']);
                $_SESSION['fictech_notice'] = $accepted
                    ? 'Sua mensagem foi registrada. A equipe poderá responder pelo e-mail informado.'
                    : 'Sua mensagem foi registrada. O aviso à equipe por e-mail está pendente.';
                session_write_close();
                header('Location: contato.php', true, 303);
                exit;
            } catch (Throwable $exception) {
                error_log('FicTech: falha ao registrar a mensagem (' . get_class($exception) . ').');
                http_response_code(503);
                $error = 'Não foi possível registrar sua mensagem agora. Tente novamente em instantes.';
            }
        }
    } else {
        $notice = $_SESSION['fictech_notice'] ?? '';
        unset($_SESSION['fictech_notice']);
    }
    session_write_close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#FAF9FC">
  <meta name="description" content="Envie sua demanda de extensão para a equipe FicTech.">
  <title>Contato | FicTech</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="main.js" defer></script>
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.html" aria-label="F.FicTech, início"><span class="brand-mark" aria-hidden="true">F<span>.</span></span><span class="brand-word">Fic<span class="brand-accent">Tech</span></span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" hidden>
      <span>Menu</span>
      <span class="menu-toggle-icon" aria-hidden="true"></span>
    </button>
    <nav id="site-nav" class="site-nav" aria-label="Navegação principal">
      <a href="index.html">Início</a>
      <a href="quem-somos.html">Quem somos</a>
      <a href="personas.html">Equipe</a>
      <a href="contato.php" aria-current="page">Contato</a>
    </nav>
  </div>
</header>
<main id="conteudo">
  <section class="page-intro" aria-labelledby="page-title">
    <div class="container page-intro-grid">
      <h1 id="page-title">Conte o que você precisa.</h1>
      <p class="lead">Descreva a sua demanda para a equipe avaliar como a FicTech pode ajudar.</p>
    </div>
  </section>

  <section class="contact" aria-labelledby="form-title">
    <div class="container contact-grid">
      <aside class="contact-aside">
        <h2>Como funciona</h2>
        <p>Conte qual é o problema, quem será beneficiado e o que você espera alcançar. A equipe usa essas informações para avaliar a demanda e responder pelo e-mail informado.</p>
        <ol class="steps">
          <li>
            <span class="step-number" aria-hidden="true">1</span>
            <div><h3>Descreva a demanda</h3><p>Explique o contexto, o problema e o resultado esperado.</p></div>
          </li>
          <li>
            <span class="step-number" aria-hidden="true">2</span>
            <div><h3>Avaliação da equipe</h3><p>A FicTech verifica a aderência a uma das quatro frentes de extensão.</p></div>
          </li>
          <li>
            <span class="step-number" aria-hidden="true">3</span>
            <div><h3>Retorno por e-mail</h3><p>A equipe entra em contato pelo endereço informado para alinhar os próximos passos.</p></div>
          </li>
        </ol>
        <a class="arrow-link" href="quem-somos.html#frentes">Conhecer as frentes de extensão <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a>
      </aside>

      <div class="form-card">
        <h2 id="form-title">Envie sua mensagem</h2>
        <?php if ($notice): ?>
          <p class="notice" role="status"><?= escape($notice) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
          <p class="notice notice-error" role="alert"><?= escape($error) ?></p>
        <?php endif; ?>
        <?php if ($csrf !== ''): ?>
        <form action="contato.php" method="post">
          <input type="hidden" name="csrf" value="<?= escape($csrf) ?>">
          <div class="form-pair">
            <div class="field"><label for="nome">Nome</label><input id="nome" name="nome" autocomplete="name" maxlength="120" value="<?= escape($values['nome']) ?>" required></div>
            <div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= escape($values['email']) ?>" required></div>
          </div>
          <div class="field"><label for="assunto">Assunto</label><input id="assunto" name="assunto" maxlength="160" value="<?= escape($values['assunto']) ?>" required></div>
          <div class="field"><label for="conteudo-mensagem">Conteúdo</label><textarea id="conteudo-mensagem" name="conteudo" rows="6" maxlength="5000" required><?= escape($values['conteudo']) ?></textarea></div>
          <button type="submit" class="button">Enviar mensagem <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <a class="brand" href="index.html" aria-label="F.FicTech, início"><span class="brand-mark" aria-hidden="true">F<span>.</span></span><span class="brand-word">Fic<span class="brand-accent">Tech</span></span></a>
      <p>Projeto de curricularização da extensão do curso de ADS — IFSP Campus Guarulhos.</p>
    </div>
    <nav class="footer-nav" aria-label="Navegação do rodapé">
      <a href="index.html">Início</a>
      <a href="quem-somos.html">Quem somos</a>
      <a href="personas.html">Equipe</a>
      <a href="contato.php" aria-current="page">Contato</a>
    </nav>
    <div class="footer-meta">
      <a href="https://www.google.com/maps/search/?api=1&amp;query=IFSP%20Campus%20Guarulhos" target="_blank" rel="noopener">Localização do campus</a>
      <p>Av. Salgado Filho, 3501<br>Guarulhos – SP</p>
    </div>
    <div class="footer-legal">
      <p>© 2026 FicTech</p>
      <p>Extensão acadêmica · IFSP Campus Guarulhos</p>
    </div>
  </div>
</footer>
</body>
</html>
