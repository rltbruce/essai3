<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment extends CI_Model {
    
    private string $table = "payment";

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function updateBy($where, $data) {
        return $this->db->update($this->table, $data, $where);
    }

    public function findAllByDate(DateTime $date): array {
        $this->db->select("
            p.id as id,
            p.payment_link_id as payment_link_id,
            p.payment_link_status as payment_link_status,
            p.payment_status as payment_status,
            p.updated_at as updated_at,
            p.created_at as created_at,
            p.expired_at as expired_at,
            GROUP_CONCAT(d.id SEPARATOR ', ') as demands_ids,
            u.name as emitter_lastname,
            u.username as emitter_firstname,
            u.email as emitter_email
        ")
            ->from($this->table . " p")
            ->join("users u", "p.emitter_id = u.id")
            ->join("demandes d", "p.id = d.payment_id")
            ->where("d.statut", "PAID")
            ->where("DATE(p.created_at) = DATE('" . $date->format('Y-m-d') . "')")
            ->group_by("p.id");
            
        return $this->db->get()->result();
    }

    public function findColumnsById(array $columns, int $payment_id){
        $this->db->select(implode(", ", $columns))
            ->from($this->table)
            ->where("id", $payment_id);
        return $this->db->get()->row();
    }
}