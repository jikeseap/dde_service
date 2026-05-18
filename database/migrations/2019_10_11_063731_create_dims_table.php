<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dims', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();         

            $table->string('school_year');            
           
            $table->unsignedInteger('sum');     
            $table->unsignedInteger('requests');         
            $table->unsignedInteger('departments');
           
            $table->unsignedInteger('requests_morning');
            $table->unsignedInteger('departments_morning');         

            $table->boolean('received')->default(0);
            $table->timestamp('received_at')->nullable();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');           

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dims');
    }
}
