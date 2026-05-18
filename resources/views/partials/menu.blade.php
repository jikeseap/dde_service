<div class="container-fluid">
    <div class="row">
        

        @auth
        <div class="col-md-2">
            <div class="panel panel-primary">
                <div class="panel-heading text-center"> 
                    @if (Auth::user()->hasRole('ROLE_ADMIN'))
                        Διαχείριση<br>
                    @endif 
                    Επιλογές                    

                </div>

                <div class="panel-body" style="overflow:auto">         
                  
                                                     
                    <div class="btn-group-vertical btn-block btn" style="overflow:auto">
                    
                        
                   
                         @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_METAFORA']))
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#metafora" style="white-space:normal;"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Μεταφορά μαθητών</button>
                            <div id="metafora" class="collapse">
                                
                                @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_NEED','ROLE_DPE_WORKER_NEED']))
                                    <a href="{{action('NeedController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Προγραμματισμός<br> μεταφοράς</a> <br>
                                @endif
                                
                                @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_MOTION','ROLE_DPE_WORKER_MOTION']))
                                    <a href="{{action('MotionController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Ημερολόγια<br>κίνησης</a><br>
                                @endif  
                                
                                  @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_OUTSIDE','ROLE_DPE_WORKER_OUTSIDE']))
                                    <a href="{{action('OutsideController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Μεταφορά Μαθητών <br>Εκτός Χωροταξικής </a> <br>
                                @endif

                            </div>

                        @endif
                                          
                       

                        @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_LICENCE','ROLE_DPE_WORKER_LICENCE','ROLE_SCHOOL_MANAGER','ROLE_DPE_WORKER_MANAGER']))
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#adeies"><i class="fa fa-arrow-down" aria-hidden="true"></i> Άδειες</button>
                            <div id="adeies" class="collapse">
                           
                                @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_LICENCE','ROLE_DPE_WORKER_LICENCE']))
                                   <a href="{{action('LicenceController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Μόνιμων εκπαιδευτικών</a> <br>  
                                @endif 
                    
                                @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_MANAGER','ROLE_DPE_WORKER_MANAGER']))
                                   <a href="{{action('ManagerController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Διευθυντών</a>   <br>
                                @endif 

                            </div>
                        @endif 
                                            

                       

                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_TRANSFORM', 'ROLE_DPE_WORKER_TRANSFORM','ROLE_SCHOOL_DEPUTY','ROLE_DPE_WORKER_DEPUTY','ROLE_SCHOOL_DEPUTY_PROGRAM','ROLE_DPE_WORKER_DEPUTY_PROGRAM']))
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#transforms"><i class="fa fa-arrow-down" aria-hidden="true"></i> Οδοιπορικά</button>
                            <div id="transforms" class="collapse">

                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_TRANSFORM','ROLE_DPE_WORKER_TRANSFORM']))
                            <a href="{{action('TransformController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Εκπαιδευτικών (Μονίμων και Αναπληρωτών Τ.Π.)</a> <br>
                            @endif

                           <!-- @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_DEPUTY','ROLE_DPE_WORKER_DEPUTY']))
                            <a href="{{action('DeputyTransformController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Αναπληρωτών Τακτικού</a> <br>
                            @endif-->

                            <!--@if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_DEPUTY_PROGRAM','ROLE_DPE_WORKER_DEPUTY_PROGRAM']))
                            <a href="{{action('LicenceController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Αναπληρωτών Προγραμμάτων</a> <br>
                            @endif-->

                            </div>
                        @endif

                           @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_METATHESI', 'ROLE_DPE_WORKER_METATHESI', 'ROLE_SCHOOL_ORGANIKI', 'ROLE_DPE_WORKER_ORGANIKI']))
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#metathesis"><i class="fa fa-arrow-down" aria-hidden="true"></i> Αποτύπωση Λειτουργίας Σ.Μ.</button>
                            <div id="metathesis" class="collapse">

                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_METATHESI','ROLE_DPE_WORKER_METATHESI']))
                            <a href="{{action('MetathesiController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Κενά για μεταθέσεις</a> <br>
                            @endif

                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_ORGANIKI','ROLE_DPE_WORKER_ORGANIKI']))
                            <a href="{{action('OrganikiController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Οργανικές Θέσεις</a> <br>
                            @endif

                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_APOSPASI','ROLE_DPE_WORKER_APOSPASI']))
                            <a href="{{action('ApospasiController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Λειτουργικά κενά για τις αποσπάσεις</a> <br>
                            @endif
                            </div>
                        @endif

                        @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_ENISXITIKI', 'ROLE_DPE_WORKER_ENISXITIKI', 'ROLE_SCHOOL_DILOSI', 'ROLE_DPE_WORKER_DILOSI']))
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#enisxitikis"><i class="fa fa-arrow-down" aria-hidden="true"></i> Ενισχυτική Διδασκαλία</button>
                            <div id="enisxitikis" class="collapse">
                            
                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_DILOSI','ROLE_DPE_WORKER_DILOSI']))
                            <a href="{{action('DilosiController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Δηλώσεις Γονέων</a> <br>
                            @endif

                            @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_ENISXITIKI','ROLE_DPE_WORKER_ENISXITIKI']))
                            <a href="{{action('EnisxitikiController@index')}}" class ="btn btn-link btn-sm" style="white-space:normal;">Παρουσιολόγια Μαθητών</a> <br>
                            @endif
                            </div>
                        @endif


                      						
                        @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_STRIKE','ROLE_DPE_WORKER_STRIKE']))
                          <a href="{{action('StrikeController@index')}}" class ="btn btn-primary btn-sm" style="white-space:normal;">Απεργίες</a>   
                        @endif

                        @if (Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_SCHOOL_OVERTIME','ROLE_DPE_WORKER_OVERTIME']))
                          <a href="{{action('OvertimeController@index')}}" class ="btn btn-primary btn-sm" style="white-space:normal;">Υπερωρίες</a>   
                        @endif

					</div>	
						
                    <div class="btn-group-vertical btn-block">

						
                       
                        @if (Auth::user()->hasRole('ROLE_ADMIN'))                            
                            <a href="{{action('UserController@index')}}" class ="btn btn-danger btn-sm" style="white-space:normal;">Χρήστες</a> 
                            <a href="{{action('RoleController@index')}}" class ="btn btn-danger btn-sm" style="white-space:normal;">Ρόλοι</a> 
							<a href="{{action('UserController@usersroles')}}" class ="btn btn-danger btn-sm" style="white-space:normal;">Ανάθεση Ρόλων</a>  
												
                        @endif
               
                        <a href="{{action('ProfileController@edit')}}" class ="btn btn-danger btn-block btn-sm" style="white-space:normal;">Ο λογαριασμός μου </a>

                        <a href="{{ route('logout') }}" class = "btn btn-danger btn-block btn-sm" style="white-space:normal;"
                         onclick="event.preventDefault();
                         document.getElementById('logout-form').submit();">
                         Αποσύνδεση
                      </a>
                    </div>  

                </div>
            </div>
        </div>

        
         <div class="col-md-10">
            <div class="panel panel-primary">
                <div class="panel-heading">@yield('title')</div>

                <div class="panel-body" style="overflow:auto">
                    @yield('content')
                </div>
            </div>
        </div>


        @else
         <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-primary">
                <div class="panel-heading">@yield('title')</div>

                <div class="panel-body">
                    @yield('content')
                </div>
            </div>
        </div>

        @endauth

    </div>
</div>