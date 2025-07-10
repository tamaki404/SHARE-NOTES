<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notes; 
class NotesController extends Controller
{
    public function addNotes(Request $request){
        $incomingFields = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required'
        ]);

        Notes::create($incomingFields);
        return redirect('/');

    }

           
    
    
}
