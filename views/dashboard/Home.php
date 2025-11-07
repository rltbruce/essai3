<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';





class Home extends CI_Controller 
{	
    public function __Construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('patient');
        $this->load->model('demande');
        $this->load->model('etude');
        $this->load->model('visite');
        $this->load->model('nature');
     }

    public function index(){
        //echo '****load index()***';
        $data['datas'] = 'ok';
        $this->load->view('patients/index', $data);
    }
    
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
            $this->form_validation->set_rules('noCentre', 'Text', 'trim|required|callback_numeric_dash', array('required' => trans('required_noCentre')));

            //Définir la valeur de la variable par défaut $code_etude
            $data['code_etude'] = $this->input->post('codeEtude'); 

            if ($this->form_validation->run() == true) {
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                    'code'=>$this->input->post('codeEtude')
                );
                $checkEtude = $this->etude->getRows($con);

                $con1['returnType'] = 'single';
                $con1['conditions'] = array(
                    'id_patient'=>$this->input->post('ListnoPatient')
                );
                $checkPatient = $this->patient->getRows($con1);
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
                        //'codeEtude'=>$checkEtude['code'],
                        'noPatient'=>$no_patient,
                        'id_patient'=>$id_patient,
                        'noCentre'=>$this->input->post('noCentre'),
                        //'initialesPatient'=>$this->input->post('initialesPatient'),
                        'dateReception'=>date("d/m/Y"),
                        'dateTreatment'=>date("d/m/Y")
                    );
                    $this->session->set_userdata('isPatientLoggedIn',TRUE);
                    $this->session->set_userdata('dataPatient',$dataPatient);
                    redirect('home/form');
                }else{
                    $data['error_msg'] = 'Code étude incorrect';
                }
            }
        }
        $this->load->view('patients/home', $data);
    }
    
    public function form()
    {
       
        $this->load->helper('date', 'url');
        $client_id      = $this->config->item('client_id');
        $client_secret  = $this->config->item('client_secret');
        $access_token   = $this->config->item('access_token');
        
        $appDropBox     = new Kunnu\Dropbox\DropboxApp($client_id, $client_secret, $access_token);
        $dropbox = new Kunnu\Dropbox\Dropbox($appDropBox);
        
        
        $data = array();
        //$data["visite"] = $this->visite->getAllVisites();
        $data["nature"] = $this->nature->getAllNatures();
       
        if($this->session->userdata('isPatientLoggedIn')){
            $this->load->model('User');
            $data['infoUser'] = $this->User->getRows(array('id' => $this->session->userdata('userId')));
            $datas_patients = $this->session->userdata('dataPatient');
            
            
            $data["patients"] = $this->patient->getPatientById($datas_patients['id_patient']);
           // echo '$datas_patients == '.$datas_patients['id_patient'];
            
            if($this->input->post('formSubmit')){
                $this->form_validation->set_rules('prenomDemandeur', 'Prénom', 'trim');
				$this->form_validation->set_rules('prenomDemandeur', 'Prénom', 'min_length[5]');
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
                    
                    
                    
                    $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
                  
                    if(!empty($_FILES["justificatifTotal"]["name"]))
                    {
                            $target_dir0 = $this->config->item('folder_name_justificatif');
                            $file_extension1    = pathinfo($_FILES["justificatifTotal"]["name"], PATHINFO_EXTENSION);
                            //$filenametotaljustificatif   = $_POST["prenom"]."_".$_POST["nom"]."_".date("Ymdhis")."-justificatif-total". "." . $file_extension1;
                            $filenametotaljustificatif   = $dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["prenomDemandeur"]). "." . $file_extension1;
                            $target_file0        = $target_dir0 . $filenametotaljustificatif;
                            move_uploaded_file($_FILES["justificatifTotal"]["tmp_name"], $target_file0);
                            $totalverif          = $filenametotaljustificatif;
                            // traitement dropbox
                            /*try {
                                $dropboxFile0    = new Kunnu\Dropbox\DropboxFile($target_file0);
                                //$uploadedFile0   = $dropbox->upload($dropboxFile0,"/".$this->config->item('folder_name_justificatif')."/".$_POST["prenom"]."_".$_POST["nom"]."_".date("Ymdhis")."-justificatif-total".".".$file_extension1, ['autorename' => true]);
                                $uploadedFile0   = $dropbox->upload($dropboxFile0,"/".$this->config->item('folder_name_justificatif')."/".$dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nom"])."_".trim($_POST["prenom"]).".".$file_extension1, ['autorename' => true]);
                            } catch (DropboxClientException $e) {
                              echo $e->getMessage();
                            }*/
                            
                    }
                    
                    //Upload RIB if existent
                    if(!empty($_FILES["ribToDropboxPatient"]["name"]))
                    {
                            $target_dir = $this->config->item('folder_name_rib');

                            $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);

                            //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
                            $filename = $dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["prenomDemandeur"]). "." . $file_extension;

                            $target_file = $target_dir . $filename;

                            move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);

                            $ribUpload = $filename;
                            // traitement dropbox
                            try {
                                $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
                                $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_rib').$filename, ['autorename' => true]);
                            } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                                echo $e->getMessage();
                            }
                           
                            
                            
                           
                            

                    }
                    else if(!empty($_FILES["ribToDropboxTier"]["name"]))
                    {
                        $target_dir = $this->config->item('folder_name_rib');

                            $file_extension = pathinfo($_FILES["ribToDropboxTier"]["name"], PATHINFO_EXTENSION);

                            //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
                            $filename = $dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["prenomDemandeur"]) . "." . $file_extension;

                            $target_file = $target_dir . $filename;

                            move_uploaded_file($_FILES["ribToDropboxTier"]["tmp_name"], $target_file);

                            $ribUpload = $filename;

                            
                           // traitement dropbox
                            try {
                                $dropboxFile2    = new Kunnu\Dropbox\DropboxFile($target_file);
                                $uploadedFile2 = $dropbox->upload($dropboxFile2,"/".$this->config->item('folder_name_rib').$filename, ['autorename' => true]);
                            } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                                echo $e->getMessage();
                            }
                           


                    }
                    else
                    {
                        if($this->input->post('statusRibPatient') == 'first_demand' || $this->input->post('statusRibPatient') == 'returning_patient')
                            
                            $ribUpload = $this->input->post('ribUpload');
                    }
					
                    $cntError = 0;
                    $i = 1;
                    
                   // var_dump($this->input->post('depenses'));die();
                    
                    foreach($this->input->post('depenses') as $cnt => $depense) {
                        
                        // control de doublon de la demande
                        $checkDoublon =false;
                        
                        if ((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur'))))
                        {
                            //$new_filename = url_title(strip_tags($this->input->post('nom')) . ' ' . strip_tags($this->input->post('prenom')) . ' ' . strip_tags($this->input->post('visite')) . ' ' . date('Y-m-d H:i') . '-justificatif-' . $cnt);
                            $new_filename = url_title($dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["nomDemandeur"]) . '1');
                            $new_rib_dropbox_filename = "RIB_" . strtolower($new_filename);
                                                        
                            if(isset($_FILES['depenses_justificatif']['name']) && !empty($_FILES['depenses_justificatif']['name'])){
                               // $this->upload->ps_do_upload('depenses_justificatif', strtolower($new_filename));
                               // $dataUploads = array('upload_data' => $this->upload->data());
                               
                                $target_dir = $this->config->item('folder_name_justificatif');
                                $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                                $filename = $dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["prenomDemandeur"]) . "." . $file_extension;
                                
                                $target_file = $target_dir . $filename;
                                
                                move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);
                                
                                $PjUpload = $filename;
                                
                                // traitement dropbox
                                try {
                                    $dropboxFile3    = new Kunnu\Dropbox\DropboxFile($target_file);
                                    $uploadedFile3   = $dropbox->upload($dropboxFile3,"/".$this->config->item('folder_name_justificatif').$filename, ['autorename' => true]);
                                } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                                    echo $e->getMessage();
                                }
                               
                                   
                                
                            }else{
                                //$dataUploads = array('upload_data' => array('name'=>''));
                                $PjUpload ="";
                            }
                           

                            if((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur')))){
                                
                                //Upload carte grise if existent
                                if(!empty($_FILES["depenses"]["name"][$cnt]["carte_grise"]))
                                {
                                        $target_dir = "documents/carte_grise/";

                                        $file_extension = pathinfo($_FILES["depenses"]["name"][$cnt]["carte_grise"], PATHINFO_EXTENSION);

                                        //$filename = $_POST["prenom"] . "_" . $_POST["nom"] . "_" . date("Ymdhis") . "." . $file_extension;
                                        $filename =  $dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nomDemandeur"])."_".trim($_POST["nomDemandeur"]).".".$file_extension ;

                                        $target_file = $target_dir . $filename;

                                        move_uploaded_file($_FILES["depenses"]["tmp_name"][$cnt]["carte_grise"], $target_file);

                                        $carteGriseUpload = $filename;
                                        
                                        // traitement dropbox
                                       /* try {
                                            $dropboxFile4   = new DropboxFile($target_file);
                                            //By Frederic - $uploadedFile4  = $dropbox->upload($dropboxFile4, "/".$this->config->item('folder_name_cartegrise')."/".$dataEtudes->code."_".$datas_patients['noCentre']."_".trim($_POST["nom"])."_".trim($_POST["prenom"]).".".$file_extension, ['autorename' => true]);
                                            $uploadedFile4  = $dropbox->upload($dropboxFile4, "/".$this->config->item('folder_name_cartegrise')."/".$dataEtudes->code."_".$datas_patients['noCentre']."_".trim($infoUser["name"])."_".trim($infoUser["username"]).".".$file_extension, ['autorename' => true]);
                                        } catch (DropboxClientException $e) {
                                            echo $e->getMessage();
                                        }*/
                                        
                                }
                                else
                                {
                                        $carteGriseUpload = "";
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
                                // si type user= T et type de patient patient alors nom beneficier = nom demandeur 
                                if($data['infoUser']['type_user'] == 'T' && $this->input->post('paiement-destination') == "PATIENT"){
                                    $nomBenef= $data['infoUser']['name'];
                                    $prenomBenef=$data['infoUser']['username'];
                                }
                                //var_dump($depense);die();
                                
                                $demandeData[$cnt]                      = $this->session->userdata('dataPatient');
                                $demandeData[$cnt]['adressePatient']    = strip_tags($this->input->post('adresse'));
                                $demandeData[$cnt]['adresseTier']       = strip_tags($this->input->post('adresseTier'));
                                
                                $demandeData[$cnt]['id_user']           = $this->session->userdata('userId');
                                $demandeData[$cnt]['nom']               = $nom;
                                $demandeData[$cnt]['prenom']            = $prenom;
                                $demandeData[$cnt]['initialesPatient']  = $initiale;
                               // $demandeData[$cnt]['id_visite']         = strip_tags($depense['visite']);
                                
                                
                                $demandeData[$cnt]['visite']            = "";//$visite->code;
                                
                                $demandeData[$cnt]['nature']            = strip_tags($depense['nature']);
                                $demandeData[$cnt]['nb_cv']             = strip_tags($depense['nb_cv']);
                                $demandeData[$cnt]['lieu_depart']       = isset($depense['lieu_depart'])?strip_tags($depense['lieu_depart']):"";
                                $demandeData[$cnt]['lieu_arrivee']      = isset($depense['lieu_arrivee'])?strip_tags($depense['lieu_arrivee']):"";
                                $demandeData[$cnt]['carte_grise']       = $carteGriseUpload;
                                $demandeData[$cnt]['distance_trajet']   = strip_tags($depense['distance_trajet']);
                                $demandeData[$cnt]['date']              = $depense['date'];
                                $demandeData[$cnt]['cout']              = strip_tags($depense['cout']);
                                $demandeData[$cnt]['typePaiement']      = strip_tags($this->input->post('paiement-destination'));
                                $demandeData[$cnt]['paymentMethod']     = "RIB";
                                $demandeData[$cnt]['nomPaiement']       = ($this->input->post('paiement-destination') == "PATIENT") ? $prenomBenef . " " .$nomBenef : strip_tags($this->input->post('nomTier'));
                                $demandeData[$cnt]['adressePaiement']   = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('adresse')) : strip_tags($this->input->post('adresseTier'));
                                $demandeData[$cnt]['emailPaiement']     = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier')) ;
                                $demandeData[$cnt]['telephonePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('telephone')) : strip_tags($this->input->post('telephoneTier'));
                                $demandeData[$cnt]['statusRib']         = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('statusRibPatient')) : strip_tags($this->input->post('statusRibTier'));
                                $demandeData[$cnt]['ribPaiement']       = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ribPatient')) : strip_tags($this->input->post('ribTier'));
                                $demandeData[$cnt]['justificatif']      = $PjUpload;
                                
                                
                                $demandeData[$cnt]['ribUpload']         = ($this->input->post('statusRibPatient') != "returning_patient" && $this->input->post('statusRibTier') != "returning_tier") ? $ribUpload : "";
                                
                                $demandeData[$cnt]['paysPatient']       =  strip_tags($this->input->post('pays'));
                                $demandeData[$cnt]['villePatient']      =  strip_tags($this->input->post('ville'));
                                $demandeData[$cnt]['zipPatient']        =  strip_tags($this->input->post('zipcode'));
                                $demandeData[$cnt]['immeublePatient']   =  strip_tags($this->input->post('immeuble'));
                                $demandeData[$cnt]['ruePatient']        =  strip_tags($this->input->post('rue'));
                                $demandeData[$cnt]['adressePatient']        =  strip_tags($this->input->post('adresse'));
                                
                                $demandeData[$cnt]['paysTiers']       =  strip_tags($this->input->post('pays-tier'));
                                $demandeData[$cnt]['villeTiers']      =  strip_tags($this->input->post('ville-tier'));
                                $demandeData[$cnt]['zipTiers']        =  strip_tags($this->input->post('zipcode-tier'));
                                $demandeData[$cnt]['immeubleTiers']   =  (!empty($this->input->post('immeuble-tier')))?strip_tags($this->input->post('immeuble-tier')):"";
                                $demandeData[$cnt]['rueTiers']        =  strip_tags($this->input->post('rue-tier'));
                                $demandeData[$cnt]['adresseTier']     =  strip_tags($this->input->post('adresseTier'));
                                $demandeData[$cnt]['id_patient']     =  '0';
                                
                            }
                            else
                            {
                                $demandeDataError[$cnt]['error'] = array('error' => $this->upload->display_errors());
                                $cntError++;
                            }  
                        }
                        
                        // controler le doublon
                        $con['returnType'] = 'single';
                        $con['conditions'] = array(
                                'idEtude' => $datas_patients['idEtude'],
                                'noCentre' =>$datas_patients['noCentre'],
                                'noPatient' => $datas_patients['noPatient'],
                                'nature' => $demandeData[$cnt]['nature'],
                                'date' => $demandeData[$cnt]['date'],
                                'cout' => $demandeData[$cnt]['cout'],
                       );
                        
                        $checkDoublon = $this->demande->getDoublon($con);
                        
                        if($checkDoublon){
                            $nature = $this->nature->getById($demandeData[$cnt]['nature']);
                            $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                            $doublon = " Tentative d'un doubon de la demande dont l'Etude :" .$codeEtude->code.
                                ", noCentre : " . $datas_patients['noCentre'].
                                ", noPatient :" . $datas_patients['noPatient'].
                                ", nature : " .trans($nature->code).
                                ", date de visite  :" .$demandeData[$cnt]['date'].
                                " cout : " . $demandeData[$cnt]['cout']."Euros";
                           
                        }
                       
                    }
                    
                    if($cntError > 0 ) {
                        $this->session->set_userdata('error_msg_data', $demandeDataError);
						$this->session->set_flashdata('prenom', $_POST["prenom"]);
						$this->session->set_flashdata('nom', $_POST["nom"]);
                        redirect('home/form');
                    } else {
                        if ($checkDoublon == false){
                        
                            $insert = $this->demande->insertBatch($demandeData);
                            if($insert){
                                //insert Patient du centre d'investifgation
                                $ribLast="";
                                if ($this->input->post('statusRibPatient') == "new_rib" ){
                                    $ribLast=  strip_tags($this->input->post('ribPatient'));
                                }
                               if ($datas_patients['id_patient'] == 0){
                                    $dataPatient = array(
                                        'id_centreInvestigation' => $this->session->userdata('userId'),
                                        'id_user' => 0,
                                        'noPatient' => $datas_patients['noPatient'],
                                        'email' => strip_tags($this->input->post('email')),
                                        'nom' => $nom,
                                        'prenom' => $prenom,
                                        'ribFirst' =>strip_tags($this->input->post('ribPatient')),
                                        'ribLast' =>$ribLast,
                                        'justificatif' => $ribUpload,
                                        'adresse' => strip_tags($this->input->post('adresse')),
                                        'tel' => strip_tags($this->input->post('telephone'))
                                    );
                                    $this->patient->insert($dataPatient);
                                    
                                }else{
                                    $dataPatient = array(
                                        'id_centreInvestigation' => $this->session->userdata('userId'),
                                        'id_user' => 0,
                                        'noPatient' => $datas_patients['noPatient'],
                                        'email' => strip_tags($this->input->post('email')),
                                        'nom' => $nom,
                                        'prenom' => $prenom,
                                        'ribFirst' =>strip_tags($this->input->post('ribPatient')),
                                        'ribLast' =>$ribLast,
                                        'justificatif' => $ribUpload,
                                        'adresse' => strip_tags($this->input->post('adresse')),
                                        'tel' => strip_tags($this->input->post('telephone'))
                                    );
                                    $this->patient->updatepatient($dataPatient,$datas_patients['id_patient']);
                                }
                                //Send the mail
                                $emailbenef = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                $firstname_recipient = $prenom;
                                $name_payment = ($this->input->post('paiement-destination') == "PATIENT") ? $prenom . " " .$nom : strip_tags($this->input->post('nomTier'));
                               
                                $emaildmd = $data['infoUser']['email']; //strip_tags($this->input->post('email'));
                                
                            
                                $htmlSuccessMsg = trans('confirm_msg_after_new_request');
                                if ($this->mail_new_demande($emaildmd,$emailbenef, $firstname_recipient, utf8_decode($name_payment), $demandeData)){
                                    //Redirection to confirmation page
                                $this->session->set_userdata('success_msg', stripslashes($htmlSuccessMsg));
                                }else{
                                
                                    $this->session->set_userdata('success_msg', 'Echec Envoi mail :'.$this->email->print_debugger());
                                }
                                redirect('home/confirmation');
                            }else{
                            $data['error_msg'] = 'Some problems occured, please try again.';
                            redirect('home/form');
                            }
                        }else{
                           
                            $status_msg = array('msg' => $doublon);
                            $this->session->set_flashdata('status_msg', $status_msg);
                            //redirect('home/form');
                        }
                    }
                }
            }
            $this->load->view('patients/formulaire', $data);
        }else{
            redirect('home');
        }
    }
    
    public function cancel()
    {
        $this->session->unset_userdata('isPatientLoggedIn');
        $this->session->unset_userdata('patientId');
        $this->session->sess_destroy();
        redirect('home');
    }
    
    public function addrow($cnt = 0)
    {
        
        $data = array();
        $data["nature"] = $this->nature->getAllNatures();
       $data["visite"] = $this->visite->getAllVisites();
        $data['cnt'] = $cnt;
        $this->load->view('patients/row', $data);
    }
    
    public function confirmation ()
    {
        $data = array();
        
        $this->load->view('patients/confirmation', $data);
    }
    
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
	
	public function mail_new_demande($emaildemandeur,$emailBeneficiare, $firstname_recipient, $name_payment, $demandeData)
	{

		
	    $message =  utf8_encode(str_replace("%s", $name_payment,trans('confirm_mail_after_new_request')));
	    $message .= "\r\n";
	    
		$i = 1;
		
		foreach($demandeData as $key => $row)
		{
		    $nature = $this->nature->getById($row["nature"]);
		    
		    $message .= utf8_encode(trans('mnum_application')).$i;
			$message .= "\r\n";
			$message .= utf8_encode(trans('mnature')).trans($nature->code);
			$message .= "\r\n";
			$message .= utf8_encode(trans('mdate_visit')). $row["date"];
			$message .= "\r\n";
			$message .= trans('mamount'). $row["cout"]." Euros";
			$message .= "\r\n";
			$message .= "\r\n";
			
			$i++;
		}
		
		$message .= utf8_encode(trans('more_info'));
		$message .= "\r\n";
				$lien_confirm = "https://pharmaspecific.com/reclamation-remboursement-de-frais";
		$message .= html_entity_decode($lien_confirm,ENT_HTML5);
		$message .= "\r\n";
		$message .= utf8_encode("Pharmaspecific");
		$message .= "\r\n";
		$message .= utf8_encode(trans('patient_fee'));
		$message .= "\r\n";
		$message .= utf8_encode("Parc Descartes Nobel, 23 rue Nobel");
		$message .= "\r\n";
		$message .= utf8_encode("77420 Champs-sur-Marne");
		$message .= "\r\n";
		$message .= "\r\n";
		$message .= utf8_encode('Exc�llente journ�e !');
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
		$this->email->from($this->config->item('contact_email'), 'Pharmaspecific');//from('contact@pharmaspecific.fr', 'Pharmaspecific');
		$this->email->bcc($this->config->item('copy_email'));
		$this->email->to($emailBeneficiare);
		if ($emailBeneficiare != $emaildemandeur){
		    $this->email->cc($emaildemandeur);
		}
		$this->email->subject(trans('mail_subject'));
		$this->email->message($message);
		$envoieMail= false;
		if ($this->email->send()){
		    $envoieMail= true;
		}
		$this->email->clear();
		//unset($this->email);
		return $envoieMail;
	}
	
	/**
	**  calcule distance entre 2 ville
	**  @author : fréderic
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
}