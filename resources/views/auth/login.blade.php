@extends('layouts.app')

@section('title')

Σύνδεση στην εφαρμογή
@endsection


@section('content')

    <div class="alert alert-success text-center">
        Πληκτρολογείστε το e-mail της Σχολικής Μονάδας και τον κωδικό πρόσβασης (password) που σας έχει δoθεί από την Δ.Δ.Ε Καστοριάς. 
    </div>

    <form class="form-horizontal" method="POST" action="{{ route('login') }}">
        {{ csrf_field() }}

        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
            <label for="email" class="col-md-4 control-label">e-mail:</label>

            <div class="col-md-6">
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
            <label for="password" class="col-md-4 control-label">password:</label>

            <div class="col-md-6">
                <input id="password" type="password" class="form-control" name="password" required>

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
            <div class="col-md-8 col-md-offset-4">
                <button type="submit" class="btn btn-primary">
                    Σύνδεση
                </button>

                
            </div>
        </div>
    </form>
               
@endsection
