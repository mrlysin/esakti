<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

//SECTION - Index
$routes->get('/', 'Home::index');

//SECTION - Public

$routes->get('/view-admin-login', 'Page::view_admin_login');
$routes->get('/view-admin-alredylogin', 'Page::view_admin_alredylogin');

//SECTION - Admin

$routes->group('', ['filter' => 'auth'], function ($routes) {

	//SECTION - Srikandi
	$routes->get('/input-data-surat', 'Admin::input_data_surat');
	$routes->get('/edit-data-surat/(:any)', 'Admin::edit_data_surat/$1');
	$routes->get('/detail-data-surat/(:any)', 'Admin::detail_data_surat/$1');
	$routes->get('/view-admin-data-surat', 'Admin::data_surat');
	$routes->get('/view-admin-data-surat/(:any)', 'Admin::data_surat/$1');
	$routes->get('/view-admin-data-surat/(:any)/(:any)', 'Admin::data_surat/$1/$2');
	$routes->get('/view-admin-data-surat-all', 'Admin::data_surat_all');
	$routes->get('/view-admin-laporan-opd', 'Admin::laporan_opd');
	$routes->get('/view-admin-laporan-kecamatan', 'Admin::laporan_kecamatan');
	$routes->get('/view-admin-laporan-desa', 'Admin::laporan_desa');
	$routes->get('/view-admin-laporan-smp', 'Admin::laporan_smp');
	$routes->get('/view-admin-laporan-puskesmas', 'Admin::laporan_puskesmas');
	$routes->get('/detail-laporan/(:any)', 'Admin::detail_laporan/$1');
	$routes->get('/view-admin-data-panduan', 'Admin::panduan');
	$routes->get('/view-admin-panduan', 'Admin::panduanuser');
	$routes->get('/view-admin-lihat-panduan/(:any)', 'Admin::panduanuserlihat/$1');
	//SECTION - END Srikandi


	//SECTION - Admin View
	$routes->get('/admin', 'Admin::index');
	$routes->get('/opd', 'Admin::dashboard_opd');


	//SECTION - Admin Form
	$routes->post('/surat/hapus_pengambil', 'Surat::hapus_pengambil');

	//SECTION - Admin Detail

	$routes->get('/logout', 'User::logout');

	//SECTION - Menu


	//!SECTION - User
	$routes->get('/view-admin-profile', 'Admin::view_admin_profile');
	$routes->post('/User/addimage/(:any)', 'User::addimage/$1');
	$routes->post('/User/update/(:any)', 'User::update/$1');
	$routes->post('/User/resetpass/(:any)', 'User::resetpass/$1');

	//!SECTION - Laporan
	$routes->get('/view-admin-laporan', 'Admin::laporan');
});

$routes->post('/auth', 'User::login');
$routes->get('/logout', 'User::logout');


/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
