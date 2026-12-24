-- Création de la base
CREATE DATABASE IF NOT EXISTS app_restauration;
USE app_restauration;


CREATE TABLE user (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    role ENUM('admin', 'client') NOT NULL DEFAULT 'client'
);


CREATE TABLE commande (
    id_commande INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    statut VARCHAR(50) NOT NULL,
    montant_total FLOAT NOT NULL,
    id_user INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES user(id_user)
);


CREATE TABLE categorie (
    id_categorie INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE pays_origine (
    id_pays_origine INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE plat (
    id_plat INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    prix FLOAT NOT NULL,
    image TEXT NOT NULL,
    id_categorie INT NOT NULL,
    id_pays_origine INT NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),
    FOREIGN KEY (id_pays_origine) REFERENCES pays_origine(id_pays_origine)
);

CREATE TABLE ingredient (
    id_ingredient INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE commande_plat (
    id_commande INT NOT NULL,
    id_plat INT NOT NULL,
    quantite INT NOT NULL,
    PRIMARY KEY (id_commande, id_plat),
    FOREIGN KEY (id_commande) REFERENCES commande(id_commande),
    FOREIGN KEY (id_plat) REFERENCES plat(id_plat)
);

CREATE TABLE plat_ingredient (
    id_plat INT NOT NULL,
    id_ingredient INT NOT NULL,
    PRIMARY KEY (id_plat, id_ingredient),
    FOREIGN KEY (id_plat) REFERENCES plat(id_plat),
    FOREIGN KEY (id_ingredient) REFERENCES ingredient(id_ingredient)
);



/* ============================
   INSERT — USERS
   ============================ */

INSERT INTO user (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'Super', 'admin@resto.com', 'restoAdmin00?', 'admin'),
('Dupont', 'Jean', 'jean.dupont@example.com', 'Client123XGD?', 'client'),
('Durand', 'Marie', 'marie.durand@example.com', 'Client123SHD?', 'client'),
('Nguyen', 'Paul', 'paul.nguyen@example.com', 'Client123jhfd?', 'client');


/* ============================
   INSERT — CATEGORIES
   ============================ */

INSERT INTO categorie (nom) VALUES
('Entrée'),
('Plat principal'),
('Dessert'),
('Boisson');


/* ============================
   INSERT — PAYS D’ORIGINE
   ============================ */

INSERT INTO pays_origine (nom) VALUES
('France'),
('Italie'),
('Japon'),
('Mexique'),
('Inde');


/* ============================
   INSERT — PLATS
   ============================ */

INSERT INTO plat (nom, description, prix, image, id_categorie, id_pays_origine) VALUES
('Pizza Margherita', 'Pizza italienne classique avec tomate, mozzarella et basilic.', 12.50, 'pizza_margherita.jpg', 2, 2),
('Sushi Mix', 'Assortiment de sushis frais : saumon, thon, maki.', 18.90, 'sushi_mix.jpg', 2, 3),
('Tacos Poulet', 'Tacos mexicain garni de poulet épicé et légumes frais.', 9.80, 'tacos_poulet.jpg', 2, 4),
('Curry indien', 'Curry traditionnel avec poulet, lait de coco et épices.', 14.20, 'curry_indien.jpg', 2, 5),
('Tiramisu', 'Dessert italien au café, mascarpone et cacao.', 6.50, 'tiramisu.jpg', 3, 2),
('Soupe à l’oignon', 'Soupe française traditionnelle gratinée au fromage.', 7.20, 'soupe_oignon.jpg', 1, 1),
('Thé glacé maison', 'Boisson fraîche au thé noir et citron.', 3.50, 'the_glace.jpg', 4, 1);


/* ============================
   INSERT — INGRÉDIENTS
   ============================ */

INSERT INTO ingredient (nom) VALUES
('Tomate'),
('Mozzarella'),
('Basilic'),
('Riz'),
('Saumon'),
('Thon'),
('Poulet'),
('Tortilla'),
('Épices indiennes'),
('Lait de coco'),
('Café'),
('Mascarpone'),
('Oignon'),
('Fromage'),
('Thé noir'),
('Citron');


/* ============================
   INSERT — PLAT_INGRÉDIENT
   ============================ */

-- Pizza Margherita
INSERT INTO plat_ingredient VALUES
(1, 1), (1, 2), (1, 3);

-- Sushi Mix
INSERT INTO plat_ingredient VALUES
(2, 4), (2, 5), (2, 6);

-- Tacos Poulet
INSERT INTO plat_ingredient VALUES
(3, 7), (3, 8);

-- Curry Indien
INSERT INTO plat_ingredient VALUES
(4, 7), (4, 9), (4, 10);

-- Tiramisu
INSERT INTO plat_ingredient VALUES
(5, 11), (5, 12);

-- Soupe à l’oignon
INSERT INTO plat_ingredient VALUES
(6, 13), (6, 14);

-- Thé glacé maison
INSERT INTO plat_ingredient VALUES
(7, 15), (7, 16);


/* ============================
   INSERT — COMMANDES
   ============================ */

INSERT INTO commande (date, statut, montant_total, id_user) VALUES
('2025-02-10', 'en préparation', 31.40, 2),
('2025-02-11', 'livrée', 18.90, 3),
('2025-02-12', 'en préparation', 22.00, 4);


/* ============================
   INSERT — COMMANDE_PLAT
   ============================ */

-- Commande 1 (Jean Dupont)
INSERT INTO commande_plat VALUES
(1, 1, 1), -- Pizza Margherita
(1, 7, 1); -- Thé glacé

-- Commande 2 (Marie Durand)
INSERT INTO commande_plat VALUES
(2, 2, 1); -- Sushi Mix

-- Commande 3 (Paul Nguyen)
INSERT INTO commande_plat VALUES
(3, 3, 2); -- 2 Tacos Poulet