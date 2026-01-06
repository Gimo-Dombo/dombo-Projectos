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
    CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    viagem_id INT,
    nota INT CHECK (nota BETWEEN 1 AND 5),
    comentario TEXT,
    data_avaliacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (viagem_id) REFERENCES viagens(id)
);
CREATE TABLE manutencoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT,
    descricao TEXT,
    data_manutencao DATE,
    custo DECIMAL(10, 2),
    status ENUM('pendente', 'em andamento', 'concluída'),
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
);


CREATE DATABASE transporte_sistema;

USE transporte_sistema;

-- Tabela para armazenar usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    apelido VARCHAR(50),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    email VARCHAR(100) UNIQUE NOT NULL,
    celular VARCHAR(15),
    data_nascimento DATE,
    genero ENUM('masculino', 'feminino', 'outro'),
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('motorista', 'cobrador', 'proprietario', 'passageiro') NOT NULL
);

-- Tabela para viaturas
CREATE TABLE viaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modelo VARCHAR(50) NOT NULL,
    tipo ENUM('mini_bus', 'coaster', 'machibombo', 'carro_particular') NOT NULL,
    capacidade_maxima INT NOT NULL
);

-- Tabela para associar usuários a viaturas
CREATE TABLE viatura_usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    viatura_id INT NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (viatura_id) REFERENCES viaturas(id)
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    veiculo_id INT,
    data_viagem DATE,
    hora_inicio TIME,
    hora_fim TIME,
    rota VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pendente',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
);
CREATE TABLE notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lida BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT, -- ID do motorista ou cobrador
    valor DECIMAL(10,2),
    data_pagamento DATE,
    metodo_pagamento VARCHAR(50), -- Ex: 'Dinheiro', 'Cartão', etc.
    status_pagamento VARCHAR(50), -- 'Pendente', 'Pago'
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    veiculo_id INT,
    data_viagem DATE,
    hora_inicio TIME,
    hora_fim TIME,
    rota VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pendente',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id)
);
CREATE TABLE login_histories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    data_login TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proprietario_id INT,
    placa VARCHAR(20),
    tipo VARCHAR(20),
    capacidade INT,
    FOREIGN KEY (proprietario_id) REFERENCES usuarios(id)
);
CREATE TABLE notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    mensagem TEXT,
    lida BOOLEAN DEFAULT FALSE,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
CREATE TABLE notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    mensagem TEXT,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lida BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    tarefa_id INT,
    status VARCHAR(50) DEFAULT 'Pendente',
    data_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (tarefa_id) REFERENCES tarefas(id)
);
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    tarefa_id INT,
    avaliacao INT,  -- pode ser de 1 a 5
    comentario TEXT,
    data_feedback TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (tarefa_id) REFERENCES tarefas(id)
);
CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT, -- ID do motorista ou proprietário
    rota VARCHAR(255),
    data_viagem DATE,
    hora_inicio TIME,
    hora_fim TIME,
    status VARCHAR(50) DEFAULT 'Pendente', -- Pendente, Em Andamento, Concluída, Cancelada
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT, -- ID do motorista ou cobrador
    valor DECIMAL(10,2),
    data_pagamento DATE,
    metodo_pagamento VARCHAR(50), -- Ex: 'Dinheiro', 'Cartão', etc.
    status_pagamento VARCHAR(50), -- 'Pendente', 'Pago'
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
        