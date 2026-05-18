<?php

namespace App\Http\Controllers;

use Auth;
use App\Outside;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class OutsideController extends Controller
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
        $outsides_all = outside::orderBy('updated_at','created_at')->get();
        $outsides_school = outside::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_OUTSIDE','ROLE_ADMIN']))       
            return view('outsides.index')->withoutsides($outsides_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_OUTSIDE'))                
                return view('outsides.index')->withoutsides($outsides_school);

          return redirect()->action('FirstPageController@index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-outside')) 
          return view ('outsides.create');
        else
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
        $outside = new outside();                   
        $outside->school_year = $request->school_year;

        $outside->notes = $request->notes;
        $outside->received = false;
        $outside->user_id = Auth::user()->id;
      
        $fn = $request->outside_form_file_name->getClientOriginalName();
        $outside->outside_form_file_name = $fn;
        $outside->save();             

        
		try
		{
			$directoryPath = '/outsides/'.$outside->school_year.'/'.$outside->user->nickname.'_'.$outside->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('outside_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('OutsideController@index'); 
		}
		
		 catch (\Exception $e) {
		   $outside->delete();
           return view ('outsides.error_upload_file');
            //return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\outside  $outside
     * @return \Illuminate\Http\Response
     */
    public function show(Outside $outside)
    {
        //
        if (Gate::allows('show-download-outside', $outside)) 
             return view('outsides.show')->withOutside($outside);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\outside  $outside
     * @return \Illuminate\Http\Response
     */
    public function edit(Outside $outside)
    {
        //
        if (Gate::allows('edit-delete-outside', $outside)) 
             return view('outsides.update')->withOutside($outside);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\outside  $outside
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Outside $outside)
    {
        //

        $outside->notes = $request->notes;

        if($request->hasFile('outside_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/outsides/'.$outside->school_year.'/'.$outside->user->nickname.'_'.$outside->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->outside_form_file_name->getClientOriginalName();                 
            $outside->outside_form_file_name = $fn;
            $outside->save(); 
          
            $directoryPath = '/outsides/'.$outside->school_year.'/'.$outside->user->nickname.'_'.$outside->id.'/';                  
            $request->file('outside_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $outside->save();
               
      
        return redirect()->action('OutsideController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\outside  $outside
     * @return \Illuminate\Http\Response
     */
    public function destroy(Outside $outside)
    {
        //
         if (Gate::allows('edit-delete-outside', $outside)) 
             {
                  
                $directoryPath = '/outsides/'.$outside->school_year.'/'.$outside->user->nickname.'_'.$outside->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $outside->delete();
             }
     
        return redirect()->action('OutsideController@index'); 
    }



    public function receive_change(Outside $outside)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-outside')) 
       {

            $outside->received = !$outside->received;
            
            if($outside->received){

                $outside->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $outside->received_at = null;
            }

            $outside->save();
         
         
         }             
       
         return redirect()->action('OutsideController@index');
    }

    public function download(Outside $outside)
    {
        //             
        if (Gate::allows('show-download-outside', $outside)) 
            {
                $directoryPath = '/outsides/'.$outside->school_year.'/'.$outside->user->nickname.'_'.$outside->id.'/'; 
                $fn = iconv('utf-8','cp1253',$outside->outside_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-outside')) 
       {

            $this->school_year = $request->school_year;

            // Όσοι δεν έχουν υποβάλει τα στοιχεία για εκτός χωροταξικής - Όλοι και admin και dpe_workers      
            $users_without_outsides = User::whereDoesntHave('outsides', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_OUTSIDE
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_OUTSIDE']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_OUTSIDE   
     
            $users = $users_without_outsides->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_OUTSIDE
        
            return view('outsides.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
