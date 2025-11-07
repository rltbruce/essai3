<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe pour le LanguageSwitcher'  : importation du GESRP, des Etudes
 * Les codes d'importations sont modifier à la specification de la demande
 * ATTENTION : NE PAS LANCER les methodes sans avoir vérifier le traitement à affectuer
 * Seul l'administrateur de la base de données pourra acceder à ces traitements
 * @author PharmaSpecific
 * @Version 1.1.3
 */
class LanguageSwitcher extends CI_Controller
{
    /**
     *  Construteur de la classe LanguageSwitcher
     *  Chargement de tous les models utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    public function __Construct()
    {
        parent::__construct();
    }
    
    /**
     *  Récuperation de tous les langue
     *  @author Bruce
     *  @version 1.0
     */
    public function switchLang()
    {
        $language = $this->input->get('language');
       // $language = "fr" === $language ? "french" : "english";
        
        switch ($language) {
            case 'fr': 
                $language = "french";
                break;
            case 'en':
                $language = "english";
                break;
            case 'esp':
                $language = "espagnol";
                break;
	        case 'nl':
                $language = "neerlandais";
                break;
            case 'al':
                $language = 'allemand';
                break;
            case 'po':
                $language = 'portugais';
                break;
            case 'it':
                $language = 'italien';
                break;
            case 'pl':
                $language = 'polonais';
                break;
            case 'ho':
                $language = 'hongrois';
                break;
            case 'ro':
                $language = 'roumain';
                break;
            case 'tc':
                $language = 'tcheque';
                break;  
            case 'gr':
                $language = 'grec';
                break;
        }
        $this->session->set_userdata('site_lang', $language);
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    /**
     *  Récuperation de tous les langue avec le choix de devise
     *  @author Bruce
     *  @version 1.0
     */
    public function switchDevise()
    {
        $devise= $this->input->get('devise');
        // $language = "fr" === $language ? "french" : "english";
        $idDevise = '1';
        $language = "french";
        switch ($devise) {
            case 'Euros':
                $language = "french";
                $idDevise = '1';
                break;
            case 'Zloty':
                $language = "english";
                $idDevise = '2';
                break;
            case 'Forint':
                $language = "english";
                $idDevise = '3';
                break;
            case 'Dollars':
                $language = "english";
                $idDevise = '4';
                break;
            case 'Ron':
                $language = "roumain";
                $idDevise = '5';
                break;
            
        }
        //echo "id devise ".$idDevise;
        $this->session->set_userdata('devise', $devise);
        $this->session->set_userdata('iddevise', $idDevise);
        $this->session->set_userdata('site_lang', $language);
        redirect($_SERVER['HTTP_REFERER']);
    }
}