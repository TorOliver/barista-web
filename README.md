# ☕ Barista Web - Painel Administrativo e Website

Sistema de gerenciamento de conteúdo (CMS) e portal web para cafeterias e serviços de barista. O projeto foi construído em PHP e MySQL, e passou por uma **modernização completa de infraestrutura** para garantir compatibilidade nativa com o **PHP 8+**.

---

## 🚀 Funcionalidades

- **Gerenciador de Slider:** Upload e remoção de imagens do slider principal com visualização e recorte dinâmico.
- **Gestão de Serviços e Cardápio:** Cadastro, edição, exclusão e busca em tempo real (AJAX) dos itens do menu (cafés, acompanhamentos, sobremesas).
- **Galeria de Fotos & Páginas Institucionais:** Administração de fotos e textos da seção "Sobre".
- **Galeria de Vídeos do YouTube:** Adição e exibição de vídeos institucionais usando a API oEmbed do YouTube.
- **Geração Automática de Miniaturas (Thumbnails):** Recorte proporcional dinâmico para imagens em todas as seções do site.
- **Auditoria / Logs de Sistema:** Registro e controle automático de ações realizadas no painel administrativo.

---

## 🛠️ Tecnologias Utilizadas

- **Linguagem Backend:** PHP 8.x
- **Banco de Dados:** MySQL 8.x
- **Processamento de Imagens:** PHP GD (Nativo)
- **Front-end:** HTML5, CSS3, JavaScript, jQuery, AJAX
- **Integrações Externas:** YouTube oEmbed JSON API

---

## 🔄 Modernizações e Correções Aplicadas (Compatibilidade PHP 8)

Este projeto legado passou pelas seguintes melhorias estruturais:

1. **Camada de Compatibilidade MySQL (`mysql-shim.php`):** Tradução transparente das funções legadas `mysql_*` para `mysqli_*`, permitindo a execução segura no PHP 8 sem reescrever todas as queries do sistema.
2. **Substituição do Adobe Flash por HTML5/AJAX:** O antigo *Uploadify v2* (baseado em Flash `.swf`) foi removido e substituído por um formulário de upload moderno em **HTML5 (`FormData` + AJAX)**.
3. **Migração do WideImage para PHP GD Nativo:** A biblioteca descontinuada *WideImage* (incompatível com o tipo de dado `GdImage` do PHP 8) foi totalmente substituída por scripts leves de processamento em **PHP GD nativo** na pasta `thumb_makers/`.
4. **Atualização da API do YouTube:** A antiga API v2 do YouTube (`gdata.youtube.com`, descontinuada em 2015) foi substituída pelo endpoint moderno **YouTube oEmbed API**.
5. **Ajustes de Charset e Encoding:** Correção de incompatibilidades de codificação de caracteres (mismatch entre Latin1 e UTF-8) para exibição correta de acentuação em português (`é`, `ç`, `ã`).

---

## 📋 Requisitos do Sistema

- **Servidor Web:** Apache / Nginx (XAMPP, WAMP, Docker ou ambiente Linux standalone).
- **Versão do PHP:** PHP `8.0` ou superior.
- **Extensão PHP:** `gd` ativada no arquivo `php.ini`.
- **Banco de Dados:** MySQL `5.7` ou `8.x` / MariaDB.

---

## ⚙️ Instalação e Configuração Local

### 1. Clonar o Repositório
```bash
git clone [https://github.com/TorOliver/barista-web.git](https://github.com/TorOliver/barista-web.git)
cd barista-web