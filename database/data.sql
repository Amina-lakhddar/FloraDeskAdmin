-- insertion categories
INSERT INTO categorie(nom) VALUES
('Intérieur'),
('Extérieur'),
('Aromatique'),
('Succulente'),
('Plante ornementale');

-- insertion plantes

INSERT INTO plante
(nom, prix_vente, stock, seuil_alerte, id_categorie)
VALUES
(
    'Monstera Deliciosa',
    120.00, 15, 5,1
),
(
    'Pothos',
    65.00, 20, 5,1
),
(
    'Ficus Elastica',
    150.00, 8, 3,1
),
(
    'Sansevieria',
    85.00, 12, 5,1
),
(
    'Olivier',
    250.00, 10, 3,2
),
(
    'Citronnier',
    180.00, 7, 3,2
),
(
    'Laurier Rose',
    90.00, 18, 5,2
),
(
    'Jasmin',
    75.00, 4, 5,2
),
(
    'Menthe Verte',
    15.00, 46, 5,3
),
(
    'Menthe Poivrée',
    35.00, 7, 5,3
),
(
    'Basilic',
    20.00, 30, 5,3
),
(
    'Romarin',
    25.00, 14, 5,3
),
(
    'Aloe Vera',
    45.00, 25, 5,4
),
(
    'Echeveria',
    30.00, 16, 5,4
),
(
    'Crassula Ovata',
    55.00, 9, 3,4
),
(
    'Cactus',
    40.00, 3, 5,4
),
(
    'Rosier',
    80.00, 20, 5,5
),
(
    'Orchidée',
    110.00, 6, 3,5
),
(
    'Hortensia',
    95.00, 11, 5,5
),
(
    'Géranium',
    50.00, 2, 5,5
);

-- insertion client
INSERT INTO client (nom, ville, telephone, email)
VALUES
('Sara Amrani', 'Casablanca', '0612345678', 'sara@gmail.com'),
('Youssef Alaoui', 'El Jadida', '0623456789', 'youssef@gmail.com'),
('Salma Idrissi', 'Rabat', '0634567890', 'salma@gmail.com'),
('Omar Bennani', 'Marrakech', '0645678901', 'omar@gmail.com'),
('Nour El Fassi', 'Safi', '0656789012', 'nour@gmail.com');

-- insertion commandes

INSERT INTO commande (date_commande, statut, id_client)
VALUES
('2026-12-01', 'livrée',1),

('2026-12-03', 'en attente',2),

('2026-12-05', 'livrée',3),

('2026-12-08', 'annulée',4),

('2026-12-10', 'en attente',5);

-- Insertion detail commandes
INSERT INTO detail_commande
(id_commande, id_plante, quantite, prix_unitaire)
VALUES

(1, 1, 2, 120.00),
(1, 9, 5, 15.00),
(1, 13, 1, 45.00),

(2, 2, 3, 65.00),
(2, 10, 4, 35.00),

(3, 5, 1, 250.00),
(3, 11, 3, 20.00),
(3, 17, 2, 80.00),

(4, 14, 2, 30.00),
(4, 16, 1, 40.00),

(5, 3, 1, 150.00),
(5, 18, 2, 110.00),
(5, 20, 3, 50.00);

-- insertion Fournisseur 
INSERT INTO fournisseur (nom, ville, telephone)
VALUES
('Green Maroc', 'Casablanca', '0611111111'),
('Nature Plus', 'Rabat', '0622222222'),
('Jardin Atlas', 'Marrakech', '0633333333'),
('Flora Distribution', 'El Jadida', '0644444444'),
('Eco Plants', 'Safi', '0655555555');

-- insertion Fournir

INSERT INTO fournir (id_fournisseur, id_plante, prix_achat)
VALUES

(1, 1, 85.00),
(1, 2, 45.00),
(1, 9, 10.00),
(1, 13, 28.00),

(2, 3, 110.00),
(2, 4, 55.00),
(2, 10, 24.00),
(2, 14, 18.00),

(3, 5, 180.00),
(3, 6, 125.00),
(3, 7, 60.00),
(3, 17, 55.00),

(4, 8, 45.00),
(4, 11, 12.00),
(4, 15, 35.00),
(4, 18, 75.00),

(5, 12, 16.00),
(5, 16, 22.00),
(5, 19, 65.00),
(5, 20, 32.00);

