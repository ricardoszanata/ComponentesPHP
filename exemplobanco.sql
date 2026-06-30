create database lanchonete2;
use lanchonete2;
create table lanches
(
    id int primary key auto_increment, 
    nome varchar(100), 
    preco double, 
    categoria varchar(50)
    );
create table pessoas
(
    id int primary key auto_increment,
    nome varchar(100),
    telefone varchar(20),
    email varchar(100)
    );