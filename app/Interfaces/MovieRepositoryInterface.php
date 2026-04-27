<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function getAllMovies(int $perPage = 6, ?string $search = null);

    public function getMovieById(string $id);

    public function getAllCategories();

    public function createMovie(array $data);

    public function updateMovie(string $id, array $data);

    public function deleteMovie(string $id): bool;

    public function getMoviesForDataTable(int $perPage = 10);
}
