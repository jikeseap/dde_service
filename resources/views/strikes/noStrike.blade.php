@extends('layouts.app')


@section('title')
     Απεργίες - Ποσοστό %
@endsection


@section('content')
    

   Δεν υπάρχει απεργία στις {{date('d-m-Y', strtotime($date))}}
    <hr>


    <a href ="{{action('StrikeController@index')}}"  class="btn btn-success">Επιστροφή</a>  
	
@endsection
