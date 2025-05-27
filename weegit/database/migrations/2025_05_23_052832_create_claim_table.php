<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('claim', function (Blueprint $table) {
            $table->string('ClaimID', 10)->primary();
            $table->string('ItemID', 10);
            $table->string('UserID', 10);
            $table->date('ClaimDate');
            $table->timestamp('ClaimTimestamp')->useCurrent();
            $table->string('ClaimStatus', 20)->default('New Request');

            // Foreign keys
            $table->foreign('ItemID')->references('ItemID')->on('items')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('claim');
    }
};
