<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';
/**
 * Une classe des message PRS
 * @author Bruce
 * @version 1.1.4
 *
 */
class MobileMessageController extends CI_Controller {
    /**
     *  Construteur de la classe message
     *  Chargement de tous les models message
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        
        parent::__construct();        
        $this->load->model('user');       
        $this->load->model('messageModel');	  
    }

  /**
     * Récuperation des messages par Id
     * @author Bruce
     * @version 1.1.4
     *
     */
    public function getMessageByIdExp(){
      	$json = json_decode(file_get_contents('php://input'), true);
      	$message = $this->messageModel->getMessageByIdExp($json['idExp']);
        $data= array();
	  	if (!is_null($message)){
        if (count($message)!=0) {
          foreach ($message as $key => $value) 
                {
                  if ($value->msgRep!="") {
                    $data1['_id'] = $value->id."_resp";
                    $data1['text'] = $value->msgRep;
                    $data1['idExp'] = $value->idExp;
                    $data1['idDest'] = $value->idDest;
                    $data1['date_exp'] = $value->date_msg;
                    $data1['createdAt'] = Date($value->date_rep);
                   // $data1['createdAt'] = Date(DATE_ATOM,mktime(16, 12, 49, 03, 21, 2023));
                    $data1['lu_rep'] = $value->lu_rep;
                    $data1['lu'] = $value->lu;
                    $users       = $this->messageModel->findUserById($value->idDest);
                    if (!is_null($users)){
                      
                      $userarray=array(
                        '_id'=>$users->id,
                        'name'=>"PARMASPECIFIC",
                        //'avatar'=> "../../assets/ic_launcher"
                      );
                      $data1['user']=$userarray;
                    }
                    $data1['dest'] = "dest";
                    array_push($data, $data1);
                    
                    $this->messageModel->updateRespByidWithLu($value->id);
                  }
                  
                  $data1['_id'] = $value->id;
                  $data1['text'] = $value->msgNouv;
                  $data1['msgRep'] = $value->msgRep;
                  $data1['idExp'] = $value->idExp;
                  $data1['idDest'] = $value->idDest;
                  $data1['createdAt'] = Date($value->date_msg);
                 // $data1['createdAt'] = Date(DATE_ATOM,mktime(14, 19, 25, 03, 21, 2023));
                  $data1['date_rep'] = $value->date_rep;
                  $data1['lu_rep'] = $value->lu_rep;
                  $data1['lu'] = $value->lu;
                  $data1['exp'] = "exp";
                  $data1['sent'] = false;
                  if ($value->lu==1) {
                    $data1['sent'] = true;
                  }
                  $users       = $this->messageModel->findUserById($value->idExp);
                  if (!is_null($users)){
                      
                    $userarray=array(
                      '_id'=>$users->id,
                      'name'=>$users->username,
                      //'avatar'=> "../../assets/ic_launcher"
                    );
                    $data1['user']=$userarray;
                  }
                  array_push($data, $data1);
                }
        }
		  }
     // 
      $response=array(
        'message'=>$data
      );
      echo json_encode($response);
    }
    /**
       * envoie des messages par Id 
       * @author Bruce
       * @version 1.1.4
       *
       */
      public function sendMessageByIdExp(){
          $json = json_decode(file_get_contents('php://input'), true);
          $message = $this->messageModel->sendMessageByIdExp($json['message'],$json['idExp']);
         // $data= array();
        
       // 
        $response=array(
          'message'=>$message
          //'message'=>$json['message']
        );
        echo json_encode($response);
      }
	
}