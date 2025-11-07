<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Devise
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Devise extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande- statut du RIB,
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct() {
        $this->deviseTbl = 'devise';
    }
    /**
	 *  get rows from the users table
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->deviseTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }

		$query = $this->db->get();
        $result = $query->row_array();
			
        //return fetched data
        return $result;
    }
    /**
	 *  get Devise from the users table
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getDevises()
    {
        $this->db->select('id');
        $this->db->select('monnaie');
        $this->db->select('symbole');
        $this->db->from($this->deviseTbl);
        $this->db->order_by("monnaie ASC");
	$query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  get All Devise from the users table
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllDevise()
    {
        $this->db->select('*');
        $this->db->from($this->deviseTbl);
        
        $this->db->order_by("monnaie ASC");
	       $query = $this->db->get();
	       
        return $query->result_array();
    }
    /**
	 *  get Devise By Monnaie from the users table
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getDeviseByMonnaie($monnaie)
    {
        $this->db->select('*');
        $this->db->from($this->deviseTbl);
        $this->db->like('monnaie',$monnaie);
        $query = $this->db->get();
         return $query->row_object();
    }
    /**
	 *  Insert information from the users table
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->deviseTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /**
	 *  get By id from the users table
     *  @param number $id
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('devise.id AS id');
        $this->db->select('devise.symbole AS symbole');
        $this->db->select('devise.symbole_rib AS symbole_rib');
        $this->db->select('devise.monnaie AS monnaie');
        $this->db->select('devise.cours AS cours');
        $this->db->select('devise.description AS description');
        
        $this->db->from($this->deviseTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  get rows from the users table
     *  @param string $params
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->deviseTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
    }
    
	/**
	 *  Get devise by id
	 *  @author Bruce
	 *  @author Bruce
	 *  @version 2.1
	 */
    public function getDeviseByIdobjet($id)  {
        $this->db->where("id", $id);
        $q = $this->db->get('devise');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    

}