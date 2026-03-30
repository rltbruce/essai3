<?php
namespace App\Traits\Utils;

trait LangUtils {    
    protected string $country = "";

    protected array $languages = [
        "etats unis" => "en",
        "états unis" => "en",
        "france" => "fr",
        "allemagne" => "de",
        "espagne" => "es",
        "grèce" => "el",
        "grece" => "el",
        "hongrie" => "hu",
        "italie" => "it",
        "pays bas" => "nl",
        "pologne" => "pl",
        "portugal" => "pt",
        "roumanie" => "ro",
        "république tchèque" => "cs"
    ];
}