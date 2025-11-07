<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	protected $identifiant ;
	protected $nom ;
	protected $prenom ;
	
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('client');
        $this->load->model('Audittrail');
        $this->load->model('historiqueRelance');
        $this->load->model('etude');
        $this->load->model('StatP');
        $this->load->model('StatV');
        $this->load->model('devise');
        $this->demande_status = array(
            'NEW' => 'nouvelle',
            'CORRECTED' =>  'corrig&eacute;',
            'CHECKED' => 'vÃ©rifiÃ©e',
            'VALIDATED_PS' => 'vÃ©rifiÃ©e par PHARMASPECIFIC',
            'PENDING_LABO' => '� valider par le Labo',
            'VALIDATED_LABO' => 'validÃ©e par le Labo',
            'PAID' => 'remboursÃ©e',
            'REJECTED' => 'refusÃ©e',
        );
        $this->gender = array(
            'M' => 'Homme',
            'F' => 'Femme',
        );
        $this->role = array(
            'administrator' => 'Administrateur',
            'checker' => 'Verificateur',
            'validator' => 'Validateur',
            'patients' => 'Patient',
            'labo' => 'Labo',
        );
        
        $this->typeuser = array(
            'H' => 'Pharmaspecific',
            'L' => 'Laboratoire',
            'P' => 'Patient',
            'C' => 'Centre Investigation',
            'T' => 'Prestataire'
        );
        
        $this->status = array(
            '1' => 'Activ&eacute;',
            '0' => 'Desactiv&eacute;',
         );

        $this->rib_status = array(
            'first_demand' => 'PremiÃ¨re demande',
            'new_rib' => 'Nouveau RIB',
             'returning_patient' => 'DÃ©jÃ  fait une demande auparavant',
            'returning_tier' => 'DÃ©jÃ  fait une demande auparavant'
        );
        $this->demande_action= array(
            'CHECK_REQUEST' => 'Validation demande',
            'VALIDATE_REQUEST' => 'Validation demande  dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_REQUEST' => 'Refus demande',
            'MODIFY_NEW_REQUEST' => 'Modification demande',
            'SEND_LABO_REQUEST' => 'Envoi demande au responsable labo',
            'ACCEPT_REMB_REQUEST' => 'Accepte remboursement du demande client',
            'REFUSE_REMB_REQUEST' => 'Refus remboursement du demande client',
            'REFUSE_CHECKED_REQUEST' => 'Refus demande dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_AFTER_CHECKED_REQUEST' => 'Refus demande aprÃ¨s vÃ©rification',
            'WAITING_REQUEST' => 'Modification demande Ã  "en attente"',
            'VALIDATE_MASSE_NEW_REQUEST' => 'Validation en masse des nouvelles demandes',
            'REFUSE_MASSE_NEW_REQUEST' => 'Refus en masse des nouvelles demandes',
            'UPDATE_MASSE_WAITING_REQUEST' => 'Mise Ã jour en masse des demandes en statut "en attente"',
            'VALIDATE_LABO_REQUEST' => 'Validation demande par Labo'

        );
        
        $this->limit_page =1000;
       
    }
    

    public function index($page=1)
    {
        /* D1: Rafraichir la page après 20min d'inactivité ! A activer ultérieurement - by frederic */
        $sec = 1200 ; //Soit 20minutes.
        // header( "Refresh:$sec; url=http://remboursement.pharmaspecific.fr", true, 303);
        /* Fin D1 */ 
        if (!$this->session->userdata('isUserLoggedIn')) {
            redirect("users/login", 'refresh');  
        }
        //Rediriger en fonction du type d'utilisateur
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $user;
        if ($this->session->userdata('role') == "administrator"  && $this->session->userdata('type_user') == "A"){
            $this->load->view('users/init_bdd', $data);
        }else{
           
            
            if (($user["role"] == "administrator") || ($user["role"] == "checker")) {
                    $this->new_demands();
                    
            } else if ($user["role"] == "validator") {
                $this->checked($page);
            } else if ($user["role"] == "labo") {
                    $this->pending_labo($page);
            } else if ($user["role"] == "patients") {
                if ($user['type_user'] == "C"){ //si role est centre d'investigation
                    $this->new_ci($page);
                }else{
                    $this->new_demands($page);
                }
        	}
        }
		
    }

	
	function tous_les_demandes() {
	    $this->load->library('excel');
	    $object = new PHPExcel();
	    
	    $object->setActiveSheetIndex(0);
	    //$table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
	    $table_columns = array(trans('num_demand'),trans('study'),trans('demandeur' ),trans('patient' ),trans('initials'),trans('num_patient'),trans('num_center'),trans('beneficiaire' ),trans('date_visit'),trans('nature_of_expense'),trans('amount').' '. '('.trans ('in_euros').')',trans('status'),trans('creation_date'),trans('submission_date'),trans('validation_date'),trans('payement_date'),trans('refund_date'),trans('statut_date'),trans('commentary'). " Labo",trans('commentary')." ". trans('payer'));
	    $column = 0 ;
	    
	    foreach($table_columns as $field) {
	        $object->getActiveSheet()->setCellValueByColumnAndRow($column , 1 , $field);
	        $column++;
	    }
	    
	    
	    $excel_row = 2 ;
	    $etude= 57;
	    $datatofilter = array(
	        'conditions' => array(
	            'idetude' => $etude
	            
	        )
	    );
	    
	    $demandes_data = $this->demande->getAllRows($datatofilter);
	    
	    foreach( $demandes_data as $dem ) {
	        $nature =trans($dem->nature);
	        $nature_GESRP = $dem->nature_GESRP;
	        if($nature_GESRP != ""){
	            $nature = utf8_encode($nature_GESRP)." (GESRP) <br>" .$nature;
	        }
	        $statut="";
	        if ($dem->statut=='CHECK_REQUEST') $statut= trans('CHECK_REQUEST');
	        elseif ($dem->statut=='NEW') $statut= trans('NEW');
	        elseif ($dem->statut=='CORRECTED') $statut= trans('CORRECTED');
	        elseif ($dem->statut=='CHECKED') $statut= trans('CHECKED');
	        elseif ($dem->statut=='VALIDATED_PS') $statut= trans('VALIDATED_PS');
	        elseif ($dem->statut=='PENDING_LABO') $statut= trans('PENDING_LABO');
	        elseif ($dem->statut=='VALIDATED_LABO') $statut= trans('VALIDATED_LABO');
	        elseif ($dem->statut=='PAID') $statut= trans('PAID');
	        elseif ($dem->statut=='REJECTED') $statut= trans('REJECTED');
	        
	        $object->getActiveSheet()->setCellValueByColumnAndRow(0 , $excel_row ,$dem->id);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(1 , $excel_row ,$dem->codeEtude);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(2 , $excel_row ,$dem->nomDemandeur . ' ' . $dem->prenomDemandeur);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(3 , $excel_row ,$dem->noPatient);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(4 , $excel_row ,$dem->initialesPatient);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(5 , $excel_row ,$dem->noCentre);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(6 , $excel_row ,$dem->nomPaiement);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(7 , $excel_row ,$dem->date);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(8 , $excel_row , $nature);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(9 , $excel_row , $dem->cout);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(10 , $excel_row , $statut);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(11 , $excel_row ,$dem->dateReception);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(12 , $excel_row ,$dem->date_envoi);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(13 , $excel_row ,$dem->date_valid_labo);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(14 , $excel_row ,$dem->date_paiement);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(15 , $excel_row ,$dem->date_refus);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(16 , $excel_row ,$dem->dateTreatment);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(17 , $excel_row ,$dem->validatorLaboComment);
	        $object->getActiveSheet()->setCellValueByColumnAndRow(18 , $excel_row ,$dem->payerComment);
	        $excel_row++ ;
	        
	    }
	    $object_writer = PHPExcel_IOFactory::createWriter($object , 'Excel5');
	    
	    header('Content-Type: application/vnd.ms-excel');
	    $currentDateTime = date('Y-m-d');
	    header('Content-Disposition: attachment; filename="Demandes_'.$etude.'_'.$currentDateTime.'.xls"');
	    
	    $object_writer->save('php://output');
	 	
	}
	
	
	
	public function new_demands($page=1)
    {
        /*$this->_bulk_treat_demands("CHECKED", "", "dashboard");*/

        $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action ="";
        
        if (isset($_POST) && !empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"] ;
                $id =  $_POST["Iddemande"] ;
                $ListIddemande=$_POST["ListIddemande"] ;
            }
            
        }
        //echo "**ACTION   **".$action;
        switch ($action) {
            case 'validate':
                
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                   $detail_modif = "Statut <b>" .trans ('NEW'). " </b> " .trans('changeto'). " <b> " .trans ('CHECKED')."</b><br>";
                    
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
                        'description'   => $detail_modif,
                        'verificatorComment'   => ""
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->verifyDemande1($id);
                    
                }
                $status_msg = array("msg" => "|" .trans('msg_after_validate_tosend-tolab_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'refused':
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    $detail_modif = trans('status').  "<b>" .trans ('CHECKED'). "</b>" .trans('changeto'). " <b>" .trans ('refused')."</b><br>";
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
                        'description'           => $detail_modif,
                        'verificatorComment'    => "",
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeChecker($id, date("d/m/Y"), "");
                }
                
                $status_msg = array('msg' => '| '.trans('msg_after_refused_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }
        
        
        if (isset($_POST) && !empty($_POST)) {
            if (isset($_POST['clicked_button_xls']) === "xls_val") {
                $this->export_data($_POST, 'Nouvelle');
            } else if (isset($_POST['clicked_button_xls']) === "pdf_val") {
                $this->pdf_export($_POST, 'Nouvelle');
            }
        }
        
       
       
		      /* 1 : demande | 2 : statut | 3 : Active page */
              $this->_show_results("new_demands", "NEW", "new",$page,'1');
       
    }
    
    public function new_ci($page=1){ // onglet nouvelle pour le centre d'investigateur
        
        if ($this->session->userdata('isUserLoggedIn')) {//- Si l'utilisateur est connectÃ© -//
            
            
            
            //- Récupérer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
            $query ="";
            $soustotal = 0.00;
            $totalMontant= 0.00;
            $nbtotalpage= 0;
            $nbpage= 0;
            
            
            
            //Define $data['demandes'] whether a search query exists or not
            $query = "";
            
            if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                if (isset($_POST["myInput"])) {
                    $query = $this->input->post("myInput") ;
                    unset($_POST['myInput']);
                    
                    
                }elseif (isset($_GET["query"])) {
                    $query = $this->input->get("query") ;
                    unset($_GET['query']);
                    
                    
                }
                //  echo "query ==".$query;
                if ($query != "") {
                    $nbtotalpage = $this->demande->getAllSearchCentreI($query,'','','count',$users['id']);
                    $totalMontant = $this->demande->get_totalmontant_demands($query,$users['id']);
                    if ($nbtotalpage < $this->limit_page){
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query,$page,$nbtotalpage,'',$users['id']);
                    }else{
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query,$page,$this->limit_page,'',$users['id']);
                    }
                }else{
                    //  echo "query vide= ".$query;
                    $datatoPage = array(
                        'conditions' => array(
                            'id_user' => $users['id']
                            
                          
                        ),
                        
                        'limit' =>$this->limit_page,
                        'start' =>$page
                    );
                    
                    
                    
                    $totalMontant = $this->demande->get_totalmontant_demands_for_patient($users['id']);
                    $nbtotalpage = $this->demande->get_count_demands_for_patient($users['id']);
                    $data["new_demands"] = $this->demande->getAllRows($datatoPage);
                    
                }
                
            }else{
                // echo "query none==".$query;
                // echo "****page = ".$page;
                $datatoPage = array(
                    'conditions' => array(
                        'id_user' => $users['id']
                        
                    ),
                    
                    'limit' =>$this->limit_page,
                    'start' =>$page
                );
                $totalMontant = $this->demande->get_totalmontant_demands_for_patient($users['id']);
                $nbtotalpage = $this->demande->get_count_demands_for_patient($users['id']);
                $data["new_demands"] = $this->demande->getAllRows($datatoPage);
            }
            
            $data["active_page"] = "new";
            if ($this->limit_page > 0){
                $nbpage =ceil($nbtotalpage/$this->limit_page);
            }
            $fin =$page*$this->limit_page;
            if($nbtotalpage < $page*$this->limit_page){
                $fin = $nbtotalpage;
            }
            
            $data['InfoPage']  = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,
                
                'debut' => (($page-1)*$nbtotalpage)+1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
                
            );
            
            $this->load->view('dashboard/newci', $data);
        
        } else {
            redirect('users/login');
        }
        
    }
   public function checked($page=1)
    {
        $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action ="";
        
        if (isset($_POST) && !empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"] ;
                $id =  $_POST["Iddemande"] ;
                $ListIddemande=$_POST["ListIddemande"] ;
            }
            
        }
        //echo "**ACTION   **".$action;
        switch ($action) {
            case 'validate':
                
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    //$this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
                    //$detail_modif = "Statut <b>" .trans('pend_valid_labo'). "</b>" .trans('changeto'). "<b>" .trans('VALIDATED_LABO'). "</b><br>";
                    $detail_modif = "Statut <b>" .trans ('CHECKED'). " </b> " .trans('changeto'). " <b> " .trans ('VALIDATED_PS')."</b><br>";
                    
                    $datas = array(
                        'id_user'               => $users['id'],
                        'id_demande'            => $id,
                        'mail'                  => $users['email'],
                        'pseudo'                => $users['name'],
                        'action'                => 'VALIDATE_REQUEST',
                        'date_modif'            => $resultNow,
                        'role'                  => $users['role'],
                        'ip'                    => $this->getClientIpServer(),
                        'validatorComment'      => "",
                        'description'           => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->validateDemande1($id);
                   
                }
                $status_msg = array("msg" => "|" .trans('msg_after_validate_tosend-tolab_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'refused':
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    $detail_modif = trans('status').  "<b>" .trans ('CHECKED'). "</b>" .trans('changeto'). " <b>" .trans ('refused')."</b><br>";
                    
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_CHECKED_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => "",
                        'description' => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeValidator($id, date("d/m/Y"), "");
                }
                
                $status_msg = array('msg' => '| '.trans('msg_after_refused_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }
        
        
        $this->_bulk_treat_demands("VALIDATED_PS", "", "dashboard/checked");

        if (isset($_POST) && !empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'VÃ©rifiÃ©e');
				var_dump($_POST);
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'VÃ©rifiÃ©e');
            }
        }

        $this->_show_results("checked_demands", "CHECKED", "checked",$page,'1');
    }

    
   public function validated_ps($page=1)
    {
        $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action ="";
        
        if (isset($_POST) && !empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"] ;
                $id =  $_POST["Iddemande"] ;
                $comment = $_POST["Idcomment"];
                $ListIddemande=$_POST["ListIddemande"] ;
            }
            
        }
        //echo "**ACTION   **".$action;
      
        $users      = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        switch ($action) {
            case 'send':
            	
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    $this->checkDemandStatus($id, "VALIDATED_PS");
                    $detail_modif = "Statut <b>" .trans('VALIDATED_PS'). "</b>" .trans('changeto'). "<b>" .trans('pend_valid_labo'). "</b><br>";
                    $datas = array (
                        'id_user'               => $users['id'],
                        'id_demande'            => $id,
                        'mail'                  => $users['email'],
                        'pseudo'                => $users['name'],
                        'prenom'                => $users['username'],
                        'action'                => 'SEND_LABO_REQUEST',
                        'date_modif'            => $resultNow,
                        'role'                  => $users['role'],
                        'ip'                    => $this->getClientIpServer(),
                        'description'           => $detail_modif,
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->sendToLabo($id, $resultNow);
                    
                    // Send email
                    $demand = $this->demande->getById($id);
                    $etude = $this->etude->getById($demand->id);
                    
                    $son_email = $this->config->item('copy_email');//************ pour test $etude->laboEmail;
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
                    $message .= utf8_encode('Vous avez re�u une demande de remboursement num�ro : '.$id.' sur le site web de Remboursement Patient: ');
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= utf8_encode('Bien cordialement,');
                    
                    $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                    $this->email->to($son_email);
                    $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                    $this->email->subject('Demande de remboursement');
                    $this->email->message($message);
                    
                    if (!$this->email->send()){
                        $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
                        $this->session->set_flashdata('status_msg', $status_msg);
                    }else{
                        
                        $status_msg = array("msg" => " | " .trans('msg_tosend-tolab_request'));
                        $this->session->set_flashdata('status_msg', $status_msg);
                        
                    }
                    $this->email->clear();
                }
                break;
                          
            case 'refused':
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    $detail_modif = "Statut  <b>" .trans('VALIDATED_PS'). "</b>" .trans('changeto'). "<b>" .trans('REJECTED'). "</b><br>";
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_AFTER_CHECKED_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => $comment,
                        'description' => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemande($id, $resultNow, $comment);
                }
                $status_msg = array('msg' => '| '.trans('msg_after_refused_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }
        
        $this->_bulk_treat_demands("PENDING_LABO", "", "dashboard/validated_ps");

        if (isset($_POST) && !empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'A envoyer au labo');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'A envoyer au labo');
            }
        }
        $this->_show_results("validated_ps_demands", "VALIDATED_PS", "validated_ps",$page,'1');
    }

    public function pending_labo($page=1)
    {
        
        $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action ="";
        
        if (isset($_POST) && !empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"] ;
                $id =  $_POST["Iddemande"] ;
                $comment = $_POST["Idcomment"];
                $ListIddemande=$_POST["ListIddemande"] ;
            }
            
        }
        //echo "**ACTION   **".$action;
        switch ($action) {
            case 'validate':
                
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
               // echo 'liste =='. $ListIddemande;
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    //$this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
                    $detail_modif = "Statut <b>" .trans('pend_valid_labo'). "</b>" .trans('changeto'). "<b>" .trans('VALIDATED_LABO'). "</b><br>";
                    $datas = array(
                        'id_user'               => $users['id'],
                        'id_demande'            => $id,
                        'mail'                  => $users['email'],
                        'pseudo'                => $users['name'],
                        'action'                => 'VALIDATE_LABO_REQUEST',
                        'date_modif'            => $resultNow,
                        'role'                  => $users['role'],
                        'ip'                    => $this->getClientIpServer(),
                        'validatorLaboComment'  => $comment,
                        'description'           => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->validateDemandeLabo($id,$resultNow, $comment, 'VALIDATE_LABO_REQUEST');
                }
                $status_msg = array("msg" => "|" .trans('msg_after_validate_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'pending':
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    //$this->demande->pendingDemandeLabo($id, $validatorLaboComment, $laboStatus)
                    $detail_modif = "Statut <b>" .trans('sent_tolab'). "</b>" .trans('changeto'). "<b>" .trans('with_waiting'). "</b><br>";
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'WAITING_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorLaboComment' => $comment,
                        'description' => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->pendingDemandeLabo($id, $comment, 'WAITING_REQUEST');
                }
                $status_msg = array('msg' => '| '.trans('msg_after_pending_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
                
            case 'refused':
                if(empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);
                
                foreach($idDemande as $i =>$key) {
                    $i >0;
                    $id = $key;
                    // $this->demande->rejectDemandeLabo($id, $dateTreatment, $comment);
                    $detail_modif = "Statut  <b>" .trans('pend_valid_labo'). "</b>" .trans('changeto'). "<b>" .trans('REJECTED'). "</b><br>";
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_LABO_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorLaboComment' => $comment,
                        'description' => $detail_modif
                    );
                    $this->Audittrail->insertData($datas);
                    
                    $this->demande->rejectDemandeLabo($id, $resultNow, $comment);
                }
                $status_msg = array('msg' => '| '.trans('msg_after_refused_request'));
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }
        
        
        //redirect("dashboard/pending_labo");
       
        
        $this->_bulk_treat_demands("VALIDATED_LABO", "PENDING_LABO","REJECTED", "dashboard/pending_labo");
        if (isset($_POST) && !empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'VÃ©rifiÃ©e par PHARMASPECIFIC');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'VÃ©rifiÃ©e par PHARMASPECIFIC');
            }
        }

        
        $this->_show_results("pending_labo_demands", "PENDING_LABO", "pending_labo",$page,'1');
		
    }

    public function validated_labo($page=1)
    {
        $this->_bulk_treat_demands("PAID", "", "dashboard/validated_labo");
        if (isset($_POST) && !empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'ValidÃ©e par le LABO');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'ValidÃ©e par le LABO');
            }
        }
        $this->_show_results("validated_labo_demands", "VALIDATED_LABO", "validated_labo",$page,'1');
    }
    public function acollade($page=1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {//- Si l'utilisateur est connectÃ© -//
            
            //- Récupérer tous les informations à propos de l'utilisateur -//
            $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $getUser;
        
                // $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
             //  $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                //echo "ato izy==" .$nbtotalpage;
             $data["validated_labo_demands"]= $this->demande->getacollade("VALIDATED_LABO");
             $data["active_page"] = 'acollade';
            //Load the view
            $this->load->view('dashboard/' . 'acollade', $data);
        
            //$this->_show_results("validated_labo_demands", "VALIDATED_LABO", "acollade",$page);
        }
    }
    public function paid($page=1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $data['user'] = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $status="PAID";
            $data["active_page"] = "paid";
            $query ="";
            $soustotal = 0.00;
            $totalMontant= 0.00;
            $nbtotalpage= 0;
            $nbpage= 0;
            
            /**********************INTERFACE LABO********************************/
            if ($data['user']['role'] == 'labo'){// si labo est connect�
                
                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $listId = array();
                foreach ( $etudeId as $valId){
                    $listId[] = $valId['id'];
                    echo "id etude ====".$valId['id'];
                }
                $query = "";
                if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput") ;
                        $page=1;
                    }elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query") ;
                        
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                    if ($query != "") {
                        $data['paid_demands']= $this->demande->getSearchLabo($listId,$query,$status,$page,$this->limit_page);
                    }else{
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                        $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                        $demandeInfo2  = $this->_gather_results_for_labo("paid_demands", $status, $data['user']['email'],$page);
                        $data["paid_demands"]  = $demandeInfo2;
                    }
                }else{
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                    $demandeInfo2  = $this->_gather_results_for_labo("all_the_demands",$status, $data['user']['email'],$page);
                    $data["paid_demands"]  = $demandeInfo2;
                }
            }// fin labo
            /***********************FIN LABO****************************************/
            else{
                
                //Define $data['demandes'] whether a search query exists or not
                $query = "";
                if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput") ;
                        
                    }elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query") ;
                        
                    }
                    
                    if ($query != "") {
                        $totalMontant = $this->demande->get_totalmontant_demands_search_statut($query,"PAID");
                        $nbtotalpage = $this->demande->get_count_demands_search_statut($query,"PAID");
                        if ($nbtotalpage < $this->limit_page){
                            
                            $data['paid_demands']= $this->demande->getSearch("PAID",$query,$page,$nbtotalpage);
                        }else{
                            
                            $data['paid_demands']= $this->demande->getSearch("PAID",$query,$page,$this->limit_page);
                        }
                    }else{
                        $datatofilter = array(
                            
                            'conditions' => array(
                                'statut' => $status
                                
                            ),
                            'limit' => $this->limit_page,
                            'start' =>$page
                        );
                        $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                        $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                        $data['paid_demands']= $this->demande->getRows($datatofilter);
                        
                        //$this->_show_results("paid_demands", "PAID", "paid",$page,'0');
                    }
                    
                }else{
                    $datatofilter = array(
                        
                        'conditions' => array(
                            'statut' => $status
                            
                        ),
                        'limit' => $this->limit_page,
                        'start' =>$page
                    );
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    $data['paid_demands']= $this->demande->getRows($datatofilter);
                }
            }
            
            if ($this->limit_page > 0){
                $nbpage =ceil($nbtotalpage/$this->limit_page);
            }
            $fin =$page*$this->limit_page;
            if($nbtotalpage < $page*$this->limit_page){
                $fin = $nbtotalpage;
            }
            
            $data['InfoPage']  = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,
                
                'debut' => (($page-1)*$nbtotalpage)+1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
                
            );
            
           $this->load->view('dashboard/paid', $data);
           
            
        } else {
            redirect('users/login');
        }
    }
        
   
    public function paid1($page=1)
    {
        $status="PAID";
        $query ="";
        $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $getUser;
        $data["active_page"] = "paid";
        if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
            if (isset($_POST["myInput"])) {
                $page=1;
                $query = $this->input->post("myInput") ;
            }elseif (isset($_GET["query"])) {
                $query = $this->input->get("query") ;
            }
        }
            
        echo "query= ".$query;
        if ($query == "") {
            $this->_show_results("paid_demands", "PAID", "paid",$page,'0');
        }else{
            
            if ($data['user']['role'] == "labo"){// sur interface LABO
                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $listId = array();
                foreach ( $etudeId as $valId){
                    $listId[] = $valId['id'];
                     echo "id etude ====".$valId['id'];
                }
              
                $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                $data['paid_demands']= $this->demande->getSearchLabo($listId,$query,$status,$page,$this->limit_page);
                
                    
           }else{// autre interface que LABO pas de list etude
                $totalMontant = $this->demande->get_totalmontant_demands_search_statut($query,"PAID");
                $nbtotalpage = $this->demande->get_count_demands_search_statut($query,"PAID");
                $data['paid_demands']= $this->demande->getSearch("PAID",$query,$page,$this->limit_page);
           }
           $nbpage =0;
           if ($this->limit_page > 0){
                $nbpage =ceil($nbtotalpage/$this->limit_page);
           }
           $fin =$page*$this->limit_page;
           if($nbtotalpage < $page*$this->limit_page){
               $fin = $nbtotalpage;
           }
           $data['InfoPage']  = array(
                    'soustotal' => 0,
                    'totalMontant' => $totalMontant,
                    'nbtotalpage' => $nbtotalpage,
                    'page' => $page,
                    'nbpage' => $nbpage,
                    
                    'debut' => (($page-1)*$this->limit_page)+1,
                    'fin' => $fin,
                    'prev' => $page - 1,
                    'next' => $page + 1,
                    'query' => $query,
                    'limit' => $this->limit_page
            );
            //Load the view
            $this->load->view('dashboard/paid', $data);
        }
        
     }

    public function rejected($page=1)
    {
        $this->_show_results("rejected_demands", "REJECTED", "rejected",$page,'1');
    }


    public function export_data($data, $status)
    {
        if (isset($data['checkbox'])) {
			
			$dataDemande = $this->demande->getByMultipleId($data['checkbox']);

            $fileName = 'Reporting-' . time() . '.xls';
            $this->load->library('excel');
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Etude');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Initiales');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'NÂ° Patient');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'NÂ° Centre');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Patient');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Date de la viste');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Nature de la dÃ©pense');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Adresse');
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Montant (en euros TTC)');
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Statut');

            if ($status === "Nouvelle") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de crÃ©ation');
            } else if ($status === "VÃ©rifiÃ©e") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de vÃ©rification');
            } else if ($status === "A envoyer au labo") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de validation');
            } else if ($status === "ValidÃ©e par le LABO") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de validation labo');
            } else if ($status === "Vérifiée par PHARMASPECIFIC") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de soumission au client');
            }

            // width
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
            $rowCount = 2;
            foreach ($dataDemande as $val) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $val->codeEtude);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $val->initialesPatient);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $val->noPatient);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $val->noCentre);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $val->nom . "  " . $val->prenom);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $val->date);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $val->nature);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, !empty($val->adressePatient) ? $val->adressePatient : $val->adresseTier);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $val->cout);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $status);
                if ($status === "Nouvelle") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateTreatment);
                } else if ($status === "VÃ©rifiÃ©e") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "A envoyer au labo") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "ValidÃ©e par le LABO") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "VÃ©rifiÃ©e par PHARMASPECIFIC") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                }


                $rowCount++;
            }
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, "TOTAL");
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, "=SUM(I2:I" . ($rowCount - 1) . ")");

            $objPHPExcel->getActiveSheet()->getStyle('H' . $rowCount)->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle('I' . $rowCount)->getFont()->setBold(true);

            $objPHPExcel->getActiveSheet()->setAutoFilter('A1:L1');
			
			$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
            $objWriter->setPreCalculateFormulas(true);
            $objWriter->save($fileName);
            header("Content-Type: application/vnd.ms-excel");
			
            redirect(site_url() . $fileName);

			
        }
    }

    public function pdf_export($data, $status)
    {
        if (isset($data['checkbox'])) {
            $datas['allDemandes'] = $this->demande->getByMultipleId($data['checkbox']);
            $datas['status'] = $status;
            $this->load->helper('pdf_helper');
            $this->load->view('patients/contentpdf', $datas);
        }
    }

    public function demands($page =1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $data['user'] = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            
            //exporter tous_les_demandes()
            if (isset($_POST) && !empty($_POST)) {
                if (isset($_POST["Idstatut"])) {
                    if($_POST["Idstatut"] == 'export'){
                        $this->tous_les_demandes();
                    }
                    
                   
                }
                
            }
            $query ="";
            $soustotal = 0.00;
            $totalMontant= 0.00;
            $nbtotalpage= 0;
            $nbpage= 0;
            //echo ' role ='.$data['user']['role'];
            
            /**********************INTERFACE LABO********************************/
            if ($data['user']['role'] == 'labo'){// si labo est connect�
                $status="";
                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $listId = array();
                foreach ( $etudeId as $valId){
                    $listId[] = $valId['id'];
                    //echo "id etude ====".$valId['id'];
                }
                $query = "";
                if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput") ;
                        $page=1;
                    }elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query") ;
                        
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                    if ($query != "") {
                        $data['all_the_demands']= $this->demande->getSearchLabo($listId,$query,$status,$page,$this->limit_page);
                    }else{
                        
                        $demandeInfo2  = $this->_gather_results_for_labo("all_the_demands", $status, $data['user']['email'],$page);
                        $data["all_the_demands"]  = $demandeInfo2;
                    }
                }else{
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId,$status,$query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId,$status,$query);
                    $demandeInfo2  = $this->_gather_results_for_labo("all_the_demands",$status, $data['user']['email'],$page);
                    $data["all_the_demands"]  = $demandeInfo2;
                }
            }// fin labo
            /***********************FIN LABO****************************************/
            else{
            
            $con['returnType'] = 'count';
            $nbtotalpage= $this->demande->getAllRows($con);
            
            
            //Define $data['demandes'] whether a search query exists or not
            $query = "";
            
            if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                if (isset($_POST["myInput"])) {
                    $query = $this->input->post("myInput") ;
                    unset($_POST['myInput']);
                    
                    
                }elseif (isset($_GET["query"])) {
                    $query = $this->input->get("query") ;
                    unset($_GET['query']);
                    
                    
                }
              //  echo "query ==".$query;
                if ($query != "") {
                     $nbtotalpage = $this->demande->getAllSearch($query,'','','count');
                      $totalMontant = $this->demande->get_totalmontant_demands($query,0);
                      if ($nbtotalpage < $this->limit_page){
                         $data["all_the_demands"] = $this->demande->getAllSearch($query,$page,$nbtotalpage,'');
                      }else{
                          $data["all_the_demands"] = $this->demande->getAllSearch($query,$page,$this->limit_page,'');
                     }
                }else{
                  //  echo "query vide= ".$query;
                    $datatoPage = array(
                        
                        'conditions' => array(
                            
                            
                        ),
                        'limit' =>$this->limit_page,
                        'start' =>$page
                    );
                    $con['returnType'] = 'count';
                    $nbtotalpage= $this->demande->getAllRows($con);
                    $totalMontant = $this->demande->get_totalmontant_demands($query,0);
                    $data["all_the_demands"] = $this->demande->getAllRows($datatoPage);
                    
                }
              
            }else{
               // echo "query none==".$query;
               // echo "****page = ".$page;
                $datatoPage = array(
                    
                    'conditions' => array(
                        
                        
                    ),
                    'limit' =>$this->limit_page,
                    'start' =>$page
                );
                $con['returnType'] = 'count';
                $nbtotalpage= $this->demande->getAllRows($con);
                $totalMontant = $this->demande->get_totalmontant_demands($query,0);
               // $data["all_the_demands"] = $this->demande->getAllRows($datatoPage);
                $data["all_the_demands"] = $this->demande->getAllSearch('',$page,$this->limit_page,'');
               // echo "****nbtotalpage = ".$nbtotalpage;
                
                
            }
            }

            $data["active_page"] = "demands";
            
         
               if ($this->limit_page > 0){
                   $nbpage =ceil($nbtotalpage/$this->limit_page);
               }
               $fin =$page*$this->limit_page;
               if($nbtotalpage < $page*$this->limit_page){
                   $fin = $nbtotalpage;
               }
            
                $data['InfoPage']  = array(
                    'soustotal' => $soustotal,
                    'totalMontant' => $totalMontant,
                    'nbtotalpage' => $nbtotalpage,
                    'page' => $page,
                    'nbpage' => $nbpage,
                    
                    'debut' => (($page-1)*$nbtotalpage)+1,
                    'fin' => $fin,
                    'prev' => $page - 1,
                    'next' => $page + 1,
                    'query' => $query,
                    'limit' => $this->limit_page
                    
                );
               
                $this->load->view('dashboard/demands', $data);
            
        } else {
            redirect('users/login');
        }
    }

    public function automatic_mail()
    
    {
        $yesterday = date("d/m/Y", time() - 60 * 60 * 24);
        $yesterdays_demands_number = $this->demande->get_yesterdays_demands_number($yesterday);
        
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
       
        $message .= utf8_encode("Durant la journ�e du " . $yesterday . ", il y a eu " . $yesterdays_demands_number . " demande(s) sur le site web de Remboursement Patient.");
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= utf8_encode('Exc�llente journ�e !');
        
        $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
        $this->email->to($this->config->item('contact_email'));
        $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
        $this->email->subject('PRS - Statistique des demandes de remboursement du '. $yesterday);
        $this->email->message($message);
        if (!$this->email->send()){
            
            echo "<script>alert('Echec Envoi mail  :'".$this->email->print_debugger()."');</script>" ;
        }
        $this->email->clear();
      
       
    }

    //Functions for getting the results (search and sort)
    public function _show_results($demands, $status, $active_page,$page,$nolimit)
    {
       
       if ($this->session->userdata('isUserLoggedIn')) {//- Si l'utilisateur est connectÃ© -//
			
			//- Récupérer tous les informations à propos de l'utilisateur -//
            $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $getUser;
            $limit = $this->limit_page;
            if ($nolimit =='1'){
                $limit = 0;
            }
            $soustotal = 0.00;
            $totalMontant= 0.00;
            $nbtotalpage= 0;
            $nbpage= 0;
            
            
            // si page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours� et le connct� n'est pas un administrateur
            if (in_array($active_page, ["pending_labo", "validated_labo", "rejected", "paid"]) && $data['user']['role'] != "administrator") {
                
                // si l'utilisateur est verificateur ou validateur et les page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours�
                if (($data['user']['role'] == "checker" || $data['user']['role'] == "validator") && in_array($active_page, ["checked","pending_labo", "rejected", "validated_labo", "paid"])) {
					
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    $datatofilter = array(
                        
                        'conditions' => array(
                            'statut' => $status
                            
                        ),
                        'limit' => $limit,
                        'start' =>$page
                    );
                    $data[$demands]= $this->demande->getRows($datatofilter);
                    //$data[$demands] = $this->_gather_results($demands, $status,$page);//- Récupérer tous les demandes selon le statut -//
                }else {// sinon l'ulisateur est alors laboratoire
				    if ($data['user']['role'] == "labo")
				        
				        $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
				        $listId = array();
				        foreach ( $etudeId as $valId){
				            $listId[] = $valId['id'];
				            // echo "id etude ====".$valId['id'];
				        }
				        $nbtotalpage = $this->demande->get_count_demands_for_labo($listId,$status);
				        $totalMontant = $this->demande->get_totalmontant_demands_for_labo($listId,$status);
				        $data[$demands] = $this->_gather_results_for_labo($demands, $status, $data['user']['email'],$page);//- Récupérer les demandes selon le statut envoy� au labo -//
                }
				
               
            } else {
                
               
				
                if ($getUser['role'] == "patients") {
                    $totalMontant = $this->demande->get_totalmontant_demands_for_patient($data['user']['id']);
                    $nbtotalpage = $this->demande->get_count_demands_for_patient($data['user']['id']);
                    $data[$demands] = $this->_gather_results_for_Patient($demands, $status,$data['user']['id'],$page);
                    $datatofilter = array(
                        'conditions' => array(
                            'statut' => $status,
                            'id_user' => $data['user']['id']
                           
                        ),
                        
                        'limit' => $limit,
                        'start' =>$page
                    );
					
                } else {//si role est checker ou validator ou admin et active page
                    if (in_array($active_page, ["acollade"])){
                        $datatofilter = array(
                            
                            'conditions' => array(
                                'statut' => $status
                                
                            )
                        );
                    }else{
                        $datatofilter = array(
                            
                            'conditions' => array(
                                'statut' => $status
    
                            ),
                            'limit' => $limit,
                            'start' =>$page
                        );
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    //echo "ato izy==" .$nbtotalpage;
                    $data[$demands]= $this->demande->getRows($datatofilter);
                }
                
                
                $data["all_demands"] = $this->demande->getRows($datatofilter);
            }

            $data["active_page"] = $active_page;
			
            
            
            
            if ($limit > 0){
                $nbpage =ceil($nbtotalpage/$limit);
            }
            $fin =$page*$this->limit_page;
            if($nbtotalpage < $page*$limit){
                $fin = $nbtotalpage;
            }
            $data['InfoPage']  = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,
                
                'debut' => (($page-1)*$limit)+1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' =>"",
                'limit' => $limit
            );
            
            //Load the view
            $this->load->view('dashboard/' . $active_page, $data);
			
        } else {
            redirect('users/login');
        }
    }
    public function _gather_results_for_Patient($demands, $status,$id,$page)
    {
        
        //Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");
            
            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                        
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));
                
                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearch($status, $query);
                
                return $data[$demands];
            }
        } //Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");
            
            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                       
                    ), 
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));
                
                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_by($status, $sort_by);
                
                return $data[$demands];
            }
        } //If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];
            
            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));
                
                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, isset($_POST[$filter_criteria]));
                
                return $data[$demands];
            }
            
           
        } //If none of the two above, just show the normal results
        else {
            $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            
            $datatofilter = array();
            if ($getUser['role'] == "patients") {
                $datatofilter = array(
                    'conditions' => array(
                        //'statut' => $status,
                        //'emailPaiement' => $getUser['email'],
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                );
            } else {
                
                $datatofilter = array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                );
            }
            
            $data["all_demands"] = $this->demande->getRows($datatofilter);
            
            $data[$demands] = $this->demande->getRows($datatofilter);
           
            return $data[$demands];
        }
    }

    public function _gather_results($demands, $status,$page)
    {
        
        //Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");

            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearch($status, $query);

                return $data[$demands];
            }
        } //Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");

            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_by($status, $sort_by);

                return $data[$demands];
            }
        } //If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];

            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, isset($_POST[$filter_criteria]));

                return $data[$demands];
            }

            /*$data[$demands] = $this->demande->getFiltered($status, $filter_criteria, $_POST[$filter_criteria]);

            return $data[$demands];*/
        } //If none of the two above, just show the normal results
        else {
            $getUser = $this->user->getRows(array('id' => $this->session->userdata('userId')));

            $datatofilter = array();
            if ($getUser['role'] == "patients") {
                $datatofilter = array(
                    'conditions' => array(
                        //'statut' => $status,
                        'emailPaiement' => $getUser['email']
                    )
                );
            } else {
                
                $datatofilter = array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start'=> $page
                );
            }

            $data["all_demands"] = $this->demande->getRows($datatofilter);

            $data[$demands] = $this->demande->getRows($datatofilter);
            /*foreach($data as $info){
                $datas['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($info->id);
                foreach($datas as $infos){
                    $data->date_relance .= $datas->dtrelance;
                }
            }
            // LISTE DATE RELANCE A FAIRE
           /* $dtrelance ="test ";
           // $data_pass[$demands] = new array(array());
            
                
                $info->date_relance = "test";
               
             $relance["dtrelance"] = $this->historiqueRelance->getHistoriqueRelanceById($info->id_demande);
                // parcours dat relance
                $dtrelance ="test ";
                foreach($relance as $info_date){
                    //concatener
                }
                
                //affect date relance
               
            }
            */
            return $data[$demands];
        }
    }

    public function _gather_results_for_labo($demands, $status, $laboEmail,$page=1)
    {
        $etudeId = $this->etude->getAllEtudeByMail($laboEmail);
        $listId = array();
        foreach ( $etudeId as $valId){
            $listId[] = $valId['id'];
            //echo "*****id etude ====".$valId['id'];
        }
        $data[$demands] = $this->demande->getByMultipleIdEtude($listId,$status,$page,$this->limit_page,'');
        
        return $data[$demands];
    }
   public function _gather_results_labo($demands, $status, $labo)
    {
       
        //Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");

            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearchLabo($status, $labo, $query);

                return $data[$demands];
            }
        } //Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");

            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_labo_by($status, $labo, $sort_by);

                return $data[$demands];
            }
        } //If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];

            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFilteredLabo($status, $labo, $filter_criteria, $_POST[$filter_criteria]);

                return $data[$demands];
            }

            $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, $_POST[$filter_criteria]);

            return $data[$demands];
        } //If none of the two above, just show the normal results
        else {
            $data[$demands] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => $status
                    
                )
            ));

            return $data[$demands];
        }
    } 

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

    public function _bulk_treat_demands($validate_status, $pending_status, $redirect_to)
    {
        if ($this->input->post("clicked_button") == "validate" && $this->input->post("checkbox") != "") {

            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'VALIDATE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer(),
                    //'description'           => $detail_modif,
                    //'verificatorComment'    => $_POST['verificatorComment'],
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_validate($this->input->post("checkbox"), $validate_status);
            redirect($redirect_to); //Use of redirect here to avoid showing the filter icon on the dashboard after submitting
        } else if ($this->input->post("clicked_button") == "reject" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'REFUSE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer(),
                    //'description'           => $detail_modif,
                    //'verificatorComment'    => $_POST['verificatorComment'],
                );
                $this->Audittrail->insertData($datas);
            }
            $this->demande->bulk_validate($this->input->post("checkbox"), "REJECTED");
            redirect($redirect_to);
        } else if ($this->input->post("clicked_button") == "pending" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'UPDATE_MASSE_WAITING_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer(),
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_pending($this->input->post("checkbox"), $pending_status);
            redirect($redirect_to);
        } else if (in_array($this->input->post("clicked_button"), ["validate", "reject", "pending"]) && $this->input->post("checkbox") == "") {
            redirect($redirect_to);
        }
    }

    public function clients()
    {
        $query = $this->input->get("query");
        $res = $this->client->getRows($query);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['allcli'] = $res;
        $data['user'] = $user;
       
        $email_labo ="";
        
       foreach($res as $info){
            $email_labo = $info->laboEmail;
            $mails = explode(",",$email_labo);
            $count = count($mails);
            $laboEmail ="";
            for ($i=0; $i<$count; $i++ ){
                if ($i==0){
                    $laboEmail .= $mails[$i];
                }else{
                    $laboEmail .= ",".$mails[$i];
                }
                
               // echo $maile." </br>";
                $con['conditions'] = array(
                    'email'=>$mails[$i]
                    
                );
                $checkLogin = $this->user->getRows($con);
                if($checkLogin == false){
                    $laboEmail .= "<i> (Utilisateur PRS non inscrit)</i>";
                }
           }
           $info->laboEmail = $laboEmail;
       }
       
      
        
            
        $data['active_page'] = 'clients';
        $this->load->view('dashboard/etudes', $data);
         }
    
    public function ajoutclient()
    {
        if (isset($_POST) && !empty($_POST)) {
            unset($_POST["formSubmit"]);
            $query = $this->input->get("query");
            $res = $this->client->getRows($query);
            $data['allcli'] = $res;
            
            
            
            $con['returnType'] = 'single';
            $con['conditions'] = array(
                'code'=>$this->input->post('code'),
                'labo' => $this->input->post('labo')
                
            );
            $checkEtude= $this->etude->getDoublon($con);
           
            $status_msg = array('msg' => "");
            if ($checkEtude){
               
                $status_msg = array('msg' => "|". trans('list_study')." ".trans('exist_base'));
                
            }else{
                if($this->client->insertData($_POST)){
                    $status_msg = array('msg' => "|". trans('ajout_etude'));
                }
                
            }
            $this->session->set_flashdata('status_msg', $status_msg);
            redirect("dashboard/clients");
        }
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutclient';
        $data["devise"] = $this->devise->getAllDevise();
        $this->load->view('dashboard/newetudes', $data);
        }

    public function modifieretude($id = 0)
    {
        if (isset($_POST) && !empty($_POST)) {
            unset($_POST["formSubmit"]);
            $this->client->editData($id, $_POST);
            $status_msg = array('msg' => "|". trans('modif_etude1'));
            $this->session->set_flashdata('status_msg', $status_msg);
            
            redirect("index.php/dashboard/clients");
        }
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutclient';
        $data['clients'] = $this->client->getById($id);
        $data["devise"] = $this->devise->getAllDevise();
        $this->load->view('dashboard/editetudes', $data);
        
    }
    public function etudesuser($id)
    {
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $userEtude = $this->user->getRows(array('id' => $id));
        //echo $userEtude['role'];
        if ($userEtude['role'] == "labo"){
            $data['alletude'] = $this->etude->getAllEtudeByUser($userEtude['email']);
        }
        if ($userEtude['role'] == "patients"){
            $data['alletude'] = $this->demande->listetudeparuser($id);
        }
        
        $data['user'] = $user;
        $data['active_page'] = 'etudesuser';
        $this->load->view('dashboard/etudesuser', $data);
    }
    public function demanduser($id)
    {
        
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $userEtude = $this->user->getRows(array('id' => $id));
        if ($userEtude['role'] == "labo"){
            //$res = $this->etude->getAllEtudeByUser($userEtude['email']);
            $etudeId = $this->etude->getAllEtudeByMail($userEtude['email']);
            $listId = array();
            foreach ( $etudeId as $valId){
                $listId[] = $valId['id'];
                // echo "id etude ====".$valId['id'];
            }
            $res = $this->demande->getByMultipleIdEtude($listId,"",1,0,'');
         }
        if ($userEtude['role'] == "patients"){
            $res = $this->demande->listedemandeparuser($id);
        }
        
        $data['alluser'] = $res;
        $data['user'] = $user;
        $data['active_page'] = 'demanduser';
        $this->load->view('dashboard/demanduser', $data);
    }
    public function user_account()
    {
        //$query = $this->input->get("query");
        // $res = $this->client->getRows($query);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['alluser'] = $this->user->getallRows();
        $data['user'] = $user;
        $data['active_page'] = 'user_account';
        $this->load->view('dashboard/user_account', $data);
    }
    public function ajoutuser()
    {
        if (isset($_POST) && !empty($_POST)) {
            unset($_POST["formSubmit"]);
            $date = new DateTime('now');
            $resultNow = $date->format('Y-m-d H:i:s');
            $data = array(
                'username'  => $this->input->post('nom_patient'),
                'type_user' => 'patients',
                'name'      => $this->input->post('prenom_patient'),
                'email'     => $this->input->post('adresse_mail'),
                'password'  => md5($this->input->post('password')),
                'gender'    => $this->input->post('sexe_patient'),
                'created'   => $resultNow,
                'status'    => 0,
                'role'      => 'patients'
            );
            
            $mdp=$this->input->post('password');
            $user_id = $this->user->insertUser($data);
            
            if ($user_id != null ){
                
                $message  = utf8_encode(trans('hello') . $this->input->post('nom_patient')." ".$this->input->post('prenom_patient') . '! ');
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription') );
                $message .= "\r\n";
                $message .= utf8_encode("Voici votre login et mot de passe :").$this->input->post('adresse_mail')  ." / ".$mdp;
                $message .= "\r\n";
                $message .= utf8_encode("Votre compte n'est pas active tant que vous ne confirmez pas votre inscription.");
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode("Veuillez cliquer le lien ci-dessous lien pour confirmer votre inscription : ");
                $lien_confirm = site_url("users/confirmation")."?user_id=".$user_id."&active=1";
                $message .= "\r\n";
                $message .= html_entity_decode($lien_confirm,ENT_HTML5);
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode('Exc�llente journ�e !');
                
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
            $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
            $this->email->to($this->input->post('adresse_mail'));
            $this->email->subject('Confirmation de votre compte');
            $this->email->message($message)  ;
            if (!$this->email->send()){
                $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
                $this->session->set_flashdata('status_msg', $status_msg);
            }else{
                $status_msg = array('msg' => ' | Merci! Inscription effectuÃ© avec succÃ¨s. <br>Veuillez consulter votre mail pour activer votre compte.');
                $this->session->set_flashdata('status_msg', $status_msg);
            }
            $this->email->clear();
            //unset($this->email);
            
            
        }else{
            $status_msg = array('msg' => 'Echec inscription patient. Veuillez vous rÃ¨inscrire.Merci!');
            $this->session->set_flashdata('status_msg', $status_msg);
        }
            redirect("dashboard/user_account");
        }
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutuser';
        $data['laboinfo']  = array(
            'code' => "",
            'labo' => "",
            'laboEmail' => "",
            'display'  => "none",
            'display1'  => "show",
            'activePatient'  => "1",
            'activeArc'  => "0"
        );
        
        $this->load->view('users/create', $data);
    }
    
    public function modifieruser($id = 0)
    {
        if (isset($_POST) && !empty($_POST)) {
            unset($_POST["formSubmit"]);
           
            if(isset($_POST['id'])){
                //$date = new DateTime('now');
                //$resultNow = $date->format('Y-m-d H:i:s');
                
                
                
                if ($this->input->post('status')==1){$stat= "Active";}
                elseif ($this->input->post('status')== 0){$stat= "Desactive";}
                
               if(isset($_POST['password']) && $this->input->post('password') != ""){
                    $new_password = md5($this->input->post('password'));
                    $data = array('password' => $new_password);
                    $user_id = $this->user->updatePatient($data,$id);
                }
                $dates = new DateTime('now');
                $resultNow = $dates->format('Y-m-d H:i:s');
                $data= array(
                    'name'     => $this->input->post('name'),
                    'username'      => $this->input->post('username'),
                    'email'     => $this->input->post('email'),
                    'gender'    => $this->input->post('gender'),
                    'status'    => $this->input->post('status'),
                    'role'      => $this->input->post('role'),
                    'type_user' => $this->input->post('type_user'),
                    'modified'  =>$resultNow
                );
                
               
                
               $user_id = $this->user->updatePatient($data,$id);
            
            //test si doublon user
            if ($user_id != null ){
                
                $message  = trans('hello').$this->input->post('name')." ".$this->input->post('username') . ', ';
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('modif_compte'));
                $message .= "\r\n";
                $message .= utf8_encode(trans('gender')).": ". $this->input->post('gender');
                $message .= "\r\n";
                $message .= utf8_encode(trans('nometprenom')).": ".$this->input->post('name') ."  ".$this->input->post('username');
                $message .= "\r\n";
                $message .= utf8_encode(trans('roles')).": ".$this->input->post('role');
                $message .= "\r\n";
                $message .= utf8_encode(trans('email')).": ".$this->input->post('email');
                $message .= "\r\n";
				if(!empty($this->input->post('password'))){
                $message .= utf8_encode(trans('label_password')).": ".$this->input->post('password');
                }else{
                    $message .= utf8_encode(trans('label_password_nochange'));
                }                
                $message .= "\r\n";
                $message .= utf8_encode(trans('status')).": ".$stat;
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription4'));
                
                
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
                $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                $this->email->to($this->input->post('email'));
                $this->email->subject(trans('modif_compte2'));
                $this->email->message($message)  ;
                $this->email->send();// si echec d envoi mail
                
                $status_msg = array('msg' => "| ". trans('modif_compte1'));
                $this->session->set_flashdata('status_msg', $status_msg);
            }else{
                $status_msg = array('msg' => trans('modif_compte3'));
               $this->session->set_flashdata('status_msg', $status_msg);
            }
            
            //$status_msg = array('msg' => '| Modification utilisateur effectuÃ© avec succÃ¨s');
            
            redirect("index.php/dashboard/user_account");
            }}
       
        
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutuser';
        
        $data['users'] = $this->user->getById($id);
        $this->load->view('dashboard/edituser', $data);
    }
    public function retirerUser($id = 0)
    {
        $status_msg = array('msg' => "| ". trans('suppr'));
        $this->session->set_flashdata('status_msg', $status_msg);
        $this->user->retraitUser($id);
        redirect("dashboard/user_account");
    }
