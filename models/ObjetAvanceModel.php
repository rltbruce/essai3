<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class ObjetAvanceModel extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */
    public function __construct() {
        $this->objet_avanceTbl = 'objet_avance';
    }
    /**
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function findById_groupe_etude($id_groupe_etude)
    {
        $this->db->select('objet_avance.id,objet_avance.objet');
        $this->db->from($this->objet_avanceTbl);
        $this->db->where("objet_avance.id_groupe_etude",$id_groupe_etude);
        $this->db->order_by("objet ASC");
	    $query = $this->db->get();
	       
        return $query->result_array();
    }
    
    /**
	 *  Check doublon objet AVANCE
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonObjetAvance($objet)
    {
        $result =  $this->db->select('*')
                        ->from($this->objet_avanceTbl)
                        ->where("objet",$objet)
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }
    
    /**
    * Ajouter de avance
    * @author Bruce
    * @version 2.0.1
    */
    public function addObjetAvance($avance)
    {
        $this->db->set($this->_set($avance))
                            ->insert($this->objet_avanceTbl);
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
    public function _set($avance)
    {
        return array(
            'objet'=>$avance['objet'],
            'id_groupe_etude'=>$avance['id_groupe_etude']
        );
    }

    
    /**
	 *  Suppression avance
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function supprimerAvance($idAvance)
    {
        $this->db->where('id', (int) $idAvance)->delete($this->objet_avanceTbl);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }
    
    /**
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
     public function findObjetById_groupe_etude($id_groupe_etude)
     {
         $this->db->select('objet_avance.objet');
         $this->db->from($this->objet_avanceTbl);
         $this->db->where("objet_avance.id_groupe_etude",$id_groupe_etude);
         $this->db->order_by("objet ASC");
         $query = $this->db->get();
            
         return $query->result_array();
     }

}