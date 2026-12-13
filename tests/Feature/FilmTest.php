<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FilmTest extends TestCase
{
    private string $initialFilmsJson;

    protected function setUp(): void
    {
        parent::setUp();

        $this->initialFilmsJson = json_encode([
            [
                'name' => 'Arrival',
                'year' => 2016,
                'genre' => 'Ciencia Ficción',
                'country' => 'Estados Unidos',
                'duration' => '116',
                'img_url' => 'https://pics.filmaffinity.com/La_llegada-686966912-large.jpg',
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        Storage::fake('local');
        Storage::disk('local')->put('/public/films.json', $this->initialFilmsJson);
    }

    public function test_film_is_added_correctly()
    {
        $response = $this->post(route('film'), [
            'name' => 'Interstellar',
            'year' => 2014,
            'genre' => 'Ciencia Ficción',
            'country' => 'Estados Unidos',
            'duration' => '169',
            'img_url' => 'https://pics.filmaffinity.com/Interstellar-366875261-large.jpg',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Interstellar');
        $response->assertSee('Arrival');

        $films = Storage::disk('local')->json('/public/films.json');
        $this->assertCount(2, $films);
    }

    public function test_invalid_url_redirects_to_welcome_with_error()
    {
        $response = $this->post(route('film'), [
            'name' => 'Pelicula Mala URL',
            'year' => 2020,
            'genre' => 'Drama',
            'country' => 'España',
            'duration' => '100',
            'img_url' => 'url-no-valida',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('error');
    }

    public function test_duplicate_film_redirects_to_welcome_with_error()
    {
        $response = $this->post(route('film'), [
            'name' => 'Arrival',
            'year' => 2016,
            'genre' => 'Ciencia Ficción',
            'country' => 'Estados Unidos',
            'duration' => '116',
            'img_url' => 'https://pics.filmaffinity.com/La_llegada-686966912-large.jpg',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('error');
    }

    public function test_header_and_footer_are_included_in_all_pages()
    {
        foreach (['/', '/filmout/filmsByYear', '/filmout/countFilms'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('CABECERA DE LA WEB (MASTER)');
            $response->assertSee('PIE DE PAGINA (MASTER)');
        }
    }
}
