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
$route['showFilePjIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfilePj/$1/$2/$3';
$route['showFilePjPd/(:any)'] = 'viewFile/viewfilePjPdf/$1';
$route['showFileRibIm/(:any)/(:any)/(:any)'] = 'viewFile/viewfileRib/$1/$2/$3';
$route['showFileRibPd/(:any)'] = 'viewFile/viewfileRibPdf/$1';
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
$route['showFileManuelLaboPd/(:any)'] = 'viewFile/viewManuelLaboPdf/$1';
$route['showFileManuelLaboV/(:any)'] = 'viewFile/viewManuelLaboV/$1';
$route['showFileManuelPatientPd/(:any)'] = 'viewFile/viewManuelPatientPdf/$1';
$route['showFileManuelPatientV/(:any)'] = 'viewFile/viewManuelPatientV/$1';
$route['showFileManuelFaqPd/(:any)'] = 'viewFile/viewManuelFaqPdf/$1';
$route['showFilePDD/(:any)/(:any)'] = 'viewFile/showfilePdf/$1/$2';
$route['showFileVDD/(:any)/(:any)'] = 'viewFile/showfileVideo/$1/$2';
