<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des utilisateurs PRS Mobile
 * @author Bruce
 * @version 1.1.4
 *
 */
class SeleniumController extends CI_Controller {

    /**
     *  Construteur de la classe Utilisateurs
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - role de l'utilisateur,
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        
        parent::__construct();	
        $this->load->model('seleniumModel');			
    }
	   
	
    /**
     *  Récuperation utilisateur par Id
     *  @author Bruce
     *  @version 1.1.4
     */
	public function getUserByMail() {

		/*$dataGet = json_decode(file_get_contents('php://input'), true);
		
		$user = $this->katalonModel->getUserByMail($dataGet['email']);
		
		echo json_encode($user);*/

        $key1 = isset($_POST['email']) ? $_POST['email'] : null;

        // Process the data
        if ($key1 !== null) {

            $user = $this->seleniumModel->getUserByMail($key1);
            echo json_encode($user);
            
        } else {
            
            echo "Invalid or missing data.";
        }
    	
	}

    /**
     *  Récuperation etudes
     *  @author Bruce
     *  @version 1.1.4
     */
	public function getNatureInKatalon() {

		$dataGet = json_decode(file_get_contents('php://input'), true);
		
		$etude = $this->katalonModel->getNatureInKatalon();
		
		echo json_encode($etude);
    	
	}
    /**
     *  Récuperation max numero demande
     *  @author Bruce
     *  @version 1.1.4
     */
	public function getMaxNumDemande() {

		$dataGet = json_decode(file_get_contents('php://input'), true);
		
		$demande = $this->katalonModel->getMaxNumDemande($dataGet['email']);
		
		echo json_encode($demande);
    	
	}
	
}