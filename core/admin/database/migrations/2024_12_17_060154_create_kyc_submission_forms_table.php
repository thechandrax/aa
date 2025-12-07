<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kyc_submission_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\KycForm::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\KycSubmission::class)->constrained()->cascadeOnDelete();
            $table->longText('value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_submission_forms');
    }
};
