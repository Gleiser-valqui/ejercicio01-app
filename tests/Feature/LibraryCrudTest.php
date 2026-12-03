<?php

use App\Models\Autore;
use App\Models\Categoria;
use App\Models\Devolucion;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Sancion;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, LazilyRefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('completes category, author, and book CRUD with standard foreign keys', function () {
    $this->get(route('categorias.create'))->assertOk();
    $this->post(route('categorias.store'), [
        'nombre' => 'Ciencia',
        'descripcion' => 'Ciencias naturales',
        'estado' => 'activo',
    ])->assertRedirect(route('categorias.index'));

    $categoria = Categoria::where('nombre', 'Ciencia')->firstOrFail();
    $this->get(route('categorias.index'))->assertOk()->assertSee('Ciencia');
    $this->put(route('categorias.update', $categoria), [
        'nombre' => 'Ciencias',
        'descripcion' => 'Ciencias naturales',
        'estado' => 'activo',
    ])->assertRedirect(route('categorias.index'));

    $this->get(route('autores.create'))->assertOk();
    $this->post(route('autores.store'), [
        'nombre' => 'Ada',
        'apellido' => 'Lovelace',
        'nacionalidad' => 'Británica',
        'biografia' => 'Autora.',
    ])->assertRedirect(route('autores.index'));

    $autor = Autore::where('apellido', 'Lovelace')->firstOrFail();
    $this->get(route('autores.index'))->assertOk()->assertSee('Lovelace');
    $this->put(route('autores.update', $autor), [
        'nombre' => 'Augusta Ada',
        'apellido' => 'Lovelace',
        'nacionalidad' => 'Británica',
        'biografia' => 'Autora y matemática.',
    ])->assertRedirect(route('autores.index'));

    $this->get(route('libros.create'))->assertOk();
    $this->post(route('libros.store'), [
        'titulo' => 'Introducción a la ciencia',
        'cod_sbn' => '9781111111111',
        'editorial' => 'Editorial',
        'anio_publicacion' => '2020-01-01',
        'autor_id' => $autor->id,
        'categoria_id' => $categoria->id,
        'cantidad_total' => 4,
        'cantidad_disponible' => 4,
        'descripcion' => 'Libro de prueba.',
        'estado' => 'Disponible',
    ])->assertRedirect(route('libros.index'));

    $libro = Libro::where('cod_sbn', '9781111111111')->firstOrFail();
    $this->assertDatabaseHas('libro_autor', [
        'libro_id' => $libro->id,
        'autor_id' => $autor->id,
    ]);
    $this->get(route('libros.index'))->assertOk()->assertSee('Introducción a la ciencia');
    $this->get(route('libros.edit', $libro))->assertOk();

    $this->put(route('libros.update', $libro), [
        'titulo' => 'Ciencia para todos',
        'cod_sbn' => '9781111111111',
        'editorial' => 'Editorial',
        'anio_publicacion' => '2021-01-01',
        'autor_id' => $autor->id,
        'categoria_id' => $categoria->id,
        'cantidad_total' => 5,
        'cantidad_disponible' => 3,
        'descripcion' => 'Edición actualizada.',
        'estado' => 'Disponible',
    ])->assertRedirect(route('libros.index'));
    $this->assertDatabaseHas('libros', [
        'id' => $libro->id,
        'titulo' => 'Ciencia para todos',
        'categoria_id' => $categoria->id,
    ]);

    $this->delete(route('libros.destroy', $libro))->assertRedirect(route('libros.index'));
    $this->assertDatabaseMissing('libros', ['id' => $libro->id]);
    $this->delete(route('autores.destroy', $autor))->assertRedirect(route('autores.index'));
    $this->delete(route('categorias.destroy', $categoria))->assertRedirect(route('categorias.index'));
});

