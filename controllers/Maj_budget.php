<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe MiSE A JOUR BUDGET dans PRS
 * @author Bruce
 * @version 1.1.4
 *
 */   
class Maj_budget extends CI_Controller
{
    /**
     *  Construteur de la classe bugdet
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('etude');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
    }
    
    /**
     * Mise a jour table budget avance et envoi mail automatique au administrataeur notifiant l'echec de mise à jour
     * Cette tache est configurée sur le CRON du serveur 
     * @author Bruce
     * @version 1.1.4
     */        

    function budget($page_search=1){      
        // lister les accolade
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        $options=array(
            'page'=>$page_search   
        );
            
        $url = "";
		if(!empty($options)) {
			$url = "?".http_build_query($options);
		}
        $curl = curl_init();
        /********prod
		curl_setopt($curl, CURLOPT_URL, "https://www.facturation.pro/firms/44839/invoices.json".$url);
        curl_setopt($curl, CURLOPT_USERPWD, "55228:uS-DCEKBZI3vqSCIkUxl");*/
        curl_setopt($curl, CURLOPT_URL, "https://www.facturation.pro/firms/65424/invoices.json".$url);
        curl_setopt($curl, CURLOPT_USERPWD, "60950:BOjrdjoWlajlG7KOs4V6");
		curl_setopt($curl, CURLOPT_USERAGENT,'User-Agent: Monappa (bralaibetarafina@pharmaspecific.fr)');
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_HEADER, array('Content-type: application/json; charset=utf-8'));
        curl_setopt($curl, CURLOPT_VERBOSE, true);
		curl_setopt($curl, CURLOPT_COOKIESESSION, false);
		$return = curl_exec($curl);
        $info = curl_getinfo($curl);
        $error=curl_error($curl);
        curl_close($curl);
        $response = null;

		$return = explode("\n", $return);
		$data_avance = json_decode(end($return));
               
		$status = array();
        $pagination = array();
		foreach ($return as $keystatu => $valuestatu) {
			if(stripos($valuestatu, "Status:") > -1) {
				$status = explode(" ",$valuestatu);
			
                break;
			}
		}
        foreach ($return as $keypage => $valuepage) {
            if(stripos($valuepage, "X-Pagination:") > -1) {
				$pagination = explode(" ",$valuepage);
			
                break;	
			}
		}
        $page_data =  json_decode(end($pagination));
		if($page_data){
			if ($page_data->total_pages>1) {
            
				for ($i=2; $i <=$page_data->total_pages ; $i++) {
					$url3 = "";                
					$options2=array(
						'page'=>$i  
					);
					if(!empty($options2)) {
						$url3 = "?".http_build_query($options2);
					} 
					$curl2 = curl_init();            
					/****prod
					curl_setopt($curl2, CURLOPT_URL, "https://www.facturation.pro/firms/44839/invoices.json".$url3);
					curl_setopt($curl2, CURLOPT_USERPWD, "55228:uS-DCEKBZI3vqSCIkUxl");*/
					curl_setopt($curl2, CURLOPT_URL, "https://www.facturation.pro/firms/65424/invoices.json".$url3);
					curl_setopt($curl2, CURLOPT_USERPWD, "60950:BOjrdjoWlajlG7KOs4V6");
					curl_setopt($curl2, CURLOPT_USERAGENT,'User-Agent: Monappa (bralaibetarafina@pharmaspecific.fr)');
					curl_setopt($curl2, CURLOPT_SSL_VERIFYPEER, 0);
					curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($curl2, CURLOPT_HEADER, array('Content-type: application/json; charset=utf-8'));
					curl_setopt($curl2, CURLOPT_VERBOSE, true);
					curl_setopt($curl2, CURLOPT_COOKIESESSION, false);
					$return2 = curl_exec($curl2);
					//$return1 = curl_exec($curl2);
					$info2 = curl_getinfo($curl2);
					$error2=curl_error($curl2);
					curl_close($curl2);

					$return2 = explode("\n", $return2);
					$data_avance2 = json_decode(end($return2));
					$data_avance = array_merge($data_avance,$data_avance2);
				}
				
			}
		}
                
            
		$page_objet =  json_decode(end($pagination));
        

