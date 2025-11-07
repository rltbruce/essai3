<?php use phpDocumentor\Reflection\Types\String_;
  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 /**
     * Une classe du tableau de bord Bareme kmcv
     * @author PharmaSpecific
     * @version 1.1.3
     *
     */ 
class Baremekmcv_model extends CI_Model
{
    protected $table = 'baremekmcv';

    /**
     * Ajout dans la table
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function add($baremekmcv)
    {
        $this->db->set($this->_set($baremekmcv))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }


    /**
     * Modification par id dans la table
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function update($id, $baremekmcv)
    {
        $this->db->set($this->_set($baremekmcv))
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
     * Set par baremekmcv dans la table
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function _set($baremekmcv)
    {
        return array(
            'nombre_cheveaux'       =>      $baremekmcv['nombre_cheveaux'],
            'description'    =>      $baremekmcv['description']                     
        );
    }


    /**
     * Suppresion par Id dans la table
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function delete($id)
    {
        $this->db->where('id', (int) $id)->delete($this->table);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }  
    }

    /**
     * Recherche tous les données
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function findAll()
    {
        $result =  $this->db->select('*')
                        ->from($this->table)
                        ->order_by('id','asc')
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
     * Recherche par Id dans la table
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function findByIdtab($id)
    {
        $result =  $this->db->select('id as id_baremekmcv,description,nombre_cheveaux')
                        ->from($this->table)
                        ->where("id", $id)
                        ->order_by('id')
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }else{
            return null;
        }                 
    }


    /**
     * Recherche par Id
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function findById($id)
    {
        $this->db->where("id", $id);
        $q = $this->db->get($this->table);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
    /**
     * Get id
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function getById($id)
    {
        $this->db->where("id", $id);
        $q = $this->db->get($this->table);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
    /**
     * Dectecte le doublon dans l'insertion nombre dechevaux
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function checkDoublonInsertion($nombre_cheveaux){
        $result =  $this->db->select('*')
                        ->from('baremekmcv')
                        ->where("REPLACE(lower(nombre_cheveaux),' ','')=",$nombre_cheveaux)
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
     * Dectecte le doublon pendant modification nombre dechevaux
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 2.1
     */
    public function checkDoublonModification($nombre_cheveaux,$id){
        $result =  $this->db->select('*')
                        ->from('baremekmcv')
                        ->where("REPLACE(lower(nombre_cheveaux),' ','')=",$nombre_cheveaux)
                        ->where("id!=",$id)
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
 

}
