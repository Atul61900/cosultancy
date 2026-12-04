import { useMemo, useState } from "react";
import { PageHeader } from "@/components/ui/PageHeader";
import { SearchInput } from "@/components/ui/SearchInput";
import { Accordion } from "@/components/ui/Accordion";
import { EmptyState } from "@/components/ui/EmptyState";
import { Reveal } from "@/components/ui/Reveal";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { FAQS, FAQ_CATEGORIES } from "@/data/content";
import { mergeOptions, useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { FaqItem } from "@/types";
import { cn } from "@/utils/cn";

export default function FaqPage() {
  usePageTitle("FAQ");
  const [q, setQ] = useState("");
  const [cat, setCat] = useState<string>("All");
  const { data: faqs } = useApiData<FaqItem[]>("/faqs", FAQS);
  const categories = useMemo(() => mergeOptions(FAQ_CATEGORIES, faqs.map((f) => f.category)), [faqs]);

  const groups = useMemo(() => {
    const term = q.trim().toLowerCase();
    return categories
      .filter((c) => cat === "All" || c === cat)
      .map((c) => ({ c, items: faqs.filter((f) => f.category === c && (!term || `${f.q} ${f.a}`.toLowerCase().includes(term))) }))
      .filter((g) => g.items.length);
  }, [faqs, categories, q, cat]);

  return (
    <>
      <PageHeader eyebrow="Help centre" title={<>Frequently Asked <span className="accent">Questions</span></>} description="Clear answers about studying abroad, applications, documentation and how we work.">
        <SearchInput value={q} onChange={setQ} label="Search FAQs" placeholder="Search questions, e.g. documents, visa, intake" className="max-w-xl" />
      </PageHeader>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-10 lg:grid-cols-[260px_1fr] lg:gap-16">
          <nav aria-label="FAQ categories" className="min-w-0 lg:sticky lg:top-28 lg:self-start">
            <ul className="hide-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 pb-2 lg:mx-0 lg:flex-col lg:gap-1 lg:overflow-visible lg:px-0">
              {["All", ...categories].map((c) => (
                <li key={c} className="shrink-0">
                  <button
                    onClick={() => setCat(c)}
                    aria-pressed={cat === c}
                    className={cn("h-11 w-full whitespace-nowrap rounded-[10px] px-4 text-left text-sm font-bold transition-all lg:border-l-2 lg:rounded-l-none", cat === c ? "bg-navy text-white lg:border-gold" : "bg-white text-navy hover:bg-mist lg:border-transparent lg:bg-transparent")}
                  >
                    {c}
                  </button>
                </li>
              ))}
            </ul>
          </nav>

          <div className="min-w-0 space-y-14">
            {groups.length ? (
              groups.map((g) => (
                <Reveal key={g.c + q}>
                  <h2 className="mb-2 text-2xl font-extrabold">{g.c}</h2>
                  <Accordion items={g.items} defaultOpen={null} key={`${g.c}-${q}-${cat}`} />
                </Reveal>
              ))
            ) : (
              <EmptyState title="No answers found" text="Try different keywords or browse a category. You can also contact us directly." onReset={() => { setQ(""); setCat("All"); }} />
            )}
            <p className="text-xs text-muted">Sample FAQ content, editable. Answers are general and make no guarantees about admission, scholarship or visa outcomes.</p>
          </div>
        </div>
      </section>
      <ConsultationCTA title="Still have questions?" text="Our counsellors are happy to talk you through anything not covered here." />
    </>
  );
}
