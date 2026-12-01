import { Link } from "react-router-dom";
import { ArrowRight } from "lucide-react";
import type { Destination } from "@/types";
import { Flag } from "@/components/ui/Flag";
import { SmartImage } from "@/components/ui/SmartImage";
import { Reveal } from "@/components/ui/Reveal";

export function DestinationListCard({ destination: d, index = 0 }: { destination: Destination; index?: number }) {
  return (
    <Reveal delay={(index % 3) * 0.07} className="h-full">
      <article className="group flex h-full flex-col overflow-hidden rounded-[14px] border border-line bg-white shadow-card transition-shadow duration-500 hover:shadow-lift">
        <Link to={`/destinations/${d.slug}`} tabIndex={-1} aria-hidden className="relative block aspect-[16/11] overflow-hidden">
          <SmartImage src={d.image} alt={d.imageAlt} className="absolute inset-0" imgClassName="transition-transform duration-[900ms] group-hover:scale-[1.06]" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" />
          <div className="absolute inset-0 bg-gradient-to-t from-navy-deep/50 to-transparent" />
          <span className="absolute left-4 top-4 rounded-md bg-white/95 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-navy">{d.region}</span>
        </Link>
        <div className="flex flex-1 flex-col p-6">
          <div className="flex items-center gap-3">
            <Flag code={d.code} size="md" />
            <h3 className="text-xl font-extrabold">{d.name}</h3>
          </div>
          <p className="mt-3 text-[15px] leading-relaxed text-muted">{d.tagline}</p>
          <div className="mt-5">
            <p className="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-gold-dark">Popular study fields</p>
            <ul className="flex flex-wrap gap-1.5">
              {d.fields.slice(0, 3).map((f) => (
                <li key={f} className="rounded-md bg-mist px-2.5 py-1 text-xs font-semibold text-navy">{f}</li>
              ))}
            </ul>
          </div>
          <Link to={`/destinations/${d.slug}`} className="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-bold text-navy transition-colors hover:text-gold-dark">
            Explore More <ArrowRight className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1.5" aria-hidden />
          </Link>
        </div>
      </article>
    </Reveal>
  );
}
