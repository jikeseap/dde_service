<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    public function roles()
    {
        return $this->belongsToMany('App\Role');
    }

    public function hasRole($roleName)
    {
        foreach ($this->roles as $role) {

            if ($role->name == $roleName)
                return true;
        }

        return false;
    }


    public function hasAnyRole($roleNames)
    {
      if(is_array($roleNames))
        {
          foreach ($roleNames  as $role) 
          {
            if($this->hasRole($role))
              return true;                     
          }            
        }    
      
      else 
        {
          if($this->hasRole($roleNames))
            return true;
        }               

        return false;          

    }
 


  public function strikes()
  {
     return $this->hasMany('App\Strike');
  }

  public function motions()
  {
     return $this->hasMany('App\Motion');
  }


 public function monthMotions()
  {
     

    $settings = Setting::find(1);

   //  return $this->hasMany('App\Motion')->where('month',config('settings.current_motion_month'));

    return $this->hasMany('App\Motion')->where('month',$settings->current_motion_month);

  }
  

 public function needs()
  {
     return $this->hasMany('App\Need');
  }

   public function outsides()
  {
     return $this->hasMany('App\Outside');
  }

 
 public function licences()
  {
     return $this->hasMany('App\Licence');
  }


public function managers()
  {
     return $this->hasMany('App\Manager');
  }

  public function transforms()
  {
     return $this->hasMany('App\Transform');
  }

  public function monthTransforms()
  {
     

    $settings = Setting::find(1);

   //  return $this->hasMany('App\Motion')->where('month',config('settings.current_motion_month'));

    return $this->hasMany('App\Transform')->where('month',$settings->current_transform_month);

  }

  public function deputyTransforms()
  {
     return $this->hasMany('App\DeputyTransform');
  }

  public function monthdeputyTransforms()
  {
     

    $settings = Setting::find(1);

   //  return $this->hasMany('App\Motion')->where('month',config('settings.current_motion_month'));

    return $this->hasMany('App\DeputyTransform')->where('month',$settings->current_deputyTransform_month);

  }

  public function overtime()
  {
     return $this->hasMany('App\Overtime');

    
  }

  public function monthOvertimes()
  {
     

    $settings = Setting::find(1);

   //  return $this->hasMany('App\Motion')->where('month',config('settings.current_motion_month'));

    return $this->hasMany('App\Overtime')->where('month',$settings->current_overtime_month);

  }

     public function metathesis()
  {
     return $this->hasMany('App\Metathesi');
  }

   public function organikis()
  {
     return $this->hasMany('App\Organiki');
  }

    public function apospasis()
  {
     return $this->hasMany('App\Apospasi');
  }

     public function enisxitikis()
  {
     return $this->hasMany('App\Enisxitiki');
  }

   public function monthEnisxitikis()
  {
     

    $settings = Setting::find(1);

   return $this->hasMany('App\Enisxitiki')->where('month',$settings->current_enisxitiki_month);

  }

      public function dilosis()
  {
     return $this->hasMany('App\Dilosi');
  }
  
}