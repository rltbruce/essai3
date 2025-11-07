<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Nature
 * @author Bruce
 * @version 1.1.3
 *
 */
class Nature extends CI_Model{
    /**
     *  Construteur de la classe Nature
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->natureTbl = 'nature';
    }
    /**
	 *  Get Rows  avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->natureTbl);
        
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
	 *  Get Natures
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getNatures()
    {
        $this->db->select('id');
        $this->db->select('code');
        $this->db->select('description');
        $this->db->from($this->natureTbl);

	$query = $this->db->get();
        return $query->result_array();
    }
    
    /**
	 *  Get all Natures
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllNatures()
    {
        $this->db->select('*');
        $this->db->from($this->natureTbl);
        //
	       $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get Natures  avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllNaturesidIn($idIn)
    {
        $this->db->select('*');
        $this->db->from($this->natureTbl);
        $this->db->where_in("id",$idIn);
        //
	       $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get Natures
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllNature()
    {
        $this->db->select('id');
        $this->db->select('code');
        $this->db->select('description');
        
        $this->db->from($this->natureTbl);
        $this->db->order_by('description DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
	 *  Get All Natures
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllNaturee()
    {
        $this->db->select('id,code,description');
        
        $this->db->from($this->natureTbl);
        $this->db->order_by('description DESC');
        $query = $this->db->get();
        return $query->result();
    }
    /**
	 *  Insert nature information
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->natureTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /**
	 *  Get by id Natures avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->natureTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get by code Natures avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getByCode($id = 0) {
        $this->db->select('code');
        $this->db->from($this->natureTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
	 *  Get by code Natures avec parametre
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function getNatureByEtude($idEtude) {
        $this->db->select('nature.id as id, nature.code as code, nature.description as description, nature.texte as texte, parametrageetude.cout as coute, condition.symbole as symboles');
        $this->db->from('nature');
        $this->db->join('parametrageetude', 'parametrageetude.idNature = nature.id');
        $this->db->join('condition', 'parametrageetude.idCondition = condition.id');
        $this->db->where('parametrageetude.idEtudes', $idEtude);
        $this->db->order_by("nature.id", "asc");
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
	 *  Récuperation des natures de depense
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function findnatureByIdandEtude($id,$idEtude)  {
        $this->db->select('nature.id as id, nature.code as code, nature.description as description, nature.texte as texte, parametrageetude.cout as coute, condition.symbole as symboles');
        $this->db->join('parametrageetude', 'parametrageetude.idNature = nature.id');
        $this->db->join('condition', 'parametrageetude.idCondition = condition.id');
        $this->db->where("nature.id", $id);
        $this->db->where('parametrageetude.idEtudes', $idEtude);
        $q = $this->db->get("nature");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }


     /**
	 *  Récuperation des natures de depense
	 *  @author Faniry
	 *  @version 12.0.1
	 */
     public function getAllNaturek() {
        // Ajouter un tri par id croissant
        $this->db->order_by('id', 'ASC');  // ASC = ordre croissant
        $query = $this->db->get($this->natureTbl);
        return $query->result(); // Renvoie toutes les lignes triées par id
    }
    /**
	 *  Modification des natures de depense
	 *  @author Faniry
	 *  @version 12.0.1
	 */
    function editDatas($id,$data){
        $this->db->where('id', $id);
        $this->db->update($this->natureTbl, $data);
    }

    /**
	 *  Vérification doublon des natures de depense
	 *  @author Faniry
	 *  @version 12.0.1
	 */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->natureTbl);
        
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
	 *  Ajout des natures de depense
	 *  @author Faniry
	 *  @version 12.0.1
	 */
    function insertDatas($datas){
        $this->db->insert($this->natureTbl, $datas);
    }

}