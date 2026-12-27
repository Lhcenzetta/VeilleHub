DROP DATABASE IF EXISTS veillehub;

CREATE DATABASE veillehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE veillehub;

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    categorie VARCHAR(20) NOT NULL CHECK (
        categorie IN (
            'front',
            'back',
            'bdd',
            'outils',
            'soft_skills'
        )
    ),
    difficulte INT NOT NULL CHECK (difficulte IN (1, 2, 3)),
    description TEXT,
    date_creation DATE NOT NULL DEFAULT(CURRENT_DATE),
    formateur_id INT NOT NULL,
    CONSTRAINT fk_sujets_formateurs FOREIGN KEY (formateur_id) REFERENCES formateurs (id) ON DELETE RESTRICT
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_prenom VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    classe VARCHAR(50) NOT NULL DEFAULT 'A1'
);

CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note_sur_20 INT CHECK (note_sur_20 BETWEEN 0 AND 20),
    feedback TEXT,
    CONSTRAINT uq_presentations_apprenant_sujet UNIQUE (apprenant_id, sujet_id),
    CONSTRAINT fk_presentations_apprenants FOREIGN KEY (apprenant_id) REFERENCES apprenants (id) ON DELETE CASCADE,
    CONSTRAINT fk_presentations_sujets FOREIGN KEY (sujet_id) REFERENCES sujets (id) ON DELETE RESTRICT
);