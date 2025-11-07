<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class TypedeVisite extends CI_Model
{
    function __construct()
    {
        $this->typedevisiteTbl = 'typedevisite';
    }
    
    /**
	 *  get type de visite 
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function getTypeById($id)
    {
        $this->db->select('*');
        $this->db->from($this->typedevisiteTbl);
        $this->db->where('id', $id);
        $query = $this->db->get();

        return $query->row(); // Retourne un objet contenant les détails
    }

    
    /**
	 *  Insertion type de visite 
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function insertData($data)
    {
        return $this->db->insert($this->typedevisiteTbl, $data);
    }
    
    /**
	 *  Modification type de visite 
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function updateType($data, $id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->typedevisiteTbl, $data);
    }
    
    /**
	 *  Suppression type de visite 
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function deleteType($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->typedevisiteTbl);
    }
    /**
	 *  Suppression type de visite from  table parametrage etude
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function deleteByNatureAndEtude($idNature, $idEtudes)
    {
        $this->db->where('idNature', $idNature);
        $this->db->where('idEtudes', $idEtudes);
        $this->db->delete('typedevisite');
    }
    
    /**
	 *  Get by type de visite from nature  avec parametre
	 *  @author Faniry
	 *  @version 2.0.1
	 */
    public function getByNature($idNature) {
        $this->db->select('*');
        $this->db->from($this->typedevisiteTbl);
        $this->db->where('idNature', $idNature);
    
        $query = $this->db->get();
        return $query->result();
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
        $q = $this->db->get($this->typedevisiteTbl);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
    
    
    
} 
