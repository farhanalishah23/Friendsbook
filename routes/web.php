<?php

use App\Models\Message;
use App\Events\ChatMessageSent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\AdReviewController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\User\MessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\SocialAuthController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\ManageAdReviewController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\WalletController;


Route::group(['middleware' => ['guest']], function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});





// Frontend Routes

Route::group(['middleware' => ['guest']], function () {
    Route::get('login', [UserAuthController::class, 'getLogin'])->name('get.login');
    Route::get('register', [UserAuthController::class, 'getRegister'])->name('get.register');
    Route::post('login', [UserAuthController::class, 'login'])->name('login.submit');
    Route::post('register', [UserAuthController::class, 'register'])->name('register.submit');
    Route::get('reset-password', [UserAuthController::class, 'showResetPassword'])->name('resetPassword');
    Route::post('reset-password', [UserAuthController::class, 'resetPassword'])->name('resetPassword.submit');
    Route::get('password/reset/{token}', [UserAuthController::class, 'showUpdatePassword'])->name('password.update.form');
    Route::post('password/update', [UserAuthController::class, 'updatePasswordSubmit'])->name('password.update.submit');
});

Route::get('/', [HomeController::class, 'feed'])->name('feed');
Route::get('/feed/load-more', [PostController::class, 'loadMoreFeed'])->name('loadMoreFeed');
Route::get('auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);

Route::get('terms', [HomeController::class, 'terms'])->name('terms');
Route::get('about-us', [HomeController::class, 'aboutUs'])->name('aboutUs');
Route::get('contact-us', [HomeController::class, 'contactUs'])->name('contactUs');
Route::post('/contact/send', [HomeController::class, 'contactFormSubmit'])->name('submit.contactForm')->middleware('throttle:5,10');
Route::get('/faqs', [FaqController::class, 'faqs'])->name('faqs');
Route::get('privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribe'])->name('newsletter.subscribe');



Route::middleware(['auth', 'role:user', 'checkUserStatus'])->group(function () {
    Route::get('{username}/timeline', [UserDashboardController::class, 'timeline'])->name('timeline');
});


Route::middleware(['auth', 'role:user', 'checkUserStatus'])->as('user.')->prefix('user/')->group(function () {
    Route::get('logout', [UserAuthController::class, 'logout'])->name('logout');
    Route::get('profile', [UserAuthController::class, 'getProfile'])->name('getProfile');
    Route::put('profile', [UserAuthController::class, 'updateProfile'])->name('updateProfile');
    Route::get('settings', [UserAuthController::class, 'getSettings'])->name('getSettings');
    Route::put('change-password', [UserAuthController::class, 'changePassword'])->name('changePassword');
    // Route::get('notifications', [UserDashboardController::class, 'getNotifications'])->name('notifications');

    Route::get('widthdrals', [UserDashboardController::class, 'withdrawals'])->name('withdrawals');
    Route::post('withdrawal', [UserDashboardController::class, 'withdrawalSubmit'])->name('withdrawals.store');

    Route::get('deposits', [UserDashboardController::class, 'deposits'])->name('deposits');
    Route::post('deposit', [UserDashboardController::class, 'depositSubmit'])->name('deposits.store');

    // Route::get('/loadmore-notifications', [NotificationController::class, 'loadmoreNotifications'])->name('loadmoreNotifications');
});








Route::middleware(['auth'])->group(function () {
    Route::post('/notification/mark-as-read', [NotificationController::class, 'markNotificationAsRead'])
        ->name('markNotificationAsRead');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllNotificationsAsRead'])
        ->name('markAllNotificationsAsRead');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

    Route::resource('posts', PostController::class);
    Route::resource('ads', AdController::class);
    Route::post('posts/{post}/like', [PostController::class, 'like']);
    Route::post('posts/{post}/comment', [PostController::class, 'comment']);
    Route::get('posts/{post}/comments', [PostController::class, 'allComments'])->name('posts.comments');
    Route::post('/posts/{post}/tip', [PostController::class, 'sendTip']);
    Route::post('/ads/toggle-status/{post}', [PostController::class, 'toggleStatus']);
    Route::get('/posts/partial/{post}', [PostController::class, 'partial']);

    // Route::get('/locations/countries', [LocationController::class, 'countries']);
    // Route::get('/locations/states/{country}', [LocationController::class, 'states']);
    // Route::get('/locations/cities/{state}', [LocationController::class, 'cities']);
    Route::delete('media/{media}', [HomeController::class, 'destroyMedia'])->name('media.destroy');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');

    Route::prefix('wallet')->group(function () {

        Route::get('/', [WalletController::class,'wallet'])->name('wallet.index');
        Route::get('/deposit/', [WalletController::class,'deposit'])->name('wallet.deposit');
        Route::post('/save-deposit/', [WalletController::class,'save_deposit'])->name('wallet.save-deposit');
        Route::get('/withdraw/', [WalletController::class,'withdraw'])->name('wallet.withdraw');
        Route::post('/save-withdraw/', [WalletController::class,'save_withdraw'])->name('wallet.save-withdraw');
    });
});









    Route::get('/chat/{user}', [MessageController::class, 'getChat'])->name('chat.load');
    Route::get('/messages/{user}', [MessageController::class, 'getMessages'])->name('message.load');
    Route::post('/chat/send', [MessageController::class, 'sendMessage'])->name('chat.send');
    Route::post('/messages/upload-attachment', [MessageController::class, 'uploadAttachment']);

        Route::get('call', [MessageController::class, 'call'])->name('call');



    Route::post('/typing', [MessageController::class, 'typing'])->name('chat.typing');

    // When receiver checks if sender is typing
    Route::get('/typing-status/{user}', [MessageController::class, 'typingStatus'])->name('chat.typing.status');
});

