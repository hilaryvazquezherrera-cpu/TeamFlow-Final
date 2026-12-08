<?php

namespace Tests\Feature;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_usuario_puede_registrarse_con_datos_validos(): void
    {
        $respuesta = $this->post(route('registro.guardar'), [
            'name' => 'Lucia',
            'apellido' => 'Mendez',
            'email' => 'lucia@example.com',
            'username' => 'lucia_mendez',
            'telefono' => '5512345678',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ]);

        $respuesta->assertRedirect(route('login'));

        $usuario = User::where('email', 'lucia@example.com')->first();

        $this->assertNotNull($usuario);
        $this->assertSame('Lucia', $usuario->name);
        $this->assertSame('Mendez', $usuario->apellido);
        $this->assertSame('lucia_mendez', $usuario->username);
        $this->assertSame('5512345678', $usuario->telefono);
        $this->assertTrue(Hash::check('secreto123', $usuario->password));
        $this->assertNotSame('secreto123', $usuario->password);
    }

    public function test_registro_valida_duplicados_formato_y_contrasena(): void
    {
        User::factory()->create([
            'email' => 'existente@example.com',
            'username' => 'usuario_existente',
        ]);

        $respuesta = $this->post(route('registro.guardar'), [
            'name' => '',
            'apellido' => '',
            'email' => 'existente@example.com',
            'username' => 'usuario_existente',
            'telefono' => '12345',
            'password' => 'corta',
            'password_confirmation' => 'diferente',
        ]);

        $respuesta->assertSessionHasErrors([
            'name',
            'apellido',
            'email',
            'username',
            'telefono',
            'password',
        ]);
    }

    public function test_registro_rechaza_username_con_caracteres_no_ascii(): void
    {
        $respuesta = $this->post(route('registro.guardar'), [
            'name' => 'Maria',
            'apellido' => 'Perez',
            'email' => 'maria@example.com',
            'username' => 'maría_123',
            'telefono' => '5512345678',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ]);

        $respuesta->assertSessionHasErrors(['username']);
    }

    public function test_usuario_puede_iniciar_y_cerrar_sesion_con_username_o_correo(): void
    {
        $usuario = User::factory()->create([
            'email' => 'carlos@example.com',
            'username' => 'carlos123',
            'password' => Hash::make('clave12345'),
        ]);

        $this->post(route('login.autenticar'), [
            'identificador' => 'carlos123',
            'password' => 'clave12345',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($usuario);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->post(route('login.autenticar'), [
            'identificador' => 'carlos@example.com',
            'password' => 'clave12345',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_rutas_de_usuarios_requieren_autenticacion(): void
    {
        $usuario = User::factory()->create();

        $this->get(route('usuarios.index'))->assertRedirect(route('login'));
        $this->get(route('usuarios.edit', $usuario))->assertRedirect(route('login'));
        $this->put(route('usuarios.update', $usuario), [])->assertRedirect(route('login'));
        $this->delete(route('usuarios.destroy', $usuario), [])->assertRedirect(route('login'));
    }

    public function test_listado_de_usuarios_oculta_correo_y_telefono_de_terceros(): void
    {
        $ana = User::factory()->create([
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'telefono' => '5511112222',
        ]);

        User::factory()->create([
            'name' => 'Carlos',
            'email' => 'carlos@example.com',
            'telefono' => '5533334444',
        ]);

        $respuesta = $this->actingAs($ana)->get(route('usuarios.index'));

        $respuesta->assertOk();
        $respuesta->assertSee('ana@example.com');
        $respuesta->assertSee('5511112222');
        $respuesta->assertDontSee('carlos@example.com');
        $respuesta->assertDontSee('5533334444');
        $respuesta->assertSee('Privado');
    }

    public function test_usuario_puede_actualizar_su_propia_cuenta_con_y_sin_cambiar_contrasena(): void
    {
        $usuario = User::factory()->create([
            'name' => 'Ana',
            'apellido' => 'Garcia',
            'email' => 'ana@example.com',
            'username' => 'ana123',
            'telefono' => '5511112222',
            'password' => Hash::make('clave12345'),
        ]);

        $this->actingAs($usuario)
            ->put(route('usuarios.update', $usuario), [
                'name' => 'Ana Maria',
                'apellido' => 'Garcia Lopez',
                'email' => 'ana@example.com',
                'username' => 'ana123',
                'telefono' => '5599998888',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('usuarios.index'));

        $usuario->refresh();
        $this->assertSame('Ana Maria', $usuario->name);
        $this->assertSame('5599998888', $usuario->telefono);
        $this->assertTrue(Hash::check('clave12345', $usuario->password));

        $this->actingAs($usuario)
            ->put(route('usuarios.update', $usuario), [
                'name' => 'Ana Maria',
                'apellido' => 'Garcia Lopez',
                'email' => 'ana.nueva@example.com',
                'username' => 'ana_nueva',
                'telefono' => '5599998888',
                'password' => 'nuevaclave123',
                'password_confirmation' => 'nuevaclave123',
            ])
            ->assertRedirect(route('usuarios.index'));

        $usuario->refresh();
        $this->assertSame('ana.nueva@example.com', $usuario->email);
        $this->assertSame('ana_nueva', $usuario->username);
        $this->assertTrue(Hash::check('nuevaclave123', $usuario->password));
    }

    public function test_usuario_no_puede_ver_editar_ni_eliminar_cuenta_de_otro_usuario(): void
    {
        $ana = User::factory()->create();
        $carlos = User::factory()->create([
            'password' => Hash::make('clave12345'),
        ]);

        $this->actingAs($ana)
            ->get(route('usuarios.edit', $carlos))
            ->assertForbidden();

        $this->actingAs($ana)
            ->put(route('usuarios.update', $carlos), [
                'name' => 'Hack',
                'apellido' => 'Test',
                'email' => 'hack@example.com',
                'username' => 'hack123',
                'telefono' => '5500000000',
            ])
            ->assertForbidden();

        $this->actingAs($ana)
            ->delete(route('usuarios.destroy', $carlos), [
                'password' => 'clave12345',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $carlos->id]);
    }

    public function test_usuario_puede_eliminar_su_cuenta_sin_vinculos_con_contrasena_correcta(): void
    {
        $usuario = User::factory()->create([
            'password' => Hash::make('clave12345'),
        ]);

        $this->actingAs($usuario)
            ->delete(route('usuarios.destroy', $usuario), [
                'password' => 'incorrecta',
            ])
            ->assertSessionHasErrors(['password']);

        $this->assertDatabaseHas('users', ['id' => $usuario->id]);

        $this->actingAs($usuario)
            ->delete(route('usuarios.destroy', $usuario), [
                'password' => 'clave12345',
            ])
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $usuario->id]);
    }

    public function test_no_se_puede_eliminar_cuenta_vinculada_a_un_proyecto(): void
    {
        $usuario = User::factory()->create([
            'password' => Hash::make('clave12345'),
        ]);

        Proyecto::create([
            'nombre' => 'Proyecto Prueba',
            'descripcion' => 'Descripcion',
            'status' => 'agendado',
            'encargado_id' => $usuario->id,
            'fecha_inicio' => now()->toDateString(),
            'fecha_limite' => now()->addDays(5)->toDateString(),
        ]);

        $this->actingAs($usuario)
            ->delete(route('usuarios.destroy', $usuario), [
                'password' => 'clave12345',
            ])
            ->assertSessionHasErrors(['usuario']);

        $this->assertDatabaseHas('users', ['id' => $usuario->id]);
    }
}
