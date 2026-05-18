<?php

namespace App\Http\Controllers;

use Auth;
use App\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;

class ManagerController extends Controller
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
        $managers_all = Manager::orderBy('updated_at','created_at')->get();
        $managers_school = Manager::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_MANAGER','ROLE_ADMIN']))       
            return view('managers.index')->withManagers($managers_all);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_MANAGER'))                
                return view('managers.index')->withManagers($managers_school);

          return redirect()->action('FirstPageController@index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Gate::allows('create-manager')) 
          return view ('managers.create');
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
        $manager = new Manager();                   
        $manager->school_year = $request->school_year;
      

        $manager->first_name = $request->first_name;
        $manager->last_name = $request->last_name;
        $manager->notes = $request->notes;

        $manager->received = false;
        $manager->user_id = Auth::user()->id;
      
        $fn = $request->manager_form_file_name->getClientOriginalName();
        $manager->manager_form_file_name = $fn;
        $manager->save();             

        
		try
		{
			$directoryPath = '/managers/'.$manager->school_year.'/'.$manager->user->nickname.'_'.$manager->id.'/'; 
			Storage::makeDirectory($directoryPath);
			$request->file('manager_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('ManagerController@index'); 
		}
		
		catch (\Exception $e) {
		   $manager->delete();
           return view ('managers.error_upload_file');
            //return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\manager  $manager
     * @return \Illuminate\Http\Response
     */
    public function show(Manager $manager)
    {
        //
        if (Gate::allows('show-download-manager', $manager)) 
             return view('managers.show')->withManager($manager);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\manager  $manager
     * @return \Illuminate\Http\Response
     */
    public function edit(Manager $manager)
    {
        //
        if (Gate::allows('edit-delete-manager', $manager)) 
             return view('managers.update')->withManager($manager);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\manager  $manager
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Manager $manager)
    {
        //

        $manager->first_name = $request->first_name;
        $manager->last_name = $request->last_name;
        $manager->notes = $request->notes;

        if($request->hasFile('manager_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/managers/'.$manager->school_year.'/'.$manager->user->nickname.'_'.$manager->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->manager_form_file_name->getClientOriginalName();                 
            $manager->manager_form_file_name = $fn;
            $manager->save(); 
          
            $directoryPath = '/managers/'.$manager->school_year.'/'.$manager->user->nickname.'_'.$manager->id.'/';                  
            $request->file('manager_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $manager->save();
               
      
        return redirect()->action('ManagerController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\manager  $manager
     * @return \Illuminate\Http\Response
     */
    public function destroy(Manager $manager)
    {
        //
         if (Gate::allows('edit-delete-manager', $manager)) 
             {
                  
                $directoryPath = '/managers/'.$manager->school_year.'/'.$manager->user->nickname.'_'.$manager->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $manager->delete();
             }
     
        return redirect()->action('ManagerController@index'); 
    }



    public function receive_change(Manager $manager)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-manager')) 
       {

            $manager->received = !$manager->received;
            
            if($manager->received){

                $manager->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $manager->received_at = null;
            }

            $manager->save();
         
         
         }             
       
         return redirect()->action('ManagerController@index');
    }

    public function download(manager $manager)
    {
        //             
        if (Gate::allows('show-download-manager', $manager)) 
            {
                $directoryPath = '/managers/'.$manager->school_year.'/'.$manager->user->nickname.'_'.$manager->id.'/'; 
                $fn = iconv('utf-8','cp1253',$manager->manager_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-manager')) 
       {
            $this->school_year = $request->school_year;
            
            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_managers = User::whereDoesntHave('managers', function ($query) {
                $query->where('school_year','=',$this->school_year);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_MANAGER
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_MANAGER']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_MANAGER   
     
            $users = $users_without_managers->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_MANAGER
        
            return view('managers.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
