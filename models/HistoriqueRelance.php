<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des date de relance d'une demande
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class HistoriqueRelance extends CI_Model
{
    
    /**
     *  Construteur de la classe HistoriqueRelance
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct() {
        $this->hrdb = 'historique_relance';
    }
    /**
     *  Inserer une date de relance à une demande
     *  @param array $data : les identitiant d ela demand ete la date de relance à inserer
     *  @author Elia
     *  @version 1.1.3
     */
    function insertData($data = array())
    {
        /*$date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');*/
        $data = array(
            'id_demande' => $data['id_demande'],
            'date_relance' => $data['date_relance']
        );
        $this->db->insert($this->hrdb, $data);
    }
    /**
     *  Sélectionner toutes les dates de relance  d'une demande  dont le numero est en parametre d'entree
     *  @author Lalaina
     *  @version 1.1.3
     */
    function getHistoriqueRelanceById($id = 0){
        $this->db->select('historique_relance.id AS id');
        $this->db->select('historique_relance.id_demande AS iddemande');
        $this->db->select('historique_relance.date_relance AS dtrelance');
        $this->db->from($this->hrdb);
        $this->db->where('historique_relance.id_demande',$id);
        $this->db->order_by("historique_relance.id desc", "");
        $query = $this->db->get();
        return $query->result();
    }
     /**
     *  Sélectionner toutes les dates de relance  d'une demande  dont le numero est en parametre d'entree
     *  @author Lalaina
     *  @version 1.1.3
     */
    function countById($id = 0){
        $this->db->select('historique_relance.id AS id');
        $this->db->select('historique_relance.id_demande AS iddemande');
        $this->db->select('historique_relance.date_relance AS dtrelance');
        $this->db->from($this->hrdb);
        $this->db->where('historique_relance.id_demande',$id);
        $this->db->order_by("historique_relance.id desc", "");
        return $this->db->count_all_results();
    }
    /**
    *  Sélectionner toutes les dates de relance  d'une demande  dont le numero est en parametre d'entree
    *  @author Lalaina
    *  @version 1.1.3
    */
    function getHistoriquerelanceByDemande($id_demande)
    {

        $sql = "select DATE_FORMAT(date_relance, '%d/%m/%Y') as date_relance FROM historique_relance WHERE id_demande= '".$id_demande."'";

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
}
