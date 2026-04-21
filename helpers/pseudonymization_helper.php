<?php

/*
 * pseudonymise le nom + prénom
 * @return string nom pseudonymisé
 * @author Mahery
 * @version 2.0.1
 * @fiche 109
 */
function pseudonymizeName(?string $name, ?string $firstname): string {
    if(is_null($name)){
        $name="";
    } 
    if(is_null($firstname)){
        $firstname="";
    }     
    return trim(strtoupper(substr($name,0, 2) . " " . substr($firstname, 0, 1)));
}

function pseudonymizeAddress(string $address): string {
    if ($address === "") {
        return $address;
    }

    if(strpos($address, ", ")) {
        $exploded_address = explode(", ", $address);
        return $exploded_address[1] . ", " . $exploded_address[2];
    }else {
        $exploded_address = explode(" ", $address);
        return $exploded_address[1] . " " . $exploded_address[2];
    }
}

/**
 *
 * @param string $beneficiaryName
 * @fiche 109
 * @return string nom du bénéfiaire pseudonymisé
 */
function pseudonymizeBeneficiaryName(string $beneficiaryName): string {
    if ($beneficiaryName === "") {
        return $beneficiaryName;
    }

    $beneficiary_fullname = explode(" ", $beneficiaryName);
    return count($beneficiary_fullname) > 1 ?
        trim(pseudonymizeName($beneficiary_fullname[1], $beneficiary_fullname[0])) :
        trim(pseudonymizeName($beneficiary_fullname[0], ""));
}

/**
 * @author Mahery
 * @fiche 109
 */
function pseudonymizePhone(string $phone_number) {
    $head = substr($phone_number, 0, 3);
    $tail = substr($phone_number, 3);

    return $head . str_replace($tail, str_repeat("X", strlen($tail)), $tail);
}

/**
 * @author Mahery
 * @fiche 109
 */
function pseudonymizeEmail(string $email, string $name, string $firstname): string {
    if ($email === "") {
        return $email;
    }

    $splited_email = explode("@", $email);
    /*$name = strtolower($name);
    $firstname = strtolower($firstname);
    // pseudonymiser la partie après le @ si elle contient le nom ou le prénom ou bien les deux
    if (strpos($splited_email[1], $name) !== false) {
        $splited_email[1] = str_replace($name, str_repeat('x', strlen($name)), $splited_email[1]);
    }
    if (strpos($splited_email[1], $firstname) !== false) {
        $splited_email[1] = str_replace($firstname, str_repeat('x', strlen($firstname)), $splited_email[1]);
    }*/
    if($name!=""  && $name!=" "){        
        $name = strtolower($name);
        // pseudonymiser la partie après le @ si elle contient le nom ou le prénom ou bien les deux
        if (strpos($splited_email[1], $name) !== false) {
            $splited_email[1] = str_replace($name, str_repeat('x', strlen($name)), $splited_email[1]);
        }
    }
    if($firstname!="" && $firstname!=" "){        
        $firstname = strtolower($firstname);
        
        if (strpos($splited_email[1], $firstname) !== false) {
            $splited_email[1] = str_replace($firstname, str_repeat('x', strlen($firstname)), $splited_email[1]);
        }
    }

    return str_replace($splited_email[0], str_repeat("x", strlen($splited_email[0])), $splited_email[0]) . "@" . $splited_email[1];
}

/**
 * @author Mahery
 * @fiche 109
 */
function pseudonymizeBankName(string $bank_name): string {
    return str_replace($bank_name, str_repeat("X", strlen($bank_name)), $bank_name);
}

/**
 * @author Mahery
 * @fiche 109
 */
function pseudonymizeRib(string $rib): string {
    if ($rib === "") {
        return $rib;
    }

    $array_rib = str_split($rib);
    $rib_number = array_filter($array_rib, function(string $unit){
        return is_numeric($unit);
    });
    $rib_number = join('', $rib_number);
    $sliced_rib_number = substr($rib_number, strlen($rib)-strlen($rib_number), strlen($rib_number)-4);
    return substr($rib, 0, strlen($rib)-strlen($rib_number))
        . str_replace($sliced_rib_number, str_repeat("*", strlen($sliced_rib_number)), $sliced_rib_number)
        . substr($rib_number, -4);
}

/**
 * @author Faniry
 * @correction
 */
function maskRib(string $rib): string {
    if ($rib === "") {
        return $rib;
    }

    // On masque tout sauf les 4 derniers caractères
    return str_repeat("*", strlen($rib) - 4) . substr($rib, -4);
}

function pseudonymizeBic(string $bic): string {
    if ($bic === "") {
        return $bic;
    }else{
        return str_repeat('*', strlen($bic));
    }

   /* $array_bic = str_split($bic);
    $bic_number = array_filter($array_bic, function(string $unit){
        return is_numeric($unit);
    });

    if(count($array_bic) === count($bic_number)) {
        return str_replace($bic, str_repeat("*", strlen($bic)), $bic);
    }

    $bic_number = join('', $bic_number);
    $bic_letter = substr($bic, strlen($bic_number));
    return str_replace($bic_number, str_repeat("*", strlen($bic_number)), $bic_number) . $bic_letter;*/

}

/**
 * @param string $description
 * @param array $data_to_pseudoynmize ["name" => string,
 * "firstname" => string,
 * "beneficiary_name" => string,
 * "rib" => string,
 * "bic" => string,
 * "address" => string,
 * "email" => string,
 * "phone" => string,
 * "bank" => string] Il est obligatoire de mettre le 2e paramètre au même format
 * @return string colonne description de l'historique pseudonymisé
 */

