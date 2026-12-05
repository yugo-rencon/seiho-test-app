<script setup>
import { Head, Link } from "@inertiajs/vue3";

defineProps({ title: { type: String, required: true } });

</script>

<template>
    <Head :title="title" />
    <div class="min-h-screen overflow-x-clip touch-manipulation bg-gradient-to-b from-[#f8faff] via-[#f6f7fb] to-[#f6f7fb] text-slate-900">
        <header class="border-b border-slate-200/60 bg-white/50">
            <div class="mx-auto flex max-w-4xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ title }}</h1>
                <Link :href="route('admin.index')" class="shrink-0 rounded-md px-2 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/50 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-500">
                    管理画面
                </Link>
            </div>
        </header>
        <main><slot /></main>
    </div>
</template>
