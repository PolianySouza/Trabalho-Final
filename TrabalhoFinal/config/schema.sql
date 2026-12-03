CREATE DATABASE IF NOT EXISTS dbmarcapagina

USE dbmarcapagina

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','avaliador') DEFAULT 'avaliador',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS livros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200) NOT NULL,
  autor VARCHAR(150) NOT NULL,
  genero VARCHAR(80),
  editora VARCHAR(120),
  ano YEAR,
  capa VARCHAR(255), 
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS resenhas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  livro_id INT NOT NULL,
  usuario_id INT NOT NULL,
  titulo VARCHAR(200) NOT NULL,
  texto TEXT NOT NULL,
  nota DECIMAL(2,1) CHECK (nota BETWEEN 0 AND 5),
  data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (livro_id)   REFERENCES livros(id)   ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

INSERT INTO livros (titulo, autor, genero, editora, ano, capa) VALUES
('O Nome do Vento',         'Patrick Rothfuss',       'Fantasia',            'Arqueiro', 2007, '1.jpg'),
('Cem Anos de Solidão',     'Gabriel García Márquez', 'Realismo Mágico',     'Record',   1967, '2.jpg'),
('Sapiens',                 'Yuval Noah Harari',      'Não Ficção',          'L&PM',     2011, '3.jpg'),
('Torto Arado',             'Itamar Vieira Junior',   'Literatura Brasileira','Todavia',  2019, '4.jpg'),
('A Menina que Roubava Livros','Markus Zusak',        'Drama',               'Intrínseca',2005,'5.jpg'),
('Duna',                    'Frank Herbert',          'Ficção Científica',   'Aleph',    1965, '6.jpg');

INSERT INTO usuarios (nome, email, senha_hash, role)
VALUES (
  'admin',
  'admin@marcapagina.test',
  '$2y$12$BDKAVz2TIl9taJWy1EZYQO96/4TPCy8kchWRsdMc0LSiXBMsbE6TS',
  'admin'
);
