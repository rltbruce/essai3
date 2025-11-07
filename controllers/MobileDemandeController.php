<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des Demandes PRS
 * @author Bruce
 * @version 1.1.4
 *
 */
class MobileDemandeController extends CI_Controller {
    /**
     *  Construteur de la classe Demandes
     *  Chargement de tous les models demandes
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        
        parent::__construct();        
        $this->load->model('user');       
        $this->load->model('demandeModel');	      
        $this->load->model('etudeModel');	      
        $this->load->model('baremekmcoefficientMobile_model');
        $this->load->model('Audittrail');	
        $this->load->model('demande');	
        $this->load->model('nature');
        $this->load->model('baremekmcv_model');
        $this->load->model('messageModel');
    }

    /**
     * Récuperation des demandes par utilisateur
     * @author Bruce
     * @version 1.1.4
     *
     */
    public function getDemandeById_userDevise(){
		$json = json_decode(file_get_contents('php://input'), true);
		$demande = $this->demandeModel->getDemandeById_userDevise($json['id_user'],$json['devise']);
		$nbr_patientNonLu =  $this->messageModel->getRowsPatientNonLu($json['id_user']);
		$nbr_message=0;
		if (count($nbr_patientNonLu)!=0) {
			$nbr_message=$nbr_patientNonLu[0]->nb;
		}
		$response=array(
			'demande'=>$demande,
			'nbr_chat'=>$nbr_message
		  );	
		echo json_encode($response);
	}
    /**
     * Récuperation des demandes ci par utilisateur et etude
     * @author Bruce
     * @version 1.1.4
     *
     */
    public function getDemandeCiById_userCode_etude(){
		$json = json_decode(file_get_contents('php://input'), true);
		$demande = $this->demandeModel->getDemandeCiById_userId_etude($json['id_user'],$json['id_etude']);
		$nbr_patientNonLu =  $this->messageModel->getRowsPatientNonLu($json['id_user']);
		$nbr_message=0;
		if (count($nbr_patientNonLu)!=0) {
			$nbr_message=$nbr_patientNonLu[0]->nb;
		}
		$response=array(
			'demande'=>$demande,
			'nbr_chat'=>$nbr_message
		  );
		echo json_encode($response);
	}
  /**
     * Récuperation des demandes par Id
     * @author Bruce
     * @version 1.1.4
     *
     */
    public function getDemandeById(){
		$nature = array();
      	$allnature = array();
      	$allchevaux = array();
      	$json = json_decode(file_get_contents('php://input'), true);
      	$demande = $this->demandeModel->findById($json['id_demande']);
	  	if (!is_null($demande)){
		$nature = $this->demandeModel->findnatureById($demande->nature);
		}
      $allnature = $this->demandeModel->getAllNature();
      $allchevaux = $this->demandeModel->getAllChevaux();
      $chevaux = $this->baremekmcoefficientMobile_model->getchevauxByIdObjet($demande->id_nb_cv);
	  $date_v=explode("/",$demande->date);
            $annee=0;
            if (count($date_v)!=0) {
                $annee = $date_v[2];
            }
			$bareme = array();	
		if (!is_null($chevaux)) {
			$bareme = $this->baremekmcoefficientMobile_model->getbaremkmByIdAnnee($chevaux->id,$annee);
		}
     // 
      $response=array(
        'demande'=>$demande,
        'allnature'=>$allnature,
        'nature'=>$nature,
        'chevaux'=>$chevaux,
        'allchevaux'=>$allchevaux,
        'bareme'=>$bareme
      );
	 /*$response=array(
        'demande'=>$demande,
        'allnature'=>$allnature,
        'nature'=>$nature,
        'chevaux'=>array(),
        'allchevaux'=>array(),
        'bareme'=>array()
      );*/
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
        $nocentre="";
        $nopatient="";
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
		if ($_POST['nocentre']!="") {
			$nocentre = strip_tags($_POST['nocentre']);
		}
		if ($_POST['nopatient']!="") {
			$nopatient = strip_tags($_POST['nopatient']);
		}
		$initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
		$filenameRib = "RIB_".$codeEtude."_".$nocentre."_".$initiale."_".$nopatient. "_" . date("Ymdhis");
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
	}
    /**
     *  Insertion du fichier PJ
     *  @author Bruce
     *  @version 1.1.4
     */
    public function setFilePj()
	{
		$replace=array('e','e','e','a','o','c','_','AE','N','OE','A','C');
		$search= array('é','è','ê','à','ö','ç',' ','Æ','Ñ','Œ','Å','Ç');
		$nom="";
        $prenom="";
        $codeEtude="";
        $nocentre="";
        $nopatient="";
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
		if ($_POST['nocentre']!="") {
			$nocentre = strip_tags($_POST['nocentre']);
		}
		if ($_POST['nopatient']!="") {
			$nopatient = strip_tags($_POST['nopatient']);
		}
		$initiale ="";
        if ($prenom != "" && $nom != ""){
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
		$filenamePj = "PJ_".$codeEtude."_".$nocentre."_".$initiale."_".$nopatient. "_" . date("Ymdhis");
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
                    
            $target_dir = $this->config->item('folder_name_justificatif');                        
        	$file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenamePj .= "." . $file_extension;
                        
            $target_file = $target_dir . $filenamePj;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
        	if (file_exists($target_file)) {
                $result_file['result']=true;
                $result_file['nomFile']=$filenamePj;
            }
                       
        }
        echo json_encode($result_file);
	}

