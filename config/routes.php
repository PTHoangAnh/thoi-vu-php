<?php

declare(strict_types=1);

$router = new Core\Router;

// Public routes
$router->add('/', ['controller' => 'Home', 'action' => 'index']);
$router->add('/tra-cuu/vu-mua', ['controller' => 'Home', 'action' => 'seasonLookup']);
$router->add('/tra-cuu/cay-trong', ['controller' => 'Home', 'action' => 'cropLookup']);
$router->add('/cay-trong/{id:\d+}', ['controller' => 'Home', 'action' => 'cropDetail']);
$router->add('/ky-thuat-cham-soc', ['controller' => 'Home', 'action' => 'careStagesLookup']);
$router->add('/canh-bao', ['controller' => 'Home', 'action' => 'alerts']);

// Auth routes
$router->add('/dang-nhap', ['controller' => 'Auth', 'action' => 'showLogin']);
$router->add('/quen-mat-khau', ['controller' => 'Auth', 'action' => 'showForgotPassword']);
$router->add('/auth/login', ['controller' => 'Auth', 'action' => 'login']);
$router->add('/auth/quen-mat-khau', ['controller' => 'Auth', 'action' => 'forgotPassword']);
$router->add('/doi-mat-khau', ['controller' => 'Auth', 'action' => 'showChangePassword']);
$router->add('/doi-mat-khau/luu', ['controller' => 'Auth', 'action' => 'changePassword']);
$router->add('/dang-xuat', ['controller' => 'Auth', 'action' => 'logout']);

// Staff routes
$router->add('/can-bo/dashboard', ['controller' => 'Staff', 'action' => 'dashboard']);
$router->add('/can-bo/ho-so', ['controller' => 'Profile', 'action' => 'show']);
$router->add('/can-bo/ho-so/luu', ['controller' => 'Profile', 'action' => 'update']);
$router->add('/can-bo/cay-trong', ['controller' => 'Staff', 'action' => 'crops']);
$router->add('/can-bo/cay-trong/tao', ['controller' => 'Staff', 'action' => 'createCrop']);
$router->add('/can-bo/cay-trong/luu', ['controller' => 'Staff', 'action' => 'storeCrop']);
$router->add('/can-bo/cay-trong/sua/{id:\d+}', ['controller' => 'Staff', 'action' => 'editCrop']);
$router->add('/can-bo/cay-trong/cap-nhat/{id:\d+}', ['controller' => 'Staff', 'action' => 'updateCrop']);
$router->add('/can-bo/cay-trong/gui-duyet/{id:\d+}', ['controller' => 'Staff', 'action' => 'submitCrop']);
$router->add('/can-bo/cay-trong/xoa/{id:\d+}', ['controller' => 'Staff', 'action' => 'deleteCrop']);
$router->add('/can-bo/lich-thoi-vu', ['controller' => 'Staff', 'action' => 'calendars']);
$router->add('/can-bo/lich-thoi-vu/luu', ['controller' => 'Staff', 'action' => 'storeCalendar']);
$router->add('/can-bo/lich-thoi-vu/sua/{id:\d+}', ['controller' => 'Staff', 'action' => 'editCalendar']);
$router->add('/can-bo/lich-thoi-vu/cap-nhat/{id:\d+}', ['controller' => 'Staff', 'action' => 'updateCalendar']);
$router->add('/can-bo/lich-thoi-vu/gui-duyet/{id:\d+}', ['controller' => 'Staff', 'action' => 'submitCalendar']);
$router->add('/can-bo/lich-thoi-vu/xoa/{id:\d+}', ['controller' => 'Staff', 'action' => 'deleteCalendar']);
$router->add('/can-bo/ky-thuat', ['controller' => 'Staff', 'action' => 'careStages']);
$router->add('/can-bo/ky-thuat/luu', ['controller' => 'Staff', 'action' => 'storeCareStage']);
$router->add('/can-bo/ky-thuat/sua/{id:\d+}', ['controller' => 'Staff', 'action' => 'editCareStage']);
$router->add('/can-bo/ky-thuat/cap-nhat/{id:\d+}', ['controller' => 'Staff', 'action' => 'updateCareStage']);
$router->add('/can-bo/ky-thuat/gui-duyet/{id:\d+}', ['controller' => 'Staff', 'action' => 'submitCareStage']);
$router->add('/can-bo/ky-thuat/xoa/{id:\d+}', ['controller' => 'Staff', 'action' => 'deleteCareStage']);
$router->add('/can-bo/canh-bao', ['controller' => 'Staff', 'action' => 'staffAlerts']);
$router->add('/can-bo/canh-bao/luu', ['controller' => 'Staff', 'action' => 'storeAlert']);
$router->add('/can-bo/canh-bao/sua/{id:\d+}', ['controller' => 'Staff', 'action' => 'editAlert']);
$router->add('/can-bo/canh-bao/cap-nhat/{id:\d+}', ['controller' => 'Staff', 'action' => 'updateAlert']);
$router->add('/can-bo/canh-bao/gui-duyet/{id:\d+}', ['controller' => 'Staff', 'action' => 'submitAlert']);
$router->add('/can-bo/canh-bao/xoa/{id:\d+}', ['controller' => 'Staff', 'action' => 'deleteAlert']);

