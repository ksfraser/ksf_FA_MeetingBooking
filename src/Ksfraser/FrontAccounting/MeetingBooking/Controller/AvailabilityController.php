<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\MeetingBooking\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\MeetingBooking\Service\MeetingAvailabilityService;

/**
 * AvailabilityController — controller SRP for Availability tab.
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */
class AvailabilityController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new MeetingAvailabilityService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'availability',
            'table'       => '0_ksf_meeting_availability',
            'label'       => 'Availability',
            'labelPlural' => 'Availabilities',
            'hookPrefix'  => 'availability',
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
        return array_slice($this->service->searchAvailability([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchAvailability([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findAvailabilityById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createAvailability($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateAvailability((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteAvailability((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
