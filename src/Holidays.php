<?php

namespace App;

class Holidays
{
    public static function summarize(array $raw): array
    {
        $result = [];

        foreach ($raw as $item) {
            if (empty($item['date'])) {
                continue;
            }

            $result[] = [
                'date' => $item['date'],
                'name' => $item['name'] ?? 'Unknown holiday',
                'localName' => $item['localName'] ?? '',
            ];
        }

        return $result;
    }
}
