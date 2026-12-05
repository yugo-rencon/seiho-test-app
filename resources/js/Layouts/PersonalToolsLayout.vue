<script setup>
import { Head, Link } from "@inertiajs/vue3";

defineProps({ title: { type: String, required: true } });

</script>

<template>
    <Head :title="title" />
    <div class="min-h-screen bg-[#f5f7fc] text-slate-900">
        <header class="border-b border-white/80 bg-gradient-to-r from-teal-50/90 via-white/70 to-indigo-50/90 shadow-[0_4px_20px_rgba(46,59,114,0.06)]">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-2 px-4 py-3 sm:px-6">
                <Link :href="route('admin.personal.index')" class="mr-auto rounded-full px-3 py-1.5 text-base font-bold tracking-tight text-slate-900 transition hover:bg-white/75 focus-visible:outline focus-visible:outline-indigo-500">自分の記録</Link>
            </div>
        </header>
        <main><slot /></main>
    </div>
</template>
