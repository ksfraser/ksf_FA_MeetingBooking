<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\MeetingBooking\App;

use ksfraser\FrontAccounting\Common\App\AbstractFrontController;

/**
 * MeetingBookingFrontController — single front controller.
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */
class MeetingBookingFrontController extends AbstractFrontController
{
    public function __construct(
        MeetingBookingAppShell $appShell,
        string $fallbackSecurityArea,
        string $path_to_root
    ) {
        parent::__construct($appShell, $fallbackSecurityArea, $path_to_root);
    }
}
