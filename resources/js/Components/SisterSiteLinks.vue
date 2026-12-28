<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import { publicExamSites } from "@/constants/examSites";

const props = defineProps({
    currentSite: {
        type: String,
        default: "seiho",
    },
});

const sisterSites = computed(() => publicExamSites().filter((site) => site.key !== props.currentSite));

</script>

<template>
    <div class="mb-4 exam-links">
        <p class="mb-2 text-[11px] font-semibold tracking-wide text-gray-500">試験一覧</p>

        <div class="grid auto-cols-fr grid-flow-col gap-1 sm:gap-2">
            <Link
                v-for="site in sisterSites"
                :key="site.key"
                :href="route(site.route)"
                :aria-label="site.isNew ? `${site.label}（新着）` : site.label"
                :title="site.label"
                class="relative inline-flex min-w-0 items-center justify-center whitespace-nowrap rounded-full border border-gray-200 bg-white py-2 text-[10px] font-semibold text-gray-700 transition active:scale-[0.98]"
                :class="site.color"
            >
                <span class="exam-link-short" aria-hidden="true">{{ site.shortLabel }}</span>
                <span class="exam-link-full" aria-hidden="true">{{ site.label }}</span>
                <span
                    v-if="site.isNew"
                    aria-hidden="true"
                    class="absolute -top-1 right-0 rounded-full bg-sky-700 px-1 py-0.5 text-[7px] font-bold leading-none tracking-wide text-white shadow-sm"
                >NEW</span>
            </Link>
        </div>
    </div>
</template>

<style scoped>
.exam-links {
    container-type: inline-size;
}

.exam-link-full {
    display: none;
}

@container (min-width: 640px) {
    .exam-link-short {
        display: none;
    }

    .exam-link-full {
        display: inline;
    }
}
</style>
