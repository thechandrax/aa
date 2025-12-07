<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            AdminSeeder::class,
            CurrencySeeder::class,
            LanguageSeeder::class,
            TaskScheduleSeeder::class,
            OptionSeeder::class,
            PaymentMethodSeeder::class,
            NotificationTemplateSeeder::class,
            FrontendSectionSeeder::class,
            PageSeeder::class,
            MenuSeeder::class,
            UserSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            TeamSeeder::class,
            KycFormSeeder::class,
            WithdrawMethodSeeder::class,
            CategorySeeder::class,
            LevelSeeder::class,
            QuizSeeder::class,
            ContestSeeder::class,
            BadgeSeeder::class,
        ]);
    }
}
