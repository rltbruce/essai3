<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Une classe de la fiche de Etude precedent
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Etude_precedent_model extends CI_Model {
    protected $table = 'etude_precedent';

    public function add($etude_precedent) {
        $this->db->set($this->_set($etude_precedent))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
     * set from the etude precedent table avec paramètre
     * @author Bruce
     * @version 1.1.3
     *
     */
    public function _set($etude_precedent) {
        return array(
            'id_user'  => $etude_precedent['id_user'],
            'id_etude' => $etude_precedent['id_etude']                       
        );
    }
    /**
     * Recuperation de donnee de la table etude precedent
     * @param string $id_etude l'identifiant de l'etude et $id_user l'identifiant de l'utilisateur
     * @author Bruce
     * @version 1.1.3
     */
    public function getEtudeByEtudeUser($id_etude,$id_user) {
        $result =  $this->db->select('*')
                        ->from($this->table)
                        ->where("id_etude", $id_etude)
                        ->where("id_user", $id_user)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }else{
            return array();
        }                 
    }
    /**
     * Recuperation de donnee de la table etude precedent
     * @param string $id_user l'identifiant de l'utilisateur
     * @author Bruce
     * @version 1.1.3
     */
    public function getAllEtude($id_user) {
        $sql = "select etude_precedent.id_etude as id, etudes.code as code, etudes.nomEtude as nomEtude
           
            FROM etude_precedent 
            inner join etudes on etudes.id= etude_precedent.id_etude
            where etude_precedent.id_user='".$id_user."'
            
            ORDER BY id" ;
        return $this->db->query($sql)->result();
        if($result)
        {   
            return $result;
        }
        else
        {
            return array();
        }
    }	
    
}
