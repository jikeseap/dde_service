<?php

namespace App\Http\Controllers;

use Auth;
use App\Need;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class NeedController extends Controller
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
        $needs_all = need::orderBy('updated_at','created_at')->get();
        $needs_school = need::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_NEED','ROLE_ADMIN']))       
            return view('needs.index')->withNeeds($needs_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_NEED'))                
                return view('needs.index')->withNeeds($needs_school);

          return redirect()->action('FirstPageController@index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-need')) 
          return view ('needs.create');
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
        $need = new need();                   
        $need->school_year = $request->school_year;

        $need->notes = $request->notes;
        $need->received = false;
        $need->user_id = Auth::user()->id;
      
        $fn = $request->need_form_file_name->getClientOriginalName();
        $need->need_form_file_name = $fn;
        $need->save();             

        
		try
		{
			$directoryPath = '/needs/'.$need->school_year.'/'.$need->user->nickname.'_'.$need->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('need_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('NeedController@index'); 
		}
		
		 catch (\Exception $e) {
		   $need->delete();
           return view ('needs.error_upload_file');
            //return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\need  $need
     * @return \Illuminate\Http\Response
     */
    public function show(Need $need)
    {
        //
        if (Gate::allows('show-download-need', $need)) 
             return view('needs.show')->withNeed($need);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\need  $need
     * @return \Illuminate\Http\Response
     */
    public function edit(Need $need)
    {
        //
        if (Gate::allows('edit-delete-need', $need)) 
             return view('needs.update')->withNeed($need);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\need  $need
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Need $need)
    {
        //

        $need->notes = $request->notes;

        if($request->hasFile('need_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/needs/'.$need->school_year.'/'.$need->user->nickname.'_'.$need->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->need_form_file_name->getClientOriginalName();                 
            $need->need_form_file_name = $fn;
            $need->save(); 
          
            $directoryPath = '/needs/'.$need->school_year.'/'.$need->user->nickname.'_'.$need->id.'/';                  
            $request->file('need_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $need->save();
               
      
        return redirect()->action('NeedController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\need  $need
     * @return \Illuminate\Http\Response
     */
    public function destroy(Need $need)
    {
        //
         if (Gate::allows('edit-delete-need', $need)) 
             {
                  
                $directoryPath = '/needs/'.$need->school_year.'/'.$need->user->nickname.'_'.$need->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $need->delete();
             }
     
        return redirect()->action('NeedController@index'); 
    }



    public function receive_change(Need $need)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-need')) 
       {

            $need->received = !$need->received;
            
            if($need->received){

                $need->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $need->received_at = null;
            }

            $need->save();
         
         
         }             
       
         return redirect()->action('NeedController@index');
    }

    public function download(Need $need)
    {
        //             
        if (Gate::allows('show-download-need', $need)) 
            {
                $directoryPath = '/needs/'.$need->school_year.'/'.$need->user->nickname.'_'.$need->id.'/'; 
                $fn = iconv('utf-8','cp1253',$need->need_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-need')) 
       {

            $this->school_year = $request->school_year;

            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_needs = User::whereDoesntHave('needs', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_NEED
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_NEED']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_NEED   
     
            $users = $users_without_needs->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_NEED
        
            return view('needs.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
