<?php

use App\Models\CarAd;
use App\Models\ShopRentAd;
use App\Models\JobSeekerAd;
use App\Models\SiteSetting;
use App\Models\CommercialAd;
use App\Models\JobVacancyAd;
use App\Models\BoatJetSkisAd;
use App\Models\AppWebsiteSaleAd;
use App\Models\InvestorWantedAd;
use Illuminate\Support\Facades\Log;
use App\Models\MotorcyclesBuggiesAd;
use Illuminate\Support\Facades\Lang;
use App\Models\RunningBusinessSaleAd;
use App\Models\CommercialLicenseSaleAd;
use Illuminate\Database\Eloquent\Model;
use App\Http\Requests\StoreCarAdsRequest;
use App\Http\Requests\StoreShopRentAdRequest;
use App\Http\Requests\StoreCommercialAdRequest;
use App\Http\Requests\StoreJobSeekerAdsRequest;
use App\Http\Requests\StoreBoatJetSkisAdRequest;
use App\Http\Requests\StoreJobVacancyAdsRequest;
use App\Http\Requests\StoreAppWebsiteSaleAdRequest;
use App\Http\Requests\StoreInvestorWantedAdRequest;
use App\Http\Requests\StoreMotorcyclesBuggiesAdRequest;
use App\Http\Requests\StoreRunningBusinessSaleAdRequest;

if (!function_exists('hasMeaningfulText')) {
    /**
     * Check if a given string contains any real meaningful text
     * (removes HTML, entities, spaces, and checks for emptiness).
     *
     * @param string $value
     * @return bool
     */
    function hasMeaningfulText(string $value): bool
    {
        $plainText = strip_tags($value);
        $plainText = html_entity_decode($plainText, ENT_QUOTES | ENT_HTML5);
        $plainText = preg_replace('/\xc2\xa0/', ' ', $plainText);
        return trim($plainText) !== '';
    }
}

if (!function_exists('limitTextWithHtml')) {
    /**
     * Limit text to a specific character count, handle HTML safely.
     *
     * @param string $text
     * @param int $limit
     * @param string $end
     * @return string
     */
    function limitTextWithHtml($text, $limit = 25, $end = '...')
    {
        // Strip all HTML tags first
        $cleanText = strip_tags($text);

        // If text is longer than limit, cut and append "..."
        return mb_strlen($cleanText) > $limit
            ? mb_substr($cleanText, 0, $limit) . $end
            : $cleanText;
    }
}

if (!function_exists('formatLabel')) {
    function formatLabel($value)
    {
        return ucwords(str_replace('_', ' ', $value));
    }
}

if (!function_exists('addMediaWithUniqueName')) {
    function addMediaWithUniqueName($model, $files, $collection = 'default')
    {
        $handle = function ($file) use ($model, $collection) {
            if (is_string($file)) {
                $extension = pathinfo($file, PATHINFO_EXTENSION);
            } else {
                $extension = $file->getClientOriginalExtension();
            }

            $uniqueName = uniqid('', true) . '.' . $extension;

            $mediaAdder = $model->addMedia($file);
            $mediaAdder->usingFileName($uniqueName)->toMediaCollection($collection);
        };

        if (is_array($files)) {
            foreach ($files as $file) {
                $handle($file);
            }
        } else {
            $handle($files);
        }
    }
}

if (!function_exists('getSiteLogoUrl')) {
    function getSiteLogoUrl($default = 'img/logo.png')
    {
        $setting = SiteSetting::where('key', 'site_logo')->first();

        return $setting?->getFirstMediaUrl('site_logo') ?: asset($default);
    }
}

if (! function_exists('truncateText')) {
    /**
     * Truncate a string to a specified length and add an ellipsis if necessary.
     *
     * @param  string  $text
     * @param  int  $start
     * @param  int  $length
     * @param  string  $ellipsis
     * @return string
     */
    function truncateText($text, $start = 0, $length = 25, $ellipsis = '...')
    {
        // Ensure the text is not empty
        if (empty($text)) {
            return '';
        }

        // Truncate the text and append ellipsis if it's longer than the length
        $truncated = substr($text, $start, $length);

        // Check if the text was actually truncated
        if (strlen($text) > $length) {
            return $truncated . $ellipsis;
        }

        return $truncated;
    }
}

if (!function_exists('siteSetting')) {
    function siteSetting($key = null, $default = "N/A")
    {
        if (is_null($key)) return "No key provided";

        return app('settings')->get($key, $default);
    }
}

if (!function_exists('generateUniqueShortCode')) {
    function generateUniqueShortCode(string $modelClass, string $column = 'ad_code', int $length = 10): string
    {
        do {
            $code = str_pad(mt_rand(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);
        } while ($modelClass::where($column, $code)->exists());

        return 'AD' . $code;
    }
}

if (!function_exists('activateAd')) {
    function activateAd($ad): void
    {
        $ad->status = 'active';
        $ad->save();
    }
}

if (!function_exists('formatAmount')) {
    function formatAmount($amount)
    {
        if (!is_numeric($amount)) {
            return '$0.00';
        }

        return '$' . number_format($amount, 2);
    }
}

if (!function_exists('numberFormat')) {
    function numberFormat($number)
    {
        if (!is_numeric($number)) {
            return '0';
        }

        return number_format($number);
    }
}

if (!function_exists('generateTransactionId')) {
    function generateTransactionId($prefix = 'TXN', $length = 5)
    {
        $random = strtoupper(Str::random($length));
        return $prefix . now()->format('YmdHis') . $random;
    }
}

if (!function_exists('getMediaUrl')) {
    function getMediaUrl($model, string $collection, string $default): string
    {
        return $model?->getFirstMediaUrl($collection) ?: asset($default);
    }
}


if (!function_exists('getUserProfileImage')) {
    function getUserProfileImage($model, string $collection = 'profile_image', string $default = 'assets/images/avatars/avatar-2.jpg'): ?string
    {
        return $model->getFirstMediaUrl($collection) ?: asset($default);
    }
}




