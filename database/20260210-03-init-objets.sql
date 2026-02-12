CREATE TABLE objets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    categorie_id INT,
    titre VARCHAR(150),
    description TEXT,
    prix_estime DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);
