@extends('layouts.app')

@section('title')
  Αρχική σελίδα εφαρμογής
@endsection


@section('content')
                   
 
  <div class ="alert alert-danger">
      ΛΑΘΟΣ  - Ελέγξτε τα παρακάτω: <hr>
     

    <ul>

      <li>Όσοι είναι σε άδεια δεν μπορεί να είναι περισσότεροι από όσους υπηρετούν </li>
      <li>Όσοι απεργούν δεν μπορεί να είναι περισσότεροι από όσους βρίσκονται στο σχολείο (Υπηρετούν - Σε άδεια)</li>
      <li>Συμπληρώσετε τα ονοματεπώνυμα των απεργών αν έχετε απεργούντες</li>
  	</ul>

      <hr><a  href ="{{action('StrikeController@index')}}" class ="btn btn-primary" >Επιστροφή</a>
  </div>

                
@endsection
