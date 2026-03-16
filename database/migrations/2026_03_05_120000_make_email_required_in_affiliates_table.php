<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MakeEmailRequiredInAffiliatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First, update any NULL emails to a default value
        DB::statement("UPDATE affiliates SET email = CONCAT('temp_', id, '@placeholder.com') WHERE email IS NULL OR email = ''");
        
        // Make email column NOT NULL using raw SQL
        DB::statement("ALTER TABLE affiliates MODIFY COLUMN email VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert email column to nullable
        DB::statement("ALTER TABLE affiliates MODIFY COLUMN email VARCHAR(255) NULL");
    }
}

