<template>
    <StudyAnswerFeedback :visible="feedbackVisible" :correct="feedbackCorrect" @dismissed="dismissFeedback" />
    <div
        v-for="item in hiddenItems"
        :key="`hidden-${item.questionNo}`"
        :id="`q${item.questionNo}`"
        class="h-0 scroll-mt-24"
    ></div>
    <template v-if="props.learningMode && visibleItems.length > 0">
        <article
            v-for="item in visibleItems"
            v-show="Number(effectiveStudyQuestion) === Number(item.questionNo)"
            :key="`study-${item.questionNo}`"
            :id="`q${item.questionNo}`"
            class="scroll-mt-24"
            :class="[
                usesCompactStudyLayout ? 'rounded-lg bg-white px-4 py-4 shadow-sm sm:px-0 sm:py-2 sm:shadow-none' : 'rounded-lg border border-gray-200 bg-white px-4 py-5 sm:px-6',
                { 'is-daigaku': isDaigaku, 'is-senmon': isSenmon, 'is-ouyou': isOuyou, 'is-ippan': isIppan, 'is-hengaku': isHengaku, 'is-gaika': isGaika, 'is-seiho': isSeiho },
            ]"
        >
            <p v-if="usesCompactStudyLayout" class="mb-3 text-xs font-semibold text-gray-500 sm:hidden">{{ props.subject }}</p>
            <div class="flex items-start gap-2" :class="usesCompactStudyLayout ? 'mb-4 sm:mb-10' : ''">
                <h2 class="flex min-w-0 items-start gap-2 font-bold leading-tight" :class="usesCompactStudyLayout ? 'flex-col text-gray-950' : 'text-base text-gray-700'">
                    <span class="flex flex-wrap items-center gap-2" :class="usesCompactStudyLayout ? 'text-lg font-bold sm:text-2xl' : 'shrink-0 text-xs font-normal text-gray-500'">
                        <span class="whitespace-nowrap">{{ usesCompactStudyLayout ? `第${item.questionNo}問` : `問${item.questionNo}` }}</span>
                        <span v-if="!selectedAnswers[item.questionNo] && (previousIncorrectQuestions.has(Number(item.questionNo)) || previousCorrectQuestions.has(Number(item.questionNo)))" class="inline-flex items-center whitespace-nowrap text-[10px] font-medium sm:text-xs">
                            <span class="text-gray-400">前回：</span>
                            <span :class="previousIncorrectQuestions.has(Number(item.questionNo)) ? 'text-rose-600' : 'text-emerald-700'">{{ previousIncorrectQuestions.has(Number(item.questionNo)) ? '不正解' : '正解' }}</span>
                        </span>
                    </span>
                    <span v-if="item.questionTitle" class="min-w-0" :class="usesCompactStudyLayout ? 'mt-2 text-sm font-medium text-gray-500 sm:text-base' : ''">{{ item.questionTitle }}</span>
                </h2>
            </div>
            <div
                :class="usesCompactStudyLayout ? 'rounded-lg border-0 bg-white p-0 sm:border sm:border-gray-200 sm:p-7' : 'mt-4 border-t border-gray-100 pt-4'"
            >
                <p :class="usesCompactStudyLayout ? 'text-sm font-semibold text-gray-600 sm:text-base' : 'text-sm font-bold text-gray-800'">{{ choicesFor(item).length ? '最も適切なものを1つ選んでください' : '文章の内容が正しいか、誤っているかを選んでください' }}</p>
                <div v-if="choicesFor(item).length" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <button
                        v-for="choice in choicesFor(item)"
                        :key="choice.label"
                        type="button"
                        class="relative border bg-white px-4 text-left font-bold transition focus:outline-none focus:ring-2 focus:ring-offset-2"
                        :class="[trueFalseButtonClass(item, choice.label), isIppan ? 'min-h-14 rounded-md py-3 text-base focus:ring-pink-400' : isSenmon ? 'min-h-12 rounded-md py-2 text-sm focus:ring-emerald-400' : 'min-h-12 rounded-md py-2 text-sm focus:ring-violet-400']"
                        :disabled="Boolean(selectedAnswers[item.questionNo])"
                        @click="answerTrueFalse(item, choice.label)"
                    >
                        <span class="font-extrabold">{{ choice.label }}.</span><span class="ml-1">{{ choice.text }}</span>
                        <span v-if="selectedAnswers[item.questionNo] && (choice.label === correctAnswerFor(item) || choice.label === selectedAnswers[item.questionNo])" class="absolute -top-2 right-2 z-10 inline-flex items-center rounded-full px-1.5 py-0 text-[9px] font-bold leading-4 shadow-sm" :class="choice.label === correctAnswerFor(item) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">{{ choice.label === selectedAnswers[item.questionNo] && choice.label === correctAnswerFor(item) ? 'あなたの回答 ○' : choice.label === selectedAnswers[item.questionNo] ? 'あなたの回答 ×' : '○' }}</span>
                    </button>
                </div>
                <div v-else class="mt-4 grid grid-cols-2 gap-3 sm:max-w-md">
                    <button
                        v-for="choice in ['正', '誤']"
                        :key="choice"
                        type="button"
                        class="relative border bg-white px-4 font-extrabold transition focus:outline-none focus:ring-2 focus:ring-offset-2"
                        :class="[trueFalseButtonClass(item, choice), isIppan ? 'min-h-14 rounded-md py-3 text-xl focus:ring-pink-400' : isSenmon ? 'rounded-md focus:ring-emerald-400' : 'rounded-md focus:ring-violet-400', !isIppan ? 'min-h-12 py-2 text-base' : '']"
                        :disabled="Boolean(selectedAnswers[item.questionNo])"
                        @click="answerTrueFalse(item, choice)"
                    >
                        {{ choice }}
                        <span v-if="selectedAnswers[item.questionNo] && (choice === correctAnswerFor(item) || choice === selectedAnswers[item.questionNo])" class="absolute -top-2 right-2 z-10 inline-flex items-center rounded-full px-1.5 py-0 text-[9px] font-bold leading-4 shadow-sm" :class="choice === correctAnswerFor(item) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">{{ choice === selectedAnswers[item.questionNo] && choice === correctAnswerFor(item) ? 'あなたの回答 ○' : choice === selectedAnswers[item.questionNo] ? 'あなたの回答 ×' : '○' }}</span>
                    </button>
                </div>
                <div v-if="selectedAnswers[item.questionNo]" class="mt-3 flex justify-end border-t border-gray-100 pt-3">
                    <button v-if="!studySession?.attemptCompleted?.value" type="button" class="shrink-0 text-xs text-gray-400 hover:text-gray-800" @click="resetTrueFalse(item)">選び直す</button>
                </div>
            </div>
            <section v-if="selectedAnswers[item.questionNo] && !choicesFor(item).length" :id="`explanation-q${item.questionNo}`" class="my-5 scroll-mt-24 rounded-lg border border-gray-200 bg-gray-50 px-4 py-4 sm:px-5">
                <h3 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                    <span class="h-4 w-1 rounded-full bg-gray-400" aria-hidden="true"></span>
                    解説
                </h3>
                <div class="mt-2 text-sm leading-7 text-gray-800 md:text-[15px]" v-html="formatContent(item)"></div>
            </section>
        </article>
    </template>
    <template v-else-if="visibleItems.length > 0">
        <template v-for="(item, index) in visibleItems" :key="index">
            <div
                :id="`q${item.questionNo}`"
                class="bg-white px-6 py-3 border border-gray-300 rounded-lg shadow-sm md:shadow-md scroll-mt-24"
                :class="{ 'is-daigaku': isDaigaku, 'is-senmon': isSenmon, 'is-ouyou': isOuyou, 'is-ippan': isIppan, 'is-hengaku': isHengaku, 'is-gaika': isGaika, 'is-seiho': isSeiho }"
            >
                <div class="flex items-start gap-2 my-4">
                <div
                    class="w-1.5 h-6 rounded-full"
                    :class="
                        isDaigaku
                            ? 'bg-gradient-to-b from-blue-400 to-cyan-400'
                            : isSenmon
                                ? 'bg-gradient-to-b from-emerald-400 to-lime-400'
                                : isOuyou
                                    ? 'bg-gradient-to-b from-amber-400 to-orange-400'
                            : isIppan
                                ? 'bg-gradient-to-b from-pink-400 to-fuchsia-400'
                                : isHengaku
                                    ? 'bg-gradient-to-b from-teal-400 to-cyan-400'
                                : isGaika
                                    ? 'bg-gradient-to-b from-sky-600 to-cyan-600'
                                : isSeiho
                                    ? 'bg-gradient-to-b from-violet-400 to-indigo-400'
                                    : 'bg-gradient-to-b from-purple-400 to-blue-400'
                    "
                ></div>
                <h2 class="text-base font-bold leading-tight text-gray-700">
                    <span class="mr-2 inline-block whitespace-nowrap">問題{{ item.questionNo }}</span>
                    <span v-if="item.questionTitle">
                        {{ item.questionTitle }}
                    </span>
                </h2>
            </div>
                <p v-if="item.note" class="mb-3 text-sm text-gray-500">
                    {{ item.note }}
                </p>

                <div class="grid gap-2">
                    <div
                        class="grid grid-cols-[2em_minmax(0,1fr)] gap-1 text-sm leading-6 text-gray-800 select-none md:text-[15px]"
                    >
                        <span class="font-semibold">{{ item.label }}：</span>
                        <div class="jp-kagi-tight min-w-0" v-html="formatContent(item)"></div>
                    </div>
                </div>
                <RelatedProblems
                    :items="item.relatedProblems"
                    :is-daigaku="isDaigaku"
                    :context-title="props.title"
                    :current-question-number="item.questionNo"
                />
                <div class="flex justify-end text-gray-400 text-xxs lg:text-xs">
                    {{ props.title }}
                </div>
                <div class="flex justify-end text-gray-400 text-xxs lg:text-xs">
                    {{ props.subject }}
                </div>
            </div>
        </template>
    </template>
    <PaywallNotice v-if="!props.learningMode && shouldShowPaywallNotice" />
