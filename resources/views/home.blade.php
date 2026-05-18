@extends('layouts.app')

@section('title')
  Αρχική σελίδα εφαρμογής
@endsection


@section('content')
                   
    Έχετε συνδεθεί στην εφαρμογή με τα παρακάτω στοιχεία:<br><br>
    <div class ="alert alert-success">
        Όνομα χρήστη: {{Auth::user()->name}}<br>
		id χρήστη: {{Auth::user()->id}}<br>
        e-mail: {{Auth::user()->email}} <br>  
		

  <!--      <br><br>Ρόλοι χρήστη:<br>

        @foreach (Auth::user()->roles as $role)      
  				
  		    {{$role->name}} <br>
  		
  	@endforeach -->

    </div>


	<div class="alert alert-danger">
		<h4>
		Για να καλύτερη εμφάνιση της εφαρμογής, ρυθμίστε το zoom της οθόνης πατώντας ταυτόχρονα τα πλήκτρα: <br>
		
		Ctrl και - (μείον) για μείωση <br>
		Ctrl και + (συν)   για αύξηση <br>
		Ctrl και 0 (μηδέν) για επαναφορά σε κανονικό μέγεθος <br>
		
	
		</h4>
	</div>

       

   @if((Auth::user()->roles->count() >2) && (!Auth::user()->hasRole('ROLE_SCHOOL'))|| Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_EDITOR']))         


       <!-- Modal -->
          <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">
            
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Δ.Δ.Ε Καστοριάς - Ηλεκτρονική υποβολή στοιχείων</h4>
                </div>
                <div class="modal-body">
                 
                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_NEED']))
                      @if($needs->count() > 0)               
                        <font color="red">Προγραμματισμός μεταφοράς - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$needs->count()}}</span> <br>
                      @else
                        Προγραμματισμός μεταφοράς - Ελέγχθηκαν  <br> 
                      @endif  
                   @endif    
                                      
      
                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MOTION']))
                      @if($motions->count() > 0)               
                        <font color="red">Ημερολόγιο κίνησης - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$motions->count()}}</span> <br>
                      @else
                        Ημερολόγιο κίνησης - Ελέγχθηκαν  <br> 
                      @endif  
                   @endif
                   
                   
                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OUTSIDE']))
                      @if($outsides->count() > 0)               
                        <font color="red">Μεταφορά εκτός Χωροταξικής - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$outsides->count()}}</span> <br>
                      @else
                        Μεταφορά εκτός Χωροταξικής - Ελέγχθηκαν  <br> 
                      @endif  
                   @endif   


                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_LICENCE']))

                      @if($licences->count() > 0)               
                         <font color="red">Άδειες μόνιμων εκπαιδευτικών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$licences->count()}}</span> <br>
                      @else
                        Άδειες μόνιμων εκπαιδευτικών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif    

                  
                  @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_MANAGER']))

                      @if($managers->count() > 0)               
                         <font color="red">Άδειες Διευθυντών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$managers->count()}}</span> <br>
                      @else
                        Άδειες  Διευθυντών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif    



                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_STRIKE']))

                      @if($strikes->count() > 0)               
                         <font color="red">Απεργίες - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$strikes->count()}}</span> <br>
                      @else
                        Απεργίες - Ελέγχθηκαν <br>   
                      @endif  
                   @endif  



                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_TRANSFORM']))

                      @if($transforms->count() > 0)               
                         <font color="red">Οδοιπορικά Μονίμων και Αναπληρωτών Τ.Π. - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$transforms->count()}}</span> <br>
                      @else
                        Οδοιπορικά Μονίμων και Αναπληρωτών Τ.Π. - Ελέγχθηκαν <br>   
                      @endif  
                   @endif 

                   
                  <!-- @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DEPUTY']))

                      @if($deputyTransforms->count() > 0)               
                         <font color="red">Οδοιπορικά Αναπληρωτών Τ.Π. - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$deputyTransforms->count()}}</span> <br>
                      @else
                        Οδοιπορικά Αναπληρωτών Τ.Π. - Ελέγχθηκαν <br>   
                      @endif  
                   @endif--> 

                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_OVERTIME']))

                      @if($overtimes->count() > 0)               
                        <font color="red">Υπερωρίες Εκπαιδευτικών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$overtimes->count()}}</span> <br>
                      @else
                        Υπερωρίες Εκπαιδευτικών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif

                    @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_METATHESI']))

                      @if($metathesis->count() > 0)               
                         <font color="red">Κενά για τις μεταθέσεις των μόνιμων εκπαιδευτικών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$metathesis->count()}}</span> <br>
                      @else
                        Κενά για τις μεταθέσεις των μόνιμων εκπαιδευτικών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif 

                     @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ORGANIKI']))

                      @if($organikis->count() > 0)               
                         <font color="red">Κενά για τις οργανικές των εκπαιδευτικών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$organikis->count()}}</span> <br>
                      @else
                        Κενά για τις οργανικές των εκπαιδευτικών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif 

                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_APOSPASI']))

                      @if($apospasis->count() > 0)               
                         <font color="red">Κενά για τις αποσπάσεις των εκπαιδευτικών - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$apospasis->count()}}</span> <br>
                      @else
                        Κενά για τις αποσπάσεις των εκπαιδευτικών - Ελέγχθηκαν <br>   
                      @endif  
                   @endif
                   
                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_ENISXITIKI']))

                      @if($enisxitikis->count() > 0)               
                         <font color="red">Παρουσιολόγια Μαθητών Ενισχυτικής Διδασκαλίας - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$enisxitikis->count()}}</span> <br>
                      @else
                        Παρουσιολόγια Μαθητών Ενισχυτικής Διδασκαλίας - Ελέγχθηκαν <br>   
                      @endif  
                   @endif

                   @if(Auth::user()->hasAnyRole(['ROLE_ADMIN','ROLE_DPE_WORKER_DILOSI']))

                      @if($dilosis->count() > 0)               
                         <font color="red">Δηλώσεις Γονέων Ενισχυτικής Διδασκαλίας - Δεν ελέγχθηκαν:</font>  <span class="badge">{{$dilosis->count()}}</span> <br>
                      @else
                        Δηλώσεις Γονέων Ενισχυτικής Διδασκαλίας - Ελέγχθηκαν <br>   
                      @endif  
                   @endif

   
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary" data-dismiss="modal">Κλείσιμο</button>
                </div>
              </div>
              
            </div>
          </div>


       

          <script type="text/javascript">
              $(window).on('load',function(){
                  $('#myModal').modal('show');
              });
          </script>
       
      
    @endif

@endsection
