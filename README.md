# MagRic - Gestione di un magazzino di ricambi

Applicazione web in PHP e MySQL per gestire il magazzino di una ditta di ricambi: articoli, fornitori, clienti e ordini.

## Struttura del progetto

| Cartella | Contenuto |
|---|---|
| `admin/` | Pagine di gestione: consultazione, inserimento e cancellazione |
| `php/` | Pagine di sola consultazione (lato utente) |
| `include/` | Libreria comune: parametri del database e barra di navigazione |
| `sql/` | Creazione delle tabelle (`DDL.sql`) e dati iniziali (`DML.sql`) |
| `doc/` | Schema ER, modello logico e appunti |
| `image/` | Immagini usate dalle pagine |

## Modello dei dati

| Tabella | Campi | Chiavi |
|---|---|---|
| Clienti | Email, Nome, Cognome, NumeroTelefono | PK: Email |
| Fornitori | CodiceFiscale, RagioneSociale, Indirizzo, Specializzazione, NumeroTelefono, Email | PK: CodiceFiscale |
| Articoli | ID, Nome, Prezzo, Tipologia, Unità, Reparto, Fornitore | PK: ID, FK: Fornitore → Fornitori(RagioneSociale) |
| Ordini | ID, DataOrdine, DataConsegna, Consegnato, EmailCliente | PK: ID, FK: EmailCliente → Clienti(Email) |
| DettagliOrdini | IdOrdine, IdArticolo, Quantità | PK: (IdOrdine, IdArticolo), FK verso Ordini e Articoli |

`Unità` indica la giacenza disponibile. Un ordine può contenere più articoli, ciascuno con la sua quantità, tramite `DettagliOrdini`.

## Installazione

1. Avviare un server locale con Apache, PHP e MySQL (per esempio XAMPP).
2. Copiare il progetto nella cartella pubblica del server.
3. Creare il database: `CREATE DATABASE MagRic;`
4. Eseguire `sql/DDL.sql` e poi `sql/DML.sql` (vedere i limiti noti).
5. Controllare utente e password in `include/common.php`.
6. Aprire `admin/index.php` (gestione) oppure `php/index.php` (consultazione).

Bootstrap viene caricato da CDN, quindi per la grafica serve la connessione a Internet.