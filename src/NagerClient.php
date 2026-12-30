<?php

namespace App;

class NagerClient
{
    public function fetch(string $country, int $year): array
    {
        $url = "https://date.nager.at/api/v3/PublicHolidays/$year/$country";
        $context = stream_context_create(['http' => ['timeout' => 10]]);
        $body = @file_get_contents($url, false, $context);

        if ($body === false) {
            throw new \RuntimeException('The holiday API did not respond');
        }

        $data = json_decode($body, true);

        return is_array($data) ? $data : [];
    }
}
