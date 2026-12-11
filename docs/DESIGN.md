# Design System — FicTech

> Documento de referência visual do portal. Os requisitos imutáveis da Fase 1.5 estão em [`docs/REQUIREMENTS.md`](REQUIREMENTS.md).
> Última revisão: 11/12/2026.

## 1. Direção visual

**Sistema Visual Claro & Roxo Pastel.**

A FicTech é uma startup acadêmica de extensão do IFSP Campus Guarulhos. O portal deve parecer uma publicação editorial feita no campus: papel off-white quente, tinta ameixa, lavanda em faixas generosas e violeta como acento de ação. A composição é assimétrica e respirável, com fios finos, tipografia expressiva e imagens tratadas como parte da narrativa — não como decoração dentro de caixas repetitivas.

Referências de composição: cadernos de projeto, programas de exposição, suplementos culturais e documentação acadêmica bem impressa. O resultado deve ser **claro, criativo e institucional**, sem dark mode, sem neon, sem glassmorphism e sem o padrão genérico de grade de cards idênticos.

## 2. Cores

| Token | Valor | Uso |
|---|---|---|
| `--paper` | `#FAF9FC` | Fundo principal off-white quente |
| `--paper-soft` | `#FFFFFF` | Superfícies de formulário e cards de contraste |
| `--lavender` | `#F3EEFA` | Faixas institucionais, exemplos, estados ativos |
| `--lavender-strong` | `#EAE0F8` | Blocos de apoio, retratos, marca |
| `--ink` | `#181123` | Texto principal, ameixa profundo |
| `--ink-soft` | `#524863` | Texto secundário, grafite ameixa |
| `--violet` | `#6D28D9` | Ações, links, acentos e foco |
| `--violet-light` | `#8B5CF6` | Apoio de acento e detalhes |
| `--line` | `rgba(109, 40, 217, 0.14)` | Bordas e fios sutis |
| `--line-strong` | `rgba(109, 40, 217, 0.28)` | Divisores e contornos de campos |

Regras:

- Bordas sempre finas: `1px solid var(--line)` ou `var(--line-strong)`.
- Não usar neon, gradientes de texto, brilho colorido ou sombras duras.
- Sombras, quando existirem, têm deslocamento e desfoque suaves, em baixa opacidade.
- O rodapé pode usar `--ink` como fecho editorial; o restante do portal permanece claro.
- Seleção de texto: fundo `--violet`, texto branco.
- Foco visível: contorno `2px solid var(--violet)` com `outline-offset: 3px`.

## 3. Tipografia

- **Família:** `'Plus Jakarta Sans'`, sans-serif, com fallback `Arial`.
- **Pesos carregados:** 400, 500, 600, 700 e 800.
- **Corpo:** `1rem`, peso 400, `line-height: 1.7`, medida de 60–70 caracteres.
- **Lead:** `clamp(1.05rem, 1.5vw, 1.25rem)`, cor `--ink-soft`, medida máxima de 50 caracteres.
- **H1:** `clamp(2.9rem, 6.4vw, 5.6rem)`, peso 800, `line-height: 1.02`, `letter-spacing: -0.04em`.
- **H2:** `clamp(2.1rem, 4.2vw, 3.6rem)`, peso 800, `letter-spacing: -0.035em`.
- **H3:** `1.2rem` a `1.35rem`, peso 700.
- **Rótulos e metadados:** `0.75rem` a `0.85rem`, peso 700–800; usar caixa alta apenas quando o rótulo for um dado curto, nunca como kicker acima de título.
- **Títulos:** `text-wrap: balance`; corpo: `text-wrap: pretty`.
- **Ritmo:** mais espaço acima de um título do que abaixo; seções com `clamp(4.5rem, 9vw, 8rem)` de respiro vertical.
- Não usar kicker/eyebrow acima de títulos. O título carrega o próprio peso.

## 4. Espaçamento, grid e formas

