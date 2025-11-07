<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AmendementEtude extends CI_Controller {
    /**
     *  Construteur de la classe Legal
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */
    
    public function __Construct()
    {
        parent::__construct();
        $this->load->model('etude');
        $this->load->model('client');
        $this->load->model('user');
        $this->load->model('amendementModel');
        $this->load->model('historiqueAmendementModel');
    }
    
    
    /**
     * Affiche les amendement Etude
     * @author Bruce
     * @version 2.0.1
     */
    public function showAmendement($id_etude=0)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['clients'] = $this->client->getById($id_etude);
            $data['amendement'] = $this->amendementModel->findById_etude($id_etude);
            $data['active_page'] = 'clients';
            $this->load->view('dashboard/amendementEtude', $data);
        }else{
            redirect('users/login');
        }
    }
    /**
     * Creation les amendement Etude
     * @author Bruce
     * @version 2.0.1
     */
    public function ajoutAmendement($id_etude=0)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['clients'] = $this->client->getById($id_etude);
            $data['active_page'] = 'clients';
            if(isset($_POST["formSubmit"]))
            {
                $montant=$this->input->post('montant');
                $date=$this->input->post('date');
                $dateChangOrder=null;
                if(!empty($this->input->post('date')))
                {
                    $dataDate1 = explode("/", $date);
                    $dataDate11 = new DateTime();
                    $dataDate11->setDate($dataDate1[2],$dataDate1[1],$dataDate1[0]);
                    $dateChangOrder = $dataDate11->format('Y-m-d');
                }
                $uploadChangeOrder='';
                $resultat_insertionChangeOrder='';
                if(!empty($_FILES["justificatif_ChangeOrder"]["name"]))
                {
                    $target_dirChangeOrder = "documents/budget/";
                    $file_extensionChangeOrder = pathinfo($_FILES["justificatif_ChangeOrder"]["name"], PATHINFO_EXTENSION);
                    $filenameChangeOrder = "CO_".$data['clients']->code."_". date("Ymdhis"). "." . $file_extensionChangeOrder;
                    $target_fileChangeOrder = $target_dirChangeOrder . $filenameChangeOrder;
                    //à commenter pour tester
                    move_uploaded_file($_FILES["justificatif_ChangeOrder"]["tmp_name"], $target_fileChangeOrder);
                      
                    //test si PJ envoyé
                    if (!file_exists($target_fileChangeOrder)) {
                        $resultat_insertionChangeOrder=trans('pj_non_envoye'). pathinfo($_FILES["justificatif_ChangeOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1');
                    }
                        
                    $uploadChangeOrder = $filenameChangeOrder;
                }
                $insert = array(
                    'montant' => $montant,
                    'date' => $dateChangOrder,
                    'justificatif' => $uploadChangeOrder,
                    'id_etude' => $data['clients']->id
                );
                $idAmendement=$this->amendementModel->addAmendement($insert);
                if ($idAmendement) {
                    if ($resultat_insertionChangeOrder !='') {
                        $data['msg_PJCO']="|" .$resultat_insertionChangeOrder;
                    }
                    $description=array(array(
                        'montant'=>$montant,
                        'date'=>$date,
                        'justificatif'=>$uploadChangeOrder)
                    );
                    $historique=array(
                        'id_user'      => $user['id'],
                        'id_amendement'     => $idAmendement,
                        'ip'           => $this->getClientIpServer(),
                        'action'=>'creation',
                        'description'=>json_encode($description)
                    );
                    $this->historiqueAmendementModel->add($historique);
                }
                $data['amendement'] = $this->amendementModel->findById_etude($data['clients']->id);
                $this->load->view('dashboard/amendementEtude', $data);
            }else{
                $this->load->view('dashboard/ajoutAmendementEtude', $data);
            }
        }else{
            redirect('users/login');
        }
    }
    
    /**
     * Modifier les amendements Etude
     * @author Bruce
     * @version 2.0.1
     */
    public function modifierAmendement($id=0)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $amendement = $this->amendementModel->getAmendementById($id);
            $data['amendement'] = $amendement;
            $data['clients'] = $this->client->getById($amendement->id_etude);
            $data['active_page'] = 'clients';
            if(isset($_POST["formSubmit"]))
            {
                $montant=$this->input->post('montant');
                $date=$this->input->post('date');
                $montantAncien=$this->input->post('montantAncien');
                $dateAncien=$this->input->post('dateAncien');
                $justificatifAncien=$this->input->post('justificatifAncien');
                $dateChangOrder=null;
                if(!empty($this->input->post('date')))
                {
                    $dataDate1 = explode("/", $date);
                    $dataDate11 = new DateTime();
                    $dataDate11->setDate($dataDate1[2],$dataDate1[1],$dataDate1[0]);
                    $dateChangOrder = $dataDate11->format('Y-m-d');
                }
                $uploadChangeOrder='';
                $resultat_insertionChangeOrder='';
                if(!empty($_FILES["justificatif_ChangeOrder"]["name"]))
                {
                    $target_dirChangeOrder = "documents/budget/";
                    $file_extensionChangeOrder = pathinfo($_FILES["justificatif_ChangeOrder"]["name"], PATHINFO_EXTENSION);
                    $filenameChangeOrder = "CO_".$data['clients']->code."_". date("Ymdhis"). "." . $file_extensionChangeOrder;
                    $target_fileChangeOrder = $target_dirChangeOrder . $filenameChangeOrder;
                    //à commenter pour tester
                    move_uploaded_file($_FILES["justificatif_ChangeOrder"]["tmp_name"], $target_fileChangeOrder);
                      
                    //test si PJ envoyé
                    if (!file_exists($target_fileChangeOrder)) {
                        $resultat_insertionChangeOrder=trans('pj_non_envoye'). pathinfo($_FILES["justificatif_ChangeOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1');
                    }
                        
                    $uploadChangeOrder = $filenameChangeOrder;
                }
                $insert = array();
                if ($uploadChangeOrder=="") {
                    
                    $insert = array(
                        'montant' => $montant,
                        'date' => $dateChangOrder
                    );
                }else{
                    $insert = array(
                        'montant' => $montant,
                        'date' => $dateChangOrder,
                        'justificatif' => $uploadChangeOrder
                    );
                }
                $idAmendement=$this->amendementModel->updateAmendement($id,$insert);
                if ($idAmendement) {
                    if ($resultat_insertionChangeOrder !='') {
                        $data['msg_PJCO']="|" .$resultat_insertionChangeOrder;
                    }
                    $donneeModifier=array();
                    if($montant != $montantAncien)
                    {
                        $modifierCurrent=array(
                            'label1'=>'changeOrder',
                            'label2'=>'changeto',
                            'oldVal'=>$montantAncien,
                            'newVal'=>$montant
                        );
                        array_push($donneeModifier,$modifierCurrent);
                    }
                    if($date != $dateAncien)
                    {
                        $modifierCurrent=array(
                            'label1'=>'dateChangeOrder',
                            'label2'=>'changeto',
                            'oldVal'=>$dateAncien,
                            'newVal'=>$date
                        );
                        array_push($donneeModifier,$modifierCurrent);
                    }
                    if($uploadChangeOrder!="" && $uploadChangeOrder != $justificatifAncien)
                    {
                        $modifierCurrent=array(
                            'label1'=>'justificatif',
                            'label2'=>'changeto',
                            'oldVal'=>$justificatifAncien,
                            'newVal'=>$uploadChangeOrder
                        );
                        array_push($donneeModifier,$modifierCurrent);
                    }
                    $historique=array(
                        'id_user'      => $user['id'],
                        'id_amendement'     => $id,
                        'ip'           => $this->getClientIpServer(),
                        'action'=>'modification',
                        'description'=>json_encode($donneeModifier)
                    );
                    $this->historiqueAmendementModel->add($historique);
                }
                $data['amendement'] = $this->amendementModel->findById_etude($data['clients']->id);
                $this->load->view('dashboard/amendementEtude', $data);
            }else{
                $this->load->view('dashboard/editAmendementEtude', $data);
            }
        }else{
            redirect('users/login');
        }
    }
    /**
     * check amendement Etude
     * @author Bruce
     * @version 2.0.1
     */
    public function checkAmendement($id_etude=0)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $config = array(
                'upload_path' => "./documents/",
                'allowed_types' => "gif|jpg|png|jpeg|pdf",
                'overwrite' => TRUE,
                'max_size' => "8000000"
            );
            $this->load->library('upload', $config);
            $montant = $this->input->post('montant');
            $date = $this->input->post('date');
            $justificatif = $_FILES["file"]["name"];
            if ($montant != "" && $date != "" && !empty($justificatif)){
                $result_file=array('result'=>true);
                echo json_encode($result_file);
            }else{
                $resultDate=true;
                $resultMontant=true;
                $resultJustificatif=true;
                if ($montant =="") {
                    $resultMontant=false;
                }
                if ($date =="") {
                    $resultDate=false;
                }
                if ($justificatif =="") {
                    $resultJustificatif=false;
                }
                $result_file=array('result'=>false,
                'resultMontant'=>$resultMontant,
                'resultDate'=>$resultDate,
                'resultJustificatif'=>$resultJustificatif);
                echo json_encode($result_file);
            }
        }else{
            redirect('users/login');
        }
        
    }
	
    
    /**
     * check amendement Etude
     * @author Bruce
     * @version 2.0.1
     */
    public function checkAmendementModified()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            
            $montant = $this->input->post('montant');
            $date = $this->input->post('date');
            if ($montant != "" && $date != ""){
                $result_file=array('result'=>true);
                echo json_encode($result_file);
            }else{
                $resultDate=true;
                $resultMontant=true;
                if ($montant =="") {
                    $resultMontant=false;
                }
                if ($date =="") {
                    $resultDate=false;
                }
                $result_file=array('result'=>false,
                'resultMontant'=>$resultMontant,
                'resultDate'=>$resultDate);
                echo json_encode($result_file);
            }
        }else{
            redirect('users/login');
        }
        
    }

    
    /**
    
     * @return String $ipaddress : adresse Ip de l'utlisateur connecté
     * @author Bruce
     * @version 2.0.1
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
    /**
    
     * @return String $ipaddress : adresse Ip de l'utlisateur connecté
     * @author Bruce
     * @version 2.0.1
     */
    public function historiqueAmendement($id=0)
    {
        
        $historique=$this->historiqueAmendementModel->getById($id);
        $amendement=$this->amendementModel->getById($id);
        $data['historique'] = $historique;
        $data['amendement'] = $amendement;
        $this->load->view('dashboard/historiqueAmendement',$data);
    }
}