	/**
     *  Traitement modification demande
     *  @author Bruce
     *  @version 1.1.4
     */
	public function updateDemandeById()
	{	
		$data = json_decode(file_get_contents('php://input'), true);
		$getDemandeOld = $this->demandeModel->findById($data['demande']['id']);		
		$users       = $this->user->getRows(array('id'=>$data['id_user']));
		$result_file=$data;
											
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
		$id_nbr_cv=null;
		$lieu_d = null;
		$lieu_a = null;
		$dista = null;
		if ($data['showChevaux']==true) {
			$id_nbr_cv = $data['demande']['id_nb_cv'];
			if ($data['showDepart_arrivee']==true && $data['showDistance']==true) {	
				$lieu_d = $data['demande']['lieu_depart'];
				$lieu_a = $data['demande']['lieu_arrivee'];
				$dista = $data['demande']['distance_trajet'];
			}else if($data['showDepart_arrivee']==true && $data['showDistance']==false) {
				$lieu_d = $data['demande']['lieu_depart'];
				$lieu_a = $data['demande']['lieu_arrivee'];
				$dista = null;
			}else if($data['showDepart_arrivee']==false && $data['showDistance']==true) {
				$lieu_d = null;
				$lieu_a = null;
				$dista = $data['demande']['distance_trajet'];
			}else{
				$lieu_d = null;
				$lieu_a = null;
				$dista = null;
      		}
		}else{
			$id_nbr_cv = null;
		}
		$noms = $data['demande']['nom'];
		$prenoms = $data['demande']['prenom'];
		$initialesPatient="";
		if ($prenoms != "" && $noms != "") {
		$initialesPatient = ucfirst($prenoms[0]) . ucfirst($noms[0]);
		}
		$ribUpload = $getDemandeOld->ribUpload;
		$justificatif = $getDemandeOld->justificatif;
		if ($data['file_nameRib']!="") {
			$ribUpload = $data['file_nameRib'];
		}
		if ($data['file_namePj']!="") {
			$justificatif = $data['file_namePj'];
		}
		$insert = array(
		'noCentre'          => $data['demande']['noCentre'],
		'typePaiement'      => $data['demande']['typePaiement'],
		'noPatient'         => $data['demande']['noPatient'],
		'nom'               => $data['demande']['nom'],
		'prenom'            => $data['demande']['prenom'],
		'nomPaiement'       => $data['demande']['nomPaiement'],
		'initialesPatient'  => $initialesPatient,
		'emailPaiement'     => $data['demande']['emailPaiement'],
		'telephonePaiement' => $data['demande']['telephonePaiement'],
		'adressePaiement'   => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
		'paysPaiement'   => $data['demande']['paysPaiement'],
		'villePaiement'   => $data['demande']['villePaiement'],
		'codepostalPaiement'   => $data['demande']['codepostalPaiement'],
		'ruePaiement'   => $data['demande']['ruePaiement'],
		'nature'            => $data['demande']['nature'],
		'id_nb_cv'             => $id_nbr_cv,
		'date'              => $data['demande']['date'],
		'lieu_depart'       => $lieu_d,
		'numero_cheque'     => $data['demande']['numero_cheque'],
		'lieu_arrivee'      => $lieu_a,
		'cout'              => $data['demande']['cout'],
		'distance_trajet'   => $dista,
		'ribPaiement'       => $data['demande']['symboleRib'].$data['demande']['ribPaiement'],
		'dateTreatment'     =>$dateNow,
		'bicPaiement'       =>$data['demande']['bicPaiement'],
		'name_bankPaiement' =>$data['demande']['name_bankPaiement'],
		'justificatif'	=>$justificatif,
		'ribUpload'	=>$ribUpload,
		'accompagnateur'=>$data['demande']['accompagnateur']
		);	
		$valcheckdoublon = array(
			'idEtude' => intval($data['demande']['idEtude']),
			'noCentre' =>$data['demande']['noCentre'],
			'noPatient' => $data['demande']['noPatient'],
			'nature' => $data['demande']['nature'],
			'date' => $data['demande']['date'],
			'cout' => floatval($data['demande']['cout']),
			'accompagnateur' => floatval($data['demande']['accompagnateur']),
			'id' => $data['demande']['id']
		);
		$checkDoublon =array();
		if (intval($data['demande']['idEtude'])==183) {                                
			$checkDoublongeneral = $this->demandeModel->getDoublonModificationida205($valcheckdoublon);
			
			if (count($checkDoublongeneral)!=0) {
				$checkDoublon=$checkDoublongeneral;
			}else{
				
				if(intval($data['demande']['nature']) == 1 || intval($data['demande']['nature']) == 3 || intval($data['demande']['nature']) == 13 ||intval($data['demande']['nature']) == 15 ||intval($data['demande']['nature']) == 18){
					$checkDoublon=$this->demandeModel->getDoublonModificationAller($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 2 || intval($data['demande']['nature']) == 4 || intval($data['demande']['nature']) == 14 ||intval($data['demande']['nature']) == 16 ||intval($data['demande']['nature']) == 19){
					$checkDoublon=$this->demandeModel->getDoublonModificationRetour($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 25 || intval($data['demande']['nature']) == 26 || intval($data['demande']['nature']) == 27 ||intval($data['demande']['nature']) == 28 ||intval($data['demande']['nature']) == 29){
					$checkDoublon=$this->demandeModel->getDoublonModificationAllerRetour($valcheckdoublon);
				}
			}
		}else{                                
			$checkDoublongeneral = $this->demandeModel->getDoublonModification($valcheckdoublon);
			if (count($checkDoublongeneral)!=0) {
				$checkDoublon=$checkDoublongeneral;
			}else{
				
				if(intval($data['demande']['nature']) == 1 || intval($data['demande']['nature']) == 3 || intval($data['demande']['nature']) == 13 ||intval($data['demande']['nature']) == 15 ||intval($data['demande']['nature']) == 18){
					$checkDoublon=$this->demandeModel->getDoublonModificationAller($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 2 || intval($data['demande']['nature']) == 4 || intval($data['demande']['nature']) == 14 ||intval($data['demande']['nature']) == 16 ||intval($data['demande']['nature']) == 19){
					$checkDoublon=$this->demandeModel->getDoublonModificationRetour($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 25 || intval($data['demande']['nature']) == 26 || intval($data['demande']['nature']) == 27 ||intval($data['demande']['nature']) == 28 ||intval($data['demande']['nature']) == 29){
					$checkDoublon=$this->demandeModel->getDoublonModificationAllerRetour($valcheckdoublon);
				}
			}
		}	
	
		if (count($checkDoublon)!=0) {
			$response=array(
				'status'=>false,
				'statusdoublon'=>true,
				'de'=>$checkDoublon
			);
			echo json_encode($response);
		}else{
			$update = $this->demandeModel->updateDemandeByid($insert,$data['demande']['id']);
			//$update = null;
			if (!is_null($update)){		
				$arr_oldvalue = array(
					'noCentre'          => $getDemandeOld->noCentre ,
					'typePaiement'      => $getDemandeOld->typePaiement,
					'noPatient'         => $getDemandeOld->noPatient ,
					'nom'               => $getDemandeOld->nom,
					'prenom'            => $getDemandeOld->prenom ,
					'nomPaiement'       => $getDemandeOld->nomPaiement,
					'emailPaiement'     => $getDemandeOld->emailPaiement,
					'telephonePaiement' => $getDemandeOld->telephonePaiement,
					'adressePaiement'   => $getDemandeOld->adressePaiement ,
					'paysPaiement'      => $getDemandeOld->paysPaiement ,
					'villePaiement'     => $getDemandeOld->villePaiement ,
					'codepostalPaiement' => $getDemandeOld->codepostalPaiement ,
					'ruePaiement'       => $getDemandeOld->ruePaiement ,
					'nature'            => $getDemandeOld->nature ,
					'id_nb_cv' => $getDemandeOld->id_nb_cv,
					'date'            => $getDemandeOld->date,
					'cout'              => $getDemandeOld->cout ,
					'ribPaiement'       => $getDemandeOld->ribPaiement,
					'bicPaiement'       => $getDemandeOld->bicPaiement,
					'name_bankPaiement' => $getDemandeOld->name_bankPaiement
				);
				$datas = array(
					'id_user'      => $users['id'],
					'id_demande'   => $data['demande']['id'],
					'mail'         => $users['email'],
					'pseudo'       => $users['name'],
					'prenom'       => $users['username'],
					'action'       => 'MODIFY_REFUSE_NEW_REQUEST',
					'date_modif'   => $resultNow,
					'role'         => $users['role'],
					//'ip'           => $this->getClientIpServer(),
					'detail_modif'  => $this->detail_auditrail($arr_oldvalue,$insert)
				);
				$this->Audittrail->insertData($datas);  
				$response=array(
					'status'=>true,
					'nature'=>$datas
				);
				echo json_encode($response);
			}else{
				$response=array(
							'status'=>false,
							'statusdoublon'=>false
				);
				echo json_encode($response);
			}
		}		
		
	}
	/**
     *
     * @return String $ipaddress : adresse Ip utilisateur connecté
     * @author Bruce
     * @version 1.1.4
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
     * Comparaison du tableau de chaines $old et $current
     * @param array $old
     * @param array $current
     * @return String $donnee_modif  
     */
	public function detail_auditrail($old, $current){
        $nature1_code=""; 
		$nature2_code =""; 
		if(isset($old['nature'])!=null && isset($old['nature'])!="")
		{			
			$nature1 = $this->demandeModel->getNatureById($old['nature']);
			$nature1_code = $nature1->code;
		}
		
		if(isset($current['nature'])!=null && isset($current['nature'])!="")
		{	
			$nature2 = $this->demandeModel->getNatureById($current['nature']);
			$nature2_code = $nature2->code; 
		} 
	   
		$donneeModifier=array();
		if($old['noCentre'] !== $current['noCentre']){
			$modifierCurrent=array(
				'label1'=>'num_center',
				'label2'=>'changeto',
				'oldVal'=>$old['noCentre'],
				'newVal'=>$current['noCentre']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['noPatient'] !== $current['noPatient']){
			$modifierCurrent=array(
				'label1'=>'num_patient',
				'label2'=>'changeto',
				'oldVal'=>$old['noPatient'],
				'newVal'=>$current['noPatient']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		if(isset($current['nature'])!=null && isset($current['nature'])!="")
		{
			if($nature1_code!== $nature2_code){
				$modifierCurrent=array(
					'label1'=>'nature_of_expense',
					'label2'=>'changeto',
					'oldVal'=>$nature1_code,
					'newVal'=>$nature2_code
				);
				array_push($donneeModifier,$modifierCurrent);
			}
		}
		if(floatval($old['cout']) !== floatval($current['cout'])){
			$modifierCurrent=array(
				'label1'=>'total_cost_including_tax',
				'label2'=>'changeto',
				'oldVal'=>$old['cout'],
				'newVal'=>$current['cout']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['date'] !== $current['date']){
			$modifierCurrent=array(
				'label1'=>'date_visit',
				'label2'=>'changeto',
				'oldVal'=>$old['date'],
				'newVal'=>$current['date']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['typePaiement'] !== $current['typePaiement']){
			$modifierCurrent=array(
				'label1'=>'type_paiement',
				'label2'=>'changeto',
				'oldVal'=>$old['typePaiement'],
				'newVal'=>$current['typePaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		                    
			// NOM PATIENT
			if($old['nom'] !== $current['nom']){
				$modifierCurrent=array(
					'label1'=>'name',
					'label2'=>'changeto',
					'oldVal'=>$old['nom'],
					'newVal'=>$current['nom']
				);
				array_push($donneeModifier,$modifierCurrent);
			}

			// PRENOM PATIENT
			if($old['prenom'] !== $current['prenom']){
				$modifierCurrent=array(
					'label1'=>'firstname',
					'label2'=>'changeto',
					'oldVal'=>$old['prenom'],
					'newVal'=>$current['prenom']
				);
				array_push($donneeModifier,$modifierCurrent);
			}			
		
			if($old['nomPaiement'] !== $current['nomPaiement']){
				$modifierCurrent=array(
					'label1'=>'payment_name',
					'label2'=>'changeto',
					'oldVal'=>$old['nomPaiement'],
					'newVal'=>$current['nomPaiement']
				);
				array_push($donneeModifier,$modifierCurrent);
			}

		if($old['adressePaiement'] !== $current['adressePaiement']){
			$modifierCurrent=array(
				'label1'=>'payment_address',
				'label2'=>'changeto',
				'oldVal'=>$old['adressePaiement'],
				'newVal'=>$current['adressePaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}

		if($old['codepostalPaiement'] !== $current['codepostalPaiement']){
			$modifierCurrent=array(
				'label1'=>'codepostalPaiement',
				'label2'=>'changeto',
				'oldVal'=>$old['codepostalPaiement'],
				'newVal'=>$current['codepostalPaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		if($old['emailPaiement'] !== $current['emailPaiement']){
			$modifierCurrent=array(
				'label1'=>'email_address',
				'label2'=>'changeto',
				'oldVal'=>$old['emailPaiement'],
				'newVal'=>$current['emailPaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['telephonePaiement'] !== $current['telephonePaiement']){
			$modifierCurrent=array(
				'label1'=>'payment_phone',
				'label2'=>'changeto',
				'oldVal'=>$old['telephonePaiement'],
				'newVal'=>$current['telephonePaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['ribPaiement'] !== $current['ribPaiement']){
			$modifierCurrent=array(
				'label1'=>'RIB',
				'label2'=>'changeto',
				'oldVal'=>$old['ribPaiement'],
				'newVal'=>$current['ribPaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['bicPaiement'] !== $current['bicPaiement']){
			$modifierCurrent=array(
				'label1'=>'bicPaiement',
				'label2'=>'changeto',
				'oldVal'=>$old['bicPaiement'],
				'newVal'=>$current['bicPaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
		if($old['name_bankPaiement'] !== $current['name_bankPaiement']){
			$modifierCurrent=array(
				'label1'=>'name_bank',
				'label2'=>'changeto',
				'oldVal'=>$old['name_bankPaiement'],
				'newVal'=>$current['name_bankPaiement']
			);
			array_push($donneeModifier,$modifierCurrent);
		}
		
	if(isset($current['id_nb_cv']))
	{	
		$nb_cv1 = $this->baremekmcv_model->getById($old['id_nb_cv']);
		$nb_cvold = $nb_cv1->nombre_cheveaux;
		$nb_cv2 = $this->baremekmcv_model->getById($current['id_nb_cv']);
		$nb_cvnew = $nb_cv2->nombre_cheveaux;		
		if($old['id_nb_cv'] !== $current['id_nb_cv']){
			$modifierCurrent=array(
				'label1'=>'choose_the_number_of_horses',
				'label2'=>'changeto',
				'oldVal'=>$nb_cvold,
				'newVal'=>$nb_cvnew
			);
			array_push($donneeModifier,$modifierCurrent);
		}
	} 
				
	//return json_encode($nature1);
		return json_encode($donneeModifier);
	}
	
  /**
     * Récuperation des demandes par Id
     * @author Bruce
     * @version 1.1.4
     *
     */
    public function getinitvalueformulaire(){		
		$json = json_decode(file_get_contents('php://input'), true);
		$allpatient = $this->demandeModel->getAllpatientByuser($json['id_user']);
	   // 
		$response=array(
		  'patient'=>$allpatient
		);
		echo json_encode($response);
	}

	public function formulaireEtape1()
    {
        $json = json_decode(file_get_contents('php://input'), true);

            $codeEtude = ltrim(rtrim($json['demande']['codeEtude']));
			$noCentre = ltrim(rtrim($json['demande']['noCentre']));
			$idDevise = $json['idDevise'];
            $id = $json['id_user'];
			$user = $this->user->getUserById($id);

            $checkEtude = $this->demandeModel->getEtudeByCodeAndDevise($codeEtude,$idDevise);
                
            if(count($checkEtude)!=0){
				$checkCentre = $this->demandeModel->getNoCentreByNoAndEtude($noCentre,$checkEtude[0]->id);
				if ($user[0]->type_user=="C") {
					$checkCentreUser = $this->demandeModel->checkNumCentreByEtudeAndId($noCentre,$checkEtude[0]->id,$user[0]->id);
					if (empty($checkCentreUser)) {
						$this->demandeModel->insertNumcentreAndEtudeUser($noCentre,$checkEtude[0]->id,$user[0]->id);
					}
				}
                //$checkCentre=array();
                if (count($checkCentre)!=0){
					$symboleListe = $this->demandeModel->getListeSymbole();
					$response = array(
						'statutEtude'=>true,
						'statutCentre'=>true,
						'etude'=>$checkEtude[0],
						'user'=>$user[0],
						'symboleListe'=>$symboleListe,
						'dateReception'=>date("d/m/Y"),
						'dateTreatment'=>date("d/m/Y")
					);
					echo json_encode($response);
                }else{
					$response = array(
						'statutEtude'=>true,
						'statutCentre'=>false,
						'etude'=>$checkEtude[0]->id,
						'dateReception'=>date("d/m/Y"),
						'dateTreatment'=>date("d/m/Y")
					);
					echo json_encode($response);
                }
                   // redirect('home/form');
            }else{
                $response = array(
					'statutEtude'=>false,
					'statutCentre'=>false,
					'etude'=>array(),
					'dateReception'=>date("d/m/Y"),
					'dateTreatment'=>date("d/m/Y")
				);
				echo json_encode($response);
            }
             
        
	
    }
	 /**
    * /check doublon demande 
    * @author Bruce
    * @version 1.1.4
    */
    public function checkDoublonDemande() 
    {
        $noCentre         = $this->input->post('noCentre',true);
        $noPatient         = $this->input->post('noPatient',true);
        $idEtude          = $this->input->post('idEtude',true);
        $nature            = $this->input->post('nature',true);
        $date              = $this->input->post('date',true);
        $cout              = $this->input->post('cout',true);
        $id              = $this->input->post('id',true);
        $dataCherchDoublon = array(
                                
            'noCentre'          => $noCentre,
            'noPatient'         => $noPatient,
            'idEtude'           => intval($idEtude),
            'nature'            => $nature,
            'date'              => $date,
            'cout'              => floatval($cout),
            'id'                =>$id);
        $double=array();
        $double=$this->demande->getDoublonVerificationValidation($dataCherchDoublon); 
        $data=array();
        $data['result']=false;
       // $data['donnee']=$dataCherchDoublon;
        if (count($double)!=0) {
            $data['result']=true;
        }else{
            $dataCherchDoublonnature = array(
                'noCentre'          => $noCentre,
                'noPatient'         => $noPatient,
                'idEtude'           => intval($idEtude),
                'date'              => $date,
                'id'                =>$id);
            $double_nature=array();
            if(intval($nature) == 1 || intval($nature) == 3 || intval($nature) == 13 ||intval($nature) == 15 ||intval($nature) == 18){
                $double_nature=$this->demande->getDoublonNatureVerifValidAller($dataCherchDoublonnature);
            }
            if(intval($nature) == 2 || intval($nature) == 4 || intval($nature) == 14 ||intval($nature) == 16 ||intval($nature) == 19){
                $double_nature=$this->demande->getDoublonNatureVerifValidRetour($dataCherchDoublonnature);
            }
            if(intval($nature) == 25 || intval($nature) == 26 || intval($nature) == 27 ||intval($nature) == 28 ||intval($nature) == 29){
                $double_nature=$this->demande->getDoublonNatureVerifValidAllerRetour($dataCherchDoublonnature);
            }
            if (count($double_nature)!=0) {
                $data['result']=true;
            }
        }
        echo json_encode($data); 
    }
	/**
	   * Récuperation des données d'initialisation du formulaire
	   * @author Bruce
	   * @version 1.1.4
	   *
	   */
	  /*public function getInitData(){

		$allnature = $this->demandeModel->getAllNature();
		$allchevaux = $this->demandeModel->getAllChevaux();
	   // 
		$response=array(
		  'allnature'=>$allnature,
		  'allchevaux'=>$allchevaux
		);
		echo json_encode($response);
	  }*/
	  public function getInitData(){
		$json = json_decode(file_get_contents('php://input'), true);
		$allnature = $this->demandeModel->getAllNature();
		$allchevaux = $this->demandeModel->getAllChevaux();
		$tiers = array();
	   // 
	   if ($json['typeUser']=="P" || $json['typeUser']=="T") {

			$id_createur =$json['id_user'];			
			$tiers =    $this->demandeModel->getTiersByCreateur($id_createur);

		}else{

			$id_centreInvestigation=$json['id_user'];			                
			$tiers =    $this->demandeModel->getTiersByCI($id_centreInvestigation);
		}
		$response=array(
			'allnature'=>$allnature,
			'allchevaux'=>$allchevaux,
			'tiers'=>$tiers
		  );
		  echo json_encode($response);
	}  
    public function checkFirstFileRib(){
		$json = json_decode(file_get_contents('php://input'), true);
        $url = $this->config->item('folder_name_rib');
        $result_file['result']=false;
        if (file_exists($url.$json['fileRib'])) {
            $result_file['result']=true;
        }
        echo json_encode($result_file);
    }
	public function checkLastFileRibPatient(){
		$json = json_decode(file_get_contents('php://input'), true);
		$url = $this->config->item('folder_name_rib');
		$dataRibPaiementPatient = array();
		$data = array();
        if ($json["typeUser"]=="P" || $json["typeUser"]=="T") {
            $dataRibPaiementPatient = $this->demandeModel->getLastFileRibPatientP($json["id_user"]);
        }
        if ($json["typeUser"]=="C") {
			//if ($json["id_patient"]!="0") {
				$dataRibPaiementPatient= $this->demandeModel->getLastFileRibPatientC($json["id_patient"]);
			//}
        }
		if (count($dataRibPaiementPatient)!=0) {
			$i=1;
			foreach ($dataRibPaiementPatient as $key => $value) 
            {	
				if (file_exists($url.$value->ribUpload) && $value->bicPaiement!="" && $value->ribPaiement!="" && $value->name_bankPaiement!="") {	

					/*$data[$i]['id'] = $value->id;
					$data[$i]['ribPaiement'] = $value->ribPaiement;
					$data[$i]['bicPaiement'] = $value->bicPaiement;
					$data[$i]['ribUpload'] = $value->ribUpload;
					$data[$i]['name_bankPaiement'] = $value->name_bankPaiement;*/
					$data1['id'] = $value->id;
					$data1['ribPaiement'] = $value->ribPaiement;
					$data1['bicPaiement'] = $value->bicPaiement;
					$data1['ribUpload'] = $value->ribUpload;
					$data1['name_bankPaiement'] = $value->name_bankPaiement;
					$data1['symboleRib'] = $value->symboleRib;
					array_push($data, $data1);
					$i=$i+1;
				}
            }
		}
        echo json_encode($data);
        
    } 
	public function checkLastFileRibTier(){
		$json = json_decode(file_get_contents('php://input'), true);
		$url = $this->config->item('folder_name_rib');
		$dataRibPaiementPatient = array();
		$data = array();
        $dataRibPaiementPatient= $this->demandeModel->getLastFileRibTier($json["id_patient"]);
      
		if (count($dataRibPaiementPatient)!=0) {
			$i=1;
			foreach ($dataRibPaiementPatient as $key => $value) 
            {	
				if (file_exists($url.$value->ribUpload) && $value->ribPaiement!="" && $value->bicPaiement!="" && $value->name_bankPaiement!="") {	
					$data1['id'] = $value->id;
					$data1['ribPaiement'] = $value->ribPaiement;
					$data1['bicPaiement'] = $value->bicPaiement;
					$data1['ribUpload'] = $value->ribUpload;
					$data1['name_bankPaiement'] = $value->name_bankPaiement;
					$data1['symboleRib'] = $value->symboleRib;
					array_push($data, $data1);
					$i=$i+1;
				}
            }
		}
        echo json_encode($data);
        
    }

	/**
     *  Traitement insertion demande
     *  @author Bruce
     *  @version 1.1.4
     */
	public function insertDemande()
	{
		$data = json_decode(file_get_contents('php://input'), true);	
		//$users       = $this->user->getRows(array('id'=>$data['id_user']));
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
		$dateNow2 = $date->format('d/m/Y');
		$insertdata = array();
		$id_nbr_cv=null;
		$lieu_d = "";
		$lieu_a = "";
		$dista = "";
		if ($data['showChevaux']==true) {
			$id_nbr_cv = $data['demande']['id_nb_cv'];
			if ($data['showDepart_arrivee']==true && $data['showDistance']==true) {	
				$lieu_d = $data['demande']['lieu_depart'];
				$lieu_a = $data['demande']['lieu_arrivee'];
				$dista = $data['demande']['distance_trajet'];
			}else if($data['showDepart_arrivee']==true && $data['showDistance']==false) {
				$lieu_d = $data['demande']['lieu_depart'];
				$lieu_a = $data['demande']['lieu_arrivee'];
				$dista = "";
			}else if($data['showDepart_arrivee']==false && $data['showDistance']==true) {
				$lieu_d = "";
				$lieu_a = "";
				$dista = $data['demande']['distance_trajet'];
			}else{
				$lieu_d = "";
				$lieu_a = "";
				$dista = "";
			}
		}else{
			$id_nbr_cv = null;
		}
	$noms = $data['demande']['nom'];
	$prenoms = $data['demande']['prenom'];
	$initialesPatient="";
	if ($prenoms != "" && $noms != "") {
	$initialesPatient = ucfirst($prenoms[0]) . ucfirst($noms[0]);
	}
	$id_patient="0";
	if ($data['demande']['id_patient']!="" && $data['demande']['id_patient']!="0" && $data['demande']['id_patient']!=null){
		$id_patient=$data['demande']['id_patient'];
	}

	 $insert = array(
		'noCentre'          => $data['demande']['noCentre'],
		'typePaiement'      => $data['demande']['typePaiement'],
		'noPatient'         => $data['demande']['noPatient'],
		'nom'               => $data['demande']['nom'],
		'prenom'            => $data['demande']['prenom'],
		'nomPaiement'       => $data['demande']['nomPaiement'],
		'initialesPatient'  => $initialesPatient,
		'emailPaiement'     => $data['demande']['emailPaiement'],
		'telephonePaiement' => $data['demande']['telephonePaiement'],
		'adressePaiement'   => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
		'paysPaiement'   => $data['demande']['paysPaiement'],
		'villePaiement'   => $data['demande']['villePaiement'],
		'codepostalPaiement'   => $data['demande']['codepostalPaiement'],
		'ruePaiement'   => $data['demande']['ruePaiement'],
		'nature'            => $data['demande']['nature'],
		'id_nb_cv'             => $id_nbr_cv,
		'date'              => $data['demande']['date'],
		'lieu_depart'       => $lieu_d,
		'numero_cheque'     => $data['demande']['numero_cheque'],
		'lieu_arrivee'      => $lieu_a,
		'cout'              => $data['demande']['cout'],
		'distance_trajet'   => $dista,
		'ribPaiement'       => $data['demande']['symboleRib'].$data['demande']['ribPaiement'],
		'dateTreatment'     =>$dateNow2,
		'dateReception'     =>$dateNow2,
		'bicPaiement'       =>$data['demande']['bicPaiement'],
		'name_bankPaiement' =>$data['demande']['name_bankPaiement'],
		'justificatif'	=>$data['demande']['justificatif'],
		'ribUpload'	=>$data['demande']['ribUpload'],
		'accompagnateur'=>$data['demande']['accompagnateur'],
		'id_patient'=>intval($id_patient),
		'statusRib'=>$data['demande']['statusRib'],
		'statut'=>'NEW',
		'idEtude'=>intval($data['demande']['idEtude']),
		'id_user'=>$data['id_user'],
		'idDevise'=>intval($data['idDevise']),
		'nb_cv'=>"",
		'carte_grise'=>"",
		'chequeNumber'=>"",
		'paymentMethod'=>"RIB",
		'ibanPaiement'=>"",
		"verificatorComment"=>"",
		"validatorComment"=>"",
		"validatorLaboComment"=>"",
		"verificatorLaboComment"=>"",
		"payerComment"=>"",
		"laboStatus"=>"",
		"ruePatient"=>"",
		"immeublePatient"=>"",
		"zipPatient"=>"",
		"villePatient"=>"",
		"paysPatient"=>"",
		"rueTiers"=>"",
		"immeubleTiers"=>"",
		"zipTiers"=>"",
		"villeTiers"=>"",
		"paysTiers"=>"",
		"id_visite"=>0
		);	
		$valcheckdoublon = array(
			'idEtude' => intval($data['demande']['idEtude']),
			'noCentre' =>$data['demande']['noCentre'],
			'noPatient' => $data['demande']['noPatient'],
			'nature' => $data['demande']['nature'],
			'date' => $data['demande']['date'],
			'cout' => floatval($data['demande']['cout']),
			'accompagnateur' => floatval($data['demande']['accompagnateur'])
		);
		$checkDoublon =array();
		if (intval($data['demande']['idEtude'])==183) {
			$checkDoublongeneral = $this->demandeModel->getDoublonInsertionida205($valcheckdoublon);
			
			if (count($checkDoublongeneral)!=0) {
				$checkDoublon=$checkDoublongeneral;
			}else{
				
				if(intval($data['demande']['nature']) == 1 || intval($data['demande']['nature']) == 3 || intval($data['demande']['nature']) == 13 ||intval($data['demande']['nature']) == 15 ||intval($data['demande']['nature']) == 18){
					$checkDoublon=$this->demandeModel->getDoublonInsertionAller($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 2 || intval($data['demande']['nature']) == 4 || intval($data['demande']['nature']) == 14 ||intval($data['demande']['nature']) == 16 ||intval($data['demande']['nature']) == 19){
					$checkDoublon=$this->demandeModel->getDoublonInsertionRetour($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 25 || intval($data['demande']['nature']) == 26 || intval($data['demande']['nature']) == 27 ||intval($data['demande']['nature']) == 28 ||intval($data['demande']['nature']) == 29){
					$checkDoublon=$this->demandeModel->getDoublonInsertionAllerRetour($valcheckdoublon);
				}
			}
		}else{
			$checkDoublongeneral = $this->demandeModel->getDoublonInsertion($valcheckdoublon);
			if (count($checkDoublongeneral)!=0) {
				$checkDoublon=$checkDoublongeneral;
			}else{
				
				if(intval($data['demande']['nature']) == 1 || intval($data['demande']['nature']) == 3 || intval($data['demande']['nature']) == 13 ||intval($data['demande']['nature']) == 15 ||intval($data['demande']['nature']) == 18){
					$checkDoublon=$this->demandeModel->getDoublonInsertionAller($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 2 || intval($data['demande']['nature']) == 4 || intval($data['demande']['nature']) == 14 ||intval($data['demande']['nature']) == 16 ||intval($data['demande']['nature']) == 19){
					$checkDoublon=$this->demandeModel->getDoublonInsertionRetour($valcheckdoublon);
				}
				if(intval($data['demande']['nature']) == 25 || intval($data['demande']['nature']) == 26 || intval($data['demande']['nature']) == 27 ||intval($data['demande']['nature']) == 28 ||intval($data['demande']['nature']) == 29){
					$checkDoublon=$this->demandeModel->getDoublonInsertionAllerRetour($valcheckdoublon);
				}
			}
		}
		if (count($checkDoublon)!=0) {
			$response=array(
				'status'=>false,
				'statusdoublon'=>true,
				//'insert'=>$insert
			);
			echo json_encode($response);
		}else{
			
			$resi = $this->demandeModel->insertDemande($insert);
			//$resi =true;
			if ($resi) {
				$idUserPatient=0;
				$idUserTier=0;
				$idPatientCurrent= 0;
				$idTierCurrent= 0;
				$checkPatientByEmail=array();
				if ($data['typeUser']=="C") {
					if (intval($id_patient)==0) {
						if ($data['demande']['typePaiement']=="PATIENT") {
							
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserPatient=$checkUserByMail[0]->id;
							}
							$checkPatientByEmail = $this->demandeModel->getPatientByMail($data['demande']['emailPaiement']);
							//$checkPatientByEmaill=array();
							if (count($checkPatientByEmail)!=0) {
								$idPatientCurrent = $checkPatientByEmail[0]->id_patient;
								
								$dataPatient = array(
									'id_user' => intval($idUserPatient),
									'noPatient' => $data['demande']['noPatient'],
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nom'],
									'prenom' => $data['demande']['prenom'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'idEtude' => intval($data['demande']['idEtude']) ,
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'], 
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload']
								);
								$insertpatient = $this->demandeModel->updatePatient($dataPatient,$idPatientCurrent);
								$id_patient=$idPatientCurrent;
							}else{
								$dataPatient = array(
									'id_centreInvestigation' => intval($data['id_user']),
									'id_user' => intval($idUserPatient),
									'noPatient' => $data['demande']['noPatient'],
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nom'],
									'prenom' => $data['demande']['prenom'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'idEtude' => intval($data['demande']['idEtude']) ,
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'],
									'ribFirst' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'bicPaiementFirst' => $data['demande']['bicPaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementFirst' => $data['demande']['name_bankPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload'],
									'firstRibupload' => $data['demande']['ribUpload'],
									'id_createur' => intval($data['id_user'])
								);
								$insertpatient = $this->demandeModel->insertPatient($dataPatient);
								$id_patient=$insertpatient;
							}
						}else{ //tier
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserTier=$checkUserByMail[0]->id;
							}
							$checkTierByEmail = $this->demandeModel->getTierByMail($data['demande']['emailPaiement']);
							//$checkTierByEmaill=array();
							if (count($checkTierByEmail)!=0) {
								$idTierCurrent = $checkTierByEmail[0]->id_tier;
								
								$dataTier = array(
									'id_user' => intval($idUserTier),
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nomPaiement'],
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload'],
									'idEtude' => $data['demande']['idEtude']
								);
								$inserttier = $this->demandeModel->updateTier($dataTier,$idTierCurrent);
								$id_patient=$idTierCurrent;
							}else{
								$dataTier = array(
									'id_centreInvestigation' => $data['id_user'],
									'id_user' => intval($idUserTier),
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nomPaiement'],
									'ribFirst' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'],
									'bicPaiementFirst' => $data['demande']['bicPaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementFirst' => $data['demande']['name_bankPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload'],
									'firstRibupload' => $data['demande']['ribUpload'],
									'id_createur' => intval($data['id_user']),
									'idEtude' => $data['demande']['idEtude']
								);
								$inserttier = $this->demandeModel->insertTier($dataTier);
								$id_patient=$inserttier;
							}
						}
						$updatedem = $this->demandeModel->updatePatientDemande($resi,$id_patient);
					}else{ //id_patent !=0
						if ($data['demande']['typePaiement']=="PATIENT") {
							
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserPatient=$checkUserByMail[0]->id;
							}
							$dataPatient = array(
								'id_user' => intval($idUserPatient),
								'noPatient' => $data['demande']['noPatient'],
								'email' => $data['demande']['emailPaiement'],
								'nom' => $data['demande']['nom'],
								'prenom' => $data['demande']['prenom'],
								'justificatif' => $data['demande']['justificatif'],
								'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
								'tel' => $data['demande']['telephonePaiement'],
								'idEtude' => intval($data['demande']['idEtude']) ,
								'paysPaiement' => $data['demande']['paysPaiement'],
								'villePaiement' => $data['demande']['villePaiement'],
								'codepostalPaiement' => $data['demande']['codepostalPaiement'],
								'ruePaiement' => $data['demande']['ruePaiement'], 
								'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
								'bicPaiementLast' => $data['demande']['bicPaiement'],
								'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
								'lastRibupload' => $data['demande']['ribUpload']
							);
							$insertpatient = $this->demandeModel->updatePatient($dataPatient,$id_patient);
						}else{ //tier
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserTier=$checkUserByMail[0]->id;
							}
							$dataTier = array(
								'id_user' => intval($idUserTier),
								'email' => $data['demande']['emailPaiement'],
								'nom' => $data['demande']['nomPaiement'],
								'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
								'justificatif' => $data['demande']['justificatif'],
								'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
								'tel' => $data['demande']['telephonePaiement'],
								'paysPaiement' => $data['demande']['paysPaiement'],
								'villePaiement' => $data['demande']['villePaiement'],
								'codepostalPaiement' => $data['demande']['codepostalPaiement'],
								'ruePaiement' => $data['demande']['ruePaiement'],
								'bicPaiementLast' => $data['demande']['bicPaiement'],
								'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
								'lastRibupload' => $data['demande']['ribUpload'],
								'idEtude' => $data['demande']['idEtude']
							);
							$inserttier = $this->demandeModel->updateTier($dataTier,$id_patient);
						}
					}
				}else{ //user patient
					if ($data['demande']['typePaiement']=="PATIENT") {
						
						$datauser = array(         
							'ribPaiementLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
							'bicPaiementLast' => $data['demande']['bicPaiement'],
							'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
							'ribUploadLast' =>$data['demande']['ribUpload']                                       
						);
						$inserttier = $this->demandeModel->updateUserLastDemande($datauser,$data['id_user']);
					}else{
						if (intval($id_patient)==0) {
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserTier=$checkUserByMail[0]->id;
							}
							$checkTierByEmail = $this->demandeModel->getTierByMail($data['demande']['emailPaiement']);
							//$checkTierByEmaill=array();
							if (count($checkTierByEmail)!=0) {
								$idTierCurrent = $checkTierByEmail[0]->id_tier;
								
								$dataTier = array(
									'id_user' => intval($idUserTier),
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nomPaiement'],
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload'],
									'idEtude' => $data['demande']['idEtude']
								);
								$inserttier = $this->demandeModel->updateTier($dataTier,$idTierCurrent);
								$id_patient=$idTierCurrent;
							}else{
								$dataTier = array(
									'id_centreInvestigation' => $data['id_user'],
									'id_user' => intval($idUserTier),
									'email' => $data['demande']['emailPaiement'],
									'nom' => $data['demande']['nomPaiement'],
									'ribFirst' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
									'justificatif' => $data['demande']['justificatif'],
									'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
									'tel' => $data['demande']['telephonePaiement'],
									'paysPaiement' => $data['demande']['paysPaiement'],
									'villePaiement' => $data['demande']['villePaiement'],
									'codepostalPaiement' => $data['demande']['codepostalPaiement'],
									'ruePaiement' => $data['demande']['ruePaiement'],
									'bicPaiementFirst' => $data['demande']['bicPaiement'],
									'bicPaiementLast' => $data['demande']['bicPaiement'],
									'name_bankPaiementFirst' => $data['demande']['name_bankPaiement'],
									'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
									'lastRibupload' => $data['demande']['ribUpload'],
									'firstRibupload' => $data['demande']['ribUpload'],
									'id_createur' => intval($data['id_user']),
									'idEtude' => $data['demande']['idEtude']
								);
								$inserttier = $this->demandeModel->insertTier($dataTier);
								$id_patient=$inserttier;
							}
							$updatedem = $this->demandeModel->updatePatientDemande($resi,$id_patient);
						}else{
							$checkUserByMail = $this->demandeModel->getUserByMail($data['demande']['emailPaiement']);
							if (count($checkUserByMail)!=0) {
								$idUserTier=$checkUserByMail[0]->id;
							}
							$dataTier = array(
								'id_user' => intval($idUserTier),
								'email' => $data['demande']['emailPaiement'],
								'nom' => $data['demande']['nomPaiement'],
								'ribLast' =>$data['demande']['symboleRib'].$data['demande']['ribPaiement'],
								'justificatif' => $data['demande']['justificatif'],
								'adresse' => $data['demande']['ruePaiement']." ".$data['demande']['villePaiement']." ".$data['demande']['paysPaiement'],
								'tel' => $data['demande']['telephonePaiement'],
								'paysPaiement' => $data['demande']['paysPaiement'],
								'villePaiement' => $data['demande']['villePaiement'],
								'codepostalPaiement' => $data['demande']['codepostalPaiement'],
								'ruePaiement' => $data['demande']['ruePaiement'],
								'bicPaiementLast' => $data['demande']['bicPaiement'],
								'name_bankPaiementLast' => $data['demande']['name_bankPaiement'],
								'lastRibupload' => $data['demande']['ribUpload'],
								'idEtude' => $data['demande']['idEtude']
							);
							$inserttier = $this->demandeModel->updateTier($dataTier,$id_patient);
						}
					}
				}
				$response=array(
					'status'=>true,
					'insert'=>$insert,
					'patient'=>$checkPatientByEmail,
					'idpatient'=>$id_patient
				);
				echo json_encode($response);
			}else{
				
				$response=array(
					'status'=>false,
					'statusdoublon'=>false,
					//'insert'=>$insert
				);
				echo json_encode($response);
			}
		}
	}
	public function checkFirstRibPatient(){
		$json = json_decode(file_get_contents('php://input'), true);
		$url = $this->config->item('folder_name_rib');
		$dataRibPaiementPatient = array();
		$data = array();
        $dataRibPaiementPatient= $this->demandeModel->checkFirstRibPatient($json["id_patient"]);
      
		if (count($dataRibPaiementPatient)!=0) {
				
				if (file_exists($url.$dataRibPaiementPatient[0]->firstRibupload) && $dataRibPaiementPatient[0]->ribFirst!="" && $dataRibPaiementPatient[0]->bicPaiementFirst!="" && $dataRibPaiementPatient[0]->name_bankPaiementFirst!="") {	
					$data =array( 
						'id_patient'=> $dataRibPaiementPatient[0]->id_patient,
						'ribPaiement'=> $dataRibPaiementPatient[0]->ribFirst,
						'bicPaiement'=> $dataRibPaiementPatient[0]->bicPaiementFirst,
						'ribUpload'=> $dataRibPaiementPatient[0]->firstRibupload,
						'name_bankPaiement'=> $dataRibPaiementPatient[0]->name_bankPaiementFirst
					);
									
				}
            
		}
        echo json_encode($data);
        
    }
	
}