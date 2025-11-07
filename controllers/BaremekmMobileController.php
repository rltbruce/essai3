<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord Bareme kilometrique
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */   
class BaremekmMobileController extends CI_Controller
{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('baremekmcoefficientMobile_model');
    }    
   
    /**
    * GET bareme kilometrique par chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function getbaremkmByIdAnnee(){            
            
        $json = json_decode(file_get_contents('php://input'), true);
		$bareme = $this->baremekmcoefficientMobile_model->getbaremkmByIdAnnee($json['id_baremekmcv'],$json['annee']);
        echo json_encode($bareme); 
    }

} 