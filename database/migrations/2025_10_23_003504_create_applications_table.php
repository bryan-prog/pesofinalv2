<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->unsignedTinyInteger('age');
            $table->date('birthdate');
            $table->string('sex', 10);
            $table->string('profile_photo_path')->nullable();
            $table->string('present_barangay');
            $table->string('present_street');
            $table->string('present_municipal');
            $table->string('present_province');
            $table->string('permanent_barangay');
            $table->string('permanent_street');
            $table->string('permanent_municipal');
            $table->string('permanent_province');
            $table->string('place_of_birth');
            $table->string('civil_status');
            $table->string('citizenship');
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('landline_number')->nullable();
            $table->string('mobile_primary')->nullable();
            $table->string('mobile_secondary')->nullable();
            $table->string('voters_no')->nullable();
            $table->string('skills')->nullable();
            $table->string('disability')->nullable();
            $table->string('disability_specify')->nullable();
            $table->string('employment')->nullable();
            $table->string('unemployment_specify')->nullable();
            $table->string('looking_work')->nullable();
            $table->string('looking_years')->nullable();
            $table->string('willing_work')->nullable();
            $table->string('no_when')->nullable();
            $table->string('p4ps')->nullable();
            $table->string('p4psID')->nullable();
            $table->string('ofw')->nullable();
            $table->string('ofw_back')->nullable();
            $table->string('date_applied')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
