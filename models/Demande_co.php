<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement demande C.O 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Demande_co extends CI_Model{
    protected $table = 'demande_co';
    
    /**
     * Recuperation de donnee de la table demande_co
     * @param $id l'id de l'etude
     * @author Bruce
     * @version 1.1.3
     */
    public function findByIdtab($id)
    {   $result =  $this->db->select('*')
                        ->from($this->table)
                        ->where("idEtude", $id)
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
     * Insertion de donnee de la table demande_co
     * @param array $demande_co :donnée de demande C.O
     * @author Bruce
     * @version 1.1.3
     */
    public function add($demande_co) {
        $this->db->set($this->_set($demande_co))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
     * Mise à jour de donnee de la table demande_co
     * @param array $demande_co :donnée de demande C.O| $id: id de la demande C.O
     * @author Bruce
     * @version 1.1.3
     */
    public function update($id, $demande_co) {
        $this->db->set($this->_set($demande_co))
                            ->where('id', (int) $id)
                            ->update($this->table);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    public function _set($demande_co) {
        return array(
            'idEtude'          =>      $demande_co['idEtude'],
            'situation'        =>      $demande_co['situation'],
            'nbr_jour'         =>      $demande_co['nbr_jour']                       
        );
    }
    
    
}

