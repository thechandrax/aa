<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Option;
use App\Models\UserBadge;
use App\Services\Quiz\BadgeService;
use Illuminate\Database\Seeder;
use App\Enums\BadgesStatusEnum;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = BadgeService::badges();

        foreach ($badges as $badge) {
            unset($badge['class']);
            Badge::updateOrCreate(
                ['slug' => $badge['slug']],
                $badge
            );
        }

        Option::updateOption('badge_criteria', BadgeService::getCriteriaTypes());

        UserBadge::insert([
            [
                'user_id' => 1,
                'badge_id' => 1,
                'earned_at' => now(),
            ]
        ]);
    }
}
