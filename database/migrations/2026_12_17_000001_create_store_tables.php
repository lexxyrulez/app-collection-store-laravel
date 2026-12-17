<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('apps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline', 160);
            $table->text('description');
            $table->string('category', 60)->default('Other');
            $table->string('url', 500);              // where the PWA lives
            $table->string('icon_path')->nullable(); // stored on the public disk
            $table->string('color', 9)->default('#0b5d3b');
            $table->text('features')->nullable();    // one feature per line
            $table->unsignedBigInteger('installs')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->unsignedTinyInteger('rating');   // 1 to 5
            $table->text('comment')->nullable();
            $table->string('visitor_hash', 64)->index();
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('apps');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
