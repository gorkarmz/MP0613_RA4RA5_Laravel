<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {        
        $old_films = [];
        if (is_null($year))
        $year = 2000;
    
        $title = "Listado de Pelis Antiguas (Antes de $year)";    
        $films = FilmController::readFilms();

        foreach ($films as $film) {
        //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * List films filtered by year
     * If year is not informed, all films are returned
     */
    public function listFilmsByYear($year = null)
    {
        $films = FilmController::readFilms();

        if (is_null($year)) {
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
        }

        $films_filtered = [];
        $title = "Listado de todas las pelis filtrado x año";

        foreach ($films as $film) {
            if ($film['year'] == $year) {
                $films_filtered[] = $film;
            }
        }

        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    /**
     * List films filtered by genre
     * If genre is not informed, all films are returned
     */
    public function listFilmsByGenre($genre = null)
    {
        $films = FilmController::readFilms();

        if (is_null($genre)) {
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
        }

        $films_filtered = [];
        $title = "Listado de todas las pelis filtrado x categoria";

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre)) {
                $films_filtered[] = $film;
            }
        }

        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

     public function sortFilms()                                                                                                           
        {                                                                                                                                     
            $films = FilmController::readFilms();                                                                                             
                                                                                                                                              
            // Ordenamos de mayor (más nuevo) a menor (más antiguo)                                                                           
            usort($films, function ($a, $b) {                                                                                                 
                return $b['year'] <=> $a['year'];                                                                                             
            });                                                                                                                               
                                                                                                                                              
            $title = "Listado de Pelis ordenadas por año (Nuevas a Antiguas)";                                                                
                                                                                                                                              
            return view('films.list', ["films" => $films, "title" => $title]);                                                                
        }

   
    public function countFilms()
    {
        $films = FilmController::readFilms();
        $total = count($films);
        $title = "Total de Películas";

        return view('counter', ["total" => $total, "title" => $title]);
    }
}

