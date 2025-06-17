CREATE DATABASE PlataformaEventos;
USE PlataformaEventos;

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT,
    local VARCHAR(100),
    data DATE,
    horario TIME,
    categoria VARCHAR(50),
    imagem VARCHAR(255),
    usuario_id INT
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);