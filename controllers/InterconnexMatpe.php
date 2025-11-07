<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');

    require_once("matpe.class.php");
    /**
 * Une classe MiSE A JOUR BUDGET dans PRS
 * @author Bruce
 * @version 1.1.4
 *
 */
class InterconnexMatpe extends CI_Controller
{
    /**
     *  Construteur de la classe bugdet
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('etude');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
    }
    
    /**
     * Mise a jour table budget avance et envoi mail automatique au administrataeur notifiant l'echec de mise à jour
     * Cette tache est configurée sur le CRON du serveur
     * @author Bruce
     * @version 1.1.4
     */

    public function budgetAvance($page_search=1){
        try {
            //$monae = new Matpe('bralaibetarafina@pharmaspecific.fr', '65424','60950','BOjrdjoWlajlG7KOs4V6');
            $monae = new Matpe('it@pharmaspecific.fr', '44839','67605','k_4Dw_mVs6DPY3zrsEnj');
            $resp = $monae->getInvoices(array('with_details'=>1,'page'=>1));
            $invoices = $resp->response;
            if (!$resp->error->is_error) {
                if ($resp->pages>1) {
                    for ($i=2; $i <=$resp->pages ; $i++) {
                        $respPlus = $monae->getInvoices(array('with_details'=>1,'page'=>$i));
                        
                        $invoices = array_merge($invoices, $respPlus->response);
                        
                    }
                }
                $dataAvance = $invoices;
                //echo json_encode($dataAvance);
                $this->insertionAvanceInDB($dataAvance);
                //var_dump($dataAvance);
            }else{
                echo "erreur de recupération de donnée avance";
            }
        } catch(MonaeException $e) {
            echo $e->getMessage();
        }
    }

    
    /**
     * Mise a jour table prestation service et envoi mail automatique au administrataeur notifiant l'echec de mise à jour
     * Cette tache est configurée sur le CRON du serveur
     * @author Bruce
     * @version 1.1.4
     */
    public function budgetPrestation($page_search=1){
        try {
            //$monae = new Matpe('bralaibetarafina@pharmaspecific.fr', '65427','60950','BOjrdjoWlajlG7KOs4V6');
            $monae = new Matpe('it@pharmaspecific.fr', '40192','67605','k_4Dw_mVs6DPY3zrsEnj');
            $otpi=array('category_id'=>19637,'with_details'=>1,'page'=>1);
            //$otpi=array('with_details'=>1,'page'=>1);
            $resp = $monae->getInvoices($otpi);
            $invoices = $resp->response;
            //array_push($resp->response,...$invoices);
            if (!$resp->error->is_error) {
                if ($resp->pages>1) {
                    for ($i=2; $i <=$resp->pages ; $i++) {
                        $respPlus = $monae->getInvoices(array('with_details'=>1,'page'=>$i));
                        //$respPlus = $monae->getInvoices(array('category_id'=>19637,'with_details'=>1,'page'=>$i));
                        //$invoices = array_column($respPlus->response, null);
                        //array_push($respPlus->response,...$invoices);
                        $invoices = array_merge($invoices, $respPlus->response); 
                        //var_dump($respPlus->response,);
                    }
                }
                //echo json_encode($resp->pages);
                //var_dump($invoices);
                $dataPrestation = $invoices;
                $this->insertionPrestationInDB($dataPrestation);

            }else{
                echo "erreur de recupération de donnée prestation";
            }
        } catch(MonaeException $e) {
            echo $e->getMessage();
        }
    }


    private function insertionAvanceInDB($data=array()){
        if (count($data)!=0){
            $dataAinserer=array();
            foreach ($data as $key => $value) {
                $dataAinserer[$key]['id'] =  $value->id;
                $dataAinserer[$key]['title']  =  $value->title;
                $dataAinserer[$key]['full_invoice_ref'] =  $value->full_invoice_ref;
                $dataAinserer[$key]['total_with_vat'] =  $value->total_with_vat;
                $dataAinserer[$key]['total'] =  $value->total;
                $dataAinserer[$key]['invoiced_on'] =  $value->invoiced_on;
                $dataAinserer[$key]['paid_on'] =  $value->paid_on;
                $dataAinserer[$key]['updated_at'] =  $value->updated_at;
                $dataAinserer[$key]['created_at'] =  $value->created_at;
                $dataAinserer[$key]['montant_recu'] = 0;
                if ($value->paid_on) {
                    $dataAinserer[$key]['montant_recu'] = $value->total_with_vat;
                }
                $dataAinserer[$key]['ecart'] =  $value->total_with_vat - $dataAinserer[$key]['montant_recu'];
                $items = $value->items;
                $dataAinserer[$key]['libelle'] = $items[0]->title;

            }
            
            $resultTruncate= $this->budget_avance->truncateTable('budget_avance');
            $resultInsertion = false;
            if ($resultTruncate) {
                $resultInsertion = $this->budget_avance->insertBatch($dataAinserer);
                if ($resultInsertion) {
                    $dateNow = date("d/m/Y", time());
                    $message = "La mise à jour du table bugdet avance du ".$dateNow." a été exécutée avec succès.";
                    $objet = 'Mise à jour Budget '. $dateNow;
                    $this->envoiMailNotification($message,$objet);
                }else{
                    $dateNow = date("d/m/Y", time());
                    $message = "La mise à jour du table bugdet avance du ".$dateNow." n'était pas exécuter, veuillez l'exécuter manuellement";
                    $objet = 'Mise à jour Budget non exécuter '. $dateNow;
                    $this->envoiMailNotification($message,$objet);
                }
            }else{
                $dateNow = date("d/m/Y", time());
                $message = "La mise à jour du table budget avance du ".$dateNow." n'était pas exécuter,la truncate ne peut pas être exécuter, veuillez l'exécuter manuellement";
                $objet = 'Mise à jour Budget non exécuter '. $dateNow;
                $this->envoiMailNotification($message,$objet);
            }
        }
    }

