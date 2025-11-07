<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement Visite
 * @author Bruce
 * @version 1.1.3
 *
 */
class Visite extends CI_Model{
    /**
     * Recuperation de donnee de la table Visite
     * @author Bruce
     * @version 1.1.3
     */
    function __construct() {
        $this->visiteTbl = 'visite';
    }
    /**
	 *  get rows from visite table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->visiteTbl);
        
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
	 *  Get visite table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getVisites()
    {
        $this->db->select('code');
        $this->db->select('description');
        $this->db->from($this->visiteTbl);

	$query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get all visite table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllVisites()
    {
        $this->db->select('*');
        $this->db->from($this->visiteTbl);
        //$this->db->distinct("labo");
	       $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Insert from visite table avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->visiteTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /**
	 *  Get by id avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->visiteTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }

}