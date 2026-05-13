<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement Cinvestigation 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Cinvestigation extends CI_Model{
    /**
     *  Construteur de la classe Cinvestigation
     *  Chargement de tous les models centre
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->cinvestigationTbl = 'cinvestigation';
    }
    /**
     * get rows from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRows($params = array()){
        //$this->db->select('cinvestigationTbl.idCentreInvest AS idCentreInvest ');
        $this->db->select('cinvestigation.noCentre AS noCentre');
        //$this->db->select('cinvestigationTbl.idEtude AS idEtude');
        
        
        
        $this->db->from($this->cinvestigation);
        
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
     * get les datas from the cinvestigation table 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getCinvestigation()
    {
        
        //$this->db->select('idCentreInvest');
        $this->db->select('noCentre');
        //$this->db->select('idEtude');
        $this->db->from($this->cinvestigationTbl);
        
	$query = $this->db->get();
        return $query->result_array();
    }
    /**
     * get rows from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getCentreinvestBynoCentre($noCentre)
    {
        $this->db->select('noCentre');
        $this->db->from($this->cinvestigationTbl);
        $this->db->where('idCentreInvest',$this->session->userdata('userId'));
        $query = $this->db->get();
        return $query->result_array();
    }
    
    function getCentreinvestByEtude($idEtude)
    {
        $this->db->select('*');
        $this->db->from($this->cinvestigationTbl);
        $this->db->like('idEtude',$idEtude);
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * Insert from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->cinvestigationTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    
    /**
     * get id from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getById($id = 0) {
        
        $this->db->select('idCentreInvest');
        $this->db->select('noCentre');
        $this->db->select('idEtude');
        $this->db->from($this->cinvestigationTbl);
        $this->db->where('idCentreInvest',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * Insert from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function insertBatch($data = array()) {
        //insert user data to users table
        
        $insert = $this->db->insert_batch($this->cinvestigationTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    
    /**
     * get doublon from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->cinvestigationTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("idCentreInvest",$params)){
            $this->db->where('idCentreInvest',$params['idCentreInvest']);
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