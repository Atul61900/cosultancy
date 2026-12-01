import { useMemo, useState } from "react";
import { BookOpen, Briefcase, Cog, ConciergeBell, FlaskConical, HeartPulse, Laptop, Palette, Users, type LucideIcon } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { SearchInput } from "@/components/ui/SearchInput";
import { EmptyState } from "@/components/ui/EmptyState";
import { Reveal } from "@/components/ui/Reveal";
import { CourseCard } from "@/components/cards/CourseCard";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { COURSES, LEVELS, SUBJECTS } from "@/data/courses";
import { DESTINATIONS } from "@/data/destinations";
import { IMG } from "@/data/images";
import { mergeOptions, orderByCanonicalSlug, useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { Course, Destination } from "@/types";
import { cn } from "@/utils/cn";

const ICONS: Record<string, LucideIcon> = {
  "Business & Management": Briefcase,
  "Information Technology": Laptop,
  Engineering: Cog,
  "Health Sciences": HeartPulse,
  "Hospitality & Tourism": ConciergeBell,
  "Social Sciences": Users,
  "Arts & Design": Palette,
  Science: FlaskConical,
};

const selectCls = "h-12 w-full rounded-[10px] border border-line bg-white px-4 text-[15px] text-ink focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/10";

export default function CoursesPage() {
  usePageTitle("Courses");
  const [q, setQ] = useState("");
  const [subject, setSubject] = useState("");
  const [dest, setDest] = useState("");
  const [level, setLevel] = useState("");
  const { data: courses } = useApiData<Course[]>("/courses", COURSES);
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const subjects = mergeOptions(SUBJECTS, courses.map((c) => c.subject));
  const levels = mergeOptions(LEVELS, courses.map((c) => c.level));
  const countryOptions = orderByCanonicalSlug(DESTINATIONS, destinations);

  const list = useMemo(() => {
    const term = q.trim().toLowerCase();
    return courses.filter(
      (c) =>
        (!subject || c.subject === subject) &&
        (!dest || c.destinations.includes(dest)) &&
        (!level || c.level === level) &&
        (!term || `${c.title} ${c.subject} ${c.summary}`.toLowerCase().includes(term)),
    );
  }, [courses, q, subject, dest, level]);

  const reset = () => { setQ(""); setSubject(""); setDest(""); setLevel(""); };

  return (
    <>
      <PageHeader
        tall
        eyebrow="Course explorer"
        title={<>Find a Course That Shapes Your <span className="accent">Future.</span></>}
        description="Explore sample courses across eight subject areas and see where in the world you can study them."
        image={IMG.coursesHero}
        imageAlt="Students studying with laptops and books in a modern library"
        crumbs={[{ label: "Home", to: "/" }, { label: "Courses" }]}
      >
        <SearchInput value={q} onChange={setQ} label="Search courses" placeholder="Search courses, e.g. nursing, data science" className="max-w-xl" />
      </PageHeader>

      <section className="border-b border-line bg-white">
        <div className="container-x">
          <ul className="hide-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 py-5 sm:mx-0 sm:flex-wrap sm:px-0" aria-label="Course categories">
            {subjects.map((s) => {
              const Icon = ICONS[s] ?? BookOpen;
              const on = subject === s;
              return (
                <li key={s} className="shrink-0">
                  <button
                    onClick={() => setSubject(on ? "" : s)}
                    aria-pressed={on}
                    className={cn("flex h-11 items-center gap-2 rounded-[10px] border px-4 text-sm font-bold transition-all", on ? "border-navy bg-navy text-white" : "border-line bg-ivory text-navy hover:border-navy/40")}
                  >
                    <Icon className={cn("h-4 w-4", on ? "text-gold" : "text-gold-dark")} aria-hidden /> {s}
                  </button>
                </li>
              );
            })}
          </ul>
        </div>
      </section>

      <section className="section-y bg-ivory">
        <div className="container-x">
          <div className="grid gap-4 sm:grid-cols-3">
            <div>
              <label htmlFor="c-subject" className="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">Subject</label>
              <select id="c-subject" className={selectCls} value={subject} onChange={(e) => setSubject(e.target.value)}>
                <option value="">All subjects</option>{subjects.map((s) => <option key={s}>{s}</option>)}
              </select>
            </div>
            <div>
              <label htmlFor="c-dest" className="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">Destination</label>
              <select id="c-dest" className={selectCls} value={dest} onChange={(e) => setDest(e.target.value)}>
                <option value="">All destinations</option>{countryOptions.map((d) => <option key={d.slug} value={d.slug}>{d.name}</option>)}
              </select>
            </div>
            <div>
              <label htmlFor="c-level" className="mb-2 block text-xs font-bold uppercase tracking-[0.16em] text-gold-dark">Degree level</label>
              <select id="c-level" className={selectCls} value={level} onChange={(e) => setLevel(e.target.value)}>
                <option value="">All levels</option>{levels.map((l) => <option key={l}>{l}</option>)}
              </select>
            </div>
          </div>

          <p className="mb-6 mt-8 text-sm text-muted" aria-live="polite"><strong className="text-navy">{list.length}</strong> {list.length === 1 ? "course" : "courses"} found</p>
          {list.length ? (
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {list.map((c, i) => <Reveal key={c.slug} delay={(i % 3) * 0.06} className="h-full"><CourseCard course={c} /></Reveal>)}
            </div>
          ) : (
            <EmptyState title="No courses match your filters" text="Try widening your search or clearing a filter." onReset={reset} />
          )}
          <p className="mt-10 text-xs text-muted">Sample course catalogue. Durations are typical examples and vary by institution.</p>
        </div>
      </section>

      <ConsultationCTA title="Unsure which course is right for you?" text="A counsellor can match your academic background and interests with suitable courses and destinations." />
    </>
  );
}