</template>

<script setup lang="ts">
import { computed, inject, ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";
import PaywallNotice from "./PaywallNotice.vue";
import RelatedProblems from "./RelatedProblems.vue";
import StudyAnswerFeedback from "./StudyAnswerFeedback.vue";
import { getPaywallStartQuestion, hasPremiumAccess, isPaidYear } from "@/utils/paywall";
import { formatInlineContentHtml } from "@/utils/formatContentHtml";

const props = defineProps({
    questionNumber: {
        type: Number,
        required: true,
    },
    questionTitle: {
        type: [Array, String],
        default: "",
    },
    contents: {
        type: Array,
        default: () => [],
    },
    items: {
        type: Array,
        default: () => [],
    },
    labels: {
        type: Array,
        default: () => [],
    },
    title: {
        type: String,
        default: "",
    },
    subject: {
        type: String,
        default: "",
    },
    note: {
        type: String,
        default: "",
    },
    notes: {
        type: Array,
        default: () => [],
    },
    relatedProblems: {
        type: Array,
        default: () => [],
    },
    useAnswerLabelForAll: {
        type: Boolean,
        default: false,
    },
    applyChoicePrefix: {
        type: Boolean,
        default: true,
    },
    isDraft: {
        type: Boolean,
        default: false,
    },
    learningMode: {
        type: Boolean,
        default: false,
    },
    correctAnswers: {
        type: Array,
        default: () => [],
    },
    choiceOptionsByQuestion: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["answered"]);
const studySession: any = inject("studySession", null);
const effectiveStudyQuestion = computed(() => studySession?.currentQuestion?.value ?? 0);
const selectedAnswers = ref({});
const feedbackVisible = ref(false);
const feedbackCorrect = ref(false);
const previousIncorrectQuestions = computed(() => studySession?.previousIncorrectQuestions?.value ?? new Set());
const previousCorrectQuestions = computed(() => studySession?.previousCorrectQuestions?.value ?? new Set());

const choicesFor = (item: any): any[] => {
    const choices = props.choiceOptionsByQuestion?.[item.questionNo];
    if (Array.isArray(choices) && choices.length) return choices;
    if (['ア', 'イ', 'ウ', 'エ', 'オ'].includes(String(item.label ?? ''))) {
        return ['ア', 'イ', 'ウ', 'エ', 'オ'].map((label) => ({ label, text: '' }));
    }
    return [];
};

const correctAnswerFor = (item: any): string => {
    const index = Number(item.questionNo) - Number(props.questionNumber);
    const configuredAnswer = String(props.correctAnswers[index] ?? "");
    if (configuredAnswer) return configuredAnswer;
    if (choicesFor(item).length) return String(item.label ?? "");
    return String(item.content ?? "").trim() === "正しい" ? "正" : "誤";
};

const isTrueFalseCorrect = (item: any): boolean => selectedAnswers.value[item.questionNo] === correctAnswerFor(item);

const answerTrueFalse = (item: any, choice: string): void => {
    if (selectedAnswers.value[item.questionNo]) return;
    selectedAnswers.value = { ...selectedAnswers.value, [item.questionNo]: choice };
    emit("answered", Number(item.questionNo), true);
    studySession?.markAnswered?.(Number(item.questionNo), true, isTrueFalseCorrect(item), choice, correctAnswerFor(item));
    feedbackCorrect.value = isTrueFalseCorrect(item);
    feedbackVisible.value = true;
};

const dismissFeedback = (): void => {
    feedbackVisible.value = false;
};

const resetTrueFalse = (item: any): void => {
    const next = { ...selectedAnswers.value };
    delete next[item.questionNo];
    selectedAnswers.value = next;
    feedbackVisible.value = false;
    emit("answered", Number(item.questionNo), false);
    studySession?.markAnswered?.(Number(item.questionNo), false, false, "");
};

const trueFalseButtonClass = (item: any, choice: string): string => {
    const selected = selectedAnswers.value[item.questionNo];
    if (!selected) {
        return isIppan.value
            ? "border-pink-200 text-gray-800 [@media(hover:hover)]:hover:border-fuchsia-400 [@media(hover:hover)]:hover:bg-pink-50"
            : (isSenmon.value ? "border-gray-300 text-gray-800 [@media(hover:hover)]:hover:border-emerald-400 [@media(hover:hover)]:hover:bg-emerald-50" : "border-gray-300 text-gray-800 [@media(hover:hover)]:hover:border-violet-400 [@media(hover:hover)]:hover:bg-violet-50");
    }
    if (choice === correctAnswerFor(item)) return "border-emerald-500 text-emerald-700";
    if (choice === selected) return "border-rose-500 text-rose-700";
    return "border-gray-200 text-gray-500";
};

watch(
    [() => props.learningMode, () => studySession?.savedAnswers?.value],
    ([learningMode, savedAnswers]) => {
        if (!learningMode) {
            selectedAnswers.value = {};
            return;
        }

        selectedAnswers.value = Object.fromEntries(
            Object.entries(savedAnswers ?? {}).map(([questionNumber, answer]: [string, any]) => [
                questionNumber,
                String(answer?.selected_answer ?? ""),
            ]),
        );
    },
    { immediate: true, deep: true },
);

const page = usePage();
const isDaigaku = computed(() => /(?:^|\/)daigaku(?:\/|$)/.test(String(page.url ?? "")));
const isSenmon = computed(() => /(?:^|\/)senmon(?:\/|$)/.test(String(page.url ?? "")));
const isOuyou = computed(() => /(?:^|\/)ouyou(?:\/|$)/.test(String(page.url ?? "")));
const isGaika = computed(() => /(?:^|\/)gaika(?:[/?]|$)/.test(String(page.url ?? "")));
const isHengaku = computed(() => /(?:^|\/)hengaku(?:\/|$)/.test(String(page.url ?? "")));
const isIppan = computed(() => /(?:^|\/)ippan(?:\/|$)/.test(String(page.url ?? "")));
const isSeiho = computed(() => !isDaigaku.value && !isSenmon.value && !isOuyou.value && !isIppan.value && !isHengaku.value && !isGaika.value);
const usesCompactStudyLayout = computed(() => isIppan.value || isSenmon.value);

const paywallStartQuestion = computed(() => getPaywallStartQuestion(props.title));

const isLockedContext = computed(() => {
    return isPaidYear(props.subject, props.title) && !hasPremiumAccess(page.props);
});


const normalizedItems = computed(() => {
    // 新形式(items)があれば最優先。なければ従来の3配列から合成。
    if (props.items.length > 0) {
        return props.items.map((item: any, index: number) => ({
            content: item?.content ?? "",
            // 既定は従来互換（前半10問のみ「解」）。
            // useAnswerLabelForAll を有効にすると、label 未指定時は全問「解」。
            label: item?.label ?? (props.useAnswerLabelForAll ? "解" : (index < 10 ? "解" : getLabel(index))),
            note: item?.note ?? getNote(index),
            questionNo: Number(props.questionNumber) + index,
            questionTitle: item?.questionTitle ?? getQuestionTitle(index),
            relatedProblems: item?.relatedProblems ?? getRelatedProblems(index),
        }));
    }

    return props.contents.map((content: any, index: number) => ({
        content,
        label: getLabel(index),
        note: getNote(index),
        questionNo: Number(props.questionNumber) + index,
        questionTitle: getQuestionTitle(index),
        relatedProblems: getRelatedProblems(index),
    }));
});

const visibleItems = computed(() => {
    if (!isLockedContext.value) return normalizedItems.value;
    return normalizedItems.value.filter((item: any) => Number(item.questionNo) < paywallStartQuestion.value);
});

const hiddenItems = computed(() => {
    if (!isLockedContext.value) return [];
    return normalizedItems.value.filter((item: any) => Number(item.questionNo) >= paywallStartQuestion.value);
});

const shouldShowPaywallNotice = computed(() => {
    if (!isLockedContext.value) return false;
    if (normalizedItems.value.length === 0) return false;

    const firstQuestion = Number(normalizedItems.value[0].questionNo);
    const lastQuestion = Number(normalizedItems.value[normalizedItems.value.length - 1].questionNo);

    return paywallStartQuestion.value >= firstQuestion && paywallStartQuestion.value <= lastQuestion;
});


const getLabel = (index: number) => {
    // 互換対応:
    // - labels が20件: そのまま使う（従来）
    // - labels が10件: 問31〜40は「解」、問41〜50は labels[0..9]
    if (props.labels.length >= 20) {
        return props.labels[index] ?? "";
    }

    if (props.labels.length >= 10) {
        return index < 10 ? "解" : (props.labels[index - 10] ?? "");
    }

    return props.labels[index] ?? "";
};

const getNote = (index: number) => {
    // 問題ごとの注記（notes）があれば優先。なければ従来のnoteを先頭のみ表示。
    if (props.notes[index]) return props.notes[index];
    if (index === 0) return props.note;
    return "";
};

const getQuestionTitle = (index: number) => {
    if (Array.isArray(props.questionTitle)) return props.questionTitle[index] ?? "";
    return props.questionTitle ?? "";
};

const getRelatedProblems = (index: number) => {
    const value = props.relatedProblems?.[index];
    return Array.isArray(value) ? value : [];
};

const normalizeBiArrowHtml = (value: unknown): string => {
    return formatInlineContentHtml(value);
};

const formatContent = (item: { label: string; content: string }) => {
    const raw = String(item?.content ?? "");
    const label = String(item?.label ?? "");

    if (!props.applyChoicePrefix) {
        return normalizeBiArrowHtml(raw);
    }

    // 択一ラベルは、label に応じて接頭辞を自動付与する
    if (label === "ア" || label === "イ") {
        if (/^\s*A[-－]/.test(raw)) return normalizeBiArrowHtml(raw);
        return normalizeBiArrowHtml(`A-${raw}`);
    }

    if (label === "ウ" || label === "エ") {
        if (/^\s*B[-－]/.test(raw)) return normalizeBiArrowHtml(raw);
        return normalizeBiArrowHtml(`B-${raw}`);
    }

    if (label === "オ") {
        // オは定型を優先（入力を短くするため content は空でも可）
        if (raw.trim() === "" || /A・Bともに正しい/.test(raw) || /^\s*C[-－]/.test(raw)) {
            return normalizeBiArrowHtml("C（A・Bともに正しい）");
        }

        return normalizeBiArrowHtml(`C-${raw}`);
    }

    return normalizeBiArrowHtml(raw);
};

</script>
