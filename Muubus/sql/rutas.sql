create database muubus DEFAULT CHARACTER SET utf8mb4;

use muubus;


create table if not exists parada(
    id_parada varchar(5) primary key,
    nombre varchar(100) not null
);

insert into parada values 
    ('P0001', 'Cangas do Morrazo - Estación de Autobuses'),
    ('P0002', 'Concello - Cangas'),
    ('P0003', 'Praia de Rodeira - Cangas'),
    ('P0004', 'Maio - Cangas'),
    ('P0006', 'Nazaret - Cangas'),
    ('P0007', 'San Pedro - Cangas'),
    ('P0008', 'Monte Carrasco - Cangas'),
    ('P0009', 'A Madalena - Cangas'),
    ('P0010', 'Tirán - Moaña'),
    ('P0011', 'Camping de Tirán - Moaña'),
    ('P0012', 'Pandiña - Moaña'),
    ('P0013', 'Camiño Vello - Moaña'),
    ('P0014', 'Eroski - Moaña'),
    ('P0015', 'Xoiería Bouzas - Moaña'),
    ('P0016', 'Igrexa de Moaña'),
    ('P0017', 'Xunqueira - Moaña'),
    ('P0018', 'Porta do Sol (Meira) - Moaña'),
    ('P0019', 'Caiagua (Meira) - Moaña'),
    ('P0020', 'A Guía - Moaña'),
    ('P0021', 'A Borna - Moaña'),
    ('P0022', 'Porto de Domaio - Moaña'),
    ('P0023', 'Igrexa (Domaio) - Moaña'),
    ('P0024', 'Gasolineira (Domaio) - Moaña'),
    ('P0025', 'Entrada AP-9 - Moaña'),
    ('P0026', 'Estación Intermodal - Vigo'),
    ('P0027', 'Trasouto - Bueu'),
    ('P0028', 'A Graña - Bueu'),
    ('P0029', 'Castrelo - Bueu'),
    ('P0030', 'Cela - Bueu'),
    ('P0031', 'Vilaseca (PO-551) - Marín'),
    ('P0032', 'Avda. Mª Victoria Moreno / Xunta - Pontevedra'),
    ('P0033', 'Estación de Autobuses - Pontevedra');


-- trayectos: ruta con sus paradas y tiempos de paso
create table if not exists trayecto(
    id_trayecto varchar(5) primary key,
    nombre varchar(50) not null
);

insert into trayecto values 
    ('T0001', 'Cangas (EA) - Vigo (EI)'),
    ('T0002', 'Vigo (EI) - Cangas (EA)'),
    ('T0003', 'Vigo (EI) - Pontevedra (EA)'),
    ('T0004', 'Pontevedra (EA) - Vigo (EI)'),
    ('T0005', 'Cangas (EA) - Pontevedra (EA)'),
    ('T0006', 'Pontevedra (EA) - Cangas (EA)');


create table if not exists parada_trayecto(
    id_trayecto varchar(5) not null,
    id_parada varchar(5) not null,
    orden int not null,
    minutos_llegada int,
    primary key (id_trayecto, id_parada),
    constraint uq_trayecto_orden unique (id_trayecto, orden),
    constraint fk_id_trayecto foreign key (id_trayecto) references trayecto(id_trayecto),
    constraint fk_id_parada foreign key (id_parada) references parada(id_parada)
);

