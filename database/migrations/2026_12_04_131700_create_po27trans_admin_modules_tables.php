<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('Berita');
                $table->text('summary')->nullable();
                $table->longText('content');
                $table->string('image')->nullable();
                $table->string('status')->default('Published');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('company_profiles')) {
            Schema::create('company_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('company_name')->default('PO. 27 Trans');
                $table->string('tagline')->nullable();
                $table->text('about')->nullable();
                $table->text('vision')->nullable();
                $table->text('mission')->nullable();
                $table->string('address')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('logo')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('service_type')->default('Layanan Bus AKAP');
                $table->unsignedInteger('price')->nullable();
                $table->text('facilities')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('status')->default('Aktif');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galleries')) {
            Schema::create('galleries', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('Armada');
                $table->text('caption')->nullable();
                $table->string('image');
                $table->string('status')->default('Tampil');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('services');
        Schema::dropIfExists('company_profiles');
        Schema::dropIfExists('articles');
    }
};