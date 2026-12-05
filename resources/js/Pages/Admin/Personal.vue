<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { computed, nextTick, ref, watch } from "vue";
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
const activeStudyTab = ref("daily");
const activeExerciseTab = ref("daily");

const tabs = [
    { key: "english", label: "英語" },
    { key: "exercise", label: "運動" },
    { key: "learning", label: "資格" },
];

const studyTabs = [
    { key: "daily", label: "日別" },
    { key: "books", label: "洋書" },
    { key: "record", label: "記録" },
];

const exerciseTabs = [
    { key: "daily", label: "日別" },
    { key: "summary", label: "記録" },
];

const learningSubcategories = [{ value: "E資格", label: "E資格" }];

const exerciseActivities = [
    {
        value: "腕立て",
        statsKey: "push_up",
        accent: "bg-amber-400",
        badgeClass: "bg-amber-50 text-amber-800",
        cardClass: "border-amber-100 bg-amber-50/75 text-amber-950",
    },
    {
        value: "スクワット",
        statsKey: "squat",
        accent: "bg-emerald-400",
        badgeClass: "bg-emerald-50 text-emerald-800",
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
const selectedCalendarMonth = ref(props.monthlySummaries[0]?.month || today.slice(0, 7));
const selectedCalendarDay = ref(today);
const readingEnglishBooks = computed(() => props.englishBooks.filter((book) => book.status === "reading"));
const defaultEnglishBookId = computed(() => String(readingEnglishBooks.value[0]?.english_book_id ?? ""));
const studyLogForm = useForm({
    studied_on: today,
    category: "英語",
    subcategory: "E資格",
    english_book_id: defaultEnglishBookId.value,
    set_count: 1,
});
const deleteStudyLogForm = useForm({});
const deleteExerciseLogForm = useForm({});
const pendingDeleteLog = ref(null);
const pendingDeleteDateLabel = ref("");
const studyLogModalOpen = ref(false);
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

const selectEnglishBook = (bookId = "") => {
    studyLogForm.english_book_id = bookId ? String(bookId) : "";
    studyLogForm.clearErrors("english_book_id");
};

const recordWithEnglishBook = (bookId = "") => {
    activeTab.value = "english";
    activeStudyTab.value = "daily";
    selectEnglishBook(bookId);
    openStudyLogModal(today);
};

const selectMainTab = (tabKey) => {
    activeTab.value = tabKey;

    if (tabKey === "learning" && activeStudyTab.value === "books") {
        activeStudyTab.value = "daily";
    }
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
    setStudySetCount(studyLogForm.set_count + amount);
};

const dailySummaryByDay = computed(() => {
    return Object.fromEntries(props.dailySummaries.map((summary) => [summary.day, summary]));
});

const exerciseSummaryByDay = computed(() => {
    return Object.fromEntries(Object.entries(props.exerciseLogsByDay).map(([day, logs]) => [day, logs.filter((log) => log.completed)]));
});

const exerciseActivityByValue = computed(() => {
    return Object.fromEntries(exerciseActivities.map((activity) => [activity.value, activity]));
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
            label: "学び",
            totalLabel: "学び 累計",
            duration: props.stats.learning_duration,
            colorClass: "border-sky-100 bg-sky-50/80 text-sky-950",
            labelClass: "text-sky-700",
            cellClass: "bg-sky-50 text-sky-900",
        };
    }

    return {
        label: "英語",
        totalLabel: "英語 累計",
        duration: props.stats.english_duration,
        colorClass: "border-orange-100 bg-orange-50/70 text-orange-950",
        labelClass: "text-orange-700",
        cellClass: "bg-orange-50 text-orange-900",
    };
});

const selectedCurrentStudyDayLogs = computed(() => {
    return selectedDayLogs.value.filter((log) => log.category === currentStudyCategory.value);
});

const selectedExerciseDayLogs = computed(() => {
    return props.exerciseLogsByDay[selectedExerciseDay.value] || [];
});

