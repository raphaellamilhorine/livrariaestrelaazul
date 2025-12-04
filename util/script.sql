--Troque o nome projeto pelo seu
CREATE DATABASE IF NOT EXISTS livraria
	CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
    
SHOW DATABASES;

USE livraria;

CREATE TABLE IF NOT EXISTS usuarios ( 
	id_usuario BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, -- identificador único
    nome VARCHAR(255) NOT NULL, -- nome completo do usuário
    email VARCHAR(255) NOT NULL,
    cpf VARCHAR(14), -- cp. no formato 000.000.000-00
    celular VARCHAR(20),
    data_nascimento DATE,
    genero CHAR(1), -- M, F, O 
    endereco VARCHAR(255),
    estado CHAR(2),    
    tipo ENUM('Administrador', 'Funcionário', 'Cliente') NOT NULL,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL
   );
   
   CREATE TABLE IF NOT EXISTS formas_pagamentos (
	id_forma_pagamento INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL,
    taxa DECIMAL(4,3), -- Valor em porcentagem a ser aplicado (50% = 0.5), (5% = 0.05)
    desconto DECIMAL(4,3), -- Valor em porcentagem a ser aplicado
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL
   );
   
   CREATE TABLE IF NOT EXISTS vendas (
	id_venda BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	-- Demais campos...
    forma_pagamento_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (forma_pagamento_id) REFERENCES formas_pagamentos (id_forma_pagamento)
   );

   -- Criação da tabela PRODUTOS em nova query:
   USE livraria;

CREATE TABLE IF NOT EXISTS produtos (
    id_produto BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL,

    quantidade_estoque INT UNSIGNED NOT NULL DEFAULT 0,
    valor_unitario DECIMAL(10,2) NOT NULL,

    descricao TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL
);
   
   -- Explicação FK: FOREIGN KEY (coluna_fk) REFERENCES tabela_pai(id_tabela)

-- DROP TABLE usuarios; -- DELETA UMA TABELA