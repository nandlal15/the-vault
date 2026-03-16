<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmMenufracturersTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearm_menufracturers')) {
            return;
        }

        Schema::create('firearm_menufracturers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('manufacturer_name')->nullable();
            $table->tinyInteger('deleted_at')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearm_menufracturers');
    }
}

