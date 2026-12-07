# FicTech

Portal da FicTech, iniciativa acadêmica de extensão do curso de Análise e Desenvolvimento de Sistemas do IFSP Campus Guarulhos.

- [Início](index.html) — equipe no campus, missão, visão e valores, ações de extensão, perfis e localização.
- [Quem somos](quem-somos.html) — origem e quatro frentes de extensão.
- [Equipe](personas.html) — fichas profissionais dos cinco integrantes.
- [Contato](contato.php) — formulário PHP com registro em MySQL e notificação ao Scrum Master.

## Visualização local

Na raiz do projeto, rode `php -S 127.0.0.1:8000` e acesse [127.0.0.1:8000](http://127.0.0.1:8000). As páginas estáticas não exigem dependências nem etapa de build. O envio precisa de PDO MySQL, um banco configurado e um servidor de e-mail.

## Configuração no cPanel

1. No [assistente de bancos de dados do cPanel](https://docs.cpanel.net/cpanel/databases/database-wizard/), crie um banco MySQL e associe um usuário a ele. Importe [schema.sql](docs/schema.sql) pelo phpMyAdmin no banco escolhido. O usuário do site precisa de `SELECT`, `INSERT` e `UPDATE` na tabela `mensagens`.
2. Crie `fictech-config.php` fora da raiz pública, no diretório imediatamente acima da raiz pública configurada para o domínio. Se o arquivo estiver em outro local, configure `FICTECH_CONFIG` no ambiente do PHP com o caminho absoluto de um arquivo privado. Use o host, o nome do banco e o usuário completos fornecidos pelo cPanel.

   ```php
   <?php
   return [
       'dsn' => 'mysql:host=localhost;dbname=conta_fictech;charset=utf8mb4',
       'db_user' => 'conta_fictech_web',
       'db_password' => 'PREENCHER_FORA_DO_GIT',
       'mail_from' => 'caixa-autorizada@dominio-do-site.example',
       'mail_to' => 'email-confirmado-do-scrum-master@example.org',
   ];
   ```
3. Use como remetente uma caixa autorizada pela hospedagem e, como destinatário, o endereço confirmado do Scrum Master. O formulário usa o e-mail informado pelo visitante como endereço de resposta.
4. Com o site publicado em HTTPS e o PHP configurado para registrar erros apenas no servidor, envie uma mensagem de teste. Verifique o registro no MySQL e o recebimento na caixa postal. `notificacao_aceita_em` registra a aceitação pelo serviço de e-mail. Para acompanhar mensagens sem confirmação de encaminhamento, consulte `SELECT id, recebida_em FROM mensagens WHERE notificacao_aceita_em IS NULL ORDER BY id;`.

## Fluxo Git

Crie a branch de trabalho a partir da `main` e sincronize com `git pull --ff-only origin main` antes de editar. Envie a branch e abra um pull request para revisão do Scrum Master.

## Documentação de referência

- [Contexto e histórico](docs/CONTEXT.md)
- [Design e dados dos integrantes](docs/DESIGN.md)
- [Produto e público-alvo](docs/PRODUCT.md)
