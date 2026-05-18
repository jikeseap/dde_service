<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();


        Gate::define('update-users', function ($user, $user_for_update) {
              return ($user->id <> $user_for_update->id);
        });



//////////////////////////////////// strikes /////////////////////////////////////////////////////////////

        Gate::define('create-strike', function ($user) {         
            return ($user->hasRole('ROLE_SCHOOL_STRIKE'));		
        }); 


        Gate::define('receiveChange_noSubmit-strike', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']));
        }); 

        
        Gate::define('show-download-strike', function ($user,$strike) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_STRIKE')) 
            {
                if ($user->id == $strike->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-strike', function ($user,$strike) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_STRIKE')) 
            {
                if (($user->id == $strike->user_id) && ($strike->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 



///////////////////////////////////////// Needs ////////////////////////////////////////////////////

        Gate::define('create-need', function ($user) {
            return ($user->hasRole('ROLE_SCHOOL_NEED'));
        }); 


        Gate::define('receiveChange_noSubmit-need', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_NEED']));
        }); 

        
        Gate::define('show-download-need', function ($user,$need) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_NEED']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_NEED')) 
            {
                if ($user->id == $need->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-need', function ($user,$need) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_NEED']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_NEED')) 
            {
                if (($user->id == $need->user_id) && ($need->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 




///////////////////////////////////////// Motions ////////////////////////////////////////////////////

        Gate::define('create-motion', function ($user) {
            return (($user->hasRole('ROLE_SCHOOL_MOTION')) && ($user->monthMotions()->count()<1));
        }); 


        Gate::define('receiveChange_noSubmit-motion', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MOTION']));
        }); 

        
        Gate::define('show-download-motion', function ($user,$motion) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MOTION']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_MOTION')) 
            {
                if ($user->id == $motion->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-motion', function ($user,$motion) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MOTION']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_MOTION')) 
            {
                if (($user->id == $motion->user_id) && ($motion->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 


        ///////////////////////////////////////// Outsides ////////////////////////////////////////////////////

        Gate::define('create-outside', function ($user) {
            return ($user->hasRole('ROLE_SCHOOL_OUTSIDE'));
        }); 


        Gate::define('receiveChange_noSubmit-outside', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']));
        }); 

        
        Gate::define('show-download-outside', function ($user,$outside) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_OUTSIDE')) 
            {
                if ($user->id == $outside->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-outside', function ($user,$outside) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_OUTSIDE')) 
            {
                if (($user->id == $outside->user_id) && ($outside->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 




//////////////////////////////////// Licences /////////////////////////////////////////////////////////////

        Gate::define('create-licence', function ($user) {
            
            //return ( ($user->hasRole('ROLE_SCHOOL_LICENCE')) && $user->licences->count() < 1 );

            return ($user->hasRole('ROLE_SCHOOL_LICENCE'));
        }); 


        Gate::define('receiveChange_noSubmit-licence', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']));
        }); 

        
        Gate::define('show-download-licence', function ($user,$licence) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_LICENCE')) 
            {
                if ($user->id == $licence->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-licence', function ($user,$licence) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_LICENCE')) 
            {
                if (($user->id == $licence->user_id) && ($licence->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 


///////////////////////////////////////// Managers ////////////////////////////////////////////////////

        Gate::define('create-manager', function ($user) {
            return ($user->hasRole('ROLE_SCHOOL_MANAGER'));
        }); 


        Gate::define('receiveChange_noSubmit-manager', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']));
        }); 

        
        Gate::define('show-download-manager', function ($user,$manager) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_MANAGER')) 
            {
                if ($user->id == $manager->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-manager', function ($user,$manager) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_MANAGER')) 
            {
                if (($user->id == $manager->user_id) && ($manager->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

        /////////////////////////////////////transform////////////////////////////////////////
        Gate::define('create-transform', function($user){
            return($user->hasRole('ROLE_SCHOOL_TRANSFORM') && ($user->monthTransforms()->count()<1));
        });

        Gate::define('receiveChange_noSubmit-transform', function($user){
            return($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_TRANSFORM']));

        });

        Gate::define('show-download-transform', function($user,$transform){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_TRANSFORM']))
                return true;

            if($user->hasRole('ROLE_SCHOOL_TRANSFORM'))
            {
                if($user->id == $transform->user_id)
                    return true;
                else
                    return false;
            }

            return false;      // Οποιοδήποτε άλλο ρόλο

        });

        Gate::define('edit-delete-transform', function($user,$transform){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_TRANSFORM']))
                return true;

            if($user->hasRole('ROLE_SCHOOL_TRANSFORM'))
            {
                if(($user->id == $transform->user_id) && ($transform->isNotReceived()))
                    return true;

                else
                    return false;
            }

            return false;
        });



        ////////////////////////deputy transform/////////////////////////

        Gate::define('create-deputyTranform', function($user){
            return($user->hasRole('ROLE_SCHOOL_DEPUTY') && ($user->monthDeputyTransforms()->count()<1));
        });

        Gate::define('receiveChange_noSubmit-deputyTransform', function($user){
            return($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']));

        });

        Gate::define('show-download-deputyTransform', function($user,$deputyTransform){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))
                return true;

            if($user->hasRole('ROLE_SCHOOL_DEPUTY'))
            {
                if($user->id == $deputyTransform->user_id)
                    return true;
                else
                    return false;
            }

            return false; // Οποιοδήποτε άλλο ρόλο

        });

        Gate::define('edit-delete-deputyTransform', function($user,$deputyTransform){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))
                return true;
            
            if($user->hasRole('ROLE_SCHOOL_DEPUTY'))
            {
                if(($user->id == $deputyTransform->user_id) && ($deputyTransform->isNotReceived()))
                    return true;
                else
                    return false;
            }

            return false;

        });

        /////////////////////////////////////overtime////////////////////////////////////////
        Gate::define('create-overtime', function($user){
            return($user->hasRole('ROLE_SCHOOL_OVERTIME') && ($user->monthOvertimes()->count()<1));
        });

        Gate::define('receiveChange_noSubmit-overtime', function($user){
            return($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OVERTIME']));

        });

        Gate::define('show-download-overtime', function($user,$overtime){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OVERTIME']))
                return true;

            if($user->hasRole('ROLE_SCHOOL_OVERTIME'))
            {
                if($user->id == $overtime->user_id)
                    return true;
                else
                    return false;
            }

            return false;      // Οποιοδήποτε άλλο ρόλο

        });

        Gate::define('edit-delete-overtime', function($user,$overtime){

            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OVERTIME']))
                return true;

            if($user->hasRole('ROLE_SCHOOL_OVERTIME'))
            {
                if(($user->id == $overtime->user_id) && ($overtime->isNotReceived()))
                    return true;

                else
                    return false;
            }

            return false;
        });

        //////////////////////////////////// Metathesis /////////////////////////////////////////////////////////////

        Gate::define('create-metathesi', function ($user) {
            
            //return ( ($user->hasRole('ROLE_SCHOOL_LICENCE')) && $user->licences->count() < 1 );

            return ($user->hasRole('ROLE_SCHOOL_METATHESI'));
        }); 


        Gate::define('receiveChange_noSubmit-metathesi', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_METATHESI']));
        }); 

        
        Gate::define('show-download-metathesi', function ($user,$metathesi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_METATHESI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_METATHESI')) 
            {
                if ($user->id == $metathesi->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-metathesi', function ($user,$metathesi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_METATHESI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_METATHESI')) 
            {
                if (($user->id == $metathesi->user_id) && ($metathesi->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

 //////////////////////////////////// Organikis /////////////////////////////////////////////////////////////

        Gate::define('create-organiki', function ($user) {
            
            
            return ($user->hasRole('ROLE_SCHOOL_ORGANIKI'));
        }); 


        Gate::define('receiveChange_noSubmit-organiki', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']));
        }); 

        
        Gate::define('show-download-organiki', function ($user,$organiki) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_ORGANIKI')) 
            {
                if ($user->id == $organiki->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-organiki', function ($user,$organiki) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_ORGANIKI')) 
            {
                if (($user->id == $organiki->user_id) && ($organiki->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

        //////////////////////////////////// Apospasis /////////////////////////////////////////////////////////////

        Gate::define('create-apospasi', function ($user) {
            
            
            return ($user->hasRole('ROLE_SCHOOL_APOSPASI'));
        }); 


        Gate::define('receiveChange_noSubmit-apospasi', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_APOSPASI']));
        }); 

        
        Gate::define('show-download-apospasi', function ($user,$apospasi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_APOSPASI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_APOSPASI')) 
            {
                if ($user->id == $apospasi->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-apospasi', function ($user,$apospasi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_APOSPASI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_APOSPASI')) 
            {
                if (($user->id == $apospasi->user_id) && ($apospasi->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

         //////////////////////////////////// Enisxitikis /////////////////////////////////////////////////////////////

         Gate::define('create-enisxitiki', function ($user) {
            return (($user->hasRole('ROLE_SCHOOL_ENISXITIKI')) && ($user->monthEnisxitikis()->count()<1));
        }); 


        Gate::define('receiveChange_noSubmit-enisxitiki', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ENISXITIKI']));
        }); 

        
        Gate::define('show-download-enisxitiki', function ($user,$enisxitiki) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ENISXITIKI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_ENISXITIKI')) 
            {
                if ($user->id == $enisxitiki->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-enisxitiki', function ($user,$enisxitiki) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ENISXITIKI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_ENISXITIKI')) 
            {
                if (($user->id == $enisxitiki->user_id) && ($enisxitiki->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

        //////////////////////////////////// Dilosis /////////////////////////////////////////////////////////////

        Gate::define('create-dilosi', function ($user) {
            
            
            return ($user->hasRole('ROLE_SCHOOL_DILOSI'));
        }); 


        Gate::define('receiveChange_noSubmit-dilosi', function ($user) {
            return ($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DILOSI']));
        }); 

        
        Gate::define('show-download-dilosi', function ($user,$dilosi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DILOSI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_DILOSI')) 
            {
                if ($user->id == $dilosi->user_id)
                    return true;
                else
                    return false;
            }   

            return false;           // Οποιοδήποτε άλλο ρόλο

        }); 


        Gate::define('edit-delete-dilosi', function ($user,$dilosi) {
           
            if($user->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DILOSI']))
                return true;
              
            if($user->hasRole('ROLE_SCHOOL_DILOSI')) 
            {
                if (($user->id == $dilosi->user_id) && ($dilosi->isNotReceived()))
                    return true;
                else
                    return false;
            }   

            return false;           

        }); 

    }	
}
