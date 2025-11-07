<?php

use phpDocumentor\Reflection\Types\String_;

defined('BASEPATH') or exit('No direct script access allowed');
require dirname(__FILE__) . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportBudget extends CI_Controller
{
    /**
     *  Construteur de la classe Legal
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */

    public function __Construct()
    {
        parent::__construct();
        $this->load->model('etude');
        $this->load->model('user');
        $this->load->model('groupeEtudeModel');
        $this->load->model('objetAvanceModel');
        $this->load->model('objetPrestationModel');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
        $this->load->model('client');
    }

    /**
     * Export excel Budget avance
     * @author Bruce
     * @version 1.1.4
     */
    public function extractExcelBudget()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Remboursement-patient-' . time() . '.xlsx';
            $styleTitre = array(
                'borders' => array(
                    'allBorders' => array(
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => array('rgb' => 'FFFFFF')
                    )
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'font' => array(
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

            $stylecontenu = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => array('rgb' => '961D7B')
                ),
                'font' => array(
                    //     'name'  => 'Arial Narrow',
                    //     'bold'  => true,
                    //     'size'  => 12,
                    'color' => array('rgb' => 'FFFFFF')
                )
            );
            $mois = json_decode($this->input->post('mois', true));
            $valuemois = "";
            switch ($mois) {
                case '01':
                    $valuemois = trans("janv");
                    break;
                case '02':
                    $valuemois = trans("fev");
                    break;
                case '03':
                    $valuemois = trans("mars");
                    break;
                case '04':
                    $valuemois = trans("avr");
                    break;
                case '05':
                    $valuemois = trans("mai");
                    break;
                case '06':
                    $valuemois = trans("juin");
                    break;
                case '07':
                    $valuemois = trans("juil");
                    break;
                case '08':
                    $valuemois = trans("aout");
                    break;
                case '09':
                    $valuemois = trans("sept");
                    break;
                case '10':
                    $valuemois = trans("oct");
                    break;
                case '11':
                    $valuemois = trans("nov");
                    break;
                case '12':
                    $valuemois = trans("dec");
                    break;
            }

            $annees = json_decode($this->input->post('annees', true));
            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('groupe'),
                trans('title'),
                trans('libelle'),
                trans('numero_avance'),
                trans('montant_avance'),
                trans('date_envoie_facture'),
                trans('montant_recu'),
                trans('montant_reel_recu_ttc'),
                trans('ecart'),
                trans('date_reception_avance'),
                trans('somme_total_avance_recu'),
                trans('somme_total_remboursement_effectue'),
                trans('somme_total_remboursement_effectue') . ' ' . $valuemois . ' ' . $annees,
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
            $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(20);
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(20);
            /*$object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);*/
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;

            $object->getActiveSheet(0)->getStyle("A1:S1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:S1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column++;
            }
           
            $idGroupe = json_decode($this->input->post('idGroupe',true));
            $groupe = $this->groupeEtudeModel->getGroupeById($idGroupe);
            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($idGroupe);
            $objet_avance = array_column($objet_avanc, 'objet');
            $avance = array();
            if (!empty($objet_avance)) {
                $avance = $this->budget_avance->budget_avanceByObjet($objet_avance);
            }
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

            if (is_array($avance) || is_object($avance)) {
                $montant = 0;
                foreach ($avance as $key => $value) {
                    $montant_recu = $value->paid_on ? $value->total_with_vat : 0;
                    $montant_reel_recu = $value->montant_reel_recu ?? 0;
                    $ecart =  $value->total_with_vat - $montant_reel_recu;

                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $groupe->nomGroupe);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->title);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->libelle);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->full_invoice_ref);
                    $object->getActiveSheet()->getStyle('E' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, strval($value->total_with_vat));

                    $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($format);
                    $invoiced_on = null;
                    if ($value->invoiced_on) {
                        $invoiced_on   = new DateTime($value->invoiced_on);
                        $invoiced_on   = $invoiced_on->format('d/m/Y');
                    }
                    $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $invoiced_on);

                    $object->getActiveSheet()->getStyle('G' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, strval($montant_recu));
                    $object->getActiveSheet()->getStyle('H' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, strval($montant_reel_recu));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, strval($ecart));

                    $paid_on = null;
                    if ($value->paid_on) {
                        $paid_on   = new DateTime($value->paid_on);
                        $paid_on   = $paid_on->format('d/m/Y');
                    }
                    $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($format);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $paid_on);
                    $object->getActiveSheet()->getStyle("A" . $ligne . ":R" . $ligne)->applyFromArray($stylecontenu);
                    $ligne++;
                }
            }
            if ($ligne == 2) {
                $ligne++;
            }

            $object->getActiveSheet()->mergeCells("K2" . ":K" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("L2" . ":L" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("M2" . ":M" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("N2" . ":N" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("O2" . ":O" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("P2" . ":P" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("Q2" . ":Q" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("R2" . ":R" . ($ligne - 1));
            $object->getActiveSheet()->mergeCells("S2" . ":S" . ($ligne - 1));
            //$object->getActiveSheet()->getStyle("A".$ligne.":U".$ligne)->applyFromArray($stylecontenu);
            $object->getActiveSheet()->getStyle('K2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('L2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('M2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('N2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('O2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('P2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('Q2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('R2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $object->getActiveSheet()->getStyle('S2')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

            $object->getActiveSheet()->setCellValueByColumnAndRow(11, 2, strval($somme_avance_recu));
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, 2, strval($sum_rembourse_total));
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, 2, strval($value_sum_rembourse_mois));
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, 2, strval($sumTolalARembourse20mois));
            $object->getActiveSheet()->setCellValueByColumnAndRow(15, 2, strval($ecart_remboursement));
            $object->getActiveSheet()->setCellValueByColumnAndRow(16, 2, strval($sum_moyenne_rembourse_mois));
            $object->getActiveSheet()->setCellValueByColumnAndRow(17, 2, strval($sum_previ_rembourse_5mois));
            $object->getActiveSheet()->setCellValueByColumnAndRow(18, 2, strval($fond_restant));
            $object->getActiveSheet()->setCellValueByColumnAndRow(19, 2, strval($fond_tresorie));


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
        } else {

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
        ini_set('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_config_alt.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_import.php');
            $pdfName = 'Remboursement-patient-' . time() . '.pdf';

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
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10, 0, 10, true);
            $pdf->SetHeaderMargin(55);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/../lang/eng.php')) {
                require_once(dirname(__FILE__) . '/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse = trans('adresse_pdf'); //"PHARMASPECIFIC - Remboursement Patient";

            $adresse1 = "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf');
            $infos = trans('infos_pdf');
            $infos1 = trans('infos1_pdf');

            $avance = array();
            //$avance = json_decode($this->input->post('avance',true));
            $idGroupe = json_decode($this->input->post('idGroupe', true));
            $groupe = $this->groupeEtudeModel->getGroupeById($idGroupe);
            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($idGroupe);
            $objet_avance = array_column($objet_avanc, 'objet');
            $avance = array();
            if (!empty($objet_avance)) {
                $avance = $this->budget_avance->budget_avanceByObjet($objet_avance);
            }
            $somme_avance_recu = json_decode($this->input->post('somme_avance_recu', true));
            $somme_avance_reel_recu = json_decode($this->input->post('somme_avance_reel_recu', true));
            $sum_rembourse_total = json_decode($this->input->post('sum_rembourse_total', true));
            $value_sum_rembourse_mois = json_decode($this->input->post('value_sum_rembourse_mois', true));
            $sumTolalARembourse20mois = json_decode($this->input->post('sumTolalARembourse20mois', true));
            $ecart_remboursement = json_decode($this->input->post('ecart_remboursement', true));
            $sum_moyenne_rembourse_mois = json_decode($this->input->post('sum_moyenne_rembourse_mois', true));
            $sum_previ_rembourse_5mois = json_decode($this->input->post('sum_previ_rembourse_5mois', true));
            $fond_restant = json_decode($this->input->post('fond_restant', true));
            $fond_tresorie = json_decode($this->input->post('fond_tresorie', true));
            $mois = json_decode($this->input->post('mois', true));
            $valuemois = "";
            switch ($mois) {
                case '01':
                    $valuemois = trans("janv");
                    break;
                case '02':
                    $valuemois = trans("fev");
                    break;
                case '03':
                    $valuemois = trans("mars");
                    break;
                case '04':
                    $valuemois = trans("avr");
                    break;
                case '05':
                    $valuemois = trans("mai");
                    break;
                case '06':
                    $valuemois = trans("juin");
                    break;
                case '07':
                    $valuemois = trans("juil");
                    break;
                case '08':
                    $valuemois = trans("aout");
                    break;
                case '09':
                    $valuemois = trans("sept");
                    break;
                case '10':
                    $valuemois = trans("oct");
                    break;
                case '11':
                    $valuemois = trans("nov");
                    break;
                case '12':
                    $valuemois = trans("dec");
                    break;
            }

            $annees = json_decode($this->input->post('annees', true));

            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">PHARMASPECIFIC BUDGET</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            ' . trans('groupe') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('title') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('libelle') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('numero_avance') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_avance') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('date_envoie_facture') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_recu') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_reel_recu_ttc') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('ecart') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('date_reception_avance') . '
                            </th>
                        </tr>';

            foreach ($avance as $key => $value) {

                $montant_recu = $value->paid_on ? $value->total_with_vat : 0;
                $montant_reel_recu = $value->montant_reel_recu ?? 0;
                $ecart =  $value->total_with_vat - $montant_recu;

                $paid_on = null;
                if ($value->paid_on) {
                    $paid_on   = new DateTime($value->paid_on);
                    $paid_on   = $paid_on->format('d/m/Y');
                }

                $invoiced_on = null;
                if ($value->invoiced_on) {
                    $invoiced_on   = new DateTime($value->invoiced_on);
                    $invoiced_on   = $invoiced_on->format('d/m/Y');
                }

                $html .= '
                    <tr style="height:100px !important;">
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                        ' . $groupe->nomGroupe . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $value->title . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $value->libelle . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $value->full_invoice_ref . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $value->total_with_vat . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $invoiced_on . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $montant_recu . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $montant_reel_recu . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $ecart . '
                        </td>
                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                        ' . $paid_on . '
                        </td>
                    </tr>';
            }
            $html .= '</table>';


            $html .= '<p></p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('somme_total_avance_recu').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('somme_avance_recu').'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            '.trans('somme_total_avance_reel_recu').'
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
                            '.$somme_avance_reel_recu.'
                            </th>
                            <th  style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);" >
                            '.$value_sum_rembourse_mois.'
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

            $pdf->writeHTML($html, true, false, true, false, '');

            // reset pointer to the last page
            $pdf->lastPage();

            $pdf->Output(dirname(__FILE__) . "/../../export_temporaire/pdf/" . $pdfName, "F");
            //$this->load->view($rib);

            $result = array(
                'status' => true,
                'name' => $pdfName,
                'filePathParent' => "export_temporaire",
                'filePathChild' => "pdf"
            );

            $this->output->set_content_type('application/json')->set_output(json_encode($result));

            //============================================================+
            // END OF FILE
            //============================================================+
        } else {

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
        ini_set('memory_limit', '1000000M');

        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
            //$this->load->view('patients/FormulairePDF/budgetpdf');      
            // Include the main TCPDF library (search for installation path).
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_config_alt.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_import.php');
            $pdfName = 'Remboursement-patient-' . time() . '.pdf';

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
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10, 0, 10, true);
            $pdf->SetHeaderMargin(55);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/../lang/eng.php')) {
                require_once(dirname(__FILE__) . '/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse = trans('adresse_pdf'); //"PHARMASPECIFIC - Remboursement Patient";

            $adresse1 = "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf');
            $infos = trans('infos_pdf');
            $infos1 = trans('infos1_pdf');

            $prestation = array();
            //$prestation = json_decode($this->input->post('prestation',true));
            $idEtude = json_decode($this->input->post('idEtude', true));
            $somme_facture_recu = json_decode($this->input->post('somme_facture_recu', true));
            $somm_total_fact_prest = json_decode($this->input->post('somm_total_fact_prest', true));
            $objet_prest = $this->objetPrestationModel->findById_etude($idEtude);
            $objet_prestation = array_column($objet_prest, 'objet');
            $data_facture = $this->budget_facture->budget_prestationByObjet($objet_prestation);
            $etude_row = $this->client->findById($idEtude);
            $codeEtude = "";
            if ($etude_row) {
                $codeEtude = $etude_row->code;
            }
            //$data_facture = array();
            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">' . $adresse . '</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            ' . trans('study') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('title') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('libelle') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('numero_facture') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_ttc_facture') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('date_envoie_facture') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_recu') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_reel_recu_ttc') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('ecart') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('date_reception_montant') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_ht_facture') . '
                            </th>
                        </tr>';

            if ($data_facture) {
                foreach ($data_facture as $key => $value) {
                    $nomEtude = $codeEtude;
                    $title  =  $value->title;
                    $full_invoice_ref =  $value->full_invoice_ref;
                    $total_with_vat =  $value->total_with_vat;
                    $total =  $value->total;
                    //$invoiced_on =  $value->invoiced_on;
                    $montant_recu = 0;
                    if ($value->paid_on) {
                        $montant_recu = $value->total_with_vat;
                    }
                    $libelle =  $value->libelle;
                    $montant_reel_recu = $value->montant_reel_recu ?? 0;
                    $ecart =  $value->total_with_vat - $montant_reel_recu;
                    //$paid_on =  $value->paid_on;
                    $paid_on = null;
                    $invoiced_on = null;
                    if ($value->paid_on) {
                        $paid_on   = new DateTime($value->paid_on);
                        $paid_on   = $paid_on->format('d/m/Y');
                    }
                    if ($value->invoiced_on) {
                        $invoiced_on   = new DateTime($value->invoiced_on);
                        $invoiced_on   = $invoiced_on->format('d/m/Y');
                    }
                    $html .= '
                                    <tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        ' . $nomEtude . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $title . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $libelle . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $full_invoice_ref . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $total_with_vat . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $invoiced_on . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $montant_recu . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $montant_reel_recu . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $ecart . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $paid_on . '
                                        </td> 
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $total . '
                                        </td>
                                    </tr>';
                }
            }
            $html .= '<tr style="height:100px !important;">
                        <td style="text-align: left;font-size:8px; font-weight: bold; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" colspan="5">
                        ' . trans('somme_total_facture_recu') . ':' . $somme_facture_recu . '
                        </td>
                        <td style="text-align: left;font-size:8px; font-weight: bold; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" colspan="5">
                        ' . trans('somm_total_fact_prest') . ':' . $somm_total_fact_prest . '
                        </td>
                    </tr></table>';


            //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

            $pdf->writeHTML($html, true, false, true, false, '');

            // reset pointer to the last page
            $pdf->lastPage();

            $pdf->Output(dirname(__FILE__) . "/../../export_temporaire/pdf/" . $pdfName, "F");
            //$this->load->view($rib);

            $result = array(
                'status' => true,
                'name' => $pdfName,
                'filePathParent' => "export_temporaire",
                'filePathChild' => "pdf"
            );

            $this->output->set_content_type('application/json')->set_output(json_encode($result));


            //============================================================+
            // END OF FILE
            //============================================================+
        } else {

            redirect('users/login');
        }
    }
    /**
     * Export excel Budget prestation
     * @author Bruce
     * @version 1.1.4
     */
    public function extractExcelBudget_facture()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Remboursement-patient-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) . "/../../export_budget/excel/";

            //Check if the directory already exists.
            if (!is_dir($directoryName)) {
                mkdir($directoryName, 0777, true);
            }

            $styleTitre = array(

                'borders' => array(
                    'allBorders' => array(
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => array('rgb' => 'FFFFFF')
                    )
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,

                ),
                'font' => array(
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

            $stylecontenu = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => array('rgb' => '961D7B')
                ),
                'font' => array(
                    //     'name'  => 'Arial Narrow',
                    //     'bold'  => true,
                    //     'size'  => 12,
                    'color' => array('rgb' => 'FFFFFF')
                )
            );
            $styleFooter = array(

                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,

                ),
                'font' => array(
                    //'name'  => 'Arial Narrow',
                    'bold'  => true,
                    //'size'  => 11,
                    //'color' => array('rgb' => 'FFFFFF')
                ),

            );

            // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
            $table_columns = array(
                trans('study'),
                trans('title'),
                trans('libelle'),
                trans('numero_facture'),
                trans('montant_ttc_facture'),
                trans('date_envoie_facture'),
                trans('montant_recu'),
                trans('montant_reel_recu_ttc'),
                trans('ecart'),
                trans('date_reception_montant'),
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
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;

            $object->getActiveSheet(0)->getStyle("A1:K1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:K1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column++;
            }

            $prestation = array();
            // $prestation = json_decode($this->input->post('prestation',true));
            //$somme_facture_recu = json_decode($this->input->post('somme_facture_recu',true));
            $idEtude = json_decode($this->input->post('idEtude', true));
            $somme_facture_recu = json_decode($this->input->post('somme_facture_recu', true));
            $somm_total_fact_prest = json_decode($this->input->post('somm_total_fact_prest', true));
            $objet_prest = $this->objetPrestationModel->findById_etude($idEtude);
            $objet_prestation = array_column($objet_prest, 'objet');
            $data_facture = $this->budget_facture->budget_prestationByObjet($objet_prestation);
            $etude_row = $this->client->findById($idEtude);
            $codeEtude = "";
            if ($etude_row) {
                $codeEtude = $etude_row->code;
            }
            $ligne = 2;
            $format = 'dd/mm/yyyy';

            if (is_array($data_facture) || is_object($data_facture)) {
                $montant = 0;
                foreach ($data_facture as $key => $value) {
                    $nomEtude = $codeEtude;
                    $title  =  $value->title;
                    $full_invoice_ref =  $value->full_invoice_ref;
                    $total_with_vat =  $value->total_with_vat;
                    $total =  $value->total;
                    //$invoiced_on =  $value->invoiced_on;
                    
                    $libelle =  $value->libelle;
                    $montant_recu = $value->paid_on ? $value->total_with_vat : 0;
                    $montant_reel_recu = $value->montant_reel_recu ?? 0;
                    $ecart =  $value->total_with_vat - $montant_reel_recu;

                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $nomEtude);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $title);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $libelle);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $full_invoice_ref);
                    $object->getActiveSheet()->getStyle('E' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, strval($total_with_vat));

                    $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($format);
                    $invoiced_on = null;
                    if ($value->invoiced_on) {
                        $invoiced_on   = new DateTime($value->invoiced_on);
                        $invoiced_on   = $invoiced_on->format('d/m/Y');
                    }
                    $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $invoiced_on);

                    $object->getActiveSheet()->getStyle('G' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, strval($montant_recu));
                    $object->getActiveSheet()->getStyle('H' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, strval($montant_reel_recu));
                    $object->getActiveSheet()->getStyle('I' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, strval($ecart));

                    $paid_on = null;
                    if ($value->paid_on) {
                        $paid_on   = new DateTime($value->paid_on);
                        $paid_on   = $paid_on->format('d/m/Y');
                    }
                    $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getNumberFormat()->setFormatCode($format);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $paid_on);

                    $object->getActiveSheet()->getStyle('K' . $ligne)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, $total);
                    $object->getActiveSheet()->getStyle("A" . $ligne . ":K" . $ligne)->applyFromArray($stylecontenu);

                    $ligne++;
                }
            }
            if ($ligne == 2) {
                $ligne++;
            }
            $object->getActiveSheet()->mergeCells("A" . $ligne . ":E" . $ligne);
            //$object->getActiveSheet()->mergeCells("C".$ligne.":I".$ligne);             
            $object->getActiveSheet()->getStyle("A" . $ligne . ":E" . $ligne)->applyFromArray($styleFooter);

            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, trans('somme_total_facture_recu') . ': ' . strval($somme_facture_recu));
            // $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, strval($somme_facture_recu));
            $object->getActiveSheet()->mergeCells("F" . $ligne . ":J" . $ligne);
            //$object->getActiveSheet()->mergeCells("C".$ligne.":I".$ligne);             
            $object->getActiveSheet()->getStyle("F" . $ligne . ":J" . $ligne)->applyFromArray($styleFooter);

            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, trans('somm_total_fact_prest') . ': ' . strval($somm_total_fact_prest));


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
        } else {

            redirect('users/login');
        }
    }

    /**
     * Affiche et generer un fichier excel contena les informations de budget surveillance
     * @author Bruce
     * @version 2.0.1
     */
    public function extractExcelBudget_surveillance()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            // Créer new Spreadsheet object
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Pharmaspecific Budget surveillance-' . time() . '.xlsx';
            $directoryName = dirname(__FILE__) . "/../../export_budget_surveillance/excel/";

            //Check if the directory already exists.
            if (!is_dir($directoryName)) {
                mkdir($directoryName, 0777, true);
            }
            $styleTitre = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'font' => array(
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

            $stylecontenu = array(
                'borders' => array(
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
                'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $table_columns = array(
                trans('registration_study_code'),
                trans('registration_study_name'),
                trans('som_totale_avance_reçu'),
                trans('som_totale_prestation_reçu'),
                trans('som_restante_avant_limite_to'),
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
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
            $column = 1;

            $object->getActiveSheet(0)->getStyle("A1:O1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:O1")->getAlignment()->setWrapText(true);
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column++;
            }
            $demande = array();
            $demande = json_decode($this->input->post('data'));
            $ligne = 2;
            $dateformat = 'dd/mm/yyyy';
            $montantformat = '0.00';
            if (is_array($demande) || is_object($demande)) {
                foreach ($demande as $key => $value) {
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->codeEtude);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->nomEtude);
                    $object->getActiveSheet()->getStyleByColumnAndRow(3, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, number_format($value->som_totale_avance_reçu, 2, '.', ''));
                    $object->getActiveSheet()->getStyleByColumnAndRow(4, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, number_format($value->som_totale_prestation_reçu, 2, '.', ''));
                    $object->getActiveSheet()->getStyleByColumnAndRow(5, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, number_format($value->som_restante_avant_limite_to, 2, '.', ''));
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(6, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, number_format($value->avance_appel_fond, 2, '.', ''));
                    
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(7, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, number_format($value->facturation_faite, 2, '.', ''));
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(8, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, number_format($value->montant_contrat, 2, '.', ''));
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, number_format($value->fond_restant_commande, 2, '.', ''));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, $value->demande_co);
                    if ($value->demande_co == "URGENT") {
                        $object->getActiveSheet()->getStyleByColumnAndRow(10, $ligne)->getFont()->setBold(true);
                        $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getFont()->setBold(true);
                    }
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(11, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne, number_format($value->tresorie_j, 2, '.', ''));
                    
                    $object->getActiveSheet()->getStyleByColumnAndRow(12, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, number_format($value->tresorie_f, 2, '.', ''));
                    $object->getActiveSheet()->getStyleByColumnAndRow(13, $ligne)->getNumberFormat()->setFormatCode($dateformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, $value->date_modification);
                    $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($montantformat);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, number_format($value->demande_fond_nonp, 2, '.', ''));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(15, $ligne, $value->retard_demande_fond);
                    $object->getActiveSheet()->getStyle("A" . $ligne . ":O" . $ligne)->applyFromArray($stylecontenu);
                    //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $value['id']);

                    $ligne++;
                }
                $ligne++;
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
        } else {

            redirect('users/login');
        }
    }


    /**
     * Export PDF Budget surveillance
     * @author Bruce
     * @version 2.0.1
     */
    public function extractPdfBudget_surveillance()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1000000M');
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_config_alt.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf.php');
            require_once(dirname(__FILE__) . '/../views/patients/FormulairePDF/tcpdf_import.php');
            $pdfName = 'Remboursement-patient-' . time() . '.pdf';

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
            $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10, 0, 10, true);
            $pdf->SetHeaderMargin(55);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/../lang/eng.php')) {
                require_once(dirname(__FILE__) . '/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse = trans('adresse_pdf'); //"PHARMASPECIFIC - Remboursement Patient";

            $adresse1 = "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf');
            $infos = trans('infos_pdf');
            $infos1 = trans('infos1_pdf');

            $data_surveillance = array();
            $data_surveillance = json_decode($this->input->post('data', true));

            //$data_surveillance = array();
            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">' . $adresse . '</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77); " >
                            ' . trans('registration_study_code') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('registration_study_name') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('som_totale_avance_reçu') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('som_totale_prestation_reçu') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('som_restante_avant_limite_to') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('avance_fond_appele') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('som_facture_faite') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('montant_contrat') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('fond_restant_commande') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('demande_co') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('tresorie_jourj') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('tresorie_futur') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('date_modification') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('demande_fond_nonpaye') . '
                            </th>
                            <th  style="text-align: center;font-size:8px; color:white;background-color:rgb(27, 58, 77);" >
                            ' . trans('retard_fond') . '
                            </th>
                        </tr>';

            if ($data_surveillance) {

                foreach ($data_surveillance as $key => $value) {

                    $html .= '
                                    <tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        ' . $value->codeEtude . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        ' . $value->nomEtude . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->som_totale_avance_reçu, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->som_totale_prestation_reçu, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->som_restante_avant_limite_to, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->avance_appel_fond, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->facturation_faite, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->montant_contrat, 2, '.', '') . '
                                        </td>';
                    if ($value->demande_co == "URGENT") {
                        $html .= '
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc; font-weight:bolt;" >
                                        ' . number_format($value->fond_restant_commande, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc; font-weight:bolt;" >
                                        ' . $value->demande_co . '
                                        </td>';
                    } else {
                        $html .= '
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->fond_restant_commande, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $value->demande_co . '
                                        </td>';
                    }
                    $html .= ' 
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->tresorie_j, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->tresorie_f, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $value->date_modification . '
                                        </td>
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . number_format($value->demande_fond_nonp, 2, '.', '') . '
                                        </td>
                                        <td style="text-align: center;font-size:9px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        ' . $value->retard_demande_fond . '
                                        </td>
                                    </tr>';
                }
            }
            $html .= '</table>';


            //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

            $pdf->writeHTML($html, true, false, true, false, '');

            // reset pointer to the last page
            $pdf->lastPage();

            $pdf->Output(dirname(__FILE__) . "/../../export_temporaire/pdf/" . $pdfName, "F");
            //$this->load->view($rib);

            $result = array(
                'status' => true,
                'name' => $pdfName,
                'filePathParent' => "export_temporaire",
                'filePathChild' => "pdf"
            );

            $this->output->set_content_type('application/json')->set_output(json_encode($result));


            //============================================================+
            // END OF FILE
            //============================================================+
        } else {

            redirect('users/login');
        }
    }
}
