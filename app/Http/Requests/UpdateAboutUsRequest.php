<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutUsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all users or apply your logic here
    }

    public function rules(): array
    {
        $rules = [
            // Section 1
            'section1_pre_title'   => 'nullable|string|max:255',
            'section1_title'       => 'nullable|string|max:255',
            'section1_description' => 'nullable|string|max:1000',
            'section1_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,svg',

            // Section 2
            'section2_pre_title' => 'nullable|string|max:255',
            'section2_title'     => 'nullable|string|max:255',

            // Section 3
            'section3_pre_title'   => 'nullable|string|max:255',
            'section3_title'       => 'nullable|string|max:255',
            'section3_description' => 'nullable|string|max:1000',
            'section3_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,svg',

            // Section 4
            'section4_pre_title' => 'nullable|string|max:255',
            'section4_title'     => 'nullable|string|max:255',
            'section4_description' => 'nullable|string|max:1000',
            'section4_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg',

            // Section 5
            'section5_pre_title' => 'nullable|string|max:255',
            'section5_title'     => 'nullable|string|max:255',
            'section5_description' => 'nullable|string|max:1000',
            'section5_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg',
        ];

        // Section 1 lines
        for ($i = 1; $i <= 3; $i++) {
            $rules["section1_line$i"] = 'nullable|string|max:255';
        }

        // Section 2 cards
        for ($i = 1; $i <= 4; $i++) {
            $rules["section2_card_icon$i"]        = 'nullable|image|mimes:jpg,jpeg,png,svg,webp';
            $rules["section2_card_title$i"]       = 'nullable|string|max:255';
            $rules["section2_card_description$i"] = 'nullable|string|max:1000';
        }

        // Section 3 lines
        for ($i = 1; $i <= 3; $i++) {
            $rules["section3_line$i"] = 'nullable|string|max:255';
        }

        // Section 4 lines
        for ($i = 1; $i <= 4; $i++) {
            $rules["section4_line$i"] = 'nullable|string|max:255';
        }

        // Section 5 features
        for ($i = 1; $i <= 2; $i++) {
            $rules["section2_feature_icon$i"]        = 'nullable|image|mimes:jpg,jpeg,png,svg,webp';
            $rules["section5_feature_title$i"] = 'nullable|string|max:255';
            $rules["section5_feature_description$i"] = 'nullable|string|max:1000';
        }

        return $rules;
    }
}
