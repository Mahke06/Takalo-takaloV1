CREATE TABLE echanges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_propose_id INT,
    objet_demande_id INT,
    user_propose_id INT,
    statut VARCHAR(20) DEFAULT 'en_attente',
    date_proposition TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_validation TIMESTAMP NULL,
    FOREIGN KEY (objet_propose_id) REFERENCES objets(id),
    FOREIGN KEY (objet_demande_id) REFERENCES objets(id),
    FOREIGN KEY (user_propose_id) REFERENCES users(id)
);
