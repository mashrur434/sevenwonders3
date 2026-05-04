<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_video')->nullable();
            $table->string('hero_ticket_url')->nullable();
            $table->string('hero_title1')->default('SEVENTH WONDER');
            $table->string('hero_subtitle')->default('PERFORMS');
            $table->string('hero_title2')->default('FLEETWOOD MAC');
            $table->string('quote3_image')->nullable();
            $table->text('quote3_text')->nullable();
            $table->string('quote3_author')->nullable();
            $table->string('about_title')->nullable();
            $table->longText('about_content')->nullable();
            $table->string('partner_heading')->nullable();
            $table->text('partner_description')->nullable();
            $table->string('partner_btn_text')->nullable();
            $table->string('partner_btn_url')->nullable();
            $table->string('contact_au_name')->nullable();
            $table->string('contact_au_company')->nullable();
            $table->string('contact_au_email')->nullable();
            $table->string('contact_intl_name')->nullable();
            $table->string('contact_intl_company')->nullable();
            $table->string('contact_intl_email')->nullable();
            $table->string('contact_logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};
