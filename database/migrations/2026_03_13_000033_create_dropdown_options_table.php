<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDropdownOptionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('dropdown_options')) {
            return;
        }

        Schema::create('dropdown_options', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('parameter_id')->nullable();
            $table->string('option')->nullable()->unique();
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dropdown_options');
    }
}

