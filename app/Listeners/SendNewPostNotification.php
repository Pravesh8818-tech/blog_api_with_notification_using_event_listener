<?php

namespace App\Listeners;

use App\Events\PostCreated;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Notifications\NewPostNotification;
class SendNewPostNotification implements ShouldQueue
{
    public function handle(PostCreated $event): void
    {
        // Example: notify all users
        $users = User::all();
        foreach ($users as $user) {
            $user->notify(new NewPostNotification($event->post));
        }
    }
}
