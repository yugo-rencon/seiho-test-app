<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\PersonalAdminController;
use App\Http\Controllers\Admin\EnglishBookAdminController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\StudyProgressController;
use App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'index'])->name('tests.index');
Route::get('tests', function () {
    return response()->view('errors.410', [], 410);
});
if (config('app.gaika_enabled')) {
    Route::inertia('gaika', 'Gaika/Index')->name('gaika.index');
    Route::inertia('gaika/2026-h1-a', 'Gaika/Tests/Gaika2026h1a')->name('gaika2026h1a');
    Route::inertia('gaika/2026-h1-b', 'Gaika/Tests/Gaika2026h1b')->name('gaika2026h1b');
    Route::inertia('gaika/2025-h2-a', 'Gaika/Tests/Gaika2025h2a')->name('gaika2025h2a');
    Route::inertia('gaika/2025-h2-b', 'Gaika/Tests/Gaika2025h2b')->name('gaika2025h2b');
    Route::inertia('gaika/2025-h2-c', 'Gaika/Tests/Gaika2025h2c')->name('gaika2025h2c');
    Route::inertia('gaika/2025-h2-d', 'Gaika/Tests/Gaika2025h2d')->name('gaika2025h2d');
    Route::prefix('gaika')->name('gaika.')->group(function () {
        Route::inertia('pricing', 'Info/Pricing', ['scope' => 'gaika'])->name('pricing');
        Route::get('policy', [TestController::class, 'policy'])->name('policy');
        Route::get('terms', [TestController::class, 'terms'])->name('terms');
        Route::get('tokusho', [TestController::class, 'tokusho'])->name('tokusho');
        Route::get('faq', [TestController::class, 'faq'])->name('faq');
    });
    Route::get('gaika/contact', [ContactController::class, 'index'])->name('gaika.contact.index');
    Route::post('gaika/contact', [ContactController::class, 'store'])
        ->middleware('throttle:10,1')->name('gaika.contact.store');
}
Route::get('hengaku', [TestController::class, 'hengakuIndex'])->name('hengaku.index');
Route::get('hengaku/2024-h1-a', [TestController::class, 'hengaku2024h1a'])->name('hengaku2024h1a');
Route::get('hengaku/2024-h1-b', [TestController::class, 'hengaku2024h1b'])->name('hengaku2024h1b');
Route::get('hengaku/2024-h2-a', [TestController::class, 'hengaku2024h2a'])->name('hengaku2024h2a');
Route::get('hengaku/2024-h2-b', [TestController::class, 'hengaku2024h2b'])->name('hengaku2024h2b');
Route::get('hengaku/2024-h2-c', [TestController::class, 'hengaku2024h2c'])->name('hengaku2024h2c');
Route::get('hengaku/2024-h2-d', [TestController::class, 'hengaku2024h2d'])->name('hengaku2024h2d');
Route::get('hengaku/2023-h1-a', [TestController::class, 'hengaku2023h1a'])->name('hengaku2023h1a');
Route::get('hengaku/2023-h1-b', [TestController::class, 'hengaku2023h1b'])->name('hengaku2023h1b');
Route::get('hengaku/2023-h2-a', [TestController::class, 'hengaku2023h2a'])->name('hengaku2023h2a');
Route::get('hengaku/2023-h2-b', [TestController::class, 'hengaku2023h2b'])->name('hengaku2023h2b');
Route::get('hengaku/2023-h2-c', [TestController::class, 'hengaku2023h2c'])->name('hengaku2023h2c');
Route::get('hengaku/2023-h2-d', [TestController::class, 'hengaku2023h2d'])->name('hengaku2023h2d');
Route::get('hengaku/2025-h1-a', [TestController::class, 'hengaku2025h1a'])->name('hengaku2025h1a');
Route::get('hengaku/2025-h1-b', [TestController::class, 'hengaku2025h1b'])->name('hengaku2025h1b');
Route::get('hengaku/2026-h1-a', [TestController::class, 'hengaku2026h1a'])->name('hengaku2026h1a');
Route::get('hengaku/2026-h1-b', [TestController::class, 'hengaku2026h1b'])->name('hengaku2026h1b');
Route::get('hengaku/2025-h2-a', [TestController::class, 'hengaku2025h2a'])->name('hengaku2025h2a');
Route::get('hengaku/2025-h2-b', [TestController::class, 'hengaku2025h2b'])->name('hengaku2025h2b');
Route::get('hengaku/2025-h2-c', [TestController::class, 'hengaku2025h2c'])->name('hengaku2025h2c');
Route::get('hengaku/2025-h2-d', [TestController::class, 'hengaku2025h2d'])->name('hengaku2025h2d');
Route::get('daigaku', [TestController::class, 'daigakuIndex'])->name('daigaku.index');
Route::get('senmon', [TestController::class, 'senmonIndex'])->name('senmon.index');
Route::get('senmon/{year}-{period}-{form}', [TestController::class, 'senmonTest'])
    ->where([
        'year' => '202[1-6]',
        'period' => 'h[12]',
        'form' => '[a-dA-D]',
    ])
    ->name('senmon.test');
