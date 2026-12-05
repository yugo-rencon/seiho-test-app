<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { computed, nextTick, reactive, ref, watch } from "vue";
import PersonalActivityCalendar from "@/Components/PersonalActivityCalendar.vue";
import PersonalToolsLayout from "@/Layouts/PersonalToolsLayout.vue";

const props = defineProps({
    stats: {
        type: Object,
        required: true,
    },
    monthlySummaries: {
        type: Array,
        default: () => [],
    },
    dailySummaries: {
        type: Array,
        default: () => [],
    },
    studyLogsByDay: {
        type: Object,
        default: () => ({}),
    },
    totalBookReadingDuration: {
        type: String,
        default: "0分",
    },
    englishBooks: {
        type: Array,
        default: () => [],
    },
    exerciseStats: {
        type: Object,
        default: () => ({
            push_up_count: 0,
            push_up_repetitions: 0,
            squat_count: 0,
            squat_repetitions: 0,
            streak_count: 0,
            streak_until: null,
        }),
    },
    exerciseMonthlySummaries: {
        type: Array,
        default: () => [],
    },
    exerciseLogsByDay: {
        type: Object,
        default: () => ({}),
    },
});

const activeTab = ref("english");
const selectedStudyTabs = reactive({ english: "input", learning: "input" });
const activeStudyTab = computed({
    get: () => selectedStudyTabs[activeTab.value],
    set: (tab) => {
        selectedStudyTabs[activeTab.value] = tab;
    },
});
const activeExerciseTab = ref("input");

const tabs = [
    { key: "english", label: "英語" },
    { key: "exercise", label: "運動" },
    { key: "learning", label: "資格" },
];

const studyTabs = [
    { key: "input", label: "入力" },
    { key: "daily", label: "日別" },
    { key: "books", label: "洋書" },
    { key: "record", label: "記録" },
];

const exerciseTabs = [
    { key: "input", label: "入力" },
    { key: "daily", label: "日別" },
    { key: "summary", label: "記録" },
];

const exerciseActivities = [
    {
        value: "腕立て",
        statsKey: "push_up",
        accent: "bg-amber-400",
        cardClass: "border-amber-100 bg-amber-50/75 text-amber-950",
    },
    {
        value: "スクワット",
        statsKey: "squat",
        accent: "bg-emerald-400",
        cardClass: "border-emerald-100 bg-emerald-50/75 text-emerald-950",
    },
];
const exerciseStartedOnLabel = "2026/07/21";

const formatLocalDate = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
};