		$code = (int)$status[1];
		$message = end($status);        
		$page =  json_decode(end($pagination));
        /*$vowels = array("\\");
        $page = str_replace($vowels, "\\", $page);
        $page = explode("\\",$value);*/
        $response = array('error'=>array('code_error'=>null,'is_error'=>null,'message'=>null),
        'response'=>null,'page'=>null);
        $response['error']['code_error'] = $code;
		if($code < 400) {
			$response['error']['is_error'] = false;
			$response['page'] = $page;
		}else {
			$response['error']['is_error'] = true;
			$response['error']['message'] = $message;
		}
        //$response['user'] = $users;
        $response['active_page'] = 'budget';
		$response['response'] = $data_avance;
       //$response['responsee'] =$data_budget;
        
        $page_=0;
        $nbrtpage_=0;
        if ($page_objet) {
            $page_=$page_objet->current_page;
            $nbrtpage_=$page_objet->total_pages;
        }
        $response['InfoPage']  = array(
            'page' => $page_,
            'nbtotalpage' => $nbrtpage_
            
        );
        $i=1;
        $dataAinserer=array();
		if($data_avance){
			foreach ($data_avance as $keyData_avance => $valueData_avance) {            
					$dataAinserer[$keyData_avance]['id'] =  $valueData_avance->id;
					$dataAinserer[$keyData_avance]['title']  =  $valueData_avance->title;
					$dataAinserer[$keyData_avance]['full_invoice_ref'] =  $valueData_avance->full_invoice_ref;
					$dataAinserer[$keyData_avance]['total_with_vat'] =  $valueData_avance->total_with_vat;
					$dataAinserer[$keyData_avance]['total'] =  $valueData_avance->total;
					$dataAinserer[$keyData_avance]['invoiced_on'] =  $valueData_avance->invoiced_on;
					$dataAinserer[$keyData_avance]['paid_on'] =  $valueData_avance->paid_on;
					$dataAinserer[$keyData_avance]['updated_at'] =  $valueData_avance->updated_at;
					$dataAinserer[$keyData_avance]['created_at'] =  $valueData_avance->created_at;
					$dataAinserer[$keyData_avance]['montant_recu'] = 0;
					if ($valueData_avance->paid_on) {
						$dataAinserer[$keyData_avance]['montant_recu'] = $valueData_avance->total_with_vat;
					} 
					$dataAinserer[$keyData_avance]['ecart'] =  $valueData_avance->total_with_vat - $dataAinserer[$keyData_avance]['montant_recu'] ;
				
			}
			
		}
        //TRUNCATE `budget_avance`;$this->db->truncate('table_name');
        //$resultTruncate = false;
        $resultTruncate= $this->budget_avance->truncateTable('budget_avance');
        $resultInsertion = false;
        if ($resultTruncate) {
            $resultInsertion = $this->budget_avance->insertBatch($dataAinserer);
            if (!$resultInsertion) {
                $this->load->library('email');
                $dateNow = date("d/m/Y", time());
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

                $message = utf8_encode('Bonjour, ');
                $message .= "\r\n";
                $message .= utf8_encode("La mise à jour du table bugdet du ". $dateNow ." n'était pas exécuter, veuillez l'exécuter manuellement");
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode('Excellente journée !');
                $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
                $this->email->to('bralaibetarafina@pharmaspecific.fr');
            
                $this->email->subject('Mise à jour Budget non exécuter '. $dateNow);
                $this->email->message($message);
                if (! $this->email->send()) {

                    echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
                }
                $this->email->clear();
            }
        }else{
            $this->load->library('email');
            $dateNow = date("d/m/Y", time());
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

            $message = utf8_encode('Bonjour, ');
            $message .= "\r\n";
            $message .= utf8_encode("La mise à jour du table budget du ". $dateNow ." n'était pas exécuter,la truncate ne peut pas être exécuter, veuillez l'exécuter manuellement");
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= utf8_encode('Excellente journée !');
            $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
            $this->email->to('bralaibetarafina@pharmaspecific.fr');
        
            $this->email->subject('Mise à jour Budget non exécuter '. $dateNow);
            $this->email->message($message);
            if (! $this->email->send()) {

                echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
            }
            $this->email->clear();
        }
        
