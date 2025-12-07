<?php

namespace App\Services\Quiz\Criteria;

use App\Models\User;

interface BadgeCriteriaInterface
{
    public function isMet(User $user, array $criteria): bool;
}