    private function insertionPrestationInDB($data=array()){
        if (count($data)!=0){
            $dataAinserer=array();
            foreach ($data as $key => $value) {
                $dataAinserer[$key]['id'] =  $value->id;
                $dataAinserer[$key]['title']  =  $value->title;
                $dataAinserer[$key]['full_invoice_ref'] =  $value->full_invoice_ref;
                $dataAinserer[$key]['total_with_vat'] =  $value->total_with_vat;
                $dataAinserer[$key]['total'] =  $value->total;
                $dataAinserer[$key]['invoiced_on'] =  $value->invoiced_on;
                $dataAinserer[$key]['paid_on'] =  $value->paid_on;
                $dataAinserer[$key]['updated_at'] =  $value->updated_at;
                $dataAinserer[$key]['created_at'] =  $value->created_at;
                $dataAinserer[$key]['montant_recu'] = 0;
                if ($value->paid_on) {
                    $dataAinserer[$key]['montant_recu'] = $value->total_with_vat;
                }
                $items = $value->items;
                $dataAinserer[$key]['libelle'] = $items[0]->title;
                $dataAinserer[$key]['ecart'] =  $value->total_with_vat - $dataAinserer[$key]['montant_recu'];
            }
            
            $resultTruncate= $this->budget_facture->truncateTable('budget_facture');
            $resultInsertion = false;
            if ($resultTruncate) {
                $resultInsertion = $this->budget_facture->insertBatch($dataAinserer);
                if ($resultInsertion) {
                    $dateNow = date("d/m/Y", time());
                    $message = "La mise à jour du table bugdet prestation du ".$dateNow." a été exécutée avec succès.";
                    $objet = 'Mise à jour Budget '. $dateNow;
                    $this->envoiMailNotification($message,$objet);
                }else{
                    $dateNow = date("d/m/Y", time());
                    $message = "La mise à jour du table bugdet prestation du ".$dateNow." n'était pas exécuter, veuillez l'exécuter manuellement";
                    $objet = 'Mise à jour Budget non exécuter '. $dateNow;
                    $this->envoiMailNotification($message,$objet);
                }
            }else{
                $dateNow = date("d/m/Y", time());
                $message = "La mise à jour du table budget prestation du ".$dateNow." n'était pas exécuter,la truncate ne peut pas être exécuter, veuillez l'exécuter manuellement";                
                $objet = 'Mise à jour Budget non exécuter '. $dateNow;
                $this->envoiMailNotification($message,$objet);
            }
        }
    }
    private function envoiMailNotification($contenu,$objet){
        $this->load->library('email');
        $config = array(
                    'protocol' => 'smtp',
                    'smtp_host' => 'ssl://smtp.ionos.fr',
                    'smtp_port' => 465,
                    'smtp_user' => 'noreply@pharmaspecific.com',
                    'smtp_pass' => 'Noreply321!',
                    'mailtype' => 'text',
                    'charset' => 'utf-8',
                    'wordwrap' => 'TRUE',
                    'wrapchars' => 100,
                    'send_multipart' => 'TRUE',
                    'header' => 'Content-type:text/html'
                );
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");

        $message = utf8_encode('Bonjour, ');
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= $contenu;
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= 'Excellente journée !';
        $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
        $this->email->to('bralaibetarafina@pharmaspecific.fr');
            
        $this->email->subject($objet);
        $this->email->message($message);
        if (! $this->email->send()) {
            echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
        }
        $this->email->clear();
    }

    
    /**
     * Mise a jour table prestation service et envoi mail automatique au administrataeur notifiant l'echec de mise à jour
     * Cette tache est configurée sur le CRON du serveur 
     * @author Bruce
     * @version 1.1.4
     */ 
    public function ajoutInvoice(){
        try {
            $monae = new Matpe('bralaibetarafina@pharmaspecific.fr', '65424','60950','BOjrdjoWlajlG7KOs4V6');
            $montants = array('50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900');
            //$montants = array('200');
            for ($i = 1; $i <= count($montants); $i++) {
                $data['numbers'][] = $i;
            }
            $alet = rand(5, 15);
            foreach ($montants as $montant){
                //2669962
                $option = array(
                    "currency" => "EUR",
                    "customer_id" => 2669962,
                    "invoiced_on" => "2024-06-18",
                    "language" => "fr",
                    "pay_before" => "0",
                    "penalty" => null,
                    "title" => "Objet etude surveillance 1 avance",
                    "paid_on" => "2024-06-18",
                    "payment_mode" => "3",
                    "items" => array(
                        array(
                            "position" => 1,
                            "quantity" => "1.0",
                            "title" => "Etude surveillance 1 ".$alet,
                            "unit_price" => $montant,
                            "vat" => "0.200"
                        )
                    )
                );
                $resp = $monae->newInvoice($option);
                //var_dump($resp);
            }
        } catch(MonaeException $e) {
            echo $e->getMessage();
        }
    }
    public function ajoutInvoicePrestation(){
        try {
            $monae = new Matpe('bralaibetarafina@pharmaspecific.fr', '65427','60950','BOjrdjoWlajlG7KOs4V6');
            $montants = array('50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900',
                                '50','100','200','300','400','500','600','700','800','900');
            //$montants = array('200');
            for ($i = 1; $i <= count($montants); $i++) {
                $data['numbers'][] = $i;
            }
            $alet = rand(5, 15);
            foreach ($montants as $montant){
                //2928339
                $option = array(
                    "currency" => "EUR",
                    "customer_id" => 2662166,
                    "invoiced_on" => "2024-06-18",
                    "language" => "fr",
                    "pay_before" => "0",
                    "penalty" => null,
                    "title" => "Objet etude surveillance 1 prestation",
                    "paid_on" => "2024-06-18",
                    "payment_mode" => "3",
                    "items" => array(
                        array(
                            "position" => 1,
                            "quantity" => "1.0",
                            "title" => "Etude surveillance 1 prestation ".$alet,
                            "unit_price" => $montant,
                            "vat" => "0.200"
                        )
                    )
                );
                $resp = $monae->newInvoice($option);
                //var_dump($resp);
            }
        } catch(MonaeException $e) {
            echo $e->getMessage();
        }
    }
    public function insertDate_reelle(){
        $query = $this->db->query("SELECT * FROM demandes");
        $demande=$query->result();
        //$comment= "payé le 02/10/2024";
        foreach($demande as $dem){
            $comment=$dem->payerComment;
            $date_reelle = "";
            preg_match('/(\d{2}\/\d{2}\/\d{4})/', $comment, $matches);
            if (isset($matches[1])) {
                $date_reell= $matches[1];
                $timestamp =DateTime::createFromFormat('d/m/Y', $date_reell);
                if ($timestamp !== false) {
                    $date_reelle = $timestamp->format('Y/m/d');
                    $this->db->set('date_reelle_paiement', $date_reelle);
                    $this->db->where('id', $dem->id);
                    $this->db->update('demandes');
                }else{
                    $date_reelle= null;
                    $this->db->set('date_reelle_paiement', $date_reelle);
                    $this->db->where('id', $dem->id);
                    $this->db->update('demandes');
                }
            } else {
                $date_reelle = null;
           
            }
            var_dump(array('id'=>$dem->id,"date_reelle"=>$date_reelle));
        }
    }

    
    public function budgetcat($page_search=1){
        try {
            //$monae = new Matpe('bralaibetarafina@pharmaspecific.fr', '65427','60950','BOjrdjoWlajlG7KOs4V6');
            $monae = new Matpe('it@pharmaspecific.fr', '40192','67605','k_4Dw_mVs6DPY3zrsEnj');
            
            $resp = $monae->getCategories();
            if (!$resp->error->is_error) {
                if ($resp->pages>1) {
                    for ($i=2; $i <=$resp->pages ; $i++) {
                        $respPlus = $monae->getCategories(array('page'=>$i));
                        $invoices = array_column($respPlus->response, null);
                        array_push($resp->response,...$invoices);
                    }
                }
                var_dump($resp->response);
                $dataPrestation = $resp->response;
                //$this->insertionPrestationInDB($dataPrestation);

            }else{
                echo "erreur de recupération de donnée prestation";
            }
        } catch(MonaeException $e) {
            echo $e->getMessage();
        }
    }
}