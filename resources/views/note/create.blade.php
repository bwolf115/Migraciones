@extends('layouts.app')
@section('content')
    <h1> Formulario </h1>
     <a href="{{ route('notes.index') }}" class="btn btn-primary mb-3">Back</a>
     <form method = "POST" action = "{{ route('notes.store') }}">
        @csrf

        <label>title</label>
        <input type="text" name="title" class="form-control">

        <label>description</label>
        <textarea name="description" class="form-control"></textarea>

        <label>done</label>
        <select name="done" class="form-control">
            <option value="0">False</option>
            <option value="1">True</option>
        </select>

        <label>author</label>
        <input type="text" name="author" class="form-control"/>

        <input type="submit" value="Create" class="btn btn-success mt-3"/>

     </form>
@endsection