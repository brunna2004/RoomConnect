CREATE DATABASE IF NOT EXISTS roomconnect CHARACTER SET utf8mb4;
USE roomconnect;

CREATE TABLE tb_usuarios (
  usuario_id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  cpf VARCHAR(14) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL,
  nascimento DATE NOT NULL,
  login VARCHAR(120) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  ativo BOOLEAN NOT NULL DEFAULT TRUE,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tb_salas (
  sala_id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  capacidade INT NOT NULL,
  localizacao VARCHAR(120) NULL,
  ativa BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE tb_agendamentos (
  agendamento_id INT AUTO_INCREMENT PRIMARY KEY,
  sala_id INT NOT NULL,
  usuario_id INT NOT NULL,
  data DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fim TIME NOT NULL,
  finalidade VARCHAR(200) NOT NULL,
  status ENUM('ativo','cancelado') NOT NULL DEFAULT 'ativo',
  FOREIGN KEY (sala_id) REFERENCES tb_salas(sala_id),
  FOREIGN KEY (usuario_id) REFERENCES tb_usuarios(usuario_id)
);

INSERT INTO tb_salas (nome, capacidade, localizacao) VALUES
('Sala de Reunião A', 8, '1º andar'),
('Auditório', 50, 'Térreo');
