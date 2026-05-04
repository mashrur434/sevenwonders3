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
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();

             // META
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();

     // INTRO SECTION
    $table->string('intro_title')->nullable();
    $table->text('intro_text')->nullable();
    $table->string('intro_image')->nullable();

     // Phenomenal 
    $table->string('Phenomenals_image')->nullable();
    $table->text('Phenomenals_content')->nullable();

    // About
    $table->text('about_text')->nullable();
    $table->text('about_content')->nullable();

     // Empowering
    $table->string('empowering_image')->nullable();
    $table->text('empowering_content')->nullable();

     // Partnership
     $table->string('Partnerships_button_text')->nullable();
      $table->text('Partnerships_text')->nullable();
    $table->text('Partnerships_content')->nullable();

    // Content
    $table->string('contents_image')->nullable();
    $table->string('contents_title')->nullable();
    $table->string('contents_name')->nullable();
    $table->string('contents_home')->nullable();
    $table->string('contents_home_owner')->nullable();
    $table->string('contents_home_company')->nullable();
    $table->string('contents_home_mail')->nullable();

    $table->string('contents_international_home')->nullable();
    $table->string('contents_international_owner')->nullable();
    $table->string('contents_international_company')->nullable();
    $table->string('contents_international_mail')->nullable();

    $table->string('contents_privacy')->nullable();

    $table->string('contents_copyright')->nullable();

    $table->string('contents_mothercompany')->nullable();


            $table->timestamps();
        });
    }

    
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};
