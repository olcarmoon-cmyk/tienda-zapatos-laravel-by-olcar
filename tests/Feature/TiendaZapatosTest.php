<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendaZapatosTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_responde_correctamente(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_api_productos_responde_200(): void
    {
        $categoria = Categoria::factory()->create();
        Producto::factory()->create(['IdCategoria' => $categoria->Id]);

        $this->getJson('/api/productos')
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/json');
    }

    public function test_se_puede_crear_cliente_desde_api(): void
    {
        $response = $this->postJson('/api/clientes', [
            'Nombre' => 'Cliente API',
            'Telefono' => '76543210',
            'Correo' => 'cliente.api@example.com',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('Cliente', [
            'Nombre' => 'Cliente API',
            'Correo' => 'cliente.api@example.com',
        ]);
    }

    public function test_usuario_no_autenticado_no_accede_a_rutas_web_protegidas(): void
    {
        $this->get('/productos')->assertRedirect('/login');
    }

    public function test_admin_puede_acceder_a_register(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/register')
            ->assertStatus(200);
    }

    public function test_vendedor_no_puede_acceder_a_register(): void
    {
        $vendedor = User::factory()->create(['role' => 'vendedor']);

        $this->actingAs($vendedor)
            ->get('/register')
            ->assertForbidden();
    }

    public function test_admin_conserva_sesion_al_registrar_usuario(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.test@example.com',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('/register', [
                'name' => 'Nuevo Vendedor',
                'email' => 'nuevo.vendedor@example.com',
                'role' => 'vendedor',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'email' => 'nuevo.vendedor@example.com',
            'role' => 'vendedor',
        ]);
    }
}
