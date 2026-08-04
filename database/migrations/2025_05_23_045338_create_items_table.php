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
        Schema::create('items', function (Blueprint $table) {
            $table->string('ItemID', 10)->primary();
            $table->string('FounderUserID', 10)->nullable();
            $table->string('FounderName', 100);
            $table->string('ItemName', 100);
            $table->string('Description', 1000)->nullable();
            $table->string('Category', 50)->nullable();
            $table->date('Date')->nullable();
            $table->string('Location', 150)->nullable();
            $table->string('Status', 20)->default('Unclaimed');
            $table->string('Type', 20)->nullable();
            $table->text('Image1')->nullable();
            $table->text('Image2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
