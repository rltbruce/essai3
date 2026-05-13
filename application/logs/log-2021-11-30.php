<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2021-11-30 08:41:15 --> Severity: Notice --> Undefined variable: email C:\wamp64\www\remboursement\application\controllers\Users.php 1911
ERROR - 2021-11-30 08:41:21 --> Severity: Notice --> Undefined index: id_patient C:\wamp64\www\remboursement\application\controllers\Dashboard.php 2229
ERROR - 2021-11-30 08:41:21 --> Query error: Erreur de syntaxe près de '-5000, 5000' à la ligne 9 - Invalid query: SELECT `demandes`.`id` AS `id`, `demandes`.`nom` AS `nom`, `demandes`.`prenom` AS `prenom`, `demandes`.`visite` AS `visite`, `demandes`.`numero_cheque` AS `numero_cheque`, DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date, DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception, DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment, DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2, `nature`.`code` AS `nature`, `demandes`.`nature_GESRP` AS `nature_GESRP`, `demandes`.`cout` AS `cout`, `demandes`.`statut` AS `statut`, `demandes`.`laboStatus` AS `laboStatus`, `demandes`.`nomPaiement` AS `nomPaiement`, `demandes`.`emailPaiement` AS `emailPaiement`, `demandes`.`noPatient` AS `noPatient`, `demandes`.`noCentre` AS `noCentre`, `demandes`.`initialesPatient` AS `initialesPatient`, `demandes`.`accompagnateur` AS `accompagnateur`, `demandes`.`adressePatient` AS `adressePatient`, `demandes`.`paysPatient` AS `paysPatient`, `demandes`.`villePatient` AS `villePatient`, `demandes`.`zipPatient` AS `zipPatient`, `demandes`.`immeublePatient` AS `immeublePatient`, `demandes`.`ruePatient` AS `ruePatient`, `demandes`.`adresseTier` AS `adresseTier`, `demandes`.`paysTiers` AS `paysTiers`, `demandes`.`villeTiers` AS `villeTiers`, `demandes`.`zipTiers` AS `zipTiers`, `demandes`.`immeubleTiers` AS `immeubleTiers`, `demandes`.`rueTiers` AS `rueTiers`, `demandes`.`verificatorComment` AS `verificatorComment`, `demandes`.`validatorComment` AS `validatorComment`, `demandes`.`validatorLaboComment` AS `validatorLaboComment`, `demandes`.`payerComment` AS `payerComment`, `demandes`.`nom_refus` AS `nom_refus`, `demandes`.`role_refus` AS `role_refus`, `demandes`.`adminComment` AS `adminComment`, `demandes`.`forLaboComment` AS `forLaboComment`, DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif, DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid, DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi, DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo, DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement, DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus, `demandes`.`nom_refus` AS `nom_refus`, `demandes`.`role_refus` AS `role_refus`, `demandes`.`id_user` AS `id_user`, `demandes`.`id_visite` AS `id_visite`, `etudes`.`code` AS `codeEtude`, `etudes`.`labo` AS `labo`, `etudes`.`laboEmail` AS `laboEmail`, `etudes`.`affiche_patient` AS `affiche_patient`, `users`.`name` AS `nomDemandeur`, `users`.`username` AS `prenomDemandeur`
FROM `demandes`
LEFT JOIN `users` ON `users`.`id` = `demandes`.`id_user`
LEFT JOIN `etudes` ON `etudes`.`id` = `demandes`.`idEtude`
LEFT JOIN `nature` ON `nature`.`id` = `demandes`.`nature`
WHERE `demandes`.`idDevise` = '1'
AND `id_user` = '8'
ORDER BY `demandes`.`id` DESC
 LIMIT -5000, 5000
ERROR - 2021-11-30 09:00:44 --> Severity: Notice --> Undefined variable: email C:\wamp64\www\remboursement\application\controllers\Users.php 1911
ERROR - 2021-11-30 09:00:51 --> Severity: Notice --> Undefined index: id_patient C:\wamp64\www\remboursement\application\controllers\Dashboard.php 2229
ERROR - 2021-11-30 09:00:51 --> Query error: Erreur de syntaxe près de '-5000, 5000' à la ligne 9 - Invalid query: SELECT `demandes`.`id` AS `id`, `demandes`.`nom` AS `nom`, `demandes`.`prenom` AS `prenom`, `demandes`.`visite` AS `visite`, `demandes`.`numero_cheque` AS `numero_cheque`, DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date, DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception, DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment, DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2, `nature`.`code` AS `nature`, `demandes`.`nature_GESRP` AS `nature_GESRP`, `demandes`.`cout` AS `cout`, `demandes`.`statut` AS `statut`, `demandes`.`laboStatus` AS `laboStatus`, `demandes`.`nomPaiement` AS `nomPaiement`, `demandes`.`emailPaiement` AS `emailPaiement`, `demandes`.`noPatient` AS `noPatient`, `demandes`.`noCentre` AS `noCentre`, `demandes`.`initialesPatient` AS `initialesPatient`, `demandes`.`accompagnateur` AS `accompagnateur`, `demandes`.`adressePatient` AS `adressePatient`, `demandes`.`paysPatient` AS `paysPatient`, `demandes`.`villePatient` AS `villePatient`, `demandes`.`zipPatient` AS `zipPatient`, `demandes`.`immeublePatient` AS `immeublePatient`, `demandes`.`ruePatient` AS `ruePatient`, `demandes`.`adresseTier` AS `adresseTier`, `demandes`.`paysTiers` AS `paysTiers`, `demandes`.`villeTiers` AS `villeTiers`, `demandes`.`zipTiers` AS `zipTiers`, `demandes`.`immeubleTiers` AS `immeubleTiers`, `demandes`.`rueTiers` AS `rueTiers`, `demandes`.`verificatorComment` AS `verificatorComment`, `demandes`.`validatorComment` AS `validatorComment`, `demandes`.`validatorLaboComment` AS `validatorLaboComment`, `demandes`.`payerComment` AS `payerComment`, `demandes`.`nom_refus` AS `nom_refus`, `demandes`.`role_refus` AS `role_refus`, `demandes`.`adminComment` AS `adminComment`, `demandes`.`forLaboComment` AS `forLaboComment`, DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif, DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid, DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi, DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo, DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement, DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus, `demandes`.`nom_refus` AS `nom_refus`, `demandes`.`role_refus` AS `role_refus`, `demandes`.`id_user` AS `id_user`, `demandes`.`id_visite` AS `id_visite`, `etudes`.`code` AS `codeEtude`, `etudes`.`labo` AS `labo`, `etudes`.`laboEmail` AS `laboEmail`, `etudes`.`affiche_patient` AS `affiche_patient`, `users`.`name` AS `nomDemandeur`, `users`.`username` AS `prenomDemandeur`
FROM `demandes`
LEFT JOIN `users` ON `users`.`id` = `demandes`.`id_user`
LEFT JOIN `etudes` ON `etudes`.`id` = `demandes`.`idEtude`
LEFT JOIN `nature` ON `nature`.`id` = `demandes`.`nature`
WHERE `demandes`.`idDevise` = '1'
AND `id_user` = '8'
ORDER BY `demandes`.`id` DESC
 LIMIT -5000, 5000
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:01 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
ERROR - 2021-11-30 09:05:02 --> Could not find the language line ""
