<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            DB::table('stripe_webhooks')
                ->select('id', 'payload')
                ->whereNotNull('processed_at')
                ->chunkById(500, function ($webhooks) {
                    foreach ($webhooks as $webhook) {
                        $event = json_decode($webhook->payload ?? '', true);
                        $session = $event['data']['object'] ?? [];
                        $amount = $session['amount_total'] ?? null;
                        $sessionId = $session['id'] ?? null;

                        if (!in_array($event['type'] ?? null, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)
                            || ($session['payment_status'] ?? null) !== 'paid'
                            || strtolower($session['currency'] ?? '') !== 'jpy'
                            || !is_int($amount) || $amount < 0
                            || !is_string($sessionId) || $sessionId === '') {
                            continue;
                        }

                        DB::table('purchases')
                            ->where('stripe_session_id', $sessionId)
                            ->where('status', 'paid')
                            ->whereNull('amount_yen')
                            ->update(['amount_yen' => $amount]);
                    }
                });

            // Preserve the prices previously used by the sales report when no payment total is available.
            $legacyAmount = <<<'SQL'
                CASE
                    WHEN stripe_session_id LIKE 'admin-manual-%' THEN 0
                    WHEN COALESCE(scope, 'seiho') = 'seiho' THEN CASE
                        WHEN paid_at < '2026-10-01 17:01:13' THEN 1980
                        WHEN paid_at < '2026-10-15 00:00:00' THEN 2980
                        ELSE 2480
                    END
                    WHEN scope = 'daigaku' THEN CASE
                        WHEN paid_at < '2026-05-30 17:34:32' THEN 980
                        WHEN paid_at < '2026-10-01 17:01:13' THEN 1480
                        ELSE 1980
                    END
                    WHEN scope IN ('ippan', 'senmon', 'ouyou') THEN CASE
                        WHEN paid_at < '2026-06-18 00:00:00' THEN 480
                        WHEN paid_at < '2026-10-01 17:01:13' THEN 980
                        ELSE 1280
                    END
                    WHEN scope = 'basic' THEN CASE
                        WHEN paid_at < '2026-06-18 00:00:00' THEN 980
                        ELSE 1980
                    END
                    WHEN scope = 'hengaku' THEN 1280
                    ELSE 1980
                END
                SQL;

            DB::table('purchases')
                ->where('status', 'paid')
                ->whereNull('amount_yen')
                ->update(['amount_yen' => DB::raw($legacyAmount)]);
        });
    }

    public function down(): void
    {
        // Keep recorded amounts. The column migration drops the column on rollback.
    }
};
