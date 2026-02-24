<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Etude extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct() {
        $this->etudeTbl = 'etudes';
    }
    /**
     * get rows from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getRows($params = array()){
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
	
    /**
     * get étude from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getEtudes()
    {
        
        $this->db->select('code');
        $this->db->select('labo');
        $this->db->select('pays');
        $this->db->from($this->etudeTbl);
        $this->db->order_by("code ASC");
	$query = $this->db->get();
        return $query->result_array();
    }
    /**
     * get Labo étude from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getLaboEtudes()
    {
        $this->db->select('labo');
        $this->db->from($this->etudeTbl);
        $this->db->distinct("labo");
        
	$query = $this->db->get();
        return $query->result_array();
    }
    /**
     * get all étude from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getAllEtudes()
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        //$this->db->distinct("labo");
        $this->db->order_by("code ASC");
	       $query = $this->db->get();
	       
        return $query->result_array();
    }
    /**
     * get all étude from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getAllEtude()
    {
        $sql = "select * FROM etudes ORDER BY code ASC" ;
        $result = $this->db->query($sql)->result();
             
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }

    /**
     * get all étude from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getAllEtudeByDateContrat($dateBudget)
    {
        $sql = "select * FROM etudes
                where dateTaskOrder <= ?
                ORDER BY code ASC" ;
        $result=$this->db->query($sql,array($dateBudget))->result();
                        
        if($result){
            return $result;
        }else{
            return array();
        }
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getEtudeByMail($email)
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        $this->db->like('laboEmail',$email);
        $query = $this->db->get();
         return $query->row_object();
    }
    /**
     * get all étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getAllEtudeByMail($email)
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        $this->db->like('etudes.laboEmail',$email);
        $query = $this->db->get();
        return $query->result_array();
    
    }
    
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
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
    /**
     * Insert from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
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
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getById($id = 0) {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.*');
       
        $this->db->from($this->etudeTbl);
        $this->db->where('id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getEtudeDeviseById($id = 0) {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.*');
        $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from($this->etudeTbl);
        $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('etudes.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    //GET etude Ajouter by Bruce 25022022 
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getEtudeByCode($code) {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.*');
        $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from($this->etudeTbl);
        $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('etudes.code',$code);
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
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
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
    
    //GET etude Ajouter by Bruce 25022022
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */ 
    public function getEtudeByuser($id) {
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.*');
        $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from('users');
        $this->db->join('etudes','etudes.id=users.idEtude');
        $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('users.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     * get symbole from the Etude table
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getListeSymbole()
    {
        $sql = "select DISTINCT(UPPER(symboleRib)) as symboleRib FROM etudes WHERE symboleRib IS NOT NULL AND symboleRib!=''"
        ." UNION " 
        ."select DISTINCT(UPPER(symbole_rib)) as symboleRib FROM devise WHERE symbole_rib IS NOT NULL AND symbole_rib!=''" ;
        $result = $this->db->query($sql)->result();
             
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function checkEtudeByMailEtude($email,$idEtude)
    {
        $sql = "select * FROM etudes WHERE laboEmail like '%".$email."%' AND id = '".$idEtude."'";
        $result= $this->db->query($sql)->result();
             
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    function getAllEtudeByMailEtude($email,$idEtude)
    {
        $this->db->select('*');
        $this->db->from($this->etudeTbl);
        $this->db->like('etudes.laboEmail',$email);
        $this->db->where('etudes.id',$idEtude);
        $query = $this->db->get();
        return $query->result_array();
    
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function getEtudeByCodeobjet($code)  {
        $this->db->select("etudes.id as id,etudes.code as code,etudes.symboleRib as symboleRib,etudes.nomEtude as nomEtude,etudes.idDevise as idDevise,devise.symbole as symbole,etudes.nombreRib as nombreRib");
        $this->db->join("devise","devise.id=etudes.idDevise");
        $this->db->where("code", $code);
        $q = $this->db->get('etudes');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Faniry
     * @version 1.1.4
     *
     */
    public function getEtudeDetails($idEtude) {
        $this->db->select('etudes.*, parametrageetude.idNature, parametrageetude.idCondition, parametrageetude.cout, nature.code, nature.description, condition.descriptioncon');
        $this->db->from('etudes');
        $this->db->join('parametrageetude', 'etudes.id = parametrageetude.idEtudes', 'left');
        $this->db->join('nature', 'nature.id = parametrageetude.idNature', 'left');
        $this->db->join('condition', 'condition.id = parametrageetude.idCondition', 'left');
        $this->db->where('parametrageetude.idEtudes', $idEtude);
        $query = $this->db->get();
        return $query->row();
    }
    /**
     * get nature from the Etude table avec paramètre
     * @author Faniry
     * @version 1.1.4
     *
     */
    public function getNaturesForEtude($idEtude) {
        /* fiche 104 */
        //$this->db->select('nature.id, nature.code, nature.description, nature.texte, parametrageetude.cout, condition.symbole');
        $this->db->select('nature.id, nature.code, nature.description, nature.texte, parametrageetude.cout, parametrageetude.useTypeVisite, condition.symbole');
        /* fiche 104 */
        $this->db->from('nature');
        $this->db->join('parametrageetude', 'parametrageetude.idNature = nature.id');
        $this->db->join('condition', 'parametrageetude.idCondition = condition.id');
        $this->db->where('parametrageetude.idEtudes', $idEtude);
        $this->db->order_by("nature.id", "asc");
        $query = $this->db->get();
        return $query->result();
    }
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function checkDoublonEtude($code)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where("LOWER(code)", $code)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }                 
    } 
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    /*public function checkDoublonEtudeappel($title)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where(" LOWER(title_matpe)",$title)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }                 
    } */
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
   /* public function checkDoublonEtudeprestation($title)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where(" LOWER(title_matpe_prestation)",$title)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }                 
    } */
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function checkDoublonEtudeModifier($code,$id)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where("LOWER(code)", $code)
                        ->where("id!=", $id)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }                 
    }
    /*public function checkDoublonEtudeModifierappel($titre,$id)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where("LOWER(title_matpe)", $titre)
                        ->where("id!=", $id)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }                 
    }*/
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    /*public function checkDoublonEtudeModifierprestation($titre,$id)
    {   $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where("LOWER(title_matpe_prestation)", $titre)
                        ->where("id!=", $id)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }*/
    
    /**
     * get étude from the Etude table avec paramètre
     * @author Bruce
     * @version 1.1.4 B
     *
     */
    public function etudesByDemandeforEnAttente()
    {
        $sql = "select DISTINCT etudes.* FROM etudes inner join demandes on demandes.idEtude=etudes.id WHERE demandes.statut='PENDING_LABO' and etudes.idDevise='".$this->session->userdata('iddevise')."' order by etudes.code";
        $result= $this->db->query($sql)->result_array();
        if($result)
        {
            return $result;
        }else{
            return array();
        }
    }
    /**
     * get all étude from the Etude table
     * @author Bruce
     * @version 1.1.4B
     *
     */
    public function getAllEtudesRembourseByDevise()
    {
        $this->db->select('etudes.*');
        $this->db->from($this->etudeTbl);
        $this->db->join("demandes","demandes.idEtude=etudes.id");
        $this->db->where("etudes.idDevise",$this->session->userdata('iddevise'));
        $this->db->where("demandes.statut","VALIDATED_LABO");
        $this->db->order_by("code ASC");
        $this->db->distinct();
	       $query = $this->db->get();
	       
        return $query->result_array();
    }

    /**
     * get all Type de visite from the parametrageetude table 
     * @author Faniry
     * @version 2.0.1
     *
     */
    public function getTypeVisitesForNature($idNature, $idEtude)
    {
        $this->db->select('id, nomVisite');
        $this->db->from('typedevisite');
        $this->db->where('idNature', $idNature);
        $this->db->where('idEtudes', $idEtude);
        $query = $this->db->get();
        return $query->result();
    }
    /* fiche 104 */

    public function findById_groupe_etude($id_groupe_etude)
    {
        $this->db->select('etudes.code,etudes.nomEtude,etudes.id');
        $this->db->from($this->etudeTbl);
        $this->db->where("etudes.id_groupe_etude",$id_groupe_etude);
        $this->db->order_by("code ASC");
        //$this->db->distinct();
	    $query = $this->db->get();
	       
        return $query->result_array();
    }

    
    public function findAllEtude()
    {
        $this->db->select('etudes.code,etudes.nomEtude,etudes.id');
        $this->db->from($this->etudeTbl);
        $this->db->order_by("code ASC");
	    $query = $this->db->get();
	       
        return $query->result_array();
    }
}