        //echo json_encode($resultInsertion);
    }
    /**
     * Mise a jour table prestation service et envoi mail automatique au administrataeur notifiant l'echec de mise à jour
     * Cette tache est configurée sur le CRON du serveur 
     * @author Bruce
     * @version 1.1.4
     */        

    function budget_facture($page_search=1){      
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
      
        $options=array(
            'page'=>$page_search   
        );
            
        $url = "";
		if(!empty($options)) {
			$url = "?".http_build_query($options);
		}
        $curl = curl_init();
        /*****prod
		curl_setopt($curl, CURLOPT_URL, "https://www.facturation.pro/firms/40192/invoices.json".$url);
        curl_setopt($curl, CURLOPT_USERPWD, "55228:uS-DCEKBZI3vqSCIkUxl");*/
        curl_setopt($curl, CURLOPT_URL, "https://www.facturation.pro/firms/65427/invoices.json".$url);
        curl_setopt($curl, CURLOPT_USERPWD, "60950:BOjrdjoWlajlG7KOs4V6");
		curl_setopt($curl, CURLOPT_USERAGENT,'User-Agent: Monappa (bralaibetarafina@pharmaspecific.fr)');
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_HEADER, array('Content-type: application/json; charset=utf-8'));
        curl_setopt($curl, CURLOPT_VERBOSE, true);
		curl_setopt($curl, CURLOPT_COOKIESESSION, false);
		$return = curl_exec($curl);
        $info = curl_getinfo($curl);
        $error=curl_error($curl);
        curl_close($curl);
        $response = null;

		$return = explode("\n", $return);
		$data_facture = json_decode(end($return));
               
		$status = array();
        $pagination = array();
		foreach ($return as $keystatu => $valuestatu) {
			if(stripos($valuestatu, "Status:") > -1) {
				$status = explode(" ",$valuestatu);
			
                break;
			}
		}
        foreach ($return as $keypage => $valuepage) {
            if(stripos($valuepage, "X-Pagination:") > -1) {
				$pagination = explode(" ",$valuepage);
			
                break;	
			}
		}
        $page_data =  json_decode(end($pagination));
        if ($page_data->total_pages>1) {
            
            for ($i=2; $i <=$page_data->total_pages ; $i++) {
                $url3 = "";                
                $options2=array(
                    'page'=>$i  
                );
                if(!empty($options2)) {
                    $url3 = "?".http_build_query($options2);
                } 
                $curl2 = curl_init();            
                /*****prod
                curl_setopt($curl2, CURLOPT_URL, "https://www.facturation.pro/firms/40192/invoices.json".$url3);
                curl_setopt($curl2, CURLOPT_USERPWD, "55228:uS-DCEKBZI3vqSCIkUxl");*/
                curl_setopt($curl2, CURLOPT_URL, "https://www.facturation.pro/firms/65427/invoices.json".$url3);
                curl_setopt($curl2, CURLOPT_USERPWD, "60950:BOjrdjoWlajlG7KOs4V6");
                curl_setopt($curl2, CURLOPT_USERAGENT,'User-Agent: Monappa (bralaibetarafina@pharmaspecific.fr)');
                curl_setopt($curl2, CURLOPT_SSL_VERIFYPEER, 0);
                curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl2, CURLOPT_HEADER, array('Content-type: application/json; charset=utf-8'));
                curl_setopt($curl2, CURLOPT_VERBOSE, true);
                curl_setopt($curl2, CURLOPT_COOKIESESSION, false);
                $return2 = curl_exec($curl2);
                //$return1 = curl_exec($curl2);
                $info2 = curl_getinfo($curl2);
                $error2=curl_error($curl2);
                curl_close($curl2);

                $return2 = explode("\n", $return2);
                $data_facture2 = json_decode(end($return2));
                $data_facture = array_merge($data_facture,$data_facture2);
            }
            
        }        
            
		$page_objet =  json_decode(end($pagination));
        

		$code = (int)$status[1];
		$message = end($status);        
		$page =  json_decode(end($pagination));
        /*$vowels = array("\\");
        $page = str_replace($vowels, "\\", $page);
        $page = explode("\\",$value);*/
        $response = array('error'=>array('code_error'=>null,'is_error'=>null,'message'=>null),
        'response'=>null,'page'=>null);
        $response['error']['code_error'] = $code;
		if($code < 400) {
			$response['error']['is_error'] = false;
			$response['page'] = $page;
		}else {
			$response['error']['is_error'] = true;
			$response['error']['message'] = $message;
		}
        //$response['user'] = $users;
        $response['active_page'] = 'budget';
		$response['response'] = $data_facture;
       //$response['responsee'] =$data_budget;
        
        $response['InfoPage']  = array(
            'page' => $page_objet->current_page,
            'nbtotalpage' => $page_objet->total_pages
            
        );
        $i=1;
        $dataAinserer=array();
        foreach ($data_facture as $keyData_facture => $valueData_facture) {            
                $dataAinserer[$keyData_facture]['id'] =  $valueData_facture->id;
                $dataAinserer[$keyData_facture]['title']  =  $valueData_facture->title;
                $dataAinserer[$keyData_facture]['full_invoice_ref'] =  $valueData_facture->full_invoice_ref;
                $dataAinserer[$keyData_facture]['total'] =  $valueData_facture->total;
                $dataAinserer[$keyData_facture]['total_with_vat'] =  $valueData_facture->total_with_vat;
                $dataAinserer[$keyData_facture]['invoiced_on'] =  $valueData_facture->invoiced_on;
                $dataAinserer[$keyData_facture]['paid_on'] =  $valueData_facture->paid_on;
                $dataAinserer[$keyData_facture]['updated_at'] =  $valueData_facture->updated_at;
                $dataAinserer[$keyData_facture]['created_at'] =  $valueData_facture->created_at;
                $dataAinserer[$keyData_facture]['montant_recu'] = 0;
                if ($valueData_facture->paid_on) {
                    $dataAinserer[$keyData_facture]['montant_recu'] = $valueData_facture->total_with_vat;
                } 
                $dataAinserer[$keyData_facture]['ecart'] =  $valueData_facture->total_with_vat - $dataAinserer[$keyData_facture]['montant_recu'] ;
            
        }
        //TRUNCATE `budget_facture`;$this->db->truncate('table_name');
        //$resultTruncate = false;
        $resultTruncate= $this->budget_facture->truncateTable('budget_facture');
        $resultInsertion = false;
        if ($resultTruncate) {
            $resultInsertion = $this->budget_facture->insertBatch($dataAinserer);
            if (!$resultInsertion) {
                $this->load->library('email');
                $dateNow = date("d/m/Y", time());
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

                $message = utf8_encode('Bonjour, ');
                $message .= "\r\n";
                $message .= utf8_encode("La mise à jour de la prestation service du ". $dateNow ." n'était pas exécuter, veuillez l'exécuter manuellement");
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode('Excellente journée !');
                $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
                $this->email->to('bralaibetarafina@pharmaspecific.fr');
            
                $this->email->subject('Mise à jour de la prestation service non exécuter '. $dateNow);
                $this->email->message($message);
                if (! $this->email->send()) {

                    echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
                }
                $this->email->clear();
            }
        }else{
            $this->load->library('email');
            $dateNow = date("d/m/Y", time());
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

            $message = utf8_encode('Bonjour, ');
            $message .= "\r\n";
            $message .= utf8_encode("La mise à jour de la prestation service du ". $dateNow ." n'était pas exécuter,la truncate ne peut pas être exécuter, veuillez l'exécuter manuellement");
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= utf8_encode('Excellente journée !');
            $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
            $this->email->to('bralaibetarafina@pharmaspecific.fr');
        
            $this->email->subject('Mise à jour de la prestation service non exécuter '. $dateNow);
            $this->email->message($message);
            if (! $this->email->send()) {

                echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
            }
            $this->email->clear();
        }
        
        //echo json_encode($resultInsertion);
    }


} 