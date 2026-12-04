use florattaa;

alter table usuarios
  add column email varchar(150) null after cpf,
  add column email_verificado tinyint(1) not null default 0 after email,
  add column token_verificacao char(64) null after email_verificado,
  add column token_expira datetime null after token_verificacao,
  add column ultimo_envio datetime null after token_expira,
  add unique key uk_usuarios_email (email);

alter table login add column admin tinyint(1) not null default 0 after senha;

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

update usuarios set email_verificado = 1 where email is null;
