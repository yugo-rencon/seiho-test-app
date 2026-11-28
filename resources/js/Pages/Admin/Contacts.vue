<script setup>
import { Link, Head, router, useForm, usePage } from "@inertiajs/vue3";
import { computed, reactive, ref, watch } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    contacts: { type: Object, required: true },
    filters: { type: Object, required: true },
    statusCounts: { type: Object, required: true },
});

const status = ref(props.filters?.status ?? "all");
const page = usePage();
const isDaigakuAdmin = computed(() => String(page.url ?? "").startsWith("/daigaku"));
const adminIndexRoute = computed(() => (isDaigakuAdmin.value ? "daigaku.admin.index" : "admin.index"));
const contactsIndexRoute = computed(() =>
    isDaigakuAdmin.value ? "daigaku.admin.contacts.index" : "admin.contacts.index",
);
const contactsUpdateStatusRoute = computed(() =>
    isDaigakuAdmin.value ? "daigaku.admin.contacts.updateStatus" : "admin.contacts.updateStatus",
);
const contactsUpdateNoteRoute = computed(() =>
    isDaigakuAdmin.value ? "daigaku.admin.contacts.updateNote" : "admin.contacts.updateNote",
);

const switchStatus = (nextStatus) => {
    status.value = nextStatus;
    router.get(
        route(contactsIndexRoute.value),
        { status: status.value },
        { preserveState: true, replace: true, preserveScroll: true },
    );
};

const setStatus = (contactId, nextStatus) => {
    router.post(
        route(contactsUpdateStatusRoute.value, { contact: contactId }),
        { status: nextStatus },
        { preserveScroll: true },
    );
};

const noteForms = reactive({});
const savedNotes = reactive({});

watch(() => props.contacts.data, (contacts) => {
    for (const contact of contacts) {
        if (noteForms[contact.id]) continue;
        const note = contact.admin_note ?? "";
        noteForms[contact.id] = useForm({ admin_note: note });
        savedNotes[contact.id] = note;
    }
}, { immediate: true });

const saveNote = (contactId) => {
    const form = noteForms[contactId];
    if (form.processing || form.admin_note === savedNotes[contactId]) return;
    const submittedNote = form.admin_note;
    form.post(route(contactsUpdateNoteRoute.value, { contact: contactId }), {
        preserveScroll: true,
        onSuccess: () => {
            savedNotes[contactId] = submittedNote;
        },
    });
};

const replyVersion = ref("template");
const replyTextArea = ref(null);
const copyMessage = ref("");
const correctionReply = (question, answer) => `件名　ご指摘いただいた解答の修正について

お問い合わせいただきありがとうございます。

ご指摘の内容を確認したところ、「${question}」の解答に誤りがございました。

ご指摘のとおり、正しい解答は「${answer}」です。該当箇所の解答を修正いたしました。

このたびは誤りをご指摘いただき、ありがとうございました。

今後ともよろしくお願いいたします。

生保試験過去問解説
運営事務局`;
const replyText = computed(() => replyVersion.value === "example"
    ? correctionReply("2025年 生命保険会計 フォームC 問22 イ", "合計試算表")
    : correctionReply("［年度・科目・フォーム・問題番号］", "［正しい解答］"));

const copyReply = async () => {
    try {
        await navigator.clipboard.writeText(replyText.value);
        copyMessage.value = "コピーしました";
    } catch {
        replyTextArea.value.focus();
        replyTextArea.value.select();
        copyMessage.value = "選択した文章をコピーしてください";
    }
};

const statusLabel = (value) => {
    if (value === "in_progress") return "対応中";
    if (value === "done") return "対応済み";
    return "未対応";
};

const statusClass = (value) => {
    if (value === "in_progress") return "bg-blue-50 text-blue-700";
    if (value === "done") return "bg-emerald-50 text-emerald-700";
    return "bg-gray-100 text-gray-700";
};

const categoryLabel = (value) => {
    if (value === "bug") return "不具合";
    if (value === "request") return "要望";
    if (value === "feedback") return "感想";
    return "その他";
};

const statusTabs = [
    { key: "all", label: "すべて", count: () => props.statusCounts?.all ?? 0 },
    { key: "new", label: "未対応", count: () => props.statusCounts?.new ?? 0 },
    { key: "in_progress", label: "対応中", count: () => props.statusCounts?.in_progress ?? 0 },
    { key: "done", label: "対応済み", count: () => props.statusCounts?.done ?? 0 },
];
</script>

