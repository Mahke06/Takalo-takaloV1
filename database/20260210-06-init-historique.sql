CREATE TABLE historique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_id INT,
    ancien_user_id INT,
    nouveau_user_id INT,
    date_echange TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (objet_id) REFERENCES objets(id)
);
