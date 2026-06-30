create database lojaVirtual;

use lojaVirtual;


create table cliente (
id int auto_increment primary key,
nome varchar(100) not null,
email varchar(100) not null,
senha varchar(10) not null,
telefone varchar (20) not null
);

create table categoria (
id int auto_increment primary key,
nome varchar(100) not null ,
descricao varchar(225) not null
);

create table produtos (
id int auto_increment primary key,
nome varchar(100) not null,
estoque int not null,
preco decimal(10,2),
imagem varchar(225),
id_categoria int,
foreign key (id_categoria) references categoria (id)
);


create table endereco (
id int auto_increment primary key,
bairro varchar(50) not null,
cidade varchar(50) not null,
estado varchar(50) not null,
numeroCasa varchar(20) not null,
complemento varchar(80),
id_cliente int not null,
foreign key (id_cliente) references cliente (id)
);

create table vendas(
id int auto_increment primary key,
valorTotal decimal(10,2) not null ,
id_cliente int not null ,
id_endereco int not null,
foreign key (id_cliente) references cliente (id),
foreign key (id_endereco) references endereco (id)
);

create table itensVenda (
id int auto_increment primary key,
quantidade int not null,
precoUnitario varchar(45) not null,
subTotal decimal(10,2) not null,
id_produtos int not null,
id_vendas int not null ,
foreign key (id_produtos) references produtos (id),
foreign key (id_vendas) references vendas (id)
);


create table pagamento(
id int auto_increment primary key,
metodo varchar(100) not null,
valorPago decimal(10,2) not null,
dataPagamento date,
id_vendas int not null,
foreign key (id_vendas) references vendas (id)
);

create table registroVenda(
id int auto_increment primary key,
id_cliente int not null,
id_categoria int not null,
id_produtos int not null,
id_pagamento int not null,
foreign key (id_cliente) references cliente (id),
foreign key (id_categoria) references categoria (id),
foreign key (id_produtos) references produtos (id),
foreign key (id_pagamento) references pagamento (id)
);