<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    DB::statement('ALTER TABLE users ALTER role_id SET DEFAULT 1');
}

public function down()
{
    DB::statement('ALTER TABLE users ALTER role_id DROP DEFAULT');
}

};
