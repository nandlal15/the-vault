<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmDocumentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearm_documents')) {
            return;
        }

        Schema::create('firearm_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('firearm_id')->nullable();
            $table->text('document_path')->nullable();
            $table->enum('document_type', ['PDF', 'IMAGE', 'DOCUMENT'])->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearm_documents');
    }
}

