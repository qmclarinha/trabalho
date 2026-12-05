Floratta

Projeto desenvolvido por:

- Maria Clara
- Mirelle

SOBRE O PROJETO

A Floratta é um site de venda de plantas desenvolvido para a disciplina de Programação Web, utilizando PHP, HTML, CSS e banco de dados MySQL.

O objetivo é oferecer uma loja virtual onde os clientes podem conhecer as plantas disponíveis, consultar preços, criar uma conta, adicionar produtos ao carrinho e finalizar suas compras.

PRINCIPAIS FUNCIONALIDADES

- Vitrine de plantas: exibe os produtos disponíveis, com imagens, nomes, descrições e preços.
- Cadastro de usuários: permite criar uma conta informando dados pessoais, endereço e e-mail.
- Confirmação de e-mail: após o cadastro, o cliente recebe um link para confirmar seu endereço de e-mail.
- Login e logout: permite entrar e sair da conta utilizando login e senha.
- Recuperação de senha: permite solicitar um código de recuperação enviado por e-mail, com validade de 15 minutos e limite de tentativas.
- Carrinho de compras: permite adicionar e remover plantas, armazenando os itens no banco de dados de acordo com cada cliente.
- Finalização da compra: registra os produtos comprados, as quantidades, os valores e a forma de pagamento.
- Comprovante por e-mail: após a compra, o cliente recebe uma mensagem com os dados do pedido.
- Painel administrativo: permite cadastrar, editar e excluir produtos, incluindo suas imagens.
- Envio de e-mails pelo administrador: permite enviar mensagens individuais ou para todos os clientes cadastrados e com e-mail confirmado.

BANCO DE DADOS

O projeto utiliza o MySQL para armazenar as informações dos usuários, produtos, carrinhos, vendas e recuperação de senha.

O banco de dados utilizado se chama `florattaa` e possui as seguintes tabelas:

- usuarios: armazena o código, nome, CPF, e-mail, endereço e informações de confirmação do e-mail dos clientes.
- login: armazena o nome de usuário, senha criptografada, identificação do administrador e o vínculo com o cadastro do cliente.
- recuperacao: armazena o e-mail, o código de recuperação criptografado, a validade, a quantidade de tentativas e a data de criação.
- produtos: armazena o código, nome, descrição, preço e imagem das plantas disponíveis na loja.
- carrinho: armazena os produtos adicionados por cada cliente, utilizando o CPF, o código do produto e a quantidade.
- vendas: registra os pedidos realizados, contendo o número da compra, login, CPF do cliente, produto, quantidade, valor, data, hora e forma de pagamento.

UTILIZANDO

- HTML
- CSS
- PHP
- MySQL
- XAMPP
