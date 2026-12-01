import { Compass, FileCheck2, GraduationCap, Plane } from "lucide-react";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { Button } from "@/components/ui/Button";
import { WHY_CHOOSE } from "@/data/content";
import { IMG } from "@/data/images";
import { useSite } from "@/hooks/useSite";

const ICONS = [Compass, GraduationCap, FileCheck2, Plane];

export function WhyChoose() {
  const site = useSite();

  return (
    <section className="section-y bg-white">
      <div className="container-x grid items-center gap-14 lg:grid-cols-[0.92fr_1.08fr] lg:gap-20">
        <Reveal className="relative mx-auto w-full max-w-[560px] lg:mx-0">
          <div className="absolute -bottom-4 -left-4 top-8 w-[88%] rounded-[18px] border border-gold/50 sm:-bottom-5 sm:-left-5" aria-hidden />
          <SmartImage src={IMG.whyChoose} alt="A counsellor in a one-to-one discussion with a student" className="relative aspect-[4/5] rounded-[18px] shadow-lift" sizes="(min-width:1024px) 40vw, 90vw" />
          <div className="absolute -bottom-6 right-4 max-w-[260px] rounded-[14px] bg-navy p-5 text-white shadow-lift sm:-right-6">
            <p className="font-serif text-lg italic leading-snug text-gold">“Your story, your goals, your pace.”</p>
            <p className="mt-2 text-xs font-semibold uppercase tracking-[0.16em] text-white/60">{site.name} counselling</p>
          </div>
        </Reveal>

        <div>
          <SectionHeading
            eyebrow={`Why choose ${site.name}?`}
            title={<>More Than Guidance. A <span className="accent">Partner</span> in Your Journey.</>}
          />
          <ol className="mt-10">
            {WHY_CHOOSE.map((item, i) => {
              const Icon = ICONS[i];
              return (
                <li key={item.n}>
                  <Reveal delay={i * 0.08} className="group grid grid-cols-[auto_1fr_auto] items-start gap-5 border-t border-line py-6 last:border-b sm:gap-7 sm:py-7">
                    <span className="font-serif text-3xl font-medium leading-none text-gold-dark sm:text-4xl">{item.n}</span>
                    <div>
                      <h3 className="text-lg font-extrabold sm:text-xl">{item.title}</h3>
                      <p className="mt-1.5 max-w-md leading-relaxed text-muted">{item.text}</p>
                    </div>
                    <span className="hidden h-11 w-11 items-center justify-center rounded-[10px] bg-mist text-navy transition-colors duration-300 group-hover:bg-navy group-hover:text-gold sm:flex">
                      <Icon className="h-5 w-5" aria-hidden />
                    </span>
                  </Reveal>
                </li>
              );
            })}
          </ol>
          <Reveal className="mt-9">
            <Button to="/services" arrow>Discover Our Services</Button>
          </Reveal>
        </div>
      </div>
    </section>
  );
}
