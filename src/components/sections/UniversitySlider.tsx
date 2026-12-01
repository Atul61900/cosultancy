import { useCallback, useEffect, useRef, useState } from "react";
import { ArrowLeft, ArrowRight } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { Reveal } from "@/components/ui/Reveal";
import { UniversityCard } from "@/components/cards/UniversityCard";
import { UNIVERSITIES } from "@/data/universities";
import { useApiData } from "@/hooks/useApiData";
import type { University } from "@/types";
import { cn } from "@/utils/cn";

const FEATURED = ["university-of-melbourne", "university-of-sydney", "university-of-oxford", "university-of-manchester", "university-of-toronto", "university-of-british-columbia", "arizona-state-university", "university-of-auckland"];

export function UniversitySlider() {
  const track = useRef<HTMLUListElement>(null);
  const [progress, setProgress] = useState(0);
  const [edge, setEdge] = useState({ start: true, end: false });
  const { data: universities } = useApiData<University[]>("/universities", UNIVERSITIES);
  const items = [
    ...FEATURED.map((s) => universities.find((u) => u.slug === s)!).filter(Boolean),
    ...universities.filter((u) => !FEATURED.includes(u.slug)),
  ];

  const update = useCallback(() => {
    const el = track.current;
    if (!el) return;
    const max = el.scrollWidth - el.clientWidth;
    setProgress(max > 0 ? el.scrollLeft / max : 0);
    setEdge({ start: el.scrollLeft < 8, end: el.scrollLeft > max - 8 });
  }, []);

  useEffect(() => {
    update();
    window.addEventListener("resize", update);
    return () => window.removeEventListener("resize", update);
  }, [update, items.length]);

  const scroll = (dir: 1 | -1) => {
    const el = track.current;
    if (el) el.scrollBy({ left: dir * el.clientWidth * 0.8, behavior: "smooth" });
  };

  const arrow = "flex h-12 w-12 items-center justify-center rounded-full border border-navy/20 text-navy transition-all hover:bg-navy hover:text-white disabled:pointer-events-none disabled:opacity-35";

  return (
    <section className="section-y overflow-hidden bg-mist">
      <div className="container-x">
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <SectionHeading
            eyebrow="University network"
            title={<>Explore Our <span className="accent">University</span> Network</>}
            subtitle="Discover institutions and academic opportunities around the world."
          />
          <Reveal className="flex items-center gap-3">
            <button className={arrow} onClick={() => scroll(-1)} disabled={edge.start} aria-label="Previous universities"><ArrowLeft className="h-5 w-5" /></button>
            <button className={arrow} onClick={() => scroll(1)} disabled={edge.end} aria-label="Next universities"><ArrowRight className="h-5 w-5" /></button>
          </Reveal>
        </div>

        <ul
          ref={track}
          onScroll={update}
          className="hide-scrollbar -mx-5 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-5 pb-4 sm:-mx-8 sm:px-8 lg:-mx-10 lg:px-10"
          aria-label="Featured universities"
        >
          {items.map((u) => (
            <li key={u.slug} className={cn("w-[82%] shrink-0 snap-start sm:w-[46%] lg:w-[31.5%] xl:w-[calc(25%-15px)]")}>
              <UniversityCard university={u} />
            </li>
          ))}
        </ul>

        <div className="mt-6 flex items-center justify-between gap-8">
          <div className="h-0.5 flex-1 overflow-hidden rounded bg-navy/10" aria-hidden>
            <div className="h-full w-1/4 rounded bg-gold transition-[margin] duration-200" style={{ marginLeft: `${progress * 75}%` }} />
          </div>
          <Button to="/universities" variant="outline" arrow>View All Universities</Button>
        </div>
      </div>
    </section>
  );
}
