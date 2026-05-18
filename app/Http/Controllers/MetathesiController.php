<?php

namespace App\Http\Controllers;

use Auth;
use App\Metathesi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class MetathesiController extends Controller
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
        $metathesis_all = Metathesi::orderBy('updated_at','created_at')->get();
        $metathesis_school = Metathesi::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_METATHESI','ROLE_ADMIN']))       
            return view('metathesis.index')->withMetathesis($metathesis_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_METATHESI'))                
                return view('metathesis.index')->withMetathesis($metathesis_school);

          return redirect()->action('FirstPageController@index');     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-metathesi')) 
          return view ('metathesis.create');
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
        $metathesi = new metathesi();                   
        $metathesi->school_year = $request->school_year;

        $metathesi->notes = $request->notes;
        $metathesi->received = false;
        $metathesi->user_id = Auth::user()->id;
      
        $fn = $request->metathesi_form_file_name->getClientOriginalName();
        $metathesi->metathesi_form_file_name = $fn;
        $metathesi->save();             

		try
		{
			$directoryPath = '/metathesis/'.$metathesi->school_year.'/'.$metathesi->user->nickname.'_'.$metathesi->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('metathesi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('MetathesiController@index'); 
		}
		
		catch (\Exception $e) {
		   $metathesi->delete();
           return view ('metathesis.error_upload_file');
            //return ($e.message);
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Metathesi  $metathesi
     * @return \Illuminate\Http\Response
     */
    public function show(Metathesi $metathesi)
    {
        //
        if (Gate::allows('show-download-metathesi', $metathesi)) 
             return view('metathesis.show')->withmetathesi($metathesi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Metathesi  $metathesi
     * @return \Illuminate\Http\Response
     */
    public function edit(Metathesi $metathesi)
    {
        //
        if (Gate::allows('edit-delete-metathesi', $metathesi)) 
             return view('metathesis.update')->withmetathesi($metathesi);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Metathesi  $metathesi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Metathesi $metathesi)
    {
        //

        $metathesi->notes = $request->notes;

        if($request->hasFile('metathesi_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/metathesis/'.$metathesi->school_year.'/'.$metathesi->user->nickname.'_'.$metathesi->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->metathesi_form_file_name->getClientOriginalName();                 
            $metathesi->metathesi_form_file_name = $fn;
            $metathesi->save(); 
          
            $directoryPath = '/metathesis/'.$metathesi->school_year.'/'.$metathesi->user->nickname.'_'.$metathesi->id.'/';                  
            $request->file('metathesi_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $metathesi->save();
               
      
        return redirect()->action('MetathesiController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Metathesi  $metathesi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Metathesi $metathesi)
    {
        //
         if (Gate::allows('edit-delete-metathesi', $metathesi)) 
             {
                  
                $directoryPath = '/metathesis/'.$metathesi->school_year.'/'.$metathesi->user->nickname.'_'.$metathesi->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $metathesi->delete();
             }
     
        return redirect()->action('MetathesiController@index'); 
    }



    public function receive_change(Metathesi $metathesi)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-metathesi')) 
       {

            $metathesi->received = !$metathesi->received;
            
            if($metathesi->received){

                $metathesi->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $metathesi->received_at = null;
            }

            $metathesi->save();
         
         
         }             
       
         return redirect()->action('MetathesiController@index');
    }

    public function download(Metathesi $metathesi)
    {
        //             
        if (Gate::allows('show-download-metathesi', $metathesi)) 
            {
                $directoryPath = '/metathesis/'.$metathesi->school_year.'/'.$metathesi->user->nickname.'_'.$metathesi->id.'/'; 
                $fn = iconv('utf-8','cp1253',$metathesi->metathesi_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-metathesi')) 
       {

            
            $this->school_year = $request->school_year;             //  Καθολική μεταβλητή αλλιώς δεν την βλέπει πιο κάτω
            
            
    //        $users_without_licences = User::whereDoesntHave('licences')->get();        
    //        $users_with_licences = User::whereHas('licences')->get();    


            // Όσοι δεν έχουν υποβάλει κενά για μεταθέσεις - Όλοι και admin και dpe_workers      
            $users_without_metathesis = User::whereDoesntHave('metathesis', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_METATHESI
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_METATHESI']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_METATHESI   
     
            $users = $users_without_metathesis->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα τα κενά για τις μεταθέσεις και έχουν ROLE_SCHOOL_METATHESI
        
            return view('metathesis.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
