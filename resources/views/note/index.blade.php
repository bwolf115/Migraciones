@extends('layouts.app')
@section('content')

    <h1>Lista de notas</h1>

<!--     <ul>
        @foreach ($notes as $note)
            <li>{{ $note->title}}</li>
            <li>{{ $note->description}}</li>
        @endforeach
    </ul> -->
    <div class="container">
         <a href="{{ route('notes.create') }}" class="btn btn-primary mb-3">Create new note</a>
        <div class="row g-2"> 

            @foreach ($notes as $note)
            <div class="col-lg-3">
                <div class="card"> 

                    <div class="card-body">
                        <h4 class="card-title">{{ $note->title }}</h4>
                        <p class="card-text">{{ $note->description }}</p>
                        <p class="card-text"> <a href="#">EDIT</a> </p>
                        <p class="card-text"> <a href="#">DELETE</a> </p>
                    </div>
                    <div class="card-footer text-muted">
                        Autor: {{ $note->author }}
                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>
@endsection