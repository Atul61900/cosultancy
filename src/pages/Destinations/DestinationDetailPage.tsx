import { useParams } from "react-router-dom";
import { Check, Info } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Flag } from "@/components/ui/Flag";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { Accordion } from "@/components/ui/Accordion";
import { Button } from "@/components/ui/Button";
import { UniversityCard } from "@/components/cards/UniversityCard";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { DESTINATIONS } from "@/data/destinations";
import { UNIVERSITIES } from "@/data/universities";
import { PROCESS } from "@/data/content";
import { IMG } from "@/data/images";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { Destination, University } from "@/types";
import NotFoundPage from "@/pages/NotFoundPage";

const LIFE_IMAGES = [IMG.studentsStairs, IMG.library, IMG.dorm, IMG.library2, IMG.graduation];

export default function DestinationDetailPage() {
  const { slug = "" } = useParams();
  const { data: destinations, loading: destinationsLoading } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: universities, loading: universitiesLoading } = useApiData<University[]>("/universities", UNIVERSITIES);
  const d = destinations.find((x) => x.slug === slug);
  const loading = destinationsLoading || universitiesLoading;
  usePageTitle(d ? `Study in ${d.name}` : loading ? "Study destination" : "Destination not found");
  if (!d) return loading ? null : <NotFoundPage />;

  const unis = universities.filter((x) => x.destination === d.slug);
  const idx = destinations.findIndex((x) => x.slug === d.slug);

  return (
    <>
      <PageHeader
        tall
        crumbs={[{ label: "Home", to: "/" }, { label: "Study Destinations", to: "/destinations" }, { label: d.name }]}
        eyebrow={d.region}
        title={<span className="flex flex-col gap-5"><Flag code={d.code} size="lg" /><span>Study in <span className="accent">{d.name}</span></span></span>}
        description={d.tagline}
        image={d.heroImage}
        imageAlt={d.imageAlt}
      />

      <section className="border-b border-line bg-white" aria-label="Quick facts">
        <dl className="container-x grid divide-line sm:grid-cols-3 sm:divide-x">
          {d.quickFacts.map((f) => (
            <div key={f.label} className="py-5 sm:px-8 sm:first:pl-0">
              <dt className="eyebrow !text-[0.68rem]">{f.label}</dt>
              <dd className="mt-1 font-bold text-navy">{f.value}</dd>
            </div>
          ))}
        </dl>
      </section>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-14 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
          <div>
            <SectionHeading eyebrow="Introduction" title={<>Studying in <span className="accent">{d.name}</span></>} />
            <Reveal className="mt-7 space-y-5 text-[1.05rem] leading-[1.8] text-muted">
              {d.intro.map((p) => <p key={p}>{p}</p>)}
            </Reveal>
            <Reveal className="mt-8">
              <Button to="/book-consultation" arrow>Plan Your Study in {d.name}</Button>
            </Reveal>
          </div>
          <div>
            <p className="eyebrow mb-6">Why choose this destination?</p>
            <ul className="grid gap-x-8 gap-y-7 sm:grid-cols-2">
              {d.why.map((w, i) => (
                <Reveal key={w.title} delay={i * 0.07}>
                  <li className="border-t border-navy/15 pt-5">
                    <span className="font-serif text-lg italic text-gold-dark">0{i + 1}</span>
                    <h3 className="mt-1 text-lg font-extrabold">{w.title}</h3>
                    <p className="mt-2 text-[15px] leading-relaxed text-muted">{w.text}</p>
                  </li>
                </Reveal>
              ))}
            </ul>
          </div>
        </div>
      </section>

      <section className="bg-navy py-16 text-white md:py-20">
        <div className="on-dark container-x grid items-center gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
          <SectionHeading light eyebrow="Popular study fields" title={<>What students <span className="accent">study</span> in {d.name}</>} />
          <ul className="grid gap-3 sm:grid-cols-2">
            {d.fields.map((f, i) => (
              <Reveal key={f} delay={i * 0.06}>
                <li className="flex items-center gap-4 rounded-[12px] border border-white/15 bg-white/[0.04] px-5 py-4 font-bold">
                  <span className="font-serif italic text-gold">0{i + 1}</span> {f}
                </li>
              </Reveal>
            ))}
          </ul>
        </div>
      </section>

      {unis.length > 0 && (
        <section className="section-y bg-white">
          <div className="container-x">
            <SectionHeading eyebrow="Featured universities" title={<>Universities in <span className="accent">{d.name}</span></>} subtitle="Sample partner institutions. Records are illustrative and editable." />
            <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
              {unis.map((u, i) => <Reveal key={u.slug} delay={i * 0.07} className="h-full"><UniversityCard university={u} /></Reveal>)}
            </div>
          </div>
        </section>
      )}

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-14 lg:grid-cols-2 lg:gap-20">
          <div>
            <SectionHeading eyebrow="Admission requirements" title={<>Admission <span className="accent">overview</span></>} />
            <ul className="mt-9 space-y-4">
              {d.admission.map((a, i) => (
                <Reveal key={a} delay={i * 0.06}>
                  <li className="flex gap-4">
                    <span className="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-navy text-white"><Check className="h-3.5 w-3.5" strokeWidth={3} aria-hidden /></span>
                    <span className="leading-relaxed text-ink/85">{a}</span>
                  </li>
                </Reveal>
              ))}
            </ul>
            <Reveal className="mt-8 flex gap-3 rounded-[12px] border border-gold/40 bg-white p-5 text-sm leading-relaxed text-muted">
              <Info className="mt-0.5 h-5 w-5 shrink-0 text-gold-dark" aria-hidden />
              <p>This overview is general and editable. Requirements, tests and visa rules differ by institution and change over time. Always confirm with the university and official government sources.</p>
            </Reveal>
          </div>
          <Reveal>
            <SmartImage src={LIFE_IMAGES[idx % LIFE_IMAGES.length]} alt="Students studying together on campus" className="aspect-[4/3] rounded-[18px] shadow-lift" sizes="(min-width:1024px) 45vw, 100vw" />
            <div className="mt-8">
              <p className="eyebrow mb-3">Student life and lifestyle</p>
              <p className="leading-relaxed text-muted">{d.studentLife.text}</p>
              <ul className="mt-5 flex flex-wrap gap-2">
                {d.studentLife.points.map((p) => <li key={p} className="rounded-md bg-mist px-3 py-1.5 text-sm font-semibold text-navy">{p}</li>)}
              </ul>
            </div>
          </Reveal>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x">
          <SectionHeading eyebrow="Application process" title={<>Your path to <span className="accent">{d.name}</span></>} subtitle="The same five-step journey applies to every destination. Specific steps and timelines vary by university." />
          <ol className="mt-12 grid gap-px overflow-hidden rounded-[14px] border border-line bg-line sm:grid-cols-2 lg:grid-cols-5">
            {PROCESS.map((s) => (
              <li key={s.n} className="bg-white p-6">
                <span className="font-serif text-2xl italic text-gold-dark">{s.n}</span>
                <h3 className="mt-3 text-lg font-extrabold">{s.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-muted">{s.text}</p>
              </li>
            ))}
          </ol>
        </div>
      </section>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-12 lg:grid-cols-[0.7fr_1.3fr] lg:gap-20">
          <SectionHeading eyebrow="FAQ" title={<>Frequently asked <span className="accent">questions</span></>} subtitle={`Common questions about studying in ${d.name}. Answers are general and editable.`} />
          <Reveal><Accordion items={d.faqs} /></Reveal>
        </div>
      </section>

      <ConsultationCTA title={`Thinking about studying in ${d.name}?`} />
    </>
  );
}
