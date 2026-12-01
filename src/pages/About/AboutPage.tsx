import { Check, Eye, Target } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { TEAM, VALUES } from "@/data/content";
import { IMG } from "@/data/images";
import { usePageTitle } from "@/hooks/usePageTitle";
import { useSite } from "@/hooks/useSite";

const REASONS = [
  "Honest advice based on your goals, never on targets",
  "A single counsellor who knows your story from start to finish",
  "Clear timelines, checklists and communication",
  "Support that continues through pre-departure preparation",
];
const APPROACH = [
  { t: "Listen", d: "We start by understanding your background, ambitions and concerns." },
  { t: "Advise", d: "We compare destinations, courses and costs openly and clearly." },
  { t: "Prepare", d: "We organise documents, statements and timelines with you." },
  { t: "Support", d: "We stay available after applications and before departure." },
];

export default function AboutPage() {
  usePageTitle("About Us");
  const site = useSite();
  return (
    <>
      <PageHeader
        tall
        eyebrow={`About ${site.name}`}
        title={<>Empowering Students to Think <span className="accent">Beyond Borders.</span></>}
        description="A Nepal-based consultancy helping ambitious students find their place in the world's leading universities."
        image={IMG.aboutHero}
        imageAlt="Boudhanath Stupa in Kathmandu, Nepal"
        crumbs={[{ label: "Home", to: "/" }, { label: "About Us" }]}
      />

      <section className="section-y bg-ivory">
        <div className="container-x grid items-center gap-14 lg:grid-cols-[1fr_1fr] lg:gap-20">
          <div>
            <SectionHeading eyebrow="Who we are" title={<>Rooted in Nepal. <span className="accent">Focused</span> on your future.</>} />
            <Reveal className="mt-7 space-y-5 text-[1.05rem] leading-[1.8] text-muted">
              <p>{site.description}</p>
              <p>We combine local understanding with an international university network, helping families navigate choices, documentation and timelines with confidence.</p>
            </Reveal>
          </div>
          <Reveal className="relative">
            <SmartImage src={IMG.aboutOffice} alt="A consultant working in a modern office" className="aspect-[5/4] rounded-[18px] shadow-lift" sizes="(min-width:1024px) 45vw, 100vw" />
            <SmartImage src={IMG.aboutMeeting} alt="Colleagues reviewing documents together" className="absolute -bottom-8 -left-4 hidden aspect-[4/3] w-[42%] rounded-[14px] border-[6px] border-ivory shadow-lift sm:block" sizes="20vw" />
          </Reveal>
        </div>
      </section>

      <section className="bg-navy py-16 md:py-24">
        <div className="on-dark container-x grid gap-6 md:grid-cols-2 lg:gap-10">
          {[{ icon: Target, t: "Our Mission", d: "To guide students with honesty and care towards education opportunities that match their potential, and to make the journey abroad clear and confident." }, { icon: Eye, t: "Our Vision", d: "To be the most trusted education partner for students in Nepal, recognised for integrity, personalised guidance and lasting student success." }].map((m, i) => (
            <Reveal key={m.t} delay={i * 0.1}>
              <div className="h-full rounded-[14px] border border-white/15 bg-white/[0.04] p-8 sm:p-10">
                <m.icon className="h-8 w-8 text-gold" aria-hidden />
                <h2 className="mt-6 text-2xl font-extrabold text-white sm:text-3xl">{m.t}</h2>
                <p className="mt-4 leading-relaxed text-white/75">{m.d}</p>
              </div>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x">
          <SectionHeading eyebrow="Our values" title={<>What we <span className="accent">stand</span> for</>} />
          <ul className="mt-12 grid gap-px overflow-hidden rounded-[14px] border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
            {VALUES.map((v, i) => (
              <li key={v.title} className="bg-white p-8">
                <span className="font-serif text-3xl italic text-gold-dark">0{i + 1}</span>
                <h3 className="mt-5 text-xl font-extrabold">{v.title}</h3>
                <p className="mt-3 leading-relaxed text-muted">{v.text}</p>
              </li>
            ))}
          </ul>
        </div>
      </section>

      <section className="section-y bg-ivory">
        <div className="container-x grid gap-14 lg:grid-cols-2 lg:gap-20">
          <div>
            <SectionHeading eyebrow="Why students choose us" title={<>A partner who <span className="accent">puts you first</span></>} />
            <ul className="mt-9 space-y-5">
              {REASONS.map((r, i) => (
                <Reveal key={r} delay={i * 0.07}>
                  <li className="flex gap-4">
                    <span className="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-navy text-white"><Check className="h-3.5 w-3.5" strokeWidth={3} aria-hidden /></span>
                    <span className="text-lg leading-relaxed">{r}</span>
                  </li>
                </Reveal>
              ))}
            </ul>
          </div>
          <div>
            <SectionHeading eyebrow="Our counselling approach" title={<>Four steps to <span className="accent">clarity</span></>} />
            <ol className="mt-9 divide-y divide-line border-y border-line">
              {APPROACH.map((a, i) => (
                <Reveal key={a.t} delay={i * 0.07}>
                  <li className="grid grid-cols-[auto_1fr] gap-5 py-5">
                    <span className="font-serif text-2xl italic text-gold-dark">0{i + 1}</span>
                    <div><h3 className="text-lg font-extrabold">{a.t}</h3><p className="mt-1 text-muted">{a.d}</p></div>
                  </li>
                </Reveal>
              ))}
            </ol>
          </div>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x">
          <SectionHeading eyebrow="Our team" title={<>The people <span className="accent">behind</span> your journey</>} subtitle="Demo profiles with placeholder names and roles. Replace with your real team." />
          <ul className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {TEAM.map((m, i) => (
              <Reveal key={m.name} delay={i * 0.08}>
                <li className="group">
                  <div className="relative overflow-hidden rounded-[14px]">
                    <SmartImage src={m.image} alt={`Portrait of ${m.name} (demo profile)`} className="aspect-[4/5]" imgClassName="transition-transform duration-[900ms] group-hover:scale-105" sizes="(min-width:1024px) 22vw, (min-width:640px) 45vw, 100vw" />
                    <span className="absolute left-3 top-3 rounded-md bg-white/95 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-navy">Demo profile</span>
                  </div>
                  <h3 className="mt-5 text-lg font-extrabold">{m.name}</h3>
                  <p className="text-sm font-semibold text-gold-dark">{m.role}</p>
                  <p className="mt-2 text-sm leading-relaxed text-muted">{m.bio}</p>
                </li>
              </Reveal>
            ))}
          </ul>
        </div>
      </section>

      <div className="bg-white pt-4"><ConsultationCTA title="Meet the team over a conversation." /></div>
    </>
  );
}
