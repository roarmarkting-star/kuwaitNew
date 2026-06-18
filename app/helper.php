<?php

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

if (!function_exists('gregorian_hijri_date')) {

    function gregorian_hijri_date($date = null)
    {
        // تاريخ الميلادي
        $fmtGregorian = new \IntlDateFormatter(
            'ar_EG@calendar=gregorian',
            \IntlDateFormatter::FULL,
            \IntlDateFormatter::NONE,
            'Africa/Cairo',
            \IntlDateFormatter::GREGORIAN,
            "EEEE، d MMMM yyyy"
        );

        // التاريخ الهجري
        $fmtHijri = new \IntlDateFormatter(
            'ar_EG@calendar=islamic',
            \IntlDateFormatter::FULL,
            \IntlDateFormatter::NONE,
            'Africa/Cairo',
            \IntlDateFormatter::TRADITIONAL,
            "d MMMM yyyy"
        );

        $date = $date ? Carbon::parse($date) : Carbon::now();

        return $fmtGregorian->format($date) . " - " . $fmtHijri->format($date) . " هـ";
    }
}

if (!function_exists('getWeather')) {

    /**
     * جلب الطقس لمدينة معينة
     *
     * @param string $city
     * @param string $units 'metric' أو 'imperial'
     * @return array|null
     */
    function getWeather()
    {
        $city = 'Kuwait';
        $apiKey = env('OPENWEATHER_API_KEY');
        if (!$apiKey) return null;

        $url = "https://api.openweathermap.org/data/2.5/forecast?q={$city}&appid={$apiKey}&units=metric&lang=ar";

        // try {
            $response = Http::get($url);

            if ($response->successful()) {
                $data = $response->json();

                $first = $data['list'][0] ?? null;
                if (!$first) return null;

                return [
                    'city'        => $data['city']['name'] ?? $city,
                    'country'     => $data['city']['country'] ?? '',
                    'temp_min'    => $first['main']['temp_min'] ?? '',
                    'temp_max'    => $first['main']['temp_max'] ?? '',
                    'temperature' => $first['main']['temp'] ?? '',
                    'description' => $first['weather'][0]['description'] ?? '',
                    'icon'        => isset($first['weather'][0]['icon'])
                        ? "https://openweathermap.org/img/wn/{$first['weather'][0]['icon']}@2x.png"
                        : '',
                    'datetime'    => $first['dt_txt'] ?? '',
                ];
            }
        // } catch (\Exception $e) {
        //     return null;
        // }

        return null;
    }
}

