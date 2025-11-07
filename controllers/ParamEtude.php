<?php


if (!defined('BASEPATH')) exit('No direct script access allowed');

class ParamEtude extends CI_Controller
{
    function __construct()
    {
        parent :: __construct ();
    }

    function createparam(){
        $etude =$this->db->query("select * from etudes order by id asc");
        $etudes = $etude->result();
        foreach ($etudes as $key => $value) 
        {   
            $dataparam=array(
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>1,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>2,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>3,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>4,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>5,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>6,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>7,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>8,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>9,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>10,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>11,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>12,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>13,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>14,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>15,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>16,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>17,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>18,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>19,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>20,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>21,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>22,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>23,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>24,"idCondition"=>7)
            );
            if(intval($value->id)!=142 && intval($value->id)!=144 && intval($value->id)!=169 && intval($value->id)!=183){
                $this->db->insert_batch("parametrageetude", $dataparam);
            }
            $dataparam1421444=array(
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>1,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>2,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>3,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>4,"idCondition"=>5),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>5,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>6,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>7,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>8,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>9,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>10,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>11,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>12,"idCondition"=>7),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>13,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>14,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>15,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>16,"idCondition"=>5),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>17,"idCondition"=>7),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>18,"idCondition"=>5),
                array("cout"=>25.0000,"idEtudes"=>$value->id,"idNature"=>19,"idCondition"=>5),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>20,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>21,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>22,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>23,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>24,"idCondition"=>7)
            );
            if(intval($value->id)==142){
                $this->db->insert_batch("parametrageetude", $dataparam1421444);
            }
            if(intval($value->id)==144){
                $this->db->insert_batch("parametrageetude", $dataparam1421444);
            }
            $dataparam169=array(
                array("cout"=>250.0000,"idEtudes"=>$value->id,"idNature"=>5,"idCondition"=>6)
            );
            if(intval($value->id)==169){                
                $this->db->insert_batch("parametrageetude", $dataparam169);
            }
            $dataparam183=array(
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>1,"idCondition"=>6),
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>2,"idCondition"=>6),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>3,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>4,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>5,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>6,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>7,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>8,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>9,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>10,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>11,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>12,"idCondition"=>7),
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>13,"idCondition"=>6),
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>14,"idCondition"=>6),
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>15,"idCondition"=>6),
                array("cout"=>38.0000,"idEtudes"=>$value->id,"idNature"=>16,"idCondition"=>6),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>17,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>18,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>19,"idCondition"=>7),
                array("cout"=>221.0000,"idEtudes"=>$value->id,"idNature"=>20,"idCondition"=>6),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>21,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>22,"idCondition"=>7),
                array("cout"=>0.0000,"idEtudes"=>$value->id,"idNature"=>23,"idCondition"=>7),
                array("cout"=>69.0000,"idEtudes"=>$value->id,"idNature"=>24,"idCondition"=>6)
            );
            if( intval($value->id)==183){
                
                $this->db->insert_batch("parametrageetude", $dataparam183);
            }
        }
    }

    public function selectetude()
    {
        $query =$this->db->query("select * from etudes where code='230526'");
        $etude = $query->result();
        echo json_encode($etude);
    }
}