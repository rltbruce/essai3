<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Excel export
 * @author PharmaSpecific
 * @version 1.0.0
 *
 */
class Excel_export_etude extends CI_Controller {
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
        $this->load->model('excel_export_etude_model');
		
	
    }
	
	/**
    * Export Excel tous les étude
    * @author Bruce
    * @version 1.1.3
    */
	function export_etude() {
		require_once 'Classes/PHPExcel.php';
        require_once 'Classes/PHPExcel/IOFactory.php'; 

		$objPHPExcel = new PHPExcel();
        $styleTitre = array
		(
			'alignment' => array
			(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				
			),
			
			'font' => array
			(
				//'name'  => 'Times New Roman',
				'bold'  => true,
				'size'  => 14
			),

			'borders' => array
			(
				'allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)
			)
		);
        
		$stylecontenu = array
		(
			'borders' => array
			(
				'allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)
			),
			
			'alignment' => array
			(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
			)
		);
        $styleTotal = array
		(
			'alignment' => array
			(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				
			),
			
			'font' => array
			(
				//'name'  => 'Times New Roman',
				'bold'  => true,
				'size'  => 12
			),

			'borders' => array
			(
				'allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)
			)
		);
		$ligne=1;  

//Verification By Bruce 21122021    
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetLeft(0.64); //***pour marge gauche
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetRight(0.64); //***pour marge droite
        $objPHPExcel->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$objPHPExcel->getActiveSheet()->setTitle("Verification");

        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&R&11&B Page &P / &N');
        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setEvenFooter('&R&11&B Page &P / &N');
		
		$objPHPExcel->getActiveSheet()->getStyle("A1:B1")->applyFromArray($styleTitre);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', "ETUDE");
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B1', "MOYENNE");
        $result_verif=$this->excel_export_etude_model->moyenneTraitementEtudeVerification();
		
        $ligne_verif=$ligne+1;
        if (count($result_verif)!=0) {            
            foreach ($result_verif as $key => $value) {     
                $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_verif.":B".$ligne_verif)->applyFromArray($stylecontenu);      
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_verif,$value->nomEtude);
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_verif,$value->moyenn);
                $ligne_verif++;
            }
        }
        $result_verif_total=$this->excel_export_etude_model->moyenneTraitementEtudeVerificationTotal();
        $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_verif.":B".$ligne_verif)->applyFromArray($styleTotal);      
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_verif,'Total');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_verif,$result_verif_total->moyenn);
//Validation By Bruce 21122021
        $objPHPExcel->createSheet(null);    
        $objPHPExcel->setActiveSheetIndex(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetLeft(0.64); //***pour marge gauche
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetRight(0.64); //***pour marge droite
        $objPHPExcel->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$objPHPExcel->getActiveSheet()->setTitle("Validation");

        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&R&11&B Page &P / &N');
        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setEvenFooter('&R&11&B Page &P / &N');
		
		$objPHPExcel->getActiveSheet()->getStyle("A1:B1")->applyFromArray($styleTitre);
        $objPHPExcel->setActiveSheetIndex(1)->setCellValue('A1', "ETUDE");
        $objPHPExcel->setActiveSheetIndex(1)->setCellValue('B1', "MOYENNE");
        $result_valid=$this->excel_export_etude_model->moyenneTraitementEtudeValidation();
        $ligne_valid=$ligne+1;
        if (count($result_valid)!=0) {            
            foreach ($result_valid as $key => $value) {     
                $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_valid.":B".$ligne_valid)->applyFromArray($stylecontenu);      
                $objPHPExcel->setActiveSheetIndex(1)->setCellValue('A'.$ligne_valid,$value->nomEtude);
                $objPHPExcel->setActiveSheetIndex(1)->setCellValue('B'.$ligne_valid,$value->moyenn);
                $ligne_valid++;
            }
        }
        $result_valid_total=$this->excel_export_etude_model->moyenneTraitementEtudeValidationTotal();
        $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_valid.":B".$ligne_valid)->applyFromArray($styleTotal);      
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_valid,'Total');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_valid,$result_valid_total->moyenn);
        
