CREATE DATABASE IF NOT EXISTS street_art_shop 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE street_art_shop;

CREATE TABLE user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar_path VARCHAR(255) DEFAULT 'uploads/avatars/default.png',
    role ENUM('CLIENT', 'ADMIN') DEFAULT 'CLIENT',
    token_recovery VARCHAR(100) NULL,
    token_expires_at DATETIME NULL,
    accept_terms TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE category (
    id_category INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE brand (
    id_brand INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(100),
    bio TEXT
) ENGINE=InnoDB;

CREATE TABLE product (
    id_product INT AUTO_INCREMENT PRIMARY KEY,
    fk_id_category INT NOT NULL,
    fk_id_brand INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_path VARCHAR(255) DEFAULT 'uploads/products/default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_product_category FOREIGN KEY (fk_id_category) REFERENCES category(id_category) ON DELETE RESTRICT,
    CONSTRAINT fk_product_brand FOREIGN KEY (fk_id_brand) REFERENCES brand(id_brand) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE tag (
    id_tag INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE product_tag (
    fk_id_product INT NOT NULL,
    fk_id_tag INT NOT NULL,

    PRIMARY KEY (fk_id_product, fk_id_tag),
    CONSTRAINT fk_pt_produto FOREIGN KEY (fk_id_product) REFERENCES product(id_product) ON DELETE CASCADE,
    CONSTRAINT fk_pt_tag FOREIGN KEY (fk_id_tag) REFERENCES tag(id_tag) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cart (
    id_cart INT AUTO_INCREMENT PRIMARY KEY,
    fk_id_user INT NOT NULL,
    fk_id_product INT NOT NULL,
    qtd INT NOT NULL DEFAULT 1,
    add_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uk_user_product (fk_id_user, fk_id_product),

    CONSTRAINT fk_cart_user FOREIGN KEY (fk_id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_cart_product FOREIGN KEY (fk_id_product) REFERENCES product(id_product) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================================
-- SEED
-- =========================================================================
-- Senha padrão para ambos os usuários abaixo: "123456"
INSERT INTO user
    (name, email, password, role, accept_terms)
VALUES
    ('Admin Galeria', 'admin@streetart.com', '$2y$10$6B8mO/M8wN9yY5vK1xZ2u.7qJ8wL3pR4sT5uV6wX7yZ8aB9cD0eF.', 'ADMIN', 1),
    ('Lucas Graffiti', 'lucas@streetart.com', '$2y$10$6B8mO/M8wN9yY5vK1xZ2u.7qJ8wL3pR4sT5uV6wX7yZ8aB9cD0eF.', 'CLIENT', 1);

INSERT INTO category
    (name, description)
VALUES
    ('Sprays & Latas', 'Tintas acrílicas e sintéticas de alta e baixa pressão para murais.'),
    ('Markers & Posca', 'Marcadores permanentes, válvulas pump e canetas à base de água.'),
    ('Caps & Válvulas', 'Bicos skinny, fat caps e adaptadores para traços precisos ou preenchimento.'),
    ('Prints & Gravuras', 'Obras seriadas assinadas por artistas urbanos em papel algodão.');

INSERT INTO brand
    (name, city, bio)
VALUES
    ('Coletivo Beco', 'São Paulo - SP', 'Coletivo focado em muralismo de grande escala e intervenções tipográficas.'),
    ('Montana Colors', 'Barcelona - ES', 'Referência mundial em sprays de alta pigmentação para arte urbana.'),
    ('Nina Vandal', 'Porto Alegre - RS', 'Ilustradora e grafiteira especializada em personagens e lambe-lambes.');

INSERT INTO product
    (fk_id_category, fk_id_brand, name, description, price, stock)
VALUES
    (1, 2, 'Spray MTN 94 - Azul Cobalto 400ml', 'Tinta fosca de baixa pressão com secagem ultra rápida e controle absoluto de traço.', 34.90, 50),
    (2, 1, 'Kit 6 Marcadores Ponta Chanfrada 15mm', 'Marcadores recarregáveis de tinta permanente resistente aos raios UV.', 119.00, 20),
    (3, 2, 'Pack 10 Bicos Astro Fat Cap', 'Ideal para preenchimentos rápidos e degradês amplos em muros texturizados.', 22.50, 100),
    (4, 3, 'Print Serigrafia "Selva de Concreto" (A2)', 'Tiragem limitada de 50 cópias numeradas e assinadas à mão.', 180.00, 12);

INSERT INTO tag
    (name)
VALUES
    ('Baixa Pressão'), ('Alta Cobertura'), ('Edição Limitada'), ('Uso Externo'), ('Secagem Rápida');

INSERT INTO product_tag
    (fk_id_product, fk_id_tag)
VALUES
    (1, 1), (1, 4), (1, 5),
    (2, 2), (2, 4),
    (3, 2),
    (4, 3);