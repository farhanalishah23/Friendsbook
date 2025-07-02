<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SiteSetting::truncate();

        $settings = [
            ['key' => 'email', 'value' => 'hello@raxa.com'],
            ['key' => 'phone', 'value' => '(+024) 592 71 449'],
            ['key' => 'address', 'value' => 'St. Here Mandalay, New York, U.K'],
            ['key' => 'google_map_link', 'value' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8385385572983!2d144.95358331584498!3d-37.81725074201705!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4dd5a05d97%3A0x3e64f855a564844d!2s121%20King%20St%2C%20Melbourne%20VIC%203000%2C%20Australia!5e0!3m2!1sen!2sbd!4v1612419490850!5m2!1sen!2sbd"></iframe>'],
            ['key' => 'facebook_link', 'value' => 'https://www.facebook.com/'],
            ['key' => 'twitter_link', 'value' => 'https://x.com/'],
            ['key' => 'linkedin_link', 'value' => 'https://www.linkedin.com/'],
            ['key' => 'youtube_link', 'value' => 'https://www.youtube.com/'],
            ['key' => 'tiktok_link', 'value' => 'https://www.tiktok.com/'],
            ['key' => 'instagram_link', 'value' => 'https://www.instagram.com/'],
            ['key' => 'company_description', 'value' => 'On the other hand, we denounce whteous indig nation and dislike men wh beguiled moraized er hand consec teturus adipis iscing elit eiusmod tempordunt labore dolore magna aliqua consector tetur adip iscing.'],
            ['key' => 'about_us_page', 'value' => null],
            ['key' => 'home_page', 'value' => null],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
