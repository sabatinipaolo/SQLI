 #  esempi per sql injection

`sqlinjection.sql` crea un database di nome sqlinjection con una decina di dati;
`sito/` : una app vulnerabile
`esempio/esempio.php` questo esempio soffre di vulnerabilità, sembrerebbe restituire solo i nomi utenti per la citta inserita, ma inserendo: 


### esempio 1: vedi tutti i campi

```
   xxx' UNION SELECT CONCAT(id, ' | ', username, ' | ', password, ' | ', telefono) FROM utenti -- 

```

si visualizzano anche i campi che l'app non mostra ...


questo perché:
nel codice php:
``` 
$sql= "SELECT username FROM utenti WHERE citta= '" . $_POST["citta"] . "'";
```
con l'input malevolo diventa:

```
$sql= "SELECT username FROM utenti WHERE citta= 'xxx' UNION SELECT CONCAT(id, ' | ', username, ' | ', password, ' | ', telefono) FROM utenti --  "'";

```

la query cerca gli username della città xxx  (vuoto) e la unisce alla query che seleziona tutti i campi (concatenandoli in un solo campo), i `--` servono a commentare il resto della query originale;



### esempiio 2: aggiunge un utente :
WIP



## SOLUZIONE prepared query

I **prepared statement** (istruzioni preparate) sono una funzionalità di MySQLi (e di altri database) che ti permette di eseguire query SQL in modo più sicuro ed efficiente. Invece di scrivere direttamente i valori nella query, usi dei **segnaposto** (`?`) e poi fornisci i valori separatamente.

### Perché usarli?

1. **Sicurezza – Prevenzione dell'SQL injection**  
   Se inserisci variabili utente direttamente in una stringa SQL, un malintenzionato potrebbe "iniettare" codice SQL malevolo. Con i prepared statement i valori vengono inviati al database separatamente dalla struttura della query, quindi non possono alterare il comando SQL originale.

2. **Prestazioni**  
   Se devi eseguire più volte la stessa query con valori diversi, il database la prepara una sola volta e poi la riesegue velocemente cambiando solo i parametri.

3. **Leggibilità e manutenzione**  
   Separi la logica della query dai dati, rendendo il codice più chiaro.

---

## Come funzionano in MySQLi

Il flusso tipico è:

1. **Preparazione** – Si scrive la query con i segnaposto `?` e si chiama `prepare()`.
2. **Binding dei parametri** – Si legano le variabili PHP ai segnaposto con `bind_param()`, specificando il tipo di ciascun parametro (es. `s` per stringa, `i` per intero, `d` per double, `b` per blob).
3. **Esecuzione** – Si esegue la query con `execute()`.
4. **Recupero dei risultati** (solo per SELECT) – Si usano `bind_result()` e `fetch()`, oppure `get_result()` se preferisci un approccio orientato agli oggetti.

---

## Esempio pratico

Immaginiamo di avere una tabella `utenti` con i campi `nome` e `email`. Vogliamo inserire un nuovo utente in modo sicuro.

```php
<?php
// Connessione al database
$mysqli = new mysqli("localhost", "utente", "password", "testdb");

// Controllo connessione
if ($mysqli->connect_error) {
    die("Connessione fallita: " . $mysqli->connect_error);
}

// Dati da inserire (potrebbero provenire da un form)
$nome = "Mario Rossi";
$email = "mario@example.com";

// Query con segnaposto
$sql = "INSERT INTO utenti (nome, email) VALUES (?, ?)";

// Prepara la query
$stmt = $mysqli->prepare($sql);

// Binding dei parametri: "ss" indica due stringhe
$stmt->bind_param("ss", $nome, $email);

// Esegue
if ($stmt->execute()) {
    echo "Nuovo utente inserito con successo.";
} else {
    echo "Errore: " . $stmt->error;
}

// Chiude statement e connessione
$stmt->close();
$mysqli->close();
?>
```

### Esempio di SELECT con binding dei risultati

```php
$sql = "SELECT nome, email FROM utenti WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$id = 1;
$stmt->bind_param("i", $id);
$stmt->execute();

// Lega le variabili ai campi del risultato
$stmt->bind_result($nome, $email);

// Recupera i dati
while ($stmt->fetch()) {
    echo "Nome: $nome, Email: $email<br>";
}
$stmt->close();
```

Se preferisci usare `get_result()` (disponibile con il driver mysqlnd), puoi fare:

```php
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo "Nome: " . $row['nome'] . ", Email: " . $row['email'] . "<br>";
}
```

---

## Note importanti

- Il tipo di parametro in `bind_param()` va indicato con una stringa: `'s'` per stringa, `'i'` per intero, `'d'` per double, `'b'` per blob.
- Controlla sempre gli errori delle funzioni MySQLi per evitare problemi silenziosi.
- I prepared statement proteggono dall'SQL injection, ma non sostituiscono altre validazioni (es. controllare che un'email sia ben formata).

---


