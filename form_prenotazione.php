<?php
	require_once("lib/system_load.php");
/*if (!isset($_SESSION['user_id'])) {
    // Reindirizza alla pagina di manutenzione se non è loggato
    header("Location: https://portal.alpableisure.com/manutenzione.php");
    exit();
}*/
//echo print_r($_SESSION);
//include 'lib/includes/db_connect.php';
$prenotazione = [
    'codice_prenotazione' => '',
    'codice_ota' => '',
    'channel_name' => '',
    'checkin' => '',
    'checkout' => '',
    'data_creazione' => '',
    'data_aggiornamento' => '',
    'ospiti' => 0,
    'bambini' => 0,
    'neonati' => 0,
    'incasso' => '',
    'data_prenotazione' => '',
    'camera' => '',
    'nome' => 'Mario',
    'cognome' => 'Rossi',
    'sesso' => 'M',
    'data_nascita' => '1980-01-01',
    'paese_nascita' => 'Italia',
    'cittadinanza' => 'Italiana',
    'citta_nascita' => 'Roma',
    'stato_residenza' => 'Italia',
    'nazione_documento' => 'Italia',
    'tipo_documento' => 'carta_identita',
    'numero_documento' => 'AB1234567',
    'luogo_rilascio' => 'Roma',
    'tipo_fatturazione' => 'persona_fisica',
    'pf_nome_cognome' => 'Mario Rossi',
    'telefono' => '1234567890',
    'pf_nazione' => 'Italia',
    'pf_citta' => 'Roma',
    'pf_indirizzo' => 'Via Roma 1',
    'pf_cap' => '00100',
    'pf_codice_fiscale' => 'RSSMRA80A01H501U',
    'pf_email' => 'mario.rossi@example.com',
    'soc_ragione_sociale' => '',
    'soc_nazione' => '',
    'soc_citta' => '',
    'soc_indirizzo' => '',
    'soc_cap' => '',
    'soc_piva' => '',
    'soc_codice_univoco' => '',
    'soc_pec' => '',
    'soc_email' => '',
    'created_at' => '',
    'famiglia' => 0 // Aggiungi questa riga
];

if (isset($_GET['id'])) {
    global $db;
    $codice_prenotazione = $_GET['id'];
    $query = 'SELECT * FROM prenotazioni WHERE codice_prenotazione="' . $codice_prenotazione . '"';
    $result = $db->query($query) or die($db->error);
    $row = $result->fetch_array();
    if ($row) {
        $prenotazione = $row;
    }
	$query_ospiti = 'SELECT * FROM ospiti WHERE prenotazione_id ="' . $prenotazione['id'] . '"';
    $result_ospiti = $db->query($query_ospiti) or die($db->error);
	$ospiti=[];
while ($row_ospiti = $result_ospiti->fetch_assoc()) {
    $ospiti[] = $row_ospiti;
}
}

if($prenotazione['stato']!=0 && $_SESSION['user_id']!=1 ){
	header("location:https://portal.alpableisure.com/form_compilato.php");
}

$totalOspiti = $prenotazione['ospiti'] - $prenotazione['bambini']  - 1;
$ospiticiclo=	$prenotazione['ospiti']+$prenotazione['neonati'];

// Formattazione delle date
$prenotazione['checkin'] = date('d/m/Y', strtotime($prenotazione['checkin']));
$prenotazione['checkout'] = date('d/m/Y', strtotime($prenotazione['checkout']));
$prenotazione['data_creazione'] = date('d/m/Y', strtotime($prenotazione['data_creazione']));
$prenotazione['data_aggiornamento'] = date('d/m/Y', strtotime($prenotazione['data_aggiornamento']));
$prenotazione['data_prenotazione'] = date('d/m/Y', strtotime($prenotazione['data_prenotazione']));
$checkinDate = DateTime::createFromFormat('d/m/Y', $prenotazione['checkin']);
$checkoutDate = DateTime::createFromFormat('d/m/Y', $prenotazione['checkout']);

$diff = $checkinDate->diff($checkoutDate);
$notti = $diff->days; 
//$notti = $prenotazione['checkin']->diff($$prenotazione['checkout'])->days;
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alpableisure - Web Checkin</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600" rel="stylesheet">
    <link rel="stylesheet" href="script_form/style.css">
	    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/7.2.3/css/flag-icons.min.css" integrity="sha512-bZBu2H0+FGFz/stDN/L0k8J0G8qVsAL0ht1qg5kTwtAheiXwiRKyCq1frwfbSFSJN3jooR5kauE0YjtPzhZtJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon-16x16.png">

    <style>
        .guest-stepper-status {
            margin: 12px 0 18px;
            font-size: 14px;
            color: #666;
            text-align: center;
        }

        .guest-step-actions {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-top: 16px;
        }

        .action-button-secondary {
            background: #eceff3;
            color: #3d4a57;
            border: 0;
            border-radius: 6px;
            padding: 10px 16px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .guest-step-actions {
                position: sticky;
                bottom: 0;
                background: #fff;
                padding-top: 10px;
                padding-bottom: 6px;
            }
        }
    </style>

</head>
<body>
	   <!-- Google Translate Widget -->
    <div id="google_translate_element"></div>
	
    <img id="logo" src="assets/img/Alpa_Bleisure_CMYK.png" alt="Logo Alpableisure" style="margin-bottom: 50px;margin-top: 50px">

    <!-- Riepilogo della prenotazione -->
    <div class="summary">
        <h3>Riepilogo della Prenotazione</h3>
        <p><strong>Codice Prenotazione:</strong> <?php echo $prenotazione['codice_prenotazione']; ?></p>
        <p><strong>Codice OTA:</strong> <?php echo $prenotazione['codice_ota']; ?></p>
        <p><strong>Check-in:</strong> <?php echo $prenotazione['checkin']; ?></p>
        <p><strong>Check-out:</strong> <?php echo $prenotazione['checkout']; ?></p>
        <p><strong>Data Creazione:</strong> <?php echo $prenotazione['data_creazione']; ?></p>
        <p><strong>Ospiti Totali:</strong> <?php echo $prenotazione['ospiti']+$prenotazione['neonati']; ?></p>
        <p><strong>Bambini:</strong> <?php echo $prenotazione['bambini']; ?></p>
        <p><strong>Neonati:</strong> <?php echo $prenotazione['neonati']; ?></p>
        <p><strong>Data Prenotazione:</strong> <?php echo $prenotazione['data_prenotazione']; ?></p>
        <p><strong>Appartamento:</strong> <?php echo $prenotazione['nome_proprieta']; ?></p>
    </div>

    <!-- Disclaimer -->
    <div class="disclaimer">
        <h2 class="fs-title" style="text-align: center">Completa il Web Check-in per ottenere le istruzioni di accesso all'alloggio. Fornisci i dati personali di tutti gli ospiti e carica una copia fronte e retro dei loro documenti d'identità. Infine, inserisci i tuoi dati di fatturazione. 
<br>
NOTA BENE: Entrambi i passaggi sono obbligatori per potere proseguire. 
</h2>
    </div>

    <form id="msform" novalidate method="post" action="process_form.php" enctype="multipart/form-data">
		    <input type="hidden" name="codice_prenotazione" value="<?php echo $prenotazione['codice_prenotazione']; ?>">
    <!-- Altri campi del form -->
        <!-- progressbar -->
        <ul id="progressbar">
            <li class="active">Prenotazione</li>
            <li>Fatturazione</li>
        </ul>
        <!-- fieldsets -->
        <fieldset>
	<div class="form-group" style="text-align: center <?php if($prenotazione['ospiti']+$prenotazione['neonati']==1){ echo ";display:none";} ?>">
    <label>Tipo di gruppo</label>
    
    <div style="display: inline-block; margin-right: 15px;">
        <!-- Opzione 'Siamo una famiglia' -->
        <input type="radio" id="family_yes" name="famiglia" value="1" 
            <?php if ($prenotazione['famiglia']) echo 'checked'; ?>>
        <label for="family_yes">Siamo una famiglia</label>
    </div>

    <div style="display: inline-block;">
        <!-- Opzione 'Siamo un gruppo' -->
        <input type="radio" id="family_no" name="famiglia" value="0" 
            <?php if (!$prenotazione['famiglia']) echo 'checked'; ?>>
        <label for="family_no">Siamo un gruppo</label>
    </div>
