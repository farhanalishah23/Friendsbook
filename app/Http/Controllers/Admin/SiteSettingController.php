<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAboutUsRequest;
use App\Http\Requests\UpdateHomePageRequest;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch site settings and reject those that are category keys

        $skipKeys = [
            'about_us_page',
            'home_page',
        ];

        $siteSettings = SiteSetting::all()->reject(function ($setting) use ($skipKeys) {
            return in_array($setting->key, $skipKeys);
        });

        return view('admin.site-settings.index', compact('siteSettings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.site-settings.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
            'value' => 'required|string',
        ]);

        SiteSetting::create($data);

        return redirect()->route('admin.site-settings.index')->with('success', 'Site Setting created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $siteSetting = SiteSetting::findOrFail($id);
        return view('admin.site-settings.show', compact('siteSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $siteSetting = SiteSetting::findOrFail($id);
        return view('admin.site-settings.edit', compact('siteSetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'key' => 'nullable|string',
            'value' => 'required|string',
        ]);

        $siteSetting = SiteSetting::findOrFail($id);
        $siteSetting->update($data);

        return redirect()->route('admin.site-settings.index')->with('success', 'Site Setting updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $siteSetting = SiteSetting::findOrFail($id);
        $siteSetting->delete();

        return redirect()->route('admin.site-settings.index')->with('success', 'Site Setting deleted successfully.');
    }

    public function showSettings()
    {
        $siteLogo = SiteSetting::where('key', 'site_logo')->first();

        // $bannerImageSetting = SiteSetting::where('key', 'banner_image')->first();
        // $landingBannerImage = $bannerImageSetting?->getFirstMediaUrl('banner_image');

        // $adDetails = SiteSetting::where('key', 'ad_details_banner')->first();
        // $adDetailsBanner = $adDetails?->getFirstMediaUrl('ad_details_banner');

        // $faq = SiteSetting::where('key', 'faq_banner')->first();
        // $faqBanner = $faq?->getFirstMediaUrl('faq_banner');

        // $aboutUs = SiteSetting::where('key', 'about_us_banner')->first();
        // $aboutUsBanner = $aboutUs?->getFirstMediaUrl('about_us_banner');

        // $contactUs = SiteSetting::where('key', 'contact_us_banner')->first();
        // $contactUsBanner = $contactUs?->getFirstMediaUrl('contact_us_banner');

        // $termsAndCondition = SiteSetting::where('key', 'terms_and_condition_banner')->first();
        // $termsAndConditionBanner = $termsAndCondition?->getFirstMediaUrl('terms_and_condition_banner');

        // $categories = $this->categories;
        // $categoryMedia = [];

        // foreach ($categories as $category) {
        //     $key = $category['key'];
        //     $record = SiteSetting::where('key', $key)->first();

        //     // Fallback for icon and background
        //     $categoryMedia[$key]['icon'] = $record?->getFirstMediaUrl('category_icon') ?: $category['icon'];
        //     $categoryMedia[$key]['background'] = $record?->getFirstMediaUrl('category_background_image') ?: getAdImageUrl();

        //     // Handling subcategories if present
        //     if (isset($category['subCategories'])) {
        //         foreach ($category['subCategories'] as $subCategory) {
        //             $subKey = $subCategory['key'];
        //             $subRecord = SiteSetting::where('key', $subKey)->first();

        //             // Fallback for subcategory icon and background
        //             $categoryMedia[$subKey]['icon'] = $subRecord?->getFirstMediaUrl('category_icon') ?: $subCategory['icon'];
        //             $categoryMedia[$subKey]['background'] = $subRecord?->getFirstMediaUrl('category_background_image') ?: getAdImageUrl();
        //         }
        //     }
        // }

        return view('admin.auth.settings', compact('siteLogo'))->with('tab', 'password');
    }

    public function updateSiteLogo(Request $request)
    {
        $request->validate([
            'site_logo' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:10240',   // 10MB
        ]);

        $setting = SiteSetting::firstOrCreate(['key' => 'site_logo']);

        $setting->clearMediaCollection('site_logo');
        addMediaWithUniqueName($setting, $request->file('site_logo'), 'site_logo');

        return back()->with('success', 'Site logo updated successfully!');
    }

    public function updateLandingBanner(Request $request)
    {
        $request->validate([
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
            'banner_heading_en' => 'required|string|max:255',
            'banner_description_en' => 'required|string|max:1000',
            'banner_heading_ar' => 'required|string|max:255',
            'banner_description_ar' => 'required|string|max:1000',
        ]);

        $keys = [
            'banner_heading_en',
            'banner_description_en',
            'banner_heading_ar',
            'banner_description_ar',
        ];

        foreach ($keys as $key) {
            siteSetting()->set($key, $request->input($key));
        }

        if ($request->hasFile('banner_image')) {
            $setting = SiteSetting::firstOrCreate(['key' => 'banner_image']);
            $setting->clearMediaCollection('banner_image');
            addMediaWithUniqueName($setting, $request->file('banner_image'), 'banner_image');
        }

        return redirect()->back()->with('success', 'Landing Page Banner updated successfully!');
    }

    // public function updateBanner(Request $request)
    // {
    //     $request->validate([
    //         'ad_details_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
    //         'faq_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
    //         'about_us_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
    //         'contact_us_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
    //         'terms_and_condition_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',   // 10MB
    //     ]);

    //     if ($request->hasFile('ad_details_banner')) {
    //         $setting = SiteSetting::firstOrCreate(['key' => 'ad_details_banner']);
    //         $setting->clearMediaCollection('ad_details_banner');
    //         addMediaWithUniqueName($setting, $request->file('ad_details_banner'), 'ad_details_banner');
    //     }

    //     if ($request->hasFile('faq_banner')) {
    //         $setting = SiteSetting::firstOrCreate(['key' => 'faq_banner']);
    //         $setting->clearMediaCollection('faq_banner');
    //         addMediaWithUniqueName($setting, $request->file('faq_banner'), 'faq_banner');
    //     }

    //     if ($request->hasFile('about_us_banner')) {
    //         $setting = SiteSetting::firstOrCreate(['key' => 'about_us_banner']);
    //         $setting->clearMediaCollection('about_us_banner');
    //         addMediaWithUniqueName($setting, $request->file('about_us_banner'), 'about_us_banner');
    //     }

    //     if ($request->hasFile('contact_us_banner')) {
    //         $setting = SiteSetting::firstOrCreate(['key' => 'contact_us_banner']);
    //         $setting->clearMediaCollection('contact_us_banner');
    //         addMediaWithUniqueName($setting, $request->file('contact_us_banner'), 'contact_us_banner');
    //     }

    //     if ($request->hasFile('terms_and_condition_banner')) {
    //         $setting = SiteSetting::firstOrCreate(['key' => 'terms_and_condition_banner']);
    //         $setting->clearMediaCollection('terms_and_condition_banner');
    //         addMediaWithUniqueName($setting, $request->file('terms_and_condition_banner'), 'terms_and_condition_banner');
    //     }

    //     return back()->with('success', 'Banner updated successfully!');
    // }

    public function aboutUs()
    {
        $aboutUs = SiteSetting::where('key', 'about_us_page')->first();
        $aboutUsSettings = json_decode($aboutUs?->value);

        return view('admin.pages.aboutus', compact('aboutUs', 'aboutUsSettings'));
    }

    public function updateAboutUs(UpdateAboutUsRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {

            $about = SiteSetting::firstOrCreate(['key' => 'about_us_page']);

            foreach (['section1_image', 'section3_image', 'section4_image', 'section5_image'] as $field) {
                if ($request->hasFile($field)) {
                    $about->clearMediaCollection($field);
                    addMediaWithUniqueName($about, $request->file($field), $field);
                }
            }

            for ($i = 1; $i <= 4; $i++) {
                $field = "section2_card_icon{$i}";

                if ($request->hasFile($field)) {
                    $about->clearMediaCollection($field);
                    addMediaWithUniqueName($about, $request->file($field), $field);
                }
            }

            for ($i = 1; $i <= 2; $i++) {
                $field = "section2_feature_icon{$i}";

                if ($request->hasFile($field)) {
                    $about->clearMediaCollection($field);
                    addMediaWithUniqueName($about, $request->file($field), $field);
                }
            }

            $about->update([
                'value' => json_encode($data),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'About Us content updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optionally log the error for debugging
            Log::error('About Us Update Error: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function terms()
    {
        $terms = SiteSetting::where('key', 'terms')->first();

        return view('admin.pages.terms', compact('terms'));
    }

    public function updateTerms(Request $request)
    {
        $request->validate([
            'terms' => 'nullable',
        ]);

        $terms = SiteSetting::firstOrCreate(['key' => 'terms']);
        $terms->update([
            'value' => $request->input('terms'),
        ]);

        return redirect()->back()->with('success', 'Terms updated successfully.');
    }

    public function privacyPolicy()
    {
        $privacy = SiteSetting::where('key', 'privacy')->first();

        return view('admin.pages.privacy', compact('privacy'));
    }

    public function updatePrivacyPolicy(Request $request)
    {
        $request->validate([
            'privacy' => 'nullable',
        ]);

        $privacy = SiteSetting::firstOrCreate(['key' => 'privacy']);
        $privacy->update([
            'value' => $request->input('privacy'),
        ]);

        return redirect()->back()->with('success', 'Privacy Policy updated successfully.');
    }

    public function homePage()
    {
        $homePage = SiteSetting::where('key', 'home_page')->first();
        $homePageSettings = json_decode($homePage?->value);

        return view('admin.pages.home', compact('homePage', 'homePageSettings'));
    }

    public function updateHomePage(UpdateHomePageRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {

            $homePage = SiteSetting::firstOrCreate(['key' => 'home_page']);

            for ($i = 1; $i <= 3; $i++) {
                $field = "section1_slider{$i}_image";

                if ($request->hasFile($field)) {
                    $homePage->clearMediaCollection($field);
                    addMediaWithUniqueName($homePage, $request->file($field), $field);
                }
            }

            for ($i = 1; $i <= 3; $i++) {
                $field = "section3_card_icon{$i}";

                if ($request->hasFile($field)) {
                    $homePage->clearMediaCollection($field);
                    addMediaWithUniqueName($homePage, $request->file($field), $field);
                }
            }

            for ($i = 1; $i <= 3; $i++) {
                $field = "section4_feature_icon{$i}";

                if ($request->hasFile($field)) {
                    $homePage->clearMediaCollection($field);
                    addMediaWithUniqueName($homePage, $request->file($field), $field);
                }
            }

            for ($i = 1; $i <= 4; $i++) {
                $field = "section6_card_icon{$i}";

                if ($request->hasFile($field)) {
                    $homePage->clearMediaCollection($field);
                    addMediaWithUniqueName($homePage, $request->file($field), $field);
                }
            }

            foreach (['section4_image', 'section7_image', 'section8_image'] as $field) {
                if ($request->hasFile($field)) {
                    $homePage->clearMediaCollection($field);
                    addMediaWithUniqueName($homePage, $request->file($field), $field);
                }
            }

            $homePage->update([
                'value' => json_encode($data),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'About Us content updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optionally log the error for debugging
            Log::error('About Us Update Error: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
