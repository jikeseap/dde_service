<?php

namespace App\Http\Controllers;

use Auth;
use App\DeputyTransform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;
use App\Setting;

class DeputyTransformController extends Controller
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

        $deputyTransforms_all = DeputyTransform::orderBy('updated_at','created_at')->get();
        $deputyTransforms_school = DeputyTransform::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_DEPUTY','ROLE_ADMIN']))       
            return view('deputyTransforms.index')->withDeputyTransforms($deputyTransforms_all)->withSetting($setting);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_DEPUTY'))                
                return view('deputyTransforms.index')->withDeputyTransforms($deputyTransforms_school)->withSetting($setting);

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

        if (Gate::allows('create-deputyTranform')) 
          return view ('deputyTransforms.create')->withSetting($setting);
        else
      ///    return redirect()->action('MotionController@index'); 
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
        $deputyTransform = new deputyTransform();                   
        $deputyTransform->school_year = $request->school_year;
        $deputyTransform->month = $request->month;

        $deputyTransform->notes = $request->notes;
        $deputyTransform->received = false;
        $deputyTransform->user_id = Auth::user()->id;
      
        $fn = $request->deputyTransform_form_file_name->getClientOriginalName();
        $deputyTransform->deputyTransform_form_file_name = $fn;
        $deputyTransform->save();             

		try
		{
			$directoryPath ='/deputyTransforms/'.$deputyTransform->school_year.'/'.$deputyTransform->user->nickname.'_'.$deputyTransform->id.'/';
			Storage::makeDirectory($directoryPath);
			$request->file('deputyTransform_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('DeputyTransformController@index'); 
        }
		
		catch (\Exception $e) {
		   $deputyTransform->delete();
           return view ('deputyTransforms.error_upload_file');
           // return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DeputyTransform  $deputyTransform
     * @return \Illuminate\Http\Response
     */
    public function show(DeputyTransform $deputyTransform)
    {
        //
        if (Gate::allows('show-download-deputyTransform', $deputyTransform)) 
             return view('deputyTransforms.show')->withDeputyTransform($deputyTransform);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DeputyTransform  $deputyTransform
     * @return \Illuminate\Http\Response
     */
    public function edit(DeputyTransform $deputyTransform)
    {
        //
        if (Gate::allows('edit-delete-deputyTransform', $deputyTransform)) 
             return view('deputyTransforms.update')->withDeputyTransform($deputyTransform);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DeputyTransform  $deputyTransform
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DeputyTransform $deputyTransform)
    {
        //

        $deputyTransform->notes = $request->notes;

        if($request->hasFile('deputyTransform_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/deputyTransforms/'.$deputyTransform->school_year.'/'.$deputyTransform->user->nickname.'_'.$deputyTransform->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->deputyTransform_form_file_name->getClientOriginalName();                 
            $deputyTransform->deputyTransform_form_file_name = $fn;
            $deputyTransform->save(); 
          
            $directoryPath = '/deputyTransforms/'.$deputyTransform->school_year.'/'.$deputyTransform->user->nickname.'_'.$deputyTransform->id.'/';            
            $request->file('deputyTransform_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $deputyTransform->save();
               
      
        return redirect()->action('DeputyTransformController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DeputyTransform  $deputyTransform
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeputyTransform $deputyTransform)
    {
        //
         if (Gate::allows('edit-delete-deputyTransform', $deputyTransform)) 
             {
                  
                $directoryPath = '/deputyTransforms/'.$deputyTransform->school_year.'/'.$deputyTransform->user->nickname.'_'.$deputyTransform->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $deputyTransform->delete();
             }
     
        return redirect()->action('DeputyTransformController@index'); 
    }



    public function receive_change(DeputyTransform $deputyTransform)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-deputyTransform')) 
       {

            $deputyTransform->received = !$deputyTransform->received;
            
            if($deputyTransform->received){

                $deputyTransform->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $deputyTransform->received_at = null;
            }

            $deputyTransform->save();
         
         
         }             
       
         return redirect()->action('DeputyTransformController@index');
    }

    public function download(DeputyTransform $deputyTransform)
    {
        //             
        if (Gate::allows('show-download-deputyTransform', $deputyTransform)) 
            {
                $directoryPath = '/deputyTransforms/'.$deputyTransform->school_year.'/'.$deputyTransform->user->nickname.'_'.$deputyTransform->id.'/'; 
                $fn = iconv('utf-8','cp1253',$deputyTransform->deputyTransform_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-deputyTransform')) 
       {

            $this->school_year = $request->school_year;
            $this->month = $request->month;

            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_deputyTransforms = User::whereDoesntHave('deputyTransforms', function ($query) {
                  $query->where('school_year','=',$this->school_year)->where('month','=',$this->month);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_DEPUTY
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_DEPUTY']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_DEPUTY   
     
            $users = $users_without_deputyTransforms->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_DEPUTY
        
            return view('deputyTransforms.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
