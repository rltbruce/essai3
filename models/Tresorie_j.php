<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement tresorie jour J 
 * @author Bruce
 * @version 1.1.3
 *
 */
class Tresorie_j extends CI_Model{
    protected $table = 'tresorie_j';
    
    /**
     * Recuperation de donnee de la table tresorie jour J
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
     * Insertion de donnee de la table tresorie jour J
     * @param array $tresorie_j :donnée de la tresorie jour J
     * @author Bruce
     * @version 1.1.3
     */
    public function add($tresorie_j) {
        $this->db->set($this->_set($tresorie_j))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
     * Mise à jour de donnee de la table tresorie jour j
     * @param array $tresorie_j :donnée de tresorie jour j| $id: id de la tresorie jour j
     * @author Bruce
     * @version 1.1.3
     */
    public function update($id, $tresorie_j) {
        $this->db->set($this->_set($tresorie_j))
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
     * Set de donnee de la table tresorie jour j
     * @param array $tresorie_f :donnée de tresorie future| $id: id de la tresorie future
     * @author Bruce
     * @version 1.1.3
     */
    public function _set($tresorie_j) {
        return array(
            'idEtude'          =>      $tresorie_j['idEtude'],
            'nbr_jour'         =>      $tresorie_j['nbr_jour']                       
        );
    }
    
    
}

