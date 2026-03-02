CREATE DATABASE pelicula;
USE pelicula;

CREATE TABLE peliculas (
  id INT AUTO_INCREMENT,
  titulo VARCHAR(100),
  genero VARCHAR(50),
  director VARCHAR(100),
  year INT,      
  duracion INT,
  pais VARCHAR(50),
  idioma VARCHAR(50),
  calificacion DECIMAL(2,1),
  plataforma VARCHAR(50),
  comentario TEXT,
  PRIMARY KEY (id)
);

INSERT INTO peliculas
(titulo, genero, director, year, duracion, pais, idioma, calificacion, plataforma, comentario)
VALUES
('Inception','Ciencia ficción','Christopher Nolan',2010,148,'EE.UU.','Inglés',9.0,'Netflix','Muy buena'),
('Titanic','Romance','James Cameron',1997,195,'EE.UU.','Inglés',8.5,'Disney+','Clásica'),
('Parasite','Drama','Bong Joon-ho',2019,132,'Corea','Coreano',9.2,'Prime Video','Excelente');