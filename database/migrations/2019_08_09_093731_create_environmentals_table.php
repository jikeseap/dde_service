<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnvironmentalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('environmentals', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();


            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->string('school_year');
                
              
            $table->boolean('received');
            $table->timestamp('received_at')->nullable();
            $table->text('notes')->nullable();

            $table->string('environmental_form_file_name');
        //    $table->unique(['user_id','school_year']);


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enviromentals');
    }
}
