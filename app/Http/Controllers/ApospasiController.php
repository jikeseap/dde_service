<?php

namespace App\Http\Controllers;

use Auth;
use App\Apospasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class ApospasiController extends Controller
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
        $apospasis_all = Apospasi::orderBy('updated_at','created_at')->get();
        $apospasis_school = Apospasi::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_APOSPASI','ROLE_ADMIN']))       
            return view('apospasis.index')->withApospasis($apospasis_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_APOSPASI'))                
                return view('apospasis.index')->withApospasis($apospasis_school);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-apospasi')) 
          return view ('apospasis.create');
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
        $apospasi = new apospasi();                   
        $apospasi->school_year = $request->school_year;

        $apospasi->notes = $request->notes;
        $apospasi->received = false;
        $apospasi->user_id = Auth::user()->id;
      
        $fn = $request->apospasi_form_file_name->getClientOriginalName();
        $apospasi->apospasi_form_file_name = $fn;
        $apospasi->save();             

		try
		{
			$directoryPath = '/apospasis/'.$apospasi->school_year.'/'.$apospasi->user->nickname.'_'.$apospasi->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('apospasi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('ApospasiController@index'); 
		}
		
		catch (\Exception $e) {
		   $apospasi->delete();
           return view ('apospasis.error_upload_file');
            //return ($e.message);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Apospasi  $apospasi
     * @return \Illuminate\Http\Response
     */
    public function show(Apospasi $apospasi)
    {
        //
        if (Gate::allows('show-download-apospasi', $apospasi)) 
             return view('apospasis.show')->withapospasi($apospasi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Apospasi  $apospasi
     * @return \Illuminate\Http\Response
     */
    public function edit(Apospasi $apospasi)
    {
        //
        if (Gate::allows('edit-delete-apospasi', $apospasi)) 
             return view('apospasi.update')->withapospasi($apospasi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Apospasi  $apospasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Apospasi $apospasi)
    {
        //

        $apospasi->notes = $request->notes;

        if($request->hasFile('apospasi_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/apospasis/'.$apospasi->school_year.'/'.$apospasi->user->nickname.'_'.$apospasi->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->apospasi_form_file_name->getClientOriginalName();                 
            $apospasi->apospasi_form_file_name = $fn;
            $apospasi->save(); 
          
            $directoryPath = '/apospasis/'.$apospasi->school_year.'/'.$apospasi->user->nickname.'_'.$apospasi->id.'/';                  
            $request->file('apospasi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $apospasi->save();
               
      
        return redirect()->action('ApospasiController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Apospasi  $apospasi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Apospasi $apospasi)
    {
        //
         if (Gate::allows('edit-delete-apospasi', $apospasi)) 
             {
                  
                $directoryPath = '/apospasis/'.$apospasi->school_year.'/'.$apospasi->user->nickname.'_'.$apospasi->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $apospasi->delete();
             }
     
        return redirect()->action('ApospasiController@index'); 
    }



    public function receive_change(Apospasi $apospasi)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-apospasi')) 
       {

            $apospasi->received = !$apospasi->received;
            
            if($apospasi->received){

                $apospasi->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $apospasi->received_at = null;
            }

            $apospasi->save();
         
         
         }             
       
         return redirect()->action('ApospasiController@index');
    }

    public function download(Apospasi $apospasi)
    {
        //             
        if (Gate::allows('show-download-apospasi', $apospasi)) 
            {
                $directoryPath = '/apospasis/'.$apospasi->school_year.'/'.$apospasi->user->nickname.'_'.$apospasi->id.'/'; 
                $fn = iconv('utf-8','cp1253',$apospasi->apospasi_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-apospasi')) 
       {

            
            $this->school_year = $request->school_year;             //  Καθολική μεταβλητή αλλιώς δεν την βλέπει πιο κάτω
            
            
    //        $users_without_licences = User::whereDoesntHave('licences')->get();        
    //        $users_with_licences = User::whereHas('licences')->get();    


            // Όσοι δεν έχουν υποβάλει κενά για αποσπάσεις - Όλοι και admin και dpe_workers      
            $users_without_apospasis = User::whereDoesntHave('apospasis', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_APOSPASI
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_APOSPASI']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_APOSPASI   
     
            $users = $users_without_apospasis->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα τα κενά για τις αποσπάσεις και έχουν ROLE_SCHOOL_APOSPASI
        
            return view('apospasis.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
