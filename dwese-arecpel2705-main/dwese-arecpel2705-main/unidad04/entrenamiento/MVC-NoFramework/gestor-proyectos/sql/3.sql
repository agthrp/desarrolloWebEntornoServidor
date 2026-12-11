USE gestor_proyectos;

CREATE TABLE estados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

INSERT INTO estados(nombre) VALUES ('Sin comenzar');
INSERT INTO estados(nombre) VALUES ('En desarrollo');
INSERT INTO estados(nombre) VALUES ('En pruebas');
INSERT INTO estados(nombre) VALUES ('En validación');
INSERT INTO estados(nombre) VALUES ('Finalizada');

ALTER TABLE tareas ADD COLUMN estado_id INT DEFAULT 1 NOT NULL;
ALTER TABLE tareas ADD FOREIGN KEY (estado_id) REFERENCES estados(id);