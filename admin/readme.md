## Contiene il codice PHP per la gestione delle tabelle. Back-end

| File | Funzione | Valori di `scelta` |
|---|---|---|
| `index.php` | Riepilogo: primi 3 clienti, fornitori e ordini, tutti gli articoli | - |
| `articoli.php` | Lista e inserimento articoli | `listaArticoli`, `aggiungiArticolo`, `aggiuntaArticolo` |
| `articolo.php` | Dettaglio e cancellazione articolo | `cancellaArticolo` |
| `fornitori.php` | Lista e inserimento fornitori | `listaFornitori`, `aggiungiFornitore`, `aggiuntaFornitore` |
| `fornitore.php` | Dettaglio e cancellazione fornitore | `cancellaFornitore` |
| `clienti.php` | Lista e inserimento clienti | `listaClienti`, `aggiungiCliente`, `aggiuntaCliente` |
| `cliente.php` | Dettaglio e cancellazione cliente | `cancellaCliente` |
| `ordini.php` | Lista e inserimento ordini | `listaOrdini`, `aggiungiOrdine`, `aggiuntaOrdine` |
| `ordine.php` | Dettaglio e cancellazione ordine | `cancellaOrdine` |

### Parametri delle pagine di dettaglio
- `articolo.php?id=...`
- `fornitore.php?CodiceFiscale=...`
- `cliente.php?Email=...`
- `ordine.php?id=...`

L'inserimento degli ordini al momento non funziona (vedere i limiti noti nel README principale).