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
     
class Accolades extends CI_Controller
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
     * Une affichage regroupé par le bénéfiaire et filtré par le code étude
     * Mettre à jour les lignes séléctionnées en statut "Payé" suivi d'envoi emaiil de notification au bénéficaire
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Acollade" pourle traitement de paiement et de saisie de la date de paiement
     * @author Elia, Bruce
     * @version 1.1.3, 1.1.4
     */
    public function accolade($page = 1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $users;

            if ($this->input->post('payment_status') == 'paid') {
                if (isset($_POST) && ! empty($_POST)) {
                    // Envoyer un email au b?n?ficiare quand il est pay?
                    $this->load->library('email');
                    $config = array(
                        'protocol' => 'smtp',
                        'smtp_host' => 'ssl://smtp.ionos.fr',
                        'smtp_port' => 465,
                        'smtp_user' => 'noreply@pharmaspecific.com',
                        'smtp_pass' => 'Noreply321!',
                        'mailtype' => 'text',
                        'charset' => 'utf-8',
                        'wordwrap' => 'TRUE',
                        'wrapchars' => 100,
                        'send_multipart' => 'TRUE',
                        'header' => 'Content-type:text/html'
                    );
                    $this->email->initialize($config);
                    $this->email->set_newline("\r\n");

                    $message = utf8_encode(trans('hello') ) . ", ";
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= trans('msg_email_payer');

                    $ListIddemande = $this->input->post("ListIddemande");

                    $idDemande = explode(",", $ListIddemande);
                    // echo 'liste =='. $ListIddemande;
                    foreach ($idDemande as $i => $key) {
                        $i > 0;
                        $id = $key;
                        $dates = new DateTime('now');
                        $resultNow = $dates->format('Y-m-d H:i:s');
                        $dateTreatment = date("d/m/Y");
                        $payerComment = $this->input->post('payerComment_' . $id);
                        $date_reelle_paiement = $this->input->post('date_reelle_paiement_' . $id);
                        //$detail_modif = "Statut <b>" . trans('VALIDATED_LABO')  . "</b>" . trans('changeto')  . "<b>" . trans('PAID')  . "</b><br>";
                        $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'VALIDATED_LABO',
                            'newVal'=>'PAID'
                        ));
                        $datas = array(
                            'id_user' => $users['id'],
                            'id_demande' => $id,
                            'mail' => $users['email'],
                            'pseudo' => $users['name'],
                            'prenom' => $users['username'],
                            'action' => 'ACCEPT_REMB_REQUEST',
                            'date_modif' => $resultNow,
                            'role' => $users['role'],
                            'ip' => $this->getClientIpServer(),
                            'payerComment' => $payerComment,
                            'detail_modif'   => json_encode($modifierCurrent)
                        );
                        $this->Audittrail->insertData($datas);
                        // $dateTreatment, $payerComment,$forLaboComment,$dateReellePaiement
                        $this->demande->pay($id, $dateTreatment, $payerComment, "",$date_reelle_paiement, $users['id']);

                        $infopayer = $this->demande->getById($id);
                        $email_patient = $infopayer->emailPaiement;
                        // $Patient = $this->config->item('copy_email');//************ pour test $etude->laboEmail;

                        $message .= "\r\n";
                        $message .= trans('num_demand')  . ": " . $id;
                        $message .= "\r\n";
                        $message .= utf8_encode(trans('study') ) . ": " . $infopayer->codeEtude;
                        $message .= "\r\n";
                        $message .= utf8_encode(trans('mdate_visit') ) . trans($infopayer->date);
                        $message .= "\r\n";
                        $message .= trans('nature_of_expense')  . ": " . trans($infopayer->nature) ;
                        $message .= "\r\n";
                        $message .= trans('cout')  . ": " . $infopayer->cout;
                        $message .= "\r\n";
                        $message .= trans('num_fact')  . ": " . trans($infopayer->numero_cheque) . "  " . trans($infopayer->payerComment);
                        $message .= "\r\n";
                        $message .= trans('date_reelle_paiement')  . ": " . $infopayer->date_reelle_paiement;
                        $message .= "\r\n";
                    }
                    $message .= "\r\n";
                    $message .= trans('mail_inscription4') ;

                    $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                    $this->email->to($email_patient);

                    $this->email->cc('formulairepatient2@pharmaspecific.fr', 'Webmaster Pharmaspecific');
                    $this->email->subject(trans('sujet_msg') );
                    $this->email->message($message);

                    if (! $this->email->send()) {
                        $status_msg = array(
                            'msg' => trans('echec_mail')  . $this->email->print_debugger()
                        );
                        $this->session->set_flashdata('status_msg', $status_msg);
                    } else {
                        $status_msg = array(
                            "msg" => "|" . trans('email_payer') 
                        );
                        $this->session->set_flashdata('status_msg', $status_msg);
                    }
                    $this->email->clear();
                }
            }

            // lister les accolade
            $etudeall = $this->etude->getAllEtudesRembourseByDevise();
            $codeEtude = 0;
            if (!empty($etudeall)) {
                $codeEtude = $etudeall[0]['id'];
            }
            if (isset($_POST) && ! empty($_POST)) {
                $codeEtude = $_POST["codeEtude"];
            }
            
            

            /* fiche 165 */
            // ✅ Pagination 100 par 100
            $perPage = 100;
            $page = (int)$page;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $perPage;

            $isPseudoRole = (
                $data['user']['role'] == 'administratorpseudo' ||
                $data['user']['role'] == 'validatorpseudo' ||
                $data['user']['role'] == 'checkerpseudo'
            );

            if ($isPseudoRole) {
                $data["validated_labo_demands"] = $this->demandePseudo->getacollade("VALIDATED_LABO", $codeEtude, $perPage, $offset);
                $total = $this->demandePseudo->countAcollade("VALIDATED_LABO", $codeEtude);
            } else {
                $data["validated_labo_demands"] = $this->demande->getacollade("VALIDATED_LABO", $codeEtude, $perPage, $offset);
                $total = $this->demande->countAcollade("VALIDATED_LABO", $codeEtude);
            }

            
            $data["active_page"] = 'acollade';
            $data["etudes"] = $etudeall;
            $data["etude_Encours"] = $codeEtude;

            /* fiche 165 */
            // ✅ Données pagination à la vue
            $data["page"] = $page;
            $data["perPage"] = $perPage;
            $data["total"] = $total;
            $data["totalPages"] = (int) ceil($total / $perPage);

            $data['is_allowed_to_pay'] = in_array($users['role'], ['administrator', 'administratorpseudo', 'validator', 'validatorpseudo']);
            // Load the view
            $this->load->view('dashboard/acollade', $data);
        }else{
            redirect('users/login');
        }
    } 
    /**
    
     * @return String $ipaddress : adresse Ip de l'utlisateur connecté
     * @author Smartellia
     * @version 1.0.0
     */
    public function getClientIpServer()
    {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if (isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }   
   
}