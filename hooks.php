<?php
declare(strict_types=1);

/**
 * ksf_FA_MeetingBooking - FrontAccounting Module
 *
 * FA adapter over ksfraser/ksf-meetingbooking standalone business logic.
 *
 * @package   ksfraser\FrontAccounting\MeetingBooking
 * @author    Kevin Fraser
 * @version   2.4.19-0
 * @license   GPL-3.0
 *
 * @BABOK Related: FR-MB-001
 *
 * @hook      install           Called when module is installed.
 * @hook      uninstall         Called when module is deleted.
 * @hook      install_options   Register pages under MeetingBooking app.
 * @hook      install_access    Define security areas.
 * @hook      activate_extension Install SQL schema.
 */

define('SS_ksf_FA_MeetingBooking', 151 << 8);

$autoload = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

use Ksfraser\FrontAccounting\MeetingBooking\App\MeetingBookingAppShell;
use Ksfraser\FrontAccounting\MeetingBooking\App\MeetingBookingFrontController;
use ksfraser\MeetingBooking\Service\MeetingBookingService;
use ksfraser\FormBuilder\Service\FormProcessorService;

class hooks_ksf_FA_MeetingBooking extends hooks
{
    use \ksfraser\Traits\HookQueryProviderTrait;

    var $module_name = 'ksf_FA_MeetingBooking';
    var $version     = '2.4.19-0';

    protected function _getAdvertisedValues(): array
    {
        return [
            'meetingbooking.hooks_version' => '1.0',
            'meetingbooking.module_version' => '1.0.0',
            'meetingbooking.features' => ['bookings', 'slots', 'intake_forms', 'calendar_sync'],
        ];
    }

    public function getModuleConstants(&$data, $opts = null)
    {
        $constants = [
            'KSF_MEETINGBOOKING_MODULE_NAME' => $this->module_name,
            'KSF_MEETINGBOOKING_CAPABILITIES' => 'meeting_create,meeting_confirm,meeting_cancel,meeting_view,availability_view',
        ];
        $data['constants'] = $constants;
        $data['_module'] = $this->module_name;
        return $constants;
    }

    public function getModuleCapabilities(&$data, $opts = null)
    {
        $capabilities = [
            'meeting_create' => [
                'description' => 'Create meeting bookings',
                'methods' => ['CREATE_MEETING', 'MEETING_CREATED'],
            ],
            'meeting_confirm' => [
                'description' => 'Confirm meeting bookings',
                'methods' => ['CONFIRM_MEETING', 'MEETING_CONFIRMED'],
            ],
            'meeting_cancel' => [
                'description' => 'Cancel meeting bookings',
                'methods' => ['CANCEL_MEETING', 'MEETING_CANCELLED'],
            ],
            'meeting_view' => [
                'description' => 'View meeting bookings',
                'methods' => ['VIEW_MEETING', 'MEETING_VIEWED'],
            ],
            'availability_view' => [
                'description' => 'View availability slots',
                'methods' => ['VIEW_AVAILABILITY', 'AVAILABILITY_VIEWED'],
            ],
        ];
        $data['capabilities'] = $capabilities;
        $data['_module'] = $this->module_name;
        return $capabilities;
    }

    public function hasCapability(&$data, $opts = null)
    {
        $cap = $opts['capability'] ?? null;
        if ($cap === null) {
            return false;
        }
        $available = array_keys($this->getModuleCapabilities($data)['capabilities'] ?? []);
        return in_array($cap, $available, true);
    }

    public function respondToCapabilityRequest(&$data, $opts = null)
    {
        $cap = $opts['capability'] ?? null;
        if ($cap === null || !$this->hasCapability($data, $opts)) {
            $data['supported'] = false;
            return;
        }
        $data['supported'] = true;
        $data['module'] = $this->module_name;
    }

    /**
     * Register module menus under MeetingBooking application
     */
    function install_options($app) {
        if ($app->id == 'orders' && method_exists($this, 'add_module_app')) {
            $this->add_module_app('meetingbookings', _("Meeting Bookings"), 'modules/ksf_FA_MeetingBooking/index.php?view=bookings', SA_ksf_FA_MeetingBookingVIEW);
            $this->add_module_app('meeting_availability', _("Availability"), 'modules/ksf_FA_MeetingBooking/index.php?view=availability', SA_ksf_FA_MeetingBookingVIEW);
            $this->add_module_app('meeting_config', _("Meeting Config"), 'modules/ksf_FA_MeetingBooking/index.php?view=config', SA_ksf_FA_MeetingBookingMANAGE);
        }
    }

