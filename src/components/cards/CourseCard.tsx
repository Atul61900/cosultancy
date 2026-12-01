import { Link } from "react-router-dom";
import { ArrowRight, Clock } from "lucide-react";
import type { Course, Destination } from "@/types";
import { Flag } from "@/components/ui/Flag";
import { DESTINATIONS } from "@/data/destinations";
import { useApiData } from "@/hooks/useApiData";

export function CourseCard({ course: c }: { course: Course }) {
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const dests = c.destinations.map((s) => destinations.find((d) => d.slug === s)).filter(Boolean);
  return (
    <article className="group flex h-full flex-col rounded-[14px] border border-line bg-white p-6 shadow-card transition-all duration-500 hover:-translate-y-1 hover:shadow-lift">
      <div className="flex items-center justify-between gap-3">
        <p className="eyebrow !tracking-[0.14em]">{c.subject}</p>
        <span className="shrink-0 rounded-md bg-navy px-2.5 py-1 text-[11px] font-bold text-white">{c.level}</span>
      </div>
      <h3 className="mt-4 text-[1.2rem] font-extrabold leading-snug">{c.title}</h3>
      <p className="mt-3 text-[15px] leading-relaxed text-muted">{c.summary}</p>
      <p className="mt-4 flex items-center gap-2 text-sm text-muted">
        <Clock className="h-4 w-4 text-gold-dark" aria-hidden /> {c.duration}
      </p>
      <div className="mt-5 flex items-center gap-2 border-t border-line pt-5">
        <span className="mr-1 text-xs font-semibold text-muted">Available in</span>
        <ul className="flex -space-x-1.5">
          {dests.slice(0, 5).map((d) => (
            <li key={d!.slug} title={d!.name} className="rounded-[4px] ring-2 ring-white">
              <Flag code={d!.code} size="sm" />
            </li>
          ))}
        </ul>
        {dests.length > 5 && <span className="text-xs font-semibold text-muted">+{dests.length - 5}</span>}
      </div>
      <Link to={`/courses/${c.slug}`} className="mt-5 inline-flex items-center gap-2 text-sm font-bold text-navy transition-colors hover:text-gold-dark">
        Course Details <ArrowRight className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1.5" aria-hidden />
      </Link>
    </article>
  );
}