<template>
    <AdminLayout title="問い合わせ">

        <div class="container mx-auto max-w-6xl px-5 py-8">
            <div class="mb-6 flex items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">問い合わせ</h1>
                    <p class="mt-1 text-sm text-gray-500">問い合わせの確認・対応状況・管理メモを更新できます。</p>
                </div>
                <Link
                    :href="route(adminIndexRoute)"
                    class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                >
                    ユーザー管理へ戻る
                </Link>
            </div>

            <details class="mb-4 rounded-xl border border-gray-200 bg-white p-4">
                <summary class="cursor-pointer text-sm font-semibold text-gray-900">返信テンプレート</summary>
                <div class="mt-4">
                    <div class="mb-3 flex flex-wrap items-center gap-2">
                        <select
                            v-model="replyVersion"
                            aria-label="表示する返信文"
                            class="rounded-lg border-gray-200 text-sm"
                            @change="copyMessage = ''"
                        >
                            <option value="template">解答の修正（テンプレート）</option>
                            <option value="example">解答の修正（2025年 生命保険会計 フォームC 問22 イ）</option>
                        </select>
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                            @click="copyReply"
                        >
                            件名と本文をコピー
                        </button>
                        <span role="status" class="text-xs text-gray-600">{{ copyMessage }}</span>
                    </div>
                    <textarea
                        ref="replyTextArea"
                        :value="replyText"
                        aria-label="返信メールの件名と本文"
                        rows="14"
                        readonly
                        class="block w-full resize-y rounded-lg border-gray-200 bg-gray-50 p-3 text-sm leading-relaxed"
                    ></textarea>
                </div>
            </details>

            <div class="mb-4 grid gap-2 sm:grid-cols-4">
                <div class="rounded-xl border border-gray-100 bg-white p-3">
                    <p class="text-xs text-gray-500">全件</p>
                    <p class="text-xl font-bold text-gray-900">{{ statusCounts.all }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 bg-white p-3">
                    <p class="text-xs text-gray-500">未対応</p>
                    <p class="text-xl font-bold text-gray-900">{{ statusCounts.new }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 bg-white p-3">
                    <p class="text-xs text-gray-500">対応中</p>
                    <p class="text-xl font-bold text-blue-700">{{ statusCounts.in_progress }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 bg-white p-3">
                    <p class="text-xs text-gray-500">対応済み</p>
                    <p class="text-xl font-bold text-emerald-700">{{ statusCounts.done }}</p>
                </div>
            </div>

            <div class="mb-4 flex flex-wrap gap-2 rounded-xl border border-gray-100 bg-white p-3">
                <button
                    v-for="tab in statusTabs"
                    :key="tab.key"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold transition sm:text-sm"
                    :class="
                        status === tab.key
                            ? 'border-purple-300 bg-purple-50 text-purple-700'
                            : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'
                    "
                    @click="switchStatus(tab.key)"
                >
                    <span>{{ tab.label }}</span>
                    <span
                        class="inline-flex min-w-[1.2rem] items-center justify-center rounded-full px-1.5 py-0.5 text-[11px]"
                        :class="
                            status === tab.key
                                ? 'bg-purple-100 text-purple-700'
                                : 'bg-gray-100 text-gray-600'
                        "
                    >
                        {{ tab.count() }}
                    </span>
                </button>
            </div>

            <div class="space-y-3">
                <div
                    v-for="contact in contacts.data"
                    :key="contact.id"
                    class="rounded-xl border border-gray-100 bg-white p-4"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs text-gray-500">#{{ contact.id }}</span>
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">
                                {{ categoryLabel(contact.category) }}
                            </span>
                            <span class="rounded-full px-2 py-1 text-xs font-semibold" :class="statusClass(contact.status)">
                                {{ statusLabel(contact.status) }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500">
                            受信: {{ contact.created_at || "-" }}
                        </div>
                    </div>

                    <div class="mt-3 space-y-1 text-sm">
                        <p><span class="text-gray-500">名前:</span> {{ contact.name || "-" }}</p>
                        <p><span class="text-gray-500">メール:</span> {{ contact.email }}</p>
                        <p><span class="text-gray-500">対象ページ:</span> {{ contact.page_url || "-" }}</p>
                        <p><span class="text-gray-500">会員:</span> {{ contact.user_email || "未ログイン" }}</p>
                        <p><span class="text-gray-500">対応者:</span> {{ contact.handler_email || "-" }}</p>
                        <p><span class="text-gray-500">対応日時:</span> {{ contact.handled_at || "-" }}</p>
                    </div>

                    <div class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-gray-800 whitespace-pre-wrap">
                        {{ contact.message }}
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                            @click="setStatus(contact.id, 'new')"
                        >
                            未対応
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                            @click="setStatus(contact.id, 'in_progress')"
                        >
                            対応中
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50"
                            @click="setStatus(contact.id, 'done')"
                        >
                            対応済み
                        </button>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <label :for="`contact-note-${contact.id}`" class="mb-2 block text-sm font-semibold text-gray-900">
                            管理メモ
                        </label>
                        <textarea
                            :id="`contact-note-${contact.id}`"
                            v-model="noteForms[contact.id].admin_note"
                            rows="10"
                            maxlength="5000"
                            class="block w-full resize-y rounded-lg border border-gray-200 px-3 py-2 text-sm leading-relaxed focus:border-purple-300 focus:outline-none"
                            placeholder="返信内容や対応履歴を記録"
                            @blur="saveNote(contact.id)"
                        ></textarea>
                        <p v-if="noteForms[contact.id].errors.admin_note" role="alert" class="mt-2 text-xs text-red-700">
                            {{ noteForms[contact.id].errors.admin_note }}
                        </p>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <p role="status" class="text-xs text-gray-500">
                                <span v-if="noteForms[contact.id].processing">保存中…</span>
                                <span v-else-if="noteForms[contact.id].recentlySuccessful && noteForms[contact.id].admin_note === savedNotes[contact.id]">保存しました</span>
                                <span v-else>入力欄から離れると自動保存されます</span>
                            </p>
                            <button
                                type="button"
                                class="rounded-lg bg-purple-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-purple-500 disabled:opacity-60"
                                :disabled="noteForms[contact.id].processing || noteForms[contact.id].admin_note === savedNotes[contact.id]"
                                @click="saveNote(contact.id)"
                            >
                                メモ保存
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-if="contacts.data.length === 0"
                    class="rounded-xl border border-gray-100 bg-white px-3 py-8 text-center text-sm text-gray-500"
                >
                    該当する問い合わせはありません。
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
                <Link
                    v-if="contacts.prev_page_url"
                    :href="contacts.prev_page_url"
                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-gray-700 hover:bg-gray-50"
                >
                    前へ
                </Link>
                <Link
                    v-if="contacts.next_page_url"
                    :href="contacts.next_page_url"
                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-gray-700 hover:bg-gray-50"
                >
                    次へ
                </Link>
            </div>
        </div>
    </AdminLayout>
</template>
