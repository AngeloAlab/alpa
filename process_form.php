<?php
include 'lib/includes/db_connect.php';
include 'lib/includes/prenotations.php';


function uploadFile($file, $uploadDir) {
    if (isset($file['name']) && !empty($file['name'])) {
		$safeFileName = preg_replace("/[^a-zA-Z0-9_\.-]/", "_", basename($file['name']));
		$uniqueName = uniqid() . '_' . $safeFileName;        $targetFile = $uploadDir . $uniqueName;
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $targetFile;
        } else {
            echo "Errore nel caricamento del file: " . $file['name'] . "<br>";
        }
    } else {
        echo "File non valido: " . $file['name'] . "<br>";
    }
    return false;
}

//print_r($_POST);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recupero dati dal form
	  // Stampa il contenuto di $_POST per debugging
   /* echo "<h2>Debugging: Contenuto di \$_POST</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    // Stampa il contenuto di $_FILES per debugging
    echo "<h2>Debugging: Contenuto di \$_FILES</h2>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

    // Fermiamo l'esecuzione per analizzare l'output
    exit();*/
    $codice_prenotazione = $_POST['codice_prenotazione'];
    if (!$codice_prenotazione) {
        die('Codice prenotazione mancante.');
    }

    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $sesso = $_POST['sesso'];
    $data_nascita = $_POST['data_nascita'];
    $paese_nascita = $_POST['paese_nascita'];
    $cittadinanza = $_POST['cittadinanza'];
    $citta_nascita = $_POST['citta_nascita'];
    $stato_residenza = $_POST['stato_residenza'];
	$citta_residenza=$_POST['citta_residenza'];
    $nazione_documento = $_POST['nazione_documento'];
    $tipo_documento = $_POST['tipo_documento'];
    $numero_documento = $_POST['numero_documento'];
    $citta_rilascio = $_POST['citta_rilascio'];
    $famiglia = isset($_POST['famiglia']) ? 1 : 0;
	
    // Gestione campi fatturazione
    $tipo_fatturazione = $_POST['fatturazione_tipo'];
    $pf_nome_cognome = $_POST['pf_nome_cognome'];
	$pf_cognome = $_POST['pf_cognome'] ?? '';
   // $phone_prefix = $_POST['phone_prefix'];
    //$telefono = $_POST['telefono'];
    $pf_nazione = $_POST['pf_nazione'];
    $pf_citta = $_POST['pf_citta'];
    $pf_indirizzo = $_POST['pf_indirizzo'];
    $pf_cap = $_POST['pf_cap'];
    $pf_codice_fiscale = $_POST['pf_codice_fiscale'];
    $pf_email = $_POST['pf_email'];

    // Se il tipo di fatturazione è per una società
    $soc_ragione_sociale = $_POST['soc_ragione_sociale'];
    $soc_nazione = $_POST['soc_nazione'];
    $soc_citta = $_POST['soc_citta'];
    $soc_indirizzo = $_POST['soc_indirizzo'];
    $soc_cap = $_POST['soc_cap'];
    $soc_piva = $_POST['soc_piva'];
    $soc_codice_univoco = $_POST['soc_codice_univoco'];
    $soc_pec = "";
    $soc_email = $_POST['soc_email'];


    // Caricamento dei documenti
    $uploadDir = 'uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
// Controlliamo se la prenotazione esiste già e ha documenti salvati
$queryCheckDocs = "SELECT fronte, retro FROM prenotazioni WHERE codice_prenotazione = '$codice_prenotazione'";
$resultCheckDocs = $db->query($queryCheckDocs);
$rowDocs = $resultCheckDocs->fetch_assoc();

// Se i documenti sono già presenti nel DB, li manteniamo se non sono stati ricaricati
$capogruppo_fronte = !empty($_FILES['upload_documento_capogruppo_fronte']['name']) 
    ? uploadFile($_FILES['upload_documento_capogruppo_fronte'], $uploadDir) 
    : $rowDocs['fronte'];

$capogruppo_retro = !empty($_FILES['upload_documento_capogruppo_retro']['name']) 
    ? uploadFile($_FILES['upload_documento_capogruppo_retro'], $uploadDir) 
    : $rowDocs['retro'];

    if (!$capogruppo_fronte || !$capogruppo_retro) {
        die('Errore nel caricamento dei documenti.');
    }
