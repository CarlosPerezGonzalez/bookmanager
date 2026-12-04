-- =====================================================================
-- BookManager - Base de datos dblibreria (tablas + datos de ejemplo)
-- Cómo usarlo:
--   LOCAL (Laragon): crea una BD llamada dblibreria, selecciónala e importa este archivo.
--   InfinityFree:    selecciona tu BD (la que creaste en "MySQL Databases") e importa este archivo.
-- Este archivo NO crea la base de datos, así funciona en ambos sitios.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Tabla: publicadores (editoriales)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS publicadores (
    id_pub     CHAR(4)      NOT NULL,
    nombre_pub VARCHAR(40)  NOT NULL,
    ciudad     VARCHAR(20)  DEFAULT NULL,
    estado     CHAR(2)      DEFAULT NULL,
    pais       VARCHAR(30)  DEFAULT 'USA',
    PRIMARY KEY (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabla: tiendas
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tiendas (
    id_tienda        CHAR(4)      NOT NULL,
    nombre_tienda    VARCHAR(40)  NOT NULL,
    direccion_tienda VARCHAR(60)  DEFAULT NULL,
    ciudad           VARCHAR(20)  DEFAULT NULL,
    estado           CHAR(2)      DEFAULT NULL,
    codigo_postal    CHAR(5)      DEFAULT NULL,
    PRIMARY KEY (id_tienda)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabla: titulos (libros)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS titulos (
    id_titulo VARCHAR(6)    NOT NULL,
    titulo    VARCHAR(80)   NOT NULL,
    tipo      VARCHAR(12)   NOT NULL DEFAULT 'UNDECIDED',
    id_pub    CHAR(4)       DEFAULT NULL,
    precio    DECIMAL(8,2)  DEFAULT NULL,
    notas     VARCHAR(200)  DEFAULT NULL,
    PRIMARY KEY (id_titulo),
    KEY idx_titulos_pub (id_pub),
    CONSTRAINT fk_titulos_pub FOREIGN KEY (id_pub) REFERENCES publicadores (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Datos de ejemplo
-- ---------------------------------------------------------------------
INSERT IGNORE INTO publicadores (id_pub, nombre_pub, ciudad, estado, pais) VALUES
('0736', 'New Moon Books',        'Boston',     'MA', 'USA'),
('0877', 'Binnet & Hardley',      'Washington', 'DC', 'USA'),
('1389', 'Algodata Infosystems',  'Berkeley',   'CA', 'USA'),
('1622', 'Five Lakes Publishing', 'Chicago',    'IL', 'USA'),
('1756', 'Ramona Publishers',     'Dallas',     'TX', 'USA'),
('9901', 'GGG&G',                 'München',    NULL, 'Germany'),
('9952', 'Scootney Books',        'New York',   'NY', 'USA'),
('9999', 'Lucerne Publishing',    'Paris',      NULL, 'France');

INSERT IGNORE INTO tiendas (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, codigo_postal) VALUES
('6380', 'Eric the Read Books',                  '788 Catamaugus Ave.', 'Seattle',  'WA', '98056'),
('7066', 'Barnum''s',                            '567 Pasadena Ave.',   'Tustin',   'CA', '92789'),
('7067', 'News & Brews',                         '577 First St.',       'Los Gatos','CA', '96745'),
('7131', 'Doc-U-Mat: Quality Laundry and Books', '24-A Avogadro Way',   'Remulade', 'WA', '98014'),
('7896', 'Fricative Bookshop',                   '89 Madison St.',      'Fremont',  'CA', '90019'),
('8042', 'Bookbeat',                             '679 Carson St.',      'Portland', 'OR', '89076');

INSERT IGNORE INTO titulos (id_titulo, titulo, tipo, id_pub, precio, notas) VALUES
('BU1032', 'The Busy Executive''s Database Guide',          'business',     '1389', 19.99, 'An overview of available database systems with emphasis on common business applications.'),
('BU7832', 'Straight Talk About Computers',                 'business',     '1389', 19.99, 'Annotated analysis of what computers can do for you.'),
('MC2222', 'Silicon Valley Gastronomic Treats',             'mod_cook',     '0877', 19.99, 'Favorite recipes for quick, easy, and elegant meals.'),
('PC8888', 'Secrets of Silicon Valley',                     'popular_comp', '1389', 20.00, 'Muckraking reporting on the world''s largest computer hardware and software manufacturers.'),
('PS3333', 'Prolonged Data Deprivation: Four Case Studies', 'psychology',   '0736', 19.99, 'What happens when the data runs dry?'),
('PS7777', 'Emotional Security: A New Algorithm',           'psychology',   '0736',  7.99, 'Protecting yourself and your loved ones from undue emotional stress in the modern world.'),
('TC4203', 'Fifty Years in Buckingham Palace Kitchens',     'trad_cook',    '0877', 11.95, 'More anecdotes from the Queen''s cook.'),
('TC7777', 'Sushi, Anyone?',                                'trad_cook',    '0877', 14.99, 'Detailed instructions on how to make authentic Japanese sushi in your spare time.');

SET FOREIGN_KEY_CHECKS = 1;
