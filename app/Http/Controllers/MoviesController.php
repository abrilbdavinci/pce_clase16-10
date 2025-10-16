<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MoviesController extends Controller
{
    public function index()
    {
        $allMovies = Movie::all();


        return view('movies.index', [
            'movies' => $allMovies
        ]);
    }

    public function view(int $id)
    {
        $movie = Movie::findOrFail($id);

        return view('movies.view',[
            'movie' => $movie
        ]);
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {

        $request->validate([
             'title' => ['required','min:2'],
             'price' => 'required|numeric',
             'release_date' => 'required'
        ],[
            'title.required' => 'El título debe tener un valor',
            'title.min' => 'El título debe tener al menos :min caracteres',
            'price.required' => 'El precio debe tener un valor',
            'price.numeric' => 'El precio debe ser un valor numerico',
            'release_date.required' => 'la fecha debe tener un valor'
        ]);

        $input = $request->all();

        Movie::create($input);

        return redirect()
            ->route('movies.index')
            ->with('feedback.message', 'La película <b>'. e($input['title']) .'</b> se publicó exitosamente');

    }

    public function delete (int $id)
    {
        return view('movies.delete', [
            'movie' => Movie::findOrFail($id),
        ]);
    }

    public function destroy(int $id)
    {
        $movie = Movie::find($id);
        $movie->delete($id);

        return redirect()
            ->route('movies.index')
            ->with('feedback.message', 'La película <b>'. e($movie->title) .'</b> se eliminó exitosamente');

    }

    public function edit(int $id)
    {
        return view('movies.edit', [
            'movie' => Movie::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id)
    {

        $request->validate([
             'title' => ['required','min:2'],
             'price' => 'required|numeric',
             'release_date' => 'required'
        ],[
            'title.required' => 'El título debe tener un valor',
            'title.min' => 'El título debe tener al menos :min caracteres',
            'price.required' => 'El precio debe tener un valor',
            'price.numeric' => 'El precio debe ser un valor numerico',
            'release_date.required' => 'la fecha debe tener un valor'
        ]);

        $movie = Movie::findOrFail($id);

        $movie->update($request->all());

        return redirect()
            ->route('movies.index')
            ->with('feedback.message', 'La película <b>'. e($movie->title) .'</b> se actualizó exitosamente');

    }
}
