<?php

namespace App\Http\Controllers;

use Auth;
use App\Dilosi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class DilosiController extends Controller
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
        $dilosis_all = Dilosi::orderBy('updated_at','created_at')->get();
        $dilosis_school = Dilosi::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_DILOSI','ROLE_ADMIN']))       
            return view('dilosis.index')->withDilosis($dilosis_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_DILOSI'))                
                return view('dilosis.index')->withDilosis($dilosis_school);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-dilosi')) 
          return view ('dilosis.create');
        else
      ///    return redirect()->action('LicenceController@index'); 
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
        $dilosi = new dilosi();                   
        $dilosi->school_year = $request->school_year;

        $dilosi->notes = $request->notes;
        $dilosi->received = false;
        $dilosi->user_id = Auth::user()->id;
      
        $fn = $request->dilosi_form_file_name->getClientOriginalName();
        $dilosi->dilosi_form_file_name = $fn;
        $dilosi->save();             

		try
		{
			$directoryPath = '/dilosis/'.$dilosi->school_year.'/'.$dilosi->user->nickname.'_'.$dilosi->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('dilosi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('DilosiController@index'); 
		}
		
		catch (\Exception $e) {
		   $dilosi->delete();
           return view ('dilosis.error_upload_file');
            //return ($e.message);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Dilosi  $dilosi
     * @return \Illuminate\Http\Response
     */
    public function show(Dilosi $dilosi)
    {
        //
        if (Gate::allows('show-download-dilosi', $dilosi)) 
             return view('dilosis.show')->withdilosi($dilosi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Dilosi  $dilosi
     * @return \Illuminate\Http\Response
     */
    public function edit(Dilosi $dilosi)
    {
        //
        if (Gate::allows('edit-delete-dilosi', $dilosi)) 
             return view('dilosi.update')->withdilosi($dilosi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Dilosi  $dilosi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dilosi $dilosi)
    {
        //

        $dilosi->notes = $request->notes;

        if($request->hasFile('dilosi_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/dilosis/'.$dilosi->school_year.'/'.$dilosi->user->nickname.'_'.$dilosi->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->dilosi_form_file_name->getClientOriginalName();                 
            $dilosi->dilosi_form_file_name = $fn;
            $dilosi->save(); 
          
            $directoryPath = '/dilosis/'.$dilosi->school_year.'/'.$dilosi->user->nickname.'_'.$dilosi->id.'/';                  
            $request->file('dilosi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $dilosi->save();
               
      
        return redirect()->action('DilosiController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Dilosi  $dilosi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dilosi $dilosi)
    {
        //
         if (Gate::allows('edit-delete-dilosi', $dilosi)) 
             {
                  
                $directoryPath = '/dilosis/'.$dilosi->school_year.'/'.$dilosi->user->nickname.'_'.$dilosi->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $dilosi->delete();
             }
     
        return redirect()->action('DilosiController@index'); 
    }



    public function receive_change(Dilosi $dilosi)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-dilosi')) 
       {

            $dilosi->received = !$dilosi->received;
            
            if($dilosi->received){

                $dilosi->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $dilosi->received_at = null;
            }

            $dilosi->save();
         
         
         }             
       
         return redirect()->action('DilosiController@index');
    }

    public function download(Dilosi $dilosi)
    {
        //             
        if (Gate::allows('show-download-dilosi', $dilosi)) 
            {
                $directoryPath = '/dilosis/'.$dilosi->school_year.'/'.$dilosi->user->nickname.'_'.$dilosi->id.'/'; 
                $fn = iconv('utf-8','cp1253',$dilosi->dilosi_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-dilosi')) 
       {

            
            $this->school_year = $request->school_year;             //  Καθολική μεταβλητή αλλιώς δεν την βλέπει πιο κάτω
            
            
    //        $users_without_licences = User::whereDoesntHave('licences')->get();        
    //        $users_with_licences = User::whereHas('licences')->get();    


            // Όσοι δεν έχουν υποβάλει δηλώσεις γονέων - Όλοι και admin και dpe_workers      
            $users_without_dilosis = User::whereDoesntHave('dilosis', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_DILOSI
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_DILOSI']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_DILOSI   
     
            $users = $users_without_dilosis->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα δηλώσεις γονέων και έχουν ROLE_SCHOOL_DILOSI
        
            return view('dilosis.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
