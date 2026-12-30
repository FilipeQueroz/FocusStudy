CREATE DATABASE IF NOT EXISTS focusstudy;
USE focusstudy;

CREATE TABLE usuarios (
    id                INT          AUTO_INCREMENT PRIMARY KEY,
    nome              VARCHAR(100) NOT NULL,
    email             VARCHAR(100) NOT NULL UNIQUE,
    senha             VARCHAR(255) NOT NULL,
    meta_horas_semana INT          DEFAULT 0,
    criado_em         DATETIME     DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE materias (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT          NOT NULL,
    nome       VARCHAR(100) NOT NULL,
    horas      INT          DEFAULT 0,
    conteudo   VARCHAR(255),
    criado_em  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE sessoes_estudo (
    id           INT      AUTO_INCREMENT PRIMARY KEY,
    materia_id   INT      NOT NULL,
    usuario_id   INT      NOT NULL,
    duracao_min  INT      NOT NULL DEFAULT 0,
    data         DATE     NOT NULL,
    anotacao     TEXT,
    FOREIGN KEY (materia_id)  REFERENCES materias(id)  ON DELETE CASCADE,
    FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)  ON DELETE CASCADE
);

CREATE TABLE tarefas (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    materia_id INT          NOT NULL,
    titulo     VARCHAR(150) NOT NULL,
    status     ENUM('pendente', 'feita')        DEFAULT 'pendente',
    prioridade ENUM('baixa', 'media', 'alta')   DEFAULT 'media',
    prazo      DATE,
    FOREIGN KEY (materia_id) REFERENCES materias(id)  ON DELETE CASCADE
);

CREATE TABLE anotacoes (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    materia_id INT          NOT NULL,
    titulo     VARCHAR(150) NOT NULL,
    conteudo   TEXT,
    criado_em  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (materia_id) REFERENCES materias(id)  ON DELETE CASCADE
);

CREATE TABLE conquistas (
    id        INT          AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    descricao VARCHAR(255),
    icone     VARCHAR(50)
);

CREATE TABLE usuario_conquistas (
    usuario_id   INT      NOT NULL,
    conquista_id INT      NOT NULL,
    obtida_em    DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (usuario_id, conquista_id, obtida_em),
    FOREIGN KEY (usuario_id)   REFERENCES usuarios(id)   ON DELETE CASCADE,
    FOREIGN KEY (conquista_id) REFERENCES conquistas(id) ON DELETE CASCADE
);

CREATE TABLE tentativas_login (
    id        INT      AUTO_INCREMENT PRIMARY KEY,
    chave     CHAR(64) NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (chave, criado_em)
);

INSERT INTO conquistas (nome, descricao, icone) VALUES
    ('Primeira Sessão',    'Registrou sua primeira sessão de estudo',  'star'),
    ('5 Horas Estudadas',  'Acumulou 5 horas de estudo no total',      'clock'),
    ('20 Horas Estudadas', 'Acumulou 20 horas de estudo no total',     'trophy'),
    ('Tarefa Concluída',   'Concluiu sua primeira tarefa',             'check'),
    ('Anotador',           'Criou 5 anotações',                        'notebook'),
    ('Meta Atingida',      'Atingiu a meta semanal de horas',          'target');