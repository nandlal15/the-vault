<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccessoriesDropdownOptionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('accessories_dropdown_options')) {
            return;
        }

        Schema::create('accessories_dropdown_options', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('accessory_parameter_id')->nullable();
            $table->string('accessory_option')->nullable()->unique();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accessories_dropdown_options');
    }
}

