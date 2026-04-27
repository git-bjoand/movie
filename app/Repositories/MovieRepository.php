<?php

namespace App\Repositories;

use App\Interfaces\MovieRepositoryInterface;
use App\Models\Category;
use App\Models\Movie;

class MovieRepository implements MovieRepositoryInterface
{
    public function getAllMovies(int $perPage = 6, ?string $search = null)
    {
        $query = Movie::with('category')->latest();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('sinopsis', 'like', '%' . $search . '%');
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getMovieById(string $id)
    {
        return Movie::with('category')->findOrFail($id);
    }

    public function getAllCategories()
    {
        return Category::all();
    }

    public function createMovie(array $data)
    {
        return Movie::create($data);
    }

    public function updateMovie(string $id, array $data)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($data);

        return $movie;
    }

    public function deleteMovie(string $id): bool
    {
        $movie = Movie::findOrFail($id);

        return $movie->delete();
    }

    public function getMoviesForDataTable(int $perPage = 10)
    {
        return Movie::with('category')->latest()->paginate($perPage);
    }
}
