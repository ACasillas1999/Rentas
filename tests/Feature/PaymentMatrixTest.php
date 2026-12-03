<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_december_matrix_includes_cross_year_period_and_excludes_previous_year_december(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create(['name' => 'Plaza el Roble']);
        $unit7 = Unit::factory()->create(['property_id' => $property->id, 'code' => '7']);
        $unit10 = Unit::factory()->create(['property_id' => $property->id, 'code' => '10']);
        $tenantEquipar = Tenant::factory()->create(['full_name' => 'EQUIPAR COCINAS INDUSTRIALES']);
        $tenantOtro = Tenant::factory()->create(['full_name' => 'PATRICIA SARMIENTO FLORES']);

        $lease7 = Lease::create([
            'unit_id'            => $unit7->id,
            'tenant_id'          => $tenantEquipar->id,
            'contract_number'    => 'CNT_U07',
            'start_date'         => '2026-04-14',
            'end_date'           => '2027-04-13',
            'monthly_amount'     => 21337.51,
            'maintenance_amount' => 3116.58,
            'status'             => 'active',
        ]);

        // Periodo 9/12 de Equipar: inicia 14 dic 2026, vence 13 ene 2027
        $dec2026Rent = Payment::create([
            'lease_id'     => $lease7->id,
            'type'         => 'rent',
            'period_label' => '14 dic. – 13 ene. 2027 (9/12)',
            'period_start' => '2026-12-14',
            'period_end'   => '2027-01-13',
            'due_date'     => '2027-01-13',
            'subtotal'     => 21337.51,
            'tax_amount'   => 3414.00,
            'amount'       => 24751.51,
            'status'       => 'pending',
        ]);

        $lease10 = Lease::create([
            'unit_id'            => $unit10->id,
            'tenant_id'          => $tenantOtro->id,
            'contract_number'    => 'CNT_U10',
            'start_date'         => '2025-11-20',
            'end_date'           => '2026-11-19',
            'monthly_amount'     => 18451.80,
            'maintenance_amount' => 2745.50,
            'status'             => 'active',
        ]);

        // Periodo de dic 2025 con due_date en ene 2026 (NO debe aparecer en Diciembre 2026)
        Payment::create([
            'lease_id'     => $lease10->id,
            'type'         => 'rent',
            'period_label' => '20 dic. – 19 ene. 2026 (2/12)',
            'period_start' => '2025-12-20',
            'period_end'   => '2026-01-19',
            'due_date'     => '2026-01-19',
            'subtotal'     => 18451.80,
            'tax_amount'   => 2952.29,
            'amount'       => 21404.09,
            'status'       => 'paid',
            'paid_at'      => '2026-01-15',
            'paid_amount'  => 21404.09,
        ]);

        $response = $this->actingAs($admin)->get(route('reports.matrix', [
            'year'        => 2026,
            'month'       => 12,
            'mode'        => 'monthly',
            'date_filter' => 'period',
        ]));

        $response->assertOk();

        $matrix = $response->viewData('matrix');
        $decKey = 'Diciembre 2026';

        $this->assertNotNull($matrix[$decKey]['7']['rent']);
        $this->assertEquals($dec2026Rent->id, $matrix[$decKey]['7']['rent']->id);

        // El pago de diciembre 2025 NO debe filtrarse hacia Diciembre 2026
        $this->assertNull($matrix[$decKey]['10']['rent']);

        // Local 10 ya venció en nov 2026 y no tiene pago en dic 2026 → debe mostrarse VACANTE con referencia al último inquilino
        $response->assertSee('VACANTE');
        $response->assertSee('Último: PATRICIA SARMIENTO FLORES');
        $response->assertSee('Venció 19/11/26');
    }
}

