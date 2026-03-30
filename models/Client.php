<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement Client 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Client extends CI_Model{
    /**
     *  Construteur de la classe Client
     *  Chargement de tous les models centre
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->client = 'etudes';
    }
    /**
     * get rows from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRow($params = array()){
        $this->db->select('etudes.id AS id ');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.description AS description');
        $this->db->select('etudes.idDevise AS idDevise');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('devise.monnaie AS monnaie');
        $this->db->select('etudes.cout_kmVP AS cout_kmVP');
        $this->db->select('etudes.cout_Kmfixe AS cout_Kmfixe');
        $this->db->select('etudes.pays AS pays');
        $this->db->join('devise', 'devise.id = etudes.idDevise', 'left');
        
        $this->db->from($this->client);
        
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
     * get rows from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRows($query=""){
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.description AS description');
        $this->db->select('etudes.idDevise AS idDevise');
        $this->db->select('devise.monnaie AS monnaie');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('etudes.cout_kmVP AS cout_kmVP');
        $this->db->select('etudes.cout_Kmfixe AS cout_Kmfixe');
        $this->db->select('etudes.taskOrder AS taskOrder');
        $this->db->select('etudes.changeOrder AS changeOrder');
        $this->db->select('etudes.purchaseOrder AS purchaseOrder');
        $this->db->select('etudes.billCode AS billCode');
        $this->db->select('etudes.dateTaskOrder AS dateTaskOrder');
        $this->db->select('etudes.dateChangeOrder AS dateChangeOrder');
        $this->db->select('etudes.datePurchaseOrder AS datePurchaseOrder');
        $this->db->select('etudes.dateBillCode AS dateBillCode');
        $this->db->select('etudes.justificatifTaskOrder AS justificatifTaskOrder');
        $this->db->select('etudes.justificatifChangeOrder AS justificatifChangeOrder');
        $this->db->select('etudes.justificatifPurchaseOrder AS justificatifPurchaseOrder');
        $this->db->select('etudes.justificatifBillCode AS justificatifBillCode');
        //$this->db->select('etudes.title_matpe AS title_matpe');
        //$this->db->select('etudes.title_matpe_prestation AS title_matpe_prestation');
        
        $this->db->select('etudes.pays AS pays');
        $this->db->join('devise', 'devise.id = etudes.idDevise', 'left');
        $this->db->like('etudes.code', $query);
        $this->db->or_like('etudes.labo', $query);
        $this->db->or_like('etudes.laboEmail', $query);
        $this->db->or_like('etudes.description', $query);
        
        $this->db->order_by('etudes.id DESC');
        $this->db->from($this->client);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
     * get les datas from the etudes table 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRowse(){
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.labo AS labo');
        $this->db->from($this->client);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /*ajout fonction bilan étude 17/08/2021*/
    /**
     * Get Bilan Etude from the etudes table 
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getBilanEtude(){
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->select('0 AS nbDemande');
        $this->db->from($this->client);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
     * Insert from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function insertData($data){
        $insert= $this->db->insert($this->client, $data);
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;
        }
    }
    
    /**
     * get by id from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getById($id){
        
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.nomEtude AS nomEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.description AS description');
        $this->db->select('etudes.idDevise AS idDevise');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('etudes.cout_kmVP AS cout_kmVP');
        $this->db->select('etudes.cout_Kmfixe AS cout_Kmfixe');
        $this->db->select('etudes.pays AS pays');
        //$this->db->select('etudes.title_matpe AS title_matpe');
        //$this->db->select('etudes.title_matpe_prestation AS title_matpe_prestation');
        $this->db->select('etudes.taskOrder AS taskOrder');
        $this->db->select('etudes.changeOrder AS changeOrder');
        $this->db->select('etudes.purchaseOrder AS purchaseOrder');
        $this->db->select('etudes.billCode AS billCode');
        $this->db->select('DATE_FORMAT(etudes.dateTaskOrder, "%d/%m/%Y") AS dateTaskOrder');
        $this->db->select('DATE_FORMAT(etudes.dateChangeOrder, "%d/%m/%Y") AS dateChangeOrder');
        $this->db->select('DATE_FORMAT(etudes.datePurchaseOrder, "%d/%m/%Y") AS datePurchaseOrder');
        $this->db->select('DATE_FORMAT(etudes.dateBillCode, "%d/%m/%Y") AS dateBillCode');
        $this->db->select('etudes.justificatifTaskOrder AS justificatifTaskOrder');
        $this->db->select('etudes.justificatifChangeOrder AS justificatifChangeOrder');
        $this->db->select('etudes.justificatifPurchaseOrder AS justificatifPurchaseOrder');
        $this->db->select('etudes.justificatifBillCode AS justificatifBillCode');
        /* fiche 145 */
        /* $this->db->select('etudes.nombreRib AS nombreRib');
        $this->db->select('etudes.nombreBic AS nombreBic');
        $this->db->select('etudes.nombrePhone AS nombrePhone');
<<<<<<< HEAD
        $this->db->select('etudes.symboleRib AS symboleRib'); */
        $this->db->select('etudes.id_code_pays AS id_code_pays');
=======
        $this->db->select('etudes.symboleRib AS symboleRib');
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
>>>>>>> 1615ba826ec2676609901e0f54637ab839dfd15b
        $this->db->from($this->client);
        $this->db->where('etudes.id',$id);
        
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * update from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function editData($id,$data){
       $this->db->where('id', $id);
	   $this->db->update($this->client, $data);
    }
    /**
     * get maxid from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getMaxid() {         
        $sql=" select max(id) as id_max from etudes";
            return $this->db->query($sql)->result();                  
    }
    //ajout By Bruce 17012022
    
    /**
     * Find by from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function findByNom($nomEtude)
    {
        $this->db->like("nomEtude", $nomEtude);
        $q = $this->db->get($this->client);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
    /**
     * Find by from the cinvestigation table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function findById($idEtude)
    {
        $this->db->where("id", $idEtude);
        $q = $this->db->get($this->client);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
}