//Envoie Labo By Bruce 21122021
        $objPHPExcel->createSheet(null);    
        $objPHPExcel->setActiveSheetIndex(2);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetLeft(0.64); //***pour marge gauche
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetRight(0.64); //***pour marge droite
        $objPHPExcel->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$objPHPExcel->getActiveSheet()->setTitle("Envoyer au Labo");

        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&R&11&B Page &P / &N');
        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setEvenFooter('&R&11&B Page &P / &N');
		
		$objPHPExcel->getActiveSheet()->getStyle("A1:B1")->applyFromArray($styleTitre);
        $objPHPExcel->setActiveSheetIndex(2)->setCellValue('A1', "ETUDE");
        $objPHPExcel->setActiveSheetIndex(2)->setCellValue('B1', "MOYENNE");
        $result_envoi=$this->excel_export_etude_model->moyenneTraitementEtudeEnvoie();
        $ligne_envoi=$ligne+1;
        if (count($result_envoi)!=0) {            
            foreach ($result_envoi as $key => $value) {     
                $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_envoi.":B".$ligne_envoi)->applyFromArray($stylecontenu);      
                $objPHPExcel->setActiveSheetIndex(2)->setCellValue('A'.$ligne_envoi,$value->nomEtude);
                $objPHPExcel->setActiveSheetIndex(2)->setCellValue('B'.$ligne_envoi,$value->moyenn);
                $ligne_envoi++;
            }
        }
        $result_envoi_total=$this->excel_export_etude_model->moyenneTraitementEtudeEnvoieTotal();
        $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_envoi.":B".$ligne_envoi)->applyFromArray($styleTotal);      
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_envoi,'Total');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_envoi,$result_envoi_total->moyenn);

//Validation Labo By Bruce 21122021
        $objPHPExcel->createSheet(null);    
        $objPHPExcel->setActiveSheetIndex(3);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetLeft(0.64); //***pour marge gauche
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetRight(0.64); //***pour marge droite
        $objPHPExcel->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$objPHPExcel->getActiveSheet()->setTitle("Valider par Labo");

        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&R&11&B Page &P / &N');
        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setEvenFooter('&R&11&B Page &P / &N');
		
		$objPHPExcel->getActiveSheet()->getStyle("A1:B1")->applyFromArray($styleTitre);
        $objPHPExcel->setActiveSheetIndex(3)->setCellValue('A1', "ETUDE");
        $objPHPExcel->setActiveSheetIndex(3)->setCellValue('B1', "MOYENNE");
        $result_valid_labo=$this->excel_export_etude_model->moyenneTraitementEtudeValidationLabo();
        $ligne_valid_labo=$ligne+1;
        if (count($result_valid_labo)!=0) {            
            foreach ($result_valid_labo as $key => $value) {     
                $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_valid_labo.":B".$ligne_valid_labo)->applyFromArray($stylecontenu);      
                $objPHPExcel->setActiveSheetIndex(3)->setCellValue('A'.$ligne_valid_labo,$value->nomEtude);
                $objPHPExcel->setActiveSheetIndex(3)->setCellValue('B'.$ligne_valid_labo,$value->moyenn);
                $ligne_valid_labo++;
            }
        }
        $result_valid_labo_total=$this->excel_export_etude_model->moyenneTraitementEtudeValidationLaboTotal();
        $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_verif.":B".$ligne_valid_labo)->applyFromArray($styleTotal);      
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_valid_labo,'Total');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_valid_labo,$result_valid_labo_total->moyenn);

//Rembourse By Bruce 21122021
        $objPHPExcel->createSheet(null);    
        $objPHPExcel->setActiveSheetIndex(4);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetLeft(0.64); //***pour marge gauche
        $objPHPExcel->getActiveSheet()->getPageMargins()->SetRight(0.64); //***pour marge droite
        $objPHPExcel->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$objPHPExcel->getActiveSheet()->setTitle("Rembourser");

        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&R&11&B Page &P / &N');
        $objPHPExcel->getActiveSheet()->getHeaderFooter()->setEvenFooter('&R&11&B Page &P / &N');
		
		$objPHPExcel->getActiveSheet()->getStyle("A1:B1")->applyFromArray($styleTitre);
        $objPHPExcel->setActiveSheetIndex(4)->setCellValue('A1', "ETUDE");
        $objPHPExcel->setActiveSheetIndex(4)->setCellValue('B1', "MOYENNE");
        $result_rembourse=$this->excel_export_etude_model->moyenneTraitementEtudeRembourse();
        $ligne_rembourse=$ligne+1;
        if (count($result_rembourse)!=0) {            
            foreach ($result_rembourse as $key => $value) {     
                $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_rembourse.":B".$ligne_rembourse)->applyFromArray($stylecontenu);      
                $objPHPExcel->setActiveSheetIndex(4)->setCellValue('A'.$ligne_rembourse,$value->nomEtude);
                $objPHPExcel->setActiveSheetIndex(4)->setCellValue('B'.$ligne_rembourse,$value->moyenn);
                $ligne_rembourse++;
            }
        }
        $result_rembourse_total=$this->excel_export_etude_model->moyenneTraitementEtudeRembourseTotal();
        $objPHPExcel->getActiveSheet()->getStyle("A".$ligne_rembourse.":B".$ligne_rembourse)->applyFromArray($styleTotal);      
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$ligne_rembourse,'Total');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$ligne_rembourse,$result_rembourse_total->moyenn);
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename="Demandes_.xls"');
		$objWriter->save('php://output');
		//echo 'ok';
        //echo json_encode($result_verif_total);
	}
}