</div>

            <h2 class="fs-title">Ospite 1</h2>
            <h3 class="fs-subtitle">Capogruppo o Capofamiglia</h3><br>
            <div class="form-group">
                <label class="hint">Nome</label>
                <input type="text" name="nome" id="nome" placeholder="Nome" value="<?php echo $prenotazione['nome']; ?>" required/>
            </div>
            <div class="form-group">
                <label class="hint">Cognome</label>
                <input type="text" name="cognome" id="cognome" placeholder="Cognome" value="<?php echo $prenotazione['cognome']; ?>"   required/>
            </div>
            <div class="form-group">
                <label class="hint">Sesso</label>
                <select name="sesso" id="sesso"  required>
                    <option value="">Seleziona Sesso</option>
                    <option value="M" <?php if ($prenotazione['sesso'] == 'M') echo 'selected'; ?>>Maschio</option>
                    <option value="F" <?php if ($prenotazione['sesso'] == 'F') echo 'selected'; ?>>Femmina</option>
                    <option value="A" <?php if ($prenotazione['sesso'] == 'A') echo 'selected'; ?>>Altro</option>
                </select>
            </div>
            <div class="form-group">
                <label class="hint">Data di Nascita</label>
                <input type="date" name="data_nascita" id="data_nascita" value="<?php echo $prenotazione['data_nascita']; ?>" required/>
            </div>
           <div class="form-group">
    <label class="hint">Paese di Nascita</label>
    <select name="paese_nascita" id="paese_nascita" class="select2" required>
        <option value="">Seleziona Paese di Nascita</option>
        <option value="AF" <?php if ($prenotazione['paese_nascita'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['paese_nascita'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['paese_nascita'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['paese_nascita'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['paese_nascita'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['paese_nascita'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['paese_nascita'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['paese_nascita'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['paese_nascita'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['paese_nascita'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['paese_nascita'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['paese_nascita'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['paese_nascita'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['paese_nascita'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['paese_nascita'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['paese_nascita'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['paese_nascita'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['paese_nascita'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['paese_nascita'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['paese_nascita'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['paese_nascita'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['paese_nascita'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['paese_nascita'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['paese_nascita'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['paese_nascita'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['paese_nascita'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['paese_nascita'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['paese_nascita'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['paese_nascita'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['paese_nascita'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['paese_nascita'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['paese_nascita'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['paese_nascita'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['paese_nascita'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['paese_nascita'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['paese_nascita'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['paese_nascita'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['paese_nascita'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['paese_nascita'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['paese_nascita'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['paese_nascita'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['paese_nascita'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['paese_nascita'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['paese_nascita'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['paese_nascita'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['paese_nascita'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['paese_nascita'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['paese_nascita'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['paese_nascita'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['paese_nascita'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['paese_nascita'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['paese_nascita'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['paese_nascita'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['paese_nascita'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['paese_nascita'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['paese_nascita'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['paese_nascita'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['paese_nascita'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['paese_nascita'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['paese_nascita'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['paese_nascita'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['paese_nascita'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['paese_nascita'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['paese_nascita'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['paese_nascita'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['paese_nascita'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['paese_nascita'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['paese_nascita'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['paese_nascita'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['paese_nascita'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['paese_nascita'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['paese_nascita'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['paese_nascita'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['paese_nascita'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['paese_nascita'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['paese_nascita'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['paese_nascita'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['paese_nascita'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['paese_nascita'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['paese_nascita'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['paese_nascita'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['paese_nascita'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['paese_nascita'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['paese_nascita'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['paese_nascita'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['paese_nascita'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['paese_nascita'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['paese_nascita'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['paese_nascita'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['paese_nascita'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['paese_nascita'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['paese_nascita'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['paese_nascita'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['paese_nascita'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['paese_nascita'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['paese_nascita'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['paese_nascita'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['paese_nascita'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['paese_nascita'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['paese_nascita'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['paese_nascita'] == 'KS') echo 'selected'; ?>>KG - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['paese_nascita'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['paese_nascita'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['paese_nascita'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['paese_nascita'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['paese_nascita'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['paese_nascita'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['paese_nascita'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['paese_nascita'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['paese_nascita'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['paese_nascita'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['paese_nascita'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['paese_nascita'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['paese_nascita'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['paese_nascita'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['paese_nascita'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['paese_nascita'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['paese_nascita'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['paese_nascita'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['paese_nascita'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['paese_nascita'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['paese_nascita'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['paese_nascita'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['paese_nascita'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['paese_nascita'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['paese_nascita'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['paese_nascita'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['paese_nascita'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['paese_nascita'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['paese_nascita'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['paese_nascita'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['paese_nascita'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['paese_nascita'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['paese_nascita'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['paese_nascita'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['paese_nascita'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['paese_nascita'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['paese_nascita'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['paese_nascita'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['paese_nascita'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['paese_nascita'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['paese_nascita'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['paese_nascita'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['paese_nascita'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['paese_nascita'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['paese_nascita'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['paese_nascita'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['paese_nascita'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['paese_nascita'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['paese_nascita'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['paese_nascita'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['paese_nascita'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['paese_nascita'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['paese_nascita'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['paese_nascita'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['paese_nascita'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['paese_nascita'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['paese_nascita'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['paese_nascita'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['paese_nascita'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['paese_nascita'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['paese_nascita'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['paese_nascita'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['paese_nascita'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['paese_nascita'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['paese_nascita'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['paese_nascita'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['paese_nascita'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['paese_nascita'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['paese_nascita'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['paese_nascita'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['paese_nascita'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['paese_nascita'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['paese_nascita'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['paese_nascita'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['paese_nascita'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['paese_nascita'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['paese_nascita'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['paese_nascita'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['paese_nascita'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['paese_nascita'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['paese_nascita'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['paese_nascita'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['paese_nascita'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['paese_nascita'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['paese_nascita'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['paese_nascita'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['paese_nascita'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['paese_nascita'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['paese_nascita'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['paese_nascita'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['paese_nascita'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['paese_nascita'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['paese_nascita'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['paese_nascita'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['paese_nascita'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['paese_nascita'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['paese_nascita'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['paese_nascita'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['paese_nascita'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['paese_nascita'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['paese_nascita'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['paese_nascita'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['paese_nascita'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['paese_nascita'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['paese_nascita'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['paese_nascita'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['paese_nascita'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['paese_nascita'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>

    </select>
</div>
			<div class="form-group" id="citta_nascita_group">
                <label class="hint">Città di Nascita</label>
				<select name="citta_nascita" id="citta_nascita" class="select2" style="width: 100%;" required>
					<option value="<?php echo $prenotazione['citta_nascita']; ?>">Seleziona la città</option>
				</select>
              <!--  <input type="text" name="citta_nascita" id="citta_nascita"  placeholder="Città di Nascita" value="<?php //echo $prenotazione['citta_nascita']; ?>"/> -->
            </div>
              <div class="form-group">
                <label class="hint">Cittadinanza</label>
                <select name="cittadinanza" id="cittadinanza" class="select2" required>
                    <option value="">Seleziona Cittadinanza</option>
<option value="AF" <?php if ($prenotazione['cittadinanza'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['cittadinanza'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['cittadinanza'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['cittadinanza'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['cittadinanza'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['cittadinanza'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['cittadinanza'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['cittadinanza'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['cittadinanza'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['cittadinanza'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['cittadinanza'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['cittadinanza'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['cittadinanza'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['cittadinanza'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['cittadinanza'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['cittadinanza'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['cittadinanza'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['cittadinanza'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['cittadinanza'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['cittadinanza'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['cittadinanza'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['cittadinanza'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['cittadinanza'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['cittadinanza'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['cittadinanza'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['cittadinanza'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['cittadinanza'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['cittadinanza'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['cittadinanza'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['cittadinanza'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['cittadinanza'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['cittadinanza'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['cittadinanza'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['cittadinanza'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['cittadinanza'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['cittadinanza'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['cittadinanza'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['cittadinanza'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['cittadinanza'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['cittadinanza'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['cittadinanza'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['cittadinanza'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['cittadinanza'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['cittadinanza'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['cittadinanza'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['cittadinanza'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['cittadinanza'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['cittadinanza'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['cittadinanza'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['cittadinanza'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['cittadinanza'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['cittadinanza'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['cittadinanza'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['cittadinanza'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['cittadinanza'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['cittadinanza'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['cittadinanza'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['cittadinanza'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['cittadinanza'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['cittadinanza'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['cittadinanza'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['cittadinanza'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['cittadinanza'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['cittadinanza'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['cittadinanza'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['cittadinanza'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['cittadinanza'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['cittadinanza'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['cittadinanza'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['cittadinanza'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['cittadinanza'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['cittadinanza'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['cittadinanza'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['cittadinanza'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['cittadinanza'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['cittadinanza'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['cittadinanza'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['cittadinanza'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['cittadinanza'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['cittadinanza'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['cittadinanza'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['cittadinanza'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['cittadinanza'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['cittadinanza'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['cittadinanza'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['cittadinanza'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['cittadinanza'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['cittadinanza'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['cittadinanza'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['cittadinanza'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['cittadinanza'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['cittadinanza'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['cittadinanza'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['cittadinanza'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['cittadinanza'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['cittadinanza'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['cittadinanza'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['cittadinanza'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['cittadinanza'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['cittadinanza'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['cittadinanza'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['cittadinanza'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['cittadinanza'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['cittadinanza'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['cittadinanza'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['cittadinanza'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['cittadinanza'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['cittadinanza'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['cittadinanza'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['cittadinanza'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['cittadinanza'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['cittadinanza'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['cittadinanza'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['cittadinanza'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['cittadinanza'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['cittadinanza'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['cittadinanza'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['cittadinanza'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['cittadinanza'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['cittadinanza'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['cittadinanza'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['cittadinanza'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['cittadinanza'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['cittadinanza'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['cittadinanza'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['cittadinanza'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['cittadinanza'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['cittadinanza'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['cittadinanza'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['cittadinanza'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['cittadinanza'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['cittadinanza'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['cittadinanza'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['cittadinanza'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['cittadinanza'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['cittadinanza'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['cittadinanza'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['cittadinanza'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['cittadinanza'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['cittadinanza'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['cittadinanza'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['cittadinanza'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['cittadinanza'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['cittadinanza'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['cittadinanza'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['cittadinanza'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['cittadinanza'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['cittadinanza'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['cittadinanza'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['cittadinanza'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['cittadinanza'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['cittadinanza'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['cittadinanza'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['cittadinanza'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['cittadinanza'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['cittadinanza'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['cittadinanza'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['cittadinanza'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['cittadinanza'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['cittadinanza'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['cittadinanza'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['cittadinanza'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['cittadinanza'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['cittadinanza'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['cittadinanza'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['cittadinanza'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['cittadinanza'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['cittadinanza'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['cittadinanza'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['cittadinanza'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['cittadinanza'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['cittadinanza'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['cittadinanza'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['cittadinanza'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['cittadinanza'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['cittadinanza'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['cittadinanza'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['cittadinanza'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['cittadinanza'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['cittadinanza'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['cittadinanza'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['cittadinanza'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['cittadinanza'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['cittadinanza'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['cittadinanza'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['cittadinanza'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['cittadinanza'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['cittadinanza'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['cittadinanza'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['cittadinanza'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['cittadinanza'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['cittadinanza'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['cittadinanza'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['cittadinanza'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['cittadinanza'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['cittadinanza'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['cittadinanza'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['cittadinanza'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['cittadinanza'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['cittadinanza'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['cittadinanza'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['cittadinanza'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['cittadinanza'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['cittadinanza'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['cittadinanza'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['cittadinanza'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['cittadinanza'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['cittadinanza'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['cittadinanza'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
                </select>
            </div>
              
 <div class="form-group">
                <label class="hint">Stato di Residenza</label>
                <select name="stato_residenza" id="stato_residenza" required class="select2">
                    <option value="">Seleziona Stato di Residenza</option>
       <option value="AF" <?php if ($prenotazione['stato_residenza'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['stato_residenza'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['stato_residenza'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['stato_residenza'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['stato_residenza'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['stato_residenza'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['stato_residenza'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['stato_residenza'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['stato_residenza'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['stato_residenza'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['stato_residenza'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['stato_residenza'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['stato_residenza'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['stato_residenza'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['stato_residenza'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['stato_residenza'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['stato_residenza'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['stato_residenza'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['stato_residenza'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['stato_residenza'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['stato_residenza'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['stato_residenza'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['stato_residenza'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['stato_residenza'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['stato_residenza'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['stato_residenza'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['stato_residenza'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['stato_residenza'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['stato_residenza'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['stato_residenza'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['stato_residenza'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['stato_residenza'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['stato_residenza'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['stato_residenza'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['stato_residenza'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['stato_residenza'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['stato_residenza'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['stato_residenza'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['stato_residenza'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['stato_residenza'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['stato_residenza'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['stato_residenza'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['stato_residenza'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['stato_residenza'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['stato_residenza'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['stato_residenza'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['stato_residenza'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['stato_residenza'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['stato_residenza'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['stato_residenza'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['stato_residenza'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['stato_residenza'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['stato_residenza'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['stato_residenza'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['stato_residenza'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['stato_residenza'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['stato_residenza'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['stato_residenza'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['stato_residenza'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['stato_residenza'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['stato_residenza'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['stato_residenza'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['stato_residenza'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['stato_residenza'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['stato_residenza'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['stato_residenza'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['stato_residenza'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['stato_residenza'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['stato_residenza'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['stato_residenza'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['stato_residenza'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['stato_residenza'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['stato_residenza'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['stato_residenza'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['stato_residenza'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['stato_residenza'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['stato_residenza'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['stato_residenza'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['stato_residenza'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['stato_residenza'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['stato_residenza'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['stato_residenza'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['stato_residenza'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['stato_residenza'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['stato_residenza'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['stato_residenza'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['stato_residenza'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['stato_residenza'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['stato_residenza'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['stato_residenza'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['stato_residenza'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['stato_residenza'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['stato_residenza'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['stato_residenza'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['stato_residenza'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['stato_residenza'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['stato_residenza'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['stato_residenza'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['stato_residenza'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['stato_residenza'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['stato_residenza'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['stato_residenza'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['stato_residenza'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['stato_residenza'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['stato_residenza'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['stato_residenza'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['stato_residenza'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['stato_residenza'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['stato_residenza'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['stato_residenza'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['stato_residenza'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['stato_residenza'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['stato_residenza'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['stato_residenza'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['stato_residenza'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['stato_residenza'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['stato_residenza'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['stato_residenza'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['stato_residenza'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['stato_residenza'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['stato_residenza'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['stato_residenza'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['stato_residenza'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['stato_residenza'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['stato_residenza'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['stato_residenza'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['stato_residenza'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['stato_residenza'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['stato_residenza'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['stato_residenza'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['stato_residenza'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['stato_residenza'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['stato_residenza'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['stato_residenza'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['stato_residenza'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['stato_residenza'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['stato_residenza'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['stato_residenza'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['stato_residenza'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['stato_residenza'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['stato_residenza'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['stato_residenza'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['stato_residenza'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['stato_residenza'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['stato_residenza'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['stato_residenza'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['stato_residenza'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['stato_residenza'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['stato_residenza'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['stato_residenza'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['stato_residenza'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['stato_residenza'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['stato_residenza'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['stato_residenza'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['stato_residenza'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['stato_residenza'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['stato_residenza'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['stato_residenza'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['stato_residenza'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['stato_residenza'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['stato_residenza'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['stato_residenza'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['stato_residenza'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['stato_residenza'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['stato_residenza'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['stato_residenza'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['stato_residenza'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['stato_residenza'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['stato_residenza'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['stato_residenza'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['stato_residenza'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['stato_residenza'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['stato_residenza'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['stato_residenza'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['stato_residenza'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['stato_residenza'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['stato_residenza'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['stato_residenza'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['stato_residenza'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['stato_residenza'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['stato_residenza'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['stato_residenza'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['stato_residenza'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['stato_residenza'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['stato_residenza'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['stato_residenza'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['stato_residenza'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['stato_residenza'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['stato_residenza'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['stato_residenza'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['stato_residenza'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['stato_residenza'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['stato_residenza'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['stato_residenza'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['stato_residenza'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['stato_residenza'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['stato_residenza'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['stato_residenza'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['stato_residenza'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['stato_residenza'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['stato_residenza'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['stato_residenza'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['stato_residenza'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['stato_residenza'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['stato_residenza'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['stato_residenza'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['stato_residenza'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['stato_residenza'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['stato_residenza'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
                </select>
            </div>
			<div class="form-group" id="citta_residenza_group">
                <label class="hint">Città di Residenza</label>
				<select name="citta_residenza" id="citta_residenza" class="select2" style="width: 100%;">
					<option value="<?php echo $prenotazione['citta_residenza']; ?>">Seleziona la città</option>
				</select>
                <!--<input type="text" name="citta_residenza" id="citta_residenza" placeholder="Città di Residenza" value="?>" />-->
            </div>
            
           <div class="form-group">
    <label class="hint">Tipo di Documento</label>
    <select name="tipo_documento" id="tipo_documento" required>
        <option value="">Seleziona Tipo di Documento</option>
        <option value="IDENT" <?php if ($prenotazione['tipo_documento'] == 'IDENT') echo 'selected'; ?>>Carta d'identità</option>
        <option value="passport" <?php if ($prenotazione['tipo_documento'] == 'passport') echo 'selected'; ?>>Passaporto</option>
    </select>
</div>

<div class="form-group">
    <label class="hint">Numero di Documento</label>
    <input type="text" name="numero_documento" id="numero_documento" placeholder="Numero di Documento" value="<?php echo $prenotazione['numero_documento']; ?>" required/>
</div>

<div class="form-group">
    <label class="hint">Nazione di Rilascio</label>
    <select name="nazione_documento" id="nazione_documento" class="select2" required>
        <option value="">Seleziona Nazione di Rilascio</option>
  <option value="AF" <?php if ($prenotazione['nazione_documento'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['nazione_documento'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['nazione_documento'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['nazione_documento'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['nazione_documento'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['nazione_documento'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['nazione_documento'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['nazione_documento'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['nazione_documento'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['nazione_documento'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['nazione_documento'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['nazione_documento'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['nazione_documento'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['nazione_documento'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['nazione_documento'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['nazione_documento'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['nazione_documento'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['nazione_documento'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['nazione_documento'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['nazione_documento'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['nazione_documento'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['nazione_documento'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['nazione_documento'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['nazione_documento'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['nazione_documento'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['nazione_documento'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['nazione_documento'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['nazione_documento'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['nazione_documento'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['nazione_documento'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['nazione_documento'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['nazione_documento'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['nazione_documento'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['nazione_documento'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['nazione_documento'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['nazione_documento'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['nazione_documento'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['nazione_documento'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['nazione_documento'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['nazione_documento'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['nazione_documento'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['nazione_documento'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['nazione_documento'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['nazione_documento'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['nazione_documento'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['nazione_documento'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['nazione_documento'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['nazione_documento'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['nazione_documento'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['nazione_documento'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['nazione_documento'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['nazione_documento'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['nazione_documento'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['nazione_documento'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['nazione_documento'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['nazione_documento'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['nazione_documento'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['nazione_documento'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['nazione_documento'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['nazione_documento'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['nazione_documento'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['nazione_documento'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['nazione_documento'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['nazione_documento'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['nazione_documento'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['nazione_documento'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['nazione_documento'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['nazione_documento'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['nazione_documento'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['nazione_documento'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['nazione_documento'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['nazione_documento'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['nazione_documento'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['nazione_documento'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['nazione_documento'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['nazione_documento'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['nazione_documento'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['nazione_documento'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['nazione_documento'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['nazione_documento'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['nazione_documento'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['nazione_documento'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['nazione_documento'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['nazione_documento'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['nazione_documento'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['nazione_documento'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['nazione_documento'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['nazione_documento'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['nazione_documento'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['nazione_documento'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['nazione_documento'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['nazione_documento'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['nazione_documento'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['nazione_documento'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['nazione_documento'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['nazione_documento'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['nazione_documento'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['nazione_documento'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['nazione_documento'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['nazione_documento'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['nazione_documento'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['nazione_documento'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['nazione_documento'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['nazione_documento'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['nazione_documento'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['nazione_documento'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['nazione_documento'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['nazione_documento'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['nazione_documento'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['nazione_documento'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['nazione_documento'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['nazione_documento'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['nazione_documento'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['nazione_documento'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['nazione_documento'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['nazione_documento'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['nazione_documento'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['nazione_documento'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['nazione_documento'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['nazione_documento'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['nazione_documento'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['nazione_documento'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['nazione_documento'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['nazione_documento'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['nazione_documento'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['nazione_documento'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['nazione_documento'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['nazione_documento'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['nazione_documento'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['nazione_documento'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['nazione_documento'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['nazione_documento'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['nazione_documento'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['nazione_documento'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['nazione_documento'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['nazione_documento'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['nazione_documento'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['nazione_documento'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['nazione_documento'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['nazione_documento'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['nazione_documento'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['nazione_documento'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['nazione_documento'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['nazione_documento'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['nazione_documento'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['nazione_documento'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['nazione_documento'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['nazione_documento'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['nazione_documento'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['nazione_documento'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['nazione_documento'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['nazione_documento'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['nazione_documento'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['nazione_documento'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['nazione_documento'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['nazione_documento'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['nazione_documento'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['nazione_documento'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['nazione_documento'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['nazione_documento'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['nazione_documento'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['nazione_documento'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['nazione_documento'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['nazione_documento'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['nazione_documento'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['nazione_documento'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['nazione_documento'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['nazione_documento'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['nazione_documento'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['nazione_documento'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['nazione_documento'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['nazione_documento'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['nazione_documento'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['nazione_documento'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['nazione_documento'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['nazione_documento'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['nazione_documento'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['nazione_documento'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['nazione_documento'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['nazione_documento'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['nazione_documento'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['nazione_documento'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['nazione_documento'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['nazione_documento'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['nazione_documento'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['nazione_documento'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['nazione_documento'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['nazione_documento'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['nazione_documento'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['nazione_documento'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['nazione_documento'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['nazione_documento'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['nazione_documento'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['nazione_documento'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['nazione_documento'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['nazione_documento'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['nazione_documento'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['nazione_documento'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['nazione_documento'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['nazione_documento'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['nazione_documento'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['nazione_documento'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['nazione_documento'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['nazione_documento'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['nazione_documento'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['nazione_documento'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['nazione_documento'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['nazione_documento'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['nazione_documento'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
    </select>
</div>

<div class="form-group" id="citta_rilascio_group" style="display:none;">
    <label class="hint">Città di Rilascio</label>
	<select name="citta_rilascio" id="citta_rilascio" class="select2" style="width: 100%;" required>
					<option value="<?php echo $prenotazione['luogo_rilascio']; ?>">Seleziona la città</option>
				</select>
    <!--<input type="text" name="citta_rilascio" id="citta_rilascio" placeholder="Città di Rilascio" value="<?php echo $prenotazione['luogo_rilascio']; ?>"/>-->
</div>
            <div class="form-group">
                <label class="hint">Documento Capogruppo (Fronte)</label>
                <input <?php if($prenotazione['stato']!=1){echo "required";} ?> type="file" name="upload_documento_capogruppo_fronte" id="upload_documento_capogruppo_fronte"   />
            </div>
            <div class="form-group">
                <label class="hint">Documento Capogruppo (Retro)</label>
                <input  <?php if($prenotazione['stato']!=1){echo "required";} ?>  type="file" name="upload_documento_capogruppo_retro" id="upload_documento_capogruppo_retro"   />
            </div>
            
            <div id="ospiti" <?php if($prenotazione['ospiti']+$prenotazione['neonati']==1){ echo 'style="display:none"';} ?>>
                <h3>Ospiti</h3>
                <p id="guest-stepper-status" class="guest-stepper-status" style="display:none;"></p>
                
                <?php for ($i = 0; $i < $ospiticiclo-1; $i++): ?>
                    <div class="guest guest-step" data-guest-step="<?php echo $i; ?>">
                        <h3>Ospite <?php echo $i + 2; ?></h3>
						<?php
						if($prenotazione['stato']!=0){
							 $ospite = $ospiti[$i];
						}else{
							$ospite['sesso']="ciao";
							$ospite['paese_nascita']="";
							$ospite['cittadinanza']="";
							$ospite['stato_residenza']="";
						}
						  
						
						?>
						
                       <!-- Nome Ospite -->
        <div class="form-group">
            <label class="hint">Nome Ospite</label>
            <input type="text" name="ospite_nome[<?php echo $i; ?>]" placeholder="Nome Ospite" 
                value="<?php echo !empty($ospite['nome']) ? $ospite['nome'] : 'Nome'; ?>" required />
        </div>
        
        <!-- Cognome Ospite -->
        <div class="form-group">
            <label class="hint">Cognome Ospite</label>
            <input type="text" name="ospite_cognome[<?php echo $i; ?>]" placeholder="Cognome Ospite" 
                value="<?php echo !empty($ospite['cognome']) ? $ospite['cognome'] : 'Cognome'; ?>" required />
        </div>
        
        <!-- Sesso Ospite -->
        <div class="form-group">
            <label class="hint">Sesso</label>
            <select name="ospite_sesso[<?php echo $i; ?>]" required >
                <option value="">Seleziona Sesso</option>
                <option value="M" <?php echo $ospite['sesso'] == 'M' ? 'selected' : ''; ?>>Maschio</option>
                <option value="F" <?php echo $ospite['sesso'] == 'F' ? 'selected' : ''; ?>>Femmina</option>
                <option value="A" <?php echo $ospite['sesso'] == 'A' ? 'selected' : ''; ?>>Altro</option>
            </select>
        </div>
        
        <!-- Data di Nascita Ospite -->
        <div class="form-group">
            <label class="hint">Data di Nascita Ospite</label>
            <input type="date" name="ospite_data_nascita[<?php echo $i; ?>]" placeholder="gg/mm/aaaa" 
                value="<?php echo !empty($ospite['data_nascita']) ? $ospite['data_nascita'] : '1990-01-01'; ?>" required />
        </div>
                         <div class="form-group">
            <label class="hint">Paese di Nascita</label>
            <select name="ospite_paese_nascita[<?php echo $i; ?>]" id="ospite_paese_nascita_<?php echo $i; ?>" class="select2" required>
                <option value="">Seleziona Paese di Nascita</option>
       <option value="AF" <?php if ($ospite['paese_nascita'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($ospite['paese_nascita'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($ospite['paese_nascita'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($ospite['paese_nascita'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($ospite['paese_nascita'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($ospite['paese_nascita'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($ospite['paese_nascita'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($ospite['paese_nascita'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($ospite['paese_nascita'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($ospite['paese_nascita'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($ospite['paese_nascita'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($ospite['paese_nascita'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($ospite['paese_nascita'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($ospite['paese_nascita'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($ospite['paese_nascita'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($ospite['paese_nascita'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($ospite['paese_nascita'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($ospite['paese_nascita'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($ospite['paese_nascita'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($ospite['paese_nascita'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($ospite['paese_nascita'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($ospite['paese_nascita'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($ospite['paese_nascita'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($ospite['paese_nascita'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($ospite['paese_nascita'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($ospite['paese_nascita'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($ospite['paese_nascita'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($ospite['paese_nascita'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($ospite['paese_nascita'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($ospite['paese_nascita'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($ospite['paese_nascita'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($ospite['paese_nascita'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($ospite['paese_nascita'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($ospite['paese_nascita'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($ospite['paese_nascita'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($ospite['paese_nascita'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($ospite['paese_nascita'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($ospite['paese_nascita'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($ospite['paese_nascita'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($ospite['paese_nascita'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($ospite['paese_nascita'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($ospite['paese_nascita'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($ospite['paese_nascita'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($ospite['paese_nascita'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($ospite['paese_nascita'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($ospite['paese_nascita'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($ospite['paese_nascita'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($ospite['paese_nascita'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($ospite['paese_nascita'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($ospite['paese_nascita'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($ospite['paese_nascita'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($ospite['paese_nascita'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($ospite['paese_nascita'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($ospite['paese_nascita'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($ospite['paese_nascita'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($ospite['paese_nascita'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($ospite['paese_nascita'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($ospite['paese_nascita'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($ospite['paese_nascita'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($ospite['paese_nascita'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($ospite['paese_nascita'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($ospite['paese_nascita'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($ospite['paese_nascita'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($ospite['paese_nascita'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($ospite['paese_nascita'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($ospite['paese_nascita'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($ospite['paese_nascita'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($ospite['paese_nascita'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($ospite['paese_nascita'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($ospite['paese_nascita'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($ospite['paese_nascita'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($ospite['paese_nascita'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($ospite['paese_nascita'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($ospite['paese_nascita'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($ospite['paese_nascita'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($ospite['paese_nascita'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($ospite['paese_nascita'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($ospite['paese_nascita'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($ospite['paese_nascita'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($ospite['paese_nascita'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($ospite['paese_nascita'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($ospite['paese_nascita'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($ospite['paese_nascita'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($ospite['paese_nascita'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($ospite['paese_nascita'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($ospite['paese_nascita'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($ospite['paese_nascita'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($ospite['paese_nascita'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($ospite['paese_nascita'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($ospite['paese_nascita'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($ospite['paese_nascita'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($ospite['paese_nascita'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($ospite['paese_nascita'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($ospite['paese_nascita'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($ospite['paese_nascita'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($ospite['paese_nascita'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($ospite['paese_nascita'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($ospite['paese_nascita'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($ospite['paese_nascita'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($ospite['paese_nascita'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($ospite['paese_nascita'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($ospite['paese_nascita'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($ospite['paese_nascita'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($ospite['paese_nascita'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($ospite['paese_nascita'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($ospite['paese_nascita'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($ospite['paese_nascita'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($ospite['paese_nascita'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($ospite['paese_nascita'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($ospite['paese_nascita'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($ospite['paese_nascita'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($ospite['paese_nascita'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($ospite['paese_nascita'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($ospite['paese_nascita'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($ospite['paese_nascita'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($ospite['paese_nascita'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($ospite['paese_nascita'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($ospite['paese_nascita'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($ospite['paese_nascita'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($ospite['paese_nascita'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($ospite['paese_nascita'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($ospite['paese_nascita'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($ospite['paese_nascita'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($ospite['paese_nascita'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($ospite['paese_nascita'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($ospite['paese_nascita'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($ospite['paese_nascita'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($ospite['paese_nascita'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($ospite['paese_nascita'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($ospite['paese_nascita'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($ospite['paese_nascita'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($ospite['paese_nascita'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($ospite['paese_nascita'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($ospite['paese_nascita'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($ospite['paese_nascita'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($ospite['paese_nascita'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($ospite['paese_nascita'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($ospite['paese_nascita'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($ospite['paese_nascita'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($ospite['paese_nascita'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($ospite['paese_nascita'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($ospite['paese_nascita'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($ospite['paese_nascita'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($ospite['paese_nascita'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($ospite['paese_nascita'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($ospite['paese_nascita'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($ospite['paese_nascita'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($ospite['paese_nascita'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($ospite['paese_nascita'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($ospite['paese_nascita'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($ospite['paese_nascita'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($ospite['paese_nascita'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($ospite['paese_nascita'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($ospite['paese_nascita'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($ospite['paese_nascita'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($ospite['paese_nascita'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($ospite['paese_nascita'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($ospite['paese_nascita'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($ospite['paese_nascita'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($ospite['paese_nascita'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($ospite['paese_nascita'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($ospite['paese_nascita'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($ospite['paese_nascita'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($ospite['paese_nascita'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($ospite['paese_nascita'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($ospite['paese_nascita'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($ospite['paese_nascita'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($ospite['paese_nascita'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($ospite['paese_nascita'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($ospite['paese_nascita'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($ospite['paese_nascita'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($ospite['paese_nascita'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($ospite['paese_nascita'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($ospite['paese_nascita'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($ospite['paese_nascita'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($ospite['paese_nascita'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($ospite['paese_nascita'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($ospite['paese_nascita'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($ospite['paese_nascita'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($ospite['paese_nascita'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($ospite['paese_nascita'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($ospite['paese_nascita'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($ospite['paese_nascita'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($ospite['paese_nascita'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($ospite['paese_nascita'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($ospite['paese_nascita'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($ospite['paese_nascita'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($ospite['paese_nascita'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($ospite['paese_nascita'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($ospite['paese_nascita'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($ospite['paese_nascita'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($ospite['paese_nascita'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($ospite['paese_nascita'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($ospite['paese_nascita'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($ospite['paese_nascita'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($ospite['paese_nascita'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($ospite['paese_nascita'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($ospite['paese_nascita'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($ospite['paese_nascita'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($ospite['paese_nascita'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($ospite['paese_nascita'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($ospite['paese_nascita'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($ospite['paese_nascita'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($ospite['paese_nascita'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($ospite['paese_nascita'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($ospite['paese_nascita'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($ospite['paese_nascita'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($ospite['paese_nascita'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($ospite['paese_nascita'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option></select>
        </div>
        
						    <!-- Città di Nascita -->
    <div class="form-group" id="ospite_citta_nascita_group_<?php echo $i; ?>" style="display:none;">
        <label class="hint">Città di Nascita</label>
        <select name="ospite_citta_nascita[<?php echo $i; ?>]" 
                id="ospite_citta_nascita_<?php echo $i; ?>" 
                class="select2" 
                data-preselected="<?php echo !empty($ospite['citta_nascita']) ? htmlspecialchars($ospite['citta_nascita']) : ''; ?>" 
                required>
            <!-- Opzione Predefinita -->
            <option value="<?php echo !empty($ospite['citta_nascita']) ? htmlspecialchars($ospite['citta_nascita']) : ''; ?>" 
                    selected>
                <?php echo !empty($ospite['citta_nascita']) ? htmlspecialchars($ospite['citta_nascita']) : 'Seleziona una città'; ?>
            </option>
        </select>
    </div>

        <div class="form-group">
            <label class="hint">Cittadinanza</label>
            <select name="ospite_cittadinanza[<?php echo $i; ?>]" id="ospite_cittadinanza_<?php echo $i; ?>" class="select2" required>
                <option value="">Seleziona Cittadinanza</option>
       <option value="AF" <?php if ($ospite['cittadinanza'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($ospite['cittadinanza'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($ospite['cittadinanza'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($ospite['cittadinanza'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($ospite['cittadinanza'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($ospite['cittadinanza'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($ospite['cittadinanza'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($ospite['cittadinanza'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($ospite['cittadinanza'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($ospite['cittadinanza'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($ospite['cittadinanza'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($ospite['cittadinanza'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($ospite['cittadinanza'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($ospite['cittadinanza'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($ospite['cittadinanza'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($ospite['cittadinanza'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($ospite['cittadinanza'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($ospite['cittadinanza'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($ospite['cittadinanza'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($ospite['cittadinanza'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($ospite['cittadinanza'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($ospite['cittadinanza'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($ospite['cittadinanza'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($ospite['cittadinanza'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($ospite['cittadinanza'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($ospite['cittadinanza'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($ospite['cittadinanza'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($ospite['cittadinanza'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($ospite['cittadinanza'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($ospite['cittadinanza'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($ospite['cittadinanza'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($ospite['cittadinanza'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($ospite['cittadinanza'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($ospite['cittadinanza'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($ospite['cittadinanza'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($ospite['cittadinanza'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($ospite['cittadinanza'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($ospite['cittadinanza'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($ospite['cittadinanza'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($ospite['cittadinanza'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($ospite['cittadinanza'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($ospite['cittadinanza'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($ospite['cittadinanza'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($ospite['cittadinanza'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($ospite['cittadinanza'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($ospite['cittadinanza'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($ospite['cittadinanza'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($ospite['cittadinanza'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($ospite['cittadinanza'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($ospite['cittadinanza'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($ospite['cittadinanza'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($ospite['cittadinanza'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($ospite['cittadinanza'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($ospite['cittadinanza'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($ospite['cittadinanza'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($ospite['cittadinanza'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($ospite['cittadinanza'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($ospite['cittadinanza'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($ospite['cittadinanza'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($ospite['cittadinanza'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($ospite['cittadinanza'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($ospite['cittadinanza'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($ospite['cittadinanza'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($ospite['cittadinanza'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($ospite['cittadinanza'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($ospite['cittadinanza'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($ospite['cittadinanza'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($ospite['cittadinanza'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($ospite['cittadinanza'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($ospite['cittadinanza'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($ospite['cittadinanza'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($ospite['cittadinanza'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($ospite['cittadinanza'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($ospite['cittadinanza'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($ospite['cittadinanza'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($ospite['cittadinanza'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($ospite['cittadinanza'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($ospite['cittadinanza'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($ospite['cittadinanza'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($ospite['cittadinanza'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($ospite['cittadinanza'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($ospite['cittadinanza'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($ospite['cittadinanza'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($ospite['cittadinanza'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($ospite['cittadinanza'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($ospite['cittadinanza'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($ospite['cittadinanza'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($ospite['cittadinanza'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($ospite['cittadinanza'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($ospite['cittadinanza'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($ospite['cittadinanza'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($ospite['cittadinanza'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($ospite['cittadinanza'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($ospite['cittadinanza'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($ospite['cittadinanza'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($ospite['cittadinanza'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($ospite['cittadinanza'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($ospite['cittadinanza'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($ospite['cittadinanza'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($ospite['cittadinanza'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($ospite['cittadinanza'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($ospite['cittadinanza'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($ospite['cittadinanza'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($ospite['cittadinanza'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($ospite['cittadinanza'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($ospite['cittadinanza'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($ospite['cittadinanza'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($ospite['cittadinanza'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($ospite['cittadinanza'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($ospite['cittadinanza'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($ospite['cittadinanza'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($ospite['cittadinanza'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($ospite['cittadinanza'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($ospite['cittadinanza'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($ospite['cittadinanza'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($ospite['cittadinanza'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($ospite['cittadinanza'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($ospite['cittadinanza'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($ospite['cittadinanza'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($ospite['cittadinanza'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($ospite['cittadinanza'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($ospite['cittadinanza'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($ospite['cittadinanza'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($ospite['cittadinanza'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($ospite['cittadinanza'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($ospite['cittadinanza'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($ospite['cittadinanza'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($ospite['cittadinanza'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($ospite['cittadinanza'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($ospite['cittadinanza'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($ospite['cittadinanza'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($ospite['cittadinanza'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($ospite['cittadinanza'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($ospite['cittadinanza'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($ospite['cittadinanza'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($ospite['cittadinanza'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($ospite['cittadinanza'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($ospite['cittadinanza'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($ospite['cittadinanza'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($ospite['cittadinanza'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($ospite['cittadinanza'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($ospite['cittadinanza'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($ospite['cittadinanza'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($ospite['cittadinanza'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($ospite['cittadinanza'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($ospite['cittadinanza'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($ospite['cittadinanza'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($ospite['cittadinanza'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($ospite['cittadinanza'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($ospite['cittadinanza'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($ospite['cittadinanza'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($ospite['cittadinanza'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($ospite['cittadinanza'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($ospite['cittadinanza'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($ospite['cittadinanza'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($ospite['cittadinanza'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($ospite['cittadinanza'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($ospite['cittadinanza'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($ospite['cittadinanza'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($ospite['cittadinanza'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($ospite['cittadinanza'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($ospite['cittadinanza'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($ospite['cittadinanza'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($ospite['cittadinanza'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($ospite['cittadinanza'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($ospite['cittadinanza'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($ospite['cittadinanza'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($ospite['cittadinanza'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($ospite['cittadinanza'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($ospite['cittadinanza'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($ospite['cittadinanza'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($ospite['cittadinanza'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($ospite['cittadinanza'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($ospite['cittadinanza'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($ospite['cittadinanza'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($ospite['cittadinanza'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($ospite['cittadinanza'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($ospite['cittadinanza'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($ospite['cittadinanza'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($ospite['cittadinanza'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($ospite['cittadinanza'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($ospite['cittadinanza'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($ospite['cittadinanza'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($ospite['cittadinanza'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($ospite['cittadinanza'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($ospite['cittadinanza'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($ospite['cittadinanza'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($ospite['cittadinanza'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($ospite['cittadinanza'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($ospite['cittadinanza'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($ospite['cittadinanza'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($ospite['cittadinanza'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($ospite['cittadinanza'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($ospite['cittadinanza'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($ospite['cittadinanza'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($ospite['cittadinanza'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($ospite['cittadinanza'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($ospite['cittadinanza'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($ospite['cittadinanza'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($ospite['cittadinanza'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($ospite['cittadinanza'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($ospite['cittadinanza'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($ospite['cittadinanza'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($ospite['cittadinanza'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($ospite['cittadinanza'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($ospite['cittadinanza'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($ospite['cittadinanza'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($ospite['cittadinanza'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($ospite['cittadinanza'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
            </select>
        </div>
        <div class="form-group">
            <label class="hint">Stato di Residenza</label>
            <select name="ospite_stato_residenza[<?php echo $i; ?>]" id="ospite_stato_residenza_<?php echo $i; ?>" class="select2" required>
                <option value="">Seleziona Stato di Residenza</option>
       <option value="AF" <?php if ($ospite['stato_residenza'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($ospite['stato_residenza'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($ospite['stato_residenza'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($ospite['stato_residenza'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($ospite['stato_residenza'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($ospite['stato_residenza'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($ospite['stato_residenza'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($ospite['stato_residenza'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($ospite['stato_residenza'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($ospite['stato_residenza'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($ospite['stato_residenza'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($ospite['stato_residenza'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($ospite['stato_residenza'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($ospite['stato_residenza'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($ospite['stato_residenza'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($ospite['stato_residenza'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($ospite['stato_residenza'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($ospite['stato_residenza'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($ospite['stato_residenza'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($ospite['stato_residenza'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($ospite['stato_residenza'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($ospite['stato_residenza'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($ospite['stato_residenza'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($ospite['stato_residenza'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($ospite['stato_residenza'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($ospite['stato_residenza'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($ospite['stato_residenza'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($ospite['stato_residenza'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($ospite['stato_residenza'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($ospite['stato_residenza'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($ospite['stato_residenza'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($ospite['stato_residenza'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($ospite['stato_residenza'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($ospite['stato_residenza'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($ospite['stato_residenza'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($ospite['stato_residenza'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($ospite['stato_residenza'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($ospite['stato_residenza'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($ospite['stato_residenza'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($ospite['stato_residenza'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($ospite['stato_residenza'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($ospite['stato_residenza'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($ospite['stato_residenza'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($ospite['stato_residenza'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($ospite['stato_residenza'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($ospite['stato_residenza'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($ospite['stato_residenza'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($ospite['stato_residenza'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($ospite['stato_residenza'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($ospite['stato_residenza'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($ospite['stato_residenza'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($ospite['stato_residenza'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($ospite['stato_residenza'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($ospite['stato_residenza'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($ospite['stato_residenza'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($ospite['stato_residenza'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($ospite['stato_residenza'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($ospite['stato_residenza'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($ospite['stato_residenza'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($ospite['stato_residenza'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($ospite['stato_residenza'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($ospite['stato_residenza'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($ospite['stato_residenza'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($ospite['stato_residenza'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($ospite['stato_residenza'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($ospite['stato_residenza'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($ospite['stato_residenza'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($ospite['stato_residenza'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($ospite['stato_residenza'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($ospite['stato_residenza'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($ospite['stato_residenza'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($ospite['stato_residenza'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($ospite['stato_residenza'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($ospite['stato_residenza'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($ospite['stato_residenza'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($ospite['stato_residenza'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($ospite['stato_residenza'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($ospite['stato_residenza'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($ospite['stato_residenza'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($ospite['stato_residenza'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($ospite['stato_residenza'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($ospite['stato_residenza'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($ospite['stato_residenza'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($ospite['stato_residenza'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($ospite['stato_residenza'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($ospite['stato_residenza'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($ospite['stato_residenza'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($ospite['stato_residenza'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($ospite['stato_residenza'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($ospite['stato_residenza'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($ospite['stato_residenza'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($ospite['stato_residenza'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($ospite['stato_residenza'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($ospite['stato_residenza'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($ospite['stato_residenza'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($ospite['stato_residenza'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($ospite['stato_residenza'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($ospite['stato_residenza'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($ospite['stato_residenza'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($ospite['stato_residenza'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($ospite['stato_residenza'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($ospite['stato_residenza'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($ospite['stato_residenza'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($ospite['stato_residenza'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($ospite['stato_residenza'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($ospite['stato_residenza'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($ospite['stato_residenza'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($ospite['stato_residenza'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($ospite['stato_residenza'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($ospite['stato_residenza'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($ospite['stato_residenza'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($ospite['stato_residenza'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($ospite['stato_residenza'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($ospite['stato_residenza'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($ospite['stato_residenza'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($ospite['stato_residenza'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($ospite['stato_residenza'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($ospite['stato_residenza'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($ospite['stato_residenza'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($ospite['stato_residenza'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($ospite['stato_residenza'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($ospite['stato_residenza'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($ospite['stato_residenza'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($ospite['stato_residenza'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($ospite['stato_residenza'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($ospite['stato_residenza'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($ospite['stato_residenza'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($ospite['stato_residenza'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($ospite['stato_residenza'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($ospite['stato_residenza'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($ospite['stato_residenza'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($ospite['stato_residenza'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($ospite['stato_residenza'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($ospite['stato_residenza'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($ospite['stato_residenza'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($ospite['stato_residenza'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($ospite['stato_residenza'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($ospite['stato_residenza'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($ospite['stato_residenza'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($ospite['stato_residenza'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($ospite['stato_residenza'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($ospite['stato_residenza'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($ospite['stato_residenza'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($ospite['stato_residenza'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($ospite['stato_residenza'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($ospite['stato_residenza'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($ospite['stato_residenza'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($ospite['stato_residenza'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($ospite['stato_residenza'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($ospite['stato_residenza'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($ospite['stato_residenza'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($ospite['stato_residenza'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($ospite['stato_residenza'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($ospite['stato_residenza'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($ospite['stato_residenza'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($ospite['stato_residenza'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($ospite['stato_residenza'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($ospite['stato_residenza'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($ospite['stato_residenza'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($ospite['stato_residenza'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($ospite['stato_residenza'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($ospite['stato_residenza'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($ospite['stato_residenza'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($ospite['stato_residenza'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($ospite['stato_residenza'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($ospite['stato_residenza'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($ospite['stato_residenza'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($ospite['stato_residenza'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($ospite['stato_residenza'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($ospite['stato_residenza'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($ospite['stato_residenza'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($ospite['stato_residenza'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($ospite['stato_residenza'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($ospite['stato_residenza'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($ospite['stato_residenza'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($ospite['stato_residenza'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($ospite['stato_residenza'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($ospite['stato_residenza'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($ospite['stato_residenza'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($ospite['stato_residenza'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($ospite['stato_residenza'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($ospite['stato_residenza'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($ospite['stato_residenza'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($ospite['stato_residenza'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($ospite['stato_residenza'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($ospite['stato_residenza'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($ospite['stato_residenza'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($ospite['stato_residenza'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($ospite['stato_residenza'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($ospite['stato_residenza'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($ospite['stato_residenza'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($ospite['stato_residenza'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($ospite['stato_residenza'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($ospite['stato_residenza'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($ospite['stato_residenza'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($ospite['stato_residenza'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($ospite['stato_residenza'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($ospite['stato_residenza'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($ospite['stato_residenza'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($ospite['stato_residenza'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($ospite['stato_residenza'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($ospite['stato_residenza'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($ospite['stato_residenza'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($ospite['stato_residenza'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($ospite['stato_residenza'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($ospite['stato_residenza'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($ospite['stato_residenza'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($ospite['stato_residenza'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($ospite['stato_residenza'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
            </select>
        </div>
											    <!-- Città di Residenza -->
    <div class="form-group" id="ospite_citta_residenza_group_<?php echo $i; ?>" style="display:none;">
        <label class="hint">Città di Residenza</label>
        <select name="ospite_citta_residenza[<?php echo $i; ?>]" 
                id="ospite_citta_residenza_<?php echo $i; ?>" 
                class="select2" 
                data-preselected="<?php echo !empty($ospite['citta_residenza']) ? htmlspecialchars($ospite['citta_residenza']) : ''; ?>" 
                required>
            <!-- Opzione Predefinita -->
            <option value="<?php echo !empty($ospite['citta_residenza']) ? htmlspecialchars($ospite['citta_residenza']) : ''; ?>" 
                    selected>
                <?php echo !empty($ospite['citta_residenza']) ? htmlspecialchars($ospite['citta_residenza']) : 'Seleziona una città'; ?>
            </option>
        </select>
    </div>
       
                        <div class="form-group">
                            <label class="hint">Documento Ospite (Fronte)</label>
                            <input type="file" name="ospite_documento_fronte[<?php echo $i; ?>]"  <?php if($prenotazione['stato']!=1){echo "required";} ?> />
                        </div>
                        <div class="form-group">
                            <label class="hint">Documento Ospite (Retro)</label>
                            <input type="file" name="ospite_documento_retro[<?php echo $i; ?>]"  <?php if($prenotazione['stato']!=1){echo "required";} ?> />
                        </div>

                        <div class="guest-step-actions">
                            <button type="button" class="action-button-secondary guest-prev">Ospite precedente</button>
                            <button type="button" class="action-button guest-next">Ospite successivo</button>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <input type="button" name="next" class="next action-button" value="Avanti" />
        </fieldset>
        <fieldset>
            <h2 class="fs-title">Dettagli di Fatturazione</h2><br>
            <select name="fatturazione_tipo" id="billing_type">
                <option value="persona_fisica" <?php if ($prenotazione['tipo_fatturazione'] == 'persona_fisica') echo 'selected'; ?>>Persona Fisica</option>
                <option value="societa" <?php if ($prenotazione['tipo_fatturazione'] == 'societa') echo 'selected'; ?>>Società</option>
            </select>
            <div id="persona_fisica" class="billing-details">
                <div class="form-group">
                    <label class="hint">Nome</label>
                    <input type="text" name="pf_nome_cognome" id="pf_nome_cognome" placeholder="Nome" value="<?php echo $prenotazione['pf_nome_cognome']; ?>"  />
                </div>
				<div class="form-group">
                    <label class="hint">Cognome</label>
                    <input type="text" name="pf_cognome" id="pf_nome_cognome" placeholder="Cognome" value="<?php echo $prenotazione['pf_cognome']; ?>"  />
                </div>
				
                <div class="form-group">
    <label class="hint">Nazione</label>
    <select name="pf_nazione" id="pf_nazione" class="select2">
                  <option value="AF" <?php if ($prenotazione['pf_nazione'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['pf_nazione'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['pf_nazione'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['pf_nazione'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['pf_nazione'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['pf_nazione'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['pf_nazione'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['pf_nazione'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['pf_nazione'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['pf_nazione'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['pf_nazione'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['pf_nazione'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['pf_nazione'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['pf_nazione'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['pf_nazione'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['pf_nazione'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['pf_nazione'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['pf_nazione'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['pf_nazione'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['pf_nazione'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['pf_nazione'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['pf_nazione'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['pf_nazione'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['pf_nazione'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['pf_nazione'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['pf_nazione'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['pf_nazione'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['pf_nazione'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['pf_nazione'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['pf_nazione'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['pf_nazione'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['pf_nazione'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['pf_nazione'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['pf_nazione'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['pf_nazione'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['pf_nazione'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['pf_nazione'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['pf_nazione'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['pf_nazione'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['pf_nazione'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['pf_nazione'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['pf_nazione'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['pf_nazione'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['pf_nazione'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['pf_nazione'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['pf_nazione'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['pf_nazione'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['pf_nazione'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['pf_nazione'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['pf_nazione'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['pf_nazione'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['pf_nazione'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['pf_nazione'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['pf_nazione'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['pf_nazione'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['pf_nazione'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['pf_nazione'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['pf_nazione'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['pf_nazione'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['pf_nazione'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['pf_nazione'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['pf_nazione'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['pf_nazione'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['pf_nazione'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['pf_nazione'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['pf_nazione'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['pf_nazione'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['pf_nazione'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['pf_nazione'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['pf_nazione'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['pf_nazione'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['pf_nazione'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['pf_nazione'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['pf_nazione'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['pf_nazione'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['pf_nazione'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['pf_nazione'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['pf_nazione'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['pf_nazione'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['pf_nazione'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['pf_nazione'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['pf_nazione'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['pf_nazione'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['pf_nazione'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['pf_nazione'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['pf_nazione'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['pf_nazione'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['pf_nazione'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['pf_nazione'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['pf_nazione'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['pf_nazione'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['pf_nazione'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['pf_nazione'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['pf_nazione'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['pf_nazione'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['pf_nazione'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['pf_nazione'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['pf_nazione'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['pf_nazione'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['pf_nazione'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['pf_nazione'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['pf_nazione'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['pf_nazione'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['pf_nazione'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['pf_nazione'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['pf_nazione'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['pf_nazione'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['pf_nazione'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['pf_nazione'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['pf_nazione'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['pf_nazione'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['pf_nazione'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['pf_nazione'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['pf_nazione'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['pf_nazione'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['pf_nazione'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['pf_nazione'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['pf_nazione'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['pf_nazione'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['pf_nazione'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['pf_nazione'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['pf_nazione'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['pf_nazione'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['pf_nazione'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['pf_nazione'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['pf_nazione'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['pf_nazione'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['pf_nazione'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['pf_nazione'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['pf_nazione'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['pf_nazione'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['pf_nazione'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['pf_nazione'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['pf_nazione'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['pf_nazione'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['pf_nazione'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['pf_nazione'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['pf_nazione'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['pf_nazione'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['pf_nazione'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['pf_nazione'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['pf_nazione'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['pf_nazione'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['pf_nazione'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['pf_nazione'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['pf_nazione'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['pf_nazione'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['pf_nazione'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['pf_nazione'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['pf_nazione'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['pf_nazione'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['pf_nazione'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['pf_nazione'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['pf_nazione'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['pf_nazione'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['pf_nazione'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['pf_nazione'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['pf_nazione'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['pf_nazione'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['pf_nazione'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['pf_nazione'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['pf_nazione'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['pf_nazione'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['pf_nazione'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['pf_nazione'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['pf_nazione'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['pf_nazione'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['pf_nazione'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['pf_nazione'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['pf_nazione'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['pf_nazione'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['pf_nazione'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['pf_nazione'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['pf_nazione'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['pf_nazione'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['pf_nazione'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['pf_nazione'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['pf_nazione'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['pf_nazione'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['pf_nazione'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['pf_nazione'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['pf_nazione'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['pf_nazione'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['pf_nazione'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['pf_nazione'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['pf_nazione'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['pf_nazione'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['pf_nazione'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['pf_nazione'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['pf_nazione'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['pf_nazione'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['pf_nazione'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['pf_nazione'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['pf_nazione'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['pf_nazione'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['pf_nazione'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['pf_nazione'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['pf_nazione'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['pf_nazione'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['pf_nazione'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['pf_nazione'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['pf_nazione'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['pf_nazione'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['pf_nazione'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['pf_nazione'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['pf_nazione'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['pf_nazione'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['pf_nazione'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['pf_nazione'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
    </select>
</div>
                <div class="form-group">
                    <label class="hint">Città</label>
                    <input type="text" name="pf_citta" id="pf_citta" placeholder="Città" value="<?php echo $prenotazione['pf_citta']; ?>"   />
                </div>
                <div class="form-group">
                    <label class="hint">Indirizzo</label>
                    <input type="text" name="pf_indirizzo" id="pf_indirizzo" placeholder="Indirizzo" value="<?php echo $prenotazione['pf_indirizzo']; ?>"   />
                </div>
                <div class="form-group">
                    <label class="hint">CAP</label>
                    <input type="text" name="pf_cap" id="pf_cap" placeholder="CAP" value="<?php echo $prenotazione['pf_cap']; ?>"   />
                </div>
                <div class="form-group" id="codice_fiscale_group" style="display: none;">
    <label class="hint">Codice Fiscale</label>
    <input type="text" name="pf_codice_fiscale" id="pf_codice_fiscale" placeholder="Codice Fiscale" value="<?php echo $prenotazione['pf_codice_fiscale']; ?>" />
</div>
                <div class="form-group">
                    <label class="hint">Email</label>
                    <input type="email" name="pf_email" id="pf_email" placeholder="Email" value="<?php echo $prenotazione['pf_email']; ?>"   />
                </div>
            </div>
            <div id="societa" class="billing-details">
                <div class="form-group">
                    <label class="hint">Ragione Sociale</label>
                    <input type="text" name="soc_ragione_sociale" id="soc_ragione_sociale" placeholder="Ragione Sociale" value="<?php echo $prenotazione['soc_ragione_sociale']; ?>"/>
                </div>
                <div class="form-group">
    <label class="hint">Nazione</label>
    <select name="soc_nazione" id="soc_nazione" class="select2">
        <option value="">Seleziona Nazione</option>
 <option value="AF" <?php if ($prenotazione['soc_nazione'] == 'AF') echo 'selected'; ?>>AF - Afghanistan</option>
        <option value="AL" <?php if ($prenotazione['soc_nazione'] == 'AL') echo 'selected'; ?>>AL - Albania</option>
        <option value="DZ" <?php if ($prenotazione['soc_nazione'] == 'DZ') echo 'selected'; ?>>DZ - Algeria</option>
        <option value="AS" <?php if ($prenotazione['soc_nazione'] == 'AS') echo 'selected'; ?>>AS - American Samoa</option>
        <option value="AD" <?php if ($prenotazione['soc_nazione'] == 'AD') echo 'selected'; ?>>AD - Andorra</option>
        <option value="AO" <?php if ($prenotazione['soc_nazione'] == 'AO') echo 'selected'; ?>>AO - Angola</option>
        <option value="AI" <?php if ($prenotazione['soc_nazione'] == 'AI') echo 'selected'; ?>>AI - Anguilla</option>
        <option value="AQ" <?php if ($prenotazione['soc_nazione'] == 'AQ') echo 'selected'; ?>>AQ - Antarctica</option>
        <option value="AG" <?php if ($prenotazione['soc_nazione'] == 'AG') echo 'selected'; ?>>AG - Antigua and Barbuda</option>
        <option value="AR" <?php if ($prenotazione['soc_nazione'] == 'AR') echo 'selected'; ?>>AR - Argentina</option>
        <option value="AM" <?php if ($prenotazione['soc_nazione'] == 'AM') echo 'selected'; ?>>AM - Armenia</option>
        <option value="AW" <?php if ($prenotazione['soc_nazione'] == 'AW') echo 'selected'; ?>>AW - Aruba</option>
        <option value="AU" <?php if ($prenotazione['soc_nazione'] == 'AU') echo 'selected'; ?>>AU - Australia</option>
        <option value="AT" <?php if ($prenotazione['soc_nazione'] == 'AT') echo 'selected'; ?>>AT - Austria</option>
        <option value="AZ" <?php if ($prenotazione['soc_nazione'] == 'AZ') echo 'selected'; ?>>AZ - Azerbaijan</option>
        <option value="BS" <?php if ($prenotazione['soc_nazione'] == 'BS') echo 'selected'; ?>>BS - Bahamas</option>
        <option value="BH" <?php if ($prenotazione['soc_nazione'] == 'BH') echo 'selected'; ?>>BH - Bahrain</option>
        <option value="BD" <?php if ($prenotazione['soc_nazione'] == 'BD') echo 'selected'; ?>>BD - Bangladesh</option>
        <option value="BB" <?php if ($prenotazione['soc_nazione'] == 'BB') echo 'selected'; ?>>BB - Barbados</option>
        <option value="BY" <?php if ($prenotazione['soc_nazione'] == 'BY') echo 'selected'; ?>>BY - Belarus</option>
        <option value="BE" <?php if ($prenotazione['soc_nazione'] == 'BE') echo 'selected'; ?>>BE - Belgium</option>
        <option value="BZ" <?php if ($prenotazione['soc_nazione'] == 'BZ') echo 'selected'; ?>>BZ - Belize</option>
        <option value="BJ" <?php if ($prenotazione['soc_nazione'] == 'BJ') echo 'selected'; ?>>BJ - Benin</option>
        <option value="BM" <?php if ($prenotazione['soc_nazione'] == 'BM') echo 'selected'; ?>>BM - Bermuda</option>
        <option value="BT" <?php if ($prenotazione['soc_nazione'] == 'BT') echo 'selected'; ?>>BT - Bhutan</option>
        <option value="BO" <?php if ($prenotazione['soc_nazione'] == 'BO') echo 'selected'; ?>>BO - Bolivia</option>
        <option value="BA" <?php if ($prenotazione['soc_nazione'] == 'BA') echo 'selected'; ?>>BA - Bosnia and Herzegovina</option>
        <option value="BW" <?php if ($prenotazione['soc_nazione'] == 'BW') echo 'selected'; ?>>BW - Botswana</option>
        <option value="BR" <?php if ($prenotazione['soc_nazione'] == 'BR') echo 'selected'; ?>>BR - Brazil</option>
        <option value="BN" <?php if ($prenotazione['soc_nazione'] == 'BN') echo 'selected'; ?>>BN - Brunei Darussalam</option>
        <option value="BG" <?php if ($prenotazione['soc_nazione'] == 'BG') echo 'selected'; ?>>BG - Bulgaria</option>
        <option value="BF" <?php if ($prenotazione['soc_nazione'] == 'BF') echo 'selected'; ?>>BF - Burkina Faso</option>
        <option value="BI" <?php if ($prenotazione['soc_nazione'] == 'BI') echo 'selected'; ?>>BI - Burundi</option>
        <option value="KH" <?php if ($prenotazione['soc_nazione'] == 'KH') echo 'selected'; ?>>KH - Cambodia</option>
        <option value="CM" <?php if ($prenotazione['soc_nazione'] == 'CM') echo 'selected'; ?>>CM - Cameroon</option>
        <option value="CA" <?php if ($prenotazione['soc_nazione'] == 'CA') echo 'selected'; ?>>CA - Canada</option>
        <option value="CV" <?php if ($prenotazione['soc_nazione'] == 'CV') echo 'selected'; ?>>CV - Cape Verde</option>
        <option value="KY" <?php if ($prenotazione['soc_nazione'] == 'KY') echo 'selected'; ?>>KY - Cayman Islands</option>
        <option value="CF" <?php if ($prenotazione['soc_nazione'] == 'CF') echo 'selected'; ?>>CF - Central African Republic</option>
        <option value="TD" <?php if ($prenotazione['soc_nazione'] == 'TD') echo 'selected'; ?>>TD - Chad</option>
        <option value="CL" <?php if ($prenotazione['soc_nazione'] == 'CL') echo 'selected'; ?>>CL - Chile</option>
        <option value="CN" <?php if ($prenotazione['soc_nazione'] == 'CN') echo 'selected'; ?>>CN - China</option>
        <option value="CO" <?php if ($prenotazione['soc_nazione'] == 'CO') echo 'selected'; ?>>CO - Colombia</option>
        <option value="KM" <?php if ($prenotazione['soc_nazione'] == 'KM') echo 'selected'; ?>>KM - Comoros</option>
        <option value="CG" <?php if ($prenotazione['soc_nazione'] == 'CG') echo 'selected'; ?>>CG - Congo</option>
        <option value="CD" <?php if ($prenotazione['soc_nazione'] == 'CD') echo 'selected'; ?>>CD - Congo, the Democratic Republic of the</option>
        <option value="CR" <?php if ($prenotazione['soc_nazione'] == 'CR') echo 'selected'; ?>>CR - Costa Rica</option>
        <option value="CI" <?php if ($prenotazione['soc_nazione'] == 'CI') echo 'selected'; ?>>CI - Côte d'Ivoire</option>
        <option value="HR" <?php if ($prenotazione['soc_nazione'] == 'HR') echo 'selected'; ?>>HR - Croatia</option>
        <option value="CU" <?php if ($prenotazione['soc_nazione'] == 'CU') echo 'selected'; ?>>CU - Cuba</option>
        <option value="CY" <?php if ($prenotazione['soc_nazione'] == 'CY') echo 'selected'; ?>>CY - Cyprus</option>
        <option value="CZ" <?php if ($prenotazione['soc_nazione'] == 'CZ') echo 'selected'; ?>>CZ - Czech Republic</option>
        <option value="DK" <?php if ($prenotazione['soc_nazione'] == 'DK') echo 'selected'; ?>>DK - Denmark</option>
        <option value="DJ" <?php if ($prenotazione['soc_nazione'] == 'DJ') echo 'selected'; ?>>DJ - Djibouti</option>
        <option value="DM" <?php if ($prenotazione['soc_nazione'] == 'DM') echo 'selected'; ?>>DM - Dominica</option>
        <option value="DO" <?php if ($prenotazione['soc_nazione'] == 'DO') echo 'selected'; ?>>DO - Dominican Republic</option>
        <option value="EC" <?php if ($prenotazione['soc_nazione'] == 'EC') echo 'selected'; ?>>EC - Ecuador</option>
        <option value="EG" <?php if ($prenotazione['soc_nazione'] == 'EG') echo 'selected'; ?>>EG - Egypt</option>
        <option value="SV" <?php if ($prenotazione['soc_nazione'] == 'SV') echo 'selected'; ?>>SV - El Salvador</option>
        <option value="GQ" <?php if ($prenotazione['soc_nazione'] == 'GQ') echo 'selected'; ?>>GQ - Equatorial Guinea</option>
        <option value="ER" <?php if ($prenotazione['soc_nazione'] == 'ER') echo 'selected'; ?>>ER - Eritrea</option>
        <option value="EE" <?php if ($prenotazione['soc_nazione'] == 'EE') echo 'selected'; ?>>EE - Estonia</option>
        <option value="ET" <?php if ($prenotazione['soc_nazione'] == 'ET') echo 'selected'; ?>>ET - Ethiopia</option>
        <option value="FJ" <?php if ($prenotazione['soc_nazione'] == 'FJ') echo 'selected'; ?>>FJ - Fiji</option>
        <option value="FI" <?php if ($prenotazione['soc_nazione'] == 'FI') echo 'selected'; ?>>FI - Finland</option>
        <option value="FR" <?php if ($prenotazione['soc_nazione'] == 'FR') echo 'selected'; ?>>FR - France</option>
        <option value="GA" <?php if ($prenotazione['soc_nazione'] == 'GA') echo 'selected'; ?>>GA - Gabon</option>
        <option value="GM" <?php if ($prenotazione['soc_nazione'] == 'GM') echo 'selected'; ?>>GM - Gambia</option>
        <option value="GE" <?php if ($prenotazione['soc_nazione'] == 'GE') echo 'selected'; ?>>GE - Georgia</option>
        <option value="DE" <?php if ($prenotazione['soc_nazione'] == 'DE') echo 'selected'; ?>>DE - Germany</option>
        <option value="GH" <?php if ($prenotazione['soc_nazione'] == 'GH') echo 'selected'; ?>>GH - Ghana</option>
        <option value="GR" <?php if ($prenotazione['soc_nazione'] == 'GR') echo 'selected'; ?>>GR - Greece</option>
        <option value="GL" <?php if ($prenotazione['soc_nazione'] == 'GL') echo 'selected'; ?>>GL - Greenland</option>
        <option value="GD" <?php if ($prenotazione['soc_nazione'] == 'GD') echo 'selected'; ?>>GD - Grenada</option>
        <option value="GU" <?php if ($prenotazione['soc_nazione'] == 'GU') echo 'selected'; ?>>GU - Guam</option>
        <option value="GT" <?php if ($prenotazione['soc_nazione'] == 'GT') echo 'selected'; ?>>GT - Guatemala</option>
        <option value="GN" <?php if ($prenotazione['soc_nazione'] == 'GN') echo 'selected'; ?>>GN - Guinea</option>
        <option value="GW" <?php if ($prenotazione['soc_nazione'] == 'GW') echo 'selected'; ?>>GW - Guinea-Bissau</option>
        <option value="GY" <?php if ($prenotazione['soc_nazione'] == 'GY') echo 'selected'; ?>>GY - Guyana</option>
        <option value="HT" <?php if ($prenotazione['soc_nazione'] == 'HT') echo 'selected'; ?>>HT - Haiti</option>
        <option value="HN" <?php if ($prenotazione['soc_nazione'] == 'HN') echo 'selected'; ?>>HN - Honduras</option>
        <option value="HU" <?php if ($prenotazione['soc_nazione'] == 'HU') echo 'selected'; ?>>HU - Hungary</option>
        <option value="IS" <?php if ($prenotazione['soc_nazione'] == 'IS') echo 'selected'; ?>>IS - Iceland</option>
        <option value="IN" <?php if ($prenotazione['soc_nazione'] == 'IN') echo 'selected'; ?>>IN - India</option>
        <option value="ID" <?php if ($prenotazione['soc_nazione'] == 'ID') echo 'selected'; ?>>ID - Indonesia</option>
        <option value="IR" <?php if ($prenotazione['soc_nazione'] == 'IR') echo 'selected'; ?>>IR - Iran, Islamic Republic of</option>
        <option value="IQ" <?php if ($prenotazione['soc_nazione'] == 'IQ') echo 'selected'; ?>>IQ - Iraq</option>
        <option value="IE" <?php if ($prenotazione['soc_nazione'] == 'IE') echo 'selected'; ?>>IE - Ireland</option>
        <option value="IL" <?php if ($prenotazione['soc_nazione'] == 'IL') echo 'selected'; ?>>IL - Israel</option>
        <option value="IT" <?php if ($prenotazione['soc_nazione'] == 'IT') echo 'selected'; ?>>IT - Italia</option>
        <option value="JM" <?php if ($prenotazione['soc_nazione'] == 'JM') echo 'selected'; ?>>JM - Jamaica</option>
        <option value="JP" <?php if ($prenotazione['soc_nazione'] == 'JP') echo 'selected'; ?>>JP - Japan</option>
        <option value="JO" <?php if ($prenotazione['soc_nazione'] == 'JO') echo 'selected'; ?>>JO - Jordan</option>
        <option value="KZ" <?php if ($prenotazione['soc_nazione'] == 'KZ') echo 'selected'; ?>>KZ - Kazakhstan</option>
        <option value="KE" <?php if ($prenotazione['soc_nazione'] == 'KE') echo 'selected'; ?>>KE - Kenya</option>
        <option value="KI" <?php if ($prenotazione['soc_nazione'] == 'KI') echo 'selected'; ?>>KI - Kiribati</option>
        <option value="KP" <?php if ($prenotazione['soc_nazione'] == 'KP') echo 'selected'; ?>>KP - Korea, Democratic People's Republic of</option>
        <option value="KR" <?php if ($prenotazione['soc_nazione'] == 'KR') echo 'selected'; ?>>KR - Korea, Republic of</option>
        <option value="KW" <?php if ($prenotazione['soc_nazione'] == 'KW') echo 'selected'; ?>>KW - Kuwait</option>
        <option value="KG" <?php if ($prenotazione['soc_nazione'] == 'KG') echo 'selected'; ?>>KG - Kyrgyzstan</option>
		<option value="KG" <?php if ($prenotazione['soc_nazione'] == 'KS') echo 'selected'; ?>>KS - Kosovo</option>
        <option value="LA" <?php if ($prenotazione['soc_nazione'] == 'LA') echo 'selected'; ?>>LA - Lao People's Democratic Republic</option>
        <option value="LV" <?php if ($prenotazione['soc_nazione'] == 'LV') echo 'selected'; ?>>LV - Latvia</option>
        <option value="LB" <?php if ($prenotazione['soc_nazione'] == 'LB') echo 'selected'; ?>>LB - Lebanon</option>
        <option value="LS" <?php if ($prenotazione['soc_nazione'] == 'LS') echo 'selected'; ?>>LS - Lesotho</option>
        <option value="LR" <?php if ($prenotazione['soc_nazione'] == 'LR') echo 'selected'; ?>>LR - Liberia</option>
        <option value="LY" <?php if ($prenotazione['soc_nazione'] == 'LY') echo 'selected'; ?>>LY - Libya</option>
        <option value="LI" <?php if ($prenotazione['soc_nazione'] == 'LI') echo 'selected'; ?>>LI - Liechtenstein</option>
        <option value="LT" <?php if ($prenotazione['soc_nazione'] == 'LT') echo 'selected'; ?>>LT - Lithuania</option>
        <option value="LU" <?php if ($prenotazione['soc_nazione'] == 'LU') echo 'selected'; ?>>LU - Luxembourg</option>
        <option value="MO" <?php if ($prenotazione['soc_nazione'] == 'MO') echo 'selected'; ?>>MO - Macao</option>
        <option value="MK" <?php if ($prenotazione['soc_nazione'] == 'MK') echo 'selected'; ?>>MK - Macedonia, the former Yugoslav Republic of</option>
        <option value="MG" <?php if ($prenotazione['soc_nazione'] == 'MG') echo 'selected'; ?>>MG - Madagascar</option>
        <option value="MW" <?php if ($prenotazione['soc_nazione'] == 'MW') echo 'selected'; ?>>MW - Malawi</option>
        <option value="MY" <?php if ($prenotazione['soc_nazione'] == 'MY') echo 'selected'; ?>>MY - Malaysia</option>
        <option value="MV" <?php if ($prenotazione['soc_nazione'] == 'MV') echo 'selected'; ?>>MV - Maldives</option>
        <option value="ML" <?php if ($prenotazione['soc_nazione'] == 'ML') echo 'selected'; ?>>ML - Mali</option>
        <option value="MT" <?php if ($prenotazione['soc_nazione'] == 'MT') echo 'selected'; ?>>MT - Malta</option>
        <option value="MH" <?php if ($prenotazione['soc_nazione'] == 'MH') echo 'selected'; ?>>MH - Marshall Islands</option>
        <option value="MR" <?php if ($prenotazione['soc_nazione'] == 'MR') echo 'selected'; ?>>MR - Mauritania</option>
        <option value="MU" <?php if ($prenotazione['soc_nazione'] == 'MU') echo 'selected'; ?>>MU - Mauritius</option>
        <option value="MX" <?php if ($prenotazione['soc_nazione'] == 'MX') echo 'selected'; ?>>MX - Mexico</option>
        <option value="FM" <?php if ($prenotazione['soc_nazione'] == 'FM') echo 'selected'; ?>>FM - Micronesia, Federated States of</option>
        <option value="MD" <?php if ($prenotazione['soc_nazione'] == 'MD') echo 'selected'; ?>>MD - Moldova, Republic of</option>
        <option value="MC" <?php if ($prenotazione['soc_nazione'] == 'MC') echo 'selected'; ?>>MC - Monaco</option>
        <option value="MN" <?php if ($prenotazione['soc_nazione'] == 'MN') echo 'selected'; ?>>MN - Mongolia</option>
        <option value="ME" <?php if ($prenotazione['soc_nazione'] == 'ME') echo 'selected'; ?>>ME - Montenegro</option>
        <option value="MA" <?php if ($prenotazione['soc_nazione'] == 'MA') echo 'selected'; ?>>MA - Morocco</option>
        <option value="MZ" <?php if ($prenotazione['soc_nazione'] == 'MZ') echo 'selected'; ?>>MZ - Mozambique</option>
        <option value="MM" <?php if ($prenotazione['soc_nazione'] == 'MM') echo 'selected'; ?>>MM - Myanmar</option>
        <option value="NA" <?php if ($prenotazione['soc_nazione'] == 'NA') echo 'selected'; ?>>NA - Namibia</option>
        <option value="NR" <?php if ($prenotazione['soc_nazione'] == 'NR') echo 'selected'; ?>>NR - Nauru</option>
        <option value="NP" <?php if ($prenotazione['soc_nazione'] == 'NP') echo 'selected'; ?>>NP - Nepal</option>
        <option value="NL" <?php if ($prenotazione['soc_nazione'] == 'NL') echo 'selected'; ?>>NL - Netherlands</option>
        <option value="NZ" <?php if ($prenotazione['soc_nazione'] == 'NZ') echo 'selected'; ?>>NZ - New Zealand</option>
        <option value="NI" <?php if ($prenotazione['soc_nazione'] == 'NI') echo 'selected'; ?>>NI - Nicaragua</option>
        <option value="NE" <?php if ($prenotazione['soc_nazione'] == 'NE') echo 'selected'; ?>>NE - Niger</option>
        <option value="NG" <?php if ($prenotazione['soc_nazione'] == 'NG') echo 'selected'; ?>>NG - Nigeria</option>
        <option value="NU" <?php if ($prenotazione['soc_nazione'] == 'NU') echo 'selected'; ?>>NU - Niue</option>
        <option value="NF" <?php if ($prenotazione['soc_nazione'] == 'NF') echo 'selected'; ?>>NF - Norfolk Island</option>
        <option value="MP" <?php if ($prenotazione['soc_nazione'] == 'MP') echo 'selected'; ?>>MP - Northern Mariana Islands</option>
        <option value="NO" <?php if ($prenotazione['soc_nazione'] == 'NO') echo 'selected'; ?>>NO - Norway</option>
        <option value="OM" <?php if ($prenotazione['soc_nazione'] == 'OM') echo 'selected'; ?>>OM - Oman</option>
        <option value="PK" <?php if ($prenotazione['soc_nazione'] == 'PK') echo 'selected'; ?>>PK - Pakistan</option>
        <option value="PW" <?php if ($prenotazione['soc_nazione'] == 'PW') echo 'selected'; ?>>PW - Palau</option>
        <option value="PA" <?php if ($prenotazione['soc_nazione'] == 'PA') echo 'selected'; ?>>PA - Panama</option>
        <option value="PG" <?php if ($prenotazione['soc_nazione'] == 'PG') echo 'selected'; ?>>PG - Papua New Guinea</option>
        <option value="PY" <?php if ($prenotazione['soc_nazione'] == 'PY') echo 'selected'; ?>>PY - Paraguay</option>
        <option value="PE" <?php if ($prenotazione['soc_nazione'] == 'PE') echo 'selected'; ?>>PE - Peru</option>
        <option value="PH" <?php if ($prenotazione['soc_nazione'] == 'PH') echo 'selected'; ?>>PH - Philippines</option>
        <option value="PL" <?php if ($prenotazione['soc_nazione'] == 'PL') echo 'selected'; ?>>PL - Poland</option>
        <option value="PT" <?php if ($prenotazione['soc_nazione'] == 'PT') echo 'selected'; ?>>PT - Portugal</option>
        <option value="PR" <?php if ($prenotazione['soc_nazione'] == 'PR') echo 'selected'; ?>>PR - Puerto Rico</option>
        <option value="QA" <?php if ($prenotazione['soc_nazione'] == 'QA') echo 'selected'; ?>>QA - Qatar</option>
        <option value="RO" <?php if ($prenotazione['soc_nazione'] == 'RO') echo 'selected'; ?>>RO - Romania</option>
        <option value="RU" <?php if ($prenotazione['soc_nazione'] == 'RU') echo 'selected'; ?>>RU - Russian Federation</option>
        <option value="RW" <?php if ($prenotazione['soc_nazione'] == 'RW') echo 'selected'; ?>>RW - Rwanda</option>
        <option value="KN" <?php if ($prenotazione['soc_nazione'] == 'KN') echo 'selected'; ?>>KN - Saint Kitts and Nevis</option>
        <option value="LC" <?php if ($prenotazione['soc_nazione'] == 'LC') echo 'selected'; ?>>LC - Saint Lucia</option>
        <option value="VC" <?php if ($prenotazione['soc_nazione'] == 'VC') echo 'selected'; ?>>VC - Saint Vincent and the Grenadines</option>
        <option value="WS" <?php if ($prenotazione['soc_nazione'] == 'WS') echo 'selected'; ?>>WS - Samoa</option>
        <option value="SM" <?php if ($prenotazione['soc_nazione'] == 'SM') echo 'selected'; ?>>SM - San Marino</option>
        <option value="ST" <?php if ($prenotazione['soc_nazione'] == 'ST') echo 'selected'; ?>>ST - Sao Tome and Principe</option>
        <option value="SA" <?php if ($prenotazione['soc_nazione'] == 'SA') echo 'selected'; ?>>SA - Saudi Arabia</option>
        <option value="SN" <?php if ($prenotazione['soc_nazione'] == 'SN') echo 'selected'; ?>>SN - Senegal</option>
        <option value="RS" <?php if ($prenotazione['soc_nazione'] == 'RS') echo 'selected'; ?>>RS - Serbia</option>
        <option value="SC" <?php if ($prenotazione['soc_nazione'] == 'SC') echo 'selected'; ?>>SC - Seychelles</option>
        <option value="SL" <?php if ($prenotazione['soc_nazione'] == 'SL') echo 'selected'; ?>>SL - Sierra Leone</option>
        <option value="SG" <?php if ($prenotazione['soc_nazione'] == 'SG') echo 'selected'; ?>>SG - Singapore</option>
        <option value="SK" <?php if ($prenotazione['soc_nazione'] == 'SK') echo 'selected'; ?>>SK - Slovakia</option>
        <option value="SI" <?php if ($prenotazione['soc_nazione'] == 'SI') echo 'selected'; ?>>SI - Slovenia</option>
        <option value="SB" <?php if ($prenotazione['soc_nazione'] == 'SB') echo 'selected'; ?>>SB - Solomon Islands</option>
        <option value="SO" <?php if ($prenotazione['soc_nazione'] == 'SO') echo 'selected'; ?>>SO - Somalia</option>
        <option value="ZA" <?php if ($prenotazione['soc_nazione'] == 'ZA') echo 'selected'; ?>>ZA - South Africa</option>
        <option value="SS" <?php if ($prenotazione['soc_nazione'] == 'SS') echo 'selected'; ?>>SS - South Sudan</option>
        <option value="ES" <?php if ($prenotazione['soc_nazione'] == 'ES') echo 'selected'; ?>>ES - Spain</option>
        <option value="LK" <?php if ($prenotazione['soc_nazione'] == 'LK') echo 'selected'; ?>>LK - Sri Lanka</option>
        <option value="SD" <?php if ($prenotazione['soc_nazione'] == 'SD') echo 'selected'; ?>>SD - Sudan</option>
        <option value="SR" <?php if ($prenotazione['soc_nazione'] == 'SR') echo 'selected'; ?>>SR - Suriname</option>
        <option value="SZ" <?php if ($prenotazione['soc_nazione'] == 'SZ') echo 'selected'; ?>>SZ - Swaziland</option>
        <option value="SE" <?php if ($prenotazione['soc_nazione'] == 'SE') echo 'selected'; ?>>SE - Sweden</option>
        <option value="CH" <?php if ($prenotazione['soc_nazione'] == 'CH') echo 'selected'; ?>>CH - Switzerland</option>
        <option value="SY" <?php if ($prenotazione['soc_nazione'] == 'SY') echo 'selected'; ?>>SY - Syrian Arab Republic</option>
        <option value="TW" <?php if ($prenotazione['soc_nazione'] == 'TW') echo 'selected'; ?>>TW - Taiwan, Province of China</option>
        <option value="TJ" <?php if ($prenotazione['soc_nazione'] == 'TJ') echo 'selected'; ?>>TJ - Tajikistan</option>
        <option value="TZ" <?php if ($prenotazione['soc_nazione'] == 'TZ') echo 'selected'; ?>>TZ - Tanzania, United Republic of</option>
        <option value="TH" <?php if ($prenotazione['soc_nazione'] == 'TH') echo 'selected'; ?>>TH - Thailand</option>
        <option value="TL" <?php if ($prenotazione['soc_nazione'] == 'TL') echo 'selected'; ?>>TL - Timor-Leste</option>
        <option value="TG" <?php if ($prenotazione['soc_nazione'] == 'TG') echo 'selected'; ?>>TG - Togo</option>
        <option value="TK" <?php if ($prenotazione['soc_nazione'] == 'TK') echo 'selected'; ?>>TK - Tokelau</option>
        <option value="TO" <?php if ($prenotazione['soc_nazione'] == 'TO') echo 'selected'; ?>>TO - Tonga</option>
        <option value="TT" <?php if ($prenotazione['soc_nazione'] == 'TT') echo 'selected'; ?>>TT - Trinidad and Tobago</option>
        <option value="TN" <?php if ($prenotazione['soc_nazione'] == 'TN') echo 'selected'; ?>>TN - Tunisia</option>
        <option value="TR" <?php if ($prenotazione['soc_nazione'] == 'TR') echo 'selected'; ?>>TR - Turkey</option>
        <option value="TM" <?php if ($prenotazione['soc_nazione'] == 'TM') echo 'selected'; ?>>TM - Turkmenistan</option>
        <option value="TV" <?php if ($prenotazione['soc_nazione'] == 'TV') echo 'selected'; ?>>TV - Tuvalu</option>
        <option value="UG" <?php if ($prenotazione['soc_nazione'] == 'UG') echo 'selected'; ?>>UG - Uganda</option>
        <option value="UA" <?php if ($prenotazione['soc_nazione'] == 'UA') echo 'selected'; ?>>UA - Ukraine</option>
        <option value="AE" <?php if ($prenotazione['soc_nazione'] == 'AE') echo 'selected'; ?>>AE - United Arab Emirates</option>
        <option value="GB" <?php if ($prenotazione['soc_nazione'] == 'GB') echo 'selected'; ?>>GB - United Kingdom</option>
        <option value="US" <?php if ($prenotazione['soc_nazione'] == 'US') echo 'selected'; ?>>US - United States</option>
        <option value="UY" <?php if ($prenotazione['soc_nazione'] == 'UY') echo 'selected'; ?>>UY - Uruguay</option>
        <option value="UZ" <?php if ($prenotazione['soc_nazione'] == 'UZ') echo 'selected'; ?>>UZ - Uzbekistan</option>
        <option value="VU" <?php if ($prenotazione['soc_nazione'] == 'VU') echo 'selected'; ?>>VU - Vanuatu</option>
        <option value="VE" <?php if ($prenotazione['soc_nazione'] == 'VE') echo 'selected'; ?>>VE - Venezuela</option>
        <option value="VN" <?php if ($prenotazione['soc_nazione'] == 'VN') echo 'selected'; ?>>VN - Viet Nam</option>
        <option value="YE" <?php if ($prenotazione['soc_nazione'] == 'YE') echo 'selected'; ?>>YE - Yemen</option>
        <option value="ZM" <?php if ($prenotazione['soc_nazione'] == 'ZM') echo 'selected'; ?>>ZM - Zambia</option>
        <option value="ZW" <?php if ($prenotazione['soc_nazione'] == 'ZW') echo 'selected'; ?>>ZW - Zimbabwe</option>
    </select>
</div>
                <div class="form-group">
                    <label class="hint">Città</label>
                    <input type="text" name="soc_citta" id="soc_citta" placeholder="Città" value="<?php echo $prenotazione['soc_citta']; ?>" />
                </div>
                <div class="form-group">
                    <label class="hint">Indirizzo</label>
                    <input type="text" name="soc_indirizzo" id="soc_indirizzo" placeholder="Indirizzo" value="<?php echo $prenotazione['soc_indirizzo']; ?>" />
                </div>
                <div class="form-group">
                    <label class="hint">CAP</label>
                    <input type="text" name="soc_cap" id="soc_cap" placeholder="CAP" value="<?php echo $prenotazione['soc_cap']; ?>" />
                </div>
                <div class="form-group">
                    <label class="hint">P.IVA</label>
                    <input type="text" name="soc_piva" id="soc_piva" placeholder="P.IVA" value="<?php echo $prenotazione['soc_piva']; ?>" />
                </div>
                <div class="form-group">
                    <label class="hint">Codice Univoco / PEC</label>
                    <input type="text" name="soc_codice_univoco" id="soc_codice_univoco" placeholder="Codice Univoco/PEC" value="<?php echo $prenotazione['soc_codice_univoco']; ?>" />
                </div>
               
                <div class="form-group">
                    <label class="hint">Email</label>
                    <input type="email" name="soc_email" id="soc_email" placeholder="Email" value="<?php echo $prenotazione['soc_email']; ?>" />
                </div>
            </div>
			<div class="form-group">
    <input type="checkbox" id="privacy_checkbox" name="privacy" value="1" disabled required style="width: auto;">
    <label for="privacy_checkbox" style="width: auto; display: inline-block;">
        Ho letto e accetto la <a href="#" data-toggle="modal" data-target="#privacyModal">Privacy Policy e le Condizioni Contrattuali</a>
    </label>
</div>
			
	
            <input type="button" name="previous" class="previous action-button" style="background-color:orange" value="Indietro" />
            <input type="submit" id="submit_button" class="submit action-button" value="Invia"/>
        </fieldset>
    </form>
<!-- Modal Privacy -->
<div id="privacyModal" class="custom-modal">
    <div class="custom-modal-content" style="width: 80%; max-width: 800px; height: 60%">
        <div class="custom-modal-header">
            <h5>&nbsp;&nbsp;&nbsp;Informativa Privacy</h5>
            <span id="closePrivacyModal" class="custom-close">&times;&nbsp;&nbsp;&nbsp;</span>
        </div>
        <div class="custom-modal-body" id="privacyModalBody">
      <div style="padding:15px; line-height:1.5; font-size: 14px;">
		 

  <h4>Condizioni Contrattuali</h4>
  <p>1) È severamente vietato subaffittare tutto o parte della proprietà a terzi. Il sottoscritto dichiara espressamente che il suddetto immobile sarà locato per soddisfare le sue esigenze abitative transitorie - essendo la sua residenza fissa come sopra indicato - e che non ha alcun interesse a prendere la residenza nella sua proprietà.</p>

  <p>2) La durata del soggiorno sarà di <?php echo $notti ?> notti dal <?php echo $prenotazione['checkin']; ?> al <?php echo $prenotazione['checkout']; ?>. Resta altresì inteso che alla data di scadenza il contratto si risolve senza ulteriore preavviso.</p>

  <p>3) L’immobile è completamente arredato ed idoneo all’uso abitativo e provvisto delle certificazioni impiantistiche di legge, in buono stato di manutenzione e privo di qualsiasi vizio che possa arrecare disturbo alla salute di chi vi risiede.</p>

  <p>4) Il sottoscritto restituirà i locali nelle stesse condizioni alla scadenza del contratto rispettando l’orario stabilito per il check-out.</p>

  <p>5) Il sottoscritto deve dare accesso all'immobile locato, previo appuntamento concordato con il proprietario in caso di eventuali riparazioni manutentive da effettuare.</p>

  <p>6) Il sottoscritto solleva espressamente il proprietario dalla responsabilità per qualsiasi danno diretto o indiretto che possa derivare da lui, da altri inquilini o persone, azioni od omissioni anche se tale danno è reso possibile o è causato dall'assenza o incuria del locatario.</p>
		   <hr>
  <h3 style="text-align:center;">Informativa sul trattamento dei dati personali</h3>
  <p>La presente informativa è resa ai sensi del <strong>Regolamento UE 2016/679 (GDPR)</strong> e descrive le modalità di trattamento dei dati personali raccolti tramite questo form di prenotazione sul sito <strong>www.alpableisure.com</strong>.</p>

  <h4>Titolare del trattamento</h4>
  <p><strong>Alpa Bleisure Srl</strong><br>
  Email: <a href="mailto:info@alpableisure.com">info@alpableisure.com</a></p>

  <h4>Finalità e base giuridica del trattamento</h4>
  <p>I dati personali da te forniti verranno trattati esclusivamente per le seguenti finalità:</p>
  <ul>
    <li><strong>Gestione della tua prenotazione</strong>, inclusa identificazione, verifica della tua identità e degli ospiti, conferma e amministrazione della prenotazione, invio di comunicazioni relative al soggiorno.</li>
    <li><strong>Adempimenti amministrativi e fiscali</strong> connessi al contratto di soggiorno.</li>
    <li><strong>Assistenza clienti e gestione delle tue richieste</strong> in fase precontrattuale e post-vendita.</li>
  </ul>
  <p><strong>Base giuridica</strong>: il trattamento è necessario all'esecuzione di un contratto o di misure precontrattuali adottate su richiesta dell'interessato (art. 6 lett. b) GDPR) e per adempiere obblighi di legge (art. 6 lett. c) GDPR).</p>

  <h4>Tipologie di dati trattati</h4>
  <p>I dati personali oggetto di trattamento sono: nome, cognome, sesso, data e luogo di nascita, cittadinanza, indirizzo di residenza, recapiti (email e telefono), estremi di un documento di identità, dati relativi alla fatturazione e altri dati necessari alla gestione della prenotazione.</p>

  <h4>Modalità del trattamento</h4>
  <p>I dati saranno trattati con strumenti elettronici e manuali, adottando misure di sicurezza adeguate per prevenire la perdita dei dati, usi illeciti o non corretti e accessi non autorizzati.</p>

  <h4>Conservazione dei dati</h4>
  <p>I dati verranno conservati per il tempo strettamente necessario alla gestione della prenotazione, per adempiere a obblighi contrattuali, amministrativi, fiscali e legali, e comunque non oltre 10 anni dalla conclusione della prenotazione (come previsto dalle normative fiscali).</p>

  <h4>Natura del conferimento</h4>
  <p>Il conferimento dei dati è <strong>obbligatorio</strong> per la gestione della prenotazione. In caso di mancato conferimento, non sarà possibile concludere il contratto o fornire i servizi richiesti.</p>

  <h4>Comunicazione dei dati</h4>
  <p>I dati potranno essere comunicati a:</p>
  <ul>
    <li><strong>Soggetti incaricati e autorizzati dal Titolare</strong> (dipendenti, collaboratori, amministrazione).</li>
    <li><strong>Soggetti esterni</strong> che svolgono attività per conto del Titolare (es. società di gestione della struttura, piattaforme di prenotazione, consulenti legali/fiscali) nominati Responsabili del trattamento (art. 28 GDPR).</li>
    <li><strong>Autorità pubbliche e amministrative</strong> ove previsto da norme di legge (es. comunicazione alla questura, uffici fiscali).</li>
  </ul>
  <p>I dati non saranno diffusi né trasferiti fuori dall’Unione Europea senza adeguate garanzie.</p>

  <h4>Diritti dell’interessato</h4>
  <p>In qualità di interessato, puoi esercitare i seguenti diritti previsti dal GDPR:</p>
  <ul>
    <li>Accesso ai dati personali trattati (art. 15 GDPR).</li>
    <li>Rettifica o integrazione dei dati inesatti o incompleti (art. 16 GDPR).</li>
    <li>Cancellazione dei dati, se non più necessari o se il trattamento è illecito (art. 17 GDPR).</li>
    <li>Limitazione del trattamento in determinate circostanze (art. 18 GDPR).</li>
    <li>Opposizione al trattamento per motivi legittimi (art. 21 GDPR).</li>
    <li>Portabilità dei dati, se applicabile (art. 20 GDPR).</li>
  </ul>
  <p>Hai inoltre il diritto di proporre reclamo al Garante Privacy (art. 77 GDPR) se ritieni che i tuoi dati siano trattati in modo non conforme al regolamento.</p>

  <p>Per esercitare questi diritti, contatta il Titolare via email: <a href="mailto:info@alpableisure.com">info@alpableisure.com</a>.</p>

  <hr>

  <h4>Consenso per finalità di Marketing (opzionale)</h4>
  <p>Con il tuo consenso esplicito, Alpa Bleisure Srl potrà trattare i tuoi dati di contatto (email e telefono) per inviarti comunicazioni commerciali, promozionali o newsletter relative ai nostri servizi e offerte speciali.</p>
  <ul>
    <li><strong>Base giuridica:</strong> consenso esplicito dell'interessato (art. 6 lett. a) GDPR).</li>
    <li><strong>Conservazione:</strong> fino alla revoca del consenso.</li>
    <li><strong>Natura del conferimento:</strong> facoltativo; senza consenso, non riceverai comunicazioni di marketing.</li>
  </ul>
</div>
<hr>
<div class="form-group" style="padding-top: 10px;">
    <input type="checkbox" id="marketing_checkbox" name="marketing" value="1" style="width: auto;">
    <label for="marketing_checkbox" style="width: auto; display: inline-block;">
        Acconsento all'invio di comunicazioni commerciali e promozionali tramite email.
    </label>
</div>

        </div>
		<style>
    .custom-modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.6);
    }

    .custom-modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 0;
        border: 1px solid #888;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 80vh;
    }

    .custom-modal-body {
        overflow-y: auto;
        flex: 1;
        padding: 20px;
    }

    .custom-modal-footer {
        padding: 10px 20px;
        border-top: 1px solid #ccc;
        background: #f9f9f9;
        text-align: right;
    }
</style>

        <div class="custom-modal-footer">
            <button type="button" id="acceptPrivacy" class="btn" disabled>Accetta</button>
        </div>
    </div>
</div>
	
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
	    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script src="script_form/script.js"></script>
	  <!-- Script per Google Translate -->
 <script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'it',
            includedLanguages: 'en,fr,de,es,it',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }

    // Inizializza Select2 sulle select dei paesi
    $(document).ready(function () {
        $('.select2').select2({
            width: '100%' // Assicura che le select2 si adattino alla larghezza del contenitore
        });
		
		//inizializzo i campi delle città
		var cittaPreselezionata = {
        id: "<?php echo $prenotazione['citta_nascita']; ?>", // Valore che corrisponde al campo `id` nei dati Select2
        text: "<?php echo $prenotazione['citta_nascita']; ?>" // Testo che verrà mostrato nella casella
    };
		var cittaResPreselezionata = {
        id: "<?php echo $prenotazione['citta_residenza']; ?>", // Valore che corrisponde al campo `id` nei dati Select2
        text: "<?php echo $prenotazione['citta_residenza']; ?>" // Testo che verrà mostrato nella casella
    };
		var cittaRilPreselezionata = {
        id: "<?php echo $prenotazione['luogo_rilascio']; ?>", // Valore che corrisponde al campo `id` nei dati Select2
        text: "<?php echo $prenotazione['luogo_rilascio']; ?>" // Testo che verrà mostrato nella casella
    };

		
		
       function toggleCittaFields() {
    // Gestione per il campo Paese di Nascita principale
    if ($('#paese_nascita').val() === 'IT') {
        $('#citta_nascita_group').show();
        $('#citta_nascita').attr('required', 'required'); // Aggiungi required
    } else {
        $('#citta_nascita_group').hide();
        $('#citta_nascita').removeAttr('required'); // Rimuovi required
    }

    // Gestione per il campo Stato di Residenza principale
    if ($('#stato_residenza').val() === 'IT') {
        $('#citta_residenza_group').show();
        $('#citta_residenza').attr('required', 'required'); // Aggiungi required
    } else {
        $('#citta_residenza_group').hide();
        $('#citta_residenza').removeAttr('required'); // Rimuovi required
    }

    // Nascondi o mostra i campi Città di Nascita e Città di Residenza per ogni ospite aggiuntivo
    $('select[name^="ospite_paese_nascita"]').each(function () {
        var index = $(this).attr('name').match(/\d+/)[0];  // Estrae l'indice dell'ospite
        if ($(this).val() === 'IT') {
            $(`#ospite_citta_nascita_group_${index}`).show();
            $(`#ospite_citta_nascita_${index}`).attr('required', 'required'); // Aggiungi required
        } else {
            $(`#ospite_citta_nascita_group_${index}`).hide();
            $(`#ospite_citta_nascita_${index}`).removeAttr('required'); // Rimuovi required
        }
    });

    $('select[name^="ospite_stato_residenza"]').each(function () {
        var index = $(this).attr('name').match(/\d+/)[0];  // Estrae l'indice dell'ospite
        if ($(this).val() === 'IT') {
            $(`#ospite_citta_residenza_group_${index}`).show();
            $(`#ospite_citta_residenza_${index}`).attr('required', 'required'); // Aggiungi required
        } else {
            $(`#ospite_citta_residenza_group_${index}`).hide();
            $(`#ospite_citta_residenza_${index}`).removeAttr('required'); // Rimuovi required
        }
    });
}


        // Chiama la funzione al caricamento della pagina
        toggleCittaFields();
 function toggleCittaRilascioField() {
            if ($('#nazione_documento').val() === 'IT') {
                $('#citta_rilascio_group').show();
				$('#citta_rilascio').attr('required', 'required');
            } else {
                $('#citta_rilascio_group').hide();
				$('#citta_rilascio').removeAttr('required');
            }
        }

        // Chiama la funzione al caricamento della pagina
        toggleCittaRilascioField();

        // Aggiungi l'evento change al campo Nazione di Rilascio
        $('#nazione_documento').change(function () {
            toggleCittaRilascioField();
        });
        // Aggiungi l'evento change ai campi Paese di Nascita e Stato di Residenza
        $('#paese_nascita, #stato_residenza, select[name^="ospite_paese_nascita"], select[name^="ospite_stato_residenza"]').change(function () {
            toggleCittaFields();
        });
		 function toggleCodiceFiscaleField() {
            if ($('#pf_nazione').val() === 'IT' && $('#billing_type').val() === 'persona_fisica') {
                $('#codice_fiscale_group').show();
				$('#pf_codice_fiscale').attr('required', 'required');
				$('#pf_cap').attr('required', 'required');
            } else {
                $('#codice_fiscale_group').hide();
				$(`#pf_codice_fiscale`).removeAttr('required');
				$(`#pf_cap`).removeAttr('required');
				
            }
        }

        // Chiama la funzione al caricamento della pagina
        toggleCodiceFiscaleField();

        // Aggiungi l'evento change ai campi Nazione e Tipo di Fatturazione
        $('#pf_nazione, #billing_type').change(function () {
            toggleCodiceFiscaleField();
        });
		$('#phone_prefix').select2({
    width: 'style'  // Usa lo stile inline definito da te
});
		//script per la scelta della città
		
		 <?php
		$stringa_ospiti="";
		for ($i = 0; $i < $ospiticiclo-1 ; $i++){
		$stringa_ospiti.=",#ospite_citta_nascita_".$i.",#ospite_citta_residenza_".$i;
}
		?>
	$("#citta_nascita,#citta_residenza,#citta_rilascio<?php echo $stringa_ospiti; ?>").select2({
    ajax: {
        url: "lib/includes/fetch_cities.php", // Endpoint per le città
        type: "GET",
        dataType: "json",
        delay: 250, // Riduce il carico sul server
        data: function (params) {
            return {
                term: params.term // Testo digitato dall'utente
            };
        },
        processResults: function (data) {
            console.log("Dati ricevuti:", data); // Debug: Controlla i dati in console
            return {
                results: data // Select2 utilizza direttamente il formato id/text
            };
        },
        cache: true
    },
    placeholder: "Inserisci una città",
    minimumInputLength: 2,
    width: '100%'
});
		if (cittaPreselezionata) {
        // Crea un'opzione dinamica con il valore precompilato
        var newOption = new Option(cittaPreselezionata.text, cittaPreselezionata.id, true, true);
        $("#citta_nascita").append(newOption).trigger('change'); // Aggiungi e seleziona l'opzione
    }
		if (cittaResPreselezionata) {
        // Crea un'opzione dinamica con il valore precompilato
        var newOption = new Option(cittaResPreselezionata.text, cittaResPreselezionata.id, true, true);
        $("#citta_residenza").append(newOption).trigger('change'); // Aggiungi e seleziona l'opzione
    }
		if (cittaRilPreselezionata) {
        // Crea un'opzione dinamica con il valore precompilato
        var newOption = new Option(cittaRilPreselezionata.text, cittaRilPreselezionata.id, true, true);
        $("#citta_rilascio").append(newOption).trigger('change'); // Aggiungi e seleziona l'opzione
    }
		function toggleCapFields() {
    // Persona Fisica
    if ($('#pf_nazione').val() === 'IT') {
        $('#pf_cap').closest('.form-group').show();
    } else {
        $('#pf_cap').closest('.form-group').hide();
    }

    // Società
    if ($('#soc_nazione').val() === 'IT') {
        $('#soc_cap').closest('.form-group').show();
		$(`#soc_cap`).attr('required', 'required');
		 
    } else {
        $('#soc_cap').closest('.form-group').hide();
		$(`#soc_cap`).removeAttr('required'); // Rimuovi required
    }
}
toggleCapFields();

$('#pf_nazione, #soc_nazione').on('change', toggleCapFields);

        function initGuestStepper() {
            const $guestBlocks = $('#ospiti .guest-step');
            if ($guestBlocks.length === 0) {
                return;
            }

            let currentIndex = 0;
            const $status = $('#guest-stepper-status');

            function validateCurrentGuest() {
                const $current = $guestBlocks.eq(currentIndex);
                let valid = true;

                $current.find('[required]').each(function () {
                    if (!$(this).val()) {
                        valid = false;
                        $(this).addClass('field-error');
                    } else {
                        $(this).removeClass('field-error');
                    }
                });

                return valid;
            }

            function updateView() {
                $guestBlocks.hide().attr('aria-hidden', 'true');
                const $current = $guestBlocks.eq(currentIndex);
                $current.show().attr('aria-hidden', 'false');

                const isFirst = currentIndex === 0;
                const isLast = currentIndex === $guestBlocks.length - 1;

                $current.find('.guest-prev').toggle(!isFirst);
                $current.find('.guest-next').text(isLast ? 'Fine ospiti' : 'Ospite successivo');

                $status
                    .show()
                    .text('Compila un ospite alla volta: ' + (currentIndex + 2) + ' di ' + ($guestBlocks.length + 1));

                $('html, body').animate({ scrollTop: $current.offset().top - 20 }, 200);
            }

            $guestBlocks.each(function (index) {
                $(this).find('.guest-prev').on('click', function () {
                    if (index > 0) {
                        currentIndex = index - 1;
                        updateView();
                    }
                });

                $(this).find('.guest-next').on('click', function () {
                    if (!validateCurrentGuest()) {
                        alert('Completa prima i dati (inclusi i documenti obbligatori) dell\'ospite corrente.');
                        return;
                    }

                    if (index < $guestBlocks.length - 1) {
                        currentIndex = index + 1;
                        updateView();
                    }
                });
            });

            updateView();
        }

        initGuestStepper();

    });
</script>
<script>
   document.getElementById('msform').addEventListener('submit', function(event) {
    var requiredFields = document.querySelectorAll('#msform [required]');
    var formIsValid = true;
    var errorFields = []; // Array per raccogliere i nomi dei campi non compilati

    // Rimuove gli errori esistenti
    document.querySelectorAll('.field-error').forEach(function(field) {
        field.classList.remove('field-error');
    });
    document.querySelectorAll('.error-message').forEach(function(error) {
        error.remove();
    });

    // Verifica se ogni campo obbligatorio è compilato
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            formIsValid = false;
            field.classList.add('field-error'); // Aggiunge la classe di errore

            // Aggiunge il nome o il placeholder del campo all'elenco degli errori
            var fieldName = field.getAttribute('name') || field.getAttribute('placeholder') || 'Campo non specificato';
            errorFields.push(fieldName);

            // Crea un messaggio di errore sotto il campo
            var errorMessage = document.createElement('div');
            errorMessage.className = 'error-message';
            errorMessage.textContent = 'Questo campo è obbligatorio';
            field.parentNode.appendChild(errorMessage); // Aggiunge il messaggio sotto il campo
        }
    });

    if (!formIsValid) {
        event.preventDefault();  // Impedisce l'invio se il form non è valido
        
        // Crea un messaggio di errore con l'elenco dei campi mancanti
        var errorMessage = 'Per favore, compila tutti i campi obbligatori e carica i documenti di identità.\n\n';
        errorMessage += 'Campi mancanti:\n';
        errorMessage += errorFields.join(', ');
        alert(errorMessage);
    }
});

</script>

	<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('privacyModal');
    const openModalLink = document.querySelector('a[data-target="#privacyModal"]');
    const closeModalBtn = document.getElementById('closePrivacyModal');
    const modalBody = document.getElementById('privacyModalBody');
    const acceptBtn = document.getElementById('acceptPrivacy');
    const privacyCheckbox = document.getElementById('privacy_checkbox');
    const marketingCheckbox = document.getElementById('marketing_checkbox');
    const submitButton = document.getElementById('submit_button');

    // Apri il modal
    openModalLink.addEventListener('click', function (e) {
        e.preventDefault();
        modal.style.display = 'block';
        acceptBtn.disabled = true; // reset disabilitato se riaperto
    });

    // Chiudi modal cliccando sulla X
    closeModalBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    // Chiudi modal cliccando fuori dal contenuto
    window.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

function checkScrollCompletion() {
    const padding = 5; // margine di tolleranza
    const bottomReached = modalBody.scrollTop + modalBody.clientHeight >= modalBody.scrollHeight - padding;
    if (bottomReached) {
        acceptBtn.disabled = false;
    }
}

modalBody.addEventListener('scroll', checkScrollCompletion);
setTimeout(checkScrollCompletion, 500);

    // Dopo l'accettazione
    acceptBtn.addEventListener('click', function () {
        privacyCheckbox.checked = true;
        privacyCheckbox.disabled = false;

        submitButton.disabled = false;

        modal.style.display = 'none';
    });
});

</script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
