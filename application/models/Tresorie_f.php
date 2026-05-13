<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement tresorie future 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Tresorie_f extends CI_Model{
    protected $table = 'tresorie_f';
    
    /**
     * Recuperation de donnee de la table tresorie future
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
     * Insertion de donnee de la table tresorie future
     * @param array $tresorie_f :donnée de la tresorie future
     * @author Bruce
     * @version 1.1.3
     */
    public function add($tresorie_f) {
        $this->db->set($this->_set($tresorie_f))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
     * Mise à jour de donnee de la table tresorie future
     * @param array $tresorie_f :donnée de tresorie future| $id: id de la tresorie future
     * @author Bruce
     * @version 1.1.3
     */
    public function update($id, $tresorie_f) {
        $this->db->set($this->_set($tresorie_f))
                            ->where('id', (int) $id)
                            ->update($this->table);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    /**
     * Set de donnee de la table tresorie future
     * @param array $tresorie_f :donnée de tresorie future| $id: id de la tresorie future
     * @author Bruce
     * @version 1.1.3
     */
    public function _set($tresorie_f) {
        return array(
            'idEtude'          =>      $tresorie_f['idEtude'],
            'nbr_jour'         =>      $tresorie_f['nbr_jour']                       
        );
    }
    
    
}

