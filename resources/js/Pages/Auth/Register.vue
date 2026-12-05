<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const form = useForm({
    email: "",
    password: "",
    password_confirmation: "",
    terms: false,
    scope: "",
    return_to: "",
});
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const page = usePage();
const query = computed(() => {
    const url = String(page.url ?? "");
    const raw = url.includes("?") ? url.split("?")[1] : "";
    const params = new URLSearchParams(raw);
    return {
        scope: params.get("scope") ?? "",
        returnTo: params.get("return_to") ?? "",
    };
});
const currentScope = computed(() => {
    if (query.value.scope === "daigaku" || query.value.returnTo.startsWith("/daigaku")) return "daigaku";
    if (query.value.scope === "ippan" || query.value.returnTo.startsWith("/ippan")) return "ippan";
    if (query.value.scope === "senmon" || query.value.returnTo.startsWith("/senmon")) return "senmon";
    if (query.value.scope === "ouyou" || query.value.returnTo.startsWith("/ouyou")) return "ouyou";
    if (query.value.scope === "hengaku" || query.value.returnTo.startsWith("/hengaku")) return "hengaku";
    return "seiho";
});
const authQuery = computed(() => ({
    ...(currentScope.value !== "seiho" ? { scope: currentScope.value } : {}),
    ...(query.value.returnTo ? { return_to: query.value.returnTo } : {}),
}));
const siteUi = computed(() => {
    const styles = {
        seiho: {
            inputClass: "focus:border-purple-500 focus:ring-purple-500",
            iconButtonClass: "hover:text-purple-600 focus:ring-purple-400",
            primaryButtonClass: "bg-purple-600 hover:bg-purple-700 focus:ring-purple-500",
            secondaryLinkClass: "border-purple-100 text-purple-500 hover:bg-purple-50",
        },
        daigaku: {
            inputClass: "focus:border-blue-500 focus:ring-blue-500",
            iconButtonClass: "hover:text-blue-600 focus:ring-blue-400",
            primaryButtonClass: "bg-blue-600 hover:bg-blue-700 focus:ring-blue-500",
            secondaryLinkClass: "border-blue-100 text-blue-500 hover:bg-blue-50",
        },
        ippan: {
            inputClass: "focus:border-fuchsia-500 focus:ring-fuchsia-500",
            iconButtonClass: "hover:text-fuchsia-600 focus:ring-fuchsia-400",
            primaryButtonClass: "bg-fuchsia-600 hover:bg-fuchsia-700 focus:ring-fuchsia-500",
            secondaryLinkClass: "border-fuchsia-100 text-fuchsia-500 hover:bg-fuchsia-50",
        },
        senmon: {
            inputClass: "focus:border-emerald-500 focus:ring-emerald-500",
            iconButtonClass: "hover:text-emerald-600 focus:ring-emerald-400",
            primaryButtonClass: "bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500",
            secondaryLinkClass: "border-emerald-100 text-emerald-500 hover:bg-emerald-50",
        },
        ouyou: {
            inputClass: "focus:border-amber-500 focus:ring-amber-500",
            iconButtonClass: "hover:text-amber-600 focus:ring-amber-400",
            primaryButtonClass: "bg-amber-600 hover:bg-amber-700 focus:ring-amber-500",
            secondaryLinkClass: "border-amber-100 text-amber-500 hover:bg-amber-50",
        },
        hengaku: {
            inputClass: "focus:border-teal-500 focus:ring-teal-500",
            iconButtonClass: "hover:text-teal-600 focus:ring-teal-400",
            primaryButtonClass: "bg-teal-600 hover:bg-teal-700 focus:ring-teal-500",
            secondaryLinkClass: "border-teal-100 text-teal-600 hover:bg-teal-50",
        },
    };

    return styles[currentScope.value];
});
const inputClass = computed(() => siteUi.value.inputClass);

