import { Check } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SmartImage } from "@/components/ui/SmartImage";
import { Button } from "@/components/ui/Button";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { SERVICES, TEST_PREP } from "@/data/content";
import { IMG } from "@/data/images";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import { cn } from "@/utils/cn";
import type { Service } from "@/types";

const TONES = ["bg-white", "bg-ivory", "bg-mist", "bg-white", "dark", "bg-ivory"];

function ServiceSection({ s, i }: { s: Service; i: number }) {
  const tone = TONES[i % TONES.length];
  const dark = tone === "dark";
  const flip = i % 2 === 1;
  return (
    <section id={s.slug} className={cn("section-y", dark ? "on-dark bg-navy text-white" : tone)}>
      <div className={cn("container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-20")}>
        <Reveal className={cn("relative", flip && "lg:order-2")}>
          <div className={cn("absolute -top-4 h-full w-full rounded-[18px] border", dark ? "border-gold/40" : "border-gold/50", flip ? "-right-4" : "-left-4")} aria-hidden />
          <SmartImage src={s.image} alt={s.title} className={cn("relative rounded-[18px] shadow-lift", i % 3 === 0 ? "aspect-[5/4]" : i % 3 === 1 ? "aspect-[4/4.2]" : "aspect-[16/11]")} sizes="(min-width:1024px) 45vw, 100vw" />
          <span className={cn("absolute bottom-5 left-5 flex h-12 items-center rounded-[10px] px-4 font-serif text-xl italic shadow-lift", dark ? "bg-gold text-navy-deep" : "bg-white text-gold-dark")}>0{i + 1}</span>
        </Reveal>

        <div className={cn(flip && "lg:order-1")}>
          <Reveal>
            <p className="eyebrow mb-4 flex items-center gap-3"><span className="h-px w-8 bg-gold" aria-hidden /> Service 0{i + 1}</p>
            <h2 className={cn("text-3xl font-extrabold sm:text-4xl", dark && "text-white")}>{s.title}</h2>
            <p className={cn("mt-5 text-[1.05rem] leading-[1.8]", dark ? "text-white/75" : "text-muted")}>{s.intro}</p>
          </Reveal>

          <Reveal delay={0.1} className="mt-8">
            <h3 className={cn("mb-4 text-sm font-bold uppercase tracking-[0.16em]", dark ? "text-gold" : "text-gold-dark")}>Benefits</h3>
            <ul className="space-y-3">
              {s.benefits.map((b) => (
                <li key={b} className="flex gap-3">
                  <span className={cn("mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full", dark ? "bg-gold text-navy-deep" : "bg-navy text-white")}><Check className="h-3 w-3" strokeWidth={3} aria-hidden /></span>
                  <span className={dark ? "text-white/90" : "text-ink/85"}>{b}</span>
                </li>
              ))}
            </ul>
          </Reveal>

          <Reveal delay={0.15} className="mt-8">
            <h3 className={cn("mb-4 text-sm font-bold uppercase tracking-[0.16em]", dark ? "text-gold" : "text-gold-dark")}>How it works</h3>
            <ol className={cn("grid gap-px overflow-hidden rounded-[12px] border sm:grid-cols-3", dark ? "border-white/15 bg-white/15" : "border-line bg-line")}>
              {s.steps.map((st, k) => (
                <li key={st} className={cn("p-4 text-sm leading-relaxed", dark ? "bg-navy" : "bg-white")}>
                  <span className={cn("font-serif text-lg italic", dark ? "text-gold" : "text-gold-dark")}>{k + 1}</span>
                  <p className={cn("mt-1", dark ? "text-white/80" : "text-muted")}>{st}</p>
                </li>
              ))}
            </ol>
          </Reveal>

          <Reveal delay={0.2} className="mt-9">
            <Button to="/book-consultation" variant={dark ? "gold" : "primary"} arrow>Book a Consultation</Button>
          </Reveal>
        </div>
      </div>
    </section>
  );
}

export default function ServicesPage() {
  usePageTitle("Services");
  const { data: services } = useApiData<Service[]>("/services", SERVICES);

  return (
    <>
      <PageHeader
        tall
        eyebrow="Our services"
        title={<>Expert Guidance at <span className="accent">Every Step.</span></>}
        description="From your first conversation to your flight, our counsellors support each stage of your study abroad journey."
        image={IMG.servicesHero}
        imageAlt="A student planning a study abroad journey with a notebook and laptop"
        crumbs={[{ label: "Home", to: "/" }, { label: "Services" }]}
      />
      {services.map((s, i) => <ServiceSection key={s.slug} s={s} i={i} />)}

      <section id="test-preparation" className="bg-white py-16 md:py-20">
        <div className="container-x grid items-center gap-8 lg:grid-cols-[0.45fr_1fr] lg:gap-14">
          <SmartImage src={TEST_PREP.image} alt="Students preparing for English-language tests in a library" className="aspect-[16/10] rounded-[14px] shadow-card" sizes="(min-width:1024px) 35vw, 100vw" />
          <div>
            <p className="eyebrow mb-3">Also available</p>
            <h2 className="text-3xl font-extrabold">{TEST_PREP.title}</h2>
            <p className="mt-4 max-w-2xl leading-relaxed text-muted">{TEST_PREP.text}</p>
            <ul className="mt-5 flex flex-wrap gap-2">
              {TEST_PREP.tests.map((t) => (
                <li key={t} className="rounded-full border border-line bg-ivory px-3.5 py-1.5 text-[13px] font-bold text-navy">{t}</li>
              ))}
            </ul>
            <div className="mt-6 flex flex-col gap-3 sm:flex-row">
              <Button to={TEST_PREP.to} arrow>Explore Test Preparation</Button>
              <Button to="/contact" variant="outline">Ask About Test Prep</Button>
            </div>
          </div>
        </div>
      </section>

      <div className="bg-ivory pt-20"><ConsultationCTA title="Let's find the right support for you." /></div>
    </>
  );
}
