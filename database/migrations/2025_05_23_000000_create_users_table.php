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
        Schema::create('users', function (Blueprint $table) {
            $table->string('UserID', 10)->primary();
            $table->string('Username', 50)->unique();
            $table->string('Password', 32);
            $table->string('FirstName', 50);
            $table->string('LastName', 50);
            $table->string('ContactNumber', 20)->nullable();
            $table->string('Email', 100)->unique()->nullable();
            $table->string('UserType', 20)->nullable();
            $table->dateTime('CreatedAt');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
