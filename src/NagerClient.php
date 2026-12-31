<?php
namespace App;

class NagerClient
{
    public function fetch(int $year, string $country): array
    {
        $url = "https://date.nager.at/api/v3/PublicHolidays/$year/$country";
        $json = @file_get_contents($url);
        if ($json === false) {
            throw new \RuntimeException('API request failed');
        }
        return json_decode($json, true) ?? [];
    }
}