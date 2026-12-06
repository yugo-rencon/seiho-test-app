<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('english_book_shelves', function (Blueprint $table) {
            $table->unsignedTinyInteger('rating')->nullable();
            $table->dropColumn(['difficulty', 'interest_rating', 'recommendation_rating']);
        });
    }

    public function down(): void
    {
        Schema::table('english_book_shelves', function (Blueprint $table) {
            $table->decimal('difficulty', 2, 1)->unsigned()->nullable();
            $table->unsignedTinyInteger('interest_rating')->nullable();
            $table->unsignedTinyInteger('recommendation_rating')->nullable();
            $table->dropColumn('rating');
        });
    }
};
