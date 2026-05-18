<?php

namespace App\Http\Controllers;

use Auth;
use App\Overtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;
use App\Setting;

class OvertimeController extends Controller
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

        $overtimes_all = Overtime::orderBy('updated_at','created_at')->get();
        $overtimes_school = Overtime::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_OVERTIME','ROLE_ADMIN']))       
            return view('overtimes.index')->withOvertimes($overtimes_all)->withSetting($setting);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_OVERTIME'))                
                return view('overtimes.index')->withOvertimes($overtimes_school)->withSetting($setting);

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

        if (Gate::allows('create-overtime')) 
          return view ('overtimes.create')->withSetting($setting);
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
        $overtime = new Overtime();                   
        $overtime->school_year = $request->school_year;
        $overtime->month = $request->month;

        $overtime->notes = $request->notes;
        $overtime->received = false;
        $overtime->user_id = Auth::user()->id;
      
        $fn = $request->overtime_form_file_name->getClientOriginalName();
        $overtime->overtime_form_file_name = $fn;
        $overtime->save();             

		try
		{
			$directoryPath ='/overtimes/'.$overtime->school_year.'/'.$overtime->user->nickname.'_'.$overtime->id.'/';
			Storage::makeDirectory($directoryPath);
			$request->file('overtime_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('OvertimeController@index'); 
        }
		
		catch (\Exception $e) {
		   $overtime->delete();
           return view ('overtimes.error_upload_file');
           // return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\overtime  $overtime
     * @return \Illuminate\Http\Response
     */
    public function show(Overtime $overtime)
    {
        //
        if (Gate::allows('show-download-overtime', $overtime)) 
             return view('overtimes.show')->withOvertime($overtime);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\overtime  $overtime
     * @return \Illuminate\Http\Response
     */
    public function edit(Overtime $overtime)
    {
        //
        if (Gate::allows('edit-delete-overtime', $overtime)) 
             return view('overtimes.update')->withOvertime($overtime);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\overtime  $overtime
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Overtime $overtime)
    {
        //

        $overtime->notes = $request->notes;

        if($request->hasFile('overtime_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/overtimes/'.$overtime->school_year.'/'.$overtime->user->nickname.'_'.$overtime->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->overtime_form_file_name->getClientOriginalName();                 
            $overtime->overtime_form_file_name = $fn;
            $overtime->save(); 
          
            $directoryPath = '/overtimes/'.$overtime->school_year.'/'.$overtime->user->nickname.'_'.$overtime->id.'/';            
            $request->file('overtime_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $overtime->save();
               
      
        return redirect()->action('OvertimeController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\overtime  $overtime
     * @return \Illuminate\Http\Response
     */
    public function destroy(Overtime $overtime)
    {
        //
         if (Gate::allows('edit-delete-overtime', $overtime)) 
             {
                  
                $directoryPath = '/overtimes/'.$overtime->school_year.'/'.$overtime->user->nickname.'_'.$overtime->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $overtime->delete();
             }
     
        return redirect()->action('OvertimeController@index'); 
    }



    public function receive_change(Overtime $overtime)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-overtime')) 
       {

            $overtime->received = !$overtime->received;
            
            if($overtime->received){

                $overtime->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $overtime->received_at = null;
            }

            $overtime->save();
         
         
         }             
       
         return redirect()->action('OvertimeController@index');
    }

    public function download(Overtime $overtime)
    {
        //             
        if (Gate::allows('show-download-overtime', $overtime)) 
            {
                $directoryPath = '/overtimes/'.$overtime->school_year.'/'.$overtime->user->nickname.'_'.$overtime->id.'/'; 
                $fn = iconv('utf-8','cp1253',$overtime->overtime_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-overtime')) 
       {

            $this->school_year = $request->school_year;
            $this->month = $request->month;

            // Όσοι δεν έχουν υποβάλει υπερωρίες - Όλοι και admin και dpe_workers      
            $users_without_overtimes = User::whereDoesntHave('overtimes', function ($query) {
                  $query->where('school_year','=',$this->school_year)->where('month','=',$this->month);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_OVERTIME
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_OVERTIME']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_OVERTIME   
     
            $users = $users_without_overtimes->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_OVERTIME
        
            return view('overtimes.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
