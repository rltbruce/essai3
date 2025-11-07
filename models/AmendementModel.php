<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class AmendementModel extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 2.0.1
     */
    public function __construct() {
        $this->amendementTbl = 'amendement';
    }
    /**
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function findById_etude($id_etude)
    {
        $this->db->select('*');
        $this->db->from($this->amendementTbl);
        $this->db->where("id_etude",$id_etude);
        $this->db->order_by("montant ASC");
	    $query = $this->db->get();
	       
        return $query->result_array();
    }
        
    /**
    * Ajouter de avance
    * @author Bruce
    * @version 2.0.1
    */
    public function addAmendement($amendement)
    {
        $this->db->set($this->_set($amendement))
                ->set('date_creation', 'NOW()', false)
                            ->insert($this->amendementTbl);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
    
    /**
	 *  Set avance
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function _set($amendement)
    {
        return array(
            'montant'=>$amendement['montant'],
            'date'=>$amendement['date'],
            'justificatif'=>$amendement['justificatif'],
            'id_etude'=>$amendement['id_etude']
        );
    }

    
    /**
	 *  Suppression Amendement
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function supprimerAmendement($idAmendement)
    {
        $this->db->where('id', (int) $idAmendement)->delete($this->amendementTbl);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }
    
    /**
     * Recherche par Id dans la table
     * @author Bruce
     * @version 2.0.1
     */
    public function getAmendementById($id)
    {   $this->db->select("id as id,montant as montant,justificatif as justificatif,DATE_FORMAT(date, '%d/%m/%Y') as date,id_etude as id_etude");
        $this->db->where("id", $id);
        $q = $this->db->get($this->amendementTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
	 *  Modification de groupe
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function updateAmendement($id,$amendement)
    {
        $this->db->set($amendement)
                            ->where('id', (int) $id)
                            ->update("amendement");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }
    
	/**
	 *  Get By Id Etude from historique_etude avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getById($id) {
        $this->db->where("id", $id);
        $q = $this->db->get($this->amendementTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
	/**
	 *  Get By Id Etude from amendement avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getByIdObjet($id) {
        $this->db->select("sum(montant) as sum_montant,max(date) as date_derniere");
        $this->db->where("id_etude", $id);
        $q = $this->db->get($this->amendementTbl);
        if ($q->num_rows() > 0) {
            $result=$q->row();
            $this->db->select("justificatif");
            $this->db->where("id_etude", $id);
            $this->db->where("date", $result->date_derniere);
            $this->db->limit(1);
            $q2 = $this->db->get($this->amendementTbl);

            if ($q2->num_rows() > 0) {
                $result->justificatif = $q2->row()->justificatif;
            } else {
                $result->justificatif = null;
            }
            return $result;
        }
        return null;
    }

    
	/**
	 *  Get By Id Etude from amendement avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getByIdObjetAndDate($id,$date) {
        $this->db->select("sum(montant) as sum_montant");
        $this->db->where("id_etude", $id);
        $this->db->where("date<=", $date);
        $q = $this->db->get($this->amendementTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }

}