    /**
     * Define security permission areas
     */
    function install_access() {
        $security_sections[SS_ksf_FA_MeetingBooking] = _("Meeting Booking");
        $security_areas['SA_ksf_FA_MeetingBookingVIEW'] = array(
            SS_ksf_FA_MeetingBooking | 1,
            _("View Meeting Bookings")
        );
        $security_areas['SA_ksf_FA_MeetingBookingMANAGE'] = array(
            SS_ksf_FA_MeetingBooking | 2,
            _("Manage Meeting Booking Config")
        );
        $security_areas['SA_ksf_FA_MeetingBookingCREATE'] = array(
            SS_ksf_FA_MeetingBooking | 3,
            _("Create Meeting Bookings")
        );
        $security_areas['SA_ksf_FA_MeetingBookingCONFIRM'] = array(
            SS_ksf_FA_MeetingBooking | 3,
            _("Confirm Meeting Bookings")
        );
        $security_areas['SA_ksf_FA_MeetingBookingCANCEL'] = array(
            SS_ksf_FA_MeetingBooking | 5,
            _("Cancel Meeting Bookings")
        );
        return array($security_areas, $security_sections);
    }

    /**
     * Install database schema on activation
     */
    function activate_extension($company, $check_only=true) {
        $this->ensure_composer_dependencies();

        if (!$this->ksf_fa_common_available()) {
            display_warning(_('Meeting Booking requires the ksf-fa-common Composer package. Run composer install, then re-activate Meeting Booking.'));
            return false;
        }

        if (!\$check_only) {
            \$this->install_common_table('ksf_modules.sql');
        }

        if (file_exists(dirname(__FILE__) . '/sql/install.sql')) {
            \$updates = array(
                'ksf_meeting_bookings.sql'      => array('meeting_bookings'),
                'ksf_meeting_availability.sql'  => array('meeting_availability'),
                'ksf_meeting_intake_forms.sql'  => array('meeting_intake_forms'),
                'ksf_meeting_intake_responses.sql' => array('meeting_intake_responses'),
            );
            return \$this->update_databases(\$company, \$updates, \$check_only);
        }

        return true;
    }

    private function ksf_fa_common_available()
    {
        \$autoload = dirname(__FILE__) . '/vendor/autoload.php';
        if (!file_exists(\$autoload)) {
            return false;
        }
        return class_exists('ksfraser\\FrontAccounting\\Common\\Utils\\SchemaInstaller', false);
    }

    private function install_common_table(string \$tableFile): bool
    {
        \$vendorDir = dirname(__FILE__) . '/vendor/ksfraser/ksf-fa-common';
        \$sqlPath   = \$vendorDir . '/sql/' . \$tableFile;

        if (!file_exists(\$sqlPath)) {
            error_log('KSF Module: common table SQL not found: ' . \$sqlPath);
            return false;
        }

        \$sql = file_get_contents(\$sqlPath);
        if (\$sql === false) {
            return false;
        }

        \$sql = preg_replace('/--[^\n]*/', '', \$sql);
        \$sql = preg_replace('/\/\*.*?\*\//s', '', \$sql);
        \$statements = array_map('trim', explode(';', \$sql));

        \$ok = true;
        foreach (\$statements as \$stmt) {
            \$stmt = trim(\$stmt);
            if (\$stmt === '') {
                continue;
            }
            if (!db_query(\$stmt, 'Common table install failed: ' . substr(\$stmt, 0, 80))) {
                \$ok = false;
            }
        }
        return \$ok;
    }

    private function ensure_composer_dependencies() {
        \$module_dir = dirname(__FILE__);
        \$autoload_path = \$module_dir . '/vendor/autoload.php';

        if (file_exists(\$autoload_path)) {
            return;
        }

        \$composer_path = \$module_dir . '/composer.json';
        if (!file_exists(\$composer_path)) {
            return;
        }

        chdir(\$module_dir);
        \$output = array();
        \$return_code = 0;
        exec('composer install --no-interaction --prefer-dist 2>&1', \$output, \$return_code);
        if (\$return_code !== 0) {
            error_log('KSF Module: composer install failed: ' . implode("\n", \$output));
        }
    }
}