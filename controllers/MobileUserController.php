<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des utilisateurs PRS Mobile
 * @author Bruce
 * @version 1.1.4
 *
 */
class MobileUserController extends CI_Controller {

    /**
     *  Construteur de la classe Utilisateurs
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - role de l'utilisateur,
     *  @author Bruce
     *  @version 1.1.4
     */
    public function __construct() {
        
        parent::__construct();
        $this->load->model('userModel');
        $this->load->model('etudeModel');
        $this->load->model('messageModel');
        $this->load->model('appareilModel');
		$this->load->helper('security');
    }

	/**
     *  Traitement authentification
     *  @author Bruce
     *  @version 1.1.4
     */
    public function login(){
		$json = json_decode(file_get_contents('php://input'), true);
		$language ="";
		$lang = '';
		if (count($json)!=0) {
			$lang  =$json['lang'];
			
			switch ($lang) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
		}
			$this->session->set_userdata('site_lang', $language);
		
		$conditionUserActif = array(
							'email'=>$json['email'],
							'password' => md5($json['password']),
							'status' => '1'
							);
		$checkLogin = $this->userModel->getUserByEmailMdpStat($conditionUserActif);
						
		if(!empty($checkLogin)){
			$email_utilisateur = $checkLogin[0]->email;
			$nom_utilisateur = $checkLogin[0]->name ;
			$prenom_utilisateur = $checkLogin[0]->username ;
			$son_email = $checkLogin[0]->email;
			if ($checkLogin[0]->role =='patients') {
													
				date_default_timezone_set('GMT');
				$this->load->helper('string');
				$generated_code = random_string('numeric', 6);
				
				$condition = array(
					'email'=>$son_email,
					'login_code'=>$generated_code,
					'tentative' => 0
				);
				$this->userModel->updateUserLoginTentativeBymail($condition);
								
				// Wrapping the message in HTML body
				$html_message = '
				<html>
				<head>
				<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
					<style>
						body {
							font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
							font-size: 14px;
						}
					</style>
				</head>
				<body>
					<div>
						'.htmlspecialchars(utf8_encode(trans('hello')), ENT_QUOTES, 'UTF-8').'  '.htmlspecialchars($prenom_utilisateur, ENT_QUOTES, 'UTF-8').' '.htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8').'!
					</div>
					<p>
						'.htmlspecialchars(trans('compte_security_mobile'), ENT_QUOTES, 'UTF-8').'
						'.htmlspecialchars(trans('code_toconnect'), ENT_QUOTES, 'UTF-8').'<br>
						'.htmlspecialchars(trans("lecode"), ENT_QUOTES, 'UTF-8').'<strong>'.htmlspecialchars($generated_code, ENT_QUOTES, 'UTF-8').'</strong>
					</p>
					<p>
						'.htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8').'
					</p>
					
					
				</body>
				</html>
				';
				$this->envoiMail($email_utilisateur,$html_message,'Second Authentification');
				$response=array(
								'status'=>'actif',
								'name'=>$nom_utilisateur,
								'email'=>$son_email,
								'id'=>$checkLogin[0]->id,
								'role'=>$checkLogin[0]->role,
								);
				echo json_encode($response);
			}else{
				
				$response=array(
					'status'=>'actif',
					'name'=>$nom_utilisateur,
					'email'=>$son_email,
					'id'=>$checkLogin[0]->id,
					'role'=>$checkLogin[0]->role,
					);
				echo json_encode($response);
			}
								
		}else{
			$conditionUserNonAct = array(
				'email'=>$json['email'],
				'password' => md5($json['password']),
				'status' => '0'
			);
			$checkNonActif = $this->userModel->getUserByEmailMdpStat($conditionUserNonAct);
			if (!empty($checkNonActif)){
				//$email_utilisateur = $json['email'];
				$nom_utilisateur = $checkNonActif[0]->name;
				$prenom_utilisateur = $checkNonActif[0]->username;
				$son_email = $checkNonActif[0]->email;									
									
				// Envoyer email a l'administrateur si un utilisateur qui a un compte desactiv� tente de se connecter
				$html_message = '
								<html>
									<head>
										<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
										<style>
											body {
												font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
												font-size: 14px;
											}
										</style>
									</head>
									<body>
										<div>
											'.htmlspecialchars(utf8_encode(trans('hello')), ENT_QUOTES, 'UTF-8').'  Admin!
										</div>
										<p>
											'.htmlspecialchars(trans('info_user'), ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('name'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('firstname'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($prenom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>
											'.htmlspecialchars(trans('Email'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($son_email, ENT_QUOTES, 'UTF-8').'<br>
											'.htmlspecialchars(trans("activation_user"), ENT_QUOTES, 'UTF-8').'
										</p>
										<p>
											'.htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8').'
										</p>
										
										
									</body>
								</html>
								';
									
				$this->envoiMail($this->config->item('copy_email'),$html_message,trans('compte_desactive'));
				
				$response=array(
					'status'=>'non actif'
					);
				echo json_encode($response);
								
			}else{
				//$data['error_msg'] = 'invalid_usermdp';
				//echo json_encode('mdp incorrect');
				
				$conditionsSupp = array(
					'email'=>$json['email'],
					'password' => md5($json['password']),
					'status' => '2'
					);
				$checkSuppr = $this->userModel->getUserByEmailMdpStat($conditionsSupp);
				if (!empty($checkSuppr)) {
					$nom_utilisateur = $checkSuppr[0]->name;
					$prenom_utilisateur = $checkSuppr[0]->username;
					$son_email = $checkSuppr[0]->email;

					// Envoyer email a l'administrateur si un utilisateur qui a un compte desactiv� tente de se connecter 
					
					$html_message = '
								<html>
									<head>
										<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
										<style>
											body {
												font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
												font-size: 14px;
											}
										</style>
									</head>
									<body>
										<div>
											'.htmlspecialchars(utf8_encode(trans('hello')), ENT_QUOTES, 'UTF-8').'  Admin!
										</div>
										<p>
											'.htmlspecialchars(trans('info_usersupprimer'), ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('name'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('firstname'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($prenom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>
											'.htmlspecialchars(trans('Email'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($son_email, ENT_QUOTES, 'UTF-8').'
											
										</p>
										<p>
											'.htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8').'
										</p>
										
										
									</body>
								</html>
								';
									
					$this->envoiMail($this->config->item('copy_email'),$html_message,trans('compte_supprimer'));
					
					$response=array(
						'status'=>'supprimer'
						);
					echo json_encode($response);
				}else{
					$conditionsBlock = array(
						'email'=>$json['email'],
						'password' => md5($json['password']),
						'status' => '3'
						);
					$checkbloquer = $this->userModel->getUserByEmailMdpStat($conditionsBlock);
					if (!empty($checkbloquer)) {
						$nom_utilisateur = $checkbloquer[0]->name;
						$prenom_utilisateur = $checkbloquer[0]->username;
						$son_email = $checkbloquer[0]->email;
						// Envoyer email a l'administrateur si un utilisateur qui a un compte desactiv� tente de se connecter 
						
						$html_message = '
								<html>
									<head>
										<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
										<style>
											body {
												font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
												font-size: 14px;
											}
										</style>
									</head>
									<body>
										<div>
											'.htmlspecialchars(utf8_encode(trans('hello')), ENT_QUOTES, 'UTF-8').'  Admin!
										</div>
										<p>
											'.htmlspecialchars(trans('info_user_bloque'), ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('name'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>'.'
											'.htmlspecialchars(trans('firstname'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($prenom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>
											'.htmlspecialchars(trans('Email'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($son_email, ENT_QUOTES, 'UTF-8').'
											
										</p>
										<p>
											'.htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8').'
										</p>
										
										
									</body>
								</html>
								';
									
					$this->envoiMail($this->config->item('copy_email'),$html_message,trans('compte_bloque'));
						$response=array(
							'status'=>'bloquer',
							'tentative' => 3
							);
						echo json_encode($response);
					}else{
						
						$checkEmail = $this->userModel->getUserByEmail($json['email']);
						if (count($checkEmail)!=0) {
							
							$checkUserNonAct = array(
								'email'=>$json['email'],
								'status' => '0'
							);
							$checkIncorrectNonActif = $this->userModel->getUserByEmailStat($checkUserNonAct);
							if (count($checkIncorrectNonActif)!=0) {
								$response=array(
									'status'=>'incorrect',
									'compte'=>'non actif'
									);
								echo json_encode($response);
							}else{
								$tentative=$checkEmail[0]->tentative;
								if (!empty($tentative)) {
								//if (isset($json['tentative'])) {
									//if (intval($json['tentative'])==3) {
									if (intval($tentative)+1>=3) {
											
										$condition = array(
											'email'=>$json['email'],
											'status' => '3',
											'tentative' => 3
										);
										$this->userModel->updateUserStatustentativeBymail($condition);
										$nom_utilisateur = $checkEmail[0]->name;
										$prenom_utilisateur = $checkEmail[0]->username;
										$son_email = $checkEmail[0]->email;

										// Envoyer email a l'administrateur si un utilisateur qui a un compte bloquer tente de se connecter 
										
										$html_message = '
														<html>
															<head>
																<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
																<style>
																	body {
																		font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
																		font-size: 14px;
																	}
																</style>
															</head>
															<body>
																<div>
																	'.htmlspecialchars(utf8_encode(trans('hello')), ENT_QUOTES, 'UTF-8').'  Admin!
																</div>
																<p>
																	'.htmlspecialchars(trans('info_user_bloque'), ENT_QUOTES, 'UTF-8').'<br>'.'
																	'.htmlspecialchars(trans('name'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>'.'
																	'.htmlspecialchars(trans('firstname'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($prenom_utilisateur, ENT_QUOTES, 'UTF-8').'<br>
																	'.htmlspecialchars(trans('Email'), ENT_QUOTES, 'UTF-8').': '.htmlspecialchars($son_email, ENT_QUOTES, 'UTF-8').'
																	
																</p>
																<p>
																	'.htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8').'
																</p>
																
																
															</body>
														</html>
														';
									
										$this->envoiMail($this->config->item('copy_email'),$html_message,trans('compte_bloque'));
										
										$response=array(
											'status'=>'bloquer',
											'compte'=>'exist',
											'tentative' => intval($tentative)
											);
										echo json_encode($response);
									}else{
										$condition = array(
											'email'=>$json['email'],
											'tentative' => intval($tentative)+1
										);
										$this->userModel->updateUserTentativeBymail($condition);
										$response=array(
											'status'=>'incorrect',
											'compte'=>'exist',
											'tentative' => intval($tentative)+1
										);
										echo json_encode($response);
									}
								}else{
									$condition = array(
										'email'=>$json['email'],
										'tentative' => 1
									);
									$this->userModel->updateUserTentativeBymail($condition);
									$response=array(
										'status'=>'incorrect',
										'compte'=>'exist',
										'tentative' => 1
										);
									echo json_encode($response);
								}
							}
						}else{
							$response=array(
								'status'=>'incorrect',
								'compte'=>'inexistant'
								);
							echo json_encode($response);
						}
					}
				}
			}
		}
    }

	/**
     *  Envoie mail
     *  @author Bruce
     *  @version 1.1.4
     */

	 public function envoiMail($email_utilisateur,$html_message,$objet){
		$this->load->library('email');
		date_default_timezone_set('GMT');
		$this->load->helper('string');
		$smtp_host='ssl://smtp.ionos.fr';
		$smtp_user='noreply@pharmaspecific.com';
		$smtp_pass='Noreply321!';
		$config = array(
				'protocol'  => 'smtp',
				'smtp_host' => $smtp_host,
				'smtp_port' => 465,
				'smtp_user' => $smtp_user,
				'smtp_pass' => $smtp_pass,
				'mailtype'  => 'html',
				//'charset'   => 'utf-8',
				'wordwrap' => 'TRUE',
				'wrapchars' => 100,
				'send_multipart'=> 'TRUE',
				//'header' => 'Content-type:text/html',
		);
		$this->email->initialize($config);
		$this->email->set_newline("\r\n");
		$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
				$this->email->to($email_utilisateur);
				//$this->email->cc($this->config->item('copy_email'));//POUR TEST EN LIGNE
				//$this->email->bcc('erandrianirina@pharmaspecific.fr');
				$this->email->subject($objet);
				$this->email->message($html_message);
									
				if (!$this->email->send()){
					$status_msg = array('msg' => trans('echec_mail')  .$this->email->print_debugger());
				}
				$this->email->clear();
	 }
	/**
     *  Récuperation de tous les études
     *  @author Bruce
     *  @version 1.1.4
     */
    public function getAllEtude(){
		$response = $this->etudeModel->getAllEtude();
		echo json_encode($response);
	}

	/**
     *  Récuperation des études par code
     *  @author Bruce
     *  @version 1.1.4
     */
    public function getEtudeByCode(){
		$json = json_decode(file_get_contents('php://input'), true);
		$response = $this->etudeModel->getEtudeByCodeMobile(strtolower($json['code_etude']));
		echo json_encode($response);
	}
	
	/**
     *  Insertion du fichier RIB
     *  @author Bruce
     *  @version 1.1.4
     */
    public function setFileRib()
	{
		$replace=array('e','e','e','a','o','c','_','AE','N','OE','A','C');
		$search= array('é','è','ê','à','ö','ç',' ','Æ','Ñ','Œ','Å','Ç');
		$nom="";
        $prenom="";
        $codeEtude="";
		if ($_POST['nom_patient']!="") {
			$nom = strip_tags($_POST['nom_patient']);
			$nom=str_replace($search,$replace,$nom);
		}
		if ($_POST['prenom_patient']!="") {
			$prenom = strip_tags($_POST['prenom_patient']);
			$prenom=str_replace($search,$replace,$prenom);
		}
		if ($_POST['codeEtude']!="") {
			$codeEtude = strip_tags($_POST['codeEtude']);
		}
		$initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
		$filenameRib = "RIB_".$codeEtude."_".$nom."_".$prenom."_".$initiale. "_" . date("Ymdhis");
		$config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
		$this->load->library('upload', $config);
        $result_file=array('result'=>false,'nomFile'=>null);
		
		if(!empty($_FILES["file"]["name"]))
        {
                    
            $target_dir = $this->config->item('folder_name_rib');
        	$file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenameRib .= "." . $file_extension;
                        
            $target_file = $target_dir . $filenameRib;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
        	if (file_exists($target_file)) {
                $result_file['result']=true;
                $result_file['nomFile']=$filenameRib;
            }
                       
        }
        echo json_encode($result_file);
		/*$result_file['nomFile']="filenameRib.pdf";
		echo json_encode($result_file);*/
	}

	/**
     *  Création utilisateur
     *  @author Bruce
     *  @version 1.1.4
     */
	public function createUser()
	{
		$data = json_decode(file_get_contents('php://input'), true);
		$result_file=$data;
		$language ="";
		$lang="";
		//echo json_encode($result_file['inscription']["valueBic"]);
		if (count($data)!=0) {
			$lang  =$data['lang'];
			
			switch ($lang) {
				case 'fr':
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$checkSupp= $this->userModel->checkUserStatus($data['inscription']['valueEmail'],"2");
			$checkExiste= $this->userModel->checkUserExiste($data['inscription']['valueEmail']);
			
			if (count($checkSupp)!=0) {
				$response=array(
					'status'=>'2',
					'insertion'=>false
					);
				echo json_encode($response);

			}elseif(!empty($checkExiste)){

				$response=array(
					'status'=>$checkExiste[0]->status,
					'insertion'=>false
					);
				echo json_encode($response);

			}else{
				$config = array(
							'upload_path' => "./documents/",
							'allowed_types' => "gif|jpg|png|jpeg|pdf",
							'overwrite' => TRUE,
							'max_size' => "8000000"
						);
				$this->load->library('upload', $config);
				$date = new DateTime('now');
				$resultNow = $date->format('Y-m-d H:i:s');
				$dateNow = $date->format('Y-m-d');
				$insertdata = array();
				if ($data['inscription']['valueTypeUser']=="C") {
					
					$insert = array(
						'username'  => $data['inscription']['valueFirstname'],
						'type_user' => $data['inscription']['valueTypeUser'],
						'name'      => $data['inscription']['valueName'],
						'email'     => $data['inscription']['valueEmail'],
						'password'  => md5($data['inscription']['valuePassword']),
						'gender'    => $data['inscription']['valueSexe'],
						'tel'       => $data['inscription']['valuePhone'],
						'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
						'pays'   => $data['inscription']['valuePays'],
						'ville'   => $data['inscription']['valueVille'],
						'codepostal'   => $data['inscription']['valueCode_postal'],
						'rue'   => $data['inscription']['valueRue'],
						'bicPaiementFirst'   => null,
						'name_bankPaiementFirst'   => null,
						'created'   => $resultNow,
						'status'    => "0",
						'role'      => "patients",
						'ribPaiementFirst'=> null,
						'ribUploadFirst'=> null,
						'carteGrise'=> "",
						'idEtude'=> $data['id_etude'],
						'dateModifPwd'   => $dateNow,
					);
					$insertdata = $insert;
				}else{
					$insert = array(
						'username'  => $data['inscription']['valueFirstname'],
						'type_user' => $data['inscription']['valueTypeUser'],
						'name'      => $data['inscription']['valueName'],
						'email'     => $data['inscription']['valueEmail'],
						'password'  => md5($data['inscription']['valuePassword']),
						'gender'    => $data['inscription']['valueSexe'],
						'tel'       => $data['inscription']['valuePhone'],
						'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
						'pays'   => $data['inscription']['valuePays'],
						'ville'   => $data['inscription']['valueVille'],
						'codepostal'   => $data['inscription']['valueCode_postal'],
						'rue'   => $data['inscription']['valueRue'],
						'bicPaiementFirst'   => $data['inscription']['valueBic'],
						'name_bankPaiementFirst'   => $data['inscription']['valueName_bank'],
						'created'   => $resultNow,
						'status'    => "0",
						'role'      => "patients",
						'ribPaiementFirst'=> strip_tags($data['symbole_rib']).strip_tags($data['inscription']['valueRib']),
						'ribUploadFirst'=> $data['file_name'],
						'carteGrise'=> "",
						'idEtude'=> $data['id_etude'],
						'dateModifPwd'   => $dateNow,
					);
					$insertdata = $insert;
				}
				//echo json_encode($resultNow);
						
				$user_id = $this->userModel->insertUser($insertdata);
				$this->lang->load('information', $language);
				if ($user_id != null ){
					$token = $this->createActivationToken($user_id);

					date_default_timezone_set('GMT');
					$this->load->helper('string');
					//$generated_code = random_string('numeric', 6);

					//$this->db->where('email', $data['inscription']['valueEmail']);
					//$this->db->update('users',array('login_code'=>$generated_code));
							
					$message  =trans('hello')  . $data['inscription']['valueName']." ".$data['inscription']['valueFirstname'] . '! ';
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= utf8_encode(trans('mail_inscription1')  ).' '.$data['inscription']['valueEmail']." / ".$data['inscription']['valuePassword'];
					$message .= "\r\n";
								
					$message .= utf8_encode(trans('mail_inscription2')  );
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= utf8_encode(trans('mail_inscription3')  );
							$lien_confirm = site_url("MobileUserController/confirmation")."?lang=".$lang."&id=".$token."&email=".$data['inscription']['valueEmail'];
							//$lien_confirm ='<html><body><a class="lien2" href="remboursementpharma://deeplink">link</a></body></html>';
							$message .= "\r\n";
					$message .= html_entity_decode($lien_confirm,ENT_HTML5);
							
					$message .= "\r\n";
					$message .= "\r\n";
					$message .= trans('mail_inscription4') ;
							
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
					$this->email->to($data['inscription']['valueEmail']);
					$this->email->subject(trans('confirmation_compte') );
					$this->email->message($message);
					$response=array();
					if (!$this->email->send()){
								
						$status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
						$this->session->set_flashdata('status_msg', $status_msg);
						$response=array(
							'status'=>null,
							'insertion'=>true,
							'statusSend'=>false,
							'email'=>$data['inscription']['valueEmail']
						);
					}else{
						$status_msg = array('msg' => trans('msg_inscription') );
						$this->session->set_flashdata('status_msg', $status_msg);
						$response=array(
							'status'=>null,
							'insertion'=>true,
							'statusSend'=>true,
							//'lang'=>$language,
							//'langnal'=>$lang
						);
					}
					$this->email->clear();
							//unset($this->email);
					
				echo json_encode($response);
				}else{
					//$status_msg = array('msg' => trans('msg_inscription_echec'));
					//$this->session->set_flashdata('status_msg', $status_msg);
					$response=array(
						'status'=>null,
						'insertion'=>false,
						'statusSend'=>false
					);
					echo json_encode($response);
				}
				
			}
			
		}else{
			echo json_encode($result_file['inscription']["valueBic"]);
		}
		
	}

	/**
     *  Creation token d'activation
     *  @author Bruce
     *  @version 1.1.4
     */
	public function createActivationToken($user_id) {
		$token ="";
		do {
			$token = bin2hex(random_bytes(16));
			$tokenUsed = $this->userModel->checkActivationToken($token);
		} while (!empty($tokenUsed));
        
        $data = array(
            'id_user' => $user_id,
            'token' => $token,
            'created_date' => date('Y-m-d')
        );
        $this->userModel->insertActivationToken($data);
        return $token;
    }

	/**
     *  Confirmation compte utilisateur
     *  @author Bruce
     *  @version 1.1.4
     */
	public function confirmation(){
            
        if(isset($_GET['id']) && isset($_GET['email'] )){
                
        	$email  =$this->input->get('email');
            $con = array(
                    'email'=>$this->input->get('email'),
                    'token' => $this->input->get('id')
            );
			$lang  =$this->input->get('lang');
			$language ="";
			switch (strval($lang)) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$this->lang->load('information', $language);
            $checkUserToken = $this->userModel->checkUserToken($con);
        	
            if($checkUserToken){

                 if (intval($checkUserToken[0]->difference_date)<4) {
					$this->userModel->updateStatusMobile($checkUserToken[0]->id_user);
					$this->userModel->supprimerToken($checkUserToken[0]->id);
                	echo "<center><h3></br></br>".trans('compte_actif_mobile') ."<br></h3> </center> " ;
				 }else{
					echo trans('lien_expirer');
				 }
                
				
            }else{
				echo trans('lien_inexistante');
            }
        }else{
			echo 'tsis';
		}
        
    }

	/**
     *  Traitement mot de passe oublié
     *  @author Bruce
     *  @version 1.1.4
     */
	public function forget_password()
    {
		// VÃ©rifier si l'utilisateur a saisi un adresse mail 
		$dataGet = json_decode(file_get_contents('php://input'), true);
		$lang  =$dataGet['lang'];
			$language ="";
			switch (strval($lang)) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$this->lang->load('information', $language);
		$mailToCheck = '';
    	$mailToCheck = $dataGet['email'];
    	if( $mailToCheck != '' ) {
    			
    		$this->load->library('user_agent');
    		$this->agent->referrer();
    			
    		// VÃ©rifier si l'adresse existe dans la BD  

    			$checkLogin = $this->userModel->getUserByEmail($mailToCheck);
    			
    			if(count($checkLogin)!=0){
    			  // Get user name through his email 
    			    if($checkLogin[0]->status==="2"){
						$response=array(
							'status'=>false,
							'user'=>true,
							'userstatus'=>2,
							'email'=>false
							);
						echo json_encode($response);
					}elseif($checkLogin[0]->status==="3"){
						$response=array(
							'status'=>false,
							'user'=>true,
							'userstatus'=>3,
							'email'=>false
							);
						echo json_encode($response);
					}elseif($checkLogin[0]->status==="0"){
						$response=array(
							'status'=>false,
							'user'=>true,
							'userstatus'=>0,
							'email'=>false
							);
						echo json_encode($response);
					}else{
						
						$id_recuperateur = $checkLogin[0]->id ;
						$username_recuperateur = $checkLogin[0]->name ;
						
						// GÃ©nÃ©rer un nouveau mot de passe et de l'envoyer par e-mail 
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
						
						// Set email content and send 
						$lien_reset= site_url("users/passwordReseted");
						
						$message  = trans('hello') .' '. $username_recuperateur . '! ';
						$message .= "\r\n";
						$message .= "\r\n";
						$message .= trans('mdp_reinitialiser') ;
						$message .= "\r\n";
						$message .= trans('mdp_reinitialiser1') .$new_password;
						//$message .= "\r\n";
						//$message .= "\r\n";
						//$message .= trans('mdp_reinitialiser2') ;
						//$message .= "\r\n";
						//$message .= html_entity_decode($lien_reset,ENT_HTML5);
						$message .= "\r\n";
						$message .= "\r\n";
						$message .= trans('mail_inscription4') ;
						
						
						$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
						$this->email->to($mailToCheck); 	
						//$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
						$this->email->subject(trans('recupr_mdp') );
						$this->email->message($message);
						if (!$this->email->send()){
							$response=array(
								'status'=>false,
								'user'=>true,
								'userstatus'=>1,
								'email'=>false
								);
							echo json_encode($response);
							
						}else{					
							$this->email->clear();
							//unset($this->email);
							$response=array(
								'status'=>true,
								'user'=>true,
								'email'=>true,
								'checkLogin'=>$checkLogin
								);
							echo json_encode($response);
						}
					}    				
    				
    			}else{
    			    
    			    $response=array(
						'status'=>false,
						'user'=>false,
						'userstatus'=>1,
						'email'=>false
						);
					echo json_encode($response);
    			}
    			
    		}
		    		
        
	}
	/**
	*  Traitement de la modification du mot de passe de l'utilisateur
	*  @author Bruce
	*  @version 1.1.4
	*/
	public function setforget_password()
	{
		// chercher l'utilisateur
		$dataGet = json_decode(file_get_contents('php://input'), true);
		$mailToCheck = $dataGet['inscriptionValue']['valueEmail'];
		$passwordToCheck = $dataGet['inscriptionValue']['valueActualPassword'];
		$passwordNew = $dataGet['inscriptionValue']['valuePassword'];
		$checkLogin = $this->userModel->getUserByEmailPasswordMobile($mailToCheck,md5($passwordToCheck));
		//$checkLogin = array()
		$lang  =$dataGet['lang'];
			$language ="";
			switch (strval($lang)) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$this->lang->load('information', $language);
		if($checkLogin){// utilisateur trouvé
			
			//enregistrer le nouveau mot de passe
		   	$this->userModel->setUserPasswordMobile(md5($passwordNew),$checkLogin[0]->id);
			   
			//preparer les infos pour l 'envoi mail
			$nom_utilisateur = $checkLogin[0]->name.' '.$checkLogin[0]->username ;
			$son_email = $checkLogin[0]->email ;
			   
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
			  
			$message  = trans('hello') .' '.$nom_utilisateur . '! ';
			$message .= "\r\n";
			$message .= "\r\n";
			$message .= html_entity_decode(trans('mdp_reinitialiser_mobile') );
			
			$this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
			$this->email->to($son_email);
			//$this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
			$this->email->subject(trans('modif_mdp') );
			$this->email->message($message);
			if (!$this->email->send()){
				$response=array(
					'status'=>true,
					'user'=>true,
					'email'=>false
					);
				echo json_encode($response);
				
			}else{
				   
				$status_msg = array('msg' => trans('modif_mdp1')  .$this->email->print_debugger());
				$response=array(
					'status'=>true,
					'user'=>true,
					'email'=>true
				);
				echo json_encode($response);
			}
			   
		}else{
				 
			$status_msg = array('msg' => trans('user_introuvable') );
			$response=array(
				'status'=>false,
				'user'=>false,
				'email'=>false
			);
			echo json_encode($response);
		}
		   
	   
   }
	/**
	 *  Traitement de la modification du mot de passe de l'utilisateur
	 *  @author Bruce
	 *  @version 1.1.4
	 */
   	public function changeMdp()
   	{
	   // chercher l'utilisateur
	   $dataGet = json_decode(file_get_contents('php://input'), true);
	   $mailToCheck = $dataGet['inscriptionValue']['valueEmail'];
	   $passwordToCheck = $dataGet['inscriptionValue']['valueActualPassword'];
	   $passwordNew = $dataGet['inscriptionValue']['valuePassword'];
	   $checkLogin = $this->userModel->getUserByEmailPasswordMobile($mailToCheck,md5($passwordToCheck));
	   //$checkLogin = array()
	   $lang  =$dataGet['lang'];
		   $language ="";
		   switch (strval($lang)) {
			   case 'fr': 
				   $language = "french";
				   break;
			   case 'en':
				   $language = "english";
				   break;
			   case 'es':
				   $language = "espagnol";
				   break;
			   case 'nl':
				   $language = "neerlandais";
				   break;
		   }
		   $this->session->set_userdata('site_lang', $language);
		   $this->lang->load('information', $language);
	   	if($checkLogin){// utilisateur trouvé
		   
		   //enregistrer le nouveau mot de passe
			  $this->userModel->setUserPasswordExpiredMobile(md5($passwordNew),$checkLogin[0]->id);

		   $response=array(
			'status'=>true
			);
			echo json_encode($response);  
			  
	   	}else{				
		   $response=array(
			   'status'=>false
		   );
		   echo json_encode($response);
	   	}
  	}
   
    /**
     *  Controle l'accès au PRS : Après la page de connexion authentifié
     *  Dirige vers la page du deuxieme authentification et controle du second code valide et redirige vers le tableau de bord
     *  @author Bruce
     *  @version 1.1.4
     */
	public function secondlogin() {

		$dataGet = json_decode(file_get_contents('php://input'), true);
		$lang  =$dataGet['lang'];
			$language ="";
			switch (strval($lang)) {
				case 'fr':
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
		$this->session->set_userdata('site_lang', $language);
		$this->lang->load('information', $language);
		$mailToCheck = '';
    	$mailToCheck = $this->security->xss_clean($dataGet['mail']);
		$secondloginToCheck = $this->security->xss_clean($dataGet['secondlogin']);
    	if( $mailToCheck != '' && $secondloginToCheck !='') {
					
			$checkSecondlogin = $this->userModel->getUserByEmailSecondlogin($mailToCheck,$secondloginToCheck);
					
			if(!empty($checkSecondlogin)){
					
				$login_code = null;
				$this->userModel->updateLogincodeMobile($mailToCheck,$login_code);
						
				//conserver le nombre de message Patient non lu
				$nbr_patientNonLu =  $this->messageModel->getRowsPatientNonLu($checkSecondlogin[0]->id);
				$nbr_message=0;
				if (!empty($nbr_patientNonLu)) {
					$nbr_message=$nbr_patientNonLu[0]->nb;
				}
				//$nbr_patientNonLu=array()

				$checkAppareilMobile = $this->appareilModel->checkAppareilMobile($checkSecondlogin[0]->id,$dataGet['mobiledescription']['uniqueId']);
						
				$nom_utilisateur = $checkSecondlogin[0]->name.' '.$checkSecondlogin[0]->username ;
				$son_email = $checkSecondlogin[0]->email ;
				$datesAuth = new DateTime('now');
				$dateAuth  = $datesAuth->format('Y-m-d H:i:s');
				$dateAuth2  = $datesAuth->format('d/m/Y H:i:s');
				if (!empty($checkAppareilMobile)) {
					$this->appareilModel->updateAppareilDate($checkAppareilMobile[0]->id,$dateAuth);
							
				}else{
					$insertApp = array(
								'id_user' => intVal($checkSecondlogin[0]->id),
								'system_name' => $dataGet['mobiledescription']['systemName'],
								'appareil_name'      => $dataGet['mobiledescription']['deviceName'],
								'unique_id'  => $dataGet['mobiledescription']['uniqueId'],
								'user_agent'     => $dataGet['mobiledescription']['userAgent'],
								'ip_adress'  => $dataGet['mobiledescription']['ipAddress'],
								'etat_connexion'  => 1,
								'date_authentification'  => $dateAuth
							);
					$this->appareilModel->add($insertApp);
							
					$html_message = '
							<html>
							<head>
								<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet" type="text/css">
								<style>
									body {
										font-family: "Source Sans Pro", Helvetica, Arial, sans-serif;
										font-size: 14px;
									}
								</style>
							</head>
							<body>
								<div>
									' . htmlspecialchars(trans('hello'), ENT_QUOTES, 'UTF-8') . ' ' . htmlspecialchars($nom_utilisateur, ENT_QUOTES, 'UTF-8') . ' !
								</div>
								<p>
									' . htmlspecialchars(trans('new_appareil_message'), ENT_QUOTES, 'UTF-8') . '
								</p>
								<div style="margin-left: 15px;">
									<table border="0" cellspacing="1" width="100%">
										<tr>
											<td width="20%">
												' . htmlspecialchars(trans('new_appareil_heure'), ENT_QUOTES, 'UTF-8') . ':
											</td>
											<td width="80%" style="text-align: left; color: #038cfc;">
												' . htmlspecialchars($dateAuth2, ENT_QUOTES, 'UTF-8') . '
											</td>
										</tr>
										<tr>
											<td width="20%">
												' . htmlspecialchars(trans('new_appareil_nom'), ENT_QUOTES, 'UTF-8') . ':
											</td>
											<td width="80%" style="text-align: left; color: #038cfc;">
												' . htmlspecialchars($dataGet['mobiledescription']['systemName'], ENT_QUOTES, 'UTF-8') . ' (' . htmlspecialchars($dataGet['mobiledescription']['deviceName'], ENT_QUOTES, 'UTF-8') . ')
											</td>
										</tr>
									</table>
								</div>
								<p>
									' . htmlspecialchars(trans('new_appareil_message2'), ENT_QUOTES, 'UTF-8') . '
								</p>
								<p>
									' . htmlspecialchars(trans('mail_inscription4'), ENT_QUOTES, 'UTF-8') . '
								</p>
							</body>
							</html>
							';
									
						$this->envoiMail($son_email,$html_message,trans('new_appareil_objet'));
					}
						
					$dateModifPwd = $checkSecondlogin[0]->dateModifPwd;
					//$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
					//$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
					//$dates = new DateTime('now');
					//$dateNow  = $dates->format('Y-m-d');

					$dateModifPwd = date('Y-m-d', strtotime("+3 months", strtotime($dateModifPwd)));

					// Get the current date
					$dateNow = (new DateTime())->format('Y-m-d');
					//Expiration du mot de passe
					if ($dateNow > $dateModifPwd) {

						$response=array(
								'status'=>true,
								'resetMdp'=>true,
								'id'=>$checkSecondlogin[0]->id,
								'user'=>$checkSecondlogin[0],
								'nbr_chat'=>$nbr_message,
								'dateo'=>$dateModifPwd.'--'.$dateNow
							);
						echo json_encode($response);
					}else{
						
						$response=array(
								'status'=>true,
								'resetMdp'=>false,
								'id'=>$checkSecondlogin[0]->id,
								'user'=>$checkSecondlogin[0],
								'nbr_chat'=>$nbr_message
							);
						echo json_encode($response);
					}
				}else{
					$response=array(
							'status'=>false,
							'resetMdp'=>false
						);
						echo json_encode($response);
				}
			
	    }
	}
	
    /**
     *  Récuperation utilisateur par Id
     *  @author Bruce
     *  @version 1.1.4
     */
	public function getUserById() {

		$dataGet = json_decode(file_get_contents('php://input'), true);
		
    	$id = $dataGet['id_user'];
		$user = $this->userModel->getUserById($id);
		
		echo json_encode($user);
    	
	}

	/**
     *  Traitement modification utilisateur
     *  @author Bruce
     *  @version 1.1.4
     */
	public function updateUser()
	{	
		$data = json_decode(file_get_contents('php://input'), true);
		$result_file=$data;
		$language ="";
		$lang="";

		$lang  =$data['lang'];
			
		switch ($lang) {
			case 'fr': 
				$language = "french";
				break;
			case 'en':
				$language = "english";
				break;
			case 'es':
				$language = "espagnol";
				break;
			case 'nl':
				$language = "neerlandais";
				break;
		}
		$this->session->set_userdata('site_lang', $language);
									
		$config = array(
							'upload_path' => "./documents/",
							'allowed_types' => "gif|jpg|png|jpeg|pdf",
							'overwrite' => TRUE,
							'max_size' => "8000000"
						);
		$this->load->library('upload', $config);
		$date = new DateTime('now');
		$resultNow = $date->format('Y-m-d H:i:s');
		$dateNow = $date->format('Y-m-d');
		$insertdata = array();
		if ($data['inscription']['valueTypeUser']=="C") {
			if ($data['checked_modifPwd']==true) {
						
				$insert = array(
							'username'  => $data['inscription']['valueFirstname'],
							'name'      => $data['inscription']['valueName'],
							'email'     => $data['inscription']['valueEmail'],
							'password'  => md5($data['inscription']['valuePassword']),
							'gender'    => $data['inscription']['valueSexe'],
							'tel'       => $data['inscription']['valuePhone'],
							'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
							'pays'   => $data['inscription']['valuePays'],
							'ville'   => $data['inscription']['valueVille'],
							'codepostal'   => $data['inscription']['valueCode_postal'],
							'rue'   => $data['inscription']['valueRue'],
							'bicPaiementFirst'   => null,
							'name_bankPaiementFirst'   => null,
							'ribPaiementFirst'=> null,
							'ribUploadFirst'=> null,
							'carteGrise'=> "",
							'idEtude'=> $data['id_etude'],
							'dateModifPwd'   => $dateNow
						);
				$insertdata = $insert;
			}else{
				$insert = array(
							'username'  => $data['inscription']['valueFirstname'],
							'name'      => $data['inscription']['valueName'],
							'email'     => $data['inscription']['valueEmail'],
							'gender'    => $data['inscription']['valueSexe'],
							'tel'       => $data['inscription']['valuePhone'],
							'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
							'pays'   => $data['inscription']['valuePays'],
							'ville'   => $data['inscription']['valueVille'],
							'codepostal'   => $data['inscription']['valueCode_postal'],
							'rue'   => $data['inscription']['valueRue'],
							'bicPaiementFirst'   => null,
							'name_bankPaiementFirst'   => null,
							'ribPaiementFirst'=> null,
							'ribUploadFirst'=> null,
							'carteGrise'=> "",
							'idEtude'=> $data['id_etude'],
							'dateModifPwd'   => $dateNow
						);
				$insertdata = $insert;
			}
		}else{
			if ($data['checked_modifPwd']==true) {
				$insert = array(
						'username'  => $data['inscription']['valueFirstname'],
						'name'      => $data['inscription']['valueName'],
						'email'     => $data['inscription']['valueEmail'],
						'password'  => md5($data['inscription']['valuePassword']),
						'gender'    => $data['inscription']['valueSexe'],
						'tel'       => $data['inscription']['valuePhone'],
						'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
						'pays'   => $data['inscription']['valuePays'],
						'ville'   => $data['inscription']['valueVille'],
						'codepostal'   => $data['inscription']['valueCode_postal'],
						'rue'   => $data['inscription']['valueRue'],
						'bicPaiementFirst'   => $data['inscription']['valueBic'],
						'name_bankPaiementFirst'   => $data['inscription']['valueName_bank'],
						'ribPaiementFirst'=> strip_tags($data['symbole_rib']).strip_tags($data['inscription']['valueRib']),
						'ribUploadFirst'=> $data['file_name'],
						'carteGrise'=> "",
						'idEtude'=> $data['id_etude'],
						'dateModifPwd'   => $dateNow,
					);
				$insertdata = $insert;
			}else{
				$insert = array(
							'username'  => $data['inscription']['valueFirstname'],
							'name'      => $data['inscription']['valueName'],
							'email'     => $data['inscription']['valueEmail'],
							'gender'    => $data['inscription']['valueSexe'],							
							'tel'       => $data['inscription']['valuePhone'],
							'adresse'   => $data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays'],
							'pays'   => $data['inscription']['valuePays'],
							'ville'   => $data['inscription']['valueVille'],
							'codepostal'   => $data['inscription']['valueCode_postal'],
							'rue'   => $data['inscription']['valueRue'],
							'bicPaiementFirst'   => $data['inscription']['valueBic'],
							'name_bankPaiementFirst'   => $data['inscription']['valueName_bank'],
							'ribPaiementFirst'=> strip_tags($data['symbole_rib']).strip_tags($data['inscription']['valueRib']),
							'ribUploadFirst'=> $data['file_name'],
							'carteGrise'=> "",
							'idEtude'=> $data['id_etude'],
							'dateModifPwd'   => $dateNow,
						);
				$insertdata = $insert;
			}
		}
				//echo json_encode($resultNow);
		$checkUser = $this->userModel->getUserByEmailId($data['inscription']['valueEmail'],$data['id_user']);
		if (!empty($checkUser)) {
			
			$response=array(
				'status'=>false,
				'type'=>"email_otherUser"
			);
			echo json_encode($response);
		}else{
		
			$user_id = $this->userModel->updateUserMobile($insertdata,$data['id_user']);
			$this->lang->load('information', $language);
			if ($user_id != null ){
				$message  = trans('hello') .' '.$data['inscription']['valueName']." ".$data['inscription']['valueFirstname'] . ', ';
				$message .= "\r\n";
				$message .= "\r\n";
				$message .= trans('modif_compte_mobile') ;
				$message .= "\r\n";
				$message .= trans('nometprenom') .": ".$data['inscription']['valueName'] ."  ".$data['inscription']['valueFirstname'];
				$message .= "\r\n";
				$message .= utf8_encode(trans('email') ).": ".$data['inscription']['valueEmail'];
				$message .= "\r\n";
				$message .= utf8_encode(trans('phones') ).": ".$data['inscription']['valuePhone'];
				$message .= "\r\n";
				$message .= utf8_encode(trans('adresse_completes') )." ".utf8_encode($data['inscription']['valueRue']." ".$data['inscription']['valueVille']." ".$data['inscription']['valuePays']);
				$message .= "\r\n";
				$message .= utf8_encode(trans('rib') ).": ".strip_tags($data['symbole_rib']).strip_tags($data['inscription']['valueRib']);
				$message .= "\r\n";
				if(empty($data['inscription']['valuePassword'])){
					$message .= utf8_encode(trans('label_password_nochange') );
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
				$this->email->to($data['inscription']['valueEmail']);
				$this->email->subject(trans('modif_compte_mobile2') );
				$this->email->message($message)  ;
				$this->email->send();// si echec d envoi mail
				
				$response=array(
					'status'=>true
				);
				echo json_encode($response);
			}else{
				$response=array(
							'status'=>false,
							'type'=>"modification_fail"
				);
				echo json_encode($response);
			}
		}
	}
	/**
     *  Deconnexion utilisateur
     *  @author Bruce
     *  @version 1.1.4
     */
	public function deconnexionUser()
	{	
		$data = json_decode(file_get_contents('php://input'), true);
		$date = new DateTime('now');
		$resultNow = $date->format('Y-m-d H:i:s');
		$insert = array(
			'dateSingoff'  => $resultNow
		);
		$user_id = $this->userModel->updateUserMobile($insert,$data['id_user']);
		$response=array(
			'status'=>true
		);
		echo json_encode($response);
	}
}