public function audit()
    {
        $query = $this->input->get("query");
        $resCount = $this->Audittrail->getRowsCount();
       // echo 'nombre libge ='.$resCount;
        
        if ($resCount > 0 ){
            $res = $this->Audittrail->getRowsGroup($query);
        }else{
            $res = $this->Audittrail->getRows();
        }
        
       
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['allaudit'] = $res;
        $data['user'] = $user;
        $data['active_page'] = 'audit';
        $this->load->view('dashboard/audit', $data);
    }

    public function detailAudit($id = 0)
    {
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
		$data['demandeinfo']  = array(
            'id_demande' => $id
       	);
        $data['statusrib'] = $this->rib_status;
        $data['active_page'] = 'detailAudit';
        $this->load->view('dashboard/detailAudit', $data);
    }
    public function statistique_patient($id = 0)
    {
       $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
       $data['all'] = $this->StatP->getallRows();
       $data['user'] = $user;
       //$data['users'] = $this->user->getById($id);
       $data['active_page'] = 'statistique_patient';
       $this->load->view('dashboard/statistique_patient', $data);
    }
    public function statistique_verif($id = 0)
    {
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['allV'] = $this->StatV->getallRows();
        $data['user'] = $user;
        //$data['users'] = $this->user->getById($id);
        $data['active_page'] = 'statistique_verif';
        $this->load->view('dashboard/statistique_verif', $data);
    }
    public function supprimerAudit($id = 0)
    {
        $status_msg = array('msg' => "| ". trans('suppr'));
        $this->session->set_flashdata('status_msg', $status_msg);
        $this->Audittrail->deleteAuditTrail($id);
        redirect("dashboard/audit");
    }

    /**
     * Authentification de l'admin avec d'autre compte utilisateur
     *
     * @param string $email
     * @return array|bool
     */
    public function oauth()
    {
        $email = $this->input->post('email');
        $authenticate = $this->authenticate($email);

        if (!is_bool($authenticate) && !empty($authenticate)) {
            redirect('dashboard');
        }

        // si utilisateur qui n'est pas enregistrÃ©s dans PRS.
        // Rediriger sur la page courrante de l'admin
        redirect('dashboard');
    }

    /**
     * RÃ©cuperer l'information de l'utilisateur ou en va se connecter.
     *
     * @param string $email
     * @return array|bool
     */
    private function authenticate($email)
    {
        
        $object = $this->user;
        if ($object) {
            $parameters['conditions'] = array(
                'email'=> $object->email,
                'password' => $object->password,
                'status' => '1'
            );

            $checkLogin = $this->user->getRows($parameters);

            if (!is_bool($checkLogin) && null !== $checkLogin) {
                // DÃ©truire la session en cours : session admin
                $datas['isUserLoggedIn'] = true;
                $datas['userId'] = $checkLogin[0]['id'];
                $datas['userName'] = $checkLogin[0]['name'].' '.$checkLogin[0]['username'];
                $datas['userRole'] = $checkLogin[0]['role'];

                $this->session->set_userdata($datas);

                return $checkLogin[0];
            }
        }

        return true;
    }
    
    public function historiqueRelance($id = 0){
        $data['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($id);
        $this->load->view('dashboard/pending_labo', $data);
    }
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
} 