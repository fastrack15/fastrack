<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);
$routes->set404Override(function () {
    return view('errors/custom_404');
});
$routes->addRedirect('/', 'beranda');
$routes->get('login', 'AuthController::login', ['filter' => 'isGuest']);
$routes->get('logout', 'AuthController::logout', ['filter' => 'isLoggedIn']);
$routes->post('login', 'AuthController::processLogin');
$routes->get('preview/(:any)', 'Home::preview/$1');
// Resumable.js endpoints for chunked uploads

$routes->group('beranda', function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('terms', 'Home::terms');
    $routes->post('generate', 'Home::regenerateLinks');
    $routes->get('getCriteria/(:num)', 'Home::getCriteria/$1');
    $routes->get('getCategory/(:num)', 'Home::getCategory/$1');
    $routes->get('getTags', 'Home::getTags');
    $routes->get('getCategory', 'Home::getCategory');
    $routes->get('getFilter/(:num)', 'Home::getFilter/$1');
    $routes->get('chart-data/(:num)', 'Home::chartData/$1');
    $routes->post('check_duplicate', 'DocumentController::checkDuplicate');
    $routes->get('upload_chunk', 'DocumentController::uploadChunk');
    $routes->post('upload_chunk', 'DocumentController::uploadChunk');
    $routes->post('upload_complete', 'DocumentController::uploadComplete');
    $routes->get('loadAccordion', 'Home::loadAccordion');
    $routes->get('loadTopProjects', 'Home::loadTopProjects');
    $routes->get('restore', 'Home::restore');
    $routes->post('restore-data/(:alphanum)', 'Home::restoreDocument/$1');
    $routes->get('summary-data', 'Home::summaryData');
    $routes->group('user', function ($routes) {
        $routes->get('/', 'UserController::index');
        $routes->post('store', 'UserController::store');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->post('delete/(:num)', 'UserController::delete/$1');
        $routes->post('ruas/(:num)', 'UserController::updateRuas/$1');
        $routes->post('reset/(:num)', 'UserController::resetPassword/$1');
    });
    $routes->group('ruas', function ($routes) {
        $routes->get('/', 'RuasController::index');
        $routes->post('store', 'RuasController::store');
        $routes->post('update/(:num)', 'RuasController::update/$1');
        $routes->post('delete/(:num)', 'RuasController::delete/$1');
    });
    $routes->group('category', function ($routes) {
        $routes->get('/', 'CategoryController::index');
        $routes->post('parent-store', 'CategoryController::parentStore');
        $routes->post('parent-update/(:num)', 'CategoryController::parentUpdate/$1');
        $routes->post('parent-delete/(:num)', 'CategoryController::parentDelete/$1');
        $routes->post('child-store', 'CategoryController::childStore');
        $routes->post('child-update/(:num)', 'CategoryController::childUpdate/$1');
        $routes->post('child-delete/(:num)', 'CategoryController::childDelete/$1');
    });
    $routes->group('criteria', function ($routes) {
        $routes->get('/', 'CriteriaController::index');
        $routes->post('store', 'CriteriaController::store');
        $routes->post('update/(:num)', 'CriteriaController::update/$1');
        $routes->post('delete/(:num)', 'CriteriaController::delete/$1');
    });
    $routes->group('document', function ($routes) {
        $routes->get('/', 'DocumentController::index');
        $routes->post('store', 'DocumentController::store');
        $routes->post('update/(:alphanum)', 'DocumentController::update/$1');
        $routes->post('delete/(:alphanum)', 'DocumentController::delete/$1');
        $routes->post('delete-permanently/(:alphanum)', 'DocumentController::deletePermanently/$1');
        $routes->post('batchDownload', 'DocumentController::batchDownload');
        $routes->post('exportExcel', 'DocumentController::exportExcel');
        $routes->post('getData', 'DocumentController::getData');
        $routes->get('preview/(:alphanum)', 'DocumentController::previewPane/$1');
        $routes->get('detail/(:alphanum)', 'DocumentController::detail/$1');
        $routes->get('edit/(:alphanum)', 'DocumentController::edit/$1');
        $routes->post('delete-all', 'DocumentController::deleteAll');
    });
    $routes->group('map', function ($routes) {
        $routes->get('/', 'MapController::index');
        $routes->get('detail/(:alphanum)', 'MapController::detail/$1');
        $routes->get('data', 'MapController::data');
        $routes->get('admin', 'MapController::admin');
        $routes->post('polyline', 'MapController::addPolyline');
        $routes->post('polyline/delete/(:num)', 'MapController::deletePolyline/$1');
        $routes->post('polyline/update/(:num)', 'MapController::updatePolyline/$1');
        $routes->post('marker', 'MapController::addMarker');
        $routes->post('marker/delete/(:num)', 'MapController::deleteMarker/$1');
        $routes->post('marker/update/(:num)', 'MapController::updateMarker/$1');
    });
    $routes->group('kepatuhan', function ($routes) {
        $routes->get('/', 'KepatuhanController::index');
        $routes->post('store', 'KepatuhanController::store');
        $routes->post('update/(:alphanum)', 'KepatuhanController::update/$1');
        $routes->post('delete/(:alphanum)', 'KepatuhanController::delete/$1');
    });
});
