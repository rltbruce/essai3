<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord Bareme kilometrique
 * @author Faniry
 * @version 2.2.0
 *
 */   
class Historiqueconnexion extends CI_Controller
{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 2.2.0
     */
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('Login_logs');
    }
    function story_connexion(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'historiqueConnexion';
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
            //$data['date_conx'] = $this->Login_logs->getAllRows(); 
            $today = date('d/m/Y');  // Date d'aujourd'hui
            $data['date_conx'] = $this->Login_logs->get_logs_by_date($today); 
                $this->load->view('dashboard/historiqueConnexion', $data);
        }else{
                        
            redirect('users/login');

        }  

        
    }
    public function fetch_logs_by_date() {
        if ($this->input->method() === 'post') {
            $date = $this->input->post('date');  // Récupère la date envoyée par AJAX

            // Récupérer les logs pour la date donnée
            $logs = $this->Login_logs->get_logs_by_date($date);

            // Retourner les résultats sous forme de JSON
            echo json_encode($logs);
        }
    }
    

} 