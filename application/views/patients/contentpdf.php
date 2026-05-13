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


$titre = "ETUDE ".$demande->codeEtude. " - DEMANDE N° : ".$demande->id."<br>FORMULAIRE DE DEMANDE DE REMBOURSEMENT<br>DANS LE CADRE D'UNE ETUDE CLINIQUE";
$adresse= "PHARMASPECIFIC - Remboursement Patient";
$adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
$infos0 ="<b>Le remboursement sera effectué par virement (joindre un Rib), après validation du promoteur.</b>";
$infos = "Pour toute question concernant votre remboursement, veuillez contacter Pharmaspecific";
$infos1 = "au 09 72 57 48 30  entre 7h-11h et 12h-16h";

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
$detail_nature ="";
if ($demande->nature  == 'nature_deplacement_public_biological_vehicle_go' || $demande->nature=='nature_deplacement_public_biological_vehicle_back'){
    $detail_nature = '<b>Véhicule :</b> '.$demande->nb_cv.'<br><b>Lieu de départ :</b>'.$demande->lieu_depart.'<br><b>Lieu d arrivée : </b>'.$demande->lieu_arrivee.'<br><b>Distance du trajet : </b>'.$demande->distance_trajet;
}

$infoPaiement = "A  payer au patient";
switch ($demande->typePaiement) {
    case 'PATIENT':
        $infoPaiement = "A  mon attention";
        if ($type_userDemandeur == 'C'){
            $infoPaiement = "A  payer au patient";
        }
       
        break;
    case 'TIER':
        $infoPaiement = "A  payer à un tiers";
        break;
}

//

$verificateur= 'PHARMASPECIFIC';


//VERIFICATION
$verification = '';
$date_verif = new DateTime($demandeinfo['date_verification']);
if($demandeinfo['date_verification'] == '') {
    $verification = "Demande en attente de vérification";
} else {
    $verification = "Vérifiée par Pharmaspecific <br>le ".$date_verif->format('d/m/Y H:m:s');
}
if (!empty( $demandeinfo['comment_verification'])){
    $verification .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demandeinfo['comment_verification'].'</i></p>';
}
// VALIDATION
$validation ="";
$date_valid = new DateTime($demandeinfo['date_validation']);

if($demandeinfo['date_validation'] == '') {
    $validation = 'Demande en attente de Validation';
} else {
    $validation = "Validée par Pharmaspecific <br>le ".$date_valid->format('d/m/Y H:m:s');
}

if (!empty( $demandeinfo['comment_validation'])){
    $validation .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demandeinfo['comment_validation'].'</i></p>';
}

//VALIDATION LABO
$laboratoire ="";
$date_labo = new DateTime($demandeinfo['date_labo']);
//$dateheure = explode(" ", $demandeinfo['date_labo']) ;
if($demandeinfo['date_labo'] == '') {
    $laboratoire = "Demande en attente de Validation du Laboratoire";
} else {
    $laboratoire = "Validée par le laboratoire <br>le ".$date_labo->format('d/m/Y H:m:s');
}

if (!empty( $demandeinfo['comment_labo'])){
    $laboratoire .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demandeinfo['comment_labo'].'</i></p>';
}
//PAIEMENT
$paiement ="N/A";
$date_paiement = new DateTime($demandeinfo['date_paiement']);
if($demandeinfo['date_paiement'] != '') {
   
    $paiement = "Rembours� <br>le ".$date_paiement->format('d/m/Y H:m:s');
}

if (!empty( $demandeinfo['comment_paiement'])){
    $laboratoire .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demandeinfo['comment_paiement'].'</i></p>';
}
//REFUS

$Refus = "N/A";
$date_refus = new DateTime($demandeinfo['date_refus']);

if($demandeinfo['date_refus'] != '') {
    
    $Refus = $demandeinfo['label_refus'].'<br>le '.$date_refus->format('d/m/Y H:m:s');
}

if (!empty( $demandeinfo['comment_refus'])){
    $Refus .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$demandeinfo['comment_refus'].'</i></p>';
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
        <th colspan="3" style="text-align: center;font-size:12px; color:white;background-color:gray" >Identification Confidentielle du Patient</th>
  </tr>
   <tr>
        <td  style="text-align: left;font-size:8px "><b>Numéro du Centre : </b>'.$NumCentre.'</td>
        <td style="text-align: center;font-size:8px" ><b>Numéro du Patient : </b>'.$NumPatient.'</td>
        <td style="text-align: rigth;font-size:8px" ><b>Initiales du Patient :</b> '.$InitialPatient.'</td>
  </tr>
            
</table>
<br><br>
<table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
  <tr>
        <th colspan="2" style="text-align: center;font-size:12px; color:white;background-color:gray" >Informations Concernant le Paiement : <i>'.$infoPaiement.'</i></th>
  </tr>
   <tr>
        <td  style="text-align: left;font-size:8px "><b>Le Patient/Demandeur : </b>'.$NomPatient.' / '.$NomDemandeur. '</td>
        <td style="text-align: left;font-size:8px" ><b>Le Bénéficiaire : </b>'.$beneficiaire.'</td>
            
    </tr>
    <tr>
        <td  style="text-align: left;font-size:8px "><b>Email : </b>'.$email.'</td>
        <td style="text-align: left;font-size:8px" ><b>N° de téléphone : </b>'.$tel.'</td>
            
    </tr>
    <tr>
        <td  style="text-align: left;font-size:8px "><b>RIB : </b>'.$RIB.'</td>
        <td style="text-align: left;font-size:8px" ><b>Adresse : </b>'.$adressePaiement.'</td>
            
    </tr>
            
            
</table>
<br><br><br> <br>
<table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
  <tr>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray; border: 0.5px solid #ccc;" >Nature de la Dépense</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Date de la Visite</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Coût en Euros</th>
  </tr>
   <tr>
        <td  style="text-align:left;font-size:8px ">'.trans($demande->nature).'<br>'.$detail_nature.'</td>
        <td style="text-align: center;font-size:8px" >'.$demande->date.'</td>
        <td style="text-align: rigth;font-size:8px" >'.$demande->cout.'</td>
            
    </tr>
    <tr>
        <td  colspan="2" style="text-align: right;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;"><b>Montant &agrave; Rembourser (ttc) en Euros</b></td>
        <td style="text-align: rigth;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;" ><b>'.$demande->cout.'</b></td>
            
    </tr>
            
            
            
            
</table>
<br> <br> <br> <br>
<table   border="0" cellspacing0"1" cellpadding="4" width="100%" style="border:0.5px solid #ccc;">
  <tr>
        <th colspan="5" style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Suivi de la validation de la Demande a statut : '.trans($demande->statut).'</th>
            
  </tr>
<tr>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Vérification</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Validation</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Validation du Laboratoire</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Paiement</th>
        <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Refus</th>
            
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