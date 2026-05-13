<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2022-09-20 16:09:40 --> Could not find the language line "beneficiaireexcel"
ERROR - 2022-09-20 16:09:40 --> Could not find the language line "creation_dateexcel"
ERROR - 2022-09-20 16:09:40 --> Could not find the language line "date_reelle_paiementexcel"
ERROR - 2022-09-20 16:09:40 --> Could not find the language line "commentary_for_laboexcel"
ERROR - 2022-09-20 16:09:40 --> Query error: Unknown column 'etudes.montant_dispo' in 'field list' - Invalid query: select demandes.id AS id,
        
            etudes.code AS codeEtude,
        
            users.name AS nomDemandeur,
        
            users.username AS prenomDemandeur,
        
            demandes.nom AS nomPatient,
        
            demandes.prenom AS prenomPatient,
        
            demandes.initialesPatient AS initialesPatient,
        
            demandes.noPatient AS numPatient,
        
            demandes.noCentre AS numCentre,
        
            demandes.nomPaiement AS nomPaiement,
        
            DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        
            nature.code AS natureDepense,
        
            demandes.cout AS cout,
        
            demandes.statut AS statut,
        
            DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        
            DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y') AS date_soumission,
        
            DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y') AS date_validation_labo,
        
            DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y') AS date_saisie_p,
        
            DATE_FORMAT(demandes.date_refus, '%d/%m/%Y') AS date_dernier_refu,
        
            DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y') AS date_dernier_statu,
        
            demandes.validatorLaboComment AS commentaire_labo,
        
            demandes.payerComment AS commentaire_p,
        
            demandes.forLaboComment AS attention_labo,
        
            demandes.numero_cheque AS numero_cheque,
        
            DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y') AS dateTreatment2,
        
            demandes.nature_GESRP AS nature_GESRP,
        
            demandes.nature AS idNature,
        
            demandes.laboStatus AS laboStatus,
        
            demandes.adressePatient AS adressePatient,
        
            demandes.adresseTier AS adresseTier,
        
            demandes.typePaiement AS typePaiement,
        
            demandes.paymentMethod AS paymentMethod,
        
            demandes.statusRIB AS statusRIB,
        
            demandes.ribPaiement AS ribPaiement,
        
            demandes.ribUpload AS ribUpload,
        
            demandes.emailPaiement AS emailPaiement,
        
            demandes.telephonePaiement AS telephonePaiement,
        
            demandes.accompagnateur AS accompagnateur,
        
            
        
            demandes.adressePatient AS adressePatient,
        
            
        
            demandes.adresseTier AS adresseTier,
        
            
        
            demandes.immeubleTiers AS immeubleTiers,
        
            demandes.justificatif AS justificatif,
        
            
        
            demandes.verificatorComment AS verificatorComment,
        
            demandes.validatorComment AS validatorComment,
        
            demandes.nom_refus AS nom_refus,
        
            demandes.role_refus AS role_refus,
        
            demandes.adminComment AS adminComment,    
        
            DATE_FORMAT(demandes.date_verif, '%d/%m/%Y') AS date_verif,
        
            DATE_FORMAT(demandes.date_valid, '%d/%m/%Y') AS date_valid,
        
            demandes.lieu_depart AS lieu_depart,
        
            demandes.lieu_arrivee AS lieu_arrivee,
        
            demandes.distance_trajet AS distance_trajet,
        
            demandes.nb_cv AS nb_cv,
        
            demandes.id_user AS id_user,
        
            demandes.id_visite AS id_visite,
        
            etudes.labo AS labo,
        
            etudes.laboEmail AS laboEmail,
        
            etudes.affiche_patient AS affiche_patient,
        
            etudes.montant_dispo AS montant_dispo,
        
            etudes.cout_Kmfixe AS cout_Kmfixe,
        
            etudes.cout_kmVP AS cout_kmVP,
        
            visite.description AS description,   
        
            users.username AS prenomDemandeur,
        
            users.type_user AS type_user from demandes
        
            
        
            left join users on users.id = demandes.id_user
        
            left join etudes on etudes.id = demandes.idEtude
        
            left join visite on visite.id = demandes.id_visite
        
            left join nature on nature.id = demandes.nature
ERROR - 2022-09-20 16:11:56 --> Could not find the language line "beneficiaireexcel"
ERROR - 2022-09-20 16:11:56 --> Could not find the language line "creation_dateexcel"
ERROR - 2022-09-20 16:11:56 --> Could not find the language line "date_reelle_paiementexcel"
ERROR - 2022-09-20 16:11:56 --> Could not find the language line "commentary_for_laboexcel"
ERROR - 2022-09-20 16:11:56 --> Severity: error --> Exception: Call to undefined method HistoriqueRelance::getHistoriquerelanceByDemande() /homepages/4/d341439682/htdocs/clickandbuilds/preprod/application/controllers/ExportExcel.php 6777
ERROR - 2022-09-20 16:14:05 --> Could not find the language line "beneficiaireexcel"
ERROR - 2022-09-20 16:14:05 --> Could not find the language line "creation_dateexcel"
ERROR - 2022-09-20 16:14:05 --> Could not find the language line "date_reelle_paiementexcel"
ERROR - 2022-09-20 16:14:05 --> Could not find the language line "commentary_for_laboexcel"
