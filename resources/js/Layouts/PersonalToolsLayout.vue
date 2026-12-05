<script setup>
import { Head, Link } from "@inertiajs/vue3";

defineProps({ title: { type: String, required: true } });

</script>

<template>
    <Head :title="title" />
    <div class="min-h-screen touch-manipulation bg-gradient-to-b from-[#f8faff] via-[#f6f7fb] to-[#f6f7fb] text-slate-900">
        <header class="border-b border-slate-200/60 bg-white/50">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-2 px-4 py-3 sm:px-6">
                <Link :href="route('admin.personal.index')" class="mr-auto rounded-full px-3 py-1.5 text-base font-bold tracking-tight text-slate-900 transition hover:bg-white/75 focus-visible:outline focus-visible:outline-indigo-500">自分の記録</Link>
            </div>
        </header>
        <main><slot /></main>
    </div>
</template>
