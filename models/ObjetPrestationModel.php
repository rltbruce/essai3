<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class ObjetPrestationModel extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */
    public function __construct() {
        $this->objet_prestationTbl = 'objet_prestation';
    }
    /**
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function findById_etude($id_etude)
    {
        $this->db->select('objet_prestation.id,objet_prestation.objet,objet_prestation.id_etude');
        $this->db->from($this->objet_prestationTbl);
        $this->db->where("objet_prestation.id_etude",$id_etude);
        $this->db->order_by("objet ASC");
	    $query = $this->db->get();
	       
        return $query->result_array();
    }
    
    /**
	 *  Check doublon objet AVANCE
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonObjetPrestation($objet)
    {
        $result =  $this->db->select('*')
                        ->from($this->objet_prestationTbl)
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
    * Ajouter de prestation
    * @author Bruce
    * @version 2.0.1
    */
    public function addObjetPrestation($prestation)
    {
        $this->db->set($this->_set($prestation))
                            ->insert($this->objet_prestationTbl);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
    
    /**
	 *  Set prestation
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function _set($prestation)
    {
        return array(
            'objet'=>$prestation['objet'],
            'id_etude'=>$prestation['id_etude']
        );
    }

    
    /**
	 *  Suppression prestation
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function supprimerPrestation($idPrestation)
    {
        $this->db->where('id', (int) $idPrestation)->delete($this->objet_prestationTbl);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }

}