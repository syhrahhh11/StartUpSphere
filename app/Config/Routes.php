<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function () {
    return view('landing/home');
});

$routes->get('/about', 'Landing::about');
$routes->get('/solution', 'Landing::solution');
$routes->get('/features', 'Landing::features');
$routes->get('/pricing', 'Landing::pricing');
$routes->get('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/register/save', 'Auth::saveRegister');
$routes->post('/authenticate', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');
$routes->get('/admin', 'Dashboard::admin', ['filter' => 'role:admin']);
$routes->get('/founder', 'Dashboard::founder', ['filter' => 'role:founder']);
$routes->get('/startups', 'Startup::index');
$routes->get('/startups/create', 'Startup::create');
$routes->post('/startups/store', 'Startup::store');
$routes->post('/startups/update/(:num)','Startup::update/$1');
$routes->get('/mentor-request', 'MentorRequest::index');
$routes->get('/mentor-request/create', 'MentorRequest::create');
$routes->get('/feedback', 'Feedback::index');
$routes->get('/feedback/create', 'Feedback::create');
$routes->post('feedback/store','Feedback::store');
$routes->post('feedback/save','Feedback::save');
$routes->get('/feedback/delete/(:num)', 'Feedback::delete/$1');
$routes->get('/reports', 'Reports::index');
$routes->get('reports/export-excel', 'Reports::exportExcel');
$routes->get('reports/export-pdf','Reports::exportPdf');
$routes->get('/users', 'User::index');
$routes->get('/users/create', 'User::create');
$routes->get('users/view/(:num)', 'User::view/$1');
$routes->get('users/edit/(:num)', 'User::edit/$1');
$routes->post('users/update/(:num)', 'User::update/$1');
$routes->get('users/delete/(:num)', 'User::delete/$1');
$routes->get('/profile', 'Profile::index');
$routes->get('/profile/edit', 'Profile::edit');
$routes->post('profile/update', 'Profile::update');
$routes->get('profile/password', 'Profile::password');
$routes->post('profile/changePassword', 'Profile::changePassword');
$routes->get('notifications','Notification::index');
$routes->get('notifications/read/(:num)','Notification::read/$1');
$routes->get('notifications/delete/(:num)','Notification::delete/$1');
$routes->get('notifications/read-all','Notification::readAll');
$routes->get('/startups/details', 'Startup::details');
$routes->get('/startups/view/(:num)', 'Startup::view/$1');
$routes->get('/startups/edit/(:num)', 'Startup::edit/$1');
$routes->get('/startups/delete/(:num)', 'Startup::delete/$1');
$routes->get('/mentor-request/approve/(:num)', 'MentorRequest::approve/$1');
$routes->get('/mentor-request/reject/(:num)', 'MentorRequest::reject/$1');
$routes->get('/mentor-request/delete/(:num)', 'MentorRequest::delete/$1');
$routes->get('mentor-request/cancel/(:num)', 'MentorRequest::cancel/$1');
$routes->post('/mentor-request/store','MentorRequest::store');
$routes->get('/mentor-request/create','MentorRequest::create');
$routes->get('mentor-marketplace/view/(:num)','MentorMarketplace::view/$1');
$routes->get('mentor-marketplace/book/(:num)','MentorMarketplace::book/$1');
$routes->get('mentor-marketplace','Mentor::marketplace');
$routes->get('consultations','Consultation::index');
$routes->get('consultations/view/(:num)','Consultation::view/$1');
$routes->get('admin/consultations','AdminConsultation::index');
$routes->get('payments','Payment::index');
$routes->post('payments/process/(:num)', 'Payment::process/$1');
$routes->get('payments/success/(:num)', 'Payment::success/$1');
$routes->get('admin/startups','AdminStartup::index');
$routes->get('admin/startups/approve/(:num)','AdminStartup::approve/$1');
$routes->get('admin/startups/reject/(:num)','AdminStartup::reject/$1');
$routes->get('admin/startups/delete/(:num)','AdminStartup::delete/$1');
$routes->get('admin/startups/view/(:num)', 'AdminStartup::view/$1');
$routes->group('mentor', function($routes){
$routes->get('/', 'Mentor::index');
$routes->get('view/(:num)', 'Mentor::view/$1');
$routes->get('accept/(:num)', 'Mentor::accept/$1');
$routes->get('reject/(:num)', 'Mentor::reject/$1');
$routes->get('pricing', 'Mentor::pricing');
$routes->post('pricing', 'Mentor::savePricing');});
$routes->get('mentor/packages','Mentor::packages');
$routes->post('mentor/packages','Mentor::savePackage');
$routes->get('checkout/(:num)', 'Payment::checkout/$1');
$routes->get('mentor/consultations','Mentor::consultations');
$routes->get('mentor/consultations/view/(:num)','Mentor::viewConsultation/$1');
$routes->post('mentor/consultations/schedule/(:num)','Mentor::scheduleMeeting/$1');
$routes->get('mentor/consultation/complete/(:num)','Mentor::completeConsultation/$1');
$routes->get('mentor/profile/(:num)','Mentor::profile/$1');
$routes->get('revenue','Revenue::index');
$routes->get('mentor/earnings', 'Mentor::earnings');
$routes->group('mentor', function($routes){
$routes->get('requests', 'MentorConsultation::index');
$routes->get('requests/view/(:num)', 'MentorConsultation::view/$1');
$routes->get('requests/accept/(:num)', 'MentorConsultation::accept/$1');
$routes->get('requests/reject/(:num)', 'MentorConsultation::reject/$1');
});