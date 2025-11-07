<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord
 * @author PharmaSpecific
 * @version 2.1
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

// Import the core class of PhpSpreadsheet
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Import the Xlsx writer class
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;    
class ExportExcel extends CI_Controller
{
    /**
     *  Construteur de la classe excel
     *  Chargement de tous les models � utiliser
     *  @author Bruce
     *  @version 2.0
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('demande');
        $this->load->model('historiqueRelance');
    }
    

    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 2.0
     */
    function extractExcelNouvelDemande()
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
                trans('addresse'),
                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                trans('status'),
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
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:N1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:N1")->getAlignment()->setWrapText(true);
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
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->adresse);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
               /* $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 2.0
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
                trans('num_demand'),
                trans('study'),
                trans('num_patient'),
                trans('num_center'),
                trans('date_visit'),
                trans('nature_of_expense'),
                trans('addresse'),
                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                trans('status'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
     */
    function extractExcelChecked()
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
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:N1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:N1")->getAlignment()->setWrapText(true);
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
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_verif);
                   $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
               /* $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * Affiche et generer un fichier excel contenant les informations de la demande checked
     * @author Bruce
     * @version 2.0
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
                trans('num_demand'),
                trans('study'),
                trans('num_patient'),
                trans('num_center'),
                trans('date_visit'),
                trans('nature_of_expense'),
                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                trans('status'),
                trans('creation_dateexcel'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
           /* $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:N1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:N1")->getAlignment()->setWrapText(true);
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
                   $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                   $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                   $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                   $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_valid);
                   $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                /*$object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * @version 2.0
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
                trans('num_demand'),
                trans('study'),
                trans('num_patient'),
                trans('num_center'),
                trans('date_visit'),
                trans('nature_of_expense'),
                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                trans('status'),
                trans('creation_dateexcel'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('labo_comment'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                    if ($user=="checker") {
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
                            trans('num_fact'),
                            trans('commentary_for_laboexcel')
                        );
                    }else{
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
                            trans('date_of_raise'),
                            trans('labo_comment'),
                            trans('num_fact'),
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
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            }
            if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:N1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:R1";
            }
            if ($user=="checker") {
                $style="A1:P1";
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
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_relance);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $initialp);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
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
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            }else{
                                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n"."-".$val;
                                    }else{
                                        $relance.="-".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaire_labo);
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
               /* if ($user=="checker" || $user=="validator" || $user=="administrator") { 
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    }else{
                        $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":R".$ligne);
                    }
                }else{
                    $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * @version 2.0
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
                    trans('num_demand'),
                    trans('study'),
                    trans('num_patient'),
                    trans('num_center'),
                    trans('date_visit'),
                    trans('nature_of_expense'),
                    trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                    trans('status'),
                    trans('creation_dateexcel'),
                    trans('submission_date'),
                    trans('date_of_last_raise'),
                    trans('labo_comment'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                    if ($user=="checker") {
                        $table_columns = array(
                            trans('num_demand'),
                            trans('study'),
                            trans('num_patient'),
                            trans('num_center'),
                            trans('date_visit'),
                            trans('nature_of_expense'),
                            trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                            trans('status'),
                            trans('creation_dateexcel'),
                            trans('submission_date'),
                            trans('num_fact'),
                            trans('commentary_for_laboexcel')
                        );
                    }else{
                        $table_columns = array(
                            trans('num_demand'),
                            trans('study'),
                            trans('num_patient'),
                            trans('num_center'),
                            trans('date_visit'),
                            trans('nature_of_expense'),
                            trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                            trans('status'),
                            trans('creation_dateexcel'),
                            trans('submission_date'),
                            trans('date_of_raise'),
                            trans('labo_comment'),
                            trans('num_fact'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('labo_comment'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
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
                                trans('validation_date'),
                                trans('labo_comment'),
                                trans('num_fact'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('labo_comment'),
                                trans('num_fact'),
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
            if ($user=="validator" || $user=="administrator") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            }
            if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
                $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            }
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:O1";
            if ( $user=="validator" || $user=="administrator") {
                $style="A1:S1";
            }
            
            if ($user=="checker") {
                $style="A1:R1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                            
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
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
               /* if ($user=="validator" || $user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":S".$ligne);
                    
                }else{
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":R".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":R".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":O".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * @version 2.0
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
                    trans('num_demand'),
                    trans('study'),
                    trans('num_patient'),
                    trans('num_center'),
                    trans('date_visit'),
                    trans('nature_of_expense'),
                    trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                    trans('status'),
                    trans('creation_dateexcel'),
                    trans('submission_date'),
                    trans('date_of_last_raise'),
                    trans('validation_date'),
                    trans('labo_comment'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                                trans('validation_date'),
                                trans('labo_comment'),
                                trans('num_fact'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('labo_comment'),
                                trans('num_fact'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('date_saisi_payment'),
                    //trans('date_reelle_paiementexcel'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('date_saisi_payment'),
                        //trans('date_reelle_paiementexcel'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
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
                                trans('date_saisi_payment'),
                                //trans('date_reelle_paiementexcel'),
                                trans('num_fact'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                //trans('date_reelle_paiementexcel'),
                                trans('labo_comment'),
                                trans('commentary'). ' ' . trans('payer'),
                                trans('num_fact'),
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
                $style="A1:U1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->num_facture);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                            //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            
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
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->num_facture);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
                /*if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":U".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * @version 2.0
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
                    trans('num_demand'),
                    trans('study'),
                    trans('num_patient'),
                    trans('num_center'),
                    trans('date_visit'),
                    trans('nature_of_expense'),
                    trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                    trans('status'),
                    trans('creation_dateexcel'),
                    trans('date_saisi_payment'),
                    trans('date_reelle_paiementexcel'),
                    trans('num_fact'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('date_saisi_payment'),
                        trans('date_reelle_paiementexcel'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('num_fact'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('labo_comment'),
                                trans('commentary'). ' ' . trans('payer'),
                                trans('num_fact'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('refund_date'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('refund_date'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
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
                                trans('refund_date'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('refund_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            }
           /* if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:O1";
            if ($user=="administrator") {
                $style="A1:T1";
            }
            
            /*if ($user=="checker") {
                $style="A1:R1";
            }*/
            if ($user=="labo") {
                $style="A1:P1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n".".".$val;
                                }else{
                                    $relance.=".".$val;
                                }
                            }
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->commentaire_labo);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->attention_labo);
                            $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            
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
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
               /* if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":T".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":O".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":O".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; */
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
     * @version 2.0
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
                    trans('num_demand'),
                    trans('study'),
                    trans('num_patient'),
                    trans('num_center'),
                    trans('date_visit'),
                    trans('nature_of_expense'),
                    trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                    trans('status'),
                    trans('creation_dateexcel'),
                    trans('refund_date'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('refund_date'),
                        trans('labo_comment'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('refund_date'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('refund_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
     */
    function extractExcelToutes()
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
                    //trans('date_reelle_paiementexcel'),
                    trans('refund_date'),
                    trans('statut_date'),
                    trans('labo_comment'),
                    trans('commentary').' '. trans('payer'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('date_saisi_payment'),
                        //trans('date_reelle_paiementexcel'),
                        trans('refund_date'),
                        trans('statut_date'),
                        trans('labo_comment'),
                        trans('commentary').' '. trans('payer'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                //trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                //trans('labo_comment'),
                                //trans('commentary').' '. trans('payer'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                //trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
            if ($user=="administrator") {
                $style="A1:V1";
            }
            
            /*if ($user=="checker") {
                $style="A1:U1";
            }*/
            if ($user=="validator") {
                $style="A1:V1";
            }
            if ($user=="checker") {
                $style="A1:T1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                        $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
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
                        $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                        $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->commentaire_labo);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->commentaire_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $value->attention_labo);
                        $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                    }else{
                        if ($user=="labo") {                      
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->id);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->codeEtude);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->initialPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->numPatient);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->numCentre);
                            $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->dateVisite);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->natureDepense);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->montant);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->statut);
                            $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->creation_date);
                            $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->date_soumission);
                            $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($dateformat);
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
                            $object->getActiveSheet()->getStyle('L'.$ligne)->getAlignment()->setWrapText(true);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $relance);
                            $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_validation_labo);
                            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                            //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nomDemandeur);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nomPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $value->initialPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $value->numPatient);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $value->numCentre);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->nomBeneficiaire);
                                $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $value->dateVisite);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n".".".$val;
                                    }else{
                                        $relance.=".".$val;
                                    }
                                }
                                //$object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                               // $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->commentaire_labo);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylecontenu);
                            } else {
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->natureDepense);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->montant);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->statut);
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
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
                                $object->getActiveSheet()->getStyle('O'.$ligne)->getAlignment()->setWrapText(true);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $relance);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_saisie_p);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->commentaire_labo);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->commentaire_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $value->attention_labo);
                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->montant);
                   $ligne ++;
                    
                }
               /* if ($user=="administrator" || $user=="validator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":V".$ligne);
                    
                }else{
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":T".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":T".$ligne);
                    }else{
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":S".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++;*/ 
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
     * @version 2.0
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
                    trans('num_demand'),
                    trans('study'),
                    trans('num_patient'),
                    trans('num_center'),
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
                        trans('num_demand'),
                        trans('study'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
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
                        if ( $user=="checker") {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                               // trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            $table_columns = array(
                                trans('num_demand'),
                                trans('study'),
                                trans('num_patient'),
                                trans('num_center'),
                                trans('date_visit'),
                                trans('nature_of_expense'),
                                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                                trans('status'),
                                trans('creation_dateexcel'),
                                trans('submission_date'),
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('code'),
                    trans('etude'),
                    'Labo',
                    'Email labo',
                    trans('nometprenom'),
                    trans('monnaie'),
                    trans('affiche_initial'),
                    trans('cout_fixeKmexcel'),
                    trans('cout_VPkmexcel'),
                    trans('pays'),
                    trans('title_matpe'),
                    trans('title_matpe_prestation'),
                    trans('taskOrder'),
                    trans('dateTaskOrder'),
                    trans('changeOrder'),
                    trans('dateChangeOrder'),
                    trans('purchaseOrder'),
                    trans('datePurchaseOrder'),
                    trans('billCode'),
                    trans('dateBillCode'),
                    trans('dateCloture'),
                    trans('dateClotureFinal'),
                    trans('statut')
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
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            
            /*if ($user=="checker") {
                $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            }*/
            /*$object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;
            $style="A1:W1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->objetavance);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $value->objetprestation);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->contrat);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);                        
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_contrat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->amendement);
                        $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_amendement);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->purchase);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_purchase);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->bill);
                        $object->getActiveSheet()->getStyleByColumnAndRow(20, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, $value->date_bill);
                        $object->getActiveSheet()->getStyleByColumnAndRow(21, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, $value->date_cloture);
                        $object->getActiveSheet()->getStyleByColumnAndRow(22, $ligne)->getNumberFormat()->setFormatCode($dateformat); 
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, $value->date_cloturefinal);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(23, $ligne, $value->statut);
                        
                        $object->getActiveSheet()->getStyle("A".$ligne.":W".$ligne)->applyFromArray($stylecontenu);
                    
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
            $object_writer->save(dirname(__FILE__) ."/../../export_etudes/excel/".$fileName);
        echo $fileName;
       // echo $demande;
        }else{
        
            redirect('users/login');
    
        }
    }
    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 2.0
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                trans('num_demand'),
                trans('study'),
                trans('num_patient'),
                trans('num_center'),
                trans('date_visit'),
                trans('nature_of_expense'),
                trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                trans('status'),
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                trans('registration_study_code'),
                trans('registration_study_name'),
                trans('avance_fond_appele'),
                trans('som_facture_faite'),
                trans('montant_contrat'),
                trans('fond_restant_commande'),
                trans('demande_co'),
                trans('tresorie_jourj'),
                trans('tresorie_futur'),
                trans('date_modification'),
                trans('demande_fond_nonpaye'),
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
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 2.0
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
            $user = json_decode($this->input->post('user'));
            $email = json_decode($this->input->post('email'));
            $annee = json_decode($this->input->post('annee'));
            $demande = array();
            if ($user=="validator") {
                if (strval($annee)=="toutes") {                    
                    $demande = $this->demande->getAllDemande();
                }else{                    
                    $demande = $this->demande->getAllDemandebyannee(intval($annee));
                }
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
                    //trans('date_saisi_payment'),
                    trans('date_reelle_paiementexcel'),
                    trans('refund_date'),
                    trans('statut_date'),
                    trans('labo_comment'),
                    trans('commentary').' '. trans('payer'),
                    trans('commentary_for_laboexcel')
                );
            }else{
                if ($user=="labo") {
                    if (strval($annee)=="toutes") {                    
                        $demande = $this->demande->getAllDemandebylistEtude($email);
                    }else{                    
                        $demande = $this->demande->getAllDemandebyanneelisteEtude(intval($annee),$email);
                    }
                    $table_columns = array(
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        //trans('date_saisi_payment'),
                        trans('date_reelle_paiementexcel'),
                        trans('refund_date'),
                        trans('statut_date'),
                        trans('labo_comment'),
                        trans('commentary').' '. trans('payer'),
                        trans('commentary_for_laboexcel')
                    );
                }else{
                        if ( $user=="checker") {
                            if (strval($annee)=="toutes") {                    
                                $demande = $this->demande->getAllDemande();
                            }else{                    
                                $demande = $this->demande->getAllDemandebyannee(intval($annee));
                            }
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
                               // trans('date_of_raise'),
                                trans('validation_date'),
                                //trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            if (strval($annee)=="toutes") {                    
                                $demande = $this->demande->getAllDemande();
                            }else{                    
                                $demande = $this->demande->getAllDemandebyannee(intval($annee));
                            }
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                //trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
            if ($user=="administrator") {
                $style="A1:V1";
            }
            
            /*if ($user=="checker") {
                $style="A1:U1";
            }*/
            if ($user=="validator") {
                $style="A1:V1";
            }
            if ($user=="checker") {
                $style="A1:U1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                        //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                        $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_labo));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_p));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));
                        $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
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
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, trans($value->natureDepense));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->cout);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, html_entity_decode(trans($value->statut)));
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
                           // $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_dernier_refu);
                            $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_dernier_statu);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, utf8_encode($value->commentaire_labo));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, utf8_encode($value->commentaire_p));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->attention_labo));
                            $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylecontenu);
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_soumission);
                                $object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_validation_labo);
                                $object->getActiveSheet()->getStyleByColumnAndRow(16, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, $value->date_saisie_p);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(17, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                                //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_dernier_refu);
                                $object->getActiveSheet()->getStyleByColumnAndRow(19, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, $value->date_dernier_statu);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(20, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, utf8_encode($value->commentaire_p));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->cout);
                   $ligne ++;
                    
                }
                if ($user=="administrator" || $user=="validator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":V".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":V".$ligne);
                    
                }else{
                    if ($user=="checker") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":U".$ligne);
                    }else{
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":S".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":S".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
                $ligne ++; 
            }
            //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_toutes/excel/".$fileName);
        echo $fileName;
        
        }else{
        
            redirect('users/login');
    
        }
    }
    
    
    /**
     * Affiche et generer un fichier excel contenant les informations de la demande validate par PS
     * @author Bruce
     * @version 2.0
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
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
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
                        if ( $user=="checker") {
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
                               // trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                //trans('date_saisi_payment'),
                                trans('date_reelle_paiementexcel'),
                                trans('refund_date'),
                                trans('statut_date'),
                                trans('labo_comment'),
                                trans('commentary').' '. trans('payer'),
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, html_entity_decode(trans($value->statut)));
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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
     * @version 2.0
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
                    trans('date_saisi_payment'),
                    //trans('date_reelle_paiementexcel'),
                    trans('num_fact'),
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
                        trans('num_demand'),
                        trans('study'),
                        trans('initials'),
                        trans('num_patient'),
                        trans('num_center'),
                        trans('date_visit'),
                        trans('nature_of_expense'),
                        trans('amount') . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')) . ')',
                        trans('status'),
                        trans('creation_dateexcel'),
                        trans('submission_date'),
                        trans('date_of_raise'),
                        trans('validation_date'),
                        trans('date_saisi_payment'),
                        //trans('date_reelle_paiementexcel'),
                        trans('labo_comment'),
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
                                trans('date_saisi_payment'),
                               // trans('date_reelle_paiementexcel'),
                                trans('num_fact'),
                                trans('commentary_for_laboexcel')
                            );
                        } else {
                            if (strval($annee)=="toutes") {                    
                                $demande = $this->demande->getAllDemandePaid();
                            }else{                    
                                $demande = $this->demande->getAllDemandePaidbyannee(intval($annee));
                            }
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
                                trans('date_of_raise'),
                                trans('validation_date'),
                                trans('date_saisi_payment'),
                                //trans('date_reelle_paiementexcel'),
                                trans('labo_comment'),
                                trans('commentary'). ' ' . trans('payer'),
                                trans('num_fact'),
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
                $style="A1:U1";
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
                        $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
                        $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                        $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                        //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                        //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, strval(utf8_encode($value->num_facture)));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, strval(utf8_encode($value->attention_labo)));
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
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
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, trans($value->natureDepense));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $value->cout);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne,html_entity_decode(trans($value->statut)));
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
                            //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                            //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, utf8_encode($value->commentaire_labo));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, utf8_encode($value->attention_labo));
                            $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
                            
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
                                $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->creation_date);
                                $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $value->date_saisie_p);
                                //$object->getActiveSheet()->getStyleByColumnAndRow(15, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, strval(utf8_encode($value->num_facture)));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $ligne, utf8_encode($value->attention_labo));
                                $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylecontenu);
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
                                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, trans($value->natureDepense));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $value->cout);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, html_entity_decode(trans($value->statut)));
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
                                //$object->getActiveSheet()->getStyleByColumnAndRow(18, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                                //$object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, $value->date_reelle_p);
                                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $ligne, utf8_encode($value->commentaire_labo));
                                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $ligne, utf8_encode($value->commentaire_p));
                               /* $num_facture="";
                                if (isset($value->num_facture) && $value->num_facture!=null) {
                                    $num_facture=strval($value->num_facture);
                                }*/
                                $object->getActiveSheet()->setCellValueByColumnAndRow(21, $ligne, strval(utf8_encode($value->num_facture)));
                               /* $object->getActiveSheet()->setCellValueByColumnAndRow(22, $ligne, utf8_encode($value->attention_labo));*/
                                $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
                            }

                            
                        }
                    }
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);
                   $montant = $montant + floatval($value->cout);
                   $ligne ++;
                    
                }
                if ($user=="administrator") { 
                    $object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylefooter);                            
                    $object->getActiveSheet()->mergeCells("A".$ligne.":U".$ligne);
                    
                }else{
                    if ($user=="checker" || $user=="validator") {
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    } else {
                    
                        $object->getActiveSheet()->getStyle("A".$ligne.":P".$ligne)->applyFromArray($stylefooter);                            
                        $object->getActiveSheet()->mergeCells("A".$ligne.":P".$ligne);
                    }
                }
                //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
                $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount').': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')));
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