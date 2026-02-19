CREATE DATABASE universidad;

CREATE TABLE `universidad`.`estudiantes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `curso` VARCHAR(100) NOT NULL,
  `nota` DECIMAL(4,2) NOT NULL,
  PRIMARY KEY (`id`));
  
USE universidad;

INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Michelle Fernández' , 'Ingles' , 94.3);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Molly Suillom' , 'Ingles' , 95.5);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Sara Garcia' , 'Cálculo' , 62);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Felipe Fernández' , 'Cálculo' , 77);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Lariza Espinoza' , 'Cálculo' , 99.9);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Steven Segura' , 'Cálculo' , 45);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Isabel Gamboa' , 'Cálculo' , 62);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Sergio Martinez' , 'Ingles' , 98);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Carolina Valverde' , 'Estadistica' , 70);
INSERT INTO estudiantes(nombre, curso, nota) VALUES ('Arian Garcia' , 'Estadistica' , 99.8);

SELECT * FROM estudiantes;