Route::get('ouyou', [TestController::class, 'ouyouIndex'])->name('ouyou.index');
Route::get('ouyou/{year}-{period}-{form}', [TestController::class, 'ouyouTest'])
    ->where([
        'year' => '202[1-6]',
        'period' => 'h[12]',
        'form' => '[a-dA-D]',
    ])
    ->name('ouyou.test');
Route::get('ippan', [TestController::class, 'ippanIndex'])->name('ippan.index');
Route::get('ippan/{year}-{months}-{form}', [TestController::class, 'ippanTest'])
    ->where([
        'year' => '202[1-6]',
        'months' => '(1-6|7-12)',
        'form' => '[a-eA-E]',
    ])
    ->name('ippan.test');
Route::get('daigaku/pricing', [TestController::class, 'daigakuPricing'])->name('daigaku.pricing');
Route::get('daigaku/policy', [TestController::class, 'policy'])->name('daigaku.policy');
Route::get('daigaku/terms', [TestController::class, 'terms'])->name('daigaku.terms');
Route::get('daigaku/tokusho', [TestController::class, 'tokusho'])->name('daigaku.tokusho');
Route::get('senmon/policy', [TestController::class, 'policy'])->name('senmon.policy');
Route::get('senmon/terms', [TestController::class, 'terms'])->name('senmon.terms');
Route::get('senmon/tokusho', [TestController::class, 'tokusho'])->name('senmon.tokusho');
Route::get('ouyou/policy', [TestController::class, 'policy'])->name('ouyou.policy');
Route::get('ouyou/terms', [TestController::class, 'terms'])->name('ouyou.terms');
Route::get('ouyou/tokusho', [TestController::class, 'tokusho'])->name('ouyou.tokusho');
Route::get('ippan/policy', [TestController::class, 'policy'])->name('ippan.policy');
Route::get('ippan/terms', [TestController::class, 'terms'])->name('ippan.terms');
Route::get('ippan/tokusho', [TestController::class, 'tokusho'])->name('ippan.tokusho');
Route::get('hengaku/policy', [TestController::class, 'policy'])->name('hengaku.policy');
Route::get('hengaku/terms', [TestController::class, 'terms'])->name('hengaku.terms');
Route::get('hengaku/tokusho', [TestController::class, 'tokusho'])->name('hengaku.tokusho');
Route::get('hengaku/faq', [TestController::class, 'faq'])->name('hengaku.faq');
Route::get('daigaku/shikumi-kojin2026a', [TestController::class, 'daigakuShikumiKojin2026a'])->name('daigaku.shikumi-kojin2026a');
Route::get('daigaku/shikumi-kojin2026b', [TestController::class, 'daigakuShikumiKojin2026b'])->name('daigaku.shikumi-kojin2026b');
Route::get('daigaku/shikumi-kojin2026c', [TestController::class, 'daigakuShikumiKojin2026c'])->name('daigaku.shikumi-kojin2026c');
Route::get('daigaku/shikumi-kojin2025a', [TestController::class, 'daigakuShikumiKojin2025a'])->name('daigaku.shikumi-kojin2025a');
Route::get('daigaku/shikumi-kojin2025b', [TestController::class, 'daigakuShikumiKojin2025b'])->name('daigaku.shikumi-kojin2025b');
Route::get('daigaku/shikumi-kojin2025c', [TestController::class, 'daigakuShikumiKojin2025c'])->name('daigaku.shikumi-kojin2025c');
Route::get('daigaku/shikumi-kojin2024a', [TestController::class, 'daigakuShikumiKojin2024a'])->name('daigaku.shikumi-kojin2024a');
Route::get('daigaku/shikumi-kojin2024b', [TestController::class, 'daigakuShikumiKojin2024b'])->name('daigaku.shikumi-kojin2024b');
Route::get('daigaku/shikumi-kojin2024c', [TestController::class, 'daigakuShikumiKojin2024c'])->name('daigaku.shikumi-kojin2024c');
Route::get('daigaku/shikumi-kojin2023a', [TestController::class, 'daigakuShikumiKojin2023a'])->name('daigaku.shikumi-kojin2023a');
Route::get('daigaku/shikumi-kojin2023b', [TestController::class, 'daigakuShikumiKojin2023b'])->name('daigaku.shikumi-kojin2023b');
Route::get('daigaku/shikumi-kojin2023c', [TestController::class, 'daigakuShikumiKojin2023c'])->name('daigaku.shikumi-kojin2023c');
Route::get('daigaku/shikumi-kojin2022a', [TestController::class, 'daigakuShikumiKojin2022a'])->name('daigaku.shikumi-kojin2022a');
Route::get('daigaku/shikumi-kojin2022b', [TestController::class, 'daigakuShikumiKojin2022b'])->name('daigaku.shikumi-kojin2022b');
Route::get('daigaku/shikumi-kojin2022c', [TestController::class, 'daigakuShikumiKojin2022c'])->name('daigaku.shikumi-kojin2022c');
Route::get('daigaku/shikumi-kojin2021a', [TestController::class, 'daigakuShikumiKojin2021a'])->name('daigaku.shikumi-kojin2021a');
Route::get('daigaku/shikumi-kojin2021b', [TestController::class, 'daigakuShikumiKojin2021b'])->name('daigaku.shikumi-kojin2021b');
Route::get('daigaku/shikumi-kojin2021c', [TestController::class, 'daigakuShikumiKojin2021c'])->name('daigaku.shikumi-kojin2021c');
Route::get('daigaku/fp2026a', [TestController::class, 'daigakuFpCompliance2026a'])->name('daigaku.fp2026a');
Route::get('daigaku/fp2026b', [TestController::class, 'daigakuFpCompliance2026b'])->name('daigaku.fp2026b');
Route::get('daigaku/fp2026c', [TestController::class, 'daigakuFpCompliance2026c'])->name('daigaku.fp2026c');
Route::get('daigaku/fp2025a', [TestController::class, 'daigakuFpCompliance2025a'])->name('daigaku.fp2025a');
Route::get('daigaku/fp2025b', [TestController::class, 'daigakuFpCompliance2025b'])->name('daigaku.fp2025b');
Route::get('daigaku/fp2025c', [TestController::class, 'daigakuFpCompliance2025c'])->name('daigaku.fp2025c');
Route::get('daigaku/fp2024a', [TestController::class, 'daigakuFpCompliance2024a'])->name('daigaku.fp2024a');
Route::get('daigaku/fp2024b', [TestController::class, 'daigakuFpCompliance2024b'])->name('daigaku.fp2024b');
Route::get('daigaku/fp2024c', [TestController::class, 'daigakuFpCompliance2024c'])->name('daigaku.fp2024c');
Route::get('daigaku/fp2023a', [TestController::class, 'daigakuFpCompliance2023a'])->name('daigaku.fp2023a');
Route::get('daigaku/fp2023b', [TestController::class, 'daigakuFpCompliance2023b'])->name('daigaku.fp2023b');
Route::get('daigaku/fp2023c', [TestController::class, 'daigakuFpCompliance2023c'])->name('daigaku.fp2023c');
Route::get('daigaku/zei2026a', [TestController::class, 'daigakuZei2026a'])->name('daigaku.zei2026a');
Route::get('daigaku/zei2026b', [TestController::class, 'daigakuZei2026b'])->name('daigaku.zei2026b');
Route::get('daigaku/zei2026c', [TestController::class, 'daigakuZei2026c'])->name('daigaku.zei2026c');
Route::get('daigaku/zei2025a', [TestController::class, 'daigakuZei2025a'])->name('daigaku.zei2025a');
Route::get('daigaku/zei2025b', [TestController::class, 'daigakuZei2025b'])->name('daigaku.zei2025b');
Route::get('daigaku/zei2025c', [TestController::class, 'daigakuZei2025c'])->name('daigaku.zei2025c');
Route::get('daigaku/zei2024a', [TestController::class, 'daigakuZei2024a'])->name('daigaku.zei2024a');
Route::get('daigaku/zei2024b', [TestController::class, 'daigakuZei2024b'])->name('daigaku.zei2024b');
Route::get('daigaku/zei2024c', [TestController::class, 'daigakuZei2024c'])->name('daigaku.zei2024c');
Route::get('daigaku/zei2023a', [TestController::class, 'daigakuZei2023a'])->name('daigaku.zei2023a');
Route::get('daigaku/zei2023b', [TestController::class, 'daigakuZei2023b'])->name('daigaku.zei2023b');
Route::get('daigaku/zei2023c', [TestController::class, 'daigakuZei2023c'])->name('daigaku.zei2023c');
Route::get('daigaku/sisan2026a', [TestController::class, 'daigakuSisan2026a'])->name('daigaku.sisan2026a');
Route::get('daigaku/sisan2026b', [TestController::class, 'daigakuSisan2026b'])->name('daigaku.sisan2026b');
Route::get('daigaku/sisan2026c', [TestController::class, 'daigakuSisan2026c'])->name('daigaku.sisan2026c');
Route::get('daigaku/sisan2025a', [TestController::class, 'daigakuSisan2025a'])->name('daigaku.sisan2025a');
Route::get('daigaku/sisan2025b', [TestController::class, 'daigakuSisan2025b'])->name('daigaku.sisan2025b');
Route::get('daigaku/sisan2025c', [TestController::class, 'daigakuSisan2025c'])->name('daigaku.sisan2025c');
Route::get('daigaku/sisan2024a', [TestController::class, 'daigakuSisan2024a'])->name('daigaku.sisan2024a');
Route::get('daigaku/sisan2024b', [TestController::class, 'daigakuSisan2024b'])->name('daigaku.sisan2024b');
Route::get('daigaku/sisan2024c', [TestController::class, 'daigakuSisan2024c'])->name('daigaku.sisan2024c');
Route::get('daigaku/sisan2023a', [TestController::class, 'daigakuSisan2023a'])->name('daigaku.sisan2023a');
Route::get('daigaku/sisan2023b', [TestController::class, 'daigakuSisan2023b'])->name('daigaku.sisan2023b');
Route::get('daigaku/sisan2023c', [TestController::class, 'daigakuSisan2023c'])->name('daigaku.sisan2023c');
Route::get('daigaku/kigyo2025a', [TestController::class, 'daigakuKigyo2025a'])->name('daigaku.kigyo2025a');
Route::get('daigaku/kigyo2025b', [TestController::class, 'daigakuKigyo2025b'])->name('daigaku.kigyo2025b');
Route::get('daigaku/kigyo2025c', [TestController::class, 'daigakuKigyo2025c'])->name('daigaku.kigyo2025c');
Route::get('daigaku/kigyo2024a', [TestController::class, 'daigakuKigyo2024a'])->name('daigaku.kigyo2024a');
Route::get('daigaku/kigyo2024b', [TestController::class, 'daigakuKigyo2024b'])->name('daigaku.kigyo2024b');
Route::get('daigaku/kigyo2024c', [TestController::class, 'daigakuKigyo2024c'])->name('daigaku.kigyo2024c');
Route::get('daigaku/kigyo2023a', [TestController::class, 'daigakuKigyo2023a'])->name('daigaku.kigyo2023a');
Route::get('daigaku/kigyo2023b', [TestController::class, 'daigakuKigyo2023b'])->name('daigaku.kigyo2023b');
Route::get('daigaku/kigyo2023c', [TestController::class, 'daigakuKigyo2023c'])->name('daigaku.kigyo2023c');
Route::get('daigaku/syakai2025a', [TestController::class, 'daigakuSyakai2025a'])->name('daigaku.syakai2025a');
Route::get('daigaku/syakai2025b', [TestController::class, 'daigakuSyakai2025b'])->name('daigaku.syakai2025b');
Route::get('daigaku/syakai2025c', [TestController::class, 'daigakuSyakai2025c'])->name('daigaku.syakai2025c');
Route::get('daigaku/syakai2024a', [TestController::class, 'daigakuSyakai2024a'])->name('daigaku.syakai2024a');
Route::get('daigaku/syakai2024b', [TestController::class, 'daigakuSyakai2024b'])->name('daigaku.syakai2024b');
Route::get('daigaku/syakai2024c', [TestController::class, 'daigakuSyakai2024c'])->name('daigaku.syakai2024c');
Route::get('daigaku/syakai2023a', [TestController::class, 'daigakuSyakai2023a'])->name('daigaku.syakai2023a');
Route::get('daigaku/syakai2023b', [TestController::class, 'daigakuSyakai2023b'])->name('daigaku.syakai2023b');
Route::get('daigaku/syakai2023c', [TestController::class, 'daigakuSyakai2023c'])->name('daigaku.syakai2023c');
Route::get('daigaku/fp2022a', [TestController::class, 'daigakuFpCompliance2022a'])->name('daigaku.fp2022a');
Route::get('daigaku/fp2022b', [TestController::class, 'daigakuFpCompliance2022b'])->name('daigaku.fp2022b');
Route::get('daigaku/fp2022c', [TestController::class, 'daigakuFpCompliance2022c'])->name('daigaku.fp2022c');
Route::get('daigaku/fp2021a', [TestController::class, 'daigakuFpCompliance2021a'])->name('daigaku.fp2021a');
Route::get('daigaku/fp2021b', [TestController::class, 'daigakuFpCompliance2021b'])->name('daigaku.fp2021b');
Route::get('daigaku/fp2021c', [TestController::class, 'daigakuFpCompliance2021c'])->name('daigaku.fp2021c');
Route::get('daigaku/zei2022a', [TestController::class, 'daigakuZei2022a'])->name('daigaku.zei2022a');
Route::get('daigaku/zei2022b', [TestController::class, 'daigakuZei2022b'])->name('daigaku.zei2022b');
Route::get('daigaku/zei2022c', [TestController::class, 'daigakuZei2022c'])->name('daigaku.zei2022c');
Route::get('daigaku/zei2021a', [TestController::class, 'daigakuZei2021a'])->name('daigaku.zei2021a');
Route::get('daigaku/zei2021b', [TestController::class, 'daigakuZei2021b'])->name('daigaku.zei2021b');
Route::get('daigaku/zei2021c', [TestController::class, 'daigakuZei2021c'])->name('daigaku.zei2021c');
Route::get('daigaku/sisan2022a', [TestController::class, 'daigakuSisan2022a'])->name('daigaku.sisan2022a');
Route::get('daigaku/sisan2022b', [TestController::class, 'daigakuSisan2022b'])->name('daigaku.sisan2022b');
Route::get('daigaku/sisan2022c', [TestController::class, 'daigakuSisan2022c'])->name('daigaku.sisan2022c');
Route::get('daigaku/sisan2021a', [TestController::class, 'daigakuSisan2021a'])->name('daigaku.sisan2021a');
Route::get('daigaku/sisan2021b', [TestController::class, 'daigakuSisan2021b'])->name('daigaku.sisan2021b');
Route::get('daigaku/sisan2021c', [TestController::class, 'daigakuSisan2021c'])->name('daigaku.sisan2021c');
Route::get('daigaku/kigyo2022a', [TestController::class, 'daigakuKigyo2022a'])->name('daigaku.kigyo2022a');
Route::get('daigaku/kigyo2022b', [TestController::class, 'daigakuKigyo2022b'])->name('daigaku.kigyo2022b');
Route::get('daigaku/kigyo2022c', [TestController::class, 'daigakuKigyo2022c'])->name('daigaku.kigyo2022c');
Route::get('daigaku/kigyo2021a', [TestController::class, 'daigakuKigyo2021a'])->name('daigaku.kigyo2021a');
Route::get('daigaku/kigyo2021b', [TestController::class, 'daigakuKigyo2021b'])->name('daigaku.kigyo2021b');
Route::get('daigaku/kigyo2021c', [TestController::class, 'daigakuKigyo2021c'])->name('daigaku.kigyo2021c');
Route::get('daigaku/syakai2022a', [TestController::class, 'daigakuSyakai2022a'])->name('daigaku.syakai2022a');
Route::get('daigaku/syakai2022b', [TestController::class, 'daigakuSyakai2022b'])->name('daigaku.syakai2022b');
Route::get('daigaku/syakai2022c', [TestController::class, 'daigakuSyakai2022c'])->name('daigaku.syakai2022c');
Route::get('daigaku/syakai2021a', [TestController::class, 'daigakuSyakai2021a'])->name('daigaku.syakai2021a');
Route::get('daigaku/syakai2021b', [TestController::class, 'daigakuSyakai2021b'])->name('daigaku.syakai2021b');
Route::get('daigaku/syakai2021c', [TestController::class, 'daigakuSyakai2021c'])->name('daigaku.syakai2021c');