// Escapa ogni valore che proviene dal form
$nome = $db->real_escape_string($nome);
$cognome = $db->real_escape_string($cognome);
$sesso = $db->real_escape_string($sesso);
$data_nascita = $db->real_escape_string($data_nascita);
$paese_nascita = $db->real_escape_string($paese_nascita);
$cittadinanza = $db->real_escape_string($cittadinanza);
$citta_nascita = $db->real_escape_string($citta_nascita);
$stato_residenza = $db->real_escape_string($stato_residenza);
$citta_residenza = $db->real_escape_string($citta_residenza);
$nazione_documento = $db->real_escape_string($nazione_documento);
$tipo_documento = $db->real_escape_string($tipo_documento);
$numero_documento = $db->real_escape_string($numero_documento);
$citta_rilascio = $db->real_escape_string($citta_rilascio);
$tipo_fatturazione = $db->real_escape_string($tipo_fatturazione);
$pf_nome_cognome = $db->real_escape_string($pf_nome_cognome);
$pf_cognome = $db->real_escape_string($pf_cognome);
$pf_nazione = $db->real_escape_string($pf_nazione);
$pf_citta = $db->real_escape_string($pf_citta);
$pf_indirizzo = $db->real_escape_string($pf_indirizzo);
$pf_cap = $db->real_escape_string($pf_cap);
$pf_codice_fiscale = $db->real_escape_string($pf_codice_fiscale);
$pf_email = $db->real_escape_string($pf_email);
$soc_ragione_sociale = $db->real_escape_string($soc_ragione_sociale);
$soc_nazione = $db->real_escape_string($soc_nazione);
$soc_citta = $db->real_escape_string($soc_citta);
$soc_indirizzo = $db->real_escape_string($soc_indirizzo);
$soc_cap = $db->real_escape_string($soc_cap);
$soc_piva = $db->real_escape_string($soc_piva);
$soc_codice_univoco = $db->real_escape_string($soc_codice_univoco);
$soc_pec = $db->real_escape_string($soc_pec);
$soc_email = $db->real_escape_string($soc_email);
$capogruppo_fronte = $db->real_escape_string($capogruppo_fronte);
$capogruppo_retro = $db->real_escape_string($capogruppo_retro);
$famiglia = $db->real_escape_string($famiglia);
$codice_prenotazione = $db->real_escape_string($codice_prenotazione);
	$consenso = '';
