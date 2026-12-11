# Requisitos Imutáveis — Fase 1.5 (Moodle)

> Contrato permanente para qualquer refatoração visual ou técnica do portal FicTech.
> Nenhuma alteração de design pode remover, renomear, reordenar ou fundir os itens abaixo.
> Última revisão: 11/12/2026.

## 1. Escopo de páginas

O portal deve ter **exatamente quatro páginas principais**, com estes nomes e caminhos na raiz do projeto:

1. `index.html` — Home.
2. `quem-somos.html` — história e frentes de extensão.
3. `personas.html` — perfis dos cinco integrantes.
4. `contato.php` — formulário funcional integrado ao MySQL e ao envio de e-mail.

Os nomes das páginas, das imagens em `imgs/` e a lógica de back-end em PHP são imutáveis.

## 2. Home (`index.html`) — 5 dobras obrigatórias

A Home deve apresentar **cinco dobras na ordem exata abaixo**, sem seções obrigatórias fora de ordem e sem substituir uma dobra por outra:

1. **Foto da equipe no IFSP Campus Guarulhos.**
   - Usar `imgs/Foto_grupo.png` em proporção `16:9`.
   - Destacar a foto da equipe como parte principal da abertura.
   - Incluir título, subtítulo e chamadas para ação para `quem-somos.html` e `contato.php`.

2. **Missão, Visão e Valores.**
   - Apresentar os três conteúdos institucionais de forma clara e completa.
   - Manter os textos institucionais definidos em `docs/CONTEXT.md` e `docs/DESIGN.md`.

3. **Quatro cards das ações de extensão.**
   - Exatamente: **Consultoria**, **Capacitação**, **Prestação de Serviço** e **Projetos de Engenharia**.
   - Cada card deve ter descrição objetiva e link direto para a seção correspondente em `quem-somos.html` (`#consultoria`, `#capacitacao`, `#prestacao-de-servico`, `#projetos-de-engenharia`).

4. **Cards das cinco personas.**
   - Exibir os cinco integrantes: **Lucas, João Vitor, Enzo Gabriel, Gustavo e Nikolas**.
   - Usar retratos em proporção `3:4` com os caminhos exatos:
     - `imgs/lucas.jfif`
     - `imgs/joao.jpeg`
     - `imgs/enzo.jpeg`
     - `imgs/gustavo.jpeg`
     - `imgs/nikolas.jpeg`
   - Cada card deve linkar para a ficha correspondente em `personas.html` (`#lucas`, `#joao`, `#enzo`, `#gustavo`, `#nikolas`).

5. **Localização do IFSP Campus Guarulhos + rodapé.**
   - Destacar a localização do campus com endereço e link para o Google Maps.
   - Incluir navegação rápida e créditos institucionais no rodapé.

## 3. Quem Somos (`quem-somos.html`)

- Narrar a história da FicTech na curricularização da extensão do IFSP Campus Guarulhos.
- Apresentar as **quatro seções detalhadas** das ações de extensão:
  - Consultoria (`#consultoria`).
  - Capacitação (`#capacitacao`).
  - Prestação de Serviço (`#prestacao-de-servico`).
  - Projetos de Engenharia (`#projetos-de-engenharia`).
- Cada frente deve explicar a atuação, trazer um exemplo prático e uma chamada para `contato.php`.
- Incluir atalhos de navegação para as quatro frentes.

## 4. Personas (`personas.html`)

- Exibir os perfis completos dos cinco integrantes:
  - Lucas de Sousa e Silva.
  - João Vitor Souza da Silva.
  - Enzo Gabriel Cortinove Gomes.
  - Gustavo Menezes Garcia.
  - Nikolas Alcantara Deodato.
- Preservar, para cada integrante, os dados de `docs/DESIGN.md`:
  - papel no projeto;
  - perfil profissional;
  - habilidades;
  - responsabilidades;
  - ferramentas e tecnologias;
  - objetivo.
- Incluir navegação rápida por integrante no topo da listagem.

## 5. Contato (`contato.php`)

- Formulário funcional com **exatamente** os campos: `nome`, `email`, `assunto` e `conteudo`.
- O formulário deve usar `action="contato.php"` e `method="post"`.
- Preservar o token CSRF (`name="csrf"`).
- Integração com MySQL e envio de e-mail mantidos no bloco PHP superior.
- Preservar os feedbacks com as classes `.notice` (sucesso) e `.notice-error` (erro).

## 6. Restrições técnicas imutáveis

- **Não alterar** o bloco PHP superior de `contato.php`: `saveAndNotify`, conexão PDO, `fictech-config.php`, validação CSRF, headers HTTP `303`/`400`/`422`/`503` e disparo de `mail()`.
- **Não alterar** `action="contato.php"`, `method="post"`, os atributos `name` dos inputs (`csrf`, `nome`, `email`, `assunto`, `conteudo`) nem os IDs/classes de feedback.
- **Não renomear** nem mover arquivos de `imgs/`.
- **Não renomear** as quatro páginas principais.
- Manter a fonte `'Plus Jakarta Sans'` no sistema visual.

## 7. Validação obrigatória antes de publicar

```bash
php -l contato.php
node --check main.js
```

Conferir também:

- links internos entre as quatro páginas;
- âncoras das quatro frentes e das cinco personas;
- referências de imagem com os caminhos exatos de `imgs/`;
- formulário com os quatro campos e feedbacks intactos;
- responsividade em desktop, tablet e celular;
- navegação por teclado e menu mobile com `aria-expanded`.