const selectedStudyDateLogs = computed(() => {
    return props.studyLogsByDay[studyLogForm.studied_on || today] || [];
});

const selectedStudyDateSummary = computed(() => {
    return selectedStudyDateLogs.value.reduce(
        (summary, log) => {
            if (log.category === "英語") {
                summary.english += Number(log.set_count) || 0;
            }

            if (log.category === "学び") {
                summary.learning += Number(log.set_count) || 0;

                if (log.subcategory === "E資格") {
                    summary.e += Number(log.set_count) || 0;
                }
            }

            return summary;
        },
        { english: 0, learning: 0, e: 0 },
    );
});

const visibleLearningBreakdown = computed(() => {
    return (props.stats.learning_breakdown || []).filter((breakdown) => breakdown.label !== "DS検定");
});

const selectedCurrentStudyDateSetCount = computed(() => {
    return currentStudyCategory.value === "学び" ? selectedStudyDateSummary.value.learning : selectedStudyDateSummary.value.english;
});

const selectedStudyCategorySetCount = computed(() => {
    return selectedStudyDateLogs.value
        .filter((log) => log.category === studyLogForm.category)
        .filter((log) => {
            if (studyLogForm.category === "学び") {
                return log.subcategory === studyLogForm.subcategory;
            }

            const formBookId = Number(studyLogForm.english_book_id) || null;
            const logBookId = Number(log.english_book_id) || null;

            return formBookId ? logBookId === formBookId : !logBookId;
        })
        .reduce((total, log) => total + (Number(log.set_count) || 0), 0);
});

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

const calendarMonthOptions = computed(() => {
    return props.monthlySummaries.map((summary) => ({
        value: summary.month,
        label: summary.month_label,
    }));
});

const exerciseMonthOptions = computed(() => {
    const months = props.exerciseMonthlySummaries.map((summary) => ({
        value: summary.month,
        label: summary.month_label,
    }));

    for (const month of new Set([today.slice(0, 7), selectedExerciseMonth.value])) {
        if (!months.some(({ value }) => value === month)) {
            months.push({ value: month, label: month.replace("-", "/") });
        }
    }

    return months.sort((a, b) => b.value.localeCompare(a.value));
});

const selectedCalendarMonthIndex = computed(() => {
    return calendarMonthOptions.value.findIndex((month) => month.value === selectedCalendarMonth.value);
});

const selectedExerciseMonthIndex = computed(() => {
    return exerciseMonthOptions.value.findIndex((month) => month.value === selectedExerciseMonth.value);
});

const setCalendarMonth = (month) => {
    selectedCalendarMonth.value = month;

    const firstDayInMonth = props.dailySummaries.find((summary) => summary.day.startsWith(month));
    selectedCalendarDay.value = firstDayInMonth?.day || `${month}-01`;
    studyLogForm.studied_on = selectedCalendarDay.value;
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

const calendarCells = computed(() => {
    const [year, month] = selectedCalendarMonth.value.split("-").map(Number);
    const firstDate = new Date(Date.UTC(year, month - 1, 1));
    const lastDate = new Date(Date.UTC(year, month, 0));
    const cells = [];

    for (let i = 0; i < firstDate.getUTCDay(); i += 1) {
        cells.push({ key: `empty-${i}`, empty: true });
    }

    for (let day = 1; day <= lastDate.getUTCDate(); day += 1) {
        const date = formatDateParts(year, month, day);
        cells.push({
            key: date,
            date,
            day,
            summary: dailySummaryByDay.value[date],
        });
    }

    return fillCalendarTrailingCells(cells, "calendar");
});

const exerciseCalendarCells = computed(() => {
    const [year, month] = selectedExerciseMonth.value.split("-").map(Number);
    const firstDate = new Date(Date.UTC(year, month - 1, 1));
    const lastDate = new Date(Date.UTC(year, month, 0));
    const cells = [];

    for (let i = 0; i < firstDate.getUTCDay(); i += 1) {
        cells.push({ key: `exercise-empty-${i}`, empty: true });
    }

    for (let day = 1; day <= lastDate.getUTCDate(); day += 1) {
        const date = formatDateParts(year, month, day);
        cells.push({
            key: `exercise-${date}`,
            date,
            day,
            logs: exerciseSummaryByDay.value[date] || [],
        });
    }

    return fillCalendarTrailingCells(cells, "exercise-calendar");
});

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
    studyLogForm.post(route("admin.personal.studyLogs.store"), {
        preserveScroll: true,
        onSuccess: () => {
            studyLogForm.defaults({
                studied_on: studyLogForm.studied_on,
                category: studyLogForm.category,
                subcategory: studyLogForm.subcategory,
                english_book_id: studyLogForm.english_book_id,
                set_count: studyLogForm.set_count,
            });
            studyLogModalOpen.value = false;
        },
    });
};

