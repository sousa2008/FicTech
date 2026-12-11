# 🧠 Contexto do Projeto: FicTech (Startup Acadêmica)

> **Aviso para IAs e LLMs:** Leia este documento inteiramente antes de sugerir ou gerar qualquer código para este repositório. Este arquivo contém o histórico de decisões técnicas, o design system e os objetivos de negócio da startup.

## 🎯 1. Visão Geral e Negócio
A **FicTech** é uma startup acadêmica criada como parte do projeto de curricularização de extensão do curso de Análise e Desenvolvimento de Sistemas (ADS) do **IFSP - Campus Guarulhos**.
* **Missão:** Desenvolver soluções tecnológicas inteligentes, aproximando a engenharia de software acadêmica das demandas reais da comunidade e empresas de Guarulhos.
* **Ações de Extensão Ofertadas:** Consultoria, Capacitação, Prestação de Serviço e Projetos de Engenharia.

## 📜 2. Histórico e Decisões Técnicas (O que já fizemos)
Para entender a estrutura atual, é crucial conhecer nossa trajetória:
* **Fase 1 (Nota 10):** Configuramos com sucesso o repositório no GitHub e a Integração Contínua (CI) com a hospedagem via cPanel (`fictech.simplifica.gru.br`).
* **Resolução de Infraestrutura:** Nosso servidor roda **LiteSpeed** (PHP). Tivemos problemas de erro 404 devido a permissões estritas (700) geradas por conflitos de Git. Atualmente, o padrão exigido no servidor é pasta raiz com permissão `0755` e arquivos com `0644`.
* **Evolução do Design (Adeus "AI Slop"):** A primeira versão da landing page possuía um layout genérico (imagens fora de contexto, botões mal posicionados). Substituímos por um layout profissional focado em tecnologia acadêmica. Em seguida, a identidade evoluiu de um dark mode neon para um **Sistema Visual Claro & Roxo Pastel**, editorial e espaçado, eliminando glassmorphism pesado, brilhos e grades repetitivas de cards. As subpáginas foram refeitas e o formulário foi integrado ao MySQL.
* **Fluxo de Trabalho Git:** Aprendemos a duras penas que o comando `git push --force` quebra o pipeline do cPanel. **Regra de Ouro:** Ninguém faz commit na `main`. Todo desenvolvimento acontece em branches (`feat/`, `fix/`, `chore/`) e a integração é feita via Pull Request após revisão do Scrum Master (Lucas).

## 📍 3. Estado Atual (Onde estamos)
A **Fase 1.5** está com o front-end concluído nas quatro páginas obrigatórias:
* `index.html` com as 5 dobras na ordem do contrato.
* `quem-somos.html` com a história da extensão no IFSP e as 4 frentes detalhadas.
* `personas.html` com as fichas completas dos 5 integrantes.
* `contato.php` com formulário funcional, persistência MySQL e notificação por e-mail.

O contrato imutável de requisitos está registrado em [`docs/REQUIREMENTS.md`](REQUIREMENTS.md) e deve ser consultado antes de qualquer refatoração.

## 🚀 4. Roadmap: O que falta para 100%

### Front-end (HTML/CSS)
- [x] **Home (`index.html`):** Foto real da equipe no IFSP Guarulhos em `16:9`, CTAs para `quem-somos.html` e `contato.php` e links dos 4 cards de extensão para as seções correspondentes.
- [x] **Página "Quem Somos" (`quem-somos.html`):** História da FicTech ligada à extensão do IFSP e 4 seções detalhadas das ações de extensão, cada uma com exemplo prático e CTA.
- [x] **Página "Personas" (`personas.html`):** Apresentação detalhada de Lucas, João Vitor, Enzo Gabriel, Gustavo e Nikolas, com navegação rápida e vínculo com os cards da Home.
- [x] **Responsividade:** Menu mobile acessível com `aria-expanded`, layout editorial adaptado a desktop, tablet e celular, formulário empilhado e rodapé reorganizado.

### Back-end e Infraestrutura (PHP/MySQL)
- [x] **Formulário de Contato (`contato.php`):** Página com campos Nome, E-mail, Assunto e Conteúdo, validação CSRF e feedbacks acessíveis.
- [x] **Banco de Dados:** Estrutura MySQL preparada para a tabela `mensagens` no cPanel.
- [x] **Integração PHP:** Inserção via PDO, headers HTTP 303/400/422/503 e notificação por `mail()` ao Scrum Master.
- [ ] **Publicação final e validação no cPanel** após revisão do Scrum Master.

## 🎨 5. Design System (Regras Visuais para a IA)

Tema **claro, editorial e roxo pastel**. O detalhamento completo está em [`docs/DESIGN.md`](DESIGN.md); os requisitos de conteúdo estão em [`docs/REQUIREMENTS.md`](REQUIREMENTS.md).

* **Fundos:** `#FAF9FC` (off-white quente) e `#FFFFFF`.
* **Superfícies e badges:** `#F3EEFA` (lavanda) e `#EAE0F8` (lavanda forte).
* **Texto:** `#181123` (ameixa profundo) e `#524863` (grafite ameixa).
* **Acentos:** `#6D28D9` (violeta) e `#8B5CF6` (violeta claro).
* **Bordas:** `1px solid rgba(109, 40, 217, 0.14)`.
* **Fonte:** `'Plus Jakarta Sans'`, com escala fluida em `clamp()`.
* **Estilo:** semântica HTML rigorosa, composição assimétrica, fios finos, respiro vertical amplo, sem dark mode, neon ou glassmorphism.
* **Estados:** foco visível em violeta; `.notice` e `.notice-error` legíveis em fundo claro; hover e ativo consistentes.
