## Contiene la documentazione del progetto
- `ER.drawio`: schema ER della realtà.
- `Logico.txt`: modello logico.
 
I file SQL si trovano in `../sql/`: `DDL.sql` crea le tabelle, `DML.sql` le popola con i dati iniziali.
 
### Vincoli imposti
- `RagioneSociale` ed `Email` dei fornitori sono univoche.
- `Fornitore` in `Articoli` è obbligatorio e, nel DDL attuale, univoco.
- `DataOrdine` vale di default la data e ora correnti; `DataConsegna` può essere `NULL`.
- `Consegnato` vale di default `FALSE`.
- `Quantità` in `DettagliOrdini` vale di default 1.