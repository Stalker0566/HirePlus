-- tabela user
CREATE TABLE user (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL,
    auth_key VARCHAR(32) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    status SMALLINT(6) NOT NULL DEFAULT 10, -- 10 - ativo , 0 - nao ativo
    role INT(11) NOT NULL DEFAULT 10, -- 10: candidato, 20: recrutador, 30: admin
    nome VARCHAR(255) DEFAULT NULL,
    telefone VARCHAR(20) DEFAULT NULL,
    created_at INT(11) NOT NULL,
    updated_at INT(11) NOT NULL,
    PRIMARY KEY username (username),
    UNIQUE KEY email (email),

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabela empresa 

CREATE TABLE empresa (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    nif VARCHAR(9) NOT NULL,
    descricao TEXT DEFAULT NULL,
    user_id INT(11) NOT NULL, -- link para o recrutador ( quem criou)
    PRIMARY KEY (id),
    UNIQUE KEY nif (nif),
    CONSTRAINT fk_empresa_user FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabela categoria

CREATE TABLE categoria (
    id INT(11) NOT NULL AUTO_INCREMENT,
    designacao VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--tabela vaga

CREATE TABLE vaga (
    id INT(11) NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    localizacao VARCHAR(100) NOT NULL,
    salario VARCHAR(50) DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1, -- 1 = aberta , 0 = fechada
    empresa_id INT(11) NOT NULL,
    categoria_id INT(11) NOT NULL,
    created_at INT(11) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_vaga_empresa FOREIGN KEY (empresa_id) REFERENCES empresa (id) ON DELETE CASCADE,
    CONSTRAINT fk_vaga_categoria FOREIGN KEY (categoria_id) REFERENCES categoria (id) ON DELETE RESTRICT 

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabela candidatura 

CREATE TABLE candidatura (
    id INT(11) NOT NULL AUTO_INCREMENT,
    vaga_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL, -- id do candidato 
    cv_file VARCHAR(255) DEFAULT NULL, -- caminho para o pdf file 
    status_etapa VARCHAR(50) NOT NULL DEFAULT 'NOVO', -- NOVO, ENTREVISTA, CONTRATADO , REJEITADO
    data_submissao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_candidatura_vaga FOREIGN KEY (vaga_id) REFERENCES vaga (id) ON DELETE CASCADE,
    CONSTRAINT fk_candidatura_user FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--tabela favoritos

CREATE TABLE favorito (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    vagas_id INT(11) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_favorito (user_id, vaga_id), -- para nao ser possivel adicionar uma vacancia duas vezes
    CONSTRAINT fk_favorito_user FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE,
    CONSTRAINT fk_favorito_vaga FOREIGN KEY (vaga_id) REFERENCES vaga (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1; 