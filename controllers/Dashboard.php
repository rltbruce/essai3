<?php

require dirname(__DIR__, 2) .DIRECTORY_SEPARATOR . 'vendor/autoload.php';

use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Une classe du tableau de bord
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Dashboard extends CI_Controller
{
    protected $identifiant;

    protected $nom;

    protected $prenom;

    private bool $is_user_pseudonymized = false;

    private array $helpers = ["pseudonymization_helper"];

    use \App\Traits\Controllers\HelpersTrait;
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande, gendre -role - type - status de l'utilisateur,
     *  Maximun de ligne page de pagination
     *  @author Elia
     *  @version 1.1.3
     */
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('client');
        $this->load->model('Audittrail');
        $this->load->model('historiqueRelance');
        $this->load->model('etude');
        $this->load->model('StatP');
        $this->load->model('StatV');
        $this->load->model('devise');
        $this->load->model('centre');
        $this->load->model('cinvestigation');
        $this->load->model('tier');
        $this->load->model('patient');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
        $this->load->model('nature');
        $this->load->model('parametrageetude');
        $this->load->model('etude'); //version 1.1.4B 057 Bruce
        /* fiche 104 */
        $this->load->model('typedeVisite');
        $this->load->model('condition');
        $this->load->model('groupeEtudeModel');
        $this->load->model('objetAvanceModel');
        $this->load->model('objetPrestationModel');
        $this->load->model('amendementModel');
        /* fiche 145 */
        $this->load->model('code_Pays');


       // $this->load->library('session');
        
        
        $this->demande_status = array(
            'NEW' => 'nouvelle',
            'CORRECTED' => 'corrig&eacute;',
            'CHECKED' => 'vérifiée',
            'VALIDATED_PS' => 'vérifiée par PHARMASPECIFIC',
            'PENDING_LABO' => '? valider par le Labo',
            'VALIDATED_LABO' => 'validée par le Labo',
            'PAID' => 'remboursée',
            'REJECTED' => 'refusée',
            'REJECTED_VERIF' => 'refusée par le vérificateur',
            'REJECTED_VALID' => 'refusée par le validateur',
            'REJECTED_ADMIN' => 'refusée par administrateur',
            /* fiche 041 */
            'EN_ATTENT_VERIF' => 'en attente de le vérification',
            'EN_ATTENT_VALID' => 'en attente de le validation',

            'REJECTED_LABO' => 'refusée par le Labo'
        );
        $this->gender = array(
            'M' => 'Homme',
            'F' => 'Femme'
        );
        $this->role = array(
            'administrator' => 'Administrateur',
            'checker' => 'Verificateur',
            'validator' => 'Validateur',
            'administratorpseudo' => 'Administrateurpseudo',
            'checkerpseudo' => 'Verificateurpseudo',
            'validatorpseudo' => 'Validateurpseudo',
            'patients' => 'Patient',
            'labo' => 'Labo'
        );

        $this->typeuser = array(
            'H' => 'Pharmaspecific',
            'L' => 'Laboratoire',
            'P' => 'Patient',
            'C' => 'Centre Investigation',
            'T' => 'Prestataire'
        );
        /* fiche 134 */
        /* $this->status = array(
            '1' => 'Activ&eacute;',
            '0' => 'Desactiv&eacute;'
        ); */

        $this->status = array(
            '1' => 'Activ&eacute;',
            '0' => 'Desactiv&eacute;',
            '2' => 'Bloqu&eacute;'
        );

        $this->rib_status = array(
            'first_demand' => 'PremiÃ¨re demande',
            'new_rib' => 'Nouveau RIB',
            'returning_patient' => 'DÃ©jÃ  fait une demande auparavant',
            'returning_tier' => 'DÃ©jÃ  fait une demande auparavant'
        );
        $this->demande_action = array(
            'CHECK_REQUEST' => 'Validation demande',
            'VALIDATE_REQUEST' => 'Validation demande  dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_REQUEST' => 'Refus demande',
            'MODIFY_NEW_REQUEST' => 'Modification demande',
            'SEND_LABO_REQUEST' => 'Envoi demande au responsable labo',
            'ACCEPT_REMB_REQUEST' => 'Accepte remboursement du demande client',
            'REFUSE_REMB_REQUEST' => 'Refus remboursement du demande client',
            'REFUSE_CHECKED_REQUEST' => 'Refus demande dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_AFTER_CHECKED_REQUEST' => 'Refus demande aprÃ¨s vÃ©rification',
            'WAITING_REQUEST' => 'Modification demande Ã  "en attente"',
            'VALIDATE_MASSE_NEW_REQUEST' => 'Validation en masse des nouvelles demandes',
            'REFUSE_MASSE_NEW_REQUEST' => 'Refus en masse des nouvelles demandes',
            'UPDATE_MASSE_WAITING_REQUEST' => 'Mise Ã jour en masse des demandes en statut "en attente"',
            'VALIDATE_LABO_REQUEST' => 'Validation demande par Labo',
            // 'REFUSE_LABO_REQUEST' => 'Refus demande par Labo',
            'FOR_LABO_COMMENT' => "Commentaire � l'attention du Labo"
        );

        $this->limit_page = 5000;

        $this->loadHelpers($this->helpers);
    }

    /**
     * Redirection de la page du tabelau de bord selon le roles et le t ype de l'utlisateur connecté
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bor dselon le role et le type de l'utilisateur connecté
     * @author Elia
     * @version 1.1.3
     */
    
    public function index($page = 1)
    {
        /* D1: Rafraichir la page après 20min d'inactivité ! A activer ultérieurement - by frederic */
        $sec = 1200; // Soit 20minutes.
                     // header( "Refresh:$sec; url=http://remboursement.pharmaspecific.fr", true, 303);
        /* Fin D1 */
        if (! $this->session->userdata('isUserLoggedIn')) {
            redirect("users/login", 'refresh');
        }
        // Rediriger en fonction du type d'utilisateur
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        /* fiche 134 */
        $this->user->updatetentativenull($user["email"]);
        if ($this->session->userdata('role') == "administrator" && $this->session->userdata('type_user') == "A") {
            $this->load->view('users/init_bdd', $data);
        } else {
            $this->session->set_userdata('pathDoc', "");

            $roles_for_new_demands = [
                "administrator",
                "role",
                "checker",
                "validator",
                "administratorpseudo",
                "validatorpseudo",
                "checkerpseudo"
            ];

            // definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles
            $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";

            if (in_array($user["role"], $roles_for_new_demands)) {
                $this->new_demands();
            } else if ($user["role"] == "labo") {
                $this->pending_labo($page);
            } else if ($user["role"] == "patients") {
                if ($user['type_user'] == "C") { // si role est centre d'investigation
                    $this->new_ci($page);
                } else {
                    $this->new_demands($page);
                }
            }
        }
    }
    
    /**
     * Affiche et generer un fichier excel contena les informations de l'Acollade
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelAccolade()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Remboursement-patient-' . time() . '.xlsx';
           /* $directoryName = dirname(__FILE__) ."/../../export_accolade/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }*/
            $styleTitre = array
            (

                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        
                ),
            'font' => array
                (
                    'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    'color' => array('rgb' => 'CACCCC')
                )
            );
            
            $stylecontenu = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                        //     'bold'  => true,
                        //     'size'  => 12,
                            'color' => array('rgb' => 'FFFFFF')
                        )
            );
            $stylefooterTotal = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f5ceec')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                             //'size'  => 13,
                            'color' => array('rgb' => '4a033a')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('demandeur') ,
                trans('patient') ,
                trans('initials') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('type_visite') ,/* fiche 104 */
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . trans('in_euros')  . ')',
                trans('creation_date') ,
                trans('validation_date') ,
                trans('date_reelle_paiement') , //version 1.1.4B 058 Bruce
                trans('num_fact') ,
                trans('commentary') . " Labo",
                trans('beneficiaireAccolade') ,
                trans('RIB'),
                trans('BIC'),
                trans('pays') ,
                trans('amount_of_expense_excel') .' '.$this->input->post('devise'),
                trans('init_user_export')
                /*trans('date_verificateur_accoladeexcel'),
                trans('comment_verificateur_accoladeexcel'),
                trans('date_validateur_accolade'),
                trans('comment_validateur_accolade'),
                trans('date_payeur_accolade'),
                trans('comment_payeur_accolade')*/
            );
            
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('C')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('F')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('I')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);//version 1.1.4B 058 Bruce
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            /* fiche 104 */
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            /* fiche 104 */
            $object->getActiveSheet(0)->getStyle("A1:V1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:V1")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->setAutoFilter("A1:V1");
            /* fiche 104 */
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $nom=$users["name"];
            $prenom=$users["username"];
            $initialExportateur = ucfirst($prenom[0]) . ucfirst($nom[0]);
            $beneficiaire = json_decode($this->input->post('beneficiaire'));
            $devise = $this->input->post('devise');
            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';
            $montantTotal=0;
            //$arrcoluminitial=array_column($demande, 'initialPatient');
           // $arruniqinitial=array_unique($arrcoluminitial);
           $arraynumepatient=json_decode($this->input->post('arraynumepatient'));
           $arrayrib=json_decode($this->input->post('arrayrib'));
           $plsribparnumepa=false;
           $ribIncorrect=false;
           $pasBic=false;
           $id_etude = json_decode($this->input->post('id_etude'));
           $etudeselected = $this->etude->getById($id_etude);
           $nbrRib = 0;
           if ($etudeselected) {
                $nbrRib = intVal($etudeselected->nombreRib)+intVal(strlen($etudeselected->symboleRib));
           }
            if (is_array($beneficiaire) || is_object($beneficiaire))
            {
                foreach ($beneficiaire as $benef) {
                    if (is_array($arraynumepatient) || is_object($arraynumepatient))
                    {
                        foreach ($arraynumepatient as $valuenumepatient) {
                            $montant=0;
                            $nbrligne=0;
                            $arrayNbrRib=array();
                            $arrayNbrBic=array();
                            if (is_array($arrayrib) || is_object($arrayrib))
                            {
                                foreach ($arrayrib as $valuerib){
                                    if (is_array($demande) || is_object($demande))
                                    {
                                        
                                        
                                        foreach ($demande as $key => $value)
                                        {
                                            $bicPaiement="";
                                            if ($benef===$value->nomBeneficiairenonpseudo && $valuenumepatient===$value->numPatient && $valuerib===$value->ribnonpseudo) {
                                                $getdemande = $this->demande->getById($value->id);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                                /* fiche 104 */
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->typevisite);
                                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $getdemande->dateReception);
                                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->dateValidationLabo);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_paiement);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->numFacture);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaireLabo);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->nomBeneficiaire);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->rib);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->bic);
                                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->pays);
                                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                                                /* fiche 104 */
                                                $montant = $montant + floatval($value->montant);
                                                $montantTotal=$montantTotal + floatval($value->montant);
                                                $ligne ++;
                                                $nbrligne++;
                                                //$rib =$value->rib;
                                                array_push($arrayNbrRib, $value->ribnonpseudo);
                                                if ($value->bic) {
                                                    $bicPaiement=$value->bic;
                                                }
                                                if ($bicPaiement && $bicPaiement!="") {
                                                    array_push($arrayNbrBic, $bicPaiement);
                                                }
                                            }
                                        }
                                     
                                                                                
                                    }
                                }
                            }
                            
                            if(count($arrayNbrBic)<count($arrayNbrRib)){
                                $pasBic = true;
                            }
                            $nbrribuniq=array_unique($arrayNbrRib);
                            if (count($nbrribuniq)>1) {
                                $plsribparnumepa=true;
                            }
                            foreach ($nbrribuniq as $valueru){
                                if (strlen($valueru)!=$nbrRib) {
                                    $ribIncorrect = true;
                                }
                            }
                            if ($montant>0) {
                                /* fiche 104 */            
                                //$object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooter);
                                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylefooter);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, " ");
                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, " ");
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, " ");
                                    /* fiche 104 */  
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, " ");
                                    /* fiche 104 */  
                            // $object->getActiveSheet()->mergeCells("C".$ligne.":S".$ligne);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                            // $object->setActiveSheetIndex(0)->setCellValue('C'.$ligne, trans('amount_of_expense_excel').' '.$devise.': '.$montant);
                                $debuligne=1;
                                $finligne=$ligne-1;
                                if ($ligne-$nbrligne!=1) {
                                    $debuligne=$ligne-$nbrligne;
                                }
                                /* fiche 104 */  
                                //$object->getActiveSheet()->getStyle("T".$debuligne.":T".$finligne)->applyFromArray($stylecontenu);
                                //$object->getActiveSheet()->mergeCells("T".$debuligne.":T".$finligne);
                                //$object->getActiveSheet(0)->setCellValue("T".$debuligne,strval($montant));
                                $object->getActiveSheet()->getStyle("U".$debuligne.":U".$finligne)->applyFromArray($stylecontenu);
                                $object->getActiveSheet()->mergeCells("U".$debuligne.":U".$finligne);
                                $object->getActiveSheet(0)->setCellValue("U".$debuligne,strval($montant));
                                /* fiche 104 */
                            
                                $ligne ++;
                            }
                        }
                        
                    }
                }
                /* fiche 104 */
                //$object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooterTotal);
                //$object->getActiveSheet()->mergeCells("A".$ligne.":T".$ligne);
                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylefooterTotal);
                $object->getActiveSheet()->mergeCells("A".$ligne.":U".$ligne);
                /* fiche 104 */
                $object->getActiveSheet(0)->setCellValue("A".$ligne, trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise);
                /* fiche 104 */
                //$object->getActiveSheet()->getStyle("U2:U".$ligne)->applyFromArray($stylecontenu);
                //$object->getActiveSheet()->mergeCells("U2:U".$ligne);
                //$object->getActiveSheet(0)->setCellValue("U2", $initialExportateur);
                //$object->setActiveSheetIndex(0)->getRowDimension($ligne)->setRowHeight(25);

                $object->getActiveSheet()->getStyle("V2:V".$ligne)->applyFromArray($stylecontenu);
                $object->getActiveSheet()->mergeCells("V2:V".$ligne);
                $object->getActiveSheet(0)->setCellValue("V2", $initialExportateur);
                $object->setActiveSheetIndex(0)->getRowDimension($ligne)->setRowHeight(25);
                /* fiche 104 */
            }
        

            if ($pasBic==true) {
                if ($plsribparnumepa==true) {
                    
                    if ($ribIncorrect) {
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>true,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>false,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }
                }else{
                    if ($ribIncorrect) {
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>true,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>false,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }
                }
            }else{
                
                if ($plsribparnumepa==true) {                
                    if ($ribIncorrect) {
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>true,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>false,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }
                }else{
    
                    if ($ribIncorrect) {
                        $result=array(
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>true,
                            'name'=>$fileName
                        );
                        echo json_encode($result);
                    }else{
                        
                        $object_writer = new Xlsx($object);
                        $directoryName = dirname(__FILE__) ."/../../export_temporaire/excel/";
                        //$tempDir = sys_get_temp_dir();
                        $filePath = $directoryName. $fileName;
                        $object_writer->save($filePath);
                        
                        $result=array(
                            'status'=>true,
                            'name'=>$fileName,
                            'filePathParent'=>"export_temporaire",
                            'filePathChild'=>"excel"
                        );
                       // echo json_encode($result);
                        $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($result));
                    }
                }
            }
        }else{
        
            redirect('users/login');
    
        }
    }
    public function downloadTempFile()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            
            $fileName=$this->input->get('name');
            $filePathParent=$this->input->get('filePathParent');
            $filePathChild=$this->input->get('filePathChild');
            $directoryName = dirname(__FILE__) ."/../../";
            $filePath = $directoryName .'/'.$filePathParent.'/'.$filePathChild.'/'. $fileName;

            if (file_exists($filePath)) {
                // Définir les en-têtes pour le téléchargement
                $this->output
                    ->set_content_type('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                    ->set_header('Content-Disposition: attachment; filename="' . $fileName . '"')
                    ->set_header('Content-Length: ' . filesize($filePath))
                    ->set_output(file_get_contents($filePath));
                    //unlink($filePath);
            } else {
                show_404();
            }
        }
    }
/**
 * Affiche et generer un fichier pdf contena les informations de l'Acollade
 * @author Bruce
 * @version 1.1.3
 */
public function extractPdfAccolade()
{
    if ($this->session->userdata('isUserLoggedIn')) {
        $this->load->helper('pdf_helper');
        //$this->load->view('patients/FormulairePDF/budgetpdf');      
        // Include the main TCPDF library (search for installation path).
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        $pdfName = "Reporting_pdfacollade".time().".pdf" ;

        $directoryName = dirname(__FILE__) ."/../../export_accolade/pdf/";
            
            //Check if the directory already exists.
        if(!is_dir($directoryName))
        {
            mkdir($directoryName, 0777,true);
        }
        set_time_limit(0);
		    ini_set ('memory_limit', '80000M');
        // create new PDF document
        //$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf = new TCPDF('L', 'mm', 'A2', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Pharmaspecific Author');

        $pdf->SetTitle('BUDGET PHARMASPECIFIC');
        $pdf->SetSubject('Budget');
        $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

        // disable header and footer
        $pdf->setPrintHeader(false);

        // set header and footer fonts
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(10,15,10,false);
        //$pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(10);

        // set auto page breaks
        //$pdf->SetAutoPageBreak(TRUE, 30);

        // set image scale factor
        //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
            require_once(dirname(__FILE__).'/../lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // ---------------------------------------------------------

        // set font
        $pdf->SetFont('dejavusans', '', 10);
        //$pdf->SetAutoPageBreak(TRUE, 15);
        // add a page
        $pdf->AddPage();

        $adresse= trans('adresse_pdf') ;//"PHARMASPECIFIC - Remboursement Patient";

        $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
        $infos0 = trans('infos0_pdf') ;
        $infos = trans('infos_pdf') ;
        $infos1 = trans('infos1_pdf') ;
        
        
        $html = '<p></p>
                <p style="text-align: center;font-size:9px;margin-top: 20px">PHARMASPECIFIC</p>
                <table border="0" cellspacing="1" cellpadding="4" width="100%" style="font-family:Helvetica;width:100% ">
                    <tr>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireAccolade') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('type_visite') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('RIB').'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('BIC').'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('pays') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('comment_payment') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_reelle_paiement') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('validation_date') .' 
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_fact') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('commentary') .' Labo
                        </th>
                    </tr>';
        $beneficiaire = json_decode($this->input->post('beneficiaire'));
        $arraynumepatient = json_decode($this->input->post('arraynumepatient'));
        $arrayrib = json_decode($this->input->post('arrayrib'));
        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        if (is_array($beneficiaire) || is_object($beneficiaire))
        {
            foreach ($beneficiaire as $benef) {
                $montantbenef=0;
                $nombenef="";
                if (is_array($arraynumepatient) || is_object($arraynumepatient))
                {   
                    foreach ($arraynumepatient as $valuenumepatient) {
                        $montant=0;
                        if (is_array($arrayrib) || is_object($arrayrib))
                        {   
                            foreach ($arrayrib as $valuerib) {
                                $rib=0;
                                $nomrib="";
                                if (is_array($demande) || is_object($demande))
                                {   
                                    
                                    foreach ($demande as $key => $value)
                                    {   
                                        if ($benef==$value->nomBeneficiairenonpseudo && $valuenumepatient==$value->numPatient && $valuerib==$value->ribnonpseudo) {
                                            $html.='
                                                    <tr style="height:100px !important;">
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                        '.$value->id.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->codeEtude.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomDemandeur.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->initialPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numCentre.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomBeneficiaire.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->typevisite.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->dateVisite.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->natureDepense.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->montant.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->rib.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->bic.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->pays.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->commentairePaiement.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->date_reelle_paiement.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->dateValidationLabo.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numFacture.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->commentaireLabo.'
                                                        </td>
                                                    </tr>';
                                                    $montant = $montant + floatval($value->montant);
                                                    $montantTotal = $montantTotal + floatval($value->montant);
                                                    $montantbenef=$montantbenef + floatval($value->montant);
                                                    $rib++;
                                                    $nomrib = $value->rib;
                                                    $nombenef=$value->nomBeneficiaire;
                                        }
                                    }
                                }
                                
                                if ($rib>0) {
                                
                                    $html.='
                                    <tr style="height:100px !important;">
                                        <td colspan="20" style="padding:10px !important;text-align: left;font-size:8px; color:black;background-color:rgb(218, 233, 247);border-bottom: 0.5px solid #ccc;">
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.trans('RIB').': '.$nomrib.'
                                        </td>
                                    </tr>';
                                }
                            }
                            if ($montant>0) {
                              
                                $html.='
                                <tr style="height:100px !important;">
                                    <td colspan="10" style="padding:10px !important;text-align: left;font-size:8px; color:black;background-color:rgb(177, 208, 240);border-bottom: 0.5px solid #ccc;">
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.trans('num_patient') .': '.$valuenumepatient.'
                                    </td>
                                    <td colspan="10" style="padding:10px !important;text-align: left;font-size:8px; color:black;background-color:rgb(177, 208, 240);border-bottom: 0.5px solid #ccc;">
                                    '.trans('amount_of_expense') .' '.$devise.': '.$montant .'
                                    </td>
                                </tr>';
                            }
                        }
                    }
                }
                $html.='
                         <tr style="height:100px !important;">
                             <td colspan="10" style="padding:10px !important;text-align: left;font-size:8px; color:black;background-color:darkmagenta;border-bottom: 0.5px solid #ccc;">
                             '.trans('beneficiaireAccolade') .': '.$nombenef.'
                             </td>
                             <td colspan="10" style="padding:10px !important;text-align: left;font-size:8px; color:black;background-color:darkmagenta;border-bottom: 0.5px solid #ccc;">
                             '.trans('amount_of_expense') .' '.$devise.': '.$montantbenef .'
                             </td>
                         </tr>';
            }
            $html.='
                            <tr style="height:100px !important;">
                                <td colspan="20" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                                
                                '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                                </td>
                            </tr>';
        }
        
        $html.= '</table>';

        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, true, true, false, '');
        
        //$pdf->writeHTMLCell(0,0,10,5,$html,0,1,0, false, '', false);

        // reset pointer to the last page
        $pdf->lastPage();
        
        $pdf->Output(dirname(__FILE__)."/../../export_accolade/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+        
    }else{
    
        redirect('users/login');
   
    }
     
}    
/**
 * Affiche et generer un fichier pdf contena les informations de l'Acollade
 * @author Bruce
 * @version 1.1.3
 */
