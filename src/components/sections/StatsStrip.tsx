import { useRef } from "react";
import { useInView } from "framer-motion";
import { STATS } from "@/data/brand";
import { useCountUp } from "@/hooks/useCountUp";

function Stat({ value, suffix, label, start }: { value: number; suffix: string; label: string; start: boolean }) {
  const n = useCountUp(value, start);
  return (
    <div className="px-4 py-8 text-center sm:py-10 lg:py-12">
      <p className="text-4xl font-extrabold tabular-nums text-navy sm:text-5xl">
        {n.toLocaleString()}
        <span className="text-gold">{suffix}</span>
      </p>
      <p className="mt-2 text-sm font-semibold uppercase tracking-[0.12em] text-muted">{label}</p>
    </div>
  );
}

export function StatsStrip() {
  const ref = useRef<HTMLDivElement>(null);
  const inView = useInView(ref, { once: true, margin: "0px 0px -80px 0px" });
  return (
    <section className="border-y border-line bg-white" aria-label="Key figures">
      <div className="container-x">
        <div ref={ref} className="grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x [&>*:nth-child(-n+2)]:border-b [&>*:nth-child(-n+2)]:border-line lg:[&>*:nth-child(-n+2)]:border-b-0 [&>*:nth-child(odd)]:border-r [&>*:nth-child(odd)]:border-line lg:[&>*:nth-child(odd)]:border-r-0">
          {STATS.map((s) => (
            <Stat key={s.label} {...s} start={inView} />
          ))}
        </div>
        <p className="pb-5 text-center text-xs text-muted/80">Sample figures shown for design purposes. Replace with verified business data before launch.</p>
      </div>
    </section>
  );
}
