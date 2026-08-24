<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('founder_profile', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Mr. Dharmendra Kumar Gautam');
            $table->string('designation')->default('Founder & Chief Electrical Engineer');
            $table->string('qualification')->default('B.Tech, MBA');
            $table->string('experience')->default('25+ Years');
            $table->string('photo')->nullable();
            $table->text('short_bio')->nullable();
            $table->longText('full_bio')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->json('achievements')->nullable();
            $table->json('expertise_areas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('founder_profile');
    }
};
