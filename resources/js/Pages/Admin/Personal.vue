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
        shortLabel: "腕",
        statsKey: "push_up",
    },
    {
        value: "スクワット",
        shortLabel: "ス",
        statsKey: "squat",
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
    set_count: 0,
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
        return log.english_book_title;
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
    studyLogForm.set_count = Math.min(96, Math.max(minStudySetCount.value, Number(count) || 0));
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
const minStudySetCount = computed(() => currentStudyCategory.value === "英語" ? 0 : 1);

const currentStudySummary = computed(() => {
    if (currentStudyCategory.value === "学び") {
        return {
            label: "資格",
            totalLabel: "資格 累計",
            duration: props.stats.learning_duration,
        };
    }

    return {
        label: "英語",
        totalLabel: "英語 累計",
        duration: props.stats.english_duration,
    };
});

const selectedCurrentStudyDayLogs = computed(() => {
    return selectedDayLogs.value.filter((log) => log.category === currentStudyCategory.value);
});

const selectedExerciseDayLogs = computed(() => {
    const logs = props.exerciseLogsByDay[selectedExerciseDay.value] || [];
    return exerciseActivities.flatMap(({ value }) => logs.filter((log) => log.activity === value));
});

const visibleLearningBreakdown = computed(() => {
    return (props.stats.learning_breakdown || []).filter((breakdown) => breakdown.label !== "DS検定");
});

const monthlyChartPage = ref(0);
const monthlyChartMode = ref("monthly");
const selectedChartMonth = ref("");
const monthlyChartModes = [
    { value: "monthly", label: "月ごと" },
    { value: "cumulative", label: "累計" },
];
const monthsPerChartPage = 12;
let chartTouchStart = null;
const monthlyStudyRows = computed(() => {
    const category = currentStudyCategory.value === "学び" ? "learning" : "english";

    return props.monthlySummaries.map((summary) => ({
        month: summary.month,
        label: summary.month_label,
        minutes: summary[`${category}_minutes`],
        duration: summary[`${category}_duration`],
    }));
});

const monthlyChartRows = computed(() => {
    const rows = monthlyStudyRows.value;
    if (!rows.length) {
        return [];
    }

    const rowsByMonth = new Map(rows.map((row) => [row.month, row]));
    const months = [];
    for (let month = rows.at(-1).month; month <= rows[0].month; month = moveMonth(month, 1)) {
        months.push(rowsByMonth.get(month) || { month, label: month.replace("-", "/"), minutes: 0, duration: "0分" });
    }

    return months;
});

const visibleChartRows = computed(() => {
    const rows = monthlyChartRows.value;
    const end = rows.length - monthlyChartPage.value * monthsPerChartPage;
    const start = Math.max(0, end - monthsPerChartPage);
    const visibleRows = rows.slice(start, end);
    if (monthlyChartMode.value === "monthly") {
        return visibleRows;
    }

    let cumulativeMinutes = rows.slice(0, start).reduce((total, row) => total + row.minutes, 0);
    return visibleRows.map((row) => {
        cumulativeMinutes += row.minutes;
        const hours = Math.floor(cumulativeMinutes / 60);
        const minutes = cumulativeMinutes % 60;
        const duration = hours ? `${hours}時間${minutes ? `${minutes}分` : ""}` : `${minutes}分`;

        return { ...row, minutes: cumulativeMinutes, duration };
    });
});

const selectedChartRow = computed(() =>
    visibleChartRows.value.find((row) => row.month === selectedChartMonth.value) || visibleChartRows.value.at(-1),
);

const monthlyChartMaxHours = computed(() => Math.max(1, Math.ceil(
    visibleChartRows.value.reduce((max, row) => Math.max(max, row.minutes), 0) / 60,
)));

const oldestChartPage = computed(() => Math.max(0, Math.ceil(monthlyChartRows.value.length / monthsPerChartPage) - 1));

watch([currentStudyCategory, () => monthlyChartRows.value.at(-1)?.month], () => {
    monthlyChartPage.value = 0;
});

const moveMonthlyChart = (offset) => {
    monthlyChartPage.value = Math.max(0, Math.min(oldestChartPage.value, monthlyChartPage.value + offset));
};

const startChartSwipe = (event) => {
    chartTouchStart = event.touches.length === 1 ? event.touches[0] : null;
};

const finishChartSwipe = (event) => {
    if (!chartTouchStart) {
        return;
    }

    const touch = event.changedTouches[0];
    const horizontal = touch.clientX - chartTouchStart.clientX;
    const vertical = touch.clientY - chartTouchStart.clientY;
    chartTouchStart = null;

    if (Math.abs(horizontal) > 40 && Math.abs(horizontal) > Math.abs(vertical)) {
        moveMonthlyChart(horizontal > 0 ? 1 : -1);
    }
};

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

    return buildActivityCalendar(selectedCalendarMonth.value, (date) => {
        if (!isLearning) {
            const value = dailySummaryByDay.value[date]?.english_sets;
            return value > 0 ? [{ key: "english_sets", label: "英語", value, description: `英語 ${value}セット` }] : [];
        }

        const setsByQualification = new Map();
        for (const log of props.studyLogsByDay[date] || []) {
            if (log.category !== "学び") {
                continue;
            }

            const label = log.subcategory || "資格";
            setsByQualification.set(label, (setsByQualification.get(label) || 0) + (Number(log.set_count) || 0));
        }

        return Array.from(setsByQualification)
            .filter(([, value]) => value > 0)
            .map(([label, value]) => ({
                key: label,
                label,
                shortLabel: label === "E資格" ? "E" : undefined,
                value,
                description: `${label} ${value}セット`,
            }));
    });
});

