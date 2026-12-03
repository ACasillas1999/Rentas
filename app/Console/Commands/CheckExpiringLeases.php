<?php

namespace App\Console\Commands;

use App\Models\LeaseNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckExpiringLeases extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'leases:notify
                            {--dry-run : Muestra las alertas que se enviarían sin enviar mensajes}';

    /**
     * The console command description.
     */
    protected $description = 'Revisa contratos próximos a vencer (30, 20, 10 días y día final) y envía alertas por WhatsApp.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = Carbon::today();
        $notifications = LeaseNotification::with(['lease.tenant', 'lease.unit.property'])
            ->whereNotNull('whatsapp')
            ->where('whatsapp', '!=', '')
            ->whereHas('lease', function ($query) {
                $query->where('status', 'active')
                      ->whereNotNull('end_date');
            })
            ->get();

        $this->info("Revisando {$notifications->count()} reglas de notificación por WhatsApp...");

        $sentCount = 0;

        foreach ($notifications as $notif) {
            $lease = $notif->lease;
            $endDate = Carbon::parse($lease->end_date)->startOfDay();
            $daysRemaining = (int) $today->diffInDays($endDate, false);

            $triggers = [
                30 => ['flag' => 'notify_30_days',  'sent' => 'sent_30_days_at'],
                20 => ['flag' => 'notify_20_days',  'sent' => 'sent_20_days_at'],
                10 => ['flag' => 'notify_10_days',  'sent' => 'sent_10_days_at'],
                0  => ['flag' => 'notify_end_date', 'sent' => 'sent_end_date_at'],
            ];

            if (! isset($triggers[$daysRemaining])) {
                continue;
            }

            $flagCol = $triggers[$daysRemaining]['flag'];
            $sentCol = $triggers[$daysRemaining]['sent'];

            if ($notif->{$flagCol} && ! $notif->{$sentCol}) {
                if ($this->sendWhatsAppNotification($notif, $daysRemaining, $sentCol)) {
                    $sentCount++;
                }
            }
        }

        $this->info("Proceso finalizado. Alertas enviadas: {$sentCount}.");

        return Command::SUCCESS;
    }

    private function sendWhatsAppNotification(LeaseNotification $notif, int $daysRemaining, string $sentColumn): bool
    {
        $lease = $notif->lease;
        $numero = preg_replace('/\D+/', '', (string) $notif->whatsapp);

        if (strlen($numero) < 10) {
            $this->warn("Número inválido para regla #{$notif->id}: {$notif->whatsapp}");
            return false;
        }

        $estadoVigencia = $daysRemaining === 0
            ? 'Vence hoy'
            : "Faltan {$daysRemaining} días";

        if ($this->option('dry-run')) {
            $this->line("  [DRY-RUN] WhatsApp a +{$numero} | Contrato #{$lease->contract_number} ({$lease->unit?->code}) | {$estadoVigencia}");
            return true;
        }

        $wabaToken   = env('WABA_TOKEN');
        $phoneId     = env('WABA_PHONE_NUMBER_ID');
        $wabaVersion = env('WABA_VERSION', 'v20.0');
        $template    = env('WABA_LEASE_EXPIRATION_TEMPLATE', 'aviso_vencimiento_contrato');
        $lang        = env('WABA_LEASE_EXPIRATION_LANG', 'es_MX');

        if (! $wabaToken || ! $phoneId) {
            $this->error('Faltan WABA_TOKEN o WABA_PHONE_NUMBER_ID en .env.');
            Log::error('[LeaseNotification] Faltan credenciales WABA en .env.');
            return false;
        }

        // Parámetros de la plantilla HSM (aviso_vencimiento_contrato):
        // {{1}} Folio contrato, {{2}} Inquilino, {{3}} Propiedad, {{4}} Unidad/Local,
        // {{5}} Fecha de vencimiento, {{6}} Días restantes / estado, {{7}} URL del contrato
        $parametros = [
            $lease->contract_number ?: 'S/N',
            $lease->tenant->full_name ?? 'N/A',
            $lease->unit->property->name ?? 'N/A',
            $lease->unit->code ?? 'N/A',
            Carbon::parse($lease->end_date)->format('d/m/Y'),
            $estadoVigencia,
            rtrim((string) config('app.url'), '/') . '/leases/' . $lease->id,
        ];

        $components = [[
            'type'       => 'body',
            'parameters' => array_map(
                fn ($valor) => ['type' => 'text', 'text' => (string) $valor],
                $parametros
            ),
        ]];

        try {
            $url = "https://graph.facebook.com/{$wabaVersion}/{$phoneId}/messages";

            $response = Http::withToken($wabaToken)
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to'                => $numero,
                    'type'              => 'template',
                    'template'          => [
                        'name'       => $template,
                        'language'   => ['code' => $lang],
                        'components' => $components,
                    ],
                ]);

            if ($response->successful()) {
                $notif->update([$sentColumn => now()]);
                $this->info("WhatsApp ({$estadoVigencia}) enviado a +{$numero} — Contrato #{$lease->contract_number}");
                return true;
            }

            $errMsg = $response->json('error.message', $response->body());
            $this->warn("WhatsApp a +{$numero} falló: {$errMsg}");
            Log::warning("[LeaseNotification] WhatsApp falló para {$numero}: {$errMsg}");
            return false;
        } catch (\Throwable $e) {
            $this->error("Error enviando WhatsApp a +{$numero}: " . $e->getMessage());
            Log::error("[LeaseNotification] Error WhatsApp {$numero}: " . $e->getMessage());
            return false;
        }
    }
}
