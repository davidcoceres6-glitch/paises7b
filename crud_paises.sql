USE Paises_7B;

-- CREATE: agregar un pais nuevo
INSERT INTO paises (pais_id, pais_descripcion) VALUES (21, 'Puerto Rico');

-- READ: leer todos los paises
SELECT * FROM paises;

-- READ: leer un pais en particular
SELECT * FROM paises WHERE pais_id = 21;

-- UPDATE: modificar el nombre de un pais
UPDATE paises SET pais_descripcion = 'Puerto Rico (EEUU)' WHERE pais_id = 21;

-- READ: comprobar el cambio
SELECT * FROM paises WHERE pais_id = 21;

-- DELETE: borrar un pais
DELETE FROM paises WHERE pais_id = 21;

-- READ: comprobar que se borro
SELECT * FROM paises;
