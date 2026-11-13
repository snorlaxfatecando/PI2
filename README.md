# 🍷 Adega São Simão — AdegaControl

> Sistema Web de Gerenciamento e Controle de Estoque desenvolvido para a Adega São Simão.

## 📌 Sobre o Projeto

O **AdegaControl** é um sistema web desenvolvido com o objetivo de otimizar o gerenciamento de estoque da Adega São Simão, proporcionando maior organização e controle sobre os produtos comercializados pelo estabelecimento.

O projeto surgiu a partir de uma demanda real apresentada pelo proprietário da adega, que identificou a necessidade de uma solução informatizada para acompanhar os produtos disponíveis, registrar movimentações e facilitar o controle das quantidades em estoque.

A aplicação permite centralizar as informações dos produtos em uma interface intuitiva, facilitando as operações cotidianas e contribuindo para uma administração mais eficiente do estabelecimento.

## 🎯 Objetivo

Desenvolver uma aplicação web capaz de auxiliar o proprietário da Adega São Simão no gerenciamento de seu estoque, permitindo o cadastro e a consulta de produtos, o controle de entradas e saídas de mercadorias e o acompanhamento das quantidades disponíveis.

## ⚙️ Principais Requisitos Funcionais

O sistema contempla funcionalidades voltadas à administração e ao controle do estoque, permitindo:

- **RF01 — Cadastro de produtos:** registrar novos produtos informando nome, categoria, safra ou ano, preço e quantidade inicial.
- **RF02 — Consulta de produtos:** visualizar os produtos cadastrados e suas respectivas informações.
- **RF03 — Pesquisa de produtos:** localizar produtos por meio de buscas pelo nome ou categoria.
- **RF04 — Controle de estoque:** acompanhar a quantidade total de produtos e unidades disponíveis.
- **RF05 — Indicador de estoque baixo:** identificar automaticamente produtos com cinco ou menos unidades disponíveis.
- **RF06 — Registro de entradas:** adicionar quantidades ao estoque por meio do registro de movimentações de entrada.
- **RF07 — Registro de saídas:** registrar a retirada de produtos do estoque.
- **RF08 — Validação de movimentações:** impedir saídas com quantidade superior ao saldo disponível.
- **RF09 — Histórico de movimentações:** armazenar os registros de entradas e saídas, incluindo produto, tipo, quantidade, observação e data da movimentação.

## 💻 Tecnologias Utilizadas

- **PHP 8+:** responsável pela lógica de funcionamento, processamento das requisições e comunicação com o banco de dados.
- **HTML5:** utilizado para estruturar as páginas e os elementos da interface.
- **CSS3:** responsável pela estilização e identidade visual da aplicação.
- **MySQL:** utilizado para armazenamento e gerenciamento das informações do sistema.
- **PDO:** utilizado para estabelecer a conexão com o banco de dados e executar consultas de forma segura.

## 🗄️ Banco de Dados

O projeto utiliza o banco de dados **MySQL**, com duas tabelas principais:

- **produtos:** armazena as informações dos produtos cadastrados, incluindo nome, categoria, safra, preço e quantidade disponível.
- **movimentacoes:** registra as operações de entrada e saída de produtos, mantendo informações sobre quantidade, observações e data da movimentação.

O relacionamento entre as tabelas permite associar cada movimentação ao respectivo produto, mantendo a integridade das informações armazenadas.

## 📁 Estrutura do Projeto

A organização dos arquivos está distribuída da seguinte maneira:

```text
sistema_adega/
│
├── index.php           # Página principal e painel de estoque
├── cadastrar.php       # Cadastro de novos produtos
├── movimentacao.php    # Registro de entradas e saídas
├── conexao.php         # Configuração da conexão com o banco de dados
├── funcoes.php         # Funções auxiliares e validações
├── style.css           # Estilização da aplicação
├── schema.sql          # Estrutura e criação do banco de dados
└── README.md           # Documentação do projeto
```

## 🚀 Como Executar o Projeto

Para executar o sistema localmente, é necessário possuir o **XAMPP** instalado e configurado.

### Pré-requisitos

- [XAMPP](https://www.apachefriends.org/pt_br/index.html)
- PHP 8 ou superior
- MySQL ou MariaDB
- Navegador web

### Instalação

1. Clone este repositório:

   ```bash
   git clone URL_DO_REPOSITORIO
   ```

2. Copie a pasta do projeto para o diretório `htdocs` do XAMPP:

   ```text
   C:\xampp\htdocs\
   ```

3. Abra o painel de controle do XAMPP e inicie os serviços **Apache** e **MySQL**.

4. Acesse o phpMyAdmin pelo navegador:

   ```text
   http://localhost/phpmyadmin
   ```

5. Importe o arquivo `schema.sql`, localizado na pasta do projeto, para criar o banco de dados `adega_db`, suas tabelas e os registros iniciais de demonstração.

6. Caso necessário, configure as credenciais de acesso ao banco de dados no arquivo `conexao.php`.

7. Acesse a aplicação pelo navegador:

   ```text
   http://localhost/sistema_adega/
   ```

## 🧪 Testes de Funcionamento

Para verificar o funcionamento das principais funcionalidades, recomenda-se realizar os seguintes testes:

1. Cadastrar um produto com quantidade inicial de 10 unidades.
2. Registrar uma entrada de 5 unidades e verificar se o estoque é atualizado para 15.
3. Registrar uma saída de 3 unidades e verificar se o estoque é atualizado para 12.
4. Tentar registrar uma saída de 20 unidades e verificar se o sistema bloqueia a operação por estoque insuficiente.
5. Realizar pesquisas utilizando o nome e a categoria de produtos cadastrados.
6. Verificar se o indicador de estoque baixo identifica corretamente produtos com cinco ou menos unidades.

## 🔒 Considerações Técnicas

O sistema utiliza mecanismos para garantir maior segurança e consistência no tratamento das informações:

- Consultas parametrizadas por meio de **PDO Prepared Statements**.
- Tratamento e validação dos dados enviados pelos formulários.
- Proteção contra requisições CSRF por meio de tokens de sessão.
- Escape de conteúdo HTML para reduzir riscos de ataques XSS.
- Utilização de transações no banco de dados durante as movimentações.
- Bloqueio de registros durante operações de atualização para evitar inconsistências no estoque.
- Restrições no banco de dados para impedir quantidades e preços negativos.

## 📚 Finalidade Acadêmica

O projeto também possui finalidade acadêmica, proporcionando aos desenvolvedores a oportunidade de aplicar conhecimentos adquiridos durante a formação em Análise e Desenvolvimento de Sistemas.

Durante o desenvolvimento, foram trabalhados conceitos de desenvolvimento web, programação back-end, integração com banco de dados relacionais, modelagem de dados, levantamento de requisitos e boas práticas de programação.

Além do aprendizado técnico, o projeto proporciona uma experiência prática de desenvolvimento de software a partir de uma necessidade apresentada por um cliente real.

## 👨‍💻 Desenvolvedores

- **Valtir José Teixeira Corrêa**
- **João Pedhro Fabbris**

---

**Adega São Simão**  
📍 Rua São Simão, nº 319 — Cariobinha.
