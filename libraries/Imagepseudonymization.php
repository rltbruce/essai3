<?php

use App\Traits\Utils\LangUtils;

require dirname(__DIR__, 2) .DIRECTORY_SEPARATOR . 'vendor/autoload.php';
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . "helpers" . DIRECTORY_SEPARATOR . "pseudonymization_helper.php";
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . "helpers" . DIRECTORY_SEPARATOR . "api_helper.php";

/**
 * COMMENT UTILISER CETTE LIBRAIRIE (exemple) :
 *
* // Chemin de l'image pseudonymisée
 * $pseudonymized_image_path = (new ImagePseudonymization())
    * ->init("C:/wamp64/www/remboursement/documents/rib/RIB_A700_100_MR_101_20250414014306.png", [
         * "firstname" => "Miranto",
         * "name" => "Randrianirina",
        * "demander_firstname" => "Miranto",
        * "demander_name" => "Randrianirina",
        * "rib" => "FR111111111122",
         * "bic" => "222222222222",
         * "rue" => "Mahamasina",
         * "email" => "mrandrianirina@pharmaspecific.fr",
         * "bank" => "BRED"
    * ])
    * ->getNewImagePath();
 */

/**
 * Pseudonymise le PJ image (RIB ou Carte grise)
 *
 * @author Mahery
 * @fiche 109
 */
class Imagepseudonymization
{
    const ENCODING = 'Any-Latin; Latin-ASCII';
    private array $new_texts = [];
    private string $path = "";
    private array $arrayPaths = [];
    private string $new_image_path = "";

    use LangUtils;
    /**
     * @var string[] $new_image_paths
     * pour stocker les nouveaux chemins d'images dans le cas où plusieurs images sont passées en paramètre
     * notamment quand les images proviennent des pages de pdf transformées en images
    */
    private array $new_image_paths = [];
    private string $hocr = "";
    private string $pseudon_iban_symbol = "EX";
    private array $iban_parts = [];
    private array $rib_parts = [];
    private array $firstrib_parts = [];
    private array $firstiban_parts = [];
    private array $lastrib_parts = [];
    private array $lastiban_parts = [];
    private array $socialSecurityParts = [];
    private array $licencePlateParts = [];
    private int $usLicencePlateCase = 0;
    private array $splited_name = [];
    private array $splited_firstname = [];
    private array $splited_demander_name = [];
    private array $splited_demander_firstname = [];
    private string $pseudonymized_name = "";
    private string $pseudonymized_firstname = "";
    private string $pseudonymized_demander_name = "";
    private string $pseudonymized_demander_firstname = "";
    private array $splited_street = [];
    private bool $name_is_pseudonymized = false;
    /**
     * Compteur pour les images traitées
     * Il est utilisé pour générer des noms de fichiers uniques
     * dans le cas où plusieurs images sont passées en paramètre
     * @var int
     */
    private int $countLoop = 0;
    /**
     * Compteur pour les images traitées
     * Il est utilisé pour générer des noms de fichiers uniques
     * dans le cas où plusieurs images sont passées en paramètre
     * @var int
     */
    private int $countSSParts = 0;
    private int $countLicenceParts = 0;
    /**
     * contient les valeurs à chercher puis modifier dans l'image
     *
     * @var array [
     * "firstname" => string,
     * "name" => string,
     * "demander_name" => string,
     * "demander_firstname" => string,
     * "rib" => string,
     * "bic" => string,
     * "rue" => string,
     * "email" => string,
     * "phone" => string
     * "bank" => string
     * ]
     */
    private array $values_to_modify = [];
    private bool $pseudonymize_demander = false;
    private array $text_with_coordinates = [];
    /**
     * Le logiciel d'OCR à utiliser
     * On peut switcher entre tesseract et paddleocr
     * @var {"tesseractocr"|"paddleocr"}
     */
    private string $ocr_software = "paddleocr";
    /**
     * @param string $path le chemin de la PJ à pseudonymiser
     * @param array $values_to_modify [
     *  "firstname" => string,
     *  "name" => string,
     *  "demander_name" => string,
     *  "demander_firstname" => string,
     *  "rib" => string,
     *  "bic" => string,
     *  "rue" => string,
     *  "email" => string,
     *  "phone" => string
     *  "bank" => string
     *  ]
     * @param bool $pseudonymize_demander si le nom et prénom du demandeur devrait être pseudonymiser ou non. Laisser vide le 3e paramètre si non
     * @return $this
     * @throws \thiagoalessio\TesseractOCR\TesseractOcrException
     */
    public function init(
        $path, 
        array $values_to_modify, 
        bool $pseudonymize_demander = false, 
        string $country
    ): self {        
        $this->country = strtolower($country);
        if(is_array($path)) {
            $this->arrayPaths = $path;
            
            // on en conclut toujours que si le 1er chemin du tableau existe, les autres chemins existent aussi
            if (!file_exists($path[0])) {
                throw new RuntimeException("Le fichier $path[0] n'existe pas");
            }
        }else {
            $this->path = $path;
            if (!file_exists($path)) {
                throw new RuntimeException("Le fichier $path n'existe pas");
            }
        }

        $this->pseudonymize_demander = $pseudonymize_demander;

        if(empty($values_to_modify)) {
            throw new RuntimeException("Le second paramètre 'values_to_modify' ne peut pas être vide.");
        }

        
        $this->values_to_modify = array_map(function ($value) { return $value; }, $values_to_modify);
        // Si le rib est préfixé par 2 lettres, on supprime ce prefix. Sinon on ne modifie pas le rib.
        $this->values_to_modify["rib"] = preg_match('/^[A-Za-z]{2}/', $this->values_to_modify["rib"]) 
            ? substr($this->values_to_modify["rib"], 2) 
            : $this->values_to_modify["rib"];

        $this->iban_parts = str_split($this->pseudon_iban_symbol . $this->values_to_modify["rib"], 4);
        $this->rib_parts = $this->getRibParts($this->values_to_modify["rib"]);
        
        if(array_key_exists("ribFirst", $this->values_to_modify) 
            && array_key_exists("ribLast", $this->values_to_modify) 
            && array_key_exists("bicFirst", $this->values_to_modify) 
            && array_key_exists("bicLast", $this->values_to_modify)
        ) {
            // Si le ribFirst est préfixé par 2 lettres, on supprime ce prefix. Sinon on ne modifie pas le rib. Idem pour ribLast
            $this->values_to_modify["ribFirst"] = preg_match('/^[A-Za-z]{2}/', $this->values_to_modify["ribFirst"]) 
                ? substr($this->values_to_modify["ribFirst"], 2) 
                : $this->values_to_modify["ribFirst"];
            $this->values_to_modify["ribLast"] = preg_match('/^[A-Za-z]{2}/', $this->values_to_modify["ribLast"]) 
                ? substr($this->values_to_modify["ribLast"], 2) 
                : $this->values_to_modify["ribLast"];
            $this->firstrib_parts = $this->getRibParts($this->values_to_modify["ribFirst"]);
            $this->firstiban_parts = str_split($this->pseudon_iban_symbol . $this->values_to_modify["ribFirst"], 4);
            $this->lastrib_parts = $this->getRibParts($this->values_to_modify["ribLast"]);
            $this->lastiban_parts = str_split($this->pseudon_iban_symbol . $this->values_to_modify["ribLast"], 4);
        }
        
        if($this->path !== ""){
            $this->launchProcessus($this->path);
        }else {
            foreach($this->arrayPaths as $path) {
                $this->countLoop++;
                $this->launchProcessus($path);
            }
        }

        return $this;
    }

