<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;


use App\Motion;
use App\Need;
use App\Outside;
use App\Licence;
use App\Strike;
use App\Manager;
use App\Transform;
use App\DeputyTransform;
use App\Overtime;
use App\Metathesi;
use App\Organiki;
use App\Apospasi;
use App\Enisxitiki;
use App\Dilosi;


class FirstPageController extends Controller
{
    //
	
	public function index()
    {
        if (Auth::check())
		{
        	Auth::user()->last_login = Carbon::now();
			Auth::user()->save();
			
			
			$motions = Motion::where('received',false)->get();
			$needs = Need::where('received',false)->get();
			$outsides = Outside::where('received',false)->get();
			$licences = Licence::where('received',false)->get();			
			$strikes = Strike::where('received',false)->get();			
			$managers = Manager::where('received',false)->get();
			$transforms = Transform::where('received',false)->get();
            $deputyTransforms = DeputyTransform::where('received',false)->get();
            $overtimes = Overtime::where('received',false)->get();
			$metathesis = Metathesi::where('received',false)->get();
			$organikis = Organiki::where('received',false)->get();
			$apospasis = Apospasi::where('received',false)->get();
			$enisxitikis = Enisxitiki::where('received',false)->get();
			$dilosis = Dilosi::where('received',false)->get();

			
			
			
			return view('home')->withMotions($motions)
                               ->withNeeds($needs)
							   ->withOutsides($outsides)
                               ->withLicences($licences)                            
                               ->withStrikes($strikes)                               
							   ->withManagers($managers)
							   ->withTransforms($transforms)
							   ->withdeputyTransforms($deputyTransforms)
							   ->withOvertimes($overtimes)
							   ->withMetathesis($metathesis)
							   ->withOrganikis($organikis)
							   ->withApospasis($apospasis)
							   ->withEnisxitikis($enisxitikis)
							   ->withDilosis($dilosis);
							  
    	}
        else
        	return view('welcome');
        
    }
}
