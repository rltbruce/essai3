<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des appareil
 * @author Bruce
 * @version 1.1.4
 *
 */
class AppareilModel extends CI_Model
{
    protected $table = 'appareil';
       
    /**
	 * Modifier l'appareil
	 *  @author Bruce
	 *  @version 1.1.4
	 */    
    public function updateAppareilDate($id,$date) {
        $this->db->set(array('date_authentification' => $date))
                            ->where('id', (int) $id)
                            ->update("appareil");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
  
    /**
	 * set l'appareil
	 *  @author Bruce
	 *  @version 1.1.4
	 */ 
    public function _set($data) {
        return array(
            'id_user' => $data['id_user'],
            'system_name' => $data['system_name'],
            'appareil_name'=> $data['appareil_name'],
            'unique_id'  => $data['unique_id'],
            'user_agent' => $data['user_agent'],
            'ip_adress'  => $data['ip_adress'],
            'etat_connexion' => $data['etat_connexion'],
            'date_authentification' => $data['date_authentification'], 
            
                              
        );
    }
      
    /**
	 * Ajouter l'appareil
	 *  @author Bruce
	 *  @version 1.1.4
	 */ 
    public function add($appareil)
    {
        $this->db->set($this->_set($appareil))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
      
    /**
	 * Vérification de l'appareil
	 *  @author Bruce
	 *  @version 1.1.4
	 */ 
    public function checkAppareilMobile($id_user,$unique_id) {
        $requete= "select * from appareil        
            where appareil.unique_id='".$unique_id."' and appareil.id_user='".$id_user."'";      
            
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
