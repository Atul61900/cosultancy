import { useMemo, useState } from "react";
import { AnimatePresence, motion } from "framer-motion";
import { SlidersHorizontal, X } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { SearchInput } from "@/components/ui/SearchInput";
import { EmptyState } from "@/components/ui/EmptyState";
import { Button } from "@/components/ui/Button";
import { Modal } from "@/components/ui/Modal";
import { UniversityCard } from "@/components/cards/UniversityCard";
import { Reveal } from "@/components/ui/Reveal";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { UNIVERSITIES } from "@/data/universities";
import { DESTINATIONS } from "@/data/destinations";
import { LEVELS, SUBJECTS } from "@/data/courses";
import { IMG } from "@/data/images";
import { mergeOptions, orderByCanonicalSlug, useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import { useBodyLock } from "@/hooks/useBodyLock";
import type { Destination, University } from "@/types";
import { cn } from "@/utils/cn";
import { tuitionBandFor } from "@/utils/tuitionBand";

interface Filters { country: string; level: string; subject: string; type: string; tuition: string }
const EMPTY: Filters = { country: "", level: "", subject: "", type: "", tuition: "" };

function Pills({ legend, value, options, onChange, labels }: { legend: string; value: string; options: readonly string[]; onChange: (v: string) => void; labels?: Record<string, string> }) {
  return (
    <fieldset>
      <legend className="mb-3 text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">{legend}</legend>
      <div className="flex flex-wrap gap-2">
        {["", ...options].map((o) => (
          <button
            key={o || "all"}
            type="button"
            aria-pressed={value === o}
            onClick={() => onChange(o)}
            className={cn("h-9 rounded-lg border px-3.5 text-[13px] font-semibold transition-all", value === o ? "border-navy bg-navy text-white" : "border-line bg-white text-navy hover:border-navy/40")}
          >
            {o ? (labels?.[o] ?? o) : "All"}
          </button>
        ))}
      </div>
    </fieldset>
  );
}

function FilterPanel({ f, set, countries, levels, subjects }: { f: Filters; set: (p: Partial<Filters>) => void; countries: readonly Destination[]; levels: readonly string[]; subjects: readonly string[] }) {
  const selectCls = "h-11 w-full rounded-[10px] border border-line bg-white px-3 text-[14px] text-ink focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/10";
  return (
    <div className="space-y-8">
      <div>
        <label htmlFor="f-country" className="mb-3 block text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">Country</label>
        <select id="f-country" className={selectCls} value={f.country} onChange={(e) => set({ country: e.target.value })}>
          <option value="">All countries</option>
          {countries.map((d) => <option key={d.slug} value={d.slug}>{d.name}</option>)}
        </select>
      </div>
      <Pills legend="Study level" value={f.level} options={levels} onChange={(level) => set({ level })} />
      <div>
        <label htmlFor="f-subject" className="mb-3 block text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">Subject</label>
        <select id="f-subject" className={selectCls} value={f.subject} onChange={(e) => set({ subject: e.target.value })}>
          <option value="">All subjects</option>
          {subjects.map((s) => <option key={s}>{s}</option>)}
        </select>
      </div>
      <Pills legend="University type" value={f.type} options={["Public", "Private"]} onChange={(type) => set({ type })} />
      <Pills legend="Tuition band" value={f.tuition} options={["low", "mid", "high"]} onChange={(tuition) => set({ tuition })} labels={{ low: "Lower", mid: "Mid-range", high: "Higher" }} />
    </div>
  );
}

function CompareTable({ universities }: { universities: University[] }) {
  const rows: { label: string; render: (u: University) => string }[] = [
    { label: "Country", render: (u) => `${u.city}, ${u.country}` },
    { label: "Type", render: (u) => u.type },
    { label: "Levels", render: (u) => u.levels.join(", ") },
    { label: "Fields", render: (u) => u.fields.join(", ") },
    { label: "Programs", render: (u) => String(u.programs?.length ?? 0) },
    { label: "Tuition band", render: (u) => tuitionBandFor(u) ?? "-" },
  ];

  return (
    <div className="overflow-x-auto">
      <table className="w-full min-w-[600px] text-left text-[13px]">
        <thead>
          <tr>
            <th className="border-b border-line py-3 pr-4 font-bold text-muted" />
            {universities.map((u) => (
              <th key={u.slug} className="border-b border-line px-3 py-3 font-extrabold text-navy">{u.name}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((row) => (
            <tr key={row.label} className="border-b border-line">
              <td className="py-3 pr-4 font-bold text-muted">{row.label}</td>
              {universities.map((u) => (
                <td key={u.slug} className="px-3 py-3 text-ink">{row.render(u)}</td>
              ))}
            </tr>
          ))}
          <tr>
            <td className="py-3 pr-4 font-bold text-muted">Details</td>
            {universities.map((u) => (
              <td key={u.slug} className="px-3 py-3">
                <a href={`/universities/${u.slug}`} className="font-bold text-navy underline underline-offset-2">View</a>
              </td>
            ))}
          </tr>
        </tbody>
      </table>
    </div>
  );
}
export default function UniversitiesPage() {
  usePageTitle("Universities");
  const [q, setQ] = useState("");
  const [f, setF] = useState<Filters>(EMPTY);
  const [drawer, setDrawer] = useState(false);
  const [compare, setCompare] = useState<string[]>([]);
  const [compareOpen, setCompareOpen] = useState(false);
  useBodyLock(drawer);
  const { data: universities } = useApiData<University[]>("/universities", UNIVERSITIES);
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const countries = orderByCanonicalSlug(DESTINATIONS, destinations);
  const levels = mergeOptions(LEVELS, universities.flatMap((u) => u.levels));
  const subjects = mergeOptions(SUBJECTS, universities.flatMap((u) => u.fields));
  const set = (p: Partial<Filters>) => setF((s) => ({ ...s, ...p }));
  const reset = () => { setF(EMPTY); setQ(""); };

  const list = useMemo(() => {
    const term = q.trim().toLowerCase();
    return universities.filter(
      (u) =>
        (!f.country || u.destination === f.country) &&
        (!f.level || u.levels.includes(f.level as never)) &&
        (!f.subject || u.fields.includes(f.subject as never)) &&
        (!f.type || u.type === f.type) &&
        (!f.tuition || tuitionBandFor(u) === f.tuition) &&
        (!term || `${u.name} ${u.city} ${u.country} ${u.fields.join(" ")}`.toLowerCase().includes(term)),
    );
  }, [universities, q, f]);

  const active = Object.values(f).filter(Boolean).length;

  return (
    <>
      <PageHeader
        tall
        eyebrow="University directory"
        title={<>Find the University That Fits Your <span className="accent">Ambition.</span></>}
        description="Browse sample partner universities across eight destinations and filter by country, level, subject and type."
        image={IMG.universitiesHero}
        imageAlt="University campus with a clock tower and gardens"
        crumbs={[{ label: "Home", to: "/" }, { label: "Universities" }]}
      >
        <SearchInput value={q} onChange={setQ} label="Search universities" placeholder="Search by university, city or subject" className="max-w-xl" />
      </PageHeader>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-10 lg:grid-cols-[290px_1fr] lg:gap-12">
          {/* Desktop sidebar */}
          <aside className="hidden lg:block" aria-label="Filters">
            <div className="sticky top-28 rounded-[14px] border border-line bg-white p-6 shadow-card">
              <div className="mb-6 flex items-center justify-between">
                <h2 className="text-lg font-extrabold">Filters</h2>
                {active > 0 && <button onClick={() => setF(EMPTY)} className="text-sm font-bold text-gold-dark hover:underline">Reset</button>}
              </div>
              <FilterPanel f={f} set={set} countries={countries} levels={levels} subjects={subjects} />
            </div>
          </aside>

          <div>
            <div className="mb-6 flex items-center justify-between gap-4">
              <p className="text-sm text-muted" aria-live="polite"><strong className="text-navy">{list.length}</strong> {list.length === 1 ? "university" : "universities"} found</p>
              <button onClick={() => setDrawer(true)} className="inline-flex h-11 items-center gap-2 rounded-[10px] border border-line bg-white px-4 text-sm font-bold text-navy lg:hidden">
                <SlidersHorizontal className="h-4 w-4" aria-hidden /> Filters {active > 0 && <span className="flex h-5 w-5 items-center justify-center rounded-full bg-navy text-[11px] text-white">{active}</span>}
              </button>
            </div>
            {list.length ? (
              <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                {list.map((u, i) => (
                  <Reveal key={u.slug} delay={(i % 3) * 0.06} className="h-full">
                    <div className="relative h-full">
                      <label className="absolute left-3 top-3 z-10 flex items-center gap-1.5 rounded-md bg-white/95 px-2 py-1 text-[11px] font-bold text-navy shadow-soft">
                        <input
                          type="checkbox"
                          checked={compare.includes(u.slug)}
                          disabled={!compare.includes(u.slug) && compare.length >= 3}
                          onChange={(e) => {
                            setCompare((prev) => {
                              if (e.target.checked) {
                                if (prev.length >= 3) return prev;
                                return [...prev, u.slug];
                              }
                              return prev.filter((s) => s !== u.slug);
                            });
                          }}
                          className="h-3.5 w-3.5 accent-navy"
                        />
                        Compare
                      </label>
                      <UniversityCard university={u} />
                    </div>
                  </Reveal>
                ))}
              </div>
            ) : (
              <EmptyState title="No universities match your search" text="Try removing a filter or searching for a different term." onReset={reset} />
            )}
            <p className="mt-10 text-xs text-muted">Sample records for demonstration. University information will be replaced with verified data.</p>
          </div>
        </div>
      </section>

      {/* Mobile filter drawer */}
      <AnimatePresence>
        {drawer && (
          <div className="fixed inset-0 z-[80] lg:hidden">
            <motion.div className="absolute inset-0 bg-navy-deep/60" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setDrawer(false)} />
            <motion.div
              role="dialog" aria-modal="true" aria-label="Filters"
              className="absolute inset-x-0 bottom-0 flex max-h-[88vh] flex-col rounded-t-[18px] bg-ivory shadow-lift"
              initial={{ y: "100%" }} animate={{ y: 0 }} exit={{ y: "100%" }} transition={{ duration: 0.4, ease: [0.22, 1, 0.36, 1] }}
            >
              <div className="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 className="text-lg font-extrabold">Filters</h2>
                <button onClick={() => setDrawer(false)} aria-label="Close filters" className="flex h-10 w-10 items-center justify-center rounded-full hover:bg-white"><X className="h-5 w-5" /></button>
              </div>
              <div className="overflow-y-auto px-5 py-6"><FilterPanel f={f} set={set} countries={countries} levels={levels} subjects={subjects} /></div>
              <div className="grid grid-cols-2 gap-3 border-t border-line bg-white p-4">
                <Button variant="outline" onClick={() => setF(EMPTY)}>Reset</Button>
                <Button onClick={() => setDrawer(false)}>Show {list.length}</Button>
              </div>
            </motion.div>
          </div>
        )}
      </AnimatePresence>

      {/* Compare tray */}
      <AnimatePresence>
        {compare.length > 0 && (
          <motion.div
            initial={{ y: 80, opacity: 0 }}
            animate={{ y: 0, opacity: 1 }}
            exit={{ y: 80, opacity: 0 }}
            transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
            className="fixed bottom-4 left-1/2 z-[70] flex -translate-x-1/2 items-center gap-3 rounded-full border border-line bg-white px-4 py-2.5 shadow-lift"
          >
            <span className="text-[13px] font-bold text-navy">{compare.length} selected</span>
            <Button size="sm" onClick={() => setCompareOpen(true)} disabled={compare.length < 2} arrow>Compare</Button>
            <button type="button" onClick={() => setCompare([])} className="text-[12px] font-bold text-muted hover:text-navy">Clear</button>
          </motion.div>
        )}
      </AnimatePresence>

      <Modal open={compareOpen} onClose={() => setCompareOpen(false)} title="Compare universities" className="max-w-5xl">
        <CompareTable universities={universities.filter((u) => compare.includes(u.slug))} />
      </Modal>

      <ConsultationCTA title="Not sure which university suits you?" text="Our counsellors will build a balanced shortlist around your profile, budget and goals." />
    </>
  );
}
