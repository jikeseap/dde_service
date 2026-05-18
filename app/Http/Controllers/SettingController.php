<?php

namespace App\Http\Controllers;

use App\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    

     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       $this->middleware('adminRole');   
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		 return redirect()->back(); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		  return redirect()->back(); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
		  return redirect()->back(); 
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
		  return redirect()->back(); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //

        $setting = Setting::find($id);

        return view('admin.settings.update')->withSetting($setting);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
         $setting = Setting::find($id);
    


       

         $setting->current_motion_month = $request->current_motion_month;
         $setting->current_transform_month = $request->current_transform_month;
         $setting->current_deputyTransform_month = $request->current_deputyTransform_month;
         $setting->current_overtime_month = $request->current_overtime_month;
         $setting->current_enisxitiki_month = $request->current_enisxitiki_month;
    	
         

     
         $setting->save();

        return redirect()->action('FirstPageController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function destroy(Setting $id)
    {
        //
		 return redirect()->back(); 
    }
}
