<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     *  Une classe de traitement des StatP
     *  @author Bruce
     *  @version 1.1.3
     */
class StatP extends CI_Model{
    /**
     *  Construteur de la classe StatP
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->stat_patient = 'stat_patient';
    }
    
    /**
	 *  Insert from  stat_patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function insertStatP($datast){
        $this->db->insert($this->stat_patient, $datast);
        //$this->db->set('correction', '2');
    }
    /**
	 *  Update from  stat_patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateStatP($iD, $nb_demande, $nb_corrige)
    {
        //$datast = $post_array;
        //$this->db->set('id_patient', $id_patient);
        $this->db->set('nb_demande', $nb_demande);
        $this->db->set('nb_corrige', $nb_corrige);
        //$this->db->set('mois', $mois);
        //$this->db->set('annee', $annee);
        $this->db->where('id', $iD);
        $this->db->update($this->stat_patient);
    }
    /**
	 *  Get By Id from  stat_patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getById($id = 0){
        $this->db->select('stat_patient.id_patient AS id_patient');
        $this->db->select('stat_patient.mois AS mois');
        $this->db->select('stat_patient.annee AS annee');
        $this->db->from($this->stat_patient);
        $this->db->where('stat_patient.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get All rows from  stat_patient
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllRows()
    {
        $this->db->select('stat_patient.id_patient AS id_patient');
        $this->db->select('stat_patient.mois AS mois');
        $this->db->select('stat_patient.annee AS annee');
        $this->db->select('stat_patient.nb_demande AS nb_demande');
        $this->db->select('stat_patient.nb_corrige AS nb_corrige');
        $this->db->from($this->stat_patient);
       // $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
    }
    /**
	 *  Get All rows from  stat_patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->stat_patient);
        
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

