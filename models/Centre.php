<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement Centre 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Centre extends CI_Model{
    /**
     *  Construteur de la classe centre
     *  Chargement de tous les models centre
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->centreTbl = 'numcentre';
    }
    
    /**
     * insert in  the centre table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function insertDatas($datas){
        $this->db->insert($this->centreTbl, $datas);
    }
    /**
     * get row from the centre table avec query 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRow($query=""){
        $this->db->select('numcentre.id AS id');
        $this->db->select('numcentre.noCentre AS noCentre');
        $this->db->select('numcentre.id_etudes AS id_etudes');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->join('etudes', 'etudes.id = numcentre.id_etudes', 'left');
        $this->db->like('numcentre.noCentre', $query);
      
        
        $this->db->order_by('numcentre.id DESC');
        $this->db->from($this->centreTbl);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
     * get rows from the centre table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRows($params = array()){
        $this->db->select('numcentre.id AS id ');
        $this->db->select('numcentre.noCentre AS noCentre ');
        $this->db->join('etudes', 'numcentre.id_etudes = etudes.id', 'left');
        
        
        $this->db->from($this->centreTbl);
        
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
     * get par ID from the centre table
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getById($id){
        
        $this->db->select('numcentre.id AS id');
        $this->db->select('numcentre.id_etudes AS id_etudes');
        $this->db->select('numcentre.noCentre AS noCentre');
        $this->db->from($this->centreTbl);
        $this->db->where('numcentre.id',$id);
        
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     * Modifier N°centre from the centre table 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function editDatas($id,$data){
        $this->db->where('id', $id);
        $this->db->update($this->centreTbl, $data);
    }
    
    /**
     * get les datas from the centre table 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getCentres()
    {
        $this->db->select('noCentre');
        $this->db->from($this->centreTbl);
        $this->db->order_by("noCentre ASC");
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
     * get rows from the users table et tester si doublon N°centre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->centreTbl);
        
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

