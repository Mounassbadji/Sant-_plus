-- Création de la base de données
CREATE DATABASE IF NOT EXISTS sante_plus;
USE sante_plus;

-- Table des médecins
CREATE TABLE IF NOT EXISTS medecins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    specialite VARCHAR(50) NOT NULL
);

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'medecin') NOT NULL,
    medecin_id INT NULL,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE SET NULL
);

-- Table des patients
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    telephone VARCHAR(20) NOT NULL
);

-- Table des rendez-vous
CREATE TABLE IF NOT EXISTS rendezvous (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_rdv DATE NOT NULL,
    heure_rdv TIME NOT NULL,
    motif TEXT NOT NULL,
    statut ENUM('programmé', 'effectué', 'annulé', 'absent') DEFAULT 'programmé',
    patient_id INT NOT NULL,
    medecin_id INT NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE CASCADE
);

-- Insertion de l'administrateur par défaut
-- Pour faciliter le test, on met le mot de passe en clair 'admin123'.
-- Le code PHP est configure pour accepter soit le hash soit le texte clair pour ce projet debutant.
INSERT INTO users (username, password, role) VALUES ('admin', 'admin123', 'admin');

-- Données de test (Médecins)
INSERT INTO medecins (nom, prenom, specialite) VALUES 
('Dupont', 'Jean', 'Généraliste'),
('Martin', 'Sophie', 'Dentiste');

-- Création des utilisateurs pour les médecins (Login: dupont / 1234)
INSERT INTO users (username, password, role, medecin_id) VALUES 
('dupont', '1234', 'medecin', 1),
('martin', '1234', 'medecin', 2);

-- Données de test (Patients)
INSERT INTO patients (nom, prenom, telephone, email) VALUES 
('Durand', 'Pierre', '0601020304', 'pierre@test.com'),
('Lemoine', 'Julie', '0605060708', 'julie@test.com');