insert into parada_trayecto values 
    -- primer trayecto: Cangas - Vigo
    ('T0001', 'P0001', 1, 0),
    ('T0001', 'P0002', 2, 1),
    ('T0001', 'P0003', 3, 2),
    ('T0001', 'P0004', 4, 3),
    ('T0001', 'P0010', 5, 7),
    ('T0001', 'P0011', 6, 8),
    ('T0001', 'P0012', 7, 11),
    ('T0001', 'P0013', 8, 12),
    ('T0001', 'P0014', 9, 13),
    ('T0001', 'P0015', 10, 14),
    ('T0001', 'P0016', 11, 15),
    ('T0001', 'P0017', 12, 18),
    ('T0001', 'P0018', 13, 20),
    ('T0001', 'P0019', 14, 21),
    ('T0001', 'P0020', 15, 22),
    ('T0001', 'P0021', 16, 27),
    ('T0001', 'P0022', 17, 28),
    ('T0001', 'P0023', 18, 29),
    ('T0001', 'P0024', 19, 30),
    ('T0001', 'P0025', 20, 32),
    ('T0001', 'P0026', 21, 44),

    -- segundo trayecto: Vigo - Cangas
    ('T0002', 'P0026', 1, 0),
    ('T0002', 'P0025', 2, 12),
    ('T0002', 'P0024', 3, 14),
    ('T0002', 'P0023', 4, 15),
    ('T0002', 'P0022', 5, 16),
    ('T0002', 'P0021', 6, 17),
    ('T0002', 'P0020', 7, 22),
    ('T0002', 'P0019', 8, 23),
    ('T0002', 'P0018', 9, 24),
    ('T0002', 'P0017', 10, 26),
    ('T0002', 'P0016', 11, 29),
    ('T0002', 'P0015', 12, 30),
    ('T0002', 'P0014', 13, 31),
    ('T0002', 'P0013', 14, 32),
    ('T0002', 'P0012', 15, 33),
    ('T0002', 'P0011', 16, 36),
    ('T0002', 'P0010', 17, 37),
    ('T0002', 'P0004', 18, 41),
    ('T0002', 'P0003', 19, 42),
    ('T0002', 'P0002', 20, 43),
    ('T0002', 'P0001', 21, 44),

    -- tercer trayecto: Vigo - Ponte
    ('T0003', 'P0026', 1, 0),
    ('T0003', 'P0033', 2, 25),

    -- cuarto trayecto: Ponte - Vigo
    ('T0004', 'P0033', 1, 0),
    ('T0004', 'P0026', 2, 25),

    -- quinto trayecto: Cangas - Ponte
    ('T0005', 'P0001', 1, 0),
    ('T0005', 'P0006', 2, 3),
    ('T0005', 'P0007', 3, 6),
    ('T0005', 'P0008', 4, 7),
    ('T0005', 'P0009', 5, 8),
    ('T0005', 'P0027', 6, 11),
    ('T0005', 'P0028', 7, 13),
    ('T0005', 'P0029', 8, 20),
    ('T0005', 'P0030', 9, 21),
    ('T0005', 'P0031', 10, 25),
    ('T0005', 'P0032', 11, 54),
    ('T0005', 'P0033', 12, 56),

    -- sexto trayecto: Ponte - Cangas
    ('T0006', 'P0033', 1, 0),
    ('T0006', 'P0032', 2, 2),
    ('T0006', 'P0031', 3, 31),
    ('T0006', 'P0030', 4, 35),
    ('T0006', 'P0029', 5, 36),
    ('T0006', 'P0028', 6, 43),
    ('T0006', 'P0027', 7, 45),
    ('T0006', 'P0009', 8, 48),
    ('T0006', 'P0008', 9, 49),
    ('T0006', 'P0007', 10, 50),
    ('T0006', 'P0006', 11, 53),
    ('T0006', 'P0001', 12, 56);



-- tipo de día para determinar los cambios de horarios
create table if not exists tipo_dia(
    id_tipo_dia int primary key,
    tipo varchar(10)
);

-- en el tipo de día incluímos laboral, sábado y festivo, ya que el domingo es un festivo a efectos prácticos
insert into tipo_dia values
    (1, 'laborable'),
    (2, 'sábado'),
    (3, 'festivo');


-- hay una serie de horarios que dependern de la ruta y del tipo de día
create table if not exists horario(
    id_horario int auto_increment primary key,
    id_trayecto varchar(5) not null,
    id_tipo_dia int not null,
    hora_partida time not null,
    constraint uq_horario unique (id_trayecto, id_tipo_dia, hora_partida),
    constraint fk_trayecto foreign key (id_trayecto) references trayecto(id_trayecto),
    constraint fk_id_tipo_dia foreign key (id_tipo_dia) references tipo_dia(id_tipo_dia)
);

