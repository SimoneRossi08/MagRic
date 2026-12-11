CREATE TABLE Cliente(
    Email VARCHAR(40) PRIMARY KEY,
    Nome VARCHAR(50) NOT NULL,
    Cognome VARCHAR(50) NOT NULL,
    NumeroTelefono VARCHAR(15)
);

CREATE TABLE Fornitore(
    CodiceFiscale VARCHAR(16) PRIMARY KEY,
    RagioneSociale VARCHAR(50) NOT NULL,
    Indirizzo VARCHAR(100) NOT NULL,
    Specializzazione VARCHAR(50),
    NumeroTelefono VARCHAR(15),
    Email VARCHAR(40) UNIQUE
);

CREATE TABLE Articolo(
    ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(50) NOT NULL,
    Prezzo DECIMAL(10,2) NOT NULL,
    Tipologia VARCHAR(50) NOT NULL,
    Unità INT NOT NULL,
    Reparto VARCHAR(50) NOT NULL,
    Fornitore VARCHAR(50) NOT NULL,
    FOREIGN KEY Fornitore REFERENCES Fornitore(RagioneSociale)
);

CREATE TABLE Ordine(
    ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    DataOrdine TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DataConsegna TIMESTAMP NULL,
    Consegnato BOOLEAN NOT NULL DEFAULT FALSE,
    EmailCliente VARCHAR(40) NOT NULL,
    FOREIGN KEY (EmailCliente) REFERENCES Cliente(Email)
);

CREATE TABLE DettaglioOrdine(
    IdOrdine INT UNSIGNED NOT NULL,
    IdArticolo INT UNSIGNED NOT NULL,
    Quantità INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (IdOrdine, IdArticolo),
    FOREIGN KEY (IdOrdine) REFERENCES Ordine(ID),
    FOREIGN KEY (IdArticolo) REFERENCES Articolo(ID)
);
