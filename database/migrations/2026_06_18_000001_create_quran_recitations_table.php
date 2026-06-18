<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuranRecitationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quran_recitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('capital_governorate_id')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('age_category')->nullable();
            $table->text('audio')->nullable();
            $table->date('date')->nullable();
            $table->integer('status')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('quran_recitation_votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quran_recitation_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->date('date')->nullable();
            $table->integer('status')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('quran_recitation_id')->references('id')->on('quran_recitations')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quran_recitation_votes');
        Schema::dropIfExists('quran_recitations');
    }
}
