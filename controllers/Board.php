<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe du tableau de bord Bareme kilometrique
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Board extends CI_Controller {
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('client');
        $this->load->model('Audittrail');
        $this->demande_status = array(
            'NEW' => 'nouvelle',
            'CHECKED' => 'vérifiée',
            'VALIDATED_PS' => 'vérifiée par PHARMASPECIFIC',
            'PENDING_LABO' => 'à envoyer au labo',
            'VALIDATED_LABO' => 'validée par le LABO',
            'PAID' => 'remboursée',
            'REJECTED' => 'refusée',
        );

        $this->rib_status = array(
            'first_demand' => 'Première demande',
            'new_rib' => 'Nouveau RIB',
            'returning_patient' => 'Déjà fait une demande auparavant',
            'returning_tier' => 'Déjà fait une demande auparavant'
        );
    }
    /**
    * GET index
    * @author Bruce
    * @version 1.1.3
    */
    public function index()
    {
        /* D1: Rafraichir la page après 20min d'inactivité ! A activer ultérieurement - by frederic */
        $sec = 1200 ; //Soit 20minutes.
        //header( "Refresh:$sec; url=https://remboursement.pharmaspecific.com/dashboard", true, 303);
        //POUR TEST
        //header( "Refresh:$sec; url=http://localhost/remboursement/dashboard", true, 303);
        /* Fin D1 */ 
        if (!$this->session->userdata('isUserLoggedIn')) {
            redirect("users/login", 'refresh');  
        }

        //Rediriger en fonction du type d'utilisateur
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        
        $this->load->view('acc-board');
    
    }

}