public function extractXmlAccolade()
{   
    ini_set('default_charset', 'ISO-8859-1');
    $dateTime = new DateTime();
    $datenow=$dateTime->format('Y-m-d\TH:i:s');
    $datenow2=$dateTime->format('Y-m-d');
    $demande = array();
    $demande = json_decode($this->input->post('data'));
    $iddevise = json_decode($this->input->post('devise'));
    $beneficiaire = json_decode($this->input->post('beneficiaire'));
    $arraynumepatient = json_decode($this->input->post('arraynumepatient'));
    $arrayrib = json_decode($this->input->post('arrayrib'));
    $devise= $this->devise->getDeviseByIdobjet($iddevise);
    $nbrPaiement=0;
    $usersconect = $this->user->getRows(array('id' => $this->session->userdata('userId')));
    /*if (is_array($beneficiaire) || is_object($beneficiaire))
    {
        $nbrPaiement=count($beneficiaire); 
    }*/
    $date_execu = new DateTime();
    $date_execution=$date_execu->format('Y-m-d');
    $nomDebiteur='PHARMASPECIFIC CE'; 
    $codePostal='77420';
    $nomVilleDebiteur='Paris'; 
    $paysDebiteur='FR';
    $adressePostal='Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France';
    $ibanpharma='FR7617515000920800082220391';
    $banquepharma='CEPAFRPP751';
    $identification='PHARMASPECIFIC';
    
    $id_demande='NUMERO DE LA SOCIETE';
    $array_montant = array_column($demande, 'montant');
    $somme_paiement=array_sum($array_montant);
    $unwanted_array = array('Š'=>'S', 'š'=>'s', 'Ž'=>'Z', 'ž'=>'z', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
                            'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U',
                            'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c',
                            'è'=>'e', 'é'=>'e', 'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
                            'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'þ'=>'b', 'ÿ'=>'y','Ł'=>'L','&'=>'et','°'=>'o','_'=>' ');
    if ($this->session->userdata('isUserLoggedIn')) {
        $xmlName = "Reporting_xmlacollade".time().".xml" ;

        $directoryName = dirname(__FILE__) ."/../../export_accolade/xml/";
            
            //Check if the directory already exists.
        if(!is_dir($directoryName))
        {
            mkdir($directoryName, 0777,true);
        }
        
        $montantTot=0;
        $xmlcontenu="";
        $plsribparnumepa=false;
        $pasBic=false;
        $ribIncorrect=false;
        $etude= $this->etude->getEtudeByCodeobjet($demande[0]->codeEtude);
        $nomEtude=$etude->nomEtude;
        $devise=$etude->symbole;
        $country=$etude->symboleRib;
        $codeEtude=$etude->code;        
        $nbrRib = 0;        
        $demandepseudo = false;
        if ($etude) {
             $nbrRib = intVal($etude->nombreRib)+intVal(strlen($etude->symboleRib));
        }
        if (is_array($beneficiaire) || is_object($beneficiaire))
        {
            foreach ($beneficiaire as $benef) {
                
                
                if (is_array($arraynumepatient) || is_object($arraynumepatient))
                {   
                    foreach ($arraynumepatient as $valuenumepatient) {
                        $montant=0;
                        $rib="";
                        $numeroCentre="";
                        $numeroPatient="";
                        $numeroDemande="";
                        $paysPaiement=" ";
                        $villePaiement=" ";
                        $codepostalPaiement=" ";
                        $bicPaiement=" ";
                        $adressePaiement=" ";
                        $numeroFacture="";                        
                        $arrayNbrRib=array();
                        $arrayNbrBic=array();
                        $arrayNumCentre=array();
                        $arrayNumFacture=array();
                        if (is_array($arrayrib) || is_object($arrayrib))
                        {
                            foreach ($arrayrib as $valuerib) {
                                foreach ($demande as $key => $value) {
                                    
                                    if ($benef==$value->nomBeneficiaire && $valuenumepatient===$value->numPatient && $valuerib==$value->rib) {

                                        $demande_objet= $this->demande->getdemandeByIdobjet($value->id);
                                        $user = $this->user->getRows(array('id' => $demande_objet->id_user));
                                        $montant = $montant + floatval($value->montant);
                                        $montantTot = $montantTot + floatval($value->montant);
                                        array_push($arrayNumCentre,$demande_objet->noCentre);
                                        if (isset($demande_objet->numero_cheque) && $demande_objet->numero_cheque!="") {
                                            array_push($arrayNumFacture,$demande_objet->numero_cheque);
                                        }
                                        if ($demande_objet->paysPaiement) {
                                            //$paysPaiement=utf8_encode($demande_objet->paysPaiement);
                                            $paysPaiement = strtr( utf8_encode($demande_objet->paysPaiement), $unwanted_array );
                                        }
                                        if ($demande_objet->villePaiement) {
                                            $villePaiement=$demande_objet->villePaiement;
                                        }
                                        if ($demande_objet->codepostalPaiement) {
                                            $codepostalPaiement=$demande_objet->codepostalPaiement;
                                            $lengthcodepostal = strlen($codepostalPaiement);
                                            if ($lengthcodepostal >16) {
                                                $codepostalPaiement= substr($codepostalPaiement,0,12).'...';
                                            }
                                        }
                                        if ($demande_objet->bicPaiement){
                                            $bicPaiement=$demande_objet->bicPaiement;
                                        }
                                        if ($demande_objet->adressePaiement) {
                                                $adressePaiement = strtr( $demande_objet->adressePaiement, $unwanted_array );
                                                $adressePaiemen=preg_replace('/[^A-Za-z0-9\-]/', ' ', $adressePaiement);
                                                $adressePaiement =$adressePaiemen;
                                        }
                                        $rib =$value->rib;
                                        array_push($arrayNbrRib, $value->rib);
                                       
                                        if ($bicPaiement!=" ") {
                                            array_push($arrayNbrBic, $bicPaiement);
                                        }
                                        if($user['type_user']=="P"){
                                            $demandepseudo = true;
                                        }
                                        if ($user['type_user']=="C" && $demande_objet->typePaiement=="PATIENT") {
                                            $demandepseudo = true;
                                        }
                                    }
                                }
                            }
                        }
                        if(count($arrayNbrBic)<count($arrayNbrRib)){
                            $pasBic = true;
                        }
                        $nbrribuniq=array_unique($arrayNbrRib);
                        $arraynumecentreuniq=array_unique($arrayNumCentre);
                        $arraynumefactureuniq=array_unique($arrayNumFacture);
                       
                        foreach ($arraynumecentreuniq as $valuecentre){
                            if ($numeroCentre!="") {
                                $numeroCentre=$numeroCentre.'-'.$valuecentre;
                            }else{
                                $numeroCentre=$valuecentre;
                            }
                        }
                        foreach ($arraynumefactureuniq as $valuefacture){
                            if ($numeroFacture!="") {
                                $numeroFacture=$numeroFacture.' '.$valuefacture;
                            }else{
                                $numeroFacture=' FACT '.$valuefacture;
                            }
                        }
                        
                        if (count($nbrribuniq)>1) {
                            $plsribparnumepa=true;
                        }
                        foreach ($nbrribuniq as $valueru){
                            if (strlen($valueru)!= $nbrRib) {
                                $ribIncorrect = true;
                            }
                        }
                        if ($montant>0) {
                            $benefici=$benef;
                            if ($benef!='') {
                                $benefici = strtr($benef, $unwanted_array );
                            }
                            $nbrPaiement++;
                            $idInstr= $codeEtude.'/'.$benefici;
                            $idInstrfinal= substr($idInstr,0,35);
                            $idInstrend= $numeroCentre.'/'.$valuenumepatient.'/'.$codeEtude;
                            $idInstrendfinal= substr($idInstrend,0,35);
                            
                            $commentaire= $codeEtude.' C '.$numeroCentre.' P '.$valuenumepatient.$numeroFacture;
                            
                            if ($commentaire!='') {
                                $commentaire = strtr($commentaire, $unwanted_array );
                            }
                            $lengthcom = strlen($commentaire);
                            if ($lengthcom >140) {
                                $commentaire= substr($commentaire,0,136).'...';
                            }
                            $lengthaddres = strlen($adressePaiement);

                                if ($lengthaddres >70) {

                                $adressePaiement= substr($adressePaiement,0,66).'...';

                                }
                            $lengthbenef = strlen($benefici);
                            if ($lengthbenef >70) {
                                $benefici= substr($benefici,0,66).'...';
                            }
                            $xmlcontenu.='<CdtTrfTxInf>
                            <PmtId>
                                <InstrId>'.$idInstrfinal.'</InstrId>'.
                                '<EndToEndId>'.$idInstrendfinal.'</EndToEndId>
                            </PmtId>
                            <Amt>
                                <InstdAmt Ccy="'.$devise.'">'.$montant.'</InstdAmt>
                            </Amt>
                            <CdtrAgt>
                                <FinInstnId>
                                <BIC>'.$bicPaiement.'</BIC>
                                </FinInstnId>
                            </CdtrAgt>
                            <Cdtr>
                                <Nm>'.$benefici.'</Nm>
                                <PstlAdr>
                                <PstCd>'.$codepostalPaiement.'</PstCd>
                                <TwnNm>'.$paysPaiement.'</TwnNm>
                                <Ctry>'.$country.'</Ctry>
                                <AdrLine>'.$adressePaiement.'</AdrLine>
                                <AdrLine>'.$adressePaiement.'</AdrLine>
                                </PstlAdr>
                            </Cdtr>
                            <CdtrAcct>
                                <Id>
                                <IBAN>'.$rib.'</IBAN>
                                </Id>
                            </CdtrAcct>
                            <RmtInf>
                                <Ustrd>'.$commentaire.'</Ustrd>
                            </RmtInf>
                        </CdtTrfTxInf>';
                        }
                    }
                }
            }
        }
        $xml = '<Document xmlns="urn:iso:std:iso:20022:tech:xsd:pain.001.001.03" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
                    <CstmrCdtTrfInitn>
                        <GrpHdr>'.
                            '<MsgId>'.$identification.''.
                            '</MsgId>
                            <CreDtTm>'.
                            ''.$datenow.'</CreDtTm>'.
                            '<NbOfTxs>'.
                            ''.$nbrPaiement.'</NbOfTxs>'.
                            '<CtrlSum>'.$somme_paiement.''.
                            '</CtrlSum>'.
                            '<InitgPty>'.
                                '<Nm>Pharmaspecific</Nm>'.
                            '</InitgPty>'.
                            
                        '</GrpHdr>';
            $xml.='<PmtInf>'.
                        '<PmtInfId> PHARMASPECIFIC</PmtInfId>'.
                        '<PmtMtd>TRF</PmtMtd>'.
                        '<BtchBookg>false</BtchBookg>'.
                        '<NbOfTxs>'.$nbrPaiement.'</NbOfTxs>'.
                        '<CtrlSum>'.$somme_paiement.'</CtrlSum>'.
                        '<PmtTpInf>'.
                            '<SvcLvl>'.
                                '<Cd>SEPA</Cd>'.
                            '</SvcLvl>'.
                            '<CtgyPurp>'.
                                '<Cd>SUPP</Cd>'.
                            '</CtgyPurp>'.
                        '</PmtTpInf>'.
                        '<ReqdExctnDt>'.$date_execution.'</ReqdExctnDt>'.
                        '<Dbtr>'.
                            '<Nm>'.$nomDebiteur.'</Nm>'.
                            '<PstlAdr>'.
                                '<PstCd>'.$codePostal.'</PstCd>'.
                                '<TwnNm>'.$nomVilleDebiteur.'</TwnNm>'.
                                '<Ctry>'.$paysDebiteur.'</Ctry>'.
                                '<AdrLine>'.$adressePostal.'</AdrLine>'.
                                '<AdrLine>'.$adressePostal.' </AdrLine>'.
                            '</PstlAdr>'.
                        '</Dbtr>';
        $xml.='<DbtrAcct>
                    <Id>
                        <IBAN>'.$ibanpharma.'</IBAN>
                    </Id>
                    <Ccy>EUR</Ccy>
                </DbtrAcct>
                <DbtrAgt>
                    <FinInstnId>
                    <BIC>'.$banquepharma.'</BIC>
                    </FinInstnId>
                </DbtrAgt>
                <ChrgBr>SLEV</ChrgBr>';



        $xml.=$xmlcontenu;
        $xml .=     '</PmtInf>';
        $xml .=     '</CstmrCdtTrfInitn>';
        $xml .= '</Document>';

        
        

        //echo $xmlName;
        //echo $adressePaiement;
        if (in_array($usersconect["role"], ["administratorpseudo", "checkerpseudo", "validatorpseudo"])) {
            if ($demandepseudo==true) {
                $result=array(
                    'demandePseudo'=>true
                );
                echo json_encode($result);
            }else{
                
                if ($pasBic==true) {
                    if ($plsribparnumepa==true) {
                        
                        if ($ribIncorrect==true) {
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>true,
                                'statuspluRib'=>true,
                                'ribIncorrect'=>true,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }else{
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>true,
                                'statuspluRib'=>true,
                                'ribIncorrect'=>false,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }
                    }else{
                        if ($ribIncorrect==true) {
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>true,
                                'statuspluRib'=>false,
                                'ribIncorrect'=>true,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }else{
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>true,
                                'statuspluRib'=>false,
                                'ribIncorrect'=>false,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }
                    }
                }else{
                    
                    if ($plsribparnumepa==true) {
                        if ($ribIncorrect==true) {
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>false,
                                'statuspluRib'=>true,
                                'ribIncorrect'=>true,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }else{
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>false,
                                'statuspluRib'=>true,
                                'ribIncorrect'=>false,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }
                    }else{

                        if ($ribIncorrect==true) {
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>false,
                                'statuspasBic'=>false,
                                'statuspluRib'=>false,
                                'ribIncorrect'=>true,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }else{
                            
                            $sxe = new SimpleXMLElement($xml);
                            $dom = new DOMDocument('1,0');
                            $dom->preserveWhiteSpace = false;
                            $dom->formatOutput = true;
                            $dom->loadXML($sxe->asXML());
                            $dom->saveXML();

                            $dom->save(dirname(__FILE__) ."/../../export_accolade/xml/".$xmlName);
                            $result=array(
                                'demandePseudo'=>false,
                                'status'=>true,
                                'statuspasBic'=>false,
                                'statuspluRib'=>false,
                                'ribIncorrect'=>false,
                                'name'=>$xmlName
                            );
                            echo json_encode($result);
                        }
                    }
                }
            }
        }else{
            
            if ($pasBic==true) {
                if ($plsribparnumepa==true) {
                    
                    if ($ribIncorrect==true) {
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>true,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>false,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }
                }else{
                    if ($ribIncorrect==true) {
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>true,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>true,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>false,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }
                }
            }else{
                
                if ($plsribparnumepa==true) {
                    if ($ribIncorrect==true) {
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>true,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }else{
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>true,
                            'ribIncorrect'=>false,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }
                }else{

                    if ($ribIncorrect==true) {
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>false,
                            'statuspasBic'=>false,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>true,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }else{
                        
                        $sxe = new SimpleXMLElement($xml);
                        $dom = new DOMDocument('1,0');
                        $dom->preserveWhiteSpace = false;
                        $dom->formatOutput = true;
                        $dom->loadXML($sxe->asXML());
                        $dom->saveXML();

                        $dom->save(dirname(__FILE__) ."/../../export_accolade/xml/".$xmlName);
                        $result=array(
                            'demandePseudo'=>false,
                            'status'=>true,
                            'statuspasBic'=>false,
                            'statuspluRib'=>false,
                            'ribIncorrect'=>false,
                            'name'=>$xmlName
                        );
                        echo json_encode($result);
                    }
                }
            }
        }

        //============================================================+
        // END OF FILE
        //============================================================+
    }else{
    
        redirect('users/login');
   
    }
     
}
    /**
     * exporter dans un fichier excel toutes les demandes de la base
     * @author Smartellia
     * @version 1.0.0
     */
    function tous_les_demandes()
    {
        $this->load->library('excel');
        $object = new PHPExcel();

        $object->setActiveSheetIndex(0);
        // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
        $table_columns = array(
            trans('num_demand') ,
            trans('study') ,
            trans('demandeur') ,
            trans('patient') ,
            trans('initials') ,
            trans('num_patient') ,
            trans('num_center') ,
            trans('beneficiaire') ,
            trans('date_visit') ,
            trans('nature_of_expense') ,
            trans('amount')  . ' ' . '(' . trans('in_euros')  . ')',
            trans('status') ,
            trans('creation_date') ,
            trans('submission_date') ,
            trans('validation_date') ,
            trans('payement_date') ,
            trans('refund_date') ,
            trans('statut_date') ,
            trans('commentary')  . " Labo",
            trans('commentary')  . " " . trans('payer') 
        );
        $column = 0;

        foreach ($table_columns as $field) {
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column ++;
        }

        $excel_row = 2;
        $etude = 57;
        $datatofilter = array(
            'conditions' => array(
                'idetude' => $etude
            )
        );

        $demandes_data = $this->demande->getAllRows($datatofilter);

        foreach ($demandes_data as $dem) {
            $nature = trans($dem->nature) ;
            $nature_GESRP = $dem->nature_GESRP;
            if ($nature_GESRP != "") {
                $nature = utf8_encode($nature_GESRP) . " (GESRP) <br>" . $nature;
            }
            $statut = "";
            if ($dem->statut == 'CHECK_REQUEST')
                $statut = trans('CHECK_REQUEST') ;
            elseif ($dem->statut == 'NEW')
                $statut = trans('NEW');
            elseif ($dem->statut == 'CORRECTED')
                $statut = trans('CORRECTED') ;
            elseif ($dem->statut == 'CHECKED')
                $statut = trans('CHECKED') ;
            elseif ($dem->statut == 'VALIDATED_PS')
                $statut = trans('VALIDATED_PS') ;
            elseif ($dem->statut == 'PENDING_LABO')
                $statut = trans('PENDING_LABO') ;
            elseif ($dem->statut == 'VALIDATED_LABO')
                $statut = trans('VALIDATED_LABO') ;
            elseif ($dem->statut == 'PAID')
                $statut = trans('PAID') ;
            elseif ($dem->statut == 'REJECTED')
                $statut = trans('REJECTED') ;
            /* fiche 041 */
            elseif ($dem->statut == 'EN_ATTENT_VERIF')
                $statut = trans('EN_ATTENT_VERIF') ;
            elseif ($dem->statut == 'EN_ATTENT_VALID')
                $statut = trans('EN_ATTENT_VALID') ;

            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $dem->id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $dem->codeEtude);
            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $dem->nomDemandeur . ' ' . $dem->prenomDemandeur);
            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $dem->noPatient);
            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $dem->initialesPatient);
            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $dem->noCentre);
            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $dem->nomPaiement);
            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $dem->date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $nature);
            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $dem->cout);
            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $statut);
            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $dem->dateReception);
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $dem->date_envoi);
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $dem->date_valid_labo);
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $dem->date_paiement);
            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $dem->date_refus);
            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $dem->dateTreatment);
            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $dem->validatorLaboComment);
            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $dem->payerComment);
            $excel_row ++;
        }
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        $currentDateTime = date('Y-m-d');
        header('Content-Disposition: attachment; filename="Demandes_' . $etude . '_' . $currentDateTime . '.xls"');

        $object_writer->save('php://output');
    }

    /**
     * Traitement des demandes le tabelau de bord onglet "Nouvelle" pour les patient, prestataire , verificateur , validateur et adminstrateur
     * Affiche toutes les demandes  saisies par l'utlisateur connecté si ce dernier s'agit d'un utilisateur de type patient
     * Affiche toutes les demandes de statut "Nouvelle" si l'utilisateur connecté est de type pharmaspecific
     * Mettre à jours lestatu des  demandes en vérifiées ou réfusée avec envoi d'email de  notification si l'utilisateur connecté est de type pharmaspecific
     * Tracer le traitement de verification ou du refus dans l'audit trail si l'utilisateur connecté est de type pharmaspecific
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Nouvelle"
     * @author Elia
     * @version 1.1.3
     */
    public function new_demands($page = 1)
    {
        /* $this->_bulk_treat_demands("CHECKED", "", "dashboard"); */
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action = "";

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"];
                $id = $_POST["Iddemande"];
                $comment = $_POST["Idcomment"];
                $ListIddemande = $_POST["ListIddemande"];
            }
        }
        // echo "**ACTION **".$action;
        switch ($action) {
            case 'validate':

                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    //$detail_modif = "Statut <b>" . trans('NEW')  . " </b> " . trans('changeto')  . " <b> " . trans('CHECKED')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'NEW',
                            'newVal'=>'CHECKED'
                        ));

                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'prenom' => $users['username'],
                        'action' => 'CHECK_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        //'description' => $detail_modif,,
                        'detail_modif'   => json_encode($modifierCurrent),
                        'verificatorComment' => ""
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->verifyDemande1($id);
                }
                $status_msg = array(
                    "msg" => "|" . trans('msg_after_checked_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'refused':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $comment = $_POST["verificatorComment"];
                    $emailPaiement = $_POST["emailPaiement_" . $id];
                    //$detail_modif = trans('status')  . "<b>" . trans('CHECKED')  . "</b>" . trans('changeto')  . " <b>" . trans('refused')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'CHECKED',
                            'newVal'=>'REFUSED'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'prenom' => $users['username'],
                        'action' => 'REFUSE_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        //'description' => $detail_modif,,
                        'detail_modif'   => json_encode($modifierCurrent),
                        'verificatorComment' => $comment
                    );
                    $roler = $users['role'];
                    $nomr = $users['name'];
                    $this->demande->updateRefus($id, $roler, $nomr);
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeChecker($id, $resultNow, $comment);
                    // envoi mail de notification au patient quand la/les demande(s) est/sont refus�e(s)

                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject') ;

                    $sMsgNotification = utf8_encode(trans('hello') );
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                    $sMsgNotification .= "\r\n";
                    // suppression utf8_encode 28/07/2021
                    $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info') );

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                }

                $status_msg = array(
                    'msg' => '| ' . trans('msg_after_refused_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST['clicked_button_xls']) === "xls_val") {
                $this->export_data($_POST, 'Nouvelle');
            } else if (isset($_POST['clicked_button_xls']) === "pdf_val") {
                $this->pdf_export($_POST, 'Nouvelle');
            }
        }

        /* 1 : demande | 2 : statut | 3 : Active page */
        /* fiche 041 */
        if ($users['role'] == "patients") {
        $this->_show_results("new_demands", "NEW", "new", $page, '1');
        }else{
        $this->_show_results_attent("new_demands", array("statu1"=>"NEW","statu2"=>"EN_ATTENT_VERIF"), "new", $page, '1');
        }
    }

    /**
     * Traitement des demandes le tabelau de bord onglet "Nouvelle" pour les centres d'investigateur
     * Affiche toutes les demandes si l'utilisateur connecté est de type Patient ayant un role de centre d'investigation
     * Filtrer la liste des demandes affichées selon le critères de recherche et la page de paginnation en cours (La recherche s'effectue au niveau de la base de données)
     * Tracer le traitement de verification ou du refus dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Nouvelle"
     * @author Elia
     * @version 1.1.3
     */
    public function new_ci($page=1){ // onglet nouvelle pour le centre d'investigateur
        
        if ($this->session->userdata('isUserLoggedIn')) {//- Si l'utilisateur est connecté -//
            
            
            
            //- R�cup�rer tous les informations � propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
            $query ="";
            $soustotal = 0.00;
            $totalMontant= 0.00;
            $nbtotalpage= 0;
            $nbpage= 0;
            
            
            
            //Define $data['demandes'] whether a search query exists or not
            $query = "";
            
            if (isset($_POST) && !empty($_POST)  || isset($_GET) && !empty($_GET) ) {
                if (isset($_POST["myInput"])) {
                    $query = $this->input->post("myInput") ;
                    unset($_POST['myInput']);
                    
                    
                }elseif (isset($_GET["query"])) {
                    $query = $this->input->get("query") ;
                    unset($_GET['query']);
                    
                    
                }
                //  echo "query ==".$query;
                if ($query != "") {
                    $nbtotalpage = $this->demande->getAllSearchCentreI($query,'','','count',$users['id']);
                    $totalMontant = $this->demande->get_totalmontant_demands_ci($query,$users['id']);
                    if ($nbtotalpage < $this->limit_page){
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query,$page,$nbtotalpage,'',$users['id']);
                    }else{
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query,$page,$this->limit_page,'',$users['id']);
                    }
                }else{
                    //  echo "query vide= ".$query;
                    $datatoPage = array(
                        'conditions' => array(
                            'id_user' => $users['id']
                            
                            
                        ),
                        
                        'limit' =>$this->limit_page,
                        'start' =>$page
                    );
                    
                    
                    
                    $totalMontant = $this->demande->get_totalmontant_demands_for_patient_ci($users['id']);
                    $nbtotalpage = $this->demande->get_count_demands_for_patient_ci($users['id']);
                    $data["new_demands"] = $this->demande->getAllRows_ci($datatoPage);
                    
                }
                
            }else{
                // echo "query none==".$query;
                // echo "****page = ".$page;
                $datatoPage = array(
                    'conditions' => array(
                        'id_user' => $users['id']
                        
                    ),
                    
                    'limit' =>$this->limit_page,
                    'start' =>$page
                );
                $totalMontant = $this->demande->get_totalmontant_demands_for_patient_ci($users['id']);
                $nbtotalpage = $this->demande->get_count_demands_for_patient_ci($users['id']);
                $data["new_demands"] = $this->demande->getAllRows_ci($datatoPage);
            }
            
            $data["active_page"] = "new";
            if ($this->limit_page > 0){
                $nbpage =ceil($nbtotalpage/$this->limit_page);
            }
            $fin =$page*$this->limit_page;
            if($nbtotalpage < $page*$this->limit_page){
                $fin = $nbtotalpage;
            }
            
            $data['InfoPage']  = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,
                
                'debut' => (($page-1)*$nbtotalpage)+1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
                
            );
            
            $this->load->view('dashboard/newci', $data);
            
        } else {
            redirect('users/login');
        }
        
    }
    /**
     * Traitement des demandes le tabelau de bord onglet "Nouvelle" pour les centres d'investigateur
     * Affiche toutes les demandes si l'utilisateur connecté est de type Patient ayant un role de centre d'investigation
     * Filtrer la liste des demandes affichées selon le critères de recherche et la page de paginnation en cours (La recherche s'effectue au niveau de la base de données)
     * Tracer le traitement de verification ou du refus dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Nouvelle"
     * @author Elia
     * @version 1.1.3
     */
    public function new_ci_CENTRE($page = 1)
    { // onglet nouvelle pour le centre d'investigateur
        if ($this->session->userdata('isUserLoggedIn')) { // - Si l'utilisateur est connectÃ© -//

            // - Récupérer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $users;
            $query = "";
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;
            $datatoPage = array(); // ajout par Lalaina
            $page = 1; // ajout par Lalaina
            $fin = 0; // ajout par Lalaina
                      // Define $data['demandes'] whether a search query exists or not
            $query = "";
            //filtre par noCentre du CI connect� 30082021
            //$listCentre = $this->cinvestigation->getCentreinvestBynoCentre($users['id']);
            $listCentre = $this->demande->getBynoCentre($users['id']);
            $data['allcentre'] = $listCentre;
            $list = array();
            foreach ($listCentre as $InfoCentre) {
                $list[] = $InfoCentre['noCentre'];
            }

            if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                if (isset($_POST["myInput"])) {
                    $query = $this->input->post("myInput");
                    unset($_POST['myInput']);
                } elseif (isset($_GET["query"])) {
                    $query = $this->input->get("query");
                    unset($_GET['query']);
                }
                // echo "query ==".$query;
                if ($query != "") {
                    $nbtotalpage = $this->demande->getAllSearchCentreI($query, '', '', 'count', $list);
                    $totalMontant = $this->demande->get_totalmontant_demands_ci($query, $list);
                    if ($nbtotalpage < $this->limit_page) {
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query, $page, $nbtotalpage, '', $list);
                    } else {
                        $data["new_demands"] = $this->demande->getAllSearchCentreI($query, $page, $this->limit_page, '', $list);
                    }
                } else {
                    // echo "query vide= ".$query;
                    if (count($list) == 0) {
                        $data["new_demands"] = array();
                    } else {

                        $datatoPage = array(
                            'conditions' => array(
                                'noCentre' => $list
                            ),

                            'limit' => $this->limit_page,
                            'start' => $page
                        );

                        $totalMontant = $this->demande->get_totalmontant_demands_ci($query, $list);
                        // $totalMontant = $this->demande->get_totalmontant_demands_for_ci($list);
                        // $nbtotalpage = $this->demande->get_count_demands_for_ci($list);
                        $nbtotalpage = $this->demande->getAllSearchCentreI($query, '', '', 'count', $list);
                        $data["new_demands"] = $this->demande->getAllRowsIn($list);
                    }
                }
            } else {
                if (count($list) == 0) {
                    $data["new_demands"] = array();
                } else {
                    $datatoPage = array(
                        'conditions' => array(
                            'noCentre' => $list
                        ),

                        'limit' => $this->limit_page,
                        'start' => $page
                    );
                    $totalMontant = $this->demande->get_totalmontant_demands_ci($query, $list);
                    // $totalMontant = $this->demande->get_totalmontant_demands_for_ci($list);
                    // $nbtotalpage = $this->demande->get_count_demands_for_ci($list);
                    $nbtotalpage = $this->demande->getAllSearchCentreI($query, '', '', 'count', $list);
                    $data["new_demands"] = $this->demande->getAllRowsIn($list);
                }
            }

            $data["active_page"] = "new";
            if ($this->limit_page > 0) {
                $nbpage = ceil($nbtotalpage / $this->limit_page);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $this->limit_page) {
                $fin = $nbtotalpage;
            }

            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $nbtotalpage) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
            );

            $this->load->view('dashboard/newci', $data);
        } else {
            redirect('users/login');
        }
    }

    /**
     * Traitement des demandes le tabelau de bord onglet "Liste des vérifiées"
     * Affiche toutes les demandes en statut "vérifié" pour les utilisatuers connectés de type Pharmaspecific
     * Mettre à jours le statut des demandes en vérifiées ou réfusée avec envoi d'email de  notification
     * Tracer le traitement de verification ou du refus dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Nouvelle"
     * @author Elia - Lalaina
     * @version 1.1.3
     */
    public function checked($page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action = "";

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"];
                $id = $_POST["Iddemande"];
                $comment = $_POST["Idcomment"];
                $ListIddemande = $_POST["ListIddemande"];
            }
        }
        // echo "**ACTION **".$action;
        switch ($action) {
            case 'validate':

                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    // $this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
                    // $detail_modif = "Statut <b>" .trans('pend_valid_labo'). "</b>" .trans('changeto'). "<b>" .trans('VALIDATED_LABO'). "</b><br>";
                    //$detail_modif = "Statut <b>" . trans('CHECKED')  . " </b> " . trans('changeto')  . " <b> " . trans('VALIDATED_PS')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'CHECKED',
                            'newVal'=>'VALIDATED_PS'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'VALIDATE_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => "",
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->validateDemande1($id);
                }
                $status_msg = array(
                    "msg" => "|" . trans('msg_after_validate_tosend-tolab_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'refused':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $comment = $_POST["validatorComment"];
                    $emailPaiement = $_POST["emailPaiement_" . $id];
                    //$detail_modif = trans('status')  . "<b>" . trans('CHECKED')  . "</b>" . trans('changeto')  . " <b>" . trans('refused')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'CHECKED',
                            'newVal'=>'REFUSED'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_CHECKED_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => $comment,
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $roler = $users['role'];
                    $nomr = $users['name'];
                    $this->demande->updateRefus($id, $roler, $nomr);
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeValidator($id, $resultNow, $comment);
                    // envoi mail de notification au patient quand la/les demande(s) est/sont refus�e(s)

                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject') ;

                    $sMsgNotification = utf8_encode(trans('hello') );
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                    $sMsgNotification .= "\r\n";
                    // suppression utf8_encode 30/07/2021
                    $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info') );

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                }

                $status_msg = array(
                    'msg' => '| ' . trans('msg_after_refused_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }

        $this->_bulk_treat_demands("VALIDATED_PS", "", "dashboard/checked");

        if (isset($_POST) && ! empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'VÃ©rifiÃ©e');
                var_dump($_POST);
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'VÃ©rifiÃ©e');
            }
        }

        /* fiche 041 */
        //$this->_show_results("checked_demands", "CHECKED", "checked", $page, '1');
        $this->_show_results_attent("checked_demands", array("statu1"=>"CHECKED","statu2"=>"EN_ATTENT_VALID"), "checked", $page, '1');
    }

    /**
     * Traitement des demandes le tabelau de bord onglet "Envoyer au labo"
     * Affiche toutes les demandes en statut "validée" pour les utilisatuers connectés de type Pharamspecific 
     * Mettre à jours le statut des demandes en validée ou réfusée avec envoi d'email de  notification
     * Tracer le traitement de validation ou du refus dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Nouvelle"
     * @author Elia - Lalaina
     * @version 1.1.3
     */
    public function validated_ps($page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action = "";

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"];
                $id = $_POST["Iddemande"];
                $comment = $_POST["Idcomment"];
                $ListIddemande = $_POST["ListIddemande"];
            }
        }

        switch ($action) {
            case 'send':

                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $this->checkDemandStatus($id, "VALIDATED_PS");
                    //$detail_modif = "Statut <b>" . trans('VALIDATED_PS')  . "</b>" . trans('changeto')  . "<b>" . trans('pend_valid_labo')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'VALIDATED_PS',
                            'newVal'=>'pend_valid_labo'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'prenom' => $users['username'],
                        'action' => 'SEND_LABO_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->sendToLabo($id, $resultNow);

                }
                break;

            case 'refused':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    // $comment1 = $_POST["validatorComment"];
                    $comment = $_POST["raisonRefus_" . $id];
                    /* decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021 */
                    $emailPaiement = $_POST["emailPaiement_" . $id];
                    // $comment = $comment1 . $comment2;
                    //$detail_modif = "Statut  <b>" . trans('VALIDATED_PS')  . "</b>" . trans('changeto')  . "<b>" . trans('REJECTED')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'VALIDATED_PS',
                            'newVal'=>'REJECTED'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_AFTER_CHECKED_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => $comment,
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $roler = $users['role'];
                    $nomr = $users['name'];
                    $this->demande->updateRefus($id, $roler, $nomr);
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeValidator($id, $resultNow, $comment);
                    // envoie email automatique a ajouter des que $comment est renseign? // A FAIRE
                    // decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021
                    // envoi mail de notification au patient quand la/les demande(s) est/sont refus�e(s)
                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject') ;

                    $sMsgNotification = utf8_encode(trans('hello') );
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                    $sMsgNotification .= "\r\n";
                    // suppression utf8_encode 30/07/2021
                    $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info') );

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                }
                // envoi mail de notification au patient : email du paiement de la demande refus?e
                // decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021
                $sDestinataire = $this->input->post('emailPaiement');
                $sExpediteur = $this->config->item('from_email');
                $SujetMail = trans('mail_subject') ;

                $sMsgNotification = utf8_encode(trans('hello') );
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                $sMsgNotification .= "\r\n";
                // modifier $_POST['validatorComment'] en $comment 28/07/2021
                // suppression utf8_encode 30/07/2021
                $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                $sMsgNotification .= "\r\n";

                $sMsgNotification .= utf8_encode(trans('more_info') );

                $sMsgNotification .= "\r\n";
                $lien_confirm = "https://remboursement.pharmaspecific.com/";
                $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                $status_msg = array(
                    'msg' => '| ' . trans('msg_after_refused_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);

                break;
        }

        $this->_bulk_treat_demands("PENDING_LABO", "", "dashboard/validated_ps");

        if (isset($_POST) && ! empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'A envoyer au labo');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'A envoyer au labo');
            }
        }

        // definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $users["role"] === "administratorpseudo" || $users["role"] === "checkerpseudo" || $users["role"] === "validatorpseudo";

        $this->_show_results("validated_ps_demands", "VALIDATED_PS", "validated_ps", $page, '1');
    }

    /**
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "En attente validation labo"
     * @author Elia - Lalaina
     * Traitement des demandes le tabelau de bord onglet "En attente validation labo"
     * Affiche toutes les demandes en statut "envoyé en labo" pour les utilisatuers connectés de type Pharamspecific et de type laboratoire
     * Mettre à jours le statut des demandes en validé ou en mise en attente par le laboratoire  ou réfusée avec envoi d'email de  notification
     * Tracer le traitement d'envoi au labo ou mise en attente du laboratoireou  du refus dans l'audit trail
     * @version 1.1.3
     */
    public function pending_labo($page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        //version 1.1.4B 057 Bruce
        $id_etude =0;
        $etudes=$this->etude->etudesByDemandeforEnAttente();
        if($etudes){
            $id_etude = $etudes[0]['id'];
        }
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action = "";

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"];
                $id = $_POST["Iddemande"];
                $comment = $_POST["Idcomment"];
                $ListIddemande = $_POST["ListIddemande"];
            }
            if (isset($_POST["id_etude"])) {
                $id_etude = $_POST["id_etude"];
            }
        }
        // echo "**ACTION **".$action;
        switch ($action) {
            case 'send':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }

                $idDemande = explode(",", $ListIddemande);
                // echo 'liste =='. $ListIddemande;
                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;

                    $commentforLabo = $_POST["forLaboComment_" . $id];
                    // $this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
                    $detail_modif = "<b>" . trans('commentary_for_labo')  . "</b>" . trans('changeto')  . "<b>" . $commentforLabo . "</b><br>";
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'FOR_LABO_COMMENT',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'description' => $detail_modif
                    );

                    $this->Audittrail->insertData($datas);
                    $this->demande->pendingDemandeforLaboComment($id, $commentforLabo);

                    // Mise � jour des historique de relance

                    //$datarelance = $this->demande->getById($id);
                    $etude = $this->etude->getById($id_etude);

                    $responsablelabo = $etude->laboEmail;
                    $date = new DateTime('now');
                    $resultNow = $date->format('Y-m-d H:i:s');
                    $data_histo = array(
                        "id_demande" => $id,
                        "date_relance" => $resultNow
                    );

                    $this->historiqueRelance->insertData($data_histo);
                }
                // Envoyer un email au labo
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

                $message = trans('hello') ;
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= trans('mail_notification_relance') ;
                $message .= "\r\n";
                $message .= $ListIddemande;
                $message .= "\r\n";
                $message .= "\r\n";
		        $message .= trans('mail_inscription4');
 
                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                $this->email->to($responsablelabo);
		        $this->email->cc('remboursementpatient@pharmaspecific.fr', 'Webmaster Pharmaspecific');
                $this->email->subject($etude->code . " : " . trans('sujet_notification_relance') );
                $this->email->message($message);

                if (! $this->email->send()) {
                    $status_msg = array(
                        'msg' => trans('echec_mail')  . $this->email->print_debugger()
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                } else {
                    $status_msg = array(
                        "msg" => "|" . trans('msg_relancer_request')  . "|" . trans('msg_tosend-tolab_comment') 
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
                $this->email->clear();
                redirect("dashboard/pending_labo");
                break;
            case 'validate':

                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }

                $idDemande = explode(",", $ListIddemande);
                // echo 'liste =='. $ListIddemande;
                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $comment = $_POST["validatorLaboComment_" . $id];

                    //$detail_modif = "Statut <b>" . trans('pend_valid_labo')  . "</b>" . trans('changeto')  . "<b>" . trans('VALIDATED_LABO')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'pend_valid_labo',
                            'newVal'=>'VALIDATED_LABO'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'VALIDATE_LABO_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorLaboComment' => $comment,

                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );

                    $this->Audittrail->insertData($datas);
                    $this->demande->validateDemandeLabo($id, $resultNow, $comment, 'VALIDATE_LABO_REQUEST');
                }
                $status_msg = array(
                    "msg" => "|" . trans('msg_after_validate_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
            case 'pending':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $comment = $_POST["validatorLaboComment_" . $id];
                    // $this->demande->pendingDemandeLabo($id, $validatorLaboComment, $laboStatus)
                    //$detail_modif = "Statut <b>" . trans('sent_tolab')  . "</b>" . trans('changeto')  . "<b>" . trans('with_waiting')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'sent_tolab',
                            'newVal'=>'with_waiting'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'WAITING_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorLaboComment' => $comment,
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );

                    $this->Audittrail->insertData($datas);
                    $this->demande->pendingDemandeLabo($id, $comment, 'WAITING_REQUEST');
                }

                // Envoyer un email au labo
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

                $message = utf8_encode(trans('hello') );
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode("Ce mail notifie qu'il y a une mise en attente de validation sur la ou les demandes suivante(s) :");
                $message .= "\r\n";
                $message .= $ListIddemande;
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription4') );

                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                $this->email->to('remboursementpatient@pharmaspecific.fr');
                $this->email->subject('Mise en attente de la validation remboursement');
                $this->email->message($message);

                if (! $this->email->send()) {
                    $status_msg = array(
                        'msg' => trans('echec_mail')  . $this->email->print_debugger()
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                } else {
                    $status_msg = array(
                        "msg" => "|" . trans('msg_after_pending_request') 
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
                $this->email->clear();

                break;

            case 'refused':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $comment = $_POST["validatorLaboComment_" . $id];
                    $emailPaiement = $_POST["emailPaiement_" . $id];
                    //$detail_modif = "Statut  <b>" . trans('pend_valid_labo')  . "</b>" . trans('changeto')  . "<b>" . trans('REJECTED')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'pend_valid_labo',
                            'newVal'=>'REJECTED'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_LABO_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorLaboComment' => $comment,
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $roleRefus = $users['role'];
                    $nomRefus = $users['name'];
                    $this->demande->updateRefus($id, $roleRefus, $nomRefus);

                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeLabo($id, $resultNow, $comment);

                    // envoi mail de notification au patient : email du paiement de la demande refus�e

                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject') ;

                    /* fiche 107 */

                    $sMsgNotification = trans('hello');
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= str_replace("%s", $id, trans('mail_notification_refus1'));
                    // Specifie dans le mail ce qui a refus� la demande: labo ou Pharmaspecific
                    $quiARefuse = "Pharmaspecific";
                    switch ($roleRefus) {

                        case 'administrator':
                            $quiARefuse = "PHARMASPECIFIC";
                            break;
                        case 'checker':
                            $quiARefuse = "PHARMASPECIFIC";
                            break;

                        case 'validator':
                            $quiARefuse = "PHARMASPECIFIC";
                            break;

                        case 'labo':
                            $quiARefuse = "Labo";
                            break;
                    }
                    $sMsgNotification .= str_replace("%s", $quiARefuse, trans('mail_notification_refus2'));

                    // suppression  30/07/2021
                    //$sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3'));
                    /* fiche 107 */
                    if($users['role'] == 'administrator'){
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3'));
                    }
                    /* fiche 107 */
                    
                    
                    
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info') );

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                }
                $status_msg = array(
                    'msg' => '| ' . trans('msg_after_refused_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);
                break;
        }

        // redirect("dashboard/pending_labo");

        $this->_bulk_treat_demands("VALIDATED_LABO", "PENDING_LABO", "REJECTED", "dashboard/pending_labo");
        if (isset($_POST) && ! empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'VÃ©rifiÃ©e par PHARMASPECIFIC');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'VÃ©rifiÃ©e par PHARMASPECIFIC');
            }
        }
        //Traitement demande v1.1.4B 057 Bruce
        $this->_show_results_pending_labo("pending_labo_demands", "PENDING_LABO", "pending_labo", $page, '1',$etudes,$id_etude);
    }

    /**
     * Traitement d'annulation d'une validation client des demandes sur le tabelau de bord onglet "Validée par Labo"
     * Mettre à jour le statut des demandes en "En attente de validation pour annuler la validation faite
     * Seul l'administrateur et le laboratoire concerné par la demande  pourra annule la validation client
     * Tracer le traitement d'annulaton de la validation dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $id : L'identitifiant de la demande annuler
     * @return l'affichage du tableau de bord onglet "En attente validation labo" après traitement d'annulation de validation client
     * @author Elia
     * @version 1.1.3
     */
    
    public function annuler_validation($id = 0, $page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');

        $comment = "Annulation de la validation du labo";
        //$detail_modif = "Statut <b>" . trans('VALIDATED_LABO')  . "</b>" . trans('changeto')  . "<b>" . trans('pend_valid_labo')  . "</b><br>";
        $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'VALIDATED_LABO',
                            'newVal'=>'pend_valid_labo'
                        ));
        $datas = array(
            'id_user' => $users['id'],
            'id_demande' => $id,
            'mail' => $users['email'],
            'pseudo' => $users['name'],
            'action' => 'WAITING_REQUEST',
            'date_modif' => $resultNow,
            'role' => $users['role'],
            'ip' => $this->getClientIpServer(),
            'validatorLaboComment' => $comment,
            //'description' => $detail_modif
            'detail_modif'   => json_encode($modifierCurrent)
        );

        $this->Audittrail->insertData($datas);
        $this->demande->pendingDemandeLabo($id, $comment, 'WAITING_REQUEST');
        $this->_show_results("pending_labo_demands", "PENDING_LABO", "pending_labo", $page, '1');
    }

    /**
     * Traitement d'annulation d'un refus client des demandes sur le tabelau de bord onglet "Refusée"
     * Mettre à jour le statut des demandes en "En attente de validation pour annuler le refus faite
     * Seul l'administrateur et le laboratoire concerné par la demande  pourrale reufs du client
     * Tracer le traitement d'annulaton de la validation dans l'audit trail
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $id : L'identitifiant de la demande annuler
     * @return l'affichage du tableau de bord onglet "En attente validation labo" après traitement d'annulation de refus client
     * @author Elia
     * @version 1.1.3
     */

    public function annuler_refus($id = 0, $page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');

        $comment = "Annulation du refus du labo";
        //$detail_modif = "Statut <b>" . trans('REJECTED')  . "</b>" . trans('changeto')  . "<b>" . trans('pend_valid_labo')  . "</b><br>";
        $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'REJECTED',
                            'newVal'=>'pend_valid_labo'
                        ));
        $datas = array(
            'id_user' => $users['id'],
            'id_demande' => $id,
            'mail' => $users['email'],
            'pseudo' => $users['name'],
            'action' => 'WAITING_REQUEST',
            'date_modif' => $resultNow,
            'role' => $users['role'],
            'ip' => $this->getClientIpServer(),
            'validatorLaboComment' => $comment,
            //'description' => $detail_modif
            'detail_modif'   => json_encode($modifierCurrent)
        );

        $this->Audittrail->insertData($datas);
        $this->demande->pendingDemandeLabo($id, $comment, 'WAITING_REQUEST');
        $this->_show_results("pending_labo_demands", "PENDING_LABO", "pending_labo", $page, '1');
    }  

    /**
     * Affiche toutes les demandes  en status "Remboursée" pour les utlisateurs de Pharmaspecific
     * Affiche toutes les demandes "Remboursée" concernées par le laboratoire
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Remboursé"
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function paid($page = 1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            )); // @Mahery 109
            $data['user'] = $user; // @Mahery 109
            $status = "PAID";
            $data["active_page"] = "paid";
            $query = "";
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;
            
            /**
             * ********************INTERFACE LABO*******************************
             */
            if ($data['user']['role'] == 'labo') { // si labo est connect�

                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $data["etudes"]=$etudeId;
                $etude_Encours=0;
                if (count($etudeId)!=0) {                    
                    $etude_Encours=$data["etudes"][0]['id']; 
                }
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                $etude = $this->etude->checkEtudeByMailEtude($data['user']['email'],$etude_Encours);
                $listIdEtude=[];
                if (count($etude)!=0) {                            
                    $listIdEtude[0]=$etude_Encours;
                }
                $listId = array();
                foreach ($etudeId as $valId) {
                    $listId[] = $valId['id'];
                    // echo "id etude ====".$valId['id'];
                }
                $query = "";
                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        $page = 1;
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo_with_invalide_statu($listId, $status, $query,'PAIEMENT_INVALIDE');
                    $nbtotalpage = $this->demande->get_count_demands_search_labo_with_invalide_statu($listId, $status, $query,'PAIEMENT_INVALIDE');
                    if ($query != "") {
                        $data['paid_demands'] = $this->demande->getSearchLabo_with_invalide_statu($listId, $query, $status, $page, $this->limit_page,'PAIEMENT_INVALIDE');
                    } else {
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo_with_invalide_statu($listIdEtude, $status, $query,'PAIEMENT_INVALIDE');
                        $nbtotalpage = $this->demande->get_count_demands_search_labo_with_invalide_statu($listIdEtude, $status, $query,'PAIEMENT_INVALIDE');
                        $demandeInfo2 = $this->_gather_results_for_labo_with_invalide_statuEtude("paid_demands", $status, $data['user']['email'], $page,'PAIEMENT_INVALIDE',$etude_Encours);
                        $data["paid_demands"] = $demandeInfo2;
                    }
                } else {
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo_with_invalide_statu($listIdEtude, $status, $query,'PAIEMENT_INVALIDE');
                    $nbtotalpage = $this->demande->get_count_demands_search_labo_with_invalide_statu($listIdEtude, $status, $query,'PAIEMENT_INVALIDE');
                    $demandeInfo2 = $this->_gather_results_for_labo_with_invalide_statuEtude("all_the_demands", $status, $data['user']['email'], $page,'PAIEMENT_INVALIDE',$etude_Encours);
                    $data["paid_demands"] = $demandeInfo2;
                }
            } // fin labo
            /**
             * *********************FIN LABO***************************************
             */
            else {
                $data["etudes"] = $this->etude->getAllEtudes();
                $etude_Encours=$data["etudes"][0]['id'];
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                // Define $data['demandes'] whether a search query exists or not
                $query = "";
                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                    }

                    if ($query != "") {
                        $totalMontant = $this->demande->get_totalmontant_demands_search_statut_with_invalide_statu($query, "PAID",'PAIEMENT_INVALIDE');
                        $nbtotalpage = $this->demande->get_count_demands_search_statut_with_invalide_statu($query, "PAID",'PAIEMENT_INVALIDE');
                        if ($nbtotalpage < $this->limit_page) {

                            $data['paid_demands'] = $this->demande->getSearch_with_invalide_statu("PAID", $query, $page, $nbtotalpage,'PAIEMENT_INVALIDE');
                        } else {

                            $data['paid_demands'] = $this->demande->getSearch_with_invalide_statu("PAID", $query, $page, $this->limit_page,'PAIEMENT_INVALIDE');
                        }
                    } else {
                        $datatofilter = array(

                            'conditions' => array(
                                'statut' => $status
                            ),
                            'limit' => $this->limit_page,
                            'start' => $page
                        );
                        /*$totalMontant = $this->demande->get_totalmontant_demands_for_statut_with_invalide_statu($status,'PAIEMENT_INVALIDE');
                        $nbtotalpage = $this->demande->get_count_demands_for_statut_with_invalide_statu($status,'PAIEMENT_INVALIDE');
                        $data['paid_demands'] = $this->demande->getRows_with_invalide_statu($datatofilter,'PAIEMENT_INVALIDE');*/
                        $totalMontant = $this->demande->get_totalmontant_demands_for_statut_with_invalide_statuEtude($status,'PAIEMENT_INVALIDE',$etude_Encours);
                        $nbtotalpage = $this->demande->get_count_demands_for_statut_with_invalide_statuEtude($status,'PAIEMENT_INVALIDE',$etude_Encours);
                        $data['paid_demands'] = $this->demande->getRows_with_invalide_statuEtude($datatofilter,'PAIEMENT_INVALIDE',$etude_Encours);

                        // $this->_show_results("paid_demands", "PAID", "paid",$page,'0');
                    }
                } else {
                    $datatofilter = array(

                        'conditions' => array(
                            'statut' => $status
                        ),
                        'limit' => $this->limit_page,
                        'start' => $page
                    );
                    /*$totalMontant = $this->demande->get_totalmontant_demands_for_statut_with_invalide_statu($status,'PAIEMENT_INVALIDE');
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_with_invalide_statu($status,'PAIEMENT_INVALIDE');
                    $data['paid_demands'] = $this->demande->getRows_with_invalide_statu($datatofilter,'PAIEMENT_INVALIDE');*/
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut_with_invalide_statuEtude($status,'PAIEMENT_INVALIDE',$etude_Encours);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_with_invalide_statuEtude($status,'PAIEMENT_INVALIDE',$etude_Encours);
                    $data['paid_demands'] = $this->demande->getRows_with_invalide_statuEtude($datatofilter,'PAIEMENT_INVALIDE',$etude_Encours);
                }
            }

            if ($this->limit_page > 0) {
                $nbpage = ceil($nbtotalpage / $this->limit_page);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $this->limit_page) {
                $fin = $nbtotalpage;
            }

            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $nbtotalpage) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
            );

            // definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
            $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";

            $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized; // @Mahery 109
			$data["etude_Encours"] = $etude_Encours;

            $this->load->view('dashboard/paid', $data);
        } else {
            redirect('users/login');
        }
    }

    /**
     * Affiche toutes les demandes  en status "Refusée" pour les utlisateurs de Pharmaspecific
     * Affiche toutes les demandes "Refusée" concernées par le laboratoire
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Refusée"
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function rejected($page = 1)
    {
        $this->_show_results("rejected_demands", "REJECTED", "rejected", $page, '1');
    }
    /**
     * Exporte dans un fichier excel toutes les demandes selon le status en paramétre d'entrée 
     * @param number $data : les données a exporter
     * @param number $status : le satut de la demandev
     * @return l'affichage dans un excel les donnée en paramétre d'entrée
     * @author Smartellia
     * @version 1.0
     */
    public function export_data($data, $status)
    {
        if (isset($data['checkbox'])) {

            $dataDemande = $this->demande->getByMultipleId($data['checkbox']);

            $fileName = 'Reporting-' . time() . '.xls';
            $this->load->library('excel');
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Etude');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Initiales');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'NÂ° Patient');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'NÂ° Centre');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Patient');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Date de la viste');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Nature de la dÃ©pense');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Adresse');
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Montant (en euros TTC)');
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Statut');

            if ($status === "Nouvelle") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de crÃ©ation');
            } else if ($status === "VÃ©rifiÃ©e") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de vÃ©rification');
            } else if ($status === "A envoyer au labo") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de validation');
            } else if ($status === "ValidÃ©e par le LABO") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de validation labo');
            } else if ($status === "Vérifiée par PHARMASPECIFIC") {
                $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date de rÃ©ception');
                $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Date de soumission au client');
            }

            // width
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('A')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('B')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('C')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('D')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('E')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('F')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('G')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('H')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('I')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('J')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('K')
                ->setAutoSize(true);
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension('L')
                ->setAutoSize(true);
            $rowCount = 2;
            foreach ($dataDemande as $val) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $val->codeEtude);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $val->initialesPatient);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $val->noPatient);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $val->noCentre);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $val->nom . "  " . $val->prenom);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $val->date);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $val->nature);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, ! empty($val->adressePatient) ? $val->adressePatient : $val->adresseTier);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $val->cout);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $status);
                if ($status === "Nouvelle") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateTreatment);
                } else if ($status === "VÃ©rifiÃ©e") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "A envoyer au labo") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "ValidÃ©e par le LABO") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                } else if ($status === "VÃ©rifiÃ©e par PHARMASPECIFIC") {
                    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $val->dateReception);
                    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $val->dateTreatment);
                }

                $rowCount ++;
            }
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, "TOTAL");
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, "=SUM(I2:I" . ($rowCount - 1) . ")");

            $objPHPExcel->getActiveSheet()
                ->getStyle('H' . $rowCount)
                ->getFont()
                ->setBold(true);
            $objPHPExcel->getActiveSheet()
                ->getStyle('I' . $rowCount)
                ->getFont()
                ->setBold(true);

            $objPHPExcel->getActiveSheet()->setAutoFilter('A1:L1');

            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
            $objWriter->setPreCalculateFormulas(true);
            $objWriter->save($fileName);
            header("Content-Type: application/vnd.ms-excel");

            redirect(site_url() . $fileName);
        }
    }

    /**
     * Exporte dans un fichier pdf toutes les demandes selon le status en paramétre d'entrée 
     * @param $data :le données a exporter 
     * @param $status : le satut de la demande
     * @return l'affichage dans un pdf les donnée en paramétre d'entrée
     * @author Smartellia
     * @version 1.0
     */
    public function pdf_export($data, $status)
    {
        if (isset($data['checkbox'])) {
            $datas['allDemandes'] = $this->demande->getByMultipleId($data['checkbox']);
            $datas['status'] = $status;
            $this->load->helper('pdf_helper');
            $this->load->view('patients/contentpdf', $datas);
        }
    }
    
    
    /**
     * Affiche toutes les demandes  pour les utlisateurs de Pharmaspecific
     * Affiche toutes les demandes concernées par le laboratoire
     * Filtrer la liste des demandes affichées selon le critères de recherche et la page de paginnation en cours (La recherche s'effectue au niveau de la base de données)
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "Toutes"
     * @author Elia, Bruce
     * @version 1.1.3
     */
    public function demands($page = 1)
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $data['user'] = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            // exporter tous_les_demandes()
            if (isset($_POST) && ! empty($_POST)) {
                if (isset($_POST["Idstatut"])) {
                    if ($_POST["Idstatut"] == 'export') {
                        $this->tous_les_demandes();
                    }
                }
            }

            $query = "";
            $searchGeneral=false;
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;

            /**
             * ********************INTERFACE LABO*******************************
             */
            if ($data['user']['role'] == 'labo') { // si labo est connect�
                $status = "";
                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                $data["etudes"]=$etudeId;
                $etude_Encours=0;
                if (count($etudeId)!=0) {
                    $etude_Encours=$data["etudes"][0]['id'];
                }
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                $etude = $this->etude->checkEtudeByMailEtude($data['user']['email'],$etude_Encours);
                $listIdEtude=[];
                if (count($etude)!=0) {
                    $listIdEtude[0]=$etude_Encours;
                }
                $listId = array();
                foreach ($etudeId as $valId) {
                    $listId[] = $valId['id'];
                }
                $query = "";
                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        $page = 1;
                        if ($query != "") {
                            $searchGeneral=true;
                        }
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                    } 
                   /* $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId, $status, $query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listId, $status, $query);*/
                   if ($searchGeneral==true) { 
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listId, $status, $query);
                        $nbtotalpage = $this->demande->get_count_demands_search_labo($listId, $status, $query);
                    }else{
                        $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listIdEtude, $status, $query);
                        $nbtotalpage = $this->demande->get_count_demands_search_labo($listIdEtude, $status, $query);
                    }
                    if ($query != "") {
                        if ($searchGeneral==true) {
                            $data['all_the_demands'] = $this->demande->getSearchLabo($listId, $query, $status, $page, $this->limit_page);
                        }else{
                            $data['all_the_demands'] = $this->demande->getSearchLabo($listIdEtude, $query, $status, $page, $this->limit_page);
                        }
                    }else{

                        $demandeInfo2 = $this->_gather_results_for_laboWithEtude("all_the_demands", $status, $data['user']['email'], $page,$etude_Encours);
                        $data["all_the_demands"] = $demandeInfo2;
                    }
                } else {
                    $totalMontant = $this->demande->get_totalmontant_demands_search_labo($listIdEtude, $status, $query);
                    $nbtotalpage = $this->demande->get_count_demands_search_labo($listIdEtude, $status, $query);
                    $demandeInfo2 = $this->_gather_results_for_laboWithEtude("all_the_demands", $status, $data['user']['email'], $page,$etude_Encours);
                    $data["all_the_demands"] = $demandeInfo2;
                }
            } // fin labo
            /**
             * *********************FIN LABO***************************************
             */
            else {
                $data["etudes"] = $this->etude->getAllEtudes();
                $etude_Encours=$data["etudes"][0]['id'];
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["idEtude"]) && !empty($_POST["idEtude"]) && $_POST["idEtude"]!=0) {
                        $etude_Encours=$_POST["idEtude"];
                    }
                }
                $con['returnType'] = 'count';
                $nbtotalpage = $this->demande->getAllRows($con);

                // Define $data['demandes'] whether a search query exists or not
                $query = "";

                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        if ($query != "") {
                            $searchGeneral=true;
                        }
                        unset($_POST['myInput']);
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                        unset($_GET['query']);
                    }
                    if ($query != "") {
                        if ($searchGeneral==true) {
                            $nbtotalpage = $this->demande->getAllSearch($query, '', '', 'count');
                            $totalMontant = $this->demande->get_totalmontant_demands($query, 0);
                            if ($nbtotalpage < $this->limit_page) {
                                $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $nbtotalpage, '');
                            } else {
                                $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $this->limit_page, '');
                            }
                        }else{
                            $nbtotalpage = $this->demande->getAllSearchWithEtude($query, '', '', 'count',$etude_Encours);
                            $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                            if ($nbtotalpage < $this->limit_page) {
                                $data["all_the_demands"] = $this->demande->getAllSearchWithEtude($query, $page, $nbtotalpage, '',$etude_Encours);
                            } else {
                                $data["all_the_demands"] = $this->demande->getAllSearchWithEtude($query, $page, $this->limit_page, '',$etude_Encours);
                            }
                        }
                    } else {
                       
                        $datatoPage = array(
                            'conditions' => array(),
                            'limit' => $this->limit_page,
                            'start' => $page
                        );
                        $con['returnType'] = 'count';
                        $nbtotalpage = $this->demande->getAllRowsWithEtude($con,$etude_Encours);
                        $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                        $data["all_the_demands"] = $this->demande->getAllRowsWithEtude($datatoPage,$etude_Encours);
                    }
                } else {
                    // echo "query none==".$query;
                    // echo "****page = ".$page;
                    $datatoPage = array(

                        'conditions' => array(),
                        'limit' => $this->limit_page,
                        'start' => $page
                    );
                    $con['returnType'] = 'count';
                    $nbtotalpage = $this->demande->getAllRowsWithEtude($con,$etude_Encours);
                    $totalMontant = $this->demande->get_totalmontant_demandsWithEtude($query, 0,$etude_Encours);
                    $data["all_the_demands"] = $this->demande->getAllSearchWithEtude('', $page, $this->limit_page, '',$etude_Encours);
                }
            }

            $data["active_page"] = "demands";

            if ($this->limit_page > 0) {
                $nbpage = ceil($nbtotalpage / $this->limit_page);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $this->limit_page) {
                $fin = $nbtotalpage;
            }

            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $nbtotalpage) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => $query,
                'limit' => $this->limit_page
            );
            $data["etude_Encours"] = $etude_Encours;
            $this->load->view('dashboard/demands', $data);
        }
        else {
            redirect('users/login');
        }
    }

    /**
     * Envoyer un mail au remboursementpatient@pharmaspecific.fr contenant le nombre de demande saisie la veille
     * Cette tache est configurée sur le CRON du serveur chaque soir
     * @return l'affichage de nombre de demande saisie la veille surle boite email de remboursementpatient@pharmaspecific.fr
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function automatic_mail()

    {
        $yesterday = date("d/m/Y", time() - 60 * 60 * 24);
        $yesterdays_demands_number = $this->demande->get_yesterdays_demands_number($yesterday);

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

        $message .= "Durant la journée du " . $yesterday . ", il y a eu " . $yesterdays_demands_number . " demande(s) sur le site web de Remboursement Patient.";
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= 'Excellente journée !';

        $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
        $this->email->to('remboursementpatient@pharmaspecific.fr');
       
        $this->email->subject('PRS - Statistique des demandes de remboursement du ' . $yesterday);
        $this->email->message($message);
        if (! $this->email->send()) {

            echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
        }
        $this->email->clear();
    }

    /**
     * Envoi mail automatique au laboratoire notifiant les demandes envoyées au labo en attente de validation le jour
     * Cette tache est configurée sur le CRON du serveur chaque soir 
     * @return l'affichage de numéro de demande envoyé au laboratoire sue le boite email du client
     * @author Elia
     * @version 1.1.3
     */
    public function automatic_mail_for_labo()

    {
        $today = date("d/m/Y", time());
 	//$today = date("d/m/Y",strtotime('2022/09/08'));

        $today_demands_labo = $this->demande->get_today_demands_labo($today);
        $today_labo = $this->demande->get_today_labo($today);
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

        foreach ($today_labo as $infoLabo) {

            $idEtude = $infoLabo->idEtude;
            $codeEtude = $infoLabo->code;
            $laboEmail = $infoLabo->laboEmail;
            $ListDmd = "";
            $cpt = 0;
            foreach ($today_demands_labo as $infoDmd) {
                if ($idEtude == $infoDmd->idEtude) {
                    if ($ListDmd == "") {
                        $ListDmd .= $infoDmd->id;
                    } else {
                        $ListDmd .= ',' . $infoDmd->id;
                    }
                    $cpt ++;
                }
            }
            if ($cpt > 0) {
                // envoi mail au labo
                $this->email->initialize($config);
                $this->email->set_newline("\r\n");

                // FR
                $message = 'Bonjour,';
                $message .= "\r\n";
                $message .= "Durant la journée du " . $today . ", Vous avez reçu " . $cpt . " demande(s) de remboursement portant le(s) numéro(s) : " . $ListDmd . ". Veuillez procéder à la validation sur le site web de Remboursement Patient.";
                $message .= "\r\n";
                $message .= "Bien cordialement,";

                $message .= "\r\n";
                $message .= "\r\n";
                // GB
                $message .= 'Hello,';
                $message .= "\r\n";
                $message .= "On " . $today . " you received " . $cpt . " validation request with the request number(s) " . $ListDmd . " .Please proceede to validation on PRS plateforme";
                $message .= "\r\n";
                $message .= "Best regards,";

                $message .= "\r\n";
                $message .= "\r\n";

                // ES
                $message .= 'Hola,';
                $message .= "\r\n";
                $message .= "Durante la jornada del " . $today . ", Usted ha recibido " . $cpt . " solicitud(es) de reembolso con el/los nómero(s):" . $ListDmd . ".Por favor, proceda a la validación en la plataforma PRS. ";
                $message .= "\r\n";
                $message .= "Muy cordialmente,";
                $message .= "\r\n";
                $message .= "\r\n";

                $message .= 'PHARMASPECIFIC';

                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                $this->email->to($laboEmail);
		$this->email->cc('remboursementpatient@pharmaspecific.fr', 'Webmaster Pharmaspecific');
		//$this->email->bcc('lrakotoarisoa@pharmaspecific.fr', 'Administrateur Pharmaspecific');
                
                
                $this->email->subject($codeEtude . ' : ' . trans('mail_sujet_labo1') );
                $this->email->message($message);

                if (! $this->email->send()) {

                    echo "<script>alert('Echec Envoi mail  :'" . $this->email->print_debugger() . "');</script>";
                }
                $this->email->clear();
            }
        }
    }

    
   /**
     * Affiche les lignes de demandes par status paramétre en entrée sur le tableau de bord
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $active_page : nom de la page active
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $nolimit : le nombre de ligne maximum par paginnation
     * @author Elia
     * @version 1.1.3
     */
    public function _show_results($demands, $status, $active_page, $page, $nolimit)
    {
        if(!$this->session->userdata('isUserLoggedIn')){
            redirect('users/login');
        }

            // - Récupérer tous les informations à propos de l'utilisateur -//
            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));

            // @Mahery 109
            $data['user'] = $getUser;
            $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;

            $limit = $this->limit_page;
            if ($nolimit == '1') {
                $limit = 0;
            }
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;

            // si page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours� et le connct� n'est pas un administrateur
        if (
            in_array($active_page, [
                "pending_labo",
                "validated_labo",
                "rejected",
                "paid"
            ]) &&
            ($data['user']['role'] != "administrator" && $data['user']['role'] != "administratorpseudo")
        ) {
                // si l'utilisateur est verificateur ou validateur et les page active est en attente validation labo ,valid� par labo ou a rembours�,refus� , rembours�
                /* fiche 109 */
            $user_role = $data['user']['role'];
            if (
                in_array($user_role, ["checker", "validator", "checkerpseudo", "validatorpseudo"]) 
                && in_array($active_page, [
                    "checked",
                    "pending_labo",
                    "rejected",
                    "validated_labo",
                    "paid"
                ])) {
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                    $datatofilter = array(
                        'conditions' => array(
                            'statut' => $status
                        ),
                        'limit' => $limit,
                        'start' => $page
                    );
                    $data[$demands] = $this->demande->getRows($datatofilter);
                    // $data[$demands] = $this->_gather_results($demands, $status,$page);//- Récupérer tous les demandes selon le statut -//
                } else { // sinon l'ulisateur est alors laboratoire
                if ($data['user']['role'] == "labo") {
                    $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                }

                    $listId = array();
                    foreach ($etudeId as $valId) {
                        $listId[] = $valId['id'];
                    }
                    $nbtotalpage = $this->demande->get_count_demands_for_labo($listId, $status);
                    $totalMontant = $this->demande->get_totalmontant_demands_for_labo($listId, $status);
                    $data[$demands] = $this->_gather_results_for_labo($demands, $status, $data['user']['email'], $page); // - Récupérer les demandes selon le statut envoy� au labo -//
                }
            } else {
                if ($getUser['role'] == "patients") {
                    $totalMontant = $this->demande->get_totalmontant_demands_for_patient($data['user']['id']);
                    $nbtotalpage = $this->demande->get_count_demands_for_patient($data['user']['id']);
                    $data[$demands] = $this->_gather_results_for_Patient($demands, $status, $data['user']['id'], $page);
                    $datatofilter = array(
                        'conditions' => array(
                            'statut' => $status,
                            'id_user' => $data['user']['id']
                        ),

                        'limit' => $limit,
                        'start' => $page
                    );
            } else { 
                // si role est checker ou validator ou admin et active page
                    if (in_array($active_page, [
                        "acollade"
                    ])) {
                        $datatofilter = array(
                            'conditions' => array(
                                'statut' => $status
                            )
                        );
                    } else {
                        $datatofilter = array(
                            'conditions' => array(
                                'statut' => $status
                            ),
                            'limit' => $limit,
                            'start' => $page
                        );
                    
                    // on filtre les demandes par rapport au fait qu'il s'agit de récuperer les demandes avec validation du laboratoire ou non
                    if($active_page === "validated-without-labo"){
                        $datatofilter['conditions']['etudes.no_labo_validation'] = 1;
                    }elseif($active_page === "validated_ps"){
                        $datatofilter['conditions']['etudes.no_labo_validation'] = 0;
                    }
                }

                if($active_page === "validated_without_labo"){
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status, "1");
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status, "1");
                }else if($active_page === "validated_ps"){
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status, "0");
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status, "0");
                }else{
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut($status);
                }
                
                    $data[$demands] = $this->demande->getRows($datatofilter);
                }

                $data["all_demands"] = $this->demande->getRows($datatofilter);
            }

            $data["active_page"] = $active_page;

            if ($limit > 0) {
                $nbpage = ceil($nbtotalpage / $limit);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $limit) {
                $fin = $nbtotalpage;
            }
            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $limit) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => "",
                'limit' => $limit
            );

            // Load the view
            $this->load->view('dashboard/' . $active_page, $data);
    }


    


    /* fiche 041 */
    /**
     * Affiche les lignes de demandes par status paramétre en entrée sur le tableau de bord
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $active_page : nom de la page active
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $nolimit : le nombre de ligne maximum par paginnation
     * @author Faniry
     * @version 2.2.1
     */
    public function _show_results_attent($demands, $status, $active_page, $page, $nolimit)
    {
        if ($this->session->userdata('isUserLoggedIn')) {

            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));

            $data['user'] = $getUser;
            $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;

            $limit = $this->limit_page;
            if ($nolimit == '1') {
                $limit = 0;
            }
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;

            if (in_array($active_page, [
                "new"
            ]) && $data['user']['role'] != "administrator" && $data['user']['role'] != "administratorpseudo") {

                if (($data['user']['role'] == "checker" || $data['user']['role'] == "validator" || $data['user']['role'] == "checkerpseudo" || $data['user']['role'] == "validatorpseudo") && in_array($active_page, [
                    "new"
                ])) {

                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut_attent($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_attent($status);
                    $datatofilter = array(

                        'conditions' => array(
                            'statut' => $status
                        ),
                        'limit' => $limit,
                        'start' => $page
                    );
                    $data[$demands] = $this->demande->getRows_attent($datatofilter);
                    } else {
                            if ($data['user']['role'] == "labo"){

                                $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                            $listId = array();
                            foreach ($etudeId as $valId) {
                                $listId[] = $valId['id'];
                            }
                            $nbtotalpage = $this->demande->get_count_demands_for_labo_attent($listId, $status);
                            $totalMontant = $this->demande->get_totalmontant_demands_for_labo_attent($listId, $status);
                            $data[$demands] = $this->_gather_results_for_labo($demands, $status, $data['user']['email'], $page); // - Récupérer les demandes selon le statut envoy� au labo -//
                        }
                    }
            } else {

                if ($getUser['role'] == "patients") {
                    $totalMontant = $this->demande->get_totalmontant_demands_for_patient($data['user']['id']);
                    $nbtotalpage = $this->demande->get_count_demands_for_patient($data['user']['id']);
                    $data[$demands] = $this->_gather_results_for_Patient($demands, $status, $data['user']['id'], $page);
                    $datatofilter = array(
                        'conditions' => array(
                            'statut' => $status,
                            'id_user' => $data['user']['id']
                        ),

                        'limit' => $limit,
                        'start' => $page
                    );
                } else { 
                    if (in_array($active_page, [
                        "acollade"
                    ])) {
                        $datatofilter = array(

                            'conditions' => array(
                                'statut' => $status
                            )
                        );
                    } else {
                        $datatofilter = array(

                            'conditions' => array(
                                'statut' => $status
                            ),
                            'limit' => $limit,
                            'start' => $page
                        );
                    }
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut_attent($status);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_attent($status);
                    $data[$demands] = $this->demande->getRows_attent($datatofilter);
                }

                $data["all_demands"] = $this->demande->getRows_attent($datatofilter);
            }

            $data["active_page"] = $active_page;

            if ($limit > 0) {
                $nbpage = ceil($nbtotalpage / $limit);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $limit) {
                $fin = $nbtotalpage;
            }
            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $limit) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => "",
                'limit' => $limit
            );
            $this->load->view('dashboard/' . $active_page, $data);
        } else {
            redirect('users/login');
        }
    }



    /**
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demandidentifiant du demandeur statut de la demande
     * @param number $page : le numéro de la page de pagination en cours
     * @return : Uniquement pour le tableau de bord du patient  : Affiche les lignes de demandes en statut paramétré en entrée
     * @author Elia 
     * @version 1.1.3
     */
    public function _gather_results_for_Patient($demands, $status, $id, $page)
    {

        // Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");

            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearch($status, $query);

                return $data[$demands];
            }
        } // Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");

            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_by($status, $sort_by);

                return $data[$demands];
            }
        } // If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];

            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, isset($_POST[$filter_criteria]));

                return $data[$demands];
            }
        } // If none of the two above, just show the normal results
        else {
            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));

            $datatofilter = array();
            if ($getUser['role'] == "patients") {
                $datatofilter = array(
                    'conditions' => array(
                        // 'statut' => $status,
                        // 'emailPaiement' => $getUser['email'],
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                );
            } else {

                $datatofilter = array(
                    'conditions' => array(
                        'statut' => $status,
                        'id_user' => $id
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                );
            }

            $data["all_demands"] = $this->demande->getRows($datatofilter);

            $data[$demands] = $this->demande->getRows($datatofilter);

            return $data[$demands];
        }
    }

    /**
     * Affiche les lignes de demandes en statut paramétré en entrée
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param number $page : le numéro de la page de pagination en cours
     * @author Elia 
     * @version 1.1.3
     */
    public function _gather_results($demands, $status, $page)
    {

        // Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");

            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearch($status, $query);

                return $data[$demands];
            }
        } // Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");

            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_by($status, $sort_by);

                return $data[$demands];
            }
        } // If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];

            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, isset($_POST[$filter_criteria]));

                return $data[$demands];
            }

            /*
             * $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, $_POST[$filter_criteria]);
             *
             * return $data[$demands];
             */
        } // If none of the two above, just show the normal results
        else {
            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));

            $datatofilter = array();
            if ($getUser['role'] == "patients") {
                $datatofilter = array(
                    'conditions' => array(
                        // 'statut' => $status,
                        'emailPaiement' => $getUser['email']
                    )
                );
            } else {

                $datatofilter = array(
                    'conditions' => array(
                        'statut' => $status
                    ),
                    'limit' => $this->limit_page,
                    'start' => $page
                );
            }

            $data["all_demands"] = $this->demande->getRows($datatofilter);

            $data[$demands] = $this->demande->getRows($datatofilter);
            /*
             * foreach($data as $info){
             * $datas['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($info->id);
             * foreach($datas as $infos){
             * $data->date_relance .= $datas->dtrelance;
             * }
             * }
             * // LISTE DATE RELANCE A FAIRE
             * /* $dtrelance ="test ";
             * // $data_pass[$demands] = new array(array());
             *
             *
             * $info->date_relance = "test";
             *
             * $relance["dtrelance"] = $this->historiqueRelance->getHistoriqueRelanceById($info->id_demande);
             * // parcours dat relance
             * $dtrelance ="test ";
             * foreach($relance as $info_date){
             * //concatener
             * }
             *
             * //affect date relance
             *
             * }
             */
            return $data[$demands];
        }
    }
    /**
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $laboEmail : liste des emails des ARCs
     * @param number $page : le numéro de la page de pagination en cours
     * @return : Uniquement pour le tableau de bord du laboratoire  : Affiche les lignes de demandes en statut paramétré en entrée
     * @author Bruce 
     * @version 1.1.3
     */
    public function _gather_results_for_laboWithEtude($demands, $status, $laboEmail, $page = 1,$idEtude)
    {
        $etude = $this->etude->checkEtudeByMailEtude($laboEmail,$idEtude);
        $listId=[];
        if (count($etude)!=0) {                            
            $listId[0]=$idEtude;
        }
        $data[$demands] = $this->demande->getByMultipleIdEtude($listId, $status, $page, $this->limit_page, '');

        return $data[$demands];
    }

    /**
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $laboEmail : liste des emails des ARCs
     * @param number $page : le numéro de la page de pagination en cours
     * @return : Uniquement pour le tableau de bord du laboratoire  : Affiche les lignes de demandes en statut paramétré en entrée
     * @author Elia 
     * @version 1.1.3
     */
    public function _gather_results_for_labo($demands, $status, $laboEmail, $page = 1)
    {
        $etudeId = $this->etude->getAllEtudeByMail($laboEmail);
        $listId = array();
        foreach ($etudeId as $valId) {
            $listId[] = $valId['id'];
            // echo "*****id etude ====".$valId['id'];
        }
        $data[$demands] = $this->demande->getByMultipleIdEtude($listId, $status, $page, $this->limit_page, '');

        return $data[$demands];
    }

     /**
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param number $labo : le laboratoire
     * @return : Uniquement pour le tableau de bord du laboratoire  : Affiche les lignes de demandes en statut paramétré en entrée
     * @author Smartellia 
     * @version 1.0.0
     */
    public function _gather_results_labo($demands, $status, $labo)
    {

        // Define $data['demandes'] whether a search query exists or not
        if (isset($_GET["query"])) {
            $query = $this->input->get("query");

            if ($query == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getSearchLabo($status, $labo, $query);

                return $data[$demands];
            }
        } // Define $data['newdemandes'] whether a sort_by query exists or not
        else if (isset($_GET["sort_by"])) {
            $sort_by = $this->input->get("sort_by");

            if ($sort_by == "") {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->sort_labo_by($status, $labo, $sort_by);

                return $data[$demands];
            }
        } // If it's a filter like on Excel
        else if (isset($_POST["filter_criteria"])) {
            $filter_criteria = $_POST["filter_criteria"];

            if (count($_POST) == 1) {
                $data[$demands] = $this->demande->getRows(array(
                    'conditions' => array(
                        'statut' => $status,
                        'labo' => $labo
                    )
                ));

                return $data[$demands];
            } else {
                $data[$demands] = $this->demande->getFilteredLabo($status, $labo, $filter_criteria, $_POST[$filter_criteria]);

                return $data[$demands];
            }

            $data[$demands] = $this->demande->getFiltered($status, $filter_criteria, $_POST[$filter_criteria]);

            return $data[$demands];
        } // If none of the two above, just show the normal results
        else {
            $data[$demands] = $this->demande->getRows(array(
                'conditions' => array(
                    'statut' => $status
                )
            ));

            return $data[$demands];
        }
    }

    /**
    
     * @return String $ipaddress : adresse Ip de l'utlisateur connecté
     * @author Smartellia
     * @version 1.0.0
     */
    public function getClientIpServer()
    {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if (isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
    
    /**
     * Trace les traitements sur la demande
     * @param string $validate_status 
     * @param String_ $pending_status
     * @param String_ $redirect_to
     * @return 
     * @author Smartellia
     * @version 1.0
     */
    public function _bulk_treat_demands($validate_status, $pending_status, $redirect_to)
    {
        if ($this->input->post("clicked_button") == "validate" && $this->input->post("checkbox") != "") {

            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'VALIDATE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_validate($this->input->post("checkbox"), $validate_status);
            redirect($redirect_to); // Use of redirect here to avoid showing the filter icon on the dashboard after submitting
        } else if ($this->input->post("clicked_button") == "reject" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'REFUSE_MASSE_NEW_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                );
                $this->Audittrail->insertData($datas);
            }
            $this->demande->bulk_validate($this->input->post("checkbox"), "REJECTED");
            redirect($redirect_to);
        } else if ($this->input->post("clicked_button") == "pending" && $this->input->post("checkbox") != "") {
            $dates = new DateTime('now');
            $resultNow = $dates->format('Y-m-d H:i:s');
            $users = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            foreach ($this->input->post("checkbox") as $ids_valid) {
                $datas = array(
                    'id_user' => $users['id'],
                    'id_demande' => $ids_valid,
                    'mail' => $users['email'],
                    'pseudo' => $users['name'],
                    'action' => 'UPDATE_MASSE_WAITING_REQUEST',
                    'date_modif' => $resultNow,
                    'role' => $users['role'],
                    'ip' => $this->getClientIpServer()
                );
                $this->Audittrail->insertData($datas);
            }

            $this->demande->bulk_pending($this->input->post("checkbox"), $pending_status);
            redirect($redirect_to);
        } else if (in_array($this->input->post("clicked_button"), [
            "validate",
            "reject",
            "pending"
        ]) && $this->input->post("checkbox") == "") {
            redirect($redirect_to);
        }
    }

    /**
     * Lister les numéro centre dans la base de données : onglet numéro Centre
     * @author Lalaina
     * @version 1.1.3
     */
   
    public function numcentre()
    {
        $query = $this->input->get("query");
        $res = $this->centre->getRow($query);
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['allcentre'] = $res;
        $data['user'] = $user;

        $data['active_page'] = 'numcentre';
        $this->load->view('dashboard/numcentre', $data);
    }

    /**
     * Ajouter un numéro centre lié à une étude : onglet numéro Centre
     * @author Lalaina
     * @version 1.1.3
     */
   
    public function ajoutcentre()
    {
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);
            $query = $this->input->get("query");
            $res = $this->centre->getRow($query);
            $data['allc'] = $res;

            $con['returnType'] = 'single';
            $con['conditions'] = array(
                'noCentre' => $this->input->post('noCentre'),
                'id_etudes' => $this->input->post('id_etudes')
            );
            $checkCentre = $this->centre->getDoublon($con);

            $status_msg = array(
                'msg' => ""
            );
            if ($checkCentre) {

                $status_msg = array(
                    'msg' => "|" . trans('num_center')  . " " . trans('exist_base') 
                );
            } else {
                $this->centre->insertDatas($_POST);
                $status_msg = array(
                    'msg' => "|" . trans('ajout_centre') 
                );
            }

            $this->session->set_flashdata('status_msg', $status_msg);
            redirect("dashboard/numcentre");
        }
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutcentre';
        $data["alle"] = $this->etude->getAllEtudes();
        $this->load->view('dashboard/newcentre', $data);
    }

    /**
     * Ajouter une étude : onglet Etude
     * @author Lalaina
     * @version 1.1.3
     */
   
    public function ajoutclient()
    {
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);
            $query = $this->input->get("query");
            $res = $this->client->getRows($query);
            $data['allcli'] = $res;

            $con = [
                'returnType' => 'single',
                'conditions' => [
                'code' => $this->input->post('code')
                ]
            ];
            $checkEtude = $this->etude->getDoublon($con);

            $status_msg = array(
                'msg' => ""
            );
            if ($checkEtude) {
                $status_msg = array(
                    'msg' => "|" . trans('list_study')  . " " . trans('exist_base') 
                );
            } else {

                $config = array(
                    'upload_path' => "./documents/",
                    'allowed_types' => "gif|jpg|png|jpeg|pdf",
                    'overwrite' => TRUE,
                    'max_size' => "8000000"
                );

                $this->load->library('upload', $config);
                $ribUploadTaskOrder='';
                $ribUploadPurchaseOrder='';
                $ribUploadBillCode='';
                $resultat_insertionTaskOrder='';
                $resultat_insertionPurchaseOrder='';
                $resultat_insertionBillCode='';

                if(!empty($_FILES["justificatif_TaskOrder"]["name"]))
                {
                    $target_dirTaskOrder = "documents/budget/";
                    $file_extensionTaskOrder = pathinfo($_FILES["justificatif_TaskOrder"]["name"], PATHINFO_EXTENSION);
                    $filenameTaskOrder = "TO_".$this->input->post('code')."_". date("Ymdhis"). "." . $file_extensionTaskOrder;
                    $target_fileTaskOrder = $target_dirTaskOrder . $filenameTaskOrder;
                    //à commenter pour tester 
                    move_uploaded_file($_FILES["justificatif_TaskOrder"]["tmp_name"], $target_fileTaskOrder);
                       
                    //test si PJ envoyé 
                    if (!file_exists($target_fileTaskOrder)) {
                        $resultat_insertionTaskOrder=trans('pj_non_envoye')["title"]. pathinfo($_FILES["justificatif_TaskOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                    }
                        
                    $ribUploadTaskOrder = $filenameTaskOrder;
                }

                if(!empty($_FILES["justificatif_PurchaseOrder"]["name"]))
                {
                    $target_dirPurchaseOrder = "documents/budget/";
                    $file_extensionPurchaseOrder = pathinfo($_FILES["justificatif_PurchaseOrder"]["name"], PATHINFO_EXTENSION);
                    $filenamePurchaseOrder = "PO_".$this->input->post('code')."_". date("Ymdhis"). "." . $file_extensionPurchaseOrder;
                    $target_filePurchaseOrder = $target_dirPurchaseOrder . $filenamePurchaseOrder;
                    //à commenter pour tester 
                    move_uploaded_file($_FILES["justificatif_PurchaseOrder"]["tmp_name"], $target_filePurchaseOrder);
                      
                    //test si PJ envoyé 
                    if (!file_exists($target_filePurchaseOrder)) {
                        $resultat_insertionPurchaseOrder=trans('pjrib_non_envoye')["title"]. pathinfo($_FILES["justificatif_PurchaseOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                    }
                        
                    $ribUploadPurchaseOrder = $filenamePurchaseOrder;
                }

                if(!empty($_FILES["justificatif_BillCode"]["name"]))
                {
                    $target_dirBillCode = "documents/budget/";
                    $file_extensionBillCode = pathinfo($_FILES["justificatif_BillCode"]["name"], PATHINFO_EXTENSION);
                    $filenameBillCode = "BC_".$this->input->post('code')."_". date("Ymdhis"). "." . $file_extensionBillCode;
                    $target_fileBillCode = $target_dirBillCode . $filenameBillCode;
                    //à commenter pour tester 
                    move_uploaded_file($_FILES["justificatif_BillCode"]["tmp_name"], $target_fileBillCode);
                      
                    //test si PJ envoyé 
                    if (!file_exists($target_fileBillCode)) {
                        $resultat_insertionBillCode=trans('pj_non_envoye')["title"]. pathinfo($_FILES["justificatif_BillCode"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                    }
                        
                    $ribUploadBillCode = $filenameBillCode;
                }

                $dateTasOrder =null;
                $datePurchasOrder =null;
                $dateBilCode =null;

                if(!empty($this->input->post('dateTaskOrder')))
                {
                    $dataDate2 = explode("/", $this->input->post('dateTaskOrder'));
                    $dataDate22 = new DateTime();
                    $dataDate22->setDate($dataDate2[2],$dataDate2[1],$dataDate2[0]);
                    $dateTasOrder = $dataDate22->format('Y-m-d');
                }
                if(!empty($this->input->post('datePurchaseOrder')))
                {
                    $dataDate3 = explode("/", $this->input->post('datePurchaseOrder'));
                    $dataDate33 = new DateTime();
                    $dataDate33->setDate($dataDate3[2],$dataDate3[1],$dataDate3[0]);
                    $datePurchasOrder = $dataDate33->format('Y-m-d');
                }
                if(!empty($this->input->post('dateBillCode')))
                {
                    $dataDate4 = explode("/", $this->input->post('dateBillCode'));
                    $dataDate44 = new DateTime();
                    $dataDate44->setDate($dataDate4[2],$dataDate4[1],$dataDate4[0]);
                    $dateBilCode = $dataDate44->format('Y-m-d');
                }

                $data = array(
                    'code' => $this->input->post('code'),
                    'nomEtude' => $this->input->post('nomEtude'),
                    'labo' => $this->input->post('labo'),
                    'laboEmail' => $this->input->post('laboEmail'),
                    'idDevise' => $this->input->post('idDevise'),
                    'description' => $this->input->post('description'),
                    'affiche_patient' => $this->input->post('affiche_patient'),
                    'cout_kmVP' => $this->input->post('cout_kmVP'),
                    'cout_Kmfixe' => $this->input->post('cout_Kmfixe'),
                    'pays' => $this->input->post('pays'),
                    'taskOrder' => $this->input->post('taskOrder'),
                    'dateTaskOrder' => $dateTasOrder,
                    'purchaseOrder' => $this->input->post('purchaseOrder'),
                    'datePurchaseOrder' => $datePurchasOrder,
                    'billCode' => $this->input->post('billCode'),
                    'dateBillCode' => $dateBilCode,
                    'justificatifTaskOrder' => $ribUploadTaskOrder,
                    'justificatifPurchaseOrder' => $ribUploadPurchaseOrder,
                    'justificatifBillCode' => $ribUploadBillCode,
                    /* fiche 145 */
                    /* 'symboleRib' => $this->input->post('symboleRib'),
                    'nombreRib' => $this->input->post('nombreRib'),
                    'nombreBic' => $this->input->post('nombreBic'),
<<<<<<< HEAD
                    'nombrePhone' => $this->input->post('nombrePhone') */
                    'id_code_pays' => $this->input->post('id_code_pays')
=======
                    'nombrePhone' => $this->input->post('nombrePhone'),
                    'no_labo_validation' => $this->input->post('no_labo_validation') === 'on' ? 1 : 0
>>>>>>> 1615ba826ec2676609901e0f54637ab839dfd15b
                );
                //  var_dump($data);die;
                $idClient=$this->client->insertData($data);
                if ($idClient) {
                    $status_msg = array(
                        'msg' => "|" . trans('ajout_etude') 
                    );
                    if ($resultat_insertionTaskOrder !='') {
                        $status_msg['msg_TO']="|" .$resultat_insertionTaskOrder;
                    }                    
                    if ($resultat_insertionPurchaseOrder !='') {
                        $status_msg['msg_PO']="|" .$resultat_insertionPurchaseOrder;
                    }
                    if ($resultat_insertionBillCode !='') {
                        $status_msg['msg_BL']="|" .$resultat_insertionBillCode;
                    }
                }
                // envoie email notification de la nouvelle etude aux arcs par ER le 24/08/2021
                // envoi mail de notification au patient : email du paiement de la demande refusée

                $sExpediteur = $this->config->item('from_email');
                $SujetMail = trans('mail_subject_arc') ;

                $sMsgNotification = utf8_encode(trans('hello') );
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= str_replace("%s", $this->input->post('nomEtude'), trans('mail_notification_arc') );
		        $sMsgNotification .= str_replace("%s", $this->input->post('code'), trans('mail_notification_arc1') );
                $sMsgNotification .= "\r\n";

                $sMsgNotification .= trans('more_info') ;

                $sMsgNotification .= "\r\n";
                $lien_confirm = "https://remboursement.pharmaspecific.com/";
                $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= trans('mail_inscription4') ;

                $email_labo = $this->input->post('laboEmail');
                $mails = explode(",", $email_labo);
                $count = count($mails);

                for ($i = 0; $i < $count; $i ++) {
                    $this->envoiMailNotification($mails[$i], $sExpediteur, $SujetMail, $sMsgNotification);
                }
                $nature = $this->nature->getAllNature();
                if (!empty($nature) && is_array($nature)) {
                    foreach ($nature as $singleNature) {
                        $dataInsertparam = array(
                            //'cout' => $this->input->post('cout_kmVP'),
                            'idCondition' => 7,
                            'idNature' => $singleNature->id,
                            'idEtudes' => $idClient
                        );
                        $cout_kmVP = $this->input->post('cout_kmVP');
                        $toutesNatures = $this->input->post('toutes_natures');
                        if ($toutesNatures != 1) {
                            $dataInsertparam['cout'] = 0;
                        } else {
                            $dataInsertparam['cout'] = $cout_kmVP;
                        }
                        $resp = $this->parametrageetude->insertParametrage($dataInsertparam);
                    }
                }
            }
            $this->session->set_flashdata('status_msg', $status_msg);
            redirect("dashboard/clients");
           
        }
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutclient';
        $data["devise"] = $this->devise->getAllDevise();
        /* fiche 145 */
        $data["codepays"] = $this->code_Pays->getAllCode();
        $this->load->view('dashboard/newetudes', $data);
    }
    /**
     * Modifier les numéro centre  ou sa liaison avec l'étude: onglet numéro Centre
     * @param number $id : identifiant du Centre
     * @author Lalaina
     * @version 1.1.3
     */
    
     public function modifiercentre($id = 0)
    {
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);

            $dataUpdates = array(
                'id_etudes' => $this->input->post('id_etudes'),
                'noCentre' => $this->input->post('noCentre')
            );

            $this->centre->editDatas($id, $dataUpdates);
            $status_msg = array(
                'msg' => "|" . trans('modif_centre') 
            );
            $this->session->set_flashdata('status_msg', $status_msg);

            redirect("index.php/dashboard/numcentre");
        }
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'editcentre';
        $data["alle"] = $this->etude->getAllEtudes();
        $data['centres'] = $this->centre->getById($id);

        $this->load->view('dashboard/editcentre', $data);
    }

    /**
     * Modifier les information sur l'étude: onglet Etude
     * @param number $id : identifiant dde l'étude
     * @author Lalaina
     * @version 1.1.3
     */
    public function modifieretude($id = 0)
    {
        $data['clients'] = $this->client->getById($id);
        $data['amendement'] = $this->amendementModel->getByIdObjet($id);
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);
            $config = array(
                'upload_path' => "./documents/",
                'allowed_types' => "gif|jpg|png|jpeg|pdf",
                'overwrite' => TRUE,
                'max_size' => "8000000"
            );
            $this->load->library('upload', $config);
            $ribUploadTaskOrder=null;
            $ribUploadPurchaseOrder=null;
            $ribUploadBillCode=null;
            $resultat_insertionTaskOrder ='';
            $resultat_insertionPurchaseOrder ='';
            $resultat_insertionBillCode ='';
            if(!empty($_FILES["justificatif_TaskOrder"]["name"]))
            {
                $target_dirTaskOrder = "documents/budget/";
                $file_extensionTaskOrder = pathinfo($_FILES["justificatif_TaskOrder"]["name"], PATHINFO_EXTENSION);
                $filenameTaskOrder = "TO_".$this->input->post('code'). "_" . date("Ymdhis"). "." . $file_extensionTaskOrder;
                $target_fileTaskOrder = $target_dirTaskOrder . $filenameTaskOrder;
                //à commenter pour tester
                move_uploaded_file($_FILES["justificatif_TaskOrder"]["tmp_name"], $target_fileTaskOrder);
                   
                //test si PJ envoyé ajouter by Bruce 07112021
                if (!file_exists($target_fileTaskOrder)) {
                    $resultat_insertionTaskOrder=trans('pjrib_non_envoye')["title"]. pathinfo($_FILES["justificatif_TaskOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                }
                    
                $ribUploadTaskOrder = $filenameTaskOrder;
            }else{
                $ribUploadTaskOrder=$data['clients']->justificatifTaskOrder;
            }

            if(!empty($_FILES["justificatif_PurchaseOrder"]["name"]))
            {
                $target_dirPurchaseOrder = "documents/budget/";
                $file_extensionPurchaseOrder = pathinfo($_FILES["justificatif_PurchaseOrder"]["name"], PATHINFO_EXTENSION);
                $filenamePurchaseOrder = "PO_".$this->input->post('code'). "_" . date("Ymdhis"). "." . $file_extensionPurchaseOrder;
                $target_filePurchaseOrder = $target_dirPurchaseOrder . $filenamePurchaseOrder;
                //à commenter pour tester 
                move_uploaded_file($_FILES["justificatif_PurchaseOrder"]["tmp_name"], $target_filePurchaseOrder);
                  
                //test si PJ envoyé ajouter by Bruce 07112021
                if (!file_exists($target_filePurchaseOrder)) {
                    $resultat_insertionPurchaseOrder=trans('pjrib_non_envoye')["title"]. pathinfo($_FILES["justificatif_PurchaseOrder"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                }
                    
                $ribUploadPurchaseOrder = $filenamePurchaseOrder;
            }else{
                $ribUploadPurchaseOrder=$data['clients']->justificatifPurchaseOrder;
            }
            
            if(!empty($_FILES["justificatif_BillCode"]["name"]))
            {
                $target_dirBillCode = "documents/budget/";
                $file_extensionBillCode = pathinfo($_FILES["justificatif_BillCode"]["name"], PATHINFO_EXTENSION);
                $filenameBillCode = "BC_".$this->input->post('code'). "_" . date("Ymdhis"). "." . $file_extensionBillCode;
                $target_fileBillCode = $target_dirBillCode . $filenameBillCode;
                //à commenter pour tester 
                move_uploaded_file($_FILES["justificatif_BillCode"]["tmp_name"], $target_fileBillCode);
                  
                //test si PJ envoyé ajouter by Bruce 07112021
                if (!file_exists($target_fileBillCode)) {
                    $resultat_insertionBillCode=trans('pjrib_non_envoye')["title"]. pathinfo($_FILES["justificatif_BillCode"]["name"], PATHINFO_BASENAME)." ".trans('pj_non_envoye1')["title"];
                }
                    
                $ribUploadBillCode = $filenameBillCode;
            }else{
                $ribUploadBillCode=$data['clients']->justificatifBillCode;
            }
            $dateTasOrder =null;
            $datePurchasOrder =null;
            $dateBilCode =null;
            
            if(!empty($this->input->post('dateTaskOrder')))
            {    //echo $this->input->post('dateTaskOrder');
                $dataDate2 = explode("/", $this->input->post('dateTaskOrder'));
                $dataDate22 = new DateTime();
                $dataDate22->setDate($dataDate2[2],$dataDate2[1],$dataDate2[0]);
                $dateTasOrder = $dataDate22->format('Y-m-d');
            }
            if(!empty($this->input->post('datePurchaseOrder')))
            {
                $dataDate3 = explode("/", $this->input->post('datePurchaseOrder'));
                $dataDate33 = new DateTime();
                $dataDate33->setDate($dataDate3[2],$dataDate3[1],$dataDate3[0]);
                $datePurchasOrder = $dataDate33->format('Y-m-d');
            }
            if(!empty($this->input->post('dateBillCode')))
            {
                $dataDate4 = explode("/", $this->input->post('dateBillCode'));
                $dataDate44 = new DateTime();
                $dataDate44->setDate($dataDate4[2],$dataDate4[1],$dataDate4[0]);
                $dateBilCode = $dataDate44->format('Y-m-d');
            }

            $dataUpdate = array(
                'code' => $this->input->post('code'),
                'nomEtude' => $this->input->post('nomEtude'),
                'labo' => $this->input->post('labo'),
                'laboEmail' => $this->input->post('laboEmail'),
                'idDevise' => $this->input->post('idDevise'),
                'description' => $this->input->post('description'),
                'affiche_patient' => $this->input->post('affiche_patient'),
                'cout_kmVP' => $this->input->post('cout_kmVP'),
                'cout_Kmfixe' => $this->input->post('cout_Kmfixe'),
                'pays' => $this->input->post('pays'),
                'taskOrder' => $this->input->post('taskOrder'),
                'dateTaskOrder' => $dateTasOrder,
                'purchaseOrder' => $this->input->post('purchaseOrder'),
                'datePurchaseOrder' => $datePurchasOrder,
                'billCode' => $this->input->post('billCode'),
                'dateBillCode' => $dateBilCode,
                'justificatifTaskOrder' => $ribUploadTaskOrder,
                'justificatifPurchaseOrder' => $ribUploadPurchaseOrder,
                'justificatifBillCode' => $ribUploadBillCode,
                /* fiche 145 */
                /* 'symboleRib' => $this->input->post('symboleRib'),
                'nombreRib' => $this->input->post('nombreRib'),
<<<<<<< HEAD
                'nombreBic' => $this->input->post('nombreBic'),
                'nombrePhone' => $this->input->post('nombrePhone') */
                'id_code_pays' => $this->input->post('id_code_pays')
=======
                'nombrePhone' => $this->input->post('nombrePhone'),
                'nombreBic' => $this->input->post('nombreBic'),
                'no_labo_validation' => $this->input->post('no_labo_validation') === "on" ? "1" : "0"
>>>>>>> 1615ba826ec2676609901e0f54637ab839dfd15b
            );

            $this->client->editData($id, $dataUpdate);
            $status_msg = array(
                'msg' => "|" . trans('modif_etude1')
            );
            
            if ($resultat_insertionTaskOrder !='') {
                $status_msg['msg_TO']="| " .$resultat_insertionTaskOrder;
            }
            if ($resultat_insertionPurchaseOrder !='') {
                $status_msg['msg_PO']="| " .$resultat_insertionPurchaseOrder;
            }
            if ($resultat_insertionBillCode !='') {
                $status_msg['msg_BL']="| " .$resultat_insertionBillCode;
            }
            $this->session->set_flashdata('status_msg', $status_msg);
            redirect("index.php/dashboard/clients");
        }
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutclient';
        $data["devise"] = $this->devise->getAllDevise();
        /* fiche 145 */
        $data["codepays"] = $this->code_Pays->getAllCode();
        $this->load->view('dashboard/editetudes', $data);
    }

    /**
     * Modifier les information sur l'utilisateur: onglet Utilisateur
     * @param number $id : identifiant de l'utilisateur
     * @author Lalaina
     * @version 1.1.3
     */
    public function etudesuser($id)
    {
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $userEtude = $this->user->getRows(array(
            'id' => $id
        ));
        // echo $userEtude['role'];
        if ($userEtude['role'] == "labo") {
            $data['alletude'] = $this->etude->getAllEtudeByUser($userEtude['email']);
        }
        if ($userEtude['role'] == "patients") {
            $data['alletude'] = $this->demande->listetudeparuser($id);
        }

        $data['user'] = $user;
        $data['active_page'] = 'etudesuser';
        $this->load->view('dashboard/etudesuser', $data);
    }

    /**
     * Liste les demande concerné par l'utilisateur: onglet Utilisateur
     * @param number $id : identifiant de l'utilisateur
     * @author Lalaina
     * @version 1.1.3
     */
    public function demanduser($id)
    {
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $userEtude = $this->user->getRows(array(
            'id' => $id
        ));
        if ($userEtude['role'] == "labo") {
            // $res = $this->etude->getAllEtudeByUser($userEtude['email']);
            $etudeId = $this->etude->getAllEtudeByMail($userEtude['email']);
            $listId = array();
            foreach ($etudeId as $valId) {
                $listId[] = $valId['id'];
                // echo "id etude ====".$valId['id'];
            }
            $res = $this->demande->getByMultipleIdEtude($listId, "", 1, 0, '');
        }
        if ($userEtude['role'] == "patients") {
            $res = $this->demande->listedemandeparuser($id);
        }

        $data['alluser'] = $res;
        $data['user'] = $user;
        $data['active_page'] = 'demanduser';
        $this->load->view('dashboard/demanduser', $data);
    }
    /**
     * Liste  tous les utilisateurs : onglet Utilisateur
    * @author Lalaina
     * @version 1.1.3
     */
   
    public function user_account()
    {
        // $query = $this->input->get("query");
        // $res = $this->client->getRows($query);
        if ($this->session->userdata('isUserLoggedIn')) {
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['alluser'] = $this->user->getallRows();
            $data['user'] = $user;
            $data['active_page'] = 'user_account';
            $this->load->view('dashboard/user_account', $data);
        }else{
            redirect('users/login');
        }
    }

     /**
     * Ajouter un utilisateur : onglet Utilisateur
     * @author Lalaina
     * @version 1.1.3
     */
   
    public function ajoutuser()
    {
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);
            $date = new DateTime('now');
            $resultNow = $date->format('Y-m-d H:i:s');
            $data = array(
                'username' => $this->input->post('nom_patient'),
                'type_user' => 'patients',
                'name' => $this->input->post('prenom_patient'),
                'email' => $this->input->post('adresse_mail'),
                'password' => md5($this->input->post('password')),
                'gender' => $this->input->post('sexe_patient'),
                'created' => $resultNow,
                'status' => 0,
                'role' => 'patients'
            );

            $mdp = $this->input->post('password');
            $user_id = $this->user->insertUser($data);

            if ($user_id != null) {

                $message = utf8_encode(trans('hello')  . $this->input->post('nom_patient') . " " . $this->input->post('prenom_patient') . '! ');
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode(trans('mail_inscription') );
                $message .= "\r\n";
                $message .= utf8_encode("Voici votre login et mot de passe :") . $this->input->post('adresse_mail') . " / " . $mdp;
                $message .= "\r\n";
                $message .= utf8_encode("Votre compte n'est pas active tant que vous ne confirmez pas votre inscription.");
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode("Veuillez cliquer le lien ci-dessous lien pour confirmer votre inscription : ");
                $lien_confirm = site_url("users/confirmation") . "?user_id=" . $user_id . "&active=1";
                $message .= "\r\n";
                $message .= html_entity_decode($lien_confirm, ENT_HTML5);
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= utf8_encode('Excéllente journée !');

                /* Generate the code and Congigure email setting */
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

                /* Set email content and send */
                $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                // $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                $this->email->to($this->input->post('adresse_mail'));
                $this->email->subject('Confirmation de votre compte');
                $this->email->message($message);
                if (! $this->email->send()) {
                    $status_msg = array(
                        'msg' => 'Echec Envoi mail :' . $this->email->print_debugger()
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                } else {
                    $status_msg = array(
                        'msg' => ' | Merci! Inscription effectué avec succès. <br>Veuillez consulter votre mail pour activer votre compte.'
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                }
                $this->email->clear();
                // unset($this->email);
            } else {
                $status_msg = array(
                    'msg' => 'Echec inscription patient. Veuillez vous réinscrire.Merci!'
                );
                $this->session->set_flashdata('status_msg', $status_msg);
            }
            redirect("dashboard/user_account");
        }
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutuser';
        $data['laboinfo'] = array(
            'code' => "",
            'labo' => "",
            'laboEmail' => "",
            'display' => "none",
            'display1' => "show",
            'activePatient' => "1",
            'activeArc' => "0"
        );

        $this->load->view('users/create', $data);
    }

     /**
     * Modifier les informtion de l'utilisateur  : onglet Utilisateur
     * @param number $id : identifiant de l'utilisateur
     * @author Lalaina
     * @version 1.1.3
     */
   
    public function modifieruser($id = 0)
    {
        if (isset($_POST) && ! empty($_POST)) {
            unset($_POST["formSubmit"]);

            if (isset($_POST['id'])) {
                // $date = new DateTime('now');
                // $resultNow = $date->format('Y-m-d H:i:s');

                if ($this->input->post('status') == 1) {
                    $stat = "Active";
                } elseif ($this->input->post('status') == 0) {
                    $stat = "Desactive";
                }

                if (isset($_POST['password']) && $this->input->post('password') != "") {
                    $new_password = md5($this->input->post('password'));
                    $data = array(
                        'password' => $new_password
                    );
                    $user_id = $this->user->updatePatient($data, $id);
                }
                $dates = new DateTime('now');
                $resultNow = $dates->format('Y-m-d H:i:s');
                $data = array(
                    'name' => $this->input->post('name'),
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'gender' => $this->input->post('gender'),
                    'status' => $this->input->post('status'),
                    'role' => $this->input->post('role'),
                    'type_user' => $this->input->post('type_user'),
                    'modified' => $resultNow
                );

                $user_id = $this->user->updatePatient($data, $id);

                // test si doublon user
                if ($user_id != null) {

                    $message = trans('hello')  . $this->input->post('name') . " " . $this->input->post('username') . ', ';
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= (trans('modif_compte') );
                    $message .= "\r\n";
                    $message .= (trans('gender') ) . ": " . $this->input->post('gender');
                    $message .= "\r\n";
                    $message .= (trans('nometprenom') ) . ": " . $this->input->post('name') . "  " . $this->input->post('username');
                    $message .= "\r\n";
                    $message .= (trans('roles') ) . ": " . $this->input->post('role');
                    $message .= "\r\n";
                    $message .= (trans('label_email') ) . ": " . $this->input->post('email');
                    $message .= "\r\n";
                    if (! empty($this->input->post('password'))) {
                        $message .= (trans('label_password') ) . ": " . $this->input->post('password');
                    } else {
                        $message .= (trans('label_password_nochange') );
                    }
                    $message .= "\r\n";
                    $message .= (trans('status') ) . ": " . $stat;
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= trans('mail_inscription4') ;

                    /* Generate the code and Congigure email setting */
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

                    /* Set email content and send */
                    $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                    // $this->email->cc($this->config->item('copy_email'),'Webmaster Pharmaspecific');
                    $this->email->to($this->input->post('email'));
                    $this->email->subject(trans('modif_compte2') );
                    $this->email->message($message);
                    $this->email->send(); // si echec d envoi mail

                    $status_msg = array(
                        'msg' => "| " . trans('modif_compte1') 
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                } else {
                    $status_msg = array(
                        'msg' => trans('modif_compte3') 
                    );
                    $this->session->set_flashdata('status_msg', $status_msg);
                }

                // $status_msg = array('msg' => '| Modification utilisateur effectué avec succès');

                redirect("index.php/dashboard/user_account");
            }
        }

        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $data['active_page'] = 'ajoutuser';

        $data['users'] = $this->user->getById($id);
        $this->load->view('dashboard/edituser', $data);
    }

    /**
     *
     * Fonction NON UTILISEE
     */
    public function retirerUser($id = 0)
    {
        $status_msg = array(
            'msg' => "| " . trans('suppr') 
        );
        $this->session->set_flashdata('status_msg', $status_msg);
        $this->user->retraitUser($id);
        redirect("dashboard/user_account");
    }

    /**
     * Affiche toutes les demandes   et les actions sur chaque demande traitées
     * @param number $page : le numéro de la page de pagination en cours
     * @return l'affichage du tableau de bord onglet "audit_trail"
     * @author Elia -Lalaina
     * @version 2.1
     */
   public function audit($page = 1)
    {
        {
            if ($this->session->userdata('isUserLoggedIn')) {
                $data['user'] = $this->user->getRows(array(
                    'id' => $this->session->userdata('userId')
                ));

                // exporter tous_les_demandes()
                if (isset($_POST) && ! empty($_POST)) {
                    if (isset($_POST["Idstatut"])) {
                        if ($_POST["Idstatut"] == 'export') {
                            $this->tous_les_demandes();
                        }
                    }
                }
                $query = "";
                $soustotal = 0.00;
                $totalMontant = 0.00;
                $nbtotalpage = 0;
                $nbpage = 0;

                $con['returnType'] = 'count';
                $nbtotalpage = $this->demande->getAllRows($con);

                // Define $data['demandes'] whether a search query exists or not
                $query = "";

                if (isset($_POST) && ! empty($_POST) || isset($_GET) && ! empty($_GET)) {
                    if (isset($_POST["myInput"])) {
                        $query = $this->input->post("myInput");
                        unset($_POST['myInput']);
                    } elseif (isset($_GET["query"])) {
                        $query = $this->input->get("query");
                        unset($_GET['query']);
                    }
                    // echo "query ==".$query;
                    if ($query != "") {
                        $nbtotalpage = $this->demande->getAllSearch($query, '', '', 'count');
                        $totalMontant = $this->demande->get_totalmontant_demands($query, 0);
                        if ($nbtotalpage < $this->limit_page) {
                            $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $nbtotalpage, '');
                        } else {
                            $data["all_the_demands"] = $this->demande->getAllSearch($query, $page, $this->limit_page, '');
                        }
                    } else {
                        // echo "query vide= ".$query;
                        $datatoPage = array(

                            'conditions' => array(),
                            'limit' => $this->limit_page,
                            'start' => $page
                        );
                        $con['returnType'] = 'count';
                        $nbtotalpage = $this->demande->getAllRows($con);
                        $totalMontant = $this->demande->get_totalmontant_demands($query, 0);
                        $data["all_the_demands"] = $this->demande->getAllRows($datatoPage);
                    }
                } else {
                    // echo "query none==".$query;
                    // echo "****page = ".$page;
                    $datatoPage = array(

                        'conditions' => array(),
                        'limit' => $this->limit_page,
                        'start' => $page
                    );
                    $con['returnType'] = 'count';
                    $nbtotalpage = $this->demande->getAllRows($con);
                    $totalMontant = $this->demande->get_totalmontant_demands($query, 0);

                    $data["all_the_demands"] = $this->demande->getAllSearch('', $page, $this->limit_page, '');
                }

                $data["active_page"] = "audit";

                if ($this->limit_page > 0) {
                    $nbpage = ceil($nbtotalpage / $this->limit_page);
                }
                $fin = $page * $this->limit_page;
                if ($nbtotalpage < $page * $this->limit_page) {
                    $fin = $nbtotalpage;
                }

                $data['InfoPage'] = array(
                    'soustotal' => $soustotal,
                    'totalMontant' => $totalMontant,
                    'nbtotalpage' => $nbtotalpage,
                    'page' => $page,
                    'nbpage' => $nbpage,

                    'debut' => (($page - 1) * $nbtotalpage) + 1,
                    'fin' => $fin,
                    'prev' => $page - 1,
                    'next' => $page + 1,
                    'query' => $query,
                    'limit' => $this->limit_page
                );

                $this->load->view('dashboard/audit', $data);
            } else {
                redirect('users/login');
            }
        }
    }

    
    /**
     * Affiche toutes les actions sur la demande traitée
     * @param number $id : l'identifiant de la demande concernée
     * @return l'affichage du tableau de bord onglet "audit_trail"
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function detailAudit($id = 0)
    {
        $res = $this->Audittrail->detailAuditTrail($id);
        $getDemande = $this->demande->getById($id);
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo'] = array(
            'id_demande' => $id,
            'demand_payment_type' => $getDemande->typePaiement
        );
        $data['statusrib'] = $this->rib_status;
        $data['active_page'] = 'detailAudit';
        $this->load->view('dashboard/detailAudit', $data);
    }

    /**
     * Affiche les nombre  des demandes saisie regroupées par études selon le mois et année séléctionnée
     * @return l'affichage du tableau de bord onglet "Bilan mensuel"
     * @author Lalaina
     * @version 1.1.3
     */
   public function bilan_etude()
    {
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $data['user'] = $user;
        $listEtude = $this->client->getBilanEtude();
        $data['allcli'] = $listEtude;
        $moisSelection = $this->input->post('mois');
        $anSelection = $this->input->post('annees');
        if ($this->input->post('mois') == '') {
            $moisSelection = date('m');
            $anSelection = date('Y');
        } else {
            $moisSelection = $this->input->post('mois');
            $anSelection = $this->input->post('annees');
        }
        foreach ($listEtude as $infoEtude) {

            $idEtude = $infoEtude->id;
            $nb_dmd = $this->demande->nb_demande_paretude($moisSelection, $anSelection, $idEtude);
            $nb_new_dmd = $this->demande->nb_newdemande_paretude($moisSelection, $anSelection, $idEtude);
            $nb_dmd_valide_labo = $this->demande->nb_dmdvalidelabo_paretude($moisSelection, $anSelection, $idEtude);
            $infoEtude->nbDemande = $nb_dmd;
            $infoEtude->nb_new_dmd = $nb_new_dmd;
            $infoEtude->nb_dmd_valide_labo = $nb_dmd_valide_labo;
            $infoEtude->moisSelection = $moisSelection;
            $infoEtude->anSelection = $anSelection;
        }
        if ($this->input->post('mois') == '') {
            $data['selection'] = array(
                'm' => date('m'),
                'an' => date('Y')
            );
        } else {
            $data['selection'] = array(
                'm' => $this->input->post('mois'),
                'an' => $this->input->post('annees')
            );
        }
        $data['active_page'] = 'bilan_etude';
        $this->load->view('dashboard/bilan_etude', $data);
    }

    /**
     * FONCTION NON UTILISEE
     */
    public function supprimerAudit($id = 0)
    {
        $status_msg = array(
            'msg' => "| " . trans('suppr') 
        );
        $this->session->set_flashdata('status_msg', $status_msg);
        $this->Audittrail->deleteAuditTrail($id);
        redirect("dashboard/audit");
    }

    /**
     * Authentification de l'admin avec d'autre compte utilisateur
     * @param string $email
     * @return array|bool
     * @author Smartellia
     * @version 1.0
     */
    public function oauth()
    {
        $email = $this->input->post('email');
        $authenticate = $this->authenticate($email);

        if (! is_bool($authenticate) && ! empty($authenticate)) {
            redirect('dashboard');
        }

        // si utilisateur qui n'est pas enregistrÃ©s dans PRS.
        // Rediriger sur la page courrante de l'admin
        redirect('dashboard');
    }

    /**
     * RÃ©cuperer l'information de l'utilisateur ou en va se connecter.
     *
     * @param string $email
     * @return array|bool
     * @author Smartellia
     * @version 1.0
     */
    private function authenticate($email)
    {
        $object = $this->user;
        if ($object) {
            $parameters['conditions'] = array(
                'email' => $object->email,
                'password' => $object->password,
                'status' => '1'
            );

            $checkLogin = $this->user->getRows($parameters);

            if (! is_bool($checkLogin) && null !== $checkLogin) {
                // DÃ©truire la session en cours : session admin
                $datas['isUserLoggedIn'] = true;
                $datas['userId'] = $checkLogin[0]['id'];
                $datas['userName'] = $checkLogin[0]['name'] . ' ' . $checkLogin[0]['username'];
                $datas['userRole'] = $checkLogin[0]['role'];

                $this->session->set_userdata($datas);

                return $checkLogin[0];
            }
        }

        return true;
    }

    /**
     * Affiche  les dates de relance pour la demande concernée
     * @param number $id : l'identifiant de la demande concernée
     * @author Lalaina
     * @version 1.1.3
     */
    public function historiqueRelance($id = 0)
    {
        $data['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($id);
        $this->load->view('dashboard/pending_labo', $data);
    }

    /**
     *
     * FUNCTION NON UTILISEE
     */
    private function checkDemandStatus($id, $status)
    {
        $statusDemand = $this->demande->getById($id);

        if (is_array($status)) {
            if (is_object($statusDemand)) {
                if (! in_array($statusDemand->statut, $status)) {
                    redirect("users");
                }
            } else {
                redirect("users");
            }
        } else {
            if (is_object($statusDemand)) {
                if ($statusDemand->statut != $status) {
                    redirect("users");
                }
            } else {
                redirect("users");
            }
        }
    }

    /**
     * Envoyer un email de notification au patient
     * @param string $sDestinataire : adresse email du destinataire,
     * @param string $sExpediteur : adresse email de l'expediteur,
     * @param string $SujetMail : Le sujet du mail
     * @param string $sMsgNotification : le message corps du mail
     * @return boolean $envoieMail : vrai si l'email est envoyer , faux en cas d'echec d'evnoi mail
     * @author Elia
     * @version 1.1.3
     */
    public function envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification)
    {
        // SMTP & mail configuration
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

        /* Set email content and send */
        $this->email->from($sExpediteur, 'Pharmaspecific');
        $this->email->cc('formulairepatient2@pharmaspecific.fr');
        // $this->email->bcc('remboursementpatient@pharmaspecific.fr',1);
        // $this->email->cc('erandrianirina@pharmaspecific.fr');//test
        $this->email->to($sDestinataire);
        $this->email->subject($SujetMail);
        $this->email->message($sMsgNotification);

        $envoieMail = false;
        if ($this->email->send()) {
            $envoieMail = true;
        }

        // $this->email->clear();
        return $envoieMail;
    }

    /**
     * Affiche  les utilisateurs
     * @author Lalaina
     * @version 1.1.3
     */
    public function clients()
    {
        $query = $this->input->get("query");
        $res = $this->client->getRows($query);
        $user = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        //$data['allcli'] = $res;
        $data['user'] = $user;

        $email_labo = "";
        $dataetude=array();
        $ii=0;
        foreach ($res as $info) {
            $email_labo = $info->laboEmail;
            $mails = explode(",", $email_labo);
            $count = count($mails);
            $laboEmail = "";
            for ($i = 0; $i < $count; $i ++) {
                if ($i == 0) {
                    $laboEmail .= $mails[$i];
                } else {
                    $laboEmail .= "," . $mails[$i];
                }

                // echo $maile." </br>";
                $con['conditions'] = array(
                    'email' => $mails[$i]
                );
                $checkLogin = $this->user->getRows($con);
                if ($checkLogin == false) {
                    $laboEmail .= "<i> (Utilisateur PRS non inscrit)</i>";
                }
            }
            //$info->laboEmail = $laboEmail;
            $dataetude[$ii]["id"]=$info->id;
            $dataetude[$ii]["code"]=$info->code;
            $dataetude[$ii]['nomEtude']=$info->nomEtude;
            $dataetude[$ii]['labo']=$info->labo;
            $dataetude[$ii]['laboEmail']=$laboEmail;
            $dataetude[$ii]['description']=$info->description;
            $dataetude[$ii]['idDevise']=$info->idDevise;
            $dataetude[$ii]['monnaie']=$info->monnaie;
            $dataetude[$ii]['affiche_patient']=$info->affiche_patient;
            $dataetude[$ii]['cout_kmVP']=$info->cout_kmVP;
            $dataetude[$ii]['cout_Kmfixe']=$info->cout_Kmfixe;
            //$dataetude[$ii]["title_matpe"]=$info->title_matpe;
            //$dataetude[$ii]["title_matpe_prestation"]=$info->title_matpe_prestation;
            $dataetude[$ii]["taskOrder"]=$info->taskOrder;
            //$dataetude[$ii]["changeOrder"]=$info->changeOrder;
            $dataetude[$ii]["purchaseOrder"]=$info->purchaseOrder;
            $dataetude[$ii]["billCode"]=$info->billCode;
            $dataetude[$ii]["dateTaskOrder"]=$info->dateTaskOrder;
            //$dataetude[$ii]["dateChangeOrder"]=$info->dateChangeOrder;
            $dataetude[$ii]["datePurchaseOrder"]=$info->datePurchaseOrder;
            $dataetude[$ii]["dateBillCode"]=$info->dateBillCode;
            $dataetude[$ii]["justificatifTaskOrder"]=$info->justificatifTaskOrder;
            $dataetude[$ii]["justificatifPurchaseOrder"]=$info->justificatifPurchaseOrder;
            $dataetude[$ii]["justificatifBillCode"]=$info->justificatifBillCode;
            $dataetude[$ii]["pays"]=$info->pays;
            $parametrageetude = $this->parametrageetude->getParametrageByIdetude($info->id);
            $amendement = $this->amendementModel->getByIdObjet($info->id);
            $dataetude[$ii]['param']=$parametrageetude;
            
            $dataetude[$ii]['montant_amendement']=null;
            $dataetude[$ii]['date_derniere_amendement']=null;
            if ($amendement) {
                $dataetude[$ii]['montant_amendement']=$amendement->sum_montant;
                $dataetude[$ii]['date_derniere_amendement']=$amendement->date_derniere;
                $dataetude[$ii]["justificatifChangeOrder"]=$amendement->justificatif;
            }
            //$dataetude[$ii]['param']=array();
            $ii++;
        }
        $data['allcli'] = $dataetude;
        $data['active_page'] = 'clients';
        $this->load->view('dashboard/etudes', $data);
    }

    /**
    * Affichage Avance de fond par etude : onglet Budget/Budget avance
    * @author Bruce
    * @version 1.1.4
    */

    public function budget($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
          
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $allGroupe = $this->groupeEtudeModel->findAllGroupe();
            $query=0;
            $objet_avance = array();
            $idGroupe=0;
            $nomGroupe="";
            $somme_avance_recu=0;
            $data_budget = array();
            $data_avance=array();
            if (isset($_GET) && ! empty($_GET)) {
                if ($_GET['query']!=0) {
                    $query=$_GET['query'];
                }
                foreach ($allGroupe as $key => $val) {
                    if ($val->id === $_GET['query']) {
                        $idGroupe=$val->id;
                        $nomGroupe=$val->nom;
                        $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                        $objet_avance= array_column($objet_avanc, 'objet');
                    }
                }
                
            }else{
                
                if (isset($_POST) && ! empty($_POST)) {
                    foreach ($allGroupe as $key => $val) {
                        if ($val->id === $_POST["idGroupe"]) {
                      
                            $idGroupe=$val->id;
                            $nomGroupe=$val->nom;
                            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                            $objet_avance= array_column($objet_avanc, 'objet');
                        }
                    }
                    $query=$_POST["idGroupe"];
                    $page_search=1;
                    $m=$this->input->post('mois');
                    $mois_encour=$m;
                    $annee_encour=$this->input->post('annees');
                    
                }else{
                    foreach ($allGroupe as $key => $val) {
                        if ($key === 0) {
                            $idGroupe=$val->id;
                            $nomGroupe=$val->nom;
                            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                            $objet_avance= array_column($objet_avanc, 'objet');
                        }
                    }
                    $mois_encour= date('m');
                    $annee_encour= date('Y');
                }
            }
            $sum_rembourse=$this->demande->sumRembourseByDateGroupe($annee_encour,$mois_encour,$idGroupe);
            $sum_rembourse_total=$this->demande->sumRembourseByGroupe($idGroupe);
            $sumTolalARembourse20mois=$this->demande->sumTotalARembourse20mois($idGroupe);
            $nombre_mois_paiement=$this->demande->nombreMoisRembourseByGroupe($idGroupe);
            
            if (!empty($objet_avance)) {
                $data_avance= $this->budget_avance->budget_avanceByObjet($objet_avance);
            }
         
            if (!empty($data_avance)) {
                
                foreach ($data_avance as $key2 => $value) {
                    
                    $data_budget[$key2]['nomGroupe'] = $nomGroupe;
                    $data_budget[$key2]['id'] =  $value->id;
                    $data_budget[$key2]['title']  =  $value->title;
                    $data_budget[$key2]['full_invoice_ref'] =  $value->full_invoice_ref;
                    $data_budget[$key2]['total_with_vat'] =  $value->total_with_vat;
                    $data_budget[$key2]['invoiced_on'] =  $value->invoiced_on;
                    $data_budget[$key2]['montant_recu'] = 0;
                    if ($value->paid_on) {
                        $data_budget[$key2]['montant_recu'] = $value->total_with_vat;
                    }
                    $data_budget[$key2]['libelle'] =  $value->libelle;
                    $data_budget[$key2]['ecart'] =  $value->total_with_vat - $data_budget[$key2]['montant_recu'] ;
                    $data_budget[$key2]['paid_on'] =  $value->paid_on;
                    $somme_avance_recu += floatval($data_budget[$key2]['montant_recu']);
                }
            }
    
            $response = array();
            $response['user'] = $users;
            $response['active_page'] = 'budget';
            $response['responsee'] =$data_budget;
            
            if ($this->input->post('mois') == '') {
                $response['selection'] = array(
                    'm' => $mois_encour,
                    'an' => $annee_encour
                );
            } else {
                $m=$this->input->post('mois');
                $response['selection'] = array(
                    'm' => $m,
                    'an' => $this->input->post('annees')
                );
            }
            $response["groupe"] = $allGroupe;
            $response["groupe_Encours"] = $idGroupe;
            
            $response['sum_rembourse'] = 0;
            $response['somme_avance_recu'] = $somme_avance_recu;
            $response['sum_rembourse_total'] = 0;
            $response['sumTolalARembourse20mois'] = 0;
            
            if (!empty($sum_rembourse)) {
                if ($sum_rembourse[0]->cout_rembourse) {
                    $response['sum_rembourse'] =$sum_rembourse[0]->cout_rembourse;
                }
            }
            
            if (!empty($sum_rembourse_total)) {
                if ($sum_rembourse_total[0]->cout_rembourse) {
                    $response['sum_rembourse_total'] =$sum_rembourse_total[0]->cout_rembourse;
                }
            }
           
            if (!empty($sumTolalARembourse20mois)) {
                if ($sumTolalARembourse20mois[0]->cout_rembourse) {
                    $response['sumTolalARembourse20mois'] =$sumTolalARembourse20mois[0]->cout_rembourse;
                }
            }
            $response['ecart_remboursement'] = $response['sumTolalARembourse20mois']-$response['sum_rembourse_total'];
            $sum_moyenne_rembourse_mois = $response['sum_rembourse_total'];
            $sum_previ_rembourse_5mois= $response['sum_rembourse_total']*5;
           
            if (!empty($nombre_mois_paiement)) {
                $nombre_mois=$nombre_mois_paiement[0]->nombre_mois_paiement;
                if (intval($nombre_mois)>0) {
                    $sum_moyenne_rembourse_mois = $response['sum_rembourse_total']/(intval($nombre_mois));
                    $sum_previ_rembourse_5mois = ($response['sum_rembourse_total']/(intval($nombre_mois)))*5;
                }
            }
            
            $response['sum_moyenne_rembourse_mois'] = $sum_moyenne_rembourse_mois;
            
            $response['sum_previ_rembourse_5mois'] = $sum_previ_rembourse_5mois;
			$UserData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $UserData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');
            $this->load->view('dashboard/budget', $response);
			
        }else{
            redirect('users/login');
        }
    }

    /**
    * Affichage prestation de fond par etude : onglet Budget/Budget prestation
    * @author Bruce
    * @version 1.1.4
    */
    public function budget_facture($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            //-Liste etude-//
            $allEtude= $this->etude->getAllEtude();
            
            $query=0;
            $objet_prestation=array();
            $idEtude=0;
            $somme_facture_recu =0;
            $data_budget=array();
            $data_facture=array();
            if (isset($_GET) && ! empty($_GET)) {
                if ($_GET['query']!=0) {
                    $query=$_GET['query'];
                }
                foreach ($allEtude as $key => $val) {
                    if ($val->id === $_GET['query']) {
                        $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                        $objet_prestation= array_column($objet_prest, 'objet');
                    }
                }
                $idEtude=$_GET['query'];
                
            }else{
                
                if (isset($_POST) && ! empty($_POST)) {
                    foreach ($allEtude as $key => $val) {
                        if ($val->id === $_POST["idEtude"]) {
                        $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                        $objet_prestation= array_column($objet_prest, 'objet');
                        }
                    }
                    $idEtude=$_POST["idEtude"];
                    $query=$_POST["idEtude"];
                    $page_search=1;
                }else{
                    foreach ($allEtude as $key => $val) {
                        if ($key === 1) {
                            $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                            $objet_prestation= array_column($objet_prest, 'objet');
                            $idEtude=$val->id;
                        }
                    }
                }
            }
            if (!empty($objet_prestation)) {
                $data_facture= $this->budget_facture->budget_prestationByObjet($objet_prestation);
            }            
            $etude_row = $this->client->findById($idEtude);
            $codeEtude="";
            if ($etude_row) {
                $codeEtude=$etude_row->code;
            }
            $somm_fact_demarrage=0;
            if (!empty($data_facture)) {
                foreach ($data_facture as $key2 => $value) {
                
                    $data_budget[$key2]['nomEtude'] = $codeEtude;
                    $data_budget[$key2]['id'] =  $value->id;
                    $data_budget[$key2]['title']  =  $value->title;
                    $data_budget[$key2]['full_invoice_ref'] =  $value->full_invoice_ref;
                    $data_budget[$key2]['total_with_vat'] =  $value->total_with_vat;
                    $data_budget[$key2]['total'] =  $value->total;
                    $data_budget[$key2]['invoiced_on'] =  $value->invoiced_on;
                    $data_budget[$key2]['montant_recu'] = 0;
                    if ($value->paid_on) {
                        $data_budget[$key2]['montant_recu'] = $value->total_with_vat;
                    }
                    $data_budget[$key2]['libelle'] =  $value->libelle;
                    
                    $data_budget[$key2]['ecart'] =  $value->total_with_vat - $data_budget[$key2]['montant_recu'] ;
                    $data_budget[$key2]['paid_on'] =  $value->paid_on;
                    $somme_facture_recu += floatval($data_budget[$key2]['montant_recu']);
                    //$facture_demarrage = strpos($value->libelle, "administratives fees");
                    $patternFacture_demarrage = "/administrative fees/i";
                    if (preg_match($patternFacture_demarrage, $value->libelle)) {
                        $somm_fact_demarrage +=floatval($data_budget[$key2]['montant_recu']);
                    }
                }
            }
            
    
            $response = array();
            
            $response['user'] = $users;
            $response['active_page'] = 'budget';
            $response['responsee'] =$data_budget;
        
            $response["etudes"] = $allEtude;
            $response["etude_Encours"] = $idEtude;
            $response['somme_facture_recu'] = $somme_facture_recu;
            $response['somm_total_fact_prest'] = $somme_facture_recu-$somm_fact_demarrage;
         //Redirection vers page de modification mot de passe si mot de passe expirée
			$UserData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $UserData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');
			/*if ($dateNow > $dateModifPwd) {
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                $this->load->view('dashboard/budget_facture', $response);
			//}
        }else{                    
            redirect('users/login');
        }
    }
    
    /**
    * Affichage Surveillance de fond par etude : onglet Budget surveillance
    * @author Bruce
    * @version 21.1.4
    */
    function budget_surveillance(){
        if ($this->session->userdata('isUserLoggedIn')) {
            //-set time limit 
            set_time_limit(0);
            ini_set ('memory_limit', '1000000M');

            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $allEtude= $this->etude->getAllEtude();
            $data_budget_surveillance=array();
            $response['user'] = $users;
            $response['active_page'] = 'budget_surveillance';
            $options=array(
                'page'=>1,
                'title'=>2,  
            );
            //$surveillance= $this->budget_avance->surveillance(); 

            foreach($allEtude as $key=>$value){
                $data[$key]['id']=$value->id;
                $data[$key]['code']=$value->code;
                $data[$key]['nomEtude']=$value->nomEtude;
                $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($value->id_groupe_etude);
                $data[$key]['sum_avance']=0;
                $data[$key]['sum_montant_recu']=0;
                $data[$key]['sum_prestation_recu']=0;
                $data[$key]['objet_avance']=null;
                $data[$key]['objet_prestation']=null;
                $data_avance= array();
                $data_prestation= array();
                $data_allAvance= array();
                $objet_avance= array();
                if ($objet_avanc) {
                    $objet_avance= array_column($objet_avanc, 'objet');
                    $data[$key]['objet_avance']=$objet_avance;
                    $data_avance= $this->budget_avance->sum_budget_avanceByObjet($objet_avance);
                    $data_allAvance= $this->budget_avance->budget_avanceByObjet($objet_avance);
                    if ($data_avance) {
                        $data[$key]['sum_avance']=$data_avance[0]->sum_montant;
                        $data[$key]['sum_montant_recu']=$data_avance[0]->sum_montant_recu; 
                    }
                }
                $objet_prestat = $this->objetPrestationModel->findById_etude($value->id);
                $data[$key]['sum_prestation']=0;
                if ($objet_prestat){
                    $objet_prestation= array_column($objet_prestat, 'objet');
                    $data[$key]['objet_prestation']=$objet_prestation;
                    $data_prestation= $this->budget_facture->sum_budget_prestationByObjet($objet_prestation);
                    if ($data_prestation){
                        $data[$key]['sum_prestation']=$data_prestation[0]->sum_montant;
                        $data[$key]['sum_prestation_recu']=$data_prestation[0]->sum_montant_recu;
                    }
                }
                $data[$key]['montant_contrat']=$value->taskOrder;
                $amendement = $this->amendementModel->getByIdObjet($value->id);
                if ($amendement) {
                    $data[$key]['montant_contrat']= floatval($value->taskOrder)+floatval($amendement->sum_montant);
                }
                $data[$key]['fond_restant_contrat']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_avance'])-floatval($data[$key]['sum_prestation']);
                $data[$key]['som_restante_avant_limite_to']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_montant_recu'])-floatval($data[$key]['sum_prestation_recu']);
                $sum_rembourse_total=$this->demande->sumRembourseByGroupe($value->id_groupe_etude);
                $sum_rembourse_total_value = 0;

                if (!empty($sum_rembourse_total)) {
                    if ($sum_rembourse_total[0]->cout_rembourse) {
                        $sum_rembourse_total_value =$sum_rembourse_total[0]->cout_rembourse;
                    }
                }
                $data[$key]['sum_previ_rembourse_5mois']= $sum_rembourse_total_value*5;
                $data[$key]['tresorerie_j'] = 0;
                if ($data_avance) {
                    $data[$key]['tresorerie_j']=floatval($data_avance[0]->sum_montant_recu) - floatval($sum_rembourse_total);
                }
                $data[$key]['tresorerie_f']=0;
                $data_sum_montantligneValidee=$this->demande->sum_montantligneValidee($value->id_groupe_etude);
                if ($data_sum_montantligneValidee) {
                    $data[$key]['tresorerie_f']= $data[$key]['tresorerie_j'] - floatval($data_sum_montantligneValidee->sum_montantligneValidee);
                }
                $maxDatetraitement=$this->demande->maxDatetraitement($value->id_groupe_etude);
                $data[$key]['maxDatetraitement']=null;
                if ($maxDatetraitement) {
                    $data[$key]['maxDatetraitement']=$maxDatetraitement->maxDatetraitement;
                }
                $maxDatetraitement2=$this->demande->maxDatetraitement2($value->id_groupe_etude);
                $data[$key]['maxDatetraitement2']=null;
                if ($maxDatetraitement2) {
                    $data[$key]['maxDatetraitement2']=$maxDatetraitement2->maxDatetraitement2;
                }
                
                $max_updated_at= $this->budget_avance->maxupdatedDate_budget_avanceByObjet($objet_avance);
                $data[$key]['max_updated_at_avance'] = null;
                if ($max_updated_at) {
                    $data[$key]['max_updated_at_avance']=$max_updated_at[0]->max_updated_at;
                }
                $datemax = max($data[$key]['maxDatetraitement'], $data[$key]['maxDatetraitement2'], $data[$key]['max_updated_at_avance']);
                //echo $datemax;
                //$datemaxObj = new DateTime($datemax);
                
                $data[$key]['date_maj_budget']= null;
                if ($datemax) {
                   $datemaxObj = DateTime::createFromFormat('d/m/Y', $datemax);
                    $datemaxFormattee = $datemaxObj->format('d/m/Y');
                    $data[$key]['date_maj_budget'] = $datemaxFormattee;
                } 
                $data[$key]['fond_non_payer'] = 0;
                if ($data_avance) {
                    $data[$key]['fond_non_payer'] = floatval($data[$key]['sum_avance']) - floatval($data_avance[0]->sum_montant_recu);
                }
                
                $min_nbr_retard = $this->budget_avance->minNbrRetard_budget_avanceByObjet($objet_avance);
                $data[$key]['nbr_retard']=0;
                if ($min_nbr_retard) {
                    $data[$key]['min_nbr_retard']=$min_nbr_retard[0]->min_nbr_retard;
                    $dateFacture = new DateTime($min_nbr_retard[0]->min_nbr_retard);

                    $dateEcheance = clone $dateFacture;
                    $dateEcheance->modify('+30 days');
                    $dateActuelle = new DateTime();
                    
                    // Calcul du retard en jours si la date actuelle dépasse la date d'échéance
                    if ($dateActuelle > $dateEcheance) {
                        $interval = $dateEcheance->diff($dateActuelle);
                        $data[$key]['nbr_retard'] = $interval->days;
                    }
                }

            }

            $response['data_budget_surveillance'] = $data;
            //Redirection vers page de modification mot de passe si mot de passe expirée
			$UserData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $UserData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');
			/*if ($dateNow > $dateModifPwd) {
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                $this->load->view('dashboard/budget_surveillance', $response); 
			//} 
        }else{            
            redirect('users/login');
        }
    }
     /**
    * Recuperation somme rembourse par mois/année/etude
    * @author Bruce
    * @version 1.1.3
    */
    function getSomRemboursebyMoiAnnee(){
        $mois = $this->input->post('mois');
        $annees = $this->input->post('annees');
        $idGroupe =$this->input->post('idGroupe');
        $sum_rembourse=$this->demande->sumRembourseByDateGroupe($annees,$mois,$idGroupe);
        echo json_encode($sum_rembourse);
    }
    /**
     * Export excel Budget avance
     * @author Bruce
     * @version 1.1.4
     */
    function extractExcelBudget()
    {   
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Reporting-budget.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_budget/excel/";
                
            //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
            
            $styleTitre = array
            (

                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => array('rgb' => 'FFFFFF'))
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        
                ),
            'font' => array
                (
                    //'name'  => 'Arial Narrow',
                    //'bold'  => true,
                    'size'  => 11,
                    'color' => array('rgb' => 'FFFFFF')
                ),
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => '961D7B')
                    'color' => array('rgb' => '1b3a4d')
                )
            );
            
            $stylecontenu = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                        //     'bold'  => true,
                        //     'size'  => 12,
                            'color' => array('rgb' => 'FFFFFF')
                        )
            );
            $mois = json_decode($this->input->post('mois',true));
            $valuemois = "";
            switch ($mois) {
                case 1:
                    $valuemois = trans("janv");
                break;
                case 2:
                    $valuemois = trans("fev");
                break;
                case 3:
                    $valuemois = trans("mars");
                break;
                case 4:
                    $valuemois = trans("avr");
                break;
                case 5:
                    $valuemois = trans("mai");
                break;
                case 6:
                    $valuemois = trans("juin");
                break;
                case 7:
                    $valuemois = trans("juil");
                break;
                case 8:
                    $valuemois = trans("aout");
                break;
                case 9:
                    $valuemois = trans("sept");
                break;
                case 1:
                    $valuemois = trans("oct");
                break;
                case 1:
                    $valuemois = trans("nov");
                break;
                case 1:
                    $valuemois = trans("dec");
                break;
            }
            
            $annees = json_decode($this->input->post('annees',true));
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('study'),
                trans('title'),
                trans('numero_avance'),
                trans('montant_avance'),
                trans('date_envoie_facture'),
                trans('montant_recu'),
                trans('ecart'),
                trans('date_reception_avance'),
                trans('somme_avance_recu'),
                trans('somme_total_remboursement_effectue'),
                trans('somme_total_remboursement_effectue').' '.$valuemois.' '.$annees,
                trans('Somme_rembourse_20_mois'),
                trans('ecart_remboursement_restant'),
                trans('somme_moyenne_rembourse_mois'),
                trans('somme_previsionnelle_rembourser_5mois'),
                trans('fond_restant'),
                trans('fond_restant_tresorie_futur')
            );
            
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('C')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('F')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('I')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(20);
            /*$object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:Q1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:Q1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            $avance = array();
            $avance = json_decode($this->input->post('avance',true));
            $somme_avance_recu = json_decode($this->input->post('somme_avance_recu',true));
            $sum_rembourse_total = json_decode($this->input->post('sum_rembourse_total',true));
            $value_sum_rembourse_mois = json_decode($this->input->post('value_sum_rembourse_mois',true));
            
            $sumTolalARembourse20mois = json_decode($this->input->post('sumTolalARembourse20mois',true));
            $ecart_remboursement = json_decode($this->input->post('ecart_remboursement',true));
            $sum_moyenne_rembourse_mois = json_decode($this->input->post('sum_moyenne_rembourse_mois',true));       
            $sum_previ_rembourse_5mois = json_decode($this->input->post('sum_previ_rembourse_5mois',true));
            $fond_restant = json_decode($this->input->post('fond_restant',true));
            $fond_tresorie = json_decode($this->input->post('fond_tresorie',true));
            $ligne =2;
            $format = 'dd/mm/yyyy';
                        
                    if (is_array($avance) || is_object($avance))
                    {   
                        $montant=0;
                        foreach ($avance as $key => $value)
                        {                          
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->nomEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->title);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->full_invoice_ref);
                                $object->getActiveSheet()->getStyle('D'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, strval($value->total_with_vat));
                                
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($format);
                                $invoiced_on=null;
                                if ($value->invoiced_on) {
                                    $invoiced_on   = new DateTime($value->invoiced_on);
                                    $invoiced_on   = $invoiced_on->format('d/m/Y');                                    
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $invoiced_on);
                                
                                $object->getActiveSheet()->getStyle('F'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, strval($value->montant_recu));
                                $object->getActiveSheet()->getStyle('G'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, strval($value->ecart));
                                
                                $paid_on=null;
                                if ($value->paid_on) {                                    
                                    $paid_on   = new DateTime($value->paid_on);
                                    $paid_on   = $paid_on->format('d/m/Y');
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(8, $ligne)->getNumberFormat()->setFormatCode($format);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $paid_on);
                                $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                                $ligne ++;
                            
                        } 
                    }
                    if ($ligne==2) {
                        $ligne++;
                    }
                    $object->getActiveSheet()->mergeCells("I2".":I".($ligne-1));
                    $object->getActiveSheet()->mergeCells("J2".":J".($ligne-1));
                    $object->getActiveSheet()->mergeCells("K2".":K".($ligne-1));
                    $object->getActiveSheet()->mergeCells("L2".":L".($ligne-1));
                    $object->getActiveSheet()->mergeCells("M2".":M".($ligne-1));
                    $object->getActiveSheet()->mergeCells("N2".":N".($ligne-1));
                    $object->getActiveSheet()->mergeCells("O2".":O".($ligne-1));
                    $object->getActiveSheet()->mergeCells("P2".":P".($ligne-1));
                    $object->getActiveSheet()->mergeCells("Q2".":Q".($ligne-1));                
                    //$object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
                    $object->getActiveSheet()->getStyle('I2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('J2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('K2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('L2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('M2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('N2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('O2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('P2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->getStyle('Q2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                            
                    $object->getActiveSheet()->setCellValueByColumnAndRow(9, 2, strval($somme_avance_recu));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(10, 2, strval($sum_rembourse_total));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(11, 2, strval($value_sum_rembourse_mois));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(12, 2, strval($sumTolalARembourse20mois));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(13, 2, strval($ecart_remboursement));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(14, 2, strval($sum_moyenne_rembourse_mois));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(15, 2, strval($sum_previ_rembourse_5mois));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(16, 2, strval($fond_restant));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(17, 2, strval($fond_tresorie));
            
        
                    $object_writer = new Xlsx($object);

                $object_writer->save(dirname(__FILE__) ."/../../export_budget/excel/".$fileName);
                echo $fileName;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Export PDF Budget avance
     * @author Bruce
     * @version 1.1.4
     */
    public function pdf_budget()
    {
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
            $pdfName = "Reporting_budget.pdf" ;

            $directoryName = dirname(__FILE__) ."/../../export_budget/pdf/";
                
            //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
            // create new PDF document
            //$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Pharmaspecific Author');

            $pdf->SetTitle('BUDGET PHARMASPECIFIC');
            $pdf->SetSubject('Budget');
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            // disable header and footer
            $pdf->setPrintHeader(false);

            // set header and footer fonts
            $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10,0,10,true);
            $pdf->SetHeaderMargin(55);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
                require_once(dirname(__FILE__).'/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse= trans('adresse_pdf');//"PHARMASPECIFIC - Remboursement Patient";

            $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf');
            $infos = trans('infos_pdf');
            $infos1 = trans('infos1_pdf');

            $avance = array();
            $avance = json_decode($this->input->post('avance',true));
            $somme_avance_recu = json_decode($this->input->post('somme_avance_recu',true));
            $sum_rembourse_total = json_decode($this->input->post('sum_rembourse_total',true));
            $value_sum_rembourse_mois = json_decode($this->input->post('value_sum_rembourse_mois',true));
            $sumTolalARembourse20mois = json_decode($this->input->post('sumTolalARembourse20mois',true));
            $ecart_remboursement = json_decode($this->input->post('ecart_remboursement',true));
            $sum_moyenne_rembourse_mois = json_decode($this->input->post('sum_moyenne_rembourse_mois',true));        
            $sum_previ_rembourse_5mois = json_decode($this->input->post('sum_previ_rembourse_5mois',true));
            $fond_restant = json_decode($this->input->post('fond_restant',true));
            $fond_tresorie = json_decode($this->input->post('fond_tresorie',true));
            $mois = json_decode($this->input->post('mois',true));
            $valuemois = "";
            switch ($mois) {
                case 1:
                    $valuemois = trans("janv");
                break;
                case 2:
                    $valuemois = trans("fev");
                break;
                case 3:
                    $valuemois = trans("mars");
                break;
                case 4:
                    $valuemois = trans("avr");
                break;
                case 5:
                    $valuemois = trans("mai");
                break;
                case 6:
                    $valuemois = trans("juin");
                break;
                case 7:
                    $valuemois = trans("juil");
                break;
                case 8:
                    $valuemois = trans("aout");
                break;
                case 9:
                    $valuemois = trans("sept");
                break;
                case 1:
                    $valuemois = trans("oct");
                break;
                case 1:
                    $valuemois = trans("nov");
                break;
                case 1:
                    $valuemois = trans("dec");
                break;
            }
            
            $annees = json_decode($this->input->post('annees',true));
            
            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">PHARMASPECIFIC BUDGET</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('study').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('title').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('numero_avance').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('montant_avance').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('date_envoie_facture').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('montant_recu').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('ecart').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('date_reception_avance').'
                            </th>
                        </tr>';

            foreach ($avance as $key => $value) {
                $paid_on   = new DateTime($value->paid_on);
                $paid_on   = $paid_on->format('d/m/Y');
                $invoiced_on   = new DateTime($value->invoiced_on);
                $invoiced_on   = $invoiced_on->format('d/m/Y');
                $html.='
                    <tr style="height:100px !important;">
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                        '.$value->nomEtude.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->title.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->full_invoice_ref.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->total_with_vat.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$invoiced_on.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->montant_recu.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->ecart.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$paid_on.'
                        </td>                        
                    </tr>';
            }
            $html.= '</table>';

            
            $html.='<p></p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('somme_avance_recu').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('somme_total_remboursement_effectue').'&nbsp;'.$valuemois.'&nbsp;'.$annees.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('Somme_rembourse_20_mois').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('ecart_remboursement_restant').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('somme_moyenne_rembourse_mois').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('somme_previsionnelle_rembourser_5mois').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('fond_restant').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('fond_restant_tresorie_futur').'
                            </th>
                        </tr>
                        <tr style="height:100px !important;">
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240); " >
                            '.$somme_avance_recu.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$sum_rembourse_total.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$sumTolalARembourse20mois.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$ecart_remboursement.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$sum_moyenne_rembourse_mois.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$sum_previ_rembourse_5mois.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$fond_restant.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$fond_tresorie.'
                            </th>                       
                        </tr>
                    </table>';
            
            //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

            $pdf->writeHTML($html, true, false, true, false, '');

            // reset pointer to the last page
            $pdf->lastPage();
            
            $pdf->Output(dirname(__FILE__)."/../../export_budget/pdf/".$pdfName, "F");
            //$this->load->view($rib);

            echo $pdfName;


            //============================================================+
            // END OF FILE
            //============================================================+        
        }else{
        
            redirect('users/login');
    
        }
        
    }
    /**
    * Export PDF Budget prestation
    * @author Bruce
    * @version 1.1.4
    */
    public function pdf_budget_facture()
    {
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
            //$this->load->view('patients/FormulairePDF/budgetpdf');      
            // Include the main TCPDF library (search for installation path).
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
            require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
            $pdfName = "Reporting_budget_prestation.pdf" ;

            $directoryName = dirname(__FILE__) ."/../../export_budget/pdf/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
            // create new PDF document
            //$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Pharmaspecific Author');

            $pdf->SetTitle('BUDGET PHARMASPECIFIC');
            $pdf->SetSubject('Budget');
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            // disable header and footer
            $pdf->setPrintHeader(false);

            // set header and footer fonts
            $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10,0,10,true);
            $pdf->SetHeaderMargin(55);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
                require_once(dirname(__FILE__).'/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse= trans('adresse_pdf');//"PHARMASPECIFIC - Remboursement Patient";

            $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf');
            $infos = trans('infos_pdf');
            $infos1 = trans('infos1_pdf');

            $prestation = array();
            $prestation = json_decode($this->input->post('prestation',true));
            $somme_facture_recu = json_decode($this->input->post('somme_facture_recu',true));
            
            
            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">PHARMASPECIFIC BUDGET</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('title') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('numero_facture') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('montant_ttc_facture') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('date_envoie_facture') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('montant_recu') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('ecart') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('date_reception_montant') .'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            '.trans('montant_ht_facture') .'
                            </th>
                        </tr>';

            foreach ($prestation as $key => $value) {
                $paid_on=null;
                $invoiced_on=null;
                if ($value->paid_on) {
                    $paid_on   = new DateTime($value->paid_on);
                    $paid_on   = $paid_on->format('d/m/Y');
                }
                if ($value->invoiced_on) {
                    $invoiced_on   = new DateTime($value->invoiced_on);
                    $invoiced_on   = $invoiced_on->format('d/m/Y');
                }
                $html.='
                    <tr style="height:100px !important;">
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                        '.$value->nomEtude.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->title.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->full_invoice_ref.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->total_with_vat.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$invoiced_on.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->montant_recu.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->ecart.'
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$paid_on.'
                        </td> 
                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        '.$value->total.'
                        </td>                       
                    </tr>';
            }
            $html.= '<tr style="height:100px !important;">
                        <td style="text-align: left;font-size:8px; font-weight: bold; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" colspan="9">
                        '.trans('somme_total_facture_recu') .':'.$somme_facture_recu.'
                        </td>
                    </tr></table>';
            

            //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

            $pdf->writeHTML($html, true, false, true, false, '');

            // reset pointer to the last page
            $pdf->lastPage();
            
            $pdf->Output(dirname(__FILE__)."/../../export_budget/pdf/".$pdfName, "F");
            //$this->load->view($rib);

            echo $pdfName;


            //============================================================+
            // END OF FILE
            //============================================================+        
        }else{
        
            redirect('users/login');
    
        }
        
    }
    /**
     * Export excel Budget prestation
     * @author Bruce
     * @version 1.1.4
     */
    function extractExcelBudget_facture()
    {   
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Reporting-budget-prestation.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_budget/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
            
            $styleTitre = array
            (

                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => array('rgb' => 'FFFFFF'))
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        
                ),
            'font' => array
                (
                    //'name'  => 'Arial Narrow',
                    //'bold'  => true,
                    'size'  => 11,
                    'color' => array('rgb' => 'FFFFFF')
                ),
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => '961D7B')
                    'color' => array('rgb' => '1b3a4d')
                )
            );
            
            $stylecontenu = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                        //     'bold'  => true,
                        //     'size'  => 12,
                            'color' => array('rgb' => 'FFFFFF')
                        )
            );
            $styleFooter = array
            (

                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        
                ),
            'font' => array
                (
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    //'size'  => 11,
                    //'color' => array('rgb' => 'FFFFFF')
                ),
          
            );
            
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('study') ,
                trans('title') ,
                trans('numero_facture') ,
                trans('montant_ttc_facture') ,
                trans('date_envoie_facture') ,
                trans('montant_recu') ,
                trans('ecart') ,
                trans('date_reception_montant') ,
                trans('montant_ht_facture') 
            );
            
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('C')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('F')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('I')->setWidth(30);
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:I1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:I1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            $prestation = array();
            $prestation = json_decode($this->input->post('prestation',true));
            $somme_facture_recu = json_decode($this->input->post('somme_facture_recu',true));
            $ligne =2;
            $format = 'dd/mm/yyyy';
                        
                    if (is_array($prestation) || is_object($prestation))
                    {   
                        $montant=0;
                        foreach ($prestation as $key => $value)
                        {                          
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->nomEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->title);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->full_invoice_ref);
                                $object->getActiveSheet()->getStyle('D'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, strval($value->total_with_vat));
                                
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($format);
                                $invoiced_on=null;
                                if ($value->invoiced_on) {
                                    $invoiced_on   = new DateTime($value->invoiced_on);
                                    $invoiced_on   = $invoiced_on->format('d/m/Y');
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $invoiced_on);
                                
                                $object->getActiveSheet()->getStyle('F'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, strval($value->montant_recu));
                                $object->getActiveSheet()->getStyle('G'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, strval($value->ecart));
                                
                                $paid_on=null;
                                if ($value->paid_on) {
                                    $paid_on   = new DateTime($value->paid_on);
                                    $paid_on   = $paid_on->format('d/m/Y');
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(8, $ligne)->getNumberFormat()->setFormatCode($format);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $paid_on);

                                $object->getActiveSheet()->getStyle('I'.$ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                               $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->total);
                                $object->getActiveSheet()->getStyle("A".$ligne.":I".$ligne)->applyFromArray($stylecontenu);

                                $ligne ++;
                            
                        }
                    }
                    if ($ligne==2) {
                        $ligne++;
                    }
                    $object->getActiveSheet()->mergeCells("A".$ligne.":I".$ligne); 
                    //$object->getActiveSheet()->mergeCells("C".$ligne.":I".$ligne);             
                    $object->getActiveSheet()->getStyle("A".$ligne.":I".$ligne)->applyFromArray($styleFooter);
                          
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, trans('somme_total_facture_recu') .': '.strval($somme_facture_recu) );
                   // $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, strval($somme_facture_recu));
            
        
                    $object_writer = new Xlsx($object);

                $object_writer->save(dirname(__FILE__) ."/../../export_budget/excel/".$fileName);
                echo $fileName;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Vérification doublon etude
     * @author Bruce
     * @version 1.1.3
     */
    function checkDoublonEtude(){
        $code = strtolower($this->input->post('code'));
        $etude=$this->etude->checkDoublonEtude($code);
        $data=array('etude'=> $etude);
        echo json_encode($data);
    }
    /**
     * Modification doublon etude
     * @author Bruce
     * @version 1.1.3
     */
    function checkDoublonEtudeModifier(){
        $code = strtolower($this->input->post('code'));
        $id = $this->input->post('id');
        $etude=$this->etude->checkDoublonEtudeModifier($code,$id);
        $data=array('etude'=> $etude);
        echo json_encode($data);
    }

        //get etude by id ajouter by Bruce 25022022
        /* public function getEtude() 
        {
        $id = $this->input->post('id',true);
        $dataEtude = $this->etude->getEtudeDeviseById($id);
        echo json_encode($dataEtude);
        exit;
        } */
        
    /**
     * Get etude
     * @author Bruce
     * @version 1.1.3
     */
    public function getEtude() 
    {
    $id = $this->input->post('id',true);
    $natureId = $this->input->post('nature', true);

    $dataEtude = $this->etude->getEtudeDeviseById($id);
    $costs = $this->parametrageetude->getParametrageData($id);
    foreach($costs as $co){
        $ex=html_entity_decode(trans($co->code) );
        $co->code=$ex;
    }
    $data["dataEtude"] = $dataEtude;
    $data["parametrages"] = $costs;
    echo json_encode($data);
    exit;
    }
        //get etude by code ajouter by Bruce 25022022
        /**
         * Get etude par code
         * @author Bruce
         * @version 1.1.3
         */
        public function getEtudebyCode() 
        {
            $data = array();
            $code = $this->input->post('codeEtude',true);
            $dataEtude = $this->etude->getEtudeByCode($code);
            
            $data['status']=false;
            if ($dataEtude) {
                $data['status']=true;
                $data['etude']=$dataEtude;
            }
            echo json_encode($data);
            exit;
        }
        //check doublon ajouter by Bruce 25022022
        
        /**
         * Modification doublon demande
         * @author Bruce
         * @version 1.1.3
         */
        public function checkDoublonDemande() 
        {
            $noCentre         = $this->input->post('noCentre');
            $noPatient         = $this->input->post('noPatient');
            $idEtude          = $this->input->post('idEtude');
            $nature            = $this->input->post('nature');
            $date              = $this->input->post('date');
            $cout              = $this->input->post('cout');
            $id                = $this->input->post('id');
            $accompagnateur    = $this->input->post('accompagnateur');
           
            $double=array();
            if (intval($idEtude)==183) {  
                $dataCherchDoublon = array(
                                    
                    'noCentre'          => $noCentre,
                    'noPatient'         => $noPatient,
                    'idEtude'           => intval($idEtude),
                    'nature'            => $nature,
                    'date'              => $date,
                    'cout'              => floatval($cout),
                    'id'                =>$id,
                    'accompagnateur'    =>$accompagnateur);              
                $double=$this->demande->getDoublonVerificationValidationida205($dataCherchDoublon); 
            }else{ 
                $dataCherchDoublon = array(
                                    
                    'noCentre'          => $noCentre,
                    'noPatient'         => $noPatient,
                    'idEtude'           => intval($idEtude),
                    'nature'            => $nature,
                    'date'              => $date,
                    'cout'              => floatval($cout),
                    'id'                =>$id);               
                $double=$this->demande->getDoublonVerificationValidation($dataCherchDoublon); 
            }
            $data=array();
            $data['result']=false;
           // $data['donnee']=$dataCherchDoublon;
            if (count($double)!=0) {
                $data['result']=true;
            }
            echo json_encode($data); 
        }
        /**
         * @param string $demands : nom du tableau associative pour le viewer
         * @param string $status : statut de la demande et statut paiement invalide
         * @param string $laboEmail : liste des emails des ARCs
         * @param number $page : le numéro de la page de pagination en cours
         * @return : Uniquement pour le tableau de bord du laboratoire  : Affiche les lignes de demandes en statut paramétré en entrée et par etude
         * @author Bruce 
         * @version 2.1
         */
        public function _gather_results_for_labo_with_invalide_statuEtude($demands, $status, $laboEmail, $page = 1,$statut_invalide,$idEtude)
        {
            $etudeId = $this->etude->getAllEtudeByMailEtude($laboEmail,$idEtude);
            $listId = array();
            foreach ($etudeId as $valId) {
                $listId[] = $valId['id'];
                // echo "*****id etude ====".$valId['id'];
            }
            $data[$demands] = $this->demande->getByMultipleIdEtude_with_invalide_statu($listId, $status, $page, $this->limit_page, '',$statut_invalide);
    
            return $data[$demands];
        }

    /**
     * Envoyé de données dans la table parametrageetude
     * @author Faniry
     * @version 1.1.4
     */
    public function sendParam()
    { 
        $data =json_decode($this->input->post('data',false));
        $dataInsert=array(
            "cout" => $data->cout,
            "idCondition" => $data->condition,
            "idNature" => $data->idNature,
            /* fiche 104 */
            "useTypeVisite" => $data->useTypeVisite,
            /* fiche 104 */
            "idEtudes" => $data->idEtudes
        );
        $id_param = $data->id_param;
        if ($id_param!=0) {
            $resp = $this->parametrageetude->updateParametrage($dataInsert, $id_param);
            echo json_encode($resp);
        }else{            
            $resp = $this->parametrageetude->insertParametrage($dataInsert);
            echo json_encode($resp);
        }
    }
         
    /**
     * Supprimer de données dans la table parametrageetude
     * @param number $id_param : le identification de la paramétrage étude
     * @author Faniry
     * @version 1.1.4
     */
    public function deleteParam($id_param)
    {
        if (!empty($id_param)) {
            $this->load->model('Parametrageetude');
            $this->load->model('Typedevisite'); // Charger le modèle pour la table typedevisite
            
            // Récupérer les détails du paramètre supprimé
            $param = $this->Parametrageetude->getById($id_param);
            
            if ($param) {
                // Supprimer les typedevisite associés à cette nature et étude
                $this->Typedevisite->deleteByNatureAndEtude($param->idNature, $param->idEtudes);
                
                // Supprimer le paramètre
                $this->Parametrageetude->deleteParametrage($id_param);
    
                echo json_encode("Option et ses types de visite associés supprimés avec succès.");
            } else {
                echo json_encode("Le paramètre n'existe pas.");
            }
        } else {
            echo json_encode("Erreur lors de la suppression de l'option.");
        }
    }   
    /**
     * Get de parametrage étude par idatifiacteur
     * @param number $id : le identification de la paramétrage étude
     * @author Faniry
     * @version 1.1.4
     */
    public function parametrageEtudes($id = 0)
    {
        // Charger les modèles et les données nécessaires
        $this->load->model('parametrageetude');
        $this->load->model('nature');
        $this->load->model('condition');
        
        $dataparametreetude = $this->parametrageetude->getParametrageetude($id);
        
        $condition = $this->condition->getAll();
        if ($this->session->userdata('isUserLoggedIn')) {
            if (isset($_POST['modif'])) {
                $conditions = $this->input->post('condition');
                
                foreach ($conditions as $key => $conditionId) {
                    $data = array(
                        'cout' => $this->input->post('cout')[$key],
                        'idEtudes' => $this->input->post('idEtudes')[$key], 
                        'idNature' => $this->input->post('idNature')[$key], 
                        'idCondition' => $conditionId
                    );
    
                    $this->parametrageetude->insertData($data);
                }
                
            }
            
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            
            $data['parametreetude'] = $dataparametreetude;
            $data['user'] = $user;
            $data['active_page'] = 'parametrageEtude';
            $data["devise"] = $this->devise->getAllDevise();
            $data["nature"] = $this->nature->getAllNature();
            $data["condition"] = $condition;
            $data["idEtude"] = $id;
            
            $this->load->view('dashboard/parametrageEtude', $data);
        }
    
		else{
            redirect('users/login');
        }
	}

    /**
     * Affiche les lignes de demandes par status paramétre en entrée sur le tableau de bord
     * @param string $demands : nom du tableau associative pour le viewer
     * @param string $status : statut de la demande
     * @param string $active_page : nom de la page active
     * @param number $page : le numéro de la page de pagination en cours
     * @param number $nolimit : le nombre de ligne maximum par pagination
     * @author Bruce
     * @version 1.1.4
     */
    public function _show_results_pending_labo($demands, $status, $active_page, $page, $nolimit,$etudes,$id_etude)
    {
        if ($this->session->userdata('isUserLoggedIn')) { // - Si l'utilisateur est connecté -//

            // - Récupérer tous les informations à propos de l'utilisateur -//
            $getUser = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $getUser;
            $limit = $this->limit_page;
            if ($nolimit == '1') {
                $limit = 0;
            }
            $soustotal = 0.00;
            $totalMontant = 0.00;
            $nbtotalpage = 0;
            $nbpage = 0;

            // si page active est en attente validation labo et user n'est pas un administrateur
            if (in_array($active_page, [
                "pending_labo"
                /* fiche 109 */
                ]) && ($data['user']['role'] != "administrator" && $data['user']['role'] != "administratorpseudo")) {
                   /* fiche 109 */
                if (($data['user']['role'] == "checker" || $data['user']['role'] == "validator" || $data['user']['role'] == "checkerpseudo" || $data['user']['role'] == "validatorpseudo") && in_array($active_page, [
                    "pending_labo"
                ])) {

                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut_etude($status,$id_etude);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_etude($status,$id_etude);
                    $datatofilter = array(

                        'conditions' => array(
                            'statut' => $status,
                            'demandes.idEtude' => $id_etude
                        ),
                        'limit' => $limit,
                        'start' => $page
                    );
                    $data[$demands] = $this->demande->getRows($datatofilter);
                    $data["etudes"] = $etudes;
                    $data["etude_Encours"] = $id_etude;
                   
                } else { // sinon l'ulisateur est alors laboratoire
                    if ($data['user']['role'] == "labo"){
                        $etudeId = $this->etude->getAllEtudeByMail($data['user']['email']);
                        $listId = array();
                        foreach ($etudeId as $valId) {
                            $listId[] = $valId['id'];
                            // echo "id etude ====".$valId['id'];
                        }
                        $nbtotalpage = $this->demande->get_count_demands_for_labo($listId, $status);
                        $totalMontant = $this->demande->get_totalmontant_demands_for_labo($listId, $status);
                        $data[$demands] = $this->_gather_results_for_labo($demands, $status, $data['user']['email'], $page); // - Récupérer les demandes selon le statut envoy� au labo -//
                    
                    }

                }
            } else {
                    
                $datatofilter = array(
                            'conditions' => array(
                                'statut' => $status,
                                'demandes.idEtude' => $id_etude
                            ),
                            'limit' => $limit,
                            'start' => $page
                        );
                    
                    $totalMontant = $this->demande->get_totalmontant_demands_for_statut_etude($status,$id_etude);
                    $nbtotalpage = $this->demande->get_count_demands_for_statut_etude($status,$id_etude);
                    // echo "ato izy==" .$nbtotalpage;
                    $data[$demands] = $this->demande->getRows($datatofilter);
                    $data["etudes"] = $etudes;
                    $data["etude_Encours"] = $id_etude;
                

                //$data["all_demands"] = $data[$demands] ;
            }

            $data["active_page"] = $active_page;

            if ($limit > 0) {
                $nbpage = ceil($nbtotalpage / $limit);
            }
            $fin = $page * $this->limit_page;
            if ($nbtotalpage < $page * $limit) {
                $fin = $nbtotalpage;
            }
            $data['InfoPage'] = array(
                'soustotal' => $soustotal,
                'totalMontant' => $totalMontant,
                'nbtotalpage' => $nbtotalpage,
                'page' => $page,
                'nbpage' => $nbpage,

                'debut' => (($page - 1) * $limit) + 1,
                'fin' => $fin,
                'prev' => $page - 1,
                'next' => $page + 1,
                'query' => "",
                'limit' => $limit
            );

            // Load the view
            $this->load->view('dashboard/' . $active_page, $data);
        } else {
            redirect('users/login');
        }
    }





        /**
         * 
         * @param number $id : l'identifiant de la demande concernée
         * @return l'affichage du tableau de bord onglet "nature de depense"
         * @author Faniry
         * @version 2.0.1
         */
        public function nature_de_depense($id = 0) {
            $datanature = $this->nature->getAllNaturek();

            if ($this->session->userdata('isUserLoggedIn')) {
                $user = $this->user->getRows(array(
                    'id' => $this->session->userdata('userId')
                ));

                $data['parametreetude'] = $datanature;
                $data['user'] = $user;
                $data['active_page'] = 'natureall';
                $data['nature'] = $datanature; 

                $this->load->view('dashboard/natureall', $data);
            }
        
        }
    
        /**
         * Ajouter une nature : onglet ajout nature
         * @author Faniry
         * @version 2.0.1
         */
        public function ajoutnature()
        {
         if (isset($_POST) && ! empty($_POST)) {
             unset($_POST["formSubmit"]);
             $query = $this->input->get("query");

             $texte = $this->input->post('texte');
             $code = $this->input->post('code');
 
             $con['returnType'] = 'single';
             $con['conditions'] = array(
                'texte' => $texte,
                'code' => $code,
             );
             $checkNature = $this->nature->getDoublon($con);
 
             $status_msg = array(
                 'msg' => "",
             );
             if ($checkNature) {
 
                 $status_msg = array(
                     'msg' => "|" . trans('nomnature')  . " " . trans('exist_base'),
                 );
             } else {
                 $this->nature->insertDatas($_POST);

                 $status_msg = array(
                     'msg' => "|" . trans('ajout_nature'),
                 );
             }
 
             $this->session->set_flashdata('status_msg', $status_msg);
             redirect("dashboard/nature_de_depense");

            }
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['active_page'] = 'ajoutnature';
            $this->load->view('dashboard/newnature', $data);
        }
    
        /**
         * Modification d'une nature : onglet Modification nature
         * @author Faniry
         * @version 2.0.1
         */


        public function modifiernature($id = 0)
        {
            if (isset($_POST) && ! empty($_POST)) {
                unset($_POST["formSubmit"]);

                $texte = $this->input->post('texte');
                $code = $this->input->post('code');

                // Vérification du doublon pour le champ 'code' (en excluant l'ID actuel)
                $checkNature = $this->nature->checkDoublonNatureModifier($code, $id);

                $status_msg = array(
                    'msg' => "",
                );
                // Si un doublon est trouvé
                if ($checkNature) {
                    $status_msg = array(
                        'msg' => '<span style="color: red;">' . "|" . trans(' Code de la nature de depense ') . " " . trans('exist_base'),
                    );
                } else {
                    // Si pas de doublon, on met à jour les données
                    $dataUpdates = array(
                        'texte' => $texte,
                        'code' => $code,
                    );

                    $this->nature->editDatas($id, $dataUpdates);
                    
                    $status_msg = array(
                        'msg' => "|" . trans('modif_nature') . " " . trans('est un succès'),
                    );
                    
                }

                // Enregistrer le message dans la session
                $this->session->set_flashdata('status_msg', $status_msg);
                redirect("dashboard/nature_de_depense");
            }

            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['active_page'] = 'editnature';
            $data['nature'] = $this->nature->getAllNaturek();
            $data['natures'] = $this->nature->getById($id);

            $this->load->view('dashboard/editnature', $data);
        }
  
        /**
         * Get Type de visite par nature dans une nature
         * @param number $id : le identification de type de visite
         * @author Faniry
         * @version 2.0.1
         */
        public function typedevisite($idNature, $idEtude)
        {
            //correction fiche 144 : Miranto 
            $typesDeVisite = $this->typedeVisite->getByNatureAndEtude($idNature,$idEtude);
            $conditions = $this->condition->getAll();
            $nature = $this->nature->getById($idNature);

             // Debug temporaire
            log_message('debug', 'Typedevisite - ID Nature: ' . $idNature . ', ID Etudes: ' . $idEtude);


            $data = [
                'typesDeVisite' => $typesDeVisite,
                'conditions' => $conditions,
                'nature' => $nature,
                'idEtudes' => $idEtude,
                'idNature' => $idNature,
            ];

            $this->load->view('dashboard/typedeVisite', $data);
        }

        /**
         * Ajouter une Type de Visite : onglet ajout Type de Visite
         * @author Faniry
         * @version 2.0.1
         */
        public function saveTypeVisite()
        {
            $idNature = $this->input->post('idNature');
            $idEtudes = $this->input->post('idEtudes');
        
            
            $data = array(
                'nomVisite' => $this->input->post('nomVisite'),
                'cout' => $this->input->post('cout'),
                'idCondition' => $this->input->post('idCondition'),
                'idEtudes' => $idEtudes,
                'idNature' => $idNature,
            );
            $this->typedeVisite->insertData($data);
        
            redirect('dashboard/typedevisite/' . $idNature . '/' . $idEtudes);
        }
        /**
         * Modification une Type de Visite : onglet Modification Type de Visite
         * @author Faniry
         * @version 2.0.1
         */
        public function updateTypeVisite() 
        {
            $id = $this->input->post('id');
            $data = array(
                'nomVisite' => $this->input->post('nomVisite'),
                'cout' => $this->input->post('cout'),
                'idCondition' => $this->input->post('idCondition'),
            );
        
            $this->typedeVisite->updateType($data, $id);
        
            $idNature = $this->input->post('idNature');
            $idEtudes = $this->input->post('idEtudes');
        
            redirect('dashboard/typedevisite/' . $idNature . '/' . $idEtudes);
        }
        
        /**
         * Suppression une Type de Visite : onglet Suppression Type de Visite
         * @author Faniry
         * @version 2.0.1
         */
        public function deleteTypeVisite($id)
        {
            $typeVisite = $this->typedeVisite->getTypeById($id);
                if (!$typeVisite) {
                    $this->session->set_flashdata('error', trans('type_visit_not_found'));
                    redirect('dashboard');
                }
            $idNature = $typeVisite->idNature; 
            $idEtudes = $typeVisite->idEtudes; 

            $deleted = $this->typedeVisite->deleteType($id);

            if ($deleted) {
                $this->session->set_flashdata('success', trans('type_visit_deleted_successfully'));
            } else {
                $this->session->set_flashdata('error', trans('type_visit_deletion_failed'));
            }
            redirect('dashboard/typedevisite/' . $idNature . '/' . $idEtudes);
        }

        
        /**
         * Get une Type de Visite par nature: onglet Type de Visite
         * @author Faniry
         * @version 2.0.1
         */
        public function getTypeVisite($idNature) 
        {
            $typesDeVisite = $this->typedeVisite->getByNature($idNature);
            echo json_encode($typesDeVisite);
        }
        
        /**
         * Get une Type de Visite par nature: onglet Type de Visite
         * @author Faniry
         * @version 2.0.1
         */
        public function getTypeVisites() 
        {
            $idNature = $this->input->post('idNature');
            $idEtudes = $this->input->post('idEtudes');
        
            $this->load->model('Parametrageetude');
            $typeVisites = $this->Parametrageetude->getByNatureAndEtude($idNature, $idEtudes);
        
            echo json_encode($typeVisites);
        }

    
    /**
     *  dashboard objet prestation
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function objetPrestataion($id=0)
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'clients';
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
            $objetPrestation = $this->objetPrestationModel->findById_etude($id);
            $etudeselected = $this->etude->getById($id);
            $data['objetPrestation']= $objetPrestation;
            $data['etude']= $etudeselected;
            $this->load->view("dashboard/objetPrestation",$data);
        }else{
            redirect('users/login');
        }
    }
    
    /**
     * Creation objet avance
     *  @author Bruce
     *  @version 2.0.1
     */
	public function creationObjetPrestation()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $objet = $this->input->post('objet');
            $id_etude = $this->input->post('id_etude');
            if ($objet!="") {
                $dataDoublon = $this->objetPrestationModel->checkDoublonObjetPrestation($objet);
                
                if (!empty($dataDoublon)) {
                    $response=array('result'=> false,
                                    'doublon'=> true,
                                    'objet'=> true,
                                    'idObjet'=> 0
                        );
                        echo json_encode($response);
                }else{
                    $data=array('objet'=> $objet,
                                'id_etude'=> $id_etude
                        );
                    $id_prestation = $this->objetPrestationModel->addObjetPrestation($data);
                    if ($id_prestation) {
                        $response=array('result'=> true,
                                        'doublon'=> false,
                                        'objet'=> true,
                                        'idObjet'=> $id_prestation
                        );
                        echo json_encode($response);
                    }else{
                        $response=array('result'=> false,
                                        'doublon'=> false,
                                        'objet'=> true,
                                        'idObjet'=> $id_prestation
                        );
                        echo json_encode($response);
                    }
                }
                
            }else{
                $response=array('result'=> false,
                                'doublon'=> false,
                                'objet'=> false,
                                'idObjet'=> null
                );
               echo json_encode($response);
            }
           
        }
    }

    /**
     *  Suppression objet avance
     *  @author Bruce
     *  @version 2.0.1
     */
    public function supprimerPrestation()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
           
            $idPrestation = $this->input->post('idPrestation');
            $res =$this->objetPrestationModel->supprimerPrestation($idPrestation);
            //$res =null;
            if($res!=null) {
                $response=array('result'=> true);
                echo json_encode($response);
            }else{

                $response=array('result'=> false,
                    'id'=> $this->input->post('idPrestation'),
                );
                echo json_encode($response);
            }
        }
    }

    public function validatedWithoutLabo($page = 1)
    {
        $users = $this->user->getRows(array(
            'id' => $this->session->userdata('userId')
        ));
        $dates = new DateTime('now');
        $resultNow = $dates->format('Y-m-d H:i:s');
        $action = "";

        if (isset($_POST) && ! empty($_POST)) {
            if (isset($_POST["Idstatut"])) {
                $action = $_POST["Idstatut"];
                $id = $_POST["Iddemande"];
                $comment = $_POST["Idcomment"];
                $ListIddemande = $_POST["ListIddemande"];
            }
        }

        switch ($action) {
            case 'send':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }

                $idDemande = explode(",", $ListIddemande);
                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    $this->checkDemandStatus($id, "VALIDATED_PS");
                    $TO_REIMBURS_STATUS = "VALIDATED_LABO";
                    $modifierCurrent=array(array(
                        'label1'=>'statut',
                        'label2'=>'changeto',
                        'oldVal'=>'VALIDATED_PS',
                        'newVal'=>$TO_REIMBURS_STATUS
                    ));
                    
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'prenom' => $users['username'],
                        'action' => 'SEND_LABO_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $this->Audittrail->insertData($datas);
                    $this->demande->updateStatus($id, $resultNow, $TO_REIMBURS_STATUS);

                }
                break;

            case 'refused':
                if (empty($ListIddemande)) {
                    $ListIddemande = $id;
                }
                $idDemande = explode(",", $ListIddemande);

                foreach ($idDemande as $i => $key) {
                    $i > 0;
                    $id = $key;
                    // $comment1 = $_POST["validatorComment"];
                    $comment = $_POST["raisonRefus_" . $id];
                    /* decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021 */
                    $emailPaiement = $_POST["emailPaiement_" . $id];
                    // $comment = $comment1 . $comment2;
                    //$detail_modif = "Statut  <b>" . trans('VALIDATED_PS')  . "</b>" . trans('changeto')  . "<b>" . trans('REJECTED')  . "</b><br>";
                    $modifierCurrent=array(array(
                            'label1'=>'statut',
                            'label2'=>'changeto',
                            'oldVal'=>'VALIDATED_PS',
                            'newVal'=>'REJECTED'
                        ));
                    $datas = array(
                        'id_user' => $users['id'],
                        'id_demande' => $id,
                        'mail' => $users['email'],
                        'pseudo' => $users['name'],
                        'action' => 'REFUSE_AFTER_CHECKED_REQUEST',
                        'date_modif' => $resultNow,
                        'role' => $users['role'],
                        'ip' => $this->getClientIpServer(),
                        'validatorComment' => $comment,
                        //'description' => $detail_modif
                        'detail_modif'   => json_encode($modifierCurrent)
                    );
                    $roler = $users['role'];
                    $nomr = $users['name'];
                    $this->demande->updateRefus($id, $roler, $nomr);
                    $this->Audittrail->insertData($datas);
                    $this->demande->rejectDemandeValidator($id, $resultNow, $comment);
                    // envoie email automatique a ajouter des que $comment est renseign? // A FAIRE
                    // decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021
                    // envoi mail de notification au patient quand la/les demande(s) est/sont refus�e(s)
                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject') ;

                    $sMsgNotification = utf8_encode(trans('hello') );
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                    $sMsgNotification .= "\r\n";
                    // suppression utf8_encode 30/07/2021
                    $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info') );

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                }
                // envoi mail de notification au patient : email du paiement de la demande refus?e
                // decommant� car cela envoi une email lors du paiement au patient date du 27/07/2021
                $sDestinataire = $this->input->post('emailPaiement');
                $sExpediteur = $this->config->item('from_email');
                $SujetMail = trans('mail_subject') ;

                $sMsgNotification = utf8_encode(trans('hello') );
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= utf8_encode(str_replace("%s", $id, trans('mail_notification_refus1') ));
                $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2') );
                $sMsgNotification .= "\r\n";
                // modifier $_POST['validatorComment'] en $comment 28/07/2021
                // suppression utf8_encode 30/07/2021
                $sMsgNotification .= str_replace("%s", $comment, trans('mail_notification_refus3') );
                $sMsgNotification .= "\r\n";

                $sMsgNotification .= utf8_encode(trans('more_info') );

                $sMsgNotification .= "\r\n";
                $lien_confirm = "https://remboursement.pharmaspecific.com/";
                $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= "\r\n";
                $sMsgNotification .= utf8_encode(trans('mail_inscription4') );

                $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);
                $status_msg = array(
                    'msg' => '| ' . trans('msg_after_refused_request') 
                );
                $this->session->set_flashdata('status_msg', $status_msg);

                break;
        }

        $this->_bulk_treat_demands("VALIDATED_LABO", "", "dashboard/validated_ps");

        if (isset($_POST) && ! empty($_POST)) {
            if ($_POST['clicked_button_xls'] === "xls_val") {
                $this->export_data($_POST, 'A envoyer au labo');
            } else if ($_POST['clicked_button_xls'] === "pdf_val") {
                $this->pdf_export($_POST, 'A envoyer au labo');
            }
        }

        // definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $users["role"] === "administratorpseudo" || $users["role"] === "validatorpseudo";
        $this->_show_results("demands", "VALIDATED_PS", "validated-without-labo", $page, 1);
    }
} 