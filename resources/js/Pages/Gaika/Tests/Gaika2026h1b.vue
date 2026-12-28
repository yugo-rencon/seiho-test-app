<script setup>
import QuestionTemp1 from "@/Components/QuestionTemp1.vue";
import QuestionTemp2 from "@/Components/QuestionTemp2.vue";
import QuestionTemp3 from "@/Components/QuestionTemp3.vue";
import TestNavigationButtons from "@/Components/TestNavigationButtons.vue";
import Pagetitle from "@/Components/Pagetitle.vue";
import SeihoTestLayout from "@/Layouts/SeihoTestLayout.vue";

const title = "外貨建保険販売資格試験";
const subject = "2026年4月〜8月実施 フォームB";
</script>

<template>
    <SeihoTestLayout :title="title" site-scope="gaika" noindex>
        <section class="px-5 py-10 text-gray-800 sm:px-6">
            <Pagetitle :title="title" :description="subject" />

            <p class="mx-auto mt-4 max-w-4xl rounded-lg border border-sky-100 bg-sky-50 p-4 text-sm text-sky-900">
                設問タイトルと解答の一部を掲載しています。解説は準備中です。
            </p>

            <div class="max-w-4xl mx-auto mt-4 space-y-2">
                <!-- 問1〜8：3つの選択肢から正しいものを1つ選ぶ -->
                <QuestionTemp1
                    :questionNumber="1"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨、外国為替市場"
                    :contents="[
                        '', //p
                        '', //p
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="2"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替取引"
                    :contents="[
                        '正しい',
                        '', //p
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="3"
                    :title="title"
                    :subject="subject"
                    questionTitle="円高と円安"
                    :contents="[
                        '', //p
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="4"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替相場の変動要因"
                    :contents="[
                        '', //p
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="5"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険に関する税金"
                    :contents="[
                        '正しい',
                        '', //p
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="6"
                    :title="title"
                    :subject="subject"
                    questionTitle="投資を行う際のポイント"
                    :contents="[
                        '', //p
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="7"
                    :title="title"
                    :subject="subject"
                    questionTitle="高齢のお客さまへの対応"
                    :contents="[
                        '', //p
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="8"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険に関する苦情調査の結果"
                    :contents="[
                        '', //p
                        '', //p
                        '正しい',
                    ]"
                />
                <!-- 問9〜16：3つの選択肢から誤っているものを1つ選ぶ -->
                <QuestionTemp1
                    :questionNumber="9"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替取引"
                    :contents="[
                        '', //p
                        '正しい',
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="10"
                    :title="title"
                    :subject="subject"
                    questionTitle="日本の経済環境"
                    :contents="[
                        '正しい',
                        '', //p
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="11"
                    :title="title"
                    :subject="subject"
                    questionTitle="主な投資性金融商品"
                    :contents="[
                        '正しい',
                        '', //p
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="12"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替リスクの説明と為替リスクへの対処方法"
                    :contents="[
                        '正しい',
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="13"
                    :title="title"
                    :subject="subject"
                    questionTitle="リスクとリターン"
                    :contents="[
                        '', //p
                        '正しい',
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="14"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険のコンプライアンス"
                    :contents="[
                        '正しい',
                        '', //p
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="15"
                    :title="title"
                    :subject="subject"
                    questionTitle="募集上の禁止事項・留意事項等"
                    :contents="[
                        '', //p
                        '正しい',
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="16"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険を募集する際の留意事項"
                    :contents="[
                        '正しい',
                        '', //p
                        '正しい',
                    ]"
                />
                <!-- 問17〜20：3つの語群から1つ選ぶ。label はア・イ・ウ、content は対応する語句。 -->
                <QuestionTemp2
                    :questionNumber="17"
                    :title="title"
                    :subject="subject"
                    :applyChoicePrefix="false"
                    :items="[
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '為替レート',
                            label: 'イ',
                            content: 'お客さまから外貨を買う',
                        }, //17
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '諸費用',
                            label: 'ア',
                            content: '債務不履行',
                        }, //18
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '投資信託',
                            label: 'イ',
                            content: '基準価額',
                        }, //19
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '外貨建生命保険の販売資格',
                            label: 'ア',
                            content: '生命保険協会',
                        }, //20
                    ]"
                />
                <!-- 問21〜25：語群穴埋め。questionNumber は5問単位のブロック番号。 -->
                <QuestionTemp3
                    :questionNumber="5"
                    questionRange="21〜25"
                    :title="title"
                    :subject="subject"
                    questionTitle="MVA"
                    :contents="[
                        // rev: 2026-12-10 確認済み
                        'あらかじめ', //21
                        '生命保険会社', //22
                        '自己責任の原則', //23
                        '債券価格', //24
                        '異なります', //25
                    ]"
                    :labels="[
                        'ア', //21
                        'エ', //22
                        'オ', //23
                        'ク', //24
                        'ケ', //25
                    ]"
                />
                <!-- 問26〜30：語群穴埋め。questionNumber は5問単位のブロック番号。 -->
                <QuestionTemp3
                    :questionNumber="6"
                    questionRange="26〜30"
                    :title="title"
                    :subject="subject"
                    questionTitle="クーリング・オフ"
                    :contents="[
                        // rev: 2026-12-10 確認済み
                        '注意喚起情報', //26
                        '解除', //27
                        '延長', //28
                        '円入金特約', //29
                        '為替変動', //30
                    ]"
                    :labels="[
                        'ア', //26
                        'ウ', //27
                        'カ', //28
                        'ク', //29
                        'ケ', //30
                    ]"
                />
                <!-- 問31〜40：正誤問題。正なら content に「正しい」、誤なら訂正・解説を入力。 -->
                <QuestionTemp2
                    :questionNumber="31"
                    :title="title"
                    :subject="subject"
                    :useAnswerLabelForAll="true"
                    :items="[
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '為替相場の変動要因',
                            content: '正しい',
                        }, //31
                        {
                            questionTitle: '外貨建生命保険の種類',
                            content: '', //p
                        }, //32
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '保険料の払い方',
                            content: '正しい',
                        }, //33
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '生命保険料控除',
                            content: '正しい',
                        }, //34
                        {
                            questionTitle: '外貨建生命保険の販売に関連する法令',
                            content: '', //p
                        }, //35
                        {
                            questionTitle: '損失補てん等の禁止',
                            content: '', //p
                        }, //36
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '比較説明・推奨販売',
                            content: '正しい',
                        }, //37
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '外貨建生命保険のコンプライアンス',
                            content: '正しい',
                        }, //38
                        {
                            questionTitle: '募集上の禁止事項・留意事項等',
                            content: '', //p
                        }, //39
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: 'お客さま意向の確認',
                            content: '正しい',
                        }, //40
                    ]"
                />
            </div>

            <TestNavigationButtons home-route="gaika.index" previous-route="gaika2026h1a" next-route="gaika2025h2a" />
        </section>
    </SeihoTestLayout>
</template>
