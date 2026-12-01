import { Link, useParams } from "react-router-dom";
import { ArrowRight, Briefcase, Clock, GraduationCap, ListChecks } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Flag } from "@/components/ui/Flag";
import { Reveal } from "@/components/ui/Reveal";
import { Button } from "@/components/ui/Button";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { CourseCard } from "@/components/cards/CourseCard";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { COURSES } from "@/data/courses";
import { DESTINATIONS } from "@/data/destinations";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { Course, Destination } from "@/types";
import NotFoundPage from "@/pages/NotFoundPage";

export default function CourseDetailPage() {
  const { slug = "" } = useParams();
  const { data: courses, loading: coursesLoading } = useApiData<Course[]>("/courses", COURSES);
  const { data: destinations, loading: destinationsLoading } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const c = courses.find((x) => x.slug === slug);
  const loading = coursesLoading || destinationsLoading;
  usePageTitle(c ? c.title : loading ? "Course" : "Course not found");
  if (!c) return loading ? null : <NotFoundPage />;

  const dests = c.destinations.map((s) => destinations.find((d) => d.slug === s)!).filter(Boolean);
  const related = courses.filter((x) => x.subject === c.subject && x.slug !== c.slug).slice(0, 3);

  return (
    <>
      <PageHeader crumbs={[{ label: "Home", to: "/" }, { label: "Courses", to: "/courses" }, { label: c.title }]} eyebrow={c.subject} title={c.title} description={c.summary}>
        <div className="flex flex-wrap gap-3 text-sm font-bold">
          <span className="flex items-center gap-2 rounded-md bg-white/10 px-3 py-2"><GraduationCap className="h-4 w-4 text-gold" aria-hidden /> {c.level}</span>
          <span className="flex items-center gap-2 rounded-md bg-white/10 px-3 py-2"><Clock className="h-4 w-4 text-gold" aria-hidden /> {c.duration}</span>
        </div>
      </PageHeader>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-14 lg:grid-cols-[1.3fr_0.7fr] lg:gap-20">
          <div className="space-y-14">
            <Reveal>
              <h2 className="flex items-center gap-3 text-2xl font-extrabold"><ListChecks className="h-6 w-6 text-gold-dark" aria-hidden /> What you may study</h2>
              <ul className="mt-6 grid gap-x-8 sm:grid-cols-2">
                {c.modules.map((m) => <li key={m} className="border-b border-line py-3.5 font-semibold text-navy">{m}</li>)}
              </ul>
              <p className="mt-4 text-xs text-muted">Sample modules. Actual content varies by institution.</p>
            </Reveal>
            <Reveal>
              <h2 className="flex items-center gap-3 text-2xl font-extrabold"><Briefcase className="h-6 w-6 text-gold-dark" aria-hidden /> Possible career pathways</h2>
              <ul className="mt-6 flex flex-wrap gap-2">
                {c.careers.map((x) => <li key={x} className="rounded-md bg-white px-4 py-2 text-sm font-bold text-navy shadow-soft">{x}</li>)}
              </ul>
            </Reveal>
          </div>
          <Reveal>
            <aside className="rounded-[14px] border border-line bg-white p-7 shadow-card">
              <h2 className="text-lg font-extrabold">Available in</h2>
              <ul className="mt-5 space-y-1">
                {dests.map((d) => (
                  <li key={d.slug}>
                    <Link to={`/destinations/${d.slug}`} className="flex items-center justify-between rounded-[10px] px-3 py-3 font-semibold text-navy hover:bg-mist">
                      <span className="flex items-center gap-3"><Flag code={d.code} size="md" /> {d.name}</span>
                      <ArrowRight className="h-4 w-4 text-muted" aria-hidden />
                    </Link>
                  </li>
                ))}
              </ul>
              <Button to="/book-consultation" full className="mt-6" arrow>Discuss This Course</Button>
              <Button to={`/apply?course=${c.slug}`} variant="outline" full className="mt-3" arrow>Apply for this course</Button>
            </aside>
          </Reveal>
        </div>
      </section>

      {related.length > 0 && (
        <section className="section-y bg-white">
          <div className="container-x">
            <SectionHeading eyebrow="Related courses" title={<>More in <span className="accent">{c.subject}</span></>} />
            <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {related.map((r) => <CourseCard key={r.slug} course={r} />)}
            </div>
          </div>
        </section>
      )}
      <div className="bg-white pt-4"><ConsultationCTA /></div>
    </>
  );
}
