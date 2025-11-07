<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require FCPATH . 'vendor/autoload.php';
use Kunnu\Dropbox;
use Kunnu\Dropbox\DropboxApp;
use Kunnu\Dropbox\DropboxFile;
use Kunnu\Dropbox\Exceptions\DropboxClientException;

/**
 * Une classe de la fiche de demande
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Demandes extends CI_Controller {
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande- statut du RIB,
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('historiqueRelance');
        $this->load->model('Audittrail');
        $this->load->model('visite');
        $this->load->model('nature');
		$this->load->model('etude');
		$this->load->model('StatP');
		$this->load->model('StatV');
		$this->load->model('devise');
		$this->data = array();
        $this->demande_status = array(
            'NEW'               =>  'nouvelle',
            'CORRECTED'         =>  'corrig&eacute;',
            'CHECKED'           =>  'v&eacute;rifi&eacute;e',
            'VALIDATED_PS'      =>  'valid&eacute;e par PHARMASPECIFIC',
            'PENDING_LABO' => 'A valider par le Labo',
            'VALIDATED_LABO' => 'valid&eacute;e par le Labo',
            'PAID'              =>  'pay&eacute;e',
            'REJECTED'          =>  'refus&eacute;e',
            'REJECTED_VERIF' => 'refusée par le vérificateur',
            'REJECTED_VALID' => 'refusée par le validateur',
            'REJECTED_ADMIN' => 'refusée par administrateur',
            'REJECTED_LABO' => 'refusée par le Labo',
        );
		
        $this->demande_action= array(
            'CHECK_REQUEST' => 'Validation demande',
            'VALIDATE_REQUEST' => 'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;',
            'REFUSE_REQUEST' => 'Refus demande',
            'MODIFY_NEW_REQUEST' => 'Modification demande',
            'SEND_LABO_REQUEST' => 'Envoi demande au responsable labo',
            'ACCEPT_REMB_REQUEST' => 'Accepte remboursement du demande client',
            'REFUSE_REMB_REQUEST' => 'Refus remboursement du demande client',
            'REFUSE_CHECKED_REQUEST' => 'Refus demande d&eacute;j&agrave;� v&eacute;rifi&eacute;',
            'REFUSE_AFTER_CHECKED_REQUEST' => 'Refus demande apr&egrave;s v&eacute;rification',
            'WAITING_REQUEST' => 'Modification demande &agrave;� "en attente"',
            'VALIDATE_MASSE_NEW_REQUEST' => 'Validation en masse des nouvelles demandes',
            'REFUSE_MASSE_NEW_REQUEST' => 'Refus en masse des nouvelles demandes',
            'UPDATE_MASSE_WAITING_REQUEST' => 'Mise &agrave;� jour en masse des demandes en statut "en attente"',
            'VALIDATE_LABO_REQUEST' => 'Validation demande par Labo',
            'REFUSE_LABO_REQUEST' => 'Refus demande par Labo',
            'FOR_LABO_COMMENT' => "Commentaire � l'attention du Labo",
            
        );
        
        $this->rib_status = array(
            'first_demand'      =>  trans('first_demand'),
	         'new_rib'           =>  trans('new_rib'),
	           'returning_patient' =>  trans('returning_patient'),
	           'returning_tier'    =>  trans('returning_tier')
        );
	
	    
        if(!$this->session->userdata('isUserLoggedIn')){
            redirect('users/login');
        } else {
            $this->data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            $this->data["nature"] = $this->nature->getAllNatures();
        }
    }
    /**
     *
     * @param
     * @return String $ipaddress : adresse Ip de l'utlisateur connecté
     * @author Smartellia
     * @version 1.0
     */
    public function getClientIpServer() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
    /**
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifiée
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @author Lalaina
     * @version 1.1.3
     */
    public function arr_compare1($arr1, $arr2){
        
        $arrs_diffs = array_diff($arr1, $arr2);
        $nature1 = $this->nature->getById($arr2['nature']);
        $nature2 = $nature1->code;
        /*var_dump($arrs_diffs);
         die();*/
        
        $donnee_modif = "";
      
        if($arr1['typePaiement'] !== $arr2['typePaiement']){
            $donnee_modif  .= "-".trans ('type_paiement')." <b>".$arr1['typePaiement']."</b> ".trans('changeto')." <b>".$arr2['typePaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['nomPaiement'] !== $arr2['nomPaiement']){
            $donnee_modif  .= "-".trans ('payment_name')." <b>".$arr1['nomPaiement']."</b> ".trans('changeto')." <b>".$arr2['nomPaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['adressePaiement'] !== $arr2['adressePaiement']){
            $donnee_modif  .= "-".trans ('payment_address')." <b>".$arr1['adressePaiement']."</b>" .trans('changeto')." <b>".$arr2['adressePaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['emailPaiement'] !== $arr2['emailPaiement']){
            $donnee_modif  .= "-".trans ('payment_email')." <b>".$arr1['emailPaiement']."</b>" .trans('changeto'). "<b>".$arr2['emailPaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['telephonePaiement'] !== $arr2['telephonePaiement']){
            $donnee_modif  .= "-".trans ('payment_phone')." <b>".$arr1['telephonePaiement']."</b>" .trans('changeto'). "<b>".$arr2['telephonePaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['ribPaiement'] !== $arr2['ribPaiement']){
            $donnee_modif  .= "- RIB <b>".$arr1['ribPaiement']."</b>" .trans('changeto')." <b>".$arr2['ribPaiement']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['nature'] !== $nature2){
            $donnee_modif  .= "-".trans ('nature_of_expense')." <b>".trans ($arr1['nature']) ." </b>" . trans('changeto')." <b>".trans($nature2)."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        
        if($arr1['date'] !== $arr2['date']){
            $donnee_modif  .= "-".trans ('date_visit')." <b>".$arr1['date']."</b>" .trans('changeto')." <b>".$arr2['date']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        if($arr1['cout'] !== $arr2['cout']){
            $donnee_modif  .= "-".trans ('total_cost_including_tax')." <b>".$arr1['cout']."</b>" .trans('changeto')." <b>".$arr2['cout']."</b><br>";
        }else{
            $donnee_modif .= "";
        }
        return $donnee_modif;
    }
    /**
     * @param number $id
     * Affiche toutes les informations de la demande concernée en statut "nouvelle" donc a verifer ou à refuser
     * Mettre à jour les informations de la demande concernée et son statut à vérifiée ou refusée suivi d'envoi d'email de notification 
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function verifier($id = 0) {
        
        $data = $this->data;
        
        $getDemande = $this->demande->getById($id);
        $data['demande'] = $getDemande;
        $cout_kmVP= $getDemande->cout_kmVP;
        $demandes_data = $this->Audittrail->getByDemande($id);
        $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['etude'] = $this->etude->getAllEtudes();
        // les infos sur les suivi des statut et comentaite 
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
        $verificateur ="";
        $editeur ="";
        $description ="";
        $date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
        $forLaboComment ="";//$getDemande->forLaboComment; // afficher le commentaire � l'attention dulabo ( code ER)
        
        foreach($demandes_data as $info){
            
            $id_demande = $info->id_demande;
            switch ($info->action) {
                
                case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom.' '.$info->nom;
                    $date_edit = $info->date_modif;
                    $description = $info->description;
                   
                    break;
                    
                case 'CHECK_REQUEST':
                        $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        
                        break;
            }
            
        }
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'editeur' => $editeur,
            'verificateur' => $verificateur,
            'description' => $description,
            'date_verification' => $date_verification,
            'date_edit' => $date_edit,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'forLaboComment' => $forLaboComment// ajout commentaire � l'attention du labo ( code ER)
        );
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        // ouvrir la page ficher de demande
        //$this->load->view('demandes/check', $data);
        
        //Si le demandeur est un tiers 06102021
        $con1['returnType'] = 'single';
        $con1['conditions'] = array(
            'id'=>$getDemande->id_user
        );
        $UserT = $this->user->getRows($con1); 
        $data['usr'] = $UserT;
        
        if( $this->session->userdata('iddevise')==1){
            // recuperer la valeur de la  session contenant le cout fixe du VP by Elia 25/08/2021
            if ($cout_kmVP > 0 ){
                
                $this->load->view('demandes/checkDevise', $data);
            }else{
                $this->load->view('demandes/check', $data);
            }
        }else{
            $this->load->view('demandes/checkDevise', $data);
            
        }
        
// DEBUT TRAITEMENT DE MISE A JOUR**************************
        if(isset($_POST["formSubmit"]))
        {
            $config = array(
                    'upload_path' => "./documents/",
                    'allowed_types' => "gif|jpg|png|jpeg|pdf",
                    'overwrite' => TRUE,
                    'max_size' => "8000000"
             );
            $this->load->library('upload', $config);
               
                // extraire l' initiale patient
            if ($this->input->post('nom') != ""){
                $nom = strip_tags($this->input->post('nom'));
            }
            if ($this->input->post('prenom') != ""){
                $prenom = strip_tags($this->input->post('prenom'));
            }
            $initialesPatient ="";
            if ($prenom != "" && $nom != ""){
                $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
            }
                // uploader le RIB
            if(!empty($_FILES["ribToDropboxPatient"]["name"]))
            {
                    $target_dir = "documents/rib/";
                    
                    $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                    $filename = "RIB_".$this->input->post('codeEtude')."_".$this->input->post('noCentre')."_".$initialesPatient."_".$this->input->post('noPatient'). "_" . date("Ymdhis"). "." . $file_extension;
                    $target_file = $target_dir . $filename;
                    
                    move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);
                    
                    $ribUpload = $filename;
                    
              }else{
                    $ribUpload = $getDemande->ribUpload;
              }
                
                // uploader la PJ
               if(!empty($_FILES["depenses_justificatif"]["name"]))
               {
                    $target_dir = "documents/";
                    
                    $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                    
                    $nomfichier = "PJ".$this->input->post('codeEtude')."_".$this->input->post('noCentre')."_".$initialesPatient."_".$this->input->post('noPatient'). "_" . date("Ymdhis"). "." . $file_extension;
                    
                    $target_file = $target_dir . $nomfichier;
                    
                    move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);
                    
                    $justificatif = $nomfichier;
                    
                  
               }else{
                    $justificatif = $getDemande->justificatif;
               }
                //conserver l'ancienne valeur
                // ajout code Etude, num patient, num centre, initiales patient pour conserver les anciens valeurs by Lalaina 24092021
                $arr_oldvalue = array(
                
                'noCentre'          => $getDemande->noCentre,
                'noPatient'         => $getDemande->noPatient ,
                'initialesPatient'  => $getDemande->initialesPatient,
                'codeEtude'         => $getDemande->codeEtude,
                'nom'               => $getDemande->nom,
                'prenom'            => $getDemande->prenom ,
                'typePaiement'      => $getDemande->typePaiement,
                'nomPaiement'       => $getDemande->nomPaiement,
                'adressePaiement'   => $getDemande->adressePaiement ,
                'emailPaiement'     => $getDemande->emailPaiement,
                'telephonePaiement' => $getDemande->telephonePaiement,
                'ribPaiement'       => $getDemande->ribPaiement,
                'nature'            => $getDemande->nature ,
                'date'              => $getDemande->date ,
                'cout'              => $getDemande->cout ,
                'ribUpload'         => $getDemande->ribUpload ,
                'justificatif'      => $getDemande->justificatif ,
               
               
                 );
                $accompagnateur =0;
                if (isset($_POST['accompagnateur'])){
                    $accompagnateur =1;
                }
                // liberer la valeur porst submit avant  de les envoyer aux parametre du model
                unset($_POST["formSubmit"]);
            
            
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
            
                $users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            
                 $datas = array(
                'id_user'      => $users['id'],
                'id_demande'   => $id,
                'mail'         => $users['email'],
                'pseudo'       => $users['name'],
				'prenom'       => $users['username'],
                'action'       => 'MODIFY_NEW_REQUEST',
                'date_modif'   => $resultNow,
                'role'         => $users['role'],
                'ip'           => $this->getClientIpServer(),
                'description'  => $this->arr_compare1($arr_oldvalue,$_POST),
                );
            
                // DEBUT TRAITMENT DEU STATISTIQUE D'ERREUR
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d');
                list($year, $month, $day) = explode("-", $resultNow);
                $i=0;
            
                $user_role = $users["role"];
                if(in_array($user_role, ["checker"])){// si l'utisateur connecte est un verificateur on va calculer le statistique
                    $con['returnType'] = 'single';
                    $con['conditions'] = array(
                    'id_patient'=>$users['id'],
                    'mois' => $month,
                    'annee' => $year,
                    );
                    $checkLogin= $this->StatP->getRows($con);
                    if($checkLogin){
                        $row = $this->db->get_where('stat_patient', array('id_patient' => $users['id'], 'mois' => $month, 'annee' => $year))->row();
                        $data = (array) $row ;
                        $iD = $data['id'] ;
                        $nb_demande = $data['nb_demande'] ;
                        $nb_corrige = $data['nb_corrige'] ;
                        if(empty($datas['description'])){
                            $nb_demande++;
                    
                        }else{
                            $nb_corrige++;
                            $nb_demande++;
                        }
               
                        $this->StatP->updateStatP($iD, $nb_demande, $nb_corrige);
                    }else{//else $checkLogin
                        if(empty($datas['description'])){
                            $datast = array(
                            'id_patient' => $users['id'],
                            'mois' => $month,
                            'annee' => $year,
                            'nb_demande'   => $i+1,
                            'nb_corrige'   => $i,
                            );
                        }else{
                            $datast = array(
                            'id_patient' => $users['id'],
                            'mois' => $month,
                            'annee' => $year,
                            'nb_corrige'   => $i+1,
                            'nb_demande'   => $i+1,
                            );
                        }
                        $this->StatP->insertStatP($datast);
                    }// fin $checkLogin
                }// fin traitement statistique
                
                //insertion de l'audit trail
                $this->Audittrail->insertData($datas);
                
                //accompagnateur  : la nature de d�pense est pour  l'accompgnateur (code de ER)
                $accompagnateur =0;
                if (isset($_POST['accompagnateur'])){
                    $accompagnateur =1;
                }
                
                // mise � jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif,$initialesPatient,"",$accompagnateur);
                
                // extraire l' initiale patient
                if ($this->input->post('nom') != ""){
                    $nom = strip_tags($this->input->post('nom_patient'));
                }
                if ($this->input->post('prenom') != ""){
                    $prenom = strip_tags($this->input->post('prenom_patient'));
                }
                $initialesPatient ="";
                if ($prenom != "" && $nom != ""){
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                // ajout code Etude, num patient, num centre, initiales patient pour �tre mis � jour by Lalaina 24092021
                $dataUpdate = array(
                    
                    'noCentre'          => $this->input->post('no_centre'),
                    'noPatient'         => $this->input->post('no_patient'),
                    //'initialesPatient'  => $this->input->post('initiale_patient'),
                    'idEtude'           => $this->input->post('code'),
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'nom'               => $this->input->post('nom_patient'),
                    'prenom'            => $this->input->post('prenom_patient'),
                    'initialesPatient'  => $initialesPatient,
                    'nomPaiement'       => $this->input->post('nomPaiement'),
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'nature'            => $this->input->post('nature'),
                    'date'              => $this->input->post('date'),
                    'cout'              => $this->input->post('cout'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    'nb_cv'             => $this->input->post('nb_cv'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                    'verificatorComment' =>$this->input->post('verificatorComment'),
                    'accompagnateur'    =>$accompagnateur,
                    'forLaboComment' =>$this->input->post('forLaboComment')//ajout commentaire � l'attention du labo (code de ER)
              );
                
                $this->demande->updateDemande($id, $dataUpdate);
                
                
                $LesModification = "";
               
                // CODE ETUDE
                if($this->input->post('ancien_code') === $this->input->post('code')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('study')." : <b>" .trans($this->input->post('ancien_code')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('code')) . "</b><br>";
                }
                // NUM CENTRE
                if($this->input->post('ancien_no_centre') === $this->input->post('no_centre')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_center')." : <b>" .trans($this->input->post('ancien_no_centre')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_centre')) . "</b><br>";
                }
                // NUM PATIENT
               /* if($this->input->post('ancien_initiale_patient') === $this->input->post('initiale_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_patient')." : <b>" .trans($this->input->post('ancien_initiale_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('initiale_patient')) . "</b><br>";
                }*/
                // NO PATIENT
                if($this->input->post('ancien_no_patient') === $this->input->post('no_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_patient')." : <b>" .trans($this->input->post('ancien_no_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_patient')) . "</b><br>";
                }
                // NOM PATIENT
                if($this->input->post('ancien_nom_patient') === $this->input->post('nom_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('name')." : <b>" .trans($this->input->post('ancien_nom_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nom_patient')) . "</b><br>";
                }
                // PRENOM PATIENT
                if($this->input->post('ancien_prenom_patient') === $this->input->post('prenom_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('firstname')." : <b>" .trans($this->input->post('ancien_prenom_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('prenom_patient')) . "</b><br>";
                }
                // TYPE de PAIEMENT
                if($this->input->post('ancien_typePaiement') === $this->input->post('typePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('type_paiement')." : <b>" .trans($this->input->post('ancien_typePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('typePaiement')) . "</b><br>";
                }
                // NOM de PAIEMENT
                if($this->input->post('ancien_nomPaiement') === $this->input->post('nomPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_name')." : <b>" .trans($this->input->post('ancien_nomPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ancien_nomPaiement')) . "</b><br>";
                }
                // TELEPHONE de PAIEMENT
                if($this->input->post('ancien_telephonePaiement') === $this->input->post('telephonePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_phone')." : <b>" .trans($this->input->post('ancien_telephonePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('telephonePaiement')) . "</b><br>";
                }
                
                // EMAIL de PAIEMENT
                if($this->input->post('ancien_emailPaiement') === $this->input->post('emailPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_email')." : <b>" .trans($this->input->post('ancien_emailPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('emailPaiement')) . "</b><br>";
                }
                // ADRESSE de PAIEMENT
                if($this->input->post('ancien_adressePaiement') === $this->input->post('typePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_address')." : <b>" .trans($this->input->post('ancien_adressePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('adressePaiement')) . "</b><br>";
                }
                
                // NATURE de DEPLACEMENT
                if($this->input->post('ancien_nature') === $this->input->post('nature')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('nature_of_expense')." : <b>" .trans($this->input->post('ancien_nature')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nature')) . "</b><br>";
                }
                
                // DATE de DEPLACEMENT
                if($this->input->post('ancien_date') === $this->input->post('date')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('date_visit')." : <b>" .trans($this->input->post('ancien_date')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('date')) . "</b><br>";
                }
                
                // COUT du DEPLACEMENT
                if($this->input->post('ancien_cout') === $this->input->post('cout')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('total_cost_including_tax')." : <b>" .trans($this->input->post('ancien_cout')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('cout')) . "</b><br>";
                }
                
                // LIEU DE DEPART
                if($this->input->post('ancien_lieu_depart') === $this->input->post('lieu_depart')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('lieu_depart')." : <b>" .trans($this->input->post('ancien_lieu_depart')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_depart')) . "</b><br>";
                }
                
                // LIEU D'ARRIVEE
                if($this->input->post('ancien_lieu_arrivee') === $this->input->post('lieu_arrivee')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('lieu_arrivee')." : <b>" .trans($this->input->post('ancien_lieu_arrivee')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_arrivee')) . "</b><br>";
                }
                
                
                // DISTANCE TRAJET
                if($this->input->post('ancien_distance_trajet') === $this->input->post('distance_trajet')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('distance_trajet')." : <b>" .trans($this->input->post('ancien_distance_trajet')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('distance_trajet')) . "</b><br>";
                }
                
                // NB CV
                if($this->input->post('ancien_nb_cv') === $this->input->post('nb_cv')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('choose_the_number_of_horses')." : <b>" .trans($this->input->post('ancien_nb_cv')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nb_cv')) . "</b><br>";
                }
                
                // NUMERO CHQ ou facture
                if($this->input->post('ancien_numero_cheque') === $this->input->post('numero_cheque')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_fact')." : <b>" .trans($this->input->post('ancien_numero_cheque')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('numero_cheque')) . "</b><br>";
                }
                // RIB DE PAIEMENT
                if($this->input->post('ancien_ribPaiement') === $this->input->post('ribPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_rib')." : <b>" .trans($this->input->post('ancien_ribPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ribPaiement')) . "</b><br>";
                }
                $dates       = new DateTime('now');
                $resultNow  = $dates->format('Y-m-d H:i:s');
                $users      = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                
                //Commentaire v&eacute;rificateur
                $verificatorComment =$this->input->post('verificatorComment');
                if($verificatorComment == "")
                {
                    $verificatorComment = "N/A";
                }
                //Commentaire� l'attention du labo
                $forLaboComment =$this->input->post('forLaboComment');
                if($forLaboComment == "")
                {
                    $forLaboComment = "N/A";
                }
                switch ($this->input->post('statut')) {
                    case 'verified':
                        $LesModification .= "Statut <b>" .trans('NEW'). " </b> " .trans('changeto'). " <b> " .trans('CHECKED'). "</b> <br>";
                        $datas = array(
                        'id_user'       => $users['id'],
                        'id_demande'    => $id,
                        'mail'          => $users['email'],
                        'pseudo'        => $users['name'],
                        'prenom'        => $users['username'],
                        'action'        => 'CHECK_REQUEST',
                        'date_modif'    => $resultNow,
                        'role'          => $users['role'],
                        'ip'            => $this->getClientIpServer(),
                        'description'   => $LesModification,
                        'verificatorComment'   => $verificatorComment,
                       
                            
                        );
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->verifyDemande1($id);
                        redirect('dashboard/checked');
                        break;
                    case 'refused':
                        $LesModification .= "Statut <b>" .trans('NEW'). " </b> " .trans('changeto'). " <b> " .trans('refused'). "</b> <br>";
                        $datas = array(
                        'id_user'               => $users['id'],
                        'id_demande'            => $id,
                        'mail'                  => $users['email'],
                        'pseudo'                => $users['name'],
                        'prenom'                => $users['username'],
                        'action'                => 'REFUSE_REQUEST',
                        'date_modif'            => $resultNow,
                        'role'                  => $users['role'],
                        'ip'                    => $this->getClientIpServer(),
                        'description'           => $LesModification,
                        'verificatorComment'    =>$verificatorComment
                        
                        );
                        //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                        $roler = $users['role'];
                        $nomr = $users['name'];
                        $this->demande->updateRefus($id, $roler, $nomr);
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->rejectDemandeChecker($id, date("d/m/Y"), $_POST['verificatorComment']);
                        
                        // envoi mail de notification au patient : email du paiement de la demande refus�e 
                       
                        $sDestinataire= $this->input->post('emailPaiement');
                        $sExpediteur=$this->config->item('from_email');
                        $SujetMail=trans('mail_subject');
                        
                       
                        
                        $sMsgNotification =   utf8_encode(trans('hello'));
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= utf8_encode(str_replace("%s", $id,trans('mail_notification_refus1')));
                        $sMsgNotification .= utf8_encode(str_replace("%s", "PHARMASPECIFIC",trans('mail_notification_refus2')));
                        $sMsgNotification .= "\r\n";
                        //suppression utf8_encode pour les commentaires saisies 30/07/2021
                        $sMsgNotification .= str_replace("%s", $verificatorComment,trans('mail_notification_refus3'));
                        $sMsgNotification .= "\r\n";
                        
                        $sMsgNotification .= utf8_encode(trans('more_info'));
                        
                        $sMsgNotification .= "\r\n";
                        $lien_confirm = "https://remboursement.pharmaspecific.com/";
                        $sMsgNotification .= html_entity_decode($lien_confirm,ENT_HTML5);
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= trans('mail_inscription4');
                        
                        $this->envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification);
                        
                        $status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
                        $this->session->set_flashdata('status_msg', $status_msg);
                        redirect("dashboard/rejected");
                        break;
                }
              
    }// FIN TRAITEMENT DE MISE A JOUR**********************************************s
    
       
    
}
    
    /**
     * @param number $id
     * Affiche toutes les informations de la demande d'un patient 
     * Mettre à jour les informations de la demande d'un patient dans le cas ou le statut est refusé et deviendra "à verifier" 
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function viewcomment($id){
          /*  $client_id      = $this->config->item('client_id');
            $client_secret  = $this->config->item('client_secret');
            $access_token   = $this->config->item('access_token');
            $appDropBox     = new Kunnu\Dropbox\DropboxApp($client_id, $client_secret, $access_token);
            $dropbox = new Kunnu\Dropbox\Dropbox($appDropBox);
           */ 
            $data = $this->data;
            
            $demandes_data = $this->Audittrail->getByDemande($id);
            $getDemande = $this->demande->getById($id);
            $cout_kmVP= $getDemande->cout_kmVP;
            $data['demande'] = $getDemande;
            
			$res = $this->Audittrail->detailAuditTrail($id);
            $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['detailsAudit'] = $res;
            $data['user'] = $user;
            $data['status'] = $this->demande_status;
            $data['demandeinfo']  = array(
                'id_demande' => $id
            );
            $id_demande =$id;
            $verificateur ="";
            $editeur ="";
            $date_edit = "";
            $description ="";
            $date_verification = "";
            $comment_verification = "";
            $date_labo = "";
            $comment_labo = "";
            $date_validation = "";
            $comment_validation ="";
            
            foreach($demandes_data as $info){
                
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom. ' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->description;
                        break;
                    case 'CHECK_REQUEST':
                        $verificateur = $info->prenom. ' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        
                        break;
                    case 'SEND_LABO_REQUEST':
                        $date_envoi_labo = $info->date_modif;
                        $nom_envoie_labo = $info->prenom.' '.$info->nom;
                        break;
                    case 'VALIDATE_LABO_REQUEST':
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        $nom_valide_labo = $info->prenom.' '.$info->nom;
                        break;
                        //'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;' OR
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        break;
                        
                    case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        
                        break;
                    case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                        $nom_refus = $info->prenom. ' '.$info->nom;
                        $role = $info->role;
                        $mail = $info->mail;
                        $label_refus = $info->action;
                        $date_verification = $info->date_modif;
                        $verificateur = $info->prenom. ' '.$info->nom;
                        $comment_verification = $info->verificatorComment;
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        break;
                }
                
            }
            
            // copier les RIB et PJ dans un s=dossier temporaire
            
            $nom_dossier = date("Ymdhis")."-".$id_demande;
            $path = $this->config->item('folder_name_tempo').$nom_dossier.'/';
           // echo 'path ='.$path ;
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
                //supprimer le dossier tempo precedent
               /* $path_remove = $this->config->item('folder_name_tempo').$this->session->userdata('pathDoc');
                //echo $path;
                if (is_dir($path_remove)) {
                    $dir = opendir($path_remove);
                    while(false !== ( $files = readdir($dir)) ) {
                        if (( $files != '.' ) && ( $files != '..' )) {
                            $full = $path_remove . '/' . $files;
                            if ( is_dir($full) ) {
                                rmdir($full);
                            }
                            else {
                                unlink($full);
                            }
                        }
                    }
                    closedir($dir);
                    rmdir($path_remove);
                    
                }
                */
                $this->session->set_userdata('pathDoc',$nom_dossier);
            }
            $temppj ="";
            $filename = $this->config->item('folder_name_justificatif') . $getDemande->justificatif;
            if (is_file($filename) == true ) {
                $file = explode(".", $filename);
                $file_extension = end($file);
                // fichier temporaire pour le PJ
                $temppj = $path.'PJ.'.$file_extension;
                if (!copy($filename, $temppj)) {
                    echo "La copie $filename du fichier a �chou�...\n";
                }
            }
            
            // fichier temporaire pour le RIB
            $temprib ="";
            $filename = $this->config->item('folder_name_rib') . $getDemande->ribUpload;
            if (is_file($filename) == true ) {
                $file = explode(".", $filename);
                $file_extension = end($file);
                
                $temprib = $path.'RIB.'.$file_extension;
                if (!copy($filename, $temprib)) {
                    echo "La copie $filename du fichier a �chou�...\n";
                }
            }
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
                'verificateur' => $verificateur,
                'editeur' => $verificateur,
                'date_edit' => $date_edit,
                'description' => $description,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'temppj'=> $temppj,
                'temprib'=> $temprib,
                'path'=>  $path
                
            );
            $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
            $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            
            // copier les RIB et PJ dans un s=dossier temporaire 
           
            $nom_dossier = date("Ymdhis")."-".$id_demande;
            $path = $this->config->item('folder_name_tempo').$nom_dossier;
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
            
             //recherhce symble de devise
             //echo "devise =".$this->session->userdata('iddevise');
             //$data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
             
             if( $this->session->userdata('iddevise')==1){
                 // recuperer la valeur de la  session contenant le cout fixe du VP by Elia 25/08/2021
                 if ($cout_kmVP > 0 ){
                     
                     $this->load->view('demandes/viewcommentDevise', $data);
                 }else{
                     $this->load->view('demandes/viewcomment', $data);
                 }
             }else{
                 $this->load->view('demandes/viewcommentDevise', $data);
             
             }
             
             
             
            if(isset($_POST["formSubmit"]))
            {
                $val = true ;
                $i = 3;
                $ii = $i+1;
                if (/**$this->form_validation->run() == true*/  $val == true ) {
                    $config = array(
                        'upload_path' => "./documents/",
                        'allowed_types' => "gif|jpg|png|jpeg|pdf",
                        'overwrite' => TRUE,
                        'max_size' => "8000000"
                    );
                    $this->load->library('upload', $config);
                    $datas_patients = $this->session->userdata('dataPatient');
                   // $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
                    
                    if(!empty($_FILES["ribToDropboxPatient"]["name"]))
                    {
                        $target_dir = "documents/rib/";
                        
                        $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                        
                        //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
                        $filename = trim($_POST["nom"])."_".trim($_POST["prenom"])."_".$id."_".$ii. "." . $file_extension;
                        
                        $target_file = $target_dir . $filename;
                        
                        move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);
                        
                        $ribUpload = $filename;
                        
                        // traitement dropbox
                        /* try {
                             $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
                             $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_rib').$filename, ['autorename' => true]);
                         } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                             echo $e->getMessage();
                         }*/
                         
                        $srcfile='documents/rib';
                        $dstfile='temp/rib';
                        //mkdir(dirname($dstfile), 0777, true);
                        //copy($srcfile."/".$ribUpload, $dstfile."/".$ribUpload);
                        //$newfilename = $id."_".date("dmY"). "." . $file_extension;
                        //rename($ribUpload,$newfilename);
                    }
                    
                    else
                    {
                        $ribUpload = $getDemande->ribUpload;
                    }
                    if(!empty($_FILES["depenses_justificatif"]["name"]))
                    {
                        $target_dir = "documents/";
                        
                        $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                        
                        //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
                        $nomfichier = trim($_POST["nom"])."_".trim($_POST["prenom"])."_".$id."_".$ii. "." . $file_extension;
                        
                        $target_file = $target_dir . $nomfichier;
                        
                        move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);
                        
                        $justificatif = $nomfichier;
                        
                        // traitement dropbox
                        /*try {
                            $dropboxFile2    = new Kunnu\Dropbox\DropboxFile($target_file);
                            $uploadedFile2 = $dropbox->upload($dropboxFile2,"/".$this->config->item('folder_name_rib').$nomfichier, ['autorename' => true]);
                        } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                            echo $e->getMessage();
                        }*/
                         
                        $srcfile='documents/';
                        $dstfile='temp/';
                        //mkdir(dirname($dstfile), 0777, true);
                       // copy($srcfile."/".$justificatif, $dstfile."/".$justificatif);
                       // $newfilename = $id."_".date("dmY"). "." . $file_extension;
                       // rename($justificatif,$newfilename);
                    }
                    
                    else
                    {
                        $justificatif = $getDemande->justificatif;
                    }
                }
                $arr_oldvalue = array(
                    'date'            => $getDemande->date,
                    'visite'            => $getDemande->visite,
                    'nom'               => $getDemande->nom,
                    'prenom'            => $getDemande->prenom ,
                    'noCentre'          => $getDemande->noCentre ,
                    'noPatient'         => $getDemande->noPatient ,
                    'nature'            => $getDemande->nature ,
                    'cout'              => $getDemande->cout ,
                    'typePaiement'      => $getDemande->typePaiement,
                    'nomPaiement'       => $getDemande->nomPaiement,
                    'adressePaiement'   => $getDemande->adressePaiement ,
                    'emailPaiement'     => $getDemande->emailPaiement,
                    'telephonePaiement' => $getDemande->telephonePaiement,
                    'ribPaiement'       => $getDemande->ribPaiement,
                );
                
                unset($_POST["formSubmit"]);
                
                
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
                    'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'description'  => $this->arr_compare2($arr_oldvalue,$_POST),
                );
                $this->Audittrail->insertData($datas);
                if ($this->input->post('nom') != ""){
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != ""){
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient ="";
                if ($prenom != "" && $nom != ""){
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                $this->demande->updateDemande1($id, $_POST);
                //accompagnateur
                $accompagnateur =0;
                if (isset($_POST['accompagnateur'])){
                    $accompagnateur =1;
                }
                
                // mise � jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif,$initialesPatient,"",$accompagnateur);
                
                
                
                $status_msg = array("msg" => "|" .trans('demande_update'));
                
                $this->session->set_flashdata('status_msg', $status_msg);
                
                redirect('dashboard');
            }
        } 
        
    /**
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifiée
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @author Lalaina
     * @version 1.1.3
     */
     public function arr_compare2($arr1, $arr2){
            
            //$arrs_diffs = array_diff($arr1, $arr2);
            $nature1 = $this->nature->getById($arr2['nature']);
            $nature2 = $nature1->code;
            
            /*var_dump($arrs_diffs);
             die();*/
            
            if(!empty($arrs_diffs)){
                $donnee_modif = trans ('data_modified')." : <br>";
            }else{
                $donnee_modif = "";
            }
                      
           
            
            if($arr1['noCentre'] !== $arr2['noCentre']){
                $donnee_modif  .= "-".trans ('num_center')." <b>".$arr1['noCentre']."</b> ".trans('changeto')." <b>".$arr2['noCentre']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['noPatient'] !== $arr2['noPatient']){
                $donnee_modif  .= "-".trans ('num_patient')." <b>".$arr1['noPatient']."</b> ".trans('changeto'). "<b>".$arr2['noPatient']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nature'] !== $nature2){
                $donnee_modif  .= "-".trans ('nature_of_expense')." <b>".trans ($arr1['nature']) ." </b>" . trans('changeto')." <b>".trans($nature2)."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['cout'] !== $arr2['cout']){
                $donnee_modif  .= "-".trans ('total_cost_including_tax')." <b>".$arr1['cout']."</b>" .trans('changeto') ." <b>". $arr2['cout']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['typePaiement'] !== $arr2['typePaiement']){
                $donnee_modif  .= "-".trans ('type_paiement')." <b>".$arr1['typePaiement']."</b> ".trans('changeto')." <b>".$arr2['typePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nomPaiement'] !== $arr2['nomPaiement']){
                $donnee_modif  .= "-".trans ('patient_name')." <b>".$arr1['nomPaiement']."</b> ".trans('changeto')." <b>".$arr2['nomPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['adressePaiement'] !== $arr2['adressePaiement']){
                $donnee_modif  .= "-".trans ('payment_address')." <b>".$arr1['adressePaiement']."</b>" .trans('changeto')." <b>".$arr2['adressePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['emailPaiement'] !== $arr2['emailPaiement']){
                $donnee_modif  .= "- Email patient <b>".$arr1['emailPaiement']."</b>" .trans('changeto'). "<b>".$arr2['emailPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['telephonePaiement'] !== $arr2['telephonePaiement']){
                $donnee_modif  .= "-".trans ('payment_phone')." <b>".$arr1['telephonePaiement']."</b>" .trans('changeto'). "<b>".$arr2['telephonePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['ribPaiement'] !== $arr2['ribPaiement']){
                $donnee_modif  .= "- RIB patient <b>".$arr1['ribPaiement']."</b>" .trans('changeto')." <b>".$arr2['ribPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            return $donnee_modif;
        }
    /**
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifiée
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @author Lalaina
     * @version 1.1.3
     */
    public function arr_compare($arr1, $arr2){
            
            $arrs_diffs = array_diff($arr1, $arr2);
            $nature1 = $this->nature->getById($arr2['nature']);
            $nature2 = $nature1->code;
            /*var_dump($arrs_diffs);
             die();*/
            
            if(!empty($arrs_diffs)){
                $donnee_modif = trans ('data_modified')." : <br>";
            }else{
                $donnee_modif = "";
            }
            if($arr1['statut'] !== $arr2['statut']){
                $donnee_modif  .= "- Status <b>" .$this->demande_status[$arr1['statut']]. "</b> " . trans('changeto') . " <b>" .$this->demande_status[$arr2['statut']]."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nom'] !== $arr2['nom']){
                $donnee_modif  .= "-" .trans ('name'). " <b>" .$arr1['nom']. "</b>" . trans('changeto') . " <b>" .$arr2['nom']."</b> <br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['prenom'] !== $arr2['prenom']){
                $donnee_modif  .= "-".trans ('firstname')." <b>".$arr1['prenom']."</b> ". trans('changeto') ." <b>".$arr2['prenom']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['noCentre'] !== $arr2['noCentre']){
                $donnee_modif  .= "-".trans ('num_center')." <b>".$arr1['noCentre']."</b> ".trans('changeto')." <b>".$arr2['noCentre']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['noPatient'] !== $arr2['noPatient']){
                $donnee_modif  .= "-".trans ('num_patient')." <b>".$arr1['noPatient']."</b> ".trans('changeto'). "<b>".$arr2['noPatient']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nature'] !== $nature2){
                $donnee_modif  .= "-".trans ('nature_of_expense')." <b>".trans ($arr1['nature']) ." </b>" . trans('changeto')." <b>".trans($nature2)."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['cout'] !== $arr2['cout']){
                $donnee_modif  .= "-".trans ('total_cost_including_tax')." <b>".$arr1['cout']."</b>" .trans('changeto') ." <b>". $arr2['cout']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['typePaiement'] !== $arr2['typePaiement']){
                $donnee_modif  .= "-".trans ('type_paiement')." <b>".$arr1['typePaiement']."</b> ".trans('changeto')." <b>".$arr2['typePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nomPaiement'] !== $arr2['nomPaiement']){
                $donnee_modif  .= "-".trans ('patient_name')." <b>".$arr1['nomPaiement']."</b> ".trans('changeto')." <b>".$arr2['nomPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['adressePaiement'] !== $arr2['adressePaiement']){
                $donnee_modif  .= "-".trans ('payment_address')." <b>".$arr1['adressePaiement']."</b>" .trans('changeto')." <b>".$arr2['adressePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['emailPaiement'] !== $arr2['emailPaiement']){
                $donnee_modif  .= "- Email patient <b>".$arr1['emailPaiement']."</b>" .trans('changeto'). "<b>".$arr2['emailPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['telephonePaiement'] !== $arr2['telephonePaiement']){
                $donnee_modif  .= "-".trans ('payment_phone')." <b>".$arr1['telephonePaiement']."</b>" .trans('changeto'). "<b>".$arr2['telephonePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['ribPaiement'] !== $arr2['ribPaiement']){
                $donnee_modif  .= "- RIB patient <b>".$arr1['ribPaiement']."</b>" .trans('changeto')." <b>".$arr2['ribPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            return $donnee_modif;
        }
	/**
     * @param number $id : identifiant de la demande mettre à jour
     * Mettre à jour les informations de la demande concernée
     * @author Elia - Lalaina
     * @version 1.1.3
     */
	public function maj($id = 0) {
	   $data = $this->data;
       $data['nature_deplacement'] = array(
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;�ner',
            'H&agrave;�tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        );
        $getDemande = $this->demande->getById($id);
        $data['demande'] = $getDemande;
        
        $demandes_data = $this->Audittrail->getByDemande($id);
        
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['etude'] = $this->etude->getAllEtudes();
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        $id_demande =$id;
        $editeur ="";
        $verificateur ="";
        $validateur ="";
        $nom_labo="";
        $payeur="";
        $description="";
        $date_verification = "";
        $comment_verification = "";
        $date_edit = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $date_paiement = "";
        $comment_validation ="";
        $comment_paiement ="";
        $adminComment ="";
        $forLaboComment =$getDemande->forLaboComment; // afficher le commentaire � l'attention dulabo ( code ER)
        foreach($demandes_data as $info){
            
            $id_demande = $info->id_demande;
            switch ($info->action) {
                case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom.' '.$info->nom;
                    $date_edit = $info->date_modif;
                    $description = $info->description;
                    $adminComment = $info->adminComment;
                    break;
                case 'CHECK_REQUEST':
                    $verificateur = $info->prenom.' '.$info->nom;
                    $date_verification = $info->date_modif;
                    $comment_verification = $info->verificatorComment;
                    
                    break;
                case 'SEND_LABO_REQUEST':
                    $date_envoi_labo = $info->date_modif;
                    $nom_envoie_labo = $info->prenom.' '.$info->nom;
                    break;
                case 'VALIDATE_LABO_REQUEST':
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    $nom_valide_labo = $info->prenom.' '.$info->nom;
                    break;
                    //'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;' OR
                case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                        
                        break;
                case 'ACCEPT_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    //$comment_payment = $info->payerComment;
                    $payeur = $info->prenom.' '.$info->nom;
                    $comment_paiement = $info->payerComment;
                    break;
                case 'REFUSE_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    // $comment_paiement = $info->payerComment;
                    $payeur = $info->prenom.' '.$info->nom;
                    $comment_paiement = $info->payerComment;
                    break;
            }
            
        }
        
        
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'editeur' => $editeur,
            'verificateur' => $verificateur,
            'description' => $description,
            'date_edit' => $date_edit,
            'date_verification' => $date_verification,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'validateur' => $validateur,
            'nom_labo' => $nom_labo,
            'comment_paiement' => $comment_paiement,
            'adminComment' => $adminComment,
            'forLaboComment' => $forLaboComment// ajout commentaire � l'attention du labo ( code ER)
        );
        
        
        
        
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        $this->load->view('demandes/update', $data);
        
        if(isset($_POST["formSubmit"]))
	{	
	    $val = true ;
	    $i = 2;
	    $ii = $i+1;
	    if (/**$this->form_validation->run() == true*/  $val == true ) {
	        $config = array(
	            'upload_path' => "./documents/",
	            'allowed_types' => "gif|jpg|png|jpeg|pdf",
	            'overwrite' => TRUE,
	            'max_size' => "8000000"
	        );
	        $this->load->library('upload', $config);
	        $datas_patients = $this->session->userdata('dataPatient');
	       // $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
	        
	        if(!empty($_FILES["ribToDropboxPatient"]["name"]))
	        {
	            $target_dir = "documents/rib/";
	            
	            $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
	            
	            //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
	            $filename = 'RIB_'.trim($_POST["nom"])."_".trim($_POST["prenom"])."_".$id."_".$ii. "." . $file_extension;
	            
	            $target_file = $target_dir . $filename;
	            
	            move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);
	            
	            $ribUpload = $filename;
	            
	            // traitement dropbox
	           /*  try {
	                 $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
	                 $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_rib').$filename, ['autorename' => true]);
	             } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
	                 echo $e->getMessage();
	             }*/
	             
	            
	        }
	        
	        else
	        {
	            $ribUpload = $getDemande->ribUpload;
	        }
	        if(!empty($_FILES["depenses_justificatif"]["name"]))
	        {
	            $target_dir = "documents/";
	            
	            $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
	            
	            //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
	            $nomfichier = 'PJ_'.trim($_POST["nom"])."_".trim($_POST["prenom"])."_".$id."_".$ii. "." . $file_extension;
	            
	            $target_file = $target_dir . $nomfichier;
	            
	            move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);
	            
	            $justificatif = $nomfichier;
	            
	             // traitement dropbox
	             /*try {
	                 $dropboxFile2    = new Kunnu\Dropbox\DropboxFile($target_file);
	                 $uploadedFile2 = $dropbox->upload($dropboxFile2,"/".$this->config->item('folder_name_rib').$nomfichier, ['autorename' => true]);
	             } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
	                 echo $e->getMessage();
	             }*/
	            
	        }
	        
	        else
	        {
	            $justificatif = $getDemande->justificatif;
	        }
	    }
	    // ajout code Etude, num patient, num centre, initiales patient pour conserver les anciens valeurs by Lalaina 24092021
                $arr_oldvalue = array(
                    'noPatient'         => $getDemande->noPatient ,
                    'initialesPatient'  => $getDemande->initialesPatient,
                    'codeEtude'         => $getDemande->codeEtude,
                    'statut'            => $getDemande->statut,
                    'nom'               => $getDemande->nom,
                    'prenom'            => $getDemande->prenom ,
                    'noCentre'          => $getDemande->noCentre ,
                    'noPatient'         => $getDemande->noPatient ,
                    'nature'            => $getDemande->nature ,
                    'cout'              => $getDemande->cout ,
                    'typePaiement'      => $getDemande->typePaiement,
                    'nomPaiement'       => $getDemande->nomPaiement,
                    'adressePaiement'   => $getDemande->adressePaiement ,
                    'emailPaiement'     => $getDemande->emailPaiement,
                    'telephonePaiement' => $getDemande->telephonePaiement,
                    'ribPaiement'       => $getDemande->ribPaiement,
                );
                
                unset($_POST["formSubmit"]);
               
                $LesModification = "";
                // ajout code Etude, num patient, num centre, initiales patient pour �tre trac� dans audit trail by Lalaina 24092021
                // CODE ETUDE
                if($this->input->post('ancien_code') === $this->input->post('code')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('study')." : <b>" .trans($this->input->post('ancien_code')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('code')) . "</b><br>";
                }
                // NUM CENTRE
                if($this->input->post('ancien_no_centre') === $this->input->post('no_centre')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_center')." : <b>" .trans($this->input->post('ancien_no_centre')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_centre')) . "</b><br>";
                }
                // NUM PATIENT
               /* if($this->input->post('ancien_initiale_patient') === $this->input->post('initiale_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_patient')." : <b>" .trans($this->input->post('ancien_initiale_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('initiale_patient')) . "</b><br>";
                }
                */
                // no PATIENT
                if($this->input->post('ancien_no_patient') === $this->input->post('no_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('initials')." : <b>" .trans($this->input->post('ancien_no_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_patient')) . "</b><br>";
                }
                // PRENOM
                if($this->input->post('ancien_prenom') === $this->input->post('prenom_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('ancien_prenom')." : <b>" .trans($this->input->post('ancien_prenom')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('prenom_patient')) . "</b><br>";
                }
                // NOM
                if($this->input->post('ancien_nom') === $this->input->post('nom_patient')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('ancien_nom')." : <b>" .trans($this->input->post('ancien_nom')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nom_patient')) . "</b><br>";
                }
                // TYPE de PAIEMENT
                if($this->input->post('ancien_typePaiement') === $this->input->post('typePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('type_paiement')." : <b>" .trans($this->input->post('ancien_typePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('typePaiement')) . "</b><br>";
                }
                // NOM de PAIEMENT
                if($this->input->post('ancien_nomPaiement') === $this->input->post('nomPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_name')." : <b>" .trans($this->input->post('ancien_nomPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ancien_nomPaiement')) . "</b><br>";
                }
                // TELEPHONE de PAIEMENT
                if($this->input->post('ancien_telephonePaiement') === $this->input->post('telephonePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_phone')." : <b>" .trans($this->input->post('ancien_telephonePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('telephonePaiement')) . "</b><br>";
                }
                
                // EMAIL de PAIEMENT
                if($this->input->post('ancien_emailPaiement') === $this->input->post('emailPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_email')." : <b>" .trans($this->input->post('ancien_emailPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('emailPaiement')) . "</b><br>";
                }
                // ADRESSE de PAIEMENT
                if($this->input->post('ancien_adressePaiement') === $this->input->post('typePaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('payment_address')." : <b>" .trans($this->input->post('ancien_adressePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('adressePaiement')) . "</b><br>";
                }
                
                // NATURE de DEPLACEMENT
                if($this->input->post('ancien_nature') === $this->input->post('nature')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('nature_of_expense')." : <b>" .trans($this->input->post('ancien_nature')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nature')) . "</b><br>";
                }
                
                // DATE de DEPLACEMENT
                if($this->input->post('ancien_date') === $this->input->post('date')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('date_visit')." : <b>" .trans($this->input->post('ancien_date')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('date')) . "</b><br>";
                }
                
                // COUT du DEPLACEMENT
                if($this->input->post('ancien_cout') === $this->input->post('cout')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('total_cost_including_tax')." : <b>" .trans($this->input->post('ancien_cout')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('cout')) . "</b><br>";
                }
                
                // LIEU DE DEPART
                if($this->input->post('ancien_lieu_depart') === $this->input->post('lieu_depart')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('lieu_depart')." : <b>" .trans($this->input->post('ancien_lieu_depart')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_depart')) . "</b><br>";
                }
                
                // LIEU D'ARRIVEE
                if($this->input->post('ancien_lieu_arrivee') === $this->input->post('lieu_arrivee')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('lieu_arrivee')." : <b>" .trans($this->input->post('ancien_lieu_arrivee')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_arrivee')) . "</b><br>";
                }
                
                
                // DISTANCE TRAJET
                if($this->input->post('ancien_distance_trajet') === $this->input->post('distance_trajet')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('distance_trajet')." : <b>" .trans($this->input->post('ancien_distance_trajet')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('distance_trajet')) . "</b><br>";
                }
                
                // NB CV
                if($this->input->post('ancien_nb_cv') === $this->input->post('nb_cv')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('choose_the_number_of_horses')." : <b>" .trans($this->input->post('ancien_nb_cv')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nb_cv')) . "</b><br>";
                }
                
                // NUMERO CHQ ou facture
                if($this->input->post('ancien_numero_cheque') === $this->input->post('numero_cheque')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_fact')." : <b>" .trans($this->input->post('ancien_numero_cheque')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('numero_cheque')) . "</b><br>";
                }
                // RIB DE PAIEMENT
                if($this->input->post('ancien_ribPaiement') === $this->input->post('ribPaiement')){
                    $LesModification.= "";
                }else{
                    $LesModification.= trans('num_rib')." : <b>" .trans($this->input->post('ancien_ribPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ribPaiement')) . "</b><br>";
                }
                // statut
                if($this->input->post('ancien_statut') === $this->input->post('statut')){
                    $LesModification.= "";
                }else{
                    $LesModification .= "Statut <b>" .trans($this->input->post('ancien_statut'))." </b> " .trans('changeto'). " <b> " .trans($this->input->post('statut')). "</b> <br>";
                }
                
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                
                //Commentaire administrateur
                $adminComment = $_POST['adminComment'];
                $adminChange = "";
                
                if($adminComment == "")
                {
                    $adminComment = "N/A";
                }
                
                //Commentaire � l'attention du labo (code ER)
                $forLaboComment = $_POST['forLaboComment'];
               
                
                if($forLaboComment == "")
                {
                    $forLaboComment = "N/A";
                }
                
                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
					'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'description'  => $LesModification,
                    'adminComment'   => $adminComment
                );
                $this->Audittrail->insertData($datas);
                
                if ($this->input->post('nom_patient') != ""){
                    $nom = strip_tags($this->input->post('nom_patient'));
                }
                if ($this->input->post('prenom_patient') != ""){
                    $prenom = strip_tags($this->input->post('prenom_patient'));
                }
                $initialesPatient ="";
                if ($prenom != "" && $nom != ""){
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                    $dataNomPrenom = array(
                        'nom'      => $nom,
                        'prenom'      => $prenom,
                        'adminComment'      => $adminComment,
                        'forLaboComment'      => $forLaboComment,
                        );
                    $this->demande->updateDemande($id, $dataNomPrenom);
                }
                
                $statut ="";
                if($this->input->post('ancien_statut') != $this->input->post('statut')){
                    $statut = $this->input->post('statut');
                }
                //accompagnateur
                $accompagnateur =0;
                if (isset($_POST['accompagnateur'])){
                    $accompagnateur =1;
                }
                
                // mise � jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif,$initialesPatient,$statut,$accompagnateur);
               
            // update statut etdate de traitement 
               
                // ajout code Etude, num patient, num centre, initiales patient pour �tre mis � jour by Lalaina 24092021
                $dataUpdate = array(
                    'noCentre'          => $this->input->post('no_centre'),
                    'noPatient'         => $this->input->post('no_patient'),
                    //'initialesPatient'  => $this->input->post('initiale_patient'),
                    'idEtude'         => $this->input->post('code'),
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'nomPaiement'       => $this->input->post('nomPaiement'),
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'nature'            => $this->input->post('nature'),
                    'date'              => $this->input->post('date'),
                    'cout'              => $this->input->post('cout'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    'nb_cv'             => $this->input->post('nb_cv'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee')
                    
                    
                    
                );
                $this->demande->updateDemande($id, $dataUpdate);
                $emailPaiement = $_POST["emailPaiement"];
                // envoi mail de notification au patient quand sa demande est refusée
                if($this->input->post('statut') == 'REJECTED'){
                    $sDestinataire= $emailPaiement;
                    $sExpediteur=$this->config->item('from_email');
                    $SujetMail=trans('mail_subject');
                    
                    $sMsgNotification =   utf8_encode(trans('hello'));
                    $sMsgNotification .= "\r\n";
                    /*debut modif by Samuel 27/08/2021*/
                    $sMsgNotification .= str_replace("%s", $id,trans('mail_notification_refus1'));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC",trans('mail_notification_refus2'));
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= str_replace("%s", $adminComment,trans('mail_notification_refus3'));
                    /*end modif by Samuel 27/08/2021*/
                    $sMsgNotification .= "\r\n";
                    
                    $sMsgNotification .= utf8_encode(trans('more_info'));
                    
                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm,ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4'));
                    
                    $this->envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification);
                    
                    $status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
        	$status_msg = array("msg" => "|" .trans('demande_update'));
        	
        	$this->session->set_flashdata('status_msg', $status_msg);
        	
			redirect('dashboard/demands');
        }
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Mettre à jour les informations de la demande concernée et son statut par "validée" ou "refusée" suivi d'un mail de notification
     * @author Lalaina
     * @version 1.1.3
     */
    public function valider($id = 0) {
       
       $data = $this->data;
	   $getDemande = $this->demande->getById($id);
       $data['demande'] = $getDemande;
       $demandes_data = $this->Audittrail->getByDemande($id);
       $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
       

       $res = $this->Audittrail->detailAuditTrail($id);
       $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
       $data['detailsAudit'] = $res;
       $data['user'] = $user;
       $data['status'] = $this->demande_status;
       $data['etude'] = $this->etude->getAllEtudes();
       $data['demandeinfo']  = array(
           'id_demande' => $id
       );
       
        $id_demande =$id;
        $verificateur ="";
		$validateur ="";
        $editeur ="";
        $description ="";
        $date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
        $forLaboComment =$getDemande->forLaboComment; // afficher le commentaire � l'attention dulabo ( code ER)
        
        foreach($demandes_data as $info){
            $id_demande = $info->id_demande;
            switch ($info->action) {
                
                case 'MODIFY_NEW_REQUEST':
                    $verificateur = $info->prenom.' '.$info->nom;
                    $date_verification = $info->date_modif;
                    $description = $info->description;
                    
                    break;
                    
                case 'VALIDATE_REQUEST':
                    $validateur = $info->prenom.' '.$info->nom;
                    $date_validation = $info->date_modif;
                    $comment_validation = $info->validatorComment;
                    $description = $info->description;
                    break;
            }
        }
        
        $data['demandeinfo']  = array(
                'id' => $id_demande,
                'verificateur' => $validateur,
                'validateur' => $validateur,
                'editeur' => $editeur,
                'description' => $description,
                'date_edit' => $date_edit,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'forLaboComment' => $forLaboComment// ajout commentaire � l'attention du labo ( code ER)
         );
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        //Si le demandeur est un tiers 06102021
        $con1['returnType'] = 'single';
        $con1['conditions'] = array(
            'id'=>$getDemande->id_user
        );
        $UserT = $this->user->getRows($con1);
        $data['usr'] = $UserT;
        $this->load->view('demandes/validate', $data);
        // DEBUT TRAITEMENT DE MISE A JOUR**************************
        if(isset($_POST["formSubmit"]))
        {
            $config = array(
                'upload_path' => "./documents/",
                'allowed_types' => "gif|jpg|png|jpeg|pdf",
                'overwrite' => TRUE,
                'max_size' => "8000000"
            );
            $this->load->library('upload', $config);
            
            // extraire l' initiale patient
            if ($this->input->post('nom') != ""){
                $nom = strip_tags($this->input->post('nom'));
            }
            if ($this->input->post('prenom') != ""){
                $prenom = strip_tags($this->input->post('prenom'));
            }
            $initialesPatient ="";
            if ($prenom != "" && $nom != ""){
                $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
            }
            // uploader le RIB
            if(!empty($_FILES["ribToDropboxPatient"]["name"]))
            {
                $target_dir = "documents/rib/";
                
                $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                $filename = "RIB_".$this->input->post('codeEtude')."_".$this->input->post('noCentre')."_".$initialesPatient."_".$this->input->post('noPatient'). "_" . date("Ymdhis"). "." . $file_extension;
                $target_file = $target_dir . $filename;
                
                move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);
                
                $ribUpload = $filename;
                
            }else{
                $ribUpload = $getDemande->ribUpload;
            }
            
            // uploader la PJ
            if(!empty($_FILES["depenses_justificatif"]["name"]))
            {
                $target_dir = "documents/";
                
                $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                
                $nomfichier = "PJ".$this->input->post('codeEtude')."_".$this->input->post('noCentre')."_".$initialesPatient."_".$this->input->post('noPatient'). "_" . date("Ymdhis"). "." . $file_extension;
                
                $target_file = $target_dir . $nomfichier;
                
                move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);
                
                $justificatif = $nomfichier;
                
                
            }else{
                $justificatif = $getDemande->justificatif;
            }
            //conserver l'ancienne valeur
            // ajout code Etude, num patient, num centre, initiales patient pour conserver les anciens valeurs by Lalaina 24092021
            $arr_oldvalue = array(
                
                'noCentre'          => $getDemande->noCentre,
                'noPatient'         => $getDemande->noPatient ,
                'initialesPatient'  => $getDemande->initialesPatient,
                'codeEtude'         => $getDemande->codeEtude,
                'nom'               => $getDemande->nom,
                'prenom'            => $getDemande->prenom ,
                'typePaiement'      => $getDemande->typePaiement,
                'nomPaiement'       => $getDemande->nomPaiement,
                'adressePaiement'   => $getDemande->adressePaiement ,
                'emailPaiement'     => $getDemande->emailPaiement,
                'telephonePaiement' => $getDemande->telephonePaiement,
                'ribPaiement'       => $getDemande->ribPaiement,
                'nature'            => $getDemande->nature ,
                'date'              => $getDemande->date ,
                'cout'              => $getDemande->cout ,
                'ribUpload'         => $getDemande->ribUpload ,
                'justificatif'      => $getDemande->justificatif ,
                
                
            );
            // liberer la valeur porst submit avant  de les envoyer aux parametre du model
            unset($_POST["formSubmit"]);
            $dates       = new DateTime('now');
            $resultNow   = $dates->format('Y-m-d H:i:s');
            $users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            $datas = array(
                   'id_user'      => $users['id'],
                   'id_demande'   => $id,
                   'mail'         => $users['email'],
                   'pseudo'       => $users['name'],
                   'prenom'       => $users['username'],
                   'action'       => 'MODIFY_NEW_REQUEST',
                   'date_modif'   => $resultNow,
                   'role'         => $users['role'],
                   'ip'           => $this->getClientIpServer(),
                   'description'  => $this->arr_compare1($arr_oldvalue,$_POST),
               );
           
            $dates       = new DateTime('now');
            $resultNow   = $dates->format('Y-m-d');
            list($year, $month, $day) = explode("-", $resultNow);
            $i=0;
            //$users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            $user_role = $users["role"];
            if(in_array($user_role, ["validator"])){
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                'id_verificateur'=>$users['id'],
                'mois' => $month,
                'annee' => $year,
            );
            $checkLogin= $this->StatV->getRows($con);
            if($checkLogin){
                $row = $this->db->get_where('stat_verificateur', array('id_verificateur' => $users['id'], 'mois' => $month, 'annee' => $year))->row();
                $data = (array) $row ;
                $iD = $data['id'] ;
                $nb_demande = $data['nb_demande'] ;
                $nb_corrige = $data['nb_corrige'] ;
                if(empty($datas['description'])){
                    $nb_demande++;
                
                }else{
                    $nb_corrige++;
                    $nb_demande++;
                }
            
                $this->StatV->updateStatV($iD, $nb_demande, $nb_corrige);
            }else{
                if(empty($datas['description'])){
                    $datast = array(
                        'id_verificateur' => $users['id'],
                        'mois' => $month,
                        'annee' => $year,
                        'nb_demande'   => $i+1,
                        'nb_corrige'   => $i,
                    );
                }else {
                    $datast = array(
                        'id_verificateur' => $users['id'],
                        'mois' => $month,
                        'annee' => $year,
                        'nb_corrige'   => $i+1,
                        'nb_demande'   => $i+1,
                    );
                }
                $this->StatV->insertStatV($datast);
            }
        }// fin submit
        //insertion de l'audit trail
        $this->Audittrail->insertData($datas);
        
        if ($this->input->post('nom') != ""){
            $nom = strip_tags($this->input->post('nom'));
        }
        if ($this->input->post('prenom') != ""){
            $prenom = strip_tags($this->input->post('prenom'));
        }
        $initialesPatient ="";
        if ($prenom != "" && $nom != ""){
            $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        // ajout indicateur pour la nature de depense des accompagnteurs
        $accompagnateur =0;
        if (isset($_POST['accompagnateur'])){
            $accompagnateur =1;
        }
        // mise à jour de la demande (les rib et pj)
        $this->demande->updatePJ($id, $ribUpload, $justificatif,$initialesPatient,"",$accompagnateur);
        // extraire l' initiale patient
        if ($this->input->post('nom') != ""){
            $nom = strip_tags($this->input->post('nom_patient'));
        }
        if ($this->input->post('prenom') != ""){
            $prenom = strip_tags($this->input->post('prenom_patient'));
        }
        $initialesPatient ="";
        if ($prenom != "" && $nom != ""){
            $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        // ajout code Etude, num patient, num centre, initiales patient pour etre mis à jour by Lalaina 24092021
        $dataUpdate = array(
            'noCentre'          => $this->input->post('no_centre'),
            'noPatient'         => $this->input->post('no_patient'),
            'idEtude'           => $this->input->post('code'),
            'typePaiement'      => $this->input->post('typePaiement'),
            'nom'               => $this->input->post('nom_patient'),
            'prenom'            => $this->input->post('prenom_patient'),
            'initialesPatient'  => $initialesPatient,
            'idEtude'           => $this->input->post('code'),
            'typePaiement'      => $this->input->post('typePaiement'),
            'nomPaiement'       => $this->input->post('nomPaiement'),
            'adressePaiement'   => $this->input->post('adressePaiement'),
            'emailPaiement'     => $this->input->post('emailPaiement'),
            'telephonePaiement' => $this->input->post('telephonePaiement'),
            'ribPaiement'       => $this->input->post('ribPaiement'),
            'nature'            => $this->input->post('nature'),
            'date'              => $this->input->post('date'),
            'cout'              => $this->input->post('cout'),
            'numero_cheque'     => $this->input->post('numero_cheque'),
            'distance_trajet'   => $this->input->post('distance_trajet'),
            'nb_cv'             => $this->input->post('nb_cv'),
            'lieu_depart'       => $this->input->post('lieu_depart'),
            'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
            'validatorComment' =>$this->input->post('validatorComment'),
            'forLaboComment' =>$this->input->post('forLaboComment') //ajout le commentaire e� l'intention du labo (code ER)
           
            
        );
        
        $this->demande->updateDemande($id, $dataUpdate);
        
        $LesModification = "";
        // ajout code Etude, num patient, num centre, initiales patient pour �tre trac�s dans audit trail by Lalaina 24092021
        // CODE ETUDE
        if($this->input->post('ancien_code') === $this->input->post('code')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('study')." : <b>" .trans($this->input->post('ancien_code')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('code')) . "</b><br>";
        }
        // NUM CENTRE
        if($this->input->post('ancien_no_centre') === $this->input->post('no_centre')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('num_center')." : <b>" .trans($this->input->post('ancien_no_centre')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_centre')) . "</b><br>";
        }
        // NUM PATIENT
        /*if($this->input->post('ancien_initiale_patient') === $this->input->post('initiale_patient')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('num_patient')." : <b>" .trans($this->input->post('ancien_initiale_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('initiale_patient')) . "</b><br>";
        }*/
        // no PATIENT
        if($this->input->post('ancien_no_patient') === $this->input->post('no_patient')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('num_patient')." : <b>" .trans($this->input->post('ancien_no_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('no_patient')) . "</b><br>";
        }
        // NOM PATIENT
        if($this->input->post('ancien_nom_patient') === $this->input->post('nom_patient')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('name')." : <b>" .trans($this->input->post('ancien_nom_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nom_patient')) . "</b><br>";
        }
        // PRENOM PATIENT
        if($this->input->post('ancien_prenom_patient') === $this->input->post('prenom_patient')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('firstname')." : <b>" .trans($this->input->post('ancien_prenom_patient')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('prenom_patient')) . "</b><br>";
        }
        // TYPE de PAIEMENT
        if($this->input->post('ancien_typePaiement') === $this->input->post('typePaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('type_paiement')." : <b>" .trans($this->input->post('ancien_typePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('typePaiement')) . "</b><br>";
        }
        // NOM de PAIEMENT
        if($this->input->post('ancien_nomPaiement') === $this->input->post('nomPaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('payment_name')." : <b>" .trans($this->input->post('ancien_nomPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ancien_nomPaiement')) . "</b><br>";
        }
        // TELEPHONE de PAIEMENT
        if($this->input->post('ancien_telephonePaiement') === $this->input->post('telephonePaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('payment_phone')." : <b>" .trans($this->input->post('ancien_telephonePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('telephonePaiement')) . "</b><br>";
        }
        
        // EMAIL de PAIEMENT
        if($this->input->post('ancien_emailPaiement') === $this->input->post('emailPaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('payment_email')." : <b>" .trans($this->input->post('ancien_emailPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('emailPaiement')) . "</b><br>";
        }
        // ADRESSE de PAIEMENT
        if($this->input->post('ancien_adressePaiement') === $this->input->post('typePaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('payment_address')." : <b>" .trans($this->input->post('ancien_adressePaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('adressePaiement')) . "</b><br>";
        }
        
        // NATURE de DEPLACEMENT
        if($this->input->post('ancien_nature') === $this->input->post('nature')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('nature_of_expense')." : <b>" .trans($this->input->post('ancien_nature')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nature')) . "</b><br>";
        }
        
        // DATE de DEPLACEMENT
        if($this->input->post('ancien_date') === $this->input->post('date')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('date_visit')." : <b>" .trans($this->input->post('ancien_date')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('date')) . "</b><br>";
        }
        
        // COUT du DEPLACEMENT
        if($this->input->post('ancien_cout') === $this->input->post('cout')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('total_cost_including_tax')." : <b>" .trans($this->input->post('ancien_cout')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('cout')) . "</b><br>";
        }
        
        // LIEU DE DEPART
        if($this->input->post('ancien_lieu_depart') === $this->input->post('lieu_depart')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('lieu_depart')." : <b>" .trans($this->input->post('ancien_lieu_depart')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_depart')) . "</b><br>";
        }
        
        // LIEU D'ARRIVEE
        if($this->input->post('ancien_lieu_arrivee') === $this->input->post('lieu_arrivee')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('lieu_arrivee')." : <b>" .trans($this->input->post('ancien_lieu_arrivee')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('lieu_arrivee')) . "</b><br>";
        }
        
        
        // DISTANCE TRAJET
        if($this->input->post('ancien_distance_trajet') === $this->input->post('distance_trajet')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('distance_trajet')." : <b>" .trans($this->input->post('ancien_distance_trajet')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('distance_trajet')) . "</b><br>";
        }
        
        // NB CV
        if($this->input->post('ancien_nb_cv') === $this->input->post('nb_cv')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('choose_the_number_of_horses')." : <b>" .trans($this->input->post('ancien_nb_cv')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('nb_cv')) . "</b><br>";
        }
        
        // NUMERO CHQ ou facture
        if($this->input->post('ancien_numero_cheque') === $this->input->post('numero_cheque')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('num_fact')." : <b>" .trans($this->input->post('ancien_numero_cheque')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('numero_cheque')) . "</b><br>";
        }
        // RIB DE PAIEMENT
        if($this->input->post('ancien_ribPaiement') === $this->input->post('ribPaiement')){
            $LesModification.= "";
        }else{
            $LesModification.= trans('num_rib')." : <b>" .trans($this->input->post('ancien_ribPaiement')). "</b> " .trans('changeto'). " <b>" . trans($this->input->post('ribPaiement')) . "</b><br>";
        }
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $users      = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        
        //Commentaire v&eacute;rificateur
        $validatorComment = $_POST['validatorComment'];
        $validatorChange = "";
        
        if($validatorComment == "")
        {
            $validatorComment = "N/A";
        }
       
       
        switch ($this->input->post('statut')) {
            case 'validated':
                $LesModification .= "Statut <b>" .trans('CHECKED'). " </b> " .trans('changeto'). " <b> " .trans('VALIDATED_PS'). "</b> <br>";
                $datas = array(
                    'id_user'       => $users['id'],
                    'id_demande'    => $id,
                    'mail'          => $users['email'],
                    'pseudo'        => $users['name'],
                    'prenom'        => $users['username'],
                    'action'        => 'VALIDATE_REQUEST',
                    'date_modif'    => $resultNow,
                    'role'          => $users['role'],
                    'ip'            => $this->getClientIpServer(),
                    'description'   =>$LesModification,
                    'validatorComment'   => $validatorComment
                );
                $this->Audittrail->insertData($datas);
                $this->demande->validateDemande1($id);
                
                $status_msg = array("msg" => "|" .trans('msg_after_validate_tosend-tolab_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                
                redirect('dashboard/validated_ps');
                break;
            case 'refused':
                $LesModification .= "Statut <b>" .trans('NEW'). " </b> " .trans('changeto'). " <b> " .trans('refused'). "</b> <br>";
                $LesModification .= trans('status').  "<b>" .trans ('CHECKED'). "</b>" .trans('changeto'). " <b>" .trans ('refused')."</b><br>";
                
                $datas = array(
                    'id_user'               => $users['id'],
                    'id_demande'            => $id,
                    'mail'                  => $users['email'],
                    'pseudo'                => $users['name'],
                    'prenom'                => $users['username'],
                    'action'                => 'REFUSE_CHECKED_REQUEST',
                    'date_modif'            => $resultNow,
                    'role'                  => $users['role'],
                    'ip'                    => $this->getClientIpServer(),
                    'description'           => $LesModification,
                    'validatorComment'      => $_POST['validatorComment']
                );
                //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                $roler = $users['role'];
                $nomr = $users['name'];
                $this->demande->updateRefus($id, $roler, $nomr);
                $this->Audittrail->insertData($datas);
                
                $this->demande->rejectDemandeValidator($id, date("d/m/Y"), $_POST['validatorComment']);
                
                // envoi mail de notification au patient : email du paiement de la demande refus�e
                
                $sDestinataire= $this->input->post('emailPaiement');
                $sExpediteur=$this->config->item('from_email');
                $SujetMail=trans('mail_subject');
                
                
                $sMsgNotification =   utf8_encode(trans('hello'));
                $sMsgNotification .= "\r\n";
                $sMsgNotification .=  utf8_encode(str_replace("%s", $id,trans('mail_notification_refus1')));
                $sMsgNotification .= utf8_encode(str_replace("%s", "PHARMASPECIFIC",trans('mail_notification_refus2')));
                $sMsgNotification .= "\r\n";
                //suppression utf8_encode pour les commentaires saisies 30/07/2021
                $sMsgNotification .= str_replace("%s", $_POST['validatorComment'],trans('mail_notification_refus3'));
                $sMsgNotification .= "\r\n";
                
                $sMsgNotification .= utf8_encode(trans('more_info'));
                
                $sMsgNotification .= "\r\n";
                $lien_confirm = "https://remboursement.pharmaspecific.com/";
                $sMsgNotification .= html_entity_decode($lien_confirm,ENT_HTML5);
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= trans('mail_inscription4');
                
                $this->envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification);
                
                
                $status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
                
                $this->session->set_flashdata('status_msg', $status_msg);
                
                redirect("dashboard/rejected");
                break;
            }// FIN TRAITEMENT DE MISE A JOUR**********************************************
        }
    }
    /**
     * @param number $id : identifiant de la demande  mettre à jour
     * Mettre à jour les informations de la demande concernée et son statut par "validée par labo" ou "refusée" suivi d'un mail de notification
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function validerlabo($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "PENDING_LABO");
        
    	$data = $this->data;
        
        $data['demande'] = $this->demande->getById($id);
        
        
        
        $this->load->view('demandes/validateLabo', $data);
        
        // SI la demander est � valider
        if($this->input->post('validation_labo_status') == 'validated' OR $this->input->post('validation_labo_status') == 'hors_bareme')
        {
            $validatorLaboComment = $_POST['validatorLaboComment'];
            
            $dateTreatment = date("d/m/Y");
            
            if($_POST["validation_labo_status"] == "validated") {
                $laboStatus = "Valid&eacute;";
            }
            else if($_POST["validation_labo_status"] == "hors_bareme") {
                $laboStatus = "Hors bar&egrave;me";
            }
            
            $validatorLaboComment = $laboStatus . "<br />" . $validatorLaboComment;
            
        	$this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
    	
    		$status_msg = array("msg" => "|" .trans('msg_after_validate_request'));
        	$this->session->set_flashdata('status_msg', $status_msg);
        	
        	redirect("dashboard/pending_labo");
        }
        
        //Si la demnde est � mettre en attente
        if($this->input->post('validation_labo_status') == 'en_attente')
        {
            $validatorLaboComment = $_POST['validatorLaboComment'];
            
            $laboStatus = "En attente";
            
        	$this->demande->pendingDemandeLabo($id, $validatorLaboComment, $laboStatus);
            
            $status_msg = array("msg" => "|" .trans('msg_after_pending_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
        	
        	redirect("dashboard/pending_labo");
        }
        
        //si la demande est � R�fuser
        if($this->input->post('validation_labo_status') == 'refused')
        {
           
        	$this->demande->rejectDemande($id, date("d/m/Y"));
        	
        	
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Charger la vue du paiemnt stripe (NON FOCNTIONNEL)
     * @author Elia
     * @version 1.1.3
     */
    public function paiementStripe($id = 0) {
       // $this->checkDemandStatus($id, "VALIDATED_LABO");
        $this->load->view('demandes/paiementStripe');
        
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Mettre à jour les informations de la demande concernée et son statut par "Payé" ou "refusée" suivi d'un mail de notification
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function payer($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "VALIDATED_LABO");
        
    	$data = $this->data;
        $data['nature_deplacement'] = array(
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;�ner',
            'H&agrave;�tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        );
        $data['demande'] = $this->demande->getById($id);
        $getDemande = $data['demande'];
        $demandes_data = $this->Audittrail->getByDemande($id);
        
		$res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
		$validateur ="";
		$nom_labo="";
		$payeur="";
		$description="";
        $date_verification = "";
        $comment_verification = "";
		$date_edit = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $date_paiement = "";
        $comment_validation ="";
        $comment_paiement ="";
        $forLaboComment =$getDemande->forLaboComment; // afficher le commentaire � l'attention dulabo ( code ER)
        
        foreach($demandes_data as $info){
            
                $id_demande = $info->id_demande;
                
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom.' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->description;
                        break;
                   case 'CHECK_REQUEST':
                       $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        $description = $info->description;
                        break;
                   case 'SEND_LABO_REQUEST':
                       $date_envoi_labo = $info->date_modif;
                       $nom_envoie_labo = $info->prenom.' '.$info->nom;
                       $description = $info->description;
                       break;
                   case 'VALIDATE_LABO_REQUEST':
                       $date_labo = $info->date_modif;
                       $comment_labo = $info->validatorLaboComment;
                       $nom_valide_labo = $info->prenom.' '.$info->nom;
                       $description = $info->description;
                       break;
                        //'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;' OR 
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                        $description = $info->description;
                            break;
                    case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        //$comment_payment = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
                        $comment_paiement = $info->payerComment;
                        $description = $info->description;
                        break;
					case 'REFUSE_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                       // $comment_paiement = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
                        $comment_paiement = $info->payerComment;
                        $description = $info->description;
                        break;
				}
               
            }
            
            
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
				'editeur' => $editeur,
                'verificateur' => $verificateur,
                'description' => $description,
				'date_edit' => $date_edit,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
				'validateur' => $validateur,
				'nom_labo' => $nom_labo,
                'comment_paiement' => $comment_paiement,
                'forLaboComment' => $forLaboComment// ajout commentaire � l'attention du labo ( code ER)
            );
        
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        $this->load->view('demandes/toPay', $data);
        
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $users      = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        
        if($this->input->post('payment_status') == 'paid') {
            $dateTreatment = date("d/m/Y");
            
            $payerComment = $this->input->post('payerComment');
            $forLaboComment = $this->input->post('forLaboComment');
            $detail_modif = "Statut <b>" .trans('VALIDATED_LABO'). "</b>" .trans('changeto'). "<b>" .trans('PAID'). "</b><br>";
            $datas = array(
                'id_user'               => $users['id'],
                'id_demande'            => $id,
                'mail'                  => $users['email'],
                'pseudo'                => $users['name'],
				'prenom'                => $users['username'],
                'action'                => 'ACCEPT_REMB_REQUEST',
                'date_modif'            => $resultNow,
                'role'                  => $users['role'],
                'ip'                    => $this->getClientIpServer(),
                'payerComment'          => $payerComment,
                'description'           => $detail_modif
            );
            $this->Audittrail->insertData($datas);
			
            $this->demande->pay($id, $dateTreatment, $payerComment,$forLaboComment);
    	
            $status_msg = array("msg" => "|" .trans('msg_rembourser_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
    
            //Envoyer un email au patient quand il est pay�
            $infopayer = $this->demande->getById($id);
            $email_patient = $infopayer->emailPaiement;
            //$Patient = $this->config->item('copy_email');//************ pour test $etude->laboEmail;
            $this->load->library('email');
            $config = array(
                'protocol'  => 'smtp',
                'smtp_host' => 'ssl://smtp.ionos.fr',
                'smtp_port' => 465,
                'smtp_user' => 'noreply@pharmaspecific.com',
                'smtp_pass' => 'Noreply321!',
                'mailtype'  => 'text',
                'charset'   => 'utf-8',
                'wordwrap' => 'TRUE',
                'wrapchars' => 100,
                'send_multipart'=> 'TRUE',
                'header' => 'Content-type:text/html',
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");
            
            $message  = utf8_encode(trans('hello')).", ";
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= utf8_encode(trans('msg_email_payer'));
            $message .= "\r\n";
            $message .= trans('num_demand').": ".$id;
            $message .= "\r\n";
            $message .= utf8_encode(trans('study')).": ".$infopayer->codeEtude;
            $message .= "\r\n";
            $message .= utf8_encode(trans('mdate_visit')).trans($infopayer->date);
            $message .= "\r\n";
            $message .= trans('nature_of_expense').": ".trans($infopayer->nature);
            $message .= "\r\n";
            $message .= utf8_encode(trans('cout')).": ".$infopayer->cout;
            $message .= "\r\n";
            //ajout commentaire paiement dans le detail de l'email 27072021
            $message .= trans('num_fact').": ".trans($infopayer->numero_cheque)."  ".trans($infopayer->payerComment);
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= utf8_encode(trans('mail_inscription4'));
            
            $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
            $this->email->to($email_patient);
            
            $this->email->bcc('remboursementpatient@pharmaspecific.fr',1);
            $this->email->subject(trans('sujet_msg'));
            $this->email->message($message)  ;
            
            if (!$this->email->send()){
                $status_msg = array('msg' => trans('echec_mail').$this->email->print_debugger());
                $this->session->set_flashdata('status_msg', $status_msg);
            }else{
                $status_msg = array("msg" => "|" .trans('email_payer'));
                $this->session->set_flashdata('status_msg', $status_msg);
            }
            $this->email->clear();
            // unset($this->email);
            
            
             redirect("dashboard/validated_labo");
        }
        
        if($this->input->post('payment_status') == 'refused') {
           
				$dateTreatment = date("d/m/Y");
                $payerComment = $this->input->post('payerComment');
                $forLaboComment = $this->input->post('forLaboComment');
                $detail_modif = "Statut <b>" .trans('VALIDATED_LABO'). "</b>" .trans('changeto'). "<b>" .trans('REJECTED'). "</b><br>";
                $datas = array(
                    'id_user'               => $users['id'],
                    'id_demande'            => $id,
                    'mail'                  => $users['email'],
                    'pseudo'                => $users['name'],
					'prenom'                => $users['username'],
                    'action'                => 'REFUSE_REMB_REQUEST',
                    'date_modif'            => $resultNow,
                    'role'                  => $users['role'],
                    'ip'                    => $this->getClientIpServer(),
                    'description'           => $detail_modif
                );
                 //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                 $roler = $users['role'];
                 $nomr = $users['name'];
                 $this->demande->updateRefus($id, $roler, $nomr);
                $this->Audittrail->insertData($datas);
                
                $this->demande->rejectDemande($id, $dateTreatment, $payerComment,$forLaboComment);
			
        	// envoi mail de notification au patient : email du paiement de la demande refus�e
        	
        	$sDestinataire= $getDemande->emailPaiement;
        	$sExpediteur=$this->config->item('from_email');
        	$SujetMail=trans('mail_subject');
        	
        	
        	$sMsgNotification =   utf8_encode(trans('hello'));
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .=  utf8_encode(str_replace("%s", $id,trans('mail_notification_refus1')));
        	$sMsgNotification .= utf8_encode(str_replace("%s", "PHARMASPECIFIC",trans('mail_notification_refus2')));
        	$sMsgNotification .= "\r\n";
            //suppression utf8_encode pour les commentaires saisies 30/07/2021
        	$sMsgNotification .= str_replace("%s",$payerComment,trans('mail_notification_refus3'));
        	$sMsgNotification .= "\r\n";
        	
        	$sMsgNotification .= utf8_encode(trans('more_info'));
        	
        	$sMsgNotification .= "\r\n";
        	$lien_confirm = "https://remboursement.pharmaspecific.com/";
        	$sMsgNotification .= html_entity_decode($lien_confirm,ENT_HTML5);
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .= utf8_encode(trans('mail_inscription4'));
        	
        	$this->envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification);
        	
        	
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));

                $this->session->set_flashdata('status_msg', $status_msg);

                redirect("dashboard/rejected");
        }
    }
    /**
     * @param number $id : identifiant de la demande concernée
     * Affiche les date de relance de la demande concernée
     * @author Lalaina
     * @version 1.1.3
     */
    public function historiqueRelance($id = 0){
        $data['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($id);
        $this->load->view('demandes/historiqueRelance', $data);
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Mettre à jour  la date de relance de la demande concernée suivi d'un mail de notification
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function relancer($id = 0) {
        $datarelance = $this->demande->getById($id);
        $etude = $this->etude->getById($datarelance->id);
        
        $responsablelabo = $etude->laboEmail;
        $date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data_histo = array(
            "id_demande"=>$id,
            "date_relance"=>$resultNow
        );
        
        $this->historiqueRelance->insertData($data_histo);
        
        //Envoyer un email au labo
        $this->load->library('email');
        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.ionos.fr',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@pharmaspecific.com',
            'smtp_pass' => 'Noreply321!',
            'mailtype'  => 'text',
            'charset'   => 'utf-8',
            'wordwrap' => 'TRUE',
            'wrapchars' => 100,
            'send_multipart'=> 'TRUE',
            'header' => 'Content-type:text/html',
        );
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        
        $message  = utf8_encode('Bonjour, ');
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= utf8_encode("Ce mail notifie que Pharmaspecific vous relance la validation la demande de remboursement ci dessous : ");
        $message .= "\r\n";
        $message .= utf8_encode("N� de la demande : ").$id;
        $message .= "\r\n";
        $message .= utf8_encode("Code Etude  : ").$datarelance->codeEtude;
        $message .= "\r\n";
        $message .= utf8_encode("Code Visite : ").$datarelance->visite;
        $message .= "\r\n";
        $message .= utf8_encode("Nature de la d�pense : ").trans($datarelance->nature);
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= utf8_encode("Exc�llente journ�e");
        
        $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
        $this->email->to($responsablelabo);
        $this->email->cc('remboursementpatient@pharmaspecific.fr','Webmaster Pharmaspecific');
        $this->email->subject('Relance pour validation remboursement');
        $this->email->message($message)  ;
        
        if (!$this->email->send()){
            $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
            $this->session->set_flashdata('status_msg', $status_msg);
        }else{
            $status_msg = array("msg" => "|" .trans('msg_relancer_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
        }
        $this->email->clear();
        // unset($this->email);
        
    
	        redirect("dashboard/pending_labo");
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Mettre à jour le statut de la demande par "payé" ou "refusée" suivi d'un mail de notificatoin
     * @author Lalaina
     * @version 1.1.3
     */
	public function voirp($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
       
        $this->checkDemandStatus($id, "PAID");
        
    	$data = $this->data;
        $data['demande'] = $this->demande->getById($id);
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        
        //$data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $this->load->view('demandes/viewPaid', $data);
        
        if($this->input->post('payment_status') == 'paid') {
        	$dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
    	
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));
            $this->session->set_flashdata('status_msg', $status_msg);

            redirect("dashboard/rejected");
        }
        
        if($this->input->post('payment_status') == 'refused') {
        	$this->demande->rejectDemande($id, date("d/m/Y"));
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * @param number $id : identifiant de la demande mettre é jour
     * Affiche toutes les informations de la demande concernée 
     * @author Lalaina
     * @version 1.1.3
     */
    public function voir($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "REJECTED");
        
    	$data = $this->data;
        $data['demande'] = $this->demande->getById($id);
        $demandes_data = $this->Audittrail->getByDemande($id);
        
		$res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
		$validateur ="";
		$nom_labo="";
		$payeur="";
		$nom_refus="";
		$description="";
		$date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
		$date_paiement = "";
        $comment_paiement ="";
		$role ="";
		$mail ="";
		$label_refus="";
        foreach($demandes_data as $info){
            
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom.' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->description;
                        break;
                   case 'CHECK_REQUEST':
                       $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        break;
                   case 'SEND_LABO_REQUEST':
                       $date_envoi_labo = $info->date_modif;
                       $nom_envoie_labo = $info->prenom.' '.$info->nom;
                       break;
                   case 'VALIDATE_LABO_REQUEST':
                       $date_labo = $info->date_modif;
                       $comment_labo = $info->validatorLaboComment;
                       $nom_valide_labo = $info->prenom.' '.$info->nom;
                       break;
                        //'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;' OR 
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                            break;
					case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
							break;
					case 'REFUSE_REQUEST' OR 'REFUSE_LABO_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
					    $nom_refus = $info->prenom.' '.$info->nom;
						$role = $info->role;
						$mail = $info->mail;
						$label_refus = $info->action;
						$date_verification = $info->date_modif;
						$verificateur = $info->prenom.' '.$info->nom;
						$comment_paiement = $info->payerComment;
						$date_paiement = $info->date_modif;
							break;
                }
               
            }
            
            if($label_refus ==''){
                $label_refus="REFUSE_REQUEST";
            }
            $data['demandeinfo']  = array(
                'id' => $id_demande,
				'editeur' => $editeur,
                'verificateur' => $verificateur,
				'date_edit' => $date_edit,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'description' => $description,
				'validateur' => $validateur,
				'nom_labo' => $nom_labo,
				'payeur' => $payeur,
				'date_paiement' => $date_paiement,
                'comment_paiement' => $comment_paiement,
				'nom_refus' => $nom_refus,
				'role' => $role,
				'mail' => $mail,
				'refus' => $this->demande_action[$label_refus],
                'coderefus' => $label_refus
				
            );
            
        //echo "<script> alert $this->demande_action [$label_refus]</script>"; 
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $this->load->view('demandes/viewRefused', $data);
        
        if($this->input->post('payment_status') == 'paid') {
        	$dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
    	
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));

            $this->session->set_flashdata('status_msg', $status_msg);

            redirect("dashboard/rejected");
        }
        
        if($this->input->post('payment_status') == 'refused') {
        	$this->demande->rejectDemande($id, date("d/m/Y"));
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * Affiche toutes les informations de la demande en attente de validation labo concernée 
     * Mettre à jour le statutde lademende concernée par "Validée par labo" ou  "Refusée" 
     * @author Lalaina
     * @version 1.1.3
     */
    public function voir_enAttente_labo($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "PENDING_LABO");
        
        $data = $this->data;
        $data['nature_deplacement'] = array(
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;�ner',
            'H&agrave;�tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        );
        $data['demande'] = $this->demande->getById($id);
        $demandes_data = $this->Audittrail->getByDemande($id);
        
		$res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
        $validateur ="";
        $nom_labo="";
        $payeur="";
        $nom_refus="";
        $description="";
		$date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
        $date_paiement = "";
        $comment_paiement ="";
        $role ="";
        $mail ="";
        
        foreach($demandes_data as $info){
            
            $id_demande = $info->id_demande;
            switch ($info->action) {
				case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom.' '.$info->nom;
                    $date_edit = $info->date_modif;
                   
                    break;                
                case 'CHECK_REQUEST':
                    $verificateur = $info->prenom.' '.$info->nom;
                    $date_verification = $info->date_modif;
                    $comment_verification = $info->verificatorComment;
                    break;
                case 'SEND_LABO_REQUEST':
                    $date_envoi_labo = $info->date_modif;
                    $nom_envoie_labo = $info->prenom.' '.$info->nom;
                    break;
                case 'VALIDATE_LABO_REQUEST':
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    $nom_valide_labo = $info->prenom.' '.$info->nom;
                    break;
                    //'Validation demande d&eacute;j&agrave;� v&eacute;rifi&eacute;' OR
                case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                        $description = $info->description;
                        break;
                case 'ACCEPT_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    $comment_paiement = $info->payerComment;
                    $payeur = $info->prenom.' '.$info->nom;
                    break;
                case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                    $nom_refus = $info->prenom.' '.$info->nom;
                    $role = $info->role;
                    $mail = $info->mail;
                    $date_paiement = $info->date_modif;
                    $comment_paiement = $info->payerComment;
                    break;
            }
            
        }
        
        
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'verificateur' => $verificateur,
            'date_verification' => $date_verification,
			'editeur' => $editeur,
            'date_edit' => $date_edit,            
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'validateur' => $validateur,
            'nom_labo' => $nom_labo,
            'payeur' => $payeur,
            'description' => $description,
            'date_paiement' => $date_paiement,
            'comment_paiement' => $comment_paiement,
            'nom_refus' => $nom_refus,
            'role' => $role,
            'mail' => $mail,
           
            
        );
        //echo "<script> alert $this->demande_action [$label_refus]</script>";
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $this->load->view('demandes/viewPendingLabo', $data);
        
        if($this->input->post('payment_status') == 'paid') {
            $dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
            
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));
            
            $this->session->set_flashdata('status_msg', $status_msg);
            
            redirect("dashboard/pending_labo");
        }
        
        if($this->input->post('payment_status') == 'refused') {
            $this->demande->rejectDemande($id, date("d/m/Y"));
            
            $status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
            
            $this->session->set_flashdata('status_msg', $status_msg);
            
            redirect("dashboard/pendig_labo");
        }
    }
    /**
     *
     * FUNCTION NON UTILISEE
     */
    private function checkDemandStatus($id, $status) {
        $statusDemand = $this->demande->getById($id);
        
		if(is_array($status))
		{
			if(is_object($statusDemand))
			{
				if(!in_array($statusDemand->statut, $status))
				{
					redirect("users");
				}
			}
			else
			{
				redirect("users");
			}
		}
		else
		{
			if(is_object($statusDemand))
			{
				if($statusDemand->statut != $status)
				{
					redirect("users");
				}
			}
			else
			{
				redirect("users");
			}
		}
    }
    /**
     * @param number $id : identifiant de la demande concerné
     * Affiche et generer un fichier pdf contena ttoutes les informations de la demande concernée
     * @author Elia
     * @version 1.1.3
     */
    public function pdf_demande($id)
    {
        
        $getDemande = $this->demande->getById($id);
        $demandeUser = (array) $getDemande ;
        $user_demande = $demandeUser['id_user'];
        
        if ($this->session->userdata('isUserLoggedIn') && ($user_demande == $this->session->userdata('userId'))) {
            $data = $this->data;
            $demandes_data = $this->Audittrail->getByDemande($id);
            $getDemande = $this->demande->getById($id);
            $data['demande'] = $getDemande;
          
            
         
            $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
           $data['user'] = $user;
            $data['status'] = $this->demande_status;
            $data['demandeinfo']  = array(
                'id_demande' => $id
            );
            
            $id_demande =$id;
            $date_verification = "";
            $comment_verification = "";
            
            $date_labo = "";
            $comment_labo = "";
            
            $date_validation = "";
            $comment_validation ="";
            
            $label_refus="";
            $date_refus ="";
            $comment_refus="";
            
            $date_paiement ="";
            $comment_paiement ="";
            
            foreach($demandes_data as $info){
                
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    
                    case 'CHECK_REQUEST'://verifi�
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                       break;
                       
                    case 'VALIDATE_REQUEST'://valid�
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        break;
                   
                    case 'SEND_LABO_REQUEST':// envoy� au labo
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        break;
                    case 'VALIDATE_LABO_REQUEST': //valid� par labo
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        
                        break;
                    case 'ACCEPT_REMB_REQUEST': //rembours� A FAIRE
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        
                        break;
                    case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                        
                        $label_refus = trans($info->action);
                        $date_refus = $info->date_modif;
                        $comment_refus= $info->verificatorComment.' '. $info->validatorComment.' '.$info->payerComment;
                       break;
                }
                
            }
            
            
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
                'verificateur' => 'PHARMASPECIFIC',
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'date_refus' => $date_refus,
                'label_refus'  => $label_refus,
                'comment_refus' => $comment_refus,
                'date_paiement'  => $date_paiement,
                'comment_paiement' => $comment_paiement,
            );
            
            $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            
            
            
            $this->load->helper('pdf_helper');
            $this->load->view('patients/FormulairePDF/contentpdf',$data);
            
        }else{
        
            redirect('users/login');
       
        }
         
    }
    
    /**
     *
     * @param string sDestinataire : adresse email du destinataire,
     * @param string sExpediteur : adresse email de l'expediteur,
     * @param string $SujetMail : Le sujet du mail
     * @param string $sMsgNotification : le message corps du mail
     *
     * Les paramétres en sortie
     * @return boolean @bEnvoi : vrai si l'email est envoyer , faux en cas d'echec d'evnoi mail
     *
     * Descritpion
     * Envoyer un email de notification au patient
     * @author Elia
     * @version 1.1.3
     */
    public function envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification)
    {
        //SMTP & mail configuration
        $this->load->library('email');
        
        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.ionos.fr',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@pharmaspecific.com',
            'smtp_pass' => 'Noreply321!',
            'mailtype'  => 'text',
            'charset'   => 'utf-8',
            'wordwrap' => 'TRUE',
            'wrapchars' => 100,
            'send_multipart'=> 'TRUE',
            'header' => 'Content-type:text/html',
        );
        
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        
        /* Set email content and send */
        $this->email->from($sExpediteur, 'Pharmaspecific');
        $this->email->cc('formulairepatient@pharmaspecific.fr');
        //$this->email->bcc('remboursementpatient@pharmaspecific.fr',1);
        $this->email->to($sDestinataire);
        $this->email->subject($SujetMail);
        $this->email->message($sMsgNotification);
        
        $envoieMail= false;
        if ($this->email->send()){
            $envoieMail= true;
        }
        
       // $this->email->clear();
        return $envoieMail;
    }
    
}