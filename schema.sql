CREATE DATABASE IF NOT EXISTS tp_php CHARACTER SET utf8mb4;
USE tp_php;

CREATE TABLE IF NOT EXISTS etudiants (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pseudo VARCHAR(30) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS utilisateurs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(30) NOT NULL UNIQUE,
  nom_complet VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo accounts, password for both: ensa2024 (bcrypt hash)
INSERT IGNORE INTO utilisateurs (login, nom_complet, email, mot_de_passe) VALUES
('admin',    'Administrateur ENSA', 'admin@ensa.ma',    '$2y$10$3vddTmPmssOAtoA2bpHvL.AR0zMGmBsl1DpzYPVjXwRN1.JsSt13i'),
('etudiant', 'Etudiant Test',       'etudiant@ensa.ma', '$2y$10$3vddTmPmssOAtoA2bpHvL.AR0zMGmBsl1DpzYPVjXwRN1.JsSt13i');
