<?php

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, LazilyRefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('returns not found when the requested category does not exist', function () {
    $this->get(route('categorias.edit', 1))
        ->assertNotFound();
});

it('updates a category with a valid state', function () {
    $categoria = Categoria::create([
        'nombre' => 'Ficción',
        'descripcion' => 'Novelas',
        'estado' => 'activo',
    ]);

    $response = $this->put(route('categorias.update', $categoria), [
        'nombre' => 'Ciencia ficción',
        'descripcion' => 'Novelas y cuentos',
        'estado' => 'inactivo',
    ]);

    $response->assertRedirect(route('categorias.index'));
    $this->assertDatabaseHas('categorias', [
        'id' => $categoria->id,
        'nombre' => 'Ciencia ficción',
        'descripcion' => 'Novelas y cuentos',
        'estado' => 'inactivo',
    ]);
});

it('shows validation feedback when a category update has an invalid state', function () {
    $categoria = Categoria::create([
        'nombre' => 'Ficción',
        'descripcion' => 'Novelas',
        'estado' => 'activo',
    ]);
    $editUrl = route('categorias.edit', $categoria);

    $response = $this->from($editUrl)->put(route('categorias.update', $categoria), [
        'nombre' => 'Nombre ingresado',
        'descripcion' => 'Descripción ingresada',
        'estado' => 'archivado',
    ]);

    $response->assertRedirectBackWithErrors(['estado']);
    $this->get($editUrl)
        ->assertOk()
        ->assertSee('El estado debe ser activo o inactivo.')
        ->assertSee('value="Nombre ingresado"', false);
    $this->assertDatabaseHas('categorias', [
        'id' => $categoria->id,
        'nombre' => 'Ficción',
        'estado' => 'activo',
    ]);
});
