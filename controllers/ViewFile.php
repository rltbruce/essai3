<?php

use Intervention\Image\ImageManager;

if (! defined('BASEPATH')){
    exit('No direct script access allowed');
}


// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

/**
 * Une classe du tableau de bord Bareme kilometrique
 * @author PharmaSpecific
 * @version 1.1.4
 *
 */
class ViewFile extends CI_Controller
{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('demande');
        $this->load->library('form_validation');
        $this->load->library('imagepseudonymization');
        $this->load->model('user');
        $this->load->helper('file'); 
        // helper permettant de manipuler des images (merge, etc...)
        $this->load->helper('images'); 

        $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));// @Mahery 109
        $dotenv->load();


    }
    /**
    * Affichage nombre de cheveau: onglet Baremekm/Nombre de chevaux
    * @author Bruce
    * @version 1.1.4
    */
    public function viewfilePj(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif');
            $fileName = $this->input->get('file');
            $width = $this->input->get('wi');
            $height = $this->input->get('hi');
            //$fileName = $file;

            $attachment_dir = $this->session->userdata("attachment_dir")  ?? ""; // added by Mahery 12/12/2024
            $imagePath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $this->config->item('folder_name_justificatif');
            $dirtory=rawurldecode($target_dir . $attachment_dir . $fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                $connected_user_role = $this->session->userdata("userRole");
                // Procéder au pseudonymisation de l'image PJ si l'utilisateur est un utilisateur pseudonymisé @Mahery 109
                $is_user_pseudonymized = $connected_user_role === "administratorpseudo" || $connected_user_role === "checkerpseudo" || $connected_user_role === "validatorpseudo";

                if ($is_user_pseudonymized && isset($_GET['demand_id'])) {
                    $imagePath = $this->getPseudonymizedImage($imagePath);
                }elseif($is_user_pseudonymized && !isset($_GET['demand_id'])){
                    http_response_code(403);

                    echo "Vous n'avez pas accès à ce fichier";

                    die;
                }

                // laisser les patients et centre accéder à l'image téléchargeable
                $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
                $originIsBudget = str_contains($_SERVER["HTTP_REFERER"], "budget");
                if($user["type_user"] === 'P' || $user["type_user"] === 'C' || $originIsBudget){
                    $imageManager = new ImageManager();
                    $image = $imageManager->make($imagePath);
                    $largeurImage = $image->width();
                    $hauteurImage = $image->height();
                    if ($largeurImage > $width) {
                        $rapportLargeur = $width / $largeurImage;
                        $largeurImage = $width;
                        $hauteurImage = $hauteurImage * $rapportLargeur;
                    }
                    
                    $image->resize($largeurImage, $hauteurImage);
                    
                    header('Content-Type: image/jpeg'); 
                    echo $image->response('jpg');

                    die;
                }

                $this->load->view("demandes/viewImage", [
                    'path' => $imagePath,
                    'token' => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                ]);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }


    public function viewfilePjPdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif');
            $fileName = $this->input->get('file');
            //$fileName=$file;
            $attachment_dir = $this->session->userdata("attachment_dir")  ?? ""; // added by Mahery 12/12/2024
            $pdfPath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $this->config->item('folder_name_justificatif');
            $dirtory=rawurldecode($target_dir . $attachment_dir . $fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                $connected_user_role = $this->session->userdata("userRole");
                $is_user_pseudonymized = $connected_user_role === "administratorpseudo" || $connected_user_role === "checkerpseudo" || $connected_user_role === "validatorpseudo";
                if ($is_user_pseudonymized && isset($_GET['demand_id'])) {
                    $imagePath = $this->getPseudonymizedImage($pdfPath, "pdf");

                    $this->load->view("demandes/viewImage", [
                        'path' => $imagePath,
                        "token" => $_ENV['FILE_ACCESS_TOKEN'],
                        "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                    ]);

                }elseif($is_user_pseudonymized && !isset($_GET['demand_id'])){
                    http_response_code(403);

                    echo "Vous n'avez pas accès à ce fichier";

                    die;
                }else {
                    // laisser les patients et centre accéder au pdf téléchargeable  
                    $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
                    $originIsBudget = isset($_SERVER["HTTP_REFERER"]) && str_contains($_SERVER["HTTP_REFERER"], "budget");
                    if($user["type_user"] === 'P' || $user["type_user"] === 'C' || $originIsBudget){
                        header('Content-Type: application/pdf');
                        readfile($dirtory);

                        die;
                    }

                    $this->load->view("demandes/viewPdf", [
                        'path' => $dirtory,
                        "token" => $_ENV['FILE_ACCESS_TOKEN'],
                        "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                    ]);
                }
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileRib(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire = FCPATH . $this->config->item('folder_name_rib');
            $fileName = $this->input->get('file');
            $width = $this->input->get('wi');
            $height = $this->input->get('hi');
           // $fileName = $file;
            $imagePath = $repertoire . $fileName;
            $imageManager = new ImageManager();
            $target_dir = $this->config->item('folder_name_rib');
            $dirtory = rawurldecode($target_dir . $fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                // Procéder au pseudonymisation de l'image RIB si l'utilisateur est un utilisateur pseudonymisé @Mahery 109
                $connected_user_role = $this->session->userdata("userRole");
                $is_user_pseudonymized = $connected_user_role === "administratorpseudo" || $connected_user_role === "checkerpseudo" || $connected_user_role === "validatorpseudo";
                
                if ($is_user_pseudonymized && isset($_GET['demand_id'])) {
                    $imagePath = $this->getPseudonymizedImage($imagePath);
                } elseif ($is_user_pseudonymized && !isset($_GET['demand_id'])) {
                    http_response_code(403);

                    echo "Vous n'avez pas accès à ce fichier";

                    die;
                }

                // laisser les patients et centre accéder à l'image téléchargeable
                $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
               
                if($user["type_user"] === 'P' || $user["type_user"] === 'C'){
                    $imageManager = new ImageManager();
                    $image = $imageManager->make($imagePath);
                    $largeurImage = $image->width();
                    $hauteurImage = $image->height();
                    if ($largeurImage > $width) {
                        $rapportLargeur = $width / $largeurImage;
                        $largeurImage = $width;
                        $hauteurImage = $hauteurImage * $rapportLargeur;
                    }
                    
                    $image->resize($largeurImage, $hauteurImage);
                    
                    header('Content-Type: image/jpeg'); 
                    echo $image->response('jpg');

                    die;
                }

                $this->load->view("demandes/viewImage", [
                    'path' => $imagePath,
                    "token" => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                ]);
            } else {
                echo trans("file_not_found");
            }
        } else {
            redirect('users/login');
        }
    }
    
    public function showfileImage(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $fileName = $this->input->get('file');
            $folder_name = $this->input->get('file2');
            //$fileName=$file;
            $target_dir = $this->config->item($folder_name);
            $dirtory = rawurldecode($target_dir.$fileName);

            if (file_exists($dirtory)) {
                header('Content-Type: image/jpeg');
                header('Content-Length: ' . filesize($dirtory));
                readfile($dirtory);
            }else{
                $errorImage = FCPATH .$this->config->item($folder_name). 'fichier_error2.png'; // Chemin vers votre image d'erreur
                header('Content-Type: image/jpeg');
                readfile($errorImage);
            }
        }else{
            echo trans("file_not_found");
        }
    }
    
    public function showfilePdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $folder_name = $this->input->get('file2');
            $fileName=$file;
            $target_dir = $this->config->item($folder_name);
            $dirtory=rawurldecode($target_dir.$fileName);

            if (file_exists($dirtory)) {
                header('Content-Type: application/pdf');
                readfile($dirtory);
            }else{
                $errorImage = FCPATH .$this->config->item($folder_name). 'fichier_error2.png'; // Chemin vers votre image d'erreur
                header('Content-Type: application/pdf');
                readfile($errorImage);
            }
        }else{
            echo trans("file_not_found");
        }
    }
    
    public function showfileVideo(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $folder_name = $this->input->get('file2');
            $fileName=$file;
            $target_dir = $this->config->item($folder_name);
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-Type:  video/mp4');
                readfile($dirtory);
            }else{
                $errorImage = FCPATH .$this->config->item($folder_name). 'fichier_error2.png'; // Chemin vers votre image d'erreur
                header('Content-Type: application/pdf');
                readfile($errorImage);
            }
        }else{
            echo trans("file_not_found");
        }
    }
    public function viewfileRibPdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_rib');
            $fileName = $this->input->get('file');
           // $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_rib');
            $dirtory=rawurldecode($target_dir.$fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                $connected_user_role = $this->session->userdata("userRole");
                $is_user_pseudonymized = $connected_user_role === "administratorpseudo" || $connected_user_role === "checkerpseudo" || $connected_user_role === "validatorpseudo";
                if($is_user_pseudonymized && isset($_GET['demand_id'])) {
                    
                    $imagePath = $this->getPseudonymizedImage($pdfPath, "pdf");

                    $this->load->view("demandes/viewImage", [
                        'path' => $imagePath,
                        "token" => $_ENV['FILE_ACCESS_TOKEN'],
                        "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                    ]);

                }elseif($is_user_pseudonymized && !isset($_GET['demand_id'])){
                    http_response_code(403);

                    echo "Vous n'avez pas accès à ce fichier";

                    die;
                }else {
                    // laisser les patients et centre accéder à au pdf téléchargeable
                    $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
                    if($user["type_user"] === 'P' || $user["type_user"] === 'C'){
                        header('Content-Type: application/pdf');
                        readfile($dirtory);

                        die;
                    }

                    $this->load->view("demandes/viewPdf", [
                        'path' => $dirtory,
                        "token" => $_ENV['FILE_ACCESS_TOKEN'],
                        "define_heigth" => !$is_user_pseudonymized && $fileExtension !== "pdf"
                    ]);
                }
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileTO($width,$height,$file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_taskorder');
            $fileName=$file;
            $imagePath =  $repertoire.$fileName;
            $imageManager = new ImageManager();
            $target_dir = $this->config->item('folder_name_justificatif_taskorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                $image = $imageManager->make($imagePath);
                $largeurImage = $image->width();
                $hauteurImage = $image->height();
                if ($largeurImage > $width) {
                    $rapportLargeur = $width / $largeurImage;
                    $largeurImage = $width;
                    $hauteurImage = $hauteurImage * $rapportLargeur;
                }
                
                $image->resize($largeurImage, $hauteurImage);
                header('Content-Type: image/*'); // Définir le type de contenu
                echo $image->response();
                
            }else{
                echo trans("file_not_found");
                
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileTOPdf($file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_taskorder');
            $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_justificatif_taskorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileCO($width,$height,$file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_changeorder');
            $fileName=$file;
            $imagePath =  $repertoire.$fileName;
            $imageManager = new ImageManager();
            $target_dir = $this->config->item('folder_name_justificatif_changeorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                $image = $imageManager->make($imagePath);
                $largeurImage = $image->width();
                $hauteurImage = $image->height();
                if ($largeurImage > $width) {
                    $rapportLargeur = $width / $largeurImage;
                    $largeurImage = $width;
                    $hauteurImage = $hauteurImage * $rapportLargeur;
                }
                
                $image->resize($largeurImage, $hauteurImage);
                header('Content-Type: image/jpeg'); // Définir le type de contenu
                echo $image->response('jpg');
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileCOPdf($file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_changeorder');
            $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_justificatif_changeorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfilePO($width,$height,$file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_purchaseorder');
            $fileName=$file;
            $imagePath =  $repertoire.$fileName;
            $imageManager = new ImageManager();
            $target_dir = $this->config->item('folder_name_justificatif_purchaseorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                $image = $imageManager->make($imagePath);
                $largeurImage = $image->width();
                $hauteurImage = $image->height();
                if ($largeurImage > $width) {
                    $rapportLargeur = $width / $largeurImage;
                    $largeurImage = $width;
                    $hauteurImage = $hauteurImage * $rapportLargeur;
                }
                
                $image->resize($largeurImage, $hauteurImage);
                header('Content-Type: image/jpeg'); // Définir le type de contenu
                echo $image->response('jpg');
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfilePOPdf($file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_purchaseorder');
            $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_justificatif_purchaseorder');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileBC($width,$height,$file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_billcode');
            $fileName=$file;
            $imagePath =  $repertoire.$fileName;
            $imageManager = new ImageManager();
            $target_dir = $this->config->item('folder_name_justificatif_billcode');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                $image = $imageManager->make($imagePath);
                $largeurImage = $image->width();
                $hauteurImage = $image->height();
                if ($largeurImage > $width) {
                    $rapportLargeur = $width / $largeurImage;
                    $largeurImage = $width;
                    $hauteurImage = $hauteurImage * $rapportLargeur;
                }
                
                $image->resize($largeurImage, $hauteurImage);
                header('Content-Type: image/jpeg'); // Définir le type de contenu
                echo $image->response('jpg');
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewfileBCPdf($file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_justificatif_billcode');
            $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_justificatif_billcode');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="mon_fichier.pdf"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewManuelPharmaPdf($file){
        if ($this->session->userdata('isUserLoggedIn')) {
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_pharma');
            $fileName=$file;
            $pdfPath =  $repertoire.$fileName;
            $target_dir = $this->config->item('folder_name_manuel_pharma');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewManuelLaboPdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            //echo $file;
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_labo');
            $fileName=$file;
            $pdfPath =  rawurldecode($repertoire.$fileName);
            $target_dir = $this->config->item('folder_name_manuel_labo');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewManuelLaboV(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_labo');
            $fileName=$file;
            $pdfPath =  rawurldecode($repertoire.$fileName);
            $target_dir = $this->config->item('folder_name_manuel_labo');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: video/mp4');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }
    
    
    public function viewManuelPatientPdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_patient');
            $fileName=$file;
            $pdfPath =  rawurldecode($repertoire.$fileName);
            $target_dir = $this->config->item('folder_name_manuel_patient');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }
    
    public function viewManuelPatientV(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_patient');
            $fileName=$file;
            $pdfPath =  rawurldecode($repertoire.$fileName);
            $target_dir = $this->config->item('folder_name_manuel_patient');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: video/mp4');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }

    public function viewManuelFaqPdf(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $file = $this->input->get('file');
            $repertoire=FCPATH.$this->config->item('folder_name_manuel_faq');
            $fileName=$file;
            $pdfPath =  rawurldecode($repertoire.$fileName);
            $target_dir = $this->config->item('folder_name_manuel_faq');
            $dirtory=rawurldecode($target_dir.$fileName);
            if (file_exists($dirtory)) {
                header('Content-type: application/pdf');
                header('Content-Disposition: inline; filename="'.$fileName.'"');
                readfile($pdfPath);
            }else{
                echo trans("file_not_found");
            }
        }else{
            redirect('users/login');
        }
    }

    /**
     * gère la récupération de l'image pseudonymisé (s'il existe déjà, l'afficher directement)
     *
     * @param string $originalImagePath
     * @return string $imagePath
     * @author Mahery
     */
    private function getPseudonymizedImage(string $original_image_path, string $from_filetype = "image"): string {
        $demand_id = htmlentities($_GET['demand_id']);
        $demand = $this->demande->getById((int)$demand_id);
        

        if ($from_filetype === "pdf") {
            $splited_path = explode("/", $original_image_path);
            $splited_by_dot_pdf_path = explode(".", end($splited_path));
            $rib_or_pj_dir = str_contains($original_image_path, "rib") ? "rib" . DIRECTORY_SEPARATOR : "";
            

            $splited_by_slash_image_path = explode("/", $original_image_path);
            $splited_by_dot_image_name =  explode(".", end($splited_by_slash_image_path));
            $existing_pseudonymized_image_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR
                . "documents" . DIRECTORY_SEPARATOR . "pseudo" . DIRECTORY_SEPARATOR
                . $splited_by_dot_image_name[0] . "_pseudo." . "jpeg";

            if (file_exists($existing_pseudonymized_image_path)) {
                $image_path = $existing_pseudonymized_image_path;
            }elseif(file_exists(explode("_pseudo.", $existing_pseudonymized_image_path)[0] . "0_pseudo.jpeg")){
                $image_path = explode("_pseudo.", $existing_pseudonymized_image_path)[0] . "0_pseudo.jpeg";
            } else {
                $imagick = new \Imagick();
                $imagick->pingImage($original_image_path);
                $page_count = $imagick->getNumberImages();
                $pdf = new \Spatie\PdfToImage\Pdf($original_image_path);
                $converted_image_paths = [];
                for($count=0;$count < $page_count;$count++) {
                    $converted_image_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'documents' 
                        . DIRECTORY_SEPARATOR . $rib_or_pj_dir . $splited_by_dot_pdf_path[0] . $count . ".jpeg";
                    
                    $pdf->setPage($count + 1)
                        ->saveImage($converted_image_path);
                    $converted_image_paths[] = $converted_image_path;
                }
                $original_image_path = mergeImages($converted_image_paths);
            }
        }
        
        // Si le variable $image_path est défini, c'est que le fichier pseudonymisé existe déjà (Voir la ligne 614 de ce fichier) @Mahery
        if(isset($image_path)) {
            return $image_path;
        }

        $splited_by_slash_image_path = explode("/", $original_image_path);
        $splited_by_dot_image_name =  explode(".", end($splited_by_slash_image_path));
        $existing_pseudonymized_image_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR
            . "documents" . DIRECTORY_SEPARATOR . "pseudo" . DIRECTORY_SEPARATOR
            . $splited_by_dot_image_name[0] . "_pseudo." . $splited_by_dot_image_name[1];

        if(file_exists($existing_pseudonymized_image_path)){
            $image_path = $existing_pseudonymized_image_path;
        }else {
            if(strpos($demand->adressePaiement, ", ")) {
                $rue_paiement = trim(explode(", ", $demand->adressePaiement)[0]);
            }else {
                $rue_paiement = trim(explode(" ", $demand->adressePaiement)[0]);
            }

            if(strtolower($demand->typePaiement) === "tier") {
                $data = [
                    "firstname" => $demand->prenom,
                    "name" => $demand->nom,
                    "demander_firstname" => "",
                    "demander_name" => "",
                    "rib" => "",
                    "bic" => "",
                    "rue" => "",
                    "email" => "",
                    "bank" => "",
                    "phone" => ""
                ];
                $image_path = $this->imagepseudonymization
                    ->init($original_image_path, $data, false, $demand->pays)
                    ->getNewImagePath();
            }else {
                $data = [
                    "firstname" => $demand->prenom,
                    "name" => $demand->nom,
                    "demander_firstname" => $demand->prenomDemandeur,
                    "demander_name" => $demand->nomDemandeur,
                    "rib" => str_contains($demand->ribPaiement, $demand->symbole_RIB) ? $demand->ribPaiement : ($demand->symbole_RIB . $demand->ribPaiement),
                    "bic" => $demand->bicPaiement,
                    "rue" => $rue_paiement,
                    "email" => $demand->emailPaiement,
                    "bank" => $demand->name_bankPaiement,
                    "phone" => $demand->telephonePaiement
                ];
                $image_path = $this->imagepseudonymization
                    ->init(
                        $original_image_path, 
                        $data, 
                        in_array($demand->type_user, ["P", "C"]), 
                        $demand->pays
                    )->getNewImagePath();
            }
        }

        return $image_path;
    }

    public function viewfileImPseudo(){
      
        if ($this->session->userdata('isUserLoggedIn')) {
            $folder_name=$this->config->item('folder_name_justificatif');
            $fileName = $this->input->get('file');
            $width = $this->input->get('wi');
            $height = $this->input->get('hi');
            $folder = $this->input->get('type');
            $id = $this->input->get('demande_id');
            if ($folder=="r") {
                $folder_name=$this->config->item('folder_name_rib');
            }
            $demande = $this->demande->getById($id);   
            $repertoire=FCPATH.$folder_name;
            $fileName = $file;
            $attachment_dir = $this->session->userdata("attachment_dir")  ?? "";
            $imagePath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $folder_name;
            $dirtory=rawurldecode($target_dir . $attachment_dir . $fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                $data_toPseudonymise= array();
                $user = $this->user->getRows(array('id'=>$demande->id_user));
                $pseudonymyseDemandeur=false;
                if ($demande->typePaiement=="PATIENT") {
                    $data_toPseudonymise= array(
                        "firstname" => $demande->prenom,
                        "name" => $demande->nom,
                        "demander_firstname" => $demande->prenomDemandeur,
                        "demander_name" => $demande->nomDemandeur,
                        "rib" => str_contains($demande->ribPaiement, $demande->symbole_RIB) ? $demande->ribPaiement : ($demande->symbole_RIB . $demande->ribPaiement),
                        "bic" => $demande->bicPaiement,
                        "rue" => $demande->ruePaiement,
                        "email" => $demande->emailPaiement,
                        "bank" => $demande->name_bankPaiement,
                        "phone" => $demande->telephonePaiement);

                    if ($user["type_user"]=="P") {
                        $pseudonymyseDemandeur=true;
                    }
                }else{
                    $data_toPseudonymise= array(
                        "firstname" => $demande->prenom,
                        "name" => $demande->nom,
                        "demander_firstname" => $demande->prenomDemandeur,
                        "demander_name" => $demande->nomDemandeur,
                        "rib" => "",
                        "bic" => "",
                        "rue" => "",
                        "email" => "",
                        "bank" => "",
                        "phone" => "");
                }

                $pseudonymizedImagePath = $this->imagepseudonymization
                    ->init($imagePath, $data_toPseudonymise,$pseudonymyseDemandeur, $demande->pays)
                    ->getNewImagePath();

                $this->load->view("demandes/viewImage", [
                    'path' => $pseudonymizedImagePath,
                    'token' => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => $fileExtension !== "pdf"
                ]);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    public function viewfilePdPseudo(){
        
        if ($this->session->userdata('isUserLoggedIn')) {
            $folder_name=$this->config->item('folder_name_justificatif');
            $fileName = $this->input->get('file');
            $width = $this->input->get('wi');
            $height = $this->input->get('hi');
            $folder = $this->input->get('type');
            $id = $this->input->get('demande_id');
            if ($folder=="r") {
                $folder_name=$this->config->item('folder_name_rib');
            }
            $demande = $this->demande->getById($id);   
            $repertoire=FCPATH.$folder_name;
            $fileName = $file;

            $attachment_dir = $this->session->userdata("attachment_dir")  ?? "";
            $pdfPath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $folder_name;
            $dirtory=rawurldecode($target_dir . $attachment_dir . $fileName);
            $newpdfname = "Image_".pathinfo($fileName, PATHINFO_FILENAME);
            $newpdfnamePath =  FCPATH."documents/pseudo/" . $attachment_dir . $newpdfname.".jpg";
            $dirtoryPdf=rawurldecode("documents/pseudo/" . $attachment_dir . $newpdfname.".jpg");
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            
            if (file_exists($dirtory)) {
                $data_toPseudonymise= array();
                $user = $this->user->getRows(array('id' => $demande->id_user));
                $pseudonymyseDemandeur = false;
                if ($demande->typePaiement == "PATIENT") {
                    $data_toPseudonymise = array(
                        "firstname" => $demande->prenom,
                        "name" => $demande->nom,
                        "demander_firstname" => $demande->prenomDemandeur,
                        "demander_name" => $demande->nomDemandeur,
                        "rib" => str_contains($demande->ribPaiement, $demande->symbole_RIB) ? $demande->ribPaiement : ($demande->symbole_RIB . $demande->ribPaiement),
                        "bic" => $demande->bicPaiement,
                        "rue" => $demande->ruePaiement,
                        "email" => $demande->emailPaiement,
                        "bank" => $demande->name_bankPaiement,
                        "phone" => $demande->telephonePaiement
                    );

                    if ($user["type_user"] == "P") {
                        $pseudonymyseDemandeur = true;
                    }
                } else {
                    $data_toPseudonymise = array(
                        "firstname" => $demande->prenom,
                        "name" => $demande->nom,
                        "demander_firstname" => $demande->prenomDemandeur,
                        "demander_name" => $demande->nomDemandeur,
                        "rib" => "",
                        "bic" => "",
                        "rue" => "",
                        "email" => "",
                        "bank" => "",
                        "phone" => ""
                    );
                }

                $rib_or_pj_dir = str_contains($pdfPath, "rib") ? "rib" . DIRECTORY_SEPARATOR : "";
                $converted_image_path = [];
                $splited_path = explode("/", $pdfPath);
                $splited_by_dot_pdf_path = explode(".", end($splited_path));
                $imagick = new \Imagick();
                $imagick->pingImage($pdfPath);
                $page_count = $imagick->getNumberImages();
                $pdf = new \Spatie\PdfToImage\Pdf($pdfPath);

                for($count=0;$count < $page_count;$count++) {
                    $converted_image_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'documents' 
                        . DIRECTORY_SEPARATOR . $rib_or_pj_dir . $splited_by_dot_pdf_path[0] . $count . ".jpeg";
                    
                    $pdf->setPage($count + 1)
                        ->saveImage($converted_image_path);
                    $converted_image_paths[] = $converted_image_path;
                }

                $original_image_path = mergeImages($converted_image_paths);
                $pseudonymizedImagePath = $this->imagepseudonymization
                    ->init($original_image_path, $data_toPseudonymise,$pseudonymyseDemandeur,$demande->pays)
                    ->getNewImagePath();
                
                $this->load->view("demandes/viewImage", [
                    'path' => $pseudonymizedImagePath,
                    'token' => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => $fileExtension !== "pdf"
                ]);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
   
    public function viewfileImPseudoUser($width,$height,$id,$folder,$file){
      
        if ($this->session->userdata('isUserLoggedIn')) {
            $folder_name=$this->config->item('folder_name_justificatif');
            if ($folder=="r") {
                $folder_name=$this->config->item('folder_name_rib');
            }
            /* fiche 130 */
            /* $demande = $this->demande->getById($id);  */  
           
            $repertoire=FCPATH.$folder_name;
            $fileName = $file;
            $attachment_dir = $this->session->userdata("attachment_dir")  ?? "";
            $imagePath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $folder_name;
            $dirtory=rawurldecode($target_dir . $attachment_dir . $fileName);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            if (file_exists($dirtory)) {
                $data_toPseudonymise= array();
                /* fiche 130 */
                $user = $this->user->getRowsPseudoImage(array('id'=>$id));
                //var_dump($user);die; 
                
                
                $data_toPseudonymise= array(
                        "firstname" => $user["prenom"], 
                        "name" => $user["nom"],
                        "ribFirst" => str_contains($user["ribPaiementFirst"], $user["symbole_RIB"]) ? $user["ribPaiementFirst"] : ($user["symbole_RIB"] . $user["ribPaiementFirst"]),
                        "ribLast" => str_contains($user["ribPaiementLast"], $user["symbole_RIB"]) ? $user["ribPaiementLast"] : ($user["symbole_RIB"] . $user["ribPaiementLast"]),
                        "rib" => '',
                        "bic" => '',
                        "bicFirst" => $user["bicPaiementFirst"],
                        "bicLast" => $user["bicPaiementLast"],
                        "rue" => $user["rue"],
                        "email" => $user["email"],
                        "bankFirst" => $user["name_bankPaiementFirst"],
                        "bankLast" => $user["name_bankPaiementLast"],
                        "bank" => '',
                        "phone" => $user["tel"]);
                
                $pseudonymizedImagePath = $this->imagepseudonymization
                    ->init($imagePath, $data_toPseudonymise,false, $user["pays"])
                    ->getNewImagePath();

                $this->load->view("demandes/viewImage", [
                    'path' => $pseudonymizedImagePath,
                    'token' => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => $fileExtension !== "pdf"
                ]);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }
    public function viewfilePdPseudoUser($width,$height,$id,$folder,$file){
      
        if ($this->session->userdata('isUserLoggedIn')) {
            $folder_name = $this->config->item('folder_name_justificatif');
            if ($folder == "r") {
                $folder_name = $this->config->item('folder_name_rib');
            }
            
            $repertoire = FCPATH . $folder_name;
            $fileName = $file;
           //$demande = $this->demande->getById($id);   
            $attachment_dir = $this->session->userdata("attachment_dir")  ?? "";
            $pdfPath =  $repertoire . $attachment_dir . $fileName;
            $target_dir = $folder_name;
            $dirtory = rawurldecode($target_dir . $attachment_dir . $fileName);
            $newpdfname = "Image_" . pathinfo($fileName, PATHINFO_FILENAME);
            $newpdfnamePath =  FCPATH . "documents/pseudo/" . $attachment_dir . $newpdfname . ".jpg";
            $dirtoryPdf = rawurldecode("documents/pseudo/" . $attachment_dir . $newpdfname . ".jpg");
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            
            if (file_exists($dirtory)) {

                $data_toPseudonymise = array();


                /* fiche 130 */
                $paths = $this->convertPdfToImage($dirtory);
                $path = mergeImages($paths);
                //$user = $this->user->getRows(array('id' => $id));
                $user = $this->user->getRowsPseudoImage(array('id'=>$id));
                $data_toPseudonymise = array(
                    "firstname" => $user["prenom"], 
                        "name" => $user["nom"],
                        "ribFirst" => str_contains($user["ribPaiementFirst"], $user["symbole_RIB"]) ? $user["ribPaiementFirst"] : ($user["symbole_RIB"] . $user["ribPaiementFirst"]),
                        "ribLast" => str_contains($user["ribPaiementLast"], $user["symbole_RIB"]) ? $user["ribPaiementLast"] : ($user["symbole_RIB"] . $user["ribPaiementLast"]),
                        "rib" => '',
                        "bic" => '',
                        "bicFirst" => $user["bicPaiementFirst"],
                        "bicLast" => $user["bicPaiementLast"],
                        "rue" => $user["rue"],
                        "email" => $user["email"],
                        "bankFirst" => $user["name_bankPaiementFirst"],
                        "bankLast" => $user["name_bankPaiementLast"],
                        "bank" => '',
                        "phone" => $user["tel"]
                );

                $pseudonymizedImagePath = $this->imagepseudonymization
                    ->init($path, $data_toPseudonymise,false, $user["pays"])
                    ->getNewImagePath();

                $this->load->view("demandes/viewImage", [
                    'path' => $pseudonymizedImagePath,
                    'token' => $_ENV['FILE_ACCESS_TOKEN'],
                    "define_heigth" => $fileExtension !== "pdf"
                ]);
            }else{
                echo trans("file_not_found") ;
            }
        }else{
            redirect('users/login');
        }
    }


    /* fiche 130 */
    private function convertPdfToImage(string $pdfPath): array {
        
        $imagick = new \Imagick();
        $imagick->pingImage(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR .$pdfPath);
        $page_count = $imagick->getNumberImages();

        $pdf = new \Spatie\PdfToImage\Pdf(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR .$pdfPath);

        $converted_image_path = [];
        $rib_or_pj_dir = str_contains($pdfPath, "rib") ? "rib" . DIRECTORY_SEPARATOR : "";        
        $splited_path = explode("/", $pdfPath);
        $splited_by_dot_pdf_path = explode(".", end($splited_path));
        for($count=0;$count < $page_count;$count++) {
            $converted_image_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'documents'
                . DIRECTORY_SEPARATOR . $rib_or_pj_dir . $splited_by_dot_pdf_path[0] . $count . ".jpeg";
           
            $pdf->setPage($count + 1)
                ->saveImage($converted_image_path);
            $converted_image_paths[] = $converted_image_path;
        }
 
        return $converted_image_paths;
    }



}