function pseudonymizeDetail_modifAuditrail(array $descriptions, array $data_to_pseudonymize): string {

    foreach ($descriptions as $description) {
        if ($description->label1=="name" && isset($data_to_pseudonymize['name']) && $data_to_pseudonymize['name']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeName($description->oldVal, "");
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeName($description->newVal, "");
            }
        }
        if ($description->label1=="firstname"  && isset($data_to_pseudonymize['firstname'])&& $data_to_pseudonymize['firstname']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeName("", $description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeName("", $description->newVal);
            }
        }
        if (
            $description->label1=="payment_name"  
            && isset($data_to_pseudonymize['beneficiary_name'])
            && $data_to_pseudonymize["beneficiary_name"] != null
            && $data_to_pseudonymize['beneficiary_name']!=""
        ) {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeBeneficiaryName($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeBeneficiaryName($description->newVal);
            }
        }
        if (
            $description->label1=="payment_lastname"  
            && isset($data_to_pseudonymize['payment_lastname'])
            && $data_to_pseudonymize["payment_lastname"] !== null
        ) {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeName($description->oldVal, "");
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeName($description->newVal, "");
            }
        }
        if (
            $description->label1=="payment_firstname"  
            && isset($data_to_pseudonymize['payment_firstname'])
            && $data_to_pseudonymize["payment_firstname"] !== null
        ) {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeName("", $description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeName("", $description->newVal);
            }
        }
        if ($description->label1=="name_bank"  && isset($data_to_pseudonymize['bank']) && $data_to_pseudonymize['bank']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeBankName($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeBankName($description->newVal);
            }
        }
        if ($description->label1=="bicPaiement"  && isset($data_to_pseudonymize['bic']) && $data_to_pseudonymize['bic']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeBic($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeBic($description->newVal);
            }
        }
        if ($description->label1=="RIB"  && isset($data_to_pseudonymize['rib']) && $data_to_pseudonymize['rib']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeRib($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeRib($description->newVal);
            }
        }
        if ($description->label1=="num_rib"  && isset($data_to_pseudonymize['rib']) && $data_to_pseudonymize['rib']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeRib($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeRib($description->newVal);
            }
        }
        if ($description->label1=="payment_phone"  && isset($data_to_pseudonymize['phone']) && $data_to_pseudonymize['phone']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizePhone($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizePhone($description->newVal);
            }
        }
        if ($description->label1=="payment_email"  && isset($data_to_pseudonymize['email']) && $data_to_pseudonymize['email']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeEmail($description->oldVal, $data_to_pseudonymize['name'], $data_to_pseudonymize['firstname']);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeEmail($description->newVal, $data_to_pseudonymize['name'], $data_to_pseudonymize['firstname']);
            }
        }
        if ($description->label1=="email_address"  && isset($data_to_pseudonymize['email']) && $data_to_pseudonymize['email']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeEmail($description->oldVal, $data_to_pseudonymize['name'], $data_to_pseudonymize['firstname']);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeEmail($description->newVal, $data_to_pseudonymize['name'], $data_to_pseudonymize['firstname']);
            }
        }
        if ($description->label1=="payment_address"  && isset($data_to_pseudonymize['address']) && $data_to_pseudonymize['address']!="") {
            if (isset($description->oldVal)) {
                $description->oldVal = pseudonymizeAddress($description->oldVal);
            }
            if (isset($description->newVal)) {
                $description->newVal= pseudonymizeAddress($description->newVal);
            }
        }

        // Ajouter la description pseudonymisée au tableau des résultats
       // $pseudonymized_descriptions[] = $description;
    }
    return json_encode($descriptions);
}

function masquerRIB($rib) {
    $rib_digits = preg_replace('/\D/', '', $rib);
    if (strlen($rib_digits) <= 4) {
        return $rib_digits;
    }
    $masque = str_repeat('*', strlen($rib_digits) - 4) . substr($rib_digits, -4);

    return $masque;
}


/**
 * @author Faniry
 * @fiche 109
 */

function pseudonymizePaiementName(string $beneficiaryName): string {
    // on sépare prénom et nom (ne découpe qu’une fois pour garder les noms composés)
    $parts = preg_split('/\s+/', $beneficiaryName, 2);
    $prenom = $parts[0];
    $nom    = $parts[1] ?? '';

    // première lettre du prénom en majuscule
    $initPrenom = mb_strtoupper(mb_substr($prenom, 0, 1));
    // deux premières lettres du nom en majuscule
    $initNom    = mb_strtoupper(mb_substr($nom, 0, 2));

    // on assemble « P NN » (ou juste « P » si pas de nom)
    return trim($initPrenom . ($initNom ? ' ' . $initNom : ''));
}

/**
* Vérifier si les deux valeurs sont similaires
* Pour affirmer qu'elles le soint, il faut que les deux possèdent au plus deux caractères qui les différencient
* Ex: 2000000020 et 2000000031
*/
function findThirdPartOfRibSimilarity(string $value, string $match): bool {
        if(strlen($value) !== strlen($match) || strlen($value) < 6) {
            return false;
        }

        $countInnacuracy = 0;

        for($i=0; $i < strlen($value); $i++) {
            if($countInnacuracy > 2) {
                break;
            }

            if($value[$i] !== $match[$i]) {
                $countInnacuracy++;
            }
        }

        return $countInnacuracy < 3;
    }