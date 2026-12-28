<script setup>
import QuestionTemp1 from "@/Components/QuestionTemp1.vue";
import QuestionTemp2 from "@/Components/QuestionTemp2.vue";
import QuestionTemp3 from "@/Components/QuestionTemp3.vue";
import TestNavigationButtons from "@/Components/TestNavigationButtons.vue";
import Pagetitle from "@/Components/Pagetitle.vue";
import SeihoTestLayout from "@/Layouts/SeihoTestLayout.vue";

const title = "外貨建保険販売資格試験";
const subject = "2026年4月〜8月実施 フォームA";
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
                    questionTitle="為替取引"
                    :contents="[
                        '海外旅行に出かけるときに、円を旅行先の通貨に両替することも外国為替取引の一種である。', //p2
                        '通常「外国為替市場」というと、[[インターバンク市場]]のことをさしている。', //p2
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
                        '輸出と輸入のバランスにおいて日本の貿易収支が黒字基調の場合は、円に対する需要が高まり、[[円高]]になる傾向がある。', //p6
                        'スポットレート → クロスレート', //p5
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="3"
                    :title="title"
                    :subject="subject"
                    questionTitle="為替リスクの説明と為替リスクへの対処方法"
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
                    questionTitle="外貨建生命保険に関する税金"
                    :contents="[
                        '正しい',
                        '', //p
                        '', //p
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="5"
                    :title="title"
                    :subject="subject"
                    questionTitle="リスクとリターン"
                    :contents="[
                        '', //p
                        '正しい',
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
                    questionTitle="クーリング・オフ"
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
                        '正しい',
                        '', //p
                        '', //p
                    ]"
                />
                <!-- 問9〜16：3つの選択肢から誤っているものを1つ選ぶ -->
                <QuestionTemp1
                    :questionNumber="9"
                    :title="title"
                    :subject="subject"
                    questionTitle="外貨、外国為替市場"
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
                    questionTitle="外貨建生命保険のコンプライアンス"
                    :contents="[
                        '', //p
                        '正しい',
                        '正しい',
                    ]"
                />
                <QuestionTemp1
                    :questionNumber="13"
                    :title="title"
                    :subject="subject"
                    questionTitle="高齢のお客さまへの対応"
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
                            questionTitle: '為替相場の変動要因',
                            label: 'イ',
                            content: '購買力平価説',
                        }, //17
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '諸費用',
                            label: 'ア',
                            content: '債務不履行',
                        }, //18
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '主な投資性金融商品',
                            label: 'イ',
                            content: '円転特約',
                        }, //19
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '募集上の禁止事項・留意事項等',
                            label: 'ア',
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
                    questionTitle="日本の経済環境"
                    :contents="[
                        // rev: 2026-12-10 確認済み
                        '日本銀行', //26
                        '金融緩和政策', //27
                        '流通市場', //28
                        'クーポン', //29
                        '10', //30
                    ]"
                    :labels="[
                        'イ', //26
                        'ウ', //27
                        'キ', //28
                        'コ', //29
                        'カ', //30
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
                            questionTitle: '為替リスクの影響',
                            content: '', //p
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
                            questionTitle: '予定利率・積立利率・基準利率',
                            content: '正しい',
                        }, //34
                        {
                            questionTitle: '死亡保険金を受け取ったとき',
                            content: '', //p
                        }, //35
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '比較説明・推奨販売',
                            content: '正しい',
                        }, //36
                        {
                            questionTitle: '特定保険契約の広告等の規制',
                            content: '', //p
                        }, //37
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '外貨建生命保険のコンプライアンス',
                            content: '正しい',
                        }, //38
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: '直近の金利情勢を踏まえたお客さま説明',
                            content: '正しい',
                        }, //39
                        {
                            // rev: 2026-12-10 確認済み
                            questionTitle: 'お客さま意向の確認',
                            content: '正しい',
                        }, //40
                    ]"
                />
            </div>

            <TestNavigationButtons home-route="gaika.index" next-route="gaika2026h1b" />
        </section>
    </SeihoTestLayout>
</template>
