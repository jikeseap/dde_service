<?php

namespace App\Http\Controllers;

use Auth;
use App\Strike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class StrikeController extends Controller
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



    public function checkValues(Request $request)
    {
        

        if( ($request->strikers > 0) && ($request->names ==''))
            return false;


        if($request->offworkers > $request->workers)
            return false;


        if(($request->workers - $request->offworkers) < $request->strikers)
            return false;
        else
            return true;
       
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        
     
        $strikes_all =Strike::orderBy('updated_at','created_at')->get();
        $strikes_school = Strike::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_STRIKE','ROLE_ADMIN']))       
            return view('strikes.index')->withStrikes($strikes_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_STRIKE'))                
                return view('strikes.index')->withStrikes($strikes_school);

          return redirect()->action('FirstPageController@index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-strike')) 
          return view ('strikes.create');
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
       if (!$this->checkValues($request))
            return view('strikes.error_values');

        try

        {

            $strike = new Strike();
            $strike->school_year = $request->school_year;
           
            $strike->date = $request->date;
            $strike->workers = $request->workers;
            $strike->offworkers = $request->offworkers;
            $strike->strikers = $request->strikers;  
            $strike->names = $request->names;    
            $strike->percentage = ($strike->strikers * 100) / ($strike->workers - $strike->offworkers); 

            $strike->user_id = Auth::user()->id;

            $strike->received = false;
			
						
			if($request->hasFile('strike_form_file_name'))
			{
				$fn = $request->strike_form_file_name->getClientOriginalName();
				$strike->strike_form_file_name = $fn;
				$strike->save();             

				try
				{
					$directoryPath = '/strikes/'.$strike->school_year.'/'.$strike->user->nickname.'_'.$strike->id.'/'; 
					$request->file('strike_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));
				}
				
				catch (\Exception $e) {
					$strike->delete();
					return view ('strikes.error_upload_file');
				//return ($e.message);
				}
				
			}
			
			
			else
			{
				
				$strike->save();    
			}
			
			return redirect()->action('StrikeController@index'); 
        }


        catch (\Exception $e) {
           return view ('strikes.error_double');
            //return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\strike  $strike
     * @return \Illuminate\Http\Response
     */
    public function show(Strike $strike)
    {
        //
        if (Gate::allows('show-download-strike', $strike)) 
             return view('strikes.show')->withStrike($strike);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\strike  $strike
     * @return \Illuminate\Http\Response
     */
    public function edit(Strike $strike)
    {
        //
        if (Gate::allows('edit-delete-strike', $strike)) 
             return view('strikes.update')->withStrike($strike);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\strike  $strike
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Strike $strike)
    {
        //


        if (!$this->checkValues($request))
            return view('strikes.error_values');
					
			
		if($request->hasFile('strike_form_file_name'))
        {

            $fn_old = $strike->strike_form_file_name;

            $fn = $request->strike_form_file_name->getClientOriginalName();                                  
            $directoryPath = '/strikes/'.$strike->school_year.'/'.$strike->user->nickname.'_'.$strike->id.'/';   
		    
            $number_of_tries = 5;

            do

            {
                try 
                {
                    $tryAgain = false;                                  
                    $request->file('strike_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));    
                }
                
                catch(Exception $e) 
                {
                    $tryAgain = true;
                    $number_of_tries = $number_of_tries -1;
                    /* Do error reporting/archiving/logs here */
                }

            } while($tryAgain && $number_of_tries > 0);


            if ($number_of_tries == 0 )
            {
                
                return ('strikes.error_upload_file');
            }

            else
            {                        
                $strike->strike_form_file_name = $fn;
                Storage::delete($directoryPath.iconv('utf-8','cp1253',$fn_old));
            }

			
		}   // if has file

		
        $strike->workers = $request->workers;
        $strike->offworkers = $request->offworkers;
        $strike->strikers = $request->strikers;     
        $strike->names = $request->names;
        $strike->percentage = ($strike->strikers * 100) / ($strike->workers - $strike->offworkers); 
        $strike->save();

   
        return redirect()->action('StrikeController@index');
       

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\strike  $strike
     * @return \Illuminate\Http\Response
     */
    public function destroy(Strike $strike)
    {
        //
        if (Gate::allows('edit-delete-strike', $strike)) 
		{
           
		   $directoryPath = '/strikes/'.$strike->school_year.'/'.$strike->user->nickname.'_'.$strike->id.'/'; 
           Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
		   $strike->delete();           
		}
        return redirect()->action('StrikeController@index'); 
    }



    public function receive_change(Strike $strike)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-strike')) 
       {

            $strike->received = !$strike->received;
            
            if($strike->received){

                $strike->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $strike->received_at = null;
            }

            $strike->save();
         
         
         }             
       
       //  return redirect()->action('StrikeController@index');
         return redirect()->back();
    }
   

   public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-strike')) 
       {
            $this->date = $request->date;
            
            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_strikes = User::whereDoesntHave('strikes', function ($query) {
                $query->where('date','=',$this->date);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_strike
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_STRIKE']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_strike   
     
            $users = $users_without_strikes->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_strike
            
             $date = $request->date;

            return view('strikes.noSubmit')->withUsers($users)->with('date',$date)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }



    public function submit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-strike')) 
       {
         

            $date = $request->date;
            $strikes_of_date =Strike::orderBy('updated_at','created_at')->where('date','=',$request->date)->get();
        
            return view('strikes.submit')->withStrikes($strikes_of_date)->with('date',$date)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }


    public function pososta(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-strike')) 
       {
                        
                  
            $strikes_of_date = Strike::where('date','=',$request->date)->get();        
            $date = $request->date;

            if($strikes_of_date->count() > 0)
            {

                $strikers = 0;
                $offworkers=0;
                $workers = 0;

                foreach ($strikes_of_date as $strike) {
                    
                    $strikers = $strikers + $strike->strikers;
                    $offworkers = $offworkers + $strike->offworkers;
                    $workers = $workers + ($strike->workers - $strike->offworkers);
                }          
               
                $percent = 100*$strikers/$workers;
                


               return view('strikes.percent')->with('strikers',$strikers)->with('workers',$workers)->with('offworkers',$offworkers)->with('percent',$percent)->with('date',$date);
           }
           else
           {
            return view ('strikes.noStrike')->with('date',$date);;
           }
       }

       else
            return redirect()->action('FirstPageController@index');

    }

	public function download(strike $strike)
    {
        //          

		
        if (Gate::allows('show-download-strike', $strike)) 

            {
                $directoryPath = '/strikes/'.$strike->school_year.'/'.$strike->user->nickname.'_'.$strike->id.'/'; 
                $fn = iconv('utf-8','cp1253',$strike->strike_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }



}
