<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\MeetingBooking\App;

use ksfraser\FrontAccounting\Common\App\AbstractAppShell;
use ksfraser\FrontAccounting\Common\Menu\FAModuleMenu;
use Ksfraser\FrontAccounting\MeetingBooking\Controller\BookingController;
use Ksfraser\FrontAccounting\MeetingBooking\Controller\AvailabilityController;

/**
 * MeetingBookingAppShell — application shell SRP.
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */
class MeetingBookingAppShell extends AbstractAppShell
{
    public function __construct()
    {
        parent::__construct('meetingbooking', 'index.php', 'view', 'bookings');

        $this->add_module(_("Meeting Booking"));

        $menu = new FAModuleMenu(
            'modules/ksf_FA_MeetingBooking/index.php',
            'view',
            ''
        );

        $menu->addItem('bookings', _("Meeting Bookings"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MeetingBookingVIEW');
        $menu->addItem('availability', _("Availability"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MeetingBookingVIEW');
        $menu->addItem('config', _("Meeting Config"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_ksf_FA_MeetingBookingMANAGE');

        $this->add_extensions();
    }
}
