<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $createdUser): void
    {
        $admins = User::where('type', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\UserCreatedNotification($createdUser));
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $updatedUser): void
    {
        $admins = User::where('type', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\UserUpdatedNotification($updatedUser));
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $deletedUser): void
    {
        $admins = User::where('type', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\UserDeletedNotification($deletedUser));
        }
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $restoredUser): void
    {
        //        Log::info('User restored: ' . $restoredUser->id . ' - ' . $restoredUser->name);
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $forceDeletedUser): void
    {
        //       Log::info('User force deleted: ' . $forceDeletedUser->id . ' - ' . $forceDeletedUser->name);
    }

    public function creating(User $creatingUser): void
    {
        Log::info('User creating: ' . $creatingUser->name);
    }
}
