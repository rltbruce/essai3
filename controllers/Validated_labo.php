<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

// Import the core class of PhpSpreadsheet
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Import the Xlsx writer class
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;   
     
class Validated_labo extends CI_Controller
{
    
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande, gendre -role - type - status de l'utilisateur,
     *  Maximun de ligne page de pagination
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('demande');
        $this->load->model('demandePseudo');
        $this->load->model('etude');
        $this->load->model('user');        
        $this->load->model('Audittrail');
        $this->load->helper('pseudonymization_helper');

        $this->limit_page = 5000;
    }
    /**
    * Affiche toutes les demandes  en status "A rembourser" pour les utlisateur de Pharmaspecific
     * Affiche toutes les demandes "A rembourser"concerné par le labratoire connecté
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "A rembourser"
     * @author Elia
     * @version 1.1.3
     */
    public function validated_labo($page = 1)
    {
        $this->_bulk_treat_demands("PAID", "", "validated_labo/validated_labo");
        if (isset($_POST) && ! empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'ValidÃ©e par le LABO');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'ValidÃ©e par le LABO');
            }
        }
        $this->_show_results("validated_labo_demands", "VALIDATED_LABO", "validated_labo", $page, '1');
    }
    
    /**
     * Trace les traitements sur la demande
     * @param string $validate_status 
     * @param String_ $pending_status
     * @param String_ $redirect_to
     * @return 
     * @author Smartellia
     * @version 1.0
     */
    public function _bulk_treat_demands($validate_status, $pending_status, $redirect_to)
    {
        if ($this->input->post("clicked_button") == "validate" && $this->input->post("checkbox") != "") {

            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'VALIDATE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                    // 'description' => $detail_modif,
                    // 'verificatorComment' => $_POST['verificatorComment'],
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_validate($this->input->post("checkbox"), $validate_status);
            redirect($redirect_to); // Use of redirect here to avoid showing the filter icon on the dashboard after submitting
        } else if ($this->input->post("clicked_button") == "reject" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'REFUSE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                    // 'description' => $detail_modif,
                    // 'verificatorComment' => $_POST['verificatorComment'],
                );
                $this->Audittrail->insertData($datas);
            }
            $this->demande->bulk_validate($this->input->post("checkbox"), "REJECTED");
            redirect($redirect_to);
        } else if ($this->input->post("clicked_button") == "pending" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'UPDATE_MASSE_WAITING_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_pending($this->input->post("checkbox"), $pending_status);
            redirect($redirect_to);
        } else if (in_array($this->input->post("clicked_button"), [
            "validate",
            "reject",
            "pending"
        ]) && $this->input->post("checkbox") == "") {
            redirect($redirect_to);
        }
    }
   /**
     * Affiche les lignes de demandes par status paramétre en entrée sur le tableau de bord
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $active_page : nom de la page active
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $nolimit : le nombre de ligne maximum par paginnation
     * @author Elia
     * @version 1.1.3
     */
    public function _show_results($demands, $status, $active_page, $page, $nolimit)
    {
        if ($this->session->userdata('isUserLoggedIn')) { // - Si l'utilisateur est connectÃ© -//

            // - Récupérer tous les informations à propos de l'utilisateur -//
            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $getUser;
            $limit = $this->limit_page;
            if ($nolimit == '1') {
                $limit = 0;
            }
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;

            // si page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours� et le connct� n'est pas un administrateur
            if (in_array($active_page, [
                "pending_labo",
                "validated_labo",
                "rejected",
                "paid"
            ]) && $data['user']['role'] != "administrator" && $data['user']['role'] != "administratorpseudo") {

                // si l'utilisateur est verificateur ou validateur et les page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours�
                if (($data['user']['role'] == "checker" || $data['user']['role'] == "validator" || $data['user']['role'] == "checkerpseudo" || $data['user']['role'] == "validatorpseudo") && in_array($active_page, [
                    "checked",
                    "pending_labo",
                    "rejected",
                    "validated_labo",
                    "paid"
                ])) {

                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    $datatofilter = array(

                        'conditions' => array(
                            'statut' => $status
                        ),
                        'limit' => $limit,
                        'start' => $page
                    );
                    if ($getUser['role'] == "checkerpseudo"  || $data['user']['role'] == "validatorpseudo") { 
                        $data[$demands] = $this->demandePseudo->getRows($datatofilter);
                    }else{
                        $data[$demands] = $this->demande->getRows($datatofilter);                        
                    }
                    // $data[$demands] = $this->_gather_results($demands, $status,$page);//- Récupérer tous les demandes selon le statut -//
                } else { // sinon l'ulisateur est alors laboratoire
                    if ($data['user']['role'] == "labo")
                    {
                        $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                        $listId = array();
                        foreach ($etudeId as $valId) {
                            $listId[] = $valId['id'];
                            // echo "id etude ====".$valId['id'];
                        }
                        $nbtotalpage = $this->demande->get_count_demands_for_labo($listId, $status);
                        $totalMontant = $this->demande->get_totalmontant_demands_for_labo($listId, $status);
                        $data[$demands] = $this->_gather_results_for_labo($demands, $status, $data['user']['email'], $page); // - Récupérer les demandes selon le statut envoy� au labo -//
                    }
                }
            } else {

                
                    if (in_array($active_page, [
                        "acollade"
                    ])) {
                        $datatofilter = array(

                            'conditions' => array(
                                'statut' => $status
                            )
                        );
                    } else {
                        $datatofilter = array(

                            'conditions' => array(
                                'statut' => $status
                            ),
                            'limit' => $limit,
                            'start' => $page
                        );
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    // echo "ato izy==" .$nbtotalpage;
                if ($getUser['role'] == "administratorpseudo") { 
                    //echo pseudonymizeName("name", "fisrt");
                    $data[$demands] = $this->demandePseudo->getRows($datatofilter);
                }else{                    
                    $data[$demands] = $this->demande->getRows($datatofilter);
                }

                $data["all_demands"] = $this->demande->getRows($datatofilter);
            }

            $data["active_page"] = $active_page;

            if ($limit > 0) {
                $nbpage = ceil($nbtotalpage / $limit);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $limit) {
                $fin = $nbtotalpage;
            }
            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $limit) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => "",
                'limit' => $limit
            );

            // Load the view
            $this->load->view('dashboard/' . $active_page, $data);
        } else {
            redirect('users/login');
        }
    }

    
    /**
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $laboEmail : liste des emails des ARCs
     * @param number $page : le numéro de la page de pagination en cours
     * @return : Uniquement pour le tableau de bord du laboratoire  : Affiche les lignes de demandes en statut paramétré en entrée
     * @author Elia 
     * @version 1.1.3
     */
    public function _gather_results_for_labo($demands, $status, $laboEmail, $page = 1)
    {
        $etudeId = $this->etude->getAllEtudeByMail($laboEmail);
        $listId = array();
        foreach ($etudeId as $valId) {
            $listId[] = $valId['id'];
            // echo "*****id etude ====".$valId['id'];
        }
        $data[$demands] = $this->demande->getByMultipleIdEtude($listId, $status, $page, $this->limit_page, '');

        return $data[$demands];
    }
}