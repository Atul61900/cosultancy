import { Link } from "react-router-dom";
import { ArrowRight } from "lucide-react";
import type { Destination } from "@/types";
import { Flag } from "@/components/ui/Flag";
import { SmartImage } from "@/components/ui/SmartImage";
import { Reveal } from "@/components/ui/Reveal";
import { cn } from "@/utils/cn";

/** Immersive photographic card used in the homepage bento grid. */
export function DestinationCard({ destination: d, className, index = 0, large }: { destination: Destination; className?: string; index?: number; large?: boolean }) {
  return (
    <Reveal delay={(index % 4) * 0.07} className={cn("h-full", className)}>
      <Link to={`/destinations/${d.slug}`} className="group relative block h-full min-h-[240px] overflow-hidden rounded-[14px] shadow-card">
        <SmartImage
          src={d.image}
          alt={d.imageAlt}
          sizes={large ? "(min-width:1024px) 50vw, 100vw" : "(min-width:1024px) 25vw, (min-width:640px) 50vw, 100vw"}
          className="absolute inset-0"
          imgClassName="transition-transform duration-[900ms] ease-out group-hover:scale-[1.07]"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-navy-deep/90 via-navy-deep/30 to-navy-deep/10 transition-opacity duration-500 group-hover:from-navy-deep/95" />
        <div className="absolute inset-x-0 bottom-0 flex flex-col p-5 text-white sm:p-6">
          <Flag code={d.code} size="md" className="mb-3" />
          <h3 className={cn("font-extrabold text-white", large ? "text-2xl sm:text-3xl" : "text-xl")}>{d.name}</h3>
          <p className={cn("mt-1.5 text-sm leading-relaxed text-white/80", large ? "max-w-sm" : "line-clamp-2")}>{d.summary}</p>
          <span className="mt-4 inline-flex items-center gap-2 text-sm font-bold text-gold">
            Explore Destination
            <ArrowRight className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1.5" aria-hidden />
          </span>
        </div>
      </Link>
    </Reveal>
  );
}
