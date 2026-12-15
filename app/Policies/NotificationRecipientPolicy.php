<?php

namespace App\Policies;

use App\Models\NotificationRecipient;
use App\Models\User;

class NotificationRecipientPolicy
{
    public function view(User $user, NotificationRecipient $recipient): bool
    {
        return $user->id === $recipient->user_id;
    }
    public function update(User $user, NotificationRecipient $recipient): bool
    {
        return $this->view($user, $recipient);
    }
}
