# AdegaControl — Fase 3

Sistema web local para gerenciamento simples de uma adega: bebidas, alimentos, estoque e vendas.

## Problema e solução
O controle manual pode causar perdas, falta de produtos e dificuldade para acompanhar quantidades e preços. O AdegaControl centraliza o cadastro, a consulta, as entradas e saídas e o registro de vendas com baixa automática no estoque.

## Funcionalidades
- Login exclusivo do proprietário.
- Cadastro inicial de proprietário, disponível apenas antes da criação da primeira conta.
- Senha armazenada com `password_hash` e validada com `password_verify`.
- Dashboard com indicadores de estoque e vendas do dia.
- Abas separadas para bebidas e alimentos, usando a mesma tabela `produtos`.
- Cadastro de bebidas (vinho, cerveja, destilado, espumante) e alimentos (espetinho, lanche, porção, petisco).
- Busca de produtos por nome/categoria.
- Entrada e saída manual com bloqueio de saldo negativo.
- Registro de venda, cálculo do total e baixa automática do estoque.
- Histórico de vendas.
- Prepared statements PDO, validação de dados, token CSRF e transações.

## Tecnologias
PHP 8+, HTML5, CSS3, MySQL/MariaDB e PDO.

## Arquivos
`schema.sql`, `conexao.php`, `funcoes.php`, `configuracao.php`, `login.php`, `sair.php`, `topo.php`, `rodape.php`, `index.php`, `bebidas.php`, `alimentos.php`, `produtos_lista.php`, `produto_novo.php`, `estoque.php`, `venda_nova.php`, `vendas.php`, `style.css` e `DOCUMENTACAO_FASE3.md`.

## Instalação no XAMPP
1. Inicie Apache e MySQL.
2. Extraia a pasta `adega_control_fase3` em `C:\xampp\htdocs\`.
3. Acesse `http://localhost/phpmyadmin`, importe `schema.sql`.
4. Confira host, usuário e senha no `conexao.php`. No XAMPP padrão: `localhost`, `root`, senha vazia.
5. Abra `http://localhost/adega_control_fase3/`.
6. Na primeira execução, crie a conta do proprietário. Depois disso, a tela de configuração inicial fica bloqueada.
7. Entre pelo login.

## Roteiro de testes
1. Abrir uma página interna sem login: deve redirecionar ao login.
2. Criar proprietário; tentar abrir `configuracao.php` novamente: deve exibir bloqueio.
3. Testar login com senha errada e correta.
4. Cadastrar uma bebida e um alimento e confirmar a separação nas abas.
5. Registrar entrada e saída manual e verificar o saldo.
6. Registrar venda e conferir o histórico e a baixa de estoque.
7. Tentar vender mais unidades que o saldo: operação deve ser recusada e o estoque preservado.
8. Sair e tentar abrir uma página interna diretamente: deve retornar ao login.

## Segurança e limites
A aplicação exige login nas páginas internas, usa hash de senha, sessões HttpOnly/SameSite, token CSRF, consultas parametrizadas e transações com `SELECT ... FOR UPDATE` nas operações de estoque e venda. A configuração inicial fica bloqueada após a criação da primeira conta.

**Limite importante:** a proteção é da aplicação. Quem possui acesso administrativo ao computador/servidor ou ao banco de dados pode modificar arquivos e dados. Para publicar na internet, configure HTTPS, credenciais fora do código, backups e segurança do servidor.

Cada venda registra um produto por operação. O protótipo não inclui carrinho, emissão fiscal, integração com maquininha, clientes ou múltiplos funcionários.
