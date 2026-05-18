<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;

class ProfileController extends Controller
{
    
	/**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
	
	//
	
	 public function edit()
    {
        //
		$user = Auth::user();
		return view('auth.update_profile')->withUser($user);		
	}
	
	
	 public function update(Request $request)
    {
        //
		$user = Auth::user();
	
		if($request->password <> '')
		{
			$this->validate($request, [
				'name' => 'required|max:255',
				'email' => 'email|required|unique:users,email,'.$user->id.'',  
				'password' => 'confirmed|min:6',
				]);
			
		}
		
		else
		{
			$this->validate($request, [
			'name' => 'required|max:255',
            'email' => 'email|required|unique:users,email,'.$user->id.'',  
            'password' => 'confirmed'
			]);
		}
		
		
		$user->name = $request->name;
		$user->email = $request->email;
	
		
		if($request->password <> '')
		{
			$user->password = Hash::make($request->password);
		}
		
		$user->save();		
		return redirect()->action('FirstPageController@index');
    }	
	
}
