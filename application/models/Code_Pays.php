<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Nature
 * @author Faniry
 * @version 2.2.1
 *
 */
class Code_Pays extends CI_Model{
    /**
     *  Construteur de la classe Nature
     *  @author Faniry
     *  @version 2.2.1
     */
    function __construct() {
        $this->codePaysTbl = 'code_pays';
    }
    /**
	 *  Get by id Natures avec parametre
	 *  @author Faniry
	 *  @version 2.2.1
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->codePaysTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
     /**
	 *  R�cuperation des natures de depense
	 *  @author Faniry
	 *  @version 2.0.1
	 */
     public function getAllCodePays() {
        $this->db->order_by('id', 'ASC'); 
        $query = $this->db->get($this->codePaysTbl);
        return $query->result(); 
    }
    /**
	 *  Modification des natures de depense
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    function editDatas($id,$data){
        $this->db->where('id', $id);
        $this->db->update($this->codePaysTbl, $data);
    }
    /**
	 *  Ajout des natures de depense
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    function insertDatas($datas){
        $this->db->insert($this->codePaysTbl, $datas);
    }


    /**
	 *  V�rification doublon des natures de depense
	 *  @author Faniry
	 *  @version 2.2.1
	 */
    function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->codePaysTbl);
        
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

    public function checkDoubloncodepaysById($symbole_RIB,$id_codepays)
    {
        $result =  $this->db->select('*')
                        ->from('code_pays')
                        ->where("LOWER(symbole_RIB)",$symbole_RIB)
                        ->where("id!=",$id_codepays)
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }
    
    /**
	 *  get All codepays from the users codepays
	 *  @author Faniry
	 *  @version 2.2.1
	 */
    function getAllCode()
    {
        $this->db->select('*');
        $this->db->from($this->codePaysTbl);
        
        $this->db->order_by("symbole_RIB ASC");
	       $query = $this->db->get();
	       
        return $query->result_array();
    }
    /**
	 *  get All codepays from the users codepays
	 *  @author Faniry
	 *  @version 2.2.1
	 */
    function getsymboleCode()
    {
        $this->db->select('code_pays.symbole_RIB AS symbole_RIB');

        $this->db->from($this->codePaysTbl);

        $query = $this->db->get();
        return $query->result();
    }


}