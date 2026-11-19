<?php
/**
 * ksf_FA_MeetingBooking — single front controller.
 *
 * URL shape:
 *   index.php                                default tab (bookings list)
 *   index.php?view=bookings                  read a tab
 *   index.php?tab=bookings                   alias
 *   index.php?view=bookings&page=3           tab + paging
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */

chdir(__DIR__);

if (file_exists(__DIR__ . '/bootstrap.php')) {
    require_once __DIR__ . '/bootstrap.php';
}

$path_to_root = "../..";

$frontController = new \Ksfraser\FrontAccounting\MeetingBooking\App\MeetingBookingFrontController(
    new \Ksfraser\FrontAccounting\MeetingBooking\App\MeetingBookingAppShell(),
    'SA_ksf_FA_MeetingBookingVIEW',
    $path_to_root
);

$page_security = $frontController->getSecurityArea();
include_once($path_to_root . "/includes/session.inc");
add_access_extensions();

include_once($path_to_root . "/includes/ui.inc");

$frontController->run();
