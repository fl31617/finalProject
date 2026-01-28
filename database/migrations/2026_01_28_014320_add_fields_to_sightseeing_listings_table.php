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
        Schema::table('sightseeing_listings', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->integer('entry_fee');
            $table->integer('duration_hours');
            $table->string('category');
            $table->string('best_season');
            $table->string('location');
            $table->string('organizer_name');
            $table->string('contact_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sightseeing_listings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'title',
                'description',
                'entry_fee',
                'duration_hours',
                'category',
                'best_season',
                'location',
                'organizer_name',
                'contact_email',
            ]);
        });
    }
};
