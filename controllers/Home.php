<?php
defined('BASEPATH') or exit('No direct script access allowed');

require FCPATH . 'vendor/autoload.php';

use App\Traits\Controllers\Request;
use App\Traits\Controllers\Response;

/**
 * Une classe pour l'Home'  : importation du GESRP, des Etudes
 * Les codes d'importations sont modifier à la specification de la demande
 * ATTENTION : NE PAS LANCER les methodes sans avoir vérifier le traitement à affectuer
 * Seul l'administrateur de la base de données pourra acceder à ces traitements
 * @author PharmaSpecific
 * @Version 1.1.3
 */
class Home extends CI_Controller
{
    use Request;
    use Response;

    /**
     *  Construteur de la classe home
     *  Chargement de tous les models utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    public function __Construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('patient');
        $this->load->model('tier');
        $this->load->model('demande');
        $this->load->model('etude');
        $this->load->model('visite');
        $this->load->model('nature');
        $this->load->model('devise');
        $this->load->model('cinvestigation');
        $this->load->model('centre');
        $this->load->model('user');
        $this->load->model('baremekmcv_model');
        $this->load->model('parametrageetude');/* faniry param fana*/
        $this->load->model('typedeVisite');/* fiche 144 */
        /* fiche 145 */ 
        $this->load->model('code_Pays');
    }

    /**
     *  Affiche la page d'acceuil avec les onglets 
     *  @author Elia
     *  @version 1.1.3
     */
    public function index()
    {
        //echo '****load index()***';
        $data['datas'] = 'ok';
        if ($this->session->userdata('role') == "administrator"  && $this->session->userdata('type_user') == "A") {
            $this->load->view('users/init_bdd', $data);
        } else {
            $this->load->view('patients/index', $data);
        }
    }

    /**
     *  Affiche la page d'acceuil avec les onglets 
     *  @author Elia
     *  @version 1.1.3
     */
    public function index2()
    {

        $data = array();

        $data["etudes"] = $this->etude->getEtudes();

        $data["patients"] = $this->patient->getAllPatientByInvestigation($this->session->userdata('userId'));

        if ($this->session->userdata('patient_success_msg')) {
            $data['patient_success_msg'] = $this->session->userdata('patient_success_msg');
            $this->session->unset_userdata('patient_success_msg');
        }
        if ($this->session->userdata('patient_error_msg')) {
            $data['patient_error_msg'] = $this->session->userdata('patient_error_msg');
            $this->session->unset_userdata('patient_error_msg');
        }
        if ($this->input->post('loginSubmit')) {
            $this->form_validation->set_rules('codeEtude', 'Text', 'required', array('required' => trans('required_codeEtude')));

            //Définir la valeur de la variable par défaut $code_etude
            $data['code_etude'] = $this->input->post('codeEtude');
            //$data['noCentre'] = $this->input->post('noCentre');
            if ($this->form_validation->run() == true) {
                $con['returnType'] = 'single';
                $con['conditions'] = array(
                    'code' => ltrim(rtrim($this->input->post('codeEtude'))),
                    'idDevise' => $this->session->userdata('iddevise')
                );
                $checkEtude = $this->etude->getRows($con);

                $con1['returnType'] = 'single';
                $con1['conditions'] = array(
                    'id_patient' => $this->input->post('ListnoPatient')
                );
                $checkPatient = $this->patient->getRows($con1);

                $con2['returnType'] = 'single';
                $con2['conditions'] = array(
                    'noCentre' => ltrim(rtrim($this->input->post('noCentre'))),
                    //'id_etudes'=>$this->input->post('id_etudes')
                );
                // on desactive le control no centre d'abord  car les donn饠ne sont pas pretes=

                //$checkCentre = $this->centre->getRows($con2);
                $id_patient = 0;
                if ($checkPatient) {
                    $id_patient = $checkPatient['id_patient'];
                    $no_patient = $checkPatient['noPatient'];
                } else {
                    $no_patient = $this->input->post('noPatient');
                }

                if ($checkEtude) {
                    $dataPatient = array(
                        'idEtude' => $checkEtude['id'],

                        'noPatient' => $no_patient,
                        'id_patient'    => $id_patient,
                        'noCentre' => $this->input->post('noCentre'),
                        //'initialesPatient'=>$this->input->post('initialesPatient'),
                        'dateReception' => date("d/m/Y"),
                        'dateTreatment' => date("d/m/Y")
                    );
                    $this->session->set_userdata('isPatientLoggedIn', TRUE);
                    $this->session->set_userdata('dataPatient', $dataPatient);
                    // ajout session pour garder le cout fixe du VP by Elia 25/08/2021
                    $dataPatientEtude = array(
                        'idEtude' => $checkEtude['id'],
                        'codeEtude' => $checkEtude['code'],
                        'pays' => $checkEtude['pays'],
                        'cout_kmVP' => $checkEtude['cout_kmVP'],
                        'cout_Kmfixe'   => $checkEtude['cout_Kmfixe'],
                        'pays'  => $checkEtude['pays'],
                        'noPatient' => $no_patient,
                        'id_patient'    => $id_patient,
                        'noCentre' => $this->input->post('noCentre'),
                        //'initialesPatient'=>$this->input->post('initialesPatient'),
                        'dateReception' => date("d/m/Y"),
                        'dateTreatment' => date("d/m/Y")
                    );
                    $this->session->set_userdata('dataPatientEtude', $dataPatientEtude);

                    /* if (!$checkCentre){
                     $data['error_msg'] = trans('error_msg_nocentre');
                     }else{
                     redirect('home/form');
                     }*/
                    redirect('home/form');
                } else {
                    $data['error_msg'] = trans('error_msg_code_etude') . ' ' . $this->session->userdata('devise');
                }
            }
        }
        $this->load->view('patients/home', $data);
    }

    /* test QO */
    private function uploadSimpleFile($fieldName, $baseFileName)
    {
        if (empty($_FILES[$fieldName]['name'])) {
            return "";
        }

        $config = array(
            'upload_path'   => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite'     => false,
            'max_size'      => "8000000",
            'file_name'     => $baseFileName
        );

        $this->upload->initialize($config);

        if (!$this->upload->do_upload($fieldName)) {
            log_message(
                'error',
                'Erreur upload ' . $fieldName . ' : ' . $this->upload->display_errors('', '')
            );
            return "";
        }

        $uploadData = $this->upload->data();

        return $uploadData['file_name'];
    }

    private function uploadExpenseFile($cnt, $fileKey, $baseFileName)
    {
        if (
            !isset($_FILES["depenses"]["name"][$cnt][$fileKey]) ||
            empty($_FILES["depenses"]["name"][$cnt][$fileKey])
        ) {
            return "";
        }

        $tmpField = "tmp_" . $fileKey . "_" . $cnt;

        $_FILES[$tmpField] = array(
            "name"     => $_FILES["depenses"]["name"][$cnt][$fileKey],
            "type"     => $_FILES["depenses"]["type"][$cnt][$fileKey],
            "tmp_name" => $_FILES["depenses"]["tmp_name"][$cnt][$fileKey],
            "error"    => $_FILES["depenses"]["error"][$cnt][$fileKey],
            "size"     => $_FILES["depenses"]["size"][$cnt][$fileKey],
        );

        return $this->uploadSimpleFile($tmpField, $baseFileName);
    }

    /**
     *  Affiche la page formulaire 
     *  @author Elia
     *  @version 1.1.3
     */
    public function form()
    {
        $data = array();
        $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
        if (!$this->session->userdata('isPatientLoggedIn')) {
            redirect('home');
            return;
        }

        $this->load->model('User');
        $data['infoUser'] = $this->User->getRows(array('id' => $this->session->userdata('userId')));
        $datas_patients = $this->session->userdata('dataPatient');
        $datas_patientetudes = $this->session->userdata('dataPatientEtude');
        $data['etude'] = $this->etude->getEtudeDetails($datas_patientetudes['idEtude']);
        $data['natures'] = $this->etude->getNaturesForEtude($datas_patientetudes['idEtude']);
        $data['tier'] =    $this->tier->getRows(array('id_centreInvestigation' => $this->session->userdata('userId')));

        $data["patientsindex2"] = $datas_patients;
        $data["patients"] = $this->patient->getPatientById($datas_patients['id_patient']);

        if ($this->input->post('formSubmit')) {
            if ($_POST["prenomDemandeur"] == "") {
                $_POST["prenomDemandeur"] .=  $data['infoUser']['username'];
            }
            if ($_POST["nomDemandeur"] == "") {
                $_POST["nomDemandeur"] .=  $data['infoUser']['name'];
            }

            $validated = $this->validateForm();
            if (!$validated) {
                $errors = $this->form_validation->error_array();
                echo $this->response()
                    ->setStatusCode(400)
                    ->setJSON([
                        "success" => false,
                        "errors" => $errors
                    ])->send();

                exit;
            }

            $config = array(
                'upload_path' => "./documents/",
                'allowed_types' => "gif|jpg|png|jpeg|pdf",
                'overwrite' => TRUE,
                'max_size' => "8000000"
            );
            $this->load->library('upload', $config);

            $demandeData = array();
            $demandeDataError = array();

            $demandeTmp_file_uploaded = array();


            $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
            $nom = "";
            $prenom = "";
            if ($this->input->post('nomP') != "") {
                $nom = strip_tags($this->input->post('nomP'));
            } else {
                $nom = strip_tags($this->input->post('nomPatient'));
            }
            if ($this->input->post('prenomP') != "") {
                $prenom = strip_tags($this->input->post('prenomP'));
            } else {
                $prenom = strip_tags($this->input->post('prenomPatient'));
            }

            $initiale = "";
            if ($prenom != "" && $nom != "") {
                $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
            }
            //Renommer les justificatifs, RIB et carte grise par :
            // ETUDE_NUMERO DE CENTRE_NOM_PRENOM

            $filenameRib = "RIB_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");
            $filenamePJ = "PJ_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");
            $filenamePjTotal = "PJT_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");
            //Upload Pj total if existent
            if (!empty($_FILES["justificatifTotal"]["name"])) {
                //$pjUploadTotal = $this->input->post('nouveau_justificatifTotal');
                $pjUploadTotal = $this->uploadSimpleFile(
                    "justificatifTotal",
                    $filenamePjTotal
                );
            }

            //Upload RIB if existent
            $ribUpload = "";
            if (!empty($_FILES["ribToDropboxPatient"]["name"])) {
                //$ribUpload = $this->input->post('nouveau-ribUpload');
                $ribUpload = $this->uploadSimpleFile(
                    "ribToDropboxPatient",
                    $filenameRib
                );
            } else if (!empty($_FILES["ribToDropboxTier"]["name"])) {
                //$ribUpload = $this->input->post('nouveau-ribUpload');
                $ribUpload = $this->uploadSimpleFile(
                    "ribToDropboxTier",
                    $filenameRib
                );
            } 
            /* else if ($this->input->post('statusRibPatient') == 'first_demand' || $this->input->post('statusRibPatient') == 'returning_patient') {
                $ribUpload = $this->input->post('ribUpload');
            } */
           if (
                $ribUpload == "" &&
                    (
                        $this->input->post('statusRibPatient') == 'first_demand' ||
                        $this->input->post('statusRibPatient') == 'returning_patient'
                    )
                ) 
            {
                $ribUpload = $this->input->post('ribUpload');
            }

            $cntError = 0;
            $doublon = "";
            $i = 1;
            $nbrDoublon = 0;
            $expensestore = $this->input->post('depenses');
            $champs_form_etape2 = 0;

            /* fiche 170  */ 
            $ribHiddenByNature = $this->input->post('rib_hidden_by_nature') === '1';
            $paiementDestination = strip_tags($this->input->post('paiement-destination'));

            $paymentMethodValue = "";
            $statusRibValue = "";
            $ribPaiementValue = "";
            $idCodePaysValue = $dataEtudes->id_code_pays;
            $bicPaiementValue = "";
            $nameBankPaiementValue = "";
            $ribUploadValue = "";

            if (!$ribHiddenByNature) {
                $paymentMethodValue = "RIB";
                $statusRibValue = ($paiementDestination == "PATIENT")
                    ? strip_tags($this->input->post('statusRibPatient'))
                    : strip_tags($this->input->post('statusRibTier'));

                $ribPaiementValue = ($paiementDestination == "PATIENT")
                    ? strip_tags($this->input->post('ribPatient'))
                    : strip_tags($this->input->post('ribTier'));

                $idCodePaysValue = ($paiementDestination == "PATIENT")
                    ? strip_tags($this->input->post('id_code_pays'))
                    : strip_tags($this->input->post('id_code_pays_tier'));

                $bicPaiementValue = ($paiementDestination == "PATIENT")
                    ? strip_tags($this->input->post('bicPaiementPatient'))
                    : strip_tags($this->input->post('bicPaiementTier'));

                $nameBankPaiementValue = ($paiementDestination == "PATIENT")
                    ? strip_tags($this->input->post('name_bankPaiementPatient'))
                    : strip_tags($this->input->post('name_bankPaiementTier'));

                $ribUploadValue = $ribUpload;
            }

            /* TestQO */
            $tierNameForPayment = "";

            if ($this->input->post('paiement-destination') == "TIER") {
                if ($this->input->post("tier_beneficiary_category") === "personne") {
                    $tierNameForPayment = trim(
                        $this->input->post("tierFirstName") . " " . $this->input->post("tierName")
                    );
                } else {
                    $tierNameForPayment = $this->input->post("tierCompanyName");
                }
            }

            $uploadedLineProofs = array();

            foreach ((array) $this->input->post('depenses') as $cntLine => $expenseLine) {
                $uploadedLineProofs[$cntLine] = "";

                if (
                    isset($expenseLine['nature']) &&
                    (
                        intval($expenseLine['nature']) == 19 ||
                        intval($expenseLine['nature']) == 18
                    )
                ) {
                    // Cas véhicule : carte grise
                    $uploadedLineProofs[$cntLine] = $this->uploadExpenseFile(
                        $cntLine,
                        "carte_grise",
                        $filenamePJ . "_CG_" . $cntLine
                    );
                } else {
                    // Cas normal : justificatif simple
                    $uploadedLineProofs[$cntLine] = $this->uploadExpenseFile(
                        $cntLine,
                        "depenses_justificatif",
                        $filenamePJ . "_PJ_" . $cntLine
                    );
                }
            }

            foreach ($this->input->post('depenses') as $cnt => $expense) {

                /* fiche 104 */
                $idTypeVisite = isset($expense['type_visite']) && trim($expense['type_visite']) !== ''
                    ? intval($expense['type_visite'])
                    : null;

                if ($idTypeVisite !== null) {
                    $exists = $this->db
                        ->where('id', $idTypeVisite)
                        ->get('typedevisite')
                        ->row();

                    if (!$exists) {
                        $idTypeVisite = null;
                    }
                }
                /* fiche 104 */

                if (!empty($expense['dateplus'])) {
                    $dates = explode(',', $expense['dateplus']);
                    foreach ($dates as $date) {
                        //var_dump($demandeData);
                        $date = trim($date);
                        $con['returnType'] = 'single';
                        $con['conditions'] = array();
                        if (intval($datas_patients['idEtude']) == 183) {
                            $accompagnate = 0;
                            if (isset($expense['accompagnateur'])) {
                                $accompagnate = 1;
                            }
                            $con['conditions'] = array(
                                'idEtude' => intval($datas_patients['idEtude']),
                                'noCentre' => $datas_patients['noCentre'],
                                'noPatient' => $datas_patients['noPatient'],
                                'nature' => strip_tags($expense['nature']),
                                'date' => $date,
                                'cout' => floatval($expense['cout']),
                                'accompagnateur' => $accompagnate
                            );
                        } else {
                            $con['conditions'] = array(
                                'idEtude' => intval($datas_patients['idEtude']),
                                'noCentre' => $datas_patients['noCentre'],
                                'noPatient' => $datas_patients['noPatient'],
                                'nature' => strip_tags($expense['nature']),
                                'date' => $date,
                                'cout' => floatval($expense['cout'])
                            );
                        }
                        $nbrInsertion = 0;
                        $accompagnate1 = 0;
                        if (isset($expense['accompagnateur'])) {
                            $accompagnate1 = 1;
                        }

                        foreach ($expensestore as $key => $value) {
                            if (intval($datas_patients['idEtude']) == 183) {
                                $accompagnate2 = 0;
                                if (isset($value['accompagnateur'])) {
                                    $accompagnate2 = 1;
                                }
                                if ($accompagnate1 == $accompagnate2 && $value['nature'] == strip_tags($expense['nature']) && $value['date'] == $expense['date'] && $value['cout'] == floatval($expense['cout'])) {
                                    $nbrInsertion = $nbrInsertion + 1;
                                }
                            } else {
                                if ($value['nature'] == strip_tags($expense['nature']) && $value['date'] == $expense['date'] && $value['cout'] == floatval($expense['cout'])) {
                                    $nbrInsertion = $nbrInsertion + 1;
                                }
                            }
                        }
                        if ($nbrInsertion >= 2) {
                            $nbrDoublon++;
                            $nature = $this->nature->getById($expense['nature']);
                            $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                            $doublon .= trans('doublon_demande') . $codeEtude->code .
                                ", noCentre : " . $datas_patients['noCentre'] .
                                ", noPatient :" . $datas_patients['noPatient'] .
                                ", nature : " . trans($nature->code) .
                                ", date de visite  :" . $date .
                                " ,cout : " . strip_tags($expense['cout']) . "Euros.<br>";
                        } else {
                            $checkDoublon = array();
                            if (intval($datas_patients['idEtude']) == 183) {
                                $checkDoublon = $this->demande->getDoublonInsertionida205($con['conditions']);
                            } else {
                                $checkDoublon = $this->demande->getDoublonInsertion($con['conditions']);
                            }
                            if (count($checkDoublon) != 0) {
                                $nbrDoublon++;
                                $nature = $this->nature->getById($expense['nature']);
                                $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                                $doublon .= trans('doublon_demande') . $codeEtude->code .
                                    ", noCentre : " . $datas_patients['noCentre'] .
                                    ", noPatient :" . $datas_patients['noPatient'] .
                                    ", nature : " . trans($nature->code) .
                                    ", date de visite  :" . $date .
                                    " ,cout : " . strip_tags($expense['cout']) . "Euros.<br>";
                            } else {
                                $PjUpload = "";
                                if ((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur')))) {
                                    /* if ($expense['nature'] == 19 || $expense['nature'] == 18) {
                                        if (isset($_FILES["depenses"]["name"][$cnt]["carte_grise"]) && !empty($_FILES["depenses"]["name"][$cnt]["carte_grise"])) {
                                            $PjUpload = $this->input->post('nouveau_justificatif_grise-' . $cnt);
                                        }
                                    } else {
                                        if (isset($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"]) && !empty($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"])) {
                                            $PjUpload = $this->input->post('nouveau_justificatif-' . $cnt);
                                        }
                                    }
                                    if (!empty($pjUploadTotal) && $pjUploadTotal != "") {
                                        $PjUpload = $this->input->post('nouveau_justificatifTotal');
                                    } */
                                    if (isset($uploadedLineProofs[$cnt]) && $uploadedLineProofs[$cnt] != "") {
                                        $PjUpload = $uploadedLineProofs[$cnt];
                                    }

                                    if (!empty($pjUploadTotal) && $pjUploadTotal != "") {
                                        $PjUpload = $pjUploadTotal;
                                    }

                                    /* fiche 144 */
                                    if ($idTypeVisite !== null) {
                                        // Récupérer les informations du type de visite
                                        $typeVisiteInfo = $this->typedeVisite->getTypeVisiteWithCondition($idTypeVisite);
                                        if ($typeVisiteInfo) {
                                            $coutTypeVisite = $typeVisiteInfo->cout;
                                            $symboleTypeVisite = $typeVisiteInfo->symbole;

                                            // Vérification de la condition du type de visite
                                            if (isset($symboleTypeVisite)) {
                                                if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '>=') {
                                                    if (floatval($coutTypeVisite) > floatval(strip_tags($expense['cout']))) {
                                                        $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                    }
                                                } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '>') {
                                                    if (floatval($coutTypeVisite) >= floatval(strip_tags($expense['cout']))) {
                                                        $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                    }
                                                } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '<') {
                                                    if (floatval($coutTypeVisite) <= floatval(strip_tags($expense['cout']))) {
                                                        $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                    }
                                                } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '<=') {
                                                    if (floatval($coutTypeVisite) < floatval(strip_tags($expense['cout']))) {
                                                        $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                    }
                                                } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '≠') {
                                                    if (floatval($coutTypeVisite) == floatval(strip_tags($expense['cout']))) {
                                                        $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                    }
                                                } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == 'sans') {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est "sans"
                                                }
                                            }
                                        }
                                    } else {
                                        $parametragepj = $this->parametrageetude->getByNature($expense['nature'], $datas_patients['idEtude']);
                                        if ($parametragepj) {
                                            $coutParametrageEtude = $parametragepj[0]->cout;
                                            $symboleParametrageEtude = $parametragepj[0]->symbole;
                                            if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>=') {
                                                if (floatval($coutParametrageEtude) > floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;
                                                }
                                            } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>') {
                                                if (floatval($coutParametrageEtude) >= floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;
                                                }
                                            } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<') {
                                                if (floatval($coutParametrageEtude) <= floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;
                                                }
                                            } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<=') {
                                                if (floatval($coutParametrageEtude) < floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;
                                                }
                                            } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '≠') {
                                                if (floatval($coutParametrageEtude) == floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;
                                                }
                                            } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == 'sans') {
                                                $PjUpload = null;
                                            }
                                        }
                                        if ($this->input->post('nomP') != "") {
                                            $nom = strip_tags($this->input->post('nomP'));
                                        } else {
                                            $nom = strip_tags($this->input->post('nomPatient'));
                                        }
                                        if ($this->input->post('prenomP') != "") {
                                            $prenom = strip_tags($this->input->post('prenomP'));
                                        } else {
                                            $prenom = strip_tags($this->input->post('prenomPatient'));
                                        }

                                        $initiale = "";
                                        if ($prenom != "" && $nom != "") {
                                            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
                                        }
                                        $nomBenef = $nom;
                                        $prenomBenef = $prenom;
                                        $nbr_cv = '';
                                        if (isset($expense['nb_cv'])) {
                                            $nbr_cv = strip_tags($expense['nb_cv']);
                                        }
                                        if ($data['infoUser']['type_user'] == 'T' && $this->input->post('paiement-destination') == "PATIENT") {
                                            $nomBenef = $data['infoUser']['name'];
                                            $prenomBenef = $data['infoUser']['username'];
                                        }
                                        $demandeData[$champs_form_etape2] = $this->session->userdata('dataPatient');
                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                        $demandeData[$champs_form_etape2]['id_user'] = $this->session->userdata('userId');
                                        $demandeData[$champs_form_etape2]['nom'] = $nom;
                                        $demandeData[$champs_form_etape2]['prenom'] = $prenom;
                                        $demandeData[$champs_form_etape2]['initialesPatient'] = $initiale;
                                        $demandeData[$champs_form_etape2]['numero_cheque'] = strip_tags($expense['num_fact']);
                                        /* fiche 104 */
                                        if ($idTypeVisite !== null) {
                                            $demandeData[$champs_form_etape2]['idTypeVisite'] = $idTypeVisite;
                                        } else {
                                            $demandeData[$champs_form_etape2]['idTypeVisite'] = null;
                                        }
                                        /* fiche 104 */
                                        $demandeData[$champs_form_etape2]['nature'] = strip_tags($expense['nature']);
                                        $demandeData[$champs_form_etape2]['nb_cv'] = $nbr_cv;
                                        $demandeData[$champs_form_etape2]['lieu_depart'] = isset($expense['lieu_depart']) ? strip_tags($expense['lieu_depart']) : "";
                                        $demandeData[$champs_form_etape2]['lieu_arrivee'] = isset($expense['lieu_arrivee']) ? strip_tags($expense['lieu_arrivee']) : "";
                                        $demandeData[$champs_form_etape2]['carte_grise'] = "";
                                        $demandeData[$champs_form_etape2]['distance_trajet'] = strip_tags($expense['distance_trajet']);
                                        $demandeData[$champs_form_etape2]['date'] = $date;
                                        $demandeData[$champs_form_etape2]['cout'] = strip_tags($expense['cout']);
                                        $demandeData[$champs_form_etape2]['typePaiement'] = $this->session->userdata("typeUser") === "T" && strip_tags($this->input->post('paiement-destination')) === "PATIENT"
                                            ? "TIER" : strip_tags($this->input->post('paiement-destination'));
                                        $demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                        $beneficiary_category = $this->input->post('paiement-destination') === "PATIENT" ? $this->input->post("patient_beneficiary_category") : $this->input->post("tier_beneficiary_category");
                                        $demandeData[$champs_form_etape2]['beneficiary_category'] = $beneficiary_category;
                                        $payment_lastname = "";
                                        $payment_firstname = "";
                                        if ($beneficiary_category === "personne" && $this->input->post('paiement-destination') === "PATIENT") {
                                            $payment_lastname = $this->input->post('patientName');
                                            $payment_firstname = $this->input->post('patientFirstName');
                                        } elseif ($beneficiary_category === "personne" && $this->input->post('paiement-destination') === "TIER") {
                                            $payment_lastname = $this->input->post('tierName');
                                            $payment_firstname = $this->input->post('tierFirstName');
                                        } elseif ($beneficiary_category === "entreprise" && $this->input->post('paiement-destination') === "PATIENT") {
                                            $payment_lastname = $this->input->post('patientCompanyName');
                                        } elseif ($beneficiary_category === "entreprise" && $this->input->post('paiement-destination') === "TIER") {
                                            $payment_lastname = $this->input->post('tierCompanyName');
                                        }
                                        $demandeData[$champs_form_etape2]['payment_lastname'] = $payment_lastname;
                                        $demandeData[$champs_form_etape2]['payment_firstname'] = $payment_firstname;
                                        /* fiche 170 */ 
                                        //$demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                        $demandeData[$champs_form_etape2]['paymentMethod'] = $paymentMethodValue;
                                        $demandeData[$champs_form_etape2]['nomPaiement'] =
                                            ($this->input->post('paiement-destination') == "PATIENT")
                                                ? $prenomBenef . " " . $nomBenef
                                                : strip_tags($tierNameForPayment);
                                        $demandeData[$champs_form_etape2]['adressePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('adresse')) : strip_tags($this->input->post('adresseTier'));
                                        $demandeData[$champs_form_etape2]['emailPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                        $demandeData[$champs_form_etape2]['telephonePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('telephone')) : strip_tags($this->input->post('telephoneTier'));
                                        /* fiche 170 */ 
                                        //$demandeData[$champs_form_etape2]['statusRib'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('statusRibPatient')) : strip_tags($this->input->post('statusRibTier'));
                                        $demandeData[$champs_form_etape2]['statusRib'] = $statusRibValue;
                                        /* fiche 170 */ 
                                        //$demandeData[$champs_form_etape2]['ribPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ribPatient')) : strip_tags($this->input->post('ribTier'));
                                        //$demandeData[$champs_form_etape2]['idcodepays'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('id_code_pays')) : strip_tags($this->input->post('id_code_pays_tier'));
                                        $demandeData[$champs_form_etape2]['ribPaiement'] = $ribPaiementValue;
                                        $demandeData[$champs_form_etape2]['idcodepays'] = $idCodePaysValue;
                                        $demandeData[$champs_form_etape2]['justificatif'] = $PjUpload;
                                        /* fiche 170 */ 
                                        //$demandeData[$champs_form_etape2]['ribUpload'] = $ribUpload;
                                        $demandeData[$champs_form_etape2]['ribUpload'] = $ribUploadValue;
                                        $demandeData[$champs_form_etape2]['paysPatient'] = strip_tags($this->input->post('pays'));
                                        $demandeData[$champs_form_etape2]['villePatient'] = strip_tags($this->input->post('ville'));
                                        $demandeData[$champs_form_etape2]['zipPatient'] = strip_tags($this->input->post('zipcode'));
                                        $demandeData[$champs_form_etape2]['immeublePatient'] = strip_tags($this->input->post('immeuble'));
                                        $demandeData[$champs_form_etape2]['ruePatient'] = strip_tags($this->input->post('rue'));
                                        $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                        $demandeData[$champs_form_etape2]['paysTiers'] = strip_tags($this->input->post('pays-tier'));
                                        $demandeData[$champs_form_etape2]['villeTiers'] = strip_tags($this->input->post('ville-tier'));
                                        $demandeData[$champs_form_etape2]['zipTiers'] = strip_tags($this->input->post('zipcode-tier'));
                                        $demandeData[$champs_form_etape2]['immeubleTiers'] = (!empty($this->input->post('immeuble-tier'))) ? strip_tags($this->input->post('immeuble-tier')) : "";
                                        $demandeData[$champs_form_etape2]['rueTiers'] = strip_tags($this->input->post('rue-tier'));
                                        $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                        $demandeData[$champs_form_etape2]['id_patient'] = '0';
                                        $demandeData[$champs_form_etape2]['idDevise'] = $this->session->userdata('iddevise');
                                        $demandeData[$champs_form_etape2]['id_nb_cv'] = $nbr_cv;
                                        $demandeData[$champs_form_etape2]['paysPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('paysPaiementPatient')) : strip_tags($this->input->post('paysPaiementTier'));
                                        $demandeData[$champs_form_etape2]['villePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('villePaiementPatient')) : strip_tags($this->input->post('villePaiementTier'));
                                        $demandeData[$champs_form_etape2]['codepostalPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('codepostalPaiementPatient')) : strip_tags($this->input->post('codepostalPaiementTier'));
                                        $demandeData[$champs_form_etape2]['ruePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ruePaiementPatient')) : strip_tags($this->input->post('ruePaiementTier'));
                                        /* fiche 170 */ 
                                        //$demandeData[$champs_form_etape2]['bicPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                        //$demandeData[$champs_form_etape2]['name_bankPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                        $demandeData[$champs_form_etape2]['bicPaiement'] = $bicPaiementValue;
                                        $demandeData[$champs_form_etape2]['name_bankPaiement'] = $nameBankPaiementValue;

                                        $accompagnateur = 0;
                                        /* fiche 170 */ 
                                        //var_dump($expense['accompagnateur']);
                                        if (isset($expense['accompagnateur']) && $expense['accompagnateur'] == "true") {
                                            $accompagnateur = 1;
                                        }
                                        $demandeData[$champs_form_etape2]['accompagnateur']  = $accompagnateur;
                                    }
                                } else {
                                    $demandeDataError[$champs_form_etape2]['error'] = array('error' => $this->upload->display_errors());
                                    $cntError++;
                                }
                            }
                        }
                        $champs_form_etape2++;
                    }
                    $champs_form_etape2++;
                } else {
                    $date = trim($expense['date']);
                    $con['returnType'] = 'single';
                    $con['conditions'] = array();
                    if (intval($datas_patients['idEtude']) == 183) {
                        $accompagnate = 0;
                        if (isset($expense['accompagnateur'])) {
                            $accompagnate = 1;
                        }
                        $con['conditions'] = array(
                            'idEtude' => intval($datas_patients['idEtude']),
                            'noCentre' => $datas_patients['noCentre'],
                            'noPatient' => $datas_patients['noPatient'],
                            'nature' => strip_tags($expense['nature']),
                            'date' => $date,
                            'cout' => floatval($expense['cout']),
                            'accompagnateur' => $accompagnate
                        );
                    } else {
                        $con['conditions'] = array(
                            'idEtude' => intval($datas_patients['idEtude']),
                            'noCentre' => $datas_patients['noCentre'],
                            'noPatient' => $datas_patients['noPatient'],
                            'nature' => strip_tags($expense['nature']),
                            'date' => $date,
                            'cout' => floatval($expense['cout'])
                        );
                    }
                    $nbrInsertion = 0;
                    $accompagnate1 = 0;
                    if (isset($expense['accompagnateur'])) {
                        $accompagnate1 = 1;
                    }
                    foreach ($expensestore as $key => $value) {
                        if (intval($datas_patients['idEtude']) == 183) {
                            $accompagnate2 = 0;
                            if (isset($value['accompagnateur']) && $expense['accompagnateur'] == "true") {
                                $accompagnate2 = 1;
                            }
                            if ($accompagnate1 == $accompagnate2 && $value['nature'] == strip_tags($expense['nature']) && $value['date'] == $expense['date'] && $value['cout'] == floatval($expense['cout'])) {
                                $nbrInsertion = $nbrInsertion + 1;
                            }
                        } else {
                            if ($value['nature'] == strip_tags($expense['nature']) && $value['date'] == $expense['date'] && $value['cout'] == floatval($expense['cout'])) {
                                $nbrInsertion = $nbrInsertion + 1;
                            }
                        }
                    }
                    if ($nbrInsertion >= 2) {
                        $nbrDoublon++;
                        $nature = $this->nature->getById($expense['nature']);
                        $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                        $doublon .= trans('doublon_demande') . $codeEtude->code .
                            ", noCentre : " . $datas_patients['noCentre'] .
                            ", noPatient :" . $datas_patients['noPatient'] .
                            ", nature : " . trans($nature->code) .
                            ", date de visite  :" . $date .
                            " ,cout : " . strip_tags($expense['cout']) . "Euros.<br>";
                    } else {
                        $checkDoublon = array();
                        if (intval($datas_patients['idEtude']) == 183) {
                            $checkDoublon = $this->demande->getDoublonInsertionida205($con['conditions']);
                        } else {
                            $checkDoublon = $this->demande->getDoublonInsertion($con['conditions']);
                        }
                        if (count($checkDoublon) != 0) {
                            $nbrDoublon++;
                            $nature = $this->nature->getById($expense['nature']);
                            $codeEtude = $this->etude->getById($datas_patients['idEtude']);
                            $doublon .= trans('doublon_demande') . $codeEtude->code .
                                ", noCentre : " . $datas_patients['noCentre'] .
                                ", noPatient :" . $datas_patients['noPatient'] .
                                ", nature : " . trans($nature->code) .
                                ", date de visite  :" . $date .
                                " ,cout : " . strip_tags($expense['cout']) . "Euros.<br>";
                        } else {
                            $PjUpload = "";
                            if ((!empty($this->input->post('nomDemandeur'))) && (!empty($this->input->post('prenomDemandeur')))) {
                                /* if ($expense['nature'] == 19 || $expense['nature'] == 18) {
                                    if (isset($_FILES["depenses"]["name"][$cnt]["carte_grise"]) && !empty($_FILES["depenses"]["name"][$cnt]["carte_grise"])) {
                                        $PjUpload = $this->input->post('nouveau_justificatif_grise-' . $cnt);
                                    }
                                } else {
                                    if (isset($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"]) && !empty($_FILES["depenses"]["name"][$cnt]["depenses_justificatif"])) {
                                        $PjUpload = $this->input->post('nouveau_justificatif-' . $cnt);
                                    }
                                }
                                if (!empty($pjUploadTotal) && $pjUploadTotal != "") {
                                    $PjUpload = $this->input->post('nouveau_justificatifTotal');
                                } */
                               
                                if (isset($uploadedLineProofs[$cnt]) && $uploadedLineProofs[$cnt] != "") {
                                    $PjUpload = $uploadedLineProofs[$cnt];
                                }
                                if (!empty($pjUploadTotal) && $pjUploadTotal != "") {
                                    $PjUpload = $pjUploadTotal;
                                }

                                /* fiche 144 */
                                if ($idTypeVisite !== null) {
                                    // Récupérer les informations du type de visite
                                    $typeVisiteInfo = $this->typedeVisite->getTypeVisiteWithCondition($idTypeVisite);
                                    if ($typeVisiteInfo) {
                                        $coutTypeVisite = $typeVisiteInfo->cout;
                                        $symboleTypeVisite = $typeVisiteInfo->symbole;
                                        // Vérification de la condition du type de visite
                                        if (isset($symboleTypeVisite)) {
                                            if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '>=') {
                                                if (floatval($coutTypeVisite) > floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                }
                                            } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '>') {
                                                if (floatval($coutTypeVisite) >= floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                }
                                            } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '<') {
                                                if (floatval($coutTypeVisite) <= floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                }
                                            } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '<=') {
                                                if (floatval($coutTypeVisite) < floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                }
                                            } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == '≠') {
                                                if (floatval($coutTypeVisite) == floatval(strip_tags($expense['cout']))) {
                                                    $PjUpload = null;  // Annuler l'upload si la condition est remplie
                                                }
                                            } else if (isset($symboleTypeVisite) && ($symboleTypeVisite) == 'sans') {
                                                $PjUpload = null;  // Annuler l'upload si la condition est "sans"
                                            }
                                        }
                                    }
                                } else {
                                    $parametragepj = $this->parametrageetude->getByNature($expense['nature'], $datas_patients['idEtude']);
                                    if ($parametragepj) {
                                        $coutParametrageEtude = $parametragepj[0]->cout;
                                        $symboleParametrageEtude = $parametragepj[0]->symbole;
                                        if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>=') {
                                            if (floatval($coutParametrageEtude) > floatval(strip_tags($expense['cout']))) {
                                                $PjUpload = null;
                                            }
                                        } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '>') {
                                            if (floatval($coutParametrageEtude) >= floatval(strip_tags($expense['cout']))) {
                                                $PjUpload = null;
                                            }
                                        } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<') {
                                            if (floatval($coutParametrageEtude) <= floatval(strip_tags($expense['cout']))) {
                                                $PjUpload = null;
                                            }
                                        } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '<=') {
                                            if (floatval($coutParametrageEtude) < floatval(strip_tags($expense['cout']))) {
                                                $PjUpload = null;
                                            }
                                        } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == '≠') {
                                            if (floatval($coutParametrageEtude) == floatval(strip_tags($expense['cout']))) {
                                                $PjUpload = null;
                                            }
                                        } else if (isset($symboleParametrageEtude) && ($symboleParametrageEtude) == 'sans') {
                                            $PjUpload = null;
                                        }
                                    }
                                }



                                if ($this->input->post('nomP') != "") {
                                    $nom = strip_tags($this->input->post('nomP'));
                                } else {
                                    $nom = strip_tags($this->input->post('nomPatient'));
                                }
                                if ($this->input->post('prenomP') != "") {
                                    $prenom = strip_tags($this->input->post('prenomP'));
                                } else {
                                    $prenom = strip_tags($this->input->post('prenomPatient'));
                                }

                                $initiale = "";
                                if ($prenom != "" && $nom != "") {
                                    $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
                                }
                                $nomBenef = $nom;
                                $prenomBenef = $prenom;
                                $nbr_cv = '';
                                if (isset($expense['nb_cv'])) {
                                    $nbr_cv = strip_tags($expense['nb_cv']);
                                }
                                if ($data['infoUser']['type_user'] == 'T' && $this->input->post('paiement-destination') == "PATIENT") {
                                    $nomBenef = $data['infoUser']['name'];
                                    $prenomBenef = $data['infoUser']['username'];
                                }
                                $demandeData[$champs_form_etape2] = $this->session->userdata('dataPatient');
                                $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                $demandeData[$champs_form_etape2]['id_user'] = $this->session->userdata('userId');
                                $demandeData[$champs_form_etape2]['nom'] = $nom;
                                $demandeData[$champs_form_etape2]['prenom'] = $prenom;
                                $demandeData[$champs_form_etape2]['initialesPatient'] = $initiale;
                                $demandeData[$champs_form_etape2]['numero_cheque'] = strip_tags($expense['num_fact']);
                                /* fiche 104 */
                                $demandeData[$champs_form_etape2]['idTypeVisite'] = $idTypeVisite;
                                /* fiche 104 */
                                $demandeData[$champs_form_etape2]['nature'] = strip_tags($expense['nature']);
                                $demandeData[$champs_form_etape2]['nb_cv'] = $nbr_cv;
                                $demandeData[$champs_form_etape2]['lieu_depart'] = isset($expense['lieu_depart']) ? strip_tags($expense['lieu_depart']) : "";
                                $demandeData[$champs_form_etape2]['lieu_arrivee'] = isset($expense['lieu_arrivee']) ? strip_tags($expense['lieu_arrivee']) : "";
                                $demandeData[$champs_form_etape2]['carte_grise'] = "";
                                $demandeData[$champs_form_etape2]['distance_trajet'] = strip_tags($expense['distance_trajet']);
                                $demandeData[$champs_form_etape2]['date'] = $date;
                                $demandeData[$champs_form_etape2]['cout'] = strip_tags($expense['cout']);
                                $demandeData[$champs_form_etape2]['typePaiement'] = $this->session->userdata("typeUser") === "T" && strip_tags($this->input->post('paiement-destination')) === "PATIENT"
                                    ? "TIER" : strip_tags($this->input->post('paiement-destination'));
                                $demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                $beneficiary_category = $this->input->post('paiement-destination') === "PATIENT" ? $this->input->post("patient_beneficiary_category") : $this->input->post("tier_beneficiary_category");
                                $demandeData[$champs_form_etape2]['beneficiary_category'] = $beneficiary_category;
                                $payment_lastname = "";
                                $payment_firstname = "";
                                if ($beneficiary_category === "personne" && $this->input->post('paiement-destination') === "PATIENT") {
                                    $payment_lastname = $this->input->post('patientName');
                                    $payment_firstname = $this->input->post('patientFirstName');
                                } elseif ($beneficiary_category === "personne" && $this->input->post('paiement-destination') === "TIER") {
                                    $payment_lastname = $this->input->post('tierName');
                                    $payment_firstname = $this->input->post('tierFirstName');
                                } elseif ($beneficiary_category === "entreprise" && $this->input->post('paiement-destination') === "PATIENT") {
                                    $payment_lastname = $this->input->post('patientCompanyName');
                                } elseif ($beneficiary_category === "entreprise" && $this->input->post('paiement-destination') === "TIER") {
                                    $payment_lastname = $this->input->post('tierCompanyName');
                                }

                                $demandeData[$champs_form_etape2]['payment_lastname'] = $payment_lastname;
                                $demandeData[$champs_form_etape2]['payment_firstname'] = $payment_firstname;
                                /* fiche 170 */ 
                                //$demandeData[$champs_form_etape2]['paymentMethod'] = "RIB";
                                $demandeData[$champs_form_etape2]['paymentMethod'] = $paymentMethodValue;
                                $demandeData[$champs_form_etape2]['nomPaiement'] =
                                    ($this->input->post('paiement-destination') == "PATIENT")
                                        ? $prenomBenef . " " . $nomBenef
                                        : strip_tags($tierNameForPayment);
                                $demandeData[$champs_form_etape2]['adressePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('adresse')) : strip_tags($this->input->post('adresseTier'));
                                $demandeData[$champs_form_etape2]['emailPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                                $demandeData[$champs_form_etape2]['telephonePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('telephone')) : strip_tags($this->input->post('telephoneTier'));
                                /* fiche 170 */  
                                //$demandeData[$champs_form_etape2]['statusRib'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('statusRibPatient')) : strip_tags($this->input->post('statusRibTier'));
                                //$demandeData[$champs_form_etape2]['ribPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ribPatient')) : strip_tags($this->input->post('ribTier'));
                                //$demandeData[$champs_form_etape2]['idcodepays'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('id_code_pays')) : strip_tags($this->input->post('id_code_pays_tier'));
                                $demandeData[$champs_form_etape2]['statusRib'] = $statusRibValue;
                                $demandeData[$champs_form_etape2]['ribPaiement'] = $ribPaiementValue;
                                $demandeData[$champs_form_etape2]['idcodepays'] = $idCodePaysValue;
                                $demandeData[$champs_form_etape2]['justificatif'] = $PjUpload;
                                /* fiche 170 */ 
                                //$demandeData[$champs_form_etape2]['ribUpload'] = $ribUpload;
                                $demandeData[$champs_form_etape2]['ribUpload'] = $ribUploadValue;
                                $demandeData[$champs_form_etape2]['paysPatient'] = strip_tags($this->input->post('pays'));
                                $demandeData[$champs_form_etape2]['villePatient'] = strip_tags($this->input->post('ville'));
                                $demandeData[$champs_form_etape2]['zipPatient'] = strip_tags($this->input->post('zipcode'));
                                $demandeData[$champs_form_etape2]['immeublePatient'] = strip_tags($this->input->post('immeuble'));
                                $demandeData[$champs_form_etape2]['ruePatient'] = strip_tags($this->input->post('rue'));
                                $demandeData[$champs_form_etape2]['adressePatient'] = strip_tags($this->input->post('adresse'));
                                $demandeData[$champs_form_etape2]['paysTiers'] = strip_tags($this->input->post('pays-tier'));
                                $demandeData[$champs_form_etape2]['villeTiers'] = strip_tags($this->input->post('ville-tier'));
                                $demandeData[$champs_form_etape2]['zipTiers'] = strip_tags($this->input->post('zipcode-tier'));
                                $demandeData[$champs_form_etape2]['immeubleTiers'] = (!empty($this->input->post('immeuble-tier'))) ? strip_tags($this->input->post('immeuble-tier')) : "";
                                $demandeData[$champs_form_etape2]['rueTiers'] = strip_tags($this->input->post('rue-tier'));
                                $demandeData[$champs_form_etape2]['adresseTier'] = strip_tags($this->input->post('adresseTier'));
                                $demandeData[$champs_form_etape2]['id_patient'] = '0';
                                $demandeData[$champs_form_etape2]['idDevise'] = $this->session->userdata('iddevise');
                                $demandeData[$champs_form_etape2]['id_nb_cv'] = $nbr_cv;
                                $demandeData[$champs_form_etape2]['paysPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('paysPaiementPatient')) : strip_tags($this->input->post('paysPaiementTier'));
                                $demandeData[$champs_form_etape2]['villePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('villePaiementPatient')) : strip_tags($this->input->post('villePaiementTier'));
                                $demandeData[$champs_form_etape2]['codepostalPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('codepostalPaiementPatient')) : strip_tags($this->input->post('codepostalPaiementTier'));
                                $demandeData[$champs_form_etape2]['ruePaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('ruePaiementPatient')) : strip_tags($this->input->post('ruePaiementTier'));
                                /* fiche 170 */ 
                                //$demandeData[$champs_form_etape2]['bicPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                //$demandeData[$champs_form_etape2]['name_bankPaiement'] = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                $demandeData[$champs_form_etape2]['bicPaiement'] = $bicPaiementValue;
                                $demandeData[$champs_form_etape2]['name_bankPaiement'] = $nameBankPaiementValue;
                                $accompagnateur = 0;
                                /* fiche 170 */ 
                                //var_dump($expense['accompagnateur']);
                                if (isset($expense['accompagnateur']) && $expense['accompagnateur'] == "true") {
                                    $accompagnateur = 1;
                                }
                                $demandeData[$champs_form_etape2]['accompagnateur']  = $accompagnateur;
                            } else {
                                $demandeDataError[$champs_form_etape2]['error'] = array('error' => $this->upload->display_errors());
                                $cntError++;
                            }
                        }
                    }
                    $champs_form_etape2++;
                }
            }

            if ($cntError > 0) {
                $this->session->set_userdata('error_msg_data', $demandeDataError);

                echo $this->response()
                    ->setStatusCode(400)
                    ->setJSON([
                        "success" => false,
                        "message" => $demandeDataError
                    ])->send();

                exit;
            } else {
                $insert = false;
                if ($doublon != "") {

                    $doublon = trans('confirm_msg_after_new_request10') . $doublon;
                }
                $status_msg = array('msg' => $doublon);
                $this->session->set_flashdata('status_msg', $status_msg);

                if ($demandeData != null) {
                    $insert = $this->demande->insertBatch($demandeData);
                        if (!$insert) {
                            log_message('error', 'INSERT DEMANDE ERROR: ' . print_r($this->db->error(), true));
                            log_message('error', 'DEMANDE DATA: ' . print_r($demandeData, true));

                            echo $this->response()
                                ->setStatusCode(500)
                                ->setJSON([
                                    "success" => false,
                                    "message" => "Erreur insertion demande",
                                    "db_error" => $this->db->error()
                                ])->send();

                            exit;
                        }
                }

                if ($insert) {
                    //insert Patient du centre d'investifgation
                    $ribLast = "";
                    //TIER A CONSERVER
                    /* fiche 170 */ 
                    if (!$ribHiddenByNature && $this->input->post('paiement-destination') == "PATIENT") {
                        if ($this->input->post('statusRibPatient') == "new_rib") {
                            $ribLast =  strip_tags($this->input->post('ribPatient'));

                            if ($data['infoUser']['type_user'] == 'P' || $data['infoUser']['type_user'] == 'T') {
                                $name_bank = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('name_bankPaiementPatient')) : strip_tags($this->input->post('name_bankPaiementTier'));
                                $bicLast = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('bicPaiementPatient')) : strip_tags($this->input->post('bicPaiementTier'));
                                /* fiche 145 */ 
                                $codepaysLast = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('id_code_pays')) : strip_tags($this->input->post('id_code_pays_tier'));

                                $dataUser = array(
                                    'id' => $this->session->userdata('userId'),
                                    'ribPaiementLast' => $ribLast,
                                    'bicPaiementLast' => $bicLast,
                                    'ribUploadLast' => $ribUpload,
                                    'name_bankPaiementLast' => $name_bank,
                                    /* fiche 145  */ 
                                    'idcodepaysLast' => $codepaysLast,
                                );
                                $this->user->updateLast($dataUser, $dataUser['id']);
                            }
                        }
                        // PATIENT A CONVERSER
                        if ($datas_patients['id_patient'] == 0) {
                            $dataPatient = array(
                                'id_centreInvestigation' => $this->session->userdata('userId'),
                                'id_user' => 0,
                                'noPatient' => $datas_patients['noPatient'],
                                'email' => strip_tags($this->input->post('email')),
                                'nom' => $nom,
                                'prenom' => $prenom,
                                'ribFirst' => strip_tags($this->input->post('ribPatient')),
                                'ribLast' => strip_tags($this->input->post('ribPatient')),
                                //'justificatif' => $ribUpload,
                                'adresse' => strip_tags($this->input->post('adresse')),
                                'tel' => strip_tags($this->input->post('telephone')),
                                'idEtude' => $datas_patients['idEtude'],
                                'paysPaiement' => strip_tags($this->input->post('paysPaiementPatient')),
                                'villePaiement' => strip_tags($this->input->post('villePaiementPatient')),
                                'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementPatient')),
                                'ruePaiement' => strip_tags($this->input->post('ruePaiementPatient')),
                                'bicPaiementFirst' => strip_tags($this->input->post('bicPaiementPatient')),
                                'bicPaiementLast' => strip_tags($this->input->post('bicPaiementPatient')),
                                'name_bankPaiementFirst' => strip_tags($this->input->post('name_bankPaiementPatient')),
                                'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementPatient')),
                                'lastRibupload' => $ribUpload,
                                'firstRibupload' => $ribUpload,
                                /* fiche 145 */ 
                                'idcodepaysFirst' => strip_tags($this->input->post('id_code_pays')),
                                'idcodepaysLast' => strip_tags($this->input->post('id_code_pays')),
                            );

                            if ($data['infoUser']['type_user'] == 'C') {
                                $this->patient->insert($dataPatient);
                            }
                        } else {

                            $dataPatient = array(
                                'id_centreInvestigation' => $this->session->userdata('userId'),
                                'id_user' => 0,
                                'noPatient' => $datas_patients['noPatient'],
                                'email' => strip_tags($this->input->post('email')),
                                'nom' => $nom,
                                'prenom' => $prenom,
                                'ribLast' => strip_tags($this->input->post('ribPatient')),
                                'adresse' => strip_tags($this->input->post('adresse')),
                                'tel' => strip_tags($this->input->post('telephone')),
                                'idEtude' => $datas_patients['idEtude'],
                                'paysPaiement' => strip_tags($this->input->post('paysPaiementPatient')),
                                'villePaiement' => strip_tags($this->input->post('villePaiementPatient')),
                                'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementPatient')),
                                'ruePaiement' => strip_tags($this->input->post('ruePaiementPatient')),
                                'bicPaiementLast' => strip_tags($this->input->post('bicPaiementPatient')),
                                'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementPatient')),
                                'lastRibupload' => $ribUpload,
                                /* fiche 145 */ 
                                'idcodepaysLast' => strip_tags($this->input->post('id_code_pays')),

                            );
                            if ($data['infoUser']['type_user'] == 'C') {
                                $this->patient->updatepatient($dataPatient, $datas_patients['id_patient']);
                            }
                        }
                    }
                    //TIER A CONSERVER
                    /* fiche 170 */ 
                    if (!$ribHiddenByNature && $this->input->post('paiement-destination') == "TIER") {
                        $tier_name = $this->input->post("tier_beneficiary_category") === "personne"
                            ? $this->input->post("tierFirstName") . " " . $this->input->post("tierName")
                            : $this->input->post("tierCompanyName");
                        $dataTier = array(
                            'id_centreInvestigation' => $this->session->userdata('userId'),
                            'email' => strip_tags($this->input->post('emailTier')),
                            'nom' => $tier_name,
                            'ribLast' => strip_tags($this->input->post('ribTier')),
                            'adresse' => strip_tags($this->input->post('adresseTier')),
                            'tel' => strip_tags($this->input->post('telephoneTier')),
                            'paysPaiement' => strip_tags($this->input->post('paysPaiementTier')),
                            'villePaiement' => strip_tags($this->input->post('villePaiementTier')),
                            'codepostalPaiement' => strip_tags($this->input->post('codepostalPaiementTier')),
                            'ruePaiement' => strip_tags($this->input->post('ruePaiementTier')),
                            'bicPaiementLast' => strip_tags($this->input->post('bicPaiementTier')),
                            'name_bankPaiementLast' => strip_tags($this->input->post('name_bankPaiementTier')),
                            'lastRibupload' => $ribUpload,
                            /* fiche 145 */ 
                            'idcodepaysLast' => strip_tags($this->input->post('id_code_pays_tier')),
                        );
                        //recupere l'id du tier sur lalist box 
                        if ($this->input->post('selectTier') == "0") {
                            $dataTier["ribFirst"] = strip_tags($this->input->post('ribTier'));
                            $dataTier["firstRibupload"] = $ribUpload;
                            $dataTier["bicPaiementFirst"] = strip_tags($this->input->post('bicPaiementTier'));
                            $dataTier["name_bankPaiementFirst"] = strip_tags($this->input->post('name_bankPaiementTier'));
                            /* fiche 145 */ 
                            $dataTier["idcodepaysFirst"] = strip_tags($this->input->post('id_code_pays_tier'));
                            if ($data['infoUser']['type_user'] == 'C') {
                                $this->tier->insert($dataTier);
                            }
                        } else {
                            if ($data['infoUser']['type_user'] == 'C') {
                                $this->tier->updateTier($dataTier, $this->input->post('nomTier'));
                            }
                        }
                    }
                    // Ajouter la liaison du centre d'investigation et num centre , etude
                    $dataCentreInvest = array(
                        'idCentreInvest' => $this->session->userdata('userId'),
                        'noCentre' =>  $datas_patients['noCentre'],
                        'idEtude' => $datas_patients['idEtude']

                    );
                    $con['returnType'] = 'single';
                    $con['conditions'] = array(
                        'idCentreInvest' => $this->session->userdata('userId'),
                        'noCentre' =>  $datas_patients['noCentre'],
                        'idEtude' => $datas_patients['idEtude']

                    );
                    if ($data['infoUser']['type_user'] == 'C') {
                        $checkCI = $this->cinvestigation->getDoublon($con);

                        if (!$checkCI) {
                            $this->cinvestigation->insert($dataCentreInvest);
                        }
                    }

                    $emailbenef = ($this->input->post('paiement-destination') == "PATIENT") ? strip_tags($this->input->post('email')) : strip_tags($this->input->post('emailTier'));
                    $firstname_recipient = $prenom;
                    $name_payment = ($this->input->post('paiement-destination') == "PATIENT") ? $prenom . " " . $nom : strip_tags($tierNameForPayment);

                    $emaildmd = $data['infoUser']['email'];

                    $htmlSuccessMsg = trans('confirm_msg_after_new_request1');

                    $request_msg = "";
                    $this->mail_new_demande($emaildmd, $emailbenef, $firstname_recipient, $name_payment, $demandeData);
                    $request_msg .= $htmlSuccessMsg . trans('confirm_msg_after_new_request2');
                    $this->session->set_userdata('success_msg', stripslashes($request_msg));

                    echo $this->response()
                        ->setJSON([
                            'success' => true,
                            'message' => stripslashes($request_msg)
                        ])->send();
                    exit;
                } else { // insert
                    $request_msg = "";
                    if ($demandeData != null) {
                        $this->session->set_userdata('success_msg', trans('confirm_msg_after_new_request11'));
                    } elseif ($doublon != "") {
                        if (count($demandeData) == 0 && count($demandeData) != $nbrDoublon) {
                            $this->session->set_userdata('success_msg', '');
                        }
                    }
                    echo $this->response()
                        ->setJSON([
                            'success' => true,
                            'message' => trans('confirm_msg_after_new_request11')
                        ])->send();
                    exit;
                }
            }
        } else {
            $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
            $data["etudes"] = $this->etude->getEtudeDeviseById($datas_patientetudes['idEtude']);

            /* fiche 145 */ 
            //$data["listeSymbole"] = $this->etude->getListeSymbole();
            //var_dump($data["listeSymbole"]);die();
            $data["codepays"] = $this->code_Pays->getAllCode();
            $data["paysConditions"] = [];
            foreach ($data["codepays"] as $pays) {
                $data["paysConditions"][$pays['id']] = [
                    'nombre_BIC' => $pays['nombre_BIC'],
                    'nombre_RIB' => $pays['nombre_RIB'],
                    'nombre_Tel' => $pays['nombre_Tel'],
                    'symbole_RIB' => $pays['symbole_RIB']
                ];
            }
            $data["listeSymbole"] = $this->code_Pays->getsymboleCode();

            //var_dump($data["listeSymbole"]);die();
            if ($this->session->userdata('iddevise') == 1) {
                // recuperer la valeur de la  session contenant le cout fixe du VP by Elia 25/08/2021
                if ($datas_patientetudes['cout_kmVP'] > 0) {

                    $this->load->view('patients/formulaireDevise', $data);
                } else {
                    $this->load->view('patients/formulaire', $data);
                }
            } else {
                $this->load->view('patients/formulaireDevise', $data);
            }
        }
    }

    /**
     * valide le formulaire étape 2
     * @author Mahery
     */
    private function validateForm(): bool
    {
        $expenses = $this->input->post('depenses');
        $line = 1;
        $personal_vehicle_ids = ["18", "19"];
        $require_attachment_per_expense = true;
        /* if ($this->input->post('nouveau_justificatifTotal') !== "") {
            $require_attachment_per_expense = false;
            $this->form_validation->set_rules(
                "nouveau_justificatifTotal",
                "Justificatif total",
                "required",
                [
                    "required" => trans("error-champ-vide")
                ]
            );
        } */
        $hasJustificatifTotalHidden = trim((string) $this->input->post('nouveau_justificatifTotal')) !== "";
        $hasJustificatifTotalFile = !empty($_FILES["justificatifTotal"]["name"]);

        $require_attachment_per_expense = !($hasJustificatifTotalHidden || $hasJustificatifTotalFile);
        $expenses_files = isset($_FILES["depenses"])
            ? array_map(function ($filename) {
                return array_key_first($filename);
            }, $_FILES["depenses"]['name'])
            : [];
        $datas_patientetudes = $this->session->userdata('dataPatientEtude');
        $etude = $this->etude->getEtudeDeviseById($datas_patientetudes['idEtude']);
        foreach ($expenses as $key => $expense) {
            $is_personal_vehicle = in_array($expense['nature'], $personal_vehicle_ids);
            $this->form_validation->set_rules(
                "depenses[$key][nature]",
                "Nature",
                "required",
                [
                    "required" => trans("error-champ-vide")
                ]
            );
            $this->form_validation->set_rules(
                "depenses[$key][cout]",
                "Cout",
                "required|greater_than[0]",
                [
                    "required" => trans("error-champ-vide"),
                    "greater_than" => trans("cost_greater_than_0")
                ]
            );

            if ($is_personal_vehicle) {

                if ($this->session->userdata('iddevise') == 1 && ($datas_patientetudes['cout_kmVP'] <= 0 || $datas_patientetudes['cout_kmVP'] == null || $datas_patientetudes['cout_kmVP'] == "")) {
                    $this->form_validation->set_rules(
                        "depenses[$key][nb_cv]",
                        "Nombre de CV",
                        "required",
                        [
                            "required" => trans("error-champ-vide")
                        ]
                    );
                }
                $this->form_validation->set_rules(
                    "depenses[$key][lieu_depart]",
                    "Lieu de départ",
                    "required",
                    [
                        "required" => trans("error-champ-vide")
                    ]
                );
                $this->form_validation->set_rules(
                    "depenses[$key][lieu_arrivee]",
                    "Lieu d'arrivée",
                    "required",
                    [
                        "required" => trans("error-champ-vide")
                    ]
                );
                $this->form_validation->set_rules(
                    "depenses[$key][distance_trajet]",
                    "Distance",
                    "required",
                    [
                        "required" => trans("error-champ-vide")
                    ]
                );

                if (!isset($expenses_files[$line]) || $expenses_files[$line] !== "carte_grise") {
                    $_POST["depenses"][$key]["carte_grise"] = "";
                } else {
                    $_POST["depenses"][$key]["carte_grise"] = $expenses_files[$line];
                }

                if ($require_attachment_per_expense && $expenses[$key]["attachment-required"] == 1) {
                    $this->form_validation->set_rules(
                        "depenses[$key][carte_grise]",
                        "Carte grise",
                        "required",
                        [
                            "required" => trans("error-champ-vide")
                        ]
                    );
                }
            }

            
            
                $natureId = isset($expense['nature']) ? intval($expense['nature']) : 0;
                $typeVisiteId = isset($expense['type_visite']) ? trim($expense['type_visite']) : '';

                if ($natureId > 0) {
                    $nature = $this->db
                        ->where('id', $natureId)
                        ->get('nature')
                        ->row();

                    $useTypeVisite = 0;

                    if ($nature) {
                        if (isset($nature->useTypeVisite)) {
                            $useTypeVisite = intval($nature->useTypeVisite);
                        } elseif (isset($nature->use_type_visite)) {
                            $useTypeVisite = intval($nature->use_type_visite);
                        } elseif (isset($nature->use_typeVisite)) {
                            $useTypeVisite = intval($nature->use_typeVisite);
                        }
                    }

                    if ($useTypeVisite === 1) {
                        if (!isset($_POST['depenses'][$key]['type_visite'])) {
                            $_POST['depenses'][$key]['type_visite'] = '';
                        }

                        $this->form_validation->set_rules(
                            "depenses[$key][type_visite]",
                            trans('type_visite'),
                            'required',
                            [
                                'required' => trans("error-champ-vide")
                            ]
                        );
                    }
                }
            

            // justificatif simple par ligne
            if ($is_personal_vehicle) {
                $line++;
                continue;
            }
            if (
                !isset($expenses_files[$line])
                || $expenses_files[$line] != "depenses_justificatif"
            ) {
                $_POST["depenses"][$key]["depenses_justificatif"] = "";
            } else {
                $_POST["depenses"][$key]["depenses_justificatif"] = $expenses_files[$line];
            }

            // si le justificatif est requis
            if ($require_attachment_per_expense && $expenses[$key]["attachment-required"] == 1) {
                $this->form_validation->set_rules(
                    "depenses[$key][depenses_justificatif]",
                    "Justificatif",
                    "required",
                    [
                        "required" => trans("error-champ-vide")
                    ]
                );
            }

            $line++;
        }

        if (!isset($_FILES["ribToDropboxPatient"]) && !isset($_FILES['ribToDropboxTier'])) {
            $_POST["nouveau-ribUpload"] = "";
        }

        // if ($this->input->post("paiement-destination") === "TIER") {
        //     if ($this->input->post("statusRibTier") === "new_rib") {
        //         $this->form_validation->set_rules(
        //             "nouveau-ribUpload",
        //             "Fichier rib",
        //             "required",
        //             [
        //                 "required" => trans("error-champ-vide")
        //             ]
        //         );
        //     }
        // } else {
        //     if ($this->input->post("statusRibPatient") === "new_rib") {
        //         $this->form_validation->set_rules(
        //             "nouveau-ribUpload",
        //             "Fichier rib",
        //             "required",
        //             [
        //                 "required" => trans("error-champ-vide")
        //             ]
        //         );
        //     }
        // } KO 170 durant QO 030
        return $this->form_validation->run();
    }

    /**
     *  Retour vers la page precedent
     *  @author Elia
     *  @version 1.1.3
     */
    public function cancel()
    {
        $this->session->unset_userdata('isPatientLoggedIn');
        $this->session->unset_userdata('patientId');
        $this->session->sess_destroy();
        redirect('home');
    }

    /**
     *  Ajout de ligne
     *  @param number $cnt : identification
     *  @author Elia
     *  @version 1.1.3
     */
    public function addrow($cnt = 0)
    {
        if ($this->session->userdata('isPatientLoggedIn')) { //test session user by Bruce 29112021
            $data = array();
            $data["visite"] = $this->visite->getAllVisites();
            $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
            $data['cnt'] = $cnt;
            // recuperation  de la session contenant la valeur du cot fixe VP by ELia 25/8/21
            $datas_patientetudes = $this->session->userdata('dataPatientEtude');

            $data['etude'] = $this->etude->getEtudeDetails($datas_patientetudes['idEtude']);
            $data['natures'] = $this->etude->getNaturesForEtude($datas_patientetudes['idEtude']);


            $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
            $data["etudes"] = $this->etude->getById($datas_patientetudes['idEtude']);
            /* fiche 145 */ 
            $data["codepays"] = $this->code_Pays->getAllCode();
            //var_dump($data["codepays"]);die;

            if ($this->session->userdata('iddevise') == 1) {
                // recuperation  de la session contenant la valeur du cot fixe VP by ELia 25/8/21
                if ($datas_patientetudes['cout_kmVP'] > 0) {

                    $this->load->view('patients/rowDevise', $data);
                } else {
                    $this->load->view('patients/row', $data);
                }
            } else {
                $this->load->view('patients/rowDevise', $data);
            }
        }
    }

    /**
     *  Confirmation
     *  @author Elia
     *  @version 1.1.3
     */
    public function confirmation()
    {
        $data = array();

        $this->load->view('patients/confirmation', $data);
    }
    /**
     *  Notification
     *  @author Elia
     *  @version 1.1.3
     */
    public function notification()
    {
        $data = array();

        $this->load->view('patients/notification', $data);
    }

    /**
     *  numeric_dash
     *  @param number $str : identification
     *  @author Elia
     *  @version 1.1.3
     */
    public function numeric_dash($str)
    {
        if (! preg_match("/^([-0-9])+$/i", $str)) {
            $this->form_validation->set_message('numeric_dash', trans('error_msg_numeric_dash'));
            return FALSE;
        } else {
            return TRUE;
        }
    }

    /**
     *  Email recu apres enregistre de demande
     *  @param number $emaildemandeur,$emailBeneficiare, $firstname_recipient, $name_payment, $demandeData : identification
     *  @author Elia
     *  @version 1.1.3
     */
    public function mail_new_demande($emaildemandeur, $emailBeneficiare, $firstname_recipient, $name_payment, $demandeData)
    {


        $message =  str_replace("%s", $name_payment, trans('confirm_mail_after_new_request'));

        $message .= "\r\n";

        $i = 1;

        foreach ($demandeData as $key => $row) {
            $nature = $this->nature->getById($row["nature"]);

            //faniry 033 $message .= utf8_encode(trans('mnum_application')).$i;
            $message .= trans('mnum_application') . $i;
            $message .= "\r\n";
            //faniry 033 $message .= utf8_encode(trans('mnature')).trans($nature->code);
            $message .= trans('mnature') . trans($nature->code);
            $message .= "\r\n";
            //faniry 033 $message .= utf8_encode(trans('mdate_visit')). $row["date"];
            $message .= trans('mdate_visit') . $row["date"];
            $message .= "\r\n";
            $message .= trans('mamount') . $row["cout"] . $this->session->userdata('devise');;
            $message .= "\r\n";
            $message .= "\r\n";

            $i++;
        }

        //faniry 033 $message .= utf8_encode(trans('more_info'));
        $message .= trans('more_info');
        $message .= "\r\n";
        $lien_confirm = "https://pharmaspecific.com/reclamation-remboursement-de-frais";
        $message .= html_entity_decode($lien_confirm, ENT_HTML5);
        $message .= "\r\n";
        //faniry 033 $message .= utf8_encode("Pharmaspecific");
        $message .= "Pharmaspecific";
        $message .= "\r\n";
        //faniry 033 $message .= utf8_encode(trans('patient_fee'));
        $message .= trans('patient_fee');
        $message .= "\r\n";
        //faniry 033 $message .= utf8_encode("Parc Descartes Nobel, 23 rue Nobel");
        $message .= "Parc Descartes Nobel, 23 rue Nobel";
        $message .= "\r\n";
        //faniry 033 $message .= utf8_encode("77420 Champs-sur-Marne");
        $message .= "77420 Champs-sur-Marne";
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= trans('mail_inscription4');

        //SMTP & mail configuration
        $this->load->library('email');

        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.ionos.fr',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@pharmaspecific.com',
            'smtp_pass' => 'Noreply321!',
            'mailtype'  => 'text',
            'charset'   => 'utf-8',
            'wordwrap' => 'TRUE',
            'wrapchars' => 100,
            'send_multipart' => 'TRUE',
            'header' => 'Content-type:text/html',
        );

        $this->email->initialize($config);
        $this->email->set_newline("\r\n");




        /* Set email content and send */
        $this->email->from($this->config->item('from_email'), 'Pharmaspecific'); //from('contact@pharmaspecific.fr', 'Pharmaspecific');
        $this->email->cc($emaildemandeur);
        $this->email->to($emailBeneficiare);


        $this->email->subject(trans('mail_subject'));
        $this->email->message($message);
        $envoieMail = true;
        if (!$this->email->send()) {
            $envoieMail = false;
        }
        //var_dump($this->email->error());
        $this->email->clear();
        return $envoieMail;
    }

    /**
     *  calcule distance entre 2 ville
     *  @author Elia
     *  @version 1.1.3
     */
    public function distanceBetweenTwoCity()
    {
        $lat1 = $this->input->post('lat1');
        $lon1 = $this->input->post('lon1');
        $lat2 = $this->input->post('lat2');
        $lon2 = $this->input->post('lon2');
        $urlDistance    = "https://maps.googleapis.com/maps/api/distancematrix/json?units=metric&origins=" . $lat1 . "," . $lon1 . "&destinations=" . $lat2 . "," . $lon2 . "&key=AIzaSyDeBSy56GXICtySkpQiFHWKPB3zT-1FRU8&mode=driving&avoid=tolls|ferries|indoor";
        $resDist        = file_get_contents($urlDistance);
        //var_dump(json_decode($resDist));
        echo json_encode(array('resu' => $resDist));
    }
    //insertion RIB  ajouter by Bruce 25022022

    /**
     *  Insertion de fichier
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFile()
    {
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom = "";
        $prenom = "";
        if ($this->input->post('nomP') != "") {
            $nom = strip_tags($this->input->post('nomP'));
        } else {
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != "") {
            $prenom = strip_tags($this->input->post('prenomP'));
        } else {
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");
        // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
        // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );

        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_rib');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenameRib .= "." . $file_extension;

            $target_file = $target_dir . $filenameRib;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenameRib;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }
    //Insertion RIB ajouter by Bruce 25022022
    /**
     *  Insertion de RIB dans l'inscription
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertRIBInscription()
    {
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom = "";
        $prenom = "";
        $codeEtude = "";
        $replace = array('e', 'e', 'e', 'a', 'o', 'c', '_', 'AE', 'N', 'OE', 'A', 'C');
        $search = array('é', 'è', 'ê', 'à', 'ö', 'ç', ' ', 'Æ', 'Ñ', 'Œ', 'Å', 'Ç');
        if ($this->input->post('nom_patient') != "") {
            $nom = strip_tags($this->input->post('nom_patient'));
            $nom = str_replace($search, $replace, $nom);
        }
        if ($this->input->post('prenom_patient') != "") {
            $prenom = strip_tags($this->input->post('prenom_patient'));
            $prenom = str_replace($search, $replace, $prenom);
        }
        if ($this->input->post('codeEtude') != "") {
            $codeEtude = strip_tags($this->input->post('codeEtude'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_" . $codeEtude . "_" . $nom . "_" . $prenom . "_" . $initiale . "_" . date("Ymdhis");
        // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
        // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );
        //echo $this->input->post('nomP');
        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_rib');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenameRib .= "." . $file_extension;

            $target_file = $target_dir . $filenameRib;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenameRib;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }
    //Insertion RIB quand demande modifier par patient ajouter by Bruce 25022022
    /**
     *  Insertion de fichier rejeter
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFileRejeter()
    {
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom = "";
        $prenom = "";
        if ($this->input->post('nomP') != "") {
            $nom = strip_tags($this->input->post('nomP'));
        } else {
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != "") {
            $prenom = strip_tags($this->input->post('prenomP'));
        } else {
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        $filenameRib = "RIB_" . $dataEtudes->code . "_" . $this->input->post('noCentre') . "_" . $initiale . "_" . $this->input->post('no_patient') . "_" . date("Ymdhis");
        // $filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
        // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );
        //echo $this->input->post('nomP');
        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_rib');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenameRib .= "." . $file_extension;

            $target_file = $target_dir . $filenameRib;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenameRib;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }
    
    //insertion PJ ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatif()
    {
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom = "";
        $prenom = "";
        if ($this->input->post('nomP') != "") {
            $nom = strip_tags($this->input->post('nomP'));
        } else {
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != "") {
            $prenom = strip_tags($this->input->post('prenomP'));
        } else {
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        $filenamePJ = "PJ_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");
        // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );
        //echo $this->input->post('nomP');
        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_justificatif');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenamePJ .= "." . $file_extension;

            $target_file = $target_dir . $filenamePJ;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenamePJ;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }
    
    //Insertion PJ quand demande modifier par patient ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif Rejeter
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatifRejeter()
    {
        // $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById(intval($this->input->post('idEtude')));
        $nom = "";
        $prenom = "";
        if ($this->input->post('nomP') != "") {
            $nom = strip_tags($this->input->post('nomP'));
        } else {
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != "") {
            $prenom = strip_tags($this->input->post('prenomP'));
        } else {
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        $filenamePJ = "PJ_" . $dataEtudes->code . "_" . $this->input->post('noCentre') . "_" . $initiale . "_" . $this->input->post('no_patient') . "_" . date("Ymdhis");
        // $filenamePjTotal="PJT_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );
        //echo $this->input->post('nomP');
        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_justificatif');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenamePJ .= "." . $file_extension;

            $target_file = $target_dir . $filenamePJ;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenamePJ;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }
    
    //insertion PJ total ajouter by Bruce 25022022
    /**
     *  Insertion de fichier de justificatif Total
     *  @author Elia
     *  @version 1.1.3
     */
    public function insertFilejustificatifTotal()
    {
        set_time_limit(0);
        ini_set('memory_limit', '4000M');
        ini_set('post_max_size', '64M');
        ini_set('upload_max_filesize', '64M');
        $datas_patients = $this->session->userdata('dataPatient');
        $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
        $nom = "";
        $prenom = "";
        if ($this->input->post('nomP') != "") {
            $nom = strip_tags($this->input->post('nomP'));
        } else {
            $nom = strip_tags($this->input->post('nomPatient'));
        }
        if ($this->input->post('prenomP') != "") {
            $prenom = strip_tags($this->input->post('prenomP'));
        } else {
            $prenom = strip_tags($this->input->post('prenomPatient'));
        }

        $initiale = "";
        if ($prenom != "" && $nom != "") {
            $initiale = ucfirst($prenom[0]) . ucfirst($nom[0]);
        }
        //$filenameRib = "RIB_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis");
        //$filenamePJ = "PJ_".$dataEtudes->code."_".$datas_patients['noCentre']."_".$initiale."_".$datas_patients['noPatient']. "_" . date("Ymdhis") ;
        $filenamePjTotal = "PJT_" . $dataEtudes->code . "_" . $datas_patients['noCentre'] . "_" . $initiale . "_" . $datas_patients['noPatient'] . "_" . date("Ymdhis");

        $config = array(
            'upload_path' => "./documents/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf",
            'overwrite' => TRUE,
            'max_size' => "8000000"
        );
        $this->load->library('upload', $config);
        $result_file = array(
            'result' => false,
            'nomFile' => null
        );
        //echo $this->input->post('nomP');
        if (!empty($_FILES["file"]["name"])) { //$filenameRib = "RIB_";

            $target_dir = $this->config->item('folder_name_justificatif');

            $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filenamePjTotal .= "." . $file_extension;

            $target_file = $target_dir . $filenamePjTotal;
            //à commenter pour tester
            move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
            if (file_exists($target_file)) {
                $result_file['result'] = true;
                $result_file['nomFile'] = $filenamePjTotal;
                //$result_file=true;
            }
            //$pjUploadTotal = $filenameRib;
            // echo $pjUploadTotal;

        }
        echo json_encode($result_file);
    }

    /**
     *  Suppression de fichier de justificatif Total
     *  @author Elia
     *  @version 1.1.3
     */
    public function deleteFilejustificatif()
    {
        $name = $this->input->post('name', true);
        $type = $this->input->post('type', true);
        $file = "";
        if ($type == 'justificatif') {
            $target_dir = $this->config->item('folder_name_justificatif');
            $file = $target_dir . $name;
        }
        if ($type == 'justificatifrib') {
            $target_dir = $this->config->item('folder_name_rib');
            $file = $target_dir . $name;
        }
        unlink($file);
        echo 'ok';
    }
    //get tiers by id ajouter by Bruce 25022022
    /**
     *  Get tiers 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getTiers()
    {
        $id = $this->input->post('id', true);
        $dataTiers = $this->tier->getTiersById($id);
        echo json_encode($dataTiers);
        exit;
    }
    /**
     *  Get User 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserInscription()
    {
        $id_user = $this->input->post('id_user');
        $dataUser = $this->user->getUserInscription($id_user);
        echo json_encode($dataUser);
        exit;
    }
    /**
     *  Get User Patient
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserPatient()
    {
        $idPatient = $this->input->post('idPatient', true);
        $dataUser = $this->patient->getUserPatient($idPatient);
        echo json_encode($dataUser);
        exit;
    }
    /**
     *  Get User tiers 
     *  @author Elia
     *  @version 1.1.3
     */
    public function getUserTier()
    {
        $idTier = $this->input->post('idTier', true);
        $dataUser = $this->tier->getUserTier($idTier);
        echo json_encode($dataUser);
        exit;
    }
    /**
     *  Vérification fichier de RIB
     *  @author Elia
     *  @version 1.1.3
     */
    public function checkFileRib()
    {
        $nomFile = $this->input->post('nomFile', true);
        $url = $this->config->item('folder_name_rib');
        $result_file['result'] = false;
        if (file_exists($url . $nomFile)) {
            $result_file['result'] = true;
            //$result_file=true;
        }
        echo json_encode($result_file);
        exit;
    }
}
