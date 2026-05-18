<?php

namespace App\Http\Controllers;

use App\User;
use App\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class UserController extends Controller
{
   

     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       $this->middleware('adminRole');   
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //


        $users = User::orderBy('id')->get();
        return view ('admin.users.index')->withUsers($users);
    }




     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexSchools()
    {
        //

        $users_schools = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_SCHOOL']);
            })->orderBy('id')->get();


        return view ('admin.users.index_schools')->withUsers($users_schools);
    }



       /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexWorkers()
    {
        //
        $users_workers = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['ROLE_DPE_WORKER']);
            })->orderBy('name')->get();

       
        $users_workers = $users_workers->except(73);  //editor
        return view ('admin.users.index_workers')->withUsers($users_workers);
        
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //

  //      $roles = Role::pluck('name','id');
        $roles = Role::all();
        return view('admin.users.create')->withRoles($roles);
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
        $request->validate([

            'name' =>'max:255|required',
            'email'=>'email|unique:users',
            'nickname'=>'unique:users',
            'password' =>'min:6|confirmed'


        ]);

        $user = new User();

      
        $user->name = $request->name;
        $user->nickname = $request->nickname;
        $user->telephone = $request->telephone;
        
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->remember_token =str_random(60);

        $user->save();

        $user->roles()->sync($request->roles);

        return redirect()->action('UserController@index');
     
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //
       
        $roles = Role::all();
        

        if (Gate::allows('update-users', $user)) 
        {

            return view('admin.users.update')->withUser($user)->withRoles($roles);
        }

        else
            return redirect()->action('UserController@index');

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //

         if ($request->password == '')
         {

            $request->validate([

                'name' =>'max:255|required',
                'email'=>'email|unique:users,email,'.$user->id,
                'nickname'=>'unique:users,nickname,'.$user->id,
                'password' =>'confirmed'
        ]);

        }

        else
        {
             $request->validate([

                'name' =>'max:255|required',
                'email'=>'email|unique:users,email,'.$user->id,
                'nickname'=>'unique:users,nickname,'.$user->id,

                'password' =>'min:6|confirmed'
               ]);
            $user->password = bcrypt($request->password);
        }
        

       
        $user->name = $request->name;
        $user->nickname = $request->nickname;
        $user->telephone = $request->telephone;
        $user->email = $request->email;

        $user->save();

        $user->roles()->sync($request->roles);
        return redirect()->action('UserController@index');
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //

        if (Gate::allows('update-users', $user)) 
            $user->delete();
        return redirect()->action('UserController@index');
    }
	
	
	public function usersroles()
	{
		 $users = User::all();
		 $roles = Role::all();
		 
		 return view('admin.users.users_roles')->withUsers($users)->withRoles($roles);
	}
	
	
	public function usersrolesattach(Request $request)
	{
		foreach($request->users as $user)
        {                              
            $user_for_attach = User::find($user);
            $user_for_attach->roles()->syncWithoutDetaching($request->roles);              
        }

        return redirect()->action('UserController@index');
		 
	}
	
	public function usersrolesdetach(Request $request)
    {
        
        foreach($request->users as $user)
        {                              
            $user_for_attach = User::find($user);
            $user_for_attach->roles()->detach($request->roles);              
        }

        return redirect()->action('UserController@index');
         
    }

	public function noLogin()
    {
		$current_day = Carbon::now()->toDateString();
        $users = User::where('last_login', 'NOT LIKE', '%'.$current_day.'%')->orWhere('last_login', null)->orderBy('id')->get();
        return view ('admin.users.index_no_login')->withUsers($users);
	}
	
	public function login()
    {
		$current_day = Carbon::now()->toDateString();
        $users = User::where('last_login', 'LIKE', '%'.$current_day.'%')->orderBy('id')->get();
        return view ('admin.users.index_login')->withUsers($users);
	}
	
}
