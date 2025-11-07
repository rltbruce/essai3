<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     * Une classe du tableau de bord Bareme kmcoefficient Mobile
     * @author PharmaSpecific
     * @version 1.1.3
     *
     */ 
class BaremekmcoefficientMobile_model extends CI_Model
{
    protected $table = 'baremekmcoefficient';
    
    
    /**
     * GET bareme kilometrique par nombre dechevaux et année
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getbaremkmByIdAnnee($id_baremekmcv,$annee){
        $result =  $this->db->select('*')
                        ->from('baremekmcoefficient')
                        ->where("id_baremekmcv",$id_baremekmcv)
                        ->where("annee",$annee)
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
     * GET bareme kilometrique par nombre dechevaux et année
     * @param array $id : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getchevauxByIdObjet($id)
    {
        $this->db->where("id", $id);
        $q = $this->db->get("baremekmcv");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }

}
