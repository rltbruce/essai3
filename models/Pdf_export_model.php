<?php
class Pdf_export_model extends CI_model {
	function fetch_data() {
		$this->db->order_by("id","DESC") ;
		$query = $this->db->get("demandes");
		return $query->result();		
	}
} 