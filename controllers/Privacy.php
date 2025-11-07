<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Une classe des Privacy
 * @author Bruce
 * @version 1.1.4
 *
 */
class Privacy extends CI_Controller {
    /**
     *  Construteur de la classe Privacy
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - role de l'utilisateur,
     *  @author Bruce
     *  @version 1.1.4
     */
    public function __Construct()
    {
        parent::__construct();
    }
    
    /**
     *  Affichage page d'accuielle
     *  @author Bruce
     *  @version 1.1.4
     */
	public function index()
	{
        $this->load->view("privacy");
    }
}