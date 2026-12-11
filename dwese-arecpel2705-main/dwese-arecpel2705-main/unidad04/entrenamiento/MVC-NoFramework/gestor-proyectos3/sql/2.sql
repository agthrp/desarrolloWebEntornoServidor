USE gestor_proyectos;

INSERT INTO roles(nombre) VALUES ('Administrador');
INSERT INTO roles(nombre) VALUES ('Usuario');

INSERT INTO usuarios(user, passwd, rol_id) VALUES ('admin', '1234', 1);
INSERT INTO usuarios(user, passwd, rol_id) VALUES ('user', '1234', 2);

INSERT INTO tareas(nombre, estado, usuario_id) VALUES ('Práctica PHP', 'Progreso', 1);
INSERT INTO tareas(nombre, estado, usuario_id) VALUES ('Práctica Java', 'Finalizada', 2);
INSERT INTO tareas(nombre, estado, usuario_id) VALUES ('Práctica Docker', 'Progreso', 1);
INSERT INTO tareas(nombre, estado, usuario_id) VALUES ('Práctica React', 'Pendiente', 2);
INSERT INTO tareas(nombre, estado, usuario_id) VALUES ('Práctica PHP', 'Progreso', 2);