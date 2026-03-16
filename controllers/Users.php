<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des utilisateurs PRS
 * @author PharmaSpecific
 * @version 1.1.4
 *
 */
class Users extends CI_Controller {
    /**
     *  Construteur de la classe Utilisateurs
     *  Chargement de tous les models utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - role de l'utilisateur,
     *  @author Elia
     *  @version 1.1.4
     */
    function __construct() {
        
        parent::__construct();
        
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('etude');
        $this->load->model('nature');
        $this->load->model('Audittrail');
        $this->load->model('patient');
        $this->load->model('devise');
        $this->load->model('message');
        $this->load->model('cinvestigation');
        $this->data = array();
        $this->demande_status = array(
            'NEW'               =>  'nouvelle',
            'CHECKED'           =>  'vérifiée',
            'VALIDATED_PS'      =>  'à envoyer au labo',
            'PENDING_LABO'      =>  'vérifiée par PHARMASPECIFIC',
            'VALIDATED_LABO'    =>  'validée par le LABO',
            'PAID'              =>  'Payée',
            'REJECTED'          =>  'Réfusée',
			'REJECTED_VERIF'    =>  'Réfusée par le vérificateur',
			'REJECTED_VALID'    =>  'Réfusée par le validateur',
			'REJECTED_ADMIN'    =>  'Réfusée par administrateur',
			'REJECTED_LABO'    =>  'Réfusée par le labo',
        );
		$this->role = array(
            'administrator' => 'Administrateur',
            'checker' => 'Verificateur',
            'validator' => 'Validateur',
            'patient' => 'Patient',
            'labo' => 'Labo',
        );
		
		
		
    }
    /**
     *  Appel l'affichage dutableau de bord de l'utilisateur connecté
     *  @author Elia
     *  @version 1.1.4
     */
    public function index() {
       // echo '...dans index controller users ';
        $this->dashboard();
    }
    /**
     *  Affiche le tableau de bord de l'utilisateur connecté
     *  @author Elia
     *  @version 1.1.4
     */
    public function dashboard() {
        redirect("dashboard");
        //echo "<script>alert('USER DASHBOARD');</script>" ;
        if($this->session->userdata('isUserLoggedIn')){
            //Get current tab
            $data['tab'] = $this->input->get("tab");
            
            //Date d'expiration mot de passe
            
            
           $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            
           
            
            //Define $data['newdemandes'] whether a search query exists or not 
            if(isset($_GET["query_new"]))
            {
                $query_new = $this->input->get("query_new");
            
                if($query_new == "")
                {
                    $data['newdemandes'] = $this->demande->getRows(array(
                        'conditions' => array(
                            'statut' => 'NEW',
                        )
                    ));
                }
                else
                {
                    $data['newdemandes'] = $this->demande->getSearch("NEW", $query_new);
                }
            }
            //Define $data['newdemandes'] whether a sort_by query exists or not 
            else if(isset($_GET["sort_by"]))
            {
                $sort_by = $this->input->get("sort_by");
            
                if($sort_by == "")
                {
                    $data['newdemandes'] = $this->demande->getRows(array(
                        'conditions' => array(
                            'statut' => 'NEW',
                        )
                    ));
                }
                else
                {
                    $data['newdemandes'] = $this->demande->sort_by("NEW", $sort_by);
                }
            }
            //If none of the two above, just show the normal results
            else
            {
                $data['newdemandes'] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => 'NEW',
                    )
                ));
            }
            
            $data['checkeddemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'CHECKED',
                )
            ));
            
            $data['validated_psdemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'VALIDATED_PS',
                )
            ));
            
            $data['pending_labodemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'PENDING_LABO',
                )
            ));
            
            $data['validated_labodemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'VALIDATED_LABO',
                )
            ));
            
            $data['paiddemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'PAID',
                )
            ));
            
            $data['rejecteddemandes'] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => 'REJECTED_VALID',
                )
            ));
            
            $data['status_msg'] = $this->session->flashdata('status_msg');
            //echo '<pre>'; print_r($data); die();
            
            //load the view
            $this->load->view('users/dashboard', $data);
        }else{
            redirect('users/login');
        }
    }
    /**
     *  Affiche les informatin de l'utilisateur connecté
     *  @author Elia
     *  @version 1.1.4
     */
    public function account(){
        $data = array();
        if($this->session->userdata('isUserLoggedIn')){
            $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            //load the view
            $this->load->view('users/account', $data);
        }else{
            redirect('users/login');
        }
    }
    /**
     *  Traitement de la confirmation de l'inscription de l'utilisateur connecté
     *  Création de la session de l'utilisateur
     *  @author Elia
     *  @version 1.1.4
     */
    public function confirmation(){
        //var_dump($_GET);
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->user->updateStatus($this->session->userdata('userId'));
            
            echo trans('compte_actif') . "<center><h3></br></br><a href='".site_url("users/login")."'>".trans('registration_btn_connection')."</a><br></h3> </center> " ;
            
        }else{
            
            if(isset($_GET['id']) && ($_GET['id'] > 0)){
                
                $email  =$this->input->get('email');
                $con['conditions'] = array(
                    'email'=>$this->input->get('email'),
                    'login_code' => $this->input->get('id')
                );
                $checkLogin = $this->user->getRows($con);
                
                if($checkLogin){
                    /* Get user name through his email */
                    $this->db->select('*');
                    $this->db->from('users');
                    $this->db->like('login_code', $this->input->get('id'));
                    $query = $this->db->get();
                    
                    $data = $query->row_array();
                    
                    $devise ='Euros';
                    $idDevise = '1';
                    /*$this->session->set_userdata('isUserLoggedIn',TRUE);
                    $this->session->set_userdata('userId',$data['id']);
                    $this->session->set_userdata('userName',$data['name'].' '.$data['username']);
                    $this->session->set_userdata('userRole',$data['role']);
                    $this->session->set_userdata('typeUser',$data['type_user']);
                    $this->session->set_userdata('UserRibFirst',$data['ribPaiementFirst']);
                    $this->session->set_userdata('UserRibLast',$data['ribPaiementLast']);
                    $this->session->set_userdata('devise', $devise);
                    $this->session->set_userdata('iddevise', $idDevise);
                    $this->session->set_userdata('dateModifPwd',$data['dateModifPwd']);
                    $this->session->set_userdata('iddevise', $idDevise);*/
                    
                    
                    $this->user->updateStatus($data['id']);
                    echo trans('compte_actif') . "<a href='".site_url("users/login")."'>".trans('registration_btn_connection')."</a><br> " ;
                }else{
                    echo trans('compte_inactif') . "<a href='".site_url("users/login")."'>".trans('registration_btn_connection')."</a><br> " ;
                }
            }
            
        }
                                
        
    }

    /**
     *  Création d'un nouveau utilisateur ayant les type Patient et Pharmaspecific dans la base de donnée
     *  @author Elia
     *  @version 1.1.4
     */
     public function createUser(){
        $data = $this->saveUser();
       	$this->load->view('users/register-patient-provider', $data);
    }

	public function registerLabo(){
		$data = $this->saveUser();
		$this->load->view('users/register-labo', $data);
	}

	public function registerPharma(){
		$data = $this->saveUser();
		$this->load->view('users/register-pharma', $data);
	}

	public function registerArcs(){
		$data = $this->saveUser();
		$this->load->view('users/register-arcs', $data);
	}

	private function saveUser() {
		if(isset($_POST['arcsInscript'])){
            $this->addArcs();
            $data['laboinfo']  = array(
                'code' =>"",
                'labo' =>"",
                'laboEmail' => "",
                'display1'  => "show",
                'display'  => "none",
                'activePatient'  => "0",
                'activeArc'  => "1",
                  'activePharma'  => "0"
            );
        }elseif(isset($_POST['arcs'])){
			$this->form_validation->set_rules(
				"adresse_mail_arcs", 
				"Email", 
				"required|valid_email",
				[
					"required" => trans("error-champ-vide"),
					"valid_email" => trans("email_msg_valide")
				]
			);
			if($this->form_validation->run() == FALSE){
				$this->session->set_flashdata('form_values', $this->input->post());
				$this->session->set_flashdata('validation_errors', $this->form_validation->error_array());
				redirect("creation-arcs");
			}            
			
			/* Get user name through his email */
			$email_labo= $this->input->post('adresse_mail_arcs', true);
			$demandes_data = $this->etude->getEtudeByMail($email_labo);
			if ($demandes_data == null) {
				$status_msg = array('msg' => trans('error_user_not_found').'!');
				$this->session->set_flashdata('status_msg', $status_msg);
				$data['laboinfo']  = array(
					'code' =>"",
					'labo' =>"",
					'laboEmail' => "",
					'display1'  => "show",
					'display'  => "none",
					'activePatient'  => "0",
					'activeArc'  => "1",
					'activePharma'  => "0"
				);
			}else{
				$con['returnType'] = 'single';
				$con['conditions'] = array(
					'email'=>$email_labo
				);
				$checkLogin = $this->user->getRows($con);
				if($checkLogin){
					
					$row = $this->db->get_where('users', array('email' => $email_labo))->row();
					$data = (array) $row ;
					$username_recuperateur = $data['name'] ;
					$status_msg = array('msg' => trans('user_labo')." ".$username_recuperateur." ".trans('exist_base'));
					$this->session->set_flashdata('status_msg', $status_msg);
					$data['laboinfo']  = array(
						'code' => $demandes_data->code,
						'labo' => $demandes_data->labo,
						//'laboEmail' => $demandes_data->laboEmail,
						'laboEmail' =>$email_labo,
						'display1'  => "show",
						'display'  => "none",
						'activePatient'  => "0",
						'activeArc'  => "1",
						'activePharma'  => "0"
					);
					
				}else{
					$status_msg = array('msg' => '');
					$this->session->set_flashdata('status_msg', $status_msg);
					// nouveau utilisatur labo
					$data['laboinfo']  = array(
						'code' => $demandes_data->code,
						'labo' => $demandes_data->labo,
						// 'laboEmail' => $demandes_data->laboEmail,
						'laboEmail' =>$email_labo,
						'display1'  => "none",
						'display'  => "show",
						'activePatient'  => "0",
						'activeArc'  => "1",
							'activePharma'  => "0"
					);
					
				}
				
			}
        }elseif(isset($_POST['patients'])){
			$letters_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]+$/u" 
				: "/^[a-zA-Z\s\-]+$/";
			$letters_with_comma_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-,]+$/u" 
				: "/^[a-zA-Z\s\-,]+$/";
			$pwd_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^(?=.*[a-záčďéěíňóřšťúůýž])(?=.*[A-ZÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/"
				: "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/";
            $this->form_validation->set_rules(
				'type_user', 
				trans("type_user"), 
				'callback_check_patient_type_user'
			);
			$this->form_validation->set_message('check_patient_type_user', trans("type_user_invalid"));
			$this->form_validation->set_rules(
				'nom_patient', 
				trans("registration_label_name"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("lastname_invalid")
				]);
			$this->form_validation->set_rules(
				'prenom_patient', 
				trans("registration_label_firstname"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("firstname_invalid")
				]);
			$this->form_validation->set_rules(
				'name_bankPaiementFirst', 
				trans("registration_label_firstname"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("bank_name_invalid")
				]);
			$this->form_validation->set_rules(
				'ribPatient', 
				trans("registration_label_firstname"), 
				'required|regex_match[/^[a-zA-Z0-9\s\-]+$/]',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("rib_invalid")
				]);
			$this->form_validation->set_rules(
				'bicPaiementFirst', 
				trans("registration_label_firstname"), 
				'required|regex_match[/^[a-zA-Z0-9\s\-]+$/]',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("bic_invalid")
				]);
			$this->form_validation->set_rules(
				'ville', 
				trans("city"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("city_invalid")
				]);
			$this->form_validation->set_rules(
				'pays', 
				trans("country"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("country_invalid")
				]);
			$this->form_validation->set_rules(
				'rue', 
				trans("street"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("street_invalid")
				]
			);
			$this->form_validation->set_rules(
				'adresse', 
				trans("address"), 
				'required|regex_match[' . $letters_with_comma_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("address_invalid")
				]
			);
			$this->form_validation->set_rules(
				'codepostal', 
				trans("postal_code"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("postalcode_invalid")
				]
			);
			$this->form_validation->set_rules(
				'sexe_patient', 
				trans("sexe"), 
				'required|in_list[M,F]',
				[
					'required' => trans("error-champ-vide"),
					'in_list' => trans("patient_sex_invalid")
				]
			);
			$this->form_validation->set_rules(
				'telephone', 
				trans("phone"), 
				'required|integer',
				[
					"required" => trans("error-champ-vide"),
					"integer" => trans("phone_number_invalid")
				]
			);
			$this->form_validation->set_rules(
				'adresse_mail', 
				'Email', 
				'required|valid_email',
				[
					"required" => trans("error-champ-vide"),
					"valid_email" => trans("email_msg_valide")
				]
			);
			$this->form_validation->set_rules(
				'password',
				trans("label_password"),
				'required|min_length[6]|regex_match[' . $pwd_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"min_length[6]" => trans("password_invalid"),
					"regex_match" => trans("password_invalid")
				]
			);

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('form_values', $this->input->post());
				$this->session->set_flashdata('validation_errors', $this->form_validation->error_array());
				redirect($this->input->post("type_user") === "C" ? "inscription-centre-investigation" : "users/createUser");
			}

            // verifier le code etude 
            
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                    'code'=>ltrim(rtrim($this->input->post('codeEtude')))
                );
                $checkEtude = $this->etude->getRows($con);
                if(!$checkEtude){
                
                    $status_msg = array('msg' => "Code Etude : " .trans('code_incorrect'));
                    $this->session->set_flashdata('status_msg', $status_msg);
                    
                }
                
           
            /* Vérifier si l'adresse existe dans la BD */
           
            
            $con['returnType'] = 'single';
            $con['conditions'] = array(
                'email'=>$this->input->post('adresse_mail', true)
                
            );
            $checkLogin = $this->user->getRows($con);
           
            if($checkLogin){
                $status_msg = array('msg' => $this->input->post('adresse_mail').': '.trans('msg_exist_base'));
                $this->session->set_flashdata('status_msg', $status_msg);
            }elseif ($checkEtude){
                // REcupere l'identifiant de l'etude d'inscription
                
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                    'code'=>ltrim(rtrim($this->input->post('codeEtude', true)))
                );
                $dateEtude = $this->etude->getRows($con);
                $idEtude = $dateEtude['id'];
                
                $config = array(
                    'upload_path' => "./documents/",
                    'allowed_types' => "gif|jpg|png|jpeg|pdf",
                    'overwrite' => TRUE,
                    'max_size' => "8000000"
                );
                $this->load->library('upload', $config);
                
                // upload carte grise
                $carteGriseUpload = "";
			  	//Recuperation RIB modifier by Bruce 25022022
                if(!empty($_FILES["ribToDropboxPatient"]["name"])){
                    $ribUpload = $this->input->post("nouveau-justificatifRib", true);
                }else{
                    $ribUpload = "";
                }
              
                $role = $this->input->post('patients'); // role Patient pour Patient Prestataire et CI
                if ($this->input->post('type_user') == 'H'){//  role verificateur par defaut pour type user  Pharma
                    $role = 'checker';
                }
                
                $date = new DateTime('now');
                $resultNow = $date->format('Y-m-d H:i:s');
                $dateNow = $date->format('Y-m-d');
                $data = array(
                    'username'  => $this->input->post('prenom_patient', true),
                    'type_user' => $this->input->post('type_user', true),
                    'name'      => $this->input->post('nom_patient', true),
                    'email'     => $this->input->post('adresse_mail', true),
                    'password'  => md5($this->input->post('password')),
                    'gender'    => $this->input->post('sexe_patient', true),
                    'tel'       => $this->input->post('telephone', true),
                    'adresse'   => $this->input->post('adresse', true),
                    'pays'   => $this->input->post('pays', true),
                    'ville'   => $this->input->post('ville', true),
                    'codepostal'   => $this->input->post('codepostal', true),
                    'rue'   => $this->input->post('rue', true),
                    'bicPaiementFirst'   => $this->input->post('bicPaiementFirst', true),
                    'name_bankPaiementFirst'   => $this->input->post('name_bankPaiementFirst', true),                    
                    'created'   => $resultNow,
                    'status'    => '0',
                    'role'      => $role,
                    'ribPaiementFirst'=> strip_tags($this->input->post('ribPatient', true)),
                    'ribUploadFirst'=> $ribUpload,
                    'carteGrise'=> $carteGriseUpload,
                    'idEtude'=> $idEtude,
                    'dateModifPwd'   => $dateNow,
                );
                
                $user_id = $this->user->insertUser($data);
				//Test si PJRIB envoyer
				$resultat_insertion_ribmail='';
				if(!empty($_FILES["ribToDropboxPatient"]["name"]))
                {
                    $filerib_uploaded= pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_BASENAME);
					$target_dir_rib = $this->config->item('folder_name_rib');
                    $dirtor_rib=$target_dir_rib . $ribUpload;
                    if (!file_exists($dirtor_rib)) {                                       
                        //$resultat_insertion_rib.="</br><span style='color: red;font-size: 15px;'>".trans('pjrib_non_envoye').$demandeTmp_filerib_uploaded." ".trans('pj_non_envoye1')."</span>";                                        
                        $resultat_insertion_ribmail=trans('pjrib_non_envoye').$filerib_uploaded." ".trans('pj_non_envoye1');
                    }
                }
                //test si doublon user
                if ($user_id != null ){
                    
                    date_default_timezone_set('GMT');
                    $this->load->helper('string');
                    $generated_code = random_string('numeric', 6);
                    
                    /* Save Generated code in database */
                    $this->db->where('email', $this->input->post('adresse_mail'));
                    $this->db->update('users',array('login_code'=>$generated_code));
                    
                    $message  =trans('hello') . $this->input->post('nom_patient')." ".$this->input->post('prenom_patient') . '! ';
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= utf8_encode(trans('mail_inscription'));
                    $message .= "\r\n";
                    $message .= utf8_encode(trans('mail_inscription1')).' '.$this->input->post('adresse_mail');
                    $message .= "\r\n";
                    if ($this->input->post('type_user') != 'H'){
                        $message .= utf8_encode(trans('mail_inscription2'));
                        $message .= "\r\n";
                        $message .= "\r\n";
                        $message .= utf8_encode(trans('mail_inscription3'));
                        $lien_confirm = site_url("users/confirmation")."?id=".$generated_code."&email=".$this->input->post('adresse_mail');
                        $message .= "\r\n";
                        $message .= html_entity_decode($lien_confirm,ENT_HTML5);
                    }else{
                        $message .= utf8_encode(trans('mail_inscription21'));
                        
                    }
					if ($resultat_insertion_ribmail!='') {
						$message .= "\r\n";
						$message .= "\r\n";
						$message .=$resultat_insertion_ribmail;
					}
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= trans('mail_inscription4');
                    
                    
                    /* Generate the code and Congigure email setting */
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
                    
                    $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                   // $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                    $this->email->to($this->input->post('adresse_mail'));
                    $this->email->subject(trans('confirmation_compte'));
                    $this->email->message($message)  ;
                    if (!$this->email->send()){
                        
                        $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
                        $this->session->set_flashdata('status_msg', $status_msg);
                    }else{
                        $status_msg = array('msg' => trans('msg_inscription'));
                        $this->session->set_flashdata('status_msg', $status_msg);
                    }
                    $this->email->clear();
                    //unset($this->email);
                }else{
                    $status_msg = array('msg' => trans('msg_inscription_echec'));
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
              }
             redirect("users/createUser");
		}elseif(isset($_POST['pharma'])){
			$this->addPharma();
            $data['laboinfo']  = array(
                'code' =>"",
                'labo' =>"",
                'laboEmail' => "",
                'display1'  => "show",
                'display'  => "none",
                'activePatient'  => "0",
                'activeArc'  => "0",
                'activePharma'  => "1"
            );
        }else{
            $data['laboinfo']  = array(
                'code' => "",
                'labo' => "",
                'laboEmail' => "",
                'display'  => "none",
                'display1'  => "show",
                'activePatient'  => "1",
                'activeArc'  => "0",
                'activePharma'  => "0"
            );
        }
        if(isset($_POST['reverifie'])){
            $data['laboinfo']  = array(
                'code' =>"",
                'labo' =>"",
                'laboEmail' => $this->session->flashdata("arcs_email_for_verification") ?? $this->input->post('reverifie'),
                'display1'  => "show",
                'display'  => "none",
                'activePatient'  => "0",
                'activeArc'  => "1",
                'activePharma'  => "0"
            );
        }
		
		if($this->session->flashdata("arcs_email_for_verification")){
			$demandes_data = $this->session->flashdata("demandes_data");
			$data['laboinfo']  = array(
				'code' => $demandes_data->code,
				'labo' => $demandes_data->labo,
				'laboEmail' => $this->session->flashdata("arcs_email_for_verification"),
				'display1'  => "none",
				'display'  => "show",
				'activePatient'  => "0",
				'activeArc'  => "1",
				'activePharma'  => "0"
			);
		}
		return $data;
	}

	public function check_patient_type_user($value){
		return $this->check_type_user($value, ['P', 'T', 'C']);
	}

	private function check_type_user($value, $allowed){
		if (in_array($value, $allowed)) {
			return true;
		}

		$this->form_validation->set_message('check_patient_type_user', trans("type_user_invalid"));
		return false;
	}

	public function check_pharma_type_user($value){
		return $this->check_type_user($value, [
			'administrator', 
			'administratorpseudo', 
			'checker', 
			'checkerpseudo', 
			'validator', 
			'validatorpseudo'
		]);
	}

	public function callback_check_patient_sex($value){
		$allowed = ['M', 'F'];
		if (in_array($value, $allowed)) {
			return true;
		}
		return false;
	}
    
    /**
     *  Controler l'inscription d'un nouveau utilisateur ARC dans la base de donnée
     *  @author Elia
     *  @version 1.1.4
     */
    public function controlArcs(){
        $allmods = $this->etude->getAllEtudes();
        $arr_info = array();
        foreach($allmods as $etudes){
            $mail_arcs = array_map('trim',explode(",",$etudes['laboEmail']));
            if(in_array($_POST['mail'], $mail_arcs)){
                //$datas =  $this->etude->getEtudeFromMail($_POST['mail']);
                array_push($arr_info, array("info"=>$etudes,"success"=>"1"));
            }else{
                /*echo (json_encode(array(
                   "arretudes"=> "Votre adresse mail ne figure pas dans la base",
                       )));*/
            }
        }
        $aff_fin = array();
        foreach($arr_info as $resu){
            if($resu['success'] == 1){
                array_push($aff_fin,$resu);
            }
        }
        if(!empty($aff_fin)){
            echo (json_encode($aff_fin[0]));
        }else{
            echo json_encode(array("info"=> 'error_user_not_found',"success"=>"0"));
        }
    }
    /**
     *  Création d'un nouveau utilisateur ayant les type Laboratiore ou ARCs dans la base de donnée
     *  @author Elia
     *  @version 1.1.4
     */
    public function addArcs(){
        if(!empty($this->input->post('adresse_mail_arcs'))){
			$letters_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]+$/u" 
				: "/^[a-zA-Z\s\-]+$/";
			$pwd_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^(?=.*[a-záčďéěíňóřšťúůýž])(?=.*[A-ZÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/"
				: "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/";
			$this->form_validation->set_rules(
				'nom_arcs', 
				trans("registration_label_name"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("lastname_invalid")
				]);
			$this->form_validation->set_rules(
				'prenom_arcs', 
				trans("registration_label_firstname"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("firstname_invalid")
				]);
			$this->form_validation->set_rules(
				'adresse_mail_arcs', 
				'Email', 'required|valid_email',
				[
					"required" => trans("error-champ-vide"),
					"valid_email" => trans("email_msg_valide")
				]
			);
			$this->form_validation->set_rules(
				'password_arcs',
				trans("label_password"),
				'required|min_length[6]|regex_match[' . $pwd_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"min_length[6]" => trans("password_invalid"),
					"regex_match" => trans("password_invalid")
				]
			);
			if ($this->form_validation->run() == FALSE) {
				$email_labo= $this->input->post('adresse_mail_arcs', true);
				$demandes_data = $this->etude->getEtudeByMail($email_labo);
				$this->session->set_flashdata('form_values', $this->input->post());
				$this->session->set_flashdata('arcs_email_for_verification', $this->input->post("adresse_mail_arcs"));
				$this->session->set_flashdata('demandes_data', $demandes_data);
				$this->session->set_flashdata('validation_errors', $this->form_validation->error_array());
				redirect("creation-arcs");
			}

            $date = new DateTime('now');
            $resultNow = $date->format('Y-m-d H:i:s');
            $mdp = $this->input->post('password_arcs');
            $data = array(
                'username'  => $this->input->post('nom_arcs', true),
                'type_user' => "L",
                'name'      => $this->input->post('prenom_arcs', true),
                'email'     => $this->input->post('adresse_mail_arcs', true),
                'password'  => md5($mdp),
                'gender'    => 'M',
                'created'   => $resultNow,
                'status'    => '1',
                'tel'       => "",
                'adresse'   => "",
                'role'      => "Labo",
                'ribPaiementFirst'=>"",
                'ribUploadFirst'=>"",
                'carteGrise'=>"",
                'idEtude'=>"",
				'pays'   => "",
                'ville'   => "",
                'codepostal'   => "",
                'rue'   => "",
				'bicPaiementFirst'   => "",
				'name_bankPaiementFirst'   => ""
            );

            $user_id = $this->user->insertUser($data);
            if ($user_id != null ){
              
                $message  = trans('hello')." ".$this->input->post('prenom_arcs')." ".$this->input->post('nom_arcs') . '! ';
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription'));
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription1')) .$this->input->post('adresse_mail_arcs') ." / ".$this->input->post('password_arcs');
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= trans('mail_inscription4');
                
                
                /* Generate the code and Congigure email setting */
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
                
                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                //$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                //pour test
                
                $this->email->to($this->input->post('adresse_mail_arcs'));
                $this->email->subject(trans('confirmation_compte'));
                $this->email->message($message)  ;
               
                if (!$this->email->send()){
                    $status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
                    $this->session->set_flashdata('status_msg', $status_msg);
                }else{
                    $status_msg = array('msg' => trans('msg_inscription'));
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
                $this->email->clear();
               // unset($this->email);
                
            }else{
                $status_msg = array('msg' => trans('msg_inscription_echec'));
                $this->session->set_flashdata('status_msg', $status_msg);
            }
        }
    }
    /**
     *  Création d'un nouveau utilisateur ayant les type Laboratiore ou ARCs dans la base de donnée
     *  @author Elia
     *  @version 1.1.4
     */
    public function addPharma(){
        if(!empty($this->input->post('pharma'))){
			$letters_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-]+$/u" 
				: "/^[a-zA-Z\s\-]+$/";
			$letters_with_comma_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^[a-zA-ZáčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ\s\-,]+$/u" 
				: "/^[a-zA-Z\s\-,]+$/";
			$pwd_regex = $this->session->userdata('site_lang') === "tcheque" 
				? "/^(?=.*[a-záčďéěíňóřšťúůýž])(?=.*[A-ZÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/"
				: "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/";

			$this->form_validation->set_rules(
				'role-pharma', trans("type_user"),
				'required|in_list[administrator,administratorpseudo,checker,checkerpseudo,validator,validatorpseudo]',
				[
					'required' => trans("error-champ-vide"),
					'in_list' => trans("type_user_invalid")
				]
			);			
			$this->form_validation->set_rules(
				'nom_pharma', 
				trans("registration_label_name"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("lastname_invalid")
				]
			);
			$this->form_validation->set_rules(
				'prenom_pharma', 
				trans("registration_label_firstname"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("firstname_invalid")
				]);
			$this->form_validation->set_rules(
				'ville-pharma', 
				trans("city"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("city_invalid")
				]
			);
			$this->form_validation->set_rules(
				'pays-pharma', 
				trans("country"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("country_invalid")
				]
			);
			$this->form_validation->set_rules(
				'rue-pharma', 
				trans("street"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("street_invalid")
				]
			);
			$this->form_validation->set_rules(
				'adresse-pharma', 
				trans("address"), 
				'required|regex_match[' . $letters_with_comma_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("address_invalid")
				]
			);
			$this->form_validation->set_rules(
				'codepostal-pharma', 
				trans("postal_code"), 
				'required|regex_match[' . $letters_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"regex_match" => trans("postalcode_invalid")
				]
			);
			$this->form_validation->set_rules(
				'sexe_pharma', 
				trans("sexe"), 
				'in_list[M,F]',
				[
					'in_list' => trans("patient_sex_invalid")
				]
			);
			$this->form_validation->set_rules(
				'telephone-pharma', 
				trans("phone"), 
				'required|integer',
				[
					"required" => trans("error-champ-vide"),
					"integer" => trans("phone_number_invalid")
				]
			);
			$this->form_validation->set_rules(
				'adresse_mail_pharma', 
				'Email', 
				'required|valid_email',
				[
					"required" => trans("error-champ-vide"),
					"valid_email" => trans("email_msg_valide")
				]
			);
			$this->form_validation->set_rules(
				'password-pharma',
				trans("label_password"),
				'required|min_length[6]|regex_match[' . $pwd_regex . ']',
				[
					"required" => trans("error-champ-vide"),
					"min_length[6]" => trans("password_invalid"),
					"regex_match" => trans("password_invalid")
				]
			);

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('form_values', $this->input->post());
				$this->session->set_flashdata('validation_errors', $this->form_validation->error_array());
				redirect("creation-pharmaspecific");
			}

			$con['returnType'] = 'single';
            $con['conditions'] = array(
                'email'=>$this->input->post('adresse_mail_pharma')
                
            );
            $checkLogin = $this->user->getRows($con);
           
            if($checkLogin){
                $status_msg = array('msg' => $this->input->post('adresse_mail_pharma').': '.trans('msg_exist_base'));
                $this->session->set_flashdata('status_msg_error', $status_msg);
            }else{
				
				$date = new DateTime('now');
				$resultNow = $date->format('Y-m-d H:i:s');
				$mdp = $this->input->post('password-pharma', true);
				$data = array(
					'username'  => $this->input->post('nom_pharma', true),
					'type_user' => "H",
					'name'      => $this->input->post('prenom_pharma', true),
					'email'     => $this->input->post('adresse_mail_pharma', true),
					'password'  => md5($mdp),
					'gender'    => $this->input->post('sexe_pharma', true),
					'created'   => $resultNow,
					'status'    => '1',
					'tel'       => $this->input->post('telephone-pharma', true),
					'adresse'   => $this->input->post('adresse-pharma', true),
					'role'      => $this->input->post('role-pharma', true),
					'ribPaiementFirst'=>"",
					'ribUploadFirst'=>"",
					'carteGrise'=>"",
					'idEtude'=>"",
					'pays'   => $this->input->post('pays-pharma', true),
					'ville'   => $this->input->post('ville-pharma', true),
					'codepostal'   => $this->input->post('codepostal_pharma', true),
					'rue'   => $this->input->post('rue_pharma', true),
					'bicPaiementFirst'   => "",
					'name_bankPaiementFirst'   => ""
				);
	
			    $user_id = $this->user->insertUser($data);
			    if ($user_id != null ){				  
					$message  = trans('hello')." ".$this->input->post('prenom_pharma', true)." ".$this->input->post('nom_pharma', true) . '! ';
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= utf8_encode(trans('mail_inscription'));
					$message .= "\r\n";
					$message .= utf8_encode(trans('mail_inscription1', true)) .$this->input->post('adresse_mail_pharma', true) ." / ".$this->input->post('password-pharma', true);
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('mail_inscription4');
					
					
					/* Generate the code and Congigure email setting */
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
					
					$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
					//$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
					//pour test
					
					$this->email->to($this->input->post('adresse_mail_pharma'));
					$this->email->subject(trans('confirmation_compte'));
					$this->email->message($message)  ;
				   
					if (!$this->email->send()){
						$status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
						$this->session->set_flashdata('status_msg', $status_msg);
					}else{
						$status_msg = array('msg' => trans('msg_inscription'));
						$this->session->set_flashdata('status_msg', $status_msg);
					}
					$this->email->clear();
				   // unset($this->email);
					
			    }else{
					$status_msg = array('msg' => trans('msg_inscription_echec'));
					$this->session->set_flashdata('status_msg', $status_msg);
				}
			}
        }
    }
    /**
     *  Traitement et controle d'accés au plateformer PRS
     *  @author Elia
     *  @version 1.1.4
     */
    public function login(){
		/* fiche 134 */
		$this->load->model('Login_logs');
		
		$data = array();
        if($this->session->userdata('success_msg')){
            $data['success_msg'] = $this->session->userdata('success_msg');
            $this->session->unset_userdata('success_msg');
        }
        if($this->session->userdata('error_msg')){
            $data['error_msg'] = $this->session->userdata('error_msg');
            $this->session->unset_userdata('error_msg');
        }
        if($this->input->post('loginSubmit')){
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'password', 'required');
            if ($this->form_validation->run() == true) {
            	$con['returnType'] = 'single';
                $con['conditions'] = array(
                    'email'=>$this->input->post('email'),
                    'password' => md5($this->input->post('password')),
                    'status' => '1'
                );

                $checkLogin1 = $this->user->getRows($con);

                $con1['returnType'] = 'single';
                $con1['conditions'] = array(
                    'email'=>$this->input->post('email'),
                    'password' => md5($this->input->post('password')),
                    'status' => '0'
                );
                $checkActif = $this->user->getRows($con1);

				/* fiche 134 */
				$con2['returnType'] = 'single';
				$con2['conditions'] = array(
					'email'=>$this->input->post('email'),
					'status' => '2'
				);
				$checkBloquer = $this->user->getRows($con2);

				if ($checkBloquer){
					$email_utilisateur = $this->input->post('email');
					
					$row = $this->db->get_where('users', array('email' => $email_utilisateur))->row();
					$data = (array) $row ;
					$nom_utilisateur = $data['name'] ;
					$prenom_utilisateur = $data['username'] ;
					$son_email = $data['email'] ;
							
							
					/* Envoyer email a l'administrateur si un utilisateur qui a un compte desactiv� tente de se connecter */
					$this->load->library('email');
							
					date_default_timezone_set('GMT');
					$this->load->helper('string');
													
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
							
					$message  = (trans('hello')).'Admin' . '! ';
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('info_userBloque');
					$message .= "\r\n";
					$message .= trans('name').": ".$nom_utilisateur;
					$message .= "\r\n";
					$message .= trans('firstname').": ".$prenom_utilisateur;
					$message .= "\r\n";
					$message .= "Email: ".$son_email;
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('mail_inscription4');
							
							
					$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
					// $this->email->cc($email_utilisateur);
					$this->email->to($this->config->item('copy_email'));// admin
					$this->email->subject(trans('compte_bloque'));
					$this->email->message($message);
							
					if (!$this->email->send()){
						$status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
						$this->session->set_flashdata('status_msg', $status_msg);
						//echo " <script> alert('". $this->email->print_debugger() ." '); </script>" ;
					}
					$this->email->clear();
					redirect('users/bloque');
							

				}elseif($checkLogin1){
                   /*
					* Do second authentification : Generate 6 numeric code and send it to user's email.
					*/
					
					/* Get user email */
					$email_utilisateur = $this->input->post('email');
					/* fiche 134 */
					$this->Login_logs->insert_login_log($email_utilisateur, 'SUCCES', $this->input->ip_address(), $this->input->user_agent(), 'Utilisateur PRS');
					$this->user->updatetentativenull($email_utilisateur);
					
					/* Get user name through his email */
					$this->db->select('*');
					$this->db->from('users');
					$this->db->like('email', $email_utilisateur);
					$query = $this->db->get();
					$result =  $query->result();
					$row = $this->db->get_where('users', array('email' => $email_utilisateur))->row();
					$data = (array) $row ;
					$nom_utilisateur = $data['name'] ;
					$prenom_utilisateur = $data['username'] ;
					$son_email = $data['email'] ;
					
					
					/* Generate the code and Congigure email setting */
					$this->load->library('email');
					
					date_default_timezone_set('GMT');
					$this->load->helper('string');
					$generated_code = random_string('numeric', 6);
					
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
					
					
					/* Save Generated code in database */
					$this->db->where('email', $son_email);
					$this->db->update('users',array('login_code'=>$generated_code));
					
					$this->email->initialize($config);
					$this->email->set_newline("\r\n");
					
					/* Set email content and send */
					
					$message  = trans('hello').' '. $prenom_utilisateur . ' '. $nom_utilisateur . '! ';
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('compte_security');
					$message .= html_entity_decode("https://remboursement.pharmaspecific.com",ENT_HTML5);
					$message .= "\r\n";
					$message .= trans('code_toconnect');
					$message .= "\r\n";
					$message .= trans('lecode'). $generated_code;
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('mail_inscription4');
					
					
					
					$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
					$this->email->to($email_utilisateur);
					//$this->email->cc($this->config->item('copy_email'));//POUR TEST EN LIGNE
					//$this->email->bcc('erandrianirina@pharmaspecific.fr');
					$this->email->subject(trans('Seconde_authentification'));
					$this->email->message($message);
					
					if (!$this->email->send()){
					    $status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
					    $this->session->set_flashdata('status_msg', $status_msg);
					    //echo " <script> alert('". $this->email->print_debugger() ." '); </script>" ;
					}
					$this->email->clear();
					//unset($this->email);
				
					/* Redirect user to second login view in order to get the code */
					$this->session->set_userdata('email',$email_utilisateur);
					$this->session->set_userdata('cptConnex','1');
					redirect('users/second_login', $data);
					
                }else{
					/* fiche 134 */
					$email = $this->input->post('email');

					// Vérifier si l'email existe dans la table users
					$row = $this->db->get_where('users', array('email' => $email))->row();

					if ($row) {
						// Email trouvé dans la base
						$type_Utilisateur = 'Utilisateur PRS';

						
					} else {
						// Email non trouvé
						$type_Utilisateur = 'Utilisateur Inconnu';
						$data['error_msg'] = trans('invalid_usermdp');  // Message pour email inconnu
					}
					$this->Login_logs->insert_login_log($email, 'ECHEC', $this->input->ip_address(), $this->input->user_agent(),$type_Utilisateur);

                    $this->user->updatetentative($email);
					
					
					if ($checkActif){
                        $email_utilisateur = $this->input->post('email');
                        
                        $row = $this->db->get_where('users', array('email' => $email_utilisateur))->row();
                        $data = (array) $row ;
                        $nom_utilisateur = $data['name'] ;
                        $prenom_utilisateur = $data['username'] ;
                        $son_email = $data['email'] ;
                        
                        
                        /* Envoyer email a l'administrateur si un utilisateur qui a un compte desactiv� tente de se connecter */
                        $this->load->library('email');
                        
                        date_default_timezone_set('GMT');
                        $this->load->helper('string');
                                                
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
                        
                        $message  = utf8_encode(trans('hello')).'Admin' . '! ';
                        $message .= "\r\n";
                        $message .= "\r\n";
                        $message .= trans('info_user');
                        //$message .= html_entity_decode("https://remboursement.pharmaspecific.com",ENT_HTML5);
                        $message .= "\r\n";
                        $message .= trans('name').": ".$nom_utilisateur;
                        $message .= "\r\n";
                        $message .= trans('firstname').": ".$prenom_utilisateur;
                        $message .= "\r\n";
                        $message .= "Email: ".$son_email;
                        $message .= "\r\n";
                        $message .= trans('activation_user');
                        $message .= "\r\n";
                        $message .= "\r\n";
                        $message .= trans('mail_inscription4');
                        
                        
                        $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                       // $this->email->cc($email_utilisateur);
                        $this->email->to($this->config->item('copy_email'));// admin
                        $this->email->subject(trans('compte_desactive'));
                        $this->email->message($message);
                        
                        if (!$this->email->send()){
                            $status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
                            $this->session->set_flashdata('status_msg', $status_msg);
                            //echo " <script> alert('". $this->email->print_debugger() ." '); </script>" ;
                        }
                        $this->email->clear();
                        redirect('users/activation');
                     
                    }else{
                        /* $data['error_msg'] = trans('invalid_usermdp'); */
						// Récupérer le nombre de tentatives depuis le modèle
						$tentative = $this->user->getTentativeByEmail($email);
						//echo json_encode($tentative);
						// Vérifier le nombre de tentatives et définir le message d'erreur
						if ($tentative >= 3) {
									$data['error_msg'] = trans('invalid_usermdp');

									$this->user->updateStatusLogin($email);

									$email_utilisateur = $this->input->post('email');
							
									$row = $this->db->get_where('users', array('email' => $email_utilisateur))->row();
									$data = (array) $row ;
									$nom_utilisateur = $data['name'] ;
									$prenom_utilisateur = $data['username'] ;
									$son_email = $data['email'] ;
									$son_type_user = $data['type_user'];

									$now = new DateTime('now', new DateTimeZone('Europe/Paris'));
									$heurre = $now->format('d/m/Y H:i');
										
								
									$this->load->library('email');
											
									date_default_timezone_set('GMT');
									$this->load->helper('string');
																	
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
											
									$message  = trans('hello').' '. $prenom_utilisateur . ' '. $nom_utilisateur . '! ';
									$message .= "\r\n";
									$message .= "\r\n";
									$message .= trans('contenu_3_tentative');
									$message .= "\r\n";
									$message .= "\r\n";
									$message .= " - Adresse email: ".$son_email;
									$message .= "\r\n";
									$message .= "\r\n";
									$message .= " - Date et heure du blocage: ".$heurre;
									$message .= "\r\n";
									$message .= "\r\n";
									$message .= trans('contenu_3_tentative1');
									$message .= "\r\n";
									$message .= "\r\n";
									$message .= trans('mail_inscription4');
											
											
									$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
									// $this->email->cc($email_utilisateur);
									$this->email->to($this->config->item('copy_email'));// admin

									if ($son_type_user == "P") { // si role est patient
										$this->email->bcc('mail_Patient');
										//$this->email->bcc('mrandrianirina@pharmaspecific.fr');
									} else {
										$this->email->bcc('mail_Autre');
										//$this->email->bcc('mrandrianirina@pharmaspecific.fr');
									}
									
									$this->email->subject(trans('object_3_tentative'));
									$this->email->message($message);
											
									if (!$this->email->send()){
										$status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
										$this->session->set_flashdata('status_msg', $status_msg);
										//echo " <script> alert('". $this->email->print_debugger() ." '); </script>" ;
									}
									$this->email->clear();

							redirect('users/bloque');
						} elseif ($tentative == 2) {
							$data['error_msg'] = trans('invalid_usermdp2');
						} else {
							$data['error_msg'] = trans('invalid_usermdp1');  // Message par défaut si pas de correspondance exacte
						}
					}
                }
            }
        }
        //load the view
        $this->load->view('users/login', $data);
   	
	}
    /**
     *  Traitement d'activation d'un compte utlisateur  : si ce compte inactif tente d'accéder au PRS , un message de notification s'affiche
     *  @author Elia
     *  @version 1.1.4
     */
    public function activation(){
       $this->load->view('users/activation');
    }
	/* fiche 134 */
    /**
     *  Traitement d'activation d'un compte utlisateur  : si ce compte inactif tente d'accéder au PRS , un message de notification s'affiche
     *  @author Elia
     *  @version 1.1.4
     */
    public function bloque(){
       $this->load->view('users/bloque');
    }
    /**
     *  Traitement de déconnexion et liberation de la session de l'utisateur connecté
     *  @author Elia
     *  @version 1.1.4
     */
    public function logout(){

    // 🔥 1. Récupérer le session_id de l'application
    $sessionIdApp = $this->session->userdata('sessionIdApp');

    if (!empty($sessionIdApp)) {

        // 🔥 2. Mettre à jour logout_time et duration_seconds en heure France
        $this->db->query("
            UPDATE user_sessions
            SET logout_time = CONVERT_TZ(NOW(), @@session.time_zone, '+01:00'), 
                duration_seconds = TIMESTAMPDIFF(SECOND, login_time, CONVERT_TZ(NOW(), @@session.time_zone, '+01:00'))
            WHERE session_id = " . $this->db->escape($sessionIdApp) . "
        ");
    }

    // 🔥 3. Supprimer l'entrée du login_code
    $this->db->where('email', $this->session->userdata('email'));
    $this->db->update('users', array('login_code' => NULL));

    $this->db->where('id', $this->session->userdata('userId'));
    $this->db->update('users', array('login_code' => NULL));

    // 🔥 4. Suppression des variables de session
    $this->session->unset_userdata('isUserLoggedIn');
    $this->session->unset_userdata('userId');
    $this->session->unset_userdata('devise');
    $this->session->unset_userdata('iddevise');
    $this->session->unset_userdata('dateModifPwd');
    $this->session->unset_userdata('userRole');
    $this->session->unset_userdata('typeUser');
    $this->session->unset_userdata('UserRibFirst');
    $this->session->unset_userdata('UserRibLast');
    $this->session->unset_userdata('email');
    $this->session->unset_userdata('cptConnex');
    $this->session->unset_userdata('sessionIdApp');

    // 🔥 5. Détruire la session CodeIgniter
    $this->session->sess_destroy();

    // Redirection login
    redirect('users/login/');
}

	
	
	/**
     *  Traitement d'oubli de mot de passe
     *  @author Elia
     *  @version 1.1.4
     */
	
	public function forget_password()
    {
		/* VÃ©rifier si l'utilisateur a saisi un adresse mail */
       
        if(!isset($_GET['u_email'])){
            
                $this->load->view('users/reset-password');
           
        }else{
    		$mailToCheck = '';
    		$mailToCheck = $this->input->get('u_email');
    		if( $mailToCheck != '' ) {
    			
    			$this->load->library('user_agent');
    			$this->agent->referrer();
    			
    			/* VÃ©rifier si l'adresse existe dans la BD */ 
    			$this->db->select('*');
    			$this->db->from('users');
    			$this->db->like('email', $mailToCheck);
    			$query = $this->db->get();
    			$con['conditions'] = array(
    			    'email'=>$mailToCheck
    			    
    			);
    			$checkLogin = $this->user->getRows($con);
    			
    			if($checkLogin){
    			  /* Get user name through his email */
    			    $this->db->select('*');
    			    $this->db->from('users');
    			    $this->db->like('email',$mailToCheck );
    			    $query = $this->db->get();
    			    $result =  $query->result();
    			    $row = $this->db->get_where('users', array('email' => $mailToCheck))->row();
    			    $data = (array) $row ;
    			    
    				$id_recuperateur = $data['id'] ;
    				$username_recuperateur = $data['name'] ;
    				
    				/* GÃ©nÃ©rer un nouveau mot de passe et de l'envoyer par e-mail */
    				date_default_timezone_set('GMT');
    				$this->load->helper('string');
    				$new_password= random_string('alnum', 16);
    				$this->db->where('id', $id_recuperateur);
    				$this->db->update('users',array('password'=>md5($new_password)));
    				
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
    				$lien_reset= site_url("users/passwordReseted");
    				
    				$message  = trans('hello').' '. $username_recuperateur . '! ';
    				$message .= "\r\n";
    				$message .= "\r\n";
    				$message .= trans('mdp_reinitialiser');
    				$message .= "\r\n";
    				$message .= trans('mdp_reinitialiser1').$new_password;
    				$message .= "\r\n";
    				$message .= "\r\n";
    				$message .= trans('mdp_reinitialiser2');
    				$message .= "\r\n";
    				$message .= html_entity_decode($lien_reset,ENT_HTML5);
    				$message .= "\r\n";
    				$message .= "\r\n";
    				$message .= trans('mail_inscription4');
    				
    				
    				$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
    				$this->email->to($mailToCheck); 	
    				//$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
    				$this->email->subject(trans('recupr_mdp'));
    				$this->email->message($message);
    				if (!$this->email->send()){
    				    $status_msg = array('msg' => "<span style='color: red;font-size: 15px;'>" .trans('echec_mail') .$this->email->print_debugger()."</span>");
    				    $this->session->set_flashdata('status_msg', $status_msg);
    				    $this->load->view('users/reset-password');
    				    
    				}else{
    				    
    				    $status_msg = array('msg' => "<span style='color: green;font-size: 15px;'>" .trans('mdp_reinitialiser3')."</span>");
    				    $this->session->set_flashdata('status_msg', $status_msg);
    				    //redirection vers texte sans formulaire
						$this->load->view('users/text-reset-password');
    				    }
    				$this->email->clear();
    				//unset($this->email);
    				
    			}else{
    			    $status_msg = array('msg' => "<span style='color: red;font-size: 15px;'>" .trans('user_introuvable')."</span>");
    			    $this->session->set_flashdata('status_msg', $status_msg);
    			    $this->load->view('users/reset-password');
    			}
    			
    		}
        }
	  }
	  /**
	   *  Traitement mise à jour de mot de passe
	   *  @author Lalaina - Elia
	   *  @version 1.1.4
	   */
	public function updateMdp() {
	      
	      if($this->session->userdata('isUserLoggedIn')){// gerer le compte
	          $checkLogin =true;
	          if (!empty($this->input->post('old_password'))){
	              $con['returnType'] = 'single';
	              $con['conditions'] = array(
	                  'email'=>$this->input->post('u_email'),
	                  'password' => md5($this->input->post('old_password')),
	                  'status' => '1'
	              );
	              $checkLogin = $this->user->getRows($con);
	          }
	          if(!$checkLogin){
				  //modification alerte faux mot de passe actuel by Lalaina 06082021
	              $status_msg = array('msg' => "<span style='color: red;font-size: 15px;'>" .trans('msg_not_update_account')."</span>");
	              $this->session->set_flashdata('status_msg', $status_msg);
	              //comment� car ceci redirige toujours vers dashboard si on saisi faux mot de passe by Lalaina 06082021
	              //redirect('dashboard');
	          }else{
	              
	              
	              
	              $row = $this->db->get_where('users', array('id' => $this->session->userdata('userId')))->row();
	              $data = (array) $row ;
	              $id= $data['id'];
	              
	             $date = new DateTime('now');
	              $resultNow = $date->format('Y-m-d H:i:s');
	              //enregistrer le nouveau mot de passe
	              $new_password ="";
	              if (!empty($this->input->post('password'))){
	                  $new_password = md5($this->input->post('password'));
	                  $dataUser = array('password' => $new_password);
	                  $user_id = $this->user->updatePatient($dataUser,$id);
	              }
	              if (!empty($ribUpload)){
	                  $dataUser = array('ribUploadLast' => $ribUpload);
	                  $user_id = $this->user->updatePatient($dataUser,$id);
	              }
	              /* if (!empty($carteGriseUpload)){
	               $dataUser = array('carteGrise' => $carteGriseUpload);
	               $user_id = $this->user->updatePatient($dataUser,$id);
	               }
	               */
	              $dataUser = array(
	                  'name'     => $this->input->post('nom_patient'),
	                  'username'      => $this->input->post('prenom_patient'),
	                  'email'     => $this->input->post('u_email'),
	                  'modified'  =>$resultNow,
	                  'dateModifPwd'  =>$resultNow
	              );
	              
	              $user_id = $this->user->updatePatient($dataUser,$id);
	              if ($user_id != null ){
	                  $message  = trans('hello').' '.$this->input->post('nom_patient')." ".$this->input->post('prenom_patient') . ', ';
	                  $message .= "\r\n";
	                  $message .= "\r\n";
	                  $message .= trans('modif_mdp0');
	                  $message .= "\r\n";
	                  $message .= trans('label_email').": ".$this->input->post('u_email');
	                  $message .= "\r\n";
	                  if(!empty($this->input->post('password'))){
	                      $message .= trans('label_password').": ".$this->input->post('password');
	                  }else{
	                      $message .= trans('label_password_nochange');
	                  }
	                  $message .= "\r\n";
	                  $message .= "\r\n";
	                  $message .= trans('mail_inscription4');
	                  
	                  
	                  /* Generate the code and Congigure email setting */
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
	                  $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
	                  //$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
	                  $this->email->to($this->input->post('u_email'));
	                  $this->email->subject(trans('modif_mdp2'));
	                  $this->email->message($message)  ;
	                  $this->email->send();// si echec d envoi mail
	                  
	                  $status_msg = array('msg' => "| ". trans('modif_mdp1'));
	                  $this->session->set_flashdata('status_msg', $status_msg);
	              }else{
	                  $status_msg = array('msg' => trans('modif_mdp3'));
	                  $this->session->set_flashdata('status_msg', $status_msg);
	              }
	              
	              $status_msg = array("msg" => "|" .trans('msg_ok_update_mdp'));
	              $this->session->set_flashdata('status_msg', $status_msg);
	              redirect('dashboard');
	          }
	      }else{
	          redirect('users/login');
	      }
	      
	      
	      
	      
	      
	  }
	  /**
	   *  Traitement de mise à jour des informations sur le profil de l'utilisateur connecté
	   *  @author Elia
	   *  @version 1.1.4
	   */
	  
	public function updateAccount() {
	      
	      if($this->session->userdata('isUserLoggedIn')){// gerer le compte
	          $checkLogin =true;
			  $status_msg="";
	          if (!empty($this->input->post('old_password'))){
    	          $con['returnType'] = 'single';
    	          $con['conditions'] = array(
    	              'email'=>$this->input->post('u_email'),
    	              'password' => md5($this->input->post('old_password')),
    	              'status' => '1'
    	          );
    	          $checkLogin = $this->user->getRows($con);
	         }
	         if(!$checkLogin){
	             $status_msg = array('msg' => "<span style='color: red;font-size: 15px;'>" .trans('msg_not_update_account')."</span>");
	             $this->session->set_flashdata('status_msg', $status_msg);
	             //comment� car ceci redirige toujours vers dashboard si on saisi faux mot de passe by Lalaina 10082021
	             //redirect('dashboard');
	         }else{
	          
	          
    	          
    	           $row = $this->db->get_where('users', array('id' => $this->session->userdata('userId')))->row();
    	          $data = (array) $row ;
    	          $id= $data['id'];
    	          
    	          //Upload RIB if existent
    	          // init traitement dropbox
    	          $client_id      = $this->config->item('client_id');
    	          $client_secret  = $this->config->item('client_secret');
    	          $access_token   = $this->config->item('access_token');
    	          
    	          $appDropBox     = new Kunnu\Dropbox\DropboxApp($client_id, $client_secret, $access_token);
    	          $dropbox = new Kunnu\Dropbox\Dropbox($appDropBox);
    	          
    	          $config = array(
    	              'upload_path' => "./documents/",
    	              'allowed_types' => "gif|jpg|png|jpeg|pdf",
    	              'overwrite' => TRUE,
    	              'max_size' => "8000000"
    	          );
    	          $this->load->library('upload', $config);
    	          
    	          // upload carte grise
    	          $carteGriseUpload = "";
    	         /* if(!empty($_FILES["carte_grise"]["name"]))
    	          {
    	              
    	              $target_dir = "documents/carte_grise/";
    	              $file_extension = pathinfo($_FILES["carte_grise"]["name"], PATHINFO_EXTENSION);
    	              $filename = trim($data["name"])."_".trim($data["username"])."_00_0.". $file_extension;
    	              $target_file = $target_dir . $filename;
    	              
    	              move_uploaded_file($_FILES["carte_grise"]["tmp_name"], $target_file);
    	              
    	              $carteGriseUpload = $filename;
    	              
    	              // traitement dropbox
    	              try {
    	                  $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
    	                  $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$this->config->item('folder_name_cartegrise').$filename, ['autorename' => true]);
    	              } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
    	                  echo $e->getMessage();
    	              }
    	              
    	          }else{
    	              $carteGriseUpload = "";
    	          }
    	          */
    	          if(!empty($_FILES["ribToDropboxPatient"]["name"]))
    	          {
    	              
    	              $target_dir = "documents/rib/";
    	              $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
    	              $filename = trim($data["name"])."_".trim($data["username"])."_00_0.". $file_extension;
    	              $target_file = $target_dir . $filename;
    	              
    	              move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);
    	              
    	              $ribUpload = $filename;
    	              
    	              // traitement dropbox
    	              // traitement dropbox
                    /*try {
                        $dropboxFile2    = new Kunnu\Dropbox\DropboxFile($target_file);
                        $uploadedFile2 = $dropbox->upload($dropboxFile2,"/".$this->config->item('folder_name_rib').$filename, ['autorename' => true]);
                    } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
                        echo $e->getMessage();
                    }*/
    	              
    	          }else{
    	              $ribUpload = "";
    	          }
    	         
    	          
    	          $date = new DateTime('now');
    	          $resultNow = $date->format('Y-m-d H:i:s');
    	          //enregistrer le nouveau mot de passe
    	          $new_password ="";
    	          if (!empty($this->input->post('password'))){
    	              $new_password = md5($this->input->post('password'));
    	              $dataUser = array('password' => $new_password);
    	              $user_id = $this->user->updatePatient($dataUser,$id);
    	          }
    	          if (!empty($ribUpload)){
    	              $dataUser = array('ribUploadFirst' => $ribUpload);
    	              $user_id = $this->user->updatePatient($dataUser,$id);
    	          }
    	         /* if (!empty($carteGriseUpload)){
    	              $dataUser = array('carteGrise' => $carteGriseUpload);
    	              $user_id = $this->user->updatePatient($dataUser,$id);
    	          }
    	          */
    	          $dataUser = array(
        	              'name'     => $this->input->post('nom_patient'),
        	              'username'      => $this->input->post('prenom_patient'),
        	             'email'     => $this->input->post('u_email'),
        	              'tel'      => $this->input->post('telephone'),
        	              'pays'  => $this->input->post('pays'),
        	              'ville'  => $this->input->post('ville'),
        	              'codepostal'  => $this->input->post('codepostal'),
        	              'rue'  => $this->input->post('rue'),
        	              'adresse'  => $this->input->post('adresse'),
        	              'name_bankPaiementFirst'  => $this->input->post('name_bankPaiementFirst'),
        	              'bicPaiementFirst'  => $this->input->post('bicPaiementFirst'),
        	              'idEtude'  => $this->input->post('id_etude'),
        	              'ribPaiementFirst'=> $this->input->post('symboleRibCurrent')."".strip_tags($this->input->post('ribPatient')),
        	              'modified'  =>$resultNow
        	       );
    	          $checkemail= $this->user->checkemailUser($this->input->post('u_email'),$id);
				  if (count($checkemail)>0) {
						$status_msg = array('msg' => trans('modif_compte3') );
						 $this->session->set_flashdata('status_msg', $status_msg);
				  }else{
					
					$user_id = $this->user->updatePatient($dataUser,$id);
					if ($user_id != null ){
						 $message  = trans('hello') .' '.$this->input->post('nom_patient')." ".$this->input->post('prenom_patient') . ', ';
						 $message .= "\r\n";
						 $message .= "\r\n";
						 $message .= (trans('modif_compte') );
						 $message .= "\r\n";
						 $message .= (trans('nometprenom') ).": ".$this->input->post('nom_patient') ."  ".$this->input->post('prenom_patient');
						 $message .= "\r\n";
						 $message .= "E-mail: ".$this->input->post('u_email');
						 $message .= "\r\n";
						 $message .= (trans('phones') ).": ".$this->input->post('telephone');
						 $message .= "\r\n";
						 $message .= (trans('adresse_completes') )." ".($this->input->post('adresse'));
						 $message .= "\r\n";
						 $message .= (trans('rib') ).": ".strip_tags($this->input->post('ribPatient'));
						 $message .= "\r\n";
						 if(!empty($this->input->post('password'))){
							 //$message .= utf8_encode(trans('label_password')).": ".$this->input->post('password');
						 }else{
							 $message .= (trans('label_password_nochange') );
						 }
						 $message .= "\r\n";
						 $message .= "\r\n";
						 $message .= trans('mail_inscription4') ;
					
					
						 /* Generate the code and Congigure email setting */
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
						 $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
						 //$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
						 $this->email->to($this->input->post('u_email'));
						 $this->email->subject(trans('modif_compte2') );
						 $this->email->message($message)  ;
						 $this->email->send();// si echec d envoi mail
					
						 $status_msg = array('msg' => "| ". trans('modif_compte1') );
						 $this->session->set_flashdata('status_msg', $status_msg);
					 }else{
						 $status_msg = array('msg' => trans('modif_compte3') );
						 $this->session->set_flashdata('status_msg', $status_msg);
					 }
				  }
    	          
    	           //$status_msg = array("msg" => "|" .trans('msg_ok_update_account') );
    	           //$this->session->set_flashdata('status_msg', $status_msg);
    	        redirect('dashboard');
	         }
	      }else{
	          redirect('users/login');
	      }
	      
	          
	      
	      
	      
	  }
    /**
     *  Traitement des messages echangés entre le pateint et les administrateur (tchat)
     *  @author Elia
     *  @version 1.1.4
     */
    public function messages() {
	      if($this->session->userdata('isUserLoggedIn')){// if a  user is connected
	          //get user information
	          $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
	          if (isset($_POST) && !empty($this->input->post('msgNouv'))){ // if a new message sent
	              unset($_POST["formSubmit"]);
	              $date = new DateTime('now');
	              $resultNow = $date->format('Y-m-d H:i:s');
	              $dataInsert = array(
	                  'msgNouv'  => $this->input->post('msgNouv'),
	                  'date_msg' => $resultNow,
	                  'lu' => '0',
	                  'idExp'      => $this->session->userdata('userId')
	                  
	              );
	              
	              //insertion tehe new message in the table message
	              $message_id = $this->message->insertMessage($dataInsert);
	          }
	          // get all message of the user
	          $demandes_data =  $this->message->getRows($this->session->userdata('userId'));
	          $data['new_message'] = $demandes_data;
	          
	         // les message des admin  devient lu
	          $this->message->updateAdminLu($this->session->userdata('userId'));
	          
	          $this->load->view('users/message',$data);
	      }
	  }
    /**
     *  Traitement des messages echangés entre le pateint et les administrateur (tchat)
     *  @author Elia
     *  @version 1.1.4
     */
     public function messagesAdmin() {
	      if($this->session->userdata('isUserLoggedIn')){// tchat
	          $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
	          $patientId =0;
	          $emailPatient ="";
			  $demandes_data = array();
	          if (isset($_POST) && !empty($this->input->post('patient'))){
	              $patientId = $this->input->post('patient');
	              $emailPatient = $this->input->post('email');
	              
	              
	          }
			  $data['patient'] = array();
			  if ($this->session->userdata('userRole') == "administratorpseudo" ||
			  	$this->session->userdata('userRole') == "checkerpseudo" ||
			  	$this->session->userdata('userRole') == "validatorpseudo" ) {
					
					$data['patient'] = $this->user->getRowspseudo(array('id'=>$patientId));
					if (isset($data['patient']['type_user']) && $data['patient']['type_user']=="T") {

						$data['patient'] = $this->user->getRows(array('id'=>$patientId));
					}
				}else{
					
					$data['patient'] = $this->user->getRows(array('id'=>$patientId));
				}
	          //insertion nouveau messag admin
	          if (isset($_POST) && !empty($this->input->post('msgNouv'))){
	              unset($_POST["formSubmit"]);
	              $date = new DateTime('now');
	              $resultNow = $date->format('Y-m-d H:i:s');
	              
	              $dataUpdate = array(
	                  'msgRep'  => $this->input->post('msgNouv'),
	                  'date_rep' => $resultNow,
	                  'lu_rep' => '0',
	                  'idExp' => $patientId,
	                  'idDest'      => $this->session->userdata('userId')
	                  
	              );
	              
	              $message_id = $this->message->repondreMessageLu($this->input->post('IdMsg'),$this->input->post('msgRep'),$dataUpdate);
	              //envoi mail de notifiation au pateint repondu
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
	              $message .= utf8_encode("Ce mail notifie que Pharamspecific vous a repondu � votre message. Veuillez connecter sur le site pour consulter votre nouveau message ");
	              $message .= "\r\n";
	              $message .= "\r\n";
	              $message .= utf8_encode("Exc�llente journ�e");
	              
	              $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
	              $this->email->to($emailPatient);
	              //$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
	              $this->email->subject("Notification d'un nouveau message sur remboursement.pharmaspecific.com");
	              $this->email->message($message)  ;
	              
	              if (!$this->email->send()){
	                  $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
	                  $this->session->set_flashdata('status_msg', $status_msg);
	              }else{
	                  $status_msg = array("msg" => "|" .trans('msg_relancer_request'));
	                  $this->session->set_flashdata('status_msg', $status_msg);
	              }
	              $this->email->clear();
	              
	              
	              
	          }
	         // lister les patient 
	          $list_patientNonLu =  $this->message->getRowsPatientNonLu();
	          
			  if ($this->session->userdata('userRole') == "administratorpseudo" ||
			  	$this->session->userdata('userRole') == "checkerpseudo" ||
			  	$this->session->userdata('userRole') == "validatorpseudo" ) {
					
					$listpatient  = $this->message->getRowsPatientpseudo();
					$data['list_patient']  = $listpatient;
										
				}else{			
					$listpatient  = $this->message->getRowsPatient();
					$data['list_patient']  = $listpatient;
				}
	          $data['list_patientNonLu']  = $list_patientNonLu;	          
	           
			if ($this->session->userdata('userRole') == "administratorpseudo" ||
			  	$this->session->userdata('userRole') == "checkerpseudo" ||
			  	$this->session->userdata('userRole') == "validatorpseudo" ) {
					$demandes_data =  $this->message->getRowsPseuso($patientId);
					if (isset($data['patient']['type_user']) && $data['patient']['type_user']=="P") {
						
						foreach ($demandes_data as $row) {
							$nomAdmin = $data['patient']['nameNonPseudo'];
							$prenomAdmin = $data['patient']['usernameNonPseudo'];
							$msgNouv = $row->msgNouv;
							$motsAChercher = [$nomAdmin, $prenomAdmin];
											
							// On remplace chaque mot s'il existe dans le texte					
							$row->msgNouv = preg_replace(
									'/\b' . preg_quote($nomAdmin, '/') . '\b/i',
									substr($nomAdmin, 0, 2),
									$row->msgNouv
								);
							$row->msgNouv = preg_replace(
									'/\b' . preg_quote($prenomAdmin, '/') . '\b/i',
									substr($prenomAdmin, 0, 1),
									$row->msgNouv
								);				
							
						}
					}
				}else{			
					$demandes_data =  $this->message->getRows($patientId);
				}
			//echo json_encode($demandes_data);
	          //$demandes_data =  $this->message->getRows($patientId);
	          if ($patientId > 0) {// les message devient lu 
	              $this->message->updateLu($patientId);
	          }
	          $data['new_message'] = $demandes_data;			  
	          $this->load->view('users/messageAdmin',$data);
	      }
	  }
	 /**
     *  Traitement de la modificatoin du mot de passe de l'utilisateur
     *  @author Elia
     *  @version 1.1.4
     */
     public function passwordReseted() {
	      if(isset($_POST['Editpatients'])){
	          $this->updateAccount();
	      }
	      if(isset($_POST['patients'])){
            // chercher l'utilisateur
	        $con['returnType'] = 'single';
	        $con['conditions'] = array(
	              'email'=>$this->input->post('u_email'),
	              'password' => md5($this->input->post('old_password')),
	              'status' => '1'
	        );
	        $checkLogin = $this->user->getRows($con);
	        if($checkLogin){// utilisateur trouvé
	            //recuperer les infos utilisateur connecté
	            $row = $this->db->get_where('users', array('email' => $this->input->post('u_email')))->row();
                $data = (array) $row ;
                $user_id =$data['id'];
                //enregistrer le nouveau mot de passe
                $new_password = $this->input->post('password');
	            $this->db->where('id', $user_id);
	            $this->db->update('users',array('password'=>md5($new_password)));
	            
	            // mettre en session les infos de l'utilisateur connecté
	            
	            $devise ='Euros';
	            $idDevise = '1';
	            $this->session->set_userdata('isUserLoggedIn',TRUE);
	            $this->session->set_userdata('userId',$data['id']);
	            $this->session->set_userdata('userName',$data['name'].' '.$data['username']);
	            $this->session->set_userdata('userRole',$data['role']);
	            $this->session->set_userdata('typeUser',$data['type_user']);
	            $this->session->set_userdata('UserRibFirst',$data['ribPaiementFirst']);
	            $this->session->set_userdata('UserRibLast',$data['ribPaiementLast']);
	            $this->session->set_userdata('devise', $devise);
	            $this->session->set_userdata('iddevise',$idDevise);
	            
	            //preparer les infos pour l 'envoi mail
	            $nom_utilisateur = $data['name'].' '.$data['username'] ;
	            $son_email = $data['email'] ;
	            
	            //envoi par mail le nouveau mot de passe 
	            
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
	           
	            $message  = trans('hello').' '.$nom_utilisateur . '! ';
	            $message .= "\r\n";
	            $message .= "\r\n";
	            $message .= utf8_encode(trans('mdp_reinitialiser4'));
	            $message .= "\r\n";
	            $message .= html_entity_decode(site_url("users/login"),ENT_HTML5);
	            
	            $message .= trans('mdp_reinitialiser5');
	            $message .= "\r\n";
	            $message .= "\r\n";
	            $message .= utf8_encode(trans('mdp_reinitialiser1'));
	            $message .= $new_password;
	            $message .= "\r\n";
	            $message .= "\r\n";
	            $message .= trans('mail_inscription4');
	            
	            $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
	            $this->email->to($son_email);
	            //$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
	            $this->email->subject(trans('modif_mdp'));
	            $this->email->message($message);
	            if (!$this->email->send()){
	                $status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
	                $this->session->set_flashdata('status_msg', $status_msg);
	                
	            }else{
	                
	                $status_msg = array('msg' => trans('modif_mdp1') .$this->email->print_debugger());
	                $this->session->set_flashdata('status_msg', $status_msg);
	            }
	            
	            $this->email->clear();
	            //unset($this->email);
	            redirect('dashboard');
	            
	       }else{
	              
	              $status_msg = array('msg' => trans('user_introuvable'));
	              $this->session->set_flashdata('status_msg', $status_msg);
	              redirect('users/login');
	        }
            
        }else{
            if($this->session->userdata('isUserLoggedIn')){// gerer le compte
               $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
               $data['etude'] = $this->etude->getEtudeByuser($this->session->userdata('userId'));
               $this->load->view('users/account-reseted',$data);
            }else{// oubli mot de passe
                $this->load->view('users/password-reseted');
            }
        }
    }
	 
    /**
     *  Traitement du mot de passe expiré (plus de 3 mois) et redirection automatique vers la page de la modificatoin du mot de passe de l'utilisateur
     *  @author Elia
     *  @version 1.1.4
     */
    //Page de changement de mot de passe expir� obligatoire
    public function mdpReseted() {
        if(isset($_POST['Editpatients'])){
            $this->updateMdp();
        }
        if(isset($_POST['patients'])){
            // chercher l'utilisateur
            $con['returnType'] = 'single';
            $con['conditions'] = array(
                'email'=>$this->input->post('u_email'),
                'password' => md5($this->input->post('old_password')),
                'status' => '1'
            );
            $checkLogin = $this->user->getRows($con);
            if($checkLogin){// utilisateur trouv�
                //recuperer les infos utilisateur connect�
                $row = $this->db->get_where('users', array('email' => $this->input->post('u_email')))->row();
                $data = (array) $row ;
                $user_id =$data['id'];
                //enregistrer le nouveau mot de passe
                $new_password = $this->input->post('password');
                $this->db->where('id', $user_id);
                $this->db->update('users',array('password'=>md5($new_password)));
                
                // mettre en session les infos de l'utilisateur connect�
                
                $devise ='Euros';
                $idDevise = '1';
                $this->session->set_userdata('isUserLoggedIn',TRUE);
                $this->session->set_userdata('userId',$data['id']);
                $this->session->set_userdata('userName',$data['name'].' '.$data['username']);
                $this->session->set_userdata('userRole',$data['role']);
                //$this->session->set_userdata('typeUser',$data['type_user']);
               // $this->session->set_userdata('UserRibFirst',$data['ribPaiementFirst']);
               // $this->session->set_userdata('UserRibLast',$data['ribPaiementLast']);
                $this->session->set_userdata('devise', $devise);
                $this->session->set_userdata('iddevise',$idDevise);
                
                //preparer les infos pour l 'envoi mail
                $nom_utilisateur = $data['name'].' '.$data['username'] ;
                $son_email = $data['email'] ;
                
                //envoi par mail le nouveau mot de passe
                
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
                
                $message  = trans('hello').' '.$nom_utilisateur . '! ';
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mdp_reinitialiser4'));
                $message .= "\r\n";
                $message .= html_entity_decode(site_url("users/login"),ENT_HTML5);
                
                $message .= trans('mdp_reinitialiser5');
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mdp_reinitialiser1'));
                $message .= $new_password;
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= trans('mail_inscription4');
                
                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                $this->email->to($son_email);
                $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                $this->email->subject(trans('modif_mdp'));
                $this->email->message($message);
                if (!$this->email->send()){
                    $status_msg = array('msg' => trans('echec_mail') .$this->email->print_debugger());
                    $this->session->set_flashdata('status_msg', $status_msg);
                    
                }else{
                    
                    $status_msg = array('msg' => trans('modif_mdp1') .$this->email->print_debugger());
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
                
                $this->email->clear();
                //unset($this->email);
                redirect('dashboard');
                
            }else{
                
                $status_msg = array('msg' => trans('user_introuvable'));
                $this->session->set_flashdata('status_msg', $status_msg);
                redirect('users/login');
            }
            
        }else{
            if($this->session->userdata('isUserLoggedIn')){// gerer le compte
                $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                $this->load->view('users/mdp-reseted',$data);
            }else{// oubli mot de passe
                $this->load->view('users/password-reseted');
            }
        }
    }
    /**
     *  Controle l'accés au PRS : Après la page de connexion authentifié
     *  Dirige vers la page du deuxieme authentification et controle du second code valide et redirige vers le tableau de bord
     *  @author Elia
     *  @version 1.1.4
     */
	public function second_login() {

    if($this->session->userdata('isUserLoggedIn')){
        redirect('dashboard');
    } else {

        $this->load->view('users/second_login');

        if ($this->input->post('user_code')) {

            $kaody = $this->input->post('user_code');
            $email = $this->input->post('email');

            // Vérification utilisateur
            $query = $this->db->select('*')
                              ->from('users')
                              ->where('login_code', $kaody)
                              ->where('email', $email)
                              ->get();

            if($query->num_rows() > 0) {

                $data = $query->row_array();

                // -------------------------------------------------------------
                // 🔥 🔥 AJOUT DE L’AUDIT DE CONNEXION UTILISATEUR 🔥 🔥
                // -------------------------------------------------------------

                $sessionId = uniqid(); // Identifiant unique session appli
                $userName = $data['name'] . ' ' . $data['username'];
                $userIP   = $_SERVER['REMOTE_ADDR'];

                // Enregistrer dans la table user_sessions
                $session_data = [
                    'session_id' => $sessionId,
                    'db_user'    => $userName,
                    'host'       => $userIP,
                    'login_time' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('user_sessions', $session_data);

                // Enregistrer les variables MySQL pour les triggers
                $this->db->query("SET @current_session_id = " . $this->db->escape($sessionId));
                $this->db->query("SET @current_user_name = " . $this->db->escape($userName));
                $this->db->query("SET @current_user_ip = " . $this->db->escape($userIP));

                // Stocker le session_id pour le logout automatique
                $this->session->set_userdata('sessionIdApp', $sessionId);

                // -------------------------------------------------------------
                // 🔥 FIN AUDIT DE CONNEXION
                // -------------------------------------------------------------

                // Initialisation session CodeIgniter
                $devise ='Euros';
                $idDevise = '1';

                $this->session->set_userdata('isUserLoggedIn', TRUE);
                $this->session->set_userdata('userId', $data['id']);
                $this->session->set_userdata('userName', $data['name'].' '.$data['username']);
                $this->session->set_userdata('userRole', $data['role']);
                $this->session->set_userdata('typeUser', $data['type_user']);
                $this->session->set_userdata('UserRibFirst', $data['ribPaiementFirst']);
                $this->session->set_userdata('UserRibLast', $data['ribPaiementLast']);
                $this->session->set_userdata('devise', $devise);
                $this->session->set_userdata('iddevise', $idDevise);
                $this->session->set_userdata('dateModifPwd', $data['dateModifPwd']);

                // Expirer le code 2FA
                $this->db->where('email', $email)
                         ->update('users', ['login_code' => NULL]);

                redirect('dashboard');

            } else {

                // Code incorrect
                $cpt = $this->session->userdata('cptConnex') + 1;
                $this->session->set_userdata('cptConnex', $cpt);

                $this->session->set_flashdata('status_msg', ['msg' => trans('code_incorrect')]);

                if ($cpt > 3) {
                    $this->logout();
                }
            }
        }
    }
}
	/**
	 *  Affiche les rubriques d'aide : guide, Vidéo , manuel
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function aide(){
	    if($this->session->userdata('isUserLoggedIn')){
	        $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));
	        $data['user'] = $getUser;
	       
	        if(in_array($data['user']['role'], ["administrator","administratorpseudo","patients","labo"])){
	            $this->load->view('dashboard/aide',$data);
	        }
	    }
	}
/****************************A ENLEVER *****************************************************************************/	
	public function initUser() {
	    /*$row = $this->db->get_where('users', array('type_user' => 'A'))->row();
	    $data = (array) $row ;
	    echo 'email administrateur ='.$data['email'] .' '.$data['type_user'];*/
	    
	   // $this->db->query("ALTER TABLE `demandes` AUTO_INCREMENT = 10632");
	   // $row = $this->db->get_where('etudes', array('name' => 'GESRP'))->row();
	    //$data = (array) $row ;
	    // liste des etudes
	   /* $this->db->select('*');
	    $this->db->from('etudes');
	    $query = $this->db->get();
	    $etude= $query->result();
	    
	    ///echo 'id ='.$data['id'] .' '.$data['type_user'];
	  
	    foreach($etude as $info){
	        echo $info->id.';'.$info->code.';'.$info->labo.';'.$info->laboEmail.';'.$info->description.'<br>';
	    }
	    */
	    
	   
	    // liste demande ce jour
	    
	   /* $this->db->select('demandes.id AS iddemande');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.date AS date');
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.dateReception AS dateReception');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->from('demandes');
	     
	     
	     $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	     $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	     $this->db->where('demandes.id >', '15600');
	     $this->db->order_by('demandes.id  DESC');
	     $query = $this->db->get();
	     $dmd = $query->result();
	     
	   
	     
	    foreach($dmd as $info){
	       
	        echo $info->iddemande.'    '.$info->codeEtude.'  -  '.$info->noCentre.'  -   '.$info->noPatient.'   -  '.$info->date.'   -  '.trans($info->nature).'   -  '.$info->cout.'   -  '.$info->dateReception.'<br><br>';
	    }
	    
	    
	    */
	    //$this->db->select('demandes.id AS iddemande');
	   // $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	   // $this->db->select('demandes.nature AS nature');
	  /*  $this->db->select('count(*) AS nb');
	    $this->db->from('demandes');
	   // $this->db->where('id <', '15600');
	    $this->db->where('demandes.nature_GESRP', '');
	    $query = $this->db->get();
	    $dateUpdate = $query->result();
	    foreach($dateUpdate as $info){
	        echo '<br>nb ='.$info->nb;
	    }
	   */
	    
	   /* $var = '26/03/2020';
	    $date = str_replace('/', '-', $var);
	    $newDate = date('Y-m-d H:i:s', strtotime($date));
	    echo "date ======".$newDate;
	    
	    $var2 = '30/03/2020';
	    $date2 = str_replace('/', '-', $var2);
	    $newDate2 =date('Y-m-d H:i:s', strtotime($date2));
	    echo "date2 ======".$newDate2;
	    
	   $this->db->query("UPDATE demandes set statut='PENDING_LABO' ,date_verif='".$newDate."' , date_envoi='".$newDate2."' WHERE ID =11220");
	    
	    $var = '19/03/2020';
	    $date = str_replace('/', '-', $var);
	    $newDate = date('Y-m-d H:i:s', strtotime($date));
	  
	    $this->db->query("UPDATE demandes set statut='PENDING_LABO' , date_verif='".$newDate."' , date_envoi='".$newDate2."' WHERE ID =11226");
	    
	    $var = '28/02/2020';
	    $date = str_replace('/', '-', $var);
	    $newDate = date('Y-m-d H:i:s', strtotime($date));
	   
	    $this->db->query("UPDATE demandes set statut='PENDING_LABO' , date_verif='".$newDate."' , date_envoi='".$newDate2."' WHERE ID =11228");
	   */ 
	    //ajout nature
	   /* $this->db->query("INSERT INTO `nature` VALUES(20, 'nature_deplacement_traitement', 'traitement,medicament, pharmacie')");
	    $this->db->query("INSERT INTO `nature` VALUES
	    (21, 'nature_deplacement_soin', 'pedicure,soin,cheveux')");
	    $this->db->query("INSERT INTO `nature` VALUES(22, 'nature_deplacement_radiologie', 'radiologie,scanner')");*/
	    //$this->db->query("UPDATE `users` SET role ='administrator'  WHERE id =171");
	   //$this->db->query("UPDATE `users` SET role ='validator'  WHERE id =172");
	   
	    
	    
	    
	    // select id, code , labo from etudes where id in ( select distinct idEtude from demandes where date_paiement='' and  numero_facture_MATPE<>'')
	    //select id, code , labo from etudes where id in ( select distinct idEtude from demandes where date_paiement<>'' and date_valid_labo ='')
	    //select id, code , labo from etudes where id in ( select distinct idEtude from demandes where date_valid_labo<>'' and date_envoi ='')
	   //enlever doublon etudes
	    /*$this->db->query("UPDATE `demandes` SET idEtude= 33  WHERE idEtude =1");
	    $this->db->query("UPDATE `demandes` SET idEtude= 3  WHERE idEtude =4");
	    $this->db->query("UPDATE `demandes` SET idEtude= 65  WHERE idEtude =89");
	    $this->db->query("DELETE FROM  `etudes`  WHERE id in ('1','4','89')");
	    */
	    //$this->db->query("delete from demandes where nature_GESRP<>'' or visite<>''");
	    //$this->db->select('count(*) as nb');
	  //  $list_date = array('30/10/2020','29/10/2020','28/10/2020','27/10/2020','26/10/2020','25/10/2020','24/10/2020','23/10/2020','22/10/2020','21/10/2020','20/10/2020','19/10/2020','18/10/2020','17/10/2020','16/10/2020');
	    /* $this->db->select('demandes.id AS iddemande');
	     $this->db->select('demandes.noPatient AS noPatient');
	     $this->db->select('demandes.noCentre AS noCentre');
	     $this->db->select('demandes.date AS date');
	     $this->db->select('demandes.nature AS nature');
	     $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	     $this->db->select('demandes.visite AS visite');
	     $this->db->select('demandes.datetreatment AS dateReception');
	     $this->db->select('demandes.cout AS cout');
	     $this->db->select('etudes.code AS codeEtude');
	     
	     $this->db->from('demandes');
	     $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    // $this->db->join('nature', 'nature.id new= demandes.nature', 'left');
	    // $this->db->where('demandes.statut', 'NEW');
	    // $this->db->where('demandes.nature_GESRP','');
	    // $this->db->where('demandes.visite','');
	     
	     */
	   
	
	   //  $this->db->where_not_in('demandes.dateReception',$list_date);
	   //  $this->db->delete('demandes');
	    // $this->db->order_by('demandes.id  DESC');
       
	    
	    
	   /* $this->db->select('audit_trail.id_demande AS id_demande');
	    $this->db->select('audit_trail.pseudo AS nom');
	    $this->db->select('audit_trail.prenom AS prenom');
	    $this->db->select('audit_trail.action AS action');
	    $this->db->select('audit_trail.date_modif AS date_modif');
	    $this->db->select('audit_trail.description AS description');
	    $this->db->select('audit_trail.verificatorComment AS verificatorComment');
	    $this->db->select('audit_trail.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('audit_trail.validatorComment AS validatorComment');
	    $this->db->select('audit_trail.payerComment AS payerComment');
	    $this->db->select('audit_trail.role AS role');
	    $this->db->select('audit_trail.mail AS mail');
	    
	    
	    $this->db->from('audit_trail');
	    $this->db->where('audit_trail.id_demande',11220);
	     $query = $this->db->get();
	     $dmd = $query->result();
	     */
	    //$this->db->where('audit_trail.id_demande',11220);
	   //   $this->db->delete('audit_trail');
	    /* foreach($dmd as $info){
	     * 
	         
	         echo $info->nb;
	     }
	    */ 
	     
	    /* foreach($dmd as $info){
	         
	         echo $info->id_demande.'  /  '.$info->nom.'  /  '.$info->prenom.'  /   '.$info->action.'   /  '.$info->date_modif.'   /   '.$info->description.'   /  '.trans($info->verificatorComment).'   /  '.$info->validatorLaboComment.'   /  '.$info->validatorComment.'   /  '.$info->payerComment.'<br><br>';
	     }
	   */
	   
	   
	   /* foreach($dateUpdate as $info){
	        echo  $info->nb;
	    }
	    */
	   // $this->db->query("UPDATE `demandes` SET statut='REJECTED',PayerComment='REFUS CAUSE INFOS MANQUANT(GESRP)'  WHERE id in ('24347','28420','28419','28421','19200','33757','33758')");
	  /*  $this->db->query("DELETE FROM `patient` WHERE id_patient in ('62')");
	    $this->db->select('patient.id_patient as id');
	    $this->db->select('patient.nom as nom');
	    $this->db->select('patient.prenom as prenom');
	    $this->db->select('patient.nopatient as nom');
	    $this->db->from('patient');
        
	    $query = $this->db->get();
	    $dmd = $query->result();
	    foreach($dmd as $info){
	    
	         echo $info->id.'  /  '.$info->nom.'  /  '.$info->prenom ;
	    }
	   */
	   /*$this->db->select('demandes.id AS iddemande');
	   $this->db->select('demandes.noPatient AS noPatient');
	   $this->db->select('demandes.noCentre AS noCentre');
	   $this->db->select('demandes.date AS date');
	   $this->db->select('demandes.nature AS nature');
	   $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	   $this->db->select('demandes.visite AS visite');
	   $this->db->select('demandes.datetreatment AS dateReception');
	   $this->db->select('demandes.cout AS cout');
	   $this->db->select('etudes.code AS codeEtude');
	   */
	  /* $this->db->select('count(*) as nb');
	   $this->db->from('demandes');
	   $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	   $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	   $this->db->where('etudes.id', '39');
	   $query = $this->db->get();
	   $dmd = $query->result();
	   foreach($dmd as $info){
	    echo  $info->nb;
	    }
	   */ 
	   /*foreach($dmd as $info){
	       
	       echo $info->iddemande.'    '.$info->codeEtude.'  -  '.$info->noCentre.'  -   '.$info->noPatient.'   -  '.$info->visite.'   -  '.'   -  '.$info->date.'   -  '.trans($info->nature_GESRP).'   -  '.$info->cout.'   -  '.$info->dateReception.'<br><br>';
	   }*/
	    // $this->db->query("delete from demandes where id in ('34011','34012','34013','34014','34015','34016')");
	   // $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_IDDEMANDE` (`id`)");
	   // $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_STATUT` (`statut`)");
	   // $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_DOUBLON` (`idEtude`, `noCentre`, `noPatient`, `nature`, `date`, `cout`) USING BTREE");
	   // $this->db->query("DELETE FROM `demandes` where  id in ('34018','34019','34020','34021')");
	   // $this->db->query("DELETE FROM `audit_trail` where id_demande in ('34018','34019','34020','34021')");
	   // $this->db->query("DELETE FROM `audit_trail` where id_user = 168");
	    //$this->db->query("DELETE FROM `etudes` where id = 91");
	    //$this->db->query("UPDATE users set type_user='A' where id =162");
	   //$this->db->query("select count(*) from  `demandes` where date_envoi ='' and date_valid_labo='' and date_paiement=''");
	  
	    /*$this->db->query("UPDATE `demandes` SET statut='REJECTED' , verificatorComment='DOUBLON (GESRP)',validatorComment='DOUBLON (GESRP)' where id in ('20012','20010','20008','18744','18739','18735','18712','18710','18699','18600','17691','17446','17444')");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED' , verificatorComment='Annulé par SIRTEX  (GESRP)',validatorComment='Annulé par SIRTEX  (GESRP)' where id in ('32827','32826','32825','32824')");
	    
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED' , verificatorComment='1 autre transport aller /retour à la même date ' where id=29320");
	    */
	    //HONORAIRE***
	    /* $this->db->select('demandes.id AS iddemande');
	     $this->db->select('demandes.noPatient AS noPatient');
	     $this->db->select('demandes.noCentre AS noCentre');
	     $this->db->select('demandes.date AS date');
	     $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	     $this->db->select('nature.code AS nature');
	     $this->db->select('demandes.dateReception AS dateReception');
	     $this->db->select('demandes.cout AS cout');
	     $this->db->select('etudes.code AS codeEtude');
         $this->db->from('demandes');
	     
	     $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	     $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	     
	     $this->db->like('demandes.nature_GESRP', 'Commpensation');
	     $this->db->or_like('demandes.nature_GESRP', 'Avion patient');
	    */
	   /*  $this->db->query("UPDATE `demandes` SET nature=6  where nature_GESRP in ('Boulangerie','breakfast','Lunch','Meal','Meals','snack')");
	     $this->db->query("UPDATE `demandes` SET nature=22  where nature_GESRP in ('echographie','Echographie des voies urinaires','Screening')");
	     $this->db->query("UPDATE `demandes` SET nature=5  where nature_GESRP in ('Honnaire')");
	     $this->db->query("UPDATE `demandes` SET nature=11  where nature_GESRP in ('Parhing','Stationnement')");
	     $this->db->query("UPDATE `demandes` SET nature=4  where nature_GESRP in ('Plane','Plane (accompanying persons)','Plane A/R','Plane accompagnant','Plane accompagnant & patient','Plane One way','Plane patient','Plane Retunr ticket','Plane return ticket 2 people','Plane return ticket','Plane RT','Plane RT (accompanying person)','Plane RT (accompanying persons)')");
	     $this->db->query("UPDATE `demandes` SET nature=17  where nature_GESRP in ('Prelevement PK')");
	     $this->db->query("UPDATE `demandes` SET nature=6  where nature_GESRP in ('CASSE CROUTE','Repas (la veille de la visite)','Repas (la veille de la visite)','REPAS (Prelevement PK)','Repas de la veille (1 personne)','Repas de la veille (2 personnes)','Repas de midi','Repas de midi (2 personnes)','repas de midi(2 personnes)','Repas du midi (2 personnes)','Repas midi','Repas midi PK','Restauration')");
	     $this->db->query("UPDATE `demandes` SET nature=1  where nature_GESRP in ('Taxi (trajet simple)','Taxi A + Peages','Taxi Aeroport Aller','Taxi Aller + peage','Taxi aller + peage','Taxi Aller Saint Antoine-IGR','Taxi Aller+Peage','Taxi Aller/Peage')");
	     $this->db->query("UPDATE `demandes` SET nature=2  where nature_GESRP in ('Taxi Aeroport Retour','Taxi Aller / Retour + Peage','Taxi Aller retour/Domicile-CHU',' Taxi AR (hormis le 28/05 : Retour simple)','Taxi AR + peage','taxi back','Taxi conventionne','Taxi Domicile - Gare','Taxi Domicile-Gare + Gare-Domicile','Taxi IGR-Paris Retour','Taxi MVTH','Taxi Paris-IGR Aller','Taxi Retour (Gare/Domicile)','Taxi Retour + peage','Taxi Retour + peage','Taxi Retour Dijon','Taxi Retour+Peage','Taxi Retour/Peage','Taxi VLS','Taxi+Peage','TVA taxi S')");
	     $this->db->query("UPDATE `demandes` SET nature=14  where nature_GESRP in ('Tramway','Tram','TGV metro','TGV-metro-parking AR','TVG Retour','Toll')");
	     $this->db->query("UPDATE `demandes` SET nature=14  where nature_GESRP in ('Train A/R',' Train A/R 1 personne (Accompagnant)','Train A/R 1 personne (Patient)','Train AR','Train AR + Taxi','Train AR 1 personne','Train AR 2personnes','Train AR Accompagnant','Train AR Patient','Train AR patient +accompagnant','train back','Train R','Train supplement','Train TER','train to Barcelone','TrainAR','Trains AR')");
	     $this->db->query("UPDATE `demandes` SET nature=13  where nature_GESRP in ('Train Aller','Train A')");
	     
	  */   
	     
	  /*   $this->db->select('demandes.id AS iddemande');
	     $this->db->select('demandes.noPatient AS noPatient');
	     $this->db->select('demandes.noCentre AS noCentre');
	     $this->db->select('demandes.date AS date');
	     $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	     $this->db->select('nature.code AS nature');
	     $this->db->select('demandes.dateReception AS dateReception');
	     $this->db->select('demandes.cout AS cout');
	     $this->db->select('etudes.code AS codeEtude');
	     $this->db->from('demandes');
	     
	     $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	     $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	     $listId = array();
	    
	     $str_listId = "Boulangerie,breakfast,Lunch,Meal,Meals,snack,echographie,Echographie des voies urinaires,Screening,Honnaire,Parhing,Stationnement,Plane,Plane (accompanying persons),Plane A/R,Plane accompagnant,Plane accompagnant & patient,Plane One way,Plane patient,Plane Retunr ticket,Plane return ticket 2 people,Plane return ticket,Plane RT,Plane RT (accompanying person),Plane RT (accompanying persons),Prelevement PK
	     ,Repas (la veille de la visite),Repas (la veille de la visite),REPAS (Prelevement PK),Repas de la veille (1 personne),Repas de la veille (2 personnes),Repas de midi,Repas de midi (2 personnes),repas de midi(2 personnes),Repas du midi (2 personnes),Repas midi,Repas midi PK,Restauration
	         ,Taxi (trajet simple),Taxi A + Peages,Taxi Aeroport Aller,Taxi Aller + peage,Taxi aller + peage,Taxi Aller Saint Antoine-IGR,Taxi Aller+Peage,Taxi Aller/Peage
	             ,Taxi Aeroport Retour,Taxi Aller / Retour + Peage,Taxi Aller retour/Domicile-CHU, Taxi AR (hormis le 28/05 : Retour simple),Taxi AR + peage,taxi back,Taxi conventionne,Taxi Domicile - Gare,Taxi Domicile-Gare + Gare-Domicile,Taxi IGR-Paris Retour,Taxi MVTH,Taxi Paris-IGR Aller,Taxi Retour (Gare/Domicile),Taxi Retour + peage,Taxi Retour + peage,Taxi Retour Dijon,Taxi Retour+Peage,Taxi Retour/Peage,Taxi VLS,Taxi+Peage,TVA taxi S
	                 ,Tramway,Tram,TGV metro,TGV-metro-parking AR,TVG Retour,Toll
	                     ,Train A/R, Train A/R 1 personne (Accompagnant),Train A/R 1 personne (Patient),Train AR,Train AR + Taxi,Train AR 1 personne,Train AR 2personnes,Train AR Accompagnant,Train AR Patient,Train AR patient +accompagnant,train back,Train R,Train supplement,Train TER,train to Barcelone,TrainAR,Trains AR
	                         ,Train Aller,Train A";
	    
	    
	     $lesmots = explode(",",$str_listId);
	    $count = count($lesmots);
	    $mot="";
	    $listId = array();
	    for ($i=0; $i<$count; $i++ ){
	        $listId[]=$lesmots[$i];
	        echo $lesmots[$i]." / ";
	    }
	     //$this->db->like('demandes.nature_GESRP',"Train A/R 1 personne (Patient)");
	    $this->db->where_in('demandes.nature_GESRP',$listId);
	     $query = $this->db->get();
	     $dmd = $query->result();
	     
	     foreach($dmd as $info){
	     // $this->db->query("UPDATE `demandes` SET nature=5  where id='".$info->iddemande."'");
	    
	 echo $info->iddemande.'    '.$info->codeEtude.'  -  '.$info->noCentre.'  -   '.$info->noPatient.'   -  '.$info->nature_GESRP.'   -  '.trans($info->nature).'   -  '.$info->cout.'   -  '.$info->dateReception.'<br><br>';
	     }
	     
	     */
	   //  $this->db->query("UPDATE `demandes` SET statut='VALIDATED_PS',validatorComment=verificatorComment,dateTreatment=date_verif,date_valid=date_verif where id in (28823,28822,28818,28817,28816,28815,28814,28813,28812,28811)");
	  /*  $this->db->query("UPDATE `demandes` SET statut='REJECTED', validatorComment='DOUBLON'  where id in (33949,30334)");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED', validatorComment='LITIGE'  where id in (28421)");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED', payerComment= 'Cheque non debite'  where id in (19519)");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED', payerComment= 'retournee 18/09/2018'  where id in (19200)");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED', validatorComment='22/03/201 Ce montant est compris dans un versement de 198,16 du 26/03 dans CE'  where id in (28422)");
	    $this->db->query("UPDATE `demandes` SET statut='PAID', payerComment= 'date paiement GESRP 7347910' where id in (27356,27242)");
	    $this->db->query("UPDATE `demandes` SET statut='REJECTED', payerComment='Non encaisse RIB non fourni'  where id in (26947)");

	    $this->db->query("UPDATE `demandes` SET statut='PAID', date_paiement='31/10/2018', payerComment= 'date paiement GESRP 23/07/2018 et 31/10/2018' where id in (22081,22077)");
	    $this->db->query("UPDATE `demandes` SET statut='PAID', date_paiement='31/10/2018', payerComment= 'date paiement GESRP 03/09/2018 et 31/10/2018' where id in (22347)");
	    
	    c, date_paiement='02/09/2016', payerComment= 'date paiement GESRP 10/08/2016 - 02/09/2016' where id in (25928,25927,25926,25925,25924,25923,25922,25921)");
	   */
	    /*// $listId = array();
	     foreach($dmd as $info){
	     // $this->db->query("UPDATE `demandes` SET nature=5  where id='".$info->iddemande."'");
	     // $listId []= $info->id_demande;
	     //echo $info->id_demande.'<br><br>';
	     $this->db->select('id');
	     $this->db->where('id',$info->id_demande);
	     $this->db->from('demandes');
	     $query = $this->db->get();
	     $ok = $query->num_rows();
	     if ($ok == 0) {
	     // $this->db->query("UPDATE `demandes` SET nature=5  where id='".$info->iddemande."'");
	     
	     echo $info->id_demande.'<br><br>';
	     }
	     }*/
	    
	    // $this->db->query("DELETE FROM `audit_trail` where id_demande in ('0')");
	    
	   /* $str_listId = "16368,16369,16370,16371,16372";
	    $lesmots = explode(",",$str_listId);
	    $count = count($lesmots);
	    
	    $listId = array();
	    for ($i=0; $i<$count; $i++ ){
	        $listId[]=$lesmots[$i];
	       // echo $lesmots[$i]." / ";
	    }
	    $this->db->select('demandes.id AS iddemande');
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.date AS date');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.dateReception AS dateReception');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->where_in('demandes.id',$listId);
	    $this->db->from('demandes');
	    
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	    
	    
	    $query = $this->db->get();
	    $dmd = $query->result();
	    
	    foreach($dmd as $info){
	        // $this->db->query("UPDATE `demandes` SET nature=5  where id='".$info->iddemande."'");
	        
	        echo $info->iddemande.'  -  '.$info->id_user.'  -  '.$info->idEtude.'  -  '.$info->codeEtude.'  -  '.$info->noCentre.'  -   '.$info->noPatient.'   -  '.$info->statut.'   -  '.trans($info->nature).'   -  '.$info->cout.'   -  '.$info->dateReception.'<br><br>';
	    }
	    
	    //$this->db->query("UPDATE `demandes` SET idEtude=82 WHERE id in (16368,16369,16370,16371,16372)");
	    */
	   /* $this->db->select('*');
	    $this->db->from('stat_patient');
	    $query = $this->db->get();
	    $dmd = $query->result();
	    foreach($dmd as $info){
	        // $this->db->query("UPDATE `demandes` SET nature=5  where id='".$info->iddemande."'");
	        
	        echo $info->id.'  -  '.$info->id_patient.'  -  '.$info->nb_demande.'  -  '.$info->nb_corrige.'  -  '.$info->mois.'  -   '.$info->annee.'<br><br>';
	    }
	    
	    $this->db->query("DELETE FROM `stat_patient` where id_patient in ('168')");
	    */
	}
	
	/**
	 *  Affiche les init Base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function init_bdd(){
	    // si l'admin de BBD est connect�
	    if (!$this->session->userdata('isUserLoggedIn')) {
	        redirect("users/login", 'refresh');
	    }
	    // si il a le role admin
	    if ($this->session->userdata('userRole') != "administrator") {
	        redirect("users/login", 'refresh');
	    }
	    // si il est de type admin BDD
	    if ($this->session->userdata('typeUser') != "A") {
	        redirect("users/login", 'refresh');
	        
	    }
	    if ($this->input->post('initialise')) {
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->initBdd();
	    }
	    
	    $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
	    $data['user'] = $user;
	    $data['active_page'] = 'init_base';
	    //Load the view
	    $this->load->view('bdd/init_bdd',$data);
	    
	}
	
	/**
	 *  Affiche les import Base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function import_bdd(){
	    // si l'admin de BBD est connect�
	    if (!$this->session->userdata('isUserLoggedIn')) {
	        redirect("users/login", 'refresh');
	    }
	    // si il a le role admin
	    if ($this->session->userdata('userRole') != "administrator") {
	        redirect("users/login", 'refresh');
	    }
	    // si il est de type admin BDD
	    if ($this->session->userdata('typeUser') != "A") {
	        redirect("users/login", 'refresh');
	        
	    }
	    $this->demande_status = array(
	        'NEW'               =>  'nouvelle',
	        'CORRECTED'         =>  'corrig&eacute;',
	        'CHECKED'           =>  'v&eacute;rifi&eacute;e',
	        'VALIDATED_PS'      =>  'valid&eacute;e par PHARMASPECIFIC',
	        'PENDING_LABO' => 'A valider par le Labo',
	        'VALIDATED_LABO' => 'valid&eacute;e par le Labo',
	        'PAID'              =>  'pay&eacute;e',
	        'REJECTED'          =>  'refus&eacute;e',
	    );
	    $data = array();
	    $data["etudes"] = $this->etude->getAllEtudes();
	    
	    if ($this->input->post('import') == '1') {
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->importBdd();
	    }
	    if ($this->input->post('import') == '2') {
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->import_etude();
	    }
	    if ($this->input->post('import') == '3') {
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->updateBdd();
	    }
	    if ($this->input->post('import') == '4') {//export dmd par etude
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->export_demandes();
	    }
	    if ($this->input->post('import') == '5') {//mise à jour statu payé
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->updatestatus();
	    }
	    $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
	    $data['user'] = $user;
	    $data['active_page'] = 'import_base';
	    $centreInvest = $this->user->getUserBytype('C');
	    $data['centreInvest']  = $centreInvest;
	    //Load the view
	    $this->load->view('bdd/import_bdd',$data);
	    
	}
	/**
	 *  Affiche les export Base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function export_bdd(){
	    // si l'admin de BBD est connecté
	    if (!$this->session->userdata('isUserLoggedIn')) {
	        redirect("users/login", 'refresh');
	    }
	    // si il a le role admin
	    if ($this->session->userdata('userRole') != "administrator") {
	        redirect("users/login", 'refresh');
	    }
	    // si il est de type admin BDD
	    if ($this->session->userdata('typeUser') != "A") {
	        redirect("users/login", 'refresh');
	        
	    }
	    
	    $data = array();
	    $data["etudes"] = $this->etude->getAllEtudes();
	    if ($this->input->post('import') == '4') {//export dmd par etude
	        
	        //echo 'INITIALISE';
	        $data['status_msg'] = $this->session->flashdata('status_msg');
	        $this->export_demandes();
	    }
	    $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
	    $data['user'] = $user;
	    $data['active_page'] = 'export_base';
	   
	    //Load the view
	    $this->load->view('bdd/export_bdd',$data);
	    
	}
	/**
	 *  Get Nature
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function getIdNature($allnature, $elt){
	    
	    foreach($allnature as $info){
	        // echo '<BR>'." A TESTER ===>". $elt.'  / '.$info->description.'<BR>';
	        $idNature = 0;
	        $lesmots = explode(",",$info->description);
	        $count = count($lesmots);
	        $mot="";
	        for ($i=0; $i<$count; $i++ ){
	            $mot=$lesmots[$i];
	            // echo "<BR>---->LES MOT ".$mot ;
	            //$imot = '/'.$mot.'/i';
	            if (stristr($elt,$mot) !== false) {
	                $idNature = $info->id;
	                break;
	            }
	        }
	        if ($idNature > 0){
	            break;
	        }
	    }
	    // echo "<BR>---->id_nature ".$idNature;
	    return $idNature;
	}
	
	/**
	 *  Export demandes
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function  export_demandes() {
	  
	        $etudes= $this->etude->getById($this->input->post('codeEtude'));
	        $filecsv ="PRS_Demandes_" .$etudes->code. "_" . date("Ymdhis") . ".csv";
	        $fichier_csv = fopen("./log_import/".$filecsv, "w+"); // ouvrir le fichier log retour
	        $dataTitre = array('N° Demande','N° Patient','N° Centre','Initiale Patient','nom Patient','prenom Patient',trans('visite'),trans('date_visit'),'Nature_GESRP',trans('amount').' '. '('.trans ('in_euros').')','Date Création Demande',trans('status'),'Nature de la dépense',trans('submission_date'),trans('validation_date'),trans('payement_date'),trans('refund_date'),trans('statut_date'),trans('commentary'). " Labo",trans('commentary')." ". trans('payer'),'Numero MATPE','Numero Facture');
	         fputcsv($fichier_csv,$dataTitre, ";");
	        
	        
	        
	        $demandeData =array();
	        $etude= $this->input->post('codeEtude');
	        $datatofilter = array(
	            'conditions' => array(
	                'demandes.idetude' => $etude
	                
	            )
	        );
	        
	        $demandes_data = $this->demande->getAllRows($datatofilter);
	        
	        
	        foreach( $demandes_data as $dem ) {
	            $nature =trans($dem->nature);
	            $nature_GESRP = $dem->nature_GESRP;
	            //   if($nature_GESRP != ""){
	            //    $nature = utf8_encode($nature_GESRP)." (GESRP) <br>" .$nature;
	            //}
	            $statut="";
	            if ($dem->statut=='CHECK_REQUEST') $statut= trans('CHECK_REQUEST');
	            elseif ($dem->statut=='NEW') $statut= trans('NEW');
	            elseif ($dem->statut=='CORRECTED') $statut= trans('CORRECTED');
	            elseif ($dem->statut=='CHECKED') $statut= utf8_encode(trans('CHECKED'));
	            elseif ($dem->statut=='VALIDATED_PS') $statut= utf8_encode(trans('VALIDATED_PS'));
	            elseif ($dem->statut=='PENDING_LABO') $statut= trans('PENDING_LABO');
	            elseif ($dem->statut=='VALIDATED_LABO') $statut= utf8_encode(trans('VALIDATED_LABO'));
	            elseif ($dem->statut=='PAID') $statut= utf8_encode(trans('PAID'));
	            elseif ($dem->statut=='REJECTED') $statut= utf8_encode(trans('REJECTED'));
	            //mettre dans tableau pour insertion dans la table demande
	            $demandeData = array( $dem->id,$dem->noPatient,$dem->noCentre,$dem->initialesPatient,$dem->nom,$dem->prenom,$dem->visite,$dem->date,$nature_GESRP,$dem->cout,$dem->dateReception,$statut,$nature,$dem->date_envoi,$dem->date_valid_labo,$dem->date_paiement,$dem->date_refus,$dem->dateTreatment,$dem->validatorLaboComment,$dem->payerComment,$dem->numero_facture_MATPE,$dem->numero_cheque);
	            fputcsv($fichier_csv,$demandeData, ";");
	            
	        }
	        fclose($fichier_csv);
	       
	}
	/**
	 * Importé d'étude
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function import_etude() {
	    //IMPORTATION
	    //Upload file impoert existent
	    $filename="";
	    if(isset($_FILES['importCSV']['name']) && !empty($_FILES['importCSV']['name'])){
	        $target_dir = "documents/upload";
	        $file_extension = pathinfo($_FILES["importCSV"]["name"], PATHINFO_EXTENSION);
	        $filename = "liste_etude_" . date("Ymdhis") . "." . $file_extension;
	        $target_file1 =  FCPATH.'documents/upload/' . $filename;
	        move_uploaded_file($_FILES["importCSV"]["tmp_name"],$target_file1.$filename );
	        
	    }
	    $csv =  $target_file1.$filename;
	    if(!file_exists($csv) || !is_readable($csv)){
	        echo "Erreur fichier";
	    }
	    $row = 1;
	    if (($handle = fopen($csv, "r")) !== FALSE) {
	        
	        //$fichier_csv = fopen("log_retour.csv", "w+");
	        while (($data = fgetcsv($handle, null, ";")) !== FALSE) {
	            //$num = count($data);
	            // test doublon
	            $con['returnType'] = 'single';
	            $con['conditions'] = array(
	                'code' =>  $data[0],
	                'labo' => $data[3]
	            );
	            $checkDoublon = $this->etude->getRows($con);
	            // $checkDoublon=false;
	            if($checkDoublon){// rejetter et ecrir dans log
	                // a faire
	                // fputcsv($fichier_csv, $demandeData[$row], ";");
	                
	            }else{
	                //mettre dans tableau pour insertion dans la table demande
	                $demandeData[$row]['code']=  $data[0];
	                $demandeData[$row]['nomEtude']=  $data[1];
	                $demandeData[$row]['labo']=  $data[2];
	                $demandeData[$row]['laboemail']=  $data[3];
	                $demandeData[$row]['description']=  $data[4];
	                
	            }
	            $row++;
	        }//while ..
	        $insert = $this->etude->insertBatch($demandeData);
	        if($insert){
	            // rejetter ecrir dans log
	        }
	        //fclose($fichier_csv);
	        fclose($handle);
	    }// if (($handle
	}
	
	
	
	/**
	 * Importé Base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function importBdd() {
	    
	   /* $this->load->helper('date', 'url');
	    $client_id      = $this->config->item('client_id');
	    $client_secret  = $this->config->item('client_secret');
	    $access_token   = $this->config->item('access_token');
	    $appDropBox     = new Kunnu\Dropbox\DropboxApp($client_id, $client_secret, $access_token);
	    $dropbox = new Kunnu\Dropbox\Dropbox($appDropBox);
	    */
	    //IMPORTATION
	    //Upload file impoert existent
	    $filename="";
	    if(isset($_FILES['importCSV']['name']) && !empty($_FILES['importCSV']['name'])){
	        $target_dir = "documents/upload";
	        $file_extension = pathinfo($_FILES["importCSV"]["name"], PATHINFO_EXTENSION);
	        
	        $filecsv = 'NonImport_'.pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME);
	        $filename = pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME) . "_" . $_POST["centreInvest"]. "_" . date("d-m-Y-his") . "." . $file_extension;
	        
	        $target_file =  'documents/upload/' . $filename;
	        $target_file1 =  FCPATH.'documents/upload/' . $filename;
	        
	        // move_uploaded_file($_FILES["importCSV"]["tmp_name"], $target_file);
	        move_uploaded_file($_FILES["importCSV"]["tmp_name"],$target_file1.$filename );
	        /*  try {
	         $dropboxFile1    = new Kunnu\Dropbox\DropboxFile($target_file);
	         $uploadedFile1 = $dropbox->upload($dropboxFile1,"/".$target_dir.$filename, ['autorename' => true]);
	         } catch (Kunnu\Dropbox\Exceptions\DropboxClientException $e) {
	         echo $e->getMessage();
	         }
	         */
	    }
	    $AllNature = $this->nature->getAllNature();
	    
	    $csv =  $target_file1.$filename;
	    // echo $csv;
	    /** Suite à l'exécution du programme, on teste l'existance et la lisibilité du fichier
	     de transfert de données **/
	    if(!file_exists($csv) || !is_readable($csv)){
	        echo "Erreur fichier";
	    }
	    $row = 0;
	    if (($handle = fopen($csv, "r")) !== FALSE) {
	        
	        $filecsv =$filecsv."_" .$_POST["centreInvest"]. "_" . date("Ymdhis") . ".csv";
	        $fichier_csv = fopen("./log_import/".$filecsv, "w+"); // ouvrir le fichier log retour
	        
	        $demandeData =array();
	        while (($data = fgetcsv($handle, null, ";")) !== FALSE) {
	            $num = count($data);
	            
	            if ( $row == 0){ // les champs concerné
	                
	                $dataTitre[0] = "noCentre" ;
	                $dataTitre[1] = "noPatient" ;
	                $dataTitre[2] = "initialesPatient" ;
	                $dataTitre[3] = "visite" ;
	                $dataTitre[4] = "date" ;
	                $dataTitre[5] = "nature" ;
	                $dataTitre[6] = "justificatif";
	                $dataTitre[7] = "cout" ;
	                $dataTitre[8] = "dateReception" ;
	                $dataTitre[9] = "date_verif" ;
	                $dataTitre[10] = "date_envoi" ;
	                $dataTitre[11] = "date_valid_labo" ;
	                $dataTitre[12] = "verificatorComment" ;
	                $dataTitre[13] = "validatorLaboComment" ;
	                $dataTitre[14] = "nompaiement" ;
	                $dataTitre[15] = "ribPaiement" ;
	                $dataTitre[16] = "date_paiement";
	                
	                $dataTitre[17] = "dateTreatment" ;
	                $dataTitre[18] = "payerComment" ;
	                
	                
	                $dataTitre[19] = "idEtude" ;
	                $dataTitre[20] = "id_user" ;
	                
	                $dataTitre[21] = "statut" ;
	                $dataTitre[22] = "nature_GESRP" ;
	                $dataTitre[23] = "statusRib";
	                $dataTitre[24] = "nom";
	                $dataTitre[25] = "prenom";
	                $dataTitre[26] = "date_envoi_cheque_reglement";
	                $dataTitre[27] = "numero_cheque";
	                $dataTitre[28] = "date_verif_paiement_respo";
	                $dataTitre[29] = "numero_facture_MATPE";
	                //import aurelia
	                $dataTitre[30] = "ribUpload";
	                $dataTitre[31] = "TypePaiement";
	                $dataTitre[32] = "idDevise";
            
	                $dataTitrecsv[0] = "N° Centre (à filtrer)" ;
	                $dataTitrecsv[1] = "N° Patient" ;
	                $dataTitrecsv[2] = "Initial du patient" ;
	                $dataTitrecsv[3] = "Code de la Visite" ;
	                $dataTitrecsv[4] = "Date de déplacement" ;
	                $dataTitrecsv[5] = "Nature des dépenses" ;
	                $dataTitrecsv[6] = "Numéro de facture";
	                $dataTitrecsv[7] = "Montant(en euros)" ;
	                $dataTitrecsv[8] = "Date de réception de la demande" ;
	                $dataTitrecsv[9] = "Date de vérification de la saisie par le Chef de Projet (CDP)";
	                $dataTitrecsv[10] = "Date de soumission au Client";
	                $dataTitrecsv[11] = "Date d'accord du Client" ;
	                $dataTitrecsv[12] = "Questions/Commentaires de Pharmaspecific" ;
	                $dataTitrecsv[13] = "Questions/Commentaires du Client" ;
	                $dataTitrecsv[14] = "Type de règlement (RIB, chèque)" ;
	                $dataTitrecsv[15] = "4 derniers chiffres du RIB du bénéficiaire" ;
	                $dataTitrecsv[16] = "Date réelle de remboursement (voir relevé bancaire)";
	                $dataTitrecsv[17] = "Date d'envoi du chèque/règlement";
	                $dataTitrecsv[18] = "numero cheque";
	                $dataTitrecsv[19] = "Date de vérification de paiement par le Resp. Administratif";
	                $dataTitrecsv[20] = "Numéro de facture sur MATPE";
	                
	                
	                fputcsv($fichier_csv,$dataTitrecsv, ";");
	                
	                
	                
	            }else{
	                
	                
	                $noCentre =$data[0];
	                $noPatient = $data[1];
	                
	                $nature = $this->getIdNature($AllNature, $data[5]);// fonction recherche nature // $nature = $this->nature->getById($demandeData[$cnt]['nature']);
	                $nature_GESRP = $data[5];
	                $date = $data[4];
	                $cout = doubleval($data[7]);
	               // echo $cout;
	                // test doublon
	                $con['returnType'] = 'single';
	                $con['conditions'] = array(
	                    'idEtude' =>  $this->input->post('codeEtude'),
	                    'noCentre' => $noCentre,
	                    'noPatient' =>$noPatient,
	                    'nature' =>  $nature,
	                    'date' => $date,
	                    'cout' =>$cout
	                );
	                
	                
	                $checkDoublon = $this->demande->getDoublon($con);
	                
	                if($checkDoublon){// rejetter et ecrir dans log
	                    // a faire
	                    echo  utf8_encode("<p>N° de Ligne rejetée : ").$row.": KO <br /></p>\n";
	                    
	                    fputcsv($fichier_csv,$data, ";");
	                    
	                }else{
	                    // si cout = doublon ou date_valid_labo =doublon ou refus REJECTED
	                    //sinon  NEW
	                    $status ="NEW";
	                    $status1 ="";
	                    if (strtoupper($data[11]) == 'DOUBLON' || strtoupper($data[7]) == 'DOUBLON'){
	                        $data[12]  .= ' REFUS CAUSE DOUBLON';
	                        $status1 ="REJECTED";
	                        
	                    }
	                    if ($data[11] == 'refusé' || $data[7] == 'refusé' || strtoupper($data[11]) == 'refuse' || strtoupper($data[7]) == 'refuse'){
	                        $data[12]  .= ' REFUS DE GESRP';
	                        $status1 ="REJECTED";
	                        
	                    }
	                    if (strtoupper($data[11]) == 'NON' || strtoupper($data[7]) == 'NON' || $data[11] == 'non' || $data[7] == 'non'){
	                        $data[12]  .= ' REFUS DE GESRP';
	                        $status1 ="REJECTED";
	                        
	                    }
	                    if (strpos(strtoupper($data[11]), 'NON') !== FALSE) {
	                        $data[12]  .= ' REFUS DE GESRP';
	                        $status1 ="REJECTED";
	                        
	                    }
	                    if (strpos(strtoupper($data[12]), 'DOUBLON') !== FALSE) {
	                        $data[12]  .= ' REFUS DE GESRP';
	                        $status1 ="REJECTED";
	                        
	                    }
	                    if (strpos($data[7], 'annulé') !== FALSE) {
	                        $data[12]  .= ' REFUS DE GESRP';
	                        $status1 ="REJECTED";
	                        
	                    }
	                   
	                    //mettre dans tableau pour insertion dans la table demande
	                    $demandeData[$row][$dataTitre[0]]=  $data[0];
	                    $demandeData[$row][$dataTitre[1]]=  $data[1];
	                    $demandeData[$row][$dataTitre[2]]=  $data[2];
	                    $demandeData[$row][$dataTitre[3]]=  $data[3];
	                    $demandeData[$row][$dataTitre[4]]=  $data[4];
	                    $demandeData[$row][$dataTitre[5]]=  $nature;
	                    $demandeData[$row][$dataTitre[6]]=  $data[6];
	                    $demandeData[$row][$dataTitre[7]]=  $cout;
	                    $demandeData[$row][$dataTitre[8]]=  $data[8];
	                    $demandeData[$row][$dataTitre[9]]= "";
	                    $demandeData[$row][$dataTitre[10]]= "";
	                    $demandeData[$row][$dataTitre[11]]= "";
	                    $demandeData[$row][$dataTitre[12]]=  $data[12];
	                    $demandeData[$row][$dataTitre[13]]=  $data[13];
	                    $demandeData[$row][$dataTitre[14]]=  $data[14];
	                    $demandeData[$row][$dataTitre[15]]=  $data[15];
	                    $demandeData[$row][$dataTitre[16]]=  "";//date paiement
	                    
	                    
	                    $demandeData[$row][$dataTitre[17]]="";// "dateTreatment" ;
	                    $demandeData[$row][$dataTitre[18]]= ""; //"payerComment" ;
	                    
	                    $demandeData[$row][$dataTitre[19]]=  $this->input->post('codeEtude');
	                    $demandeData[$row][$dataTitre[20]]=  $this->input->post('centreInvest');
	                    $demandeData[$row][$dataTitre[21]]=  $this->input->post('statut');
	                    $demandeData[$row][$dataTitre[22]]=  $data[5];
	                    $demandeData[$row][$dataTitre[23]]= "first_demand";
	                    $demandeData[$row][$dataTitre[24]]= $data[2];//nom
	                    $demandeData[$row][$dataTitre[25]]= $data[2];// prenom
	                    
	                    $demandeData[$row][$dataTitre[26]]= $data[17];//date_envoi_cheque_reglement";
	                    $demandeData[$row][$dataTitre[27]]= $data[18];//numero_cheque";
	                    $demandeData[$row][$dataTitre[28]]= $data[19];//date_verif_paiement_respo";
	                    $demandeData[$row][$dataTitre[29]]= $data[20];//numero_facture_MATPE";
	                    $demandeData[$row][$dataTitre[32]]= 1;//idDevise  = 1 si EURO
	                    
	                    //import aurelia
	                    $demandeData[$row][$dataTitre[30]]= "";//$data[21];// "ribUpload";
	                    $typePaiement ="PATIENT";
	                    if (strtoupper($data[14]) != "VIREMENT PATIENT"){
	                        $typePaiement = "TIER";
	                    }
	                    $demandeData[$row][$dataTitre[31]]=$typePaiement;// "typepaiement";
	                    //si date date_verif alors CHECKED 9
	                    if ($data[9] != ''  ){
	                        
	                       
	                        $date = str_replace('/', '-',$data[9]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        
	                        if ($newDate != false){
	                            $demandeData[$row][$dataTitre[17]]=$newDate;
	                            //$newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $demandeData[$row][$dataTitre[9]] = $newDate;
	                            $status= "CHECKED";
	                        }
	                        
	                    }
	                    
	                    //si date date_envoi alors PENDING_LABO 10
	                    if ($data[10] != ''  ){
	                        $date = str_replace('/', '-',$data[10]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        
	                        if ($newDate != false){
	                            $demandeData[$row][$dataTitre[17]]=$newDate;
	                            //$newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $demandeData[$row][$dataTitre[10]]= $newDate;
	                            $status= "PENDING_LABO";
	                            
	                        }
	                        
	                    }
	                    
	                    //si date date_valid_labo alors VALIDATE_LABO sinon REJECTED 11
	                    if ($data[11] != ''  ){
	                        
	                        $date = str_replace('/', '-',$data[11]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        if ($newDate != false){
	                            $demandeData[$row][$dataTitre[17]]=$newDate;
	                           // $newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $demandeData[$row][$dataTitre[11]]= $newDate;
	                            $status= "VALIDATED_LABO";
	                            
	                        }
	                        
	                    }
	                    //si date  date_paiement alors PAID 16
	                    if ($data[16] != ''  ){
	                        
	                        $date = str_replace('/', '-',$data[16]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        if ($newDate != false){
	                            $demandeData[$row][$dataTitre[17]]= $newDate;
	                           // $newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $demandeData[$row][$dataTitre[16]]=$newDate;
	                            $status= "PAID";
	                            
	                        }
	                        
	                    }
	                   
	                   
	                    if ($status1 =='REJECTED'){
	                        $demandeData[$row][$dataTitre[21]]= 'REJECTED';
	                        
	                    }else{
	                        $demandeData[$row][$dataTitre[21]]= $status;
	                    }
	                    
	                   
	                    
	                }// checkdoublon
	            }// row==0
	            $row++;
	            
	        }//while ..
	        if ($demandeData != null){
	            $insert = $this->demande->insertBatch($demandeData);
	            if($insert){
	                echo  utf8_encode("<p>Nombre de ligne importées  ").($row-1).": OK <br /></p>";
	                echo "<p>ID :   ".$insert.":  <br /></p>\n";
	                // rejetter ecrir dans log
	            }else{
	                echo  utf8_encode ("<p>Nombre de ligne importé  ").($row-1).": OK <br /></p>";
	                echo "<p>ID :   ".$insert.":  <br /></p>\n";
	            }
	        }
	        echo  utf8_encode("<p> Detail des lignes rejetées à voir dans le fichier : ").$filecsv."<br /></p>";
	        
	        
	        fclose($fichier_csv);
	        fclose($handle);
	    }// if (($handle
	}
	
	///update
	
	/**
	 * Modifier de données dans la base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function updateBdd() {
	    
	    //IMPORTATION
	    //Upload file impoert existent
	    $filename="";
	    if(isset($_FILES['importCSV']['name']) && !empty($_FILES['importCSV']['name'])){
	        $target_dir = "documents/upload";//"Justificatifs/upload";
	        $file_extension = pathinfo($_FILES["importCSV"]["name"], PATHINFO_EXTENSION);
	        
	        $filecsv = 'NonUpdate_'.pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME);
	        $filename = pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME) . "_" . $_POST["centreInvest"]. "_" . date("d-m-Y-his") . "." . $file_extension;
	        
	        $target_file =  "documents/upload" . $filename;
	        $target_file1 =  FCPATH.'documents/upload/' . $filename;
	        
	        // move_uploaded_file($_FILES["importCSV"]["tmp_name"], $target_file);
	        move_uploaded_file($_FILES["importCSV"]["tmp_name"],$target_file1.$filename );
	        
	    }
	    $csv =  $target_file1.$filename;
	    // echo $csv;
	    /** Suite à l'exécution du programme, on teste l'existance et la lisibilité du fichier
	     de transfert de données **/
	    if(!file_exists($csv) || !is_readable($csv)){
	        echo "Erreur fichier";
	    }
	    $row = 0;
	    if (($handle = fopen($csv, "r")) !== FALSE) {
	        
	        $filecsv =$filecsv."_" .$_POST["centreInvest"]. "_" . date("Ymdhis") . ".csv";
	        $fichier_csv = fopen("./log_import/".$filecsv, "w+"); // ouvrir le fichier log retour
	        
	        $demandeData =array();
	        $listId = array();
	        $i=0;
	        while (($data = fgetcsv($handle, null, ";")) !== FALSE) {
	            $num = count($data);
	            if ($row == 0){
	                
	            }else{
	                $noCentre =$data[0];
	                $noPatient = $data[1];
	                
	                $nature = $data[5];// fonction recherche nature // $nature = $this->nature->getById($demandeData[$cnt]['nature']);
	                $date = $data[4];
	                $visite = $data[3];
	                $cout = doubleval($data[7]);
	               // echo $cout;
	                // test doublon
	                echo  'select * from demandes where idEtude= '.$this->input->post('codeEtude').' and noCentre= '. $noCentre.' and noPatient=  '.$noPatient.' and nature_GESRP= '.  $nature.' and date=  '. $date.' and visite='. $visite.' and cout= '.$cout.'<br>';
	                
	                $this->db->select('demandes.id AS iddemande');
	                $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	                $this->db->from('demandes');
	                $this->db->where('demandes.idEtude', $this->input->post('codeEtude'));
	                $this->db->where('demandes.noCentre', $noCentre);
	                $this->db->where('demandes.noPatient', $noPatient);
	                $this->db->where('demandes.nature_GESRP',$nature);
	                $this->db->where('demandes.date', $date);
	                $this->db->where('demandes.visite', $visite);
	                $this->db->where('demandes.cout', $data[7]);
	                $query = $this->db->get();
	                $dateUpdate = $query->result();
	                $id=0;
	                foreach($dateUpdate as $info){
	                    $id= $info->iddemande;
	                }
	                
	                echo "//ID === ".$id .'<br>';
	               	  if ($id > 0){// update ligne
	                    
	                    $listId[] = $id;
	                   
	                   
	                    //si date date_verif alors CHECKED 9
	                    $date_verif ="";
	                    if ($data[9] != ''  ){
	                       $date = str_replace('/', '-',$data[9]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        
	                        if ($newDate != false){
	                            $date_traitement=$newDate;
	                            //$newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $date_verif = $newDate;
	                            $status= "CHECKED";
	                        }
	                        
	                    }
	                    
	                    //si date date_envoi alors PENDING_LABO 10
	                    $date_envoi="";
	                    if ($data[10] != ''  ){
	                        $date = str_replace('/', '-',$data[10]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        
	                        if ($newDate != false){
	                            $date_traitement=$newDate;
	                            //$newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $date_envoi= $newDate;
	                            $status= "PENDING_LABO";
	                            
	                        }
	                        
	                    }
	                    
	                    //si date date_valid_labo alors VALIDATE_LABO sinon REJECTED 11
	                    $date_valid_labo ="";
	                    if ($data[11] != ''  ){
	                        
	                        $date = str_replace('/', '-',$data[11]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        if ($newDate != false){
	                            $date_traitement=$newDate;
	                            // $newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $date_valid_labo = $newDate;
	                            $status= "VALIDATED_LABO";
	                            
	                        }
	                        
	                    }
	                    //si date  date_paiement alors PAID 16
	                    $date_paiement='';
	                    if ($data[16] != ''  ){
	                        
	                        $date = str_replace('/', '-',$data[16]);
	                        if(strtotime($date) == false){
	                            $newDate = "";
	                        }else{
	                            $newDate = date('Y-m-d H:i:s', strtotime($date));
	                        }
	                        if ($newDate != false){
	                            $date_traitement= $newDate;
	                            // $newDateString = date('Y-m-d H:i:s',strtotime(date_format($newDate,"d-m-Y H:i:s")));
	                            $date_paiement=$newDate;
	                            $status= "PAID";
	                            
	                        }
	                        
	                    }
	                    // update
	                    //update demande
	                   // $demandeData[$row][$dataTitre[21]]= $status;
	                   
	                    $this->db->query("UPDATE demandes set statut='".$status."' , date_verif='".$date_verif."' , date_envoi='".$date_envoi."' , date_valid_labo='".$date_valid_labo."' , date_paiement='".$date_paiement."' WHERE id ='".$id."'"."");
	              }// checkdoublon
	            }//row
	            $row++;
	        }//while ..
	        echo '<br>ID ===== numCentr ===== NoPatient ===== visite ===== nature ===== cout ===== date_veri ===== date_envoi ===== date_valid_labo ===== date_paiement ';
	       // if($listId){
	          
	             $this->db->select('demandes.id AS iddemande');
	             $this->db->select('demandes.noPatient AS noPatient');
	             $this->db->select('demandes.noCentre AS noCentre');
	             $this->db->select('demandes.date AS date');
	             $this->db->select('demandes.nature AS nature');
	             $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	             $this->db->select('demandes.dateReception AS dateReception');
	             $this->db->select('demandes.cout AS cout');
	             $this->db->select('demandes.date_verif AS date_verif');
	             $this->db->select('demandes.date_envoi AS date_envoi');
	             $this->db->select('demandes.date_valid_labo AS date_valid_labo');
	             $this->db->select('demandes.date_paiement AS date_paiement');
	             $this->db->from('demandes');
	             
	            
	             $this->db->where_in('demandes.id', $listId);
	             $this->db->order_by('demandes.id  DESC');
	             $query = $this->db->get();
	             $dmd = $query->result();
	             
	             
	             
	             foreach($dmd as $info){
	             
	                 echo '<BR>'.$info->iddemande.' ===== '.$info->noCentre.' ===== '.$info->noPatient.' ===== '.$info->date.' ===== '.$info->nature_GESRP.' ===== '.$info->cout.' ===== '.$info->dateReception.' ===== '.$info->date_verif.' ===== '.$info->date_envoi.' ===== '.$info->date_valid_labo.' ===== '.$info->date_paiement.'<br><br>';
	             }
	             
	           
	      //  }
	        fclose($fichier_csv);
	        fclose($handle);
	    }// if (($handle
	}
	
	///update
	/**
	 * Modifier de status dans la base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function updateStatus() {// satut=PAID
	    
	   
	    $filename="";
	    if(isset($_FILES['importCSV']['name']) && !empty($_FILES['importCSV']['name'])){
	        
	        $file_extension = pathinfo($_FILES["importCSV"]["name"], PATHINFO_EXTENSION);
	        $filecsv = 'LineUpdatedPAID_'.pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME);
	        
	        $filename = pathinfo($_FILES["importCSV"]["name"], PATHINFO_FILENAME) . "_updateStatusPAID_" . date("d-m-Y-his") . "." . $file_extension;
	        $target_file =  FCPATH.'documents/upload/' . $filename;
	        
	        move_uploaded_file($_FILES["importCSV"]["tmp_name"],$target_file );
	        
	    }
	    $csv =  $target_file;
	    // echo $csv;
	    /** Suite à l'exécution du programme, on teste l'existance et la lisibilité du fichier
	     de transfert de données **/
	    if(!file_exists($csv) || !is_readable($csv)){
	        echo "Erreur fichier";
	    }
	    $row = 0;
	    if (($handle = fopen($csv, "r")) !== FALSE) {
	        
	        $filecsv =$filecsv."_" . date("Ymdhis") . ".csv";
	        $fichier_csv = fopen("./log_import/".$filecsv, "w+"); // ouvrir le fichier log retour
	        
	        
	        
	        ///N° Demande	Code Etude	Initiales Patient	N° Patient	N° Centre	Date de la visite	Nature des dépenses	Montant (en euros TTC)	Date d'accord	Bénéficiaire	RIB	payerComment
	        $dataTitrecsv[0] = "N° Demande" ;
	        $dataTitrecsv[1] = "Code Etudee" ;
	        $dataTitrecsv[2] = "Initiales Patient" ;
	        $dataTitrecsv[3] = "N° Patient" ;
	        $dataTitrecsv[4] = "N° Centre" ;
	        $dataTitrecsv[5] = "Date de la visite" ;
	        $dataTitrecsv[6] = "Nature des dépenses" ;
	        $dataTitrecsv[7] = "Montant (en euros TTC)" ;
	        $dataTitrecsv[8] = "date accord" ;
	        $dataTitrecsv[9] = "Bénéficiaire" ;
	        $dataTitrecsv[10] = "RIB" ;
	        $dataTitrecsv[11] = "payerComment" ;
	       
	        fputcsv($fichier_csv,$dataTitrecsv, ";");
	        while (($data = fgetcsv($handle, null, ";")) !== FALSE) {
	            $num = count($data);
	            if ($row == 0){
	                
	            }else{
	                $id =$data[0];
	                $date = $data[5];
	                $cout = doubleval($data[7]);
	                
	                $payerComment = $data[11];
	                $status = "PAID";
	                
	                //si date  date_paiement alors PAID 5
	                
	                $date_paiement= new DateTime('now');
	                $resultNow  = $date_paiement->format('Y-m-d H:i:s');
	                
	                if ($data[8] != ''  ){
	                    
	                    $dates = str_replace('/', '-',$data[8]);
	                    if(strtotime($dates) == false){
	                        $newDate = "";
	                    }else{
	                        $newDate = date('Y-m-d H:i:s', strtotime($dates));
	                    }
	                    if ($newDate != false){
	                        $date_accord=$newDate;
	                        $status= "PAID";
	                        
	                    }
	                    
	                }
	                
	                $this->db->query("UPDATE demandes set statut='".$status."' , date='".$date."' , cout='".$cout."' , date_valid_labo='".$date_accord."' , payerComment='".$payerComment."' , date_paiement='".$resultNow."' WHERE id ='".$id."'"."");
	                fputcsv($fichier_csv,$data, ";");
	            }//row
	            $row++;
	        }//while ..
	       
	           echo  utf8_encode("<p>Nombre de ligne mises à jour  = ").($row-1).": OK <br /></p>";
	         echo  utf8_encode("<p> Detail des lignes mises à jour à voir dans le fichier : ").$filecsv."<br /></p>";
	         
	         fclose($fichier_csv);
	        fclose($handle);
	    }// if (($handle
	}
	/**
	 * Initialise de données dans la base de données
	 *  @author Elia
	 *  @version 1.1.4
	 */
	public function initBdd() {
	    // si l'admin de BBD est connecté
	    if (!$this->session->userdata('isUserLoggedIn')) {
	        redirect("users/login", 'refresh');
	    }
	    // si il a le role admin
	    if ($this->session->userdata('userRole') != "administrator") {
	        redirect("users/login", 'refresh');
	    }
	    // si il est de type admin BDD
	    if ($this->session->userdata('typeUser') != "A") {
	        redirect("users/login", 'refresh');
	    }
	    
	    $message = "Création des tables de la base de donnée suivantes :<br>";
	    /* Créeation de toutes les tables de la base de donnée et
	     *  Insertion des données de base :
	     *********  Compte Administrateur et Administrateur de la base de données
	     *********  Les natures de la dépense
	     *********  Les ipnature
	     *********  Les barèmes de kilomètrage par année (2020 année en cours)
	     **/
	    
	    /*--
	     -- Structure de la table `audit_trail`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `audit_trail`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `audit_trail` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `id_user` int(12) NOT NULL,
          `id_demande` int(12) NOT NULL,
          `mail` varchar(100) NOT NULL,
          `pseudo` varchar(250) NOT NULL,
          `nom` varchar(250) NOT NULL,
          `prenom` varchar(250) NOT NULL,
          `action` varchar(200) NOT NULL,
          `date_modif` datetime NOT NULL,
          `role` varchar(250) NOT NULL,
          `ip` varchar(200) NOT NULL,
          `description` text NOT NULL,
          `verificatorComment` text NOT NULL,
          `validatorLaboComment` text NOT NULL,
          `validatorComment` text NOT NULL,
          `payerComment` text NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=818 DEFAULT CHARSET=utf8;
        ');
	    $message .=  "Création de la table `audit_trail`==> OK <br>";
	    
	    
	    // echo "Création de la table `audit_trail`==> OK <br>";
	    /*--
	     -- Structure de la table `baremekm`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `baremekm`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `baremekm` (
	        `id` int(11) NOT NULL,
	        `3CV_5000` decimal(10,4) NOT NULL,
	        `3CV_F20000` decimal(10,4) NOT NULL,
	        `3CV_P20000` decimal(10,4) NOT NULL,
	        `3CV_A20000` decimal(10,4) NOT NULL,
	        `4CV_5000` decimal(10,4) NOT NULL,
	        `4CV_F20000` decimal(10,4) NOT NULL,
	        `4CV_P20000` decimal(10,4) NOT NULL,
	        `4CV_A20000` decimal(10,4) NOT NULL,
	        `5CV_5000` decimal(10,4) NOT NULL,
	        `5CV_F20000` decimal(10,4) NOT NULL,
	        `5CV_P20000` decimal(10,4) NOT NULL,
	        `5CV_A20000` decimal(10,4) NOT NULL,
	        `6CV_5000` decimal(10,4) NOT NULL,
	        `6CV_F20000` decimal(10,4) NOT NULL,
	        `6CV_P20000` decimal(10,4) NOT NULL,
	        `6CV_A20000` decimal(10,4) NOT NULL,
	        `7CV_5000` decimal(10,4) NOT NULL,
	        `7CV_F20000` decimal(10,4) NOT NULL,
	        `7CV_P20000` decimal(10,4) NOT NULL,
	        `7CV_A20000` decimal(10,4) NOT NULL,
	        `ANNEE` int(11) NOT NULL
	        ) ENGINE=MyISAM DEFAULT CHARSET=utf8;
	     ');
	    $message .=  "Création de la table `baremekm`==> OK <br>";
	    
	    //echo "Création de la table `baremekm`==> OK <br>";
	    
	    /*--
	     -- Déchargement des données de la table `baremekm` 2020
	     --*/
	    
	    
	    $this->db->query("INSERT INTO `baremekm` VALUES(1, '0.4560', '0.2730', '915.0000', '0.3180', '0.5230', '0.2940', '1147.0000', '0.3520', '0.5480', '0.3080', '1200.0000', '0.3680', '0.5740', '0.3230', '1256.0000', '0.3860', '0.6010', '0.3400', '1301.0000', '0.4050', 2020)");
	    $status_msg = array('msg' => "Insertion des barème kilomètrique 2020 dans la table `baremekm`==> OK <br>");
	    $this->session->set_flashdata('status_msg', $status_msg);
	    //echo "Insertion des barème kilomètrique 2020 dans la table `baremekm`==> OK <br>";
	    /*--
	     -- Structure de la table `ci_sessions`
	     --
	     */
	    
	    $this->db->query('DROP TABLE IF EXISTS `ci_sessions`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `ci_sessions` (
	        `id` varchar(128) NOT NULL,
	        `ip_address` varchar(45) NOT NULL,
	        `timestamp` int(10) UNSIGNED NOT NULL DEFAULT 0,
	        `data` blob NOT NULL,
	        PRIMARY KEY (`id`),
	        KEY `ci_sessions_timestamp` (`timestamp`)
	        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
	       ');
	    $message .=  "Création de la table `ci_sessions`==> OK <br>";
	    
	    
	    //echo "Création de la table `ci_sessions`==> OK <br>";
	    /*--
	     -- Structure de la table `demandes`
	     --*/
	    
	    $this->db->query('DROP TABLE IF EXISTS `demandes`');
	    $this->db->query("CREATE TABLE IF NOT EXISTS `demandes` (
	        `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	        `idEtude` int(11) DEFAULT NULL,
	        `noCentre` varchar(25) NOT NULL,
	        `noPatient` varchar(25) NOT NULL,
	        `initialesPatient` varchar(5) NOT NULL,
	        `nom` varchar(255) DEFAULT NULL,
	        `prenom` varchar(255) DEFAULT NULL,
	        `visite` varchar(255) DEFAULT NULL,
	        `date` varchar(256) DEFAULT NULL,
	        `dateReception` varchar(256) NOT NULL,
	        `dateTreatment` varchar(256) DEFAULT NULL,
	        `dateTreatment2` datetime NOT NULL,
	        `nature` varchar(200) DEFAULT NULL,
	        `nature_GESRP` varchar(200) DEFAULT NULL,
	        `nb_cv` varchar(256) NOT NULL,
	        `lieu_depart` varchar(256) NOT NULL,
	        `lieu_arrivee` varchar(256) NOT NULL,
	        `carte_grise` varchar(256) NOT NULL,
	        `distance_trajet` varchar(256) NOT NULL,
	        `cout` decimal(10,2) DEFAULT NULL,
	        `justificatif` varchar(255) DEFAULT NULL,
	        `typePaiement` enum('PATIENT','TIER') NOT NULL,
	        `paymentMethod` varchar(256) NOT NULL,
	        `adressePaiement` varchar(255) NOT NULL,
	        `emailPaiement` varchar(50) NOT NULL,
	        `telephonePaiement` varchar(256) DEFAULT NULL,
	        `statusRib` varchar(256) NOT NULL,
	        `ribPaiement` varchar(50) NOT NULL,
	        `ribUpload` varchar(256) NOT NULL,
	        `chequeNumber` varchar(256) NOT NULL,
	        `ibanPaiement` varchar(256) NOT NULL,
	        `nomPaiement` varchar(256) NOT NULL,
	        `verificatorComment` text NOT NULL,
	        `validatorComment` text NOT NULL,
	        `validatorLaboComment` text NOT NULL,
	        `payerComment` text NOT NULL,
	        `date_verif` DATETIME NOT NULL,
	        `date_valid` DATETIME NOT NULL,
	        `date_envoi` DATETIME NOT NULL,
	        `date_valid_labo` DATETIME NOT NULL,
	        `date_paiement` DATETIME NOT NULL,
	        `date_refus` DATETIME NOT NULL,
	        `laboStatus` varchar(20) NOT NULL,
	        `statut` enum('NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED') NOT NULL DEFAULT 'NEW',
	        `adressePatient` varchar(250) DEFAULT NULL,
	        `adresseTier` varchar(250) DEFAULT NULL,
	        `ruePatient` varchar(250) NOT NULL,
	        `immeublePatient` varchar(250) NOT NULL,
	        `zipPatient` varchar(250) NOT NULL,
	        `villePatient` varchar(250) NOT NULL,
	        `paysPatient` varchar(250) NOT NULL,
	        `rueTiers` varchar(250) NOT NULL,
	        `immeubleTiers` varchar(250) NOT NULL,
	        `zipTiers` varchar(250) NOT NULL,
	        `villeTiers` varchar(250) NOT NULL,
	        `paysTiers` varchar(250) NOT NULL,
	        `id_user` int(11) DEFAULT NULL,
	        `id_visite` int(11) NOT NULL,
	        `correction` enum('0','1','2','3','4') NOT NULL DEFAULT '0',
	        `id_patient` int(11) NOT NULL,
            `date_envoi_cheque_reglement` DATETIME  NULL,
             `numero_cheque` varchar(250)  NULL,
             `date_verif_paiement_respo` DATETIME  NULL,
              `numero_facture_MATPE` varchar(250)  NULL,
	        PRIMARY KEY (`id`)
	        ) ENGINE=InnoDB AUTO_INCREMENT=602 DEFAULT CHARSET=utf8;");
  
	    $this->db->query("ALTER TABLE `demandes` AUTO_INCREMENT = 1");
	    $message .=  "Création de la table `demandes`==> OK <br>";
	   
	    
	    
	    //echo "Création de la table `demandes`==> OK <br>";
	    
	    /*--
	     -- Structure de la table `etudes`
	     --*/
	    
	    $this->db->query('DROP TABLE IF EXISTS `etudes`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `etudes` (
	                `id` int(11) NOT NULL AUTO_INCREMENT,
	                `code` varchar(255) NOT NULL,
                    `nomEtude` VARCHAR(255) NOT NULL,
	                `labo` varchar(256) NOT NULL,
	                `laboEmail` varchar(256) NOT NULL,
	                `description` varchar(255) NOT NULL,
	                PRIMARY KEY (`id`)
	                ) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8;
	        
	      ');
	    $this->db->query("ALTER TABLE `etudes` AUTO_INCREMENT = 1");
	    $message .=  "Création de la table `etudes`==> OK <br>";
	    
	    
	    //echo "Création de la table `etudes`==> OK <br>";
	    /*--
	     -- Structure de la table `historique_relance`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `historique_relance`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `historique_relance` (
	                    `id` int(11) NOT NULL AUTO_INCREMENT,
	                    `id_demande` int(11) NOT NULL,
	                    `date_relance` datetime NOT NULL,
	                    PRIMARY KEY (`id`)
	                    ) ENGINE=MyISAM AUTO_INCREMENT=41 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
            ');
	    $message .=  "Création de la table `historique_relance`==> OK <br>";
	    
	    //echo "Création de la table `historique_relance`==> OK <br>";
	    /*--
	     -- Structure de la table `ip2nation`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `ip2nation`');
	    $this->db->query("CREATE TABLE IF NOT EXISTS `ip2nation` (
                    `ip` int(11) UNSIGNED NOT NULL DEFAULT 0,
                     `country` char(2) NOT NULL DEFAULT ''
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
	      ");
	    $message .=  "Création de la table `ip2nation`==> OK <br>";
	    //echo "Création de la table `ip2nation`==> OK <br>";
	    /*--
	     -- Déchargement des données de la table `ip2nation`
	     --*/
	    $this->db->query("INSERT INTO `ip2nation` VALUES(0, 'us')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(687865856, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(689963008, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691011584, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691617792, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691621888, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691625984, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691630080, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691631104, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691632128, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691633152, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691634176, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691650560, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691666944, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691732480, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691798016, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691863552, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(691994624, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692011008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692027392, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692035584, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692043776, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692060160, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692191232, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692207616, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692240384, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692256768, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692273152, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692289536, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692305920, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692322304, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692453376, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692486144, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692518912, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692551680, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692584448, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692600832, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692609024, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692617216, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692625408, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692641792, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692649984, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692658176, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692666368, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692674560, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692682752, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692690944, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692707328, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692715520, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692719616, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692723712, 'td')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692727808, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692731904, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692736000, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692740096, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692744192, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692748288, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692752384, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692756480, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692760576, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692768768, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692772864, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692776960, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692781056, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692785152, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692789248, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692793344, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692797440, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692801536, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692805632, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692809728, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692813824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692817920, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692822016, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692826112, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692830208, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692834304, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692838400, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692842496, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692846592, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692848640, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692850688, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692852736, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692854784, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692856832, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692858880, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692860928, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692862976, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692869120, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692871168, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692877312, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692879360, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692881408, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692883456, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692885504, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692887552, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692889600, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692891648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692893696, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692895744, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692897792, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692905984, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692908032, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692910080, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692912128, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692914176, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692916224, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692918272, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692920320, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692922368, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692924416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692928512, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692930560, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692932608, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692934656, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692936704, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692940800, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692942848, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692944896, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692946944, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692948992, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692951040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692953088, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692955136, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692957184, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692959232, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692961280, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692963328, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692965376, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692967424, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692968448, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692969472, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692971520, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692973568, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692975616, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692977664, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692978688, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692979712, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692981760, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692982784, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692983808, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692984832, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692987904, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692988928, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692989952, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692992000, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692993024, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692994048, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692995072, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692996096, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692997120, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692998144, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(692999168, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693000192, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693001216, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693002240, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693003264, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693004288, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693005312, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693006336, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693007360, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693008384, 'cf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693009408, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693010432, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693011456, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693012480, 'tg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693013504, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693014528, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693015552, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693016576, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693017600, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693018624, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693019648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693020672, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693021696, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693022720, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693023744, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693026816, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693028864, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693029888, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693030912, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693031936, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693032960, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693033984, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693035008, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693036032, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693038080, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693039104, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693040128, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693041152, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693042176, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693043200, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693044224, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693045248, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693046272, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693047296, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693049344, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693050368, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693051392, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693052416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693054464, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693055488, 'gq')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693056512, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693057536, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693058560, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693059584, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693060608, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693061632, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693064704, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693065728, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693066752, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693067776, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693068800, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693069824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693071872, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693072896, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693073920, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693074944, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693075968, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693076992, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693078016, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693079040, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693080064, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693081088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693082112, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693083136, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693086208, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693087232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693088256, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693089280, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693090304, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693091328, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693092352, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693093376, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693094400, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693095424, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693096448, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693097472, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693098496, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693099520, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693100544, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693101568, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693102592, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693103616, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693104640, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693105664, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693106688, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693107712, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693239808, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693370880, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693403648, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693411840, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693420032, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693428224, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693436416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693477376, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693485568, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693493760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693501952, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693510144, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693518336, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693534720, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693542912, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693551104, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693559296, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693567488, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693575680, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693583872, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693592064, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693600256, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693608448, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693616640, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693633024, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693698560, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693829632, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693895168, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693927936, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693960704, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(693993472, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(694026240, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(694091776, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(694157312, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(695205888, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696254464, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291742208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696516608, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696778752, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696844288, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696909824, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696918016, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696926208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696928256, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696930304, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696932352, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696933376, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696934400, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696942592, 'mr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696950784, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696958976, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696963072, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696967168, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696971264, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696975360, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(696991744, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(697008128, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(697040896, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(697303040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(697827328, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(697958400, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(698023936, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(698056704, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(698089472, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(698220544, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(698351616, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699400192, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699465728, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699531264, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699662336, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699793408, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699858944, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699924480, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(699990016, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700055552, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700121088, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700186624, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700203008, 'mr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700219392, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700235776, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700252160, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700260352, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700268544, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700276736, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700284928, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700301312, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700309504, 'dj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700317696, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700325888, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700334080, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700335104, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700336128, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700337152, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700338176, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700339200, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700340224, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700341248, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700342272, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700350464, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700358656, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700366848, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700375040, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700376064, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700377088, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700378112, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700379136, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700380160, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700381184, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700382208, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700383232, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700399616, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700400640, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700401664, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700402688, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700403712, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700404736, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700405760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700406784, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700407808, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700408832, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700409856, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700410880, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700412928, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700413952, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700414976, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700432384, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700434432, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700436480, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700437504, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700438528, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700439552, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700440576, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700442624, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700444672, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700446720, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700447744, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700448768, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700710912, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700776448, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700841984, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700907520, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(700973056, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701104128, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701112320, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701120512, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701145088, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701153280, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701161472, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701169664, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701186048, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701202432, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701210624, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701214720, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701218816, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701222912, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701227008, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701231104, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701235200, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701243392, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701251584, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701259776, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701267968, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701276160, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701284352, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701292544, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701300736, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701308928, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701317120, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701325312, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701333504, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701341696, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701349888, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701358080, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701366272, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701374464, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701382656, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701390848, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701399040, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701407232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701423616, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701431808, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701440000, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701448192, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701464576, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701472768, 'tg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701480960, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701489152, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701490176, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701491200, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701492224, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701493248, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701495296, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701496320, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701497344, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701513728, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701530112, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701546496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701562880, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701579264, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701612032, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701628416, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701644800, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701661184, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701677568, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701693952, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701702144, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701710336, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701718528, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701726720, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701743104, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701759488, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701792256, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701825024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701857792, 're')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701890560, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701923328, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701956096, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701992960, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(701997056, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702001152, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702005248, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702009344, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702013440, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702015488, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702017536, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702018560, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702019584, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702020608, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702021632, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702029824, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702038016, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702046208, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702054400, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702058496, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702062592, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702070784, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702074880, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702076928, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702078976, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702080000, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702081024, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702082048, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702087168, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702119936, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702128128, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702136320, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702137344, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702138368, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702139392, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702140416, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702141440, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702142464, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702143488, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702144512, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702146560, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702148608, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702150656, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702152704, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702169088, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702185472, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702201856, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702218240, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702234624, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702251008, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702283776, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702287872, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702291968, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702296064, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702300160, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702308352, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702312448, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702316544, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702320640, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702324736, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702328832, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702332928, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702337024, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702341120, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702349312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702353408, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702357504, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702365696, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702369792, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702373888, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702377984, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702382080, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702386176, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702390272, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702394368, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702398464, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702402560, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702410752, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702414848, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702416896, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702418944, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702420992, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702423040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702425088, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702427136, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702429184, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702431232, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702433280, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702434304, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702435328, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702437376, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702439424, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702441472, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702443520, 'gq')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702445568, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702447616, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702449664, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702451712, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702453760, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702455808, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702457856, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702459904, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702461952, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702464000, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702465024, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702466048, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702467072, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702468096, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702469120, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702470144, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702471168, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702474240, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702475264, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702476288, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702477312, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702478336, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702481408, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702482432, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702484480, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702485504, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702486528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702487552, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702488576, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702490624, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702491648, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702492672, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702493696, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702494720, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702495744, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702496768, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702497792, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702498816, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702499840, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702500864, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702501888, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702502912, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702503936, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702504960, 'mr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702505984, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702507008, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702508032, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702509056, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702510080, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702511104, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702512128, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702513152, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702514176, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702515200, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702516224, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702517248, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702518272, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702519296, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702520320, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702521344, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702522368, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702523392, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702524416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702525440, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702526464, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702527488, 'cf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702528512, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702529536, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702530560, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702531584, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702532608, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702533632, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702534656, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702535680, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702536704, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702537728, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702538752, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702539776, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702540800, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702541824, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702542848, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702543872, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702544896, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(702545920, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703070208, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703594496, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703725568, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703727616, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703728640, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703733760, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703735808, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703737856, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703746048, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703747072, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703748096, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703749120, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703750144, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703754240, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703755264, 'yt')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703756288, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703757312, 're')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703758336, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703759360, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703760384, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703761408, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703762432, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703764480, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703766528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703770624, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703774720, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703791104, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703856640, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(703987712, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704118784, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704380928, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1040728064, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1041784832, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1044652032, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1044701184, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1047658496, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1047863296, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1049034752, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1049296896, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1049378816, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1051533312, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1052852224, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1052876800, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1055924224, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1055940608, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1056014336, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1056669696, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1077506048, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1107820544, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1108492288, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1161773056, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1162027008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1306263552, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1346920448, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1347133440, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1347895296, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1347945472, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1347947520, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1357955072, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1358299136, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1358430208, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1358446592, 'tg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1358512128, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1358569472, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1359216640, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1359609856, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1360355328, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1360879616, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1364975616, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1371537408, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1384120320, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1384218624, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1385644032, 'mr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1388937216, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1401886720, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1411645440, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1422745600, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1424556032, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1476354048, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1767899136, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1768947712, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1769996288, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1772093440, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1772617728, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1773142016, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1773404160, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1773666304, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1774190592, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1775239168, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1776680960, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1776812032, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1776877568, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1776943104, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777008640, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777041408, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777045504, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777049600, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777053696, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777057792, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777061888, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777063936, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777065984, 'gq')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777070080, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777074176, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777205248, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1777336320, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2308833280, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2312503296, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2335506432, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2407530496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2409627648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2453667840, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2458714112, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2461401088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2464546816, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2473459712, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2557083648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583691264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583695360, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583697408, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583699456, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583707648, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583724032, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583728128, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583730176, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583732224, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583736320, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2583740416, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587951104, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587952128, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587953152, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587954176, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587955200, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587959296, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587961344, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587962368, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587964416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587965440, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587966464, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587967488, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587975680, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2587983872, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588016640, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588033024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588037120, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588038144, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588039168, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588041216, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588042240, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588043264, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588044288, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588046336, 'td')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588047360, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588049408, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588053504, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588057600, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588061696, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588070912, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588071936, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588072960, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588073984, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588075008, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588076032, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588078080, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588080128, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588082176, 're')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588147712, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588164096, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588196864, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588213248, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588278784, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588295168, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588303360, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588311552, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588344320, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2588934144, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2610888704, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2615672832, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2617769984, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2691891200, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2696216576, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2742616064, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2747465728, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2757230592, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2761031680, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2761621504, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2768437248, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2768764928, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2769879040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2777612288, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2779054080, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2780037120, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2783379456, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2783510528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2790588416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2823553024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2823815168, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2824404992, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2826960896, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2827878400, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2828730368, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2829320192, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2829516800, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2829844480, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2832072704, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2832269312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2843803648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(2848587776, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3223390720, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3224003328, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3224435968, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3224692736, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3225717248, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3225873664, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3226635776, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3226792960, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227401472, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227439616, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227447296, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227448832, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227517184, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227534336, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227558912, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227562240, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227574272, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227779328, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227880960, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3227912448, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3228430848, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3230005760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3230152448, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3231563264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3233588224, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3233630976, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3233647360, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3236429312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3237319680, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3237726720, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3239307264, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3240727040, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3244228608, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245086464, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245087744, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245135360, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245145088, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245163008, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3245238272, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250325248, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250388992, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250421760, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250716928, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250724864, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250733056, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250749440, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3250757632, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3252541952, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3252879360, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3252912128, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3255230464, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3255386112, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3255390720, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3259981824, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3268198400, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3273150464, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3273179136, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3274168832, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3274375168, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3282493440, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3284811776, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3286935552, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3286939904, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3286957056, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3287687168, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288334336, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288399872, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288400896, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288401664, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288401920, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288403712, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288403968, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288406528, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288407040, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288408064, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288413184, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288414208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288418048, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288418816, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288423424, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288425728, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288429312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288430080, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288430336, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288430592, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288432640, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288433408, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288433920, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288434944, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288436480, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288436736, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288444928, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288449024, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288465920, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288466176, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288467456, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288469504, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288485888, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288489984, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288514560, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288534528, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288545536, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288545792, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288546304, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288547328, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288553984, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288554496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288555008, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288555520, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288557824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288558336, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288558848, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288559104, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288568832, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288570368, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288577024, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288588288, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288614656, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288616960, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288617216, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288661760, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288662016, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288727552, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288727808, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288753920, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288758272, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288758528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288774912, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288775168, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288777728, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288778240, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288778496, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288778752, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288779008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288779264, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288779776, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288781824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288782592, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288784128, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288787968, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288788224, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288792832, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3288793088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289005056, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289005312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289014528, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289014784, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289015296, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289015552, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289020160, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289020416, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289020672, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289024768, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289025024, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289026048, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289027328, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289027840, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289041408, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289041664, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289044992, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289047040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289048064, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289048320, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289048832, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289049088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289053952, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289055232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289071104, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289071616, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289074432, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289074688, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289077760, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289078272, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289078528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289081856, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289082112, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289086976, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289087232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289102336, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289103360, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289123328, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289123584, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289123840, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289124864, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289153536, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289169920, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289186560, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289229312, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289229824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289333760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289645056, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289653248, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289661440, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289677824, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289710592, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289777408, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289777664, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289777920, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289778176, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289779200, 'gw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289780224, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289788416, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289792512, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289809408, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289809664, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289809920, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289812992, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3289817088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290120192, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290128384, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290136576, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290169344, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290171136, 'sz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290171392, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290171904, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290172160, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290172416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290185728, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290226688, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290230784, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290234880, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290243072, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290245120, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290246144, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290247168, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290249216, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290259456, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290267648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290275840, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290284032, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290288128, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290292224, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290296320, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290460160, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290480640, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290482688, 'cf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290484736, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290488832, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290489344, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290489856, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290490368, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290492928, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290497024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290980352, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290988544, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290992640, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3290996736, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291021312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291029504, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291045888, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291078656, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291103232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291168768, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291176960, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291185152, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291201536, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291201792, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291202048, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291202304, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291202560, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291202816, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291203072, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291203328, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291203584, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291203840, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291204096, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291204352, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291204864, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291205120, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291205632, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291206144, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291206400, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291206912, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291207168, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291207424, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291207680, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291207936, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291208448, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291208704, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291208960, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291209216, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291209472, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291209728, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291209984, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291210240, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291210496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291210752, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291211008, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291211264, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291211520, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291211776, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291212288, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291212544, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291212800, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291213056, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291213312, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291213568, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291213824, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291214080, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291214336, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291214592, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291214848, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291215104, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291215616, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291215872, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291216128, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291216640, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291217920, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291230208, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291234304, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291242496, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291250688, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291258880, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291262976, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291267072, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291279360, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291283456, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291287552, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291291648, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291295744, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291299840, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291316224, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291324416, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291325440, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291326464, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291330560, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291331584, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291332608, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291348992, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291353088, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291353344, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291353600, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291354112, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291354368, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291354624, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291354880, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291355136, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291355392, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291355648, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291355904, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291356160, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291356416, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291356672, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291357184, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291365376, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291367424, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291369472, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291373568, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291377664, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291378688, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291379712, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291380736, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291381760, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291383808, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291385856, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291386880, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291387904, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291388928, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291389952, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291397120, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291398144, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291406336, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291408384, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291410432, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291412480, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291414528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291439104, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291447296, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3291480064, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3292004352, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3292397568, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3300917248, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3300925440, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3300933632, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3300982784, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301179392, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301441536, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301445632, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301453824, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301457920, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301462016, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301466112, 'er')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301470208, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301474304, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301507328, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301507584, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301507840, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301508608, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301511168, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301513216, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301515264, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301523456, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301539840, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301556224, 'dj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301560320, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301568512, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301570560, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301572608, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301605376, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301621760, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301632000, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301634048, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301636096, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301637120, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301638144, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301703680, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301834752, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301900288, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301904384, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301908480, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301912576, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301949440, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3301965824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302490112, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302490624, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302491136, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302492160, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302494208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302498304, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302506496, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302525952, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302526976, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302529024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302530048, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302531072, 'cf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302531328, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302531584, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302531840, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302532096, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302533120, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302533632, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302533888, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302534144, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302535168, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302536192, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302537216, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302538240, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302539264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302540288, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302540800, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302541312, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302544384, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302548480, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302548992, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302549504, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302550016, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302550528, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302551040, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302551552, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302552064, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302552576, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302552832, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302553088, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302553344, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302553600, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302554112, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302554368, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302554624, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302554880, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302555136, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302555392, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302555648, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302621184, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302752256, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302760448, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302768640, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302776832, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302801408, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302805504, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302809600, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302817792, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302883328, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302948864, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302949120, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302949376, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302949632, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302949888, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302950144, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302950656, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302950912, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302951424, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302951680, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302951936, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302952192, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302952448, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302952960, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302953472, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302953728, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302953984, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302954240, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302954496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302955008, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302955264, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302955520, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302955776, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302956032, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302956544, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302957056, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3302957312, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3304062976, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3304456192, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3304521728, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3304587264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3305111552, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3307208704, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3309305856, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3312451584, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3312975872, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3313500160, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3313762304, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314024448, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314286592, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314548736, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314810880, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314827264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314829312, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314831360, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314833408, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314835456, 'tg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314843648, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314860032, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314868224, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314876416, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314892800, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314909184, 'td')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314910208, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314911232, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314912256, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314913280, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314914304, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314915328, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314916352, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314917376, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314918400, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314919424, 'gq')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314920448, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314921472, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314922496, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314923520, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314924544, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314925568, 'gn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3314941952, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315073024, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315138560, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315204096, 'et')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315269632, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315286016, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315294208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315302400, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315318784, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315322880, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315326976, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315331072, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315333120, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315351552, 'et')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315367936, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315384320, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315400704, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315417088, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315425280, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315433472, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315449856, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315450880, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315451904, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315452928, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315453952, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315454976, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315456000, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315457024, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315458048, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315459072, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315460096, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315461120, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315462144, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315463168, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315464192, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315465216, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315466240, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315482624, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315499008, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315515392, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315531776, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315539968, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315548160, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315552256, 'gw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315556352, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315560448, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315564544, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315568640, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315572736, 'st')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315580928, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315589120, 'cm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3315597312, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3316121600, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3316645888, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317170176, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317301248, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317432320, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317497856, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317530624, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317547008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317563392, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3317694464, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318218752, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318743040, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318874112, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318939648, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318947840, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318956032, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318964224, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318972416, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3318988800, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319005184, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319136256, 'ne')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319152640, 'gq')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319156736, 'gw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319160832, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319164928, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319166976, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319169024, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319201792, 'sl')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319234560, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319242752, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319250944, 'mg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319255040, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319257088, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319258112, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319259136, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319263232, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319267328, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319398400, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319529472, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319537664, 'mw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319545856, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319554048, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319562240, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319570432, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319578624, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319595008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319611392, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319619584, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319627776, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319635968, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319644160, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319652352, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319660544, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3319791616, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320053760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320184832, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320250368, 'mr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320258560, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320266752, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320283136, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320285184, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320287232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320289280, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320291328, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320295424, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320297472, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320299520, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320300544, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320301568, 'so')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320302592, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320303616, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320304640, 'zw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320305664, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320306688, 'lr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320307712, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320308736, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320309760, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320310784, 'ss')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320311808, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320312832, 'zm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320313856, 'bi')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320314880, 'cd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320315904, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320381440, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320446976, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320451072, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320455168, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320463360, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320479744, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320500224, 'bw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320502272, 'bj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320504320, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320505344, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320506368, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320507392, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320508416, 'sc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320509440, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320510464, 'ly')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320511488, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320512512, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320578048, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320643584, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320709120, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320774656, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320791040, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320807424, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320823808, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320840192, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320905728, 'dj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320938496, 'ao')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320971264, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320979456, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3320995840, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321004032, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321008128, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321012224, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321016320, 'cf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321018368, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321020416, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321022464, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321024512, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321028608, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321032704, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321036800, 'rw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321069568, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321102336, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321167872, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321233408, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321298944, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321364480, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321430016, 'mz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321495552, 'tz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321561088, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321593856, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321626624, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321692160, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321708544, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321724928, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321757696, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321790464, 'ls')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321806848, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321823232, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321839616, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321856000, 'cv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321860096, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321864192, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321868288, 'cg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321872384, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321876480, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321880576, 'km')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321884672, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321885696, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321886720, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3321887744, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325427968, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325431552, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325444096, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325448960, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325451008, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325452800, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325463808, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325467136, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325469952, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325471232, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325472000, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325474560, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325479424, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325483776, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325484800, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325485312, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325486848, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325487616, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3325490944, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3356493824, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3397058560, 'mu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3423371264, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3428299520, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3432517120, 'na')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3437961216, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3449769728, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3470755840, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3519741952, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3520356352, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3556802560, 'sd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3557613568, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3558252544, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3559997440, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3560210432, 'bf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3560718336, 'gm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3562389504, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3562561536, 'ug')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3563061248, 'gh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3563339776, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3563560960, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3564822528, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3570991104, 'ma')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3577167872, 'et')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3582148608, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3582484480, 'ci')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583197184, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583401984, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583418368, 'tn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583524864, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583647744, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583655936, 'sn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3583942656, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3585318912, 'dz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3585466368, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3586203648, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3587489792, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3589734400, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3590291456, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3639390208, 'za')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3641593856, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3642023936, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3642060800, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3644063744, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3644874752, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3645718528, 'ga')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3648323584, 'ng')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3649765376, 'eg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3651833856, 'ml')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(3653734400, 'ke')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16777216, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16777472, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16778240, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16779264, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16781312, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16785408, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16793600, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16809984, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16842752, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16843008, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16843264, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16859136, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16875520, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16908288, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16909056, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16909312, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16941056, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(16973824, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17039360, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17039616, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17072128, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17104896, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17170432, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17301504, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17367040, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17432576, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17435136, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17435392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17465344, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17498112, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17563648, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(17825792, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18087936, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18153472, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18219008, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18350080, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18874368, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(18939904, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19005440, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19136512, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19202048, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19267584, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19398656, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19726336, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19791872, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(19922944, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(20185088, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(20447232, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(20971520, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(21102592, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(21233664, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(21495808, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(22020096, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(23068672, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(24117248, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(24379392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(24641536, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(27262976, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(28311552, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(28442624, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(28540928, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(28573696, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(28966912, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(29097984, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(29884416, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(29949952, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(30015488, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(30408704, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234881024, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234883072, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234884096, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234885120, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234889216, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234913792, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234946560, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234947584, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234950656, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234951680, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234954752, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(234979328, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(235012096, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(235077632, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(235143168, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(235405312, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(235929600, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(236978176, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241172480, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241434624, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241500160, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241565696, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241598464, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241599488, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241600512, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241602560, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241604608, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241605632, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241614848, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241623040, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241627136, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(241631232, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243269632, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243270656, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243271680, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243272704, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243273728, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243277824, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243286016, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243302400, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243400704, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243531776, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243662848, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243793920, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243859456, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243916800, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243924992, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(243990528, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(244318208, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(245366784, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247472128, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247479296, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247480320, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247482368, 'pg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247483392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247484416, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247488512, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247496704, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247504896, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247513088, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247529472, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247595008, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247726080, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247857152, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(247988224, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(248250368, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(248381440, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(248446976, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(248512512, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(249561088, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452984832, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452985856, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452986880, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452987904, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452988928, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(452997120, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453001216, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453009408, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453050368, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453115904, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453246976, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(453509120, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455081984, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455213056, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455245824, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455258112, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455262208, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455270400, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455272448, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455274496, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455278592, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(455344128, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456130560, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456261632, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456262656, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456263680, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456264704, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456265728, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456269824, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456271872, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456273920, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456286208, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456294400, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456327168, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456523776, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456540160, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456542208, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456544256, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456548352, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456554496, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456555520, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456556544, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456562688, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456564736, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456572928, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456589312, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(456654848, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(457179136, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(458227712, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459282432, 'tk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459284480, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459292672, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459293696, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459297792, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459300864, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459309056, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459325440, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459333632, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459341824, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459407360, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459456512, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459460608, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459472896, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459505664, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459538432, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459540480, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459541504, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459542528, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459545600, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459548672, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459550720, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459554816, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459571200, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459735040, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459800576, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459866112, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459931648, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459964416, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459980800, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459983872, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459984896, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459986944, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459988992, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(459997184, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460062720, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460128256, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460136448, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460144640, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460152832, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460154880, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460155904, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460156928, 'kh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460158976, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460161024, 'mo')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460193792, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460210176, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460214272, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460218368, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460224512, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460226560, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460259328, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460261376, 'kh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460262400, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460263424, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460267520, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460275712, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460278784, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460279808, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460283904, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460292096, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460300288, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460312576, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460320768, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460324864, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460341248, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460343296, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460344320, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460345344, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460349440, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460351488, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460357632, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460423168, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460439552, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460451840, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460453888, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460454912, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460455936, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460488704, 'mv')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460505088, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460521472, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460554240, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460587008, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460591104, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460593152, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460595200, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460596224, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460598272, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460599296, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460601344, 'af')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460602368, 'kh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460603392, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460718080, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460722176, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460726272, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460734464, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460865536, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460931072, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460933120, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460935168, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460937216, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460938240, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460939264, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460940288, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460941312, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460942336, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460943360, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460945408, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460947456, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460980224, 'nc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460981248, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460983296, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460984320, 'pg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460988416, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460994560, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(460996608, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461008896, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461012992, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461045760, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461047808, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461049856, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461050880, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461051904, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461053952, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461062144, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461078528, 'fj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461094912, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461099008, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461100032, 'mn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461101056, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461102080, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461103104, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461111296, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461127680, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461131776, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461135872, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461144064, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461209600, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461225984, 'wf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461227008, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461228032, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461229056, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461230080, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461234176, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461242368, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461258752, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461279232, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461281280, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461282304, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461283328, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461287424, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461307904, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461357056, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461369344, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461373440, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461504512, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461570048, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461572096, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461573120, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461574144, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461578240, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461586432, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461602816, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461619200, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461623296, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461625344, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461626368, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461627392, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461633536, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(461635584, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462422016, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462487552, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462553088, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462618624, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462635008, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462651392, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(462684160, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(463470592, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(465043456, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(467927040, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(468189184, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(468713472, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469237760, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469499904, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469565440, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469598208, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469630976, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469696512, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469712896, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(469729280, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(603979776, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(603980800, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(603981824, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(604110848, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(604241920, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(604504064, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(605028352, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606412800, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606413824, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606414336, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606414592, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606420992, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606437376, 'kh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606470144, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(606601216, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(607387648, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(607649792, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(608174080, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(610271232, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(618659840, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(619708416, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(620232704, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(620494848, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(620625920, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654311424, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654311680, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654311936, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654376960, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654442496, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654573568, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(654835712, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(655360000, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(656408576, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(658505728, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(660602880, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(661651456, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(662700032, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(666894336, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704643072, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704644096, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704645120, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704650240, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704651264, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704659456, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704675840, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704723968, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704724992, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704741376, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704774144, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(704905216, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(705167360, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(707788800, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708575232, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708706304, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708751360, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708752384, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708755456, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708771840, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(708837376, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(709885952, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710017024, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710082560, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710098944, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710104064, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710105088, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710934528, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710950912, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710961152, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(710962176, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711065600, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711131136, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711160832, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711161856, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711163904, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711196672, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711458816, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(711983104, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(712507392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(712712192, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(712713216, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(712769536, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(713031680, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(714080256, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(714604544, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(714866688, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(714874880, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(714875904, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(716930048, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(716931072, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(716963840, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(717225984, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(717750272, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(717815808, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(717848576, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(717881344, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(720437248, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(720502784, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(721420288, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822083584, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822085632, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822087680, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822089728, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822090752, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822091776, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822099968, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822116352, 'mn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822149120, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822214656, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822345728, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822607872, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(822870016, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(823132160, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(824180736, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825229312, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825360384, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825361408, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825363456, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825364480, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825376768, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825393152, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825409536, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825419776, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825420800, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825421824, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825425920, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(825753600, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(826277888, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(828375040, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(829423616, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830210048, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830341120, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830406656, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830472192, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830472448, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830472704, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830474240, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830475264, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830476288, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830480384, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830488576, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830496768, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830498816, 'gu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830499840, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830500864, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830504960, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830513152, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830517248, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830521344, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830529536, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830537728, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830603264, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830734336, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(830996480, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831258624, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831389696, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831512576, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831513600, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831514624, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831515648, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831516672, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831518720, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831519744, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(831520768, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832045056, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832307200, 'mn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832308224, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832311296, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832312320, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832313344, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832315392, 'kh')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832319488, 'nu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832320512, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832321536, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832323584, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832348160, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832372736, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832438272, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(832569344, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(833617920, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(835190784, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(835715072, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(835977216, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836042752, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836046848, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836050944, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836059136, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836075520, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836501504, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(836763648, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837025792, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837287936, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837550080, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837566464, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837599232, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837603328, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837604352, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837605376, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837607424, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837611520, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837615616, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837681152, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837689344, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837697536, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837746688, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837763072, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837779456, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837795840, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(837812224, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838074368, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838139904, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838205440, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838238208, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838262784, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838270976, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838336512, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838467584, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838729728, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(838795264, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(920518656, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973078528, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973209600, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973275136, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973471744, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973602816, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973864960, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(973996032, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(974782464, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(974880768, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(974913536, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(974979072, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(975044608, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977272832, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977305600, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977338368, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977346560, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977354752, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977371136, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977395712, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977397760, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977399808, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977401856, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977403904, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977534976, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977567744, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977600512, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977666048, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977731584, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977764352, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(977797120, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978321408, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978452480, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978485248, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978518016, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978599936, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978640896, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978644992, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978714624, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978780160, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978784256, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978788352, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978796544, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(978812928, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979369984, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979410944, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979419136, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979435520, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979468288, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979501056, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979566592, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979599360, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979763200, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(979894272, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(980418560, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(980549632, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(980680704, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(980942848, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(981467136, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(981991424, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982122496, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982171648, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982188032, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982253568, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982515712, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982581248, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982614016, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982622208, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982624256, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982626304, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982628352, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982630400, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982646784, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982671360, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982679552, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982695936, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982712320, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982745088, 'af')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982753280, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982755328, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982757376, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982759424, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982761472, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(982777856, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(983040000, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(983171072, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(983302144, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(983564288, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984612864, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984743936, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984875008, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984956928, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984965120, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(984973312, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985006080, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985071616, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985137152, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985202688, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985268224, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985399296, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(985661440, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(987758592, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(988807168, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(989855744, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(991952896, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(995360768, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(995532800, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(995540992, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(995557376, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(995622912, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996409344, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996573184, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996605952, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996671488, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996802560, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(996868096, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(997195776, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(998244352, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999292928, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999424000, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999555072, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999686144, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999751680, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999784448, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999800832, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999817216, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999849984, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999866368, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(999948288, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000013824, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000079360, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000341504, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000734720, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000800256, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1000865792, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1001127936, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1001390080, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002045440, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002176512, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002242048, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002307584, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002373120, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002405888, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002422272, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1002434560, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1008730112, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1009778688, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1010237440, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1010302976, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1010761728, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1010827264, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1017118720, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1019215872, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1019346944, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1019478016, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1019609088, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1019740160, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1021313024, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1021837312, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1021968384, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022033920, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022099456, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022361600, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022558208, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022623744, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022722048, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022754816, 'mo')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022820352, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1022885888, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023148032, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023213568, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023238144, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023246336, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023279104, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023311872, 'us')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023328256, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023344640, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023410176, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023672320, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023688704, 'mm')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023692800, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023696896, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023705088, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023717376, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023721472, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023737856, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023770624, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023778816, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023787008, 'af')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023791104, 'nc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023795200, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023803392, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023852544, 'bn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023868928, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023901696, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023934464, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023950848, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023954944, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023959040, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023967232, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023975424, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023979520, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1023983616, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024000000, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024032768, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024065536, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024131072, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024163840, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024184320, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024188416, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024196608, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024229376, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024262144, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024327680, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024344064, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024352256, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024360448, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024376832, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024393216, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024458752, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024491520, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024589824, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024655360, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024720896, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1024786432, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025245184, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025277952, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025294336, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025302528, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025310720, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025343488, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025376256, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1025507328, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026293760, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026392064, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026408448, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026416640, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026420736, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026422784, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026424832, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026490368, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026523136, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026539520, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1026555904, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1027080192, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1027866624, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1027997696, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1028128768, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029046272, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029144576, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029160960, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029177344, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029242880, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029308416, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029439488, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029570560, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029636096, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029668864, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1029701632, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1030750208, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1031798784, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1035993088, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1037565952, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1038614528, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039007744, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039138816, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039400960, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039466496, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039499264, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039507456, 'lk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039511552, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039515648, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039523840, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039532032, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039597568, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039613952, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039638528, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039642624, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039646720, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039654912, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1039663104, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694498816, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694499840, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694500864, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694507008, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694515200, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694531584, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694564352, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694565376, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694566400, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694568448, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694572544, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694580736, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694629888, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694662656, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694670848, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694672896, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694673920, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694674944, 'lk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694679040, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694695424, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1694760960, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1695023104, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1695547392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697775616, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697776640, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697779712, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697783808, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697789952, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697790976, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697792000, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697808384, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697841152, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697906688, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697972224, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697988608, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697996800, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697997824, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1697998848, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698004992, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698037760, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698103296, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698136064, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698160640, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698162688, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698168832, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1698693120, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699611648, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699612672, 'la')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699614720, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699618816, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699627008, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699643392, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699676160, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1699741696, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700793344, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700794368, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700798464, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700806656, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700823040, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700855808, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700921344, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1700986880, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701003264, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701011456, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701019648, 'gu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701052416, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701101568, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701117952, 'nc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701134336, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701142528, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701143552, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701143808, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701144064, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701150720, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701183488, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701199872, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701208064, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701209088, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701209856, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701210112, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701216256, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701249024, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701314560, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701576704, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701707776, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701724160, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701736448, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701737472, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701740544, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1701838848, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702363136, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702821888, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702887424, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702888448, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702889472, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702903808, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702920192, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1702952960, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1703411712, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1703673856, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1703936000, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1704984576, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707081728, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707737088, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707802624, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707835392, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707845632, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707846656, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707851776, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1707868160, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1708130304, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709178880, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709834240, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709850624, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709852672, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709853696, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709867008, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709899776, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1709965312, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1710882816, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1710948352, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1710949376, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1710950400, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1711210496, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728053248, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728120064, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728120320, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728120576, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728120832, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728121856, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728123904, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728125952, 'la')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728126976, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728132096, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728135168, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728136192, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728137216, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728138240, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728139264, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728140288, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728141312, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728142336, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728143360, 'mp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728144384, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728145408, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728146432, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728147456, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728148480, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728149504, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728150528, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728152576, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728153600, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728154624, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728155648, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728158720, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728159744, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728161792, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728162816, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728163840, 'lk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728164864, 'fj')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728165888, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728168960, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728169984, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728171008, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728172032, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728173056, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728175104, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728177152, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728178176, 'la')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728179200, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728180224, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728181248, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728203776, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728204800, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728205824, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728206848, 'sb')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728207872, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728208896, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728210944, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728211968, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728212992, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728214016, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728215040, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728216064, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728218112, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728219136, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728220160, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728221184, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728222208, 'lk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728224256, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728225280, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728226304, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728227328, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728230400, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728231424, 'nc')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728232448, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728235520, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728239616, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728240640, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728243712, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728246784, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728254976, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728256000, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728258048, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728259072, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728260096, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728261120, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728262144, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728264192, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728265216, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728266240, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728267264, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728268288, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728269312, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728270336, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728271360, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728286720, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728287744, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728290816, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728291840, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728292864, 'pg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728293888, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728294912, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728295936, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728299008, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728300032, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728301056, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728302080, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728303104, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728305152, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728306176, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728307200, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728308224, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728309248, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728310272, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728311296, 'gu')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728312320, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728315392, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728316416, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728317440, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728318464, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728319488, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728321536, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728322560, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728323584, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728324608, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728325632, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728326656, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728327680, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728328704, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728329728, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728330752, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728331776, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728332800, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728333824, 'pf')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728334848, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728336896, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728337920, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728338944, 'pk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728339968, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728340992, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728342016, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728343040, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728344064, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728344576, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728345088, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728346112, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728346368, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728346624, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728347136, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728348160, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728349184, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728349952, 'np')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728350208, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728351232, 'my')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728352256, 'bd')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728353280, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728354304, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728355328, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728356352, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728357376, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728358400, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728359424, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728359936, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728360448, 'kr')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728362496, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728363520, 'bn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728364544, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728365568, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728366592, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728367616, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728367872, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728368128, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728368640, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728369664, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728370688, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728371712, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728373760, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728374784, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728375040, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728375296, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728376832, 'id')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728377856, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728378880, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728380928, 'ph')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728382976, 'sg')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728384000, 'hk')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728385024, 'in')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728386048, 'jp')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728387072, 'th')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728388096, 'nz')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728388352, 'au')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728388608, 'vn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728389120, 'tw')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728390144, 'cn')");
	    $this->db->query("INSERT INTO `ip2nation` VALUES(1728391168, 'jp')");
	    
	    $message .=  "Insertion de ip nature dans la table `ip2nation`==> OK <br>";
	    
	    
	    /*--
	     -- Structure de la table `nature`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `nature`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `nature` (
	           `id` int(11) NOT NULL AUTO_INCREMENT,
	           `code` varchar(200) NOT NULL,
	           `description` varchar(255) NOT NULL,
	           PRIMARY KEY (`id`)
	           ) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8;
	        ');
	    $message .=  "Création de la table `nature`==> OK <br>";
	    /*--
	     -- Déchargement des données de la table `nature`
	     --*/
	    $this->db->query("INSERT INTO `nature` VALUES(1, 'nature_deplacement_ambulance_go', 'ambulance,ambulance A,VSL,taxi A,taxi aller,ambulance aller,Taxi (trajet simple),Taxi A + Peages,Taxi Aeroport Aller,Taxi Aller + peage,Taxi aller + peage,Taxi Aller Saint Antoine-IGR,Taxi Aller+Peage,Taxi Aller/Peage')");
	    $this->db->query("INSERT INTO `nature` VALUES(2, 'nature_deplacement_ambulance_return', 'ambulance,ambulance R,VSL,taxi,Uber,VTC R,VTC retour,taxi R,taxi retour,ambulance retour,Taxi Aeroport Retour,Taxi Aller / Retour + Peage,Taxi Aller retour/Domicile-CHU, Taxi AR (hormis le 28/05 : Retour simple),Taxi AR + peage,taxi back,Taxi conventionne,Taxi Domicile - Gare,Taxi Domicile-Gare + Gare-Domicile,Taxi IGR-Paris Retour,Taxi MVTH,Taxi Paris-IGR Aller,Taxi Retour (Gare/Domicile),Taxi Retour + peage,Taxi Retour + peage,Taxi Retour Dijon,Taxi Retour+Peage,Taxi Retour/Peage,Taxi VLS,Taxi+Peage,TVA taxi S')");
	    $this->db->query("INSERT INTO `nature` VALUES(3, 'nature_deplacement_airplane_jump','plane aller,avion a, avion aller')");
	    $this->db->query("INSERT INTO `nature` VALUES(4, 'nature_deplacement_return_plane', 'plane,plane retour,avion, avion R, avion retour,plane,Plane (accompanying persons),Plane A/R,Plane accompagnant,Plane accompagnant & patient,Plane One way,Plane patient,Plane Retunr ticket,Plane return ticket 2 people,Plane return ticket,Plane RT,Plane RT (accompanying person),Plane RT (accompanying persons)')");
	    $this->db->query("INSERT INTO `nature` VALUES(5, 'nature_deplacement_wage_compensation', 'compensation , salaire,honoraire,honoraires,Honnaire')");
	    $this->db->query("INSERT INTO `nature` VALUES(6, 'nature_deplacement_lunch', 'repas,dejeuner,déjeurner,Boulangerie,breakfast,Lunch,Meal,Meals,snack,CASSE CROUTE,Repas (la veille de la visite),Repas (la veille de la visite),REPAS (Prelevement PK),Repas de la veille (1 personne),Repas de la veille (2 personnes),Repas de midi,Repas de midi (2 personnes),repas de midi(2 personnes),Repas du midi (2 personnes),Repas midi,Repas midi PK,Restauration')");
	    $this->db->query("INSERT INTO `nature` VALUES(7, 'nature_deplacement_having_dinner', 'repas,diner')");
	    $this->db->query("INSERT INTO `nature` VALUES(8, 'nature_deplacement_hotel', 'hotel,Hôtel,Hötel,chambre, nuit, hebergement')");
	    $this->db->query("INSERT INTO `nature` VALUES(9, 'nature_deplacement_the_location_of_apartmenet', 'location,appartement')");
	    $this->db->query("INSERT INTO `nature` VALUES(10, 'nature_deplacement_housing_of_relatives', 'Logement,proches')");
	    $this->db->query("INSERT INTO `nature` VALUES(11, 'nature_deplacement_car_park', 'Parking,stationnement,Parhing')");
	    $this->db->query("INSERT INTO `nature` VALUES(12, 'nature_deplacement_toll', 'toll,péage, peage,péages,péage,autoroute')");
	    $this->db->query("INSERT INTO `nature` VALUES(13, 'nature_deplacement_train_go', 'Train aller,train A ,metro, métro,SNCF, Ticket,Tickets,Train Aller,Train A')");
	    $this->db->query("INSERT INTO `nature` VALUES(14, 'nature_deplacement_train_back', 'Train retour, train, train R,SNCF,Ticket,Tickets, Retour,Train A/R, Train A/R 1 personne (Accompagnant),Train A/R 1 personne (Patient),Train AR,Train AR + Taxi,Train AR 1 personne,Train AR 2personnes,Train AR Accompagnant,Train AR Patient,Train AR patient +accompagnant,train back,Train R,Train supplement,Train TER,train to Barcelone,TrainAR,Trains AR')");
	    $this->db->query("INSERT INTO `nature` VALUES(15, 'nature_deplacement_public_transport_go', 'Transport commun a, transports commun a,transport commun Aller,Ticket,Tickets,Tramway,Tram,TGV metro,TGV-metro-parking AR,TVG Retour')");
	    $this->db->query("INSERT INTO `nature` VALUES(16, 'nature_deplacement_public_transport_back', 'transport,transports,Transport commun, transports commun ,RATP,public,transport commun Retour,Ticket,Tickets')");
	    $this->db->query("INSERT INTO `nature` VALUES(17, 'nature_deplacement_public_biological_sampling', 'Prelevement,prélèvement biologique,analyse')");
	    $this->db->query("INSERT INTO `nature` VALUES(18, 'nature_deplacement_public_biological_vehicle_go', 'Véhicule,vehicule, personnel ,Aller A')");
	    $this->db->query("INSERT INTO `nature` VALUES(19, 'nature_deplacement_public_biological_vehicle_back', 'Véhicule,vehicule, personnel')");
	    
	    //ajout
	    $this->db->query("INSERT INTO `nature` VALUES(20, 'nature_deplacement_traitement', 'traitement,medicament, pharmacie')");
	    $this->db->query("INSERT INTO `nature` VALUES(21, 'nature_deplacement_soin', 'pedicure,soin,cheveux')");
	    $this->db->query("INSERT INTO `nature` VALUES(22, 'nature_deplacement_radiologie', 'radiologie,scanner,echographie,Echographie des voies urinaires,Screening')");
	    $this->db->query("INSERT INTO `nature` VALUES(23, 'nature_regularisation_comptable','Regularisation,comptable')");
	    $message .=  "Insertion des natures de la dépense dans la table `nature`==> OK <br>";
	    /*--
	     -- Structure de la table `patient`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `patient`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `patient` (
	            `id_patient` int(11) NOT NULL AUTO_INCREMENT,
	            `id_centreInvestigation` int(11) NOT NULL,
	            `id_user` int(11) NOT NULL,
	            `noPatient` varchar(25) NOT NULL,
	            `nom` varchar(50) NOT NULL,
	            `prenom` varchar(50) NOT NULL,
	            `ribFirst` varchar(50) NOT NULL,
	            `ribLast` varchar(50) NOT NULL,
	            `justificatif` varchar(250) NOT NULL,
	            `adresse` varchar(250) NOT NULL,
	            `tel` varchar(20) NOT NULL,
	            `email` varchar(50) NOT NULL,
	             PRIMARY KEY (`id_patient`)
	            ) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
	       ');
	    $message .=  "Création de la table `patient`==> OK <br>";
	    /*--
	     -- Structure de la table `stat_patient`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `stat_patient`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `stat_patient` (
	             `id` int(11) NOT NULL AUTO_INCREMENT,
	             `id_patient` int(11) NOT NULL,
	             `nb_demande` int(11) NOT NULL,
	             `nb_corrige` int(11) NOT NULL,
	             `mois` int(11) NOT NULL,
	             `annee` int(11) NOT NULL,
	             PRIMARY KEY (`id`)
	          ) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
	         ');
	    $message .=  "Création de la table `stat_patient`==> OK <br>";
	    
	    /*--
	     * 
	     --Structure de la table `stat_verificateur`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `stat_verificateur`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `stat_verificateur` (
                 `id` int(11) NOT NULL AUTO_INCREMENT,
                `id_verificateur` int(11) NOT NULL,
                `nb_demande` int(11) NOT NULL,
                `nb_corrige` int(11) NOT NULL,
                `mois` int(11) NOT NULL,
                `annee` int(11) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8;
	        ');
	    $message .=  "Création de la table `stat_verificateur`==> OK <br>";
	    /* --Structure de la table `users`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `users`');
	    $this->db->query("CREATE TABLE IF NOT EXISTS `users` (
				`id` int(11) NOT NULL AUTO_INCREMENT,
                `username` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
                `type_user` enum('P','L','H','T','C','A') COLLATE utf8_unicode_ci NOT NULL,
                `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
                `email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
                `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
                `gender` enum('M','F') COLLATE utf8_unicode_ci NOT NULL,
                `phone` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
                `created` datetime NOT NULL,
                `modified` datetime NOT NULL,
                `status` enum('1','0') COLLATE utf8_unicode_ci NOT NULL,
                `role` enum('administrator','checker','validator','labo','payeur','arcs','patients') COLLATE utf8_unicode_ci NOT NULL,
                `login_code` varchar(8) COLLATE utf8_unicode_ci DEFAULT NULL,
                `ribPaiementFirst` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
                `ribPaiementLast` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
                `ribUploadLast` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
                `ribUploadFirst` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
                `adresse` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
                `tel` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
                `noPatient` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
                `carteGrise` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
                PRIMARY KEY (`id`)
                ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
            ");
	    // creation de index
	     $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_IDDEMANDE` (`id`)");
	     $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_STATUT` (`statut`)");
	     $this->db->query("ALTER TABLE `demandes` ADD INDEX `IDX_DOUBLON` (`idEtude`, `noCentre`, `noPatient`, `nature`, `date`, `cout`) USING BTREE");
	    
	    $message .=  "Création de la table `users`==> OK <br>";
	    /*
	     * insertoin du compte de l'administration et l'administration de la base de donnée
	     
	     * */
	    $date = new DateTime('now');
	    $resultNow = $date->format('Y-m-d H:i:s');
	    $this->db->query("INSERT INTO `users` (`id`, `username`, `type_user`, `name`, `email`, `password`, `gender`, `phone`, `created`, `modified`, `status`, `role`, `login_code`, `ribPaiementFirst`, `ribPaiementLast`, `ribUploadLast`, `ribUploadFirst`, `adresse`, `tel`, `noPatient`, `carteGrise`) VALUES (NULL, 'test', 'H', 'test', '"."admerandrianirina@pharmaspecific.fr"."','".md5('admin321!')."', 'M', '', '".$resultNow."', '".$resultNow."', '1', 'administrator', NULL, '', '', '', '', '', '', '', '')");
	    $this->db->query("INSERT INTO `users` (`id`, `username`, `type_user`, `name`, `email`, `password`, `gender`, `phone`, `created`, `modified`, `status`, `role`, `login_code`, `ribPaiementFirst`, `ribPaiementLast`, `ribUploadLast`, `ribUploadFirst`, `adresse`, `tel`, `noPatient`, `carteGrise`) VALUES (NULL, 'test', 'A', 'test', '"."aaaerandrianirina@pharmaspecific.fr"."', '".md5('admin321!')."', 'M', '', '".$resultNow."', '".$resultNow."', '1', 'administrator', NULL, '', '', '', '', '', '', '', '')");
	    $status_msg = array('msg' => "Insertion des comptes Administrateur et Administrateur de la base de donnée ==> OK <br>
            Compte Administrateur = ".$this->config->item('admin_mail')."<br>Compte Administrateur de la base de donnée  = ".$this->config->item('adminBdd_mail')."<br>");
	    $message .=  "Création des comptes administrateur et Administrateur de la base de donnée  ==>OK<Br>";
	    $message .=  "Login administrateur :admerandrianirina@pharmaspecific.fr";
	    $message .=  "<br>Login administrateur de la base de donnée :aaaerandrianirina@pharmaspecific.fr";//$this->config->item('adminBdd_email');
	    $message .= "Merci de créer le mot de passe en se redigieant vers le lien 'Mot de passe oublié'";
	  
	    /*--
	     --Structure de la table `visite`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `visite`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `visite` (
	            `id` int(11) NOT NULL AUTO_INCREMENT,
	            `code` varchar(100) NOT NULL,
	            `description` varchar(255) NOT NULL,
	            PRIMARY KEY (`id`)
	            ) ENGINE=MyISAM AUTO_INCREMENT=640 DEFAULT CHARSET=utf8;
	        
	        ');
	    $message .=  "Création de la table `visite`==> OK <br>";
	    $status_msg = array('msg' => $message);
	    $this->session->set_flashdata('status_msg', $status_msg);
	    
	    /*--
	     --Structure de la table `devise`
	     --*/
	    $this->db->query('DROP TABLE IF EXISTS `devise`');
	    $this->db->query('CREATE TABLE IF NOT EXISTS `devise` (
	            `id` int(11) NOT NULL AUTO_INCREMENT,
	            `monnaie varchar(100) NOT NULL,
                `pays varchar(100)  NULL,
                `cours double  NULL,
                `date_cours` datetime  NULL,
	            `description` varchar(255)  NULL,
	            PRIMARY KEY (`id`)
	            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;
	        
	        ');
	    
	    $message .=  "Création de la table `devise`==> OK <br>";
	    $status_msg = array('msg' => $message);
	    $this->session->set_flashdata('status_msg', $status_msg);
	    //ALTER TABLE `demandes` ADD `idDevise` INT NOT NULL AFTER `numero_facture_MATPE`;
	    //INSERT INTO `devise` (`id`, `monnaie`, `pays`, `cours`, `date_cours`, `description`) VALUES ('1', 'EUROS', 'Europe', NULL, NULL, 'monnaie des pays d\'europe'), ('2', 'PLN', 'Pologne', NULL, NULL, 'monnaie polonaise zł Zloty')
	    //ALTER TABLE `devise` ADD `symbole` VARCHAR(20) NOT NULL AFTER `monnaie`;
	    /*
	     INSERT INTO `devise` (`id`, `monnaie`, `symbole`, `pays`, `cours`, `date_cours`, `description`) VALUES
	     (1, 'EUROS', '€', 'Europe', NULL, NULL, 'monnaie des pays d\'europe'),
	     (2, 'PLN', 'zł', 'Pologne', NULL, NULL, 'monnaie polonaise zł Zloty');
	     COMMIT;*/
	    
	}
	public function edit($userId)
{
    // Exemple : récupérer les données du formulaire
    $updateData = [
        'name' => $this->input->post('name'),
        'username' => $this->input->post('username'),
        'email' => $this->input->post('email'),
        'gender' => $this->input->post('gender'),
        'status' => $this->input->post('status'),
        'role' => $this->input->post('role'),
        'type_user' => $this->input->post('type_user'),
        'modified' => date('Y-m-d H:i:s')
    ];

    // Appel au modèle
    $this->user->update_user($userId, $updateData);

    // Redirection ou message
    $this->session->set_flashdata('success', 'Utilisateur mis à jour.');
    redirect('users/list');
}
	
}