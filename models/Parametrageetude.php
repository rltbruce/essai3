<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Parametrageetude
 * @author Faniry
 * @version 1.1.4
 *
 */
class Parametrageetude extends CI_Model{
    /**
     *  Construteur de la classe Parametrageetude
     *  @author Faniry
     *  @version 1.1.4
     */
    function __construct() {
        $this->parametrageetudeTbl = 'parametrageetude';

    }
    /**
	 *  Get Rows  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function getRows($params = array()){
        
        $this->db->select('parametrageetude.id AS id ');
        $this->db->select('parametrageetude.cout AS cout');
        $this->db->select('parametrageetude.idEtudes AS idEtudes');
        $this->db->select('parametrageetude.idNature AS idNature');
        $this->db->select('parametrageetude.idCondition AS idCondition');
        $this->db->select('etudes.code AS code');
        $this->db->join('etudes', 'etudes.id = etudes.idEtudes', 'left');
        $this->db->select('nature.code AS code');
        $this->db->join('nature', 'nature.id = nature.idNature', 'left');
        $this->db->select('condition.symbole AS symbole');
        $this->db->join('condition', 'condition.id = condition.idCondition', 'left');
        
        $this->db->from($this->parametrageetudeTbl);
        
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
	 *  Get Rows  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function getParametrageetude($id)
    {
        /*  fiche 170 */ 
        $req = "SELECT detail.idNature AS idNature, 
                                detail.id_param AS id_param,
                                detail.cout AS cout,
                                detail.description AS description,
                                detail.code AS code,
                                detail.idCondition AS idCondition,
                                detail.idEtudes AS idEtudes,
                                detail.useTypeVisite AS useTypeVisite,
                                detail.ribObligatoire AS ribObligatoire
                        FROM (
                            SELECT natur.id AS idNature,
                                    natur.description AS description,
                                    natur.code AS code,
                                    param.id AS id_param,
                                    param.cout AS cout,
                                    param.idCondition AS idCondition,
                                    param.idEtudes AS idEtudes,
                                    param.useTypeVisite AS useTypeVisite,
                                    param.ribObligatoire AS ribObligatoire
                            FROM parametrageetude AS param
                            RIGHT JOIN nature AS natur ON param.idNature = natur.id 
                            WHERE idEtudes = '" . $id . "' 
                            GROUP BY natur.id

                            UNION

                            SELECT nat.id AS idNature,
                                    nat.description AS description,
                                    nat.code AS code,
                                    NULL AS id_param,
                                    NULL AS cout,
                                    NULL AS idCondition,
                                    NULL AS idEtudes,
                                    NULL AS useTypeVisite,
                                    0 AS ribObligatoire
                            FROM nature AS nat 
                            GROUP BY nat.id
                        ) AS detail 
                        GROUP BY detail.idNature 
                        ORDER BY detail.idNature ASC";
                        /*  fiche 104 */
               $res=$this->db->query($req)->result();


        return $res;
    }
    /**
	 *  Get All parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function getAllParametrageEtudes($idEtudes)
    {
        $requete= "select param.id as id,
                    param.cout as cout,
                    param.symbole as symbole
                    FROM parametrageetude
                    INNER JOIN nature
                    ON param.idNature= matchnaturees.param.idNature
                    INNER JOIN etudes
                    ON etudes.idEtudes = etudes.idEtudes
                    ORDER BY etudes.id;

            
        ";
        
        $query= $this->db->query($requete);
        return $query->result();
    }
    /**
	 *  Get All parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function getAllParametrage($id)
    {
        $this->db->select('id');
        $this->db->select('cout');
        $this->db->select('idEtudes');
        $this->db->select('idNature');
        $this->db->select('idCondition');
        
        $this->db->from($this->parametrageetudeTbl);
        $this->db->order_by('id DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    function getParametrageByIdetude($id)
    {
        $this->db->select('id');
        $this->db->select('cout');
        $this->db->select('idEtudes');
        $this->db->select('idNature');
        $this->db->select('idCondition');
        
        $this->db->from($this->parametrageetudeTbl);
        $this->db->where('idEtudes',$id);
        $this->db->order_by('id DESC');
        $query = $this->db->get();
        return $query->result();
    }
    /**
	 *  Insert from parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function insertParametrage($data){
        $insert=$this->db->insert($this->parametrageetudeTbl, $data);
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;
        }
    }
    /**
	 *  Update from parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    public function updateParametrage($data = array(),$id)
    {
        $this->db->where("id",$id);
        $this->db->update($this->parametrageetudeTbl, $data);
        return $id;
    }
    /**
	 *  Delete from parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    function deleteParametrage($id){
        $this->db->where('id', $id);
        $this->db->delete($this->parametrageetudeTbl);
    }
    /**
	 *  Get by id from parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->parametrageetudeTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get by idEtude from parametrage  avec parametre
     *  @author Faniry
     *  @version 1.1.4
	 */
        function getParametrageData($idEtude) {
            $this->db->select('parametrageetude.id AS id ');
            $this->db->select('parametrageetude.cout AS cout');
            $this->db->select('parametrageetude.idEtudes AS idEtudes');
            $this->db->select('parametrageetude.idNature AS idNature');
            $this->db->select('parametrageetude.idCondition AS idCondition');
            $this->db->select('condition.symbole AS symbole');
            $this->db->select('nature.code AS code');
            //$this->db->select('nature.test AS test');
            $this->db->from('parametrageetude');
            $this->db->join('nature', 'parametrageetude.idNature = nature.id');
            $this->db->join('condition', 'parametrageetude.idCondition = condition.id');
            $this->db->where('parametrageetude.idEtudes', $idEtude);
        
            $query = $this->db->get();
            return $query->result();
        }   
        /**
         *  Get by nature from parametrage  avec parametre
         *  @author Faniry
         *  @version 1.1.4
         */
        /* fiche 170 */ 
        public function getByNature($nature,$etude) {
            $this->db->select('parametrageetude.id, parametrageetude.cout, parametrageetude.idEtudes, parametrageetude.idNature, parametrageetude.idCondition, parametrageetude.ribObligatoire, condition.symbole');
            $this->db->from('parametrageetude');
            $this->db->where('idNature',$nature);
            $this->db->where('idEtudes',$etude);
            $this->db->join('condition', 'parametrageetude.idCondition = condition.id', 'left');
            $query = $this->db->get();
            return $query->result();
        }
        /**
         *  Get by type de visite from parametrage  avec parametre
         *  @author Faniry
         *  @version 2.0.1
         */
        public function getByNatureAndEtude($idNature, $idEtudes) 
        {
            $this->db->select('typedevisite.id, typedevisite.nomVisite, typedevisite.cout, typedevisite.idCondition AS condition, condition.symbole');
            $this->db->from('typedevisite');
            $this->db->where('typedevisite.idNature', $idNature);
            $this->db->where('typedevisite.idEtudes', $idEtudes);
            $this->db->join('condition', 'typedevisite.idCondition = condition.id', 'left');
            $query = $this->db->get();
            return $query->result();
        }
        
}