const submit = () => {
    form.scope = currentScope.value;
    form.return_to = query.value.returnTo;
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="新規登録" />

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">新規登録</h1>
            <p class="mt-2 text-xs text-gray-500">
                1つのアカウントで
                <span class="font-semibold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600">各試験の過去問解説</span>
                をご利用いただけます。
            </p>
        </div>

        <div class="space-y-3">
            <a
                :href="route('google.redirect', { ...authQuery, intent: 'register' })"
                class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
            >
                <svg class="h-4 w-4" viewBox="0 0 48 48" aria-hidden="true">
                    <path
                        fill="#FFC107"
                        d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8.1 3.1l5.7-5.7C34.2 6 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20c11 0 20-9 20-20 0-1.3-.1-2.7-.4-3.5z"
                    />
                    <path
                        fill="#FF3D00"
                        d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.9 1.2 8.1 3.1l5.7-5.7C34.2 6 29.4 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"
                    />
                    <path
                        fill="#4CAF50"
                        d="M24 44c5.3 0 10.1-2 13.8-5.2l-6.4-5.4C29.1 35 26.7 36 24 36c-5.3 0-9.8-3.4-11.4-8.1l-6.5 5C9.4 39.8 16.2 44 24 44z"
                    />
                    <path
                        fill="#1976D2"
                        d="M43.6 20.5H42V20H24v8h11.3c-1.3 3.4-4.1 6.2-7.9 7.4l6.4 5.4C37.9 38 44 32.9 44 24c0-1.3-.1-2.7-.4-3.5z"
                    />
                </svg>
                Googleで登録
            </a>

            <div class="flex items-center gap-3 text-xs text-gray-400">
                <div class="h-px flex-1 bg-gray-200"></div>
                <span>または</span>
                <div class="h-px flex-1 bg-gray-200"></div>
            </div>

            <form @submit.prevent="submit" class="space-y-3">
            <div>
                <InputLabel for="email" value="メールアドレス" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    :class="inputClass"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="パスワード" />

                <div class="relative mt-1">
                    <TextInput
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        class="block w-full pr-14 text-base"
                        :class="inputClass"
                        v-model="form.password"
                        required
                        maxlength="255"
                        autocomplete="new-password"
                    />
                    <button
                        type="button"
                        class="absolute right-1 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-md text-gray-500 focus:outline-none focus:ring-2"
                        :class="siteUi.iconButtonClass"
                        @click="showPassword = !showPassword"
                        :aria-pressed="showPassword"
                        aria-label="パスワードを表示"
                    >
                        <svg
                            v-if="showPassword"
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            height="24px"
                            viewBox="0 -960 960 960"
                            width="24px"
                            fill="currentColor"
                        >
                            <path
                                d="M607.5-372.5Q660-425 660-500t-52.5-127.5Q555-680 480-680t-127.5 52.5Q300-575 300-500t52.5 127.5Q405-320 480-320t127.5-52.5Zm-204-51Q372-455 372-500t31.5-76.5Q435-608 480-608t76.5 31.5Q588-545 588-500t-31.5 76.5Q525-392 480-392t-76.5-31.5ZM214-281.5Q94-363 40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200q-146 0-266-81.5ZM480-500Zm207.5 160.5Q782-399 832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280q113 0 207.5-59.5Z"
                            />
                        </svg>
                        <svg
                            v-else
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            height="24px"
                            viewBox="0 -960 960 960"
                            width="24px"
                            fill="currentColor"
                        >
                            <path
                                d="m644-428-58-58q9-47-27-88t-93-32l-58-58q17-8 34.5-12t37.5-4q75 0 127.5 52.5T660-500q0 20-4 37.5T644-428Zm128 126-58-56q38-29 67.5-63.5T832-500q-50-101-143.5-160.5T480-720q-29 0-57 4t-55 12l-62-62q41-17 84-25.5t90-8.5q151 0 269 83.5T920-500q-23 59-60.5 109.5T772-302Zm20 246L624-222q-35 11-70.5 16.5T480-200q-151 0-269-83.5T40-500q21-53 53-98.5t73-81.5L56-792l56-56 736 736-56 56ZM222-624q-29 26-53 57t-41 67q50 101 143.5 160.5T480-280q20 0 39-2.5t39-5.5l-36-38q-11 3-21 4.5t-21 1.5q-75 0-127.5-52.5T300-500q0-11 1.5-21t4.5-21l-84-82Zm319 93Zm-151 75Z"
                            />
                        </svg>
                    </button>
                </div>

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <InputLabel
                    for="password_confirmation"
                    value="パスワード（確認）"
                />

                <div class="relative mt-1">
                    <TextInput
                        id="password_confirmation"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        class="block w-full pr-14 text-base"
                        :class="inputClass"
                        v-model="form.password_confirmation"
                        required
                        maxlength="255"
                        autocomplete="new-password"
                    />
                    <button
                        type="button"
                        class="absolute right-1 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-md text-gray-500 focus:outline-none focus:ring-2"
                        :class="siteUi.iconButtonClass"
                        @click="showPasswordConfirmation = !showPasswordConfirmation"
                        :aria-pressed="showPasswordConfirmation"
                        aria-label="パスワードを表示"
                    >
                        <svg
                            v-if="showPasswordConfirmation"
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            height="24px"
                            viewBox="0 -960 960 960"
                            width="24px"
                            fill="currentColor"
                        >
                            <path
                                d="M607.5-372.5Q660-425 660-500t-52.5-127.5Q555-680 480-680t-127.5 52.5Q300-575 300-500t52.5 127.5Q405-320 480-320t127.5-52.5Zm-204-51Q372-455 372-500t31.5-76.5Q435-608 480-608t76.5 31.5Q588-545 588-500t-31.5 76.5Q525-392 480-392t-76.5-31.5ZM214-281.5Q94-363 40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200q-146 0-266-81.5ZM480-500Zm207.5 160.5Q782-399 832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280q113 0 207.5-59.5Z"
                            />
                        </svg>
                        <svg
                            v-else
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            height="24px"
                            viewBox="0 -960 960 960"
                            width="24px"
                            fill="currentColor"
                        >
                            <path
                                d="m644-428-58-58q9-47-27-88t-93-32l-58-58q17-8 34.5-12t37.5-4q75 0 127.5 52.5T660-500q0 20-4 37.5T644-428Zm128 126-58-56q38-29 67.5-63.5T832-500q-50-101-143.5-160.5T480-720q-29 0-57 4t-55 12l-62-62q41-17 84-25.5t90-8.5q151 0 269 83.5T920-500q-23 59-60.5 109.5T772-302Zm20 246L624-222q-35 11-70.5 16.5T480-200q-151 0-269-83.5T40-500q21-53 53-98.5t73-81.5L56-792l56-56 736 736-56 56ZM222-624q-29 26-53 57t-41 67q50 101 143.5 160.5T480-280q20 0 39-2.5t39-5.5l-36-38q-11 3-21 4.5t-21 1.5q-75 0-127.5-52.5T300-500q0-11 1.5-21t4.5-21l-84-82Zm319 93Zm-151 75Z"
                            />
                        </svg>
                    </button>
                </div>

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <div class="pt-1">
                <PrimaryButton
                    class="w-full justify-center"
                    :class="[
                        siteUi.primaryButtonClass,
                        { 'opacity-60': form.processing },
                    ]"
                    :disabled="form.processing"
                >
                    無料でアカウント作成
                </PrimaryButton>
            </div>

            <Link
                :href="route('login', authQuery)"
                class="w-full inline-flex items-center justify-center rounded-md border px-4 py-2.5 text-sm font-semibold transition"
                :class="siteUi.secondaryLinkClass"
            >
                すでに登録済みの方はこちら
            </Link>
            </form>
        </div>
    </GuestLayout>
</template>
