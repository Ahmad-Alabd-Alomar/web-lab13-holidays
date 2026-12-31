<?php
use PHPUnit\Framework\TestCase;
use App\Holidays;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_date_and_name(): void
    {
        $raw = [['date' => '2027-01-01', 'name' => "New Year's Day", 'countryCode' => 'BA']];
        $this->assertSame(
            [['date' => '2027-01-01', 'name' => "New Year's Day"]],
            Holidays::summarize($raw)
        );
    }

    public function test_summarize_handles_empty_and_missing_fields(): void
    {
        $this->assertSame([], Holidays::summarize([]));
        $this->assertSame([['date' => '', 'name' => 'Unknown']], Holidays::summarize([[]]));
    }
}