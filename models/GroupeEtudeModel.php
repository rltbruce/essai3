<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class GroupeEtudeModel extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    public function __construct() {
        $this->etudeTbl = 'groupe_etude';
    }
    /**
	 *  Modification de groupe
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function _setGroupe($groupe)
    {
        return array(
            'nomGroupe'=>$groupe['nom_groupe']
        );
    }
    /**
	 *  Modification de etude
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function updateEtude($idEtude,$idGroupe)
    {
        $this->db->set(array('id_groupe_etude'=> $idGroupe ))
                            ->where('id', (int) $idEtude)
                            ->update("etudes");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }

    /**
    * Ajouter de groupe
    * @author Bruce
    * @version 2.0.1
    */
    public function addGroupe($groupe)
    {
        $this->db->set($this->_setGroupe($groupe))
                            ->insert($this->etudeTbl);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
    /**
	 *  Get all Groupe
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function findAllGroupe()
    {
        $this->db->select('groupe_etude.id AS id,groupe_etude.nomGroupe AS nom');
        $this->db->from('groupe_etude');
        
        $this->db->order_by('groupe_etude.nomGroupe','ASC');
        
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
	 *  Check doublon groupe
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonGroupe($nom_groupe)
    {
        $result =  $this->db->select('*')
                        ->from('groupe_etude')
                        ->where("LOWER(nomGroupe)",$nom_groupe)
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Check doublon etude
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonEtude($idEtude)
    {
        $result =  $this->db->select('*')
                        ->from('etudes')
                        ->where("id",$idEtude)
                        ->where("id_groupe_etude is not null")
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }

    
    /**
	 *  Suppression groupe d'etude
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function supprimerGroupeEtude($idEtude)
    {
        $this->db->set(array('id_groupe_etude'=> null ))
                            ->where('id', (int) $idEtude)
                            ->update("etudes");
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
    public function getGroupeById($id)
    {
        $this->db->where("id", $id);
        $q = $this->db->get($this->etudeTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }

    
    /**
	 *  Check doublon groupe by id
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonGroupeById($nom_groupe,$id_groupe)
    {
        $result =  $this->db->select('*')
                        ->from('groupe_etude')
                        ->where("LOWER(nomGroupe)",$nom_groupe)
                        ->where("id!=",$id_groupe)
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }
    
    public function updateGroupe($groupe, $id) {
        $this->db->set($this->_setGroupe($groupe))
                            ->where('id', (int) $id)
                            ->update($this->etudeTbl);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }

}