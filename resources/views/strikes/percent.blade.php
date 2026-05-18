@extends('layouts.app')


@section('title')
     Απεργίες - Ποσοστό %
@endsection


@section('content')
    

    <strong>Απεργία {{date('d-m-Y', strtotime($date))}}</strong> (Στον υπολογισμό των παρακάτω τιμών δεν λαμβάνονται υπ όψιν σχολικές μονάδες που δεν υπέβαλαν στοιχεία) 

    <hr>
    
    Δύναμη: {{$workers + $offworkers}} <br>  
    Σε άδεια: {{$offworkers}}  <br>
    Εργαζόμενοι: {{$workers}} <br>
    Απεργοί: {{$strikers}} <br>
    Ποσοστό απεργούντων: {{ substr($percent,0,6)}} %
    <hr>


     <a href ="{{action('StrikeController@index')}}"  class="btn btn-primary">Επιστροφή</a>  

@endsection
