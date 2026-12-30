<?php

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-01-01',
            'name' => "New Year's Day",
            'localName' => 'Nova godina',
            'countryCode' => 'BA',
        ]];

        $this->assertSame(
            [['date' => '2027-01-02', 'name' => "New Year's Day", 'localName' => 'Nova godina']],
            Holidays::summarize($raw)
        );
    }

    public function test_summarize_returns_empty_array_for_empty_answer(): void
    {
        $this->assertSame([], Holidays::summarize([]));
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $raw = [['date' => '2027-03-01'], ['name' => 'No date']];

        $this->assertSame(
            [['date' => '2027-03-01', 'name' => 'Unknown holiday', 'localName' => '']],
            Holidays::summarize($raw)
        );
    }
}
