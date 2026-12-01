import { useNavigate } from "react-router-dom";
import { Globe2 } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { WorldMap } from "@/components/explorer/WorldMap";
import { DESTINATIONS } from "@/data/destinations";
import { useApiData } from "@/hooks/useApiData";
import type { Destination } from "@/types";

export function ExploreMapSection() {
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const navigate = useNavigate();

  return (
    <section className="section-y bg-white">
      <div className="container-x">
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <SectionHeading
            eyebrow="Interactive destination explorer"
            title={<>Find Your Destination on the <span className="accent">Map.</span></>}
            subtitle="Hover over a highlighted country, then click to discover its universities, courses, costs and admission requirements."
          />
          <Reveal>
            <Button to="/explorer" variant="outline" arrow>Open full explorer</Button>
          </Reveal>
        </div>
        <Reveal className="mt-10">
          <div className="relative">
            <WorldMap countries={destinations} selectedSlug={null} onSelect={(slug) => navigate(`/explorer?country=${slug}`)} />
            <span className="pointer-events-none absolute bottom-3 right-3 hidden items-center gap-1.5 rounded-md bg-white/95 px-2.5 py-1.5 text-[11px] font-bold text-navy shadow-soft sm:flex">
              <Globe2 className="h-3.5 w-3.5" aria-hidden /> 8 study destinations
            </span>
          </div>
          <p className="mt-3 text-[12px] text-muted">Tip: clicking a country opens its full study profile in the Destination Explorer.</p>
        </Reveal>
      </div>
    </section>
  );
}