if (isset($_POST['marketing']) && $_POST['marketing'] == '1') {
    $consenso = date('d-m-Y');
} else {
    $consenso = 'NO';
}
$consenso = $db->real_escape_string($consenso);
    // Aggiornamento dei dati nella tabella prenotazioni
    $queryPrenotazione = "UPDATE prenotazioni SET
        nome = '$nome',
        cognome = '$cognome',
        sesso = '$sesso',
        data_nascita = '$data_nascita',
        paese_nascita = '$paese_nascita',
        cittadinanza = '$cittadinanza',
        citta_nascita = '$citta_nascita',
        stato_residenza = '$stato_residenza',
		citta_residenza = '$citta_residenza',
        nazione_documento = '$nazione_documento',
        tipo_documento = '$tipo_documento',
        numero_documento = '$numero_documento',
        luogo_rilascio = '$citta_rilascio',
        tipo_fatturazione = '$tipo_fatturazione',
        pf_nome_cognome = '$pf_nome_cognome',
		pf_cognome = '$pf_cognome',
        pf_nazione = '$pf_nazione',
        pf_citta = '$pf_citta',
        pf_indirizzo = '$pf_indirizzo',
        pf_cap = '$pf_cap',
        pf_codice_fiscale = '$pf_codice_fiscale',
        pf_email = '$pf_email',
        soc_ragione_sociale = '$soc_ragione_sociale',
        soc_nazione = '$soc_nazione',
        soc_citta = '$soc_citta',
        soc_indirizzo = '$soc_indirizzo',
        soc_cap = '$soc_cap',
        soc_piva = '$soc_piva',
        soc_codice_univoco = '$soc_codice_univoco',
        soc_pec = '$soc_pec',
        soc_email = '$soc_email',
		consenso = '$consenso',
		fronte = IF('$capogruppo_fronte' != '', '$capogruppo_fronte', fronte),
		retro = IF('$capogruppo_retro' != '', '$capogruppo_retro', retro),
        famiglia = '$famiglia',
        stato = 1
        WHERE codice_prenotazione = '$codice_prenotazione'";
	echo $queryPrenotazione;

    if ($db->query($queryPrenotazione) === TRUE) {
        // Recupera l'ID della prenotazione
        $result = $db->query("SELECT id FROM prenotazioni WHERE codice_prenotazione = '$codice_prenotazione'");
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $prenotazione_id = $row['id'];

            // Rimuove gli ospiti esistenti per questa prenotazione
           // $db->query("DELETE FROM ospiti WHERE prenotazione_id = '$prenotazione_id'");

            // Inserimento degli ospiti
			foreach ($_POST['ospite_nome'] as $i => $ospite_nome) {
				    $ospite_nome = $db->real_escape_string($ospite_nome);
    $ospite_cognome = $db->real_escape_string($_POST['ospite_cognome'][$i]);
    $ospite_sesso = $db->real_escape_string($_POST['ospite_sesso'][$i]);
    $ospite_data_nascita = $db->real_escape_string($_POST['ospite_data_nascita'][$i]);
    $ospite_paese_nascita = $db->real_escape_string($_POST['ospite_paese_nascita'][$i]);
    $ospite_citta_nascita = $db->real_escape_string($_POST['ospite_citta_nascita'][$i]);
    $ospite_stato_residenza = $db->real_escape_string($_POST['ospite_stato_residenza'][$i]);
    $ospite_citta_residenza = $db->real_escape_string($_POST['ospite_citta_residenza'][$i]);
    $ospite_cittadinanza = $db->real_escape_string($_POST['ospite_cittadinanza'][$i]);


				// Verifica se l'ospite esiste già
				$queryCheckOspite = "SELECT id, fronte, retro FROM ospiti WHERE prenotazione_id = '$prenotazione_id' ORDER BY id LIMIT 1 OFFSET $i";
				$resultCheckOspite = $db->query($queryCheckOspite);
				$rowOspite = $resultCheckOspite->fetch_assoc();

				// Se esiste, manteniamo i documenti attuali se non vengono ricaricati
				$ospite_fronte = !empty($_FILES['ospite_documento_fronte']['name'][$i])
					? uploadFile(['name' => $_FILES['ospite_documento_fronte']['name'][$i], 'tmp_name' => $_FILES['ospite_documento_fronte']['tmp_name'][$i]], $uploadDir)
					: $rowOspite['fronte'];

				$ospite_retro = !empty($_FILES['ospite_documento_retro']['name'][$i])
					? uploadFile(['name' => $_FILES['ospite_documento_retro']['name'][$i], 'tmp_name' => $_FILES['ospite_documento_retro']['tmp_name'][$i]], $uploadDir)
					: $rowOspite['retro'];

				// Se l'ospite esiste, facciamo un UPDATE
				if ($rowOspite) {
					$queryOspite = "UPDATE ospiti SET
						nome = '$ospite_nome',
						cognome = '$ospite_cognome',
						sesso = '$ospite_sesso',
						data_nascita = '$ospite_data_nascita',
						paese_nascita = '$ospite_paese_nascita',
						citta_nascita = '$ospite_citta_nascita',
						stato_residenza = '$ospite_stato_residenza',
						citta_residenza = '$ospite_citta_residenza',
						cittadinanza = '$ospite_cittadinanza',
						fronte = IF('$ospite_fronte' != '', '$ospite_fronte', fronte),
						retro = IF('$ospite_retro' != '', '$ospite_retro', retro)
						WHERE id = '{$rowOspite['id']}'";
				} else {
					// Se non esiste, facciamo un INSERT
					$queryOspite = "INSERT INTO ospiti (prenotazione_id, nome, cognome, sesso, data_nascita, paese_nascita, citta_nascita, stato_residenza, citta_residenza, fronte, retro, cittadinanza)
									VALUES ('$prenotazione_id', '$ospite_nome', '$ospite_cognome', '$ospite_sesso', '$ospite_data_nascita', '$ospite_paese_nascita', '$ospite_citta_nascita', '$ospite_stato_residenza', '$ospite_citta_residenza', '$ospite_fronte', '$ospite_retro', '$ospite_cittadinanza')";
				}

				if ($db->query($queryOspite) !== TRUE) {
					die("Errore nel salvataggio degli ospiti: Ospite $i ({$ospite_nome} {$ospite_cognome}).");
				}
			}		
function getPrenotanteByPrenotazioneId($prenotazione_id) {
    global $db;

    $query = "SELECT * FROM prenotazioni WHERE id = '$prenotazione_id' LIMIT 1";  // Recupera i dati del prenotante
    $result = $db->query($query);

    $prenotante = null;
    if ($result->num_rows > 0) {
        $prenotante = $result->fetch_assoc();  // Prenotante dalla tabella prenotazioni
    }
    return $prenotante;
}

// Funzione per ottenere gli ospiti associati alla prenotazione (diversi dal prenotante)
function getGuestsByPrenotazioneId($prenotazione_id) {
    global $db;

    $query = "SELECT * FROM ospiti WHERE prenotazione_id = '$prenotazione_id'";
    $result = $db->query($query);

    $ospiti = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $ospiti[] = $row;
        }
    }
    return $ospiti;
}

