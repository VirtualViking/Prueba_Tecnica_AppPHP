<?php

namespace Tests\Feature;

use App\Models\Tarea;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TareaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_una_tarea_con_datos_validos(): void
    {
        $respuesta = $this->post(route('tareas.store'), [
            'titulo' => 'Comprar pan',
            'prioridad' => 'media',
        ]);

        $respuesta->assertRedirect(route('tareas.index'));
        $respuesta->assertSessionHas('success', 'Tarea creada correctamente.');
        $this->assertDatabaseHas('tareas', [
            'titulo' => 'Comprar pan',
            'prioridad' => 'media',
            'completada' => false,
        ]);
    }

    public function test_rechaza_titulos_fuera_de_los_limites(): void
    {
        $mensaje = 'El título es obligatorio y debe tener entre 3 y 100 caracteres.';

        foreach (['', 'ab', str_repeat('a', 101)] as $titulo) {
            $this->post(route('tareas.store'), ['titulo' => $titulo, 'prioridad' => 'media'])
                ->assertSessionHasErrors(['titulo' => $mensaje]);
        }

        $this->assertDatabaseCount('tareas', 0);
    }

    public function test_acepta_titulos_de_3_y_100_caracteres(): void
    {
        foreach (['abc', str_repeat('a', 100)] as $titulo) {
            $this->post(route('tareas.store'), ['titulo' => $titulo, 'prioridad' => 'media'])
                ->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('tareas', 2);
    }

    public function test_rechaza_una_descripcion_de_mas_de_500_caracteres(): void
    {
        $this->post(route('tareas.store'), [
            'titulo' => 'Comprar pan',
            'descripcion' => str_repeat('a', 501),
            'prioridad' => 'media',
        ])->assertSessionHasErrors(['descripcion' => 'La descripción no puede superar los 500 caracteres.']);

        $this->assertDatabaseCount('tareas', 0);
    }

    public function test_rechaza_una_prioridad_que_no_existe(): void
    {
        $this->post(route('tareas.store'), ['titulo' => 'Comprar pan', 'prioridad' => 'urgente'])
            ->assertSessionHasErrors(['prioridad' => 'La prioridad debe ser baja, media o alta.']);

        $this->assertDatabaseCount('tareas', 0);
    }

    public function test_la_fecha_limite_acepta_hoy_y_rechaza_ayer(): void
    {
        $datos = ['titulo' => 'Comprar pan', 'prioridad' => 'media'];

        $this->post(route('tareas.store'), [...$datos, 'fecha_limite' => today()->toDateString()])
            ->assertSessionHasNoErrors();

        $this->post(route('tareas.store'), [...$datos, 'fecha_limite' => today()->subDay()->toDateString()])
            ->assertSessionHasErrors(['fecha_limite' => 'La fecha límite debe ser hoy o una fecha futura.']);

        $this->assertDatabaseCount('tareas', 1);
    }

    public function test_lista_las_tareas_de_la_mas_reciente_a_la_mas_antigua(): void
    {
        $this->travelTo(now()->subDay(), fn () => Tarea::create(['titulo' => 'Tarea antigua']));
        Tarea::create(['titulo' => 'Tarea reciente']);

        $this->get(route('tareas.index'))
            ->assertOk()
            ->assertSeeInOrder(['Tarea reciente', 'Tarea antigua']);
    }

    public function test_actualiza_una_tarea(): void
    {
        $tarea = Tarea::create(['titulo' => 'Comprar pan']);

        $this->put(route('tareas.update', $tarea->id), ['titulo' => 'Comprar leche', 'prioridad' => 'alta'])
            ->assertRedirect(route('tareas.index'))
            ->assertSessionHas('success', 'Tarea actualizada correctamente.');

        $this->assertDatabaseHas('tareas', [
            'id' => $tarea->id,
            'titulo' => 'Comprar leche',
            'prioridad' => 'alta',
        ]);
    }

    public function test_toggle_marca_y_desmarca_sin_mostrar_mensaje(): void
    {
        $tarea = Tarea::create(['titulo' => 'Comprar pan']);

        $this->patch(route('tareas.toggle', $tarea->id))
            ->assertRedirect(route('tareas.index'))
            ->assertSessionMissing('success');
        $this->assertTrue($tarea->fresh()->completada);

        $this->patch(route('tareas.toggle', $tarea->id));
        $this->assertFalse($tarea->fresh()->completada);
    }

    public function test_elimina_una_tarea(): void
    {
        $tarea = Tarea::create(['titulo' => 'Comprar pan']);

        $this->delete(route('tareas.destroy', $tarea->id))
            ->assertRedirect(route('tareas.index'))
            ->assertSessionHas('success', 'Tarea eliminada.');

        $this->assertDatabaseMissing('tareas', ['id' => $tarea->id]);
    }
}