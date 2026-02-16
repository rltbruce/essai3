<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class description extends CI_Controller {

    public function parse_descriptions()
    {
        // Charger la base de données
        $this->load->database();

        // Récupérer toutes les descriptions de la vue
         $query = $this->db->select('description')->select('vue_audit_trail_pseudonymisee.id')->join("vue_demandes_pseudonymisee","vue_demandes_pseudonymisee.id=vue_audit_trail_pseudonymisee.id_demande")->where('DATE_FORMAT(STR_TO_DATE(dateReception, "%d/%m/%Y"), "%Y")="2015"')->where('detail_modif is null')->where('description is not null')->get('vue_audit_trail_pseudonymisee');

        foreach ($query->result() as $row) {
            $description_html = $row->description;
            $description_html = html_entity_decode($description_html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            //$description_html = htmlentities($description_html);
            // 2️⃣ Remplacer <br> par des sauts de ligne
            $description_html = str_replace('<br>', "\n", $description_html);
            // 3️⃣ Supprimer le préfixe inutile
            $description_html = str_replace('Le(s) donnée(s) modifié(s) : ', '', $description_html);

            // 4️⃣ Découper par ligne
            $lines = array_filter(array_map('trim', explode("\n", $description_html)));

            $results = [];

            // 5️⃣ Parcourir chaque ligne et extraire label / oldVal / newVal
            foreach ($lines as $line) {
                preg_match_all(
                    '/-?\s*(.*?)\s*<b>(.*?)<\/b>\s*modifi(?:é|&eacute;)\s*en\s*<b>(.*?)<\/b>/i',
                    html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    $matches,
                    PREG_SET_ORDER
                );
                if ($matches) {
                    foreach ($matches as $match) {
                                    $split_match1 = explode(":", $match[1]);
                                    if (count($split_match1)!=0) {
                                        $label1=""; 
                                        if (count($split_match1) > 1) {
                                            $sp=explode("-", $split_match1[1]);
                                            if (count($sp)>1) {
                                                $label1=$sp[1];
                                            }else{
                                               $label1=$sp[0] ;
                                            }
                                            # code...
                                        } else{
                                            $label1=str_replace('-', '', $split_match1[0]);
                                        }                                      
                                        $results[] = [
                                            //'label1' => count($split_match1) > 1 ? explode("-", $split_match1[1])[1] : str_replace('-', '', $split_match1[0]),
                                            'label1' => $label1,
                                            'label2' => "changeto",
                                            'oldVal' => trim($match[2]),
                                            'newVal' => trim($match[3])
                                        ];
                                    }else{
                                        $results[] = [
                                            'label1' => $match[1],
                                            'label2' => "changeto",
                                            'oldVal' => trim($match[2]),
                                            'newVal' => trim($match[3])
                                        ];
                                    }
                                }
                }
                
            }
            
            // 6️⃣ Afficher le JSON
           // echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
           // echo "\n\n";
            // Mettre à jour la colonne detail_modif si elle est vide
            $this->db->where('id', $row->id)
            ->update('vue_audit_trail_pseudonymisee', ['detail_modif' => json_encode($results, JSON_UNESCAPED_UNICODE)]);

            // Afficher le JSON pour debug
            
            echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
        }
    }
    public function parse_concate()
    {
        // Charger la base de données
        $this->load->database();

        // Récupérer toutes les descriptions de la vue
         //$query = $this->db->select('description')->select('id')->select('detail_modif')->where('description!=',"")->where('description is not null')->where('detail_modif is not null')->get('vue_audit_trail_pseudonymisee');
          $query = $this->db->select('vue_audit_trail_pseudonymisee.id')->join("vue_demandes_pseudonymisee","vue_demandes_pseudonymisee.id=vue_audit_trail_pseudonymisee.id_demande")->where('DATE_FORMAT(STR_TO_DATE(dateReception, "%d/%m/%Y"), "%Y")="2015"')->where('detail_modif is null')->where('description is not null')->get('vue_audit_trail_pseudonymisee');

         echo json_encode($query->result());
    }
}