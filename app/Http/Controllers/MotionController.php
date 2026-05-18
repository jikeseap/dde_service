<?php

namespace App\Http\Controllers;

use Auth;
use App\Motion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;
use App\Setting;

class MotionController extends Controller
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

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //


        $setting = Setting::find(1);

        $motions_all = Motion::orderBy('updated_at','created_at')->get();
        $motions_school = Motion::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_MOTION','ROLE_ADMIN']))       
            return view('motions.index')->withMotions($motions_all)->withSetting($setting);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_MOTION'))                
                return view('motions.index')->withMotions($motions_school)->withSetting($setting);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
         $setting = Setting::find(1);

        if (Gate::allows('create-motion')) 
          return view ('motions.create')->withSetting($setting);
        else
      ///    return redirect()->action('MotionController@index'); 
          return redirect()->action('FirstPageController@index');    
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
        $motion = new Motion();                   
        $motion->school_year = $request->school_year;
        $motion->month = $request->month;

        $motion->notes = $request->notes;
        $motion->received = false;
        $motion->user_id = Auth::user()->id;
      
        $fn = $request->motion_form_file_name->getClientOriginalName();
        $motion->motion_form_file_name = $fn;
        $motion->save();             

		try
		{
			$directoryPath ='/motions/'.$motion->school_year.'/'.$motion->user->nickname.'_'.$motion->id.'/';
			Storage::makeDirectory($directoryPath);
			$request->file('motion_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('MotionController@index'); 
        }
		
		catch (\Exception $e) {
		   $motion->delete();
           return view ('motions.error_upload_file');
          // return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\motion  $motion
     * @return \Illuminate\Http\Response
     */
    public function show(Motion $motion)
    {
        //
        if (Gate::allows('show-download-motion', $motion)) 
             return view('motions.show')->withMotion($motion);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\motion  $motion
     * @return \Illuminate\Http\Response
     */
    public function edit(Motion $motion)
    {
        //
        if (Gate::allows('edit-delete-motion', $motion)) 
             return view('motions.update')->withMotion($motion);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\motion  $motion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Motion $motion)
    {
        //

        $motion->notes = $request->notes;

        if($request->hasFile('motion_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/motions/'.$motion->school_year.'/'.$motion->user->nickname.'_'.$motion->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->motion_form_file_name->getClientOriginalName();                 
            $motion->motion_form_file_name = $fn;
            $motion->save(); 
          
            $directoryPath = '/motions/'.$motion->school_year.'/'.$motion->user->nickname.'_'.$motion->id.'/';            
            $request->file('motion_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $motion->save();
               
      
        return redirect()->action('MotionController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\motion  $motion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Motion $motion)
    {
        //
         if (Gate::allows('edit-delete-motion', $motion)) 
             {
                  
                $directoryPath = '/motions/'.$motion->school_year.'/'.$motion->user->nickname.'_'.$motion->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $motion->delete();
             }
     
        return redirect()->action('MotionController@index'); 
    }



    public function receive_change(Motion $motion)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-motion')) 
       {

            $motion->received = !$motion->received;
            
            if($motion->received){

                $motion->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $motion->received_at = null;
            }

            $motion->save();
         
         
         }             
       
         return redirect()->action('MotionController@index');
    }

    public function download(Motion $motion)
    {
        //             
        if (Gate::allows('show-download-motion', $motion)) 
            {
                $directoryPath = '/motions/'.$motion->school_year.'/'.$motion->user->nickname.'_'.$motion->id.'/'; 
                $fn = iconv('utf-8','cp1253',$motion->motion_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-motion')) 
       {

            $this->school_year = $request->school_year;
            $this->month = $request->month;

            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_motions = User::whereDoesntHave('motions', function ($query) {
                  $query->where('school_year','=',$this->school_year)->where('month','=',$this->month);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_MOTION
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_MOTION']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_MOTION   
     
            $users = $users_without_motions->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_MOTION
        
            return view('motions.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
