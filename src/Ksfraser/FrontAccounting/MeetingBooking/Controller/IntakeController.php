<?php
declare(strict_types=1);

namespace Ksfraser\FrontAccounting\MeetingBooking\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\MeetingBooking\Service\MeetingIntakeFormService;

/**
 * IntakeController — controller SRP for Intake Forms tab.
 *
 * @package ksf_FA_MeetingBooking
 * @since   1.0.0
 */
class IntakeController extends AbstractTabController
{
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new MeetingIntakeFormService();
    }

    protected function getPkField(): string
    {
        return 'id';
    }

    protected function getFieldMetadata(): array
    {
        return [
            'entity'      => 'intake_form',
            'table'       => '0_ksf_meeting_intake_forms',
            'label'       => 'Intake Form',
            'labelPlural' => 'Intake Forms',
            'hookPrefix'  => 'intake_form',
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
        return array_slice($this->service->searchIntakeForms([]), $offset, $perPage);
    }

    protected function countRows(): int
    {
        return count($this->service->searchIntakeForms([]));
    }

    protected function findRecord(string $pk): ?array
    {
        $dto = $this->service->findIntakeFormById((int)$pk);
        return $dto ? $dto->toArray() : null;
    }

    protected function createRecord(array $data): int
    {
        $dto = $this->service->createIntakeForm($data);
        return $dto->id;
    }

    protected function updateRecord(string $pk, array $data): void
    {
        $this->service->updateIntakeForm((int)$pk, $data);
    }

    protected function deleteRecord(string $pk): void
    {
        $this->service->deleteIntakeForm((int)$pk);
    }

    protected function fkOptions(): array
    {
        return [];
    }
}
