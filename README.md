# Gestione di un magazzino di ricambi

Modello di dati per automatizzare la gestione del magazzino di una ditta di ricambi.

## Descrizione

Il progetto definisce la struttura dei dati necessaria a gestire le attività di una ditta di ricambi. Il modello organizza le informazioni relative a tre entità principali:

- **Articoli di magazzino**: i ricambi venduti dalla ditta.
- **Fornitori**: le aziende che forniscono i ricambi.
- **Clienti**: i clienti della ditta che acquistano i ricambi.

## Obiettivi

- Organizzare in modo coerente e non ridondante le informazioni del magazzino.
- Collegare ogni articolo ai fornitori che lo forniscono.
- Tenere traccia degli acquisti effettuati dai clienti.
- Fornire una base solida per la consultazione e l'elaborazione dei dati.

## Modello dei dati

### Articolo

| Campo | Descrizione |
|---|---|
| ID | Identificativo univoco dell'articolo |
| Nome | Nome del ricambio |
| Prezzo | Prezzo di vendita |
| Tipologia | Categoria del ricambio |
| Quantità | Giacenza disponibile |
| Fornitore | Fornitore dell'articolo |

### Fornitore

| Campo | Descrizione |
|---|---|
| CodiceFiscale | Codice Fiscale o Partita IVA del fornitore |
| RagioneSociale | Nome dell'azienda |
| Indirizzo | Sede del fornitore |
| Specializzazione | Categoria di ricambi forniti |
| NumeroTelefono | Numero di telefono del fornitore |
| Email | Email del rifornitore |

### Cliente

| Campo | Descrizione |
|---|---|
| Email | Email del cliente |
| Nome  | Nome del cliente |
| Cognome | Cognome del cliente |
| NumeroTelefono | Numero di telefono del cliente |

### Ordine

| Campo | Descrizione |
|---|---|
| ID | Identificativo univoco dell'ordine |
| DataOrdine | Data dell'ordine |
| DataConsegna | Data della consegna |
| Consegnato | Stato dell'ordine (Booleano) |
| EmailCliente | Cliente che ha effettuato l'ordine |
| IdArticolo | Identificativo dell'articolo ordinato |

### DettagliOrdine

| Campo | Descrizione |
|---|---|
| IdOrdine | Identificativo univoco dell'ordine |
| IdArticolo | Identificativo univoco dell'articolo |
| Quantità | Quantità di articoli nell'ordine |
