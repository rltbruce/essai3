<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Etude extends CI_Model{
    function __construct() {
        $this->etudeTbl = 'etudes';
    }
    /*
     * get rows from the users table
     */
    function getRows($params = array()){
        $this->db->select('etudes.id AS id ');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.description AS description');
        $this->db->select('etudes.idDevise AS idDevise');
        $this->db->select('devise.monnaie AS monnaie');
        $this->db->join('devise', 'devise.id = etudes.idDevise', 'left');
        
        
        $this->db->from($this->etudeTbl);
        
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
	
    
    function getEtudes()
    {
        
        $this->db->select('code');
        $this->db->select('labo');
        $this->db->from($this->etudeTbl);
        $this->db->order_by("code ASC");
	$query = $this->db->get();
        return $query->result_array();
    }
    
    function getLaboEtudes()
    {
        $this->db->select('labo');
        $this->db->from($this->etudeTbl);
        $this->db->distinct("labo");
        
	$query = $this->db->get();
        return $query->result_array();
    }
    
    function getAllEtudes()
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        //$this->db->distinct("labo");
        $this->db->order_by("code ASC");
	       $query = $this->db->get();
	       
        return $query->result_array();
    }
    
    function getEtudeByMail($email)
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        $this->db->like('laboEmail',$email);
        $query = $this->db->get();
         return $query->row_object();
    }
    
    function getAllEtudeByMail($email)
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        $this->db->like('etudes.laboEmail',$email);
        $query = $this->db->get();
        return $query->result_array();
    
    }
    function getAllEtudeByUser($email)
    {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.labo AS labo');
        
        $this->db->from($this->etudeTbl);
        $this->db->like('etudes.laboEmail',$email);
        $query = $this->db->get();
        return $query->result();
        
    }
    /*
     * Insert user information
     */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->etudeTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    
    public function getById($id = 0) {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.*');
       
        $this->db->from($this->etudeTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    public function insertBatch($data = array()) {
        //insert user data to users table
        
        $insert = $this->db->insert_batch($this->etudeTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /*
     * get rows from the users table
     */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        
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
    

}