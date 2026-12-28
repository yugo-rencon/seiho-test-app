<script setup>
import { Link } from "@inertiajs/vue3";
import SeihoTestLayout from "@/Layouts/SeihoTestLayout.vue";
import SisterSiteLinks from "@/Components/SisterSiteLinks.vue";
import { GAIKA_PERIODS, gaikaTestRoute } from "@/constants/gaika";

const title = "外貨建保険販売資格試験";
</script>

<template>
    <SeihoTestLayout :title="title" site-scope="gaika" noindex>
        <div class="container mx-auto my-10 max-w-6xl px-5 sm:px-6">
            <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:rounded-3xl sm:p-8">
                <div class="pointer-events-none absolute -right-24 -top-24 hidden h-56 w-56 rounded-full bg-gradient-to-br from-sky-100 to-cyan-100 opacity-40 blur-3xl md:block" />
                <div class="relative">
                    <div class="mb-4 rounded-xl border border-sky-200 bg-sky-50/80 px-3 py-2 text-center text-sky-800 sm:mb-5 sm:px-4 sm:py-3">
                        <h1 class="text-[13px] font-bold tracking-wide sm:text-sm">
                            外貨建保険販売資格の過去問解説サイト
                        </h1>
                        <div class="mt-1 flex flex-wrap items-center justify-center gap-1.5 sm:gap-3">
                            <p class="text-[10px] font-semibold text-sky-700/90 sm:text-xs">シリーズ累計ユーザー数 2,500名突破！</p>
                            <Link
                                :href="route('gaika.pricing')"
                                class="rounded-full border border-sky-200 bg-white px-2.5 py-1 text-[11px] font-bold text-sky-700 shadow-sm transition hover:bg-sky-100 sm:px-3 sm:text-xs"
                            >料金を見る <span aria-hidden="true">▶</span></Link>
                        </div>
                    </div>
                    <SisterSiteLinks current-site="gaika" class="mb-4" />

                    <div class="mt-3 divide-y divide-gray-100">
                        <section v-for="period in GAIKA_PERIODS" :key="period.id" class="py-4 md:py-5">
                            <h2 class="text-base font-bold text-gray-900 sm:text-lg">
                                {{ period.label }}
                            </h2>
                            <div class="mt-4 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-3">
                                <Link
                                    v-for="form in period.forms"
                                    :key="form"
                                    :href="route(gaikaTestRoute(period.year, period.id, form))"
                                    class="relative inline-flex w-full items-center justify-center whitespace-nowrap rounded-full border border-sky-200 bg-white px-2 py-1.5 text-[12px] font-semibold text-sky-700 transition hover:bg-sky-50 sm:w-32 sm:px-4 sm:py-2 sm:text-sm"
                                >
                                    フォーム{{ form.toUpperCase() }}
                                    <span
                                        v-if="period.year === 2026 && period.id === 'h1' && form === 'a'"
                                        class="absolute -right-1 -top-1 rounded-full bg-sky-100 px-1.5 py-0.5 text-[8px] font-bold leading-none text-sky-800 shadow-sm ring-1 ring-white sm:text-[9px]"
                                    >無料</span>
                                </Link>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </SeihoTestLayout>
</template>
