<?php
declare(strict_types=1);

namespace Tests\Unit;

use ksfraser\MeetingBooking\Dto\MeetingBookingDto;
use ksfraser\MeetingBooking\Service\MeetingBookingService;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-MB-001-001-001
 * @since 1.0.0
 */
class MeetingBookingServiceTest extends TestCase
{
    private MeetingBookingService $service;

    protected function setUp(): void
    {
        $this->service = new MeetingBookingService();
    }

    public function testCreateBookingSuccess(): void
    {
        $dto = $this->service->createBooking([
            'booking_number' => 'MB-001000',
            'title' => 'Consultation',
            'description' => 'Initial consultation',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);

        $this->assertSame(1, $dto->id);
        $this->assertSame('MB-001000', $dto->booking_number);
        $this->assertSame('Test Booking', $dto->title);
        $this->assertSame(1, $dto->customer_id);
        $this->assertSame(5, $dto->employee_id);
        $this->assertNotNull($dto->created_at);
    }

    public function testCreateBookingStartDateRequired(): void
    {
        $this->expectException(MeetingBookingException::class);
        $this->expectExceptionCode(400);
        $this->service->createBooking([
            'booking_number' => 'MB-001001',
            'title' => 'No Start Date',
            'end_date' => '2026-10-15 11:00:00',
        ]);
    }

    public function testFindBookingById(): void
    {
        $created = $this->service->createBooking([
            'booking_number' => 'MB-001002',
            'title' => 'Find Me',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);
        $found = $this->service->findBookingById($created->id);
        $this->assertNotNull($found);
        $this->assertSame('Find Me', $found->title);
    }

    public function testFindBookingByIdNotFound(): void
    {
        $this->assertNull($this->service->findBookingById(999));
    }

    public function testSearchBookingsByStatus(): void
    {
        $this->service->createBooking([
            'booking_number' => 'MB-001004',
            'title' => 'Pending A',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
            'status' => 'pending',
        ]);
        $this->service->createBooking([
            'booking_number' => 'MB-001005',
            'title' => 'Confirmed B',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-16 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
            'status' => 'confirmed',
        ]);

        $pending = $this->service->searchBookings(['status' => 'pending']);
        $this->assertCount(1, $pending);
        $this->assertSame('Pending A', $pending[0]->title);

        $confirmed = $this->service->searchBookings(['status' => 'confirmed']);
        $this->assertCount(1, $confirmed);
        $this->assertSame('Confirmed B', $confirmed[0]->title);
    }

    public function testConfirmBooking(): void
    {
        $booking = $this->service->createBooking([
            'booking_number' => 'MB-001006',
            'title' => 'To Confirm',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
            'status' => 'pending',
        ]);
        $confirmed = $this->service->confirmBooking($booking->id);
        $this->assertSame('confirmed', $confirmed->status);
    }

    public function testConfirmBookingNotFound(): void
    {
        $this->expectException(MeetingBookingException::class);
        $this->expectExceptionCode(404);
        $this->service->confirmBooking(999);
    }

    public function testCancelBooking(): void
    {
        $booking = $this->service->createBooking([
            'booking_number' => 'MB-001007',
            'title' => 'To Cancel',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
            'status' => 'pending',
        ]);
        $cancelled = $this->service->cancelBooking($booking->id);
        $this->assertSame('cancelled', $cancelled->status);
    }

    public function testCancelBookingNotFound(): void
    {
        $this->expectException(MeetingBookingException::class);
        $this->expectExceptionCode(404);
        $this->service->cancelBooking(999);
    }

    public function testGetBookingsByEmployee(): void
    {
        $this->service->createBooking([
            'booking_number' => 'MB-001009',
            'title' => 'Emp 5 Booking',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 10,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);
        $this->service->createBooking([
            'booking_number' => 'MB-001010',
            'title' => 'Emp 20 Booking',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 20,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);

        $emp10 = $this->service->getBookingsByEmployee(10);
        $this->assertCount(1, $emp10);
        $this->assertSame('MB-001009', $emp10[0]->booking_number);
    }

    public function testGetBookingsByCustomer(): void
    {
        $this->service->createBooking([
            'booking_number' => 'MB-001009',
            'title' => 'Customer 1 Booking',
            'description' => 'Test',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);
        $this->service->createBooking([
            'booking_number' => 'MB-001010',
            'title' => 'Customer 2 Booking',
            'description' => 'Test',
            'customer_id' => 2,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);

        $customer1 = $this->service->getBookingsByCustomer(1);
        $this->assertCount(1, $customer1);
        $this->assertSame('MB-001009', $customer1[0]->booking_number);
    }

    public function testDtoToArray(): void
    {
        $dto = new MeetingBookingDto([
            'booking_number' => 'MB-001000',
            'title' => 'Test Booking',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);
        $arr = $dto->toArray();
        $this->assertSame('MB-001000', $arr['booking_number']);
        $this->assertSame('Test Booking', $arr['title']);
        $this->assertSame(1, $arr['customer_id']);
        $this->assertSame(5, $arr['employee_id']);
    }

    public function testDtoFromArray(): void
    {
        $dto = MeetingBookingDto::fromArray([
            'booking_number' => 'MB-001000',
            'title' => 'From Array',
            'customer_id' => 1,
            'employee_id' => 5,
            'start_date' => '2026-10-15 10:00:00',
            'end_date' => '2026-10-15 11:00:00',
        ]);
        $this->assertSame('MB-001000', $dto->booking_number);
        $this->assertSame('From Array', $dto->title);
        $this->assertSame(1, $dto->customer_id);
        $this->assertSame(5, $dto->employee_id);
    }
}
