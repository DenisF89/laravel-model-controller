<?php

namespace App\Http\Controllers\Guest;

use App\Models\Movie;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        //$movies= Movie::all();                     //  recupero tutti i film dal database

        $search = $request->search;                  // recupero il valore del campo di ricerca dalla richiesta

        $movies = Movie::where('title', 'LIKE', "%$search%")        //query
            ->orWhere('original_title', 'LIKE', "%$search%")        //orWhere aggiunge OR alla query
            ->orWhere('nationality', 'LIKE', "%$search%")
            ->orWhere('date', 'LIKE', "%$search%")
            ->get();                                                //eseguo query e recupero risultati da database

            //dd($movies);
            return view('home', compact("movies"));
    }

}
