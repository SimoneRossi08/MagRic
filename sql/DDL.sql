CREATE TABLE Clienti(
    Email VARCHAR(40) PRIMARY KEY,
    Nome VARCHAR(50) NOT NULL,
    Cognome VARCHAR(50) NOT NULL,
    NumeroTelefono VARCHAR(15)
);

CREATE TABLE Fornitori(
    CodiceFiscale VARCHAR(16) PRIMARY KEY,
    RagioneSociale VARCHAR(50) UNIQUE NOT NULL,
    Indirizzo VARCHAR(100) NOT NULL,
    Specializzazione VARCHAR(50),
    NumeroTelefono VARCHAR(15),
    Email VARCHAR(40) UNIQUE
);

CREATE TABLE Articoli(
    ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(50) NOT NULL,
    Prezzo DECIMAL(10,2) NOT NULL,
    Tipologia VARCHAR(50) NOT NULL,
    Unita INT NOT NULL,
    Reparto VARCHAR(50) NOT NULL,
    Fornitore VARCHAR(50) NOT NULL,
    FOREIGN KEY (Fornitore) REFERENCES Fornitori(RagioneSociale),
        ON DELETE CASCADE
);

CREATE TABLE Ordini(
    ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    DataOrdine TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DataConsegna TIMESTAMP NULL,
    Consegnato BOOLEAN NOT NULL DEFAULT FALSE,
    EmailCliente VARCHAR(40),
    FOREIGN KEY (EmailCliente) REFERENCES Clienti(Email),
        ON DELETE CASCADE
);

CREATE TABLE DettagliOrdini(
    IdOrdine INT UNSIGNED,
    IdArticolo INT UNSIGNED,
    Quantita INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (IdOrdine, IdArticolo),
    FOREIGN KEY (IdOrdine) REFERENCES Ordini(ID),
        ON DELETE CASCADE,
    FOREIGN KEY (IdArticolo) REFERENCES Articoli(ID),
        ON DELETE CASCADE
);
