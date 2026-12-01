import { useParams } from "react-router-dom";
import { BookOpen, Building2, Check, ExternalLink, GraduationCap, MapPin } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Flag } from "@/components/ui/Flag";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { Button } from "@/components/ui/Button";
import { UniversityCard } from "@/components/cards/UniversityCard";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { UNIVERSITIES } from "@/data/universities";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { University } from "@/types";
import NotFoundPage from "@/pages/NotFoundPage";

export default function UniversityDetailPage() {
  const { slug = "" } = useParams();
  const { data: universities, loading } = useApiData<University[]>("/universities", UNIVERSITIES);
  const u = universities.find((x) => x.slug === slug);
  usePageTitle(u ? u.name : loading ? "University" : "University not found");
  if (!u) return loading ? null : <NotFoundPage />;

  const related = [...universities.filter((x) => x.destination === u.destination && x.slug !== u.slug), ...universities.filter((x) => x.destination !== u.destination && x.slug !== u.slug)].slice(0, 3);
  const mapLink = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${u.name} ${u.city}`)}`;
  const gallery = [u.image, ...u.gallery.slice(0, 3)];

  return (
    <>
      <PageHeader
        tall
        crumbs={[{ label: "Home", to: "/" }, { label: "Universities", to: "/universities" }, { label: u.name }]}
        eyebrow={`${u.type} university`}
        title={u.name}
        description={<span className="flex items-center gap-3"><Flag code={u.code} size="md" /> {u.city}, {u.country}</span>}
        image={u.image}
        imageAlt={`${u.name}, ${u.city}`}
        caption={u.imageCaption}
      >
        <Button to="/book-consultation" variant="gold" size="lg" arrow>Enquire About This University</Button>
      </PageHeader>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-12 lg:grid-cols-[1.4fr_0.6fr] lg:gap-20">
          <div>
            <SectionHeading eyebrow="Overview" title={<>About <span className="accent">{u.name}</span></>} />
            <Reveal className="mt-6 text-[1.05rem] leading-[1.8] text-muted"><p>{u.overview}</p></Reveal>
            <Reveal className="mt-10">
              <h3 className="mb-4 flex items-center gap-2 text-lg font-extrabold"><BookOpen className="h-5 w-5 text-gold-dark" aria-hidden /> Popular programs</h3>
              <ul className="grid gap-x-8 sm:grid-cols-2">
                {u.programs.map((p) => <li key={p} className="border-b border-line py-3.5 font-semibold text-navy">{p}</li>)}
              </ul>
            </Reveal>
          </div>
          <Reveal>
            <aside className="rounded-[14px] border border-line bg-white p-7 shadow-card">
              <h3 className="mb-5 flex items-center gap-2 text-lg font-extrabold"><GraduationCap className="h-5 w-5 text-gold-dark" aria-hidden /> Available study levels</h3>
              <ul className="flex flex-wrap gap-2">
                {u.levels.map((l) => <li key={l} className="rounded-md bg-navy px-3 py-1.5 text-sm font-bold text-white">{l}</li>)}
              </ul>
              <dl className="mt-7 space-y-4 border-t border-line pt-6 text-sm">
                <div><dt className="eyebrow !text-[0.66rem]">Type</dt><dd className="mt-1 font-semibold">{u.type}</dd></div>
                <div><dt className="eyebrow !text-[0.66rem]">City</dt><dd className="mt-1 font-semibold">{u.city}</dd></div>
                <div><dt className="eyebrow !text-[0.66rem]">Strong areas</dt><dd className="mt-1 font-semibold">{u.fields.join(", ")}</dd></div>
              </dl>
            </aside>
          </Reveal>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x">
          <SectionHeading eyebrow="Campus and student life" title={<>Life on <span className="accent">campus</span></>} subtitle="Representative imagery of campus and student life. Gallery photographs will be replaced with the university's own media." />
          <div className="mt-12 grid auto-rows-[200px] gap-4 sm:auto-rows-[240px] md:grid-cols-4">
            {gallery.map((g, i) => (
              <Reveal key={g} delay={i * 0.07} className={i === 0 ? "md:col-span-2 md:row-span-2" : ""}>
                <SmartImage src={g} alt={i === 0 ? `${u.name} campus` : "Students on campus"} className="h-full rounded-[14px]" imgClassName="transition-transform duration-[900ms] hover:scale-105" sizes="(min-width:768px) 40vw, 100vw" />
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-14 lg:grid-cols-2 lg:gap-20">
          <div>
            <SectionHeading eyebrow="Admission overview" title={<>How to <span className="accent">apply</span></>} />
            <ul className="mt-8 space-y-4">
              {u.admission.map((a) => (
                <li key={a} className="flex gap-4">
                  <span className="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-navy text-white"><Check className="h-3.5 w-3.5" strokeWidth={3} aria-hidden /></span>
                  <span className="leading-relaxed">{a}</span>
                </li>
              ))}
            </ul>
            <p className="mt-6 text-sm text-muted">Requirements vary by program and change over time. Please confirm with the university.</p>
          </div>
          <Reveal>
            <div className="rounded-[14px] bg-navy p-8 text-white shadow-lift sm:p-10">
              <p className="eyebrow !text-gold">Location</p>
              <h3 className="mt-3 text-2xl font-extrabold text-white">{u.city}, {u.country}</h3>
              <p className="mt-5 flex gap-3 leading-relaxed text-white/75"><MapPin className="mt-1 h-5 w-5 shrink-0 text-gold" aria-hidden />{u.location}</p>
              <p className="mt-3 flex gap-3 leading-relaxed text-white/75"><Building2 className="mt-1 h-5 w-5 shrink-0 text-gold" aria-hidden />Campus details and accommodation options are shared during counselling.</p>
              <Button href={mapLink} variant="gold" className="mt-8">View on map <ExternalLink className="h-4 w-4" aria-hidden /></Button>
            </div>
          </Reveal>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x">
          <SectionHeading eyebrow="Related universities" title={<>You may also <span className="accent">consider</span></>} />
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
            {related.map((r, i) => <Reveal key={r.slug} delay={i * 0.07} className="h-full"><UniversityCard university={r} /></Reveal>)}
          </div>
        </div>
      </section>

      <div className="bg-white pt-4"><ConsultationCTA title={`Interested in ${u.name}?`} /></div>
    </>
  );
}
