# AdegaControl — Sistema de Gerenciamento de Estoque

## 1. Problema e solução
**Problema:** o controle manual de estoque em adegas pode gerar perdas, falta de bebidas específicas e dificuldade no acompanhamento de lotes, quantidades e preços.

**Solução:** aplicação web local para cadastrar e consultar produtos, além de registrar entradas e saídas. O saldo é atualizado no banco de dados a cada movimentação.

## 2. Requisitos contemplados
- Cadastro de produtos: nome, categoria, safra/ano, preço e quantidade inicial.
- Listagem do estoque com busca por nome/categoria.
- Indicadores de quantidade de produtos, unidades e itens com estoque baixo.
- Movimentação de entrada e saída.
- Bloqueio de saída maior que o saldo disponível.
- Histórico das movimentações gravado na tabela `movimentacoes`.

## 3. Tecnologias
PHP 8+, HTML5, CSS3, MySQL/MariaDB e PDO.

## 4. Estrutura
```text
sistema_adega/
├── conexao.php
├── funcoes.php
├── index.php
├── cadastrar.php
├── movimentacao.php
├── style.css
├── schema.sql
└── README.md
```

## 5. Como executar no XAMPP
1. Inicie **Apache** e **MySQL** no painel do XAMPP.
2. Copie a pasta `sistema_adega` para `C:\\xampp\\htdocs\\`.
3. Abra `http://localhost/phpmyadmin`.
4. Vá em **Importar**, selecione `schema.sql` e execute. O script cria o banco `adega_db`, as tabelas e alguns produtos de demonstração.
5. Confira em `conexao.php` se host, usuário e senha correspondem à sua instalação. No XAMPP padrão, geralmente são `localhost`, `root` e senha vazia.
6. Acesse `http://localhost/sistema_adega/`.

## 6. Teste rápido
1. Cadastre um produto com quantidade inicial 10.
2. Registre uma entrada de 5: o saldo deverá ficar 15.
3. Registre uma saída de 3: o saldo deverá ficar 12.
4. Tente retirar 20: o sistema deve bloquear a operação e manter o saldo em 12.

## Observações
- O preço é armazenado como `DECIMAL(10,2)`, adequado para valores monetários.
- As consultas usam prepared statements PDO e as saídas HTML passam por `htmlspecialchars`.
- A movimentação usa transação e bloqueio da linha (`SELECT ... FOR UPDATE`) para evitar atualização concorrente inconsistente.
- Este é um protótipo acadêmico/local. Antes de publicar na internet, implemente autenticação, autorização por perfil, configuração de credenciais fora do código, HTTPS, backups e validações adicionais.