Route::controller(TestController::class)->group(function () {
    // 試験科目の定義
    $subjects = [
        'souron' => [2026, 2025, 2024, 2023, 2022, 2021, 2020],   // 生命保険総論
        'keiri'  => [2026, 2025, 2024, 2023, 2022, 2021, 2020],   // 生命保険計理
        'kiken'  => [2025, 2024, 2023, 2022, 2021, 2020],   // 危険選択
        'yakkan' => [2025, 2024, 2023, 2022, 2021, 2020],   // 約款と法律
        'kaikei' => [2025, 2024, 2023, 2022, 2021, 2020],   // 生命保険会計
        'eigyo'  => [2025, 2024, 2023, 2022, 2021, 2020],   // 生命保険商品と営業
        'zeihou' => [2025, 2024, 2023, 2022, 2021, 2020],   // 生命保険と税法
        'sisan'  => [2025, 2024, 2023, 2022, 2021, 2020],   // 資産運用
    ];

    $forms = ['a', 'b', 'c'];

    // 動的にルートを生成
    foreach ($subjects as $subject => $years) {
        foreach ($years as $year) {
            foreach ($forms as $form) {
                $routeName = "{$subject}{$year}{$form}";
                Route::get($routeName, $routeName)->name($routeName);
            }
        }
    }

    // 個別ページ
    Route::get('about', 'about')->name('about');
    Route::get('faq', 'faq')->name('faq');
    Route::get('pricing', 'pricing')->name('pricing');
    Route::get('policy', 'policy')->name('policy');
    Route::get('terms', 'terms')->name('terms');
    Route::get('tokusho', 'tokusho')->name('tokusho');
    Route::redirect('updateInfo', '/', 301)->name('updateInfo');
    Route::redirect('study-method', '/', 301)->name('study-method');
});