// Funzione per ottenere il token da octorate_tokens
function getOctorateToken() {
    global $db;

    $query = "SELECT token FROM octorate_tokens ORDER BY created_at DESC LIMIT 1";  // Preleva l'ultimo token creato
    $result = $db->query($query);

    $token = null;
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $token = $row['token'];
    }
    return $token;
}

// Funzione per inviare la richiesta POST
function sendPostRequest($url, $data, $headers = []) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge([
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($data))
    ], $headers));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['response' => $response, 'httpCode' => $httpCode];
}

$webhookUrl = "https://hook.eu2.make.com/a13fw5x1z1edw1pma4ecqt3zbdq8wd9q";

// Ottieni il prenotante dalla tabella prenotazioni
$prenotante = getPrenotanteByPrenotazioneId($prenotazione_id);

// Ottieni gli ospiti associati alla prenotazione (escluso il prenotante)
$ospiti = getGuestsByPrenotazioneId($prenotazione_id);

// Ottieni il token di Octorate
$token = getOctorateToken();

// Ottieni la data di check-in e check-out dalla prenotazione
$checkin = $prenotante['checkin'];  // Data di check-in dalla tabella prenotazioni
$checkout = $prenotante['checkout'];  // Data di check-out dalla tabella prenotazioni

// Recupera id_proprieta e id_octorate dalla tabella prenotazioni
$id_proprieta = $prenotante['id_proprieta'];
$id_octorate = $prenotante['id_octorate'];


$accommodationId = $id_proprieta; // ID della struttura
$reservationId = $id_octorate; // ID della prenotazione

$guestIds = getGuestIdsFromReservation($accommodationId, $reservationId, $token);

// Visualizza gli ID recuperati
if (!empty($guestIds)) {
    echo "ID degli ospiti trovati: " . implode(", ", $guestIds) . "<br>";
} else {
    echo "Nessun ID ospite trovato.<br>";
}
			
