@extends('default')

@section('contenu')

    @if ($errors->any())
        <ul style="color:red" >
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/registre" method="POST">
        @csrf
        <label for="name">Name</label>
        <input type="text" name='name'><br>
        <label for="email">Email</label>
        <input type="text" name='email'><br>
        <label for="password">Password</label>
        <input type="text" name='password'><br>
        <label for="password">Confirm Password</label>
        <input type="text" name='password_confirmation'><br>
        <input type="submit" value="Enregistrer">
    </form>
    <a href="/login_formulaire"><button>Login</button></a>
@endsection
