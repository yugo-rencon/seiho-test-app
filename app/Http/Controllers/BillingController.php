<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class BillingController extends Controller
{
    public function checkout(Request $request)
    {
        $stripeSecret = config('services.stripe.secret');
        $scope = $this->sanitizeScope($request->query('scope'));
        $priceId = $this->resolvePriceId($scope);
        $user = $request->user();
        $returnTo = $this->sanitizeReturnTo($request->query('return_to'));
        $defaultMypageRoute = match ($scope) {
            'daigaku' => 'daigaku.mypage',
            'ippan' => 'ippan.mypage',
            'senmon' => 'senmon.mypage',
            'ouyou' => 'ouyou.mypage',
            'hengaku' => 'hengaku.mypage',
            default => 'mypage',
        };
        $defaultPricingUrl = $scope === 'daigaku'
            ? route('daigaku.pricing')
            : route('pricing', $scope === 'seiho' ? [] : ['scope' => $scope]);

        // 既購入ユーザーはStripeへ遷移させない
        if ($user && $user->hasPremiumAccess($scope)) {
            return redirect($returnTo ?: route($defaultMypageRoute))
                ->with('status', 'プレミアムプランを購入済みです。');
        }

        if (!$stripeSecret || !$priceId) {
            return back()->withErrors([
                'stripe' => 'Stripe設定が不足しています。',
            ]);
        }

        try {
            $stripe = new StripeClient($stripeSecret);
            $customerId = $this->resolveStripeCustomerId($stripe, $user);

            $session = $stripe->checkout->sessions->create([
                'mode' => 'payment',
                'line_items' => [
                    [
                        'price' => $priceId,
                        'quantity' => 1,
                    ],
                ],
                'customer' => $customerId,
                'client_reference_id' => (string) $user->id,
                'metadata' => [
                    'user_id' => (string) $user->id,
                    'plan' => 'premium',
                    'scope' => $scope,
                    'purchase_amount_yen' => (string) config("services.stripe.purchase_amounts.{$scope}"),
                ],
                'success_url' => $this->appendQueryToUrl(
                    $returnTo ? url($returnTo) : route($defaultMypageRoute),
                    ['checkout' => 'success', 'session_id' => '{CHECKOUT_SESSION_ID}'],
                ),
                'cancel_url' => $this->appendQueryToUrl(
                    $returnTo ? url($returnTo) : $defaultPricingUrl,
                    ['checkout' => 'cancel'],
                ),
            ]);

            return Inertia::location($session->url);
        } catch (ApiErrorException $e) {
            return back()->withErrors([
                'stripe' => '決済ページの作成に失敗しました。時間をおいて再度お試しください。',
            ]);
        }
    }

    private function resolveStripeCustomerId(StripeClient $stripe, $user): string
    {
        if (!empty($user->stripe_customer_id)) {
            return (string) $user->stripe_customer_id;
        }

        $customer = $stripe->customers->create([
            'email' => $user->email,
            'metadata' => [
                'user_id' => (string) $user->id,
            ],
        ]);

        $user->stripe_customer_id = (string) $customer->id;
        $user->save();

        return (string) $customer->id;
    }

    private function sanitizeReturnTo(?string $returnTo): ?string
    {
        if (!$returnTo) {
            return null;
        }

        if (!str_starts_with($returnTo, '/')) {
            return null;
        }

        if (str_starts_with($returnTo, '//')) {
            return null;
        }

        return $returnTo;
    }

    private function sanitizeScope(?string $scope): string
    {
        return in_array($scope, ['seiho', 'daigaku', 'ippan', 'senmon', 'ouyou', 'hengaku', 'basic'], true) ? $scope : 'seiho';
    }

    private function resolvePriceId(string $scope): ?string
    {
        return match ($scope) {
            'daigaku' => config('services.stripe.price_daigaku_premium')
                ?: config('services.stripe.price_premium'),
            'ippan' => config('services.stripe.price_ippan_premium'),
            'senmon' => config('services.stripe.price_senmon_premium'),
            'ouyou' => config('services.stripe.price_ouyou_premium'),
            'hengaku' => config('services.stripe.price_hengaku_premium'),
            'basic' => config('services.stripe.price_basic_premium'),
            default => config('services.stripe.price_seiho_premium')
                ?: config('services.stripe.price_premium'),
        };
    }

    private function appendQueryToUrl(string $url, array $query): string
    {
        $separator = str_contains($url, '?') ? '&' : '?';
        return $url . $separator . http_build_query($query);
    }
}