- **Container:** `min(1180px, 100% - 3rem)`; no celular, `100% - 2.25rem`.
- **Escala de espaçamento:** base 4px; usar `0.5rem`, `0.75rem`, `1rem`, `1.5rem`, `2rem`, `3rem`, `4rem`, `6rem`.
- **Seções:** `padding-block: clamp(4.5rem, 9vw, 8rem)`.
- **Raio:** 24px para faixas e mídia principal, 18px para cards e exemplos, 12px para campos e botões pequenos.
- **Botões:** pílula, altura mínima de 50px, padding horizontal de 1.35rem.
- **Cards de extensão:** composição assimétrica em 12 colunas (7/5 e 5/7), não quatro caixas iguais.
- **Equipe:** grade de cinco retratos `3:4`, com deslocamento vertical alternado no desktop.
- **Personas:** ficha editorial em duas colunas, retrato `3:4` à esquerda e dados à direita.
- **Contato:** coluna de orientação à esquerda, formulário branco à direita.
- **Divisores:** fios de 1px substituem caixas quando o conteúdo pede continuidade.

## 5. Componentes e estados

### Cabeçalho

- Sticky, fundo de papel semitransparente com desfoque leve apenas para legibilidade.
- Marca: símbolo quadrado lavanda com “F.” em violeta + wordmark “FicTech”.
- Navegação em pílulas discretas; link ativo com fundo lavanda e texto violeta.
- Mobile: botão “Menu” com `aria-expanded`; painel vertical branco abaixo do cabeçalho.

### Botões e links

- **Primário:** fundo `--violet`, texto branco; hover em violeta mais profundo.
- **Fantasma:** fundo transparente, borda `--line-strong`, texto violeta; hover lavanda.
- **Link editorial:** texto violeta, sublinhado fino, seta desenhada em SVG; hover com sublinhado cheio.
- Todo controle tem hover, foco visível, ativo e desabilitado quando aplicável.
- Ícones são SVGs desenhados, traço 1.5–1.6, nunca emojis.

### Cards de extensão

- Superfície branca ou lavanda, borda fina, raio 24px.
- Ícone circular, título grande, descrição curta e link ao pé.
- Hover: borda mais forte, elevação discreta e deslocamento de 2–3px.

### Formulário

- Campos com fundo `--paper`, borda `--line-strong`, raio 12px.
- Foco: borda violeta + anel `rgba(109, 40, 217, 0.12)`.
- Rótulos sempre visíveis e associados por `for`.
- Feedback de sucesso: fundo verde muito claro, borda verde suave, texto verde escuro.
- Feedback de erro `.notice-error`: fundo rosado claro, borda rosada, texto vinho.
- Classes e nomes de campo são imutáveis: `csrf`, `nome`, `email`, `assunto`, `conteudo`.

## 6. Imagens

- Hero e foto institucional: `imgs/Foto_grupo.png`, proporção `16:9`, `object-fit: cover`.
- Retratos: `3:4`, caminhos exatos em `imgs/`:
  - `imgs/lucas.jfif`
  - `imgs/joao.jpeg`
  - `imgs/enzo.jpeg`
  - `imgs/gustavo.jpeg`
  - `imgs/nikolas.jpeg`
- Retratos quadrados podem ser recortados por `object-fit: cover`, com foco no rosto.
- Legendas curtas, com ponto violeta; imagens decorativas recebem `alt=""` quando o nome já está no texto adjacente.

## 7. Movimento

- Uma única gramática: transições de 180–500ms com ease-out exponencial.
- Micro-interações: elevação de cards, zoom leve de retrato, seta que desloca 2px, sublinhado de link.
- Sem animações de entrada que escondam conteúdo; a página é visível por padrão.
- Respeitar `prefers-reduced-motion: reduce`.

## 8. Integrantes da equipe & personas

### 1. Lucas de Sousa e Silva
- **Papel:** Scrum Master Líder / Desenvolvedor Back-end
- **Perfil:** Estudante de Análise e Desenvolvimento de Sistemas com interesse em automação e dados. Responsável pela coordenação de tarefas e backend.
- **Habilidades:** Programação JS/Python, Banco de Dados PostgreSQL, Hospedagem.
- **Ferramentas:** Python, JavaScript, AppScript, PostgreSQL, C, Git/GitHub, IA.
- **Objetivo:** Liderar o grupo com o suplente e construir a aplicação funcional backend.

