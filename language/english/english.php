<?php

$message = "Hello,";
$message .= "\r\n";
$message .= "We have received your request for a refund on behalf of %s";
$message .= "\r\n";
$message .= "We will process it as soon as possible.";
$message .= "\r\n";
$message .= "Please find below the details of your request:";
$message .= "\r\n";

return array (
  'title_registration' => 
  array (
    'title' => 'Registration',
    'description' => 'Inscription',
    'lien' => 'login, createUser, forget_password, second_login, passwordReseted',
  ),
  'label_inscription' => 
  array (
    'title' => 'Sign up',
    'description' => 'S\'inscrire',
    'lien' => 'page de bienvenue',
  ),
  'please_login' => 
  array (
    'title' => 'Please log in',
    'description' => 'Veuillez vous connecter',
    'lien' => 'login',
  ),
  'label_email' => 
  array (
    'title' => 'Email',
    'description' => 'Email',
    'lien' => 'login',
  ),
  'label_password' => 
  array (
    'title' => 'Password',
    'description' => 'Mot de passe',
    'lien' => 'login, onglet utilisateur, mise à jour utilisateur',
  ),
  'label_password_nochange' => 
  array (
    'title' => 'Your password has not changed',
    'description' => 'Votre mot de passe n\'a pas changé?',
    'lien' => '',
  ),
  'button_login' => 
  array (
    'title' => 'Sign in',
    'description' => 'Se connecter',
    'lien' => 'page de bienvenue, login',
  ),
  'label_forgot_password' => 
  array (
    'title' => 'Forgot your password?',
    'description' => 'Mot de passe oublié ?',
    'lien' => 'login',
  ),
  'button_password' => 
  array (
    'title' => 'Manage my account',
    'description' => 'Gérer mon compte',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                    rejected',
  ),
  'privacy_policy' => 
  array (
    'title' => 'Privacy policy',
    'description' => 'Politique de confidentialité',
    'lien' => 'page de bienvenue, login, createUser, formulaire étape 2',
  ),
  'legal_notice' => 
  array (
    'title' => 'Legal notice',
    'description' => 'Mentions légales',
    'lien' => 'page de bienvenue, login, createUser, formulaire étape 2',
  ),
  'representant_legal' => 
  array (
    'title' => 'Legal representative',
    'description' => 'Représentant légal',
    'lien' => 'Politique de confidentialité',
  ),
  'siege_social' => 
  array (
    'title' => 'Head office',
    'description' => 'Siège Social',
    'lien' => 'Politique de confidentialité',
  ),
  'Immatriculation' => 
  array (
    'title' => 'Registration',
    'description' => 'Immatriculation',
    'lien' => '',
  ),
  'Numero_TVA_intracommunautaire' => 
  array (
    'title' => 'Intra-Community VAT number',
    'description' => 'Numéro de TVA intracommunautaire',
    'lien' => 'Politique de confidentialité',
  ),
  'Numero_identification_TVA' => 
  array (
    'title' => 'VAT identification number',
    'description' => 'Numéro d\'identification TVA',
    'lien' => 'Politique de confidentialité',
  ),
  'Hebergement' => 
  array (
    'title' => 'Hosting',
    'description' => 'Hébergement',
    'lien' => 'Politique de confidentialité',
  ),
  'second_auth' => 
  array (
    'title' => 'Please enter the code sent to your mailbox here. You have 20 minutes to retrieve this code.',
    'description' => 'Veuillez entrer ici le code envoyé dans votre boîte mail s\'il vous plaît. Vous avez 20 minutes pour récupérer ce code.',
    'lien' => 'second_login',
  ),
  'invalid_usermdp' => 
  array (
    'title' => 'Invalid login or password',
    'description' => 'Login ou mot de passe invalide',
    'lien' => 'login',
  ),
  'dashboard' => 
  array (
    'title' => 'Dashboard',
    'description' => 'Tableau de bord',
    'lien' => 'onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                    rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, 
                    onglet Audit trail, onglet bilan etude, onglet barème kilométrique, ajout étude, mise à jour étude,
                    ajout numero centre, modifier numero centre, mise à jour utilisateur, demande de l\'utilisateur, etude de l\'utilisateur,
                    paramétrage études',
  ),
  'access_your_dashboard' => 
  array (
    'title' => 'Access your Dashboard!',
    'description' => 'Accédez à votre Tableau de bord !',
    'lien' => 'page de bienvenue',
  ),
  'info_dashboard' => 
  array (
    'title' => '<p style="text-align:center;margin-top:30px;">Hello,</p>
          <p style="text-align:center">Welcome to Pharmaspecific. This area is dedicated to Patient Reimbursement.</p>
          <div>
          - You are participating in a clinical trial,<br>
          - You are a transport company,<br>
          - You are an investigator / clinical study coordinator / CRA...</div><br>',
    'description' => '
                - Vous participez à une étude clinique, <br>
                - Vous êtes une société de transport, <br>
                - Vous êtes un investigateur / un coordinateur d’études cliniques / un ARC… ',
    'lien' => 'page de bienvenue',
  ),
  'title_site' => 
  array (
    'title' => 'Pharmaspecific | Patient reimbursement - Authentication\'',
    'description' => 'Pharmaspecific | Remboursement patients - Authentification',
    'lien' => 'page de bienvenue, createUser, création barème kilométrique, mise à jour barème kilométrique,
                        formulaire étape 2',
  ),
  'tab_patient_title' => 
  array (
    'title' => 'Users',
    'description' => 'Titre de l\'onglet pour les utilisateurs',
    'lien' => 'createUser',
  ),
  'tab_arcs_title' => 
  array (
    'title' => 'ARCs',
    'description' => 'Titre de l\'onglet pour les ARCs',
    'lien' => 'createUser',
  ),
  'patient_registration' => 
  array (
    'title' => 'Patient registration',
    'description' => 'Titre de la section pour l\'inscription des patients',
    'lien' => '',
  ),
  'registration_man' => 
  array (
    'title' => 'Men',
    'description' => 'Option de sexe pour homme',
    'lien' => 'createUser, onglet utilisateur, mise à jour utilisateur',
  ),
  'registration_wife' => 
  array (
    'title' => 'Woman',
    'description' => 'Option de sexe pour femme',
    'lien' => 'createUser, onglet utilisateur, mise à jour utilisateur',
  ),
  'sexe' => 
  array (
    'title' => 'Gender',
    'description' => 'Libellé pour le champ de sélection du sexe',
    'lien' => 'createUser',
  ),
  'registration_label_name' => 
  array (
    'title' => 'Your name',
    'description' => 'Libellé pour le champ de saisie du nom',
    'lien' => 'createUser, passwordReseted',
  ),
  'registration_label_firstname' => 
  array (
    'title' => 'Your first name',
    'description' => 'Libellé pour le champ de saisie du prénom',
    'lien' => 'createUser, passwordReseted',
  ),
  'registration_label_mail' => 
  array (
    'title' => 'Your email address',
    'description' => 'Libellé pour le champ de saisie de l\'adresse email',
    'lien' => 'createUser, passwordReseted',
  ),
  'registration_label_password' => 
  array (
    'title' => 'Your password',
    'description' => 'Libellé pour le champ de saisie du mot de passe',
    'lien' => 'createUser',
  ),
  'registration_label_newpassword' => 
  array (
    'title' => 'Your new password',
    'description' => 'Libellé pour le champ de saisie du nouveau mot de passe',
    'lien' => '',
  ),
  'registration_label_oldpassword' => 
  array (
    'title' => 'Your current password',
    'description' => 'Libellé pour le champ de saisie du mot de passe actuel',
    'lien' => 'passwordReseted',
  ),
  'registration_label_confirm_password' => 
  array (
    'title' => 'Confirm your password',
    'description' => 'Libellé pour le champ de confirmation du mot de passe',
    'lien' => 'createUser, passwordReseted',
  ),
  'please_enter_your_name' => 
  array (
    'title' => 'Please enter your name',
    'description' => 'Veuillez saisir votre nom',
    'lien' => '',
  ),
  'please_enter_your_firstname' => 
  array (
    'title' => 'Please enter your first name',
    'description' => 'Veuillez saisir votre prénom',
    'lien' => '',
  ),
  'please_enter_your_password' => 
  array (
    'title' => 'Please enter your password',
    'description' => 'Veuillez saisir votre mot de passe',
    'lien' => '',
  ),
  'please_confirm_your_password' => 
  array (
    'title' => 'Please confirm your password',
    'description' => 'Veuillez confirmer votre mot de passe',
    'lien' => '',
  ),
  'please_provide_the_same_value_password' => 
  array (
    'title' => 'Please enter the same value for the password',
    'description' => 'Veuillez fournir la même valeur pour le mot de passe',
    'lien' => '',
  ),
  'please_accept_the_privacy_policy' => 
  array (
    'title' => 'Please accept the privacy policy of this site',
    'description' => 'Veuillez accepter la politique de confidentialité de ce site',
    'lien' => '',
  ),
  'registration_label_inscription_arcs' => 
  array (
    'title' => 'Arcs registration',
    'description' => 'Inscription Arcs',
    'lien' => '',
  ),
  'check_my_email_address' => 
  array (
    'title' => 'Confirm my e-mail address',
    'description' => 'Valider mon adresse mail',
    'lien' => 'createUser',
  ),
  'error_user_not_found' => 
  array (
    'title' => 'Your e-mail address is not in the database',
    'description' => 'Votre adresse mail ne figure pas dans la base de données',
    'lien' => 'createUser',
  ),
  'registration_laboratory' => 
  array (
    'title' => 'Laboratory',
    'description' => 'Laboratoire',
    'lien' => 'createUser, mise à jour utilisateur',
  ),
  'registration_study_code' => 
  array (
    'title' => 'Study code',
    'description' => 'Code étude',
    'lien' => 'createUser, passwordReseted, ajout étude',
  ),
  'registration_study_codes' => 
  array (
    'title' => 'Study code',
    'description' => 'Code étude',
    'lien' => 'Inscription, modification compte, ajout étude',
  ),
  'registration_study_name' => 
  array (
    'title' => 'Name of study',
    'description' => 'Nom de l\'étude',
    'lien' => 'ajout étude, mise à jour étude, modifier numero centre',
  ),
  'registration_nb_chevaux' => 
  array (
    'title' => 'Number of horses',
    'description' => 'Nombre de chevaux',
    'lien' => '',
  ),
  'confidentiality_part1' => 
  array (
    'title' => 'I have read and accept the',
    'description' => 'J\'ai lu et j\'accepte la politique de confidentialité de ce site',
    'lien' => 'createUser, formulaire étape 2',
  ),
  'confidentiality_part2' => 
  array (
    'title' => 'privacy policy for this site',
    'description' => 'Politique de confidentialité de ce site',
    'lien' => 'createUser, formulaire étape 2',
  ),
  'registration_btn_save' => 
  array (
    'title' => 'Register',
    'description' => 'Enregistrer',
    'lien' => 'createUser, passwordReseted, paramétrage études',
  ),
  'registration_btn_connection' => 
  array (
    'title' => 'Connection',
    'description' => 'Connexion',
    'lien' => '',
  ),
  'already_registered' => 
  array (
    'title' => 'Already registered',
    'description' => 'Déjà inscrit',
    'lien' => '',
  ),
  'guide_labo' => 
  array (
    'title' => 'Laboratory Guide',
    'description' => 'Guide Laboratoire',
    'lien' => 'aide',
  ),
  'guide_patient' => 
  array (
    'title' => 'Patient Guide',
    'description' => 'Patient Guide',
    'lien' => 'aide',
  ),
  'tuto_labo' => 
  array (
    'title' => 'Laboratory tutorial',
    'description' => 'Tuto Laboratoire',
    'lien' => 'aide',
  ),
  'tuto_patient' => 
  array (
    'title' => 'Patient tutorial',
    'description' => 'Tuto Patient',
    'lien' => 'aide',
  ),
  'manu_patient' => 
  array (
    'title' => 'User manual Patient',
    'description' => 'Manuel d\'utilisation Patient',
    'lien' => 'aide',
  ),
  'manu_labo' => 
  array (
    'title' => 'User manual Laboratory',
    'description' => 'Manuel d\'utilisation Laboratoire',
    'lien' => 'aide',
  ),
  'manu_pharma' => 
  array (
    'title' => 'Pharmaspecific User Manual',
    'description' => 'Manuel d\'utilisation Pharmaspecific',
    'lien' => 'aide',
  ),
  'aide' => 
  array (
    'title' => 'Help',
    'description' => 'Aide',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail, statistique patient,
                        statistique vérificateur, onglet bilan etude, onglet barème kilométrique, messagesAdmin, fiche de verification,
                        aide, fiche de validation, fiche de remboursement, voir demande patient, voir, ajout étude, mise à jour étude, ajout numero centre,
                        modifier numero centre, demande de l\'utilisateur, etude de l\'utilisateur, detailAudit, paramétrage études,
                        onglet nouvelle',
  ),
  'title_dashboard' => 
  array (
    'title' => 'Dashboard',
    'description' => 'Tableau de bord',
    'lien' => 'onglet nouvelle',
  ),
  'logout' => 
  array (
    'title' => 'Disconnection',
    'description' => 'Déconnexion;',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail,
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, ajout étude, mise à jour étude,
                        ajout numero centre, modifier numero centre, demande de l\'utilisateur, etude de l\'utilisateur, detailAudit,
                        paramétrage études, onglet nouvelle',
  ),
  'title_filter_by' => 
  array (
    'title' => 'Sort by',
    'description' => 'Trier par',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected,',
  ),
  'please_choose_an_option' => 
  array (
    'title' => 'Please select an option',
    'description' => 'Veuillez choisir une option',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail, statistique patient,
                        statistique vérificateur, onglet bilan etude, onglet barème kilométrique, formulaire étape 2',
  ),
  'num_demand' => 
  array (
    'title' => 'Application no.',
    'description' => 'N° Demande',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de remboursement, demande de l\'utilisateur, onglet nouvelle',
  ),
  'study' => 
  array (
    'title' => 'Study code',
    'description' => 'Code Etude',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande,
                        mise à jour étude, etude de l\'utilisateur, onglet nouvelle',
  ),
  'initials' => 
  array (
    'title' => 'Patient initials',
    'description' => 'Initiales Patient',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, mise à jour demande, demande de l\'utilisateur,
                        onglet nouvelle',
  ),
  'num_patient' => 
  array (
    'title' => 'Patient no.',
    'description' => 'N° Patient',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, mise à jour demande, demande de l\'utilisateur,
                        onglet nouvelle',
  ),
  'num_center' => 
  array (
    'title' => 'Centre',
    'description' => 'N° Centre',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet N° centre, onglet Audit trail, fiche de verification, fiche de validation,
                        mise à jour demande, ajout numero centre, modifier numero centre, demande de l\'utilisateur, onglet nouvelle',
  ),
  'name' => 
  array (
    'title' => 'Name',
    'description' => 'Nom',
    'lien' => 'login, onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser,
                            onglet remboursé, rejected, onglet toutes, onglet utilisateur, fiche de verification, fiche de validation, fiche de remboursement,
                            voir demande patient, voir, mise à jour demande, mise à jour utilisateur, fiche en attent validation labo',
  ),
  'firstname' => 
  array (
    'title' => 'First name',
    'description' => 'Prénom',
    'lien' => 'login, onglet utilisateur, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande,
                        mise à jour utilisateur, fiche en attent validation labo',
  ),
  'date_visit' => 
  array (
    'title' => 'Date of visit',
    'description' => 'Date de la visite',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient,
                        voir, mise à jour demande, demande de l\'utilisateur, fiche en attent validation labo, formulaire étape 2 onglet nouvelle',
  ),
  'code_visit' => 
  array (
    'title' => 'Visit code',
    'description' => 'Code de la visite',
    'lien' => '',
  ),
  'nature_of_expense' => 
  array (
    'title' => 'Type of expenditure',
    'description' => 'Nature des dépenses',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient,
                        voir, mise à jour demande, paramétrage études, fiche en attent validation labo, formulaire étape 2 onglet nouvelle',
  ),
  'amount' => 
  array (
    'title' => 'Amount',
    'description' => 'Montant',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'init' => 
  array (
    'title' => 'Reset',
    'description' => 'Réinitialiser',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail,
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique',
  ),
  'new_demande' => 
  array (
    'title' => 'To be verified',
    'description' => 'A vérifier',
    'lien' => 'fiche de verification, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'search' => 
  array (
    'title' => 'Search',
    'description' => 'Recherche',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail, 
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        demande de l\'utilisateur, etude de l\'utilisateur',
  ),
  'search_valid' => 
  array (
    'title' => 'Search and Enter',
    'description' => 'Rechercher et Entrer',
    'lien' => 'onglet remboursé, onglet toutes, onglet nouvelle',
  ),
  'address' => 
  array (
    'title' => 'Address',
    'description' => 'Adresse',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, onglet Audit trail, voir demande patient, voir, fiche en attent validation labo, onglet nouvelle',
  ),
  'status' => 
  array (
    'title' => 'Status',
    'description' => 'Statut',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, onglet utilisateur, onglet Audit trail, dashboard, mise à jour demande, mise à jour utilisateur,
                        demande de l\'utilisateur, onglet nouvelle',
  ),
  'creation_date' => 
  array (
    'title' => 'Creation date',
    'description' => 'Date de cr&eacute;ation',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'commentary' => 
  array (
    'title' => 'Comments',
    'description' => 'Commentaires',
    'lien' => 'onglet à rembourser, onglet remboursé, rejected, onglet toutes, acollade, fiche de verification
                        fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, detailAudit, fiche en attent validation labo',
  ),
  'commentary_for_labo' => 
  array (
    'title' => 'for the attention of the laboratory',
    'description' => '&Agrave; l\'attention du laboratoire',
    'lien' => 'onglet à envoyer au labo, onglet à rembourser, onglet remboursé, rejected, onglet toutes, fiche de verification
                        fiche de validation, fiche de remboursement, mise à jour demande',
  ),
  'show' => 
  array (
    'title' => 'See',
    'description' => 'Voir',
    'lien' => 'onglet vérifié, onglet à envoyer au labo, onglet remboursé, rejected, onglet toutes, onglet Audit trail, demande de l\'utilisateur,
                        onglet nouvelle',
  ),
  'in_euros' => 
  array (
    'title' => 'in %s VAT',
    'description' => 'en %s TTC',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur,
                        onglet Audit trail, statistique patient, statistique vérificateur, onglet bilan etude, demande de l\'utilisateur,
                        etude de l\'utilisateur, onglet nouvelle',
  ),
  'receipt_date' => 
  array (
    'title' => 'Date of receipt',
    'description' => 'Date de réception',
    'lien' => '',
  ),
  'submission_date' => 
  array (
    'title' => 'Date of submission to the Lab',
    'description' => 'Date de soumission au Labo',
    'lien' => 'onglet à envoyer au labo, onglet à rembourser, onglet remboursé, rejected, onglet toutes, demande de l\'utilisateur',
  ),
  'date_of_last_raise' => 
  array (
    'title' => 'Dunning dates',
    'description' => 'Date de relance',
    'lien' => 'onglet à envoyer au labo',
  ),
  'payement_date' => 
  array (
    'title' => 'Payment date',
    'description' => 'Date de paiement',
    'lien' => 'onglet remboursé, onglet toutes, fiche de remboursement, voir demande patient, voir, demande de l\'utilisateur',
  ),
  'refund_date' => 
  array (
    'title' => 'Date of last refusal',
    'description' => 'Date de dernier refus',
    'lien' => 'rejected, onglet toutes, fiche de remboursement, voir, demande de l\'utilisateur',
  ),
  'verification_date' => 
  array (
    'title' => 'Date of verification',
    'description' => 'Date de vérification',
    'lien' => 'onglet vérifié',
  ),
  'validation_date' => 
  array (
    'title' => 'Validation date',
    'description' => 'Date de validation',
    'lien' => 'onglet à rembourser, onglet remboursé, rejected, onglet toutes, acollade, demande de l\'utilisateur,
                        onglet validé, onglet à rembourser',
  ),
  'treatment_date' => 
  array (
    'title' => 'Treatment date',
    'description' => 'Date de traitement',
    'lien' => '',
  ),
  'relaunch' => 
  array (
    'title' => 'Relaunch',
    'description' => 'Relancer',
    'lien' => 'onglet à envoyer au labo',
  ),
  'update' => 
  array (
    'title' => 'Update',
    'description' => 'Mettre à jour',
    'lien' => 'onglet toutes, onglet études, onglet N° centre, onglet utilisateur, mise à jour demande, demande de l\'utilisateur',
  ),
  'filtre_avance' => 
  array (
    'title' => 'Advanced filter',
    'description' => 'Filtre Avancé',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                            rejected, onglet toutes, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail,
                            statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                            demande de l\'utilisateur, etude de l\'utilisateur, onglet nouvelle',
  ),
  'filtre_accolade' => 
  array (
    'title' => 'Accolade filter',
    'description' => 'Filtre Accolades',
    'lien' => 'acollade',
  ),
  'previous' => 
  array (
    'title' => 'Previous',
    'description' => 'Précédent',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail, 
                        statistique patient, statistique vérificateur,onglet bilan etude, onglet barème kilométrique,
                        demande de l\'utilisateur, etude de l\'utilisateur, onglet nouvelle',
  ),
  'next' => 
  array (
    'title' => 'Next',
    'description' => 'Suivant',
    'lien' => 'onglet validé',
  ),
  'all_demand' => 
  array (
    'title' => 'All requests',
    'description' => 'Toutes les demandes',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, onglet bilan etude, demande de l\'utilisateur, onglet nouvelle',
  ),
  'demand_affiche' => 
  array (
    'title' => 'Requests Posted',
    'description' => 'Demandes Affichées',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, statistique patient,statistique vérificateur,
                        onglet bilan etude, demande de l\'utilisateur,onglet nouvelle',
  ),
  'jusqua' => 
  array (
    'title' => 'to',
    'description' => 'jusqu’à',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail,
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        demande de l\'utilisateur, etude de l\'utilisateur, onglet nouvelle',
  ),
  'no_request_found' => 
  array (
    'title' => 'No requests found',
    'description' => 'Aucune demande trouvée',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur,
                        onglet Audit trail, statistique patient, statistique vérificateur, onglet bilan etude, demande de l\'utilisateur,
                        etude de l\'utilisateur, onglet nouvelle',
  ),
  'search_result' => 
  array (
    'title' => 'Search results',
    'description' => 'Résultats de recherche',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur, onglet Audit trail,
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        demande de l\'utilisateur, etude de l\'utilisateur, onglet nouvelle',
  ),
  'payment_demand' => 
  array (
    'title' => 'Payment of a request',
    'description' => 'Paiement d\'une demande',
    'lien' => 'fiche de remboursement, voir demande patient',
  ),
  'status_demand' => 
  array (
    'title' => 'Request status',
    'description' => 'Statut de la demande',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'type_paiement' => 
  array (
    'title' => 'Type of payment',
    'description' => 'Type de paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'status_payment' => 
  array (
    'title' => 'Payment status',
    'description' => 'Statut de paiement',
    'lien' => 'fiche de remboursement, voir demande patient, voir',
  ),
  'statut_date' => 
  array (
    'title' => 'Date of last status',
    'description' => 'Date du dernier statut',
    'lien' => 'onglet toutes, demande de l\'utilisateur',
  ),
  'verification' => 
  array (
    'title' => 'Check',
    'description' => 'Vérification',
    'lien' => 'fiche de verification',
  ),
  'code' => 
  array (
    'title' => 'Code',
    'description' => 'Code',
    'lien' => 'onglet études, onglet N° centre, onglet bilan etude, fiche de remboursement, voir demande patient, voir',
  ),
  'etude' => 
  array (
    'title' => 'Study',
    'description' => 'Etude',
    'lien' => 'onglet études, onglet N° centre, onglet bilan etude, ajout numero centre',
  ),
  'monnaie' => 
  array (
    'title' => 'Currency',
    'description' => 'Monnaie',
    'lien' => 'onglet études',
  ),
  'required_codeEtude' => 
  array (
    'title' => 'Please choose a valid study code',
    'description' => 'Veuillez choisir un code &eacute;tude valide',
    'lien' => '',
  ),
  'required_noPatient' => 
  array (
    'title' => 'Please enter the patient number',
    'description' => 'Veuillez entrer le num&eacute;ro du patient',
    'lien' => '',
  ),
  'required_noCentre' => 
  array (
    'title' => 'Please enter the centre number',
    'description' => 'Veuillez entrer le num&eacute;ro du centre',
    'lien' => '',
  ),
  'error_msg_numeric_dash' => 
  array (
    'title' => 'This field can only contain numbers and hyphens',
    'description' => 'Ce champ peut seulement contenir des chiffres et des tirets uniquement',
    'lien' => '',
  ),
  'error_msg_code_etude' => 
  array (
    'title' => 'Study code incorrect or inconsistent with current currency',
    'description' => 'Code &eacute;tude incorrect ou incoh&eacute;rent',
    'lien' => '',
  ),
  'subscription_form_title' => 
  array (
    'title' => 'Refund request form',
    'description' => 'Formulaire de demande de remboursements',
    'lien' => 'formulaire étape 1, formulaire étape 2',
  ),
  'subsctiprion_form_step1' => 
  array (
    'title' => 'Stage 1',
    'description' => 'Etape',
    'lien' => 'formulaire étape 1',
  ),
  'subsctiprion_form_step2' => 
  array (
    'title' => 'Stage 2',
    'description' => 'Etape 2',
    'lien' => 'formulaire étape 2',
  ),
  'subsctiprion_btn_enter' => 
  array (
    'title' => 'Enter',
    'description' => 'Entrer',
    'lien' => '',
  ),
  'nature_deplacement_ambulance_go' => 
  array (
    'title' => 'Ambulance / VSL Taxi - Outward journey',
    'description' => 'Ambulance / VSL Taxi - Aller',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_ambulance_return' => 
  array (
    'title' => 'Ambulance / VSL Taxi - Return',
    'description' => 'Ambulance / VSL Taxi - Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_ambulance_round' => 
  array (
    'title' => 'Ambulance / VSL Taxi - Round trip',
    'description' => 'Ambulance / VSL Taxi - Aller-Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_airplane_jump' => 
  array (
    'title' => 'Plane - One way',
    'description' => 'Avion - Aller',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_return_plane' => 
  array (
    'title' => 'Plane - Return',
    'description' => 'Avion - Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_plane_round' => 
  array (
    'title' => 'Plane - Round trip',
    'description' => 'Avion - Aller-Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_wage_compensation' => 
  array (
    'title' => 'Salary compensation',
    'description' => 'Compensation de salaire',
    'lien' => '',
  ),
  'nature_deplacement_lunch' => 
  array (
    'title' => 'Lunch',
    'description' => 'Déjeuner',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_having_dinner' => 
  array (
    'title' => 'Dinner',
    'description' => 'Dîner',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_hotel' => 
  array (
    'title' => 'Hotel',
    'description' => 'Hôtel',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_the_location_of_apartmenet' => 
  array (
    'title' => 'Renting a flat',
    'description' => 'Location d\'un appartement',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_housing_of_relatives' => 
  array (
    'title' => 'Accommodation for relatives',
    'description' => 'Logement de proches',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_car_park' => 
  array (
    'title' => 'Car park',
    'description' => 'Parking',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_toll' => 
  array (
    'title' => 'Toll',
    'description' => 'Péage',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_train_go' => 
  array (
    'title' => 'Train - One way',
    'description' => 'Train - Aller',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_train_back' => 
  array (
    'title' => 'Train - Return',
    'description' => 'Train - Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_transport_go' => 
  array (
    'title' => 'Public transport - Getting there',
    'description' => 'Transports en commun - Aller',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_transport_back' => 
  array (
    'title' => 'Public transport - Return',
    'description' => 'Transports en commun - Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_transport_round' => 
  array (
    'title' => 'Public transport - Return journey',
    'description' => 'Transports en commun - Aller-Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_biological_sampling' => 
  array (
    'title' => 'Biological sampling',
    'description' => 'Prélèvement biologique',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_biological_vehicle_go' => 
  array (
    'title' => 'Personal vehicle - One way',
    'description' => 'Véhicule personnel - Aller',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_biological_vehicle_back' => 
  array (
    'title' => 'Personal vehicle - Return',
    'description' => 'Véhicule personnel - Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_biological_vehicle_round' => 
  array (
    'title' => 'Personal vehicle - Return journey',
    'description' => 'Véhicule personnel - Aller-Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_traitement' => 
  array (
    'title' => 'Treatment',
    'description' => 'Traitement',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_soin' => 
  array (
    'title' => 'Care',
    'description' => 'Soin',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_radiologie' => 
  array (
    'title' => 'Radiology',
    'description' => 'Radiologie',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_regularisation_comptable' => 
  array (
    'title' => 'Accounting adjustments',
    'description' => 'Régularisation comptable',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_compensation_contrainte' => 
  array (
    'title' => 'Compensation for constraints',
    'description' => 'Compensation contrainte subies',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'patient_firstname' => 
  array (
    'title' => 'Patient\'s first name',
    'description' => 'Prénom du patient',
    'lien' => 'formulaire étape 2',
  ),
  'patient_name' => 
  array (
    'title' => 'Patient name',
    'description' => 'Nom du patient',
    'lien' => 'formulaire étape 2',
  ),
  'amount_of_expense' => 
  array (
    'title' => 'Amount of expenses to be reimbursed',
    'description' => 'Montant des frais à rembourser',
    'lien' => 'acollade',
  ),
  'please_make_choice' => 
  array (
    'title' => 'Please make a choice',
    'description' => 'Veuillez faire un choix',
    'lien' => 'acollade, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'choose_the_number_of_horses' => 
  array (
    'title' => 'Choose the number of horses',
    'description' => 'Choisir le nombre de chevaux',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'lieu_depart' => 
  array (
    'title' => 'Departure point',
    'description' => 'Lieu de départ',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2 pdf_demande',
  ),
  'lieu_arrivee' => 
  array (
    'title' => 'Place of arrival',
    'description' => 'Lieu d\'arrivée',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2 pdf_demande',
  ),
  'distance_trajet' => 
  array (
    'title' => 'Distance of journey',
    'description' => 'Distance du trajet',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2 pdf_demande',
  ),
  'proof_sent' => 
  array (
    'title' => 'Receipt / vehicle registration document sent',
    'description' => 'Justificatif / Carte grise envoyé',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, mise à jour demande',
  ),
  'gray_card' => 
  array (
    'title' => ' Vehicle registration document',
    'description' => 'Carte grise',
    'lien' => 'formulaire étape 2',
  ),
  'total_cost_including_tax' => 
  array (
    'title' => 'Total cost incl. VAT',
    'description' => 'Coût total TTC',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo,
                        formulaire étape 2',
  ),
  'proof' => 
  array (
    'title' => 'Supporting documents and vehicle registration',
    'description' => 'Justificatif et Carte grise',
    'lien' => '',
  ),
  'proofs' => 
  array (
    'title' => 'Supporting documents',
    'description' => 'Justificatif',
    'lien' => 'formulaire étape 2',
  ),
  'proofs_total' => 
  array (
    'title' => 'Supporting documents Totals',
    'description' => 'Justificatifs Totaux',
    'lien' => 'formulaire étape 2',
  ),
  'proofs_msg' => 
  array (
    'title' => '- Must be a jpg, jpeg, gif, png or pdf file and less than ',
    'description' => '- Doit être un fichier jpg, jpeg, gif, png ou pdf et moins de ',
    'lien' => 'passwordReseted, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'add_new_line' => 
  array (
    'title' => 'Add a line',
    'description' => 'Ajouter une ligne',
    'lien' => 'formulaire étape 2',
  ),
  'total_proof' => 
  array (
    'title' => 'Total receipt',
    'description' => 'Justificatif total',
    'lien' => '',
  ),
  'msg_proof' => 
  array (
    'title' => 'Please note that line-by-line receipts will be ignored!',
    'description' => 'Attention, les justificatifs par ligne seront ignorés !',
    'lien' => 'formulaire étape 2',
  ),
  'msg_total_proof' => 
  array (
    'title' => 'Please note that the total receipt will be ignored!',
    'description' => 'Attention, la justificatif totale sera ignorée !',
    'lien' => 'formulaire étape 2',
  ),
  'payment_information' => 
  array (
    'title' => 'Payment details (one choice only)',
    'description' => 'Informations concernant le paiement (un seul choix)',
    'lien' => 'formulaire étape 2',
  ),
  'patient_information' => 
  array (
    'title' => 'Patient information',
    'description' => 'Informations concernant le patient',
    'lien' => 'formulaire étape 2',
  ),
  'demandeur_information' => 
  array (
    'title' => 'Information about the applicant',
    'description' => 'Informations concernant le demandeur',
    'lien' => 'formulaire étape 2',
  ),
  'to_pay_to_the_patient' => 
  array (
    'title' => 'To be paid by the patient',
    'description' => 'A fiche de remboursement au patient',
    'lien' => 'formulaire étape 2',
  ),
  'to_pay_to_owner' => 
  array (
    'title' => 'Pay to my attention',
    'description' => 'A fiche de remboursement à mon attention',
    'lien' => 'formulaire étape 2',
  ),
  'total_amount' => 
  array (
    'title' => 'Total amount',
    'description' => 'Montant Total',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                            rejected, onglet toutes, acollade, onglet Audit trail, demande de l\'utilisateur, formulaire étape 2, onglet nouvelle',
  ),
  'sous_total' => 
  array (
    'title' => 'Sub-total',
    'description' => 'Sous Total',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé
                            rejected, onglet toutes, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'total_amount_select' => 
  array (
    'title' => 'Total amount of selected lines',
    'description' => 'Montant Total des lignes sélectionnées',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                            rejected, onglet toutes, acollade, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'num_fact' => 
  array (
    'title' => 'Invoice no. or comment',
    'description' => 'Num. Facture ou Commentaire',
    'lien' => 'onglet nouvelle, onglet à envoyer au labo, onglet à rembourser, onglet remboursé, onglet toutes, acollade
                        fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'street' => 
  array (
    'title' => 'Street',
    'description' => 'Rue',
    'lien' => '',
  ),
  'city' => 
  array (
    'title' => 'City',
    'description' => 'Ville',
    'lien' => '',
  ),
  'phone' => 
  array (
    'title' => 'Telephone',
    'description' => 'Téléphone',
    'lien' => 'createUser, passwordReseted, voir demande patient, voir, fiche en attent validation labo,
                        formulaire étape 2',
  ),
  'phones' => 
  array (
    'title' => 'Telephone',
    'description' => 'Téléphone',
    'lien' => '',
  ),
  'building' => 
  array (
    'title' => 'Building',
    'description' => 'Immeuble',
    'lien' => '',
  ),
  'country' => 
  array (
    'title' => 'Country',
    'description' => 'Pays',
    'lien' => '',
  ),
  'first_request' => 
  array (
    'title' => 'First request',
    'description' => 'Première demande',
    'lien' => 'createUser, formulaire étape 2',
  ),
  'already_applied_before' => 
  array (
    'title' => 'Already applied before',
    'description' => 'Déjà fait une demande auparavant',
    'lien' => 'formulaire étape 2',
  ),
  'number_iban' => 
  array (
    'title' => 'IBAN number',
    'description' => 'Numéro IBAN',
    'lien' => 'createUser, passwordReseted, formulaire étape 2',
  ),
  'pour' => 
  array (
    'title' => 'for',
    'description' => '',
    'lien' => 'createUser',
  ),
  'download_a_copy_of_your' => 
  array (
    'title' => 'Download a copy of your',
    'description' => 'Télécharger une copie de votre',
    'lien' => '',
  ),
  'to_pay_to_a_third_party' => 
  array (
    'title' => 'To be paid to a third party',
    'description' => 'À fiche de remboursement à un tiers',
    'lien' => 'formulaire étape 2',
  ),
  'required_field' => 
  array (
    'title' => 'Mandatory fields',
    'description' => 'Champs obligatoires',
    'lien' => 'onglet nouvelle, formulaire étape 2',
  ),
  'cancel' => 
  array (
    'title' => 'Cancel',
    'description' => 'Annuler',
    'lien' => 'createUser, forget_password, second_login, onglet nouvelle, onglet vérifié
                        passwordReseted, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, mise à jour étude,
                        modifier numero centre, mise à jour utilisateur, formulaire étape 2',
  ),
  'send' => 
  array (
    'title' => 'Send',
    'description' => 'Envoyer',
    'lien' => 'onglet validé, fiche de verification, fiche de validation, fiche de remboursement, création barème kilométrique,
                        mise à jour barème kilométrique, formulaire étape 2',
  ),
  'all_send' => 
  array (
    'title' => 'Send selections',
    'description' => 'Envoyer les sélectionnées',
    'lien' => 'onglet validé',
  ),
  'all_send_comment' => 
  array (
    'title' => 'Boosting the selection process',
    'description' => 'Relancer les sélectionnées',
    'lien' => 'onglet validé, onglet à envoyer au labo',
  ),
  'all_validate' => 
  array (
    'title' => 'Validate selections',
    'description' => 'Valider les sélectionnées',
    'lien' => 'onglet à envoyer au labo',
  ),
  'all_verified' => 
  array (
    'title' => 'Refusing selections',
    'description' => 'Vérifier les sélectionnées',
    'lien' => 'onglet nouvelle',
  ),
  'all_refused' => 
  array (
    'title' => 'Check selections',
    'description' => 'Refuser les sélectionnées',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo',
  ),
  'all_export' => 
  array (
    'title' => 'Export all requests to the database',
    'description' => 'Exporter toutes demandes dans la base',
    'lien' => '',
  ),
  'reject' => 
  array (
    'title' => 'Refuse',
    'description' => 'Refuser',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo',
  ),
  'postal_code' => 
  array (
    'title' => 'Postcode',
    'description' => 'Code postal',
    'lien' => '',
  ),
  'last_5_digits' => 
  array (
    'title' => 'Last 5 digits of your bank details',
    'description' => '5 derniers chiffres de votre RIB',
    'lien' => '',
  ),
  'commentary_validator' => 
  array (
    'title' => 'Validator\'s comments',
    'description' => 'Commentaire du validateur',
    'lien' => '',
  ),
  'commentary_labo' => 
  array (
    'title' => 'Laboratory comment',
    'description' => 'Commentaire du laboratoire',
    'lien' => '',
  ),
  'back' => 
  array (
    'title' => 'Back to',
    'description' => 'Retour',
    'lien' => 'fiche de verification, aide, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, detailAudit,
                        création barème kilométrique, mise à jour barème kilométrique, paramétrage études,
                        fiche en attent validation labo',
  ),
  'return_dashboard' => 
  array (
    'title' => 'Back to the dashboard',
    'description' => 'Revenir au tableau de bord',
    'lien' => 'formulaire étape 2',
  ),
  'confirm_msg_after_new_request10' => 
  array (
    'title' => 'Due to an attempted duplicate, one or more requests below were not sent',
    'description' => 'A cause d\'une tentative de doublon, certaines demandes ci-dessous n\'ont pas été envoyée(s).',
    'lien' => '',
  ),
  'confirm_msg_after_new_request1' => 
  array (
    'title' => 'Thank you, your request has been sent.',
    'description' => 'Merci, votre demande a été bien envoyée.',
    'lien' => '',
  ),
  'confirm_msg_after_new_request11' => 
  array (
    'title' => 'There was a problem connecting to the server when you sent your request, and it may not be registered.
              Please check your dashboard and, if the request has not been saved, proceed to submit a new request.',  
    'description' => 'Un problème de connexion au serveur est survenu lors de l\'envoi de votre demande, elle pourrait ne pas être enregistrée. 
                Veuillez vérifier sur votre tableau de bord et dans le cas où elle n\'est pas enregistrée, procéder à la saisie d\'une nouvelle demande.',
    'lien' => '',
  ),
  'confirm_msg_after_new_request2' => 
  array (
    'title' => 'You will receive a confirmation email.
If you do not receive it within 10 minutes, please check your spam box.',
    'description' => 'Vous allez recevoir un courriel de confirmation. Si vous ne le recevez pas d\'ici 10 minutes, veuillez vérifier dans votre boîte de courrier indésirable.',
    'lien' => '',
  ),
  'confirm_msg_after_new_request21' => 
  array (
    'title' => 'A problem occurred while sending the notification email for this new request. Please check whether it is taken into account on your dashboard.',
    'description' => 'Un problème est survenu lors de l\'envoi d\'email de notificatoin de cette nouvelle demande. <p>Veuillez v&eacute;rifier sa prise en compte sur votre tableau de bord',
    'lien' => '',
  ),
  'confirm_mail_after_new_request' => 
  array (
    'title' => $message,
    'description' => 'Message à envoyer',
    'lien' => 'formulaire étape 2',
  ),
  'mnum_application' => 
  array (
    'title' => 'Request N. :',
    'description' => 'Demande N.',
    'lien' => 'voir demande patient, voir, formulaire étape 2',
  ),
  'mnature' => 
  array (
    'title' => 'Nature of the request:',
    'description' => 'Nature',
    'lien' => 'formulaire étape 2',
  ),
  'mdate_visit' => 
  array (
    'title' => 'Date of visit :',
    'description' => 'Date de la visite',
    'lien' => 'fiche de remboursement, acollade, formulaire étape 2',
  ),
  'mamount' => 
  array (
    'title' => 'Amount :',
    'description' => 'Montant',
    'lien' => 'formulaire étape 2',
  ),
  'more_info' => 
  array (
    'title' => 'For more information, please visit the following link',
    'description' => 'Pour tout renseignement, veuillez-vous rendre sur le lien suivant',
    'lien' => 'dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo, fiche de remboursement, formulaire étape 2',
  ),
  'patient_fee' => 
  array (
    'title' => 'Patient reimbursement service',
    'description' => 'Service de remboursement des frais patients',
    'lien' => 'formulaire étape 2',
  ),
  'mail_subject' => 
  array (
    'title' => 'Your reimbursement request',
    'description' => 'Votre demande de remboursement',
    'lien' => 'dashboard, fiche de verification, onglet vérifié, onglet validé, onglet à envoyer au labo, formulaire étape 2',
  ),
  'mail_subject_arc' => 
  array (
    'title' => 'Patient reimbursement service : Your study code',
    'description' => 'Service de remboursement des frais patients : Votre code Etude',
    'lien' => '',
  ),
  'tab_to_validate' => 
  array (
    'title' => 'To be confirmed',
    'description' => 'A fiche de validation',
    'lien' => '',
  ),
  'tab_tosend_labo' => 
  array (
    'title' => 'To be sent to the Lab',
    'description' => 'A envoyer au Labo',
    'lien' => '',
  ),
  'tab_pend_valid_labo' => 
  array (
    'title' => 'Awaiting Lab validation',
    'description' => 'En attente validation Labo',
    'lien' => 'fiche en attent validation labo',
  ),
  'tab_to_refund' => 
  array (
    'title' => 'To be reimbursed',
    'description' => 'A Rembourser',
    'lien' => '',
  ),
  'tab_validated_labo' => 
  array (
    'title' => 'Validated by Labo',
    'description' => 'Validées par Labo',
    'lien' => '',
  ),
  'tab_refund' => 
  array (
    'title' => 'Refunded',
    'description' => 'Remboursées',
    'lien' => '',
  ),
  'tab_declined' => 
  array (
    'title' => 'Refused',
    'description' => 'Refusées',
    'lien' => '',
  ),
  'all' => 
  array (
    'title' => 'All',
    'description' => 'Toutes',
    'lien' => '',
  ),
  'tous' => 
  array (
    'title' => 'All',
    'description' => 'Tous',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur,onglet Audit trail, 
                        statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        demande de l\'utilisateur, etude de l\'utilisateur',
  ),
  'new' => 
  array (
    'title' => 'News',
    'description' => 'Nouvelles',
    'lien' => '',
  ),
  'list_verified' => 
  array (
    'title' => 'List of verified requests',
    'description' => 'Liste des vérifiées',
    'lien' => '',
  ),
  'list_validated' => 
  array (
    'title' => 'List of validated requests',
    'description' => 'Liste des validées',
    'lien' => '',
  ),
  'list_all_demand' => 
  array (
    'title' => 'Requests',
    'description' => 'Demandes',
    'lien' => 'onglet utilisateur',
  ),
  'list_study' => 
  array (
    'title' => 'Studies',
    'description' => 'Etudes',
    'lien' => 'onglet utilisateur',
  ),
  'verified' => 
  array (
    'title' => 'Verified',
    'description' => 'Vérifiée',
    'lien' => 'fiche de verification',
  ),
  'valid_demand' => 
  array (
    'title' => 'Validating a request',
    'description' => 'Validation d\'une demande',
    'lien' => 'fiche de validation',
  ),
  'demand' => 
  array (
    'title' => 'Request',
    'description' => 'Demande',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'data_entered' => 
  array (
    'title' => 'Data entered',
    'description' => 'Données saisies',
    'lien' => '',
  ),
  'data_corrected' => 
  array (
    'title' => 'Corrected data',
    'description' => 'Données corrigées',
    'lien' => '',
  ),
  'data_verified' => 
  array (
    'title' => 'Verified data',
    'description' => 'Données vérifiées',
    'lien' => '',
  ),
  'with_selection' => 
  array (
    'title' => 'With the selection',
    'description' => 'Avec la sélection',
    'lien' => '',
  ),
  'with_valid' => 
  array (
    'title' => 'Confirm',
    'description' => 'Valider',
    'lien' => 'onglet vérifié, onglet à envoyer au labo',
  ),
  'with_check' => 
  array (
    'title' => 'Check',
    'description' => 'Vérifier',
    'lien' => 'onglet nouvelle, second_login, onglet nouvelle',
  ),
  'with_refund' => 
  array (
    'title' => 'Refuse',
    'description' => 'Refuser',
    'lien' => 'onglet nouvelle',
  ),
  'with_waiting' => 
  array (
    'title' => 'On hold',
    'description' => 'En attente',
    'lien' => 'onglet à envoyer au labo',
  ),
  'with_send' => 
  array (
    'title' => 'Send',
    'description' => 'Envoyer',
    'lien' => 'forget_password',
  ),
  'with_export' => 
  array (
    'title' => 'Export',
    'description' => 'Exporter',
    'lien' => '',
  ),
  'with_export_pdf' => 
  array (
    'title' => 'Export PDF',
    'description' => 'Export PDF',
    'lien' => '',
  ),
  'if_modif_role' => 
  array (
    'title' => 'Please select the corresponding role: verifier or validator or administrator',
    'description' => 'Veuillez modifier le rôle correspondant : vérifacteur ou validateur ou administrateur',
    'lien' => 'mise à jour utilisateur',
  ),
  'if_modif_typeUser' => 
  array (
    'title' => 'Please modify the corresponding user type: Patient or Investigation centre or Service provider',
    'description' => 'Veuillez modifier le type utilisateur correspondant : Patient ou Centre d\'investigation ou Prestataire',
    'lien' => 'mise à jour utilisateur',
  ),
  'if_modif_pwd' => 
  array (
    'title' => 'The old password is retained, otherwise enter it.',
    'description' => 'L\'ancien mot de passe est conservé si non renseigné',
    'lien' => 'mise à jour utilisateur',
  ),
  'if_modif_this_request' => 
  array (
    'title' => 'Would you like to modify this account?',
    'description' => 'Voulez-vous vraiment modifier ce compte ?',
    'lien' => 'mise à jour utilisateur',
  ),
  'if_maj_request' => 
  array (
    'title' => 'Please confirm the modifications',
    'description' => 'Voulez-vous vraiment enregistrer les modifications ?',
    'lien' => 'mise à jour demande, modifier numero centre',
  ),
  'if_modif_request' => 
  array (
    'title' => 'Would you like to modify this account?',
    'description' => 'Voulez-vous vraiment modifier votre compte ?',
    'lien' => '',
  ),
  'if_valid_request' => 
  array (
    'title' => 'Would you like to validate request no.?',
    'description' => 'Voulez-vous vraiment fiche de validation la demande n° %d ?',
    'lien' => 'onglet à envoyer au labo, fiche de validation',
  ),
  'if_verif_request' => 
  array (
    'title' => 'Would you like to check request no. ?',
    'description' => 'Voulez-vous vraiment vérifier la demande n° %d ?',
    'lien' => 'fiche de verification',
  ),
  'if_payer_request' => 
  array (
    'title' => 'Would you like to pay request no. %d ?',
    'description' => 'Voulez-vous vraiment fiche de remboursement la demande n° %d ?',
    'lien' => 'fiche de remboursement, demande de l\'utilisateur',
  ),
  'if_allpayer_request' => 
  array (
    'title' => 'Would you like to pay for all selected requests?',
    'description' => 'Voulez-vous vraiment fiche de remboursement toutes les demandes sélectionnées ?',
    'lien' => 'acollade',
  ),
  'if_reject_request' => 
  array (
    'title' => 'Would you like to reject request no. %d ?',
    'description' => 'Voulez-vous vraiment refuser la demande n° %d ?',
    'lien' => 'onglet validé, onglet à envoyer au labo, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, modifier numero centre',
  ),
  'if_send_request' => 
  array (
    'title' => 'Would you like to send request no. %d ?',
    'description' => 'Voulez-vous vraiment envoyer la demande n° %d ?',
    'lien' => 'onglet validé, onglet à envoyer au labo',
  ),
  'if_send_comment' => 
  array (
    'title' => 'Would you like to re-launch request no. %d to the lab with the comment?',
    'description' => 'Voulez-vous vraiment relancer la demande n° %d au labo avec le commentaire ?',
    'lien' => 'onglet à envoyer au labo',
  ),
  'if_allsend_request' => 
  array (
    'title' => 'Would you like to send all the selected requests?',
    'description' => 'Voulez-vous vraiment envoyer toutes les demandes sélectionnées ?',
    'lien' => 'onglet validé',
  ),
  'if_allsend_comment' => 
  array (
    'title' => 'Would you like to send all the comments from selected resquests to the laboratory?',
    'description' => 'Voulez-vous vraiment envoyer tous les commentaires des demandes sélectionnées au laboratoire?',
    'lien' => 'onglet à envoyer au labo',
  ),
  'if_allexport' => 
  array (
    'title' => 'Would you like to export all the database requests?',
    'description' => 'Voulez-vous vraiment exporter toutes les demandes de la base de données ?',
    'lien' => '',
  ),
  'if_allvalidate_request' => 
  array (
    'title' => 'Would you like to validate all selected requests?',
    'description' => 'Voulez-vous vraiment fiche de validation toutes les demandes sélectionnées ?',
    'lien' => 'onglet à envoyer au labo',
  ),
  'if_allverified_request' => 
  array (
    'title' => 'Would you like to refuse all selected requests?',
    'description' => 'Voulez-vous vraiment vérifier toutes les demandes sélectionnées ?',
    'lien' => 'onglet nouvelle',
  ),
  'if_allreject_request' => 
  array (
    'title' => 'Do you really want to refuse all selected requests?',
    'description' => 'Voulez-vous vraiment refuser toutes les demandes sélectionnées ?',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo',
  ),
  'if_wait_request' => 
  array (
    'title' => 'Would you like to send your comment to Pharmaspecific and put request no. %d on hold?',
    'description' => 'Voulez-vous vraiment envoyer votre commentaire au Pharmaspecific et mettre en attente la demande n° %d ?',
    'lien' => 'onglet à envoyer au labo',
  ),
  'msg_after_validate_request' => 
  array (
    'title' => 'The request has been marked as validated',
    'description' => 'La demande a été marquée comme validée',
    'lien' => 'onglet à envoyer au labo',
  ),
  'msg_after_pending_request' => 
  array (
    'title' => 'The request has been marked as pending',
    'description' => 'La demande a été marquée comme mise en attente',
    'lien' => 'onglet à envoyer au labo',
  ),
  'msg_after_refused_request' => 
  array (
    'title' => 'The request has been marked as refused',
    'description' => 'La demande a été marquée comme refusée',
    'lien' => 'dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo, fiche de remboursement',
  ),
  'msg_after_checked_request' => 
  array (
    'title' => 'The request has been marked as verified',
    'description' => 'La demande a été marquée comme vérifiée',
    'lien' => 'dashboard',
  ),
  'msg_after_validate_tosend-tolab_request' => 
  array (
    'title' => 'The request has been marked as "Validated, to be sent to the lab".',
    'description' => 'La demande a été marquée comme "validée, à envoyer au labo"',
    'lien' => 'onglet vérifié',
  ),
  'msg_tosend-tolab_request' => 
  array (
    'title' => ' The request was marked as "sent to the lab".',
    'description' => 'La demande a été marquée comme "envoyée au labo"',
    'lien' => '',
  ),
  'msg_rembourser_request' => 
  array (
    'title' => 'The request has been marked as "reimbursed".',
    'description' => 'La demande a été marquée comme "remboursée"',
    'lien' => 'fiche de remboursement',
  ),
  'msg_relancer_request' => 
  array (
    'title' => 'The request has been sent again to the Labo\' Manager',
    'description' => 'La demande a été relancée au Responsable Labo',
    'lien' => 'onglet à envoyer au labo',
  ),
  'msg_payer_request' => 
  array (
    'title' => 'The request has been marked as "paid".',
    'description' => 'La demande a été marquée comme "payée"',
    'lien' => '',
  ),
  'msg_ok_update_account' => 
  array (
    'title' => 'Your account has been updated',
    'description' => 'Votre compte a été mise à jour',
    'lien' => '',
  ),
  'msg_not_update_account' => 
  array (
    'title' => 'Update failed. Your current password is not correct',
    'description' => 'Échec de mise à jour. Votre mot de passe actuel n\'est pas correct',
    'lien' => '',
  ),
  'msg_not_checkbox' => 
  array (
    'title' => 'Please tick the requests',
    'description' => 'Veuillez cocher les demandes',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, acollade',
  ),
  'msg_tosend-tolab_comment' => 
  array (
    'title' => 'The comment has been sent to the lab',
    'description' => 'Le commentaire a été envoyé au labo',
    'lien' => 'onglet à envoyer au labo',
  ),
  'refund_request' => 
  array (
    'title' => 'Request refunded',
    'description' => 'Demande remboursée',
    'lien' => 'voir demande patient',
  ),
  'sent_proof' => 
  array (
    'title' => 'Receipt sent',
    'description' => 'Justificatif envoyé',
    'lien' => 'voir, fiche en attent validation labo',
  ),
  'audit_comment' => 
  array (
    'title' => 'Auditor\'s comment',
    'description' => 'Commentaire vérificateur',
    'lien' => '',
  ),
  'validator_comment' => 
  array (
    'title' => 'Validator comment',
    'description' => 'Commentaire validateur',
    'lien' => '',
  ),
  'labo_comment' => 
  array (
    'title' => 'Lab comment',
    'description' => 'Commentaire labo',
    'lien' => 'onglet à envoyer au labo, onglet à rembourser, onglet remboursé, rejected, onglet toutes',
  ),
  'comment_payment' => 
  array (
    'title' => 'Payment comment',
    'description' => 'Commentaire paiement',
    'lien' => 'acollade, fiche de remboursement',
  ),
  'request_refused' => 
  array (
    'title' => 'Request refused',
    'description' => 'Demande refusée',
    'lien' => 'voir',
  ),
  'validated' => 
  array (
    'title' => 'Validated',
    'description' => 'Validée',
    'lien' => 'fiche de validation',
  ),
  'refused' => 
  array (
    'title' => 'Refused',
    'description' => 'Refusée',
    'lien' => 'dashboard, fiche de verification, fiche de validation, fiche de remboursement',
  ),
  'required' => 
  array (
    'title' => 'Required',
    'description' => 'Requis',
    'lien' => 'fiche de remboursement, mise à jour demande',
  ),
  'see_rib' => 
  array (
    'title' => 'See RIB',
    'description' => 'Voir le RIB',
    'lien' => '',
  ),
  'paied' => 
  array (
    'title' => 'Paid',
    'description' => 'Payée',
    'lien' => 'fiche de remboursement',
  ),
  'done_on' => 
  array (
    'title' => 'Date',
    'description' => 'Fait le',
    'lien' => '',
  ),
  'by' => 
  array (
    'title' => 'By',
    'description' => 'Par',
    'lien' => 'onglet nouvelle, rejected, onglet toutes, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir,
                        onglet nouvelle',
  ),
  'file_not_found' => 
  array (
    'title' => 'The file cannot be found',
    'description' => 'Le fichier est introuvable',
    'lien' => '',
  ),
  'swal_msg_proof_title' => 
  array (
    'title' => 'Pharmaspecific will only reimburse the costs incurred.',
    'description' => 'Seuls les frais saisis seront remboursés par Pharmaspecific.',
    'lien' => 'fiche de remboursement, formulaire étape 2',
  ),
  'swal_msg_proof_content' => 
  array (
    'title' => 'Additional supporting documents that have not been entered will not be taken into account or re-entered by Pharmaspecific staff. No medical data, such as the results of X-rays, biological tests or other examinations should be transmitted. Only receipts or invoices should be sent.',
    'description' => 'Les justificatifs supplémentaires non saisis ne seront pas pris en compte, ni ressaisis par le personnel de Pharmaspecific. Aucune donnée médicale, telle que les résultats des radiographies, de biologie ou d\'autres examens ne doivent pas être transmis. Seuls les justificatifs de frais ou les factures doivent être transmis.',
    'lien' => 'fiche de remboursement, formulaire étape 2',
  ),
  'swal_msg_proof_accept' => 
  array (
    'title' => 'I accept',
    'description' => 'J’accepte',
    'lien' => 'formulaire étape 2',
  ),
  'swal_msg_proof_no' => 
  array (
    'title' => 'No',
    'description' => 'Non',
    'lien' => 'formulaire étape 2',
  ),
  'view_real_sieze' => 
  array (
    'title' => 'View full size',
    'description' => 'Voir en taille réelle',
    'lien' => 'passwordReseted, fiche de verification, aide, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande,
                        fiche en attent validation labo',
  ),
  'view_rib_upload' => 
  array (
    'title' => 'View uploaded bank details',
    'description' => 'Voir le RIB uploadé',
    'lien' => 'formulaire étape 2',
  ),
  'reset_pass_label_heading' => 
  array (
    'title' => 'Please enter your email address.',
    'description' => 'Merci de saisir votre adresse email.',
    'lien' => '',
  ),
  'reset_pass_label_mail_placeholder' => 
  array (
    'title' => 'your email address',
    'description' => 'votre adresse mail',
    'lien' => '',
  ),
  'reset_pass_btn_check' => 
  array (
    'title' => 'Check',
    'description' => 'Vérifier',
    'lien' => '',
  ),
  'title_pp' => 
  array (
    'title' => 'Privacy policy applicable from July 11, 2023',
    'description' => 'Politique de confidentialité applicable à compter du 25 mai 2018',
    'lien' => 'Politique de confidentialité',
  ),
  'date_derniere_connexion' => 
  array (
    'title' => 'Date of last connection',
    'description' => 'Date de la dernière connexion',
    'lien' => '',
  ),
  'email_otherUser' => 
  array (
    'title' => 'Modification failed. This email address is already associated with another user',
    'description' => 'Échec de modification. Cette adresse email est déjà associée à un autre utilisateur',
    'lien' => '',
  ),
  'new_appareil_objet' => 
  array (
    'title' => 'Reconnect to your account',
    'description' => 'Nouvelle connexion à votre compte',
    'lien' => '',
  ),
  'new_appareil_message' => 
  array (
    'title' => 'A new device has just been connected to your patient reimbursement account (Pharmaspecific)',
    'description' => 'Un nouvel appareil vient de se connecter à votre compte remboursement patient (Pharmaspecific)',
    'lien' => '',
  ),
  'new_appareil_heure' => 
  array (
    'title' => 'Time',
    'description' => 'Heure',
    'lien' => '',
  ),
  'new_appareil_nom' => 
  array (
    'title' => 'Device',
    'description' => 'Appareil',
    'lien' => '',
  ),
  'new_appareil_message2' => 
  array (
    'title' => 'To help ensure the security of your account, please change your password if it has not been you.',
    'description' => 'Pour aider à préserver la sécurité de votre compte, s\'il ne s\'agit pas de vous, veuillez modifier votre mot de passe',
    'lien' => '',
  ),
  'insert_msg' => 
  array (
    'title' => 'Write a message',
    'description' => 'Ecrivez un message',
    'lien' => '',
  ),
  'error_msg_nocentre' => 
  array (
    'title' => 'Incorrect centre number or inconsistent with study code',
    'description' => 'N° centre incorrect ou incohérent avec le code étude',
    'lien' => '',
  ),
  'lien_expirer' => 
  array (
    'title' => 'The link has expired',
    'description' => 'Le lien est expiré',
    'lien' => '',
  ),
  'lien_inexistante' => 
  array (
    'title' => 'The link cannot be found',
    'description' => 'Le lien est introuvable',
    'lien' => '',
  ),
  'download' => 
  array (
    'title' => 'Download',
    'description' => 'Télécharger',
    'lien' => '',
  ),
  'intro_software_pp' => 
  array (
    'title' => '1. Presentation of the internet software.',
    'description' => '1. Présentation du logiciel internet.',
    'lien' => 'Politique de confidentialité',
  ),
  '1_preamble' => 
  array (
    'title' => 'In accordance with article 6 of law no. 2004-575 of June 212004 on trust in the digital economy, users of the https://remboursement.pharmaspecific.com internet software are informed of the identity of the various parties involved in its creation and monitoring:',
    'description' => 'En vertu de l\'article 6 de la loi n° 2004-575 du 21 juin 2004 pour la confiance dans l\'économie numérique, 
    il est précisé aux utilisateurs du logiciel internet https://remboursement.pharmaspecific.com l\'identité des différents intervenants dans le cadre de sa réalisation et de son suivi :',
    'lien' => 'Politique de confidentialité',
  ),
  'general_condition' => 
  array (
    'title' => 'Conditions of use of the software and services.',
    'description' => 'Conditions générales d\'utilisation du logiciel et des services proposés.',
    'lien' => 'Politique de confidentialité',
  ),
  'general_condition1' => 
  array (
    'title' => 'The Software constitutes an intellectual work protected by the French Intellectual Property Code and applicable international regulations. The User may not in any way reuse, transfer or exploit for his own account all or part of the elements or works of the Software.',
    'description' => 'Le logiciel constitue une œuvre de l\'esprit protégée par les dispositions du Code de la Propriété Intellectuelle et des Réglementations Internationales applicables.
               L\'Utilisateur ne peut en aucune manière réutiliser, céder ou exploiter pour son propre compte tout ou partie des éléments ou travaux du Logiciel.',
    'lien' => 'Politique de confidentialité',
  ),
  'use_logiciel' => 
  array (
    'title' => 'Use of the ',
    'description' => 'L\'utilisation du logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'use_logiciel1' => 
  array (
    'title' => 'software requires full acceptance of the conditions of use set out below. These conditions of use may be modified or supplemented at any time, and users of the ',
    'description' => 'implique l\'acceptation pleine et entière des conditions générales d\'utilisation ci-après décrites. 
                  Ces conditions d\'utilisation sont susceptibles d\'être modifiées ou complétées à tout moment, les utilisateurs du logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'use_logiciel2' => 
  array (
    'title' => 'software are therefore advised to consult them regularly.',
    'description' => 'sont donc invités à les consulter de manière régulière.',
    'lien' => 'Politique de confidentialité',
  ),
  'use_logiciel3' => 
  array (
    'title' => 'This Internet software is normally accessible to users at any moment. Pharmaspecific may, however, decide to interrupt the service for technical maintenance reasons, and will inform users of the dates and times of the intervention in advance. ',
    'description' => 'Ce logiciel internet est normalement accessible à tout moment aux utilisateurs. Une interruption pour raison de maintenance technique 
            peut être toutefois décidée par Pharmaspecific qui s\'efforcera alors de communiquer préalablement aux utilisateurs les dates et heures de l\'intervention. Le logiciel web',
    'lien' => 'Politique de confidentialité',
  ),
  'use_logiciel4' => 
  array (
    'title' => 'web software is regularly updated by Pharmaspecific. Likewise, the legal notices may be modified at any time: they are nevertheless the obligation of the user, who is invited to refer to them as often as possible in order to take cognizance of them.',
    'description' => 'est mis à jour régulièrement par Pharmaspecific. De la même façon, les mentions légales peuvent être modifiées à tout moment : 
              elles s\'imposent néanmoins à l\'utilisateur qui est invité à s\'y référer le plus souvent possible afin d\'en prendre connaissance.',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service' => 
  array (
    'title' => 'Description of services provided.',
    'description' => 'Description des services fournis.',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service1' => 
  array (
    'title' => 'The purpose of the ',
    'description' => 'Le logiciel internet',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service2' => 
  array (
    'title' => 'internet software is to enable the transmission of expense reimbursement requests as part of research studies.',
    'description' => 'a pour objet de permettre la transmission des demandes de remboursement de frais dans le cadre d\'étude de recherche.',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service3' => 
  array (
    'title' => 'All information provided on the ',
    'description' => 'Toutes les informations indiquées sur le logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service4' => 
  array (
    'title' => 'software is given as an indication, and is subject to change. In addition, the information on the ',
    'description' => 'sont données à titre indicatif, et sont susceptibles d\'évoluer. Par ailleurs, les renseignements figurant sur le logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'desc_service5' => 
  array (
    'title' => 'software is not exhaustive. It is given subject to modifications having been made since its publication online. ',
    'description' => 'ne sont pas exhaustifs. Ils sont donnés sous réserve de modifications ayant été apportées depuis leur mise en ligne.',
    'lien' => 'Politique de confidentialité',
  ),
  'data_tech' => 
  array (
    'title' => 'Contractual limitations on technical data.',
    'description' => 'Limitations contractuelles sur les données techniques.',
    'lien' => 'Politique de confidentialité',
  ),
  'data_tech1' => 
  array (
    'title' => 'The software uses JavaScript technology. The Internet software cannot be responsible for any material damage resulting from the use of the software. In addition, the user of the software agrees to access the software using a recent hardware, free of viruses and with a last generation updated browser.',
    'description' => 'Le logiciel Internet ne pourra être tenu responsable de dommages matériels liés à l\'utilisation du logiciel. 
              De plus, l\'utilisateur du logiciel s\'engage à accéder au logiciel en utilisant un matériel récent, ne contenant pas de virus et avec 
              un navigateur de dernière génération mis-à-jour. Le logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'data_tech2' => 
  array (
    'title' => 'software is hosted by a service provider in the territory of the European Union in accordance with the provisions of the General Data Protection Regulation (GDPR: No. 2016-679).',
    'description' => 'Le logiciel est hébergé chez un prestataire sur le territoire de l\'Union Européenne conformément aux dispositions du Règlement 
            Général sur la Protection des Données (RGPD : n° 2016-679).',
    'lien' => 'Politique de confidentialité',
  ),
  'data_tech3' => 
  array (
    'title' => 'The aim is to provide a service that ensures the best rate of accessibility. The host ensures the continuity of its service 24 Hours a day, every day of the year. However, Pharmaspecific reserves the right to interrupt the hosting service for the shortest possible period of time, in particular for the purposes of maintenance, infrastructure improvement, infrastructure failure or if the Services generate traffic considered anomalous.',
    'description' => 'L\'hébergeur assure la continuité de son service 24 heures sur 24, tous les jours de l\'année. 
            Il se réserve néanmoins la possibilité d\'interrompre le service d\'hébergement pour les durées les plus courtes possibles notamment à des fins de maintenance, 
            d\'amélioration de ses infrastructures, de défaillance de ses infrastructures ou si les Prestations et Services génèrent un trafic réputé anormal.',
    'lien' => 'Politique de confidentialité',
  ),
  'data_tech4' => 
  array (
    'title' => 'Pharmaspecific and the host cannot be held responsible in case of malfunction of the Internet network, telephone lines or hardware and telephony, particularly due to network congestion preventing access to the server.',
    'description' => 'Pharmaspecific et l\'hébergeur ne pourront être tenus responsables en cas de dysfonctionnement du réseau Internet, 
              des lignes téléphoniques ou du matériel informatique et de téléphonie lié notamment à l\'encombrement du réseau empêchant l\'accès au serveur.',
    'lien' => 'Politique de confidentialité',
  ),
  'propr_intelec' => 
  array (
    'title' => 'Intellectual property and counterfeiting.',
    'description' => 'Pharmaspecific est propriétaire des droits de propriété intellectuelle et détient les droits d\'usage sur tous les éléments accessibles 
              sur le logiciel internet, notamment les textes, images, graphismes, logos, vidéos, icônes et sons. Toute reproduction, représentation, 
              modification, publication, adaptation de tout ou partie des éléments du logiciel, quel que soit le moyen ou le procédé utilisé, est interdite, 
              sauf autorisation écrite préalable de Pharmaspecific.',
    'lien' => 'Politique de confidentialité',
  ),
  'propr_intelec1' => 
  array (
    'title' => 'Pharmaspecific is the owner of the intellectual property rights and holds the rights of use on all the elements accessible on the internet software, notably texts, images, graphics, logos, videos, icons and sounds. Any reproduction, representation, modification, publication, adaptation of all or part of the elements of the software, whatever the means or process used, is forbidden, except with the prior written authorization of Pharmaspecific.',
    'description' => 'Pharmaspecific est propri&eacute;taire des droits de propri&eacute;t&eacute; intellectuelle et d&eacute;tient 
            les droits d\'usage sur tous les &eacute;l&eacute;ments accessibles sur le logiciel internet, notamment les textes, images, graphismes, logos, 
            vid&eacute;os,ic?nes et sons. Toute reproduction, repr&eacute;sentation, modification, publication, adaptation de tout ou partie des &eacute;l&eacute;ments du logiciel, 
            quel que soit le moyen ou le proc&eacute;d&eacute; utilis&eacute;, est interdite, sauf autorisation &eacute;crite pr&eacute;alable de Pharmaspecific.',
    'lien' => 'Politique de confidentialité',
  ),
  'propr_intelec2' => 
  array (
    'title' => 'Any unauthorized use of the software or of any of the elements it contains will be considered as an infringement and will be pursued in accordance with the provisions of articles L.335-2 et seq. of the French Intellectual Property Code.',
    'description' => ' Toute exploitation non autorisée du logiciel ou de l\'un quelconque des éléments qu\'il contient sera considérée comme constitutive d\'une contrefaçon 
              et poursuivie conformément aux dispositions des articles L.335-2 et suivants du Code de Propriété Intellectuelle.',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable' => 
  array (
    'title' => 'Limitation of liability',
    'description' => 'Limitations de responsabilité.',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable1' => 
  array (
    'title' => ' acts as the developer of the software.',
    'description' => 'agit en tant qu\'editeur du logiciel.',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable2' => 
  array (
    'title' => 'Pharmaspecific may not be held liable for direct or indirect damage caused to the user\'s equipment when accessing the internet software',
    'description' => 'Pharmaspecific ne pourra etre tenu responsable des dommages directs et indirects causes au matériel de l\'utilisateur, lors de l\'accés au logiciel internet',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable3' => 
  array (
    'title' => ' and resulting either from the use of equipment that does not meet the specifications indicated in point 4, or from the appearance of a bug or incompatibility',
    'description' => 'et résultant soit de l\'utilisation d\'un matériel ne répondant pas aux spécifications indiquées au point 4, 
            soit de l\'apparition d\'un bug ou d\'une incompatibilité.',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable4' => 
  array (
    'title' => 'Pharmaspecific cannot be held liable for indirect damages (such as loss of business or loss of opportunity) resulting from the use of the',
    'description' => 'Pharmaspecific ne pourra également ?tre tenu responsable des dommages indirects (tels par exemple qu\'une perte de marché ou perte d\'une chance) 
              consécutifs &agrave; l\'utilisation du logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable5' => 
  array (
    'title' => 'software. Interactive spaces (such as the possibility of asking questions in the Contact area) are available to users.',
    'description' => 'Des espaces interactifs (possibilité de poser des questions dans l\'espace contact) sont &agrave; la disposition des utilisateurs.',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable6' => 
  array (
    'title' => 'reserves the right to delete, without prior notice, any content posted in this area which contravenes French legislation, in particular provisions relating to data protection. If necessary, ',
    'description' => 'se réserve le droit de supprimer, sans mise en demeure préalable, tout contenu déposé; dans cet espace qui contreviendrait à la législation 
                applicable en France, en particulier aux dispositions relatives &agrave; la protection des données. Le cas échéant,',
    'lien' => 'Politique de confidentialité',
  ),
  'limit_responsable7' => 
  array (
    'title' => 'also reserves the right to hold the user civilly and/or criminally liable, particularly in the event of messages of a racist, insulting, defamatory or pornographic nature, whatever the medium used (text, photograph).',
    'description' => 'se réserve également la possibilité; de mettre en cause la responsabilité; civile et/ou pénale de l\'utilisateur, 
              notamment en cas de message &agrave; caractère raciste, injurieux, diffamant, ou pornographique, quel que soit le support utilisé (texte, photographie ?).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel' => 
  array (
    'title' => 'Personal data management.',
    'description' => 'Gestion des données personnelles.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel1' => 
  array (
    'title' => 'The user is informed of the regulations concerning marketing communication, the law of June 21, 2014 for trust in the Digital Economy, the amended Data Protection Act of January 06, 1978 as well as the General Data Protection Regulation (RGPD: n° 2016-679).',
    'description' => 'L\'utilisateur est informé des réglementations concernant la communication marketing, la loi du 21 Juin 2014 pour la confiance dans l\'Economie Numérique, 
              la Loi Informatique et Liberté du 06 Août 2004 ainsi que du Règlement Général sur la Protection des Données (RGPD : n° 2016-679).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel2' => 
  array (
    'title' => 'Data processors',
    'description' => 'Responsables de la collecte des données personnelles',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel3' => 
  array (
    'title' => 'For Personal Data collected as part of the creation of the User\'s personal account and browsing on the Software, Pharmaspecific is the data processor. The Data Controller is the Customer/Ordering Party of Pharmaspecific for whom the data is collected as part of the reimbursement service. As a data processing subcontractor, Pharmaspecific agrees to respect the legal provisions applicable.',
    'description' => 'Pour les Données Personnelles collectées dans le cadre de la création du compte personnel de l\'Utilisateur et de sa navigation sur le Logiciel, 
              le responsable du traitement des Données Personnelles est : Pharmaspecific, représenté par Vanessa MONTANARI, son représentant légal.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel4' => 
  array (
    'title' => 'It is the responsibility of the client to establish the purposes of data processing, to provide patients with complete information on the processing of their personal data, and to maintain a register of data processing that is accurate.',
    'description' => 'En tant que responsable du traitement des données qu\'il collecte, Pharmaspecific s\'engage à respecter le cadre des dispositions légales en vigueur. 
              Il appartient notamment au Donneur d\'ordre d\'établir les finalités de ses traitements de données, de fournir à ses utilisateurs, prospects et onglet études, 
              à partir de la collecte de leurs consentements, une information complète sur le traitement de leurs données personnelles et de maintenir un registre des traitements 
              conforme à la réalité. Chaque fois que Pharmaspecific traite des Données Personnelles, Pharmaspecific prend toutes les mesures raisonnables pour s\'assurer de l\'exactitude 
              et de la pertinence des Données Personnelles au regard des finalités pour lesquelles Pharmaspecific les traite.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel4a' => 
  array (
    'title' => 'Whenever Pharmaspecific processes Personal Data, Pharmaspecific takes all reasonable measures to ensure that the Personal Data is accurate and relevant to the purposes for which Pharmaspecific processes it.',
    'description' => 'Chaque fois que Pharmaspecific traite des Données Personnelles, Pharmaspecific prend toutes les mesures raisonnables pour s\'assurer de l\'exactitude et de la pertinence des Données Personnelles au regard des finalités pour lesquelles Pharmaspecific les traite.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel5' => 
  array (
    'title' => 'Purpose of data collected',
    'description' => 'Finalité des données collectées',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel6' => 
  array (
    'title' => 'may process all or part of the data:',
    'description' => 'est susceptible de traiter tout ou partie des données :',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel6a' => 
  array (
    'title' => 'in order to reimburse expenses in accordance with Article L1121-11 of the French Public Health Code: surname, first name, telephone number, address, e-mail address, type of expense, receipt, amount of expense, bank details.',
    'description' => 'pour effectuer la prestation de remboursement des frais conformément à l’article L1121-11 du Code de la Santé Publique : Nom, prénom, 
            numéro de téléphone, adresse, adresse mail, type de dépense, pièce justificative, coût des dépenses, RIB.',
    'lien' => '',
  ),
  'gestion_personnel7' => 
  array (
    'title' => 'to enable navigation on the Software and the management and traceability of services ordered by the client: connection and usage data, expense reports, etc.',
    'description' => 'Pour permettre la navigation sur le Logiciel et la gestion et la traçabilité des prestations et services commandés par le donneur d\'ordre : 
              données de connexion et d\'utilisation du Logiciel, note de frais etc.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel8' => 
  array (
    'title' => 'to prevent and combat computer fraud (spamming, hacking): hardware used for browsing, IP address, password (hashed), etc. ',
    'description' => 'Pour prévenir et lutter contre la fraude informatique (spamming, hacking?) : matériel informatique utilisé pour la navigation, 
            l\'adresse IP, le mot de passe (hashé)',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel9' => 
  array (
    'title' => 'to improve navigation on the Software: connection and usage data',
    'description' => 'Pour améliorer la navigation sur le Logiciel : données de connexion et d\'utilisation',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel9b' => 
  array (
    'title' => 'to improve service quality: recording of telephone conversations',
    'description' => '',
    'lien' => '',
  ),
  'gestion_personnel10' => 
  array (
    'title' => 'to carry out optional satisfaction surveys on',
    'description' => 'Pour mener des enquêtes de satisfaction facultatives sur',
    'lien' => 'adresse email, privacy',
  ),
  'gestion_personnel11' => 
  array (
    'title' => 'email address',
    'description' => 'adresse email',
    'lien' => 'Adresse email, privacy',
  ),
  'gestion_personnel11b' => 
  array (
    'title' => '',
    'description' => '',
    'lien' => '',
  ),
  'gestion_personnel11a' => 
  array (
    'title' => 'for communication, marketing or sales campaigns (e-mail): first name, surname, company, e-mail address, order history, etc.',
    'description' => 'pour mener des campagnes de communication, marketing ou de vente (mail) : prénom, nom, société, adresse email, historiques des commandes',
    'lien' => '',
  ),
  'gestion_personnel12' => 
  array (
    'title' => 'Pharmaspecific does not sell your personal data to third-party companies. ',
    'description' => 'Pharmaspecific ne commercialise pas vos données personnelles à des sociétés tiers.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel12b' => 
  array (
    'title' => 'We may have an obligation to collect certain Personal Information about you or as a result of a contractual relationship with you. In such cases, 
            failure to provide us with such information may prevent or delay compliance with these obligations.',
    'description' => 'Nous pouvons avoir l\'obligation de collecter certaines Informations personnelles vous concernant ou en conséquence d\'une relation contractuelle qui nous lie. 
            Dans ces cas, le fait de ne pas nous fournir ces informations peut empêcher ou retarder le respect de ces obligations.',
    'lien' => '',
  ),
  'gestion_personnel12c' => 
  array (
    'title' => 'Pharmaspecific may also collect the following categories of Personal Information from third parties for legitimate purposes, such as online advertising agencies, 
              lists of acquired companies, events or conferences, and purchased lists: Last Name, First Name, Address, Email Address, Company Name.',
    'description' => 'Pharmaspecific peut également collecter les catégories suivantes d\'Informations personnelles auprès de tiers, dans le cadre de l’intérêt légitime, 
            comme des agences de publicité en ligne, des listes de sociétés rachetées, de manifestations ou de conférences, 
            et des listes achetées : Nom, Prénom, adresse, adresse e-mail, nom de la société.',
    'lien' => '',
  ),
  'gestion_personnel12d' => 
  array (
    'title' => 'We may enhance or merge your Personal Information with data obtained from third parties for the same purposes for which we use your Personal Information 
              that you have knowingly provided to us.',
    'description' => 'Nous pouvons améliorer ou fusionner vos Informations personnelles avec des données obtenues auprès de tiers aux mêmes fins que celles 
              pour lesquelles nous utilisons vos Informations personnelles que vous nous avez sciemment fournies.',
    'lien' => '',
  ),
  'gestion_personnel13' => 
  array (
    'title' => 'Right of access, rectification and opposition',
    'description' => 'Droit d\'accès, de rectification et d\'opposition',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel14' => 
  array (
    'title' => 'In accordance with current European regulations, Users of ',
    'description' => 'Conformément à la réglementation européenne en vigueur, les Utilisateurs de',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel15' => 
  array (
    'title' => ' have the following rights below:',
    'description' => 'disposent des droits suivants :',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel16' => 
  array (
    'title' => ' right of access (Article 15 RGPD) and rectification (Article 16 RGPD), updating, completion of Users\' data, right to block or delete Users\' personal data (Article 17 RGPD), when they are inaccurate, incomplete, equivocal, outdated, or whose collection, use, communication or storage is prohibited',
    'description' => 'droit d\'accès (article 15 RGPD) et de rectification (article 16 RGPD), de mise à jour, de complétude des données des Utilisateurs 
          droit de verrouillage ou d\'effacement des données des Utilisateurs à caractère personnel (article 17 du RGPD), lorsqu\'elles sont inexactes, incomplètes, 
          équivoques, périmées, ou dont la collecte, l\'utilisation, la communication ou la conservation est interdite',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel17' => 
  array (
    'title' => ' right to withdraw consent at any time (Article 13-2c RGPD)',
    'description' => 'droit de retirer à tout moment un consentement (article 13-2c RGPD)',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel18' => 
  array (
    'title' => ' right to limit the processing of Users\' data (Article 18 RGPD)',
    'description' => 'droit à la limitation du traitement des données des Utilisateurs (article 18 RGPD)',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel19' => 
  array (
    'title' => ' right to oppose the processing of Users\' data (Article 21 RGPD)',
    'description' => 'droit d\'opposition au traitement des données des Utilisateurs (article 21 RGPD)',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel20' => 
  array (
    'title' => ' right to portability of data provided by Users, where such data is subject to automated processing based on their consent or on a contract (Article 20 RGPD)',
    'description' => 'droit à la portabilité des données que les Utilisateurs auront fournies, lorsque ces données font l\'objet de traitements automatisés fondés 
              sur leur consentement ou sur un contrat (article 20 RGPD)',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel21' => 
  array (
    'title' => ' right to define the disposition of Users\' data after their death, and to choose to whom ',
    'description' => 'droit de définir le sort des données des Utilisateurs après leur mort et de choisir à qui',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel22' => 
  array (
    'title' => ' should communicate (or not) their data to a third party designated by themselves.',
    'description' => 'devra communiquer (ou non) ses données à un tiers qu\'ils aura préalablement désigné',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel23' => 
  array (
    'title' => 'Once Pharmaspecific becomes aware of the death of a User, and in the absence of any instructions from the User, Pharmaspecific agrees to destroy the User\'s data, with the exception of data required for evidential purposes or to comply with a legal obligation.',
    'description' => 'Dès que Pharmaspecific a connaissance du décès d\'un Utilisateur et à défaut d\'instructions de sa part, 
                Pharmaspecific s\'engage à détruire ses données, sauf si leur conservation s\'avère nécessaire à des fins probatoires ou pour répondre à une obligation légale.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel24' => 
  array (
    'title' => ' If the User wishes to know how Pharmaspecific uses their Personal Data, request rectification or object to their processing, the User may contact ',
    'description' => 'Si l\'Utilisateur souhaite savoir comment Pharmaspecific utilise ses Données Personnelles, demander à les rectifier ou s\'oppose à leur traitement, 
              l\'Utilisateur peut contacter',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel25' => 
  array (
    'title' => ' in writing at the following address:',
    'description' => 'par écrit à l\'adresse suivante :',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel25a' => 
  array (
    'title' => 'or via ',
    'description' => 'ou via ',
    'lien' => '',
  ),
  'gestion_personnel26' => 
  array (
    'title' => 'In this case, the User must indicate the Personal Data that he would like ',
    'description' => 'Dans ce cas, l\'Utilisateur doit indiquer les Données Personnelles qu\'il souhaiterait que',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel27' => 
  array (
    'title' => ' to correct, update or delete, identifying himself precisely with a copy of an identity document (identity card or passport).',
    'description' => 'corrige, mettre à jour ou supprime, en s\'identifiant précisément avec une copie d\'une pièce d\'identité (carte d\'identité ou passeport).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel28' => 
  array (
    'title' => 'Requests for the deletion of Personal Data will be subject to the obligations imposed on ',
    'description' => 'Les demandes de suppression de Données Personnelles seront soumises aux obligations qui sont imposées à',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel29' => 
  array (
    'title' => ' by law, in particular as regards the retention or archiving of documents. Finally, the users of ',
    'description' => 'par la loi, notamment en matière de conservation ou d\'archivage des documents. Enfin, les Utilisateurs de',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel30' => 
  array (
    'title' => ' may submit a complaint to the authorities responsible for data protection, in particular the CNIL (https://www.cnil.fr/fr/plaintes).',
    'description' => 'peuvent déposer une réclamation auprès des autorités de contrôle, et notamment de la CNIL (https://www.cnil.fr/fr/plaintes).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel31' => 
  array (
    'title' => 'Non-disclosure of personal data',
    'description' => 'Non-communication des données personnelles',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel32' => 
  array (
    'title' => 'The information recorded is reserved for the use of the department(s) concerned and may be communicated to service providers (Pharmaspecific subsidiaries) who may be located outside the European Union. This transmission is destined to the management of the expense reimbursement service. The data is hosted in suitable countries, where the transfer is governed by standard contractual clauses to ensure a sufficient level of protection for personal data. However, Pharmaspecific remains free to choose its own technical and commercial subcontractors provided that they offer sufficient guarantees with regard to the requirements of the General Data Protection Regulation (RGPD: n°2016-679).',
    'description' => 'Les informations enregistrées sont réservées à l\'usage du (ou des) service(s) concerné(s) et peuvent être communiquées 
              à des sociétés prestataires de services (des filiales de Pharmaspecific) qui pourraient se trouver en dehors de l\'Union Européenne. 
              Cette transmission est destinée à la gestion de la prestation de remboursement de frais. L\'hébergement s\'effectue dans des pays adéquats et des pays où 
              le transfert est encadré par les clauses contractuelles types pour s\'assurer d\'un niveau de protection suffisant des données personnelles. 
              Pour autant, Pharmaspecific reste libre du choix de ses sous-traitants techniques et commerciaux à la condition qu\'ils présentent 
              les garanties suffisantes au regard des exigences du Règlement Général sur la Protection des Données (RGPD : n°2016-679).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel33' => 
  array (
    'title' => 'Pharmaspecific undertakes to take all necessary measures to preserve the security of the Information and in particular that it is not communicated to unauthorized persons. However, if an incident affecting the integrity or confidentiality of the user\'s Information is reported to Pharmaspecific, the company must inform the user as soon as possible and communicate the corrective measures taken. Pharmaspecific does not collect any "sensitive data".',
    'description' => 'Pharmaspecific s\'engage à prendre toutes les précautions nécessaires afin de préserver la sécurité des Informations et notamment 
              qu\'elles ne soient pas communiquées à des personnes non autorisées. Cependant, si un incident impactant l\'intégrité ou la confidentialité des Informations 
              de l\'utilisateur est portée à la connaissance de Pharmaspecific, celle-ci devra dans les meilleurs délais informer l\'utilisateur 
              et lui communiquer les mesures de corrections prises. Par ailleurs Pharmaspecific ne collecte aucune “données sensibles”.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel33a' => 
  array (
    'title' => 'The User\'s Personal Data may be processed by subsidiaries of ',
    'description' => 'Les Données Personnelles de l’Utilisateur peuvent être traitées par des filiales de ',
    'lien' => '',
  ),
  'gestion_personnel33b' => 
  array (
    'title' => ' and subcontractors (service providers), exclusively in order to achieve the purposes of this policy.',
    'description' => ' et des sous-traitants (prestataires de services), exclusivement afin de réaliser les finalités de la présente politique.',
    'lien' => '',
  ),
  'gestion_personnel34' => 
  array (
    'title' => 'In accordance with their respective responsibilities and for the purposes described above, the main people who may have access to the user data of  ',
    'description' => 'Dans la limite de leurs attributions respectives et pour les finalit&eacute;s rappel&eacute;es ci-dessus, 
            les principales personnes susceptibles d\'avoir accès aux données des Utilisateurs de',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel35' => 
  array (
    'title' => ' are the staff of the expense reimbursement department.',
    'description' => 'ont principalement les agents du service de remboursement de frais.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel36' => 
  array (
    'title' => 'Types of data collected',
    'description' => 'Types of data collected',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel37' => 
  array (
    'title' => 'With regard to users of the ',
    'description' => 'Concernant les utilisateurs du Logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel38' => 
  array (
    'title' => '  we collect the following data, which will be retained for a maximum period of 6 years:',
    'description' => 'Nous collectons les données suivantes et qui seront conservées pendant une période maximale de 6 ans :',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel39' => 
  array (
    'title' => 'Data from research participants or third-party companies (Taxi, Ambulance): Last name, first name, telephone number, address, e-mail address, type of expense, supporting document, cost of expenses, bank details).',
    'description' => 'Données des participants au recherche ou des entreprises tiers (Taxi, Ambulance, : Nom, prénom, numéro de téléphone, adresse, adresse mail, 
    type de dépense, pièce justificative, coût des dépenses, RIB).',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel39b' => 
  array (
    'title' => 'Health professionals\' data: surname, first name, e-mail address, title, telephone number.',
    'description' => 'Données des professionnels de santé : nom, prénom, adresse mail, titre, numéro de téléphone.',
    'lien' => '',
  ),
  'gestion_personnel40' => 
  array (
    'title' => 'Data of the client Surname, first name, e-mail address, title, telephone number.',
    'description' => 'Données du donneur d\'ordre Nom, prénom, adresse mail, titre, entreprise.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel41' => 
  array (
    'title' => 'We may be legally obliged to collect certain Personal Information about you or as a result of a contractual relationship with you. In such cases, the fact of not providing us with this information may impede or delay compliance with these obligations.',
    'description' => 'Nous pouvons avoir l\'obligation légale de collecter certaines Informations personnelles vous concernant ou en conséquence 
              d\'une relation contractuelle qui nous lie. Dans ces cas, le fait de ne pas nous fournir ces informations peut empêcher ou retarder le respect de ces obligations.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel41b' => 
  array (
    'title' => 'Any telephone recordings we may make are kept for a period not exceeding 6 months.',
    'description' => 'Les enregistrements téléphoniques que nous pourrions réaliser sont conservés pendant une période n’excédant pas 6 mois.',
    'lien' => '',
  ),
  'gestion_personnel42' => 
  array (
    'title' => 'Incident notification',
    'description' => 'Notification d\'incident',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel43' => 
  array (
    'title' => 'Despite our best efforts, no method of transmission over the Internet and no method of electronic storage is completely secure. We therefore cannot guarantee absolute security. If we become aware of a security breach, we will notify the users concerned so that they can take appropriate action. Our incident notification procedures take account of our legal obligations, whether at national or European level. We are committed to keeping our customers fully informed of all issues relating to the security of personal data, and to providing them with all necessary information to help them meet their own regulatory reporting obligations.',
    'description' => 'Quels que soient les efforts fournis, aucune méthode de transmission sur Internet et aucune méthode de stockage électronique n\'est complètement sûre. 
            Nous ne pouvons en conséquence pas garantir une sécurité absolue. Si nous prenions connaissance d\'une brèche de la sécurité, 
            nous avertirions les utilisateurs concernés afin qu\'ils puissent prendre les mesures appropriées. Nos procédures de notification
             d\'incident tiennent compte de nos obligations légales, qu\'elles se situent au niveau national ou européen. Nous nous engageons 
             à informer pleinement nos onglet études de toutes les questions relevant de la sécurité des données personnelles et à leur fournir 
             toutes les informations nécessaires pour les aider à respecter leurs propres obligations réglementaires en matière de reporting.',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel44' => 
  array (
    'title' => 'No personal information concerning the user of the ',
    'description' => 'Aucune information personnelle de l\'utilisateur du logiciel n\'est publiée à l\'insu de l\'utilisateur, 
            échangée, transférée, cédée ou vendue sur un support quelconque à des tiers. Seule l\'hypothèse du rachat de Pharmaspecific 
            ou du service de remboursement de frais et de ses droits permettrait la transmission des dites informations à l\'éventuel acquéreur 
            qui serait à son tour tenu de la même obligation de conservation et de modification des données vis à vis de l\'utilisateur du logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'gestion_personnel45' => 
  array (
    'title' => ' software is published without the user\'s knowledge, or exchanged, transferred, assigned or sold on any support system to third parties. Only in the event of the purchase of Pharmaspecific or of the expense reimbursement service and its rights would the said information be transmitted to the eventual purchaser, who would in turn be under the same obligation to preserve and modify data with regard to the user of the ',
    'description' => 'n\'est publié à l\'insu de l\'utilisateur, échangée, transférée, cédée ou vendue sur un support quelconque à des tiers. 
              Seule l\'hypothese du rachat de Pharmaspecific ou du service de remboursement de frais et de ses droits permettrait la transmission des dites informations 
              à l\'éventuel acquéreur qui serait à son tour tenu de la meme obligation de conservation et de modification des données vis à vis de l\'utilisateur du logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'security' => 
  array (
    'title' => 'Security',
    'description' => 'Sécurité',
    'lien' => 'Politique de confidentialité',
  ),
  'security1' => 
  array (
    'title' => 'To ensure the security and confidentiality of Personal Data, ',
    'description' => 'utilise des réseaux protégés par des dispositifs standards tels que le pare-feu, la pseudonymisation, le cryptage et les mots de passe.',
    'lien' => 'Politique de confidentialité',
  ),
  'security2' => 
  array (
    'title' => ' uses networks protected by standard devices such as firewalls, pseudonymization, encryption and passwords.',
    'description' => 'utilise des r&eacute;seaux prot&eacute;g&eacute;s par des dispositifs standards tels que le pare-feu, 
              la pseudonymisation, le cryptage et les mots de passe.',
    'lien' => 'Politique de confidentialité',
  ),
  'security3' => 
  array (
    'title' => 'When processing Personal Data, https://remboursement.pharmaspecific takes all reasonable measures to protect it against loss, misuse, unauthorized access, disclosure, alteration or destruction.',
    'description' => 'Lors du traitement des Données Personnelles, https://remboursement.pharmaspecific comprend toutes les mesures raisonnables 
            visant à les protéger contre toute perte, utilisation détournée, accès non autorisé, divulgation, altération ou destruction.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies' => 
  array (
    'title' => 'Hypertext links, cookies and internet tags',
    'description' => 'Liens hypertextes ? cookies ? et balises (?tags?) internet',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies1' => 
  array (
    'title' => 'The ',
    'description' => 'Le logiciel',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies2' => 
  array (
    'title' => ' software contains a number of hypertext links to other software, set up with the authorization of Pharmaspecific. However, Pharmaspecific is not in a position to check the content of any such software, and cannot accept any liability in this respect.',
    'description' => 'contient un certain nombre de liens hypertextes vers d\'autres logiciels, mis en place avec l\'autorisation de Pharmaspecific. 
            Cependant, Pharmaspecific n\'a pas la possibilité de vérifier le contenu des logiciels ainsi visités, et n\'assumera en conséquence aucune responsabilité de ce fait.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies3' => 
  array (
    'title' => 'Unless you choose to disable cookies, you accept that the software may use them. You may deactivate these cookies at any time, free of charge, using the deactivation options provided below, although this may reduce or prevent access to all or part of the Services offered by the software.',
    'description' => 'Sauf si vous décidez de désactiver les cookies, vous acceptez que le logiciel puisse les utiliser. 
            Vous pouvez à tout moment désactiver ces cookies et ce gratuitement à partir des possibilités de désactivation qui vous sont offertes et rappelées ci-après, 
            sachant que cela peut réduire ou empêcher l\'accessibilité à tout ou partie des Services proposés par le logiciel.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies4' => 
  array (
    'title' => 'A "cookie" is a small information file sent to the User\'s browser and stored on the user\'s device (e.g. computer, smartphone) (hereinafter referred to as "Cookies"). This file includes information such as the User\'s domain name, the User\'s Internet service provider, the User\'s operating system, and the date and time of access. Cookies are in no way likely to damage the User\'s device.',
    'description' => 'Un ? cookie ? est un petit fichier d\'information envoy&eacute; sur le navigateur de l\'Utilisateur et enregistr&eacute; 
          au sein du terminal de l\'Utilisateur (ex: ordinateur, smartphone), (ci-apr?s ? Cookies ?). Ce fichier comprend des informations 
          telles que le nom de domaine de l\'Utilisateur, le fournisseur d\'acc?s Internet de l\'Utilisateur, le syst?me d\'exploitation de l\'Utilisateur, 
          ainsi que la date et l\'heure d\'accés. Les Cookies ne risquent en aucun cas d\'endommager le terminal de l\'Utilisateur.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies5' => 
  array (
    'title' => 'Pharmaspecific may process the User\'s information concerning the Software, such as pages consulted and searches carried out. This information enables Pharmaspecific to improve the content of the Software and the User\'s browsing experience.',
    'description' => 'Pharmaspecific est susceptible de traiter les informations de l\'Utilisateur concernant le Logiciel, telles que les pages consultées, 
            les recherches effectuées. Ces informations permettent à Pharmaspecific d\'améliorer le contenu du Logiciel, de la navigation de l\'Utilisateur.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies6' => 
  array (
    'title' => 'Cookies facilitate browsing and/or the provision of services offered by the Software, the User may configure his browser to allow him to decide whether or not he wishes to accept them, so that Cookies are stored in the device or, on the contrary, are rejected, either systematically or depending on the source. The User may also configure his browser software so that acceptance or rejection of Cookies is proposed from time to time, before a Cookie is likely to be recorded in his terminal. ',
    'description' => 'Les Cookies facilitant la navigation et/ou la fourniture des services proposés par le Logiciel, 
            l\'Utilisateur peut configurer son navigateur pour qu\'il lui permette de décider s\'il souhaite ou non les accepter de manière 
            à ce que des Cookies soient enregistrés dans le terminal ou, au contraire, qu\'ils soient rejetés, soit systématiquement, soit selon leur émetteur. 
            L\'Utilisateur peut également configurer son logiciel de navigation de manière à ce que l\'acceptation ou le refus des Cookies lui soient proposés ponctuellement, 
            avant qu\'un Cookie soit susceptible d\'être enregistré dans son terminal.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies7' => 
  array (
    'title' => ' informs the User that, in this case, not all functions of his browser software may be available.',
    'description' => 'informe l\'Utilisateur que, dans ce cas, il se peut que les fonctionnalités de son logiciel de navigation ne soient pas toutes disponibles.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies8' => 
  array (
    'title' => 'If the User refuses to accept cookies on his device or browser, or if the User deletes cookies stored on his device or browser, the User is informed that his browsing and experience on the Software may be limited. This may also be the case when ',
    'description' => 'Si l\'Utilisateur refuse l\'enregistrement de Cookies dans son terminal ou son navigateur, 
              ou si l\'Utilisateur supprime ceux qui y sont enregistrés, l\'Utilisateur est informé que sa navigation et son expérience sur le Logiciel peuvent être limitées. 
              Cela pourrait également être le cas lorsque',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies9' => 
  array (
    'title' => 'or one of its service providers cannot recognize, for technical compatibility purposes, the type of browser used by the device, the language and display settings, or the country from which the device appears to be connected to the Internet.',
    'description' => 'ou l\'un de ses prestataires ne peut pas reconnaître, à des fins de compatibilité technique, le type de navigateur utilisé par le terminal, 
            les paramètres de langue et d\'affichage ou le pays depuis lequel le terminal semble connecté à Internet.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies10' => 
  array (
    'title' => 'Where applicable,',
    'description' => 'Le cas échéant,',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies11' => 
  array (
    'title' => ' declines all responsibility for the consequences associated with the degraded operation of the Software and any services offered by ',
    'description' => 'décline toute responsabilité pour les conséquences liées au fonctionnement dégradé du Logiciel et des services éventuellement proposés par',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies12' => 
  array (
    'title' => ' resulting from (i) the User\'s refusal to accept Cookies (ii) the impossibility for ',
    'description' => 'résultant (i) du refus de Cookies par l\'Utilisateur (ii) de l\'impossibilité pour',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies13' => 
  array (
    'title' => ' to save or consult the Cookies necessary for their operation due to the User\'s choice. To manage Cookies and User choices, the configuration of each browser is different. This is described in the browser\'s help menu, which will indicate how the User can modify his wishes with regard to Cookies.',
    'description' => 'd\'enregistrer ou de consulter les Cookies nécessaires à leur fonctionnement du fait du choix de l\'Utilisateur. 
              Pour la gestion des Cookies et des choix de l\'Utilisateur, la configuration de chaque navigateur est différente. Elle est décrite dans le menu d\'aide du navigateur, 
              qui permettra de savoir de quelle manière l\'Utilisateur peut modifier ses souhaits en matière de Cookies.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies14' => 
  array (
    'title' => 'At any time, the User may choose to express and modify his wishes with regard to Cookies. ',
    'description' => 'À tout moment, l\'Utilisateur peut faire le choix d\'exprimer et de modifier ses souhaits en matière de Cookies.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies14a' => 
  array (
    'title' => 'Finally, by clicking on the icons dedicated to the Twitter, Facebook and Linkedin social networks on the ',
    'description' => 'Enfin, en cliquant sur les icônes dédiées aux réseaux sociaux Twitter, Facebook, Linkedin figurant sur le Site de ',
    'lien' => '',
  ),
  'cookies14b' => 
  array (
    'title' => ' and if the User has accepted the deposit of cookies by continuing to browse the ',
    'description' => ' et si l’Utilisateur a accepté le dépôt de cookies en poursuivant sa navigation sur le Site Internet de ',
    'lien' => '',
  ),
  'cookies14c' => 
  array (
    'title' => 'Twitter, Facebook and Linkedin may also place cookies on your terminals (computer, tablet, mobile phone).',
    'description' => ', Twitter, Facebook, Linkedin peuvent également déposer des cookies sur vos terminaux (ordinateur, tablette, téléphone portable).',
    'lien' => '',
  ),
  'cookies15' => 
  array (
    'title' => ' may also call on the services of external service providers to help it collect and process the information described in this section.',
    'description' => 'pourra en outre faire appel aux services de prestataires externes pour l\'aider à recueillir et traiter les informations décrites dans cette section.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies16' => 
  array (
    'title' => 'These types of cookies are only stored on your device if you give your consent, by continuing your browsing on the ',
    'description' => 'Ces types de cookies ne sont déposés sur vos terminaux qu\'à condition que vous y consentiez, 
            en continuant votre navigation sur le Logiciel Internet ou l\'application mobile de',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies17' => 
  array (
    'title' => ' Internet Software or mobile application. At any time, however, the User may withdraw his consent to ',
    'description' => 'À tout moment, l\'Utilisateur peut néanmoins revenir sur son consentement à ce que',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies18' => 
  array (
    'title' => ' depositing this type of cookie.',
    'description' => 'dépose ce type de cookies.',
    'lien' => 'Politique de confidentialité',
  ),
  'cookies18a' => 
  array (
    'title' => 'Article 9.2. INTERNET TAGS',
    'description' => 'Article 9.2. BALISES (“TAGS”) INTERNET',
    'lien' => '',
  ),
  'cookies18b' => 
  array (
    'title' => 'may occasionally employ web beacons (also known as "tags", action tags, single-pixel GIFs, clear GIFs, invisible GIFs and one-to-one GIFs) 
            and deploy them via a specialist web analytics partner who may be located (and therefore store relevant information, including the User\'s IP address) 
            in a foreign country.',
    'description' => 'peut employer occasionnellement des balises Internet (également appelées « tags », ou balises d’action, GIF à un pixel, GIF transparents, 
            GIF invisibles et GIF un à un) et les déployer par l’intermédiaire d’un partenaire spécialiste d’analyses Web susceptible de se trouver 
            (et donc de stocker les informations correspondantes, y compris l’adresse IP de l’Utilisateur) dans un pays étranger.',
    'lien' => '',
  ),
  'cookies18c' => 
  array (
    'title' => 'These tags are placed both in the online advertisements enabling Internet users to access the Site, and on the various pages of the Site. ',
    'description' => 'Ces balises sont placées à la fois dans les publicités en ligne permettant aux internautes d’accéder au Site, et sur les différentes pages de celui-ci. ',
    'lien' => '',
  ),
  'cookies18d' => 
  array (
    'title' => 'This technology enables ',
    'description' => 'Cette technologie permet à ',
    'lien' => '',
  ),
  'cookies18e' => 
  array (
    'title' => ' to evaluate visitors\' responses to the Site and the effectiveness of its actions (for example, the number 
              of times a page is opened and the information consulted), as well as the use of this Site by the User.',
    'description' => ' d’évaluer les réponses des visiteurs face au Site et l’efficacité de ses actions (par exemple, 
              le nombre de fois où une page est ouverte et les informations consultées), ainsi que l’utilisation de ce Site par l’Utilisateur.',
    'lien' => '',
  ),
  'cookies18f' => 
  array (
    'title' => 'The external service provider may collect information on visitors to the Site and other websites using these tags, 
              compile reports on the activity of the Site for the attention of ',
    'description' => 'Le prestataire externe pourra éventuellement recueillir des informations sur les visiteurs du Site et d’autres sites Internet grâce à ces balises, 
              constituer des rapports sur l’activité du Site à l’attention de ',
    'lien' => '',
  ),
  'cookies18g' => 
  array (
    'title' => 'and to provide other services relating to the use of this site and the Internet.',
    'description' => ', et fournir d’autres services relatifs à l’utilisation de celui-ci et d’Internet.',
    'lien' => '',
  ),
  'droit0' => 
  array (
    'title' => 'Comments',
    'description' => 'Commentaires',
    'lien' => '',
  ),
  'droit0a' => 
  array (
    'title' => 'When you leave a comment on our website, the data entered in the comment form, your IP address and your browser\'s user agent are collected 
                to help us detect undesirable comments.',
    'description' => 'Quand vous laissez un commentaire sur notre site web, les données inscrites dans le formulaire de commentaire, 
              mais aussi votre adresse IP et l’agent utilisateur de votre navigateur sont collectés pour nous aider à la détection des commentaires indésirables.',
    'lien' => '',
  ),
  'droit0b' => 
  array (
    'title' => 'An anonymised string created from your email address (also known as a hash) can be sent to the Gravatar service to check whether you are using it. 
              The Gravatar service\'s confidentiality clauses are available here: https://automattic.com/privacy/. Once your comment has been validated, 
              your profile photo will be publicly visible next to your comment.',
    'description' => 'Une chaîne anonymisée créée à partir de votre adresse de messagerie (également appelée hash) peut être envoyée au service Gravatar 
              pour vérifier si vous utilisez ce dernier. Les clauses de confidentialité du service Gravatar sont disponibles 
              ici : https://automattic.com/privacy/. Après validation de votre commentaire, votre photo de profil sera visible publiquement à coté de votre commentaire.',
    'lien' => '',
  ),
  'droit' => 
  array (
    'title' => 'Applicable law and jurisdiction.',
    'description' => 'Droit applicable et attribution de juridiction.',
    'lien' => 'Politique de confidentialité',
  ),
  'droit1' => 
  array (
    'title' => 'Any dispute arising from the use of the  ',
    'description' => 'Tout litige en relation avec l\'utilisation du logiciel',
    'lien' => '',
  ),
  'droit2' => 
  array (
    'title' => ' software is subject to French law. Except in cases where the law does not allow it, exclusive jurisdiction is given to the competent courts of Créteil.',
    'description' => 'est soumis au droit français. En dehors des cas où la loi ne le permet pas, il est fait attribution exclusive de juridiction aux tribunaux compétents de Créteil.',
    'lien' => 'Politique de confidentialité',
  ),
  'demand_repaied' => 
  array (
    'title' => 'Applicable law and attribution of jurisdiction.',
    'description' => 'Cette demande a ét&è remboursée',
    'lien' => 'voir demande patient',
  ),
  'demand_refused' => 
  array (
    'title' => 'This request was refused',
    'description' => 'Cette demande a étè refusée',
    'lien' => 'voir',
  ),
  'demand_update' => 
  array (
    'title' => 'Update a request',
    'description' => 'Mettre &agrave; jour une demande',
    'lien' => 'mise à jour demande',
  ),
  'tiers' => 
  array (
    'title' => 'Third party',
    'description' => 'Tiers',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement',
  ),
  'payment_name' => 
  array (
    'title' => 'Payment name',
    'description' => 'Nom paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'payment_address' => 
  array (
    'title' => 'Payment address',
    'description' => 'Adresse paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande',
  ),
  'payment_email' => 
  array (
    'title' => 'Payment email',
    'description' => 'Email paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande',
  ),
  'payment_phone' => 
  array (
    'title' => 'Telephone payment',
    'description' => 'Téléphone paiement',
    'lien' => 'fiche de verification, fiche de validation,fiche de remboursement, mise à jour demande',
  ),
  'rib_status' => 
  array (
    'title' => 'IBAN status',
    'description' => 'Statut RIB',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'num_rib' => 
  array (
    'title' => 'IBAN number',
    'description' => 'Numéro RIB',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande',
  ),
  'uploaded_rib' => 
  array (
    'title' => 'IBAN uploaded',
    'description' => 'RIB uploadé;',
    'lien' => 'passwordReseted, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'uploaded_cartegrise' => 
  array (
    'title' => ' Vehicle registration document uploaded',
    'description' => 'Carte Grise uploadé',
    'lien' => '',
  ),
  'verif_demand' => 
  array (
    'title' => 'Checking a request',
    'description' => 'Vérification d\'une demande',
    'lien' => 'fiche de verification',
  ),
  'patient_address' => 
  array (
    'title' => 'Patient\'s address',
    'description' => 'Adresse du Patient',
    'lien' => '',
  ),
  'verified_by' => 
  array (
    'title' => 'Verified by',
    'description' => 'Vérifié par',
    'lien' => '',
  ),
  'receipt_date_demand' => 
  array (
    'title' => 'Date of receipt of a request',
    'description' => 'Date de r&eacute;c&eacute;ption d\'une demande',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'audit_list' => 
  array (
    'title' => 'List of audits',
    'description' => 'Liste audits',
    'lien' => '',
  ),
  'email_address' => 
  array (
    'title' => 'Email address',
    'description' => 'Adresse mail, detailAudit',
    'lien' => '',
  ),
  'modif_date' => 
  array (
    'title' => 'Date of modification',
    'description' => 'Date de modification',
    'lien' => '',
  ),
  'role' => 
  array (
    'title' => ' Role',
    'description' => 'Rôle',
    'lien' => 'onglet utilisateur, mise à jour utilisateur, detailAudit',
  ),
  'roles' => 
  array (
    'title' => 'Roles',
    'description' => 'Rôle',
    'lien' => '',
  ),
  'detail' => 
  array (
    'title' => 'Detail',
    'description' => 'Détail',
    'lien' => '',
  ),
  'ip_address' => 
  array (
    'title' => 'IP address',
    'description' => 'Adresse IP',
    'lien' => 'detailAudit',
  ),
  'detail_audit' => 
  array (
    'title' => 'Audit details',
    'description' => 'Détail audit',
    'lien' => 'detailAudit',
  ),
  'manager_email' => 
  array (
    'title' => 'Email of the person in charge',
    'description' => 'Email du responsable',
    'lien' => '',
  ),
  'modif_detail' => 
  array (
    'title' => 'Modification details',
    'description' => 'Modification details',
    'lien' => '',
  ),
  'detail_line_modif' => 
  array (
    'title' => 'Details of modified line',
    'description' => 'Détail ligne modifiée',
    'lien' => '',
  ),
  'create' => 
  array (
    'title' => 'Create',
    'description' => 'Créer',
    'lien' => 'onglet études, onglet N° centre, onglet utilisateur, onglet barème kilométrique',
  ),
  'modif_etude' => 
  array (
    'title' => 'Modification of the study',
    'description' => 'Modification étude',
    'lien' => 'mise à jour étude',
  ),
  'date_of_raise' => 
  array (
    'title' => 'Reminder dates',
    'description' => 'Dates des relances',
    'lien' => 'onglet à envoyer au labo, onglet à rembourser, onglet remboursé, rejected, onglet toutes, demande de l\'utilisateur',
  ),
  'manage_user_account' => 
  array (
    'title' => 'Users',
    'description' => 'Utilisateurs',
    'lien' => '',
  ),
  'list_user' => 
  array (
    'title' => 'Users list',
    'description' => 'Listes des utilisateurs',
    'lien' => '',
  ),
  'gender' => 
  array (
    'title' => 'Gender',
    'description' => 'Genre',
    'lien' => 'onglet utilisateur, mise à jour utilisateur',
  ),
  'nometprenom' => 
  array (
    'title' => 'Full name',
    'description' => 'Nom et prénom',
    'lien' => 'onglet études',
  ),
  'edit' => 
  array (
    'title' => 'Modify',
    'description' => 'Modifier',
    'lien' => 'mise à jour étude, modifier numero centre, mise à jour utilisateur',
  ),
  'active' => 
  array (
    'title' => 'Activated',
    'description' => 'Activé',
    'lien' => 'onglet utilisateur, mise à jour utilisateur',
  ),
  'desactive' => 
  array (
    'title' => 'Deactivated',
    'description' => 'Desactivé',
    'lien' => 'onglet utilisateur, mise à jour utilisateur',
  ),
  'CHECK_REQUEST' => 
  array (
    'title' => 'Validation of the request',
    'description' => 'Validation demande',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        onglet toutes, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, 
                        mise à jour demande, demande de l\'utilisateur, detailAudit, fiche en attent validation labo, onglet nouvelle',
  ),
  'VALIDATE_REQUEST' => 
  array (
    'title' => 'Validation of request already checked',
    'description' => 'Validation demande déjà; vérifiée',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, detailAudit, fiche en attent validation labo',
  ),
  'VALIDATE_LABO_REQUEST' => 
  array (
    'title' => 'Validation of the request by Lab',
    'description' => 'Validation demande par Labo',
    'lien' => 'voir, detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_REQUEST' => 
  array (
    'title' => 'Refused by the auditor',
    'description' => 'Refusée par le vérificateur',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_LABO_REQUEST' => 
  array (
    'title' => 'Refused by the lab',
    'description' => 'Refusée par le labo',
    'lien' => '',
  ),
  'MODIFY_NEW_REQUEST' => 
  array (
    'title' => 'Modification made',
    'description' => 'Modification réalisée',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'SEND_LABO_REQUEST' => 
  array (
    'title' => 'Send the request to the lab manager',
    'description' => 'Envoi demande au responsable labo',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'ACCEPT_REMB_REQUEST' => 
  array (
    'title' => 'Validation of reimbursement based on customer request',
    'description' => 'Accepte remboursement du demande client',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
          detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_REMB_REQUEST' => 
  array (
    'title' => 'payment refused',
    'description' => 'Refus paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_CHECKED_REQUEST' => 
  array (
    'title' => 'Refused by the validator',
    'description' => 'Refusée par le validateur',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_AFTER_CHECKED_REQUEST' => 
  array (
    'title' => 'Request refused after verification',
    'description' => 'Refus demande après vérification',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'REFUSE_AFTER_VALIDATED_REQUEST' => 
  array (
    'title' => 'Request refused after validation',
    'description' => 'Refus demande après validation',
    'lien' => 'voir',
  ),
  'REFUSE_AFTER_VALIDATED_REQUEST_LABO' => 
  array (
    'title' => 'Request refused after validation of the laboratory',
    'description' => 'Refus demande après validation du laboratoire',
    'lien' => 'voir',
  ),
  'WAITING_REQUEST' => 
  array (
    'title' => 'Modification of \'pending\' request',
    'description' => 'Modification demande en attente',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, detailAudit, 
            fiche en attent validation labo',
  ),
  'VALIDATE_MASSE_NEW_REQUEST' => 
  array (
    'title' => 'Mass validation of new applications',
    'description' => 'Validation en masse des nouvelles demandes',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'UPDATE_MASSE_NEW_REQUEST_WAITING' => 
  array (
    'title' => 'Mass update of requests in pending status',
    'description' => 'Mise à jour en masse des demandes en statut "en attente"',
    'lien' => '',
  ),
  'REFUSE_MASSE_NEW_REQUEST' => 
  array (
    'title' => 'Mass rejection of new applications',
    'description' => 'Refus en masse des nouvelles demandes',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
              detailAudit,fiche en attent validation labo',
  ),
  'FOR_LABO_COMMENT' => 
  array (
    'title' => 'Updated comment for the attention of the Lab',
    'description' => 'Mise à jour du commentaire à l\'attention du Labo',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'administrator' => 
  array (
    'title' => 'Administrator',
    'description' => 'Administrateur',
    'lien' => 'onglet nouvelle, rejected, onglet toutes, onglet utilisateur, onglet Audit trail, passwordReseted,
                        mise à jour utilisateur, detailAudit, onglet nouvelle',
  ),
  'validator' => 
  array (
    'title' => 'Validator',
    'description' => 'Validateur',
    'lien' => 'onglet nouvelle, rejected, onglet toutes, onglet utilisateur, onglet Audit trail, passwordReseted,
                        mise à jour utilisateur, detailAudit, onglet nouvelle',
  ),
  'date_action' => 
  array (
    'title' => 'Action date',
    'description' => 'Date de l\'action',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, 
            detailAudit, fiche en attent validation labo',
  ),
  'user' => 
  array (
    'title' => 'User',
    'description' => 'Utilisateur',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande,
              detailAudit, fiche en attent validation labo',
  ),
  'NEW' => 
  array (
    'title' => 'To be checked',
    'description' => 'À vérifier',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
              onglet toutes,onglet Audit trail, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'CHECKED' => 
  array (
    'title' => 'To be validated',
    'description' => 'À valider',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        onglet toutes, onglet Audit trail, dashboard, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'VALIDATED_PS' => 
  array (
    'title' => 'To be sent to the lab',
    'description' => 'À envoyer au labo',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        onglet toutes, onglet Audit trail, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'PENDING_LABO' => 
  array (
    'title' => 'To be validated by the lab',
    'description' => 'A fiche de verification par labo',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                onglet toutes, onglet Audit trail, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'VALIDATED_LABO' => 
  array (
    'title' => 'To be reimbursed',
    'description' => 'A rembourser',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                onglet toutes, onglet Audit trail, fiche de remboursement, voir demande patient, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'PAID' => 
  array (
    'title' => 'Reimbursed',
    'description' => 'Remboursée',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
              onglet toutes, onglet Audit trail, fiche de remboursement, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'REJECTED' => 
  array (
    'title' => 'Refused',
    'description' => 'Refusée',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
              rejected, onglet toutes, onglet Audit trail, onglet à envoyer au labo, fiche de remboursement, voir demande patient
              voir, mise à jour demande, demande de l\'utilisateur, onglet nouvelle',
  ),
  'REJECTED_VERIF' => 
  array (
    'title' => 'Refused by the auditor',
    'description' => 'Refusée par le vérificateur',
    'lien' => 'onglet nouvelle, onglet vérifié',
  ),
  'REJECTED_VALID' => 
  array (
    'title' => 'Refused by the validator',
    'description' => 'Refusée par le validateur',
    'lien' => 'onglet nouvelle, onglet vérifié',
  ),
  'REJECTED_ADMIN' => 
  array (
    'title' => 'Refused by the administrator',
    'description' => 'Refusée par l\'administrateur',
    'lien' => '',
  ),
  'REJECTED_LABO' => 
  array (
    'title' => 'Refused by the lab',
    'description' => 'Refusée par le labo',
    'lien' => 'onglet nouvelle, onglet vérifié',
  ),
  'detail_action' => 
  array (
    'title' => 'Details of the action',
    'description' => 'Details action',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, detailAudit,
                        fiche en attent validation labo',
  ),
  'first_demand' => 
  array (
    'title' => 'First request',
    'description' => 'Première demande',
    'lien' => 'fiche de verification, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'new_rib' => 
  array (
    'title' => 'New bank details',
    'description' => 'Nouveau RIB',
    'lien' => 'voir demande patient, voir, fiche en attent validation labo, formulaire étape 2',
  ),
  'returning_patient' => 
  array (
    'title' => 'has already made a request',
    'description' => 'Déjà fait une demande auparavant',
    'lien' => 'voir demande patient, voir, fiche en attent validation labo',
  ),
  'returning_tier' => 
  array (
    'title' => 'has already made a request',
    'description' => 'Déjà fait une demande auparavant',
    'lien' => 'voir demande patient, voir, fiche en attent validation labo',
  ),
  'rib' => 
  array (
    'title' => 'IBAN',
    'description' => 'RIB',
    'lien' => 'createUser, acollade, passwordReseted, formulaire étape 2',
  ),
  'retirer' => 
  array (
    'title' => 'Remove',
    'description' => 'Retirer',
    'lien' => '',
  ),
  'contact_us' => 
  array (
    'title' => 'Contact us',
    'description' => 'Nous contacter',
    'lien' => 'onglet nouvelle',
  ),
  'country_select' => 
  array (
    'title' => 'Search for a country and select one of the options below',
    'description' => 'Recherchez un pays et sélectionnez une option ci-dessous',
    'lien' => '',
  ),
  'city_select' => 
  array (
    'title' => 'Search for a city and select one of the options below',
    'description' => 'Recherchez une ville et sélectionnez une option ci-dessous',
    'lien' => '',
  ),
  'all_user' => 
  array (
    'title' => 'All users',
    'description' => 'Tous les utilisateurs',
    'lien' => 'onglet utilisateur',
  ),
  'user_affiche' => 
  array (
    'title' => 'Users displayed',
    'description' => 'Utilisateurs affichés',
    'lien' => 'onglet utilisateur',
  ),
  'all_study' => 
  array (
    'title' => 'All studies',
    'description' => 'Toutes les études',
    'lien' => 'onglet études, onglet N° centre, etude de l\'utilisateur',
  ),
  'study_affiche' => 
  array (
    'title' => 'Studies displayed',
    'description' => 'Études affichées',
    'lien' => 'onglet études, onglet N° centre, etude de l\'utilisateur',
  ),
  'story_change' => 
  array (
    'title' => 'History of changes',
    'description' => 'Historique des changements',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, fiche en attent validation labo',
  ),
  'changeto' => 
  array (
    'title' => ' modified in ',
    'description' => ' modifié en ',
    'lien' => 'dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo, fiche de remboursement, acollade',
  ),
  'data_modified' => 
  array (
    'title' => 'The modified data item(s)',
    'description' => 'Le(s) donnée(s) modifié(e)s',
    'lien' => '',
  ),
  'nature_deplacement' => 
  array (
    'title' => 'Type of journey',
    'description' => 'Nature de déplacement',
    'lien' => '',
  ),
  'demande_update' => 
  array (
    'title' => 'The request has been updated',
    'description' => 'La demande a été mise à jour',
    'lien' => '',
  ),
  'sent_tolab' => 
  array (
    'title' => 'sent to the lab',
    'description' => 'Envoyée au labo',
    'lien' => 'onglet à envoyer au labo',
  ),
  'hello' => 
  array (
    'title' => 'Hello ',
    'description' => 'Bonjour ',
    'lien' => 'login, createUser, dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo,
                        fiche de remboursement',
  ),
  'mail_inscription' => 
  array (
    'title' => 'This e-mail confirms your registration on the reimbursement site.',
    'description' => 'Ce mail permet de confirmer votre inscription sur le site de remboursement',
    'lien' => 'createUser, forget_password',
  ),
  'mail_inscription1' => 
  array (
    'title' => 'Here is your login:',
    'description' => 'Voici votre login et mot de passe :',
    'lien' => 'createUser',
  ),
  'mail_inscription2' => 
  array (
    'title' => 'Your account is not active until you confirm your registration.',
    'description' => 'Votre compte n\'est pas actif tant que vous ne confirmez pas votre inscription.',
    'lien' => 'createUser',
  ),
  'mail_inscription21' => 
  array (
    'title' => 'Your account is not active until the administrator confirms your registration.',
    'description' => 'Votre compte n\'est pas actif tant que l\'administrateur ne confirme pas votre inscription.',
    'lien' => 'createUser',
  ),
  'mail_inscription3' => 
  array (
    'title' => 'Please click here to confirm your registration: ',
    'description' => 'Veuillez cliquer ce lien pour confirmer votre inscription : ',
    'lien' => 'createUser',
  ),
  'mail_inscription4' => 
  array (
    'title' => 'Have a great day!',
    'description' => 'Excellente journée !',
    'lien' => 'login, createUser, dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo
              fiche de remboursement, acollade, formulaire étape 2',
  ),
  'compte_actif' => 
  array (
    'title' => 'Your account is now active. To log in, please follow this link:\'',
    'description' => 'Votre compte est maintenant actif, pour se connecter, veuillez suivre ce lien :',
    'lien' => '',
  ),
  'compte_inactif' => 
  array (
    'title' => 'Activation code error. Please follow this link :\'',
    'description' => 'Erreur du code d\'activation, veuillez suivre ce lien :',
    'lien' => '',
  ),
  'msg_inscription' => 
  array (
    'title' => 'Thank you! Registration successfully completed. Please check your email to activate your account. ',
    'description' => 'Merci! Inscription effectuée avec succès. Veuillez consulter votre mail pour activer votre compte.',
    'lien' => 'createUser',
  ),
  'msg_inscription_echec' => 
  array (
    'title' => 'Registration failed. Please re-register. Thank you!',
    'description' => 'Échec inscription. Veuillez vous réinscrire. Merci!',
    'lien' => 'createUser',
  ),
  'confirmation_compte' => 
  array (
    'title' => 'Confirmation of your account',
    'description' => 'Confirmation de votre compte',
    'lien' => 'createUser',
  ),
  'echec_mail' => 
  array (
    'title' => 'Mail sending failed',
    'description' => 'Échec d\'envoi mail',
    'lien' => 'login, forget_password, onglet à envoyer au labo, acollade ',
  ),
  'compte_security' => 
  array (
    'title' => 'To secure your account on the Pharmaspecific reimbursement site: ',
    'description' => 'Pour la sécurisation de votre compte sur le site de remboursement Pharmaspecific : ',
    'lien' => 'login',
  ),
  'code_toconnect' => 
  array (
    'title' => 'Please use this code to log in',
    'description' => 'Veuillez utiliser ce code pour vous connecter',
    'lien' => 'login',
  ),
  'mdp_reinitialiser' => 
  array (
    'title' => 'Your refund site login password has been reset and your old password has been overwritten.',
    'description' => 'Votre mot de passe de connexion sur le site de remboursement a été réinitialisé et votre ancien mot de passe a été écrasé.',
    'lien' => 'forget_password',
  ),
  'mdp_reinitialiser1' => 
  array (
    'title' => 'Here is your new password:',
    'description' => 'Voici votre nouveau mot de passe :',
    'lien' => 'forget_password',
  ),
  'mdp_reinitialiser2' => 
  array (
    'title' => ' If you want to modify this password, please click this link',
    'description' => 'Si vous voulez modifier ce mot de passe proposé, veuillez cliquer ce lien',
    'lien' => 'forget_password',
  ),
  'recupr_mdp' => 
  array (
    'title' => 'Password recovery',
    'description' => 'Récupération mot de passe',
    'lien' => 'forget_password',
  ),
  'mdp_reinitialiser3' => 
  array (
    'title' => 'Your password has been reset. Please check your email address to see your new password.',
    'description' => 'Votre mot de passe a été réinitialisé. Veuillez vérifier votre adresse email pour voir votre nouveau mot de passe.',
    'lien' => 'forget_password',
  ),
  'mdp_reinitialiser4' => 
  array (
    'title' => 'Your password for logging on to the site :',
    'description' => 'Votre mot de passe de connexion sur le site : a été modifié et le mot de passe proposé par le système a été écrasé.',
    'lien' => 'forget_password',
  ),
  'mdp_reinitialiser5' => 
  array (
    'title' => ' has been changed and the password proposed by the system has been overwritten.',
    'description' => 'Votre mot de passe de connexion sur le site : a été modifié et le mot de passe proposé par le système a été écrasé.',
    'lien' => '',
  ),
  'modif_mdp' => 
  array (
    'title' => 'Change password',
    'description' => 'Votre mot de passe a bien été modifié. Veuillez consulter votre adresse email pour voir ce nouveau mot de passe.',
    'lien' => '',
  ),
  'modif_mdp1' => 
  array (
    'title' => 'Your password has been changed. Please check your email address to see the new password.',
    'description' => 'Modification mot de passe effectuée avec succès. Veuillez consulter votre mail pour les détails de votre mot de passe.',
    'lien' => '',
  ),
  'user_introuvable' => 
  array (
    'title' => 'User not found',
    'description' => 'Utilisateur introuvable.',
    'lien' => 'forget_password',
  ),
  'code_incorrect' => 
  array (
    'title' => 'The code you entered is incorrect.',
    'description' => 'Le code que vous avez inséré est incorrect.',
    'lien' => 'createUser',
  ),
  'user_labo' => 
  array (
    'title' => 'Laboratory user',
    'description' => 'Utilisateur Laboratoire',
    'lien' => 'createUser',
  ),
  'exist_base' => 
  array (
    'title' => 'already exists in the database!',
    'description' => 'Existe déjà dans la base !',
    'lien' => 'createUser',
  ),
  'lecode' => 
  array (
    'title' => 'Here is the code: ',
    'description' => 'Voici le code: ',
    'lien' => 'login',
  ),
  'modif_compte' => 
  array (
    'title' => 'Your account information on the refund site has changed: ',
    'description' => 'Les informations de votre compte sur le site de remboursement ont été modifiées.',
    'lien' => '',
  ),
  'modif_compte1' => 
  array (
    'title' => 'User modification successfully completed. Please check your email for your account details.',
    'description' => 'Modification utilisateur effectuée avec succès. Veuillez consulter votre mail pour les détails de votre compte.',
    'lien' => '',
  ),
  'modif_compte2' => 
  array (
    'title' => 'Changing your account',
    'description' => 'Modification de votre compte.',
    'lien' => '',
  ),
  'modif_compte3' => 
  array (
    'title' => 'User modification failed. Please try again. Thank you so much!',
    'description' => 'Échec modification utilisateur. Veuillez réessayer. Merci!',
    'lien' => '',
  ),
  'suppr' => 
  array (
    'title' => 'Deletion successfully completed',
    'description' => 'Suppression effectuée avec succès',
    'lien' => '',
  ),
  'confirm_retirer' => 
  array (
    'title' => 'Would you like to remove this user',
    'description' => 'Voulez-vous vraiment retirer cet utilisateur',
    'lien' => '',
  ),
  'modif_etude1' => 
  array (
    'title' => 'Study modification successfully completed',
    'description' => 'Modification d\'étude effectuée avec succès',
    'lien' => '',
  ),
  'ajout_etude' => 
  array (
    'title' => 'Add successful study',
    'description' => 'Ajout d\'étude effectué avec succès',
    'lien' => '',
  ),
  'adresse_select' => 
  array (
    'title' => 'Check your address and select from the list below',
    'description' => 'Recherchez votre adresse et sélectionnez parmi la liste ci-dessous',
    'lien' => 'createUser, passwordReseted, fiche de verification',
  ),
  'adresse_complete' => 
  array (
    'title' => 'Full address: (street, town, country)',
    'description' => 'Adresse complète: (rue, ville, pays)',
    'lien' => 'createUser, passwordReseted, formulaire étape 2',
  ),
  'adresse_completes' => 
  array (
    'title' => 'Full address',
    'description' => 'Adresse complète:',
    'lien' => '',
  ),
  'suivi' => 
  array (
    'title' => 'Follow-up of the request',
    'description' => 'Suivi de la demande de remboursement',
    'lien' => '',
  ),
  '5chiffres' => 
  array (
    'title' => 'Please enter the 4 digits',
    'description' => 'Veuillez entrer les 4 chiffres',
    'lien' => '',
  ),
  '10chiffres' => 
  array (
    'title' => 'Please enter a valid telephone number (10 digits)',
    'description' => 'Veuillez entrer un numéro de téléphone valide (10 chiffres)',
    'lien' => '',
  ),
  '25chiffres' => 
  array (
    'title' => 'Please enter a valid IBAN with 25 digits',
    'description' => 'Veuillez entrer un rib valide contenant 25 chiffres',
    'lien' => 'fiche de remboursement',
  ),
  'chiffres' => 
  array (
    'title' => 'Please enter valid numbers',
    'description' => 'Veuillez entrer des chiffres valides',
    'lien' => 'fiche de verification, formulaire étape 2',
  ),
  '5last_chiffres' => 
  array (
    'title' => 'Last 4 digits of your bank details',
    'description' => '4 derniers chiffres de votre RIB',
    'lien' => '',
  ),
  'invalid_champ' => 
  array (
    'title' => 'Please correct the invalid fields',
    'description' => 'Veuillez rectifier les champs invalides',
    'lien' => 'createUser, fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'demandeur' => 
  array (
    'title' => 'Applicant',
    'description' => 'Demandeur',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient,
                        voir, demande de l\'utilisateur, fiche en attent validation labo, onglet nouvelle',
  ),
  'nom_demandeur' => 
  array (
    'title' => 'Applicant\'s name',
    'description' => 'Nom du Demandeur',
    'lien' => 'formulaire étape 2',
  ),
  'prenom_demandeur' => 
  array (
    'title' => 'Applicant\'s first name',
    'description' => 'Prénom du Demandeur',
    'lien' => 'formulaire étape 2',
  ),
  'beneficiaire' => 
  array (
    'title' => 'Beneficiary',
    'description' => 'Bénéficiaire',
    'lien' => 'onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement,
                        voir demande patient, voir, demande de l\'utilisateur, fiche en attent validation labo, onglet nouvelle',
  ),
  'nom_prenom_beneficiaire' => 
  array (
    'title' => 'Last name and first name of Beneficiary',
    'description' => 'Nom et prénom du bénéficiaire',
    'lien' => '',
  ),
  'nom_prenom_demandeur' => 
  array (
    'title' => 'Full name of patient/applicant',
    'description' => 'Nom et prénom du patient/demandeur',
    'lien' => '',
  ),
  'validated_by_labo' => 
  array (
    'title' => 'Validated by the lab',
    'description' => 'Validé par le labo',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'paied_by_labo' => 
  array (
    'title' => 'Paid for by the lab',
    'description' => 'Payé par le labo',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir, fiche en attent validation labo',
  ),
  'rejected_demand' => 
  array (
    'title' => 'Request refused',
    'description' => 'Demande refusée',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'pend_valid_labo' => 
  array (
    'title' => 'Awaiting lab validation',
    'description' => 'En attente validation labo',
    'lien' => 'onglet validé, fiche de verification, fiche de validation, onglet à envoyer au labo, voir demande patient, voir,
              fiche en attent validation labo',
  ),
  'valid_par' => 
  array (
    'title' => 'Validated by',
    'description' => 'Validée par',
    'lien' => '',
  ),
  'verifie_par' => 
  array (
    'title' => 'Verified by',
    'description' => 'Vérifiée par',
    'lien' => '',
  ),
  'le' => 
  array (
    'title' => 'the',
    'description' => 'le',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement',
  ),
  'paiement' => 
  array (
    'title' => 'Payment',
    'description' => 'Paiement',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, fiche en attent validation labo',
  ),
  'patient' => 
  array (
    'title' => 'Patient name',
    'description' => 'Nom du patient',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'a_valid_par' => 
  array (
    'title' => 'To be validated by',
    'description' => 'A fiche de validation par',
    'lien' => '',
  ),
  'rembourser' => 
  array (
    'title' => 'Refund',
    'description' => 'Rembourser',
    'lien' => 'onglet à rembourser, acollade',
  ),
  'user_notin_prs' => 
  array (
    'title' => 'User not registered in PRS',
    'description' => 'Utilisateur non inscrit dans PRS',
    'lien' => '',
  ),
  'statistic' => 
  array (
    'title' => 'Statistics',
    'description' => 'Statistiques',
    'lien' => 'statistique patient, statistique vérificateur',
  ),
  'statistic_patient' => 
  array (
    'title' => 'Patient Statistics',
    'description' => 'Statistiques Patient',
    'lien' => 'statistic_patient, statistique vérificateur',
  ),
  'statistic_verif' => 
  array (
    'title' => 'Statistics Auditor',
    'description' => 'Statistiques Vérificateur',
    'lien' => 'statistique patient, statistique vérificateur',
  ),
  'mois' => 
  array (
    'title' => 'Month',
    'description' => 'Mois',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'annee' => 
  array (
    'title' => 'Year',
    'description' => 'Année',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude, onglet barème kilométrique,
                        création barème kilométrique, mise à jour barème kilométrique',
  ),
  'nb_demande' => 
  array (
    'title' => 'Nb. of requests',
    'description' => 'Nb demandes',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'nb_corrige' => 
  array (
    'title' => 'Nb correction',
    'description' => 'Nb correction',
    'lien' => 'statistique patient, statistique vérificateur',
  ),
  'janv' => 
  array (
    'title' => 'January',
    'description' => 'Janvier',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'fev' => 
  array (
    'title' => 'February',
    'description' => 'Février',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'mars' => 
  array (
    'title' => 'March',
    'description' => 'Mars',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'avr' => 
  array (
    'title' => 'April',
    'description' => 'Avril',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'mai' => 
  array (
    'title' => 'May',
    'description' => 'Mai',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'juin' => 
  array (
    'title' => 'June',
    'description' => 'Juin',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'juil' => 
  array (
    'title' => 'July',
    'description' => 'Juillet',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'aout' => 
  array (
    'title' => 'August',
    'description' => 'Aout',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'sept' => 
  array (
    'title' => 'September',
    'description' => 'Septembre',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'oct' => 
  array (
    'title' => 'October',
    'description' => 'Octobre',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'nov' => 
  array (
    'title' => 'November',
    'description' => 'Novembre',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  'dec' => 
  array (
    'title' => ' December',
    'description' => 'Décembre',
    'lien' => 'statistique patient, statistique vérificateur, onglet bilan etude',
  ),
  '%erreur' => 
  array (
    'title' => 'Error %',
    'description' => 'Erreur %',
    'lien' => 'statistique patient, statistique vérificateur',
  ),
  'creation_study' => 
  array (
    'title' => 'Study creation',
    'description' => 'Création étude',
    'lien' => 'ajout étude',
  ),
  'select_file' => 
  array (
    'title' => 'Choose a file',
    'description' => 'Choisir un fichier',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'Acollade' => 
  array (
    'title' => 'Brace',
    'description' => 'Accolades',
    'lien' => '',
  ),
  'saisie_chiffre_uniquement' => 
  array (
    'title' => 'Fields must be entered using numbers and dashes only.',
    'description' => 'Les champs doivent être saisis avec des chiffres et des tirets uniquement',
    'lien' => '',
  ),
  'justificatif_carte_grise' => 
  array (
    'title' => 'Please add the vehicle registration document (if "own vehicle") as supporting documents',
    'description' => 'Veuillez insérer la carte grise (si véhicule personnel) à vos justificatifs',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'verificator' => 
  array (
    'title' => 'Auditor',
    'description' => 'Vérificateur',
    'lien' => 'onglet nouvelle, rejected, onglet toutes, onglet utilisateur, onglet Audit trail, statistique vérificateur
              fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, mise à jour utilisateur, detailAudit, onglet nouvelle',
  ),
  'commentary_verificator' => 
  array (
    'title' => 'Auditor\'s comment',
    'description' => 'Commentaire du vérificateur',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Request_number' => 
  array (
    'title' => 'Request No.',
    'description' => 'Demande N°',
    'lien' => '',
  ),
  'Date_of_verification' => 
  array (
    'title' => 'Date of verification',
    'description' => 'Date de vérification',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Date_of_validation' => 
  array (
    'title' => 'Validation date',
    'description' => 'Date de validation',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Validator_comment' => 
  array (
    'title' => 'Validator\'s comments',
    'description' => 'Commentaire du validateur',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Laboratory_validation_date' => 
  array (
    'title' => 'Laboratory validation date',
    'description' => 'Date de validation de laboratoire',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Laboratory_validation_dput_passwordate' => 
  array (
    'title' => 'Laboratory validation date',
    'description' => 'Laboratory validation date',
    'lien' => '',
  ),
  'Laboratory_comment' => 
  array (
    'title' => 'Laboratory comment',
    'description' => 'Commentaire du laboratoire',
    'lien' => 'fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande',
  ),
  'Amount_fees_reimburse' => 
  array (
    'title' => 'Amount of expenses to be reimbursed',
    'description' => 'Montant des frais à rembourser',
    'lien' => 'fiche de verification, fiche de validation, fiche de remboursement, mise à jour demande, formulaire étape 2',
  ),
  'upload_copie_RIB' => 
  array (
    'title' => 'Download a copy of your bank details/bank card',
    'description' => 'Télécharger une copie de votre RIB/carte bancaire',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'upload_proof' => 
  array (
    'title' => 'Download your supporting documents',
    'description' => 'Télécharger vos justificatifs',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande',
  ),
  'Name_company_person' => 
  array (
    'title' => 'Name of company or person beneficiary',
    'description' => 'Nom de l\'entreprise ou de la personne bénéficiaire',
    'lien' => 'formulaire étape 2',
  ),
  'adress' => 
  array (
    'title' => 'Address',
    'description' => 'Adresse',
    'lien' => 'forget_password',
  ),
  'recupe_password' => 
  array (
    'title' => 'Recover your password',
    'description' => 'Récupérer votre mot de passe',
    'lien' => 'forget_password',
  ),
  'put_password' => 
  array (
    'title' => 'Enter your recovery e-mail address',
    'description' => 'Saisissez votre adresse e-mail de récupération',
    'lien' => 'forget_password',
  ),
  'put_new_password' => 
  array (
    'title' => 'Enter your new contact details and/or password',
    'description' => 'Saisissez vos nouveaux coordonnées et/ou mot de passe',
    'lien' => 'passwordReseted',
  ),
  'title_infos' => 
  array (
    'title' => 'Your contact details',
    'description' => 'Informations sur vos coordonnées',
    'lien' => 'passwordReseted',
  ),
  'title_infos_password' => 
  array (
    'title' => 'Information about your password',
    'description' => 'Informations sur votre mot de passe',
    'lien' => 'passwordReseted',
  ),
  'modify_your_password' => 
  array (
    'title' => 'Modify your Account',
    'description' => 'Modifier votre Compte',
    'lien' => 'passwordReseted',
  ),
  'confirm_new_request' => 
  array (
    'title' => 'Confirmation of a new request',
    'description' => 'Confirmation d’une nouvelle demande',
    'lien' => 'formulaire étape 2',
  ),
  'payer' => 
  array (
    'title' => 'Payer',
    'description' => 'Payeur',
    'lien' => 'onglet remboursé, rejected, onglet toutes, voir demande patient, voir, acollade, demande de l\'utilisateur',
  ),
  'msg_exist_base' => 
  array (
    'title' => 'The user already exists in the database!',
    'description' => 'Utilisateur existe déjà dans la base !',
    'lien' => 'createUser',
  ),
  'msg_pwd_diff' => 
  array (
    'title' => 'The two passwords aren\'t the same',
    'description' => 'Les mots de passe ne se ressemblent pas',
    'lien' => 'createUser, passwordReseted',
  ),
  'msg_pwd_control' => 
  array (
    'title' => 'Must contain at least 6 characters, 1 uppercase, 1 lowercase, 1 number, 1 special character',
    'description' => 'Doit contenir Minimum 6 caractères, 1 majuscule, 1 minuscule, 1 chiffre, 1 caractère spécial',
    'lien' => 'createUser',
  ),
  'new_request' => 
  array (
    'title' => 'New request',
    'description' => 'Nouvelle demande',
    'lien' => 'onglet nouvelle',
  ),
  'to_validate_by_labo' => 
  array (
    'title' => 'To be validated by Labo',
    'description' => 'À valider par Labo',
    'lien' => '',
  ),
  'selection_row_msg' => 
  array (
    'title' => 'Click on the rows to select or deselect them',
    'description' => 'Cliquer sur les lignes pour les sélectionner ou les désélectionner',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à rembourser, onglet remboursé,
                rejected, onglet toutes, acollade, onglet Audit trail, demande de l\'utilisateur, onglet nouvelle',
  ),
  'type_user' => 
  array (
    'title' => 'PRS User Type',
    'description' => 'Type Utilisateur PRS',
    'lien' => 'createUser, mise à jour utilisateur',
  ),
  'Prestataire' => 
  array (
    'title' => 'Service provider',
    'description' => 'Prestataire',
    'lien' => 'createUser, onglet utilisateur, passwordReseted, mise à jour utilisateur, formulaire étape 2',
  ),
  'Centre_investigation' => 
  array (
    'title' => 'Site',
    'description' => 'Centre d\'investigation',
    'lien' => 'createUser, onglet utilisateur, passwordReseted, mise à jour utilisateur, formulaire étape 2',
  ),
  'CORRECTED' => 
  array (
    'title' => 'Corrected',
    'description' => 'Corrigé',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
              onglet toutes, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement, voir demande patient, voir, demande de l\'utilisateur,
              fiche en attent validation labo, onglet nouvelle',
  ),
  'registration_msg_oldpassword' => 
  array (
    'title' => 'Please enter the password proposed by the system in your email',
    'description' => 'Veuillez saisir votre mot de passe proposé par le système dans votre email',
    'lien' => '',
  ),
  'email_msg_valide' => 
  array (
    'title' => 'Please enter a valid email address',
    'description' => 'Veuillez entrer une adresse email valide',
    'lien' => 'createUser',
  ),
  'init_base' => 
  array (
    'title' => 'Initialisation',
    'description' => 'Initialisation',
    'lien' => '',
  ),
  'import_base' => 
  array (
    'title' => 'Import',
    'description' => 'Importation',
    'lien' => '',
  ),
  'export_base' => 
  array (
    'title' => 'Export',
    'description' => 'Exportation',
    'lien' => '',
  ),
  'Seconde_authentification' => 
  array (
    'title' => 'Second authentication',
    'description' => 'Seconde authentification',
    'lien' => 'second_login',
  ),
  'confirm_inscription' => 
  array (
    'title' => 'Do you really want to send in your registration?',
    'description' => 'Voulez-vous vraiment envoyer votre inscription ?',
    'lien' => 'createUser',
  ),
  'strong_password' => 
  array (
    'title' => 'Strong password',
    'description' => 'Mot de passe fort',
    'lien' => 'createUser',
  ),
  'cout_zero' => 
  array (
    'title' => 'Enter the cost of zero expenditure.',
    'description' => 'Renseigner le coût de la dépense zéro.',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande, paramétrage études, formulaire étape 2',
  ),
  'verif_adresse_email' => 
  array (
    'title' => 'Recheck my e-mail address',
    'description' => 'Revérifier mon adresse mail',
    'lien' => 'createUser',
  ),
  'Editing' => 
  array (
    'title' => 'Click here to edit the password entry fields',
    'description' => 'Cliquez ici pour éditer les zones de saisie du mot de passe',
    'lien' => 'passwordReseted',
  ),
  'form_demand_pdf' => 
  array (
    'title' => 'PDF application form',
    'description' => 'Formulaire de demande PDF',
    'lien' => '',
  ),
  'titre_etude_pdf' => 
  array (
    'title' => 'STUDY %s - ',
    'description' => 'ETUDE %s - ',
    'lien' => 'pdf_demande',
  ),
  'titre_demande_pdf' => 
  array (
    'title' => 'APPLICATION N°: %s FORM FOR CLAIM FOR REIMBURSEMENT IN THE CONTEXT OF A CLINICAL STUDY ',
    'description' => 'DEMANDE N. : %s<br>FORMULAIRE DE DEMANDE DE REMBOURSEMENT<br>DANS LE CADRE D\'UNE ETUDE CLINIQUE',
    'lien' => 'pdf_demande',
  ),
  'adresse_pdf' => 
  array (
    'title' => 'PHARMASPECIFIC - Patient reimbursement',
    'description' => 'PHARMASPECIFIC - Remboursement Patient',
    'lien' => 'acollade, pdf_demande',
  ),
  'infos0_pdf' => 
  array (
    'title' => 'Reimbursement will be made by bank transfer (enclose a bank details form), after validation by the promoter.   ',
    'description' => 'Le remboursement sera effectué par virement (joindre un RIB), après validation du promoteur',
    'lien' => 'acollade, pdf_demande',
  ),
  'infos_pdf' => 
  array (
    'title' => 'If you have any request for information about your refund, please contact Pharmaspecific ',
    'description' => 'Pour toute question concernant votre remboursement, veuillez contacter Pharmaspecific',
    'lien' => 'acollade, pdf_demande',
  ),
  'infos1_pdf' => 
  array (
    'title' => 'on 09 72 57 48 30 between 7am-11am and 12pm-4pm',
    'description' => 'au 09 72 57 48 30 entre 7h-11h et 12h-16h',
    'lien' => 'acollade, pdf_demande',
  ),
  'infos2_pdf' => 
  array (
    'title' => 'Confidential Patient Identification',
    'description' => 'Identification Confidentielle du Patient',
    'lien' => 'pdf_demande',
  ),
  'infos3_pdf' => 
  array (
    'title' => 'Centre number',
    'description' => 'Num&eacute;ro du Centre',
    'lien' => 'pdf_demande',
  ),
  'infos4_pdf' => 
  array (
    'title' => 'Patient number',
    'description' => 'Num&eacute;ro du Patient',
    'lien' => 'pdf_demande',
  ),
  'infos5_pdf' => 
  array (
    'title' => 'Patient\'s initials',
    'description' => 'Initiales du Patient',
    'lien' => 'pdf_demande',
  ),
  'infos6_pdf' => 
  array (
    'title' => 'The Applicant',
    'description' => 'Le Demandeur',
    'lien' => 'pdf_demande',
  ),
  'infos66_pdf' => 
  array (
    'title' => 'The Patient',
    'description' => 'Le Patient',
    'lien' => 'pdf_demande',
  ),
  'infos7_pdf' => 
  array (
    'title' => 'Payment Information',
    'description' => 'Informations Concernant le Paiement',
    'lien' => 'pdf_demande',
  ),
  'infos88_pdf' => 
  array (
    'title' => 'To my attention',
    'description' => 'A mon attention',
    'lien' => 'pdf_demande',
  ),
  'infos8_pdf' => 
  array (
    'title' => 'To be paid by the patient',
    'description' => 'A fiche de remboursement au patient',
    'lien' => 'pdf_demande',
  ),
  'infos9_pdf' => 
  array (
    'title' => 'The Beneficiary',
    'description' => 'Le Bénéficiaire',
    'lien' => 'pdf_demande',
  ),
  'infos10_pdf' => 
  array (
    'title' => 'Telephone number',
    'description' => 'Numéro de t&éléphone',
    'lien' => 'pdf_demande',
  ),
  'infos11_pdf' => 
  array (
    'title' => 'Address',
    'description' => 'Adresse',
    'lien' => 'pdf_demande',
  ),
  'infos12_pdf' => 
  array (
    'title' => ' Type of expenditure',
    'description' => 'Nature de la Dépense',
    'lien' => 'pdf_demande',
  ),
  'infos13_pdf' => 
  array (
    'title' => 'Date of visit',
    'description' => 'Date de la Visite',
    'lien' => 'pdf_demande',
  ),
  'infos14_pdf' => 
  array (
    'title' => 'Cost in Euros',
    'description' => 'Cout en Euros',
    'lien' => 'pdf_demande',
  ),
  'infos15_pdf' => 
  array (
    'title' => 'Amount to be reimbursed (incl. VAT) in Euros',
    'description' => 'Montant a Rembourser (ttc) en Euros',
    'lien' => 'pdf_demande',
  ),
  'infos16_pdf' => 
  array (
    'title' => 'Follow-up on the validation of the Status Request : ',
    'description' => 'Suivi de la validation de la Demande &agrave;  statut : ',
    'lien' => 'pdf_demande',
  ),
  'infos17_pdf' => 
  array (
    'title' => 'Check',
    'description' => 'V&eacute;rification',
    'lien' => 'pdf_demande',
  ),
  'infos18_pdf' => 
  array (
    'title' => 'Validation',
    'description' => 'Validation',
    'lien' => 'pdf_demande',
  ),
  'infos19_pdf' => 
  array (
    'title' => 'Laboratory validation',
    'description' => 'Validation du Laboratoire',
    'lien' => 'pdf_demande',
  ),
  'infos20_pdf' => 
  array (
    'title' => 'Payment',
    'description' => 'Paiement',
    'lien' => 'pdf_demande',
  ),
  'infos22_pdf' => 
  array (
    'title' => 'Refusal',
    'description' => 'Refus',
    'lien' => 'pdf_demande',
  ),
  'infos21_pdf' => 
  array (
    'title' => 'To be paid to a third party',
    'description' => 'A fiche de remboursement &agrave; un tiers',
    'lien' => 'pdf_demande',
  ),
  'infos23_pdf' => 
  array (
    'title' => 'Verified by Pharmaspecific on',
    'description' => 'Vérifiée par Pharmaspecific ',
    'lien' => 'pdf_demande',
  ),
  'infos24_pdf' => 
  array (
    'title' => 'Validated by the laboratory on',
    'description' => 'Validée par le laboratoire ',
    'lien' => 'pdf_demande',
  ),
  'infos25_pdf' => 
  array (
    'title' => 'Validated by Pharmaspecific on',
    'description' => 'Validée par Pharmaspecific ',
    'lien' => 'pdf_demande',
  ),
  'infos26_pdf' => 
  array (
    'title' => ' Refunded on',
    'description' => 'Remboursée le ',
    'lien' => 'pdf_demande',
  ),
  'infos27_pdf' => 
  array (
    'title' => 'Vehicle',
    'description' => 'Véhicule',
    'lien' => 'pdf_demande',
  ),
  'infos28_pdf' => 
  array (
    'title' => 'Refused on',
    'description' => 'Refusée ',
    'lien' => 'pdf_demande',
  ),
  'coche_voir_initial' => 
  array (
    'title' => 'The customer would like to see the initials Patient',
    'description' => 'Le client souhaite voir les initiales Patient',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'affiche_initial' => 
  array (
    'title' => 'See Patient initials',
    'description' => 'Voir les initiales Patient',
    'lien' => 'onglet études',
  ),
  'oui' => 
  array (
    'title' => 'Yes',
    'description' => 'Oui',
    'lien' => 'onglet études',
  ),
  'non' => 
  array (
    'title' => 'No',
    'description' => 'Non',
    'lien' => 'onglet études',
  ),
  'audit_trail' => 
  array (
    'title' => 'Audit trail',
    'description' => 'Audit trail',
    'lien' => '',
  ),
  'action' => 
  array (
    'title' => 'Action',
    'description' => 'Action',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet N° centre, onglet utilisateur,
                        onglet Audit trail,onglet barème kilométrique, demande de l\'utilisateur, detailAudit, onglet nouvelle',
  ),
  'txt_patient' => 
  array (
    'title' => 'Patients',
    'description' => 'Patients',
    'lien' => 'createUser, statistique patient, passwordReseted, formulaire étape 2',
  ),
  'autre_patient' => 
  array (
    'title' => 'Other Patient no.',
    'description' => 'Autre no Patient',
    'lien' => '',
  ),
  'autre_tier' => 
  array (
    'title' => 'Other Tier',
    'description' => 'Autre Tier',
    'lien' => 'formulaire étape 2',
  ),
  'mail_receivemsg_labo0' => 
  array (
    'title' => 'During the ',
    'description' => 'Durant la journée du %s',
    'lien' => '',
  ),
  'mail_receivemsg_labo1' => 
  array (
    'title' => 'You have received %s request(s) bearing the number(s) :',
    'description' => 'Vous avez reçu %s demande(s) de remboursement portant le(s) numéro(s) :',
    'lien' => '',
  ),
  'mail_receivemsg_labo2' => 
  array (
    'title' => 'Please proceed to validation on the Patient Reimbursement website',
    'description' => 'Veuillez procéder à la validation sur le site web de Remboursement Patient',
    'lien' => '',
  ),
  'texte_cordialement' => 
  array (
    'title' => 'Yours sincerely',
    'description' => 'Bien cordialement,',
    'lien' => '',
  ),
  'mail_sujet_labo1' => 
  array (
    'title' => 'Refund request for validation',
    'description' => 'Demande de remboursement pour validation',
    'lien' => '',
  ),
  'notify_extract' => 
  array (
    'title' => 'Do not send extracts containing patients\' initials to the customer',
    'description' => 'Ne pas envoyer d\'extraction contenant les initiales des patients au client',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail',
  ),
  'message_patient' => 
  array (
    'title' => 'Contact the PRS Administrator',
    'description' => 'Contacter l\'Administrateur PRS',
    'lien' => '',
  ),
  'message_administrator' => 
  array (
    'title' => 'Contact the patient PRS',
    'description' => 'Contacter le patient PRS',
    'lien' => '',
  ),
  'txt_administrator' => 
  array (
    'title' => 'Administrator',
    'description' => 'Administrateur',
    'lien' => '',
  ),
  'raison_refus' => 
  array (
    'title' => 'Enter the reason for your refusal.',
    'description' => 'Entrer la raison de votre refus.',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo',
  ),
  'votre_commentaire' => 
  array (
    'title' => 'Your comments here.',
    'description' => 'Votre commentaire ici.',
    'lien' => 'onglet nouvelle, onglet vérifié',
  ),
  'raison_modif' => 
  array (
    'title' => 'Enter the reason of your modification.',
    'description' => 'Entrer la raison de votre modification.',
    'lien' => 'mise à jour demande',
  ),
  'email_payer' => 
  array (
    'title' => 'The request has been reimbursed and a notification e-mail has been sent to the beneficiary.',
    'description' => 'La demande a été remboursée et un mail de notification au bénéficiaire est envoyé.',
    'lien' => 'fiche de remboursement, acollade',
  ),
  'cout' => 
  array (
    'title' => 'Cost',
    'description' => 'Coût',
    'lien' => 'fiche de remboursement, paramétrage études',
  ),
  'msg_email_payer' => 
  array (
    'title' => 'Pharmaspecific notifies you via this email that your request has been paid. Please see below for details:',
    'description' => 'Notification de paiement',
    'lien' => 'fiche de remboursement, acollade',
  ),
  'sujet_msg' => 
  array (
    'title' => 'Payment of your request',
    'description' => 'Sujet du message',
    'lien' => 'fiche de remboursement, acollade',
  ),
  'mdp_expire' => 
  array (
    'title' => 'Your password will expire in',
    'description' => 'Expiration du mot de passe',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes',
  ),
  'mdp_expire1' => 
  array (
    'title' => 'day(s). Please modify it',
    'description' => '%d jour(s). Veuillez le modifier',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes',
  ),
  'mdp_expire_now' => 
  array (
    'title' => 'Your password expire today. Please change it',
    'description' => 'Votre mot de passe est expiré ce jour. Veuillez le modifier',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes',
  ),
  'mdp_expirer' => 
  array (
    'title' => 'Your password has expired. You need to modify it',
    'description' => 'Votre mot de passe est expiré. Vous devez le modifier',
    'lien' => '',
  ),
  'ici' => 
  array (
    'title' => 'here',
    'description' => 'Cliquez ici',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes',
  ),
  'creation_centre' => 
  array (
    'title' => 'Creation site',
    'description' => 'Création centre',
    'lien' => 'ajout numero centre',
  ),
  'ajout_centre' => 
  array (
    'title' => 'Site added successfully',
    'description' => 'Ajout centre effectué avec succès',
    'lien' => '',
  ),
  'modif_centre' => 
  array (
    'title' => 'Site number changed successfully',
    'description' => 'Modification numéro centre effectuée avec succès',
    'lien' => '',
  ),
  'modif_centre1' => 
  array (
    'title' => 'Modification of Site number',
    'description' => 'Modification numéro centre',
    'lien' => '',
  ),
  'mail_notification_arc' => 
  array (
    'title' => 'This e-mail informs you that your study %s, ',
    'description' => 'Ce mail vous informe que votre étude %s,',
    'lien' => '',
  ),
  'mail_notification_arc1' => 
  array (
    'title' => 'the study code is %s',
    'description' => 'dont le code étude %s a été créé..',
    'lien' => '',
  ),
  'mail_notification_refus1' => 
  array (
    'title' => 'This e-mail notifies you that your reimbursement request No. %s ',
    'description' => 'Ce mail notifie que votre demande de remboursement N° %s a été refusée par %s. Le motif du refus : %s.',
    'lien' => 'dashboard, onglet vérifié, onglet validé, onglet à envoyer au labo, fiche de remboursement',
  ),
  'mail_notification_refus2' => 
  array (
    'title' => 'was refused by %s',
    'description' => 'Ce mail notifie que votre demande de remboursement N° %s a été refusée par %s. Le motif du refus : %s.',
    'lien' => 'onglet vérifié , onglet validé , onglet à envoyer au labo , fiche de remboursement , voir demande patient ',
  ),
  'mail_notification_refus3' => 
  array (
    'title' => 'Reason for refusal: %s.',
    'description' => 'Ce mail notifie que votre demande de remboursement N° %s a été refusée par %s. Le motif du refus : %s.',
    'lien' => 'onglet vérifié , onglet validé , onglet à envoyer au labo , fiche de remboursement , voir demande patient ',
  ),
  'faq' => 
  array (
    'title' => 'Frequently asked questions',
    'description' => 'Foire aux Questions',
    'lien' => 'aide',
  ),
  'traitement_encours' => 
  array (
    'title' => 'Please be patient, treatment in progress...',
    'description' => 'Veuillez patienter, traitement en cours...',
    'lien' => 'login, forget_password',
  ),
  'modif_mdp0' => 
  array (
    'title' => 'Your password on the reimbursement site has been changed: ',
    'description' => 'Votre mot de passe sur le site de remboursement a été modifié : ',
    'lien' => '',
  ),
  'modif_mdp2' => 
  array (
    'title' => 'Modification of your password',
    'description' => 'Modification de votre mot de passe',
    'lien' => '',
  ),
  'modif_mdp3' => 
  array (
    'title' => 'Password change failed. Please try again.',
    'description' => 'Echec modification mot de passe. Veuillez r&eacute;essayer.Merci!',
    'lien' => '',
  ),
  'if_modif_mdp' => 
  array (
    'title' => 'Would you like to modify your password?',
    'description' => 'Voulez-vous vraiment modifier votre mot de passe ?',
    'lien' => '',
  ),
  'msg_ok_update_mdp' => 
  array (
    'title' => 'Your password has been updated',
    'description' => 'Votre mot de passe a étè mise à jour',
    'lien' => '',
  ),
  'accompagnateur' => 
  array (
    'title' => 'This expense concerns the companion',
    'description' => 'Cette dépense concerne l\'accompagnateur',
    'lien' => 'onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet Audit trail, fiche de verification, fiche de validation, fiche de remboursement,
                        voir demande patient, voir, mise à jour demande, formulaire étape 2 onglet nouvelle',
  ),
  'title_accompagnateur' => 
  array (
    'title' => 'Companion',
    'description' => 'Accompagnateur',
    'lien' => '',
  ),
  'comm_refus' => 
  array (
    'title' => 'Reason for refusal',
    'description' => 'Motif refus',
    'lien' => '',
  ),
  'txt_msg_patient' => 
  array (
    'title' => 'To enable us to process your request quickly, please specify the number of the request to which your question/remark relates or, 
              failing that, the name of the study, the patient number and the centre number.',
    'description' => 'Pour permettre un traitement rapide de votre demande, nous vous remercions de bien vouloir pr&eacute;ciser le num&eacute;ro de la demande 
              sur laquelle porte votre question/remarque ou, &agrave; d&eacute;faut, le nom de l\'&eacute;tude, le num&eacute;ro de patient, et le num&eacute;ro de centre.',
    'lien' => '',
  ),
  'mail_notification_relance' => 
  array (
    'title' => 'This email is a reminder from Pharmaspecific regarding the reimbursement validation of the following request(s) number(s):',
    'description' => 'Ce mail notifie que Pharmaspecific vous relance la validation de remboursement de(s) N° de demande(s) suivante(s) :',
    'lien' => 'onglet à envoyer au labo',
  ),
  'sujet_notification_relance' => 
  array (
    'title' => 'Refund validation reminder',
    'description' => 'Relance pour validation remboursement',
    'lien' => 'onglet à envoyer au labo',
  ),
  'infos_flash' => 
  array (
    'title' => 'Our switchboard is temporarily unavailable. Please contact us via live chat if necessary. Thank you for your understanding!',
    'description' => 'Notre standard t&eacute;l&eacute;phonique est temporairement indisponible. Merci pour votre compr&eacute;hension 
                et veuillez nous contacter en cas de besoin sur le tchat en direct',
    'lien' => 'onglet nouvelle',
  ),
  'infos_flash1' => 
  array (
    'title' => 'Our switchboard is temporarily unavailable. Thank you for your understanding. If you need to contact us, please log in and use our live chat facility. ',
    'description' => 'Our switchboard is temporarily unavailable. Thank you for your understanding. If you need to contact us, please log in and use our live chat facility. ',
    'lien' => '',
  ),
  'standard' => 
  array (
    'title' => 'As most of our team work from home, we recommend that you contact us by message ("Contact us" button).',
    'description' => 'Notre standard t&eacute;l&eacute;phonique est temporairement indisponible. Merci pour votre compr&eacute;hension 
            et veuillez vous connecter et nous contacter en cas de besoin sur le tchat en direct',
    'lien' => 'onglet nouvelle, onglet nouvelle',
  ),
  'txt_pj_Total' => 
  array (
    'title' => 'Insert a single receipt, if all the expenses entered on this page have been taken into account in this document. 
                  Do not insert additional receipts at the level of the lines entered 
                  (e.g.: If you have an outward and a return journey, you can insert a global outward/return invoice here).',
    'description' => 'Ins&eacute;rer un justificatif total, seulement si votre justificatif concerne toutes les lignes saisies sur cette page 
                  et que vous n\'avez pas ins&eacute;r&eacute; de justificatif sur ces lignes saisies (ex : Si vous avez saisi une ligne taxi aller et une ligne taxi retour, 
                  vous pouvez ins&eacute;rer ici la facture globale Aller/retour )',
    'lien' => 'formulaire étape 2',
  ),
  'select_lignes' => 
  array (
    'title' => 'Please select at least two lines',
    'description' => 'Veuillez choisir au moins deux lignes',
    'lien' => '',
  ),
  'cout_fixeKm' => 
  array (
    'title' => 'Fixed cost per km',
    'description' => 'Cout fixe par km',
    'lien' => 'onglet études, ajout étude, mise à jour étude',
  ),
  'cout_VPkm' => 
  array (
    'title' => 'Cost per km',
    'description' => 'Cout par km',
    'lien' => 'onglet études',
  ),
  'pays' => 
  array (
    'title' => 'Country',
    'description' => 'Pays',
    'lien' => 'acollade, onglet études, ajout étude, mise à jour étude',
  ),
  'bilan_etude' => 
  array (
    'title' => 'Study report',
    'description' => 'Bilan Etude',
    'lien' => '',
  ),
  'nb_dmd_valide_labo' => 
  array (
    'title' => 'No. of validated requests per lab',
    'description' => 'Nb demande validée par labo',
    'lien' => 'onglet bilan etude',
  ),
  'nb_dmd_refuse_labo' => 
  array (
    'title' => 'No. of requests refused per lab',
    'description' => 'Nb demande refusée par labo',
    'lien' => '',
  ),
  'nb_new_dmd' => 
  array (
    'title' => 'No. of new requests',
    'description' => 'Nb nouvelle demande',
    'lien' => 'onglet bilan etude',
  ),
  'date_encours' => 
  array (
    'title' => 'Current date',
    'description' => 'Date en cours',
    'lien' => '',
  ),
  'msg_meme_pwd' => 
  array (
    'title' => 'Your new password is identical to your current password. Please change it',
    'description' => 'Votre nouveau mot de passe est semblable à votre mot de passe actuel. Veuillez le changer',
    'lien' => '',
  ),
  'msg_activation' => 
  array (
    'title' => 'Your account is deactivated. Your administrator has been notified and informed of your login attempt. 
              You will receive an email when the administrator activates your account.',
    'description' => 'Votre compte est désactivé. Votre administrateur est notifié de votre tentative de connexion et vous recevrez un email 
              quand l\'administrateur activera votre compte.',
    'lien' => '',
  ),
  'compte_desactive' => 
  array (
    'title' => 'Inactive user account',
    'description' => 'Compte utilisateur inactif',
    'lien' => 'login',
  ),
  'info_user' => 
  array (
    'title' => 'The following user tries to log in even though his account is deactivated.',
    'description' => 'L\'utilisateur suivant tente de se connecter alors que son compte est désactivé.',
    'lien' => 'login',
  ),
  'activation_user' => 
  array (
    'title' => 'Please activate your account if necessary.',
    'description' => 'Merci d\'activer son compte si nécessaire.',
    'lien' => 'login',
  ),
  'suivi_demande' => 
  array (
    'title' => 'If you would like the beneficiary to be able to track his requests by logging on to PRS, 
              please enter the applicant\'s email address linked to his  PRS account. (optional).',
    'description' => 'Si vous souhaitez que le bénéficiaire puisse suivre ses demandes de remboursement en se connectant sur le PRS, 
              veuillez indiquer l\'adresse email du demandeur utilisée pour son compte PRS. (facultatif).',
    'lien' => '',
  ),
  'new_user' => 
  array (
    'title' => 'Your PRS account.',
    'description' => 'Votre compte sur PRS a été créé pour que vous puissiez suivre vos demandes.',
    'lien' => '',
  ),
  'mail_notif_new_user' => 
  array (
    'title' => 'We\'ve created an account for you on PRS so that you can track  your requests.',
    'description' => 'On vous a créé un compte sur PRS pour que vous puissiez suivre vos demandes.',
    'lien' => '',
  ),
  'modifier_compte' => 
  array (
    'title' => 'Please modify your account.',
    'description' => 'Veuillez modifier votre compte.',
    'lien' => '',
  ),
  'mois_annee_creation' => 
  array (
    'title' => 'Month and year of creation:',
    'description' => 'Mois et année de création:',
    'lien' => 'onglet bilan etude',
  ),
  'pj_non_envoye' => 
  array (
    'title' => 'The attachment: ',
    'description' => 'La pièce jointe',
    'lien' => '',
  ),
  'pj_non_envoye1' => 
  array (
    'title' => 'is not sent, ',
    'description' => 'n\'est pas envoyée, ',
    'lien' => '',
  ),
  'pj_non_envoye2' => 
  array (
    'title' => 'please check it',
    'description' => ' veuillez la vérifier.',
    'lien' => '',
  ),
  'nompatient' => 
  array (
    'title' => 'Patient name: ',
    'description' => 'Nom patient:',
    'lien' => '',
  ),
  'pjrib_non_envoye' => 
  array (
    'title' => 'The IBAN attachment:  ',
    'description' => 'La pièce jointe RIB n\'est pas envoyée, veuillez la vérifier.',
    'lien' => 'createUser',
  ),
  'date_reelle_paiement' => 
  array (
    'title' => 'Actual payment date',
    'description' => 'Date réelle du paiement',
    'lien' => '',
  ),
  'taskOrder' => 
  array (
    'title' => 'Contract',
    'description' => 'Contrat',
    'lien' => '',
  ),
  'changeOrder' => 
  array (
    'title' => 'Amendment',
    'description' => 'Amendement',
    'lien' => '',
  ),
  'purchaseOrder' => 
  array (
    'title' => 'Purchase Order (P.O.)',
    'description' => 'Purchase Order (P.O)',
    'lien' => '',
  ),
  'billCode' => 
  array (
    'title' => 'Bill code',
    'description' => 'Bill code',
    'lien' => '',
  ),
  'dateTaskOrder' => 
  array (
    'title' => 'Date of the contract',
    'description' => 'Date Contrat',
    'lien' => '',
  ),
  'dateChangeOrder' => 
  array (
    'title' => 'Date of the amendment',
    'description' => 'Date Amendement',
    'lien' => '',
  ),
  'datePurchaseOrder' => 
  array (
    'title' => 'Date of the Purchase Order (P.O)',
    'description' => 'Date Purchase Order (P.O)',
    'lien' => '',
  ),
  'justificatifTaskOrder' => 
  array (
    'title' => 'Proof of contract',
    'description' => 'Justificatif contrat',
    'lien' => '',
  ),
  'justificatifChangeOrder' => 
  array (
    'title' => 'Proof amendment',
    'description' => 'Justificatif amendement',
    'lien' => '',
  ),
  'justificatifPurchaseOrder' => 
  array (
    'title' => 'Proof of purchase order',
    'description' => 'Justificatif purchase order',
    'lien' => '',
  ),
  'doublon_demande' => 
  array (
    'title' => 'Attempt to duplicate the request whose Study is :',
    'description' => 'Tentative d\'un doublon de la demande dont l\'Etude est :',
    'lien' => '',
  ),
  'viewhistorique' => 
  array (
    'title' => 'See history',
    'description' => 'Voir historique',
    'lien' => '',
  ),
  'all_historique' => 
  array (
    'title' => 'All history',
    'description' => 'Toutes les historiques',
    'lien' => '',
  ),
  'historique_affiche' => 
  array (
    'title' => 'Histories displayed',
    'description' => 'Historiques Affich&eacute;es',
    'lien' => '',
  ),
  'user_nom' => 
  array (
    'title' => 'User name',
    'description' => 'Nom de l\'utilisateur',
    'lien' => '',
  ),
  'date_modification' => 
  array (
    'title' => 'Budget update date',
    'description' => 'Date de mise à jour du budget',
    'lien' => '',
  ),
  'amount_of_expense_selected' => 
  array (
    'title' => 'Amount of expenses to be reimbursed selected',
    'description' => 'Montant des fraisà rembourser sélectioné;',
    'lien' => 'acollade',
  ),
  '22chiffres' => 
  array (
    'title' => 'Please enter a valid IBAN with 22 digits',
    'description' => 'Veuillez entrer un rib valide contenant 22 chiffres',
    'lien' => '',
  ),
  'msg_doublon' => 
  array (
    'title' => 'Unable to insert request due to duplicate attempt',
    'description' => 'Impossible d\'insérer la demande à cause d\'une tentative de doublon',
    'lien' => '',
  ),
  'beneficiaireAccolade' => 
  array (
    'title' => 'Beneficiary',
    'description' => 'Bénéficiaire',
    'lien' => 'acollade',
  ),
  '20chiffres' => 
  array (
    'title' => 'Please enter a valid  IBAN with 20 digits',
    'description' => 'Veuillez entrer un rib valide contenant 20 chiffres',
    'lien' => '',
  ),
  'note_study_code' => 
  array (
    'title' => 'Please refer to the forms shared by your Site.',
    'description' => 'Veuillez vous référer aux formulaires partagés par votre centre d\'investigation.',
    'lien' => 'createUser',
  ),
  'title' => 
  array (
    'title' => 'Title',
    'description' => 'Titre',
    'lien' => '',
  ),
  'numero_avance' => 
  array (
    'title' => 'Advance number',
    'description' => 'Numero de l\'avance',
    'lien' => '',
  ),
  'montant_avance' => 
  array (
    'title' => 'Amount of advance including VAT',
    'description' => 'Montant de l\'avance TTC',
    'lien' => '',
  ),
  'date_envoie_facture' => 
  array (
    'title' => 'Date of invoice',
    'description' => 'Date de l\'envoie facture',
    'lien' => '',
  ),
  'montant_recu' => 
  array (
    'title' => 'Amount received including VAT',
    'description' => 'Montant réçu TTC',
    'lien' => '',
  ),
  'ecart' => 
  array (
    'title' => 'Difference',
    'description' => 'Ecart',
    'lien' => '',
  ),
  'date_reception_avance' => 
  array (
    'title' => 'Receipt date of the advance ',
    'description' => 'Date de réception avance',
    'lien' => '',
  ),
  'somme_total_avance_recu' => 
  array (
    'title' => 'TOTAL AMOUNT OF THE ADVANCES RECEIVED',
    'description' => 'SOMME TOTAL DES AVANCES RECUES',
    'lien' => '',
  ),
  'somme_avance_recu' => 
  array (
    'title' => 'Total advances received',
    'description' => 'Somme des avances reçu',
    'lien' => '',
  ),
  'somme_total_remboursement_effectue' => 
  array (
    'title' => 'Total amount of reimbursements made',
    'description' => 'Somme total des remboursements effectuées',
    'lien' => '',
  ),
  'Somme_rembourse_20_mois' => 
  array (
    'title' => 'Amount to be repaid on the 20th of the month',
    'description' => 'Somme à rembourser au 20 du mois',
    'lien' => '',
  ),
  'ecart_remboursement_restant' => 
  array (
    'title' => 'Difference (remaining repayments)',
    'description' => 'Ecart (remboursement restant)',
    'lien' => '',
  ),
  'somme_moyenne_rembourse_mois' => 
  array (
    'title' => 'Average amount reimbursed per month',
    'description' => 'Somme moyenne remboursée par mois',
    'lien' => '',
  ),
  'somme_previsionnelle_rembourser_5mois' => 
  array (
    'title' => 'Estimated amount to be repaid for 5 months',
    'description' => 'Somme prévisionnelle à rembourser pour 5 mois',
    'lien' => '',
  ),
  'fond_restant' => 
  array (
    'title' => 'Remaining funds',
    'description' => 'Fond restant',
    'lien' => '',
  ),
  'fond_restant_tresorie_futur' => 
  array (
    'title' => 'Future cash flow',
    'description' => 'Fond restant tresorie futur',
    'lien' => '',
  ),
  'code_etude_inexistant' => 
  array (
    'title' => 'No study code',
    'description' => 'Code etude inexistant',
    'lien' => 'createUser, passwordReseted',
  ),
  'som_facture_faite' => 
  array (
    'title' => 'Billing done',
    'description' => 'Facturation faite',
    'lien' => '',
  ),
  'montant_contrat' => 
  array (
    'title' => 'Contract amount',
    'description' => 'Montant contrat',
    'lien' => '',
  ),
  'fond_restant_commande' => 
  array (
    'title' => 'Remaining funds on the study contract',
    'description' => 'Fond restant sur le contrat de l\'étude',
    'lien' => '',
  ),
  'demande_co' => 
  array (
    'title' => 'CO',
    'description' => 'Demande CO',
    'lien' => '',
  ),
  'tresorie_futur' => 
  array (
    'title' => 'Future cash flow',
    'description' => 'Trésorerie future',
    'lien' => '',
  ),
  'retard_fond' => 
  array (
    'title' => 'Delayed request for funds unpaid',
    'description' => 'Retard demande de fond non payé',
    'lien' => '',
  ),
  'jour' => 
  array (
    'title' => 'Day(s)',
    'description' => 'Jour(s)',
    'lien' => '',
  ),
  'budget_avance' => 
  array (
    'title' => 'Advance budget',
    'description' => 'Budget avance',
    'lien' => '',
  ),
  'budget_facture' => 
  array (
    'title' => 'Service budget',
    'description' => 'Budget prestation',
    'lien' => '',
  ),
  'somme_total_facture_recu' => 
  array (
    'title' => 'TOTAL AMOUNT OF INVOICES RECEIVED',
    'description' => 'SOMME TOTAL DES FACTURES RECUES',
    'lien' => '',
  ),
  'date_reception_montant' => 
  array (
    'title' => 'Reception date of the amount',
    'description' => 'Date réception du montant',
    'lien' => '',
  ),
  'numero_facture' => 
  array (
    'title' => 'Invoice number',
    'description' => 'Numero de la facture',
    'lien' => '',
  ),
  'montant_ttc_facture' => 
  array (
    'title' => 'Invoice amount including VAT',
    'description' => 'Montant TTC de la facture',
    'lien' => '',
  ),
  'montant_ht_facture' => 
  array (
    'title' => 'Invoice amount excluding VAT',
    'description' => 'Montant HT de la facture',
    'lien' => '',
  ),
  'situation' => 
  array (
    'title' => 'Situation',
    'description' => 'Situation',
    'lien' => '',
  ),
  'title_matpe' => 
  array (
    'title' => 'Object of the advance on MATPE',
    'description' => 'Objet Avance MATPE',
    'lien' => '',
  ),
  'title_matpe_prestation' => 
  array (
    'title' => 'Object of the service on MATPE',
    'description' => 'Objet Prestation MATPE',
    'lien' => '',
  ),
  'all_facture' => 
  array (
    'title' => 'All invoices',
    'description' => 'Toutes les factures',
    'lien' => '',
  ),
  'facture_affiche' => 
  array (
    'title' => 'Invoices posted',
    'description' => 'Factures Affichées',
    'lien' => '',
  ),
  'impossible_telecharger' => 
  array (
    'title' => 'Impossible to download the file, please try again',
    'description' => 'Impossible de telecharger le fichier veuillez réessayer',
    'lien' => 'formulaire étape 2',
  ),
  '26chiffres' => 
  array (
    'title' => 'Please enter a valid IBAN with 26 digits',
    'description' => 'Veuillez entrer un rib valide contenant 26 chiffres',
    'lien' => '',
  ),
  'no_request_found_standart' => 
  array (
    'title' => 'No data found',
    'description' => 'Aucune donnée trouvée',
    'lien' => '',
  ),
  'tresorie_jourj' => 
  array (
    'title' => 'Cash position on day  D',
    'description' => 'Trésorerie au jour J',
    'lien' => '',
  ),
  'demande_fond_nonpaye' => 
  array (
    'title' => 'Request for funds undaid',
    'description' => 'Demande de fonds non payé',
    'lien' => '',
  ),
  'avance_fond_appele' => 
  array (
    'title' => 'Cash advances requested',
    'description' => 'Avances de fonds appelées',
    'lien' => '',
  ),
  'paysPaiement' => 
  array (
    'title' => 'Country',
    'description' => 'Pays',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'villePaiement' => 
  array (
    'title' => 'City',
    'description' => 'Ville',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'codepostalPaiement' => 
  array (
    'title' => 'Postal code',
    'description' => 'Code postal',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'ruePaiement' => 
  array (
    'title' => 'Rue',
    'description' => 'Rue',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'bicPaiement' => 
  array (
    'title' => 'BIC',
    'description' => 'BIC',
    'lien' => 'acollade',
  ),
  'name_bank' => 
  array (
    'title' => 'Bank name',
    'description' => 'Nom de la banque',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, fiche en attent validation labo,
                        formulaire étape 2',
  ),
  'dateBillCode' => 
  array (
    'title' => 'Date of the Bill code',
    'description' => 'Date Bill code',
    'lien' => '',
  ),
  'justificatifBillCode' => 
  array (
    'title' => 'Bill code receipt',
    'description' => 'Justificatif Bill code',
    'lien' => '',
  ),
  'historique' => 
  array (
    'title' => 'History',
    'description' => 'Moneda',
    'lien' => '',
  ),
  'historique_change' => 
  array (
    'title' => 'Amendment change history | STUDY CODE:',
    'description' => 'Historique de changement d\'amendement | CODE ETUDE:',
    'lien' => '',
  ),
  'type' => 
  array (
    'title' => 'Type',
    'description' => 'Type',
    'lien' => 'onglet utilisateur',
  ),
  'msg_patient' => 
  array (
    'title' => 'Please select a patient',
    'description' => 'Veuillez choisir un patient',
    'lien' => '',
  ),
  'vu' => 
  array (
    'title' => 'Seen',
    'description' => 'Vu',
    'lien' => '',
  ),
  'non_lu' => 
  array (
    'title' => 'unread',
    'description' => 'non lu',
    'lien' => '',
  ),
  'envoye' => 
  array (
    'title' => 'Sent',
    'description' => 'Envoyé',
    'lien' => '',
  ),
  'copyright' => 
  array (
    'title' => 'Copyright ©',
    'description' => 'Tous droits réservés',
    'lien' => '',
  ),
  'all_reserved' => 
  array (
    'title' => 'All rights reserved',
    'description' => 'All rights reserved',
    'lien' => '',
  ),
  'recherche_clinique' => 
  array (
    'title' => 'Clinical research specialist',
    'description' => 'Spécialiste de la recherche clinique',
    'lien' => '',
  ),
  'ribnotfoundlast' => 
  array (
    'title' => 'Unable to find the RIB file, please tick \"new IBAN\" or \"first request\"',
    'description' => 'Impossible de trouver le fichier RIB, veuillez cocher nouveau rib ou première demande',
    'lien' => 'formulaire étape 2',
  ),
  'ribnotfoundfirst' => 
  array (
    'title' => 'IBAN file not found, please tick \"new IBAN\" or \"already made a request before\"',
    'description' => 'Impossible de trouver le fichier RIB, veuillez cocher nouveau rib ou déjà fait une demande auparavant',
    'lien' => 'formulaire étape 2',
  ),
  'selected_rows' => 
  array (
    'title' => 'selected lines',
    'description' => 'lignes sélectionnées',
    'lien' => 'onglet validé, onglet barème kilométrique',
  ),
  'patienter' => 
  array (
    'title' => 'Please wait...',
    'description' => 'Veuillez patienter...',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, fiche de verification, mise à jour demande, formulaire étape 2',
  ),
  'creation_dateexcel' => 
  array (
    'title' => 'Creation date',
    'description' => 'Date de création',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes',
  ),
  'verification_dateexcel' => 
  array (
    'title' => 'Verification date',
    'description' => 'Date de vérification',
    'lien' => 'onglet vérifié',
  ),
  'commentary_for_laboexcel' => 
  array (
    'title' => 'For the attention of the laboratory',
    'description' => 'A l\'attention du laboratoire',
    'lien' => 'onglet à envoyer au labo, onglet à rembourser, onglet remboursé, rejected, onglet toutes',
  ),
  'date_reelle_paiementexcel' => 
  array (
    'title' => 'Actual date of payment',
    'description' => 'Date réelle du paiement',
    'lien' => '',
  ),
  'cout_fixeKmexcel' => 
  array (
    'title' => 'Fixed cost per km',
    'description' => 'Coût fixe par km',
    'lien' => '',
  ),
  'cout_VPkmexcel' => 
  array (
    'title' => 'Cost per km',
    'description' => 'Coût par km',
    'lien' => '',
  ),
  'budget' => 
  array (
    'title' => 'Budget',
    'description' => 'Budget',
    'lien' => '',
  ),
  'budget_surveillance' => 
  array (
    'title' => 'Monitoring budget',
    'description' => 'Budget surveillance',
    'lien' => '',
  ),
  'cout_par_nature' => 
  array (
    'title' => 'Cost by type',
    'description' => 'Cout par nature',
    'lien' => 'Onglet étude',
  ),
  'symboleRib' => 
  array (
    'title' => 'IBAN symbol',
    'description' => 'Veuillez renseigner le symbole du RIB',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombreRib' => 
  array (
    'title' => 'IBAN length',
    'description' => 'Veuillez entrer un RIB valide contenant chiffres',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombreBic' => 
  array (
    'title' => 'BIC length',
    'description' => 'Veuillez entrer un BIC valide contenant chiffres',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombrePhone' => 
  array (
    'title' => 'Telephone length',
    'description' => 'Veuillez entrer un numéro téléphone valide chiffres',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombreRib_error' => 
  array (
    'title' => 'Please enter the number of the IBANs',
    'description' => 'Veuillez entrer un nombre supérieur à 0',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombrePhone_error' => 
  array (
    'title' => 'Please enter the number of phones',
    'description' => 'Veuillez entrer un nombre supérieur à 0',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombreBic_error' => 
  array (
    'title' => 'Please enter the number of BICs',
    'description' => 'Veuillez entrer un nombre supérieur à 0',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'nombrerib_error1' => 
  array (
    'title' => 'Please enter a valid IBAN containing',
    'description' => 'Veuillez entrer un RIB valide contenant',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'nombrerib_error2' => 
  array (
    'title' => 'characters',
    'description' => 'chiffres',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'nombrebic_error1' => 
  array (
    'title' => 'Please enter the number of BICs',
    'description' => 'Veuillez entrer un BIC valide contenant',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'nombrebic_error2' => 
  array (
    'title' => 'characters',
    'description' => 'chiffres',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'nombrephone_error1' => 
  array (
    'title' => 'Please enter a valid telephone number',
    'description' => 'Veuillez entrer un numéro de téléphone valide',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'nombrephone_error2' => 
  array (
    'title' => 'characters',
    'description' => 'chiffres)',
    'lien' => 'createUser, passwordReseted, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'symboleRib_error' => 
  array (
    'title' => 'Please enter the bank details symbol',
    'description' => 'Veuillez renseigner le symbole du RIB',
    'lien' => 'ajout étude, mise à jour étude',
  ),
  'pays_error' => 
  array (
    'title' => 'Please enter the country',
    'description' => 'Veuillez renseigner le pays',
    'lien' => 'mise à jour demande',
  ),
  'ville_error' => 
  array (
    'title' => 'Please enter the town',
    'description' => 'Veuillez renseigner la ville',
    'lien' => 'mise à jour demande',
  ),
  'codepostal_error' => 
  array (
    'title' => 'Please enter the postcode',
    'description' => 'Veuillez renseigner le code postal',
    'lien' => 'mise à jour demande',
  ),
  'rue_error' => 
  array (
    'title' => 'Please enter the street',
    'description' => 'Veuillez renseigner la rue',
    'lien' => 'mise à jour demande',
  ),
  'nomPaiement_error' => 
  array (
    'title' => 'Please fill in the name',
    'description' => 'Veuillez renseigner le nom',
    'lien' => 'mise à jour demande',
  ),
  'amount_of_expense_excel' => 
  array (
    'title' => 'Amount of expenses to be reimbursed selected',
    'description' => 'Montant des frais à rembourser sélectionné',
    'lien' => 'acollade',
  ),
  'total_amount_select_excel' => 
  array (
    'title' => 'Total amount of selected lines',
    'description' => 'Montant Total des lignes sélectionnées',
    'lien' => 'acollade',
  ),
  'baremekm' => 
  array (
    'title' => 'Kilometric rates',
    'description' => 'Barèmes kilométrique',
    'lien' => '',
  ),
  'baremekmcv' => 
  array (
    'title' => 'Number of horsepower',
    'description' => 'Nombre de chevaux',
    'lien' => 'onglet barème kilométrique',
  ),
  'baremekmcoefficient' => 
  array (
    'title' => 'Cost / mileage rates',
    'description' => 'Coût / barèmes kilométriques',
    'lien' => 'onglet barème kilométrique',
  ),
  'all_cheveaux' => 
  array (
    'title' => 'All horses',
    'description' => 'Toutes les chevaux',
    'lien' => '',
  ),
  'all_baremekm' => 
  array (
    'title' => 'All mileage rates',
    'description' => 'Toutes les barèmes kilométriques',
    'lien' => 'onglet barème kilométrique',
  ),
  'cheveaux_affiche' => 
  array (
    'title' => 'Horses displayed',
    'description' => 'Chevaux affichées',
    'lien' => '',
  ),
  'baremekm_affiche' => 
  array (
    'title' => 'Kilometre rates displayed',
    'description' => 'Barèmes kilométriques affichées',
    'lien' => 'onglet barème kilométrique',
  ),
  'button_modifier' => 
  array (
    'title' => 'Modify',
    'description' => 'Modifier',
    'lien' => 'onglet barème kilométrique',
  ),
  'button_supprimer' => 
  array (
    'title' => 'Delete',
    'description' => 'Supprimer',
    'lien' => '',
  ),
  'nombre_cheveaux' => 
  array (
    'title' => 'Number of horsepower',
    'description' => 'Nombre chevaux',
    'lien' => 'onglet barème kilométrique, création barème kilométrique, mise à jour barème kilométrique',
  ),
  'description_cheveaux' => 
  array (
    'title' => 'Description',
    'description' => 'Description',
    'lien' => '',
  ),
  'modification_cheveaux' => 
  array (
    'title' => 'Modification',
    'description' => 'Modification',
    'lien' => '',
  ),
  'ajout_cheveaux' => 
  array (
    'title' => 'Add',
    'description' => 'Ajout',
    'lien' => '',
  ),
  'modification_coefficient' => 
  array (
    'title' => 'Modification',
    'description' => 'Modification',
    'lien' => 'mise à jour barème kilométrique',
  ),
  'ajout_coefficient' => 
  array (
    'title' => 'Add',
    'description' => 'Ajout',
    'lien' => 'création barème kilométrique',
  ),
  'km_5000' => 
  array (
    'title' => 'Cost (km up to 5,000)',
    'description' => 'Coût (km jusqu\' à 5 000)',
    'lien' => 'onglet barème kilométrique',
  ),
  'km_5000_addition' => 
  array (
    'title' => 'Additional (km up to 5,000)',
    'description' => 'Additionnel (km jusqu\' à 5 000)',
    'lien' => 'onglet barème kilométrique',
  ),
  'km_5000_20000' => 
  array (
    'title' => 'Cost (5,001 to 20,000 km)',
    'description' => 'Coût (5001 à 20000 km)',
    'lien' => 'onglet barème kilométrique',
  ),
  'km_5000_20000_addition' => 
  array (
    'title' => 'Additional (5,001 to 20,000 km)',
    'description' => 'Additionnel (5001 à 20000 km)',
    'lien' => 'onglet barème kilométrique',
  ),
  'km_20000' => 
  array (
    'title' => 'Cost (over 20,000 km)',
    'description' => 'Coût (Plus de 20 000 km)',
    'lien' => 'onglet barème kilométrique',
  ),
  'km_20000_addition' => 
  array (
    'title' => 'Additional (More than 20,000 km)',
    'description' => 'Additionnel (Plus de 20 000 km)',
    'lien' => 'onglet barème kilométrique',
  ),
  'coefficient' => 
  array (
    'title' => 'Cost',
    'description' => 'Coût',
    'lien' => 'création barème kilométrique, mise à jour barème kilométrique',
  ),
  'additionnel' => 
  array (
    'title' => 'Additional',
    'description' => 'Additionnel',
    'lien' => 'création barème kilométrique, mise à jour barème kilométrique',
  ),
  'km_5000_legende' => 
  array (
    'title' => 'km up to 5 000',
    'description' => 'km jusqu\' à 5 000',
    'lien' => 'création barème kilométrique, mise à jour barème kilométrique',
  ),
  'km_5000_20000_legende' => 
  array (
    'title' => '4,001 to 20,000 km',
    'description' => '5001 à 20000 km',
    'lien' => '',
  ),
  'km_20000_legende' => 
  array (
    'title' => 'More than 20,000 km',
    'description' => 'Plus de 20 000 km',
    'lien' => '',
  ),
  'tentative_doublon' => 
  array (
    'title' => 'Attempted duplication',
    'description' => 'Tentative de doublon',
    'lien' => 'création barème kilométrique, mise à jour barème kilométrique',
  ),
  'exemple' => 
  array (
    'title' => 'Example',
    'description' => 'Exemple',
    'lien' => '',
  ),
  'maj_baremekm1' => 
  array (
    'title' => 'Please contact the patient reimbursement service, the mileage scale for the year ',
    'description' => 'Veuillez contacter le service de remboursemment patient, le barème kilométrique pour l\'année ',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'maj_baremekm2' => 
  array (
    'title' => 'is not up to date',
    'description' => ' n\'est pas à jours',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'PAIEMENT_INVALIDE' => 
  array (
    'title' => 'Invalid payment',
    'description' => 'Paiement invalide',
    'lien' => '',
  ),
  '3 CV et moins' => 
  array (
    'title' => '3 CV and less',
    'description' => '3 CV et moins',
    'lien' => '',
  ),
  '4 CV' => 
  array (
    'title' => '4 CV',
    'description' => '4 CV',
    'lien' => '',
  ),
  '5 CV' => 
  array (
    'title' => '5 CV',
    'description' => '5 CV',
    'lien' => '',
  ),
  '6 CV' => 
  array (
    'title' => '6 CV',
    'description' => '6 CV',
    'lien' => '',
  ),
  '7 CV et plus' => 
  array (
    'title' => '7 CV and more',
    'description' => '7 CV et plus',
    'lien' => '',
  ),
  'nombrebic_indiction' => 
  array (
    'title' => 'Please complete with XXX to obtain the 11 characters',
    'description' => 'Veuillez completer par XXX pour obtenir les caractères',
    'lien' => 'formulaire étape 2',
  ),
  'exportError' => 
  array (
    'title' => 'Unable to export',
    'description' => 'Impossible de faire l\'export',
    'lien' => 'acollade',
  ),
  'exportErrorplsRib' => 
  array (
    'title' => 'Some patient numbers have several IBANs.',
    'description' => 'Certains numéro patients ont plusieurs RIB.',
    'lien' => 'acollade',
  ),
  'exportErrorpasdebic' => 
  array (
    'title' => 'Some requests do not have a BIC.',
    'description' => 'Certaines demandes n\'ont pas de BIC.',
    'lien' => 'acollade',
  ),
  'exportErrorrib4' => 
  array (
    'title' => 'Some requests have a 4-digit RIB.',
    'description' => 'Certaines demandes ont de RIB à 4 chiffres.',
    'lien' => 'acollade',
  ),
  'Parametre_etude' => 
  array (
    'title' => 'Setting',
    'description' => 'Paramétrage',
    'lien' => 'onglet études',
  ),
  'Parametre_etude1' => 
  array (
    'title' => 'Study settings',
    'description' => 'Paramétrage Etude',
    'lien' => 'paramétrage études',
  ),
  'Parametre_etude2' => 
  array (
    'title' => 'For all types',
    'description' => 'Pour toutes natures',
    'lien' => 'ajout étude',
  ),
  'condition' => 
  array (
    'title' => 'Condition',
    'description' => 'Condition',
    'lien' => 'paramétrage études',
  ),
  'obligatoire' => 
  array (
    'title' => 'Mandatory',
    'description' => 'Obligatoire',
    'lien' => 'paramétrage études',
  ),
  'sans' => 
  array (
    'title' => 'Without',
    'description' => 'Sans',
    'lien' => 'paramétrage études',
  ),
  'Parametre_etude3' => 
  array (
    'title' => 'Cost of repayment',
    'description' => 'Cost of repayment',
    'lien' => '',
  ),
  'guide_exportation' => 
  array (
    'title' => 'Export guide',
    'description' => 'Guide Exportation',
    'lien' => 'aide',
  ),
  'Action' => 
  array (
    'title' => 'Action',
    'description' => 'Action',
    'lien' => 'paramétrage études',
  ),
  'Supprimer' => 
  array (
    'title' => 'Delete',
    'description' => 'Supprimer',
    'lien' => 'paramétrage études',
  ),
  'addresse' => 
  array (
    'title' => 'Address',
    'description' => 'Addresse',
    'lien' => 'onglet nouvelle',
  ),
  'french' => 
  array (
    'title' => 'French',
    'description' => 'Français',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'anglais' => 
  array (
    'title' => 'English',
    'description' => 'English',
    'lien' => '',
  ),
  'espagnol' => 
  array (
    'title' => 'Spanish',
    'description' => 'Spanish',
    'lien' => '',
  ),
  'english' => 
  array (
    'title' => 'English',
    'description' => 'English',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'spain' => 
  array (
    'title' => 'Spanish',
    'description' => 'Espagnol',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'neerlandais' => 
  array (
    'title' => 'Dutch',
    'description' => 'N&eacute;erlandais',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'allemand' => 
  array (
    'title' => 'German',
    'description' => 'Allemand',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'portugais' => 
  array (
    'title' => 'Portuguese',
    'description' => 'Portugais',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'italien' => 
  array (
    'title' => 'Italian',
    'description' => 'Italien',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'polonais' => 
  array (
    'title' => 'Polish',
    'description' => 'Polonais',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'hongrois' => 
  array (
    'title' => 'Hungarian',
    'description' => 'Hongrois',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'roumain' => 
  array (
    'title' => 'Romanian',
    'description' => 'Roumain',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'tcheque' => 
  array (
    'title' => 'Czech',
    'description' => 'Tchèque',
    'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, 
              Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
  ),
  'error-champ-vide' => 
  array (
    'title' => 'Please complete this field',
    'description' => 'Veuillez renseigner ce champ',
    'lien' => 'inscription',
  ),
  'date_verificateur_accolade' => 
  array (
    'title' => 'Brace verification date',
    'description' => 'Date de v&eacute;rification accolade',
    'lien' => '',
  ),
  'date_validateur_accolade' => 
  array (
    'title' => 'Brace validation date',
    'description' => 'Date de validation accolade',
    'lien' => '',
  ),
  'date_payeur_accolade' => 
  array (
    'title' => 'Brace payment date',
    'description' => 'Date de paiement accolade',
    'lien' => '',
  ),
  'comment_verificateur_accolade' => 
  array (
    'title' => 'Brace auditor\'s commentr',
    'description' => 'Commentaire du v&eacute;rificateur accolade',
    'lien' => '',
  ),
  'comment_validateur_accolade' => 
  array (
    'title' => 'Brace validator\'s comment',
    'description' => 'Commentaire du validateur accolade',
    'lien' => '',
  ),
  'comment_payeur_accolade' => 
  array (
    'title' => 'Brace payer\'s comment  ',
    'description' => 'Commentaire du payeur accolade',
    'lien' => '',
  ),
  '4chiffres' => 
  array (
    'title' => 'Please enter a valid IBAN with 4 digits',
    'description' => 'Veuillez entrer un rib valide contenant 4 chiffres',
    'lien' => '',
  ),
  'verificateur_accolade' => 
  array (
    'title' => 'Brace checker',
    'description' => 'Vérificateur accolade',
    'lien' => '',
  ),
  'validateur_accolade' => 
  array (
    'title' => 'Brace validator',
    'description' => 'Validateur accolade',
    'lien' => '',
  ),
  'payeur_accolade' => 
  array (
    'title' => 'Payer brace',
    'description' => 'Payeur accolade',
    'lien' => '',
  ),
  '14chiffres' => 
  array (
    'title' => 'Please enter a valid IBAN with 14 digits',
    'description' => 'Veuillez entrer un rib valide contenant 14 chiffres',
    'lien' => '',
  ),
  '2chiffresapresvirgule' => 
  array (
    'title' => 'The cost does not exceed 2 decimal places',
    'description' => 'Le coût ne dépasse pas 2 chiffres après virgule',
    'lien' => '',
  ),
  'extraction_client' => 
  array (
    'title' => 'Customer extraction',
    'description' => 'Extraction client',
    'lien' => '',
  ),
  'nature_deplacement_ambulance_go_return' => 
  array (
    'title' => 'Ambulance - to go / to return',
    'description' => 'Ambulance - Aller/Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_airplane_jump_return' => 
  array (
    'title' => 'Plane - to go / to return',
    'description' => 'Avion - Aller/Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_train_go_return' => 
  array (
    'title' => 'Train - to go / to return',
    'description' => 'Train - Aller/Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_transport_go_return' => 
  array (
    'title' => 'Public transport - to go / to return',
    'description' => 'Transports en commun - Aller/Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'nature_deplacement_public_biological_vehicle_go_return' => 
  array (
    'title' => 'Personal vehicle - to go / to return',
    'description' => 'Véhicule personnel - Aller/Retour',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, onglet études, onglet Audit trail, fiche de verification, fiche de validation,
                        fiche de remboursement, voir demande patient, voir, mise à jour demande, demande de l\'utilisateur, paramétrage études',
  ),
  'MODIFY_REFUSE_NEW_REQUEST' => 
  array (
    'title' => 'Changing a refused request to a new request',
    'description' => 'Modification demande refusée en nouvelle demande',
    'lien' => '',
  ),
  'ouvertEtude' => 
  array (
    'title' => 'Open',
    'description' => 'Ouverte',
    'lien' => '',
  ),
  'fermeEtude' => 
  array (
    'title' => 'Closing',
    'description' => 'Mise en fermée',
    'lien' => '',
  ),
  'dateCloture' => 
  array (
    'title' => 'Closing date',
    'description' => 'Date de Clôture',
    'lien' => '',
  ),
  'dateClotureFinal' => 
  array (
    'title' => 'Final Closing Date',
    'description' => 'Date de Clôture Finale',
    'lien' => '',
  ),
  'statut' => 
  array (
    'title' => 'Status',
    'description' => 'Statut',
    'lien' => '',
  ),
  'efface_file' => 
  array (
    'title' => 'Delete',
    'description' => 'Effacer',
    'lien' => '',
  ),
  '8bichiffres' => 
  array (
    'title' => 'Please enter the 8 characters',
    'description' => 'Veuillez entrer les 8 caractères',
    'lien' => '',
  ),
  '11bichiffres' => 
  array (
    'title' => 'Please enter the 11 characters',
    'description' => 'Veuillez entrer les 11 caractères',
    'lien' => '',
  ),
  'msg' => 
  array (
    'title' => 'Messages',
    'description' => 'Messages',
    'lien' => '',
  ),
  'choix_etude' => 
  array (
    'title' => 'Please select the study to be reimbursed',
    'description' => 'Veuillez choisir l\'&eacute;tude &agrave; rembourser',
    'lien' => '',
  ),
  'date_verif' => 
  array (
    'title' => 'Date of verification',
    'description' => 'Date de v&eacute;rification',
    'lien' => '',
  ),
  'date_valid' => 
  array (
    'title' => 'Validation date',
    'description' => 'Date de validation',
    'lien' => '',
  ),
  'pdate_paie' => 
  array (
    'title' => 'Payment date',
    'description' => 'Date de paiement',
    'lien' => '',
  ),
  'devise' => 
  array (
    'title' => 'Currency',
    'description' => 'Devise',
    'lien' => '',
  ),
  'description' => 
  array (
    'title' => 'Description',
    'description' => 'Description',
    'lien' => '',
  ),
  'display' => 
  array (
    'title' => 'View',
    'description' => 'Voir',
    'lien' => 'onglet validé, onglet utilisateur, onglet barème kilométrique',
  ),
  'entries' => 
  array (
    'title' => 'records per page',
    'description' => 'enregistrements par page',
    'lien' => 'onglet validé, onglet barème kilométrique',
  ),
  'page_page' => 
  array (
    'title' => 'Show the page',
    'description' => 'Afficher la page',
    'lien' => '',
  ),
  'from_entries' => 
  array (
    'title' => 'filtered on',
    'description' => 'filtré sur',
    'lien' => 'onglet validé',
  ),
  'of' => 
  array (
    'title' => 'on',
    'description' => 'sur',
    'lien' => '',
  ),
  'total_entries' => 
  array (
    'title' => 'total registrations',
    'description' => 'enregistrements totales',
    'lien' => 'onglet validé',
  ),
  'prev' => 
  array (
    'title' => 'Previous',
    'description' => 'Précédent',
    'lien' => 'onglet validé',
  ),
  'traitement_fichier' => 
  array (
    'title' => 'File processing',
    'description' => 'Traitement de fichier',
    'lien' => 'onglet nouvelle, onglet vérifié, onglet validé, onglet à envoyer au labo, onglet à rembourser, onglet remboursé,
                        rejected, onglet toutes, acollade, fiche de verification, fiche de validation, mise à jour demande, formulaire étape 2',
  ),
  'date_saisi_payment' => 
  array (
    'title' => 'Payment entry date',
    'description' => 'Date de saisie de paiement',
    'lien' => 'onglet remboursé, onglet toutes',
  ),
  'date_verificateur_accoladeexcel' => 
  array (
    'title' => 'Date of accolade\'s verification  ',
    'description' => 'Date de vérification accolade',
    'lien' => '',
  ),
  'comment_verificateur_accoladeexcel' => 
  array (
    'title' => 'Comment from the accolade auditor',
    'description' => 'Commentaire du vérificateur accolade',
    'lien' => '',
  ),
  'message_doublon_etude' => 
  array (
    'title' => 'Attempt to duplicate the study whose study code is:',
    'description' => 'Tentative de doublon de l\'étude dont le code étude est:',
    'lien' => '',
  ),
  'message_doublon_etudeappel' => 
  array (
    'title' => 'Attempt to duplicate the study (substantive advance)',
    'description' => 'Tentative de doublon de l\'étude dont l\'objet MATPE (avance de fond) est:',
    'lien' => '',
  ),
  'message_doublon_etudeprestation' => 
  array (
    'title' => 'Attempt to duplicate the study (service)',
    'description' => 'Tentative de doublon de l\'étude dont l\'objet MATPE (prestation) est:',
    'lien' => '',
  ),
  'etude_precedent' => 
  array (
    'title' => 'List of previous studies',
    'description' => 'Liste des études précédentes',
    'lien' => '',
  ),
  'question_etude_precedent' => 
  array (
    'title' => 'Does your request correspond to the previous study?',
    'description' => 'Est-ce que votre demande correspond à l’étude précédente: ',
    'lien' => '',
  ),
  'cocher_etude_precedent' => 
  array (
    'title' => 'Please tick your study',
    'description' => 'Veuillez cocher votre étude',
    'lien' => '',
  ),
  'autre_etude_precedent' => 
  array (
    'title' => 'Other study',
    'description' => 'ou Autre',
    'lien' => '',
  ),
  'valider_etude_precedent' => 
  array (
    'title' => 'Confirm',
    'description' => 'Valider',
    'lien' => '',
  ),
  'question_rib' => 
  array (
    'title' => 'Change your bank details?',
    'description' => 'Voulez-vous changer votre RIB?',
    'lien' => '',
  ),
  'question_rib_reponse1' => 
  array (
    'title' => 'Answer: YES',
    'description' => 'OUI',
    'lien' => '',
  ),
  'question_rib_reponse2' => 
  array (
    'title' => 'Answer: NO',
    'description' => 'NON',
    'lien' => '',
  ),
  'title_question_rib' => 
  array (
    'title' => 'CONFIRMATION',
    'description' => 'Confirmation',
    'lien' => '',
  ),
  'repondreQuestionRib' => 
  array (
    'title' => 'Answer the question',
    'description' => 'Veuillez répondre à la question',
    'lien' => '',
  ),
  'modification_rib' => 
  array (
    'title' => 'Modification IBAN',
    'description' => 'Modification RIB',
    'lien' => '',
  ),
  'confirm_modif_rib' => 
  array (
    'title' => 'Confirm IBAN change',
    'description' => 'Voulez-vous vraiment envoyer cette modification?',
    'lien' => '',
  ),
  'numero_telephone' => 
  array (
    'title' => 'Telephone number',
    'description' => 'Numéro de téléphone',
    'lien' => 'onglet utilisateur',
  ),
  'numero_rib_first' => 
  array (
    'title' => 'First IBAN number',
    'description' => 'Numéro premier RIB',
    'lien' => 'onglet utilisateur',
  ),
  'numero_bic_first' => 
  array (
    'title' => 'First BIC number',
    'description' => 'Numéro premier BIC',
    'lien' => 'onglet utilisateur',
  ),
  'upload_first' => 
  array (
    'title' => 'First IBAN uploaded',
    'description' => 'Premier RIB uploadé',
    'lien' => 'onglet utilisateur',
  ),
  'numero_rib_last' => 
  array (
    'title' => 'Last IBAN number',
    'description' => 'Numéro dernier RIB',
    'lien' => 'onglet utilisateur',
  ),
  'numero_bic_last' => 
  array (
    'title' => 'Last BIC number',
    'description' => 'Numéro dernier BIC',
    'lien' => 'onglet utilisateur',
  ),
  'upload_last' => 
  array (
    'title' => 'Last IBAN uploaded',
    'description' => 'Dernier RIB uploadé',
    'lien' => 'onglet utilisateur',
  ),
  'second_login' => 
  array (
    'title' => 'Second login',
    'description' => 'Second login',
    'lien' => 'onglet utilisateur',
  ),
  'date_modif_mdp' => 
  array (
    'title' => 'Password modification date',
    'description' => 'Date modification Mot de passe',
    'lien' => 'onglet utilisateur',
  ),
  'code_etude' => 
  array (
    'title' => 'Study code',
    'description' => 'Code étude',
    'lien' => 'onglet utilisateur',
  ),
  'voir' => 
  array (
    'title' => 'View',
    'description' => 'Voir',
    'lien' => '',
  ),
  'beneficiaireexcel' => 
  array (
    'title' => 'Beneficiary',
    'description' => 'Bénéficiaire',
    'lien' => 'onglet nouvelle, onglet vérifié, Onglet validé, onglet à envoyer au labo, onglet à rembourser,
                        onglet remboursé, rejected, onglet toutes',
  ),
  'to_verify_by_labo' => 
  array (
    'title' => 'To be verified by Lab',
    'description' => 'A fiche de verification par Labo',
    'lien' => '',
  ),
  'a_fiche_de_verification_labo' => 
  array (
    'title' => 'to be checked by Labo',
    'description' => 'En attente de vérification',
    'lien' => '',
  ),
  'CHECKED_LABO' => 
  array (
    'title' => 'to be validated by lab',
    'description' => 'A fiche de validation par labo',
    'lien' => '',
  ),
  'MODIFY_LABO_REQUEST' => 
  array (
    'title' => 'Modification requested by Labo',
    'description' => 'Modification demande par LABO',
    'lien' => '',
  ),
  'tab_pend_verif_labo' => 
  array (
    'title' => 'Awaiting lab verification',
    'description' => 'En attente vérification Labo',
    'lien' => '',
  ),
  'fichier_introuvable' => 
  array (
    'title' => 'The file cannot be found',
    'description' => 'Le fichier est introuvable',
    'lien' => '',
  ),
  'montant_dispo_etude' => 
  array (
    'title' => 'Amount available',
    'description' => 'Montant disponible',
    'lien' => '',
  ),
  'export_excel_tous' => 
  array (
    'title' => 'Export excel all',
    'description' => 'Export excel toutes',
    'lien' => 'onglet remboursé, onglet toutes,onglet nouvelle',
  ),
  'formulaire_extraction_toutes' => 
  array (
    'title' => 'Excel export by year of creation',
    'description' => 'Export excel selon l\'année de création',
    'lien' => 'onglet remboursé, onglet toutes',
  ),
  'exporter' => 
  array (
    'title' => 'Export',
    'description' => 'Exporter',
    'lien' => 'onglet remboursé, onglet toutes',
  ),
  'fermer' => 
  array (
    'title' => 'Close',
    'description' => 'Fermer',
    'lien' => 'onglet remboursé, onglet toutes',
  ),
  'fichier_upload_incorrect' => 
  array (
    'title' => 'Must be a jpg, jpeg, gif, png or pdf file and less than 8MB in size',
    'description' => 'Doit être un fichier jpg, jpeg, gif, png ou pdf et moins de 8MB',
    'lien' => 'createUser',
  ),
  'rib_precedent' => 
  array (
    'title' => 'List of IBAN already registered',
    'description' => 'Liste des RIBs déjà enregistrés',
    'lien' => '',
  ),
  'question_rib_precedent' => 
  array (
    'title' => 'Please select the IBAN you would like to use:',
    'description' => 'Veuillez sélectionner le RIB que vous voulez utiliser :',
    'lien' => '',
  ),
  'cocher_rib_precedent' => 
  array (
    'title' => 'Please tick your bank details',
    'description' => 'Veuillez cocher votre RIB',
    'lien' => '',
  ),
  'autre_rib_precedent' => 
  array (
    'title' => 'or Other',
    'description' => 'ou Autre',
    'lien' => '',
  ),
  'fiche de validation_rib_precedent' => 
  array (
    'title' => 'Confirm',
    'description' => 'Valider',
    'lien' => '',
  ),
  'supprime' => 
  array (
    'title' => 'Deleted',
    'description' => 'Supprimé',
    'lien' => '',
  ),
  'retour' => 
  array (
    'title' => 'Back to',
    'description' => 'Retour',
    'lien' => '',
  ),
  'datecreation' => 
  array (
    'title' => 'Creation date',
    'description' => 'Date de Création',
    'lien' => '',
  ),
  'datesuppresion' => 
  array (
    'title' => 'Deletion date',
    'description' => 'Date de Suppression',
    'lien' => '',
  ),
  'comptesupprime' => 
  array (
    'title' => 'Your account has been deleted',
    'description' => 'Votre compte est supprimé',
    'lien' => '',
  ),
  'msg_suppresion' => 
  array (
    'title' => 'Your account has been deleted. Please register with another email address.',
    'description' => 'Votre compte est supprimé. Veuillez s\'inscrire avec une autre adresse email.',
    'lien' => '',
  ),
  'msg_email_user_suppr' => 
  array (
    'title' => 'You cannot register. This email has been deleted. Please contact customer service.',
    'description' => 'Vous ne pouvez pas vous inscrire. Cet email a été supprimé. Veuillez contacter le service client.',
    'lien' => '',
  ),
  'msg_email_user_suppr_labo' => 
  array (
    'title' => 'You cannot register. This email has been deleted. Please contact customer service.',
    'description' => 'Vous ne pouvez pas vous inscrire. Cette email a été supprimé. Veuillez contacter le service client.',
    'lien' => '',
  ),
  'compte_supprimer' => 
  array (
    'title' => 'User account deleted',
    'description' => 'Compte utilisateur supprimé',
    'lien' => '',
  ),
  'info_usersupprimer' => 
  array (
    'title' => 'The next user tries to log in even though their account has been deleted.',
    'description' => 'L\'utilisateur suivant tente de se connecter alors que son compte est supprimé.',
    'lien' => '',
  ),
  'compte_actif_mobile' => 
  array (
    'title' => 'Your account is now active, and you can log in via the mobile application or the WEB application.',
    'description' => 'Votre compte est maintenant actif. Pour vous connecter via l\'application mobile, veuillez suivre ce lien :',
    'lien' => '',
  ),
  'compte_inactif_mobile' => 
  array (
    'title' => 'This link is no longer available. Please contact the Patient Reimbursement Department.',
    'description' => 'Ce lien n\'est plus disponible. Veuillez contacter le service de remboursement patient.',
    'lien' => '',
  ),
  'mdp_reinitialiser_mobile' => 
  array (
    'title' => 'Your login password has been reset and your old password has been overwritten.',
    'description' => 'Votre mot de passe de connexion a été réinitialisé, et votre ancien mot de passe a été écrasé.',
    'lien' => '',
  ),
  'modif_compte_mobile' => 
  array (
    'title' => 'Your account information has changed:',
    'description' => 'Les informations de votre compte ont été modifiées :',
    'lien' => '',
  ),
  'modif_compte_mobile1' => 
  array (
    'title' => 'User modification successfully completed. Please check your email for your account details.',
    'description' => 'Modification utilisateur effectuée avec succès. Veuillez consulter votre e-mail pour les détails de votre compte.',
    'lien' => '',
  ),
  'modif_compte_mobile2' => 
  array (
    'title' => 'Modification of your account',
    'description' => 'Modification de votre compte',
    'lien' => '',
  ),
  'modif_compte_mobile3' => 
  array (
    'title' => 'User modification failed. Please try again. Thank you!',
    'description' => 'Échec de la modification utilisateur. Veuillez réessayer. Merci !',
    'lien' => '',
  ),
  'compte_security_mobile' => 
  array (
    'title' => 'Account security ',
    'description' => 'Pour la sécurisation de votre compte,',
    'lien' => '',
  ),
  'attentionlaboratoire' => 
  array (
    'title' => 'For the attention of the laboratory',
    'description' => ' À l\'attention du laboratoire',
    'lien' => '',
  ),
  'ComentateurPayeur' => 
  array (
    'title' => 'Payer\'s comments',
    'description' => 'Commentaires Payeur',
    'lien' => '',
  ),
  'laboratoire' => 
  array (
    'title' => 'Labo',
    'description' => 'Labo',
    'lien' => '',
  ),
  'emlaboratoire' => 
  array (
    'title' => 'Email Lab',
    'description' => 'Email Labo',
    'lien' => '',
  ),
  'CHECK_LABO_REQUEST' => 
  array (
    'title' => 'Validation of request already verified by laboratory',
    'description' => 'Validation demande déjà vérifiée par laboratoire',
    'lien' => '',
  ),
  'date_creation_date_accoladeexcel' => 
  array (
    'title' => 'Creation date',
    'description' => 'Date de création',
    'lien' => '',
  ),
  'refused_definitive' => 
  array (
    'title' => 'Definitive refusal',
    'description' => 'Refusée définitive',
    'lien' => '',
  ),
  'refused_provisoire' => 
  array (
    'title' => 'Provisional rejection',
    'description' => 'Refusée provisoire',
    'lien' => '',
  ),
  'mail_notification_refusdefinitive' => 
  array (
    'title' => 'The document has been definitively rejected by %s',
    'description' => 'Le document a été refusé définitivement par %s',
    'lien' => '',
  ),
  'mail_notification_refusprovisoire' => 
  array (
    'title' => 'The document has been provisionally refused by %s',
    'description' => 'Le document a été refusé provisoirement par %s',
    'lien' => '',
  ),
  'refused_definitivement' => 
  array (
    'title' => 'Definitively refused',
    'description' => 'Refusée définitivement',
    'lien' => '',
  ),
  'refused_provisoirement' => 
  array (
    'title' => 'Provisionally refused',
    'description' => 'Refusée provisoirement',
    'lien' => '',
  ),
  'compte_bloque' => 
  array (
    'title' => 'User account blocked',
    'description' => 'L\'utilisateur suivant tente de se connecter alors que son compte est bloqué.',
    'lien' => '',
  ),
  'info_user_bloque' => 
  array (
    'title' => 'The following user is trying to log in even though his account is blocked. Please unblock his account if necessary.',
    'description' => 'L\'utilisateur suivant tente de se connecter alors que son compte est bloqué. Merci de débloquer son compte si nécessaire.',
    'lien' => '',
  ),
  'activation_user_bloque' => 
  array (
    'title' => 'Please unblock his account if necessary.',
    'description' => 'Merci de débloquer son compte si nécessaire.',
    'lien' => '',
  ),
  'msg_bloque' => 
  array (
    'title' => 'Your account is blocked. Your administrator will be notified of your attempt to connect and you will receive an email when the administrator unblocks your account.',
    'description' => 'Votre compte est bloqué. Votre administrateur est notifié de votre tentative de connexion et vous recevrez un email quand l\'administrateur débloquera votre compte.',
    'lien' => '',
  ),
  'visit_mensuel' => 
  array (
    'title' => 'Monthly visit',
    'description' => 'Visite mensuel',
    'lien' => '',
  ),
  'nb_connexion' => 
  array (
    'title' => 'No. of connections',
    'description' => 'Nb connexion',
    'lien' => '',
  ),
  'connexion' => 
  array (
    'title' => 'Connection',
    'description' => 'Connexion',
    'lien' => '',
  ),
  'bloque' => 
  array (
    'title' => 'Blocked',
    'description' => 'Bloqué',
    'lien' => '',
  ),
  'msg_mdpoubliedesactive' => 
  array (
    'title' => 'Your account has been deactivated.',
    'description' => 'Votre compte est désactivé.',
    'lien' => '',
  ),
  'msg_mdpoubliebloque' => 
  array (
    'title' => 'Your account is blocked.',
    'description' => 'Votre compte est bloqué.',
    'lien' => '',
  ),
  'msg_mdpoubliesupprime' => 
  array (
    'title' => 'Your account is deleted.',
    'description' => 'Votre compte est supprimé.',
    'lien' => '',
  ),
  'invalid_usermdp1' => 
  array (
    'title' => 'You have 2 attempts left',
    'description' => 'Il vous reste 2 tentatives',
    'lien' => '',
  ),
  'invalid_usermdp2' => 
  array (
    'title' => 'You have 1 attempt left',
    'description' => 'Il vous reste 1 tentative',
    'lien' => '',
  ),
  'mois_annee_connexion' => 
  array (
    'title' => 'Month and year of connection: ',
    'description' => 'Mois et année de connexion: ',
    'lien' => '',
  ),
  'DateSingoff' => 
  array (
    'title' => 'Date of last connection',
    'description' => 'Date de dernière connexion',
    'lien' => 'paramétrage études',
  ),
  'renseignerDistance' => 
  array (
    'title' => 'Please enter the distance in km',
    'description' => 'Veuillez renseigner la distance en km',
    'lien' => 'fiche de verification, fiche de validation, mise à jour demande',
  ),
  'Validation' => 
  array (
    'title' => 'Validation',
    'description' => 'Validation',
    'lien' => 'fiche de validation',
  ),



  'pas_internet' => 
  array (
    'title' => 'connection issue',
    'description' => 'Problème de connexion',
    'lien' => '',
  ),
'pas_internet_detail' => 
  array (
    'title' => 'Please check your connection, then refresh the page.',
    'description' => 'Veuillez vérifier votre connexion, puis rafraichir la page.',
    'lien' => '',
  ),
'telechargement_encours' => 
  array (
    'title' => 'Download in progress…',
    'description' => 'Téléchargement en cours...',
    'lien' => '',
  ),
'telechargement_termine' => 
  array (
    'title' => 'Download successful. Download available in download directory.',
    'description' => 'Téléchargement réussi. Téléchargement disponible dans le répertoire de téléchargement.',
    'lien' => '',
  ),
'fetch_error' => 
  array (
    'title' => 'An error has occurred. Please check your internet connection.',
    'description' => 'Une erreur s\'est produite. Veuillez vérifier votre connexion internet.',
    'lien' => '',
  ),
'storage_permission' => 
  array (
    'title' => 'Storage authorization required',
    'description' => 'Autorisation de stockage requise',
    'lien' => '',
  ),
'storage_permission_message' => 
  array (
    'title' => 'The application requires access to your storage space in order to download the file.',
    'description' => 'L\'application nécessite l\'accès à votre espace de stockage en vue du téléchargement du fichier ',
    'lien' => '',
  ),
'storage_permission_message_result' => 
  array (
    'title' => 'Storage access not granted',
    'description' => 'Accès au stockage non accordé ',
    'lien' => '',
  ),
'erreur' => 
  array (
    'title' => 'Error ',
    'description' => 'Erreur ',
    'lien' => '',
  ),
'compte_unauthorised' => 
  array (
    'title' => 'Account not authorized',
    'description' => 'Compte non autorisé ',
    'lien' => '',
  ),
'compte_supprime' => 
  array (
    'title' => 'User account deleted',
    'description' => 'Compte utilisateur supprimé ',
    'lien' => '',
  ),
'compte_bloquer' => 
  array (
    'title' => 'User account blocked',
    'description' => 'Compte utilisateur bloqué  ',
    'lien' => '',
  ),
'champ_invalide' => 
  array (
    'title' => 'Invalid field',
    'description' => 'Champ invalide',
    'lien' => '',
  ),
'label_forgot_password2' => 
  array (
    'title' => 'Please click here',
    'description' => 'Veuillez cliquer ici ',
    'lien' => '',
  ),
'cliqueinscription' => 
  array (
    'title' => 'Please click here to register',
    'description' => 'Veuillez cliquer ici, afin de vous inscrire',
    'lien' => '',
  ),
'tentative_restant1' => 
  array (
    'title' => 'You are left with',
    'description' => 'Il vous reste ',
    'lien' => '',
  ),
'tentative_restant2' => 
  array (
    'title' => 'attempt',
    'description' => 'tentative ',
    'lien' => '',
  ),
'required_code' => 
  array (
    'title' => 'Please enter the study code ',
    'description' => 'Veuillez saisir le code étude ',
    'lien' => '',
  ),
'verification_code' => 
  array (
    'title' => 'Verification of the study code…',
    'description' => 'Vérification code étude…',
    'lien' => '',
  ),
'traitement_file_encours' => 
  array (
    'title' => 'File processing in progress',
    'description' => 'Traitement du fichier en cours ',
    'lien' => '',
  ),
'reessayer_error' => 
  array (
    'title' => 'An error has occurred. Please try again.',
    'description' => 'Une erreur s\'est produite. Veuillez réessayer.',
    'lien' => '',
  ),
'msg_inscription_mail_echec' => 
  array (
    'title' => 'The activation e-mail has not been sent. Please contact the patient reimbursement department.',
    'description' => 'Le mail d\'activation n\'a pas été envoyé. Veuillez contacter le service de remboursement patient.',
    'lien' => '',
  ),
'msg_pwd_faible' => 
  array (
    'title' => 'weak password ',
    'description' => 'mot de passe faible ',
    'lien' => '',
  ),
'msg_pwd_moyen' => 
  array (
    'title' => 'medium password',
    'description' => 'mot de passe moyen',
    'lien' => '',
  ),
'msg_pwd_fort' => 
  array (
    'title' => 'strong password',
    'description' => 'mot de passe fort',
    'lien' => '',
  ),
'filtrage_etude' => 
  array (
    'title' => 'Studies screening',
    'description' => 'Filtrage d\'études ',
    'lien' => '',
  ),
'select_etude' => 
  array (
    'title' => 'Please select the study',
    'description' => 'Veuillez sélectionner l\'étude ',
    'lien' => '',
  ),
'confirmer' => 
  array (
    'title' => 'To confirm',
    'description' => 'Confirmer',
    'lien' => '',
  ),
'champ_choi_vide' => 
  array (
    'title' => 'Please select ',
    'description' => 'Veuillez choisir ',
    'lien' => '',
  ),
'insert_demande_succee' => 
  array (
    'title' => 'Insertion completed successfully',
    'description' => 'Insertion effectuée avec succès.',
    'lien' => '',
  ),
'insert_demande_echec' => 
  array (
    'title' => 'Insertion failed. Please try again.',
    'description' => 'Echec d\'insertion. Veuillez réessayer.',
    'lien' => '',
  ),
'insert_demande_doublon_echec' => 
  array (
    'title' => 'Insertion failed. A duplication attempt has been detected.',
    'description' => 'Echec d\'insertion. Une tentative de duplication a été détectée.',
    'lien' => '',
  ),
'select_chevaux' => 
  array (
    'title' => 'Please select the number of horses',
    'description' => 'Veuillez selectionner le nombre de chevaux',
    'lien' => '',
  ),
'view_just_upload' => 
  array (
    'title' => 'View the uploaded receipt',
    'description' => 'Voir le justificatif uploadé',
    'lien' => '',
  ),
'modif_demande_succee' => 
  array (
    'title' => 'Modification completed successfully.',
    'description' => 'Modification effectuée avec succès.',
    'lien' => '',
  ),
'modif_demande_echec' => 
  array (
    'title' => 'Modification failed. Please try again.',
    'description' => 'Échec de modification. Veuillez réessayer.',
    'lien' => '',
  ),
'modif_demande_doublon_echec' => 
  array (
    'title' => 'Modification failed. A duplication attempt has been detected.',
    'description' => 'Échec de modification. Une tentative de duplication a été détectée.',
    'lien' => '',
  ),
'detail_demand' => 
  array (
    'title' => 'Request details',
    'description' => 'Détails de la demande',
    'lien' => '',
  ),
'actualiser' => 
  array (
    'title' => 'To refresh',
    'description' => 'Actualiser',
    'lien' => '',
  ),
'recuperation' => 
  array (
    'title' => 'Recovery',
    'description' => 'Récupération',
    'lien' => '',
  ),
'msg_comptesupprimer' => 
  array (
    'title' => 'Your account has been deleted. Please contact the patient reimbursement department.',
    'description' => 'Votre compte a été supprimé. Veuillez contacter le service de remboursement patient.',
    'lien' => '',
  ),
'msg_comptebloquer' => 
  array (
    'title' => 'Your account has been blocked. Please contact the patient refund service.',
    'description' => 'Votre compte a été bloqué. Veuillez contacter le service de remboursement patient.',
    'lien' => '',
  ),
'msg_comptedesactiver' => 
  array (
    'title' => 'Your account has been deactivated. Please contact the patient reimbursement department.',
    'description' => 'Votre compte a été désactivé. Veuillez contacter le service de remboursement patient.',
    'lien' => '',
  ),

 'modification' => 
  array (
    'title' => 'Modification',
    'description' => 'Modification',
    'lien' => 'Amendement',
  ),
'mdp_reinitialiser6' => 
  array (
    'title' => 'Your login password has been reset, and your old password has been overwritten.',
    'description' => 'Votre mot de passe de connexion a été réinitialisé, et votre ancien mot de passe a été écrasé.',
    'lien' => '',
  ),
'msg_exit_app' => 
  array (
    'title' => 'Press twice to exit',
    'description' => 'Appuyez deux fois pour quitter',
    'lien' => '',
  ),
'en' => 
  array (
    'title' => 'in',
    'description' => 'En',
    'lien' => '',
  ),
'ttc' => 
  array (
    'title' => 'VAT included',
    'description' => 'TTC',
    'lien' => '',
  ),
'date_creation' => 
  array (
    'title' => 'Creation date',
    'description' => 'Date de création',
    'lien' => '',
  ),

  
  'grec' =>
array (
  'title' => 'Greek',
  'description' => 'Grec',
  'lien' => 'accueille, Politique de confidentialité, Mentions légales, inscription, authentification, Récupérer votre mot de passe, Seconde authentification, Tableau de bord, aide, Contacter l\'Administrateur PRS, Modifier votre Compte',
),
'Ajout_autre_date' => 
array (
  'title' => 'Add another date',
  'description' => 'Ajouter une autre date',
  'lien' => 'formulaire etape 2',
),
'all_nature' => 
array (
  'title' => 'All categories',
  'description' => 'Toutes les natures',
  'lien' => 'nature de depense',
),
'nature_affiche' => 
array (
  'title' => 'Displayed categories',
  'description' => 'Natures Affichées',
  'lien' => 'nature de depense',
),
'codentr' => 
array (
  'title' => 'Expense category code',
  'description' => 'Code de la nature de depense',
  'lien' => 'nature de depense',
),
'creation_nature' => 
array (
  'title' => 'Creation of an expense category',
  'description' => 'Création d\'une nature de depense',
  'lien' => 'nature de depense',
),
'ajout_nature' => 
array (
  'title' => 'Category successfully added',
  'description' => 'Ajout nature effectué avec succès',
  'lien' => '',
),
'modif_nature' => 
array (
  'title' => 'Modification of an expense category',
  'description' => 'Modification d\'une nature de depense',
  'lien' => '',
),
'condition1' => 
array (
  'title' => 'Attachment condition',
  'description' => 'Condition de la PJ',
  'lien' => 'paramétrage études',
),
'ajout_type_visite' => 
array (
  'title' => 'Add',
  'description' => 'Ajouter Type de visite',
  'lien' => 'Type de visite',
),
'type_visite' => 
array (
  'title' => 'Visit type',
  'description' => 'Type de visite',
  'lien' => 'Type de visite',
),
'create_type_visite' => 
array (
  'title' => 'Create visit type',
  'description' => 'Créer type de visite',
  'lien' => 'onglet études, onglet N° centre, onglet utilisateur, onglet barème kilométrique',
),
'update_visit_type' => 
array (
  'title' => 'Modify visit type',
  'description' => 'Modification type de visite',
  'lien' => 'onglet études, onglet N° centre, onglet utilisateur, onglet barème kilométrique',
),
'confirm_delete_type_visit' => 
array (
  'title' => 'Do you want to delete this visit type?',
  'description' => 'Voulez vous supprimer cette type de visite !',
  'lien' => 'onglet études, onglet N° centre, onglet utilisateur, onglet barème kilométrique',
),
'date_etat_budgetaire' => 
array (
  'title' => 'Budget status date',
  'description' => 'Date de l\'état budgetaire ',
  'lien' => 'Budget surveillance',
),
'groupe' => 
array (
  'title' => 'Group',
  'description' => 'Groupe',
  'lien' => 'Groupe',
),
'nom_groupe' => 
array (
  'title' => 'Group name',
  'description' => 'Nom du groupe',
  'lien' => 'Groupe',
),
'liste_objet_avance' => 
array (
  'title' => 'Advance Object List MATPE',
  'description' => 'Liste Objet Avance MATPE',
  'lien' => 'Groupe',
),
'liste_objet_prestataion' => 
array (
  'title' => 'Service Object List MATPE',
  'description' => 'Liste Objet Prestataion MATPE',
  'lien' => 'Groupe',
),
'all_groupe_etude' => 
array (
  'title' => 'All groups',
  'description' => 'Tous les groupes',
  'lien' => 'Groupe',
),
'groupe_etude_affiche' => 
array (
  'title' => 'Displayed groups',
  'description' => 'Groupes affichés',
  'lien' => 'Groupe',
),
'ajout_groupe_etude' => 
array (
  'title' => 'Group creation',
  'description' => 'Création d\'un groupe',
  'lien' => 'Groupe',
),
'ajouter' => 
array (
  'title' => 'Add',
  'description' => 'Ajouter',
  'lien' => 'Groupe',
),
'choisir_groupe' => 
array (
  'title' => 'Please select the group',
  'description' => 'Veuillez choisir le groupe',
  'lien' => 'Groupe',
),
'choisir_etude' => 
array (
  'title' => 'Please select the study',
  'description' => 'Veuillez choisir l\'étude',
  'lien' => 'Groupe',
),
'msg_ajouter_nom_groupe' => 
array (
  'title' => 'Please enter the group name',
  'description' => 'Veuillez ajouter le nom du groupe',
  'lien' => 'Groupe',
),
'erreur_produit' => 
array (
  'title' => 'An error occurred. Please try again',
  'description' => 'Une erreur s\'est produite. Veuillez réessayer',
  'lien' => 'Groupe',
),
'msg_etude_autre_groupe' => 
array (
  'title' => 'The study is already associated with a group',
  'description' => 'L\'étude est déjà associée à un groupe',
  'lien' => 'Groupe',
),
'msg_objet_existe' => 
array (
  'title' => 'The object already exists',
  'description' => 'L\'objet existe déjà',
  'lien' => 'Groupe',
),
'edit_groupe_etude' => 
array (
  'title' => 'Group modification',
  'description' => 'Modification d\'un groupe',
  'lien' => 'Groupe',
),
'changeOrderTotal' => 
array (
  'title' => 'Total Amendments (Change Order)',
  'description' => 'Total des Amendements (Change Order)',
  'lien' => 'Amendement',
),
'dateChangeOrderDernier' => 
array (
  'title' => 'Date of last amendment',
  'description' => 'Date du dernier amendement',
  'lien' => 'Amendement',
),
'viewamandement' => 
array (
  'title' => 'View amendment',
  'description' => 'Voir amendement',
  'lien' => 'Amendement',
),
'amendements' => 
array (
  'title' => 'Amendments',
  'description' => 'Amendements',
  'lien' => 'Amendement',
),
'all_amendement' => 
array (
  'title' => 'All amendments',
  'description' => 'Toutes les amendements',
  'lien' => 'Amendement',
),
'amendement_affiche' => 
array (
  'title' => 'Displayed amendments',
  'description' => 'Amendement affichés',
  'lien' => 'Amendement',
),
'ajout_amendement_etude' => 
array (
  'title' => 'Amendment creation',
  'description' => 'Création d\'amendement',
  'lien' => 'Amendement',
),
'edit_amendement_etude' => 
array (
  'title' => 'Amendment modification',
  'description' => 'Modification d\'amendement',
  'lien' => 'Amendement',
),
'creation' => 
array (
  'title' => 'Creation',
  'description' => 'Création',
  'lien' => 'Amendement',
),
'modification' => 
array (
  'title' => 'Modification',
  'description' => 'Modification',
  'lien' => 'Amendement',
),
'justificatif' => 
array (
  'title' => 'Supporting document',
  'description' => 'Justificatif',
  'lien' => 'Amendement',
),
'prestation' => 
array (
  'title' => 'Service',
  'description' => 'Prestation',
  'lien' => 'objet Prestation',
),
'libelle' => 
array (
  'title' => 'Label',
  'description' => 'Libelle',
  'lien' => 'Prestation, avance',
), 
  
'somm_total_fact_prest' => 
array (
  'title' => 'Total amount of service invoices',
  'description' => 'Somme totale des factures de prestations',
  'lien' => 'Prestation',
),
'objet_prestation' => 
array (
  'title' => 'Service object',
  'description' => 'Objet prestation',
  'lien' => 'Prestation',
),
'som_totale_avance_reçu' => 
array (
  'title' => 'Total amount of advances received',
  'description' => 'Somme totale des avances reçues ',
  'lien' => 'budget surveillance',
),
'som_totale_prestation_reçu' => 
array (
  'title' => 'Total amount of invoices ',
  'description' => 'Somme totale des factures reçues ',
  'lien' => 'budget surveillance',
),
'som_restante_avant_limite_to' => 
array (
  'title' => 'Remaining amount before reaching the TO limit',
  'description' => 'Somme restante avant atteinte de la limite TO',
  'lien' => 'budget surveillance',
),
'montant_reel_recu' => 
array (
  'title' => 'Actual amount received from an invoice',
  'description' => 'Montant réel reçu d\'une facture',
  'lien' => 'budget',
),
'montant_reel_recu_ttc' => 
array (
  'title' => 'Actual amount received (incl. taxes)',
  'description' => 'Montant réel reçu (TTC)',
  'lien' => 'budget',
),
'date' => 
array (
  'title' => 'Date',
  'description' => 'Date',
  'lien' => 'budget',
),
'insertion' => 
array (
  'title' => 'Insertion',
  'description' => 'Insertion',
  'lien' => 'budget',
),
'pj' => 
array (
  'title' => 'Attachment',
  'description' => 'PJ',
  'lien' => 'budget',
),
'filename' => 
array (
  'title' => 'File name',
  'description' => 'nom du fichier',
  'lien' => 'budget',
),
'init_user_export' => 
array (
  'title' => 'Exporter’s initials',
  'description' => 'Initiale exportateur',
  'lien' => 'accolade',
),
'renseigner_date_reelle_paiement' => 
array (
  'title' => 'Please enter the actual payment date',
  'description' => 'Veuillez renseigner la date réelle de paiement',
  'lien' => 'accolade',
), 
    
    'administratorpseudo' => 
    array (
      'title' => 'Pseudonymized administrator',
      'description' => 'Administrateur',
      'lien' => 'onglet nouvelle, onglet rejeté, onglet toutes, onglet utilisateur, onglet Audit trail, modification compte,
                          mise à jour utilisateur, detailAudit, onglet nouvelle',
    ),
    'validatorpseudo' => 
    array (
      'title' => 'Pseudonymized validator',
      'description' => 'Validateur',
      'lien' => 'onglet nouvelle, onglet rejeté, onglet toutes, onglet utilisateur, onglet Audit trail, modification compte,
                          mise à jour utilisateur, detailAudit, onglet nouvelle',
    ), 
    'verificatorpseudo' => 
    array (
      'title' => 'Pseudonymized checker',
      'description' => 'Vérificateur',
      'lien' => 'onglet nouvelle, onglet rejeté, onglet toutes, onglet utilisateur, onglet Audit trail, statistique vérificateur
                          fiche de validation, fiche de remboursement, voir demande patient, voir, mise à jour demande, mise à jour utilisateur, detailAudit, onglet nouvelle',
    ),
    'error_msg_numeric' => 
    array (
      'title' => 'This field can only contain numbers',
      'description' => 'Ce champ peut seulement contenir des chiffres uniquement',
      'lien' => '',
    ),
    'error_msg_demande_pseudo' => 
    array (
      'title' => 'There are pseudonymized request(s) in the selected list',
      'description' => 'Message à afficher lorsque une demande pseudonymisée est sélectionnée',
      'lien' => '',
    ),
    /* fiche 145 */
    'pays_code' => 
    array (
      'title' => 'Code pays',
      'description' => 'Code pays',
      'lien' => 'onglet Etude',
    ),
    'nombre_Rib' => 
    array (
      'title' => 'Nombre RIB',
      'description' => 'Veuillez entrer un RIB valide contenant chiffres',
      'lien' => 'ajout étude',
    ),
    'nombre_Bic' => 
    array (
      'title' => 'Nombre BIC',
      'description' => 'Veuillez entrer un BIC valide contenant chiffres',
      'lien' => 'ajout étude',
    ),
    'nombre_Phone' => 
    array (
      'title' => 'Nombre téléphone',
      'description' => 'Veuillez entrer un numéro téléphone valide chiffres',
      'lien' => 'ajout étude',
    ),
    'creation_codepays' => 
    array (
      'title' => "Création d'un code pays",
      'description' => "Création d'un code pays",
      'lien' => 'code pays',
    ),
    'ajout_codepays' => 
    array (
      'title' => 'Ajout code pays effectué avec succès',
      'description' => 'Ajout code pays effectué avec succès',
      'lien' => 'code pays',
    ),
    'modif_codepays' => 
    array (
      'title' => "Modification d'un code pays",
      'description' => "Modification d'un code pays",
      'lien' => 'code pays',
    ),
    'all_codepays'=>
    array(
      'title'=>'Tous les code pays', 
      'description'=> 'Tous les code pays',
      'lien' =>'Groupe' 
    ),
    'codepays_etude_affiche'=>
    array(
        'title'=>'Code pays affichés' ,
        'description'=> 'Code pays affichés',
        'lien' =>'Groupe'
      ),
  /* fiche 170 */
  'carte_cadeau' => 
  array (
    'title' => 'Gift card',
    'description' => 'Cartes cadeaux',
    'lien' => '',
  ),



);