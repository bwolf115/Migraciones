<?php

namespace App\Http\Controllers;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('note.index', ["notes" => $notes]);
       /*  $notes = Note::where('done','==', '0')->get();
        return view('note.index', ["notes" => $notes]); */
    }

    public function store(Request $request)
    {
        Note::create([
            "title" => $request->title,
            "description" => $request->description,
            "done" => $request->done,
            "author" => $request->author
        ]);
        return redirect()->route('notes.index');
    }
    
    public function create()
    {
        return view('note.create');
        /* $note = new Note();
        $note->title = "Titulo 5";
        $note->description = "Descripción de la nota 5";
        $note->done = 0;
        $note->author = "Autor 5";
        $note->save(); */
        
        /* Note::create([
            "title" => "Titulo 6",
            "description" => "Descripción de la nota 6",
            "done" => 0,
            "author" => "Autor 6"
        ]); */

        /* return redirect()->route('notes.index'); */
    }
}