<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhotoContestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('photo_contests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('capital_governorate_id')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->text('picture')->nullable();
            $table->date('date')->nullable();
            $table->integer('status')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('capital_governorate_id')->references('id')->on('capital_governorates')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('photo_contests');
    }
}
