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
class Baremekm extends CI_Controller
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
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('baremekmcv_model');
        $this->load->model('baremekmcoefficient_model');
    }
    /**
    * Affichage nombre de cheveau: onglet Baremekm/Nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function baremekmcv($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
			$cv = $this->baremekmcv_model->findAll();
            $data['baremekmcv'] = $cv;
            //Redirection vers page de modification mot de passe si mot de passe expirée
			$dateModifPwd = $data['user']['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d'); 
			/*if ($dateNow > $dateModifPwd) {				
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                $this->load->view('dashboard/baremekmcv', $data);
			//}
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Creation nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function createbaremekmcv(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;;
            
            // DEBUT TRAITEMENT DE MISE A JOUR**************************
            if(isset($_POST["formSubmit"]))
            { 
                $dataAdd = array(
                    'nombre_cheveaux' => $this->input->post('nombre_cheveaux'),
                    'description' => $this->input->post('description')
                );
                $dataId = $this->baremekmcv_model->add($dataAdd);
                redirect('baremekm/baremekmcv');
            }
            
            $this->load->view('dashboard/createbaremekmcv', $data);
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Modification nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function editbaremekmcv($id = 0){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
			$cv = $this->baremekmcv_model->findById($id);
            $data['baremekmcv'] = $cv;
            
            // DEBUT TRAITEMENT DE MISE A JOUR**************************
            if(isset($_POST["formSubmit"]))
            { 
                $dataUpdate = array(
                    'nombre_cheveaux' => $this->input->post('nombre_cheveaux'),
                    'description' => $this->input->post('description')
                );
                $dataUp = $this->baremekmcv_model->update($id,$dataUpdate);
                redirect('baremekm/baremekmcv');
            }
            
            $this->load->view('dashboard/editbaremekmcv', $data);
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Suppression nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function supprimerbaremekmcv($id = 0){
        if ($this->session->userdata('isUserLoggedIn')) {
			$cv = $this->baremekmcv_model->delete($id);
            redirect('baremekm/baremekmcv');
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Check doublon dans l'insertion nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function checkDoublonInsertioncv(){
            
            $nombre_cheveaux=strtolower($this->input->post('nombre_cheveaux'));
            $nbr_cv=str_replace(" ","",$nombre_cheveaux);
			$cv = $this->baremekmcv_model->checkDoublonInsertion($nbr_cv);
        echo json_encode($cv); 
    }
    /**
    * Check doublon pendant la modification nombre de chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function checkDoublonModificationcv(){
            $nombre_cheveaux= strtolower($this->input->post('nombre_cheveaux'));
            $nbr_cv=str_replace(" ","",$nombre_cheveaux);
            $id=$this->input->post('id');
			$cv = $this->baremekmcv_model->checkDoublonModification($nbr_cv,$id);
        echo json_encode($cv); 
    }

    
    /**
    * Affichage coefficient onglet Baremekm/Coefficient
    * @author Bruce
    * @version 1.1.3
    */

    function baremekmcoefficient($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
			$coefficient = $this->baremekmcoefficient_model->findAll();
            $data['baremekmcoefficient'] = $coefficient;
            //Redirection vers page de modification mot de passe si mot de passe expirée
			$dateModifPwd = $data['user']['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d'); 
			/*if ($dateNow > $dateModifPwd) {				
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                $this->load->view('dashboard/baremekmcoefficient', $data);
			//}
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Creation coefficient
    * @author Bruce
    * @version 1.1.3
    */

    function createbaremekmcoefficient(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
			$nombre_cheveaux = $this->baremekmcv_model->findAll();
            $data['nombre_cheveaux'] = $nombre_cheveaux;
            
            // DEBUT TRAITEMENT DE MISE A JOUR**************************
            if(isset($_POST["formSubmit"]))
            { 
                $dataAdd = array(
                    'id_baremekmcv' => $this->input->post('nombre_cheveaux'),
                    'km_5000' => $this->input->post('km_5000'),
                    'km_5000_addition' => $this->input->post('km_5000_addition'),
                    'km_5000_20000' => $this->input->post('km_5000_20000'),
                    'km_5000_20000_addition' => $this->input->post('km_5000_20000_addition'),
                    'km_20000' => $this->input->post('km_20000'),
                    'km_20000_addition' => $this->input->post('km_20000_addition'),
                    'annee' => $this->input->post('annee')
                );
                $dataId = $this->baremekmcoefficient_model->add($dataAdd);
                redirect('baremekm/baremekmcoefficient');
            }
            
            $this->load->view('dashboard/createbaremekmcoefficient', $data);
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Modification nombre de cheveau
    * @author Bruce
    * @version 1.1.3
    */

    function editbaremekmcoefficient($id = 0){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'baremekm';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
			$coefficient = $this->baremekmcoefficient_model->findById($id);
            $data['baremekmcoefficient'] = $coefficient;
			$nombre_cheveaux = $this->baremekmcv_model->findAll();
            $data['nombre_cheveaux'] = $nombre_cheveaux;
            
            // DEBUT TRAITEMENT DE MISE A JOUR**************************
            if(isset($_POST["formSubmit"]))
            { 
                $dataUpdate = array(
                    'id_baremekmcv' => $this->input->post('nombre_cheveaux'),
                    'km_5000' => $this->input->post('km_5000'),
                    'km_5000_addition' => $this->input->post('km_5000_addition'),
                    'km_5000_20000' => $this->input->post('km_5000_20000'),
                    'km_5000_20000_addition' => $this->input->post('km_5000_20000_addition'),
                    'km_20000' => $this->input->post('km_20000'),
                    'km_20000_addition' => $this->input->post('km_20000_addition'),
                    'annee' => $this->input->post('annee')
                );
                $dataUp = $this->baremekmcoefficient_model->update($id,$dataUpdate);
                redirect('baremekm/baremekmcoefficient');
            }
            
            $this->load->view('dashboard/editbaremekmcoefficient', $data);
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Suppression nombre de cheveau
    * @author Bruce
    * @version 1.1.3
    */

    function supprimerbaremekmcoefficient($id = 0){
        if ($this->session->userdata('isUserLoggedIn')) {
			$coefficient = $this->baremekmcoefficient_model->delete($id);
            redirect('baremekm/baremekmcoefficient');
        }else{
                        
            redirect('users/login');

        }  
    }
    /**
    * Check doublon dans l'insertion coefficient
    * @author Bruce
    * @version 1.1.3
    */

    function checkDoublonInsertioncoefficient(){
            $nombre_cheveaux=strtolower($this->input->post('nombre_cheveaux'));
            $annee=strtolower($this->input->post('annee'));
			$coefficient = $this->baremekmcoefficient_model->checkDoublonInsertion($nombre_cheveaux,$annee);
        echo json_encode($coefficient); 
    }
    /**
    * Check doublon pendant la modification coefficient
    * @author Bruce
    * @version 1.1.3
    */

    function checkDoublonModificationcoefficient(){
            $nombre_cheveaux= strtolower($this->input->post('nombre_cheveaux'));
            $annee=$this->input->post('annee');
            $id=$this->input->post('id');
			$coefficient = $this->baremekmcoefficient_model->checkDoublonModification($nombre_cheveaux,$annee,$id);
        echo json_encode($coefficient); 
    }
    /**
    * GET bareme kilometrique par chevaux
    * @author Bruce
    * @version 1.1.3
    */

    function getbaremekmCoefficientBycv(){
            
            $id_baremekmcv=$this->input->post('id_baremekmcv');
            $annee=$this->input->post('annee');
			$bareme = $this->baremekmcoefficient_model->getbaremekmCoefficientBycv($id_baremekmcv,$annee);
        echo json_encode($bareme); 
    }

} 