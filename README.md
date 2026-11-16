# 🎨 StreetArt Shop — E-commerce de Arte Urbana & Insumos para Graffiti

Trabalho Final Individual da disciplina de **Desenvolvimento Web II** — **IFRS Campus Canoas**  
**Professor Orientador:** Dr. Marcio Bigolin  
**Aluno:** Alexandre Konrad  

---

## 🔗 Links Oficiais de Entrega
- **Repositório Git Público:** [https://github.com/SEU_USUARIO/street-art-shop](https://github.com/SEU_USUARIO/street-art-shop)
- **Aplicação em Produção (Deploy):** [https://SEU_DOMINIO_AQUI](https://SEU_DOMINIO_AQUI)

---

## 🔑 Credenciais de Teste (Seeds)

| Perfil | E-mail | Senha | Permissões |
| :--- | :--- | :--- | :--- |
| **Administrador (`ADMIN`)** | `admin@streetart.com` | `123456` | Acesso total ao dropdown **Gestão** (CRUD de Categorias, Artistas/Marcas, Tags e Produtos com Upload), além do Carrinho e Consultor IA. |
| **Cliente (`CLIENT`)** | `lucas@streetart.com` | `123456` | Navegação no catálogo, filtros, detalhamento de produtos, Carrinho de Compras (SPA React) e Consultor IA. |

---

## 🏛️ Arquitetura e Padrões de Projeto Implementados

O sistema adota uma **Arquitetura Híbrida Pragmática** em **PHP 8.1+ puro ("cru", zero frameworks/Composer)** combinada com uma **Ilha SPA em React 18 + React Router v6**:

1. **Front Controller & Autoloader (`index.php`):**
   - Ponto único de entrada para páginas MVC (`?module=X&action=Y`), utilizando `spl_autoload_register` para carregamento automático das classes em `config/`, `controller/`, `model/`, `tools/`, `tools/dto/` e `tools/enum/`.
2. **Conexão Singleton com PDO (`config/Database.php`):**
   - Garante uma única instância `PDO` por requisição HTTP, configurada com `ERRMODE_EXCEPTION` e *Prepared Statements* nativos contra *SQL Injection*.
3. **Superclasse Abstrata `Model` (`model/Model.php`):**
   - Fornece herança da conexão `$this->db` e encapsulamento dinâmico via métodos mágicos (`__get`, `__set`, `__isset`).
4. **Data Transfer Objects (`tools/dto/*`) & Contrato Estrito de Nomenclatura:**
   - Separação rigorosa entre o banco de dados MySQL (`snake_case` com prefixo de chave: `id_product`, `fk_id_category`) e a camada de aplicação/JSON/React (`camelCase` com prefixo da entidade: `productId`, `categoryId`).
5. **Backed Enum (`tools/enum/UserRole.php`):**
   - Controle de acesso baseado em papéis (`UserRole::CLIENT` e `UserRole::ADMIN`) utilizando recursos nativos do PHP 8.1+.
6. **Ilha SPA em React + React Router (`react/` -> `public/js/app.bundle.js`):**
   - Gerencia o Carrinho de Compras (`n..n` na tabela `cart` via `api/cart.php`) e o Consultor Técnico de Arte Urbana (`api/ai_consultant.php`) via `fetch` (AJAX) sem recarregamento de página.
7. **Consumo Real de LLM via `cURL` (`api/ai_consultant.php`):**
   - Integração direta via `cURL` nativo do PHP com a API **Google Gemini 2.5 Flash**, injetando o catálogo real do banco MySQL no *System Prompt* para recomendações técnicas contextualizadas.
8. **Sistema de Auditoria em Arquivo (`tools/Logger.php` -> `logs/system.log`):**
   - Registra todas as rotas e ações executadas com carimbo de data/hora, IP, identificação do usuário e método HTTP, protegido contra leitura externa via `.htaccess`.

---

## ✅ Checklist de Requisitos do Edital

- [x] **Zero Frameworks no PHP:** PHP 8.1+ puro com PDO e Prepared Statements.
- [x] **2 Cadastros Simples:** Categorias (`category`) e Artistas/Marcas (`brand`).
- [x] **1 Cadastro `1..n`:** Produtos (`product` vinculado a `category` e `brand`) com upload físico de imagem (`uploads/products/`).
- [x] **2 Cadastros `n..n`:**
  1. Associação de Produtos e Tags (`product_tag`) com transação atômica PDO (`beginTransaction`/`commit`/`rollBack`).
  2. Carrinho de Compras (`cart` associando `user` e `product`).
- [x] **2 Telas de Listagem Públicas:** Catálogo de Produtos (`?module=product&action=list`) e Vitrine de Artistas/Marcas (`?module=brand&action=list`).
- [x] **1 Tela Única de Detalhamento Dinâmico:** `?module=product&action=detail&id=X`.
- [x] **Autenticação Completa:** Login (`session_regenerate_id`), Cadastro com validação Front/Back e upload de avatar (`uploads/avatars/`), Recuperação de senha por token.
- [x] **Páginas Institucionais, SEO & LGPD:** Termos de Serviço e Política Anti-Plágio (`?module=domain&action=terms`), Fale Conosco com disparo via `mail()` (`?module=domain&action=contact`), tags `<meta name="plagiarism-policy">` e Open Graph (`og:`) dinâmicas no `header.php`.
- [x] **React + React Router + Consumo de LLM + Logs em Arquivo.**

---

## 🚀 Como Executar Localmente (XAMPP)

1. Clone este repositório em `c:\xampp\htdocs\street-art-shop`.
2. Importe o arquivo `database/schema.sql` no seu MySQL/phpMyAdmin (criará o banco `street_art_shop` com as 7 tabelas e dados iniciais).
3. Copie o arquivo `.env.example` para `.env` e informe sua chave gratuita do Google AI Studio na variável `LLM_API_KEY`.
4. Acesse `http://localhost/street-art-shop/` no navegador.
5. *(Opcional — Recompilar o React):* O bundle de produção já está compilado em `public/js/app.bundle.js`. Caso edite arquivos em `react/src/`, execute `cd react && npm install && npm run build`.