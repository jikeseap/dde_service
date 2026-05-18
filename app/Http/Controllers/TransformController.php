<?php

namespace App\Http\Controllers;

use Auth;
use App\Transform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\User;
use Carbon\Carbon;
use App\Setting;

class TransformController extends Controller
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

        $transforms_all = Transform::orderBy('updated_at','created_at')->get();
        $transforms_school = Transform::where('user_id',Auth::user()->id)->orderBy('updated_at','created_at')->get();


        if(Auth::user()->hasAnyRole(['ROLE_DPE_WORKER_TRANSFORM','ROLE_ADMIN']))       
            return view('transforms.index')->withTransforms($transforms_all)->withSetting($setting);           
        else
            if(Auth::user()->hasRole('ROLE_SCHOOL_TRANSFORM'))                
                return view('transforms.index')->withTransforms($transforms_school)->withSetting($setting);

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

        if (Gate::allows('create-transform')) 
          return view ('transforms.create')->withSetting($setting);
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
        $transform = new Transform();                   
        $transform->school_year = $request->school_year;
        $transform->month = $request->month;

        $transform->notes = $request->notes;
        $transform->received = false;
        $transform->user_id = Auth::user()->id;
      
        $fn = $request->transform_form_file_name->getClientOriginalName();
        $transform->transform_form_file_name = $fn;
        $transform->save();             

		try
		{
			$directoryPath ='/transforms/'.$transform->school_year.'/'.$transform->user->nickname.'_'.$transform->id.'/';
			Storage::makeDirectory($directoryPath);
			$request->file('transform_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));

			return redirect()->action('TransformController@index'); 
        }
		
		catch (\Exception $e) {
		   $transform->delete();
           return view ('transforms.error_upload_file');
           // return ($e.message);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\transform  $transform
     * @return \Illuminate\Http\Response
     */
    public function show(Transform $transform)
    {
        //
        if (Gate::allows('show-download-transform', $transform)) 
             return view('transforms.show')->withTransform($transform);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\transform  $transform
     * @return \Illuminate\Http\Response
     */
    public function edit(Transform $transform)
    {
        //
        if (Gate::allows('edit-delete-transform', $transform)) 
             return view('transforms.update')->withTransform($transform);
        else
            return redirect()->action('FirstPageController@index'); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\transform  $transform
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Transform $transform)
    {
        //

        $transform->notes = $request->notes;

        if($request->hasFile('transform_form_file_name'))

        {          
            // Διαγραφή φακέλου παλιού μαζί με το αρχείο
                
            $directoryPath_old = '/transforms/'.$transform->school_year.'/'.$transform->user->nickname.'_'.$transform->id.'/'; 
            Storage::deleteDirectory($directoryPath_old);  

            $fn = $request->transform_form_file_name->getClientOriginalName();                 
            $transform->transform_form_file_name = $fn;
            $transform->save(); 
          
            $directoryPath = '/transforms/'.$transform->school_year.'/'.$transform->user->nickname.'_'.$transform->id.'/';            
            $request->file('transform_form_file_name')->storeAS($directoryPath,iconv('utf-8','cp1253',$fn));       
        }

        else                  
           $transform->save();
               
      
        return redirect()->action('TransformController@index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\transform  $transform
     * @return \Illuminate\Http\Response
     */
    public function destroy(Transform $transform)
    {
        //
         if (Gate::allows('edit-delete-transform', $transform)) 
             {
                  
                $directoryPath = '/transforms/'.$transform->school_year.'/'.$transform->user->nickname.'_'.$transform->id.'/'; 
                Storage::deleteDirectory($directoryPath);  // Διαγραφή μαζί με τα αρχεία
                $transform->delete();
             }
     
        return redirect()->action('TransformController@index'); 
    }



    public function receive_change(Transform $transform)
    {
    
        //
        
       if (Gate::allows('receiveChange_noSubmit-transform')) 
       {

            $transform->received = !$transform->received;
            
            if($transform->received){

                $transform->received_at = Carbon::now(); 
             //   $mytime->toDateTimeString();
            }
            else
            {
                $transform->received_at = null;
            }

            $transform->save();
         
         
         }             
       
         return redirect()->action('TransformController@index');
    }

    public function download(Transform $transform)
    {
        //             
        if (Gate::allows('show-download-transform', $transform)) 
            {
                $directoryPath = '/transforms/'.$transform->school_year.'/'.$transform->user->nickname.'_'.$transform->id.'/'; 
                $fn = iconv('utf-8','cp1253',$transform->transform_form_file_name);
                return Storage::download($directoryPath.$fn,$fn);  
            }   

            else
                return redirect()->action('FirstPageController@index');
    }


    public function noSubmit(Request $request)
    {
                         
      if (Gate::allows('receiveChange_noSubmit-transform')) 
       {

            $this->school_year = $request->school_year;
            $this->month = $request->month;

            // Όσοι δεν έχουν υποβάλει άδειες - Όλοι και admin και dpe_workers      
            $users_without_transforms = User::whereDoesntHave('transforms', function ($query) {
                  $query->where('school_year','=',$this->school_year)->where('month','=',$this->month);
            })->get();        
           
            // Με ρόλο ROLE_SCHOOL_TRANSFORM
            $users_with_role = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL_TRANSFORM']);
            })->get();
       
            $users_ids_with_role = $users_with_role->pluck('id');   // id όσων έχουν ROLE_SCHOOL_TRANFORM   
     
            $users = $users_without_transforms->whereIn('id',$users_ids_with_role);  // Παίρνω αυτούς που δεν υπέβαλα άδεις και έχουν ROLE_SCHOOL_TRANSFORM
        
            return view('transforms.noSubmit')->withUsers($users)->with('current_school_year',config('settings.current_school_year'));
       }

       else
            return redirect()->action('FirstPageController@index');

    }

}
