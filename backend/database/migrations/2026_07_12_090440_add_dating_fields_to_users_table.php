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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('age')->nullable()->after('email');
            $table->enum('gender', ['male', 'female', 'nonbinary', 'other'])->nullable()->after('age');
            $table->decimal('location_lat', 10, 8)->nullable()->after('gender');
            $table->decimal('location_long', 11, 8)->nullable()->after('location_lat');
            $table->text('bio')->nullable()->after('location_long');
            $table->integer('cluster_id')->nullable()->after('bio');

            $table->index('cluster_id');
            $table->index(['location_lat', 'location_long']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['cluster_id']);
            $table->dropIndex(['location_lat', 'location_long']);
            $table->dropColumn(['age', 'gender', 'location_lat', 'location_long', 'bio', 'cluster_id']);
        });
    }
};
