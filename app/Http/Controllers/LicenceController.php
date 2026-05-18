<?php

namespace App\Http\Controllers;

use Auth;
use App\Licence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class LicenceController extends Controller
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
        $licences_all = Licence::orderBy('updated_at','created_at')->get();
        $licences_school = Licence::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_LICENCE','ROLE_ADMIN']))       
            return view('licences.index')->withLicences($licences_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_LICENCE'))                
                return view('licences.index')->withLicences($licences_school);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-licence')) 
          return view ('licences.create');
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
        $licence = new licence();                   
        $licence->school_year = $request->school_year;

        $licence->notes = $request->notes;
        $licence->received = false;
        $licence->user_id = Auth::user()->id;
      
        $fn = $request->licence_form_file_name->getClientOriginalName();
        $licence->licence_form_file_name = $fn;
        $licence->save();             

		try
		{
			$directoryPath = '/licences/'.$licence->school_year.'/'.$licence->user->nickname.'_'.$licence->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('licence_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('LicenceController@index'); 
		}
		
		catch (\Exception $e) {
		   $licence->delete();
           return view ('licences.error_upload_file');
            //return ($e.message);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Licence  $licence
     * @return \Illuminate\Http\Response
     */
    public function show(Licence $licence)
    {
        //
        if (Gate::allows('show-download-licence', $licence)) 
             return view('licences.show')->withlicence($licence);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Licence  $licence
     * @return \Illuminate\Http\Response
     */
    public function edit(Licence $licence)
    {
        //
        if (Gate::allows('edit-delete-licence', $licence)) 
             return view('licences.update')->withlicence($licence);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Licence  $licence
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Licence $licence)
    {
        //

        $licence->notes = $request->notes;

        if($request->hasFile('licence_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/licences/'.$licence->school_year.'/'.$licence->user->nickname.'_'.$licence->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->licence_form_file_name->getClientOriginalName();                 
            $licence->licence_form_file_name = $fn;
            $licence->save(); 
          
            $directoryPath = '/licences/'.$licence->school_year.'/'.$licence->user->nickname.'_'.$licence->id.'/';                  
            $request->file('licence_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $licence->save();
               
      
        return redirect()->action('LicenceController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Licence  $licence
     * @return \Illuminate\Http\Response
     */
    public function destroy(Licence $licence)
    {
        //
         if (Gate::allows('edit-delete-licence', $licence)) 
             {
                  
                $directoryPath = '/licences/'.$licence->school_year.'/'.$licence->user->nickname.'_'.$licence->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $licence->delete();
             }
     
        return redirect()->action('LicenceController@index'); 
    }



    public function receive_change(Licence $licence)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-licence')) 
       {

            $licence->received = !$licence->received;
            
            if($licence->received){

                $licence->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $licence->received_at = null;
            }

            $licence->save();
         
         
         }             
       
         return redirect()->action('LicenceController@index');
    }

    public function download(Licence $licence)
    {
        //             
        if (Gate::allows('show-download-licence', $licence)) 
            {
                $directoryPath = '/licences/'.$licence->school_year.'/'.$licence->user->nickname.'_'.$licence->id.'/'; 
                $fn = iconv('utf-8','cp1253',$licence->licence_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-licence')) 
       {

            
            $this->school_year = $request->school_year;             //  Καθολική μεταβλητή αλλιώς δεν την βλέπει πιο κάτω
            
            
    //        $users_without_licences = User::whereDoesntHave('licences')->get();        
    //        $users_with_licences = User::whereHas('licences')->get();    


            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_licences = User::whereDoesntHave('licences', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_LICENCE
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_LICENCE']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_LICENCE   
     
            $users = $users_without_licences->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_LICENCE
        
            return view('licences.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
