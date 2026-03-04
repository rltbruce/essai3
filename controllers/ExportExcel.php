<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

// Import the core class of PhpSpreadsheet
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Import the Xlsx writer class
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 
    use PhpOffice\PhpSpreadsheet\Style\NumberFormat;   
class ExportExcel extends CI_Controller
{
    /**
     *  Construteur de la classe excel
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('demande');
        $this->load->model('user');
        $this->load->model('historiqueRelance');

        $this->load->helper("pseudonymization_helper");
    }
    

    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelNouvelDemande()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';            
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E3E3EC')
                    //'color' => array('rgb' => 'CACCCC')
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
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('demandeur') ,
                trans('patient') ,
                trans('initials') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('beneficiaireexcel') ,
                trans('type_visite') ,/* fiche 104 */
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('addresse') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') ,
                trans('payement_date') ,/* 050 */
                trans('num_fact') 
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
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);/* 050 */
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);/* fiche 104 */

            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;

            $object->getActiveSheet(0)->getStyle("A1:Q1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:Q1")->getAlignment()->setWrapText(true);
            /* fiche 104 */
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }
            $object->getActiveSheet()->setAutoFilter('A1:Q1');

            $demandeidArray = array();
            $demandeidArray = json_decode($this->input->post('data'));
            $getUserConnected = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demandeidArray) || is_object($demandeidArray))
            {   
                $montant=0;
                foreach ($demandeidArray as $key => $value)
                {   
                    $demande = $this->demande->demandeById($value->id);
                    $initialp="";
                    if (intval($demande[0]->affiche_patient)==1) {
                        $initialp=$demande[0]->initialesPatient;
                    }

                   // Pseudonymisation @Mahery 109
                   $userIsPseudonymized = $getUserConnected["role"] === "administratorpseudo" || $getUserConnected["role"] === "checkerpseudo" || $getUserConnected["role"] === "validatorpseudo";
                   $demanderName = ($userIsPseudonymized && $demande[0]->typeUser === "P") ? pseudonymizeName($demande[0]->nomDemandeur, $demande[0]->prenomDemandeur) : $demande[0]->nomDemandeur . " " . $demande[0]->prenomDemandeur;
                   $patientName = $userIsPseudonymized ? pseudonymizeName($demande[0]->nom, $demande[0]->prenom) : $demande[0]->nom . ' ' . $demande[0]->prenom;
                   $paymentName = ($userIsPseudonymized && $demande[0]->typePaiement === "PATIENT") ? pseudonymizeBeneficiaryName($demande[0]->nomPaiement) : $demande[0]->nomPaiement;
                   $payementAddress = ($userIsPseudonymized && $demande[0]->typePaiement === "PATIENT") ? pseudonymizeAddress($demande[0]->adressePaiement) : $demande[0]->adressePaiement;

                   $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);
                   setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $demanderName);
                   setCellValueWithTextFormat($object->getActiveSheet(),4, $ligne, $patientName);
                   setCellValueWithTextFormat($object->getActiveSheet(),5, $ligne, $initialp);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande[0]->noPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->noCentre);
                   setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, $paymentName);
                   //$object->getActiveSheet()->getStyleByColumnAndRow(8, $ligne)->getAlignment()->setWrapText(true);
                   setCellValueWithTextFormat($object->getActiveSheet(),9, $ligne, $demande[0]->nomVisite);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $demande[0]->date);
                   setCellValueWithTextFormat($object->getActiveSheet(),11, $ligne, trans($demande[0]->nature));
                   setCellValueWithTextFormat($object->getActiveSheet(),12, $ligne, $payementAddress);
                   //$object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getAlignment()->setWrapText(true);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                   $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode('0.00');
                   $statut="";
                   $quiARefuse ="";
                   if ($demande[0]->statut=='CHECK_REQUEST'){
                    $statut=trans('CHECK_REQUEST');
                   }elseif ($demande[0]->statut=='NEW'){
                    $statut=trans('NEW'); 
                   }
                    /* fiche 041 */
                    elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                        $statut=trans('EN_ATTENT_VERIF'); 
                    }
                    elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                        $statut=trans('EN_ATTENT_VALID'); 
                    }

                   elseif ($demande[0]->statut=='CORRECTED'){
                        $statut=trans('CORRECTED'); 
                   }elseif ($demande[0]->statut=='CHECKED'){
                        $statut=trans('CHECKED');
                    }elseif ($demande[0]->statut=='VALIDATED_PS'){
                        $statut=trans('VALIDATED_PS');
                    }elseif ($demande[0]->statut=='PENDING_LABO'){
                        $statut=trans('PENDING_LABO');
                    }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                        $statut=trans('VALIDATED_LABO');
                    }elseif ($demande[0]->statut=='PAID'){
                        $statut= trans('PAID');
												 
                    }elseif ($demande[0]->statut=='REJECTED'){													    
						$statut	=trans('REJECTED').' '.trans('by');						    
						$quiARefuse ="Pharmaspecific";
						switch ($demande[0]->role_refus) {
													        
							case 'administrator':
								if (!in_array($getUserConnected['role'], ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
								}
								break;
							case 'checker':
								if (!in_array($getUserConnected['role'], ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
								}
								break;
													            
							case 'validator':
								if (!in_array($getUserConnected['role'], ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
								}
								break;
													            
													            
                            case 'labo':
                                                                
                                $quiARefuse = $demande[0]->role_refus;
                                break; 
						}													    
					}
                  
                   if ($quiARefuse!="") {
                        setCellValueWithTextFormat($object->getActiveSheet(),14, $ligne, $statut.' '.$quiARefuse);
                    }else{                        
                        setCellValueWithTextFormat($object->getActiveSheet(),14, $ligne, $statut);
                    }
                   $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $demande[0]->dateReception);
                   $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $demande[0]->date_reelle_paiement);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $demande[0]->numero_cheque);
                   $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                   /* fiche 104 */
                   /* 050 fin */
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $demande['id']);
                   $montant = $montant + floatval($demande[0]->cout);
                   $ligne ++;
                    
                }
            }

       $object_writer = new Xlsx($object);
        $directoryName = dirname(__FILE__) . "/../../export_temporaire/excel/";
        $filePath = $directoryName . $fileName;
        $object_writer->save($filePath);

        $result = array(
            'status' => true,
            'name' => $fileName,
            'filePathParent' => "export_temporaire",
            'filePathChild' => "excel"
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($result));
        }else{
            redirect('users/login');
        }
    }

    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelNouvelDemandeClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_nouvel_demande/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('addresse') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') 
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
            /*$object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:J1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:J1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                   $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->adresse);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":J".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_nouvel_demande/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande checked
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelChecked()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('demandeur') ,
                trans('patient') ,
                trans('initials') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('beneficiaireexcel') ,
                trans('type_visite') ,/* fiche 104 */
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') ,
                trans('verification_dateexcel') 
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
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:O1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:O1")->getAlignment()->setWrapText(true);
            /* fiche 104 */
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }
            $object->getActiveSheet()->setAutoFilter('A1:O1');

            //$beneficiaire = json_decode($beneficiaire);
            $demandeidArray = array();
            $demandeidArray = json_decode($this->input->post('data'));
            $getUserConnected = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demandeidArray) || is_object($demandeidArray))
            {   
                $montant=0;
                foreach ($demandeidArray as $key => $value)
                {
                    $demande = $this->demande->demandeById($value->id);
                    $initialp="";
                    if (intval($demande[0]->affiche_patient)==1) {
                        $initialp=$demande[0]->initialesPatient;
                    }
                    
                    /* fiche 109 */ 
                    $fullnameDemandeur = (in_array($getUserConnected["role"], [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande[0]->typeUser === "P" )
							? pseudonymizeName($demande[0]->nomDemandeur, $demande[0]->prenomDemandeur)
							: $demande[0]->nomDemandeur . ' ' . $demande[0]->prenomDemandeur;
                    $fullnamePatient = (in_array($getUserConnected["role"], [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
							? pseudonymizeName($demande[0]->nom, $demande[0]->prenom)
							: $demande[0]->nom . ' ' . $demande[0]->prenom;
                    $fullnameBeneficiar = (in_array($getUserConnected["role"], [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande[0]->typeUser != "T" && $demande[0]->typePaiement === "PATIENT")
							? pseudonymizeBeneficiaryName($demande[0]->nomPaiement)
							: $demande[0]->nomPaiement;
    
                    
                   $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');                         ;
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);
                   setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $fullnameDemandeur);
                   
                   setCellValueWithTextFormat($object->getActiveSheet(), 4, $ligne, $fullnamePatient);
                   
                   setCellValueWithTextFormat($object->getActiveSheet(),5, $ligne, $initialp);

                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande[0]->noPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->noCentre);
                   setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, $fullnameBeneficiar);

                   setCellValueWithTextFormat($object->getActiveSheet(),9, $ligne, $demande[0]->nomVisite);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $demande[0]->date);
                   setCellValueWithTextFormat($object->getActiveSheet(),11, $ligne, trans($demande[0]->nature));
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                   $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode('0.00');
                 
                   $statut="";
                   $quiARefuse ="";
                   if ($demande[0]->statut=='CHECK_REQUEST'){
                    $statut=trans('CHECK_REQUEST');
                   }elseif ($demande[0]->statut=='NEW'){
                    $statut=trans('NEW'); 
                   }
                   /* fiche 041 */
                   elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                    $statut=trans('EN_ATTENT_VERIF'); 
                   }
                   elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                    $statut=trans('EN_ATTENT_VALID'); 
                   }
                   
                   elseif ($demande[0]->statut=='CORRECTED'){
                        $statut=trans('CORRECTED'); 
                   }elseif ($demande[0]->statut=='CHECKED'){
                        $statut=trans('CHECKED');
                    }elseif ($demande[0]->statut=='VALIDATED_PS'){
                        $statut=trans('VALIDATED_PS');
                    }elseif ($demande[0]->statut=='PENDING_LABO'){
                        $statut=trans('PENDING_LABO');
                    }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                        $statut=trans('VALIDATED_LABO');
                    }elseif ($demande[0]->statut=='PAID'){
                        $statut= trans('PAID');
												 
                    }elseif ($demande[0]->statut=='REJECTED'){													    
						$statut	=trans('REJECTED').' '.trans('by');						    
						$quiARefuse ="Pharmaspecific";
						switch ($demande[0]->role_refus) {
													        
							case 'administrator':
								if (!in_array($getUserConnected, ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
								}
								break;
							case 'checker':
								if (!in_array($getUserConnected, ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
								}
								break;
													            
							case 'validator':
								if (!in_array($getUserConnected, ["patients", "labo"])){
									$quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
								}
								break;
													            
													            
                            case 'labo':
                                                                
                                $quiARefuse = $demande[0]->role_refus;
                                break; 
						}													    
					}
                    if ($quiARefuse!="") {
                        setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut.' '.$quiARefuse);
                    }else{                        
                        setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut);
                    }
                   
                   $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $demande[0]->dateReception);

                   $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $demande[0]->date_verif);
                   $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                   
                   $montant = $montant + floatval($demande[0]->cout);
                   $ligne ++;
                    
                }
            }
            $object_writer = new Xlsx($object);
            $directoryName = dirname(__FILE__) . "/../../export_temporaire/excel/";
            $filePath = $directoryName . $fileName;
            $object_writer->save($filePath);
    
            $result = array(
                'status' => true,
                'name' => $fileName,
                'filePathParent' => "export_temporaire",
                'filePathChild' => "excel"
            );
            $this->output->set_content_type('application/json')->set_output(json_encode($result));
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande checked
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelCheckedClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_checked/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') ,
                trans('verification_dateexcel') 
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
            /*$object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:J1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:J1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                   $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_verif);
                   $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":J".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_checked/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelValidated_ps()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_validated_ps/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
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
                trans('beneficiaireexcel') ,
                trans('type_visite') ,/* fiche 104 */
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') ,
                trans('validation_date') 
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
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            /*$object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:O1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:O1")->getAlignment()->setWrapText(true);
            /* fiche 104 */
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    $initialp="";
                    if (intval($value->showinitialPatient)==1) {
                        $initialp=$value->initialPatient;
                    }                        
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                   /* fiche 104 */
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_valid);
                   $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                   /* fiche 104 */
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
            }
               
        
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_validated_ps/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelValidated_psClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_validated_ps/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') ,
                trans('validation_date') 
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
            /*$object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:J1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:J1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                   $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_valid);
                   $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                $object->getActiveSheet()->getStyle("A".$ligne.":J".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":J".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_validated_ps/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelPending_labo()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_pending_labo/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('type_visite') ,/* fiche 104 */
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('labo_comment') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('type_visite') ,/* fiche 104 */
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                    if ($user=="checker") {
                        $table_columns = array(
                            trans('num_demand') ,
                            trans('study') ,
                            trans('demandeur') ,
                            trans('patient') ,
                            trans('initials') ,
                            trans('num_patient') ,
                            trans('num_center') ,
                            trans('beneficiaireexcel') ,
                            trans('type_visite') ,/* fiche 104 */
                            trans('date_visit') ,
                            trans('nature_of_expense') ,
                            trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                            trans('status') ,
                            trans('creation_dateexcel') ,
                            trans('submission_date') ,
                            trans('num_fact') ,
                            trans('commentary_for_laboexcel') 
                        );
                    }else{
                        $table_columns = array(
                            trans('num_demand') ,
                            trans('study') ,
                            trans('demandeur') ,
                            trans('patient') ,
                            trans('initials') ,
                            trans('num_patient') ,
                            trans('num_center') ,
                            trans('beneficiaireexcel') ,
                            trans('type_visite') ,/* fiche 104 */
                            trans('date_visit') ,
                            trans('nature_of_expense') ,
                            trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                            trans('status') ,
                            trans('creation_dateexcel') ,
                            trans('submission_date') ,
                            trans('date_of_raise') ,
                            trans('labo_comment') ,
                            trans('num_fact') ,
                            trans('commentary_for_laboexcel') 
                        );

                    }
                }
            }
            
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
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            if ($user=="validator" || $user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            }
            if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:O1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:S1";
            }
            if ($user=="checker") {
                $style="A1:Q1";
            }
            /* fiche 104 */
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   $initialp="";
                    if (intval($value->showinitialPatient)==1) {
                        $initialp=$value->initialPatient;
                    }
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        /* fiche 104 */
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_relance);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                        /* fiche 104 */
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $initialp);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            /* fiche 104 */
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->typevisite);
                            $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $relance);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                            /* fiche 104 */
                        }else{
                            if ($user=="checker") {
                                                     
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            }else{
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n"."-".$val;
                                    }else{
                                        $relance.="-".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $relance);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */

                            }
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
            }
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_pending_labo/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelPending_laboClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_pending_labo/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('labo_comment') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                    if ($user=="checker") {
                        $table_columns = array(
                            trans('num_demand') ,
                            trans('study') ,
                            trans('num_patient') ,
                            trans('num_center') ,
                            trans('date_visit') ,
                            trans('nature_of_expense') ,
                            trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                            trans('status') ,
                            trans('creation_dateexcel') ,
                            trans('submission_date') ,
                            trans('num_fact') ,
                            trans('commentary_for_laboexcel') 
                        );
                    }else{
                        $table_columns = array(
                            trans('num_demand') ,
                            trans('study') ,
                            trans('num_patient') ,
                            trans('num_center') ,
                            trans('date_visit') ,
                            trans('nature_of_expense') ,
                            trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                            trans('status') ,
                            trans('creation_dateexcel') ,
                            trans('submission_date') ,
                            trans('date_of_raise') ,
                            trans('labo_comment') ,
                            trans('num_fact') ,
                            trans('commentary_for_laboexcel') 
                        );

                    }
                }
            }
            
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
            /*$object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);*/
            if ($user=="validator" || $user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
               /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);*/
            }
            if ($user=="labo") {
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
                /*$object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);*/
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:L1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:N1";
            }
            if ($user=="labo") {
                $style="A1:M1";
            }
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                        $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_relance);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylecontenu);
                        }else{
                            if ($user=="checker") {
                                                     
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":L".$ligne)->applyFromArray($stylecontenu);
                            }else{
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n"."-".$val;
                                    }else{
                                        $relance.="-".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);

                            }
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                if ($user=="checker" || $user=="validator" || $user=="administrator") { 
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":L".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":L".$ligne);
                    }else{
                        $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                    }
                }else{
                    $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":M".$ligne);
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_pending_labo/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelValedated_labo()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_valedated_labo/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('type_visite') ,/* fiche 104 */
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('validation_date') ,
                    trans('labo_comment') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('type_visite') ,/* fiche 104 */
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('validation_date') ,
                                trans('labo_comment') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('labo_comment') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            if ($user=="validator" || $user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            }
            if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:P1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:T1";
            }
            
            if ($user=="checker") {
                $style="A1:S1";
            }
            /* fiche 104 */
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        /* fiche 104 */
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                        /* fiche 104 */
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            /* fiche 104 */
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->typevisite);
                            $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            /* fiche 104 */
                        }else{
                            if ($user=="checker") {
                                                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_valedated_labo/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelValedated_laboClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_valedated_labo/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('validation_date') ,
                    trans('labo_comment') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('validation_date') ,
                                trans('labo_comment') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('labo_comment') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            if ($user=="validator" || $user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            }
           /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:N1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:O1";
            }
            
           /* if ($user=="checker") {
                $style="A1:R1";
            }*/
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                        $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('M'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {
                                                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                if ($user=="validator" || $user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":O".$ligne);
                    
                }else{
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_valedated_labo/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelPaid()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_paid/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('type_visite') ,/* fiche 104 */
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') ,
                    trans('type_paiement') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('type_visite') ,/* fiche 104 */
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') ,
                                trans('type_paiement')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('labo_comment') ,
                                trans('commentary') . ' ' . trans('payer') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel'),
                                trans('type_paiement') 
                            );
                        }
                        

                    
                }
            }
            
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
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            if ($user!="labo") {
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            }
            if ($user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('X')->setWidth(30);
            }
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:R1";
            if ($user!="labo") {
                $style="A1:S1";
            }
            if ($user=="administrator") {
                $style="A1:X1";
            }
            /* fiche 104 */
            
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        /* fiche 104 */
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->typePaiement);
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                        /* fiche 104 */
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            /* fiche 104 */
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->typevisite);
                            $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylecontenu);
                            /* fiche 104 */
                        }else{
                            if ($user=="checker") {                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->typePaiement);
                                $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(24, $ligne, $value->typePaiement);
                                $object->getActiveSheet()->getStyle("A".$ligne.":X".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_paid/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelPaidClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_paid/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('labo_comment') ,
                                trans('commentary') . ' ' . trans('payer') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            /*$object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);*/
            if ($user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
               /* $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            }
            if ($user=="labo") {
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:M1";
            if ($user=="administrator") {
                $style="A1:R1";
            }
            if ($user=="labo") {
                $style="A1:P1";
            }
            
           /* if ($user=="checker") {
                $style="A1:R1";
            }*/
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                        $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":R".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":M".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_paid/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelRejected()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_rejected/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('type_visite') ,/* fiche 104 */
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('refund_date') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('type_visite') ,/* fiche 104 */
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('refund_date') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('refund_date') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('refund_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            if ($user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            }
            if ($user=="labo") {
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            }
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:P1";
            if ($user=="administrator") {
                $style="A1:U1";
            }
            
            if ($user=="labo") {
                $style="A1:Q1";
            }
            /* fiche 104 */
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        /* fiche 104 */
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                        /* fiche 104 */
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            /* fiche 104 */
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->typevisite);
                            $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                            /* fiche 104 */
                            
                        }else{
                            if ($user=="checker") {
                                                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                /* fiche 104 */
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->typevisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
                                /* fiche 104 */
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_rejected/excel/".$fileName);
        echo $fileName;
        //echo json_encode($demande);
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelRejectedClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_rejected/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('refund_date') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('refund_date') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('refund_date') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('refund_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            /*$object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);*/
            if ($user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                /*$object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);*/
            }
            if ($user=="labo") {
                $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            }
           /* if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:K1";
            if ($user=="administrator") {
                $style="A1:P1";
            }
            
            /*if ($user=="checker") {
                $style="A1:R1";
            }*/
            if ($user=="labo") {
                $style="A1:O1";
            }
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                        $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":K".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {
                                                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":K".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":K".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":K".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":O".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_rejected/excel/".$fileName);
        echo $fileName;
        //echo json_encode($demande);
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelToutes()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            
            
            $getUserConnected = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            if ($getUserConnected['role']=="validator" || $getUserConnected['role']=="validatorpseudo") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('type_visite') ,/* fiche 104 */
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('num_fact') ,
                    trans('date_of_last_raise') ,
                    trans('Laboratory_validation_date') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('refund_date') ,
                    trans('statut_date') ,
                    trans('labo_comment') ,
                    trans('commentary') .' '. trans('payer') ,
                    trans('commentary_for_laboexcel') ,
                    trans('type_paiement') 
                );
            }else{
                if ($getUserConnected['role']=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('type_visite') ,/* fiche 104 */
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date'),
                        trans('date_of_raise') ,
                        trans('Laboratory_validation_date'),
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('refund_date'),
                        trans('statut_date'),
                        trans('labo_comment') ,
                        trans('commentary') .' '. trans('payer') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $getUserConnected['role']=="checker" || $getUserConnected['role']=="checkerpseudo") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('num_fact') ,
                                trans('date_of_raise') ,
                                trans('Laboratory_validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                //trans('labo_comment'),
                                //trans('commentary').' '. trans('payer'),
                                trans('commentary_for_laboexcel'),
                                trans('type_paiement')  
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('type_visite') ,/* fiche 104 */
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('num_fact') ,
                                trans('date_of_raise') ,
                                trans('Laboratory_validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel'),
                                trans('type_paiement')  
                                        );
                        }
                        

                    
                }
            }
            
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
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            /* fiche 104 */
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            if (in_array($getUserConnected['role'],["administrator","validator","administratorpseudo","validatorpseudo"])) {
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('X')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Y')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Z')->setWidth(30);
            }
            if ($getUserConnected['role']=="checker" || $getUserConnected['role']=="checkerpseudo"){
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('X')->setWidth(30);
            }
            
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:U1";            
            $object->getActiveSheet()->setAutoFilter('A1:U1');
            if ($getUserConnected['role']=="administrator" || $getUserConnected['role']=="administratorpseudo") {
                $style="A1:Z1";
                $object->getActiveSheet()->setAutoFilter('A1:Z1');
            }
            
            if ($getUserConnected['role']=="validator" || $getUserConnected['role']=="validatorpseudo") {
                $style="A1:Z1";                
                $object->getActiveSheet()->setAutoFilter('A1:Z1');
            }
            if ($getUserConnected['role']=="checker" || $getUserConnected['role']=="checkerpseudo") {
                $style="A1:X1";                
                $object->getActiveSheet()->setAutoFilter('A1:X1');
            }
            /* fiche 104 */
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demandeidArray = array();
            $demandeidArray = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demandeidArray) || is_object($demandeidArray))
            {   
                $montant=0;
                foreach ($demandeidArray as $key => $value)
                {   
                    $demande = $this->demande->demandeById($value->id);
                    $initialp="";
                    if (intval($demande[0]->affiche_patient)==1) {
                        $initialp=$demande[0]->initialesPatient;
                    }
                    
                    if (in_array($getUserConnected['role'],["checkerpseudo","validatorpseudo" ,"administratorpseudo"])) {
                        $nom = $demande[0]->nom;
                        $prenom = $demande[0]->prenom;
                        if ($nom!=null && $nom!="" && $nom!="undefined") {                            
                            $demande[0]->nom = pseudonymizeName($nom,"");
                        }
                        if ($prenom!=null && $prenom!="" && $prenom!="undefined") {                      
                            
                            $demande[0]->prenom = pseudonymizeName("",$prenom);
                        }
                        
                        if($demande[0]->type_user=="P"){       
                            $nomDemandeur = $demande[0]->nomDemandeur;
                            $prenomDemandeur = $demande[0]->prenomDemandeur;           
                            $demande[0]->nomDemandeur = pseudonymizeName($nomDemandeur,"");
                            $demande[0]->prenomDemandeur = pseudonymizeName("",$prenomDemandeur);
                        }
                        if ($demande[0]->typePaiement=="PATIENT") {
                            $nomDemandeur1 = " ";
                            $prenomDemandeur1 = " ";
                            $nom1 = " ";
                            $prenom1 = " ";
                             if ($nom!=null && $nom!="" && $nom!="undefined") {                            
                            $nom1 = $nom;
                            }
                            if ($prenom!=null && $prenom!="" && $prenom!="undefined") {                      
                                
                                $prenom1 = $prenom;
                            }
                             if ($demande[0]->nomDemandeur!=null && $demande[0]->nomDemandeur!="" && $demande[0]->nomDemandeur!="undefined") {                            
                                $nomDemandeur1 = $demande[0]->nomDemandeur;
                            }
                            if ($demande[0]->prenomDemandeur!=null && $demande[0]->prenomDemandeur!="" && $demande[0]->prenomDemandeur!="undefined") {                      
                                
                                $prenomDemandeur1 = $demande[0]->prenomDemandeur;
                            }
                            $demande[0]->nomPaiement = pseudonymizeBeneficiaryName($demande[0]->nomPaiement);
                            $demande[0]->emailPaiement = pseudonymizeEmail($demande[0]->emailPaiement, 
                                $demande[0]->type_user=="P" ? $nomDemandeur1 : $nom1, 
                                $demande[0]->type_user=="P" ? $prenomDemandeur1 : $prenom1
                            );
                            if ($demande[0]->telephonePaiement!=null && $demande[0]->telephonePaiement!="" && $demande[0]->telephonePaiement!="undefined") {
                                $demande[0]->telephonePaiement =pseudonymizePhone($demande[0]->telephonePaiement);
                            }
                            
                            if ($demande[0]->ribPaiement!=null && $demande[0]->ribPaiement!="" && $demande[0]->ribPaiement!="undefined") {
                                $demande[0]->ribPaiement =masquerRIB($demande[0]->ribPaiement);
                            }
                            
                            if ($demande[0]->bicPaiement!=null && $demande[0]->bicPaiement!="" && $demande[0]->bicPaiement!="undefined") {
                                
                                $demande[0]->bicPaiement =pseudonymizeBic($demande[0]->bicPaiement);
                            }
                            
                            if ($demande[0]->name_bankPaiement!=null && $demande[0]->name_bankPaiement!="" && $demande[0]->name_bankPaiement!="undefined") {
                                
                                $demande[0]->name_bankPaiement =pseudonymizeBankName($demande[0]->name_bankPaiement);
                            }
                           // $demande[0]->adressePaiement =pseudonymizeAddress($demande[0]->adressePaiement);
                                                                       
                            
                        } 
                    }
                    if ($getUserConnected['role']=="validator" || $getUserConnected['role']=="validatorpseudo") {
                        $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);
                        setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $demande[0]->nomDemandeur.' '.$demande[0]->prenomDemandeur);                        
                        setCellValueWithTextFormat($object->getActiveSheet(),4, $ligne, $demande[0]->nom . ' ' . $demande[0]->prenom);
                        setCellValueWithTextFormat($object->getActiveSheet(),5, $ligne, $initialp);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande[0]->noPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->noCentre);
                        setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, $demande[0]->nomPaiement);
                        
                        setCellValueWithTextFormat($object->getActiveSheet(),9, $ligne, $demande[0]->nomVisite);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $demande[0]->date);
                        setCellValueWithTextFormat($object->getActiveSheet(),11, $ligne, trans($demande[0]->nature));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                        $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode('0.00');
                        $statut="";
                        $quiARefuse ="";
                        if ($demande[0]->statut=='CHECK_REQUEST'){
                            $statut=trans('CHECK_REQUEST');
                        }elseif ($demande[0]->statut=='NEW'){
                            $statut=trans('NEW'); 
                        }
                        /* fiche 041 */
                        elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                            $statut=trans('EN_ATTENT_VERIF'); 
                        }
                        elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                            $statut=trans('EN_ATTENT_VALID'); 
                        }
                        
                        elseif ($demande[0]->statut=='CORRECTED'){
                                $statut=trans('CORRECTED'); 
                        }elseif ($demande[0]->statut=='CHECKED'){
                                $statut=trans('CHECKED');
                            }elseif ($demande[0]->statut=='VALIDATED_PS'){
                                $statut=trans('VALIDATED_PS');
                            }elseif ($demande[0]->statut=='PENDING_LABO'){
                                $statut=trans('PENDING_LABO');
                            }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                                $statut=trans('VALIDATED_LABO');
                            }elseif ($demande[0]->statut=='PAID'){
                                $statut= trans('PAID');
                                                        
                            }elseif ($demande[0]->statut=='REJECTED'){													    
                                $statut	=trans('REJECTED').' '.trans('by');						    
                                $quiARefuse ="Pharmaspecific";
                                switch ($demande[0]->role_refus) {
                                                                    
                                    case 'administrator':
                                        if (!in_array($getUserConnected, ["patients", "labo"])){
                                            $quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
                                        }
                                        break;
                                    case 'checker':
                                        if (!in_array($getUserConnected, ["patients", "labo"])){
                                            $quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
                                        }
                                        break;
                                                                        
                                    case 'validator':
                                        if (!in_array($getUserConnected, ["patients", "labo"])){
                                            $quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
                                        }
                                        break;
                                                                        
                                                                        
                                    case 'labo':
                                                                        
                                        $quiARefuse = $demande[0]->role_refus;
                                        break; 
                                }													    
                            }
                            if ($quiARefuse!="") {                                
                                setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut.' '.$quiARefuse);
                            }else{
                                setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut);
                            }
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $demande[0]->dateReception);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $demande[0]->date_envoi);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $demande[0]->numero_cheque);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $relance="";
                        $relances = $this->historiqueRelance->getHistoriqueRelanceById($demande[0]->id);
                        if (count($relances)==1) {
                            $date       = new DateTime($relances[0]->dtrelance);
                            $resultdt   = $date->format('d/m/Y');
                            $relance=$resultdt;
                        }else{                            
                            foreach ($relances as $val) {
                                $date       = new DateTime($val->dtrelance);
                                $resultdt   = $date->format('d/m/Y');
                                if ($relance!="") {
                                    $relance.="\n"." -".$resultdt;
                                }else{
                                    $relance.=" -".$resultdt;
                                }
                            }
                        }
                        $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                        setCellValueWithTextFormat($object->getActiveSheet(),17, $ligne, $relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $demande[0]->date_valid_labo);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $demande[0]->date_paiement);
                        $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $demande[0]->date_reelle_paiement);
                        $object->getActiveSheet()->getStyleByColumnAndRow(21, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $demande[0]->date_refus);
                        $object->getActiveSheet()->getStyleByColumnAndRow(22, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $demande[0]->dateTreatment);
                        setCellValueWithTextFormat($object->getActiveSheet(),23, $ligne, $demande[0]->validatorLaboComment);
                        setCellValueWithTextFormat($object->getActiveSheet(),24, $ligne, $demande[0]->payerComment);
                        setCellValueWithTextFormat($object->getActiveSheet(),25, $ligne, $demande[0]->forLaboComment);
                        $typePaiement="Patient";
                        if($demande[0]->typePaiement!="PATIENT"){
                            $typePaiement="Tiers";
                        }
                        setCellValueWithTextFormat($object->getActiveSheet(),26, $ligne, $typePaiement);
                        $object->getActiveSheet()->getStyle("A".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);
                        
                    }else{
                        if ($getUserConnected['role']=="labo") {    
                            $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');                  
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);
                            setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $initialp);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $demande[0]->noPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $demande[0]->noCentre);                            
                            setCellValueWithTextFormat($object->getActiveSheet(),6, $ligne, $demande[0]->nomVisite);
                            $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->date);
                            setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, trans($demande[0]->nature));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode('0.00');
                            $statut="";
                            $quiARefuse ="";
                            if ($demande[0]->statut=='CHECK_REQUEST'){
                                $statut=trans('CHECK_REQUEST');
                            }elseif ($demande[0]->statut=='NEW'){
                                $statut=trans('NEW'); 
                            }

                            /* fiche 041 */
                            elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                                $statut=trans('EN_ATTENT_VERIF'); 
                            }
                            elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                                $statut=trans('EN_ATTENT_VALID'); 
                            }

                            elseif ($demande[0]->statut=='CORRECTED'){
                                    $statut=trans('CORRECTED'); 
                            }elseif ($demande[0]->statut=='CHECKED'){
                                    $statut=trans('CHECKED');
                            }elseif ($demande[0]->statut=='VALIDATED_PS'){
                                    $statut=trans('VALIDATED_PS');
                            }elseif ($demande[0]->statut=='PENDING_LABO'){
                                    $statut=trans('PENDING_LABO');
                            }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                                    $statut=trans('VALIDATED_LABO');
                            }elseif ($demande[0]->statut=='PAID'){
                                    $statut= trans('PAID');
                                                            
                            }elseif ($demande[0]->statut=='REJECTED'){													    
                                    $statut	=trans('REJECTED').' '.trans('by');						    
                                    $quiARefuse ="Pharmaspecific";
                                    switch ($demande[0]->role_refus) {
                                                                        
                                        case 'administrator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
                                            }
                                            break;
                                        case 'checker':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
                                            }
                                            break;
                                                                            
                                        case 'validator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
                                            }
                                            break;
                                                                            
                                                                            
                                        case 'labo':
                                                                            
                                            $quiARefuse = $demande[0]->role_refus;
                                            break; 
                                    }													    
                                }
                            if ($quiARefuse!="") {                                
                                setCellValueWithTextFormat($object->getActiveSheet(),10, $ligne, $statut.' '.$quiARefuse);
                            }else{
                                setCellValueWithTextFormat($object->getActiveSheet(),10, $ligne, $statut);
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $demande[0]->dateReception);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $demande[0]->date_envoi);
                            //$object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $relance="";
                            $relances = $this->historiqueRelance->getHistoriqueRelanceById($demande[0]->id);
                            if (count($relances)==1) {
                                $date       = new DateTime($relances[0]->dtrelance);
                                $resultdt   = $date->format('d/m/Y');
                                $relance=$resultdt;
                            }else{                            
                                foreach ($relances as $val) {
                                    $date       = new DateTime($val->dtrelance);
                                    $resultdt   = $date->format('d/m/Y');
                                    if ($relance!="") {
                                        $relance.="\n"." -".$resultdt;
                                    }else{
                                        $relance.=" -".$resultdt;
                                    }
                                }
                            }
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne,$relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne,$demande[0]->date_valid_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne,$demande[0]->date_paiement);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne,$demande[0]->date_reelle_paiement);
                            $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne,$demande[0]->date_refus);
                            $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne,$demande[0]->dateTreatment);
                            setCellValueWithTextFormat($object->getActiveSheet(),19, $ligne,$demande[0]->validatorLaboComment);
                            setCellValueWithTextFormat($object->getActiveSheet(),20, $ligne,$demande[0]->payerComment);
                            setCellValueWithTextFormat($object->getActiveSheet(),21, $ligne,$demande[0]->forLaboComment);
                            $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
                            
                            
                        }else{
                            if ($getUserConnected['role']=="checker" || $getUserConnected['role']=="checkerpseudo") {  
                                $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');  
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);
                                setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $demande[0]->nomDemandeur.' '.$demande[0]->prenomDemandeur);
                                setCellValueWithTextFormat($object->getActiveSheet(),4, $ligne, $demande[0]->nom . ' ' . $demande[0]->prenom);
                                setCellValueWithTextFormat($object->getActiveSheet(),5, $ligne, $initialp);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande[0]->noPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->noCentre);
                                setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, $demande[0]->nomPaiement);
                                
                                setCellValueWithTextFormat($object->getActiveSheet(),9, $ligne, $demande[0]->nomVisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $demande[0]->date);
                                setCellValueWithTextFormat($object->getActiveSheet(),11, $ligne, trans($demande[0]->nature));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode('0.00');
                                $statut="";
                                $quiARefuse ="";
                                if ($demande[0]->statut=='CHECK_REQUEST'){
                                    $statut=trans('CHECK_REQUEST');
                                }elseif ($demande[0]->statut=='NEW'){
                                    $statut=trans('NEW'); 
                                }

                                /* fiche 041 */
                                elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                                    $statut=trans('EN_ATTENT_VERIF'); 
                                }
                                elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                                    $statut=trans('EN_ATTENT_VALID'); 
                                }
                                
                                elseif ($demande[0]->statut=='CORRECTED'){
                                        $statut=trans('CORRECTED'); 
                                }elseif ($demande[0]->statut=='CHECKED'){
                                        $statut=trans('CHECKED');
                                }elseif ($demande[0]->statut=='VALIDATED_PS'){
                                        $statut=trans('VALIDATED_PS');
                                }elseif ($demande[0]->statut=='PENDING_LABO'){
                                        $statut=trans('PENDING_LABO');
                                }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                                        $statut=trans('VALIDATED_LABO');
                                }elseif ($demande[0]->statut=='PAID'){
                                        $statut= trans('PAID');
                                                                
                                }elseif ($demande[0]->statut=='REJECTED'){													    
                                    $statut	=trans('REJECTED').' '.trans('by');						    
                                    $quiARefuse ="Pharmaspecific";
                                    switch ($demande[0]->role_refus) {
                                                                        
                                        case 'administrator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
                                            }
                                            break;
                                        case 'checker':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
                                            }
                                            break;
                                                                            
                                        case 'validator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
                                            }
                                            break;
                                                                            
                                                                            
                                        case 'labo':
                                                                            
                                            $quiARefuse = $demande[0]->role_refus;
                                            break; 
                                    }													    
                                }
                                if ($quiARefuse!="") {                                
                                    setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut.' '.$quiARefuse);
                                }else{
                                    setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut);
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $demande[0]->dateReception);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $demande[0]->date_envoi);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $demande[0]->numero_cheque);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                $relances = $this->historiqueRelance->getHistoriqueRelanceById($demande[0]->id);
                                if (count($relances)==1) {
                                    $date       = new DateTime($relances[0]->dtrelance);
                                    $resultdt   = $date->format('d/m/Y');
                                    $relance=$resultdt;
                                }else{                            
                                    foreach ($relances as $val) {
                                        $date       = new DateTime($val->dtrelance);
                                        $resultdt   = $date->format('d/m/Y');
                                        if ($relance!="") {
                                            $relance.="\n"." -".$resultdt;
                                        }else{
                                            $relance.=" -".$resultdt;
                                        }
                                    }
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $demande[0]->date_valid_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $demande[0]->date_paiement);
                                $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $demande[0]->date_reelle_paiement);
                                $object->getActiveSheet()->getStyleByColumnAndRow(21, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $demande[0]->date_refus);
                                $object->getActiveSheet()->getStyleByColumnAndRow(22, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $demande[0]->dateTreatment);
                                setCellValueWithTextFormat($object->getActiveSheet(),23, $ligne, $demande[0]->forLaboComment);
                                $typePaiement="Patient";
                                if($demande[0]->typePaiement!="PATIENT"){
                                    $typePaiement="Tiers";
                                }
                                setCellValueWithTextFormat($object->getActiveSheet(),24, $ligne, $typePaiement);
                                $object->getActiveSheet()->getStyle("A".$ligne.":X".$ligne)->applyFromArray($stylecontenu);
                                
                            } else {
                                $object->getActiveSheet()->getStyleByColumnAndRow(1, $ligne)->getNumberFormat()->setFormatCode('0');
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande[0]->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande[0]->codeEtude);                                
                                setCellValueWithTextFormat($object->getActiveSheet(),3, $ligne, $demande[0]->nomDemandeur.' '.$demande[0]->prenomDemandeur);
                                setCellValueWithTextFormat($object->getActiveSheet(),4, $ligne, $demande[0]->nom . ' ' . $demande[0]->prenom);
                                setCellValueWithTextFormat($object->getActiveSheet(),5, $ligne, $initialp);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande[0]->noPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande[0]->noCentre);
                                setCellValueWithTextFormat($object->getActiveSheet(),8, $ligne, $demande[0]->nomPaiement);
                                
                                setCellValueWithTextFormat($object->getActiveSheet(),9, $ligne, $demande[0]->nomVisite);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $demande[0]->date);
                                setCellValueWithTextFormat($object->getActiveSheet(),11, $ligne, trans($demande[0]->nature));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, number_format($demande[0]->cout, 2, '.', ''));
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode('0.00');
                                $statut="";
                                $quiARefuse ="";
                                if ($demande[0]->statut=='CHECK_REQUEST'){
                                    $statut=trans('CHECK_REQUEST');
                                }elseif ($demande[0]->statut=='NEW'){
                                    $statut=trans('NEW'); 
                                }
                                
                                /* fiche 041 */
                                elseif ($demande[0]->statut=='EN_ATTENT_VERIF'){
                                    $statut=trans('EN_ATTENT_VERIF'); 
                                }
                                elseif ($demande[0]->statut=='EN_ATTENT_VALID'){
                                    $statut=trans('EN_ATTENT_VALID'); 
                                }
                                
                                elseif ($demande[0]->statut=='CORRECTED'){
                                        $statut=trans('CORRECTED'); 
                                }elseif ($demande[0]->statut=='CHECKED'){
                                        $statut=trans('CHECKED');
                                }elseif ($demande[0]->statut=='VALIDATED_PS'){
                                        $statut=trans('VALIDATED_PS');
                                }elseif ($demande[0]->statut=='PENDING_LABO'){
                                        $statut=trans('PENDING_LABO');
                                }elseif ($demande[0]->statut=='VALIDATED_LABO'){
                                        $statut=trans('VALIDATED_LABO');
                                }elseif ($demande[0]->statut=='PAID'){
                                        $statut= trans('PAID');
                                                                
                                }elseif ($demande[0]->statut=='REJECTED'){													    
                                    $statut	=trans('REJECTED').' '.trans('by');						    
                                    $quiARefuse ="Pharmaspecific";
                                    switch ($demande[0]->role_refus) {
                                                                        
                                        case 'administrator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('administrator').')';
                                            }
                                            break;
                                        case 'checker':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' ('.trans('verificator').')';
                                            }
                                            break;
                                                                            
                                        case 'validator':
                                            if (!in_array($getUserConnected, ["patients", "labo"])){
                                                $quiARefuse = $demande[0]->nom_refus.' '.trans('validator').')';
                                            }
                                            break;
                                                                            
                                                                            
                                        case 'labo':
                                                                            
                                            $quiARefuse = $demande[0]->role_refus;
                                            break; 
                                    }													    
                                }
                                if ($quiARefuse!="") {                                
                                    setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut.' '.$quiARefuse);
                                }else{
                                    setCellValueWithTextFormat($object->getActiveSheet(),13, $ligne, $statut);
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $demande[0]->dateReception);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $demande[0]->date_envoi);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $demande[0]->numero_cheque);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                $relances = $this->historiqueRelance->getHistoriqueRelanceById($demande[0]->id);
                                if (count($relances)==1) {
                                    $date       = new DateTime($relances[0]->dtrelance);
                                    $resultdt   = $date->format('d/m/Y');
                                    $relance=$resultdt;
                                }else{                            
                                    foreach ($relances as $val) {
                                        $date       = new DateTime($val->dtrelance);
                                        $resultdt   = $date->format('d/m/Y');
                                        if ($relance!="") {
                                            $relance.="\n"." -".$resultdt;
                                        }else{
                                            $relance.=" -".$resultdt;
                                        }
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $demande[0]->date_valid_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $demande[0]->date_paiement);
                                $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $demande[0]->date_reelle_paiement);
                                $object->getActiveSheet()->getStyleByColumnAndRow(21, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $demande[0]->date_refus);
                                $object->getActiveSheet()->getStyleByColumnAndRow(22, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $demande[0]->dateTreatment);
                                setCellValueWithTextFormat($object->getActiveSheet(),23, $ligne, $demande[0]->validatorLaboComment);
                                setCellValueWithTextFormat($object->getActiveSheet(),24, $ligne, $demande[0]->payerComment);
                                setCellValueWithTextFormat($object->getActiveSheet(),25, $ligne, $demande[0]->forLaboComment);
                                $typePaiement="Patient";
                                if($demande[0]->typePaiement!="PATIENT"){
                                    $typePaiement="Tiers";
                                }
                                setCellValueWithTextFormat($object->getActiveSheet(),26, $ligne, $typePaiement);
                                $object->getActiveSheet()->getStyle("A".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);
                                
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($demande[0]->cout);
                   $ligne ++;
                    
                }
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
        $directoryName = dirname(__FILE__) . "/../../export_temporaire/excel/";
        $filePath = $directoryName . $fileName;
        $object_writer->save($filePath);

        $result = array(
            'status' => true,
            'name' => $fileName,
            'filePathParent' => "export_temporaire",
            'filePathChild' => "excel"
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($result));
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelToutesClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_toutes/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('validation_date') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('refund_date') ,
                    trans('statut_date') ,
                    trans('labo_comment') ,
                    trans('commentary') .' '. trans('payer') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('refund_date') ,
                        trans('statut_date') ,
                        trans('labo_comment') ,
                        trans('commentary') .' '. trans('payer') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                               // trans('date_of_raise'),
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                                        );
                        }
                        

                    
                }
            }
            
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
            /*$object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);*/
            if ($user=="administrator" || $user=="validator" || $user=="labo") {
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            }

            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:P1";
            if ($user=="administrator" || $user=="validator" || $user=="labo") {
                $style="A1:S1";
            }
            
            /*if ($user=="checker") {
                $style="A1:U1";
            }*/
            /*if ($user=="validator") {
                $style="A1:W1";
            }*/
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                        $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n".".".$val;
                            }else{
                                $datcur=$value->date_relance;
                                    if (count($datcur)>1) {
                                        $relance.=".".$val;
                                    }else{
                                        $relance.=$val;
                                    }
                            }
                        }
                        $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_refu);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $datcur=$value->date_relance;
                                    if (count($datcur)>1) {
                                        $relance.=".".$val;
                                    }else{
                                        $relance.=$val;
                                    }
                                }
                            }
                            $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_refu);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                               /* $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }*/
                                //$object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                                $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $datcur=$value->date_relance;
                                        if (count($datcur)>1) {
                                            $relance.=".".$val;
                                        }else{
                                            $relance.=$val;
                                        }
                                    }
                                }
                                $object->getActiveSheet()->getStyle('K'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                if ($user=="administrator" || $user=="validator" || $user=="labo") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":S".$ligne);
                    
                }else{
                   /* if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    } else {*/
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    //}
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_toutes/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelEtudes()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement etudes-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_etudes/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user',true));
           
                $table_columns = array(
                    trans('code') ,
                    trans('etude') ,
                    'Labo',
                    'Email labo',
                    trans('nometprenom') ,
                    trans('monnaie') ,
                    trans('affiche_initial') ,
                    trans('cout_fixeKmexcel') ,
                    trans('cout_VPkmexcel') ,
                    trans('pays') ,
                    //trans('title_matpe') ,
                    //trans('title_matpe_prestation') ,
                    trans('taskOrder') ,
                    trans('dateTaskOrder') ,
                    trans('changeOrderTotal') ,
                    trans('dateChangeOrderDernier') ,
                    trans('purchaseOrder') ,
                    trans('datePurchaseOrder') ,
                    trans('billCode') ,
                    trans('dateBillCode') ,
                    //trans('dateCloture') ,
                    //trans('dateClotureFinal') ,
                    //trans('statut') 
                );
            
            
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('C')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(45);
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
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
           
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            //$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            //$object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            
            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:R1";
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $etude = array();
            $etude = json_decode($this->input->post('data'));
            //$etude = $this->input->post('data',true);
            //$etude = json_decode($etude);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';
            if (is_array($etude) || is_object($etude))
            {
                $montant=0;
                foreach ($etude as $key => $value)
                {
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->code);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->etude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->labo);
                        
                        $email="";
                        foreach ($value->email as $key => $val) {
                            if ($email!="") {
                                $email.="\n"."-".$val;
                            }else{
                                $datemai=$value->email;
                                    if (count($datemai)>1) {
                                        $email.="-".$val;
                                    }else{
                                        $email.=$val;
                                    }
                            }
                        }
                        $object->getActiveSheet()->getStyle('D'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $email);
                        $nometprenom="";
                        foreach ($value->nometprenom as $key => $val) {
                            if ($nometprenom!="") {
                                $nometprenom.="\n"."-".$val;
                            }else{
                                $datcur=$value->nometprenom;
                                    if (count($datcur)>1) {
                                        $nometprenom.="-".$val;
                                    }else{
                                        $nometprenom.=$val;
                                    }
                            }
                        }
                        $object->getActiveSheet()->getStyle('E'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $nometprenom);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->monnaie);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->initial);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->coutfixe);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->coutparkm);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->pays);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->objetavance);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->objetprestation);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->contrat);
                        $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->date_contrat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->amendement);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_amendement);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->purchase);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_purchase);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->bill);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_bill);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(21, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->date_cloture);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(22, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $value->date_cloturefinal);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, $value->statut);
                        
                        $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylecontenu);
                    
                        $styleleft = array(
                            'alignment' => array(
                                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT
                            )
                        );
                        $object->getActiveSheet()->getStyle('D'.$ligne)->applyFromArray($styleleft);
                   $ligne ++;
                    
                }
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_temporaire/excel/".$fileName);
        //echo $fileName;
        $result=array(
            'status'=>true,
            'name'=>$fileName,
            'filePathParent'=>"export_temporaire",
            'filePathChild'=>"excel"
        );
       
        $this->output->set_content_type('application/json')->set_output(json_encode($result));
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelAudit()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Audit-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_audit/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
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
                trans('beneficiaireexcel') ,
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') 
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
            //$object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:M1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:M1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);;
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                $object->getActiveSheet()->getStyle("A".$ligne.":M".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":M".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_audit/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelAuditClient()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Audit-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_audit/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('num_demand') ,
                trans('study') ,
                trans('num_patient') ,
                trans('num_center') ,
                trans('date_visit') ,
                trans('nature_of_expense') ,
                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                trans('status') ,
                trans('creation_dateexcel') 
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
            /*$object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);*/
            //$object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:I1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:I1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->numPatient);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numCentre);
                   $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->natureDepense);;
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyle("A".$ligne.":I".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                $object->getActiveSheet()->getStyle("A".$ligne.":I".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":I".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_audit/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.4
     */
    function extractExcelBudget_surveillance()
    {
        if ($this->session->userdata('isUserLoggedIn')) {            
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Budget surveillance-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_budget_surveillance/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('registration_study_code') ,
                trans('registration_study_name') ,
                trans('avance_fond_appele') ,
                trans('som_facture_faite') ,
                trans('montant_contrat') ,
                trans('fond_restant_commande') ,
                trans('demande_co') ,
                trans('tresorie_jourj') ,
                trans('tresorie_futur') ,
                trans('date_modification') ,
                trans('demande_fond_nonpaye') ,
                trans('retard_fond') 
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
            //$object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            //$object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:L1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:L1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                                           
                   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->nomEtude);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->avance_appel_fond);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->facturation_faite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->montant_contrat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->fond_restant_commande);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->demande_co);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->tresorie_j);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->tresorie_f);
                   $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->date_modification);;
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->demande_fond_nonp);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->retard_demande_fond);
                   $object->getActiveSheet()->getStyle("A".$ligne.":L".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   
                   $ligne ++;
                    
                }
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_budget_surveillance/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande par bimestre
     * @author Bruce
     * @version 2.0.1
     */
    function extractExcelToutesDemande()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            set_time_limit(0);
		    ini_set ('memory_limit', '1024M');
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user'));
            $email = json_decode($this->input->post('email'));
            $annee = json_decode($this->input->post('annee'));
            $bimestre = json_decode($this->input->post('bimestre'));
            $anneemois1 = "";
            $anneemois2 = "";
            if ($bimestre=="1") {
                $anneemois1 = $annee."/"."01";
                $anneemois2 = $annee."/"."02";
            }            
            if ($bimestre=="2") {
                $anneemois1 = $annee."/"."03";
                $anneemois2 = $annee."/"."04";
            }
            if ($bimestre=="3") {
                $anneemois1 = $annee."/"."05";
                $anneemois2 = $annee."/"."06";
            }
            if ($bimestre=="4") {
                $anneemois1 = $annee."/"."07";
                $anneemois2 = $annee."/"."08";
            }            
            if ($bimestre=="5") {
                $anneemois1 = $annee."/"."09";
                $anneemois2 = $annee."/"."10";
            }
            if ($bimestre=="6") {
                $anneemois1 = $annee."/"."11";
                $anneemois2 = $annee."/"."12";
            }
            $demande = array();
            if ($user=="validator" || $user=="validatorpseudo") {
                                  
                $demande = $this->demande->getAllDemandebyannee($anneemois1,$anneemois2);                
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('submission_date') ,
                    trans('date_of_last_raise') ,
                    trans('validation_date') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('refund_date') ,
                    trans('statut_date') ,
                    trans('labo_comment') ,
                    trans('commentary') .' '. trans('payer') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {
                    $demande = $this->demande->getAllDemandebyanneelisteEtude($anneemois1,$anneemois2,$email);
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('refund_date') ,
                        trans('statut_date') ,
                        trans('labo_comment') ,
                        trans('commentary') .' '. trans('payer') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker" || $user=="checkerpseudo") {
                                              
                            $demande = $this->demande->getAllDemandebyannee($anneemois1,$anneemois2);
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                               // trans('date_of_raise'),
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                                               
                            $demande = $this->demande->getAllDemandebyannee($anneemois1,$anneemois2);                            
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                                        );
                        }
                        

                    
                }
            }
            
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
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            if ($user=="administrator" || $user=="validator") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            }
            if ($user=="checker"){
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            }
            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:S1";
            if ($user=="administrator" || $user=="administratorpseudo") {
                $style="A1:W1";
            }
            
            /*if ($user=="checker") {
                $style="A1:U1";
            }*/
            if ($user=="validator" || $user=="validatorpseudo") {
                $style="A1:W1";
            }
            if ($user=="checker" || $user=="checkerpseudo") {
                $style="A1:V1";
            }
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$demande = array();
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';
            $textformat="PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT";    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                { 
                    if (in_array($value->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) {
                    //on ne fait rien pour l'instant
                    }else{ 
                    if ($user=="validator" || $user=="validatorpseudo") {
                        $userIsPseudonymized = $user === "validatorpseudo";
                        $demanderName = ($userIsPseudonymized && $value->type_user === "P") ? pseudonymizeName($value->nomDemandeur, $value->prenomDemandeur) : $value->nomDemandeur . " " . $value->prenomDemandeur;
                        $patientName = $userIsPseudonymized ? pseudonymizeName($value->nomPatient, $value->prenomPatient) : $value->nomPatient . ' ' . $value->prenomPatient;
                        $paymentName = ($userIsPseudonymized && $value->typePaiement === "PATIENT") ? pseudonymizeBeneficiaryName($value->nomPaiement) : $value->nomPaiement;
                        
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $demanderName);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $patientName);
                        if ($value->affiche_patient=="1") {                                    
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                        }
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $paymentName);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                        $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_refu);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_labo));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->commentaire_p));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, utf8_encode($value->attention_labo));
                        $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            if ($value->affiche_patient=="1") {                                    
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialesPatient);
                            }
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, trans($value->natureDepense) );
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->cout);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, html_entity_decode(trans($value->statut) ));
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_refu);
                            $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, utf8_encode($value->commentaire_labo));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->commentaire_p));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->attention_labo));
                            $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker" || $user=="checkerpseudo") { 
                                
                                $userIsPseudonymized = $user === "checkerpseudo";
                                $demanderName = ($userIsPseudonymized && $value->type_user === "P") ? pseudonymizeName($value->nomDemandeur, $value->prenomDemandeur) : $value->nomDemandeur . " " . $value->prenomDemandeur;
                                $patientName = $userIsPseudonymized ? pseudonymizeName($value->nomPatient, $value->prenomPatient) : $value->nomPatient . ' ' . $value->prenomPatient;
                                $paymentName = ($userIsPseudonymized && $value->typePaiement === "PATIENT") ? pseudonymizeBeneficiaryName($value->nomPaiement) : $value->nomPaiement;
                        
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $demanderName);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $patientName);
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $paymentName );
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                            } else {
                                
                                $userIsPseudonymized = $user === "administratorpseudo";
                                $demanderName = ($userIsPseudonymized && $value->type_user === "P") ? pseudonymizeName($value->nomDemandeur, $value->prenomDemandeur) : $value->nomDemandeur . " " . $value->prenomDemandeur;
                                $patientName = $userIsPseudonymized ? pseudonymizeName($value->nomPatient, $value->prenomPatient) : $value->nomPatient . ' ' . $value->prenomPatient;
                                $paymentName = ($userIsPseudonymized && $value->typePaiement === "PATIENT") ? pseudonymizeBeneficiaryName($value->nomPaiement) : $value->nomPaiement;
                        
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $demanderName);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $patientName);
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $paymentName);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->cout);
                   $ligne ++;
                }
                    
                }
                if ($user=="administrator" || $user=="validator" || $user=="administratorpseudo" || $user=="validatorpseudo") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":W".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="checkerpseudo") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":V".$ligne);
                    }else{
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":T".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            /*$object_writer->save(dirname(__FILE__) ."/../../export_toutes/excel/".$fileName);
        echo $fileName;*/
        $directoryName = dirname(__FILE__) ."/../../export_temporaire/excel/";
        $filePath = $directoryName. $fileName;
        $object_writer->save($filePath);
                        
        $result=array(
                        'status'=>true,
                        'name'=>$fileName,
                        'filePathParent'=>"export_temporaire",
                        'filePathChild'=>"excel"
                    );
                       // echo json_encode($result);
        $this->output->set_content_type('application/json')->set_output(json_encode($result));
        
        }else{
        
            redirect('users/login');
    
        }
    }
    
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelToutesDemandeLigne()
    {
           // set_time_limit(0);
		    //ini_set ('memory_limit', '1024M');
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_toutes/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = "administrator";
            //$annee = json_decode($this->input->post('annee'));
            if ($user=="validator") {
                $table_columns = array(
                    trans('num_demand'),
                    trans('study'),
                    trans('demandeur'),
                    trans('patient'),
                    trans('initials'),
                    trans('num_patient'),
                    trans('num_center'),
                    trans('beneficiaireexcel'),
                    trans('date_visit'),
                    trans('nature_of_expense'),
                    trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                    trans('status'),
                    trans('creation_dateexcel'),
                    trans('submission_date'),
                    trans('date_of_last_raise'),
                    trans('validation_date'),
                    trans('date_saisi_payment'),
                    trans('date_reelle_paiementexcel'),
                    trans('refund_date'),
                    trans('statut_date'),
                    trans('labo_comment'),
                    trans('commentary').' '. trans('payer'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('refund_date') ,
                        trans('statut_date') ,
                        trans('labo_comment') ,
                        trans('commentary') .' '. trans('payer') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                               // trans('date_of_raise'),
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                //trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel') ,
                                trans('refund_date') ,
                                trans('statut_date') ,
                                trans('labo_comment') ,
                                trans('commentary') .' '. trans('payer') ,
                                trans('commentary_for_laboexcel') 
                                        );
                        }
                        

                    
                }
            }
            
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
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            if ($user=="administrator" || $user=="validator") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            }
            if ($user=="checker"){
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            }
            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:T1";
            if ($user=="administrator") {
                $style="A1:W1";
            }
            
            /*if ($user=="checker") {
                $style="A1:U1";
            }*/
            if ($user=="validator") {
                $style="A1:W1";
            }
            if ($user=="checker") {
                $style="A1:V1";
            }
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$demande = array();html_entity_decode
            $demandes = $this->demande->getAllDemandeLigne();
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';
            $textformat="PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT";    
            if (is_array($demandes) || is_object($demandes))
            {   
                $montant=0;
                foreach ($demandes as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, utf8_encode($value->nomDemandeur)." ".utf8_encode($value->prenomDemandeur));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, utf8_encode($value->nomPatient)." ".utf8_encode($value->prenomPatient));
                        if ($value->affiche_patient=="1") {                                    
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                        }
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                        $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_refu);
                        $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_labo));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->commentaire_p));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, utf8_encode($value->attention_labo));
                        $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            if ($value->affiche_patient=="1") {                                    
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialesPatient);
                            }
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->cout);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, html_entity_decode(trans($value->statut) ));
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_refu);
                            $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, utf8_encode($value->commentaire_labo));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->commentaire_p));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->attention_labo));
                            $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, utf8_encode($value->nomDemandeur)." ".utf8_encode($value->prenomDemandeur));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, utf8_encode($value->nomPatient)." ".utf8_encode($value->prenomPatient));
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, utf8_encode($value->nomDemandeur)." ".utf8_encode($value->prenomDemandeur));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, utf8_encode($value->nomPatient)." ".utf8_encode($value->prenomPatient));
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->cout);
                   $ligne ++;
                    
                }
                if ($user=="administrator" || $user=="validator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":W".$ligne);
                    
                }else{
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":V".$ligne);
                    }else{
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":T".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
        header('Content-Type: application/vnd.ms-excel');
        $currentDateTime = date('Y-m-d');
        header('Content-Disposition: attachment; filename="Demandes_' . $fileName.'"');

        $object_writer->save('php://output');
        
       
    }
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande 
     * @author Bruce
     * @version 1.1.3
     */
    function extractExcelToutesDemandeRembourse()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) ."/../../export_paid/excel/";
                
                //Check if the directory already exists.
            if(!is_dir($directoryName))
            {
                mkdir($directoryName, 0777,true);
            }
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
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    //'color' => array('rgb' => 'E05CC2')
                    //'color' => array('rgb' => 'CACCCC')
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
                        //'color' => array('rgb' => '91317c')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                           // 'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $user = json_decode($this->input->post('user'));
            $email = json_decode($this->input->post('email'));
            $annee = json_decode($this->input->post('annee'));
            $demande = array();
            if ($user=="validator") {
                if (strval($annee)=="toutes") {                    
                    $demande = $this->demande->getAllDemandePaid();
                }else{                    
                    $demande = $this->demande->getAllDemandePaidbyannee(intval($annee));
                }
                $table_columns = array(
                    trans('num_demand') ,
                    trans('study') ,
                    trans('demandeur') ,
                    trans('patient') ,
                    trans('initials') ,
                    trans('num_patient') ,
                    trans('num_center') ,
                    trans('beneficiaireexcel') ,
                    trans('date_visit') ,
                    trans('nature_of_expense') ,
                    trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                    trans('status') ,
                    trans('creation_dateexcel') ,
                    trans('date_saisi_payment') ,
                    trans('date_reelle_paiementexcel') ,
                    trans('num_fact') ,
                    trans('commentary_for_laboexcel') 
                );
            }else{
                if ($user=="labo") {                    
                    if (strval($annee)=="toutes") {                    
                        $demande = $this->demande->getAllDemandePaidbylistEtude($email);
                    }else{                    
                        $demande = $this->demande->getAllDemandePaidbyanneelisteEtude(intval($annee),$email);
                    }
                    $table_columns = array(
                        trans('num_demand') ,
                        trans('study') ,
                        trans('initials') ,
                        trans('num_patient') ,
                        trans('num_center') ,
                        trans('date_visit') ,
                        trans('nature_of_expense') ,
                        trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                        trans('status') ,
                        trans('creation_dateexcel') ,
                        trans('submission_date') ,
                        trans('date_of_raise') ,
                        trans('validation_date') ,
                        trans('date_saisi_payment') ,
                        trans('date_reelle_paiementexcel') ,
                        trans('labo_comment') ,
                        trans('commentary_for_laboexcel') 
                    );
                }else{
                        if ( $user=="checker") {
                            if (strval($annee)=="toutes") {                    
                                $demande = $this->demande->getAllDemandePaid();
                            }else{                    
                                $demande = $this->demande->getAllDemandePaidbyannee(intval($annee));
                            }
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        } else {
                            if (strval($annee)=="toutes") {                    
                                $demande = $this->demande->getAllDemandePaid();
                            }else{                    
                                $demande = $this->demande->getAllDemandePaidbyannee(intval($annee));
                            }
                            $table_columns = array(
                                trans('num_demand') ,
                                trans('study') ,
                                trans('demandeur') ,
                                trans('patient') ,
                                trans('initials') ,
                                trans('num_patient') ,
                                trans('num_center') ,
                                trans('beneficiaireexcel') ,
                                trans('date_visit') ,
                                trans('nature_of_expense') ,
                                trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
                                trans('status') ,
                                trans('creation_dateexcel') ,
                                trans('submission_date') ,
                                trans('date_of_raise') ,
                                trans('validation_date') ,
                                trans('date_saisi_payment') ,
                                trans('date_reelle_paiementexcel') ,
                                trans('labo_comment') ,
                                trans('commentary') . ' ' . trans('payer') ,
                                trans('num_fact') ,
                                trans('commentary_for_laboexcel') 
                            );
                        }
                        

                    
                }
            }
            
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
            if ($user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            }
            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:P1";
            if ($user=="administrator") {
                $style="A1:V1";
            }
            
           /* if ($user=="checker") {
                $style="A1:R1";
            }*/
            $object->getActiveSheet(0)->getStyle($style)->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle($style)->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }

            //$beneficiaire = json_decode($beneficiaire);
            //$demande = $this->input->post('data',true);
            //$demande = json_decode($demande);
            $ligne =2;
            $dateformat = 'dd/mm/yyyy';    
            if (is_array($demande) || is_object($demande))
            {   
                $montant=0;
                foreach ($demande as $key => $value)
                {   
                    if ($user=="validator") {                       
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne,utf8_encode($value->nomDemandeur)." ".utf8_encode($value->prenomDemandeur));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, strval(utf8_encode($value->nomPatient))." ".strval(utf8_encode($value->prenomPatient)));
                        if ($value->affiche_patient=="1") {                                    
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                        }
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, strval(utf8_encode($value->num_facture)));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, strval(utf8_encode($value->attention_labo)));
                        $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            if ($value->affiche_patient=="1") {                                    
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialesPatient);
                            }
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, trans($value->natureDepense) );
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->cout);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne,html_entity_decode(trans($value->statut) ));
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, utf8_encode($value->commentaire_labo));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, utf8_encode($value->attention_labo));
                            $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                            
                        }else{
                            if ($user=="checker") {                      
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, utf8_encode($value->nomDemandeur)." ".utf8_encode($value->prenomDemandeur));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, utf8_encode($value->nomPatient)." ".utf8_encode($value->prenomPatient));
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, strval(utf8_encode($value->num_facture)));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, utf8_decode(utf8_encode($value->nomDemandeur))." ".utf8_decode(utf8_encode($value->prenomDemandeur)));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, utf8_encode($value->nomPatient)." ".utf8_encode($value->prenomPatient));
                                if ($value->affiche_patient=="1") {                                    
                                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialesPatient);
                                }
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, utf8_encode($value->nomPaiement));
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense) );
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut) ));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $daterelance = $this->historiqueRelance->getHistoriquerelanceByDemande($value->id);
                                $relance="";
                                if (is_array($daterelance) || is_object($daterelance))
                                {
                                    if (count($daterelance)!=0) {
                                        foreach ($daterelance as $key => $val) {
                                            if ($relance!="") {
                                                $relance.="\n".".".strval($val->date_relance);
                                            }else{
                                                $relance.=".".strval($val->date_relance);
                                            }
                                        }
                                    }

                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_p));
                               /* $num_facture="";
                                if (isset($value->num_facture) && $value->num_facture!=null) {
                                    $num_facture=strval($value->num_facture);
                                }*/
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, strval(utf8_encode($value->num_facture)));
                               /* $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));*/
                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->cout);
                   $ligne ++;
                    
                }
                if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":V".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":Q".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":Q".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":Q".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_paid/excel/".$fileName);
        echo $fileName;
        //echo json_encode($demande);
        }else{
        
            redirect('users/login');
    
        }
    }
} 

function setCellValueWithTextFormat($sheet, $col, $row, $value) {
    $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row;
    $sheet->getStyle($cellCoordinate)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
    $sheet->setCellValueByColumnAndRow($col, $row, $value);
}