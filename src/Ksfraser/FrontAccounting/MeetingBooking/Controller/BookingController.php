<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\MeetingBooking\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\MeetingBooking\Service\MeetingBookingService;

/**
 * BookingController — controller SRP for Bookings tab.
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */
class BookingController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new MeetingBookingService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'meeting_booking',
            'table'       => '0_ksf_meeting_bookings',
            'label'       => 'Booking',
            'labelPlural' => 'Bookings',
            'hookPrefix'  => 'meeting_booking',
            'pk'          => 'id',
            'fields'      => [],
            'fk_ddls'     => [],
            'ddlHooks'    => [],
            'tableSettings' => [],
        ];
    }

    protected function listRows(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        return array_slice($this->service->searchBookings([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchBookings([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findBookingById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createBooking($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateBooking((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteBooking((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
