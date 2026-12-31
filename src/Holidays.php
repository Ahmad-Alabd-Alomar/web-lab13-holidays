<?php
namespace App;

class Holidays
{
    public static function summarize(array $raw): array
    {
        return array_map(fn($h) => [
            'date' => $h['date'] ?? '',
            'name' => $h['name'] ?? 'Unknown',
        ], $raw);
    }
}