// Prepara i dati del prenotante (primo ospite) da inviare
if ($prenotante) {
		if($prenotante['sesso']=="M"){
		$sex = "MALE";
	}elseif($prenotante['sesso']=="F"){
		$sex = "FEMALE";
	}else{
		$sex = "OTHER";
	}
    $data = [
        "checkin" => $checkin,
        "checkout" => $checkout,
        "familyName" => $prenotante['cognome'],
        "givenName" => $prenotante['nome'],
        "type" => "GUEST",
        "accommodatedType" => "HEAD_OF_FAMILY",
        "birthDate" => $prenotante['data_nascita'],
        "birthCountry" => $prenotante['paese_nascita'],  // Supponiamo che "paese_nascita" contenga il codice paese
        "birthCity" => $prenotante['citta_nascita'],    // Supponiamo che "citta_nascita" contenga la città di nascita
        "residenceCountry" => $prenotante['stato_residenza'],  // Stato di residenza
        "city" => $prenotante['citta_residenza'],
		"cap" => $prenotante['pf_cap'].$prenotante['soc_cap'],// Aggiungi CAP se disponibile
        "language" => "IT",  // Imposta la lingua (ad esempio italiano)
        "nationality" => $prenotante['cittadinanza'],  // Cittadinanza
        "documentCode" => $prenotante['numero_documento'],  // Aggiungi codice documento se disponibile
        "documentType" => $prenotante['tipo_documento'],  // Aggiungi tipo documento se disponibile
        "documentIssueDate" => "",  // Aggiungi la data di rilascio se disponibile
        "documentIssuePlace" => $prenotante['luogo_rilascio'], // Luogo di rilascio documento
        "documentExpire" => "",  // Aggiungi la data di scadenza del documento se disponibile
        "sex" => $sex,  // Sesso
        "token" => $token,  // Token ottenuto dalla tabella `octorate_tokens`
        "id_proprieta" => $id_proprieta,  // ID della proprietà dalla tabella prenotazioni
        "id_octorate" => $id_octorate,  // ID Octorate dalla tabella prenotazioni
		"guest_id" => $guestIds[0]
    ];

    // Invia i dati del prenotante al webhook
    $response = sendPostRequest($webhookUrl, $data);

    // Controlla la risposta
    if ($response['httpCode'] == 200) {
        echo "Dati inviati correttamente per il prenotante {$prenotante['nome']} {$prenotante['cognome']}!<br>";
    } else {
        echo "Errore nell'invio dei dati per il prenotante {$prenotante['nome']} {$prenotante['cognome']}: " . $response['response'] . "<br>";
    }
}
// Ora inviamo i dati degli altri ospiti
foreach ($ospiti as $index => $ospite) {
	if($ospite['sesso']=="M"){
		$sex = "MALE";
	}elseif($ospite['sesso']=="F"){
		$sex = "FEMALE";
	}else{
		$sex = "OTHER";
	}
    $data = [
        "checkin" => $checkin,
        "checkout" => $checkout,
        "familyName" => $ospite['cognome'],
        "givenName" => $ospite['nome'],
        "type" => "GUEST",
        "accommodatedType" => null,
        "birthDate" => $ospite['data_nascita'],
        "birthCountry" => $ospite['paese_nascita'],
        "birthCity" => $ospite['citta_nascita'],
        "residenceCountry" => $ospite['stato_residenza'],
        "city" => $ospite['citta_residenza'],
        "language" => "IT",
        "nationality" => null,
		"documentCode" => null,
		"documentType" => null,
        "sex" => $sex,
        "token" => $token,
        "id_proprieta" => $id_proprieta,  // ID della proprietà dalla tabella prenotazioni
        "id_octorate" => $id_octorate,  // ID Octorate dalla tabella prenotazioni
		"guest_id" => isset($guestIds[$index]) ? $guestIds[$index] : null
    ];
    // Invia i dati dell'ospite al webhook
	$webhookUrl="https://hook.eu2.make.com/cvwd5gjji52rba2q5r55qajt9p84v4q5";
    $response = sendPostRequest($webhookUrl, $data);

    // Controlla la risposta
    if ($response['httpCode'] == 200) {
        echo "Dati inviati correttamente per l'ospite {$ospite['nome']} {$ospite['cognome']}!<br>";
    } else {
        echo "Errore nell'invio dei dati per l'ospite {$ospite['nome']} {$ospite['cognome']}: " . $response['response'] . "<br>";
    }
}
            
// Dati del destinatario
$to = 'angelo.alab@gmail.com';

// Oggetto dell'email
$subject = 'Notifica: Nuova compilazione del form';

// Messaggio
$message = '
<html>
<head>
    <title>Nuova compilazione del form</title>
</head>
<body>
    <p>Ciao,</p>
    <p>Il form è stato compilato da un utente. Prenotazione:'.$_POST['codice_prenotazione'].'</p>
   
';

// Header per email HTML
$headers = 'From: booking@alpableisure.com' . "\r\n" .
           'Reply-To: booking@alpableisure.com' . "\r\n" .
           'X-Mailer: PHP/' . phpversion() . "\r\n" .
           'MIME-Version: 1.0' . "\r\n" .
           'Content-Type: text/html; charset=UTF-8' . "\r\n";

// Invia l'email
if (mail($to, $subject, $message, $headers)) {
    // Email inviata correttamente
    echo 'Notifica inviata con successo!';
} else {
    // Errore nell'invio dell'email
    echo 'Errore nell\'invio della notifica.';
}
            header("Location: thank_you.php");
            exit();
        } else {
            die('Errore: prenotazione non trovata.');
        }
    } else {
        die('Errore nel salvataggio della prenotazione.');
    }
}
?>
