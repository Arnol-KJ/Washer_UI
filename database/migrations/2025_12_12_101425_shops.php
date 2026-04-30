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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('location')->nullable();
            $table->string('owner_phone')->nullable();
            $table->timestamps();
        });
        // Schema::create('pis', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name')->unique();
        //     $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
        //     $table->enum('status',['online','offline']);
        //     $table->timestamps();
        // });
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->uuid('espid')->unique();
            $table->string('name'); 
            // $table->foreignId('pi_id')->constrained('pis')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->enum('type', ['washer', 'dryer']);
            $table->enum('esp_status', ['online', 'offline', 'onFix']);
            $table->timestamps();
        });
        Schema::create('machine_sessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->enum('status', ['running', 'finished', 'cancelled']);
            $table->uuid('espid');
            $table->foreign('espid')->references('espid')->on('machines')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('payId')->unique();
            $table->string('customerName');
            $table->string('customerEmail');
            $table->string('customerPhone');
            $table->string('paymentId')->unique();
            $table->string('confirmId')->unique();
            $table->string('transactionDateandTime');
            $table->integer('transactionAmount');
            $table->float('transactionFee',precision: 2)->nullable();
            $table->float('transactionTax', precision: 2)->nullable();
            $table->string('transactionStatus');
            $table->string('bankCode');
            $table->uuid('espid');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreign('espid')->references('espid')->on('machines')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropAllTables();
        // Schema::dropIfExists('pis');
        // Schema::dropIfExists('machines');
        // Schema::dropIfExists('receipts');
        // Schema::dropIfExists('machine_session');
    }
};