insert into horario (id_trayecto, id_tipo_dia, hora_partida) values
    -- trayecto 1 (Cangas-Vigo) en día laboral
    ('T0001', '1', '08:00:00'),
    ('T0001', '1', '10:00:00'),
    ('T0001', '1', '12:00:00'),
    ('T0001', '1', '14:00:00'),
    ('T0001', '1', '17:00:00'),
    ('T0001', '1', '20:00:00'),

    -- trayecto 1 en sábado
    ('T0001', '2', '10:00:00'),
    ('T0001', '2', '14:00:00'),
    ('T0001', '2', '17:00:00'),
    ('T0001', '2', '20:00:00'),

    -- trayecto 1 en festivo
    ('T0001', '3', '10:00:00'),
    ('T0001', '3', '17:00:00'),


    -- trayecto 2 (Vigo-Cangas) en día laboral
    ('T0002', '1', '08:30:00'),
    ('T0002', '1', '10:30:00'),
    ('T0002', '1', '12:30:00'),
    ('T0002', '1', '14:30:00'),
    ('T0002', '1', '17:30:00'),
    ('T0002', '1', '20:30:00'),

    -- trayecto 2 en sábado
    ('T0002', '2', '10:30:00'),
    ('T0002', '2', '14:30:00'),
    ('T0002', '2', '17:30:00'),
    ('T0002', '2', '20:30:00'),

    -- trayecto 2 en festivo
    ('T0002', '3', '10:30:00'),
    ('T0002', '3', '17:30:00'),


    -- trayecto 3 (Vigo-Ponte) en día laboral
    ('T0003', '1', '08:00:00'),
    ('T0003', '1', '10:00:00'),
    ('T0003', '1', '12:00:00'),
    ('T0003', '1', '14:00:00'),
    ('T0003', '1', '17:00:00'),
    ('T0003', '1', '20:00:00'),

    -- trayecto 3 en sábado
    ('T0003', '2', '10:00:00'),
    ('T0003', '2', '14:00:00'),
    ('T0003', '2', '17:00:00'),
    ('T0003', '2', '20:00:00'),

    -- trayecto 3 en festivo
    ('T0003', '3', '10:00:00'),
    ('T0003', '3', '17:00:00'),


    -- trayecto 4 (Ponte-Vigo) en día laboral
    ('T0004', '1', '08:30:00'),
    ('T0004', '1', '10:30:00'),
    ('T0004', '1', '12:30:00'),
    ('T0004', '1', '14:30:00'),
    ('T0004', '1', '17:30:00'),
    ('T0004', '1', '20:30:00'),

    -- trayecto 4 en sábado
    ('T0004', '2', '10:30:00'),
    ('T0004', '2', '14:30:00'),
    ('T0004', '2', '17:30:00'),
    ('T0004', '2', '20:30:00'),

    -- trayecto 4 en festivo
    ('T0004', '3', '10:30:00'),
    ('T0004', '3', '17:30:00'),


    -- trayecto 5 (Cangas-Ponte) en día laboral
    ('T0005', '1', '08:00:00'),
    ('T0005', '1', '10:00:00'),
    ('T0005', '1', '12:00:00'),
    ('T0005', '1', '14:00:00'),
    ('T0005', '1', '17:00:00'),
    ('T0005', '1', '20:00:00'),

    -- trayecto 5 en sábado
    ('T0005', '2', '10:00:00'),
    ('T0005', '2', '14:00:00'),
    ('T0005', '2', '17:00:00'),
    ('T0005', '2', '20:00:00'),

    -- trayecto 5 en festivo
    ('T0005', '3', '10:00:00'),
    ('T0005', '3', '17:00:00'),


    -- trayecto 6 (Ponte-Cangas) en día laboral
    ('T0006', '1', '08:30:00'),
    ('T0006', '1', '10:30:00'),
    ('T0006', '1', '12:30:00'),
    ('T0006', '1', '14:30:00'),
    ('T0006', '1', '17:30:00'),
    ('T0006', '1', '20:30:00'),

    -- trayecto 3 en sábado
    ('T0006', '2', '10:30:00'),
    ('T0006', '2', '14:30:00'),
    ('T0006', '2', '17:30:00'),
    ('T0006', '2', '20:30:00'),

    -- trayecto 3 en festivo
    ('T0006', '3', '10:30:00'),
    ('T0006', '3', '17:30:00');


-- creamos un usuario
create user gestor@'localhost' identified by 'secreto';

-- le damos permiso a la base de datos "muubus"
grant all on muubus.* to gestor@'localhost';
