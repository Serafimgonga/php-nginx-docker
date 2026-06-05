-- Cria o banco caso não exista
CREATE DATABASE IF NOT EXISTS flowmanager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE flowmanager;

-- Tabela de imóveis
CREATE TABLE IF NOT EXISTS imoveis (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(150)        NOT NULL,
    endereco    VARCHAR(255)        NOT NULL,
    tipo        ENUM('apartamento', 'casa', 'quarto') NOT NULL,
    status      ENUM('disponivel', 'ocupado', 'manutencao') 
                DEFAULT 'disponivel',
    criado_em   TIMESTAMP           DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de hóspedes
CREATE TABLE IF NOT EXISTS hospedes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(150)        NOT NULL,
    email       VARCHAR(150)        UNIQUE NOT NULL,
    telefone    VARCHAR(20),
    criado_em   TIMESTAMP           DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de reservas
CREATE TABLE IF NOT EXISTS reservas (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    imovel_id    INT                NOT NULL,
    hospede_id   INT                NOT NULL,
    data_entrada DATE               NOT NULL,
    data_saida   DATE               NOT NULL,
    status       ENUM('pendente', 'confirmada', 'cancelada', 'encerrada')
                 DEFAULT 'pendente',
    criado_em    TIMESTAMP          DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (imovel_id)  REFERENCES imoveis(id),
    FOREIGN KEY (hospede_id) REFERENCES hospedes(id)
);

-- Tabela de tarefas
CREATE TABLE IF NOT EXISTS tarefas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id  INT,
    descricao   VARCHAR(255)        NOT NULL,
    status      ENUM('pendente', 'em_progresso', 'concluida')
                DEFAULT 'pendente',
    criado_em   TIMESTAMP           DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reserva_id) REFERENCES reservas(id)
);

-- Dados de exemplo
INSERT INTO imoveis (nome, endereco, tipo) VALUES
('Apartamento Central', 'Rua da Samba, 10, Luanda', 'apartamento'),
('Casa de Praia',       'Av. Marginal, 45, Luanda', 'casa'),
('Quarto Executivo',    'Rua Rainha Ginga, 8, Luanda', 'quarto');

INSERT INTO hospedes (nome, email, telefone) VALUES
('João Silva',  'joao@email.com',  '+244 911 000 001'),
('Maria Costa', 'maria@email.com', '+244 922 000 002');

INSERT INTO reservas (imovel_id, hospede_id, data_entrada, data_saida, status) VALUES
(1, 1, '2026-06-10', '2026-06-15', 'confirmada'),
(2, 2, '2026-06-12', '2026-06-20', 'pendente');

INSERT INTO tarefas (reserva_id, descricao, status) VALUES
(1, 'Preparar quarto para check-in', 'pendente'),
(1, 'Verificar ar condicionado',     'concluida');