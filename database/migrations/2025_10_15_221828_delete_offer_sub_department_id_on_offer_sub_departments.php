<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteOfferSubDepartmentIdOnOfferSubDepartments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_sub_departments', function (Blueprint $table) {
            $table->dropForeign(['offer_sub_department_id']); // Drop the foreign key first
            $table->dropColumn('offer_sub_department_id'); // drop both columns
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
            //
        });
    }
}
