<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomePageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        // Section 1 slider
        for ($i = 1; $i <= 3; $i++) {
            $rules["section1_slider{$i}_image"] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'];
            $rules["section1_slider{$i}_pre_title"] = ['nullable', 'string', 'max:255'];
            $rules["section1_slider{$i}_title"] = ['nullable', 'string', 'max:255'];
            $rules["section1_slider{$i}_description"] = ['nullable', 'string'];
        }

        // Section 2
        $rules['section2_exchange_rate'] = ['nullable'];
        $rules['section2_transition_fees'] = ['nullable'];


        // Section 3 cards
        for ($i = 1; $i <= 4; $i++) {
            $rules["section3_card_icon$i"]        = 'nullable|image|mimes:jpg,jpeg,png,svg,webp';
            $rules["section3_card_title$i"]       = 'nullable|string|max:255';
            $rules["section3_card_description$i"] = 'nullable|string|max:1000';
        }


        // Section 4
        $rules['section4_image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'];
        $rules['section4_pre_title'] = ['nullable', 'string', 'max:255'];
        $rules['section4_title'] = ['nullable', 'string', 'max:255'];
        $rules['section4_description'] = ['nullable', 'string'];
        for ($i = 1; $i <= 3; $i++) {
            $rules["section4_feature_icon$i"]        = 'nullable|image|mimes:jpg,jpeg,png,svg,webp';
            $rules["section4_feature_title$i"]       = 'nullable|string|max:255';
            $rules["section4_feature_description$i"] = 'nullable|string|max:1000';
        }


        // Section 5
        $rules['section5_happy_customers'] = ['nullable'];
        $rules['section5_years_banking'] = ['nullable'];
        $rules['section5_our_branches'] = ['nullable'];
        $rules['section5_projects'] = ['nullable'];


        // Section 6
        $rules['section6_pre_title'] = ['nullable', 'string', 'max:255'];
        $rules['section6_title'] = ['nullable', 'string', 'max:255'];
        for ($i = 1; $i <= 4; $i++) {
            $rules["section6_card_icon$i"]        = 'nullable|image|mimes:jpg,jpeg,png,svg,webp';
            $rules["section6_card_title$i"]       = 'nullable|string|max:255';
            $rules["section6_card_description$i"] = 'nullable|string|max:1000';
        }


        // Section 7
        $rules['section7_pre_title'] = ['nullable', 'string', 'max:255'];
        $rules['section7_title'] = ['nullable', 'string', 'max:255'];
        $rules['section7_description'] = ['nullable', 'string', 'max:1000'];
        $rules['section7_image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'];
        for ($i = 1; $i <= 3; $i++) {
            $rules["section7_line$i"] = 'nullable|string|max:255';
        }


        // Section 8
        $rules['section8_pre_title'] = ['nullable', 'string', 'max:255'];
        $rules['section8_title'] = ['nullable', 'string', 'max:255'];
        $rules['section8_description'] = ['nullable', 'string', 'max:1000'];
        $rules['section8_image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'];
        for ($i = 1; $i <= 4; $i++) {
            $rules["section8_line$i"] = 'nullable|string|max:255';
        }

        return $rules;
    }
}
