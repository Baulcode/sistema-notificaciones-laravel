<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use App\Models\Pedido;
use App\Models\User;
use App\Notifications\AvisoSistema;
use App\Notifications\MensajeRecibido;
use App\Notifications\PedidoCreado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificacionesTest extends TestCase
{
    use RefreshDatabase;

    public function test_los_invitados_van_al_login_y_pueden_entrar(): void
    {
        $this->get('/')->assertRedirect('/login');

        $usuario = User::factory()->create(['email' => 'ana@example.com']);

        $this->post('/login', ['email' => 'ana@example.com', 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_un_pedido_notifica_solo_a_los_admins(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $ana = User::factory()->create();

        $this->actingAs($ana)->post('/pedidos', ['producto' => 'Teclado mecánico', 'cantidad' => 2])->assertRedirect();

        Notification::assertSentTo($admin, PedidoCreado::class, fn ($n) => $n->pedido->user->is($ana));
        Notification::assertNotSentTo($ana, PedidoCreado::class);
        $this->assertEquals(119.80, (float) Pedido::sole()->total);
    }

    public function test_un_mensaje_notifica_al_destinatario(): void
    {
        Notification::fake();
        [$ana, $luis] = User::factory()->count(2)->create();

        $this->actingAs($ana)->post('/mensajes', ['destinatario_id' => $luis->id, 'texto' => 'Hola'])->assertRedirect();

        Notification::assertSentTo($luis, MensajeRecibido::class);
        Notification::assertCount(1);
    }

    public function test_las_notificaciones_van_en_cola(): void
    {
        $this->assertContains(ShouldQueue::class, class_implements(AvisoSistema::class));
    }

    public function test_via_respeta_las_preferencias_del_usuario(): void
    {
        Notification::fake();
        $usuario = User::factory()->create([
            'preferencias' => ['aviso' => ['database' => true, 'mail' => false]],
        ]);

        $usuario->notify(new AvisoSistema('Hola', 'Mensaje'));

        Notification::assertSentTo($usuario, AvisoSistema::class, fn ($n, array $canales) => $canales === ['database']);
        $this->assertSame(['database', 'mail'], $usuario->canalesPara('pedido')); // por defecto, todos
    }

    public function test_guarda_las_preferencias(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)->put('/preferencias', [
            'preferencias' => ['mensaje' => ['database' => '1']], // el resto sin marcar
        ])->assertRedirect();

        $usuario->refresh();
        $this->assertTrue($usuario->quiere('mensaje', 'database'));
        $this->assertFalse($usuario->quiere('mensaje', 'mail'));
        $this->assertFalse($usuario->quiere('pedido', 'database'));
    }

    public function test_la_campana_devuelve_contador_y_ultimas(): void
    {
        $usuario = User::factory()->create();
        $usuario->notify(new AvisoSistema('Aviso <b>uno</b>', 'Texto'));
        $usuario->notify(new AvisoSistema('Aviso dos', 'Texto'));
        $usuario->unreadNotifications->first()->markAsRead();

        $this->actingAs($usuario)->getJson('/notificaciones/resumen')
            ->assertOk()
            ->assertJsonPath('no_leidas', 1)
            ->assertJson(fn ($json) => $json->where('html', fn ($html) => str_contains($html, 'Aviso &lt;b&gt;uno&lt;/b&gt;') && str_contains($html, 'Aviso dos'))->etc());
    }

    public function test_marcar_como_leida_abrir_y_eliminar(): void
    {
        $usuario = User::factory()->create();
        $usuario->notify(new AvisoSistema('Uno', 'Texto', 'info', 'https://example.com/destino'));
        $usuario->notify(new AvisoSistema('Dos', 'Texto'));
        [$uno, $dos] = [$usuario->notifications()->where('data->titulo', 'Uno')->sole(), $usuario->notifications()->where('data->titulo', 'Dos')->sole()];

        $this->actingAs($usuario)->get("/notificaciones/{$uno->id}/abrir")->assertRedirect('https://example.com/destino');
        $this->assertNotNull($uno->fresh()->read_at);

        $this->patch("/notificaciones/{$dos->id}/leida")->assertRedirect();
        $this->assertNotNull($dos->fresh()->read_at);

        $this->delete("/notificaciones/{$dos->id}")->assertRedirect();
        $this->assertSame(1, $usuario->notifications()->count());
    }

    public function test_marcar_todas_como_leidas(): void
    {
        $usuario = User::factory()->create();
        foreach (range(1, 3) as $i) {
            $usuario->notify(new AvisoSistema("Aviso $i", 'Texto'));
        }

        $this->actingAs($usuario)->postJson('/notificaciones/leer-todas')->assertOk();

        $this->assertSame(0, $usuario->unreadNotifications()->count());
    }

    public function test_el_listado_filtra_por_estado(): void
    {
        $usuario = User::factory()->create();
        $usuario->notify(new AvisoSistema('Leída', 'Texto'));
        $usuario->unreadNotifications->first()->markAsRead();
        $usuario->notify(new AvisoSistema('Pendiente', 'Texto'));

        $titulos = fn (string $estado) => $this->actingAs($usuario)->get("/notificaciones?estado={$estado}")
            ->assertOk()->viewData('notificaciones')->pluck('data.titulo')->all();

        $this->assertSame(['Pendiente'], $titulos('no-leidas'));
        $this->assertSame(['Leída'], $titulos('leidas'));
    }

    public function test_nadie_puede_tocar_las_notificaciones_de_otro(): void
    {
        [$ana, $luis] = User::factory()->count(2)->create();
        $ana->notify(new AvisoSistema('Privado', 'Texto'));
        $id = $ana->notifications()->value('id');

        $this->actingAs($luis);
        $this->get("/notificaciones/{$id}/abrir")->assertNotFound();
        $this->patch("/notificaciones/{$id}/leida")->assertNotFound();
        $this->delete("/notificaciones/{$id}")->assertNotFound();
        $this->get('/notificaciones')->assertDontSee('Privado');

        $this->assertNull($ana->notifications()->value('read_at'));
    }

    public function test_el_admin_envia_avisos_a_todos_o_a_uno(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        [$ana, $luis] = User::factory()->count(2)->create();

        $aviso = ['titulo' => 'Mantenimiento', 'mensaje' => 'Esta noche', 'estilo' => 'warning'];

        $this->actingAs($admin)->post('/admin/avisos', [...$aviso, 'destino' => 'todos'])->assertRedirect();
        Notification::assertSentTo([$admin, $ana, $luis], AvisoSistema::class);

        $this->post('/admin/avisos', [...$aviso, 'destino' => $ana->id])->assertRedirect();
        Notification::assertSentToTimes($ana, AvisoSistema::class, 2);
        Notification::assertSentToTimes($luis, AvisoSistema::class, 1);
    }

    public function test_un_usuario_normal_no_puede_enviar_avisos(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/avisos')->assertForbidden();
    }

    public function test_el_email_lleva_asunto_y_boton(): void
    {
        $usuario = User::factory()->create(['name' => 'Ana']);
        $mensaje = Mensaje::create(['remitente_id' => User::factory()->create(['name' => 'Luis'])->id, 'destinatario_id' => $usuario->id, 'texto' => 'Hola Ana']);

        $correo = (new MensajeRecibido($mensaje))->toMail($usuario);

        $this->assertSame('Mensaje de Luis', $correo->subject);
        $this->assertSame('Ver en la aplicación', $correo->actionText);
        $this->assertStringContainsString('Hola Ana', (string) $correo->render());
    }

    public function test_el_seeder_crea_usuarios_y_15_notificaciones(): void
    {
        $this->seed();

        $this->assertSame(3, User::count());
        $this->assertDatabaseCount('notifications', 15);
        $this->assertTrue(User::where('email', 'admin@example.com')->value('es_admin'));
    }
}
