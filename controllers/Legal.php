<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Legal extends CI_Controller {
    /**
     *  Construteur de la classe Legal
     *  Chargement de tous les models utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    
    public function __Construct()
    {
        parent::__construct();
    }
    
    /**
     *  Affichage page d'accuielle
     *  @author Bruce
     *  @version 1.0
     */
	public function index()
	{
        $this->load->view("legal");
    }
}