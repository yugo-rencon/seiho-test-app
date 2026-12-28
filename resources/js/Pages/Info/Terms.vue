<script setup>
import SeihoTestLayout from "@/Layouts/SeihoTestLayout.vue";
</script>

<template>
    <SeihoTestLayout title="利用規約">
        <div class="container mx-auto px-5 sm:px-6 max-w-4xl py-12 md:py-16">
            <section class="border-b border-gray-100 pb-8">
                <p class="text-sm font-semibold text-purple-700">Terms</p>
                <h1 class="mt-3 text-3xl md:text-4xl font-bold text-gray-900">
                    利用規約
                </h1>
                <p class="mt-4 text-base text-gray-600">
                    本規約は、当サイトの利用条件を定めるものです。ご利用の前に必ずお読みください。
                </p>
            </section>

            <section class="mt-8 space-y-6 text-sm text-gray-700 leading-relaxed">
                <div>
                    <h2 class="text-base font-bold text-gray-900">第1条（適用）</h2>
                    <p class="mt-2">
                        本規約は、当サイトが提供する各サービス（生保講座過去問解説、生命保険大学課程 過去問解説、生命保険一般課程 過去問解説、生命保険専門課程 過去問解説、生命保険応用課程 過去問解説、変額保険販売資格 過去問解説<template v-if="route().has('gaika.index')">、外貨建保険販売資格 過去問解説</template>）に適用されます。ユーザーは、本規約に同意したうえで当サイトを利用するものとします。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第2条（アカウント管理）</h2>
                    <p class="mt-2">
                        ユーザーは、自己の責任でログイン情報を管理するものとし、第三者への貸与・譲渡・共有をしてはなりません。アカウントの不正利用により生じた損害について、当サイトは故意または重過失がある場合を除き責任を負いません。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第3条（料金・決済・提供時期）</h2>
                    <p class="mt-2">
                        プレミアムプランは買い切り型デジタルコンテンツです。決済はStripeを利用し、決済完了後にプレミアム対象コンテンツを閲覧できます。料金・対象範囲は各サービス（生保講座 / 生命保険大学課程 / 生命保険一般課程 / 生命保険専門課程 / 生命保険応用課程 / 変額保険販売資格<template v-if="route().has('gaika.index')"> / 外貨建保険販売資格</template>）の料金ページおよび特定商取引法に基づく表記に従います。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第4条（返品・返金）</h2>
                    <p class="mt-2">
                        デジタルコンテンツの性質上、決済完了後の返品・返金は原則受け付けません。法令上必要な場合を除きます。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第5条（禁止事項）</h2>
                    <p class="mt-2">
                        ユーザーは以下の行為をしてはなりません。
                    </p>
                    <ul class="mt-2 list-disc list-inside space-y-1">
                        <li>法令または公序良俗に反する行為</li>
                        <li>当サイトの運営を妨害する行為</li>
                        <li>コンテンツの無断転載、複製、再配布、商用利用</li>
                        <li>第三者または当サイトの権利・利益を侵害する行為</li>
                        <li>不正アクセス、またはこれを試みる行為</li>
                    </ul>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第6条（知的財産権）</h2>
                    <p class="mt-2">
                        当サイトに掲載される文章・構成・デザイン・画像等の知的財産権は、当サイト運営者または正当な権利者に帰属します。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第7条（免責事項）</h2>
                    <p class="mt-2">
                        当サイトは、掲載情報の正確性・完全性・有用性を保証するものではありません。ユーザーが当サイトを利用して被った損害について、当サイトは故意または重過失がある場合を除き責任を負いません。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第8条（サービスの停止・変更）</h2>
                    <p class="mt-2">
                        当サイトは、メンテナンス・障害対応・運営上の必要その他の理由により、ユーザーへの事前通知なくサービスの全部または一部を変更・停止できるものとします。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第9条（規約の変更）</h2>
                    <p class="mt-2">
                        当サイトは必要に応じて本規約を変更できます。変更後の規約は、本ページに掲載した時点で効力を生じます。
                    </p>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-900">第10条（準拠法・管轄）</h2>
                    <p class="mt-2">
                        本規約は日本法に準拠します。当サイトの利用に関して紛争が生じた場合、運営者所在地を管轄する裁判所を第一審の専属的合意管轄とします。
                    </p>
                </div>
            </section>

            <div class="mt-10 text-xs text-gray-500 border-t border-gray-100 pt-4">
                最終更新日：2026年3月26日
            </div>
        </div>
    </SeihoTestLayout>
</template>
