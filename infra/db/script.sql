-- Aqui criamos o nosso banco de dados
CREATE DATABASE sistema_simples_m1;

-- Pedimos para ele usar o banco de dados criado
USE sistema_simples_m1;

-- Criando a tabela
CREATE TABLE usuarios (
    -- Chave primária(de identificação)
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(87) NOT NULL,
    senha VARCHAR(255) NOT NULL
);

-- Inserindo dados no banco.
INSERT INTO usuarios (usuario, senha) VALUES ('admin','123');