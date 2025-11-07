<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     * Une classe du tableau de bord Audittrail
     * @author PharmaSpecific
     * @version 1.1.4
     *
     */  
    class Audittrail extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord Audittrail
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        $this->audit_trail = 'audit_trail';
    }
    
    /**
    * Get rows par groupe
    * @author Bruce
    * @version 1.1.4
    */
    function getRowsGroup($query=""){
        $this->db->select('*');
      
        $this->db->from($this->audit_trail);
        $this->db->where('id_demande >',0);
        $this->db->where('id_demande in (select distinct demandes.id from demandes)');
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
    * Get rows par ordre
    * @author Bruce
    * @version 1.1.4
    */
    function getRowsOrd($query=""){
        $this->db->select('*');
        $this->db->order_by('id_demande DESC');
        $this->db->from($this->audit_trail);
        
        $queryres = $this->db->get();
        return $queryres->result();
    }
    
    /**
    * Get rows
    * @author Bruce
    * @version 1.1.4
    */
    function getRows($query=""){
        $this->db->select('*');
        $this->db->order_by('date_modif DESC');
        $this->db->from($this->audit_trail);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
    * Get rows par Count
    * @author Bruce
    * @version 1.1.4
    */
    function getRowsCount(){
        $this->db->select('*');
        $this->db->from($this->audit_trail);
        $queryres = $this->db->get();
        return $queryres->num_rows();
    }
    
    /**
    * Insertion de données audittrail
    * @param string $data : donnée enregistrer
    * @author Bruce
    * @version 1.1.4
    */
    function insertData($data){
        $this->db->insert($this->audit_trail, $data);
    }
    
    /**
    * Insertion de données audittrail
    * @param string $id : identification de demande
    * @author Bruce
    * @version 1.1.4
    */
    function detailAuditTrail($id=0){
        $this->db->select('*');
        $this->db->from($this->audit_trail);
        $this->db->where('id_demande',$id);
        $this->db->order_by('date_modif DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
    * Suppresion de données audittrail
    * @param string $id : identification de demande
    * @author Bruce
    * @version 1.1.4
    */
    function deleteAuditTrail($id=0){
        $this->db->where('id', $id);
        $this->db->delete($this->audit_trail);
    }
    
    /**
    * Affichage de données audittrail
    * @param string $id : identification de demande
    * @author Bruce
    * @version 1.1.4
    */
    function getByDemande($id=0){
        
        $this->db->select('audit_trail.id_demande AS id_demande');
        $this->db->select('audit_trail.pseudo AS nom');
        $this->db->select('audit_trail.prenom AS prenom');
        $this->db->select('audit_trail.action AS action');
        $this->db->select('audit_trail.date_modif AS date_modif');
        $this->db->select('audit_trail.description AS description');
        $this->db->select('audit_trail.verificatorComment AS verificatorComment');
        $this->db->select('audit_trail.validatorLaboComment AS validatorLaboComment');
        $this->db->select('audit_trail.validatorComment AS validatorComment');
		$this->db->select('audit_trail.payerComment AS payerComment');
		$this->db->select('audit_trail.adminComment AS adminComment');
		$this->db->select('audit_trail.role AS role');
		$this->db->select('audit_trail.mail AS mail');
        $this->db->select('audit_trail.detail_modif AS detail_modif');
        $this->db->from($this->audit_trail);
        $this->db->where('id_demande',$id);
        $query = $this->db->get();
        return $query->result();
     }
    
    /**
    * Insertion de données audittrail
    * @param string $id : identification de demande
    * @author Bruce
    * @version 1.1.4
    */
     public function insertBatch($data = array()) {
         //insert user data to users table
         
         $insert = $this->db->insert_batch($this->audit_trail, $data);
         
         //return the status
         if($insert){
             return $this->db->insert_id();;
         }else{
             return false;
         }
     }
}

