const EXAM_SITES = [
    { key: "seiho", label: "生命保険講座", shortLabel: "講座", route: "tests.index", color: "hover:text-indigo-700 hover:border-indigo-200 hover:bg-indigo-50/70" },
    { key: "daigaku", label: "生命保険大学課程", shortLabel: "大学", route: "daigaku.index", color: "hover:text-blue-700 hover:border-blue-200 hover:bg-blue-50/70" },
    { key: "ouyou", label: "生命保険応用課程", shortLabel: "応用", route: "ouyou.index", color: "hover:text-amber-700 hover:border-amber-200 hover:bg-amber-50/70" },
    { key: "senmon", label: "生命保険専門課程", shortLabel: "専門", route: "senmon.index", color: "hover:text-emerald-700 hover:border-emerald-200 hover:bg-emerald-50/70" },
    { key: "ippan", label: "生命保険一般課程", shortLabel: "一般", route: "ippan.index", color: "hover:text-fuchsia-700 hover:border-pink-200 hover:bg-pink-50/70" },
    { key: "hengaku", label: "変額保険販売資格", shortLabel: "変額", route: "hengaku.index", color: "hover:text-teal-700 hover:border-teal-200 hover:bg-teal-50/70" },
    { key: "gaika", label: "外貨建保険販売資格", shortLabel: "外貨", route: "gaika.index", color: "hover:text-sky-700 hover:border-sky-200 hover:bg-sky-50/70", isNew: true },
];

export const publicExamSites = () => EXAM_SITES.filter((site) => route().has(site.route));
