@extends('layouts.app')

@section('title')
  Αρχική σελίδα εφαρμογής
@endsection


@section('content')
                   
 
  <div class ="alert alert-danger">
      ΛΑΘΟΣ! - Υπάρχει ήδη απεργία για την ίδια ημερομηνία. <hr>
      <a  href ="{{action('StrikeController@index')}}" class ="btn btn-primary" >Επιστροφή</a>
  </div>

                
@endsection
