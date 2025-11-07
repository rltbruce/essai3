<?php 


/**
 * Cr�ation d'un formulaire de remboursement PRS
 * @package www.remboursement.pharamspecific.fr
 * @abstract TCPDF - using WriteHTML and RTL support
 * @author Elia
 * @since 2020-08-17
 */

// Include the main TCPDF library (search for installation path).
require_once('tcpdf_config_alt.php');
require_once('tcpdf.php');
require_once('tcpdf_import.php');



// create new PDF document
//$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Pharmaspecific Author');

$pdf->SetTitle('REMBOURSEMENT PATIENT PHARMASPECIFIC');
$pdf->SetSubject('Remboursement Patient');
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
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set font
$pdf->SetFont('dejavusans', '', 10);
$pdf->SetAutoPageBreak(TRUE, 15);
// add a page
$pdf->AddPage();

// writeHTML($html, $ln=true, $fill=false, $reseth=false, $cell=false, $align='')
// writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


//"ETUDE ".$demande->codeEtude. " - DEMANDE N° : ".$demande->id."<br>FORMULAIRE DE DEMANDE DE REMBOURSEMENT<br>DANS LE CADRE D'UNE ETUDE CLINIQUE";

//$titre_etude =  str_replace("%s", $demande->codeEtude,trans('titre_etude_pdf'));
//$titre_demande = str_replace("%s", $demande->id,trans('titre_demande_pdf'));
$titre = str_replace("%s", $demande->codeEtude,trans('titre_etude_pdf')) ." ".str_replace("%s", $demande->id,trans('titre_demande_pdf') );

$adresse= trans('adresse_pdf') ;//"PHARMASPECIFIC - Remboursement Patient";

$adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
$infos0 = trans('infos0_pdf') ;
$infos = trans('infos_pdf') ;
$infos1 = trans('infos1_pdf') ;

$NumCentre=$demande->noCentre;
$NumPatient=$demande->noPatient;
$InitialPatient=$demande->initialesPatient;
$NomPatient =$demande->prenom.' '.$demande->nom;
$NomDemandeur =$demande->prenomDemandeur.' '.$demande->nomDemandeur;
$type_userDemandeur =$demande->type_user;
$beneficiaire = $demande->nomPaiement;
$email= $demande->emailPaiement;
$tel = $demande->telephonePaiement;
$adressePaiement =$demande->adressePaiement;
$RIB =$demande->ribPaiement;
$BIC =$demande->bicPaiement;
$detail_nature ="";
if ($demande->nature  == 'nature_deplacement_public_biological_vehicle_go' || $demande->nature=='nature_deplacement_public_biological_vehicle_back'){
    $detail_nature = '<b>'.trans('infos27_pdf') .' :</b> '.$demande->nb_cv.'<br><b>'.trans('lieu_depart') .' :</b>'.$demande->lieu_depart.'<br><b>'.trans('lieu_arrivee') .' : </b>'.$demande->lieu_arrivee.'<br><b>'.trans('distance_trajet') .' : </b>'.$demande->distance_trajet;
}

$infoPaiement =trans('infos8_pdf') ;
switch ($demande->typePaiement) {
    case 'PATIENT':
        $infoPaiement = trans('infos88_pdf') ;
        if ($type_userDemandeur == 'C'){
            $infoPaiement = trans('infos8_pdf') ;
        }
       
        break;
    case 'TIER':
        $infoPaiement = trans('infos21_pdf') ;
        break;
}

//

$verificateur= 'PHARMASPECIFIC';


//VERIFICATION
$verification = '';
$date_verif = $demande->date_verif;
if(($date_verif == '00/00/0000') || ($date_verif == '')){
    $verification = "N/A";
} else {
    $verification = trans('infos23_pdf') .$date_verif;
}
if (!empty($demande->verificatorComment)){
    $verification .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demande->verificatorComment.'</i></p>';
}
// VALIDATION
$validation ="";
$date_valid = $demande->date_valid;

if(($date_valid == '00/00/0000') || ($date_valid == '')) {
    $validation = "N/A";
} else {
    $validation = trans('infos25_pdf') ." ".$date_valid;
}

if (!empty($demande->validatorComment)){
    $validation .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demande->validatorComment.'</i></p>';
}

//VALIDATION LABO
$laboratoire ="";
$date_labo =$demande->date_valid_labo;
//$dateheure = explode(" ", $demandeinfo['date_labo']) ;
if(($date_labo == '00/00/0000') || ($date_labo == '')) {
    $laboratoire = "N/A";;
} else {
    $laboratoire = trans('infos24_pdf') ." ".$date_labo;
}

if (!empty($demande->validatorLaboComment)){
    $laboratoire .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demande->validatorLaboComment.'</i></p>';
}

//PAIEMENT
$paiement ="N/A";
/* 050 */
/* $date_paiement = $demande->date_paiement;

if(($date_paiement == '00/00/0000') || ($date_paiement == '')) {
   
    $paiement = "N/A";
} else {
    $paiement = trans('infos26_pdf') ." ".$date_paiement;
} */
$date_reelle_paiement = $demande->date_reelle_paiement;

if(($date_reelle_paiement == '00/00/0000') || ($date_reelle_paiement == '')) {
   
    $paiement = "N/A";
} else {
    $paiement = trans('infos26_pdf') ." ".$date_reelle_paiement;
}
/* 050 */

if (!empty($demande->payerComment)){
    $paiement .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demande->payerComment.'</i></p>';
}

//REFUS

$Refus = "N/A";
$date_refus = $demande->date_refus;

if(($date_refus == '00/00/0000') || ($date_refus == ''))  {
    
    $Refus = "N/A";
} else {
    $Refus = trans('infos28_pdf') ." ".$date_refus;
}





