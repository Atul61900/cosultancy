import { useMemo, useState } from "react";
import { BookOpen, Briefcase, Compass, Wallet } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Button } from "@/components/ui/Button";
import { SearchInput } from "@/components/ui/SearchInput";
import { EmptyState } from "@/components/ui/EmptyState";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { Reveal } from "@/components/ui/Reveal";
import { DestinationListCard } from "@/components/cards/DestinationListCard";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { DESTINATIONS, REGIONS } from "@/data/destinations";
import { IMG } from "@/data/images";
import { mergeOptions, useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { Destination } from "@/types";
import { cn } from "@/utils/cn";

const FACTORS = [
  { icon: BookOpen, title: "Your course", text: "Some countries are especially strong in particular subjects. Start with what you want to study." },
  { icon: Wallet, title: "Your budget", text: "Compare tuition, living costs and available scholarships, not just the headline fee." },
  { icon: Compass, title: "Language and lifestyle", text: "Consider the language of instruction, climate, culture and distance from home." },
  { icon: Briefcase, title: "Long-term goals", text: "Think about the career pathways and networks you want to build after graduation." },
];

export default function DestinationsPage() {
  usePageTitle("Study Destinations");
  const [region, setRegion] = useState<(typeof REGIONS)[number]>("All destinations");
  const [q, setQ] = useState("");
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const regions = mergeOptions(REGIONS, destinations.map((d) => d.region)) as (typeof REGIONS)[number][];

  const list = useMemo(
    () =>
      destinations.filter(
        (d) =>
          (region === "All destinations" || d.region === region) &&
          `${d.name} ${d.fields.join(" ")} ${d.region}`.toLowerCase().includes(q.trim().toLowerCase()),
      ),
    [destinations, region, q],
  );

  return (
    <>
      <PageHeader
        tall
        eyebrow="Study destinations"
        title={<>Explore the World of <span className="accent">Opportunities.</span></>}
        description="Eight leading education destinations, each with its own strengths. Find the one that fits your ambitions."
        image={IMG.destinationsHero}
        imageAlt="Sydney Opera House and skyline at sunset"
        crumbs={[{ label: "Home", to: "/" }, { label: "Study Destinations" }]}
      >
        <SearchInput value={q} onChange={setQ} label="Search destinations" placeholder="Where would you like to study?" className="max-w-xl" />
        <div className="mt-4">
          <Button to="/study-destination-finder" arrow>Find your ideal destination</Button>
          <Button to="/explorer" variant="outline" arrow>Explore on the world map</Button>
        </div>
      </PageHeader>

      <section className="section-y bg-ivory">
        <div className="container-x">
          <div className="-mx-5 overflow-x-auto px-5 pb-2 hide-scrollbar sm:mx-0 sm:px-0" role="tablist" aria-label="Filter by region">
            <div className="flex gap-2 sm:flex-wrap">
              {regions.map((r) => (
                <button
                  key={r}
                  role="tab"
                  aria-selected={region === r}
                  onClick={() => setRegion(r)}
                  className={cn(
                    "h-11 shrink-0 rounded-[10px] border px-5 text-sm font-bold transition-all",
                    region === r ? "border-navy bg-navy text-white" : "border-line bg-white text-navy hover:border-navy/40",
                  )}
                >
                  {r}
                </button>
              ))}
            </div>
          </div>
          <p className="mt-6 text-sm text-muted" aria-live="polite">Showing {list.length} {list.length === 1 ? "destination" : "destinations"}</p>

          <div className="mt-6">
            {list.length ? (
              <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                {list.map((d, i) => <DestinationListCard key={d.slug} destination={d} index={i} />)}
              </div>
            ) : (
              <EmptyState title="No destinations found" text="Try a different search term or region." onReset={() => { setQ(""); setRegion("All destinations"); }} />
            )}
          </div>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x grid gap-14 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
          <SectionHeading eyebrow="Making the decision" title={<>How to Choose the Right <span className="accent">Study Destination?</span></>} subtitle="There is no single best country, only the best fit for you. These four questions are where our counsellors usually begin." />
          <div className="grid gap-x-10 gap-y-9 sm:grid-cols-2">
            {FACTORS.map((f, i) => (
              <Reveal key={f.title} delay={i * 0.08}>
                <f.icon className="h-7 w-7 text-gold-dark" aria-hidden />
                <h3 className="mt-4 text-lg font-extrabold">{f.title}</h3>
                <p className="mt-2 leading-relaxed text-muted">{f.text}</p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      <div className="bg-ivory pt-20"><ConsultationCTA title="Not sure where to begin?" text="Talk through your goals with a counsellor and receive a personalised destination comparison." /></div>
    </>
  );
}