// Admin routes
$router->add('/admin/dashboard', ['controller' => 'Admin', 'action' => 'dashboard']);
$router->add('/admin/ho-so', ['controller' => 'Profile', 'action' => 'show']);
$router->add('/admin/ho-so/luu', ['controller' => 'Profile', 'action' => 'update']);
$router->add('/admin/can-bo', ['controller' => 'Admin', 'action' => 'staffAccounts']);
$router->add('/admin/can-bo/tao', ['controller' => 'Admin', 'action' => 'createStaff']);
$router->add('/admin/can-bo/luu', ['controller' => 'Admin', 'action' => 'storeStaff']);
$router->add('/admin/can-bo/khoa/{id:\d+}', ['controller' => 'Admin', 'action' => 'suspendStaff']);
$router->add('/admin/can-bo/reset-mat-khau/{id:\d+}', ['controller' => 'Admin', 'action' => 'resetStaffPassword']);
$router->add('/admin/duyet-noi-dung', ['controller' => 'Admin', 'action' => 'approvals']);
$router->add('/admin/duyet/cay-trong/{id:\d+}', ['controller' => 'Admin', 'action' => 'approveCrop']);
$router->add('/admin/tra-lai/cay-trong/{id:\d+}', ['controller' => 'Admin', 'action' => 'rejectCrop']);
$router->add('/admin/duyet/lich/{id:\d+}', ['controller' => 'Admin', 'action' => 'approveCalendar']);
$router->add('/admin/tra-lai/lich/{id:\d+}', ['controller' => 'Admin', 'action' => 'rejectCalendar']);
$router->add('/admin/duyet/ky-thuat/{id:\d+}', ['controller' => 'Admin', 'action' => 'approveCareStage']);
$router->add('/admin/tra-lai/ky-thuat/{id:\d+}', ['controller' => 'Admin', 'action' => 'rejectCareStage']);
$router->add('/admin/duyet/canh-bao/{id:\d+}', ['controller' => 'Admin', 'action' => 'approveAlert']);
$router->add('/admin/tra-lai/canh-bao/{id:\d+}', ['controller' => 'Admin', 'action' => 'rejectAlert']);
$router->add('/admin/don-vi', ['controller' => 'Admin', 'action' => 'units']);
$router->add('/admin/don-vi/luu', ['controller' => 'Admin', 'action' => 'storeUnit']);
$router->add('/admin/don-vi/cap-nhat/{id:\d+}', ['controller' => 'Admin', 'action' => 'updateUnit']);
$router->add('/admin/don-vi/xoa/{id:\d+}', ['controller' => 'Admin', 'action' => 'deleteUnit']);
$router->add('/admin/cau-hinh-thoi-tiet', ['controller' => 'Admin', 'action' => 'weatherSettings']);
$router->add('/admin/cau-hinh-thoi-tiet/luu', ['controller' => 'Admin', 'action' => 'saveWeatherSettings']);

return $router;
