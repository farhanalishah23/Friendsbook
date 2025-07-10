<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\User;

class MonitorAdPostStatus extends Command
{
    protected $signature = 'ads:monitor';

    protected $description = 'Deactivate ads if user has insufficient balance';

    public function handle()
    {
        $ads = Post::where('is_ad', 1)->get();

        foreach ($ads as $ad) {
            $user = $ad->user;

            if (!$user || !$user->fields || $user->fields->balance <= 1) {
                $ad->status = false; // deactivate
                $ad->save();
                $this->info("Deactivated ad post ID {$ad->id} due to zero balance.");
            }
            // else {
            //     if ($ad->status == 0) {
            //         $ad->status = 1; // reactivate if needed
            //         $ad->save();
            //         $this->info("Re-activated ad post ID {$ad->id} (balance available).");
            //     }
            // }
        }

        return 0;
    }
}
