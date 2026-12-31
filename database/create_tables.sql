CREATE DATABASE bibliouniv;

USE bibliouniv;

CREATE USER salim IDENTIFIED BY 'S@lim';

GRANT ALL PRIVILEGES ON bibliouniv.* TO salim WITH GRANT OPTION;

CREATE TABLE utilisateur(
    id VARCHAR(4) NOT NULL PRIMARY KEY,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) NOT NULL,
    matricule VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(50) NOT NULL UNIQUE,
    motdepasse VARCHAR(10) NOT NULL,
    role VARCHAR(8) CHECK (role
        IN('etudiant', 'admin')),
        actif BOOLEAN DEFAULT 1,
        date_inscription DATETIME DEFAULT NOW());
        
CREATE TABLE categorie(
    id VARCHAR(4) NOT NULL PRIMARY KEY,
    nom VARCHAR(20) NOT NULL,
    description VARCHAR(100) NOT NULL); 

CREATE TABLE livre(
    id VARCHAR(5) NOT NULL PRIMARY KEY,
    titre VARCHAR(50) NOT NULL,
    auteur VARCHAR(20) NOT NULL,
    annee CHAR(4) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    RESUME VARCHAR(100) NOT NULL,
    couverture CHAR(4) CHECK
        (couverture IN('hard', 'soft')),
        nb_exemplaires SMALLINT NOT NULL,
        nb_disponibles SMALLINT NOT NULL,
        categorie_id VARCHAR(4) NOT NULL,
        date_ajout DATETIME DEFAULT NOW(),
        CONSTRAINT fk_categorie_id FOREIGN KEY(categorie_id) REFERENCES categorie(id));

CREATE TABLE reservation(
    id SMALLINT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    utilisateur_id VARCHAR(4) NOT NULL,
    livre_id VARCHAR(5) NOT NULL,
    date_reservation DATETIME NOT NULL,
    STATUS VARCHAR
        (10) NOT NULL
    CHECK
(STATUS
    IN(
        'en_attente',
        'validee',
        'refusee',
        'annulee'
    )),
    CONSTRAINT fk_utilisateur_id FOREIGN KEY(utilisateur_id) REFERENCES utilisateur(id),
    CONSTRAINT fk_livre_id FOREIGN KEY(livre_id) REFERENCES livre(id));

CREATE TABLE emprunt(
    id SMALLINT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    utilisateur_id VARCHAR(4) NOT NULL,
    livre_id VARCHAR(5) NOT NULL,
    date_emprunt DATETIME DEFAULT now(),
    date_retour_prevue DATETIME NOT NULL,
    date_retour_effective DATETIME NOT NULL,
    STATUS VARCHAR
        (9)
    CHECK
(STATUS
    IN('en_cours', 'rendu', 'en_retard')),
    CONSTRAINT fk_2_utilisateur_id FOREIGN KEY(utilisateur_id) REFERENCES utilisateur(id),
    CONSTRAINT fk_2_livre_id FOREIGN KEY(livre_id) REFERENCES livre(id));
    
CREATE TABLE messages(
    id SMALLINT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    nom VARCHAR(20) NOT NULL,
    email VARCHAR(50) NOT NULL,
    sujet VARCHAR(50) DEFAULT NULL,
    message VARCHAR(200) NOT NULL,
    date_envoi DATETIME DEFAULT now(),
    lu BOOLEAN DEFAULT FALSE
);

/*categorie table*/
INSERT INTO categorie(id, nom, description)
VALUES('REF1', 'Fiction', "Ce sont des œuvres issues de l'imagination de l'auteur");
INSERT INTO categorie(id, nom, description)
VALUES('REF2', 'Non Fiction', 'Ce sont des ouvrages basés sur des faits réels');
INSERT INTO categorie(id, nom, description)
VALUES('REF3', 'Drama', "Drama désigne l'ensemble des pièces de théâtre destinées à être jouées sur scène");
INSERT INTO categorie(id, nom, description)
VALUES('REF4', 'Reference', 'Ce sont des livres conçus pour être consultés ponctuellement afin de trouver une information précise');

/*livre table*/
INSERT INTO livre(
    id, titre, auteur, annee, isbn, RESUME, couverture, nb_exemplaires, nb_disponibles, categorie_id)
VALUES
(1, 'L''Étranger', 'Albert Camus', 1942, '9782070360024', 'À Alger, Meursault réagit avec détachement à la mort de sa mère puis bascule dans un meurtre absurde.', 'soft', 20, 20, 'REF1'),
(2, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 1943, '9782070612758', 'Un aviateur en panne dans le désert rencontre un jeune voyageur venu d''une autre planète.', 'hard', 30, 30, 'REF1'),
(3, 'Madame Bovary', 'Gustave Flaubert', 1857, '9782070413119', 'En Normandie, Emma Bovary cherche à fuir la médiocrité conjugale à travers des romances et des dettes.', 'soft', 40, 40, 'REF1'),
(4, 'Sapiens : Une brève histoire de l''humanité', 'Yuval Noah Harari', 2015, '9782226257017', 'Une synthèse historique et scientifique sur l''évolution d''Homo sapiens, de la préhistoire à nos jours.', 'hard', 15, 15, 'REF2'),
(5, 'Le Deuxième Sexe', 'Simone de Beauvoir', 1949, '9782070323517', 'Un essai fondateur analysant la construction sociale et historique de la condition féminine.', 'soft', 20, 20, 'REF2'),
(6, 'Une brève histoire du temps', 'Stephen Hawking', 1989, '9782080812046', 'Une vulgarisation accessible de la cosmologie, des trous noirs et de l''origine de l''univers.', 'soft', 10, 10, 'REF2'),
(7, 'Cyrano de Bergerac', 'Edmond Rostand', 1897, '9782072834714', 'Pièce en vers célébrant un poète-duelliste brillant mais tourmenté par son nez, prêtant sa plume par amour.', 'soft', 10, 10, 'REF3'),
(8, 'Antigone', 'Jean Anouilh', 1944, '9782710305460', 'Réécriture moderne du mythe thébain où l''héroïne refuse de céder face au pouvoir de Créon.', 'soft', 10, 10, 'REF3'),
(9, 'Le Petit Robert de la langue française', 'Alain Rey', 2016, '9782321008583', 'Dictionnaire de référence couvrant définitions, étymologies, synonymes et citations littéraires.', 'hard', 20, 20, 'REF4'),
(10, 'Le Bon Usage', 'Maurice Grevisse', 1936, '9782801116425', 'Grammaire normative de référence détaillant les règles, exceptions et usages du français.', 'hard', 15, 15, 'REF4');
