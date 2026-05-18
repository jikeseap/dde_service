<?php

namespace App\Http\Controllers;

use Auth;
use App\Enisxitiki;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;
use App\Setting;

class EnisxitikiController extends Controller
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

        $enisxitikis_all = Enisxitiki::orderBy('updated_at','created_at')->get();
        $enisxitikis_school = Enisxitiki::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_ENISXITIKI','ROLE_ADMIN']))       
            return view('enisxitikis.index')->withEnisxitikis($enisxitikis_all)->withSetting($setting);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_ENISXITIKI'))                
                return view('enisxitikis.index')->withEnisxitikis($enisxitikis_school)->withSetting($setting);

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

        if (Gate::allows('create-enisxitiki')) 
          return view ('enisxitikis.create')->withSetting($setting);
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
        $enisxitiki = new Enisxitiki();                   
        $enisxitiki->school_year = $request->school_year;
        $enisxitiki->month = $request->month;

        $enisxitiki->notes = $request->notes;
        $enisxitiki->received = false;
        $enisxitiki->user_id = Auth::user()->id;
      
        $fn = $request->enisxitiki_form_file_name->getClientOriginalName();
        $enisxitiki->enisxitiki_form_file_name = $fn;
        $enisxitiki->save();             

		try
		{
			$directoryPath ='/enisxitikis/'.$enisxitiki->school_year.'/'.$enisxitiki->user->nickname.'_'.$enisxitiki->id.'/';
			Storage::makeDirectory($directoryPath);
			$request->file('enisxitiki_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('EnisxitikiController@index'); 
        }
		
		catch (\Exception $e) {
		   $enisxitiki->delete();
           return view ('enisxitikis.error_upload_file');
          // return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\enisxitiki  $enisxitiki
     * @return \Illuminate\Http\Response
     */
    public function show(Enisxitiki $enisxitiki)
    {
        //
        if (Gate::allows('show-download-enisxitiki', $enisxitiki)) 
             return view('enisxitikis.show')->withEnisxitiki($enisxitiki);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\enisxitiki  $enisxitiki
     * @return \Illuminate\Http\Response
     */
    public function edit(Enisxitiki $enisxitiki)
    {
        //
        if (Gate::allows('edit-delete-enisxitiki', $enisxitiki)) 
             return view('enisxitikis.update')->withEnisxitiki($enisxitiki);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\enisxitiki  $enisxitiki
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Enisxitiki $enisxitiki)
    {
        //

        $enisxitiki->notes = $request->notes;

        if($request->hasFile('enisxitiki_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/enisxitikis/'.$enisxitiki->school_year.'/'.$enisxitiki->user->nickname.'_'.$enisxitiki->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->enisxitiki_form_file_name->getClientOriginalName();                 
            $enisxitiki->enisxitiki_form_file_name = $fn;
            $enisxitiki->save(); 
          
            $directoryPath = '/enisxitikis/'.$enisxitiki->school_year.'/'.$enisxitiki->user->nickname.'_'.$enisxitiki->id.'/';            
            $request->file('enisxitiki_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $enisxitiki->save();
               
      
        return redirect()->action('EnisxitikiController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\enisxitiki  $enisxitiki
     * @return \Illuminate\Http\Response
     */
    public function destroy(Enisxitiki $enisxitiki)
    {
        //
         if (Gate::allows('edit-delete-enisxitiki', $enisxitiki)) 
             {
                  
                $directoryPath = '/enisxitikis/'.$enisxitiki->school_year.'/'.$enisxitiki->user->nickname.'_'.$enisxitiki->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $enisxitiki->delete();
             }
     
        return redirect()->action('EnisxitikiController@index'); 
    }



    public function receive_change(Enisxitiki $enisxitiki)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-enisxitiki')) 
       {

            $enisxitiki->received = !$enisxitiki->received;
            
            if($enisxitiki->received){

                $enisxitiki->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $enisxitiki->received_at = null;
            }

            $enisxitiki->save();
         
         
         }             
       
         return redirect()->action('EnisxitikiController@index');
    }

    public function download(Enisxitiki $enisxitiki)
    {
        //             
        if (Gate::allows('show-download-enisxitiki', $enisxitiki)) 
            {
                $directoryPath = '/enisxitikis/'.$enisxitiki->school_year.'/'.$enisxitiki->user->nickname.'_'.$enisxitiki->id.'/'; 
                $fn = iconv('utf-8','cp1253',$enisxitiki->enisxitiki_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-ennisxitiki')) 
       {

            $this->school_year = $request->school_year;
            $this->month = $request->month;

            // Όσοι δεν έχουν υποβάλει δηλώσεις γονέων - Όλοι και admin και dpe_workers      
            $users_without_enisxitikis = User::whereDoesntHave('enisxitikis', function ($query) {
                  $query->where('school_year','=',$this->school_year)->where('month','=',$this->month);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_ENISXITIKI
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_ENISXITIKI']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_ENISXITIKI   
     
            $users = $users_without_enisxitikis->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα παρουσιολόγια και έχουν ROLE_SCHOOL_ENISXITIKI
        
            return view('enisxitikis.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