Route::middleware('auth')->group(function () {
    Route::middleware('admin')->group(function () {
        Route::get('mypage/study-records', [TestController::class, 'studyRecords'])->name('mypage.studyRecords');
        Route::get('senmon/mypage/study-records', [TestController::class, 'studyRecords'])->name('senmon.mypage.studyRecords');
        Route::get('senmon/mypage/study-records/{attempt}', [TestController::class, 'studyRecordDetails'])->name('senmon.mypage.studyRecords.show');
        Route::get('ippan/mypage/study-records', [TestController::class, 'studyRecords'])->name('ippan.mypage.studyRecords');
        Route::get('ippan/mypage/study-records/{attempt}', [TestController::class, 'studyRecordDetails'])->name('ippan.mypage.studyRecords.show');
        Route::get('mypage/study-records/{attempt}', [TestController::class, 'studyRecordDetails'])->name('mypage.studyRecords.show');
        Route::get('study-progress/{examKey}', [StudyProgressController::class, 'show'])->where('examKey', '[A-Za-z0-9-]{1,80}')->name('studyProgress.show');
        Route::patch('study-preferences', [StudyProgressController::class, 'updatePreference'])->name('studyPreferences.update');
        Route::delete('study-progress/{examKey}', [StudyProgressController::class, 'resetAttempt'])->where('examKey', '[A-Za-z0-9-]{1,80}')->name('studyProgress.reset');
        Route::put('study-progress/{examKey}/answers/{questionNo}', [StudyProgressController::class, 'storeAnswer'])->where(['examKey' => '[A-Za-z0-9-]{1,80}', 'questionNo' => '[0-9]+'])->name('studyProgress.answers.store');
        Route::delete('study-progress/{examKey}/answers/{questionNo}', [StudyProgressController::class, 'deleteAnswer'])->where(['examKey' => '[A-Za-z0-9-]{1,80}', 'questionNo' => '[0-9]+'])->name('studyProgress.answers.delete');
    });
    Route::get('results', [TestController::class, 'mypage'])->name('results');
    Route::get('mypage', [TestController::class, 'mypage'])->name('mypage');
    Route::get('daigaku/mypage', [TestController::class, 'mypage'])->name('daigaku.mypage');
    Route::get('ippan/mypage', [TestController::class, 'mypage'])->name('ippan.mypage');
    Route::get('senmon/mypage', [TestController::class, 'mypage'])->name('senmon.mypage');
    Route::get('ouyou/mypage', [TestController::class, 'mypage'])->name('ouyou.mypage');
    Route::get('hengaku/mypage', [TestController::class, 'mypage'])->name('hengaku.mypage');
    Route::post('mypage/pass-score', [TestController::class, 'updatePassScore'])->name('mypage.passScore');
    Route::post('daigaku/mypage/pass-score', [TestController::class, 'updatePassScore'])->name('daigaku.mypage.passScore');
    Route::post('mypage/results', [TestController::class, 'updateExamResult'])->name('mypage.results');
    Route::post('daigaku/mypage/results', [TestController::class, 'updateExamResult'])->name('daigaku.mypage.results');
    Route::get('billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
});

Route::controller(ContactController::class)->group(function () {
    Route::get('contact', 'index')->name('contact.index');
    Route::post('contact', 'store')->middleware('throttle:10,1')->name('contact.store');
    Route::get('daigaku/contact', 'index')->name('daigaku.contact.index');
    Route::post('daigaku/contact', 'store')->middleware('throttle:10,1')->name('daigaku.contact.store');
    Route::get('senmon/contact', 'index')->name('senmon.contact.index');
    Route::post('senmon/contact', 'store')->middleware('throttle:10,1')->name('senmon.contact.store');
    Route::get('ouyou/contact', 'index')->name('ouyou.contact.index');
    Route::post('ouyou/contact', 'store')->middleware('throttle:10,1')->name('ouyou.contact.store');
    Route::get('ippan/contact', 'index')->name('ippan.contact.index');
    Route::post('ippan/contact', 'store')->middleware('throttle:10,1')->name('ippan.contact.store');
    Route::get('hengaku/contact', 'index')->name('hengaku.contact.index');
    Route::post('hengaku/contact', 'store')->middleware('throttle:10,1')->name('hengaku.contact.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('page-views/monthly', [AdminController::class, 'monthlyPageViews'])->name('admin.pageViews.monthly');
    Route::get('personal', [PersonalAdminController::class, 'index'])->name('admin.personal.index');
    Route::get('english-books', [EnglishBookAdminController::class, 'index'])->name('admin.englishBooks.index');
    Route::get('english-books/catalog', [EnglishBookAdminController::class, 'catalog'])->name('admin.englishBooks.catalog');
    Route::get('english-books/catalog/create', [EnglishBookAdminController::class, 'createBook'])->name('admin.englishBooks.catalog.create');
    Route::post('english-books/catalog', [EnglishBookAdminController::class, 'storeBook'])->name('admin.englishBooks.catalog.store');
    Route::post('english-books/catalog/lookup-isbn', [EnglishBookAdminController::class, 'lookupIsbn'])->name('admin.englishBooks.catalog.lookupIsbn');
    Route::post('english-books/catalog/{englishBook}/duplicate', [EnglishBookAdminController::class, 'duplicateBook'])->name('admin.englishBooks.catalog.duplicate');
    Route::post('english-books/{englishBook}/shelf', [EnglishBookAdminController::class, 'addToShelf'])->name('admin.englishBooks.shelf.store');
    Route::get('english-books/{englishBook}/cover', [EnglishBookAdminController::class, 'cover'])->name('admin.englishBooks.cover');
    Route::get('english-books/catalog/{englishBook}/edit', [EnglishBookAdminController::class, 'editBook'])->name('admin.englishBooks.catalog.edit');
    Route::post('english-books/catalog/{englishBook}', [EnglishBookAdminController::class, 'updateBook'])->name('admin.englishBooks.catalog.update');
    Route::get('english-books/{englishBook}/edit', [EnglishBookAdminController::class, 'edit'])->name('admin.englishBooks.edit');
    Route::get('english-books/{englishBook}', [EnglishBookAdminController::class, 'show'])->name('admin.englishBooks.show');
    Route::get('english-books/{englishBook}/guide', [EnglishBookAdminController::class, 'guide'])->name('admin.englishBooks.guide');
    Route::post('english-books', [EnglishBookAdminController::class, 'store'])->name('admin.englishBooks.store');
    Route::post('english-books/{englishBook}', [EnglishBookAdminController::class, 'update'])->name('admin.englishBooks.update');
    Route::delete('english-books/{englishBook}', [EnglishBookAdminController::class, 'destroy'])->name('admin.englishBooks.delete');
    Route::post('personal/study-logs', [PersonalAdminController::class, 'storeStudyLog'])->name('admin.personal.studyLogs.store');
    Route::delete('personal/study-logs/{studyLog}', [PersonalAdminController::class, 'deleteStudyLog'])->name('admin.personal.studyLogs.delete');
    Route::post('personal/exercise-logs', [PersonalAdminController::class, 'storeExerciseLog'])->name('admin.personal.exerciseLogs.store');
    Route::delete('personal/exercise-logs/{exerciseLog}', [PersonalAdminController::class, 'deleteExerciseLog'])->name('admin.personal.exerciseLogs.delete');
    Route::post('admins/{userId}/purchase-scopes', [AdminController::class, 'updateAdminPurchaseScopes'])->name('admin.admins.purchaseScopes.update');
    Route::post('adsense-revenues', [AdminController::class, 'storeAdsenseRevenue'])->name('admin.adsenseRevenues.store');
    Route::delete('adsense-revenues/{adsenseRevenueId}', [AdminController::class, 'deleteAdsenseRevenue'])->name('admin.adsenseRevenues.delete');
    Route::get('contacts', [ContactAdminController::class, 'index'])->name('admin.contacts.index');
    Route::post('contacts/{contact}/status', [ContactAdminController::class, 'updateStatus'])->name('admin.contacts.updateStatus');
    Route::post('contacts/{contact}/note', [ContactAdminController::class, 'updateNote'])->name('admin.contacts.updateNote');
    Route::post('releases/bulk', [AdminController::class, 'bulkUpdateReleases'])->name('admin.releases.bulkUpdate');
});

Route::middleware(['auth', 'admin'])->prefix('daigaku/admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('daigaku.admin.index');
    Route::get('page-views/monthly', [AdminController::class, 'monthlyPageViews'])->name('daigaku.admin.pageViews.monthly');
    Route::post('admins/{userId}/purchase-scopes', [AdminController::class, 'updateAdminPurchaseScopes'])->name('daigaku.admin.admins.purchaseScopes.update');
    Route::post('adsense-revenues', [AdminController::class, 'storeAdsenseRevenue'])->name('daigaku.admin.adsenseRevenues.store');
    Route::delete('adsense-revenues/{adsenseRevenueId}', [AdminController::class, 'deleteAdsenseRevenue'])->name('daigaku.admin.adsenseRevenues.delete');
    Route::get('contacts', [ContactAdminController::class, 'index'])->name('daigaku.admin.contacts.index');
    Route::post('contacts/{contact}/status', [ContactAdminController::class, 'updateStatus'])->name('daigaku.admin.contacts.updateStatus');
    Route::post('contacts/{contact}/note', [ContactAdminController::class, 'updateNote'])->name('daigaku.admin.contacts.updateNote');
});

Route::post('stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

require __DIR__.'/auth.php';