Route::post('/chat/mark-seen/{userId}', [MessageController::class, 'markMessagesAsSeen']);
Broadcast::routes(['middleware' => ['auth']]); // ✅ must be outside group



Route::get('/test-auth', function () {
    return auth()->check() ? '✅ Authenticated: '.auth()->id() : '❌ Not Authenticated';
});

Route::get('/test-broadcast', function () {
    $message = \App\Models\Message::latest()->first();
    broadcast(new ChatMessageSent($message));
    return 'Dispatched';
});

// Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->as('admin.')->prefix('admin/')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('profile', [AdminAuthController::class, 'getProfile'])->name('getProfile');
    Route::put('profile', [AdminAuthController::class, 'updateProfile'])->name('updateProfile');
    Route::put('change-password', [AdminAuthController::class, 'changePassword'])->name('changePassword');

    // users resources
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/toggleStatus', [UserController::class, 'toggleUserStatus'])->name('users.toggleStatus');

    Route::resource('transactions', TransactionController::class);
    Route::get('/users/{user}/edit-balance', [TransactionController::class, 'editBalance'])->name('users.editBalance');
    Route::put('/users/{user}/update-balance', [TransactionController::class, 'updateBalance'])->name('users.updateBalance');

    // siteSettings resources
    Route::resource('site-settings', SiteSettingController::class);
    Route::get('settings', [SiteSettingController::class, 'showSettings'])->name('settings');
    Route::put('updateSiteLogo', [SiteSettingController::class, 'updateSiteLogo'])->name('updateSiteLogo');
    Route::put('updateLandingBanner', [SiteSettingController::class, 'updateLandingBanner'])->name('updateLandingBanner');
    Route::put('updateBanner', [SiteSettingController::class, 'updateBanner'])->name('updateBanner');

    Route::get('/page/about-us', [SiteSettingController::class, 'aboutUs'])->name('aboutUs');
    Route::post('/page/about-us', [SiteSettingController::class, 'updateAboutUs'])->name('updateAboutUs');
    Route::resource('faqs', FaqController::class);

    Route::get('/newsletter-subscribers', [AdminDashboardController::class, 'getSubscribers'])->name('newsletter.subscribers');
    Route::delete('/newsletter-subscribers/{id}', [AdminDashboardController::class, 'deleteSubscriber'])->name('newsletter.subscribers.delete');

    Route::get('page/terms', [SiteSettingController::class, 'terms'])->name('terms');
    Route::post('page/terms', [SiteSettingController::class, 'updateTerms'])->name('updateTerms');

    Route::get('page/privacy-policy', [SiteSettingController::class, 'privacyPolicy'])->name('privacyPolicy');
    Route::post('page/privacy-policy', [SiteSettingController::class, 'updatePrivacyPolicy'])->name('updatePrivacyPolicy');

    Route::get('page/home', [SiteSettingController::class, 'homePage'])->name('homePage');
    Route::post('page/home', [SiteSettingController::class, 'updateHomePage'])->name('updateHomePage');

    Route::post('transactions/{txnId}/approve', [AdminDashboardController::class, 'approveTransaction'])->name('transactions.approve');
    Route::post('transactions/{txnId}/reject', [AdminDashboardController::class, 'rejectTransaction'])->name('transactions.reject');


    Route::get('/notifications', [AdminDashboardController::class, 'notifications'])->name('notifications');
    Route::get('/loadmore-notifications', [NotificationController::class, 'loadmoreNotifications'])->name('loadmoreNotifications');

     Route::prefix('transaction')->group(function () {

        Route::get('/deposit/', [TransactionController::class,'deposit'])->name('transaction.deposit');
        Route::post('/update-deposit-status/{id}', [TransactionController::class,'update_deposit_status'])->name('transaction.update-deposit-status');
        Route::get('/withdraw/', [TransactionController::class,'withdraw'])->name('transaction.withdraw');
        Route::post('/update-withdraw-status/{id}', [TransactionController::class,'update_withdraw_status'])->name('transaction.update-withdraw-status');
    });
});
