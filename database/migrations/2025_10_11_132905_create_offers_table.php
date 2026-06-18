<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('capital_governorate_id')->nullable();
            $table->unsignedBigInteger('offer_department_id')->nullable();
            $table->unsignedBigInteger('offer_sub_department_id')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('name_en')->nullable();
            $table->text('details_ar')->nullable();
            $table->text('details_en')->nullable();
            $table->text('picture')->nullable();
            $table->text('metatag_ar')->nullable();
            $table->text('metatag_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->date('date')->nullable();
            $table->integer('status')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('capital_governorate_id')->references('id')->on('capital_governorates')->onUpdate('cascade');
            $table->foreign('offer_department_id')->references('id')->on('offer_departments')->onUpdate('cascade');
            $table->foreign('offer_sub_department_id')->references('id')->on('offer_sub_departments')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('offers');
    }
}
