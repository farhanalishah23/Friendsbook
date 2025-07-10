<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\CarAd;
use App\Models\ContactUs;
use App\Models\ShopRentAd;
use App\Constants\AppConst;
use App\Models\JobSeekerAd;
use App\Models\SiteSetting;
use Illuminate\Support\Str;
use App\Models\CommercialAd;
use App\Models\JobVacancyAd;
use Illuminate\Http\Request;
use App\Models\BoatJetSkisAd;
use App\Models\AppWebsiteSaleAd;
use App\Models\InvestorWantedAd;
use Illuminate\Support\Facades\DB;
use App\Models\MotorcyclesBuggiesAd;
use App\Models\NewsletterSubscriber;
use App\Models\RunningBusinessSaleAd;
use Illuminate\Support\Facades\Schema;
use App\Models\CommercialLicenseSaleAd;
use App\Notifications\ContactUsSubmittedNotification;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Notifications\NewNewsletterSubscriberNotification;

class HomeController extends Controller
{
    public function feed(Request $request)
    {
        if (auth()->check() && auth()->user()->hasRole('user')) {
            $user = auth()->user();

            $posts = Post::with(['user', 'media', 'comments.user', 'ad'])->withCount(['likes', 'comments'])->latest()->take(10)->get();

            $posts->each(function ($post) {
                $post->is_liked_by_auth = $post->likes->contains('user_id', auth()->id());
            });

            return view('user.feed', compact('posts'));
        } else {
            return view('user.auth.login');
        }
    }

    public function aboutUs()
    {
        $aboutUs = SiteSetting::where('key', 'about_us_page')->first();
        $aboutContent = json_decode($aboutUs?->value) ?? null;

        return view('pages.about-us', compact('aboutUs', 'aboutContent'));
    }

    public function contactUs()
    {
        $contactUs = SiteSetting::where('key', 'contact_us_banner')->first();
        $bannerImage = $contactUs?->getFirstMediaUrl('contact_us_banner');

        return view('pages.contact-us', compact('bannerImage'));
    }

    public function contactFormSubmit(Request $request)
    {

        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'phone'   => 'required|string|max:100',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            // ContactUs::create($data);

            $admin = User::role('admin')->first();
            $admin->notify(new ContactUsSubmittedNotification($data));

            DB::commit();

            return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon.');
        } catch (Exception $e) {
            DB::rollBack();
            \Log::error('Error submitting contact form: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:newsletter_subscribers,email'
        ]);

        $subscriber = NewsletterSubscriber::create([
            'email' => $request->email,
        ]);

        // $admin = User::role('admin')->first();
        // $admin->notify(new NewNewsletterSubscriberNotification($subscriber->email));

        return response()->json([
            'status' => 'success',
            'message' => 'You have successfully subscribed to our newsletter.'
        ]);
    }

    public function terms()
    {
        $terms = SiteSetting::where('key', 'terms')->first();
        // $bannerImage = $terms?->getFirstMediaUrl('terms_and_condition_banner');

        return view('pages.terms', compact('terms'));
    }

    public function privacyPolicy()
    {
        $privacy = SiteSetting::where('key', 'privacy')->first();

        return view('pages.privacy', compact('privacy'));
    }

    public function destroyMedia(Media $media)
    {
        if (!$media) {
            return back()->with('error', 'Media not found.');
        }

        $media->delete();

        return back()->with('success', 'Media deleted successfully.');
    }
}