const formatDateParts = (year, month, day) => {
    return `${year}-${String(month).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
};

const parseDateParts = (date) => {
    const [year, month, day] = String(date || today)
        .split("-")
        .map(Number);

    return { year, month, day };
};

const today = formatLocalDate(new Date());
const selectedCalendarMonth = ref(today.slice(0, 7));
const selectedCalendarDay = ref(today);
const readingEnglishBooks = computed(() => props.englishBooks.filter((book) => book.status === "reading"));
const preferredEnglishBookId = ref("");
const selectedEnglishBookId = computed(() => {
    const selectedBook = readingEnglishBooks.value.find((book) => String(book.english_book_id) === preferredEnglishBookId.value);

    return String(selectedBook?.english_book_id ?? readingEnglishBooks.value[0]?.english_book_id ?? "");
});
const studyLogForm = useForm({
    studied_on: today,
    category: "英語",
    subcategory: "E資格",
    english_book_id: selectedEnglishBookId.value,
    set_count: 1,
});
const deleteStudyLogForm = useForm({});
const deleteExerciseLogForm = useForm({});
const pendingDeleteLog = ref(null);
const pendingDeleteDateLabel = ref("");
const datePickerOpen = ref(false);
const recordCalendarMonth = ref(today.slice(0, 7));
const selectedExerciseMonth = ref(today.slice(0, 7));
const selectedExerciseDay = ref(today);

const formatDateLabel = (date) => {
    return String(date || today).replaceAll("-", "/");
};

const formatBookDateLabel = (date) => {
    return date ? formatDateLabel(date) : "未設定";
};

const englishBookStatusClass = (status) => {
    return (
        {
            reading: "bg-orange-50 text-orange-700 ring-orange-100",
            finished: "bg-emerald-50 text-emerald-700 ring-emerald-100",
            want: "bg-gray-50 text-gray-500 ring-gray-100",
        }[status] || "bg-gray-50 text-gray-500 ring-gray-100"
    );
};

const selectEnglishBook = (bookId) => {
    preferredEnglishBookId.value = String(bookId);
    studyLogForm.clearErrors("english_book_id");
};

const recordWithEnglishBook = (bookId) => {
    activeTab.value = "english";
    activeStudyTab.value = "input";
    selectEnglishBook(bookId);
    selectCalendarDay(today);
};

const selectMainTab = (tabKey) => {
    activeTab.value = tabKey;
};

const displayStudyLogLabel = (log) => {
    if (log.category === "英語" && log.english_book_title) {
        return `英語 洋書：${log.english_book_title}`;
    }

    if (log.subcategory) {
        return `${log.category} ${log.subcategory}`;
    }

    return log.category;
};

const addDays = (date, amount) => {
    const { year, month, day } = parseDateParts(date);
    const nextDate = new Date(Date.UTC(year, month - 1, day + amount));

    return formatDateParts(nextDate.getUTCFullYear(), nextDate.getUTCMonth() + 1, nextDate.getUTCDate());
};

const moveMonth = (monthValue, amount) => {
    const [year, month] = monthValue.split("-").map(Number);
    const nextDate = new Date(Date.UTC(year, month - 1 + amount, 1));

    return formatDateParts(nextDate.getUTCFullYear(), nextDate.getUTCMonth() + 1, 1).slice(0, 7);
};

const fillCalendarTrailingCells = (cells, keyPrefix) => {
    const remaining = cells.length % 7;

    if (remaining === 0) {
        return cells;
    }

    for (let i = remaining; i < 7; i += 1) {
        cells.push({ key: `${keyPrefix}-trailing-${i}`, empty: true });
    }

    return cells;
};

const setStudyDate = (date) => {
    studyLogForm.studied_on = date || today;
    recordCalendarMonth.value = studyLogForm.studied_on.slice(0, 7);
    datePickerOpen.value = false;
};

const openDatePicker = () => {
    recordCalendarMonth.value = String(studyLogForm.studied_on || today).slice(0, 7);
    datePickerOpen.value = !datePickerOpen.value;
};

const adjustStudyDate = (amount) => {
    setStudyDate(addDays(studyLogForm.studied_on, amount));
};

const moveRecordCalendarMonth = (amount) => {
    recordCalendarMonth.value = moveMonth(recordCalendarMonth.value, amount);
};

const studyDateLabel = computed(() => {
    return formatDateLabel(studyLogForm.studied_on || today);
});

const setStudySetCount = (count) => {
    studyLogForm.set_count = Math.min(96, Math.max(1, Number(count) || 1));
};

const adjustStudySetCount = (amount) => {
    setStudySetCount((Number(studyLogForm.set_count) || 0) + amount);
    studySaved.value = false;
};

const dailySummaryByDay = computed(() => {
    return Object.fromEntries(props.dailySummaries.map((summary) => [summary.day, summary]));
});

const exerciseSummaryByDay = computed(() => {
    return Object.fromEntries(Object.entries(props.exerciseLogsByDay).map(([day, logs]) => [day, logs.filter((log) => log.completed)]));
});

const selectedDayLogs = computed(() => {
    return props.studyLogsByDay[selectedCalendarDay.value] || [];
});

const currentStudyCategory = computed(() => {
    return activeTab.value === "learning" ? "学び" : "英語";
});

const currentStudyTheme = computed(() => {
    if (currentStudyCategory.value === "学び") {
        return {
            label: "資格",
            totalLabel: "資格 累計",
            duration: props.stats.learning_duration,
            colorClass: "border-sky-100 bg-sky-50/80 text-sky-950",
            labelClass: "text-sky-700",
        };
    }

    return {
        label: "英語",
        totalLabel: "英語 累計",
        duration: props.stats.english_duration,
        colorClass: "border-orange-100 bg-orange-50/70 text-orange-950",
        labelClass: "text-orange-700",
    };
});

const selectedCurrentStudyDayLogs = computed(() => {
    return selectedDayLogs.value.filter((log) => log.category === currentStudyCategory.value);
});

const selectedExerciseDayLogs = computed(() => {
    return props.exerciseLogsByDay[selectedExerciseDay.value] || [];
});

const visibleLearningBreakdown = computed(() => {
    return (props.stats.learning_breakdown || []).filter((breakdown) => breakdown.label !== "DS検定");
});

const editableStudyLogs = computed(() => selectedCurrentStudyDayLogs.value.filter((log) => {
    if (currentStudyCategory.value === "学び") {
        return log.subcategory === "E資格";
    }

    return (Number(log.english_book_id) || null) === (Number(selectedEnglishBookId.value) || null);
}));
const editableStudyLog = computed(() => editableStudyLogs.value.length === 1 ? editableStudyLogs.value[0] : null);
const dailyStudySetCount = computed(() => selectedCurrentStudyDayLogs.value.reduce((total, log) => total + (Number(log.set_count) || 0), 0));
const selectedStudySetCount = computed(() => editableStudyLogs.value.reduce((total, log) => total + (Number(log.set_count) || 0), 0));
const studyBusy = computed(() => studyLogForm.processing || deleteStudyLogForm.processing);
const studySaved = ref(false);

const selectedDayLabel = computed(() => {
    return selectedCalendarDay.value.replaceAll("-", "/");
});

const pendingDeleteMessage = computed(() => {
    if (!pendingDeleteLog.value) {
        return "";
    }

    const categoryLabel = pendingDeleteLog.value.subcategory ? `${pendingDeleteLog.value.category} ${pendingDeleteLog.value.subcategory}` : pendingDeleteLog.value.category;

    return `${pendingDeleteDateLabel.value || selectedDayLabel.value}の${categoryLabel} ${pendingDeleteLog.value.set_count}セット`;
});

const activityMonthOptions = (summaries, selectedMonth) => {
    const months = summaries.map((summary) => ({
        value: summary.month,
        label: summary.month_label,
    }));

    for (const month of new Set([today.slice(0, 7), selectedMonth])) {
        if (!months.some(({ value }) => value === month)) {
            months.push({ value: month, label: month.replace("-", "/") });
        }
    }

    return months.sort((a, b) => b.value.localeCompare(a.value));
};

const calendarMonthOptions = computed(() => activityMonthOptions(props.monthlySummaries, selectedCalendarMonth.value));
const exerciseMonthOptions = computed(() => activityMonthOptions(props.exerciseMonthlySummaries, selectedExerciseMonth.value));

const selectedCalendarMonthIndex = computed(() => {
    return calendarMonthOptions.value.findIndex((month) => month.value === selectedCalendarMonth.value);
});

const selectedExerciseMonthIndex = computed(() => {
    return exerciseMonthOptions.value.findIndex((month) => month.value === selectedExerciseMonth.value);
});

const setCalendarMonth = (month) => {
    selectedCalendarMonth.value = month;

    const firstDayInMonth = props.dailySummaries.find((summary) => summary.day.startsWith(month));
    selectedCalendarDay.value = month === today.slice(0, 7) ? today : firstDayInMonth?.day || `${month}-01`;
};

const moveCalendarMonth = (amount) => {
    const nextIndex = selectedCalendarMonthIndex.value + amount;

    if (nextIndex < 0 || nextIndex >= calendarMonthOptions.value.length) {
        return;
    }

    setCalendarMonth(calendarMonthOptions.value[nextIndex].value);
};

const setExerciseMonth = (month) => {
    selectedExerciseMonth.value = month;

    const firstDayInMonth = Object.keys(props.exerciseLogsByDay)
        .sort()
        .find((day) => day.startsWith(month));
    selectedExerciseDay.value = month === today.slice(0, 7) ? today : firstDayInMonth || `${month}-01`;
};

const moveExerciseMonth = (amount) => {
    const nextIndex = selectedExerciseMonthIndex.value + amount;

    if (nextIndex < 0 || nextIndex >= exerciseMonthOptions.value.length) {
        return;
    }

    setExerciseMonth(exerciseMonthOptions.value[nextIndex].value);
};

const buildActivityCalendar = (selectedMonth, entriesForDate) => {
    const [year, month] = selectedMonth.split("-").map(Number);
    const firstDate = new Date(Date.UTC(year, month - 1, 1));
    const lastDate = new Date(Date.UTC(year, month, 0));
    const cells = [];

    for (let i = 0; i < firstDate.getUTCDay(); i += 1) {
        cells.push({ key: `empty-${i}`, empty: true });
    }

    for (let day = 1; day <= lastDate.getUTCDate(); day += 1) {
        const date = formatDateParts(year, month, day);
        cells.push({ key: date, date, day, entries: entriesForDate(date) });
    }

    return fillCalendarTrailingCells(cells, "activity-calendar");
};

const calendarCells = computed(() => {
    const isLearning = currentStudyCategory.value === "学び";
    const label = isLearning ? "資格" : "英語";
    const field = isLearning ? "learning_sets" : "english_sets";

    return buildActivityCalendar(selectedCalendarMonth.value, (date) => {
        const value = dailySummaryByDay.value[date]?.[field];
        return value > 0 ? [{ key: field, label, value, description: `${label} ${value}セット` }] : [];
    });
});

const exerciseCalendarCells = computed(() => buildActivityCalendar(selectedExerciseMonth.value, (date) =>
    (exerciseSummaryByDay.value[date] || []).map((log) => ({
        key: log.id,
        label: log.activity,
        value: log.repetitions,
        description: log.repetitions == null ? log.activity : `${log.activity} ${log.repetitions}回`,
    })),
));

const recordCalendarCells = computed(() => {
    const [year, month] = recordCalendarMonth.value.split("-").map(Number);
    const firstDate = new Date(Date.UTC(year, month - 1, 1));
    const lastDate = new Date(Date.UTC(year, month, 0));
    const cells = [];

    for (let i = 0; i < firstDate.getUTCDay(); i += 1) {
        cells.push({ key: `record-empty-${i}`, empty: true });
    }

    for (let day = 1; day <= lastDate.getUTCDate(); day += 1) {
        const date = formatDateParts(year, month, day);
        cells.push({
            key: `record-${date}`,
            date,
            day,
        });
    }

    return fillCalendarTrailingCells(cells, "record-calendar");
});

const submitStudyLog = () => {
    if (studyBusy.value || (studyLogForm.category === "英語" && !selectedEnglishBookId.value)) {
        return;
    }

    studyLogForm.post(route("admin.personal.studyLogs.store"), {
        preserveScroll: true,
        onSuccess: async () => {
            await nextTick();
            studySaved.value = true;
        },
    });
};

watch(
    [selectedCalendarDay, currentStudyCategory, selectedEnglishBookId, editableStudyLog, selectedStudySetCount],
    () => {
        studyLogForm.studied_on = selectedCalendarDay.value;
        studyLogForm.category = currentStudyCategory.value;
        studyLogForm.english_book_id = studyLogForm.category === "英語" ? selectedEnglishBookId.value : "";
        setStudySetCount(selectedStudySetCount.value || 1);
        studyLogForm.clearErrors();
        studySaved.value = false;
    },
    { immediate: true },
);

const selectCalendarDay = (date) => {
    if (!date) {
        return;
    }

    selectedCalendarDay.value = date;
    selectedCalendarMonth.value = date.slice(0, 7);
};

const selectExerciseDay = (date) => {
    if (!date) {
        return;
    }

    selectedExerciseDay.value = date;
    selectedExerciseMonth.value = date.slice(0, 7);
};

const exerciseEntries = exerciseActivities.map((activity) => {
    const log = computed(() => selectedExerciseDayLogs.value.find((entry) => entry.activity === activity.value));
    const form = useForm({
        exercised_on: selectedExerciseDay.value,
        activity: activity.value,
        repetitions: null,
        memo: "",
    });
    const saved = ref(false);

    watch([selectedExerciseDay, () => log.value?.id, () => log.value?.repetitions, () => log.value?.memo], () => {
        form.exercised_on = selectedExerciseDay.value;
        form.repetitions = log.value?.repetitions ?? null;
        form.memo = log.value?.memo ?? "";
        form.clearErrors();
        saved.value = false;
    }, { immediate: true });

    return { activity, log, form, saved };
});

const exerciseBusy = computed(() => deleteExerciseLogForm.processing || exerciseEntries.some(({ form }) => form.processing));

const submitExerciseLog = ({ form, saved }) => {
    if (exerciseBusy.value) {
        return;
    }

    form.post(route("admin.personal.exerciseLogs.store"), {
        preserveScroll: true,
        onSuccess: async () => {
            await nextTick();
            saved.value = true;
        },
    });
};

const adjustExerciseRepetitions = ({ form, saved }, amount) => {
    form.repetitions = Math.min(99999, Math.max(1, (Number(form.repetitions) || 0) + amount));
    saved.value = false;
    form.clearErrors("repetitions");
};

const deleteExerciseLog = (log) => {
    if (exerciseBusy.value) {
        return;
    }

    deleteExerciseLogForm.delete(route("admin.personal.exerciseLogs.delete", log.id), {
        preserveScroll: true,
    });
};

const openDeleteStudyLogModal = (log, dateLabel = selectedDayLabel.value) => {
    pendingDeleteLog.value = log;
    pendingDeleteDateLabel.value = dateLabel;
};

const closeDeleteStudyLogModal = () => {
    if (deleteStudyLogForm.processing) {
        return;
    }

    pendingDeleteLog.value = null;
    pendingDeleteDateLabel.value = "";
};

const deleteStudyLog = () => {
    if (!pendingDeleteLog.value) {
        return;
    }

    deleteStudyLogForm.delete(route("admin.personal.studyLogs.delete", pendingDeleteLog.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            pendingDeleteLog.value = null;
            pendingDeleteDateLabel.value = "";
        },
    });
};
</script>

<template>
    <PersonalToolsLayout title="個人管理">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
            <div class="glass-background mb-4 space-y-4 rounded-[2rem] p-3 sm:p-6">
                <div class="flex items-center justify-between gap-3 px-1">
                    <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">個人管理</h1>
                    <Link :href="route('admin.index')" class="glass-panel shrink-0 rounded-full px-3 py-2 text-xs font-semibold text-slate-700 transition hover:text-indigo-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-500">
                        管理画面
                    </Link>
                </div>

                <nav class="glass-panel grid grid-cols-3 gap-1 rounded-full p-1 sm:w-fit" aria-label="個人管理のカテゴリー">
                    <button v-for="tab in tabs" :key="tab.key" type="button" class="min-h-[2.75rem] rounded-full px-3 py-2 text-center text-sm font-semibold transition sm:px-6" :class="activeTab === tab.key ? 'glass-selected text-indigo-950' : 'text-slate-700 hover:bg-white/60'" :aria-pressed="activeTab === tab.key" @click="selectMainTab(tab.key)">
                        {{ tab.label }}
                    </button>
                </nav>
            </div>

            <div v-if="activeTab === 'english' || activeTab === 'learning'" class="glass-background study-glass mobile-tab-content space-y-4 rounded-[2rem] p-3 sm:p-6">
                <nav class="glass-panel mobile-tab-bar grid gap-1 rounded-full p-1 text-sm font-semibold sm:w-fit" :class="activeTab === 'english' ? 'grid-cols-4' : 'grid-cols-3'" :aria-label="activeTab === 'english' ? '英語のメニュー' : '資格のメニュー'">
                    <button
                        v-for="tab in studyTabs"
                        :key="tab.key"
                        v-show="activeTab === 'english' || tab.key !== 'books'"
                        type="button"
                        class="rounded-full px-3 py-2 transition sm:px-5"
                        :class="activeStudyTab === tab.key ? 'glass-selected text-indigo-950' : 'text-slate-700 hover:bg-white/60'"
                        :aria-pressed="activeStudyTab === tab.key"
                        @click="activeStudyTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </nav>

                <section v-if="activeStudyTab === 'record'" class="study-panel mb-5 rounded-xl border border-gray-100 bg-white p-3 shadow-sm sm:p-4">
                    <div class="study-card rounded-xl border p-3" :class="currentStudyTheme.colorClass">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="text-[11px] font-bold" :class="currentStudyTheme.labelClass">{{ currentStudyTheme.totalLabel }}</p>
                            <p class="text-xl font-bold">{{ currentStudyTheme.duration }}</p>
                        </div>
                        <div v-if="currentStudyCategory === '学び' && visibleLearningBreakdown.length" class="mt-2 flex flex-wrap gap-1.5">
                            <span v-for="breakdown in visibleLearningBreakdown" :key="breakdown.label" class="inline-flex items-center gap-1 rounded-full bg-white/75 px-2 py-1 text-[11px] font-bold text-sky-800 ring-1 ring-sky-100">
                                <span>{{ breakdown.label }}</span>
                                <span class="text-sky-950">{{ breakdown.duration }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h2 class="text-sm font-bold text-gray-900">月別{{ currentStudyTheme.label }}時間</h2>
                        <div class="study-table mt-2 overflow-auto rounded-lg border border-gray-100">
                            <table class="w-full table-fixed divide-y divide-gray-100 text-[10px] sm:text-sm">
                                <colgroup>
                                    <col class="w-[34%] sm:w-auto" />
                                    <col class="w-[66%] sm:w-auto" />
                                </colgroup>
                                <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500">
                                    <tr>
                                        <th class="whitespace-nowrap px-1.5 py-2 sm:px-4 sm:py-3">月</th>
                                        <th class="whitespace-nowrap px-1 py-2 text-right sm:px-4 sm:py-3" :class="currentStudyTheme.labelClass">{{ currentStudyTheme.label }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <tr v-for="summary in monthlySummaries" :key="summary.month">
                                        <td class="whitespace-nowrap px-1.5 py-2 font-semibold text-gray-900 sm:px-4 sm:py-3">{{ summary.month_label }}</td>
                                        <td class="whitespace-nowrap px-1 py-2 text-right font-semibold sm:px-4 sm:py-3" :class="currentStudyTheme.labelClass">
                                            {{ currentStudyCategory === "学び" ? summary.learning_duration : summary.english_duration }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section v-if="activeStudyTab === 'daily'" class="space-y-4">
                    <div class="glass-panel flex justify-center rounded-full p-1 sm:mx-auto sm:w-fit">
                        <div class="grid w-full grid-cols-[2.75rem_1fr_2.75rem] gap-1 sm:w-64">
                            <button
                                type="button"
                                class="rounded-full py-2 text-sm font-bold text-slate-700 hover:bg-white/60 disabled:opacity-40"
                                :disabled="studyBusy || selectedCalendarMonthIndex >= calendarMonthOptions.length - 1"
                                @click="moveCalendarMonth(1)"
                            >
                                前
                            </button>
                            <select :value="selectedCalendarMonth" aria-label="表示する月" :disabled="studyBusy" class="rounded-full border-0 bg-white/40 py-2 text-center text-sm font-bold text-slate-900" @change="setCalendarMonth($event.target.value)">
                                <option v-for="month in calendarMonthOptions" :key="month.value" :value="month.value">
                                    {{ month.label }}
                                </option>
                            </select>
                            <button type="button" class="rounded-full py-2 text-sm font-bold text-slate-700 hover:bg-white/60 disabled:opacity-40" :disabled="studyBusy || selectedCalendarMonthIndex <= 0" @click="moveCalendarMonth(-1)">
                                次
                            </button>
                        </div>
                    </div>

                    <PersonalActivityCalendar
                        :cells="calendarCells"
                        :selected-date="selectedCalendarDay"
                        :today="today"
                        :disabled="studyBusy"
                        @select="selectCalendarDay"
                    />

                    <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ selectedDayLabel }}の記録</h3>
                            <p class="text-xs text-slate-600">合計 {{ dailyStudySetCount }}セット（{{ dailyStudySetCount * 15 }}分）</p>
                        </div>
                        <button type="button" class="glass-save rounded-full px-4 py-2 text-sm font-bold text-white" :disabled="studyBusy" @click="activeStudyTab = 'input'">この日に入力</button>
                    </div>
                </section>

                <section v-if="activeStudyTab === 'input'" class="mx-auto max-w-lg">
                    <form class="glass-panel rounded-3xl p-4 sm:p-5" @submit.prevent="submitStudyLog">
                        <div class="flex items-center justify-between gap-2">
                            <label for="study-set-count" class="flex items-center gap-2 font-bold text-slate-900">
                                <span v-if="activeTab === 'learning'" class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                                {{ activeTab === "english" ? "英語のセット数を入力" : "E資格のセット数を入力" }}
                            </label>
                            <p v-if="activeTab === 'learning' || selectedEnglishBookId" class="text-xs font-medium text-slate-600" role="status">
                                {{ studySaved ? "保存しました" : editableStudyLogs.length ? "記録済み" : "未記録" }}
                            </p>
                        </div>

                        <fieldset :disabled="studyBusy" class="mt-3 sm:max-w-lg">
                            <div class="mb-4">
                                <label for="study-input-date" class="text-xs font-semibold text-slate-600">日付</label>
                                <div class="mt-1 flex items-center gap-2">
                                    <input id="study-input-date" type="date" required :value="selectedCalendarDay" class="min-w-0 flex-1 rounded-full border-0 bg-white/60 px-3 py-2 text-sm font-semibold text-slate-900" @change="selectCalendarDay($event.target.value || ($event.target.value = selectedCalendarDay))" />
                                    <button type="button" class="glass-control shrink-0 px-3 text-xs" @click="selectCalendarDay(addDays(today, -1))">昨日</button>
                                    <button type="button" class="glass-control shrink-0 px-3 text-xs" @click="selectCalendarDay(today)">今日</button>
                                </div>
                            </div>
                            <div v-if="activeTab === 'english'" class="mb-3">
                                <div class="mb-1 flex items-center justify-between gap-2">
                                    <span id="study-english-books" class="text-xs font-semibold text-slate-600">洋書</span>
                                    <Link :href="route('admin.englishBooks.index')" class="text-xs font-semibold text-indigo-700 hover:underline">洋書管理</Link>
                                </div>
                                <div v-if="readingEnglishBooks.length" role="group" aria-labelledby="study-english-books" class="grid grid-cols-1 gap-2">
                                    <button
                                        v-for="book in readingEnglishBooks"
                                        :key="book.english_book_id"
                                        type="button"
                                        class="min-h-[2.75rem] min-w-0 break-words rounded-2xl px-3 py-2 text-left text-sm font-semibold [overflow-wrap:anywhere]"
                                        :class="selectedEnglishBookId === String(book.english_book_id) ? 'glass-selected text-indigo-950' : 'bg-white/50 text-slate-700 hover:bg-white/80'"
                                        :aria-pressed="selectedEnglishBookId === String(book.english_book_id)"
                                        @click="selectEnglishBook(book.english_book_id)"
                                    >
                                        {{ book.title }}
                                    </button>
                                </div>
                                <p v-else class="text-sm text-slate-600">洋書管理で本を「読書中」にすると記録できます。</p>
                            </div>

                            <template v-if="activeTab === 'learning' || selectedEnglishBookId">
                                <div class="grid grid-cols-[2.75rem_minmax(0,1fr)_2.75rem] items-center gap-1 rounded-full bg-white/40 p-1">
                                    <button type="button" class="glass-control" aria-label="1セット減らす" :disabled="studyLogForm.set_count <= 1" @click="adjustStudySetCount(-1)">−</button>
                                    <input id="study-set-count" v-model.number="studyLogForm.set_count" type="number" inputmode="numeric" min="1" max="96" step="1" required aria-label="セット数" class="exercise-number w-full rounded-full border-0 bg-transparent px-1 text-center text-xl font-bold tabular-nums text-slate-900" @input="studySaved = false" />
                                    <button type="button" class="glass-control" aria-label="1セット増やす" :disabled="studyLogForm.set_count >= 96" @click="adjustStudySetCount(1)">＋</button>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <button type="button" class="glass-control px-3 text-xs" :disabled="studyLogForm.set_count >= 96" @click="adjustStudySetCount(2)">+2セット</button>
                                    <button type="submit" class="glass-save min-h-[2.75rem] flex-1 rounded-full px-3 py-2 text-sm font-bold text-white">
                                        {{ studyLogForm.processing ? "保存中" : editableStudyLogs.length ? "更新" : "保存" }}
                                    </button>
                                </div>
                            </template>
                        </fieldset>
                        <p v-for="(error, field) in studyLogForm.errors" :key="field" role="alert" class="mt-2 text-xs text-rose-800">{{ error }}</p>
                    </form>
                </section>

                <section v-if="activeStudyTab === 'daily' && selectedCurrentStudyDayLogs.length" class="glass-panel rounded-3xl p-4 sm:p-5">
                    <h4 class="text-sm font-bold text-slate-900">保存済みの内訳</h4>
                    <ul class="mt-2 divide-y divide-slate-200">
                        <li v-for="log in selectedCurrentStudyDayLogs" :key="log.id" class="flex min-w-0 items-center justify-between gap-3 py-2">
                            <div class="min-w-0">
                                <p class="break-words text-sm font-bold text-slate-900">{{ displayStudyLogLabel(log) }}</p>
                                <p class="mt-0.5 text-xs text-slate-600">{{ log.set_count }}セット・{{ log.duration }}</p>
                            </div>
                            <button type="button" class="min-h-[2.75rem] shrink-0 rounded-full px-2 text-xs font-semibold text-rose-800 hover:bg-white/60" :disabled="studyBusy" @click="openDeleteStudyLogModal(log)">削除</button>
                        </li>
                    </ul>
                </section>

                <section v-if="activeTab === 'english' && activeStudyTab === 'books'" class="glass-panel mb-6 min-w-0 rounded-3xl p-3 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">洋書の読書時間</h2>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.englishBooks.index')" class="inline-flex items-center justify-center rounded-full border border-violet-100 bg-white/60 px-3 py-2 text-xs font-bold text-violet-700 transition hover:bg-violet-50"> 本棚を見る </Link>
                            <Link :href="route('admin.englishBooks.catalog')" class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white/60 px-3 py-2 text-xs font-bold text-gray-600 transition hover:bg-gray-50"> 本を追加 </Link>
                        </div>
                    </div>

                    <div class="study-card mt-4 px-4 py-4">
                        <p class="text-xs font-bold text-gray-500">洋書の累計読書時間</p>
                        <p class="mt-1 break-words text-2xl font-bold tabular-nums text-violet-950">{{ totalBookReadingDuration }}</p>
                        <p class="mt-1 text-[11px] text-gray-500">読了した本も含む、全期間の読書時間</p>
                    </div>
                    <h3 class="mt-5 text-sm font-bold text-gray-700">読書中の本</h3>

                    <div v-if="readingEnglishBooks.length > 0" class="mt-4 grid min-w-0 grid-cols-1 gap-3 md:grid-cols-2">
                        <article v-for="book in readingEnglishBooks" :key="book.english_book_id" class="study-card min-w-0 p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-bold text-gray-900 [overflow-wrap:anywhere]">{{ book.title }}</p>
                                    <p v-if="book.author" class="mt-0.5 break-words text-xs text-gray-400 [overflow-wrap:anywhere]">{{ book.author }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2 py-1 text-[10px] font-bold ring-1" :class="englishBookStatusClass(book.status)">
                                    {{ book.status_label }}
                                </span>
                            </div>
                            <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold text-gray-400">読書時間</p>
                                    <p class="mt-1 text-lg font-black text-orange-950">{{ book.total_duration }}</p>
                                </div>
                                <p class="text-[11px] font-semibold text-gray-400">{{ book.log_count }}回記録</p>
                            </div>
                            <p class="mt-2 text-[11px] leading-5 text-gray-500">開始 {{ formatBookDateLabel(book.started_on) }} / 読了 {{ formatBookDateLabel(book.finished_on) }}</p>
                            <button v-if="book.status === 'reading'" type="button" class="mt-3 inline-flex w-full items-center justify-center rounded-full border border-violet-100 bg-violet-50/60 px-3 py-2 text-xs font-bold text-violet-700 transition hover:bg-violet-100" @click="recordWithEnglishBook(book.english_book_id)">
                                この本で記録
                            </button>
                        </article>
                    </div>
                    <div v-else class="mt-4 rounded-lg border border-dashed border-violet-100 bg-white px-3 py-3 text-sm text-gray-500">
                        読書中の本はありません。本棚で読書状況を「読書中」にすると表示されます。
                        <Link :href="route('admin.englishBooks.index')" class="ml-2 font-bold text-violet-700 hover:text-violet-900"> 本棚を見る </Link>
                    </div>
                </section>
            </div>

            <div v-if="activeTab === 'exercise'" class="glass-background mobile-tab-content space-y-4 rounded-[2rem] p-3 sm:p-6">
                <nav class="glass-panel mobile-tab-bar grid grid-cols-3 gap-1 rounded-full p-1 text-sm font-semibold sm:w-fit" aria-label="運動のメニュー">
                    <button
                        v-for="tab in exerciseTabs"
                        :key="tab.key"
                        type="button"
                        class="rounded-full px-5 py-2 transition"
                        :class="activeExerciseTab === tab.key ? 'glass-selected text-indigo-950' : 'text-slate-700 hover:bg-white/60'"
                        :aria-pressed="activeExerciseTab === tab.key"
                        @click="activeExerciseTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </nav>

                <section v-if="activeExerciseTab === 'summary'" class="glass-panel rounded-3xl p-4 sm:p-5">
                    <div class="mb-3 flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 text-gray-900">
                        <p class="text-[11px] font-bold text-gray-500">開始日</p>
                        <p class="text-sm font-bold">{{ exerciseStartedOnLabel }}</p>
                    </div>
                    <div class="mb-3 rounded-xl border border-violet-100 bg-violet-50/80 px-3 py-3">
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold text-violet-700">連続記録</p>
                                <p class="mt-1 text-2xl font-black text-violet-950">{{ exerciseStats.streak_count }}日</p>
                            </div>
                            <p v-if="exerciseStats.streak_until" class="pb-1 text-[11px] font-semibold text-violet-500">{{ String(exerciseStats.streak_until).replaceAll("-", "/") }} まで</p>
                        </div>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <div v-for="activity in exerciseActivities" :key="activity.value" class="flex flex-wrap items-center justify-between gap-2 rounded-lg border px-3 py-2" :class="activity.cardClass">
                            <p class="text-[11px] font-bold">{{ activity.value }}</p>
                            <p class="text-sm font-bold">{{ exerciseStats[`${activity.statsKey}_count`] || 0 }}日・累計 {{ (exerciseStats[`${activity.statsKey}_repetitions`] || 0).toLocaleString() }}回</p>
                        </div>
                    </div>
                </section>

                <section v-if="activeExerciseTab === 'daily'" class="space-y-4">
                    <div class="glass-panel flex justify-center rounded-full p-1 sm:mx-auto sm:w-fit">
                        <div class="grid w-full grid-cols-[2.75rem_1fr_2.75rem] gap-1 sm:w-64">
                            <button
                                type="button"
                                class="rounded-full py-2 text-sm font-bold text-slate-700 hover:bg-white/60 disabled:opacity-40"
                                :disabled="exerciseBusy || selectedExerciseMonthIndex >= exerciseMonthOptions.length - 1"
                                @click="moveExerciseMonth(1)"
                            >
                                前
                            </button>
                            <select :value="selectedExerciseMonth" aria-label="表示する月" :disabled="exerciseBusy" class="rounded-full border-0 bg-white/40 py-2 text-center text-sm font-bold text-slate-900" @change="setExerciseMonth($event.target.value)">
                                <option v-for="month in exerciseMonthOptions" :key="month.value" :value="month.value">
                                    {{ month.label }}
                                </option>
                            </select>
                            <button type="button" class="rounded-full py-2 text-sm font-bold text-slate-700 hover:bg-white/60 disabled:opacity-40" :disabled="exerciseBusy || selectedExerciseMonthIndex <= 0" @click="moveExerciseMonth(-1)">
                                次
                            </button>
                        </div>
                    </div>

                    <PersonalActivityCalendar
                        :cells="exerciseCalendarCells"
                        :selected-date="selectedExerciseDay"
                        :today="today"
                        :disabled="exerciseBusy"
                        @select="selectExerciseDay"
                    />

                    <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                        <h3 class="text-lg font-bold text-slate-900">{{ formatDateLabel(selectedExerciseDay) }}の記録</h3>
                        <button type="button" class="glass-save rounded-full px-4 py-2 text-sm font-bold text-white" :disabled="exerciseBusy" @click="activeExerciseTab = 'input'">この日に入力</button>
                    </div>
                    <div class="glass-panel rounded-3xl p-4 sm:p-5">
                        <ul v-if="selectedExerciseDayLogs.length" class="divide-y divide-slate-200">
                            <li v-for="log in selectedExerciseDayLogs" :key="log.id" class="flex items-center justify-between gap-3 py-2 text-sm">
                                <span class="font-bold text-slate-900">{{ log.activity }}</span>
                                <span class="text-slate-700">{{ log.repetitions == null ? (log.completed ? "実施済み" : "未実施") : `${log.repetitions}回` }}</span>
                            </li>
                        </ul>
                        <p v-else class="text-sm text-slate-600">この日の運動記録はありません。</p>
                    </div>
                </section>

                <section v-if="activeExerciseTab === 'input'" class="space-y-4">
                    <div class="glass-panel mx-auto max-w-lg rounded-3xl p-4 sm:p-5">
                        <label for="exercise-input-date" class="text-xs font-semibold text-slate-600">日付</label>
                        <div class="mt-1 flex items-center gap-2">
                            <input id="exercise-input-date" type="date" :value="selectedExerciseDay" :disabled="exerciseBusy" class="min-w-0 flex-1 rounded-full border-0 bg-white/60 px-3 py-2 text-sm font-semibold text-slate-900" @change="selectExerciseDay($event.target.value || ($event.target.value = selectedExerciseDay))" />
                            <button type="button" class="glass-control shrink-0 px-3 text-xs" :disabled="exerciseBusy" @click="selectExerciseDay(addDays(today, -1))">昨日</button>
                            <button type="button" class="glass-control shrink-0 px-3 text-xs" :disabled="exerciseBusy" @click="selectExerciseDay(today)">今日</button>
                        </div>
                        <p class="mt-2 text-xs text-slate-600">種目ごとに、その日の合計回数を保存します。</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <form v-for="entry in exerciseEntries" :key="entry.activity.value" class="glass-panel rounded-3xl p-4 sm:p-5" @submit.prevent="submitExerciseLog(entry)">
                            <div class="flex items-center justify-between gap-2">
                                <label :for="`exercise-${entry.activity.statsKey}`" class="flex items-center gap-2 font-bold text-slate-900">
                                    <span class="h-2.5 w-2.5 rounded-full" :class="entry.activity.accent"></span>
                                    {{ entry.activity.value }}
                                </label>
                                <p class="text-xs font-medium text-slate-600" role="status">
                                    {{ entry.saved.value ? "保存しました" : entry.log.value ? "記録済み" : "未記録" }}
                                </p>
                            </div>
                            <fieldset :disabled="exerciseBusy" class="mt-3">
                                <div class="grid grid-cols-[2.75rem_minmax(0,1fr)_2.75rem] items-center gap-1 rounded-full bg-white/40 p-1">
                                    <button type="button" class="glass-control" :aria-label="`${entry.activity.value}を1回減らす`" :disabled="!(entry.form.repetitions > 1)" @click="adjustExerciseRepetitions(entry, -1)">−</button>
                                    <input :id="`exercise-${entry.activity.statsKey}`" v-model.number="entry.form.repetitions" type="number" inputmode="numeric" min="1" max="99999" step="1" required placeholder="回数" class="exercise-number w-full rounded-full border-0 bg-transparent px-1 text-center text-xl font-bold tabular-nums text-slate-900 placeholder:text-sm placeholder:text-slate-500" @input="entry.saved.value = false" />
                                    <button type="button" class="glass-control" :aria-label="`${entry.activity.value}を1回増やす`" :disabled="entry.form.repetitions >= 99999" @click="adjustExerciseRepetitions(entry, 1)">＋</button>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <button type="button" class="glass-control px-3 text-xs" :aria-label="`${entry.activity.value}を10回増やす`" :disabled="entry.form.repetitions >= 99999" @click="adjustExerciseRepetitions(entry, 10)">+10回</button>
                                    <button type="submit" class="glass-save min-h-[2.75rem] flex-1 rounded-full px-3 py-2 text-sm font-bold text-white">
                                        {{ entry.form.processing ? "保存中" : entry.log.value ? "更新" : "保存" }}
                                    </button>
                                    <button v-if="entry.log.value" type="button" class="min-h-[2.75rem] rounded-full px-2 text-xs font-semibold text-rose-800 hover:bg-white/60" :aria-label="`${entry.activity.value}の記録を削除`" @click="deleteExerciseLog(entry.log.value)">削除</button>
                                </div>
                            </fieldset>
                            <p v-for="(error, field) in entry.form.errors" :key="field" role="alert" class="mt-2 text-xs text-rose-800">{{ error }}</p>
                        </form>
                    </div>
                </section>
            </div>

        </div>

        <div v-if="pendingDeleteLog" class="fixed inset-0 z-50 flex items-end justify-center bg-gray-950/35 px-4 py-5 sm:items-center" @click.self="closeDeleteStudyLogModal">
            <div class="w-full max-w-sm rounded-2xl border border-gray-100 bg-white p-5 shadow-2xl">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-sm font-bold text-rose-600">削</div>
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-gray-900">学習記録を削除</h2>
                        <p class="mt-1 text-sm leading-6 text-gray-600">{{ pendingDeleteMessage }}を削除します。この操作は元に戻せません。</p>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button type="button" class="rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-60" :disabled="deleteStudyLogForm.processing" @click="closeDeleteStudyLogModal">
                        キャンセル
                    </button>
                    <button type="button" class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-60" :disabled="deleteStudyLogForm.processing" @click="deleteStudyLog">
                        {{ deleteStudyLogForm.processing ? "削除中" : "削除する" }}
                    </button>
                </div>
            </div>
        </div>
    </PersonalToolsLayout>
</template>

<style scoped>
@media (max-width: 639px) {
    .mobile-tab-content {
        margin-bottom: calc(4.5rem + env(safe-area-inset-bottom, 0px));
    }

    .mobile-tab-bar {
        position: fixed;
        z-index: 40;
        right: max(0.75rem, env(safe-area-inset-right, 0px));
        bottom: calc(0.5rem + env(safe-area-inset-bottom, 0px));
        left: max(0.75rem, env(safe-area-inset-left, 0px));
        padding: 0.375rem;
    }

    .mobile-tab-bar > button {
        min-height: 2.75rem;
        padding-inline: 0.25rem;
    }
}

.glass-background {
    background:
        radial-gradient(ellipse at 9% 5%, #d4f9f1 0%, transparent 55%),
        radial-gradient(ellipse at 93% 36%, #e7d9ff 0%, transparent 66%),
        linear-gradient(145deg, #e3efff, #f0f5ff 68%, #d5f3fa);
}

.study-glass .study-panel,
.study-glass .study-card,
.glass-panel,
.glass-selected,
.glass-control {
    border: 1px solid rgba(255, 255, 255, 0.8);
    background: linear-gradient(155deg, rgba(255, 255, 255, 0.77), rgba(255, 255, 255, 0.27));
    box-shadow: inset 0 1px 1px #fff, 0 8px 22px rgba(46, 59, 114, 0.09);
}

.glass-panel {
    -webkit-backdrop-filter: blur(18px) saturate(145%);
    backdrop-filter: blur(18px) saturate(145%);
}

.glass-selected {
    background: linear-gradient(155deg, #fff, #dfe5ff);
    box-shadow: inset 0 1px 1px #fff, 0 0 0 1px #959ddd, 0 3px 9px #7887bd40;
}

.glass-control {
    min-height: 2.75rem;
    border-radius: 9999px;
    color: #273460;
    font-weight: 700;
    touch-action: manipulation;
}

.glass-save {
    background: linear-gradient(160deg, #4d56a8, #323b83);
    box-shadow: inset 0 1px 1px #ffffff80, 0 4px 10px #353d8540;
}

.glass-control:hover:not(:disabled),
.glass-save:hover:not(:disabled) {
    filter: brightness(1.08);
}

.glass-control:disabled,
.glass-save:disabled {
    opacity: 0.55;
}

.study-glass .study-panel {
    border-radius: 1.5rem;
}

.study-glass .study-card,
.study-glass .study-table {
    border-radius: 1rem;
}

.study-glass .study-table :is(thead, tbody) {
    background-color: rgba(255, 255, 255, 0.28);
}

.exercise-number {
    appearance: textfield;
}

.exercise-number::-webkit-inner-spin-button,
.exercise-number::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
</style>
