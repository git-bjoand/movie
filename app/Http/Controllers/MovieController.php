<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieRequest;
use App\Services\MovieService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function __construct(
        private MovieService $movieService
    ) {}

    public function index(Request $request)
    {
        $movies = $this->movieService->getHomepageMovies($request->search);

        return view('homepage', compact('movies'));
    }

    public function detail(string $id)
    {
        $movie = $this->movieService->getMovieDetail($id);

        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = $this->movieService->getCreateFormData();

        return view('input', compact('categories'));
    }

    public function store(StoreMovieRequest $request)
    {
        $this->movieService->storeMovie(
            $request->validated(),
            $request->file('foto_sampul')
        );

        return redirect('/')->with('success', 'Film berhasil ditambahkan.');
    }

    public function data()
    {
        $movies = $this->movieService->getMoviesForDataTable();

        return view('data-movies', compact('movies'));
    }

    public function form_edit(string $id)
    {
        $data = $this->movieService->getEditFormData($id);

        return view('form-edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'sinopsis' => 'required|string',
            'tahun' => 'required|integer',
            'pemain' => 'required|string',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $this->movieService->updateMovie(
            $id,
            $validated,
            $request->file('foto_sampul')
        );

        return redirect('/movies/data')->with('success', 'Data berhasil diperbarui');
    }

    public function delete(string $id)
    {
        $this->movieService->deleteMovie($id);

        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }
}