    /**
     * Lance le processus de pseudonymisation de l'image
     * @param string $path le chemin de l'image à traiter
     */
    private function launchProcessus(string $path): void {
        if($this->ocr_software === "tesseractocr") {
            $this->hocr = (new \thiagoalessio\TesseractOCR\TesseractOCR($path))
            ->configFile('preserve_interword_spaces')
            ->configFile('psm')
            ->configFile("hocr")
            ->lang('fra', 'eng', 'nld', 'deu', 'ell', 'spa', 'por', 'ron', 'ces', 'ita', 'hun', 'pol')
            ->run();
        }
        
        $this->createTextWithCoordinates();

        if(isset($this->hocr)) unset($this->hocr);

        $this->pseudonymizeTextInTheImage();
        $this->createImageFromCoordinates($path);
    }

    /*
     * récupère les différentes parties du RIB
    */
    private function getRibParts(string $rib): array {
        $head = substr($rib, 0, strlen($rib) - 2);
        $last = substr($rib, -2);
        $first = substr($head, 2, 5);
        $second = substr($head, 7, 5);
        $third = substr($head, 12);

        return [$first, $second, $third, $last];
    }

    private function createTextWithCoordinates(): void {
        if($this->ocr_software === "tesseractocr") {
            $pattern = '/bbox (\d+) (\d+) (\d+) (\d+);.*?>(.*?)<\/span>/';
            preg_match_all($pattern, $this->hocr, $matches, PREG_SET_ORDER);

            // remettre le tableau à zéro afin de le remplir avec de nouveaux items
            $this->text_with_coordinates = [];

            foreach ($matches as $match) {
                $this->text_with_coordinates[] = [
                    'text' => $match[5],
                    'x1' => $match[1],
                    'y1' => $match[2],
                    'x2' => $match[3],
                    'y2' => $match[4],
                ];
            }
        }else {
            $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
            $dotenv->load();
            $pythonApiOcrEndpoint = $_ENV['PYTHON_API_HOST'] . '/ocr';
            // utiliser l'api python pour extraire les textes avec leurs coordonnées
            try {
                $response = post($pythonApiOcrEndpoint, [
                    'attachment' => new CURLFile($this->path, mime_content_type($this->path), basename($this->path)),
                    "lang" => isset($this->languages[$this->country]) ? $this->languages[$this->country] : "fr"
                ]);
                $this->text_with_coordinates = $response['result'];
            }catch (\Exception $e) {
                throw new \Exception('Error in ImagePseudonymization::createTextWithCoordinates: ' . $e->getMessage());
            }
        }
    }

