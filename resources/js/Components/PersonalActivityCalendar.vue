<script setup>
defineProps({
    cells: { type: Array, required: true },
    selectedDate: { type: String, required: true },
    today: { type: String, required: true },
    disabled: { type: Boolean, default: false },
});

defineEmits(["select"]);
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-indigo-100 bg-white/60">
        <div class="grid grid-cols-7 border-b border-indigo-100 bg-indigo-50/70 text-center text-[10px] font-semibold text-slate-600 sm:text-xs">
            <div v-for="weekday in ['日', '月', '火', '水', '木', '金', '土']" :key="weekday" class="py-2">
                {{ weekday }}
            </div>
        </div>
        <div class="grid grid-cols-7 gap-px bg-indigo-100/70">
            <div v-for="cell in cells" :key="cell.key" class="min-h-[4rem] min-w-0 p-0.5 sm:min-h-[5rem] sm:p-1" :class="cell.empty ? 'bg-slate-50' : 'bg-white/75'">
                <button
                    v-if="!cell.empty"
                    type="button"
                    class="flex h-full w-full flex-col items-start gap-0.5 rounded-lg p-0.5 text-left transition hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--category-accent)] sm:p-1"
                    :class="{ 'ring-1 ring-inset ring-[var(--category-accent)]': selectedDate === cell.date }"
                    :aria-pressed="selectedDate === cell.date"
                    :aria-current="cell.date === today ? 'date' : undefined"
                    :disabled="disabled"
                    @click="$emit('select', cell.date)"
                >
                    <span class="text-xs font-bold leading-4 text-slate-800 sm:text-sm sm:leading-5">{{ cell.day }}</span>
                    <span
                        v-for="entry in cell.entries"
                        :key="entry.key"
                        :title="entry.description"
                        class="flex max-w-full items-center gap-0.5 calendar-badge rounded-md px-0.5 text-[9px] font-semibold leading-4 sm:gap-1 sm:px-1.5 sm:text-xs"
                    >
                        <span class="sr-only">{{ entry.description }}</span>
                        <span v-if="entry.shortLabel" class="shrink-0 sm:hidden" aria-hidden="true">{{ entry.shortLabel }}</span>
                        <span class="truncate" :class="{ 'hidden sm:inline': entry.shortLabel }" aria-hidden="true">{{ entry.label }}</span>
                        <span v-if="entry.value != null" class="shrink-0 tabular-nums" aria-hidden="true">{{ entry.value }}</span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</template>


<style scoped>
.calendar-badge {
    background: var(--category-tint, #e8ecf8);
    color: var(--category-accent, #354168);
}
</style>
