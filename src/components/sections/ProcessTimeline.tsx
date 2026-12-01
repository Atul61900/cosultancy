import { motion } from "framer-motion";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { Reveal } from "@/components/ui/Reveal";
import { PROCESS } from "@/data/content";

export function ProcessTimeline() {
  return (
    <section className="section-y bg-ivory">
      <div className="container-x">
        <SectionHeading
          align="center"
          eyebrow="Our process"
          title={<>Your Study Abroad Journey, <span className="accent">Simplified.</span></>}
          subtitle="Five clear steps, with a counsellor beside you at every stage."
        />

        <ol className="relative mt-16 grid gap-10 lg:grid-cols-5 lg:gap-6">
          {/* Desktop connector */}
          <div className="absolute left-[10%] right-[10%] top-7 hidden h-px bg-line lg:block" aria-hidden>
            <motion.div className="h-full origin-left bg-gold" initial={{ scaleX: 0 }} whileInView={{ scaleX: 1 }} viewport={{ once: true, margin: "0px 0px -100px 0px" }} transition={{ duration: 1.4, ease: "easeInOut" }} />
          </div>
          {/* Mobile connector */}
          <div className="absolute bottom-7 left-7 top-7 w-px bg-gold/40 lg:hidden" aria-hidden />

          {PROCESS.map((s, i) => (
            <li key={s.n}>
              <Reveal delay={i * 0.1} className="group relative flex gap-5 lg:flex-col lg:items-center lg:text-center">
                <span className="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-gold bg-ivory text-[15px] font-extrabold text-navy transition-all duration-500 group-hover:bg-navy group-hover:text-gold lg:mb-6 lg:bg-ivory">
                  {s.n}
                </span>
                <div>
                  <h3 className="text-xl font-extrabold">{s.title}</h3>
                  <p className="mt-2 max-w-[16rem] leading-relaxed text-muted lg:mx-auto">{s.text}</p>
                </div>
              </Reveal>
            </li>
          ))}
        </ol>
      </div>
    </section>
  );
}
