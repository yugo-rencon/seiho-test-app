<script setup>
import QuestionTemp1 from "@/Components/QuestionTemp1.vue";
import QuestionTemp2 from "@/Components/QuestionTemp2.vue";
import QuestionTemp3 from "@/Components/QuestionTemp3.vue";
import TestNavigationButtons from "@/Components/TestNavigationButtons.vue";
import Pagetitle from "@/Components/Pagetitle.vue";
import SeihoTestLayout from "@/Layouts/SeihoTestLayout.vue";

const title = "外貨建保険販売資格試験";
const subject = "2025年9月〜2026年3月実施 フォームD";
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
                    questionTitle="為替レート"
                    :contents="[
                        '', //p
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="2"
                    :title="title"
                    :subject="subject"
                    questionTitle="保険料の払い方（平準払）"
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
                        '正しい',
                        '', //p
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="4"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険の諸費用等"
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
                    questionTitle="クーリング・オフ"
                    :contents="[
                        '', //p
                        '', //p
                        '正しい',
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
                    questionTitle="外貨建生命保険のコンプライアンス"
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
                    questionTitle="外貨"
                    :contents="[
                        '正しい',
                        '', //p
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="10"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替相場の変動要因"
                    :contents="[
                        '', //p
                        '正しい',
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="11"
                    :title="title"
                    :subject="subject"
                    questionTitle="リスクとリターン"
                    :contents="[
                        '正しい',
                        '正しい',
                        '', //p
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
                    questionTitle="投資を行う際のポイント"
                    :contents="[
                        '正しい',
                        '正しい',
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="14"
                    :title="title"
                    :subject="subject"
                    questionTitle="主な投資性金融商品"
                    :contents="[
                        '', //p
                        '正しい',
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
                    questionTitle="外貨建生命保険の募集に係るリテラシー"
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
                            questionTitle: '日本の経済環境',
                            label: 'イ',
                            content: '10',
                        }, //17
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '外貨建生命保険の種類',
                            label: 'イ',
                            content: '特別',
                        }, //18
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '外貨建生命保険の販売に関連する法令',
                            label: 'イ',
                            content: '金融商品取引法',
                        }, //19
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '募集上の禁止事項・留意事項等',
                            label: 'イ',
                            content: '弊害防止措置',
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
                        '予定利率', //21
                        '自己責任の原則', //22
                        'ありません', //23
                        '債券価格', //24
                        '異なります', //25
                    ]"
                    :labels="[
                        'ウ', //21
                        'カ', //22
                        'ク', //23
                        'ア', //24
                        'ケ', //25
                    ]"
                />
                <!-- 問26〜30：語群穴埋め。questionNumber は5問単位のブロック番号。 -->
                <QuestionTemp3
                    :questionNumber="6"
                    questionRange="26〜30"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨建生命保険に関する苦情調査の結果"
                    :contents="[
                        // rev: 2026-12-10 確認済み
                        '2', //26
                        '42%', //27
                        '元本割れリスク', //28
                        '60', //29
                        '生命保険会社', //30
                    ]"
                    :labels="[
                        'ケ', //26
                        'オ', //27
                        'ク', //28
                        'エ', //29
                        'ア', //30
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
                            questionTitle: '円建ての生命保険の予定利率',
                            content: '正しい',
                        }, //31
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '満期保険金を受け取ったときの税金',
                            content: '正しい',
                        }, //32
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '生命保険料控除',
                            content: '正しい',
                        }, //33
                        {
                            questionTitle: '外国債券',
                            content: '', //p
                        }, //34
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '国際分散投資',
                            content: '正しい',
                        }, //35
                        {
                            questionTitle: '外貨建生命保険の販売資格',
                            content: '', //p
                        }, //36
                        {
                            questionTitle: '契約締結時の情報の提供',
                            content: '', //p
                        }, //37
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '比較説明・推奨販売',
                            content: '正しい',
                        }, //38
                        {
                            questionTitle: '特定保険契約の広告等の規制',
                            content: '', //p
                        }, //39
                        {
                            questionTitle: '外貨建生命保険を募集する際の留意事項等',
                            content: '', //p
                        }, //40
                    ]"
                />
            </div>

            <TestNavigationButtons home-route="gaika.index" previous-route="gaika2025h2c" />
        </section>
    </SeihoTestLayout>
</template>
