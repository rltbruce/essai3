<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des message
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Message extends CI_Model{
    /**
     *  Construteur de la classe message
     *  @author Faniry
     *  @version 1.1.3
     */
    function __construct() {
        $this->messageTbl = 'message';
    }
    /**
     *  Get rows from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function getRows($id = 0){
        $this->db->select('message.id AS id');
       
        $this->db->select('message.msgNouv AS msgNouv');
        $this->db->select('message.msgRep AS msgRep');
        $this->db->select('message.idDest AS idDest');
        $this->db->select('DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i")  AS date_msg');
        $this->db->select('DATE_FORMAT(message.date_rep, "%d/%m/%Y %H:%i")  AS date_rep');
        $this->db->select('message.lu AS lu');
        $this->db->select('message.lu_rep AS lu_rep');
        $this->db->select('users.name AS nomAdmin');
        $this->db->select('users.username AS prenomAdmin');
        $this->db->select('message.lu AS lu');
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idDest', 'left');
        $this->db->where('message.idExp',$id);
        $this->db->order_by('id,DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i") asc', "");
        $query = $this->db->get();
        return $query->result();
        
    }
    /**
     *  Get rows from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function getRowsAdmin($id = 0){
        $this->db->select('message.id AS id');
        
        $this->db->select('message.msgNouv AS msgNouv');
        $this->db->select('message.msgRep AS msgRep');
        $this->db->select('message.idDest AS idDest');
        $this->db->select('DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i")  AS date_msg');
        $this->db->select('DATE_FORMAT(message.date_rep, "%d/%m/%Y %H:%i")  AS date_rep');
        $this->db->select('message.lu AS lu');
        $this->db->select('message.lu_rep AS lu_rep');
        $this->db->select('users.name AS nomAdmin');
        $this->db->select('users.username AS prenomAdmin');
        $this->db->select('message.lu AS lu');
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idDest', 'left');
        $this->db->where('message.idExp',$id);
        $this->db->order_by('id,DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i") asc', "");
        $query = $this->db->get();
        return $query->result();
        
    }
    /**
     *  Get rows from table 
     *  @author Bruce
     *  @version 1.1.3
     */
    function getRowsPatientNonLu(){
        $this->db->select('COUNT(message.id) AS nb');
        $this->db->select('message.idExp AS idExp');
       
        $this->db->select('users.name AS nomPatient');
        $this->db->select('users.username AS prenomPatient');
        
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idExp', 'left');
        $this->db->where('message.lu','0');
        $this->db->group_by("message.idExp");
        $this->db->order_by('users.username asc', "");
        
        $query = $this->db->get();
        return $query->result_array();
        
        
    }
    /**
     *  Get rows from table 
     *  @author Bruce
     *  @version 1.1.3
     */
    function getRowsPatient(){
        $this->db->select('0 AS nb');
        $this->db->select('message.idExp AS idExp');
        
        $this->db->select('users.name AS nomPatient');
        $this->db->select('users.username AS prenomPatient');
        
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idExp', 'left');
        
        $this->db->group_by("message.idExp");
        $this->db->order_by('users.username asc', "");
        
        $query = $this->db->get();
        return $query->result_array();
        
        
    }
    
    /**
     *  Get rows from table 
     *  @author Bruce
     *  @version 2.1.0
     */
    function getRowsPatientpseudo(){
        $this->db->select('0 AS nb');
        $this->db->select('message.idExp AS idExp');        
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomPatient");
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomPatient");
        
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idExp', 'left');
        
        $this->db->group_by("message.idExp");
        $this->db->order_by('users.username asc', "");
        
        $query = $this->db->get();
        return $query->result_array();
        
        
    }
    /**
     *  Insert from table 
     *  @author Bruce
     *  @version 1.1.3
     */
    public function insertMessage($data = array()) {
        //insert message data to message table
        $insert = $this->db->insert($this->messageTbl, $data);
        
        //return Id of message  
        if($insert){
            return $this->db->insert_id();;
        }else{
            // error insertion
            return false;
        }
    }
    /**
     *  Get By id from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->messageTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     *  Modification from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function updateLu($id){
        $this->db->set('lu', '1');
        $this->db->where('idExp', $id);
        $this->db->update($this->messageTbl);
    }
    /**
     *  Modification from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function updateAdminLu($id){
        $this->db->set('lu_rep', '1');
        $this->db->where('idExp', $id);
        $this->db->update($this->messageTbl);
    }
    /**
     *  Repondre from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function repondreMessageLu($id,$msgRep,$data ){
        if(empty($msgRep) == true ){
            $this->db->where('id', $id);
            $this->db->update($this->messageTbl,$data);
        }else{
            $insert = $this->db->insert($this->messageTbl, $data);
        }
    }
    
    /**
     *  Get rows from table avec parametre
     *  @author Bruce
     *  @version 1.1.3
     */
    function getRowsPseuso($id = 0){
        $this->db->select('message.id AS id');
       
        $this->db->select('message.msgNouv AS msgNouv');
        $this->db->select('message.msgRep AS msgRep');
        $this->db->select('message.idDest AS idDest');
        $this->db->select('message.idExp AS idExp');
        $this->db->select('DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i")  AS date_msg');
        $this->db->select('DATE_FORMAT(message.date_rep, "%d/%m/%Y %H:%i")  AS date_rep');
        $this->db->select('message.lu AS lu');
        $this->db->select('message.lu_rep AS lu_rep');
        $this->db->select('users.name AS nomAdmin');
        $this->db->select('users.username AS prenomAdmin');
        $this->db->select('message.lu AS lu');
        $this->db->from($this->messageTbl);
        $this->db->join('users', 'users.id = message.idDest', 'left');
        $this->db->where('message.idExp',$id);
        $this->db->order_by('id,DATE_FORMAT(message.date_msg, "%d/%m/%Y %H:%i") asc', "");
        $query = $this->db->get();
        $results=$query->result();
        
        return $results;
        
    }

}