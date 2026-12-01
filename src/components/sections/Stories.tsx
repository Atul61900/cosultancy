import { useState } from "react";
import { AnimatePresence, motion } from "framer-motion";
import { Quote } from "lucide-react";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { Flag } from "@/components/ui/Flag";
import { Reveal } from "@/components/ui/Reveal";
import { TESTIMONIALS } from "@/data/content";
import { useApiData } from "@/hooks/useApiData";
import type { Testimonial } from "@/types";
import { cn } from "@/utils/cn";

export function Stories() {
  const [active, setActive] = useState(0);
  const { data: testimonials } = useApiData<Testimonial[]>("/testimonials", TESTIMONIALS);
  const t = testimonials[Math.min(active, testimonials.length - 1)];

  if (!t) return null;

  return (
    <section className="on-dark section-y relative overflow-hidden bg-navy-deep text-white">
      <div className="dot-pattern absolute inset-0" aria-hidden />
      <div className="container-x relative grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
        <div>
          <SectionHeading light eyebrow="Student stories" title={<>Real Journeys. <span className="accent">New Beginnings.</span></>} subtitle="Hear from students about how guidance shaped their path." />
          <Reveal>
            <ul className="mt-10 space-y-2" role="tablist" aria-label="Student stories">
              {testimonials.map((s, i) => (
                <li key={s.id}>
                  <button
                    role="tab"
                    aria-selected={i === active}
                    onClick={() => setActive(i)}
                    className={cn(
                      "flex w-full items-center gap-4 rounded-[12px] border p-3 text-left transition-all duration-300",
                      i === active ? "border-gold/60 bg-white/[0.06]" : "border-white/10 hover:border-white/30",
                    )}
                  >
                    <SmartImage src={s.image} alt={`Portrait of ${s.name}`} sizes="64px" className="h-14 w-14 shrink-0 rounded-full" />
                    <span className="min-w-0 flex-1">
                      <span className="block truncate font-bold text-white">{s.name}</span>
                      <span className="mt-0.5 flex items-center gap-2 text-sm text-white/60"><Flag code={s.code} size="xs" /> {s.destination}</span>
                    </span>
                    <span className={cn("h-2 w-2 shrink-0 rounded-full transition-colors", i === active ? "bg-gold" : "bg-white/20")} aria-hidden />
                  </button>
                </li>
              ))}
            </ul>
          </Reveal>
        </div>

        <Reveal>
          <AnimatePresence mode="wait">
            <motion.figure
              key={t.id}
              role="tabpanel"
              initial={{ opacity: 0, y: 16 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -10 }}
              transition={{ duration: 0.4 }}
              className="grid gap-8 sm:grid-cols-[0.8fr_1.2fr] sm:gap-10"
            >
              <div className="relative mx-auto w-full max-w-[320px] sm:max-w-none">
                <SmartImage src={t.image} alt={`Portrait of ${t.name}`} className="aspect-[4/5] rounded-[18px]" sizes="(min-width:1024px) 22vw, 70vw" />
                <span className="absolute -bottom-3 left-4 rounded-md bg-gold px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-navy-deep">Demo content</span>
              </div>
              <div className="flex flex-col justify-center">
                <Quote className="h-10 w-10 text-gold" aria-hidden />
                <blockquote className="mt-5 font-serif text-[1.35rem] italic leading-[1.55] text-white sm:text-[1.6rem]">“{t.quote}”</blockquote>
                <figcaption className="mt-8 border-t border-white/15 pt-6">
                  <p className="text-lg font-extrabold">{t.name}</p>
                  <p className="mt-1 flex items-center gap-2 text-sm text-white/65"><Flag code={t.code} size="sm" /> {t.university}, {t.destination}</p>
                </figcaption>
              </div>
            </motion.figure>
          </AnimatePresence>
          <p className="mt-8 text-xs text-white/45">Sample testimonials with fictional names, shown for design purposes only.</p>
        </Reveal>
      </div>
    </section>
  );
}
