import { Link } from "react-router-dom";
import { ArrowUpRight, Heart, MapPin } from "lucide-react";
import type { University } from "@/types";
import { Flag } from "@/components/ui/Flag";
import { SmartImage } from "@/components/ui/SmartImage";
import { useShortlist } from "@/hooks/useShortlist";
import { cn } from "@/utils/cn";

export function UniversityCard({ university: u, className }: { university: University; className?: string }) {
  const { isShortlisted, toggle } = useShortlist();
  const saved = isShortlisted(u.slug);

  return (
    <article className={cn("group flex h-full flex-col overflow-hidden rounded-[14px] border border-line bg-white shadow-card transition-shadow duration-500 hover:shadow-lift", className)}>
      <div className="relative block aspect-[4/3] overflow-hidden">
        <Link to={`/universities/${u.slug}`} tabIndex={-1} aria-hidden className="absolute inset-0">
          <SmartImage src={u.image} alt={`${u.name}, ${u.city}`} className="absolute inset-0" imgClassName="transition-transform duration-[900ms] group-hover:scale-[1.06]" sizes="(min-width:1280px) 25vw, (min-width:640px) 45vw, 85vw" />
          <div className="absolute inset-0 bg-gradient-to-t from-navy-deep/55 via-transparent to-transparent" />
        </Link>
        <span className="absolute bottom-3 left-3 flex items-center gap-2 rounded-md bg-white/95 py-1 pl-1.5 pr-2.5 text-xs font-bold text-navy">
          <Flag code={u.code} size="sm" /> {u.country}
        </span>
        <span className="absolute right-12 top-3 rounded-md bg-navy/80 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">{u.type}</span>
        <button
          type="button"
          onClick={(event) => { event.preventDefault(); event.stopPropagation(); toggle(u.slug); }}
          aria-label={saved ? "Remove from shortlist" : "Save to shortlist"}
          aria-pressed={saved}
          className={cn("absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-md backdrop-blur transition-colors", saved ? "bg-gold text-navy-deep" : "bg-white/90 text-navy hover:bg-white")}
        >
          <Heart className={cn("h-3.5 w-3.5", saved && "fill-current")} aria-hidden />
        </button>
      </div>
      <div className="flex flex-1 flex-col p-5 sm:p-6">
        <h3 className="text-[1.15rem] font-extrabold leading-snug">{u.name}</h3>
        <p className="mt-2 flex items-center gap-1.5 text-sm text-muted">
          <MapPin className="h-3.5 w-3.5 text-gold-dark" aria-hidden /> {u.city}, {u.country}
        </p>
        <ul className="mt-4 flex flex-wrap gap-1.5">
          {u.fields.slice(0, 3).map((f) => (
            <li key={f} className="rounded-md bg-mist px-2 py-1 text-[11.5px] font-semibold text-navy">{f}</li>
          ))}
        </ul>
        <Link to={`/universities/${u.slug}`} className="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-bold text-navy transition-colors hover:text-gold-dark">
          View University <ArrowUpRight className="h-4 w-4 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden />
        </Link>
      </div>
    </article>
  );
}

