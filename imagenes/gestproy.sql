--
-- Archivo generado con SQLiteStudio v3.4.4 el vi. ago. 23 12:36:12 2024
--
-- Codificación de texto usada: UTF-8
--
PRAGMA foreign_keys = off;
BEGIN TRANSACTION;

-- Tabla: departamento
CREATE TABLE departamento (
  cddep CHAR(2) NOT NULL PRIMARY KEY,
  nombre VARCHAR(30),
  ciudad VARCHAR(20)
);
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('10', 'INVERSIONES', 'Almería');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('11', 'RRHH', 'Almería');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('12', 'I+D', 'Granada');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('13', 'RRHH', 'Málaga');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('14', 'COMERCIAL', 'Almería');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('15', 'VENTAS', 'Granada');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('16', 'VENTAS', 'Jaen');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('17', 'I+D', 'Almeria');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('18', 'I+D', 'Jaen');
INSERT INTO departamento (cddep, nombre, ciudad) VALUES ('19', 'I+D', 'Malaga');

-- Tabla: empleado
CREATE TABLE empleado (
  cdemp CHAR(3) NOT NULL PRIMARY KEY,
  nombre VARCHAR(30),
  fecha_ingreso DATE,
  cdjefe CHAR(3) NULL,
  coddep CHAR(2),
  FOREIGN KEY (coddep)
   REFERENCES departamento(cddep)
      ON DELETE CASCADE,
  FOREIGN KEY (cdjefe)
   REFERENCES empleado(cdemp)
      ON DELETE CASCADE
);
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('100', 'Alfonso', '1999-11-22', '100', '11');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('101', 'Encarna', '2001-11-12', '100', '15');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('102', 'Paco', '1999-10-16', '101', '12');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('103', 'Juan Carlos', '1999-01-12', '101', '10');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('104', 'Carlos', '1999-05-17', '103', '12');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('105', 'Manolo', '1999-10-12', '100', '15');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('106', 'Manu', '1999-06-19', '100', '12');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('107', 'Alejandro', '1999-08-01', '105', '18');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('108', 'Fernando', '1999-02-09', '103', '17');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('109', 'Ruben', '1999-11-02', '105', '12');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('110', 'Javi', '1999-10-15', '100', '14');
INSERT INTO empleado (cdemp, nombre, fecha_ingreso, cdjefe, coddep) VALUES ('111', 'Carmen', '1999-02-04', '103', '13');

-- Tabla: proyecto
CREATE TABLE proyecto (
  cdpro CHAR(3) NOT NULL PRIMARY KEY,
  nombre VARCHAR(30),
  coddep CHAR(2),
  FOREIGN KEY (coddep)
    REFERENCES departamento(cddep)
       ON DELETE CASCADE
);
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('511', 'Inmobiliaria', '11');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('512', 'Farmacia', '12');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('513', 'Videoclub', '14');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('514', 'Taller Mecánico', '15');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('515', 'Tienda de muebles', '13');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('516', 'Cafeteria', '16');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('517', 'Ferreteria', '17');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('518', 'Supermercado', '18');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('519', 'Tienda Electrodomésticos', '19');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('520', 'Supermercado', '11');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('521', 'Consulta médica', '11');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('522', 'Veterinario', '12');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('523', 'Clínica Dental', '14');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('524', 'Taller Informático', '15');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('525', 'Biblioteca', '13');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('526', 'Empresa de Seguridad', '16');
INSERT INTO proyecto (cdpro, nombre, coddep) VALUES ('527', 'Tienda de Pinturas', '17');

-- Tabla: trabaja
CREATE TABLE trabaja (
  codemp CHAR(3) NOT NULL,
  codpro CHAR(3) NOT NULL,
  nhoras INTEGER DEFAULT 0,
  PRIMARY KEY (codemp,codpro),
  FOREIGN KEY (codemp)
   REFERENCES empleado(cdemp)
      ON DELETE CASCADE,
  FOREIGN KEY (codpro)
   REFERENCES proyecto(cdpro)
      ON DELETE CASCADE
);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('100', '511', 10);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('100', '512', 22);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('103', '513', 34);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('104', '514', 55);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('102', '515', 53);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('101', '516', 36);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('101', '517', 17);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('102', '518', 28);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('103', '519', 29);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('105', '520', 20);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('107', '521', 41);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('108', '522', 32);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('104', '523', 24);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('108', '524', 45);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('109', '525', 33);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('110', '526', 46);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('111', '527', 37);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('101', '511', 10);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('103', '512', 22);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('104', '513', 34);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('105', '514', 55);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('107', '515', 53);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('109', '516', 36);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('110', '517', 17);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('111', '518', 28);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('107', '519', 29);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('106', '520', 20);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('104', '521', 41);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('102', '522', 32);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('101', '523', 24);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('105', '524', 45);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('106', '525', 33);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('107', '526', 46);
INSERT INTO trabaja (codemp, codpro, nhoras) VALUES ('110', '527', 37);

-- Vista: dedicadas
CREATE VIEW dedicadas as
select codemp, empleado.nombre as EMPLEADO, sum(nhoras) as TOTAL from empleado, trabaja where cdemp=codemp group by codemp;

-- Vista: DPTOS_AL
CREATE VIEW DPTOS_AL AS SELECT * FROM DEPARTAMENTO WHERE CIUDAD='Almería';

-- Vista: empledpto
CREATE VIEW empledpto as
SELECT empleado.nombre AS EMPLEADO, departamento.nombre as DEPARTAMENTO, ciudad as CIUDAD FROM departamento, empleado WHERE empleado.coddep=departamento.cddep;

-- Vista: proydpto
CREATE VIEW proydpto as
SELECT proyecto.nombre AS PROYECTO, departamento.nombre as DEPARTAMENTO, ciudad as CIUDAD FROM departamento, proyecto WHERE proyecto.coddep=departamento.cddep;

-- Vista: proyemple
CREATE VIEW proyemple as
SELECT proyecto.nombre AS PROYECTO, empleado.nombre as EMPLEADO, nhoras as HORAS FROM empleado, proyecto, trabaja WHERE proyecto.cdpro=trabaja.codpro and empleado.cdemp=trabaja.codemp;

-- Vista: trabajadas
CREATE VIEW trabajadas as
select codpro, proyecto.nombre as PROYECTO, sum(nhoras) as TOTAL from proyecto, trabaja where cdpro=codpro group by codpro;

COMMIT TRANSACTION;
PRAGMA foreign_keys = on;
