<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php'; 

/**
 * Une classe pour l'Home'  : importation du GESRP, des Etudes
 * Les codes d'importations sont modifier à la specification de la demande
 * ATTENTION : NE PAS LANCER les methodes sans avoir vérifier le traitement à affectuer
 * Seul l'administrateur de la base de données pourra acceder à ces traitements
 * @author PharmaSpecific
 * @Version 1.1.3
 */
class Home extends CI_Controller 
{	
	/**
     *  Construteur de la classe home
     *  Chargement de tous les models utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    public function __Construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('patient');
        $this->load->model('tier');
        $this->load->model('demande');
        $this->load->model('etude');
        $this->load->model('visite');
        $this->load->model('nature');
        $this->load->model('devise');
        $this->load->model('cinvestigation');
        $this->load->model('centre');
        $this->load->model('user');
		$this->load->model('baremekmcv_model');
        $this->load->model('parametrageetude');/* faniry param fana*/
     }
     
    /**
     *  Affiche la page d'acceuil avec les onglets 
     *  @author Elia
     *  @version 1.1.3
     */
    public function index(){
        //echo '****load index()***';
        $data['datas'] = 'ok';
        if ($this->session->userdata('role') == "administrator"  && $this->session->userdata('type_user') == "A"){
            $this->load->view('users/init_bdd', $data);
        }else{
        $this->load->view('patients/index', $data);
        }
        
        
    }
    
    /**
     *  Affiche la page d'acceuil avec les onglets 
     *  @author Elia
     *  @version 1.1.3
     */
    public function index2()
    {
        
        $data = array();
        
        $data["etudes"] = $this->etude->getEtudes();
        
        $data["patients"] = $this->patient->getAllPatientByInvestigation($this->session->userdata('userId'));
        
        if($this->session->userdata('patient_success_msg')){
            $data['patient_success_msg'] = $this->session->userdata('patient_success_msg');
            $this->session->unset_userdata('patient_success_msg');
        }
        if($this->session->userdata('patient_error_msg')){
            $data['patient_error_msg'] = $this->session->userdata('patient_error_msg');
            $this->session->unset_userdata('patient_error_msg');
        }
        if($this->input->post('loginSubmit')){
            $this->form_validation->set_rules('codeEtude', 'Text', 'required', array('required' => trans('required_codeEtude')));
            //$this->form_validation->set_rules('noPatient', 'Text', 'trim|required|callback_numeric_dash', array('required' => trans('required_noPatient')));
            //$this->form_validation->set_rules('noCentre', 'Text', 'trim|required|callback_numeric_dash', array('required' => trans('required_noCentre')));
            
            //Définir la valeur de la variable par défaut $code_etude
            $data['code_etude'] = $this->input->post('codeEtude');
            //$data['noCentre'] = $this->input->post('noCentre');
            if ($this->form_validation->run() == true) {
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                    'code'=>ltrim(rtrim($this->input->post('codeEtude'))),
                    'idDevise'=> $this->session->userdata('iddevise')
                );
                $checkEtude = $this->etude->getRows($con);
                
                $con1['returnType'] = 'single';
                $con1['conditions'] = array(
                    'id_patient'=>$this->input->post('ListnoPatient')
                );
                $checkPatient = $this->patient->getRows($con1);
                
                $con2['returnType'] = 'single';
                $con2['conditions'] = array(
                    'noCentre'=>ltrim(rtrim($this->input->post('noCentre'))),
                    //'id_etudes'=>$this->input->post('id_etudes')
                );
                // on desactive le control no centre d'abord  car les donn饠ne sont pas pretes=
                
                //$checkCentre = $this->centre->getRows($con2);
                $id_patient=0;
                if ($checkPatient){
                    $id_patient = $checkPatient['id_patient'];
                    $no_patient = $checkPatient['noPatient'];
                }else{
                    $no_patient =$this->input->post('noPatient');
                }
                
                if($checkEtude){
                    $dataPatient = array(
                        'idEtude'=>$checkEtude['id'],
                       
                        'noPatient' =>$no_patient,
                        'id_patient'    =>$id_patient,
                        'noCentre'=>$this->input->post('noCentre'),
                        //'initialesPatient'=>$this->input->post('initialesPatient'),
                        'dateReception'=>date("d/m/Y"),
                        'dateTreatment'=>date("d/m/Y")
                    );
                    $this->session->set_userdata('isPatientLoggedIn',TRUE);
                    $this->session->set_userdata('dataPatient',$dataPatient);
                    // ajout session pour garder le cout fixe du VP by Elia 25/08/2021
                    $dataPatientEtude = array(
                        'idEtude'=>$checkEtude['id'],
                        'codeEtude'=>$checkEtude['code'],
                        'pays'=>$checkEtude['pays'],
                        'cout_kmVP' =>$checkEtude['cout_kmVP'],
                        'cout_Kmfixe'   =>$checkEtude['cout_Kmfixe'],
                        'pays'  =>$checkEtude['pays'],
                        'noPatient' =>$no_patient,
                        'id_patient'    =>$id_patient,
                        'noCentre'=>$this->input->post('noCentre'),
                        //'initialesPatient'=>$this->input->post('initialesPatient'),
                        'dateReception'=>date("d/m/Y"),
                        'dateTreatment'=>date("d/m/Y")
                    );
                    $this->session->set_userdata('dataPatientEtude',$dataPatientEtude);
                    
                    /* if (!$checkCentre){
                     $data['error_msg'] = trans('error_msg_nocentre');
                     }else{
                     redirect('home/form');
                     }*/
                    redirect('home/form');
                }else{
                    $data['error_msg'] = trans('error_msg_code_etude').' '.$this->session->userdata('devise');
                }
                
            }
        }
        $this->load->view('patients/home', $data);
    }
    
    /**
     *  Affiche la page formulaire 
     *  @author Elia
     *  @version 1.1.3
     */
    public function form()
    {
       
      /*  $this->load->helper('date', 'url');
        $client_id      = $this->config->item('client_id');
        $client_secret  = $this->config->item('client_secret');
        $access_token   = $this->config->item('access_token');
        
        $appDropBox     = new Kunnu\Dropbox\DropboxApp($client_id, $client_secret, $access_token);
        $dropbox = new Kunnu\Dropbox\Dropbox($appDropBox);
       */ 
        
        $data = array();
        //$data["visite"] = $this->visite->getAllVisites();
		$data["liste_chevaux"] = $this->baremekmcv_model->findAll();
       
        if($this->session->userdata('isPatientLoggedIn')){
            $this->load->model('User');
            $data['infoUser'] = $this->User->getRows(array('id' => $this->session->userdata('userId')));
            $datas_patients = $this->session->userdata('dataPatient');
            // recuperation  de la session contenant la valeur du cot fixe VP by ELia 25/8/21
            $datas_patientetudes = $this->session->userdata('dataPatientEtude');
            /* faniry param */
            /* if (intval($datas_patientetudes['idEtude'])==183) {
                $natId=[1,2,13,14,15,16,18,19,20,24];
                $data["nature"] = $this->nature->getAllNaturesidIn($natId);
            }else{
                $data["nature"] = $this->nature->getAllNatures();
            } */
            /* faniry param */
            /* faniry param*/
            $data['etude'] = $this->etude->getEtudeDetails($datas_patientetudes['idEtude']);
            $data['natures'] = $this->etude->getNaturesForEtude($datas_patientetudes['idEtude']);
            /* faniry param */
            
            $data['tier'] =    $this->tier->getRows(array('id_centreInvestigation' => $this->session->userdata('userId')));
            
            $data["patientsindex2"]= $datas_patients;
            $data["patients"] = $this->patient->getPatientById($datas_patients['id_patient']);
           // echo '$datas_patients == '.$datas_patients['id_patient'];
            
            if($this->input->post('formSubmit')){
                $this->form_validation->set_rules('prenomDemandeur', 'PrÃ©nom', 'trim');
				$this->form_validation->set_rules('prenomDemandeur', 'PrÃ©nom', 'min_length[5]');
                $this->form_validation->set_rules('nomDemandeur', 'Nom', 'trim');
                $this->form_validation->set_rules('nomDemandeur', 'Nom', 'min_length[5]');
                
                if($_POST["prenomDemandeur"]=="") { $_POST["prenomDemandeur"] .=  $data['infoUser']['username'] ; }
                if($_POST["nomDemandeur"]=="") { $_POST["nomDemandeur"] .=  $data['infoUser']['name'] ; }
                
                $val = true ;

                if (/**$this->form_validation->run() == true*/  $val == true ) {
                    $config = array(
                        'upload_path' => "./documents/",
                        'allowed_types' => "gif|jpg|png|jpeg|pdf",
                        'overwrite' => TRUE,
                        'max_size' => "8000000"
                    );
                    $this->load->library('upload', $config);
                    
                    $demandeData = array();
                    $demandeDataError = array();
                    
                    $demandeTmp_file_uploaded = array();
                    
                    
                    $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
                    $nom="";
                    $prenom="";
                    if ($this->input->post('nomP') != ""){
                        $nom = strip_tags($this->input->post('nomP'));
                    }else{
                        $nom = strip_tags($this->input->post('nomPatient'));
                    }
                    if ($this->input->post('prenomP') != ""){
                        $prenom = strip_tags($this->input->post('prenomP'));
                    }else{
                        $prenom = strip_tags($this->input->post('prenomPatient'));
                    }
                    
                    $initiale ="";
                    if ($prenom != "" && $nom != ""){
                        $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
                    }
                    //Renommer les justificatifs, RIB et carte grise par :
                   // ETUDE_NUMERO DE CENTRE_NOM_PRENOM
                    
                    $filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
                    $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
                    $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
                    //Upload Pj total if existent
                    if(!empty($_FILES["justificatifTotal"]["name"]))
                    {
                       /* $target_dir = $this->config->item('folder_name_justificatif');
                        
                        $file_extension = pathinfo($_FILES["justificatifTotal"]["name"], PATHINFO_EXTENSION);
                        $filenamePjTotal .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenamePjTotal;
                        
                        move_uploaded_file($_FILES["justificatifTotal"]["tmp_name"], $target_file);
                        
                        $pjUploadTotal = $filenamePjTotal;*/
                        // traitement dropbox
                        /*  try {
                         $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
                         $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_rib').$filenameRib, ['autorename' => true]);
                         } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                         echo $e->getMessage();
                         }
                         */
                        $pjUploadTotal =$this->input->post('nouveau_justificatifTotal');
                    }
                    
                    //Upload RIB if existent
                    $ribUpload ="";
                    if(!empty($_FILES["ribToDropboxPatient"]["name"]))
                    {
                            /*$target_dir = $this->config->item('folder_name_rib');

                            $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                            $filenameRib .= "." . $file_extension;
                           
                            $target_file = $target_dir . $filenameRib;
                            
                            //à commenter pour tester
                            move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);

                            $ribUpload = $filenameRib;*/
                            // traitement dropbox
                          /*  try {
                                $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
                                $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_rib').$filenameRib, ['autorename' => true]);
                            } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                                echo $e->getMessage();
                            }
                        */
                        $ribUpload =$this->input->post('nouveau-ribUpload');
                    }else if(!empty($_FILES["ribToDropboxTier"]["name"]))
                    {
                       /* $target_dir = $this->config->item('folder_name_rib');

                            $file_extension = pathinfo($_FILES["ribToDropboxTier"]["name"], PATHINFO_EXTENSION);
                            $filenameRib .= "." . $file_extension;
                            $target_file = $target_dir . $filenameRib;
                            
                            //à commenter pour tester
                            move_uploaded_file($_FILES["ribToDropboxTier"]["tmp_name"], $target_file);

                            $ribUpload = $filenameRib;*/

                            
                           // traitement dropbox
                         /*   try {
                                $dropboxFile2    = new Kunnu\Dropbox\DropboxFile($target_file);
                                $uploadedFile2 = $dropbox->upload($dropboxFile2,"/".$this->config->item('folder_name_rib').$filenameRib, ['autorename' => true]);
                            } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                                echo $e->getMessage();
                            }
                            */
                            
                        $ribUpload =$this->input->post('nouveau-ribUpload');
                     }
                    else
                    {
                        if($this->input->post('statusRibPatient') == 'first_demand' || $this->input->post('statusRibPatient') == 'returning_patient'){
                            
                            $ribUpload = $this->input->post('ribUpload');
                        }
                    }
                    
                    $cntError = 0;
                    $doublon = "";
					$i=1;
                    $nbrDoublon = 0;
                    $depenseStore=$this->input->post('depenses');
                    $champs_form_etape2 = 0;
                    foreach($this->input->post('depenses') as $cnt => $depense) {

                        /* fiche 104 */
                        $idTypeVisite = isset($depense['type_visite']) ? strip_tags($depense['type_visite']) : null;

                        if ($idTypeVisite !== null) {
                            $exists = $this->db->get_where('typedevisite', ['id' => $idTypeVisite])->row();
                            if (!$exists) {
                                $idTypeVisite = null; // Réinitialisez si l'ID n'existe pas
                            }
                        }
                        /* fiche 104 */
                        
                        if (!empty($depense['dateplus'])) {
                            $dates = explode(',', $depense['dateplus']);
                            foreach ($dates as $date) {
                                //var_dump($demandeData);
                                $date = trim($date);
                                $con['returnType'] = 'single';
                                $con['conditions'] = array();
                                if (intval($datas_patients['idEtude'])==183) {
                                        $accompagnate =0;
                                        if (isset($depense['accompagnateur'])){
                                            $accompagnate =1;
                                        }
                                        $con['conditions'] = array(
                                            'idEtude' => intval($datas_patients['idEtude']),
                                            'noCentre' =>$datas_patients['noCentre'],
                                            'noPatient' => $datas_patients['noPatient'],
                                            'nature' => strip_tags($depense['nature']),
                                            'date' => $date,
                                            'cout' => floatval($depense['cout']),
                                            'accompagnateur' =>$accompagnate
                                        );
                                    }else{
                                        $con['conditions'] = array(
                                            'idEtude' => intval($datas_patients['idEtude']),
                                            'noCentre' =>$datas_patients['noCentre'],
                                            'noPatient' => $datas_patients['noPatient'],
                                            'nature' => strip_tags($depense['nature']),
                                            'date' => $date,
                                            'cout' => floatval($depense['cout'])
                                        );
                                    }
                                    $nbrInsertion=0;
                                    $accompagnate1 =0;
                                    if (isset($depense['accompagnateur'])){
                                        $accompagnate1 =1;
                                    }
                                        foreach ($depenseStore as $key => $value) {
                                            if (intval($datas_patients['idEtude'])==183) {
                                                $accompagnate2 =0;
                                                    if (isset($value['accompagnateur'])){
                                                        $accompagnate2 =1;
                                                    }
                                                if ($accompagnate1==$accompagnate2 && $value['nature']==strip_tags($depense['nature']) && $value['date']==$depense['date'] && $value['cout']==floatval($depense['cout'])) {
                                                $nbrInsertion=$nbrInsertion+1;
                                                }
                                            }else{
                                                if ($value['nature']==strip_tags($depense['nature']) && $value['date']==$depense['date'] && $value['cout']==floatval($depense['cout'])) {
                                                    $nbrInsertion=$nbrInsertion+1;
                                                }
                                            }
                                    }
                                    if ($nbrInsertion >=2) {
                                            $nbrDoublon++;
                                            $nature = $this->nature->getById($depense['nature']);
                                            $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                                            $doublon .= trans('doublon_demande') .$codeEtude->code.
                                            ", noCentre : " . $datas_patients['noCentre'].
                                            ", noPatient :" . $datas_patients['noPatient'].
                                            ", nature : " .trans($nature->code).
                                            ", date de visite  :" . $date .
                                            " ,cout : " . strip_tags($depense['cout'])."Euros.<br>";
                                        }else{
                                                $checkDoublon = array();
                                                if (intval($datas_patients['idEtude'])==183) {                                
                                                    $checkDoublon = $this->demande->getDoublonInsertionida205($con['conditions']);
                                                }else{                                
                                                    $checkDoublon = $this->demande->getDoublonInsertion($con['conditions']);
                                                    }
                                                if(count($checkDoublon)!=0){
                                                    $nbrDoublon++;
                                                    $nature = $this->nature->getById($depense['nature']);
                                                    $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                                                    $doublon .= trans('doublon_demande') .$codeEtude->code.
                                                    ", noCentre : " . $datas_patients['noCentre'].
                                                    ", noPatient :" . $datas_patients['noPatient'].
                                                    ", nature : " .trans($nature->code).
                                                    ", date de visite  :" . $date .
                                                    " ,cout : " . strip_tags($depense['cout'])."Euros.<br>";
                                                }else{
                                                    $PjUpload ="";
                                                    if ((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur')))){   
                                                        if ($depense['nature'] == 19 || $depense['nature'] == 18){
                                                            if(isset($_FILES["depenses"]["name"][$cnt]["carte_grise"]) && !empty($_FILES["depenses"]["name"][$cnt]["carte_grise"])){
                                                                $PjUpload =$this->input->post('nouveau_justificatif_grise-'.$cnt);
                                                            }
                                                        }else{
                                                            if(isset($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"]) && !empty($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"])){
                                                                $PjUpload =$this->input->post('nouveau_justificatif-'.$cnt);
                                                            }
                                                        }
                                                        if  (!empty($pjUploadTotal) && $pjUploadTotal != ""){
                                                            $PjUpload = $this->input->post('nouveau_justificatifTotal');
                                                        }
                                                        $parametragepj = $this->parametrageetude->getByNature($depense['nature'],$datas_patients['idEtude']);
                                                        if ($parametragepj) {   
                                                            $coutParametrageEtude = $parametragepj[0]->cout;
                                                            $symboleParametrageEtude = $parametragepj[0]->symbole;
                                                                if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>=') {
                                                                    if (floatval($coutParametrageEtude) > floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>') {
                                                                    if (floatval($coutParametrageEtude) >= floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<') {
                                                                    if (floatval($coutParametrageEtude) <= floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<=') {
                                                                    if (floatval($coutParametrageEtude) < floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '≠') {
                                                                    if (floatval($coutParametrageEtude) == floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == 'sans') {
                                                                        $PjUpload=null;
                                                                }
                                                        }
                                                        if ($this->input->post('nomP') != ""){
                                                            $nom = strip_tags($this->input->post('nomP')); 
                                                        }else{
                                                            $nom = strip_tags($this->input->post('nomPatient')); 
                                                        }
                                                        if ($this->input->post('prenomP') != ""){
                                                            $prenom = strip_tags($this->input->post('prenomP'));
                                                        }else{
                                                            $prenom = strip_tags($this->input->post('prenomPatient'));
                                                        }
                                            
                                                        $initiale ="";
                                                            if ($prenom != "" && $nom != ""){
                                                                $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
                                                            }
                                                        $nomBenef =$nom;
                                                        $prenomBenef =$prenom;
                                                        $nbr_cv = '';
                                                            if (isset($depense['nb_cv'])) {
                                                                $nbr_cv=strip_tags($depense['nb_cv']);
                                                            }
                                                            if($data['infoUser']['type_user'] == 'T' && $this->input->post('paiement-destination') == "PATIENT"){
                                                                $nomBenef= $data['infoUser']['name'];
                                                                $prenomBenef=$data['infoUser']['username'];
                                                            }
                                                        $demandeData[$champs_form_etape2] = $this->session->userdata('dataPatient');
                                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['id_user'] = $this->session->userdata('userId');
                                                        $demandeData[$champs_form_etape2]['nom'] = $nom;
                                                        $demandeData[$champs_form_etape2]['prenom'] = $prenom;
                                                        $demandeData[$champs_form_etape2]['initialesPatient'] = $initiale;
                                                        $demandeData[$champs_form_etape2]['numero_cheque'] = strip_tags($depense['num_fact']);
                                                        /* fiche 104 */
                                                        $demandeData[$champs_form_etape2]['idTypeVisite'] = $idTypeVisite;
                                                        /* fiche 104 */
                                                        $demandeData[$champs_form_etape2]['nature'] = strip_tags($depense['nature']);
                                                        $demandeData[$champs_form_etape2]['nb_cv'] = $nbr_cv;
                                                        $demandeData[$champs_form_etape2]['lieu_depart'] = isset($depense['lieu_depart']) ? strip_tags($depense['lieu_depart']) : "";
                                                        $demandeData[$champs_form_etape2]['lieu_arrivee'] = isset($depense['lieu_arrivee']) ? strip_tags($depense['lieu_arrivee']) : "";
                                                        $demandeData[$champs_form_etape2]['carte_grise'] = "";
                                                        $demandeData[$champs_form_etape2]['distance_trajet'] = strip_tags($depense['distance_trajet']);
                                                        $demandeData[$champs_form_etape2]['date'] = $date;
                                                        $demandeData[$champs_form_etape2]['cout'] = strip_tags($depense['cout']);
                                                        $demandeData[$champs_form_etape2]['typePaiement'] = $this->session->userdata("typeUser") === "T" && strip_tags($this->input->post('paiement-destination')) === "PATIENT"
                                                            ? "TIER" : strip_tags($this->input->post('paiement-destination'));
                                                        $demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                                        $demandeData[$champs_form_etape2]['nomPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? $prenomBenef . " " . $nomBenef : strip_tags($this->input->post('nomTier'));
                                                        $demandeData[$champs_form_etape2]['adressePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('adresse')) : strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['emailPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                                        $demandeData[$champs_form_etape2]['telephonePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('telephone')) : strip_tags($this->input->post('telephoneTier'));
                                                        $demandeData[$champs_form_etape2]['statusRib'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('statusRibPatient')) : strip_tags($this->input->post('statusRibTier'));
                                                        $demandeData[$champs_form_etape2]['ribPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ribPatient')) : strip_tags($this->input->post('ribTier'));
                                                        $demandeData[$champs_form_etape2]['justificatif'] = $PjUpload;
                                                        $demandeData[$champs_form_etape2]['ribUpload'] = $ribUpload;
                                                        $demandeData[$champs_form_etape2]['paysPatient'] = strip_tags($this->input->post('pays'));
                                                        $demandeData[$champs_form_etape2]['villePatient'] = strip_tags($this->input->post('ville'));
                                                        $demandeData[$champs_form_etape2]['zipPatient'] = strip_tags($this->input->post('zipcode'));
                                                        $demandeData[$champs_form_etape2]['immeublePatient'] = strip_tags($this->input->post('immeuble'));
                                                        $demandeData[$champs_form_etape2]['ruePatient'] = strip_tags($this->input->post('rue'));
                                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                                        $demandeData[$champs_form_etape2]['paysTiers'] = strip_tags($this->input->post('pays-tier'));
                                                        $demandeData[$champs_form_etape2]['villeTiers'] = strip_tags($this->input->post('ville-tier'));
                                                        $demandeData[$champs_form_etape2]['zipTiers'] = strip_tags($this->input->post('zipcode-tier'));
                                                        $demandeData[$champs_form_etape2]['immeubleTiers'] = (!empty($this->input->post('immeuble-tier'))) ? strip_tags($this->input->post('immeuble-tier')) : "";
                                                        $demandeData[$champs_form_etape2]['rueTiers'] = strip_tags($this->input->post('rue-tier'));
                                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['id_patient'] = '0';
                                                        $demandeData[$champs_form_etape2]['idDevise'] = $this->session->userdata('iddevise');
                                                        $demandeData[$champs_form_etape2]['id_nb_cv'] = $nbr_cv;
                                                        $demandeData[$champs_form_etape2]['paysPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('paysPaiementPatient')) : strip_tags($this->input->post('paysPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['villePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('villePaiementPatient')) : strip_tags($this->input->post('villePaiementTier'));
                                                        $demandeData[$champs_form_etape2]['codepostalPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('codepostalPaiementPatient')) : strip_tags($this->input->post('codepostalPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['ruePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ruePaiementPatient')) : strip_tags($this->input->post('ruePaiementTier'));
                                                        $demandeData[$champs_form_etape2]['bicPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['name_bankPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                                        $accompagnateur = 0;
                                                            if (isset($depense['accompagnateur'])){
                                                                $accompagnateur =1;
                                                            }
                                                        $demandeData[$champs_form_etape2]['accompagnateur']  = $accompagnateur;
                                                    }else{
                                                        $demandeDataError[$champs_form_etape2]['error'] = array('error' => $this->upload->display_errors());
                                                        $cntError++;
                                                    } 
                                                }
            
                                            }
                                            $champs_form_etape2++;

                            }
                            $champs_form_etape2++;


                        }else{
                                $date = trim($depense['date']);
                                $con['returnType'] = 'single';
                                $con['conditions'] = array();
                                if (intval($datas_patients['idEtude'])==183) {
                                        $accompagnate =0;
                                        if (isset($depense['accompagnateur'])){
                                            $accompagnate =1;
                                        }
                                        $con['conditions'] = array(
                                            'idEtude' => intval($datas_patients['idEtude']),
                                            'noCentre' =>$datas_patients['noCentre'],
                                            'noPatient' => $datas_patients['noPatient'],
                                            'nature' => strip_tags($depense['nature']),
                                            'date' => $date,
                                            'cout' => floatval($depense['cout']),
                                            'accompagnateur' =>$accompagnate
                                        );
                                    }else{
                                        $con['conditions'] = array(
                                            'idEtude' => intval($datas_patients['idEtude']),
                                            'noCentre' =>$datas_patients['noCentre'],
                                            'noPatient' => $datas_patients['noPatient'],
                                            'nature' => strip_tags($depense['nature']),
                                            'date' => $date,
                                            'cout' => floatval($depense['cout'])
                                        );
                                    }
                                    $nbrInsertion=0;
                                    $accompagnate1 =0;
                                    if (isset($depense['accompagnateur'])){
                                        $accompagnate1 =1;
                                    }
                                        foreach ($depenseStore as $key => $value) {
                                            if (intval($datas_patients['idEtude'])==183) {
                                                $accompagnate2 =0;
                                                    if (isset($value['accompagnateur'])){
                                                        $accompagnate2 =1;
                                                    }
                                                if ($accompagnate1==$accompagnate2 && $value['nature']==strip_tags($depense['nature']) && $value['date']==$depense['date'] && $value['cout']==floatval($depense['cout'])) {
                                                $nbrInsertion=$nbrInsertion+1;
                                                }
                                            }else{
                                                if ($value['nature']==strip_tags($depense['nature']) && $value['date']==$depense['date'] && $value['cout']==floatval($depense['cout'])) {
                                                    $nbrInsertion=$nbrInsertion+1;
                                                }
                                            }
                                    }
                                    if ($nbrInsertion >=2) {
                                            $nbrDoublon++;
                                            $nature = $this->nature->getById($depense['nature']);
                                            $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                                            $doublon .= trans('doublon_demande') .$codeEtude->code.
                                            ", noCentre : " . $datas_patients['noCentre'].
                                            ", noPatient :" . $datas_patients['noPatient'].
                                            ", nature : " .trans($nature->code).
                                            ", date de visite  :" . $date .
                                            " ,cout : " . strip_tags($depense['cout'])."Euros.<br>";
                                        }else{
                                                $checkDoublon = array();
                                                if (intval($datas_patients['idEtude'])==183) {                                
                                                    $checkDoublon = $this->demande->getDoublonInsertionida205($con['conditions']);
                                                }else{                                
                                                    $checkDoublon = $this->demande->getDoublonInsertion($con['conditions']);
                                                    }
                                                if(count($checkDoublon)!=0){
                                                    $nbrDoublon++;
                                                    $nature = $this->nature->getById($depense['nature']);
                                                    $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                                                    $doublon .= trans('doublon_demande') .$codeEtude->code.
                                                    ", noCentre : " . $datas_patients['noCentre'].
                                                    ", noPatient :" . $datas_patients['noPatient'].
                                                    ", nature : " .trans($nature->code).
                                                    ", date de visite  :" . $date .
                                                    " ,cout : " . strip_tags($depense['cout'])."Euros.<br>";
                                                }else{
                                                    $PjUpload ="";
                                                    if ((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur')))){   
                                                        if ($depense['nature'] == 19 || $depense['nature'] == 18){
                                                            if(isset($_FILES["depenses"]["name"][$cnt]["carte_grise"]) && !empty($_FILES["depenses"]["name"][$cnt]["carte_grise"])){
                                                                $PjUpload =$this->input->post('nouveau_justificatif_grise-'.$cnt);
                                                            }
                                                        }else{
                                                            if(isset($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"]) && !empty($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"])){
                                                                $PjUpload =$this->input->post('nouveau_justificatif-'.$cnt);
                                                            }
                                                        }
                                                        if  (!empty($pjUploadTotal) && $pjUploadTotal != ""){
                                                            $PjUpload = $this->input->post('nouveau_justificatifTotal');
                                                        }
                                                        $parametragepj = $this->parametrageetude->getByNature($depense['nature'],$datas_patients['idEtude']);
                                                        if ($parametragepj) {   
                                                            $coutParametrageEtude = $parametragepj[0]->cout;
                                                            $symboleParametrageEtude = $parametragepj[0]->symbole;
                                                                if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>=') {
                                                                    if (floatval($coutParametrageEtude) > floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>') {
                                                                    if (floatval($coutParametrageEtude) >= floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<') {
                                                                    if (floatval($coutParametrageEtude) <= floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<=') {
                                                                    if (floatval($coutParametrageEtude) < floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '≠') {
                                                                    if (floatval($coutParametrageEtude) == floatval(strip_tags($depense['cout']))){
                                                                        $PjUpload=null;
                                                                    }
                                                                }else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == 'sans') {
                                                                        $PjUpload=null;
                                                                }
                                                        }
                                                        if ($this->input->post('nomP') != ""){
                                                            $nom = strip_tags($this->input->post('nomP')); 
                                                        }else{
                                                            $nom = strip_tags($this->input->post('nomPatient')); 
                                                        }
                                                        if ($this->input->post('prenomP') != ""){
                                                            $prenom = strip_tags($this->input->post('prenomP'));
                                                        }else{
                                                            $prenom = strip_tags($this->input->post('prenomPatient'));
                                                        }
                                            
                                                        $initiale ="";
                                                            if ($prenom != "" && $nom != ""){
                                                                $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
                                                            }
                                                        $nomBenef =$nom;
                                                        $prenomBenef =$prenom;
                                                        $nbr_cv = '';
                                                            if (isset($depense['nb_cv'])) {
                                                                $nbr_cv=strip_tags($depense['nb_cv']);
                                                            }
                                                            if($data['infoUser']['type_user'] == 'T' && $this->input->post('paiement-destination') == "PATIENT"){
                                                                $nomBenef= $data['infoUser']['name'];
                                                                $prenomBenef=$data['infoUser']['username'];
                                                            }
                                                        $demandeData[$champs_form_etape2] = $this->session->userdata('dataPatient');
                                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['id_user'] = $this->session->userdata('userId');
                                                        $demandeData[$champs_form_etape2]['nom'] = $nom;
                                                        $demandeData[$champs_form_etape2]['prenom'] = $prenom;
                                                        $demandeData[$champs_form_etape2]['initialesPatient'] = $initiale;
                                                        $demandeData[$champs_form_etape2]['numero_cheque'] = strip_tags($depense['num_fact']);
                                                        /* fiche 104 */
                                                        $demandeData[$champs_form_etape2]['idTypeVisite'] = $idTypeVisite;
                                                        /* fiche 104 */
                                                        $demandeData[$champs_form_etape2]['nature'] = strip_tags($depense['nature']);
                                                        $demandeData[$champs_form_etape2]['nb_cv'] = $nbr_cv;
                                                        $demandeData[$champs_form_etape2]['lieu_depart'] = isset($depense['lieu_depart']) ? strip_tags($depense['lieu_depart']) : "";
                                                        $demandeData[$champs_form_etape2]['lieu_arrivee'] = isset($depense['lieu_arrivee']) ? strip_tags($depense['lieu_arrivee']) : "";
                                                        $demandeData[$champs_form_etape2]['carte_grise'] = "";
                                                        $demandeData[$champs_form_etape2]['distance_trajet'] = strip_tags($depense['distance_trajet']);
                                                        $demandeData[$champs_form_etape2]['date'] = $date;
                                                        $demandeData[$champs_form_etape2]['cout'] = strip_tags($depense['cout']);
                                                        $demandeData[$champs_form_etape2]['typePaiement'] = $this->session->userdata("typeUser") === "T" && strip_tags($this->input->post('paiement-destination')) === "PATIENT"
                                                            ? "TIER" : strip_tags($this->input->post('paiement-destination'));
                                                        $demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                                        $demandeData[$champs_form_etape2]['nomPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? $prenomBenef . " " . $nomBenef : strip_tags($this->input->post('nomTier'));
                                                        $demandeData[$champs_form_etape2]['adressePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('adresse')) : strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['emailPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                                        $demandeData[$champs_form_etape2]['telephonePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('telephone')) : strip_tags($this->input->post('telephoneTier'));
                                                        $demandeData[$champs_form_etape2]['statusRib'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('statusRibPatient')) : strip_tags($this->input->post('statusRibTier'));
                                                        $demandeData[$champs_form_etape2]['ribPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ribPatient')) : strip_tags($this->input->post('ribTier'));
                                                        $demandeData[$champs_form_etape2]['justificatif'] = $PjUpload;
                                                        $demandeData[$champs_form_etape2]['ribUpload'] = $ribUpload;
                                                        $demandeData[$champs_form_etape2]['paysPatient'] = strip_tags($this->input->post('pays'));
                                                        $demandeData[$champs_form_etape2]['villePatient'] = strip_tags($this->input->post('ville'));
                                                        $demandeData[$champs_form_etape2]['zipPatient'] = strip_tags($this->input->post('zipcode'));
                                                        $demandeData[$champs_form_etape2]['immeublePatient'] = strip_tags($this->input->post('immeuble'));
                                                        $demandeData[$champs_form_etape2]['ruePatient'] = strip_tags($this->input->post('rue'));
                                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                                        $demandeData[$champs_form_etape2]['paysTiers'] = strip_tags($this->input->post('pays-tier'));
                                                        $demandeData[$champs_form_etape2]['villeTiers'] = strip_tags($this->input->post('ville-tier'));
                                                        $demandeData[$champs_form_etape2]['zipTiers'] = strip_tags($this->input->post('zipcode-tier'));
                                                        $demandeData[$champs_form_etape2]['immeubleTiers'] = (!empty($this->input->post('immeuble-tier'))) ? strip_tags($this->input->post('immeuble-tier')) : "";
                                                        $demandeData[$champs_form_etape2]['rueTiers'] = strip_tags($this->input->post('rue-tier'));
                                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                                        $demandeData[$champs_form_etape2]['id_patient'] = '0';
                                                        $demandeData[$champs_form_etape2]['idDevise'] = $this->session->userdata('iddevise');
                                                        $demandeData[$champs_form_etape2]['id_nb_cv'] = $nbr_cv;
                                                        $demandeData[$champs_form_etape2]['paysPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('paysPaiementPatient')) : strip_tags($this->input->post('paysPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['villePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('villePaiementPatient')) : strip_tags($this->input->post('villePaiementTier'));
                                                        $demandeData[$champs_form_etape2]['codepostalPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('codepostalPaiementPatient')) : strip_tags($this->input->post('codepostalPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['ruePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ruePaiementPatient')) : strip_tags($this->input->post('ruePaiementTier'));
                                                        $demandeData[$champs_form_etape2]['bicPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                                        $demandeData[$champs_form_etape2]['name_bankPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                                        $accompagnateur = 0;
                                                            if (isset($depense['accompagnateur'])){
                                                                $accompagnateur =1;
                                                            }
                                                        $demandeData[$champs_form_etape2]['accompagnateur']  = $accompagnateur;
                                                    }else{
                                                        $demandeDataError[$champs_form_etape2]['error'] = array('error' => $this->upload->display_errors());
                                                        $cntError++;
                                                    } 
                                                }
            
                                            }
                                            $champs_form_etape2++;

                            



                        }

                            
                    }//foreach
                    
                    if($cntError > 0 ) {
                        $this->session->set_userdata('error_msg_data', $demandeDataError);
						$this->session->set_flashdata('prenom', $_POST["prenom"]);
						$this->session->set_flashdata('nom', $_POST["nom"]);
                        redirect('home/form');
                    } else {
                        $insert = false;
                        if ( $doublon != ""){
                           
                            $doublon = trans('confirm_msg_after_new_request10').$doublon;
                        }
                        $status_msg = array('msg' => $doublon);
                        $this->session->set_flashdata('status_msg', $status_msg);
                        //test PJ non envoyer ajouter by Bruce 12112021
                        /*$resultat_insertion_pj="";
                        $resultat_insertion_pjmail= array();
                        $i=0;
                        if (count($demandeTmp_file_uploaded)>0) {
                            foreach ($demandeTmp_file_uploaded as $key=> $demande_pj) {
                                $target_dir_pj = $this->config->item('folder_name_justificatif');
                                $dirtory=$target_dir_pj . $demande_pj['justificatif'];
                                $name_pj= $demande_pj['nom_file_tmp'];
                                if (!file_exists($dirtory)) {
                                    if ($i!=0) {
                                        $resultat_insertion_pj.="</br><span style='color: red;font-size: 15px;'>".trans('pj_non_envoye').$name_pj." ".trans('pj_non_envoye1')."</span>";
                                    }else{                                            
                                        $resultat_insertion_pj.=trans('pj_non_envoye').$name_pj." ".trans('pj_non_envoye1');
                                    }
                                    $resultat_insertion_pjmail[$key]=trans('pj_non_envoye').$name_pj." ".trans('pj_non_envoye1');
                                    $i++;
                                }
                            }
                        }
                         
                         if($resultat_insertion_pj!=""){
                             $resultat_insertion_pj="<span style='color: red;font-size: 15px;'>".$resultat_insertion_pj."</span>";
                         }*/

                         //test RIB envoyer ajouter by Bruce 12112021
                        /* if(!empty($_FILES["ribToDropboxTier"]["name"]))
                         {
                             $demandeTmp_filerib_uploaded= pathinfo($_FILES["ribToDropboxTier"]["name"], PATHINFO_BASENAME);
                                 
                         }else if (!empty($_FILES["ribToDropboxPatient"]["name"])) {
                             $demandeTmp_filerib_uploaded = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_BASENAME);                                        
                         }else{
                             $demandeTmp_filerib_uploaded = '';
                         }
                         $resultat_insertion_rib='';
                         $resultat_insertion_ribmail='';
                         $result_rib=0;
                         if ($demandeTmp_filerib_uploaded!='') {
                             $target_dir_rib = $this->config->item('folder_name_rib');
                             $dirtor_rib=$target_dir_rib.$filenameRib;
                             if (!file_exists($dirtor_rib)) {                                       
                                 $resultat_insertion_rib.="</br><span style='color: red;font-size: 15px;'>".trans('pjrib_non_envoye').$demandeTmp_filerib_uploaded." ".trans('pj_non_envoye1')."</span>";                                        
                                 $resultat_insertion_ribmail=trans('pjrib_non_envoye').$demandeTmp_filerib_uploaded." ".trans('pj_non_envoye1');
                                 $result_rib=1;
                            }
                         }else{
                            $target_dir_rib = $this->config->item('folder_name_rib');
                            $dirtor_rib=$target_dir_rib.$ribUpload;
                            if (!file_exists($dirtor_rib)) {                                       
                                $resultat_insertion_rib.="</br><span style='color: red;font-size: 15px;'>".trans('pjrib_non_envoye').$demandeTmp_filerib_uploaded." ".trans('pj_non_envoye1')."</span>";                                        
                                $resultat_insertion_ribmail=trans('pjrib_non_envoye').$demandeTmp_filerib_uploaded." ".trans('pj_non_envoye1');
                                $result_rib=2;
                            }
                         }*/


                        // if ($i==0 && $result_rib==0) {
                            if ($demandeData != null){
                                $insert = $this->demande->insertBatch($demandeData);
                            }
                        // }
                        
                            if($insert){
                                //insert Patient du centre d'investifgation
                                $ribLast="";
                                //TIER A CONSERVER
                                if($this->input->post('paiement-destination') == "PATIENT") {
                                    if ($this->input->post('statusRibPatient') == "new_rib" ){
                                        $ribLast=  strip_tags($this->input->post('ribPatient'));
                                        
                                        if ($data['infoUser']['type_user'] == 'P' || $data['infoUser']['type_user'] == 'T'){
                                            $name_bank=($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                        $bicLast = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                            $dataUser = array(
                                                'id' => $this->session->userdata('userId'),
                                                'ribPaiementLast' =>$ribLast,
                                                'bicPaiementLast' =>$bicLast,
                                                'ribUploadLast' => $ribUpload,
                                                'name_bankPaiementLast' => $name_bank,  
                                            );
                                            $this->user->updateLast($dataUser,$dataUser['id']);
                                        }
                                    }
                                    // PATIENT A CONVERSER
                                    if ($datas_patients['id_patient'] == 0){
                                        $dataPatient = array(
                                            'id_centreInvestigation' => $this->session->userdata('userId'),
                                            'id_user' => 0,
                                            'noPatient' => $datas_patients['noPatient'],
                                            'email' => strip_tags($this->input->post('email')),
                                            'nom' => $nom,
                                            'prenom' => $prenom,
                                            'ribFirst' =>strip_tags($this->input->post('ribPatient')),
                                            'ribLast' =>strip_tags($this->input->post('ribPatient')),
                                            //'justificatif' => $ribUpload,
                                            'adresse' => strip_tags($this->input->post('adresse')),
                                            'tel' => strip_tags($this->input->post('telephone')),
                                            'idEtude' => $datas_patients['idEtude'],
                                            'paysPaiement' => strip_tags($this->input->post('paysPaiementPatient')),
                                            'villePaiement' => strip_tags($this->input->post('villePaiementPatient')),
                                            'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementPatient')),
                                            'ruePaiement' => strip_tags($this->input->post('ruePaiementPatient')),
                                            'bicPaiementFirst' => strip_tags($this->input->post('bicPaiementPatient')),
                                            'bicPaiementLast' => strip_tags($this->input->post('bicPaiementPatient')),
                                            'name_bankPaiementFirst' => strip_tags($this->input->post('name_bankPaiementPatient')),
                                            'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementPatient')), 
                                            'lastRibupload' => $ribUpload,
                                            'firstRibupload' => $ribUpload, 
                                        );
                                        
                                        if ($data['infoUser']['type_user'] == 'C'){
                                            $this->patient->insert($dataPatient);
                                        }
                                        
                                        
                                    }else{
                                        
                                        $dataPatient = array(
                                            'id_centreInvestigation' => $this->session->userdata('userId'),
                                            'id_user' => 0,
                                            'noPatient' => $datas_patients['noPatient'],
                                            'email' => strip_tags($this->input->post('email')),
                                            'nom' => $nom,
                                            'prenom' => $prenom,
                                            //'ribFirst' =>strip_tags($this->input->post('ribPatient')),
                                            'ribLast' =>strip_tags($this->input->post('ribPatient')),
                                            //'justificatif' => $ribUpload,
                                            'adresse' => strip_tags($this->input->post('adresse')),
                                            'tel' => strip_tags($this->input->post('telephone')),
                                            'idEtude' => $datas_patients['idEtude'],
                                            'paysPaiement' => strip_tags($this->input->post('paysPaiementPatient')),
                                            'villePaiement' => strip_tags($this->input->post('villePaiementPatient')),
                                            'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementPatient')),
                                            'ruePaiement' => strip_tags($this->input->post('ruePaiementPatient')),
                                            //'bicPaiementFirst' => strip_tags($this->input->post('bicPaiementPatient')),
                                            'bicPaiementLast' => strip_tags($this->input->post('bicPaiementPatient')),
                                            //'name_bankPaiementFirst' => strip_tags($this->input->post('name_bankPaiementPatient')),
                                            'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementPatient')), 
                                            'lastRibupload' => $ribUpload,
                                            //'firstRibupload' => $ribUpload, 
                                        
                                        );
                                        if ($data['infoUser']['type_user'] == 'C'){
                                            $this->patient->updatepatient($dataPatient,$datas_patients['id_patient']);
                                        }
                                        
                                        
                                    }
                                }
                                //TIER A CONSERVER
                                if($this->input->post('paiement-destination') == "TIER") {
                                 //recupere l'id du tier sur lalist box 
                                    if ($this->input->post('selectTier') == "0"){
                                        $dataTier = array(
                                            'id_centreInvestigation' => $this->session->userdata('userId'),
                                            'email' => strip_tags($this->input->post('emailTier')),
                                            'nom' => $this->input->post('nomTier'),
                                            'ribFirst' =>strip_tags($this->input->post('ribTier')),
                                            'ribLast' =>strip_tags($this->input->post('ribTier')),
                                            //'justificatif' => $ribUpload,
                                            'adresse' => strip_tags($this->input->post('adresseTier')),
                                            'tel' => strip_tags($this->input->post('telephoneTier')),
                                            'paysPaiement' => strip_tags($this->input->post('paysPaiementTier')),
                                            'villePaiement' => strip_tags($this->input->post('villePaiementTier')),
                                            'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementTier')),
                                            'ruePaiement' => strip_tags($this->input->post('ruePaiementTier')),
                                            'bicPaiementFirst' => strip_tags($this->input->post('bicPaiementTier')),
                                            'bicPaiementLast' => strip_tags($this->input->post('bicPaiementTier')),
                                            'name_bankPaiementFirst' => strip_tags($this->input->post('name_bankPaiementTier')),
                                            'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementTier')),
                                            'lastRibupload' => $ribUpload,
                                            'firstRibupload' => $ribUpload,
                                            
                                        );
                                        if ($data['infoUser']['type_user'] == 'C'){
                                            $this->tier->insert($dataTier);
                                        }
                                        
                                        
                                    }else{
                                        $dataTier = array(
                                            'id_centreInvestigation' => $this->session->userdata('userId'),
                                            'email' => strip_tags($this->input->post('emailTier')),
                                            'nom' => $this->input->post('nomTier'),
                                            'ribLast' =>strip_tags($this->input->post('ribTier')),
                                            //'justificatif' => $ribUpload,
                                            'adresse' => strip_tags($this->input->post('adresseTier')),
                                            'tel' => strip_tags($this->input->post('telephoneTier')),
                                            'paysPaiement' => strip_tags($this->input->post('paysPaiementTier')),
                                            'villePaiement' => strip_tags($this->input->post('villePaiementTier')),
                                            'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementTier')),
                                            'ruePaiement' => strip_tags($this->input->post('ruePaiementTier')),
                                            //'bicPaiementFirst' => strip_tags($this->input->post('bicPaiementTier')),
                                            'bicPaiementLast' => strip_tags($this->input->post('bicPaiementTier')),
                                            //'name_bankPaiementFirst' => strip_tags($this->input->post('name_bankPaiementTier')),
                                            'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementTier')),
                                            'lastRibupload' => $ribUpload,
                                            //'firstRibupload' => $ribUpload,
                                            
                                            
                                        );
                                        if ($data['infoUser']['type_user'] == 'C'){
                                            $this->tier->updateTier($dataTier,$this->input->post('nomTier'));
                                        }
                                    }
                                }
                                // Ajouter la liaison du centre d'investigation et num centre , etude
                                $dataCentreInvest = array(
                                    'idCentreInvest' => $this->session->userdata('userId'),
                                    'noCentre' =>  $datas_patients['noCentre'],
                                    'idEtude' => $datas_patients['idEtude']
                                    
                                );
                                $con['returnType'] = 'single';
                                $con['conditions'] = array(
                                    'idCentreInvest' => $this->session->userdata('userId'),
                                    'noCentre' =>  $datas_patients['noCentre'],
                                    'idEtude' => $datas_patients['idEtude']
                                    
                                );
                                if ($data['infoUser']['type_user'] == 'C'){
                                    $checkCI= $this->cinvestigation->getDoublon($con);
                                
                                    if (!$checkCI){
                                        $this->cinvestigation->insert($dataCentreInvest);
                                    }
                                }
                                
                               

                                
                                //Send the mail
                                $emailbenef = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                $firstname_recipient = $prenom;
                                $name_payment = ($this->input->post('paiement-destination') == "PATIENT") ? $prenom . " " .$nom : strip_tags($this->input->post('nomTier'));
                               
                                $emaildmd = $data['infoUser']['email']; //strip_tags($this->input->post('email'));
                                
                                $htmlSuccessMsg = trans('confirm_msg_after_new_request1');
                               
                                $request_msg ="";
                               // $this->mail_new_demande($emaildmd,$emailbenef, $firstname_recipient, $name_payment, $demandeData,$resultat_insertion_pjmail,$resultat_insertion_ribmail);
                               $this->mail_new_demande($emaildmd,$emailbenef, $firstname_recipient, $name_payment, $demandeData);
                               // $request_msg .= $htmlSuccessMsg.trans('confirm_msg_after_new_request21');//en cas d 'echec mail
                                $request_msg .= $htmlSuccessMsg.trans('confirm_msg_after_new_request2');
                               // $request_msg .= $resultat_insertion_pj;
                                /*if ($resultat_insertion_rib!='') {                                    
                                    $request_msg .= $resultat_insertion_rib;
                                }*/
                                $this->session->set_userdata('success_msg', stripslashes($request_msg));
                                $this->load->view('patients/confirmation');
                               
                            }else {// insert
                                $request_msg ="";
                               /* if ($i!=0 || $result_rib!=0) {
                                    $request_msg .= $resultat_insertion_pj;
                                    $request_msg .= $resultat_insertion_rib;
                                    $this->session->set_userdata('alert_msg', stripslashes($request_msg));
                                   // redirect($this->uri->uri_string());
                                    //redirect('home/form');
                                }else{*/
                                    // $data['error_msg'] = 'Some problems occured, please try again.';
                                     if ($demandeData != null ){
                                         $this->session->set_userdata('success_msg', trans('confirm_msg_after_new_request11'));
                                     } elseif ($doublon != ""){
                                        // $this->session->set_userdata('success_msg', trans('confirm_msg_after_new_request10'));
     
                                        //ajouter by Bruce15122021
                                         if (count($demandeData)==0 && count($demandeData)!=$nbrDoublon) {
                                             $this->session->set_userdata('success_msg', '');
                                         }
                                     }
                                    //echo json_encode($this->session->userdata('success_msg'));
                                     $this->load->view('patients/confirmation');

                                }
                           // }
                            
                        }//$cntError
                        
                    }// val true
            }else{//submit
                //recherhce symble de devise
                //echo "devise =".$this->session->userdata('iddevise');
                $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
                $data["etudes"] = $this->etude->getEtudeDeviseById($datas_patientetudes['idEtude']);
                $data["listeSymbole"] = $this->etude->getListeSymbole();
                if( $this->session->userdata('iddevise')==1){
                    // recuperer la valeur de la  session contenant le cout fixe du VP by Elia 25/08/2021
                    if ($datas_patientetudes['cout_kmVP'] > 0 ){
                        
                        $this->load->view('patients/formulaireDevise', $data);
                    }else{
                         $this->load->view('patients/formulaire', $data);
                    }
                }else{
                    $this->load->view('patients/formulaireDevise', $data);
                }
                
            }
            
        }else{//islogging
            redirect('home');
        }
    }
    
    /**
     *  Retour vers la page precedent
     *  @author Elia
     *  @version 1.1.3
     */
    public function cancel()
    {
        $this->session->unset_userdata('isPatientLoggedIn');
        $this->session->unset_userdata('patientId');
        $this->session->sess_destroy();
        redirect('home');
    }
    
    /**
     *  Ajout de ligne
     *  @param number $cnt : identification
     *  @author Elia
     *  @version 1.1.3
     */
    public function addrow($cnt = 0)
    {
        if($this->session->userdata('isPatientLoggedIn')){ //test session user by Bruce 29112021
            $data = array();
            $data["visite"] = $this->visite->getAllVisites();
            $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
            $data['cnt'] = $cnt;
            // recuperation  de la session contenant la valeur du cot fixe VP by ELia 25/8/21
            $datas_patientetudes = $this->session->userdata('dataPatientEtude');
           /* if (intval($datas_patientetudes['idEtude'])==183) {
                $natId=[1,2,13,14,15,16,18,19,20,24];
                $data["nature"] = $this->nature->getAllNaturesidIn($natId);
            }else{                
                $data["nature"] = $this->nature->getAllNatures();
            }*/
           
            $data['etude'] = $this->etude->getEtudeDetails($datas_patientetudes['idEtude']);
            $data['natures'] = $this->etude->getNaturesForEtude($datas_patientetudes['idEtude']);
 
        
            $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
            $data["etudes"] = $this->etude->getById($datas_patientetudes['idEtude']);
            
            if( $this->session->userdata('iddevise')==1){
                // recuperation  de la session contenant la valeur du cot fixe VP by ELia 25/8/21
                if ($datas_patientetudes['cout_kmVP'] > 0 ){
                    
                    $this->load->view('patients/rowDevise', $data);
                }else{
                $this->load->view('patients/row', $data);
                }
            }else{
                $this->load->view('patients/rowDevise', $data);
            }
        }
    }
    
    /**
     *  Confirmation
     *  @author Elia
     *  @version 1.1.3
     */
    public function confirmation ()
    {
        $data = array();
        
        $this->load->view('patients/confirmation', $data);
    }
    /**
     *  Notification
     *  @author Elia
     *  @version 1.1.3
     */
    public function notification ()
    {
        $data = array();
        
        $this->load->view('patients/notification', $data);
    }
    
    /**
     *  numeric_dash
     *  @param number $str : identification
     *  @author Elia
     *  @version 1.1.3
     */
    public function numeric_dash($str)
	{
        if (! preg_match("/^([-0-9])+$/i", $str))
        {
            $this->form_validation->set_message('numeric_dash', trans('error_msg_numeric_dash'));
            return FALSE;
        }
        else
        {
            return TRUE;
        }
	}
	
    /**
     *  Email recu apres enregistre de demande
     *  @param number $emaildemandeur,$emailBeneficiare, $firstname_recipient, $name_payment, $demandeData : identification
     *  @author Elia
     *  @version 1.1.3
     */
	public function mail_new_demande($emaildemandeur,$emailBeneficiare, $firstname_recipient, $name_payment, $demandeData)
	{

		
	   $message =  str_replace("%s", $name_payment,trans('confirm_mail_after_new_request'));
	   
	    $message .= "\r\n";
	    
		$i = 1;
		
		foreach($demandeData as $key => $row)
		{
		    $nature = $this->nature->getById($row["nature"]);
		    
		    //faniry 033 $message .= utf8_encode(trans('mnum_application')).$i;
            $message .= trans('mnum_application').$i;
			$message .= "\r\n";
			//faniry 033 $message .= utf8_encode(trans('mnature')).trans($nature->code);
            $message .= trans('mnature') .trans($nature->code);
			$message .= "\r\n";
            //faniry 033 $message .= utf8_encode(trans('mdate_visit')). $row["date"];
            $message .= trans('mdate_visit') . $row["date"];
			$message .= "\r\n";
			$message .= trans('mamount'). $row["cout"].$this->session->userdata('devise');;
			$message .= "\r\n";
			$message .= "\r\n";
			
			$i++;
		}
		
		//faniry 033 $message .= utf8_encode(trans('more_info'));
        $message .= trans('more_info');
		$message .= "\r\n";
				$lien_confirm = "https://pharmaspecific.com/reclamation-remboursement-de-frais";
		$message .= html_entity_decode($lien_confirm,ENT_HTML5);
		$message .= "\r\n";
		//faniry 033 $message .= utf8_encode("Pharmaspecific");
        $message .= "Pharmaspecific";
		$message .= "\r\n";
		//faniry 033 $message .= utf8_encode(trans('patient_fee'));
        $message .= trans('patient_fee');
		$message .= "\r\n";
		//faniry 033 $message .= utf8_encode("Parc Descartes Nobel, 23 rue Nobel");
        $message .= "Parc Descartes Nobel, 23 rue Nobel";
		$message .= "\r\n";
		//faniry 033 $message .= utf8_encode("77420 Champs-sur-Marne");
        $message .= "77420 Champs-sur-Marne";
		$message .= "\r\n";
		$message .= "\r\n";
		$message .= trans('mail_inscription4');
		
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
		$this->email->from($this->config->item('from_email'), 'Pharmaspecific');//from('contact@pharmaspecific.fr', 'Pharmaspecific');
		$this->email->cc($emaildemandeur);
		$this->email->to($emailBeneficiare);
		
		
		$this->email->subject(trans('mail_subject'));
		$this->email->message($message);
		$envoieMail= true;
		if (!$this->email->send()){
		    $envoieMail= false;
		}
		//var_dump($this->email->error());
		$this->email->clear();
		return $envoieMail;
	}
	
    /**
     *  calcule distance entre 2 ville
     *  @author Elia
     *  @version 1.1.3
     */
	public function distanceBetweenTwoCity() {
		$lat1 = $this->input->post('lat1'); 
		$lon1 = $this->input->post('lon1');
		$lat2 = $this->input->post('lat2');
		$lon2 = $this->input->post('lon2');
		$urlDistance    = "https://maps.googleapis.com/maps/api/distancematrix/json?units=metric&origins=".$lat1.",".$lon1."&destinations=".$lat2.",".$lon2."&key=AIzaSyDeBSy56GXICtySkpQiFHWKPB3zT-1FRU8&mode=driving&avoid=tolls|ferries|indoor";
		$resDist        = file_get_contents($urlDistance);
		//var_dump(json_decode($resDist));
		echo json_encode(array('resu'=>$resDist));
	}
    //insertion RIB  ajouter by Bruce 25022022
    
    /**
     *  Insertion de fichier
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFile()
    {   
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom="";
        $prenom="";
        if ($this->input->post('nomP') != ""){
            $nom = strip_tags($this->input->post('nomP'));
        }else{
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != ""){
            $prenom = strip_tags($this->input->post('prenomP'));
        }else{
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
       // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
       // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_rib');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenameRib .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenameRib;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenameRib;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    //Insertion RIB ajouter by Bruce 25022022
    /**
     *  Insertion de RIB dans l'inscription
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertRIBInscription()
    {           
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom="";
        $prenom="";
        $codeEtude="";
        $replace=array('e','e','e','a','o','c','_','AE','N','OE','A','C');
		$search= array('é','è','ê','à','ö','ç',' ','Æ','Ñ','Œ','Å','Ç');
        if ($this->input->post('nom_patient') != ""){
            $nom = strip_tags($this->input->post('nom_patient'));
            $nom=str_replace($search,$replace,$nom);
        }
        if ($this->input->post('prenom_patient') != ""){
            $prenom = strip_tags($this->input->post('prenom_patient'));
            $prenom=str_replace($search,$replace,$prenom);
        }
        if ($this->input->post('codeEtude') != ""){
            $codeEtude = strip_tags($this->input->post('codeEtude'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_".$codeEtude."_".$nom."_".$prenom."_".$initiale. "_" . date("Ymdhis");
       // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
       // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_rib');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenameRib .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenameRib;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenameRib;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    //Insertion RIB quand demande modifier par patient ajouter by Bruce 25022022
    /**
     *  Insertion de fichier rejeter
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFileRejeter()
    {           
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom="";
        $prenom="";
        if ($this->input->post('nomP') != ""){
            $nom = strip_tags($this->input->post('nomP'));
        }else{
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != ""){
            $prenom = strip_tags($this->input->post('prenomP'));
        }else{
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_".$dataEtudes->code."_".$this->input->post('noCentre')."_".$initiale."_".$this->input->post('no_patient'). "_" . date("Ymdhis");
       // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
       // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_rib');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenameRib .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenameRib;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenameRib;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    
    //insertion PJ ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatif()
    {   
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom="";
        $prenom="";
        if ($this->input->post('nomP') != ""){
            $nom = strip_tags($this->input->post('nomP'));
        }else{
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != ""){
            $prenom = strip_tags($this->input->post('prenomP'));
        }else{
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
       // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_justificatif');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenamePJ .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenamePJ;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenamePJ;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    
    //Insertion PJ quand demande modifier par patient ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif Rejeter
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatifRejeter()
    {   
       // $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom="";
        $prenom="";
        if ($this->input->post('nomP') != ""){
            $nom = strip_tags($this->input->post('nomP'));
        }else{
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != ""){
            $prenom = strip_tags($this->input->post('prenomP'));
        }else{
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        $filenamePJ = "PJ_".$dataEtudes->code."_".$this->input->post('noCentre')."_".$initiale."_".$this->input->post('no_patient'). "_" . date("Ymdhis") ;
       // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_justificatif');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenamePJ .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenamePJ;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenamePJ;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    
    //insertion PJ total ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif Total
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatifTotal()
    {   set_time_limit(0);
        ini_set ('memory_limit', '4000M');
        ini_set('post_max_size', '64M');
        ini_set('upload_max_filesize', '64M');
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom="";
        $prenom="";
        if ($this->input->post('nomP') != ""){
            $nom = strip_tags($this->input->post('nomP'));
        }else{
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != ""){
            $prenom = strip_tags($this->input->post('prenomP'));
        }else{
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }
            
        $initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        //$filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
        $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        
        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file=array('result'=>false,
                            'nomFile'=>null);    
        //echo $this->input->post('nomP');
        if(!empty($_FILES["file"]["name"]))
        { //$filenameRib = "RIB_";
                    
                        $target_dir = $this->config->item('folder_name_justificatif');
                        
                        $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
                        $filenamePjTotal .= "." . $file_extension;
                        
                        $target_file = $target_dir . $filenamePjTotal;
                        //à commenter pour tester
                        move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
                        if (file_exists($target_file)) {
                            $result_file['result']=true;
                            $result_file['nomFile']=$filenamePjTotal;
                            //$result_file=true;
                        }
                        //$pjUploadTotal = $filenameRib;
                       // echo $pjUploadTotal;
                       
        }
        echo json_encode($result_file);
    }
    
    /**
     *  Suppression de fichier de justificatif Total
     *  @author Elia
     *  @version 1.1.3
     */
    public function deleteFilejustificatif()
    {
        $name = $this->input->post('name',true);
        $type = $this->input->post('type',true);
        $file="";
        if ($type=='justificatif') {
            $target_dir = $this->config->item('folder_name_justificatif');
            $file=$target_dir.$name;
        }
        if ($type=='justificatifrib') {
            $target_dir = $this->config->item('folder_name_rib');
            $file=$target_dir.$name;
        }
        unlink($file);
        echo 'ok';
    }
    //get tiers by id ajouter by Bruce 25022022
    /**
     *  Get tiers 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getTiers() 
    {
        $id = $this->input->post('id',true);
        $dataTiers = $this->tier->getTiersById($id);
        echo json_encode($dataTiers);
        exit;
    }
    /**
     *  Get User 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserInscription(){
        $id_user = $this->input->post('id_user');
        $dataUser= $this->user->getUserInscription($id_user);
        echo json_encode($dataUser);
        exit;
    }
    /**
     *  Get User Patient
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserPatient(){
        $idPatient = $this->input->post('idPatient',true);
        $dataUser= $this->patient->getUserPatient($idPatient);
        echo json_encode($dataUser);
        exit;
    }
    /**
     *  Get User tiers 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserTier(){
        $idTier = $this->input->post('idTier',true);
        $dataUser= $this->tier->getUserTier($idTier);
        echo json_encode($dataUser);
        exit;
    }  
    /**
     *  Vérification fichier de RIB
     *  @author Elia
     *  @version 1.1.3
     */  
    public function checkFileRib(){
        $nomFile = $this->input->post('nomFile',true);
        $url = $this->config->item('folder_name_rib');
        $result_file['result']=false;
        if (file_exists($url.$nomFile)) {
            $result_file['result']=true;
            //$result_file=true;
        }
        echo json_encode($result_file);
        exit;
    }
}