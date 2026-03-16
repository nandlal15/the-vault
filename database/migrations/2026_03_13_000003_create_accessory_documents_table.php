<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccessoryDocumentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('accessory_documents')) {
            return;
        }

        Schema::create('accessory_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('accessory_id')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('accessory_type', ['PDF', 'IMAGE', 'DOCUMENT'])->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accessory_documents');
    }
}

