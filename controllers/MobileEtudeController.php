<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des Etudes PRS
 * @author Bruce
 * @version 1.1.4
 *
 */
class MobileEtudeController extends CI_Controller {
    /**
     *  Construteur de la classe Etudes
     *  Chargement de tous les models
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        
        parent::__construct();        
        $this->load->model('etudeModel');  			
    }
    /**
     *  Récuperation de tous les études
     *  @author Bruce
     *  @version 1.1.4
     */
    public function getAllEtude(){
		$response = $this->etudeModel->getAllEtude();
       
        $res=array(
            'data'=>$response
            );
		echo json_encode($response);
	}
    /**
     *  Récuperation de tous les études par devise
     *  @author Bruce
     *  @version 1.1.4
     */
    public function getAllEtudeDevise(){
        $json = json_decode(file_get_contents('php://input'), true);
		$response = $this->etudeModel->getetudeByDevise($json['devise']);
       
		echo json_encode($response);
	}
	
}