### 2. João Vitor Souza da Silva
- **Papel:** Scrum Master Suplente / Desenvolvedor Back-end
- **Perfil:** Técnico em Dev. de Sistemas e estudante de ADS. Forte resolução de problemas e aprendizado rápido.
- **Habilidades:** Programação C/Java, Banco de Dados, Engenharia de Prompt.
- **Ferramentas:** Java, C, PHP, SQL, Figma, Canva, Pacote Office, GitHub.
- **Objetivo:** Organizar entregas com o Líder, liderar backend e supervisionar a qualidade.

### 3. Enzo Gabriel Cortinove Gomes
- **Papel:** Desenvolvedor Front-End
- **Perfil:** Estudante de ADS focado em desenvolvimento de software full-stack e visual.
- **Habilidades:** Programação C, Java e Python; Banco de dados MySQL.
- **Ferramentas:** Java, C, Python, Django, SQL, HTML, CSS, Git/GitHub, Photoshop, Illustrator.
- **Objetivo:** Desenvolver o front-end garantindo usabilidade e integração com backend/banco de dados.

### 4. Gustavo Menezes Garcia
- **Papel:** Desenvolvedor de Banco de Dados & Tester
- **Perfil:** Estudante de ADS focado na modelagem de dados e regras de negócio.
- **Habilidades:** Desenvolvimento Back-end, Full-stack, Lógica de programação.
- **Ferramentas:** Python, C, MySQL, HTML, CSS, JavaScript, Pacote Office, GitHub.
- **Objetivo:** Desenvolver a estrutura de banco de dados e realizar testes de qualidade do sistema.

### 5. Nikolas Alcantara Deodato
- **Papel:** Desenvolvedor Front-End
- **Perfil:** Estudante de ADS com interesse em design, web dev e segurança da informação.
- **Habilidades:** Design de Interfaces, Full Stack, Segurança de Dados, Web Scraping (Python).
- **Ferramentas:** Python, C, JavaScript, HTML, CSS, TypeScript, Git e GitHub.
- **Objetivo:** Atuar na construção da interface e segurança visual do projeto.

## 9. Arquitetura das páginas

### Home (`index.html`) — 5 dobras obrigatórias
1. **Hero editorial:** foto da equipe no IFSP (`16:9`), título forte, subtítulo e CTAs para `quem-somos.html` e `contato.php`.
2. **Institucional:** faixa lavanda com Missão, Visão e Valores em três colunas separadas por fios.
3. **Ações de extensão:** quatro cards assimétricos — Consultoria, Capacitação, Prestação de Serviço e Projetos de Engenharia — com link para a seção correspondente em `quem-somos.html`.
4. **Equipe:** cinco retratos `3:4` com nome, papel e link para `personas.html#id`.
5. **Localização e rodapé:** destaque para o IFSP Campus Guarulhos, endereço, link do Google Maps, navegação rápida e créditos.

### Quem Somos (`quem-somos.html`)
- Introdução editorial e história da FicTech na curricularização da extensão.
- Foto institucional da equipe.
- Barra de atalhos para as quatro frentes.
- Quatro blocos editoriais com explicação, exemplo prático e CTA para `contato.php`.
- Fecho com convite ao contato.

### Personas (`personas.html`)
- Introdução editorial e navegação rápida pelos cinco nomes.
- Cinco fichas com retrato, papel, perfil, habilidades, responsabilidades, ferramentas e objetivo.
- Dados preservados de `docs/DESIGN.md`.

### Contato (`contato.php`)
- Introdução editorial.
- Orientações e passos à esquerda; formulário claro e espaçado à direita.
- Campos `nome`, `email`, `assunto`, `conteudo` e `csrf`.
- Bloco PHP superior intocado, com MySQL, CSRF, headers e `mail()`.

## 10. Instruções de ambiente

1. Manter todas as variáveis centralizadas em `style.css`.
2. Visualizar o front-end com **Live Server** no VS Code.
3. Testar o formulário em ambiente PHP com o arquivo `fictech-config.php` fora do diretório público.
4. Validar sempre com `php -l contato.php` e `node --check main.js`.
5. `PRODUCT.md`, `DESIGN.md` e `REQUIREMENTS.md` são a fonte de verdade para auditorias e manutenções.
