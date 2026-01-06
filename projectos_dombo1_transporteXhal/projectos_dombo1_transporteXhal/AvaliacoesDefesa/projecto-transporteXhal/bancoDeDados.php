CREATE DATABASE transporte;

USE transporte;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('motorista', 'cobrador', 'passageiro', 'proprietario') NOT NULL
);

CREATE TABLE rotas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_rota VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE viagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rota_id INT NOT NULL,
    motorista_id INT NOT NULL,
    horario_partida DATETIME NOT NULL,
    horario_chegada DATETIME,
    FOREIGN KEY (rota_id) REFERENCES rotas(id),
    FOREIGN KEY (motorista_id) REFERENCES usuarios(id)
);

CREATE TABLE paragens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rota_id INT NOT NULL,
    nome_paragem VARCHAR(100) NOT NULL,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    FOREIGN KEY (rota_id) REFERENCES rotas(id)
);
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255),
    tipo ENUM('passageiro', 'proprietario', 'admin') DEFAULT 'passageiro',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proprietario_id INT,
    placa VARCHAR(20),
    modelo VARCHAR(100),
    capacidade INT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proprietario_id) REFERENCES usuarios(id)
);
CREATE TABLE rotas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT,
    ponto_partida VARCHAR(100),
    ponto_destino VARCHAR(100),
    distancia_km FLOAT,
    custo_total FLOAT,
    partida_horario DATETIME,
    chegada_horario DATETIME,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
);
CREATE TABLE embarques_desembarques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rota_id INT,
    parada VARCHAR(100),
    horario DATETIME,
    passageiros_embarcados INT,
    passageiros_desembarcados INT,
    FOREIGN KEY (rota_id) REFERENCES rotas(id)
);
CREATE TABLE chats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    remetente_id INT,
    destinatario_id INT,
    mensagem TEXT,
    tipo ENUM('texto', 'imagem', 'video', 'arquivo') DEFAULT 'texto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (remetente_id) REFERENCES usuarios(id),
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(id)
);