<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserFieldsTable extends Migration
{
    public function up()
    {
        Schema::create('user_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('phone')->nullable();
            $table->unsignedBigInteger('balance')->nullable()->default(0);
            $table->text('bank_details')->nullable();
            $table->unsignedBigInteger('payable_amount')->nullable()->default(20);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_fields');
    }
}
