<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Une classe de traitement des ValidatorStat
 * @author Mahery
 * @version 2.2.1
 */
class ValidatorStat extends CI_Model
{
    private string $table_name = 'validator_stat';

    public function insert($data)
    {
        $this->db->insert($this->table_name, $data);
        return $this->db->insert_id();
    }
    
    public function fetch(?int $month = null, ?int $year = null)
    {
        $this->db->select('
            users.name as lastname, 
            users.username as firstname, 
            etudes.code as study_code, 
            COUNT(demandes.id) as demands_count, 
            SUM(demandes.is_duplicated) as duplicated_count,
            SUM(demandes.is_duplicated_by_admin) as duplicated_by_admin_count, 
            DATE_FORMAT(demandes.date_valid, "%d/%m/%Y") as verification_date,
            GROUP_CONCAT(' . $this->table_name . '.modified_fields SEPARATOR ", ") as champs_modifies')
            ->from($this->table_name)
            ->join('users', 'users.id = ' . $this->table_name . '.validator_id')
            ->join('demandes', 'demandes.validator_stat_id = ' . $this->table_name . '.id')
            ->join('etudes', 'etudes.id = demandes.idEtude')
            ->where('MONTH(demandes.date_valid) =', $month ?? date('n'))
            ->where('YEAR(demandes.date_valid) =', $year ?? date('Y'))
            ->where('demandes.statut', 'VALIDATED_PS')
            ->or_where('demandes.statut', 'REJECTED')
            ->group_by('users.id, DATE_FORMAT(demandes.date_valid, "%d/%m/%Y"), demandes.idEtude')
            ->order_by('demandes.date_valid', 'DESC');
        
        return $this->db->get()->result();
    }
}
