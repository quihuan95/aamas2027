<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VietcombankRate
{
    public const URL = 'https://portal.vietcombank.com.vn/Usercontrols/TVPortal.TyGia/pXML.aspx';

    public static function usdSell(): ?float
    {
        $key = 'exchange:vcb:usd-sell';
        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached === false ? null : (float) $cached;
        }

        $rate = null;
        try {
            $response = Http::connectTimeout(2)->timeout(5)->get(self::URL);
            if ($response->successful()) {
                $xml = simplexml_load_string($response->body(), options: LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
                $rows = $xml === false ? [] : $xml->xpath('/ExrateList/Exrate[@CurrencyCode="USD"]');
                $sell = trim((string) ($rows[0]['Sell'] ?? ''));
                if (preg_match('/^(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d{1,2})?$/D', $sell)) {
                    $value = (float) str_replace(',', '', $sell);
                    $rate = $value > 0 && is_finite($value) ? $value : null;
                }
            }
        } catch (ConnectionException) {
            // Checkout can resume once the bank publishes a reachable quote.
        }

        Cache::put($key, $rate ?? false, $rate === null ? 30 : 900);
        return $rate;
    }
}
