<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // جدول users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('role', ['customer','resepsionis','admin'])->default('customer');
            $table->string('phone')->nullable();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });

        // جدول facilities
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('facility_name');
            $table->text('detail')->nullable();
            $table->timestamps();
        });

        // جدول type_rooms
        Schema::create('type_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('facilities')->nullable(); // تخزين معرفات المرافق مفصولة بفواصل
            $table->text('information')->nullable();
            $table->integer('capacity');
            $table->string('bed');
            $table->string('foto')->nullable();
            $table->string('foto2')->nullable();
            $table->string('foto3')->nullable();
            $table->string('foto4')->nullable();
            $table->string('foto5')->nullable();
            $table->timestamps();
        });

        // جدول rooms
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('type_rooms')->onDelete('cascade');
            $table->string('number');
            $table->enum('status', ['available','occupied'])->default('available');
            $table->timestamps();
        });

        // جدول transactions
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('type_id')->constrained('type_rooms')->onDelete('cascade');
            $table->string('room_number');
            $table->string('first_name');
            $table->string('second_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email');
            $table->string('id_photo')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('nights');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['waiting for payment','completed','canceled','verified','process','failed','rejected','checked in','checked out'])->default('waiting for payment');
            $table->enum('payment_method', ['cod','visa'])->default('cod'); // اضافة طريقة الدفع
            $table->timestamps();
        });

        // جدول customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('gender')->nullable();
            $table->string('job')->nullable();
            $table->date('birthdate')->nullable();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // جدول payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->decimal('price', 10, 2);
            $table->string('bukti')->nullable();
            $table->timestamps();
        });

        // جدول logs
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->text('log');
            $table->foreignId('executor_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
            Schema::create('facility_rooms', function (Blueprint $table) {
        $table->id();
        $table->string('facility_name');
        $table->timestamps();
    });
    }

    public function down()
    {
        Schema::dropIfExists('logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('type_rooms');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('users');
        Schema::dropIfExists('facility_rooms');
    }

};
