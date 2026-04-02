<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['showFilePjIm'] = 'viewFile/viewfilePj';
$route['showFilePjPd'] = 'viewFile/viewfilePjPdf';
$route['showFileRibIm'] = 'viewFile/viewfileRib';
$route['showFileRibPd'] = 'viewFile/viewfileRibPdf';
$route['showFileTOIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfileTo/$1/$2/$3';
$route['showFileTOPd/(:any)'] = 'viewFile/viewfileToPdf/$1';
$route['showFileCOIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfileCo/$1/$2/$3';
$route['showFileCOPd/(:any)'] = 'viewFile/viewfileCoPdf/$1';
$route['showFilePOIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfilePo/$1/$2/$3';
$route['showFilePOPd/(:any)'] = 'viewFile/viewfilePoPdf/$1';
$route['showFileBCIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfileBc/$1/$2/$3';
$route['showFileBCPd/(:any)'] = 'viewFile/viewfileBcPdf/$1';
$route['showFileManuelPd/(:any)'] = 'viewFile/viewManuelPdf/$1';
$route['showFileManuelPharmaPd/(:any)'] = 'viewFile/viewManuelPharmaPdf/$1';
$route['showFileManuelLaboPd'] = 'viewFile/viewManuelLaboPdf';
$route['showFileManuelLaboV'] = 'viewFile/viewManuelLaboV';
$route['showFileManuelPatientPd'] = 'viewFile/viewManuelPatientPdf';
$route['showFileManuelPatientV'] = 'viewFile/viewManuelPatientV';
$route['showFileManuelFaqPd'] = 'viewFile/viewManuelFaqPdf';
$route['showFilePDD'] = 'viewFile/showfilePdf';
$route['showFileVDD'] = 'viewFile/showfileVideo';
$route['Budget/insertBudgetRealAmount/(:num)/(:any)'] = 'Budget/insertBudgetRealAmount/$1/$2'; // added by Mahery 16/12/2024
$route['showFileImPs'] = 'viewFile/viewfileImPseudo';
$route['showFilePdPs'] = 'viewFile/viewfilePdPseudo';
$route['showFileImPsUser/(:any)/(:any)/(:any)/(:any)/(:any)'] = 'viewFile/viewfileImPseudoUser/$1/$2/$3/$4/$5';
$route['showFilePdPsUser/(:any)/(:any)/(:any)/(:any)/(:any)'] = 'viewFile/viewfilePdPseudoUser/$1/$2/$3/$4/$5';
// routes pour la mise � jour des donn�es matpe
// on suit la structure d'un API RESTfull mais on ne peut pas utiliser la m�thode POST ici car les fichiersn�cessaire existe d�ja dans le dossier documents/matpe
// en plus, il n'y a pas d'interface utilisateur pour mettre � jour les donn�es
// on utilise donc la m�thode GET
$route['matpe/etudes'] = 'matpe/updateStudies';
$route['matpe/factures'] = 'matpe/updatePerformanceInvoices';
$route['dashboard/validated-without-labo'] = 'dashboard/validatedWithoutLabo';
$route['statistiques/verification/100-pourcent'] = 'statistiques/hundredPercentVerification';
$route['statistiques/verification/10-pourcent'] = 'statistiques/tenPercentVerification';
$route['statistiques/verification/saisie-date-paiement'] = 'statistiques/paymentInputDateVerification';
$route['paiements'] = 'payments/index';
$route['paiements/transactions'] = 'payments/transactions';
$route['avis'] = 'reviews/index';
$route['avis/demander'] = 'reviews/ask';
$route['python-api/ocr/extract_bank'] = 'PythonApi/extract_bank';
/* fiche 145 */
$route['python-api/ocr/multiple'] = 'PythonApi/multiple';
$route['python-api/ocr/multiple-public'] = 'PythonApi/multiplePublic';