// create some HTML content
$logo = site_url("assets/images/logo.png");
$justificatif = site_url('documents/' . $demande->justificatif);
$rib=site_url('documents/rib/' . $demande->ribUpload);
/*
$out_img = site_url('documents/rib/my_preview.jpg');
$quality=90;
$res='300x300';
$exportPath=$out_img;
set_time_limit(900);
exec("'gs' '-dNOPAUSE' '-sDEVICE=jpeg' '-dUseCIEColor' '-dTextAlphaBits=4' '-dGraphicsAlphaBits=4' '-o$exportPath' '-r$res' '-dJPEGQ=$quality' '$rib'",$out_img);
*/
//exec(gs -dNOPAUSE -dBATCH -sDEVICE=jpeg -r400 -sOutputFile='page-%00d.jpg' $rib)


$html = '<br><br><img src="'.$logo.'" height="35"><h4 style="text-align: center;">'.$titre.'</h4>
    
<p style="text-align: center;font-size:9px">'.$adresse.'<br>'.$adresse1.'</p>
<p style="text-align: center;font-size:7px"><i>'.$infos0.'<br>'.$infos.'<br>'.$infos1.'</i></p>
    
<table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
  <tr>
        <th colspan="3" style="text-align: center;font-size:12px; color:white;background-color:gray" >'.trans('infos2_pdf') .'</th>
  </tr>
   <tr>
        <td  style="text-align: left;font-size:8px "><b>'.trans('infos3_pdf') .' : </b>'.$NumCentre.'</td>
        <td style="text-align: center;font-size:8px" ><b>'.trans('infos4_pdf') .'  : </b>'.$NumPatient.'</td>
        <td style="text-align: rigth;font-size:8px" ><b>'.trans('infos5_pdf') .' :</b> '.$InitialPatient.'</td>
  </tr>
            
</table>

<br><br>
<table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
  <tr>
        <th colspan="2" style="text-align: center;font-size:12px; color:white;background-color:gray" >'.trans('infos7_pdf') .' : <i>'.$infoPaiement.'</i></th>
  </tr>
   <tr>
        <td  style="text-align: left;font-size:8px "><b>'.trans('infos6_pdf') .'  : </b>'.$NomDemandeur. '</td>
        <td  style="text-align: left;font-size:8px "><b>'.trans('infos66_pdf') .'  : </b>'.$NomPatient. '</td>

       
            
    </tr>
    <tr>
        <td style="text-align: left;font-size:8px" ><b>'.trans('infos9_pdf') .'  : </b>'.$beneficiaire.'</td>
        <td  style="text-align: left;font-size:8px "><b>Email : </b>'.$email.'</td>
        
            
    </tr>
    <tr>
        <td style="text-align: left;font-size:8px" ><b>'.trans('infos10_pdf') .'  : </b>'.$tel.'</td>
        <td  style="text-align: left;font-size:8px "><b>RIB : </b>'.$RIB.'</td>
      
            
    </tr>
     <tr>
        
        <td style="text-align: left;font-size:8px" ><b>'.trans('infos11_pdf') .'  : </b>'.$adressePaiement.'</td>
        <td  style="text-align: left;font-size:8px "><b>BIC : </b>'.$BIC.'</td>
            
    </tr>      
            
</table>
<br><br><br> <br>
<table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
  <tr>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray; border: 0.5px solid #ccc;" >'.trans('infos12_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos13_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos14_pdf') .'</th>
  </tr>
   <tr>
        <td  style="text-align:left;font-size:8px ">'.trans($demande->nature) .'<br>'.$detail_nature.'</td>
        <td style="text-align: center;font-size:8px" >'.$demande->date.'</td>
        <td style="text-align: rigth;font-size:8px" >'.$demande->cout.'</td>
            
    </tr>
    <tr>
        <td  colspan="2" style="text-align: right;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;"><b>'.trans('infos15_pdf') .'</b></td>
        <td style="text-align: rigth;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;" ><b>'.$demande->cout.'</b></td>
            
    </tr>
            
            
            
            
</table>
<br> <br> <br> <br>
<table   border="0" cellspacing0"1" cellpadding="4" width="100%" style="border:0.5px solid #ccc;">
  <tr>
        <th colspan="5" style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos16_pdf') .trans($demande->statut) .'</th>
            
  </tr>
<tr>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos17_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos18_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos19_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos20_pdf') .'</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >'.trans('infos22_pdf') .'</th>
            
  </tr>
  <tr>
        <td  style="text-align: left ;font-size:8px" >'.$verification.'</td>
        <td  style="text-align: left ;font-size:8px" >'.$validation.'</td>
        <td  style="text-align: left ;font-size:8px" >'.$laboratoire.'</td>
        <td  style="text-align: left ;font-size:8px" >'.$paiement.'</td>
        <td  style="text-align: left ;font-size:8px" >'.$Refus.'</td>
 </tr>
          

</table>
            
';

/*
 * <br><br><img src="'.$out_img.'"  width="750px" height="750px" align="middle" border-width:2px>
 * <br><br><img src="'.$rib.'" ><br><br><img src="'.$justificatif.'" >
 * */

//$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

$pdf->writeHTML($html, true, false, true, false, '');

// reset pointer to the last page
$pdf->lastPage();



/*exec('gs -o ' . $merged_path
 . ' -sDEVICE=pdfwrite -dDPFSETTINGS=/prepress '
 . $first_pdf_path . ' '
 . $attachment_path);*/
//Close and output PDF document
$pdf->Output('example_006.pdf', 'I');

$this->load->view($rib);




//============================================================+
// END OF FILE
//============================================================+
?>