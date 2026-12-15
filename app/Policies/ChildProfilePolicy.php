<?php

namespace App\Policies;

use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ChildProfilePolicy
{
    public function access(User $user, ChildProfile $child): bool
    {
        if ($user->u_role === 'ngo_admin') {
            return true;
        }

        $parentId = DB::table('parents')
            ->where('username', $user->username)
            ->value('parent_id');

        return $parentId !== null && $child->parent_id === $parentId;
    }
}