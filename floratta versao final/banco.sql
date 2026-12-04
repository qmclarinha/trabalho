drop database if exists florattaa;
create database florattaa default character set utf8mb4 collate utf8mb4_unicode_ci;
use florattaa;

create table usuarios (
  id                int             not null auto_increment,
  nome              varchar(100)    not null,
  cpf               varchar(14)     not null,
  email             varchar(150)    not null,
  email_verificado  tinyint(1)      not null default 0,
  token_verificacao char(64)        null,
  token_expira      datetime        null,
  ultimo_envio      datetime        null,
  endereco          varchar(100),
  bairro            varchar(50),
  cidade            varchar(50),
  estado            varchar(50),
  cep               varchar(10),
  primary key (id),
  unique key (cpf),
  unique key (email)
);

create table login (
  id          int             not null auto_increment,
  login       varchar(50)     not null,
  senha       varchar(255)    not null,
  admin       tinyint(1)      not null default 0,
  id_usuario  int             not null,
  primary key (id),
  unique key (login),
  foreign key (id_usuario) references usuarios(id)
);

create table recuperacao (
  id          int             not null auto_increment,
  email       varchar(150)    not null,
  codigo      char(64)        not null,
  expira      datetime        not null,
  tentativas  int             not null default 0,
  criado      datetime        not null default current_timestamp,
  primary key (id),
  key (email)
);

create table produtos (
  id          int             not null auto_increment,
  nome        varchar(100)    not null,
  descricao   varchar(255),
  preco       decimal(10,2)   not null check (preco > 0),
  imagem      varchar(100)    not null,
  primary key (id)
);

create table carrinho (
  id          int             not null auto_increment,
  cpf         varchar(14)     not null,
  id_produto  int             not null,
  quantidade  int             not null default 1 check (quantidade > 0),
  primary key (id),
  constraint fk_carrinho_usuario foreign key (cpf) references usuarios(cpf),
  constraint fk_carrinho_produto foreign key (id_produto) references produtos(id)
);

create table vendas (
  id          int             not null auto_increment,
  numero      int             not null,
  login       varchar(50)     not null,
  cpf         varchar(14)     not null,
  id_produto  int             not null,
  quantidade  int             not null default 1 check (quantidade > 0),
  valor       decimal(10,2)   not null,
  data        date            not null,
  hora        time            not null,
  pagamento   varchar(50)     not null,
  primary key (id),
  constraint fk_vendas_usuario foreign key (cpf) references usuarios(cpf),
  constraint fk_vendas_produto foreign key (id_produto) references produtos(id),
  constraint fk_vendas_login   foreign key (login) references login(login)
);

insert into produtos (nome, descricao, preco, imagem) values
('Monstera deliciosa', 'Folhas grandes e recortadas que trazem um toque tropical ao ambiente.', 119.90, 'planta3.jpg'),
('Cacto decorativo', 'Cacto compacto e resistente, precisa de pouca água.', 24.90, 'planta2.jpg'),
('Lírio-da-paz', 'Planta de folhas brilhantes e flores brancas, ótima para ambientes internos.', 69.90, 'planta9.jpg'),
('Suculenta rosetada', 'Suculenta de folhas verdes em formato de roseta, fácil de cuidar.', 29.90, 'planta1.jpg'),
('Echeveria', 'Suculenta delicada de tom verde-claro, perfeita para mesas e prateleiras.', 27.90, 'planta4.jpg'),
('Senecio', 'Suculenta de folhas finas e ramificadas, ideal para locais iluminados.', 34.90, 'planta5.jpg'),
('Zamioculca', 'Planta resistente que se adapta bem à meia-sombra.', 59.90, 'planta6.jpg'),
('Planta-jade', 'Suculenta de folhas arredondadas, símbolo de prosperidade.', 49.90, 'planta7.jpg'),
('Palmeira-camedórea', 'Palmeira de interior com folhagem leve e elegante.', 89.90, 'planta8.jpg'),
('Antúrio vermelho', 'Flores vermelhas vibrantes que duram bastante tempo.', 79.90, 'planta10.jpg');