     private function pseudonymizeTextInTheImage(): void {
        // reset le tableau afin de le remplir à nouveau si jamais le pdf est en plusieurs pages
        $this->new_texts = [];
        $this->pseudonymized_name = pseudonymizeName($this->values_to_modify["name"], "");
        $this->pseudonymized_firstname = pseudonymizeName("", $this->values_to_modify["firstname"]);
        $pseudonymized_rib = pseudonymizeRib($this->values_to_modify["rib"]);
        $pseudonymized_email = pseudonymizeEmail($this->values_to_modify["email"], 
            $this->values_to_modify["name"], 
            $this->values_to_modify["firstname"]
        );
        $pseudonymized_phone = pseudonymizePhone($this->values_to_modify["phone"]);
        $this->splited_street = explode(" ", strtolower($this->values_to_modify["rue"]));
        $this->splited_name = explode(" ", $this->values_to_modify["name"]);
        $this->splited_firstname = explode(" ", $this->values_to_modify["firstname"]);
        if(array_key_exists("bic", $this->values_to_modify)) {
            $pseudonymized_bic = pseudonymizeBic($this->values_to_modify["bic"]);
        }

        if($this->pseudonymize_demander) {
            $this->pseudonymized_demander_name = pseudonymizeName($this->values_to_modify["demander_name"], "");
            $this->pseudonymized_demander_firstname = pseudonymizeName("", $this->values_to_modify["demander_firstname"]);
            $this->splited_demander_name = explode(" ", $this->values_to_modify["demander_name"]);
            $this->splited_demander_firstname = explode(" ", $this->values_to_modify["demander_firstname"]);
        }

        if (
            array_key_exists("ribFirst", $this->values_to_modify)
            && array_key_exists("ribLast", $this->values_to_modify)
            && array_key_exists("bicFirst", $this->values_to_modify)
            && array_key_exists("bicLast", $this->values_to_modify)
        ) {
            $pseudonymized_ribFirst = pseudonymizeRib($this->values_to_modify["ribFirst"] ?? "");
            $pseudonymized_ribLast = pseudonymizeRib($this->values_to_modify["ribLast"] ?? "");
            $pseudonymized_bicFirst = pseudonymizeBic($this->values_to_modify["bicFirst"] ?? "");
            $pseudonymized_bicLast = pseudonymizeBic($this->values_to_modify["bicLast"] ?? "");
        }

        if (
            array_key_exists("bankFirst", $this->values_to_modify)
            && array_key_exists("bankLast", $this->values_to_modify)
        ) {
            $pseudonymized_bankFirst = pseudonymizeBankName($this->values_to_modify["bankFirst"] ?? "");
            $pseudonymized_bankLast = pseudonymizeBankName($this->values_to_modify["bankLast"] ?? "");
        }

        // indique si un rib qui n'est pas séparé se trouve dans le PJ
        $single_part_rib = false;
        
        foreach ($this->text_with_coordinates as $item) {
            $original_text = $item['text'];
            if($original_text === ""){
                continue;
            }

            $modified_text = "";
            // pseudonymiser le rib s'il n'est pas séparé
            if(str_contains($original_text, $this->values_to_modify["rib"])) {
                $single_part_rib = true;
            }
            
            // Pseudonymiser les premières parties des noms et prénoms et supprimer le reste
            $modified_text = $this->pseudonymizeName($modified_text, $item, $this->pseudonymized_name);
            $modified_text = $this->pseudonymizeName($modified_text, $item, $this->pseudonymized_firstname, true);
            // Si le texte modifié est égal au texte pseudonymisé, ajouter le texte à new_texts puis on saute dans la prochaine iteration
            if(
                $modified_text === $this->pseudonymized_name
                || $modified_text === $this->pseudonymized_firstname
            ) {
                $item['text'] = $modified_text;
                $this->new_texts[] = $item;

                continue;
            }
            
            if(
                isset($this->pseudonymized_demander_name)
                && isset($this->pseudonymized_demander_firstname)
            ) {
                // Pseudonymiser les premiers noms et prénoms du demandeur et supprimer le reste
                $modified_text = $this->pseudonymizeName($modified_text, $item, $this->pseudonymized_demander_name, false, true);
                $modified_text = $this->pseudonymizeName($modified_text, $item, $this->pseudonymized_demander_firstname, true, true);
            }

            if($modified_text != "") {
                // remplacer le rib à l'interieur du fichier si $pseudonymized_rib est défini
                if($single_part_rib) {
                    $modified_text = str_replace($this->values_to_modify["rib"], $pseudonymized_rib, $modified_text);
                }elseif(!str_contains($original_text, $this->values_to_modify["rib"])) {
                    $modified_text = $this->pseudonymizeSeparatedRib($modified_text);
                }

                if(isset($pseudonymized_ribFirst)) {
                    $modified_text = str_replace($this->values_to_modify["ribFirst"], $pseudonymized_ribFirst, $modified_text);
                    $modified_text = str_replace($this->values_to_modify["ribLast"], $pseudonymized_ribLast, $modified_text);
                    $modified_text = str_replace($this->values_to_modify["bicFirst"], $pseudonymized_bicFirst, $modified_text);
                    $modified_text = str_replace($this->values_to_modify["bicLast"], $pseudonymized_bicLast, $modified_text);

                    if(!str_contains($original_text, $this->values_to_modify["ribFirst"])) {
                        $modified_text = $this->pseudonymizeSeparatedRib($modified_text, "first");
                    }

                    if(!str_contains($original_text, $this->values_to_modify["ribLast"])) {
                        $modified_text = $this->pseudonymizeSeparatedRib($modified_text, "last");
                    }
                }
                
                if(isset($pseudonymized_bic)) {
                    $modified_text = str_replace($this->values_to_modify["bic"], $pseudonymized_bic, $modified_text);
                }
                
                $modified_text = $this->pseudonymizeStreet($modified_text);
                if(
                    $this->values_to_modify["email"] !== ""
                    && str_contains($modified_text, $this->values_to_modify["email"])
                ) {
                    // s'assurer de ne pas remplacer le nom et prénom du demandeur dans l'email
                    $modified_text = str_replace(
                        $modified_text,
                        $pseudonymized_email,
                        $this->values_to_modify["email"]
                    );
                }elseif(
                    $this->values_to_modify["email"] !== ""
                    && strlen($this->values_to_modify["email"]) - similar_text($modified_text, $this->values_to_modify["email"]) === 1
                ){
                    $modified_text = str_replace(
                        $this->values_to_modify["email"],
                        $pseudonymized_email,
                        $this->values_to_modify["email"]
                    );
                }
                
                $modified_text = str_replace($this->values_to_modify["phone"], $pseudonymized_phone, $modified_text);

                if(isset($pseudonymized_bankFirst)) {
                    $modified_text = str_replace($this->values_to_modify["bankFirst"], $pseudonymized_bankFirst, $modified_text);
                    $modified_text = str_replace($this->values_to_modify["bankLast"], $pseudonymized_bankLast, $modified_text);
                }

                $modified_text = $this->pseudonymizeBankName($modified_text);
                [$pseudoSSCount, $pseudoLicenceCount] =  $this->pseudonymizeSocialSecurityAndLicencePlate($modified_text);
            } else {
                // remplacer le rib à l'interieur du fichier si $pseudonymized_rib est défini
                if($single_part_rib) {
                    $modified_text = str_replace($this->values_to_modify["rib"], $pseudonymized_rib, $item['text']);
                } else {
                    $modified_text = $this->pseudonymizeSeparatedRib($item['text']);
                }

                if(isset($pseudonymized_ribFirst)) {
                    $modified_text = str_replace($this->values_to_modify["ribFirst"], $pseudonymized_ribFirst, $item['text']);
                    $modified_text = str_replace($this->values_to_modify["ribLast"], $pseudonymized_ribLast, $item['text']);
                    $modified_text = str_replace($this->values_to_modify["bicFirst"], $pseudonymized_bicFirst, $item['text']);
                    $modified_text = str_replace($this->values_to_modify["bicLast"], $pseudonymized_bicLast, $item['text']);
                    
                    if(!str_contains($item['text'], $this->values_to_modify["ribFirst"])) {
                        $modified_text = $this->pseudonymizeSeparatedRib($item['text'], "first");
                    }

                    if(!str_contains($item['text'], $this->values_to_modify["ribLast"])) {
                        $modified_text = $this->pseudonymizeSeparatedRib($item['text'], "last");
                    }
                }
                
                if(isset($pseudonymized_bic)) {
                    $modified_text = str_replace($this->values_to_modify["bic"], $pseudonymized_bic, $item['text']);
                }
                $modified_text = $this->pseudonymizeStreet($modified_text);

                if(str_contains($modified_text, $this->values_to_modify["email"])) {
                    // s'assurer de ne pas remplacer le nom et prénom du demandeur dans l'email
                    $modified_text = str_replace(
                        $item['text'],
                        $pseudonymized_email,
                        $this->values_to_modify["email"]
                    );
                }
                $modified_text = str_replace($this->values_to_modify["phone"], $pseudonymized_phone, $item['text']);
                if(isset($pseudonymized_bankFirst)) {
                    $modified_text = str_replace($this->values_to_modify["bankFirst"], $pseudonymized_bankFirst, $item['text']);
                    $modified_text = str_replace($this->values_to_modify["bankLast"], $pseudonymized_bankLast, $item['text']);
                }

                $modified_text = $this->pseudonymizeBankName($item["text"]);
                [$pseudoSSCount, $pseudoLicenceCount] =  $this->pseudonymizeSocialSecurityAndLicencePlate($item["text"]);
            }
            
            if (($modified_text !== $original_text && $modified_text != "" && $original_text != "")
                || (isset($pseudoSSCount) && ($pseudoSSCount === $this->countSSParts-1 || $pseudoSSCount === true))
                || (isset($pseudoLicenceCount) && $pseudoLicenceCount === $this->countLicenceParts-1)
            ) { 
                $item['text'] = $modified_text;
                $this->new_texts[] = $item;
            }

            $single_part_rib = false;
            $original_text = null;
        }
        
        $this->text_with_coordinates = $this->new_texts;

        unset($this->new_texts);
        unset($item);
    }

