-- Admin
INSERT INTO users (nom, email, password, is_admin)
VALUES ('Admin', 'admin@takalo.com', MD5('admin'), 1);

-- Utilisateurs
INSERT INTO users (nom, email, password)
VALUES
('Jean', 'jean@mail.com', MD5('1234')),
('Marie', 'marie@mail.com', MD5('1234'));

-- Catégories
INSERT INTO categories (nom) VALUES
('Livre'),
('Vêtement'),
('DVD'),
('Électronique');

-- Objets
INSERT INTO objets (user_id, categorie_id, titre, description, prix_estime)
VALUES
(2, 1, 'Livre Java', 'Livre programmation Java', 20000),
(3, 2, 'Veste', 'Veste en bon état', 30000);

-- Photos
INSERT INTO photos (objet_id, fichier)
VALUES
(1, 'livre.jpg'),
(2, 'veste.jpg');
