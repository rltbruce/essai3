<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement Condition 
 * @author Faniry
 * @version 1.1.4
 *
 */
class Condition extends CI_Model{
    /**
     *  Construteur de la classe Condition
     *  Chargement de tous les models centre
     *  @author Faniry
     *  @version 1.1.4
     */
    function __construct() {
        $this->conditionTbl = 'condition';
    }
    /**
     * get rows from the Condition table avec paramètre
     * @author Faniry
     * @version 1.1.4
     *
     */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->conditionTbl);
        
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
     * Get Conditions from the Condition table 
     * @author Faniry
     * @version 1.1.4
     *
     */
    function getConditions()
    {
        $this->db->select('id');
        $this->db->select('descriptioncon');
        $this->db->select('symbole');
        $this->db->from($this->conditionTbl);

	$query = $this->db->get();
        return $query->result_array();
    }
    /**
     * Get all Conditions from the Condition table 
     * @author Faniry
     * @version 1.1.4
     *
     */
    function getAllConditions()
    { 
        $req="select * from condition";
        $res=$this->db->query($req)->result();
        return $res;
    }

    /**
     * Get all Conditions from the Condition table 
     * @author Faniry
     * @version 1.1.4
     *
     */
    function getAll()
    {
        $this->db->select('id');
        $this->db->select('descriptioncon');
        $this->db->select('symbole');
        
        $this->db->from($this->conditionTbl);
        $this->db->order_by('id ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get all Conditions from the Condition table 
     * @author Faniry
     * @version 1.1.4
     *
     */
    function getAllCondition()
    {
        $req="select * from condition";
        $res=$this->db->query($req)->result();
        return $res;
    }
    
    /**
     * Insert from the Condition table 
     * @author Faniry
     * @version 1.1.4
     *
     */
    public function insert($data = array()) {
        $insert = $this->db->insert($this->conditionTbl, $data);
        
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    
    /**
     * get by id from the Condition table avec paramètre
     * @author Faniry
     * @version 1.1.4
     *
     */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->conditionTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * get by code from the Condition table avec paramètre
     * @author Faniry
     * @version 1.1.4
     *
     */
    public function getByCode($id = 0) {
        $this->db->select('symbole');
        $this->db->from($this->conditionTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    

}