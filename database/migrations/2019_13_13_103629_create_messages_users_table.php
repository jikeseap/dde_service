<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMessagesUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('message_user', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

            $table->unsignedInteger('message_id');
            $table->foreign('message_id')->references('id')->on('messages')->onDelete('cascade');

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->boolean('readed')->default(false);
            $table->timestamp('readed_at')->nullable();          


            $table->boolean('answered')->default(false);
            $table->timestamp('answered_at')->nullable();          

            $table->boolean('received')->default(false);;
            $table->timestamp('received_at')->nullable();


            //$table->unique(['message_id','user_id']); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('message_user');
    }
}
