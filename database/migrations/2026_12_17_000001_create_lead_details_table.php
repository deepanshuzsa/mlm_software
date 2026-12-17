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
        if (!Schema::hasTable('lead_details')) {
            Schema::create('lead_details', function (Blueprint $table) {
                $table->id();
                $table->string('user_id', 100)->nullable()->index();
                $table->string('name', 150);
                $table->string('mobile', 30);
                $table->string('email', 150)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->string('country', 100)->nullable()->default('India');
                $table->text('requirement')->nullable();
                $table->string('campaign', 100)->nullable()->index();
                $table->string('api_sync_status', 50)->default('pending');
                $table->text('api_response')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_details');
    }
};
