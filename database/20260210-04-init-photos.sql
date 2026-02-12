CREATE TABLE photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_id INT,
    fichier VARCHAR(255),
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE CASCADE
);
