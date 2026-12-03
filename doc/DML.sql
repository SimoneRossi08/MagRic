INSERT INTO Articolo(Nome, Prezzo, Tipologia, Unità, Reparto)
VALUES('Display completo LCD/OLED', 89.90, 'Display', 50, 'Reparto1'),
      ('Batteria', 24.90, 'Alimentazione', 120, 'Reparto2'),
      ('Connettore di ricarica', 12.50, 'Alimentazione', 90, 'Reparto2'),
      ('Back cover', 19.90, 'Scocca', 70, 'Reparto3');

INSERT INTO Fornitori(CodiceFiscale, RagioneSociale, Indirizzo, Specializzazione, NumeroTelefono, Email)
VALUES('01234567890', 'MobileParts Italia Srl', 'Via Roma 12, 20100 Milano', 'Display', '0212345678', 'ordini@mobileparts-italia.it'),
      ('02345678901', 'PowerCell Ricambi SpA', 'Via Garibaldi 45, 25121 Brescia',  'Batterie', '0302345678', 'vendite@powercell-ricambi.it'),
      ('03456789012', 'ConnectTech Srl', 'Corso Italia 8, 10100 Torino', 'Connettori', '0113456789', 'info@connecttech.it'),
      ('04567890123', 'CoverShop', 'Via Verdi 30, 40100 Bologna', 'Scocche e cover','0514567890', 'commerciale@covershop.it');

INSERT INTO Cliente(Email, Nome, Cognome, NumeroTelefono)
VALUES('mirko.alessandrini@gmail.com', 'Mirko', 'Alessandrini', '3534103829'),
      ('gio.rossi@gmail.com', 'Giovanni', 'Rossi', '8953743211'),
      ('francesco.bianchi@gmail.com', 'Francesco', 'Bianchi', '3718185932'),
      ('paolo.bel088@email.com', 'Paolo', 'Bellini', '6523456789');
