import { Button } from "@/components/ui/Button";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { DestinationCard } from "@/components/cards/DestinationCard";
import { DESTINATIONS } from "@/data/destinations";
import { Reveal } from "@/components/ui/Reveal";
import { useApiData } from "@/hooks/useApiData";
import type { Destination } from "@/types";

// Bento layout: spans per destination (lg+ four-column grid).
const SPANS: Record<string, string> = {
  australia: "sm:col-span-2 lg:col-span-2 lg:row-span-2",
  uk: "lg:col-span-2",
  usa: "",
  canada: "",
  "new-zealand": "lg:row-span-2",
  japan: "lg:col-span-2",
  "south-korea": "lg:row-span-2",
  germany: "sm:col-span-2 lg:col-span-2",
};

export function DestinationsGrid() {
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);

  return (
    <section className="section-y bg-ivory">
      <div className="container-x">
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <SectionHeading
            eyebrow="Study destinations"
            title={<>Where Will Your <span className="accent">Journey</span> Take You?</>}
            subtitle="Explore exciting study opportunities across some of the world's leading education destinations."
          />
          <Reveal>
            <div className="flex flex-wrap gap-3">
              <Button to="/destinations" variant="outline" arrow>All Destinations</Button>
              <Button to="/study-destination-finder" arrow>Find Your Destination</Button>
              <Button to="/explorer" variant="outline" arrow>World Map Explorer</Button>
            </div>
          </Reveal>
        </div>
        <div className="mt-12 grid grid-flow-dense auto-rows-[250px] gap-4 sm:grid-cols-2 lg:mt-14 lg:auto-rows-[270px] lg:grid-cols-4 lg:gap-5">
          {destinations.map((d, i) => (
            <DestinationCard key={d.slug} destination={d} index={i} className={SPANS[d.slug]} large={d.slug === "australia"} />
          ))}
        </div>
      </div>
    </section>
  );
}
