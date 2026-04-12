--------------------------------------------------------

--Controle financeiro e de alunos na academia de Jiu-Jitsu

--------------------------------------------------------

-- Vamos criar um site para cadastramento de alunos em  academias de Jiu-Jitsu 

-- para controlar quantidade de alunos e pagamentos

CREATE DATABASE academia_jiujitsu;
USE academia_jiujitsu;

-- 2. Tabela de Alunos 
CREATE TABLE alunos (
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(11) NOT NULL,
    cpf VARCHAR(15) NOT NULL UNIQUE,
    status BOOLEAN NOT NULL DEFAULT 1,
    faixa VARCHAR(20) NOT NULL,
    metodo_pagamento VARCHAR(30) NOT NULL,
    valor_mensalidade DECIMAL(10,2) NOT NULL DEFAULT 100.00,
    dia_vencimento INT NOT NULL
);
