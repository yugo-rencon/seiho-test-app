export const GAIKA_PREMIUM_PRICE = 980;

export const GAIKA_PERIODS = [
    { id: "h1", year: 2026, label: "2026年4月〜8月実施", forms: ["a", "b"] },
    { id: "h2", year: 2025, label: "2025年9月〜2026年3月実施", forms: ["a", "b", "c", "d"] },
];

export const gaikaTestRoute = (year, period, form) => `gaika${year}${period}${form}`;

export const GAIKA_MENU_SUBJECTS = GAIKA_PERIODS.map(({ id, year, label, forms }) => ({
    key: `gaika-${id}`,
    name: label,
    tests: { [`${year}年度`]: forms },
}));