const exerciseCalendarCells = computed(() => buildActivityCalendar(selectedExerciseMonth.value, (date) => {
    const logs = exerciseSummaryByDay.value[date] || [];
    return exerciseActivities.flatMap(({ value, shortLabel }) =>
        logs.filter((log) => log.activity === value).map((log) => ({
            key: log.id,
            label: value,
            shortLabel,
            value: log.repetitions,
            description: log.repetitions == null ? value : `${value} ${log.repetitions}回`,
        })),
    );
}));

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
    if (studyBusy.value || !(studyLogForm.set_count >= 1) || (studyLogForm.category === "英語" && !selectedEnglishBookId.value)) {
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
        setStudySetCount(selectedStudySetCount.value);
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

const selectedExerciseActivity = ref(exerciseActivities[0].value);
const selectedExerciseEntry = computed(() => exerciseEntries.find(({ activity }) => activity.value === selectedExerciseActivity.value));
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
        <div class="mobile-tab-content mx-auto max-w-4xl px-4 py-4 sm:px-6 sm:py-6" :data-category="activeTab">
            <nav class="glass-panel glass-nav mobile-tab-bar grid grid-cols-3 gap-1 rounded-full p-1 sm:mx-auto sm:mb-3 sm:w-fit" aria-label="個人管理のカテゴリー">
                <button v-for="tab in tabs" :key="tab.key" type="button" class="min-h-[2.75rem] rounded-full px-3 py-2 text-center text-sm font-semibold transition sm:px-6" :class="activeTab === tab.key ? 'glass-selected' : 'text-slate-700 hover:bg-white/60'" :aria-pressed="activeTab === tab.key" @click="selectMainTab(tab.key)">
                    {{ tab.label }}
                </button>
            </nav>

            <div v-if="activeTab === 'english' || activeTab === 'learning'" class="study-glass space-y-4">
                <nav class="glass-panel glass-nav section-tab-bar grid gap-1 rounded-full p-1 text-sm font-semibold sm:mx-auto sm:w-fit" :class="activeTab === 'english' ? 'grid-cols-4' : 'grid-cols-3'" :aria-label="activeTab === 'english' ? '英語のメニュー' : '資格のメニュー'">
                    <button
                        v-for="tab in studyTabs"
                        :key="tab.key"
                        v-show="activeTab === 'english' || tab.key !== 'books'"
                        type="button"
                        class="min-h-[2.75rem] rounded-full px-1 py-2 transition sm:min-h-[2.25rem] sm:px-5 sm:py-1"
                        :class="activeStudyTab === tab.key ? 'glass-selected' : 'text-slate-700 hover:bg-white/60'"
                        :aria-pressed="activeStudyTab === tab.key"
                        @click="activeStudyTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </nav>

                <section v-if="activeStudyTab === 'record'" class="mx-auto max-w-[41rem] space-y-4">
                    <div class="glass-panel rounded-2xl p-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="text-xs font-semibold text-slate-600">{{ currentStudySummary.totalLabel }}</p>
                            <p class="category-accent text-xl font-bold tabular-nums">{{ currentStudySummary.duration }}</p>
                        </div>
                        <div v-if="currentStudyCategory === '学び' && visibleLearningBreakdown.length" class="mt-2 flex flex-wrap gap-1.5">
                            <span v-for="breakdown in visibleLearningBreakdown" :key="breakdown.label" class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">
                                <span>{{ breakdown.label }}</span>
                                <span class="text-slate-900">{{ breakdown.duration }}</span>
                            </span>
                        </div>
                    </div>

                    <div>
                        <h2 class="px-1 text-base font-semibold text-slate-900">月別{{ currentStudySummary.label }}時間</h2>
                        <div v-if="monthlyChartRows.length" class="glass-panel mt-2 min-w-0 rounded-2xl p-3 sm:p-4">
                            <div role="group" aria-label="グラフの集計方法" class="mb-2 inline-flex gap-1 rounded-full bg-slate-100 p-1">
                                <button
                                    v-for="mode in monthlyChartModes"
                                    :key="mode.value"
                                    type="button"
                                    class="min-h-[2.75rem] rounded-full px-3 text-xs font-semibold"
                                    :class="monthlyChartMode === mode.value ? 'glass-selected' : 'text-slate-600 hover:bg-white/60'"
                                    :aria-pressed="monthlyChartMode === mode.value"
                                    @click="monthlyChartMode = mode.value"
                                >
                                    {{ mode.label }}
                                </button>
                            </div>
                            <div class="mb-1 flex items-center justify-between gap-2">
                                <span class="text-xs tabular-nums text-slate-600">{{ monthlyChartMaxHours }}時間</span>
                                <div v-if="oldestChartPage > 0" class="flex gap-1">
                                    <button type="button" class="glass-control px-3 text-xs" :disabled="monthlyChartPage === oldestChartPage" @click="moveMonthlyChart(1)">過去へ</button>
                                    <button type="button" class="glass-control px-3 text-xs" :disabled="monthlyChartPage === 0" @click="moveMonthlyChart(-1)">最近へ</button>
                                </div>
                            </div>
                            <div
                                class="monthly-chart rounded-md"
                                role="region"
                                :aria-label="monthlyChartMode === 'cumulative' ? '各月までの累計学習時間の棒グラフ' : '月別学習時間の棒グラフ'"
                                @touchstart.passive="startChartSwipe"
                                @touchend.passive="finishChartSwipe"
                                @touchcancel.passive="chartTouchStart = null"
                            >
                                <ul class="grid grid-cols-12">
                                    <li v-for="row in visibleChartRows" :key="row.month" class="min-w-0">
                                        <button
                                            type="button"
                                            class="block w-full rounded-sm text-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--category-accent)]"
                                            :aria-label="`${row.label} ${row.duration}`"
                                            :aria-pressed="selectedChartRow?.month === row.month"
                                            @click="selectedChartMonth = row.month"
                                        >
                                            <span aria-hidden="true" class="flex h-40 items-end justify-center border-y border-slate-200 sm:h-56" :class="selectedChartRow?.month === row.month ? 'glass-selected' : 'bg-slate-50/60'">
                                                <span class="monthly-study-bar w-1/2 max-w-7 rounded-t-md" :style="{ height: `${row.minutes / (monthlyChartMaxHours * 60) * 100}%` }"></span>
                                            </span>
                                            <span aria-hidden="true" class="block py-2 text-[10px] tabular-nums text-slate-600 sm:text-xs">{{ Number(row.month.slice(-2)) }}月</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div v-if="selectedChartRow" class="flex items-center justify-between gap-2 border-t border-slate-200 px-1 pt-2 text-sm tabular-nums" aria-live="polite">
                                <span class="text-slate-600">{{ selectedChartRow.label }}</span>
                                <span class="category-accent font-semibold">{{ selectedChartRow.duration }}</span>
                            </div>
                        </div>
                        <p v-else class="mt-2 px-1 text-sm text-slate-600">月別の記録はありません。</p>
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
                    <form class="glass-panel rounded-2xl p-4 sm:p-5" @submit.prevent="submitStudyLog">
                        <h3 v-if="activeTab === 'learning'" class="mb-3 text-sm font-semibold text-slate-900">E資格</h3>
                        <fieldset :disabled="studyBusy" class="sm:max-w-lg">
                            <div class="mb-4">
                                <div class="flex items-center justify-between gap-2">
                                    <label for="study-input-date" class="text-xs font-semibold text-slate-600">日付</label>
                                    <p v-if="activeTab === 'learning' || selectedEnglishBookId" class="text-xs font-medium text-slate-600" role="status">
                                        {{ studySaved ? "保存しました" : editableStudyLogs.length ? "記録済み" : "未記録" }}
                                    </p>
                                </div>
                                <div class="mt-1 flex items-center gap-2">
                                    <input id="study-input-date" type="date" required :value="selectedCalendarDay" class="min-w-0 flex-1 rounded-full border-0 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-900" @change="selectCalendarDay($event.target.value || ($event.target.value = selectedCalendarDay))" />
                                    <button type="button" class="glass-control shrink-0 px-3 text-xs" @click="selectCalendarDay(addDays(today, -1))">昨日</button>
                                    <button type="button" class="glass-control shrink-0 px-3 text-xs" @click="selectCalendarDay(today)">今日</button>
                                </div>
                            </div>
                            <div v-if="activeTab === 'english'" class="mb-3">
                                <div class="mb-1 flex items-center justify-between gap-2">
                                    <span id="study-english-books" class="text-xs font-semibold text-slate-600">洋書</span>
                                    <Link :href="route('admin.englishBooks.index')" class="category-accent text-xs font-semibold hover:underline">洋書管理</Link>
                                </div>
                                <div v-if="readingEnglishBooks.length" role="group" aria-labelledby="study-english-books" class="grid grid-cols-1 gap-2">
                                    <button
                                        v-for="book in readingEnglishBooks"
                                        :key="book.english_book_id"
                                        type="button"
                                        class="record-choice min-h-[2.75rem] min-w-0 break-words rounded-xl px-3 py-2 text-left text-sm font-semibold [overflow-wrap:anywhere]"
                                        :class="{ 'glass-selected': selectedEnglishBookId === String(book.english_book_id) }"
                                        :aria-pressed="selectedEnglishBookId === String(book.english_book_id)"
                                        @click="selectEnglishBook(book.english_book_id)"
                                    >
                                        {{ book.title }}
                                    </button>
                                </div>
                                <p v-else class="text-sm text-slate-600">洋書管理で本を「読書中」にすると記録できます。</p>
                            </div>

                            <template v-if="activeTab === 'learning' || selectedEnglishBookId">
                                <div class="grid grid-cols-[2.75rem_minmax(0,1fr)_2.75rem] items-center gap-1 rounded-xl bg-slate-100/75 p-1">
                                    <button type="button" class="glass-control" aria-label="1セット減らす" :disabled="studyLogForm.set_count <= minStudySetCount" @click="adjustStudySetCount(-1)">−</button>
                                    <input id="study-set-count" v-model.number="studyLogForm.set_count" type="number" inputmode="numeric" :min="minStudySetCount" max="96" step="1" required aria-label="セット数" class="exercise-number w-full rounded-full border-0 bg-transparent px-1 text-center text-xl font-bold tabular-nums text-slate-900" @input="studySaved = false" />
                                    <button type="button" class="glass-control" aria-label="1セット増やす" :disabled="studyLogForm.set_count >= 96" @click="adjustStudySetCount(1)">＋</button>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <button type="button" class="glass-control px-3 text-xs" :disabled="studyLogForm.set_count >= 96" @click="adjustStudySetCount(2)">+2セット</button>
                                    <button type="submit" :disabled="!(studyLogForm.set_count >= 1)" class="glass-save min-h-[2.75rem] flex-1 rounded-full px-3 py-2 text-sm font-bold text-white">
                                        {{ studyLogForm.processing ? "保存中" : editableStudyLogs.length ? "更新" : "保存" }}
                                    </button>
                                </div>
                            </template>
                        </fieldset>
                        <p v-for="(error, field) in studyLogForm.errors" :key="field" role="alert" class="mt-2 text-xs text-rose-800">{{ error }}</p>
                    </form>
                </section>

                <section v-if="activeStudyTab === 'daily' && selectedCurrentStudyDayLogs.length" class="glass-panel rounded-2xl px-4 py-1 sm:px-5">
                    <ul class="divide-y divide-slate-200">
                        <li v-for="log in selectedCurrentStudyDayLogs" :key="log.id" class="flex items-center justify-between gap-3 py-2.5">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold leading-snug text-slate-900 [overflow-wrap:anywhere]">{{ displayStudyLogLabel(log) }}</p>
                                <p class="mt-1 text-xs tabular-nums text-slate-600">{{ log.set_count }}セット・{{ log.duration }}</p>
                            </div>
                            <button type="button" class="min-h-[2.75rem] min-w-[2.75rem] shrink-0 rounded-full text-xs font-medium text-slate-600 hover:bg-rose-50 hover:text-rose-800" :aria-label="`${displayStudyLogLabel(log)}の記録を削除`" :disabled="studyBusy" @click="openDeleteStudyLogModal(log)">削除</button>
                        </li>
                    </ul>
                </section>

                <section v-if="activeTab === 'english' && activeStudyTab === 'books'" class="mb-6 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">洋書の読書時間</h2>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.englishBooks.index')" class="rounded-full bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200"> 本棚を見る </Link>
                            <Link :href="route('admin.englishBooks.catalog')" class="rounded-full bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200"> 本を追加 </Link>
                        </div>
                    </div>

                    <div class="glass-panel mt-4 rounded-2xl p-4">
                        <p class="text-xs font-bold text-gray-500">洋書の累計読書時間</p>
                        <p class="mt-1 break-words category-accent text-2xl font-bold tabular-nums">{{ totalBookReadingDuration }}</p>
                        <p class="mt-1 text-[11px] text-gray-500">読了した本も含む、全期間の読書時間</p>
                    </div>
                    <h3 class="mt-5 text-sm font-bold text-gray-700">読書中の本</h3>

                    <div v-if="readingEnglishBooks.length > 0" class="mt-4 grid min-w-0 grid-cols-1 gap-3 md:grid-cols-2">
                        <article v-for="book in readingEnglishBooks" :key="book.english_book_id" class="glass-panel min-w-0 rounded-2xl p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-bold text-gray-900 [overflow-wrap:anywhere]">{{ book.title }}</p>
                                    <p v-if="book.author" class="mt-0.5 break-words text-xs text-slate-600 [overflow-wrap:anywhere]">{{ book.author }}</p>
                                </div>
                            </div>
                            <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold text-slate-600">読書時間</p>
                                    <p class="mt-1 text-lg font-black text-slate-900">{{ book.total_duration }}</p>
                                </div>
                                <p class="text-[11px] font-semibold text-slate-600">{{ book.log_count }}回記録</p>
                            </div>
                            <p class="mt-2 text-[11px] leading-5 text-gray-500">開始 {{ formatBookDateLabel(book.started_on) }} / 読了 {{ formatBookDateLabel(book.finished_on) }}</p>
                            <button v-if="book.status === 'reading'" type="button" class="mt-3 rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-200" @click="recordWithEnglishBook(book.english_book_id)">
                                この本で記録
                            </button>
                        </article>
                    </div>
                    <div v-else class="mt-4 text-sm text-slate-600">
                        読書中の本はありません。本棚で読書状況を「読書中」にすると表示されます。
                        <Link :href="route('admin.englishBooks.index')" class="ml-2 font-bold text-slate-800 hover:underline"> 本棚を見る </Link>
                    </div>
                </section>
            </div>

            <div v-if="activeTab === 'exercise'" class="space-y-4">
                <nav class="glass-panel glass-nav section-tab-bar grid grid-cols-3 gap-1 rounded-full p-1 text-sm font-semibold sm:mx-auto sm:w-fit" aria-label="運動のメニュー">
                    <button
                        v-for="tab in exerciseTabs"
                        :key="tab.key"
                        type="button"
                        class="min-h-[2.75rem] rounded-full px-1 py-2 transition sm:min-h-[2.25rem] sm:px-5 sm:py-1"
                        :class="activeExerciseTab === tab.key ? 'glass-selected' : 'text-slate-700 hover:bg-white/60'"
                        :aria-pressed="activeExerciseTab === tab.key"
                        @click="activeExerciseTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </nav>

                <section v-if="activeExerciseTab === 'summary'" class="glass-panel rounded-2xl px-4 sm:px-5">
                    <dl class="divide-y divide-slate-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <dt class="text-sm font-medium text-slate-600">開始日</dt>
                            <dd class="text-sm font-semibold tabular-nums text-slate-900">{{ exerciseStartedOnLabel }}</dd>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <dt class="text-sm font-medium text-slate-600">連続記録</dt>
                            <dd class="flex flex-wrap items-baseline gap-2">
                                <span class="category-accent text-xl font-bold tabular-nums">{{ exerciseStats.streak_count }}日</span>
                                <span v-if="exerciseStats.streak_until" class="text-xs text-slate-600">{{ String(exerciseStats.streak_until).replaceAll("-", "/") }} まで</span>
                            </dd>
                        </div>
                        <div v-for="activity in exerciseActivities" :key="activity.value" class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <dt class="text-sm font-medium text-slate-600">{{ activity.value }}</dt>
                            <dd class="text-sm font-semibold tabular-nums text-slate-900">{{ exerciseStats[`${activity.statsKey}_count`] || 0 }}日・累計 {{ (exerciseStats[`${activity.statsKey}_repetitions`] || 0).toLocaleString() }}回</dd>
                        </div>
                    </dl>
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
                    <div class="flex flex-wrap gap-x-3 gap-y-1 px-1 text-xs text-slate-600 sm:hidden">
                        <span v-for="activity in exerciseActivities" :key="activity.value">{{ activity.shortLabel }}＝{{ activity.value }}</span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                        <h3 class="text-lg font-bold text-slate-900">{{ formatDateLabel(selectedExerciseDay) }}の記録</h3>
                        <button type="button" class="glass-save rounded-full px-4 py-2 text-sm font-bold text-white" :disabled="exerciseBusy" @click="activeExerciseTab = 'input'">この日に入力</button>
                    </div>
                    <div class="glass-panel rounded-2xl px-4 py-1 sm:px-5">
                        <ul v-if="selectedExerciseDayLogs.length" class="divide-y divide-slate-200">
                            <li v-for="log in selectedExerciseDayLogs" :key="log.id" class="flex items-baseline justify-between gap-3 py-2.5 text-sm">
                                <span class="font-semibold text-slate-900">{{ log.activity }}</span>
                                <span v-if="log.repetitions != null" class="shrink-0 font-semibold tabular-nums text-slate-900">
                                    {{ Number(log.repetitions).toLocaleString() }}<span class="ml-0.5 text-xs font-normal text-slate-600">回</span>
                                </span>
                                <span v-else class="text-xs text-slate-600">{{ log.completed ? "実施済み" : "未実施" }}</span>
                            </li>
                        </ul>
                        <p v-else class="py-2.5 text-sm text-slate-600">この日の運動記録はありません。</p>
                    </div>
                </section>

                <section v-if="activeExerciseTab === 'input'" class="mx-auto max-w-lg">
                    <form class="glass-panel rounded-2xl p-4 sm:p-5" @submit.prevent="submitExerciseLog(selectedExerciseEntry)">
                        <fieldset :disabled="exerciseBusy">
                            <label for="exercise-input-date" class="text-xs font-semibold text-slate-600">日付</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input id="exercise-input-date" type="date" :value="selectedExerciseDay" :disabled="exerciseBusy" class="min-w-0 flex-1 rounded-full border-0 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-900" @change="selectExerciseDay($event.target.value || ($event.target.value = selectedExerciseDay))" />
                                <button type="button" class="glass-control shrink-0 px-3 text-xs" :disabled="exerciseBusy" @click="selectExerciseDay(addDays(today, -1))">昨日</button>
                                <button type="button" class="glass-control shrink-0 px-3 text-xs" :disabled="exerciseBusy" @click="selectExerciseDay(today)">今日</button>
                            </div>

                            <div class="mt-4">
                                <div class="mb-1 flex items-center justify-between gap-2">
                                    <span id="exercise-activity-label" class="text-xs font-semibold text-slate-600">種目</span>
                                    <p class="text-xs font-medium text-slate-600" role="status">
                                        {{ selectedExerciseEntry.saved.value ? "保存しました" : selectedExerciseEntry.log.value ? "記録済み" : "未記録" }}
                                    </p>
                                </div>
                                <div role="group" aria-labelledby="exercise-activity-label" class="grid gap-2">
                                    <button
                                        v-for="activity in exerciseActivities"
                                        :key="activity.value"
                                        type="button"
                                        class="record-choice min-h-[2.75rem] rounded-xl px-3 py-2 text-left text-sm font-semibold"
                                        :class="{ 'glass-selected': selectedExerciseActivity === activity.value }"
                                        :aria-pressed="selectedExerciseActivity === activity.value"
                                        @click="selectedExerciseActivity = activity.value"
                                    >
                                        {{ activity.value }}
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-[2.75rem_minmax(0,1fr)_2.75rem] items-center gap-1 rounded-xl bg-slate-100/75 p-1">
                                <button type="button" class="glass-control" :aria-label="`${selectedExerciseEntry.activity.value}を1回減らす`" :disabled="!(selectedExerciseEntry.form.repetitions > 1)" @click="adjustExerciseRepetitions(selectedExerciseEntry, -1)">−</button>
                                <input :aria-label="`${selectedExerciseActivity}の回数`" v-model.number="selectedExerciseEntry.form.repetitions" type="number" inputmode="numeric" min="1" max="99999" step="1" required placeholder="回数" class="exercise-number w-full rounded-full border-0 bg-transparent px-1 text-center text-xl font-bold tabular-nums text-slate-900 placeholder:text-sm placeholder:text-slate-500" @input="selectedExerciseEntry.saved.value = false" />
                                <button type="button" class="glass-control" :aria-label="`${selectedExerciseEntry.activity.value}を1回増やす`" :disabled="selectedExerciseEntry.form.repetitions >= 99999" @click="adjustExerciseRepetitions(selectedExerciseEntry, 1)">＋</button>
                            </div>
                            <div class="mt-3 flex items-center gap-2">
                                <button type="button" class="glass-control px-3 text-xs" :aria-label="`${selectedExerciseEntry.activity.value}を10回増やす`" :disabled="selectedExerciseEntry.form.repetitions >= 99999" @click="adjustExerciseRepetitions(selectedExerciseEntry, 10)">+10回</button>
                                <button type="submit" class="glass-save min-h-[2.75rem] flex-1 rounded-full px-3 py-2 text-sm font-bold text-white">
                                    {{ selectedExerciseEntry.form.processing ? "保存中" : selectedExerciseEntry.log.value ? "更新" : "保存" }}
                                </button>
                                <button v-if="selectedExerciseEntry.log.value" type="button" class="min-h-[2.75rem] rounded-full px-2 text-xs font-semibold text-rose-800 hover:bg-white/60" :aria-label="`${selectedExerciseEntry.activity.value}の記録を削除`" @click="deleteExerciseLog(selectedExerciseEntry.log.value)">削除</button>
                            </div>
                        </fieldset>
                        <p v-for="(error, field) in selectedExerciseEntry.form.errors" :key="field" role="alert" class="mt-2 text-xs text-rose-800">{{ error }}</p>
                    </form>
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
[data-category="english"] {
    --category-accent: #255482;
    --category-tint: #e4eef9;
}

[data-category="exercise"] {
    --category-accent: #27634f;
    --category-tint: #e1f0e9;
}

[data-category="learning"] {
    --category-accent: #624381;
    --category-tint: #eee7f7;
}

.category-accent {
    color: var(--category-accent);
}

.monthly-chart {
    touch-action: pan-y pinch-zoom;
}

.monthly-study-bar {
    background: var(--category-accent);
}

.glass-panel {
    border: 1px solid #e6e9f0;
    background: rgba(255, 255, 255, 0.76);
}

.glass-nav {
    border-color: rgba(255, 255, 255, 0.94);
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.9), rgba(248, 250, 255, 0.64));
    box-shadow: inset 0 1px 0 #fff, 0 3px 12px rgba(31, 41, 68, 0.08);
}

