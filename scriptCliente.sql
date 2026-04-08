create database projetoCliente;

use projetoCliente;

create table cliente(
	cod int primary key not null auto_increment,
    nome varchar(200) not null,
    telefone varchar(17) not null,
    dtNascimento date not null,
    endereco varchar(200) not null
)engine = innoDB;