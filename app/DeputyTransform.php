<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DeputyTransform extends Model
{
    //
    public function user()
	{
	   return $this->belongsTo('App\User');
	}


	public function isReceived()
	 {
	   return ($this->received == 1);
	 }  

	public function isNotReceived()
	{
	    return ($this->received == 0);
	}  
}
