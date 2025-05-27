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
        Schema::create('message', function (Blueprint $table) {
            $table->string('MessageID', 15)->primary();
            $table->string('UserID', 10);
            $table->string('ReceiverUserID', 10);
            $table->string('MessageContent', 1000);
            $table->dateTime('TimeStamp')->default(DB::raw('CURRENT_TIMESTAMP'));

            // Foreign keys
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
            $table->foreign('ReceiverUserID')->references('UserID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message');
    }
};
