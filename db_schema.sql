CREATE DATABASE gestioneclubpadel;
USE gestioneclubpadel;

CREATE TABLE Partite(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    livello ENUM('Principiante', 'Medio', 'Avanzato') NOT NULL,
    stato ENUM('APERTO', 'CHIUSO') NOT NULL DEFAULT 'APERTO',
    data_creazione DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Giocatori(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    livello ENUM('Principiante', 'Medio', 'Avanzato') NOT NULL
);

CREATE TABLE Iscrizioni(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_giocatore INT NOT NULL,
    id_match INT NOT NULL,
    FOREIGN KEY (id_match) REFERENCES Partite(id),
    FOREIGN KEY (id_giocatore) REFERENCES Giocatori(id)
);

INSERT INTO Partite(nome, livello)
VALUES('Giovedi 25 Gennaio ore 18:00', 'Principiante'),
('Lunedì 2 Febbraio ore 21:00', 'Avanzato');

INSERT INTO Giocatori(nome, livello)
VALUES('Mario Rossi', 'Principiante'),
('Luigi Bianchi', 'Avanzato'),
('Maria Arancioni', 'Medio'),
('Anna Traversari', 'Avanzato');