it('completes loan and return CRUD using their foreign key columns', function () {
    $usuario = Usuario::create([
        'dni' => '12345678',
        'nombres' => 'María',
        'apellidos' => 'Pérez',
        'tipo' => 'Estudiante',
        'email' => 'maria@example.test',
        'estado' => 'Activo',
    ]);
    $categoria = Categoria::create([
        'nombre' => 'Historia',
        'descripcion' => null,
        'estado' => 'activo',
    ]);
    $libro = Libro::create([
        'titulo' => 'Historia general',
        'cod_sbn' => '9782222222222',
        'editorial' => 'Editorial',
        'anio_publicacion' => '2020-01-01',
        'categoria_id' => $categoria->id,
        'cantidad_total' => 2,
        'cantidad_disponible' => 2,
        'estado' => 'Disponible',
    ]);

    $this->get(route('prestamos.create'))->assertOk();
    $this->post(route('prestamos.store'), [
        'usuario_id' => $usuario->id,
        'libros' => [$libro->id],
        'fecha_prestamo' => '2026-11-18',
        'fecha_vencimiento' => '2026-11-25',
        'estado' => 'pendiente',
    ])->assertRedirect(route('prestamos.index'));

    $prestamo = Prestamo::firstOrFail();
    $this->assertDatabaseHas('prestamos', [
        'id' => $prestamo->id,
        'usuario_id' => $usuario->id,
    ]);
    $this->assertDatabaseHas('detalle_prestamo', [
        'prestamo_id' => $prestamo->id,
        'libro_id' => $libro->id,
        'cantidad' => 1,
    ]);
    $this->get(route('prestamos.index'))->assertOk()->assertSee('Historia general');
    $this->get(route('prestamos.edit', $prestamo))->assertOk();

    $this->put(route('prestamos.update', $prestamo), [
        'usuario_id' => $usuario->id,
        'libros' => [$libro->id],
        'fecha_prestamo' => '2026-11-18',
        'fecha_vencimiento' => '2026-11-26',
        'estado' => 'pendiente',
    ])->assertRedirect(route('prestamos.index'));
    $this->assertDatabaseHas('prestamos', [
        'id' => $prestamo->id,
        'fecha_vencimiento' => '2026-11-26',
        'estado' => 'pendiente',
    ]);

    $this->get(route('devoluciones.create'))->assertOk();
    $this->post(route('devoluciones.store'), [
        'prestamo_id' => $prestamo->id,
        'fecha_devolucion' => '2026-11-26',
        'estado_libro' => 'Bueno',
        'observaciones' => 'Sin daños.',
    ])->assertRedirect(route('devoluciones.index'));

    $devolucion = Devolucion::firstOrFail();
    $this->assertDatabaseHas('devoluciones', [
        'id' => $devolucion->id,
        'prestamo_id' => $prestamo->id,
        'estado_libro' => 'Bueno',
        'observaciones' => 'Sin daños.',
    ]);
    $this->assertDatabaseHas('prestamos', [
        'id' => $prestamo->id,
        'estado' => 'devuelto',
    ]);
    $this->get(route('devoluciones.index'))->assertOk();
    $this->get(route('devoluciones.edit', $devolucion))->assertOk();
    $this->put(route('devoluciones.update', $devolucion), [
        'prestamo_id' => $prestamo->id,
        'fecha_devolucion' => '2026-11-27',
        'estado_libro' => 'Bueno',
        'observaciones' => 'Devuelto en buen estado.',
    ])->assertRedirect(route('devoluciones.index'));
    $this->assertDatabaseHas('devoluciones', [
        'id' => $devolucion->id,
        'fecha_devolucion' => '2026-11-27',
        'observaciones' => 'Devuelto en buen estado.',
    ]);

    $this->delete(route('devoluciones.destroy', $devolucion))->assertRedirect(route('devoluciones.index'));
    $this->assertDatabaseHas('prestamos', [
        'id' => $prestamo->id,
        'estado' => 'pendiente',
    ]);
    $this->delete(route('prestamos.destroy', $prestamo))->assertRedirect(route('prestamos.index'));
    $this->assertDatabaseMissing('detalle_prestamo', ['prestamo_id' => $prestamo->id]);
});

it('creates a user and persists its validated details', function () {
    $this->post(route('usuarios.store'), [
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'telefono' => '555-0101',
        'grado_seccion' => null,
        'foto_url' => null,
        'estado' => 'Activo',
    ])->assertRedirect(route('usuarios.index'));

    $this->assertDatabaseHas('usuarios', [
        'dni' => '87654321',
        'nombres' => 'Ana',
        'email' => 'ana@example.test',
    ]);
});

