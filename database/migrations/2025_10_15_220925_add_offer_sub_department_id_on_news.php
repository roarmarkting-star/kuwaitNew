<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOfferSubDepartmentIdOnNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_sub_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('offer_sub_department_id')->nullable()->after('capital_governorate_id');
            $table->foreign('offer_sub_department_id')->references('id')->on('offer_sub_departments')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offer_sub_departments', function (Blueprint $table) {
            $table->dropForeign(['offer_sub_department_id']); // Drop the foreign key first
            $table->dropColumn('offer_sub_department_id'); // drop both columns
        });
    }
}
