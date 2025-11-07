<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des date de connexion
 * @author Faniry
 * @version 1.1.3
 *
 */
class HistoriqueConnexion extends CI_Model
{ 
    
    /**
     *  Construteur de la classe HistoriqueConnexion
     *  @author Faniry
     *  @version 1.1.3
     */
    function __construct() {
        $this->HistoriqueConnexionTbl = 'historique_connexion';
    }
    /** 
     *  Inserer une date de connexion
     *  @param array $data : les identitiant d ela demand ete la date de relanceconnexion à inserer
     *  @author Faniry
     *  @version 1.1.3
     */
    function insertData($data = array())
    {
        
        $data = array(
            'id_user' => $data['id_user'],
            'date_connexion' => $data['date_connexion']
        );
        $this->db->insert($this->HistoriqueConnexionTbl, $data);
    }
     
    /** 
     *  Get Historique de connexion By Users une date de connexion
     *  @param array $id_user : les identitiant d ela demand ete la date de relanceconnexion à inserer
     *  @author Faniry
     *  @version 1.1.3
     */
    function getHistoriqueconnexionByUsers($id_user)
    {
        $sql = "select DATE_FORMAT(date_connexion, '%d/%m/%Y') as date_connexion FROM historique_connexion WHERE id_user= '".$id_user."'";
        $result= $this->db->query($sql)->result();             
                        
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
     * get all rows from the Etude table 
     * @author Faniry
     * @version 1.1.3
     *
     */
    function getAllRows()
    {
        $this->db->select('historique_connexion.id_user AS id_user');
        $this->db->select('historique_connexion.mois AS mois');
        $this->db->select('historique_connexion.annee AS annee');
        $this->db->select('historique_connexion.nb_demande AS nb_demande');
        $this->db->from($this->historique_connexion);
       // $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
    }
    /**
     * Get Bilan Connexion from the Etude table 
     * @author Faniry
     * @version 1.1.3
     *
     */
    function getBilanConnexion(){
        $this->db->select('historique_connexion.id AS id');
        $this->db->select('historique_connexion.id_user AS id_user');
        $this->db->select('MONTH(date_connexion) AS month, COUNT(*) as login_count');
        $this->db->from($this->HistoriqueConnexionTbl);
        $queryres = $this->db->get();
        return $queryres->result();
    }
    /**
     * calcule les nombre des connexion de chaque utilisateur pendant le mois
     * @param number $SelectionM : le mois à selectionner
     * @param number $SelectionY : l'annee à electionner
     * @author Faniry
     * @version 1.1.3
     */
    public function nb_connexion_parUser($moisSelection,$anSelection){
        $query = $this->db->query("SELECT hc.id AS id,hc.id_user AS id_user,
                                          MONTH(hc.date_connexion) AS month,
                                          YEAR(hc.date_connexion) AS year,
                                          COUNT(*) AS login_count,
                                          GROUP_CONCAT(hc.date_connexion) AS dtconnexion,
                                          u.name AS name,
                                          u.role AS role,
					  u.type_user AS type,
                                          u.username AS username
                                    FROM historique_connexion hc
                                    INNER JOIN users u ON hc.id_user = u.id
                                    WHERE MONTH(hc.date_connexion) = '".$moisSelection."'
                                    AND YEAR(hc.date_connexion) = '".$anSelection."'
                                    GROUP BY u.id");
        
        $result = $query->result_array();
        return $result;
    }
     /**
     *  Sélectionner toutes les date de connexion d'une demande  dont le numero est en parametre d'entree
     *  @param number $moisSelection : le mois à selectionner
     *  @param number $anSelection : l'annee à electionner
     *  @param number $id_users : id users
     *  @author Faniry
     *  @version 1.1.3
     */
     public function getHistoriqueConnexion($id_users, $moisSelection, $anSelection) {
        $query = $this->db->query("SELECT hc.id AS id,
                                          hc.date_connexion AS dtconnexion,
                                          u.name AS name,
                                          u.username AS username
                                    FROM historique_connexion hc
                                    INNER JOIN users u ON hc.id_user = u.id
                                    WHERE MONTH(hc.date_connexion) = '".$moisSelection."'
                                    AND YEAR(hc.date_connexion) = '".$anSelection."'
                                    AND hc.id_user = '".$id_users."'");
        
        $result = $query->result_array();
    
        return $result;
    }
    /**
    *  Sélectionner toutes les date de connexion d'une demande  dont le numero est en parametre d'entree
    *  @param number $moisSelection : le mois à selectionner
    *  @param number $anSelection : l'annee à electionner
    *  @param number $id_users : id users
    *  @author Faniry
    *  @version 1.1.3
    */
    public function getHistoriqueConnexion2($id_users, $moisSelection, $anSelection) {
        $query = $this->db->query("SELECT hc.id AS id,
                                          hc.id_user AS id_user,
                                          MONTH(hc.date_connexion) AS month,
                                          YEAR(hc.date_connexion) AS year,
                                          COUNT(*) AS login_count,
                                          GROUP_CONCAT(hc.date_connexion) AS dtconnexion,
                                          u.name AS name
                                    FROM historique_connexion hc
                                    INNER JOIN users u ON hc.id_user = u.id
                                    WHERE MONTH(hc.date_connexion) = '".$moisSelection."'
                                    AND YEAR(hc.date_connexion) = '".$anSelection."'
                                    AND hc.id_user = '".$id_users."'");
        
        $result = $query->result_array();
          // Convertir la chaîne de dates en tableau de dates
    foreach ($result as &$row) {
        $row['dtconnexion'] = explode(',', $row['dtconnexion']);
    }
        return $result;
    }
}
