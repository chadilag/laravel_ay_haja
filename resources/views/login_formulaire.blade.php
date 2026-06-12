@extends('default')

@section('contenu')
    <form action="/login" method="POST" >
        @csrf
        <label for="email">Email</label>
        <input type="email" name='email'><br>
        <label for="email">Password</label>
        <input type="password" name='password'><br>
        <input type="submit" value='enregistrer'>
    </form>
@endsection