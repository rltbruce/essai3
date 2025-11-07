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
     
class Toutes extends CI_Controller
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
     * Affiche toutes les demandes  pour les utlisateurs de Pharmaspecific
     * Affiche toutes les demandes concernées par le laboratoire
     * Filtrer la liste des demandes affichées selon le critères de recherche et la page de paginnation en cours (La recherche s'effectue au niveau de la base de données)
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Toutes"
     * @author Elia, Bruce
     * @version 1.1.3
     */
    public function demands($page = 1)
    {
        if ($this->session->userdata('isUserLoggedIn')){
            $data['user'] = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            // exporter tous_les_demandes()
            if (isset($_POST) && ! empty($_POST)) {
                if (isset($_POST["Idstatut"])) {
                    if ($_POST["Idstatut"] == 'export') {
                        $this->tous_les_demandes();
                    }
                }
            }
            $query = "";
            $searchGeneral=false;
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;
            // echo ' role ='.$data['user']['role'];

            /**
             * ********************INTERFACE LABO*******************************
             */
            
            if ($data['user']['role'] == 'labo') { // si labo est connect�
                $status = "";
                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $data["etudes"]=$etudeId;
                $etude_Encours=0;
                if (count($etudeId)!=0) {
                    $etude_Encours=$data["etudes"][0]['id'];
                }
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                $etude = $this->etude->checkEtudeByMailEtude($data['user']['email'],$etude_Encours);
                $listIdEtude=[];
                if (count($etude)!=0) {
                    $listIdEtude[0]=$etude_Encours;
                }
                $listId = array();
                foreach ($etudeId as $valId) {
                    $listId[] = $valId['id'];
                }
                $query = "";
                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        $page = 1;
                        if ($query != "") {
                            $searchGeneral=true;
                        }
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                    } 
                   /* $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId, $status, $query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId, $status, $query);*/
                   if ($searchGeneral==true) { 
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId, $status, $query);
                        $nbtotalpage = $this->demande->get_count_demands_search_labo($listId, $status, $query);
                    }else{
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listIdEtude, $status, $query);
                        $nbtotalpage = $this->demande->get_count_demands_search_labo($listIdEtude, $status, $query);
                    }
                    if ($query != "") {
                        if ($searchGeneral==true) {
                            $data['all_the_demands'] = $this->demande->getSearchLabo($listId, $query, $status, $page, $this->limit_page);
                        }else{
                            $data['all_the_demands'] = $this->demande->getSearchLabo($listIdEtude, $query, $status, $page, $this->limit_page);
                        }
                    }else{

                        $demandeInfo2 = $this->_gather_results_for_laboWithEtude("all_the_demands", $status, $data['user']['email'], $page,$etude_Encours);
                        $data["all_the_demands"] = $demandeInfo2;
                    }
                } else {
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listIdEtude, $status, $query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listIdEtude, $status, $query);
                    $demandeInfo2 = $this->_gather_results_for_laboWithEtude("all_the_demands", $status, $data['user']['email'], $page,$etude_Encours);
                    $data["all_the_demands"] = $demandeInfo2;
                }
            } // fin labo
            /**
             * *********************FIN LABO***************************************
             */
            else {
                $data["etudes"] = $this->etude->getAllEtudes();
                $etude_Encours=$data["etudes"][0]['id'];
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                $con['returnType'] = 'count';
                $nbtotalpage = $this->demande->getAllRows($con);

                // Define $data['demandes'] whether a search query exists or not
                $query = "";

                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        if ($query != "") {
                            $searchGeneral=true;
                        }
                        unset($_POST['myInput']);
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                        unset($_GET['query']);
                    }
                    if ($query != "") {
                        if ($searchGeneral==true) {
                            
                            $nbtotalpage = $this->demande->getAllSearch($query, '', '', 'count');
                            $totalMontant = $this->demande->get_totalmontant_demands($query, 0);
                            if ($data['user']['role'] == 'administratorpseudo' || $data['user']['role'] == 'validatorpseudo' || $data['user']['role'] == 'checkerpseudo') {
                                
                                if ($nbtotalpage < $this->limit_page) {
                                    $data["all_the_demands"] = $this->demandePseudo->getAllSearch($query, $page, $nbtotalpage, '');
                                } else {
                                    $data["all_the_demands"] = $this->demandePseudo->getAllSearch($query, $page, $this->limit_page, '');
                                }
                            }else{
                                if ($nbtotalpage < $this->limit_page) {
                                    $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $nbtotalpage, '');
                                } else {
                                    $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $this->limit_page, '');
                                }
                            }
                        }else{
                            $nbtotalpage = $this->demande->getAllSearchWithEtude($query, '', '', 'count',$etude_Encours);
                            $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                            if ($data['user']['role'] == 'administratorpseudo' || $data['user']['role'] == 'validatorpseudo' || $data['user']['role'] == 'checkerpseudo') {
                                
                                if ($nbtotalpage < $this->limit_page) {
                                    $data["all_the_demands"] = $this->demandePseudo->getAllSearchWithEtude($query, $page, $nbtotalpage, '',$etude_Encours);
                                } else {
                                    $data["all_the_demands"] = $this->demandePseudo->getAllSearchWithEtude($query, $page, $this->limit_page, '',$etude_Encours);
                                }
                            }else{
                                
                                if ($nbtotalpage < $this->limit_page) {
                                    $data["all_the_demands"] = $this->demande->getAllSearchWithEtude($query, $page, $nbtotalpage, '',$etude_Encours);
                                } else {
                                    $data["all_the_demands"] = $this->demande->getAllSearchWithEtude($query, $page, $this->limit_page, '',$etude_Encours);
                                }
                            }
                        }
                    } else {
                       
                        $datatoPage = array(
                            'conditions' => array(),
                            'limit' => $this->limit_page,
                            'start' => $page
                        );
                        $con['returnType'] = 'count';
                        $nbtotalpage = $this->demande->getAllRowsWithEtude($con,$etude_Encours);
                        $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                        if ($data['user']['role'] == 'administratorpseudo' || $data['user']['role'] == 'validatorpseudo' || $data['user']['role'] == 'checkerpseudo') {
                            $data["all_the_demands"] = $this->demandePseudo->getAllRowsWithEtude($datatoPage,$etude_Encours);
                        }else{
                            $data["all_the_demands"] = $this->demande->getAllRowsWithEtude($datatoPage,$etude_Encours);
                        }
                    }
                } else {
                    // echo "query none==".$query;
                    // echo "****page = ".$page;
                    $datatoPage = array(

                        'conditions' => array(),
                        'limit' => $this->limit_page,
                        'start' => $page
                    );
                    $con['returnType'] = 'count';
                    $nbtotalpage = $this->demande->getAllRowsWithEtude($con,$etude_Encours);
                    $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                    if ($data['user']['role'] == 'administratorpseudo' || $data['user']['role'] == 'validatorpseudo' || $data['user']['role'] == 'checkerpseudo') {
                        $data["all_the_demands"] = $this->demandePseudo->getAllSearchWithEtude('', $page, $this->limit_page, '',$etude_Encours);                    
                    }else{
                        $data["all_the_demands"] = $this->demande->getAllSearchWithEtude('', $page, $this->limit_page, '',$etude_Encours);                    
                    }
                    /*$nbtotalpage = $this->demande->getAllRows($con);
                    $totalMontant = $this->demande->get_totalmontant_demands($query, 0);
                    // $data["all_the_demands"] = $this->demande->getAllRows($datatoPage);
                    $data["all_the_demands"] = $this->demande->getAllSearch('', $page, $this->limit_page, '');*/
                    // echo "****nbtotalpage = ".$nbtotalpage;
                }
            }

            $data["active_page"] = "demands";

            if ($this->limit_page > 0) {
                $nbpage = ceil($nbtotalpage / $this->limit_page);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $this->limit_page) {
                $fin = $nbtotalpage;
            }

            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $nbtotalpage) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
            );
            $data["etude_Encours"] = $etude_Encours;
            $this->load->view('dashboard/demands', $data);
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
     * @author Bruce 
     * @version 1.1.3
     */
    public function _gather_results_for_laboWithEtude($demands, $status, $laboEmail, $page = 1,$idEtude)
    {
        $etude = $this->etude->checkEtudeByMailEtude($laboEmail,$idEtude);
        $listId=[];
        if (count($etude)!=0) {                            
            $listId[0]=$idEtude;
        }
        $data[$demands] = $this->demande->getByMultipleIdEtude($listId, $status, $page, $this->limit_page, '');

        return $data[$demands];
    }
}