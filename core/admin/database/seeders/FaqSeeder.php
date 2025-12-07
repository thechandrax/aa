<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'What is a yacht?',
                'answer' => 'Chartering a yacht provides a unique, luxurious, and customizable travel experience, offering privacy and access to exclusive destinations.',
            ],
            [
                'question' => 'Can you pick us up from our location?',
                'answer' => 'Yes, we provide pick-up services from our location.',
            ],
            [
                'question' => 'What is your cancellation policy?',
                'answer' => 'We have a flexible cancellation policy. If you need to cancel your reservation, please contact us within 24 hours of your booking date.',
            ],
            [
                'question' => 'What is your refund policy?',
                'answer' => 'We have a refund policy. If you need to cancel your reservation, please contact us within 24 hours of your booking date.',
            ],
            [
                'question' => 'What is your privacy policy?',
                'answer' => 'We have a privacy policy. If you need to cancel your reservation, please contact us within 24 hours of your booking date.',
            ],
            [
                'question' => 'What type of yacht should you choose?',
                'answer' => 'Consider preferences, group size, and the desired experience. Factors such as speed, comfort, and on-board amenities guide the choice between motor yachts, sailing yachts, or catamarans.',
            ],
            [
                'question' => 'How do I book a yacht?',
                'answer' => 'To book a yacht, simply visit our website and select the desired yacht, dates, and preferences. You can also contact us for more information.',
            ],
            [
                'question' => 'What is your cancellation policy?',
                'answer' => 'We have a flexible cancellation policy. If you need to cancel your reservation, please contact us within 24 hours of your booking date.',
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