    private function pseudonymizeSocialSecurityAndLicencePlate(string &$value): array {
        if($this->country === "") {
            throw new Exception("Le pays n'est pas précisé.");
        }
        
        $value_is_name = in_array($value, $this->splited_name);
        $value_is_firstname = in_array($value, $this->splited_firstname);
        switch($this->country) {
            case "france":
                $is_social_security = preg_match('/^\d{15}$/', $value);
                if ($is_social_security) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }
                
                $oneOrMoreSS = $this->pseudonymizeSocialSecurity($value, 1, 2, 7);
                $is_licence_plate = preg_match('/^[a-zA-Z]{2}-\d{3}-[a-zA-Z]{2}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }

                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0  
                    && preg_match('/^[a-zA-Z]{2}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts - 1];
                }
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countLicenceParts === 1 
                    && $value !== "-"
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    if($this->new_texts[count($this->new_texts)-1]['text'] !== pseudonymizeName($this->values_to_modify["name"],"")
                        && $this->new_texts[count($this->new_texts)-1]['text'] !== pseudonymizeName("", $this->values_to_modify["firstname"])
                    ) {
                        $this->new_texts = array_slice($this->new_texts, 0, -1);
                    }
                    return [$oneOrMoreSS, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && $value === "-")
                {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                if (
                    $this->countLicenceParts >= 2
                    && $this->countLicenceParts < 5
                ) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
        
                return [$oneOrMoreSS, $this->countLicenceParts];
            case "allemagne":
                $is_social_security = preg_match('/^\d{8}[a-zA-Z]{1}\d{3}$/', $value);
                if ($is_social_security) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }

                $oneOrMoreSS = $this->pseudonymizeSocialSecurity($value, 2, 6, 5);
                $is_licence_plate = preg_match('/^[a-zA-Z]{3}\d{4}$/', $value);
                if ($is_licence_plate) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                
                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if($this->countLicenceParts === 0 
                    && preg_match('/^[a-zA-Z]{1,3}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }elseif(
                    $this->countLicenceParts > 0 
                    && preg_match('/^[a-zA-Z]{1,3}$/', $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ){
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [$oneOrMoreSS, 0];
                }
                
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if ($this->countLicenceParts === 1 
                    && (!preg_match('/^[a-zA-Z]{2}$/', $value) 
                        && !preg_match('/^\d{4}$/', $value)
                        && !$value_is_name
                        && !$value_is_firstname
                    )
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [$oneOrMoreSS, 0];
                }
                
                if (
                    $this->countLicenceParts === 1
                    && ((preg_match('/^[a-zA-Z]{2}$/', $value) && preg_match('/^[a-zA-Z]{1}$/', $this->licencePlateParts[0]))
                        || (preg_match('/^\d{4}$/', $value) && preg_match('/^[a-zA-Z]{3}$/', $this->licencePlateParts[0]))
                    )
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                
                if (
                    $this->countLicenceParts === 2
                    && preg_match('/^\d{4}$/', $value)
                ) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
        
                return [$oneOrMoreSS, $this->countLicenceParts];
            case "belgique":
                $is_social_security = preg_match('/^\d{2}\.\d{2}\.\d{2}-\d{3}\.\d{2}$/', $value);
                if ($is_social_security) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }

                $is_licence_plate = preg_match('/^\d{1}-[a-zA-Z]{3}-\d{3}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }

                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0 
                    && preg_match('/^\d{1}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts - 1];
                }
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countLicenceParts === 1 
                    && $value !== "-"
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && $value === "-"
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
                if (
                    $this->countLicenceParts >= 2
                    && $this->countLicenceParts < 5
                ) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
        
                return [0, $this->countLicenceParts];
            case "espagne":
                $is_social_security = preg_match('/^\d{' . 12 . '}$/', $value);
                if ($is_social_security) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }
                $oneOrMoreSS = $this->pseudonymizeSocialSecurity($value, 2, 8, 3);
                $is_licence_plate = preg_match('/^\d{4}[a-zA-Z]{3}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                
                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0 
                    && preg_match('/^\d{4}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts - 1];
                }
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countLicenceParts === 1 
                    && !preg_match('/^[a-zA-Z]{3}$/', $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [$oneOrMoreSS, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && preg_match('/^[a-zA-Z]{3}$/', $value))
                {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
        
                return [$oneOrMoreSS, $this->countLicenceParts];
            case "etats unis":
                if (preg_match('/^\d{2,3}\-\d{2}\-\d{3,4}$/', $value) 
                    || preg_match('/^\d{' . 9 . '}$/', $value)
                ) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }
                
                return [0, $this->pseudonymizeUSLicencePlate($value)];
            case "grèce":
                $is_social_security = preg_match('/^\d{11}$/', $value);
                if ($is_social_security) {
                    $this->socialSecurityParts[] = $value;
                    $this->countSSParts = 1;
                    return [0, 0];
                }

                $is_licence_plate = preg_match('/^[a-zA-Z]{3}\d{4}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }

                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0 
                    && preg_match('/^[a-zA-Z]{3}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts - 1];
                }
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countLicenceParts === 1 
                    && !preg_match('/^\d{4}$/', $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && preg_match('/^\d{4}$/', $value)
                )
                {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
                return [0, 0];
            case "hongrie":
                if (preg_match('/^\d{' . 9 . '}$/', $value)) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }
                
                $oneOrMoreSS = $this->pseudonymizeSocialSecurity($value, 3, 3, 3);
                $is_licence_plate = preg_match('/^[a-zA-Z]{3}\-\d{3}$/', $value) || preg_match('/^[a-zA-Z]{2}\-[a-zA-Z]{2}\d{3}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                
                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0 
                    && (
                        preg_match('/^[a-zA-Z]{2,3}$/', $value) 
                        || preg_match('/^[a-zA-Z]{2}\-[a-zA-Z]{2}$/', $value)
                    )
                    && $value !== $this->pseudonymized_name
                    && $value !== $this->pseudonymized_firstname
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts - 1];
                }
                // remettre countLicenceParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countLicenceParts === 1 
                    && ($value !== "-" && !preg_match('/^\d{3}$/', $value))
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [$oneOrMoreSS, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && ($value === "-" || preg_match('/^\d{3}$/', $value)))
                {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }
                if ($this->countLicenceParts >= 2 && $this->countLicenceParts < 4) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [$oneOrMoreSS, $this->countLicenceParts-1];
                }

                return [$oneOrMoreSS, $this->countLicenceParts];
            case "italie":
                if(preg_match('/^[a-zA-Z]{6}\d{2}[a-zA-Z]{1}\d{2}[a-zA-Z]{1}\d{3}[a-zA-Z]{1}$/', $value)) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }

                $first_match = '/^[a-zA-Z]{3}$/';
                $second_match = '/^\d{2}[a-zA-Z]{1}\d{2}$/';
                if ($this->countSSParts === 0 && preg_match($first_match, $value)) {
                    $this->countSSParts++;
                    $this->socialSecurityParts[] = $value;
                    return [$this->countSSParts - 1, 0];
                }
                // remettre countSSParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
                if (
                    $this->countSSParts === 1 
                    && !preg_match($first_match, $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countSSParts = 0;
                    $this->socialSecurityParts = array_slice($this->socialSecurityParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countSSParts === 1
                    && preg_match($first_match, $value)
                ) {
                    $this->countSSParts++;
                    $this->socialSecurityParts[] = $value;
                    return [$this->countSSParts - 1, 0];
                }
                if (
                    $this->countSSParts === 2
                    && !preg_match($second_match, $value)
                ) {
                    $this->countSSParts = 0;
                    $this->socialSecurityParts = array_slice($this->socialSecurityParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countSSParts === 2
                    && preg_match($second_match, $value)
                ) {
                    $this->countSSParts++;
                    $this->socialSecurityParts[] = $value;
                    return [$this->countSSParts - 1, 0];
                }
                if ($this->countSSParts === 3) {
                    $this->countSSParts++;
                    $this->socialSecurityParts[] = $value;
                    return [$this->countSSParts - 1, 0];
                }

                $is_licence_plate = preg_match('/^[a-zA-Z]{2}\d{3}[a-zA-Z]{2}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }

                if(
                    $this->countLicenceParts === 0 
                    && preg_match('/^[a-zA-Z]{2}$/', $value)
                    && $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts - 1];
                }
                if (
                    $this->countLicenceParts === 1 
                    && !preg_match('/^\d{3}$/', $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && preg_match('/^\d{3}$/', $value)
                ) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
                if ($this->countLicenceParts === 2) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
                
                return [0, $this->countLicenceParts];
            case "slovaquie":
                if(preg_match('/^\d{6}\/\d{3,4}$/', $value) || preg_match('/^\d{9,10}$/', $value)) {
                    $this->socialSecurityParts[] = $value;
                    return [true, 0];
                }

                $is_licence_plate = preg_match('/^[a-zA-Z]{2}\d{3}[a-zA-Z]{2}$/', $value);
                if ($is_licence_plate) {
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }

                $value_is_not_the_last_text = $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text'] !== $value;
                if(
                    $this->countLicenceParts === 0 
                    && preg_match('/^[a-zA-Z]{2}$/', $value)
                    && $value_is_not_the_last_text
                ){
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts - 1];
                }
                if (
                    $this->countLicenceParts === 1 
                    && !preg_match('/^\d{3}$/', $value)
                    && !$value_is_name
                    && !$value_is_firstname
                ) {
                    $this->countLicenceParts = 0;
                    $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
                    $this->new_texts = array_slice($this->new_texts, 0, -1);
                    return [0, 0];
                }
                if (
                    $this->countLicenceParts === 1
                    && preg_match('/^\d{3}$/', $value)
                ) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }
                if ($this->countLicenceParts === 2) {
                    $this->countLicenceParts++;
                    $this->licencePlateParts[] = $value;
                    return [0, $this->countLicenceParts-1];
                }

                return [0, $this->countLicenceParts];
        }

        return [$this->countSSParts, $this->countLicenceParts];
    }

    private function pseudonymizeSocialSecurity(
        string &$value, 
        int $firstPartLength, 
        int $secondPartLength, 
        int $partsCount
    ): int {

        if ($this->countSSParts === 0 && preg_match('/^\d{' . $firstPartLength . '}$/', $value)) {
            $this->countSSParts++;
            $this->socialSecurityParts[] = $value;
            return $this->countSSParts - 1;
        }

        // remettre countSSParts à 0 si jamais c'est à 1 mais le prochain n'est pas un nombre contenant 2 chiffres
        if ($this->countSSParts === 1 && !preg_match('/^\d{' . $secondPartLength . '}$/', $value)) {
            $this->countSSParts = 0;
            $this->socialSecurityParts = array_slice($this->socialSecurityParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return $this->countSSParts - 1;
        }
        if (
            $this->countSSParts === 1
            && preg_match('/^\d{' . $secondPartLength . '}$/', $value)
        ) {
            $this->countSSParts++;
            $this->socialSecurityParts[] = $value;
            return $this->countSSParts - 1;
        }
        if (
            $this->countSSParts >= 2
            && $this->countSSParts < $partsCount
        ) {
            $this->countSSParts++;
            $this->socialSecurityParts[] = $value;
            return $this->countSSParts - 1;
        }

        return $this->countSSParts;
    }

    private function pseudonymizeUSLicencePlate(string $value): int {
        if (preg_match('/^\d{6}$/',$value)) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        $value_is_name = in_array($value, $this->splited_name);
        $value_is_firstname = in_array($value, $this->splited_firstname);
        // cas n°1
        $first_match =  '/^\d{1}[a-zA-Z]{3}\d{3}$/';
        $is_licence_plate = preg_match($first_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if ($this->countLicenceParts === 0 
            && preg_match('/^\d{1}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 1;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if ($this->countLicenceParts === 1 && !preg_match('/^[a-zA-Z]{3}$/', $value)) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && preg_match('/^[a-zA-Z]{3}$/', $value)
            && $this->usLicencePlateCase === 1
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if ($this->countLicenceParts === 2 && $this->usLicencePlateCase === 1) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°2
        $second_match =  '/^\d{4}[a-zA-Z]{3}$/';
        $is_licence_plate = preg_match($second_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^\d{4}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 2;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && !preg_match('/^[a-zA-Z]{3}$/', $value)
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && preg_match('/^[a-zA-Z]{3}$/', $value)
            && $this->usLicencePlateCase === 2
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°3
        $third_match =  '/^[a-zA-Z]{3}\-\d{3,4}$/';
        $is_licence_plate = preg_match($third_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{3}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 3;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && $value !== "-"
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && $value === "-"
            && $this->usLicencePlateCase === 3
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if ($this->countLicenceParts === 2
            && $this->usLicencePlateCase === 3
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°4
        $fourth_match =  '/^[a-zA-Z]{2}\-\d{5}$/';
        $is_licence_plate = preg_match($fourth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{2}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 4;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && $value !== "-"
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && $value === "-"
            && $this->usLicencePlateCase === 4
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if ($this->countLicenceParts === 2
            && $this->usLicencePlateCase === 4
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°5
        $fifth_match =  '/^\d{1}[a-zA-Z]{2}\d{4}$/';
        $is_licence_plate = preg_match($fifth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^\d{1}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 5;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && !preg_match('/^[a-zA-Z]{2}$/', $value)
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && preg_match('/^[a-zA-Z]{2}$/', $value)
            && $this->usLicencePlateCase === 5
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if ($this->countLicenceParts === 2
            && $this->usLicencePlateCase === 5
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°6
        $sixth_match =  '/^[a-zA-Z]{3}\-\d{2}[a-zA-Z]{1}$/';
        $is_licence_plate = preg_match($sixth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{3}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 6;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && $value !== "-"
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && $value === "-"
            && $this->usLicencePlateCase === 6
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if (
            $this->countLicenceParts >= 2 
            && $this->countLicenceParts < 4
            && $this->usLicencePlateCase === 6
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°7  
        $seventh_match =  '/^[a-zA-Z]{3}\-[a-zA-Z]{1}\d{2}$/';
        $is_licence_plate = preg_match($seventh_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{3}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 7;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && $value !== "-"
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && $value === "-"
            && $this->usLicencePlateCase === 7
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if (
            $this->countLicenceParts >= 2 
            && $this->countLicenceParts < 4
            && $this->usLicencePlateCase === 7
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°8 
        $eighth_match =  '/^[a-zA-Z]{1}\d{2}\-[a-zA-Z]{3}$/';
        $is_licence_plate = preg_match($eighth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{1}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 8;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && !preg_match('/\d{2}/', $value)
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && preg_match('/\d{2}/', $value)
            && $this->usLicencePlateCase === 8
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if (
            $this->countLicenceParts >= 2 
            && $this->countLicenceParts < 4
            && $this->usLicencePlateCase === 8
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°9 
        $ninth_match =  '/^\d{3}\-[a-zA-Z]{3}$/';
        $is_licence_plate = preg_match($ninth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^\d{3}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 9;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && $value !== "-"
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && $value === "-"
            && $this->usLicencePlateCase === 9
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if (
            $this->countLicenceParts === 2
            && $this->usLicencePlateCase === 9
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        // cas n°10
        $tenth_match =  '/^[a-zA-Z]{2}\d{3}[a-zA-Z]{2}$/';
        $is_licence_plate = preg_match($tenth_match, $value);
        if ($is_licence_plate) {
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        if (
            $this->countLicenceParts === 0 
            && preg_match('/^[a-zA-Z]{2}$/', $value)
            && $value !== $this->text_with_coordinates[count($this->text_with_coordinates)-1]['text']
        ) {
            $this->usLicencePlateCase = 10;
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        
        if (
            $this->countLicenceParts === 1 
            && !preg_match('/\d{3}/', $value)
            && !$value_is_name
            && !$value_is_firstname
        ) {
            $this->countLicenceParts = 0;
            $this->licencePlateParts = array_slice($this->licencePlateParts, 0, -1);
            $this->new_texts = array_slice($this->new_texts, 0, -1);
            return 0;
        }
        if (
            $this->countLicenceParts === 1
            && preg_match('/\d{3}/', $value)
            && $this->usLicencePlateCase === 10
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }
        if (
            $this->countLicenceParts === 2
            && $this->usLicencePlateCase === 10
        ) {
            $this->countLicenceParts++;
            $this->licencePlateParts[] = $value;
            return $this->countLicenceParts - 1;
        }

        return $this->countLicenceParts;
    }

    private function pseudonymizeName(
        string &$modified_text, 
        array &$item, 
        string $pseudonymized_value,
        bool $is_firstname = false,
        bool $is_demander = false
    ): string {
        $array_of_value = $is_firstname ? $this->splited_firstname : $this->splited_name;
        if($is_demander) {
            $array_of_value = $is_firstname ? $this->splited_demander_firstname : $this->splited_demander_name;
        }

        for ($i = 0; $i < count($array_of_value); $i++) {
            if ($i == 0) {
                $modified_text = $this->getModifiedTextFromName($array_of_value[$i], $modified_text, $item, $pseudonymized_value);
                if(!$is_firstname && $modified_text === $pseudonymized_value) {
                    $this->name_is_pseudonymized = true;
                }
            } else {               
                $modified_text = $this->getModifiedTextFromName(
                    $array_of_value[$i], 
                    $modified_text, 
                    $item, 
                    ($this->name_is_pseudonymized || $is_firstname ? " " : $pseudonymized_value), 
                    $is_firstname
                );
            }
        }
        
        return $modified_text;
    }

    /**
     * Pseudonymise le nom et prénom prennant en compte la casse
     */
    private function getModifiedTextFromName(
        string $name,
        string &$modified_text,
        array $item,
        string $pseudonymized_name,
        bool $is_firstname = false
    ): string {
        // s'assurer de pseudonymiser le nom si c'est en majuscule dans l'image
        $pattern = '/[^.,!?;:"\(){}\[\]<>@#$%^&*_\-+=|\\/~`]/';
        if (preg_match($pattern, $item["text"])) {
            $name_from_image = substr(
                $item['text'],
                strpos($name, $item["text"]),
                strlen($name)
            );
            
            if ($name_from_image && strtoupper($name_from_image) === $name_from_image) {
                $name = strtoupper($name);
            }
        }

        if($is_firstname) {
            if(
                $modified_text!=""
                && strpos(strtolower($modified_text), strtolower($name)) !== false
            ){
                $modified_text = str_replace(strtolower($name), " ", strtolower($modified_text));
            }elseif(strpos(strtolower($item['text']), strtolower($name)) !== false){
                $modified_text = str_replace(strtolower($name), " ", strtolower($item['text']));
            }

            return $modified_text;
        }

        // pseudonymiser le nom même s'il y a des différences par rapport aux accents ou autres
        $modified_text = $this->replaceNameWithEncoding(
            $name, $modified_text !== "" 
                ? $modified_text 
                : $item["text"], 
            $pseudonymized_name
        );

        return $modified_text;
    }

    /**
     * Prendre en compte les encodages UTF-8 lors de la pseudonymisation des noms
     * En effet il peut arriver que certains noms soient avec des accents soit dans le PJ soit dans la demande
     * Si on ne normalise pas, les deux valeurs à comparer ne seront pas les mêmes donc la pseudonymisation
     * ne va pas fonctionner
     */
    private function replaceNameWithEncoding(string $name, string $from, string $pseudonymized_name): string {
        $normalized_name = transliterator_transliterate(self::ENCODING, $name);
        $normalized_text = transliterator_transliterate(self::ENCODING, $from);
        $name_value_is_similar_to_values_inside_splited_name = $this->oneOfNamePartsIsSimilarToNameFromImage($normalized_text);
        
        // Si jamais la valeur de $from n'est pas du tout un nom, on retourne directement
        if(
            (!in_array($from, $this->splited_name) && !$name_value_is_similar_to_values_inside_splited_name) 
            && strtolower($normalized_name) !== strtolower($normalized_text)
        ) {
            return $from;
        }
        
        if($name_value_is_similar_to_values_inside_splited_name){
            return str_replace($normalized_text, $pseudonymized_name, $normalized_text);
        }
        return str_replace(strtolower($normalized_name), $pseudonymized_name, strtolower($normalized_text));
    }

    /**
     * Vérifie si une partie du nom est similaire à une partie du nom dans l'image
     * Ceci survient dans le cas où Tesseract ou Paddle n'arrive pas à bien récupérer le nom mais modifie un peu la valeur
     * Par exemple : Ralaibetarafina devient Palaibetarafina
     */
    private function oneOfNamePartsIsSimilarToNameFromImage(string $normalized_text): bool {
        $name_value_is_similar_to_values_inside_splited_name = false;
        foreach($this->splited_name as $name_value){
            similar_text(strtolower($name_value), strtolower($normalized_text), $similarity_percent);
            
            if($similarity_percent >= 90){
                $name_value_is_similar_to_values_inside_splited_name = true;
                break;
            }
        }

        return $name_value_is_similar_to_values_inside_splited_name;
    }

    private function pseudonymizeBankName(string &$text): string {
        $splited_bank_name = explode(" ", $this->values_to_modify["bank"]);
        foreach($splited_bank_name as $bank_name) {
            if(strlen($bank_name) === strlen($text) 
                && strtolower($bank_name) === strtolower($text)
            ) {
                $text = str_replace(strtolower($bank_name), pseudonymizeBankName($bank_name), strtolower($text));
            }
        }

        return $text;
    }

    /**
     * Pseudonymiser la rue
     * Il peut arriver que la rue contienne plusieurs mots comme : N°4 CITE
     * Donc, il faut tout cacher
     */
    private function pseudonymizeStreet(string &$modified_text): string {
        $normalized_modified_text = str_replace(',', '', $modified_text);      
        if(!in_array(strtolower($normalized_modified_text), $this->splited_street)){
            return $modified_text;
        }
        
        foreach($this->splited_street as $street) {
            if(strlen($street) !== strlen($normalized_modified_text)
                || strtolower($street) !== strtolower($normalized_modified_text)
            ){
                continue;
            }
            
            $modified_text = str_replace(
                strtoupper($normalized_modified_text) === $normalized_modified_text ? strtoupper($normalized_modified_text) : $normalized_modified_text, 
                "   ", 
                $modified_text
            );
            
        }

        return $modified_text;
    }

    /**
     * Le RIB et l'IBAN sont souvent séparés par des espaces ou d'autres caractères.
     * Cette fonction permet de pseudonymiser les parties du RIB et de l'IBAN
     */
    private function pseudonymizeSeparatedRib(string $text, string $part = ""): string {
        $iban_parts = $part === "first" ? $this->firstiban_parts : (
            $part === "last" ? $this->lastiban_parts : $this->iban_parts);
        
        // pseudonymiser la première partie de l'IBAN
        if(str_contains(strtolower($text), strtolower($iban_parts[0])) && strlen($text) === strlen($iban_parts[0])) {
            $pseudo_first_part = substr($iban_parts[0], 0, 2) . "**";
            return str_replace($iban_parts[0], $pseudo_first_part, $text);
        }

        $pseudonymizableIbanLength = count($iban_parts) - 1;
        
        for ($count = 1; $count < $pseudonymizableIbanLength; $count++) {
            
            if(!str_contains(strtolower($text), strtolower($iban_parts[$count]))) {
                continue;
            }

            // Vérifier si la longueur du texte correspond à la longueur de la partie du RIB
            // pour éviter de remplacer des parties qui ne sont pas IBAN
            if(strlen($text) !== strlen($iban_parts[$count])) {
                continue;
            }

            $fourMinusLastPartLength = 4 - strlen($iban_parts[count($iban_parts) - 1]);
            
            if ($count == $pseudonymizableIbanLength-1 && strlen($iban_parts[count($iban_parts) - 1]) < 4) {
                $text = str_repeat("*", 4 - $fourMinusLastPartLength) . substr($iban_parts[$count], 4-$fourMinusLastPartLength);
            } else {
                $text = str_replace($iban_parts[$count], str_repeat("*", strlen($iban_parts[$count])), $text);
            }
        } 
        
        $pseudonymizableRibLength = 3;
        $rib_parts = $part === "first" ? $this->firstrib_parts : (
            $part === "last" ? $this->lastrib_parts : $this->rib_parts);
        for ($count = 0; $count < $pseudonymizableRibLength; $count++) {
            $isSimilar = findThirdPartOfRibSimilarity($text, $rib_parts[$count]);
            if(!str_contains(strtolower($text), strtolower($rib_parts[$count]))
                && !$isSimilar
            ) {
                continue;
            }

            // Vérifier si la longueur du texte correspond à la longueur de la partie du RIB
            // pour éviter de remplacer des parties qui ne sont pas IBAN
            if(strlen($text) !== strlen($rib_parts[$count])) {
                continue;
            }
            
            if ($count == $pseudonymizableRibLength-1) {
                $text = str_repeat("*", strlen($rib_parts[$count])-2) . substr($rib_parts[$count], -2);
            } else {
                $text = str_replace($rib_parts[$count], str_repeat("*", strlen($rib_parts[$count])), $text);
            }
        }

        return $text;
    }

    private function createImageFromCoordinates(string $path): void {
        $splited_original_path = explode("/", $path);
        $original_image_name_with_ext = $splited_original_path[count($splited_original_path)-1];
        $original_image_ext = explode(".", $original_image_name_with_ext)[1];
        // Charger l'image d'origine
        if($original_image_ext === "jpeg" || $original_image_ext === "jpg") {
            $image = imagecreatefromjpeg($path);
        } else {
            $image = imagecreatefrompng($path);
        }

        // Couleurs
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        // Police
        $font = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "assets" . DIRECTORY_SEPARATOR. 'fonts' . DIRECTORY_SEPARATOR . 'champagne-limousine.ttf';
        
        foreach ($this->text_with_coordinates as $item) {
            $text = $item['text'];
            $x1 = $item['x1'];
            $y1 = $item['y1'];
            $x2 = $item['x2'];
            $y2 = $item['y2'];

            $box_width = $x2 - $x1;
            $box_height = $y2 - $y1;
            $font_size = $this->findBestFontSize($font, $text, $box_width, $box_height);
            // Effacer la zone d'origine pour réécrire
            imagefilledrectangle($image, $item['x1'], $item['y1'], $item['x2'], $item['y2'], 
                (in_array($item["text"], $this->socialSecurityParts) || in_array($item["text"], $this->licencePlateParts)) 
                    ? $black 
                    : $white
            );

            // Ajouter un léger décalage en Y pour ne pas que les textes se superposent mal
            $y_offset = $item['y2'] - 2;

            // Réécrire le texte pseudonymisé à la même position
            if(!in_array($item["text"], $this->socialSecurityParts) && !in_array($item["text"], $this->licencePlateParts)) {
                imagettftext($image, $font_size, 0, $item['x1'], $y_offset, $black, $font, $item['text']);
            }
        }
        // supprimer le tableau pour libérer de la mémoire
        unset($this->text_with_coordinates);
        
        // Sauvegarder dans un nouveau fichier
        $outputDirectory = "documents/pseudo";
        $destinationPath = $this->getPseudonymizedImagePath($outputDirectory);

        imagejpeg($image, $destinationPath);

        $this->new_image_path = $destinationPath;
        
        // sauvegarder chacun des nouveaux chemins d'images dans un tableau
        if(count($this->arrayPaths) > 0) {
            $this->new_image_paths[] = $this->new_image_path;
        }
        // Libérer la mémoire
        imagedestroy($image);
    }

    /*
     * récupère l'url de l'image pseudonymisé
     */
    public function getNewImagePath(): string
    {
        if(count($this->new_image_paths) > 0) {
            return $this->mergeImages();
        }

        return $this->new_image_path;
    }

    /**
     * fusionne les images puis retourne le chemin de l'image fusionnée
     */
    private function mergeImages(): string {
        
        $merged_heigth = 0;
        $max_width = 0;
        $image_resources = [];
        
        foreach ($this->new_image_paths as $img) {
            $im = imagecreatefromjpeg($img);
            $image_resources[] = $im;
            $merged_heigth += imagesy($im);
            $max_width = max($max_width, imagesx($im));
        }

        // Creer une image blanche
        $merged_image = imagecreatetruecolor($max_width, $merged_heigth);

        // fusionner les images
        $y_offset = 0;
        foreach ($image_resources as $im) {
            imagecopy($merged_image, $im, 0, $y_offset, 0, 0, imagesx($im), imagesy($im));
            $y_offset += imagesy($im);
        }

        // sauvegarder l'image fusionnée
        $outputDirectory = "documents/pseudo";
        $destinationPath = $this->getPseudonymizedImagePath($outputDirectory);
        if(file_exists($destinationPath)) {
            unlink($destinationPath);
        }
        
        imagejpeg($merged_image, $destinationPath);
        imagedestroy($merged_image);

        foreach ($image_resources as $im) {
            imagedestroy($im);
        }

        // supprimer les images intermédiaires
        for($file_count=1; $file_count < count($this->new_image_paths); $file_count++) {
            if(file_exists($this->new_image_paths[$file_count])) {
                unlink($this->new_image_paths[$file_count]);
            }

            // supprimer le 1er image non pseudonymisée
            if(file_exists($this->arrayPaths[0])) {
                unlink($this->arrayPaths[0]);
            }
            // supprimer les images non pseudonymisées restantes
            if(file_exists($this->arrayPaths[$file_count])) {
                unlink($this->arrayPaths[$file_count]);
            }
        }

        return $destinationPath;
    }

    private function findBestFontSize(string $font, string $text, int $maxWidth, int $maxHeight): int {
        if (trim($text) === '') {
            return 10;
        }

        $size = 1;
        $maxSize = 20;

        while ($size <= $maxSize) {
            $bbox = imagettfbbox($size, 0, $font, $text);
            $width = abs($bbox[2] - $bbox[0]);
            $height = abs($bbox[7] - $bbox[1]);

            if ($width > $maxWidth || $height > $maxHeight) {
                return max(1, $size - 1);
            }

            $size++;
        }

        return $maxSize;
    }

    private function getPseudonymizedImagePath(string $outputDirectory): string {
        // retourner le chemin du premier image si images ont été créées à partir du pdf
        // on va utiliser ce nom pour le nom du fichier fusionné
        if(count($this->arrayPaths) > 0 && count($this->arrayPaths) === count($this->new_image_paths)) {
            return $this->new_image_paths[0];
        } 

        $path = $this->countLoop > 0 ? $this->arrayPaths[$this->countLoop-1] : $this->path;
        $originalFilename = pathinfo($path, PATHINFO_FILENAME);
        $extension = pathinfo($path, PATHINFO_EXTENSION);    
        $pseudoFilename = $originalFilename . '_pseudo.' . $extension;
    
        return rtrim($outputDirectory, '/') . '/' . $pseudoFilename;
    }
}