watch(
    [() => studyLogForm.studied_on, () => studyLogForm.category, () => studyLogForm.subcategory, () => studyLogForm.english_book_id, () => activeTab.value],
    () => {
        studyLogForm.category = currentStudyCategory.value;

        if (studyLogForm.category === "学び" && (!studyLogForm.subcategory || studyLogForm.subcategory === "DS検定")) {
            studyLogForm.subcategory = "E資格";
        }

        if (studyLogForm.category === "学び") {
            studyLogForm.english_book_id = "";
        }

        setStudySetCount(selectedStudyCategorySetCount.value || 1);
    },
    { immediate: true },
);

const selectCalendarDay = (date) => {
    selectedCalendarDay.value = date;
    studyLogForm.studied_on = date;
};

const openStudyLogModal = (date = selectedCalendarDay.value) => {
    if (activeTab.value === "english") {
        const isReading = readingEnglishBooks.value.some((book) => String(book.english_book_id) === studyLogForm.english_book_id);
        selectEnglishBook(isReading ? studyLogForm.english_book_id : defaultEnglishBookId.value);
    }
    selectCalendarDay(date || today);
    studyLogModalOpen.value = true;
};

const closeStudyLogModal = () => {
    if (!studyLogForm.processing) {
        studyLogModalOpen.value = false;
    }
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
            <div class="mb-6">
                <h1 class="text-xl font-bold tracking-tight text-gray-900 sm:text-2xl">個人管理</h1>
            </div>

            <nav class="mb-7 grid grid-cols-5 gap-1 rounded-xl bg-gray-100 p-1" aria-label="個人管理のカテゴリー">
                <button v-for="tab in tabs" :key="tab.key" type="button" class="rounded-lg px-1 py-2.5 text-center text-sm font-semibold transition sm:px-3" :class="activeTab === tab.key ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900'" @click="selectMainTab(tab.key)">
                    {{ tab.label }}
                </button>
            </nav>

            <div v-if="activeTab === 'english' || activeTab === 'learning'" :class="{ 'glass-background study-glass rounded-[2rem] p-3 sm:p-6': activeTab === 'english' }">
                <div class="mb-5 study-control-group inline-flex rounded-xl border border-gray-200 bg-gray-100/80 p-1 text-xs font-bold shadow-inner">
                    <button
                        v-for="tab in studyTabs"
                        :key="tab.key"
                        v-show="activeTab === 'english' || tab.key !== 'books'"
                        type="button"
                        class="study-pill rounded-lg px-3 py-2 transition sm:px-5"
                        :class="activeTab === 'english' && activeStudyTab === tab.key ? 'glass-selected text-indigo-950' : activeStudyTab === tab.key ? 'bg-white text-gray-900 shadow-sm ring-1 ring-gray-200' : 'text-gray-500 hover:bg-white/70 hover:text-gray-700'"
                        @click="activeStudyTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </div>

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

                <section v-if="activeStudyTab === 'daily'" class="study-panel mb-6 rounded-xl border border-gray-100 bg-white p-3 shadow-sm sm:p-5">
                    <div class="sm:flex sm:justify-end">
                        <div class="study-month grid grid-cols-[2.75rem_1fr_2.75rem] overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm sm:w-[22rem]">
                            <button
                                type="button"
                                class="border-r border-gray-200 bg-gray-50 px-2 py-2 text-sm font-bold text-gray-600 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300"
                                :disabled="selectedCalendarMonthIndex >= calendarMonthOptions.length - 1"
                                @click="moveCalendarMonth(1)"
                            >
                                前
                            </button>
                            <select :value="selectedCalendarMonth" class="border-0 py-2 text-center text-sm font-bold text-gray-900 shadow-none focus:border-0 focus:ring-0" @change="setCalendarMonth($event.target.value)">
                                <option v-for="month in calendarMonthOptions" :key="month.value" :value="month.value">
                                    {{ month.label }}
                                </option>
                            </select>
                            <button type="button" class="border-l border-gray-200 bg-gray-50 px-2 py-2 text-sm font-bold text-gray-600 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300" :disabled="selectedCalendarMonthIndex <= 0" @click="moveCalendarMonth(-1)">
                                次
                            </button>
                        </div>
                    </div>

                    <div class="study-calendar mt-3 overflow-hidden rounded-lg border border-gray-100">
                        <div class="grid grid-cols-7 bg-gray-50 text-center text-[10px] font-semibold text-gray-500 sm:text-xs">
                            <div v-for="dayName in ['日', '月', '火', '水', '木', '金', '土']" :key="dayName" class="py-2">
                                {{ dayName }}
                            </div>
                        </div>
                        <div class="grid grid-cols-7 divide-x divide-y divide-gray-100 bg-white text-[10px] sm:text-xs">
                            <div v-for="cell in calendarCells" :key="cell.key" class="h-[3.75rem] p-0.5 sm:h-[4.5rem] sm:p-1.5" :class="[cell.empty ? 'bg-gray-50/60' : 'bg-white', selectedCalendarDay === cell.date ? 'bg-gray-100 shadow-[inset_0_0_0_1px_rgba(107,114,128,0.28)]' : '']">
                                <button v-if="!cell.empty" type="button" class="study-day flex h-full w-full flex-col items-start justify-start overflow-hidden rounded text-left transition hover:bg-gray-50" :class="{ 'glass-selected': activeTab === 'english' && selectedCalendarDay === cell.date }" @click="openStudyLogModal(cell.date)">
                                    <div class="w-full text-xs font-bold text-gray-800 sm:text-sm">{{ cell.day }}</div>
                                    <div v-if="cell.summary" class="mt-0.5 w-full space-y-0.5">
                                        <div v-if="currentStudyCategory === '英語' && cell.summary.english_sets > 0" class="whitespace-nowrap rounded bg-orange-50 px-1 py-0 text-left text-[9px] font-semibold leading-4 text-orange-900 sm:text-xs">英語 {{ cell.summary.english_sets }}</div>
                                        <div v-if="currentStudyCategory === '学び' && cell.summary.learning_sets > 0" class="whitespace-nowrap rounded bg-sky-50 px-1 py-0 text-left text-[9px] font-semibold leading-4 text-sky-900 sm:text-xs">学び {{ cell.summary.learning_sets }}</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="study-card mt-4 rounded-lg border border-gray-100 bg-gray-50 p-3">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-sm font-bold text-gray-900">{{ selectedDayLabel }}</h3>
                            <div class="flex items-center gap-3">
                                <p class="text-xs font-semibold text-gray-500">{{ selectedCurrentStudyDayLogs.length }}件</p>
                                <button type="button" class="study-action rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-gray-700" @click="openStudyLogModal()">記録を追加</button>
                            </div>
                        </div>

                        <div v-if="studyLogModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/45 px-4 py-5 sm:p-6" @click.self="closeStudyLogModal">
                            <form class="study-dialog max-h-[calc(100dvh-2.5rem)] w-full overflow-y-auto rounded-2xl bg-white p-4 shadow-2xl sm:max-w-2xl sm:p-6" @submit.prevent="submitStudyLog">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[0.16em]" :class="currentStudyTheme.labelClass">Study log</p>
                                        <h3 class="mt-1 text-lg font-black text-gray-900">{{ selectedDayLabel }}に{{ currentStudyTheme.label }}を記録</h3>
                                    </div>
                                    <button type="button" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700" aria-label="閉じる" @click="closeStudyLogModal">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" /></svg>
                                    </button>
                                </div>

                                <div class="mt-2 grid gap-2 md:grid-cols-[1fr_1fr_auto] md:items-end">
                                    <div v-if="currentStudyCategory === '英語'" class="block md:col-span-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-bold text-gray-500">洋書（任意）</span>
                                            <Link :href="route('admin.englishBooks.index')" class="text-[11px] font-bold text-violet-600 transition hover:text-violet-800"> 洋書管理 </Link>
                                        </div>

                                        <div class="relative mt-1">
                                            <select
                                                v-model="studyLogForm.english_book_id"
                                                class="w-full appearance-none rounded-xl border border-violet-100 bg-white px-4 py-3 pr-11 text-sm font-bold text-gray-800 shadow-sm outline-none transition focus:border-violet-300 focus:ring-4 focus:ring-violet-100"
                                            >
                                                <option value="">通常の英語学習</option>
                                                <option v-for="book in readingEnglishBooks" :key="book.english_book_id" :value="String(book.english_book_id)">
                                                    {{ book.title }}
                                                </option>
                                            </select>
                                            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-violet-500">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </div>

                                        <div v-if="readingEnglishBooks.length === 0" class="mt-2 rounded-lg border border-dashed border-violet-100 bg-violet-50/40 p-3 text-xs text-gray-500">
                                            読書中の本はありません。本棚で読書状況を「読書中」にすると選択できます。
                                            <Link :href="route('admin.englishBooks.index')" class="ml-1 font-bold text-violet-700 hover:text-violet-900"> 本棚を見る </Link>
                                        </div>
                                        <p v-else class="mt-1 text-[11px] font-semibold text-gray-400">読書中の本を選ぶと、その本の読書時間として集計します。</p>
                                        <span v-if="studyLogForm.errors.english_book_id" class="mt-1 block text-xs text-rose-600">
                                            {{ studyLogForm.errors.english_book_id }}
                                        </span>
                                    </div>

                                    <div v-if="currentStudyCategory === '学び'" class="block">
                                        <span class="text-[11px] font-bold text-gray-500">分類</span>
                                        <div class="mt-1 grid grid-cols-2 gap-1 rounded-lg border border-sky-100 bg-sky-50/80 p-1 shadow-sm">
                                            <button
                                                v-for="subcategory in learningSubcategories"
                                                :key="subcategory.value"
                                                type="button"
                                                class="rounded-md px-3 py-2 text-sm font-bold transition"
                                                :class="studyLogForm.subcategory === subcategory.value ? 'bg-white text-sky-950 shadow-sm ring-1 ring-sky-100' : 'text-sky-700 hover:bg-white/70'"
                                                @click="studyLogForm.subcategory = subcategory.value"
                                            >
                                                {{ subcategory.label }}
                                            </button>
                                        </div>
                                        <span v-if="studyLogForm.errors.subcategory" class="mt-1 block text-xs text-rose-600">
                                            {{ studyLogForm.errors.subcategory }}
                                        </span>
                                    </div>

                                    <div class="block">
                                        <span class="text-[11px] font-bold text-gray-500">セット数</span>
                                        <div class="study-stepper mt-1 flex overflow-hidden rounded-lg border border-gray-200 shadow-sm">
                                            <button
                                                type="button"
                                                class="w-9 border-r border-gray-200 bg-gray-50 text-base font-semibold text-gray-600 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300"
                                                :disabled="studyLogForm.set_count <= 1"
                                                @click="adjustStudySetCount(-1)"
                                            >
                                                -
                                            </button>
                                            <input v-model.number="studyLogForm.set_count" type="number" min="1" max="96" step="1" class="w-full border-0 py-1.5 text-center text-sm font-semibold shadow-none focus:border-0 focus:ring-0" @blur="setStudySetCount(studyLogForm.set_count)" />
                                            <button
                                                type="button"
                                                class="w-9 border-l border-gray-200 bg-gray-50 text-base font-semibold text-gray-600 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300"
                                                :disabled="studyLogForm.set_count >= 96"
                                                @click="adjustStudySetCount(1)"
                                            >
                                                +
                                            </button>
                                        </div>
                                        <div class="mt-1.5 grid grid-cols-5 gap-1.5">
                                            <button
                                                v-for="count in [2, 4, 6, 8, 10]"
                                                :key="count"
                                                type="button"
                                                class="study-pill rounded-md border px-2 py-1.5 text-xs font-semibold transition"
                                                :class="activeTab === 'english' && studyLogForm.set_count === count ? 'glass-selected text-indigo-950' : studyLogForm.set_count === count ? 'border-gray-900 bg-gray-900 text-white' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                                                @click="setStudySetCount(count)"
                                            >
                                                {{ count }}
                                            </button>
                                        </div>
                                        <span v-if="studyLogForm.errors.set_count" class="mt-1 block text-xs text-rose-600">
                                            {{ studyLogForm.errors.set_count }}
                                        </span>
                                        <span v-if="studyLogForm.errors.studied_on" class="mt-1 block text-xs text-rose-600">
                                            {{ studyLogForm.errors.studied_on }}
                                        </span>
                                    </div>

                                    <div class="flex items-end">
                                        <button
                                            type="submit"
                                            class="study-action inline-flex w-full items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700 disabled:cursor-not-allowed disabled:opacity-60 md:w-auto"
                                            :disabled="studyLogForm.processing"
                                        >
                                            {{ studyLogForm.processing ? "保存中" : "保存" }}
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center justify-between rounded-lg border px-3 py-2" :class="currentStudyTheme.colorClass">
                                    <p class="text-[11px] font-bold" :class="currentStudyTheme.labelClass">{{ currentStudyTheme.label }}</p>
                                    <p class="text-sm font-bold">{{ selectedCurrentStudyDateSetCount }}セット</p>
                                </div>
                            </form>
                        </div>

                        <div v-if="selectedCurrentStudyDayLogs.length > 0" class="mt-3 space-y-2">
                            <div v-for="log in selectedCurrentStudyDayLogs" :key="log.id" class="study-card flex items-center justify-between gap-3 rounded-lg border border-gray-100 bg-white px-3 py-2">
                                <div>
                                    <p class="text-sm font-bold" :class="log.category === '英語' ? 'text-orange-900' : 'text-sky-900'">{{ displayStudyLogLabel(log) }} {{ log.set_count }}セット</p>
                                    <p class="mt-0.5 text-xs text-gray-500">{{ log.duration }}</p>
                                </div>
                                <button
                                    type="button"
                                    class="rounded-md border border-rose-200 bg-white px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-60"
                                    :disabled="deleteStudyLogForm.processing"
                                    @click="openDeleteStudyLogModal(log)"
                                >
                                    削除
                                </button>
                            </div>
                        </div>
                        <p v-else class="mt-3 text-sm text-gray-500">この日の記録はありません。</p>
                    </div>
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

            <div v-if="activeTab === 'exercise'" class="glass-background space-y-4 rounded-[2rem] p-3 sm:p-6">
                <div class="glass-panel grid grid-cols-2 gap-1 rounded-full p-1 text-sm font-semibold sm:w-fit">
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
                </div>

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

                    <div class="glass-panel overflow-hidden rounded-3xl p-1.5 sm:p-3">
                        <div class="grid grid-cols-7 text-center text-[10px] font-semibold text-gray-500 sm:text-xs">
                            <div v-for="dayName in ['日', '月', '火', '水', '木', '金', '土']" :key="`exercise-${dayName}`" class="py-2">
                                {{ dayName }}
                            </div>
                        </div>
                        <div class="grid grid-cols-7 gap-0.5 sm:gap-1 text-[10px] sm:text-xs">
                            <div v-for="cell in exerciseCalendarCells" :key="cell.key" class="h-[3.5rem] min-w-0 sm:h-[4.5rem]">
                                <button v-if="!cell.empty" type="button" class="flex h-full w-full flex-col items-start overflow-hidden rounded-xl bg-white/30 p-1 text-left transition hover:bg-white/75 sm:p-2"
                                    :class="{ 'glass-selected': selectedExerciseDay === cell.date }"
                                    :aria-pressed="selectedExerciseDay === cell.date" :aria-current="cell.date === today ? 'date' : undefined"
                                    :disabled="exerciseBusy" @click="selectedExerciseDay = cell.date">
                                    <div class="w-full text-xs font-bold text-gray-800 sm:text-sm">{{ cell.day }}</div>
                                    <div v-if="cell.logs.length > 0" class="mt-0.5 w-full space-y-0.5">
                                        <div v-for="log in cell.logs" :key="`exercise-cell-${log.id}`" :title="`${log.activity} ${log.repetitions ?? ''}回`" class="w-full truncate rounded px-0.5 py-0 text-left text-[8px] font-semibold leading-4 sm:px-1 sm:text-xs" :class="exerciseActivityByValue[log.activity]?.badgeClass || 'bg-gray-50 text-gray-700'">
                                            <span :class="{ 'hidden sm:inline': log.repetitions }">{{ log.activity }}</span><span v-if="log.repetitions"> {{ log.repetitions }}回</span>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="px-1">
                        <h3 class="text-lg font-bold text-slate-900">{{ formatDateLabel(selectedExerciseDay) }}の記録</h3>
                        <p class="text-xs text-slate-600">種目ごとに、その日の合計回数を保存します。</p>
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
                                    <button type="button" class="glass-control px-3 text-xs" :aria-label="`${entry.activity.value}を5回増やす`" :disabled="entry.form.repetitions >= 99999" @click="adjustExerciseRepetitions(entry, 5)">+5回</button>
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
.glass-background {
    background:
        radial-gradient(ellipse at 9% 5%, #d4f9f1 0%, transparent 55%),
        radial-gradient(ellipse at 93% 36%, #e7d9ff 0%, transparent 66%),
        linear-gradient(145deg, #e3efff, #f0f5ff 68%, #d5f3fa);
}

.study-glass .study-panel,
.study-glass .study-card,
.study-glass .study-month,
.study-glass .study-control-group,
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

.study-glass .study-panel,
.study-glass .study-dialog {
    border-radius: 1.5rem;
}

.study-glass .study-card,
.study-glass .study-table,
.study-glass .study-calendar {
    border-radius: 1rem;
}

.study-glass .study-pill,
.study-glass .study-action,
.study-glass .study-month,
.study-glass .study-stepper,
.study-glass .study-control-group {
    border-radius: 9999px;
}

.study-glass .study-control-group {
    backdrop-filter: blur(18px) saturate(145%);
}

.study-glass .study-calendar :is(.grid, .grid > div),
.study-glass .study-month :is(button, select),
.study-glass .study-table :is(thead, tbody),
.study-glass .study-stepper :is(button, input) {
    background-color: rgba(255, 255, 255, 0.28);
}

.study-glass .study-day {
    border-radius: 0.65rem;
}

.study-glass :is(.study-day, .study-month button):hover:not(:disabled) {
    background-color: rgba(255, 255, 255, 0.65);
}

.study-glass .study-dialog {
    border: 1px solid rgba(255, 255, 255, 0.85);
    background: linear-gradient(150deg, #fcfdff, #ebedff);
    box-shadow: inset 0 1px 1px #fff, 0 20px 60px #1e28594d;
}

.study-glass .study-action {
    background: linear-gradient(160deg, #4d56a8, #323b83);
    box-shadow: inset 0 1px 1px #ffffff80, 0 4px 10px #353d8540;
}

.study-glass .study-action:hover:not(:disabled) {
    filter: brightness(1.08);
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
