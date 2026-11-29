<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QueueFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private Clinic $clinic;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clinic = Clinic::create([
            'name' => 'Poli Uji',
            'slug' => 'poli-uji',
            'queue_prefix' => 'UJI',
            'description' => 'Poli untuk pengujian.',
            'service_minutes' => 10,
            'is_active' => true,
        ]);
    }

    public function test_patient_can_register_and_check_their_queue_status(): void
    {
        $response = $this->post(route('queue.store'), [
            'clinic_id' => $this->clinic->id,
            'patient_name' => 'Siti Contoh',
            'patient_phone' => '0812 3456 7890',
        ]);

        $ticket = QueueTicket::query()->firstOrFail();
        $response->assertRedirect(route('queue.ticket', $ticket->ticket_code));
        $this->assertSame('UJI-'.today()->format('ymd').'-001', $ticket->ticket_code);
        $this->assertSame('Siti Contoh', $ticket->patient_name);
        $this->assertNotSame('Siti Contoh', DB::table('queue_tickets')->where('id', $ticket->id)->value('patient_name'));

        $this->post(route('queue.status'), [
            'ticket_code' => $ticket->ticket_code,
            'patient_phone' => '081234567890',
        ])->assertOk()
            ->assertSee('Menunggu giliran')
            ->assertSee('status-ticket-card', false)
            ->assertSee($ticket->ticket_code)
            ->assertSee('No. '.$ticket->queue_number)
            ->assertSee($this->clinic->name)
            ->assertSee((string) $ticket->queue_number);
    }

    public function test_public_queue_pages_render(): void
    {
        $this->get(route('queue.create'))->assertOk()->assertSee('Ambil nomor antrian');
        $this->get(route('queue.status.form'))->assertOk()->assertSee('Cek status antrian');
        $this->get(route('queue.display'))
            ->assertOk()
            ->assertSee('Antrian berikutnya')
            ->assertSee('Aktifkan suara panggilan')
            ->assertSee('data-display-audio-toggle', false);
        $this->get(route('queue.clinics'))->assertOk()->assertSee('Direktori layanan');
        $this->get(route('queue.estimates'))->assertOk()->assertSee('Waktu tunggu');
        $this->get(route('queue.guide'))->assertOk()->assertSee('Panduan singkat');
        $this->get(route('queue.privacy'))->assertOk()->assertSee('Privasi sejak awal');
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke panel petugas');
        $this->get(route('staff.register'))->assertOk()->assertSee('Daftar akun petugas');
    }

    public function test_public_display_updates_include_call_details_without_patient_identity(): void
    {
        $ticket = $this->makeTicket();
        $ticket->update([
            'status' => QueueTicket::STATUS_CALLED,
            'counter' => 'Loket Uji',
            'called_at' => now(),
        ]);

        $this->getJson(route('queue.display.updates'))
            ->assertOk()
            ->assertJsonPath('nowServing.0.ticketCode', $ticket->ticket_code)
            ->assertJsonPath('nowServing.0.clinicName', $this->clinic->name)
            ->assertJsonPath('nowServing.0.counter', 'Loket Uji')
            ->assertJsonMissingPath('nowServing.0.patientName')
            ->assertJsonMissingPath('nowServing.0.patientPhone');
    }

    public function test_queue_status_lookup_requires_the_registered_phone(): void
    {
        $ticket = $this->makeTicket();

        $this->from(route('queue.status.form'))
            ->post(route('queue.status'), [
                'ticket_code' => $ticket->ticket_code,
                'patient_phone' => '081200000000',
            ])
            ->assertRedirect(route('queue.status.form'))
            ->assertSessionHasErrors('lookup');
    }

    public function test_guest_cannot_open_the_staff_dashboard(): void
    {
        $this->get(route('staff.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_staff_can_sign_in_with_an_individual_account(): void
    {
        User::create([
            'name' => 'Petugas Masuk',
            'email' => 'petugas-masuk@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
        ]);

        $this->post(route('login.store'), [
            'email' => 'petugas-masuk@example.test',
            'password' => 'password-for-test-only',
        ])->assertRedirect(route('staff.dashboard'));
    }

    public function test_public_staff_registration_signs_in_immediately_without_admin_approval(): void
    {
        $this->post(route('staff.register.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas-baru@example.test',
            'password' => 'password-kuat-123',
            'password_confirmation' => 'password-kuat-123',
        ])->assertRedirect(route('staff.dashboard'))
            ->assertSessionHas('success');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'petugas-baru@example.test',
            'role' => 'staff',
            'is_approved' => true,
        ]);

        $this->get(route('staff.dashboard'))->assertOk();
    }

    public function test_admin_can_approve_a_registered_staff_account(): void
    {
        $pendingStaff = User::create([
            'name' => 'Petugas Menunggu',
            'email' => 'petugas-menunggu@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
            'is_approved' => false,
        ]);
        $admin = User::create([
            'name' => 'Admin Persetujuan',
            'email' => 'admin-persetujuan@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.approve', $pendingStaff))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $pendingStaff->id,
            'is_approved' => true,
        ]);

        $this->post(route('staff.logout'));
        $this->post(route('login.store'), [
            'email' => 'petugas-menunggu@example.test',
            'password' => 'password-for-test-only',
        ])->assertRedirect(route('staff.dashboard'));
    }

    public function test_staff_can_call_the_next_waiting_ticket(): void
    {
        $staff = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas-uji@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
        ]);
        $ticket = $this->makeTicket();

        $this->actingAs($staff)
            ->post(route('staff.call-next'), [
                'clinic_id' => $this->clinic->id,
                'counter' => 'Loket Uji',
            ])
            ->assertSessionHas('success');

        $this->assertSame(QueueTicket::STATUS_CALLED, $ticket->fresh()->status);
        $this->assertSame('Loket Uji', $ticket->fresh()->counter);
    }

    public function test_staff_can_register_a_walk_in_patient(): void
    {
        $staff = User::create([
            'name' => 'Petugas Walk-in',
            'email' => 'walkin-uji@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
        ]);

        $this->actingAs($staff)
            ->post(route('staff.register-walk-in'), [
                'clinic_id' => $this->clinic->id,
                'patient_name' => 'Pasien Datang',
                'patient_phone' => '081234567890',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('queue_tickets', [
            'clinic_id' => $this->clinic->id,
            'queue_number' => 1,
        ]);
    }

    public function test_staff_cannot_manage_clinics_but_admin_can(): void
    {
        $staff = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas-admin-uji@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
        ]);

        $this->actingAs($staff)
            ->get(route('admin.clinics.index'))
            ->assertForbidden();

        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-uji@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.clinics.store'), [
                'name' => 'Poli Baru',
                'queue_prefix' => 'BAR',
                'description' => 'Layanan baru untuk pengujian.',
                'service_minutes' => 14,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('clinics', [
            'name' => 'Poli Baru',
            'queue_prefix' => 'BAR',
        ]);
    }

    public function test_staff_and_admin_panels_render_for_their_roles(): void
    {
        $staff = User::create([
            'name' => 'Petugas Panel',
            'email' => 'petugas-panel@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'staff',
        ]);
        $this->actingAs($staff)
            ->get(route('staff.dashboard'))
            ->assertOk()
            ->assertSee('Daftar walk-in');
        $this->get(route('staff.register-walk-in.form'))->assertOk()->assertSee('Pasien hadir, nomornya siap');
        $this->get(route('staff.search'))->assertOk()->assertSee('Temukan nomor dengan cepat');
        $this->get(route('staff.report'))->assertOk()->assertSee('Gambaran layanan');

        $admin = User::create([
            'name' => 'Admin Panel',
            'email' => 'admin-panel@example.test',
            'password' => Hash::make('password-for-test-only'),
            'role' => 'admin',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.clinics.index'))
            ->assertOk()
            ->assertSee('Tambahkan poli');
        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Buat akun');
    }

    public function test_expired_ticket_personal_data_is_pruned(): void
    {
        $ticket = $this->makeTicket();
        $expiredAt = now()->subHours(25);
        DB::table('queue_tickets')->where('id', $ticket->id)->update([
            'created_at' => $expiredAt,
            'updated_at' => $expiredAt,
        ]);

        $this->assertSame(1, QueueTicket::pruneExpired());
        $this->assertDatabaseMissing('queue_tickets', ['id' => $ticket->id]);
    }

    private function makeTicket(): QueueTicket
    {
        return QueueTicket::create([
            'clinic_id' => $this->clinic->id,
            'visit_date' => today(),
            'queue_number' => 1,
            'ticket_code' => 'UJI-'.today()->format('ymd').'-001',
            'patient_name' => 'Pasien Contoh',
            'patient_phone' => '081234567890',
            'patient_phone_hash' => Hash::make('081234567890'),
            'status' => QueueTicket::STATUS_WAITING,
        ]);
    }
}
