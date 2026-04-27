<?php

namespace App\Services;

use App\Interfaces\MovieRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MovieService
{
    public function __construct(
        private MovieRepositoryInterface $movieRepository
    ) {}

    public function getHomepageMovies(?string $search = null)
    {
        return $this->movieRepository->getAllMovies(6, $search);
    }

    public function getMovieDetail(string $id)
    {
        return $this->movieRepository->getMovieById($id);
    }

    public function getCreateFormData()
    {
        return $this->movieRepository->getAllCategories();
    }

    public function getEditFormData(string $id): array
    {
        return [
            'movie' => $this->movieRepository->getMovieById($id),
            'categories' => $this->movieRepository->getAllCategories(),
        ];
    }

    public function getMoviesForDataTable()
    {
        return $this->movieRepository->getMoviesForDataTable(10);
    }

    public function storeMovie(array $data, ?UploadedFile $cover = null)
    {
        if ($cover) {
            $data['foto_sampul'] = $this->uploadCover($cover);
        }

        return $this->movieRepository->createMovie($data);
    }

    public function updateMovie(string $id, array $data, ?UploadedFile $cover = null)
    {
        $movie = $this->movieRepository->getMovieById($id);

        if ($cover) {
            $this->deleteCover($movie->foto_sampul);
            $data['foto_sampul'] = $this->uploadCover($cover);
        }

        return $this->movieRepository->updateMovie($id, $data);
    }

    public function deleteMovie(string $id): bool
    {
        $movie = $this->movieRepository->getMovieById($id);
        $this->deleteCover($movie->foto_sampul);

        return $this->movieRepository->deleteMovie($id);
    }

    private function uploadCover(UploadedFile $cover): string
    {
        $fileName = Str::uuid()->toString() . '.' . $cover->getClientOriginalExtension();
        $cover->move(public_path('images'), $fileName);

        return $fileName;
    }

    private function deleteCover(?string $fileName): void
    {
        if ($fileName && File::exists(public_path('images/' . $fileName))) {
            File::delete(public_path('images/' . $fileName));
        }
    }
}