it('updates a user without changing its primary key', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);

    $this->put(route('usuarios.update', $usuario), [
        'dni' => '87654321',
        'nombres' => 'Ana María',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'telefono' => '555-0101',
        'grado_seccion' => null,
        'foto_url' => null,
        'estado' => 'Activo',
    ])->assertRedirect(route('usuarios.index'));

    $this->assertDatabaseHas('usuarios', [
        'id' => $usuario->id,
        'nombres' => 'Ana María',
    ]);
});

it('deletes a user', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);

    $this->delete(route('usuarios.destroy', $usuario))->assertRedirect(route('usuarios.index'));

    $this->assertDatabaseMissing('usuarios', ['id' => $usuario->id]);
});

it('creates a sanction related to a user id', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);

    $this->post(route('sanciones.store'), [
        'usuario_id' => $usuario->id,
        'prestamo_id' => null,
        'tipo' => 'Multa',
        'es_multa' => '1',
        'monto' => 10,
        'dias_suspension' => 0,
        'fecha_inicio' => '2026-11-18',
        'fecha_fin' => null,
        'motivo' => 'Prueba.',
        'estado' => 'activo',
    ])->assertRedirect(route('sanciones.index'));

    $this->assertDatabaseHas('sanciones', [
        'usuario_id' => $usuario->id,
        'tipo' => 'Multa',
        'estado' => 'activo',
    ]);
});

it('updates a sanction while keeping its user foreign key', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);
    $sancion = Sancion::create([
        'usuario_id' => $usuario->id,
        'tipo' => 'Multa',
        'es_multa' => true,
        'monto' => 10,
        'dias_suspension' => 0,
        'fecha_inicio' => '2026-11-18',
        'motivo' => 'Prueba.',
        'estado' => 'Activa',
    ]);

    $this->put(route('sanciones.update', $sancion), [
        'usuario_id' => $usuario->id,
        'prestamo_id' => null,
        'tipo' => 'Multa',
        'es_multa' => '1',
        'monto' => 15,
        'dias_suspension' => 0,
        'fecha_inicio' => '2026-11-18',
        'fecha_fin' => null,
        'motivo' => 'Actualización.',
        'estado' => 'inactivo',
    ])->assertRedirect(route('sanciones.index'));

    $this->assertDatabaseHas('sanciones', [
        'id' => $sancion->id,
        'monto' => 15,
        'estado' => 'inactivo',
    ]);
});

it('deletes a sanction', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);
    $sancion = Sancion::create([
        'usuario_id' => $usuario->id,
        'tipo' => 'Multa',
        'es_multa' => true,
        'monto' => 10,
        'dias_suspension' => 0,
        'fecha_inicio' => '2026-11-18',
        'motivo' => 'Prueba.',
        'estado' => 'activo',
    ]);

    $this->delete(route('sanciones.destroy', $sancion))->assertRedirect(route('sanciones.index'));

    $this->assertDatabaseMissing('sanciones', ['id' => $sancion->id]);
});

it('renders the user list when no users exist', function () {
    $this->get(route('usuarios.index'))->assertOk()->assertSee('No hay usuarios registrados.');
});

it('renders the user creation form', function () {
    $this->get(route('usuarios.create'))->assertOk()->assertSee('DNI');
});

it('renders the user edit form', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);

    $this->get(route('usuarios.edit', $usuario))->assertOk()->assertSee('Ana');
});

it('renders the sanction list when no sanctions exist', function () {
    $this->get(route('sanciones.index'))->assertOk()->assertSee('No hay sanciones registradas.');
});

it('renders the sanction creation form', function () {
    $this->get(route('sanciones.create'))->assertOk()->assertSee('Préstamo (opcional)');
});

it('renders the sanction edit form with its linked user', function () {
    $usuario = Usuario::create([
        'dni' => '87654321',
        'nombres' => 'Ana',
        'apellidos' => 'García',
        'tipo' => 'Docente',
        'email' => 'ana@example.test',
        'estado' => 'Activo',
    ]);
    $sancion = Sancion::create([
        'usuario_id' => $usuario->id,
        'tipo' => 'Multa',
        'es_multa' => true,
        'monto' => 10,
        'dias_suspension' => 0,
        'fecha_inicio' => '2026-11-18',
        'motivo' => 'Prueba.',
        'estado' => 'Activa',
    ]);

    $this->get(route('sanciones.edit', $sancion))->assertOk()->assertSee('Ana');
});
