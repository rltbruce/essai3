<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des messages
 * @author Bruce
 * @version 1.1.3
 *
 */
class MessageModel extends CI_Model
{
    /**
     *  Construteur de la classe Demande
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->Table = 'message';
        
    }
    
    /**
	 *  Get Message By IdExp avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getMessageByIdExp($idExp) {
        $requete= "select 
        
        message.* from message        
        
         where message.idExp='".$idExp."' order by id DESC";
        
            
        $result =$this->db->query($requete)->result();
        if($result)
        {   
            return $result;
        }
        else
        {
            return array();
        }
               
                    
    }
    /**
	 *  Find UserById avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */ 
    public function findUserById($id)  {
        $this->db->where("id", $id);
        $q = $this->db->get("users");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
	 *  Update RespByidWithLu avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */ 
    public function updateRespByidWithLu($id) {
        $this->db->set(array('lu_rep'=> 1 ))
                            ->where('id', (int) $id)
                            ->update("message");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }

    /**
	 *  Set Message By IdExp avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function _set($message,$idexp) {
        return array(
            'msgNouv' => $message,
            'idExp' => $idexp,
            'lu_rep' => 0,
            'lu' => 0
            
        );
    }
    /**
	 *  Send Message By IdExp avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function sendMessageByIdExp($message,$idexp) {
        $this->db->set($this->_set($message,$idexp))
                        ->set('date_msg', 'NOW()', false)                
                            ->insert("message");
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
	 *  Get Rows Patient Non Lu avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getRowsPatientNonLu($idExp) {
        $requete= "select 
        
        count(id) as nb from message        
        
         where message.idExp='".$idExp."' and lu_rep=0 and idDest!=0";
        
            
        $result =$this->db->query($requete)->result();
        if($result)
        {   
            return $result;
        }
        else
        {
            return array();
        }
               
                    
    }
}