.glass-selected {
    background: linear-gradient(160deg, #ffffffdf, transparent 72%), var(--category-tint);
    color: var(--category-accent);
    box-shadow: inset 0 0 0 1px #ffffffd9, inset 0 -1px 0 #26395814, 0 2px 6px #26395815;
}

.record-choice {
    border: 1px solid #dce2eb;
}

.record-choice:not(.glass-selected) {
    background: rgba(255, 255, 255, 0.65);
    color: #334155;
}

.record-choice:hover:not(.glass-selected, :disabled) {
    background: #f1f5f9;
}

.record-choice.glass-selected {
    border-color: color-mix(in srgb, var(--category-accent) 16%, #e6e9f0);
    box-shadow: none;
}

.glass-control {
    min-height: 2.75rem;
    border-radius: 9999px;
    background: #e9edf5;
    color: #33415e;
    font-weight: 700;
    touch-action: manipulation;
}

.glass-save {
    background: linear-gradient(165deg, #ffffff26, transparent 70%), var(--category-accent);
    box-shadow: inset 0 1px 0 #ffffff50, 0 2px 6px #2639581f;
}

@media (min-width: 640px) {
    .section-tab-bar {
        border-color: #e6e9f0;
        background: rgba(255, 255, 255, 0.5);
        box-shadow: none;
    }
}

@media (max-width: 639px) {
    .mobile-tab-content {
        padding-bottom: calc(5rem + env(safe-area-inset-bottom, 0px));
    }

    .mobile-tab-bar {
        --tab-bar-left: max(0.75rem, env(safe-area-inset-left, 0px));
        --tab-bar-right: max(0.75rem, env(safe-area-inset-right, 0px));
        position: fixed;
        z-index: 40;
        bottom: calc(1rem + env(safe-area-inset-bottom, 0px));
        left: var(--tab-bar-left);
        display: flex;
        box-sizing: border-box;
        width: calc(100vw - var(--tab-bar-left) - var(--tab-bar-right));
        border-color: rgba(255, 255, 255, 0.9);
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.88), rgba(248, 250, 255, 0.72));
        padding: 0.375rem;
        box-shadow: inset 0 1px 0 #fff, 0 4px 20px rgba(31, 41, 68, 0.10);
        -webkit-backdrop-filter: blur(18px) saturate(120%);
        backdrop-filter: blur(18px) saturate(120%);
    }

    .mobile-tab-bar > button {
        flex: 1 1 0;
        min-width: 0;
        min-height: 2.75rem;
        padding-inline: 0.25rem;
        white-space: nowrap;
    }
}

.glass-control:hover:not(:disabled),
.glass-save:hover:not(:disabled) {
    filter: brightness(0.94);
}

.glass-control:disabled,
.glass-save:disabled {
    opacity: 0.55;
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
