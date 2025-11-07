<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Excel export
 * @author PharmaSpecific
 * @version 1.0.0
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

// Import the core class of PhpSpreadsheet
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Import the Xlsx writer class
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 
class Excel_export_statistique extends CI_Controller {
    /**
    *  Construteur de la classe tableau de bord
    *  Chargement de tous les models utiliser
    *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande, gendre -role - type - status de l'utilisateur,
    *  Maximun de ligne page de pagination
    *  @author Elia
    *  @version 1.1.3
    */
	function __construct() {
        parent::__construct();
        $this->load->model('excel_export_statistique_model');
		
	
    }
	/**
    * Export Excel
    * @author Bruce
    * @version 1.1.3
    */
    function extractExcelpharma()
    {
        
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            
            $fileName = 'Reporting-' . time() . '.xlsx';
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
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        //'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                            //'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                'Etude',
                'NOMBRE DEMANDE'
            );
    //sheet 1            
            $object->setActiveSheetIndex(0);
            $object->getActiveSheet(0)->setTitle('2020');
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(30);

            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('Y')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Z')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AB')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AC')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AE')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AF')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AH')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AI')->setWidth(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:B2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("A1:B1");
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(1,1, "JANVIER");
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('01','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(0)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(0)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('02','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(0)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('03','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(0)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('04','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(0)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('05','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(0)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('06','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(0)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('07','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(0)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('08','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(0)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('09','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(0)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('10','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(0)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('11','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(0)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('12','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //sheet 2
    $object->createSheet();
        $object->setActiveSheetIndex(1);
        $object->getActiveSheet(1)->setTitle('2021');
        $object->getActiveSheet(1)->getColumnDimension('A')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('B')->setWidth(30);

        $object->getActiveSheet(1)->getColumnDimension('D')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('E')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('G')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('H')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('J')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('K')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('M')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('N')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('P')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('Q')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('S')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('T')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('V')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('W')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('Y')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('Z')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AB')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AC')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AE')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AF')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AH')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AI')->setWidth(30);
        $column = 1;
        
        $object->getActiveSheet(1)->getStyle("A1:B2")->applyFromArray($styleTitre);
        $object->getActiveSheet(1)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
        $object->getActiveSheet(1)->mergeCells("A1:B1");
        $object->getActiveSheet(1)->setCellValueByColumnAndRow(1,1, "JANVIER");
        foreach ($table_columns as $field) {
            $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
            $column ++;
        }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(1)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('01','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(1)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(1)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('02','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(1)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('03','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(1)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('04','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(1)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('05','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(1)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('06','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(1)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('07','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(1)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('08','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(1)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('09','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(1)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('10','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(1)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('11','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(1)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('12','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //sheet 3
    $object->createSheet();
        $object->setActiveSheetIndex(2);
        $object->getActiveSheet(2)->setTitle('2022');
        $object->getActiveSheet(2)->getColumnDimension('A')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('B')->setWidth(30);

        $object->getActiveSheet(2)->getColumnDimension('D')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('E')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('G')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('H')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('J')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('K')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('M')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('N')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('P')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('Q')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('S')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('T')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('V')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('W')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('Y')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('Z')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AB')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AC')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AE')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AF')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AH')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AI')->setWidth(30);
        $column = 1;
        
        $object->getActiveSheet(2)->getStyle("A1:B2")->applyFromArray($styleTitre);
        $object->getActiveSheet(2)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
        $object->getActiveSheet(2)->mergeCells("A1:B1");
        $object->getActiveSheet(2)->setCellValueByColumnAndRow(1,1, "JANVIER");
        foreach ($table_columns as $field) {
            $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
            $column ++;
        }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(2)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('01','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(2)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(2)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('02','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(2)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('03','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(2)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('04','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(2)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('05','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(2)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('06','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(2)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('07','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(2)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('08','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(2)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('09','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(2)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('10','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(2)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('11','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(2)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuser('12','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }

        $object->setActiveSheetIndex(0); 
        $object_writer = new Xlsx($object);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="reporting.xlsx"');
		$object_writer->save('php://output');
       
    }
	/**
    * Export Excel demandeur
    * @author Bruce
    * @version 1.1.3
    */
    function extractExceldemandeur()
    {
        
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            
            $fileName = 'Reporting-' . time() . '.xlsx';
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
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        //'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                        //     'name'  => 'Arial Narrow',
                             'bold'  => true,
                        //     'size'  => 12,
                            //'color' => array('rgb' => 'FFFFFF')
                        )
            );
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                'Etude',
                'NOMBRE DEMANDE'
            );
    //sheet 1            
            $object->setActiveSheetIndex(0);
            $object->getActiveSheet(0)->setTitle('2020');
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(30);

            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('V')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('W')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('Y')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Z')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AB')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AC')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AE')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AF')->setWidth(30);
            
            $object->getActiveSheet(0)->getColumnDimension('AH')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('AI')->setWidth(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:B2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("A1:B1");
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(1,1, "JANVIER");
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('01','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(0)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(0)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('02','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(0)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('03','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(0)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('04','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(0)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('05','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(0)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('06','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(0)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('07','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(0)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('08','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(0)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('09','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(0)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('10','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(0)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('11','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(0)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(0)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(0)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('12','2020','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(0)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(0)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //sheet 2
    $object->createSheet();
        $object->setActiveSheetIndex(1);
        $object->getActiveSheet(1)->setTitle('2021');
        $object->getActiveSheet(1)->getColumnDimension('A')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('B')->setWidth(30);

        $object->getActiveSheet(1)->getColumnDimension('D')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('E')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('G')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('H')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('J')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('K')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('M')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('N')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('P')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('Q')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('S')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('T')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('V')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('W')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('Y')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('Z')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AB')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AC')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AE')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AF')->setWidth(30);
        
        $object->getActiveSheet(1)->getColumnDimension('AH')->setWidth(30);
        $object->getActiveSheet(1)->getColumnDimension('AI')->setWidth(30);
        $column = 1;
        
        $object->getActiveSheet(1)->getStyle("A1:B2")->applyFromArray($styleTitre);
        $object->getActiveSheet(1)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
        $object->getActiveSheet(1)->mergeCells("A1:B1");
        $object->getActiveSheet(1)->setCellValueByColumnAndRow(1,1, "JANVIER");
        foreach ($table_columns as $field) {
            $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
            $column ++;
        }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(1)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('01','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(1)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(1)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('02','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(1)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('03','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(1)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('04','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(1)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('05','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(1)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('06','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(1)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('07','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(1)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('08','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(1)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('09','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(1)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('10','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(1)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('11','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(1)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(1)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(1)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(1)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(1)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(1)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('12','2021','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(1)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(1)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //sheet 3
    $object->createSheet();
        $object->setActiveSheetIndex(2);
        $object->getActiveSheet(2)->setTitle('2022');
        $object->getActiveSheet(2)->getColumnDimension('A')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('B')->setWidth(30);

        $object->getActiveSheet(2)->getColumnDimension('D')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('E')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('G')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('H')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('J')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('K')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('M')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('N')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('P')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('Q')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('S')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('T')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('V')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('W')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('Y')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('Z')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AB')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AC')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AE')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AF')->setWidth(30);
        
        $object->getActiveSheet(2)->getColumnDimension('AH')->setWidth(30);
        $object->getActiveSheet(2)->getColumnDimension('AI')->setWidth(30);
        $column = 1;
        
        $object->getActiveSheet(2)->getStyle("A1:B2")->applyFromArray($styleTitre);
        $object->getActiveSheet(2)->getStyle("A1:B2")->getAlignment()->setWrapText(true);
        $object->getActiveSheet(2)->mergeCells("A1:B1");
        $object->getActiveSheet(2)->setCellValueByColumnAndRow(1,1, "JANVIER");
        foreach ($table_columns as $field) {
            $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
            $column ++;
        }
    //JA
            $demande = array();
            $ligne =2;
            $object->getActiveSheet(2)->getRowDimension(1)->setRowHeight(30);
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('01','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;
                    $object->getActiveSheet(2)->getStyle("A".$ligne.":B".$ligne)->applyFromArray($stylecontenu);                        
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(2, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //FE
            $object->getActiveSheet(2)->getStyle("D1:E2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("D1:E2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("D1:E1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("D".$ligne.":E".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(4,$ligne, "FEVRIER");
            $column = 4;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('02','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("D".$ligne.":E".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(4, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(5, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //MA           
            $object->getActiveSheet(2)->getStyle("G1:H2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("G1:H2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("G1:H1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("G".$ligne.":H".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(7,$ligne, "MARS");
            $column = 7;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('03','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("G".$ligne.":H".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(7, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(8, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AV

            $object->getActiveSheet(2)->getStyle("J1:K2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("J1:K2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("J1:K1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("J".$ligne.":K".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(10,$ligne, "AVRIL");
            $column = 10;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('04','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("J".$ligne.":K".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(10, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(11, $ligne, $value->nbrdemande);                    
                            
                }
            }

    //MA

            $object->getActiveSheet(2)->getStyle("M1:N2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("M1:N2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("M1:N1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("M".$ligne.":N".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(13,$ligne, "MAY");
            $column = 13;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('05','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("M".$ligne.":N".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(13, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(14, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JU
            $object->getActiveSheet(2)->getStyle("P1:Q2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("P1:Q2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("P1:Q1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("P".$ligne.":Q".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(16,$ligne, "JUIN");
            $column = 16;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('06','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("P".$ligne.":Q".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(16, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(17, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //JUIL
            $object->getActiveSheet(2)->getStyle("S1:T2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("S1:T2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("S1:T1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("S".$ligne.":T".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(19,$ligne, "JUILLET");
            $column = 19;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('07','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("S".$ligne.":T".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(19, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(20, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //AO
            $object->getActiveSheet(2)->getStyle("V1:W2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("V1:W2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("V1:W1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("V".$ligne.":W".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(22,$ligne, "AOUT");
            $column = 22;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('08','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("V".$ligne.":W".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(22, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(23, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //SE
            $object->getActiveSheet(2)->getStyle("Y1:Z2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("Y1:Z2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("Y1:Z1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("Y".$ligne.":Z".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(25,$ligne, "SEPTEMBRE");
            $column = 25;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('09','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("Y".$ligne.":Z".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(25, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(26, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //OC
            $object->getActiveSheet(2)->getStyle("AB1:AC2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AB1:AC2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AB1:AC1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AB".$ligne.":AC".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(28,$ligne, "OCTOBRE");
            $column = 28;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('10','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AB".$ligne.":AC".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(28, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(29, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //NOV
            $object->getActiveSheet(2)->getStyle("AE1:AF2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AE1:AF2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AE1:AF1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AE".$ligne.":AF".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(31,$ligne, "NOVEMBRE");
            $column = 31;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('11','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AE".$ligne.":AF".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(31, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(32, $ligne, $value->nbrdemande);                    
                            
                }
            }
    //DE
            $object->getActiveSheet(2)->getStyle("AH1:AI2")->applyFromArray($styleTitre);
            $object->getActiveSheet(2)->getStyle("AH1:AI2")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(2)->mergeCells("AH1:AI1");
            $ligne=1; 
            $object->getActiveSheet(2)->mergeCells("AH".$ligne.":AI".$ligne);
            $object->getActiveSheet(2)->setCellValueByColumnAndRow(34,$ligne, "DECEMBRE");
            $column = 34;
            foreach ($table_columns as $field) {
                $object->getActiveSheet(2)->setCellValueByColumnAndRow($column,2, $field);
                $column ++;
            }
            $ligne++;
            $demande = array();
            $demande=$this->excel_export_statistique_model->nbr_demande_moi_annee_typeuserDemandeur('12','2022','H');
            if (count($demande)!=0)
            {  
                foreach ($demande as $key => $value)
                {   
                    $ligne ++;     
                    $object->getActiveSheet(2)->getStyle("AH".$ligne.":AI".$ligne)->applyFromArray($stylecontenu);                   
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(34, $ligne, $value->codeEtude);
                    $object->getActiveSheet(2)->setCellValueByColumnAndRow(35, $ligne, $value->nbrdemande);                    
                            
                }
            }

        $object->setActiveSheetIndex(0); 
        $object_writer = new Xlsx($object);
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="reporting.xlsx"');
		$object_writer->save('php://output');
       
    }
}