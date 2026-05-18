<?php

namespace App\Http\Controllers;

use Auth;
use App\Organiki;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class OrganikiController extends Controller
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
        $organikis_all = Organiki::orderBy('updated_at','created_at')->get();
        $organikis_school = Organiki::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_ORGANIKI','ROLE_ADMIN']))       
            return view('organikis.index')->withOrganikis($organikis_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_ORGANIKI'))                
                return view('organikis.index')->withOrganikis($organikis_school);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-organiki')) 
          return view ('organikis.create');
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
        $organiki = new organiki();                   
        $organiki->school_year = $request->school_year;

        $organiki->notes = $request->notes;
        $organiki->received = false;
        $organiki->user_id = Auth::user()->id;
      
        $fn = $request->organiki_form_file_name->getClientOriginalName();
        $organiki->organiki_form_file_name = $fn;
        $organiki->save();             

		try
		{
			$directoryPath = '/organikis/'.$organiki->school_year.'/'.$organiki->user->nickname.'_'.$organiki->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('organiki_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('OrganikiController@index'); 
		}
		
		catch (\Exception $e) {
		   $organiki->delete();
           return view ('organikis.error_upload_file');
            //return ($e.message);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Organiki  $organiki
     * @return \Illuminate\Http\Response
     */
    public function show(Organiki $organiki)
    {
        //
        if (Gate::allows('show-download-organiki', $organiki)) 
             return view('organikis.show')->withorganiki($organiki);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Organiki  $organiki
     * @return \Illuminate\Http\Response
     */
    public function edit(Organiki $organiki)
    {
        //
        if (Gate::allows('edit-delete-organiki', $organiki)) 
             return view('organiki.update')->withorganiki($organiki);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Organiki  $organiki
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Organiki $organiki)
    {
        //

        $organiki->notes = $request->notes;

        if($request->hasFile('organiki_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/organikis/'.$organiki->school_year.'/'.$organiki->user->nickname.'_'.$organiki->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->organiki_form_file_name->getClientOriginalName();                 
            $organiki->organiki_form_file_name = $fn;
            $organiki->save(); 
          
            $directoryPath = '/organikis/'.$organiki->school_year.'/'.$organiki->user->nickname.'_'.$organiki->id.'/';                  
            $request->file('organiki_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $organiki->save();
               
      
        return redirect()->action('OrganikiController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Organiki  $organiki
     * @return \Illuminate\Http\Response
     */
    public function destroy(Organiki $organiki)
    {
        //
         if (Gate::allows('edit-delete-organiki', $organiki)) 
             {
                  
                $directoryPath = '/organikis/'.$organiki->school_year.'/'.$organiki->user->nickname.'_'.$organiki->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $organiki->delete();
             }
     
        return redirect()->action('OrganikiController@index'); 
    }



    public function receive_change(Organiki $organiki)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-organiki')) 
       {

            $organiki->received = !$organiki->received;
            
            if($organiki->received){

                $organiki->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $organiki->received_at = null;
            }

            $organiki->save();
         
         
         }             
       
         return redirect()->action('OrganikiController@index');
    }

    public function download(Organiki $organiki)
    {
        //             
        if (Gate::allows('show-download-organiki', $organiki)) 
            {
                $directoryPath = '/organikis/'.$organiki->school_year.'/'.$organiki->user->nickname.'_'.$organiki->id.'/'; 
                $fn = iconv('utf-8','cp1253',$organiki->organiki_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-organiki')) 
       {

            
            $this->school_year = $request->school_year;             //  Καθολική μεταβλητή αλλιώς δεν την βλέπει πιο κάτω
            
            
    //        $users_without_licences = User::whereDoesntHave('licences')->get();        
    //        $users_with_licences = User::whereHas('licences')->get();    


            // Όσοι δεν έχουν υποβάλει κενά για οργανικές - Όλοι και admin και dpe_workers      
            $users_without_organikis = User::whereDoesntHave('organikis', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_ORGANIKI
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_ORGANIKI']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_ORGANIKI   
     
            $users = $users_without_organikis->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα τα κενά για τις οργανικές και έχουν ROLE_SCHOOL_ORGANIKI
        
            return view('organikis.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
