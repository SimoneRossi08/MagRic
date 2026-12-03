INSERT INTO Articolo(Nome, Prezzo, Tipologia, Unità, Reparto)
VALUES('Display completo LCD/OLED', 89.90, 'Display', 50, 'Reparto1'),
      ('Batteria', 24.90, 'Alimentazione', 120, 'Reparto2'),
      ('Connettore di ricarica', 12.50, 'Alimentazione', 90, 'Reparto2'),
      ('Back cover', 19.90, 'Scocca', 70, 'Reparto3');

INSERT INTO Fornitori(CodiceFiscale, RagioneSociale, Indirizzo, Specializzazione, NumeroTelefono, Email)
VALUES('CodiceFiscale1', 'Fornitore1', 'Indirizzo1', 'Elettronica', '0123456789', 'fornitore1@email.com'),
      ('CodiceFiscale2', 'Fornitore2', 'Indirizzo2', 'Meccanica', '0123456789', 'fornitore2@email.com'),
      ('CodiceFiscale3', 'Fornitore3', 'Indirizzo3', 'Idraulica', '0123456789', 'fornitore3@email.com'),
      ('CodiceFiscale4', 'Fornitore4', 'Indirizzo4', 'Elettronica', '0123456789', 'fornitore4@email.com');

INSERT INTO Cliente(Email, Nome, Cognome, NumeroTelefono)
VALUES('mirko.alessandrini@gmail.com', 'Mirko', 'Alessandrini', '3534103829', ''),
      ('gio.rossi@gmail.com', 'Giovanni', 'Rossi', '8953743211'),
      ('francesco.bianchi@gmail.com', 'Francesco', 'Bianchi', '3718185932',)
      ('paolo.bel088@email.com', 'Paolo', 'Bellini', '6523456789');

-- Ogni record auttualmente è un placeholder, li modificheremo in seguito con dati reali.
