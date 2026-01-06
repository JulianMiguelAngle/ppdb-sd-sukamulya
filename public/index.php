<?php
define('VIEW_PATH', __DIR__ . '/../app/View/');
require_once __DIR__ . '/../vendor/autoload.php';

use App\App\Router;
// use App\Controller\HomeController;
use App\Controller\StaffController;
use App\Controller\ParentController;

use App\Service\UserStaffService;
use App\Repository\UserStaffRepository;

$connection = \App\Config\Database::getConnection();
$userParentRepository = new \App\Repository\UserParentRepository($connection);
$userParentService = new \App\Service\UserParentService($userParentRepository);

$userStaffRepository = new UserStaffRepository($connection);
$userStaffService = new UserStaffService($userStaffRepository, $userParentRepository);

// Router::$service = $userParentService;
// Router::$service = $userStaffService;

Router::$parentService = $userParentService;
Router::$staffService = $userStaffService;

Router::add('GET', '/masuk', ParentController::class, 'loginView');
Router::add('GET', '/daftar', ParentController::class, 'registerView');
Router::add('POST', '/login', ParentController::class, 'login');
Router::add('POST', '/register', ParentController::class, 'register');
Router::add('GET', '/logout', ParentController::class, 'logout');

Router::add('GET', '/beranda', ParentController::class,'beranda');
Router::add('GET', '/data-calon-siswa/tahap-1', ParentController::class,'studentFormStage1');
Router::add('POST', '/data-calon-siswa/tahap-1', ParentController::class,'stage1');

Router::add('GET', '/data-calon-siswa/tahap-2', ParentController::class,'studentFormStage2');
Router::add('POST', '/data-calon-siswa/tahap-2', ParentController::class,'stage2');

Router::add('GET', '/data-calon-siswa/tahap-3', ParentController::class,'studentFormStage3');
Router::add('POST', '/data-calon-siswa/tahap-3', ParentController::class,'stage3');

Router::add('GET', '/data-calon-siswa/tahap-4', ParentController::class,'studentFormStage4');
Router::add('POST', '/data-calon-siswa/tahap-4', ParentController::class,'stage4');

Router::add('GET', '/unggah-dokumen', ParentController::class,'studentFormDocument');
Router::add('POST', '/unggah-dokumen', ParentController::class,'document');

Router::add('GET', '/bukti-pendaftaran', ParentController::class,'studentRegistrationProof');
Router::add('GET', '/download-bukti', ParentController::class,'downloadProof');


Router::add('GET', '/staff/masuk', StaffController::class, 'loginView');
Router::add('POST', '/staff/masuk', StaffController::class, 'login');
Router::add('GET', '/staff/dashboard', StaffController::class, 'dashboard');
Router::add('GET', '/staff/manajemen-pendaftar', StaffController::class, 'registrant');
Router::add('POST', '/staff/verify', StaffController::class, function: 'verify');
Router::add('GET', '/staff/logout', StaffController::class, 'logout');

Router::run();