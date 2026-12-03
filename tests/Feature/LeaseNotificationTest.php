<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\LeaseNotification;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LeaseNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveLease(int $daysUntilEnd): Lease
    {
        $property = Property::factory()->create(['name' => 'Plaza Central']);
        $unit = Unit::factory()->create(['property_id' => $property->id, 'code' => 'L-101']);
        $tenant = Tenant::factory()->create(['full_name' => 'Juan Pérez']);

        return Lease::create([
            'unit_id'            => $unit->id,
            'tenant_id'          => $tenant->id,
            'contract_number'    => 'CTR-' . uniqid(),
            'start_date'         => Carbon::today()->subMonths(11)->toDateString(),
            'end_date'           => Carbon::today()->addDays($daysUntilEnd)->toDateString(),
            'monthly_amount'     => 10000,
            'maintenance_amount' => 1000,
            'status'             => 'active',
        ]);
    }

    public function test_can_create_whatsapp_notification_rule_with_30_20_10_and_end_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lease = $this->createActiveLease(45);

        $response = $this->actingAs($admin)->post(route('notifications.store'), [
            'lease_id'        => $lease->id,
            'whatsapp'        => '+52 1 55 1234-5678',
            'notify_30_days'  => '1',
            'notify_20_days'  => '1',
            'notify_10_days'  => '1',
            'notify_end_date' => '1',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('lease_notifications', [
            'lease_id'        => $lease->id,
            'whatsapp'        => '5215512345678',
            'notify_30_days'  => true,
            'notify_20_days'  => true,
            'notify_15_days'  => false,
            'notify_10_days'  => true,
            'notify_end_date' => true,
        ]);
    }

    public function test_command_sends_whatsapp_at_30_20_10_and_0_days_without_duplicates(): void
    {
        putenv('WABA_TOKEN=test-token');
        putenv('WABA_PHONE_NUMBER_ID=123456789');
        putenv('WABA_LEASE_EXPIRATION_TEMPLATE=aviso_vencimiento_contrato');

        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);

        $lease30 = $this->createActiveLease(30);
        $lease20 = $this->createActiveLease(20);
        $lease15 = $this->createActiveLease(15); // No debe enviar
        $lease10 = $this->createActiveLease(10);
        $lease0  = $this->createActiveLease(0);

        foreach ([$lease30, $lease20, $lease15, $lease10, $lease0] as $lease) {
            LeaseNotification::create([
                'lease_id'        => $lease->id,
                'whatsapp'        => '5215512345678',
                'notify_30_days'  => true,
                'notify_20_days'  => true,
                'notify_15_days'  => false,
                'notify_10_days'  => true,
                'notify_end_date' => true,
            ]);
        }

        // Primera ejecución: debe enviar exactamente 4 WhatsApps (30, 20, 10 y 0)
        $this->artisan('leases:notify')->assertExitCode(0);
        Http::assertSentCount(4);

        $this->assertNotNull($lease30->notifications()->first()->sent_30_days_at);
        $this->assertNotNull($lease20->notifications()->first()->sent_20_days_at);
        $this->assertNull($lease15->notifications()->first()->sent_15_days_at);
        $this->assertNotNull($lease10->notifications()->first()->sent_10_days_at);
        $this->assertNotNull($lease0->notifications()->first()->sent_end_date_at);

        // Segunda ejecución el mismo día: no debe duplicar envíos
        $this->artisan('leases:notify')->assertExitCode(0);
        Http::assertSentCount(4);
    }

    public function test_renewing_lease_copies_notification_rules_with_reset_timestamps(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lease = $this->createActiveLease(10);

        LeaseNotification::create([
            'lease_id'        => $lease->id,
            'whatsapp'        => '5215598765432',
            'notify_30_days'  => true,
            'notify_20_days'  => true,
            'notify_10_days'  => true,
            'notify_end_date' => true,
            'sent_30_days_at' => now()->subDays(20),
            'sent_20_days_at' => now()->subDays(10),
        ]);

        $newStart = Carbon::today()->addDays(11);
        $newEnd   = $newStart->copy()->addYear();

        $response = $this->actingAs($admin)->post(route('leases.renew.store', $lease), [
            'unit_id'            => $lease->unit_id,
            'tenant_id'          => $lease->tenant_id,
            'contract_number'    => $lease->contract_number . '-R1',
            'start_date'         => $newStart->toDateString(),
            'end_date'           => $newEnd->toDateString(),
            'monthly_amount'     => 11000,
            'maintenance_amount' => 1100,
            'status'             => 'active',
        ]);

        $response->assertRedirect();

        $newLease = Lease::where('previous_lease_id', $lease->id)->firstOrFail();
        $copied = $newLease->notifications()->first();

        $this->assertNotNull($copied);
        $this->assertEquals('5215598765432', $copied->whatsapp);
        $this->assertTrue($copied->notify_30_days);
        $this->assertTrue($copied->notify_20_days);
        $this->assertTrue($copied->notify_10_days);
        $this->assertTrue($copied->notify_end_date);
        $this->assertNull($copied->sent_30_days_at);
        $this->assertNull($copied->sent_20_days_at);
        $this->assertNull($copied->sent_10_days_at);
        $this->assertNull($copied->sent_end_date_at);
    }
}

