-- Oracle DDL para el esquema LEO
-- Ejecuta este script en SQL Developer con el usuario LEO.

-- Secuencias
CREATE SEQUENCE seq_departamentos START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;
CREATE SEQUENCE seq_puestos START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;
CREATE SEQUENCE seq_empleados START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;
CREATE SEQUENCE seq_planillas START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;
CREATE SEQUENCE seq_detalles_planilla START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;

-- Tablas
CREATE TABLE departamentos (
    id_departamento NUMBER(10) PRIMARY KEY,
    nombre VARCHAR2(100) NOT NULL,
    descripcion VARCHAR2(255)
);

CREATE TABLE puestos (
    id_puesto NUMBER(10) PRIMARY KEY,
    nombre VARCHAR2(100) NOT NULL,
    salario_base NUMBER(12,2) DEFAULT 0 NOT NULL,
    id_departamento NUMBER(10)
);

CREATE TABLE empleados (
    id_empleado NUMBER(10) PRIMARY KEY,
    nombre VARCHAR2(100) NOT NULL,
    apellido VARCHAR2(100) NOT NULL,
    dpi VARCHAR2(20) NOT NULL,
    fecha_nacimiento DATE,
    fecha_ingreso DATE,
    id_puesto NUMBER(10),
    estado VARCHAR2(20) DEFAULT 'activo' NOT NULL
);

CREATE TABLE planillas (
    id_planilla NUMBER(10) PRIMARY KEY,
    periodo VARCHAR2(50) NOT NULL,
    fecha_generacion DATE NOT NULL,
    estado VARCHAR2(20) DEFAULT 'generada' NOT NULL
);

CREATE TABLE detalle_planilla (
    id_detalle NUMBER(10) PRIMARY KEY,
    id_planilla NUMBER(10) NOT NULL,
    id_empleado NUMBER(10) NOT NULL,
    salario_base NUMBER(12,2) DEFAULT 0,
    bonificacion_incentivo NUMBER(12,2) DEFAULT 0,
    igss_empleado NUMBER(12,2) DEFAULT 0,
    igss_patronal NUMBER(12,2) DEFAULT 0,
    isr NUMBER(12,2) DEFAULT 0,
    bono14 NUMBER(12,2) DEFAULT 0,
    aguinaldo NUMBER(12,2) DEFAULT 0,
    vacaciones NUMBER(12,2) DEFAULT 0,
    salario_neto NUMBER(12,2) DEFAULT 0
);

-- Llaves foráneas
ALTER TABLE puestos ADD CONSTRAINT fk_puestos_departamentos FOREIGN KEY (id_departamento) REFERENCES departamentos(id_departamento);
ALTER TABLE empleados ADD CONSTRAINT fk_empleados_puestos FOREIGN KEY (id_puesto) REFERENCES puestos(id_puesto);
ALTER TABLE detalle_planilla ADD CONSTRAINT fk_detalle_planilla_planillas FOREIGN KEY (id_planilla) REFERENCES planillas(id_planilla);
ALTER TABLE detalle_planilla ADD CONSTRAINT fk_detalle_planilla_empleados FOREIGN KEY (id_empleado) REFERENCES empleados(id_empleado);

-- Índices opcionales
CREATE UNIQUE INDEX ux_empleados_dpi ON empleados(dpi);
