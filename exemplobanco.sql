create database lanchonete2;
use lanchonete2;
create table lanches
(
    id int primary key auto_increment, 
    nome varchar(100), 
    preco double, 
    categoria varchar(50)
    );