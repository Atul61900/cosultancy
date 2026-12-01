import { useMemo } from "react";
import { Heart, Trash2 } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { UniversityCard } from "@/components/cards/UniversityCard";
import { UNIVERSITIES } from "@/data/universities";
import { useApiData } from "@/hooks/useApiData";
import { useShortlist } from "@/hooks/useShortlist";
import type { University } from "@/types";

export function ShortlistPage() {
  const { data: universities } = useApiData<University[]>("/universities", UNIVERSITIES);
  const { list, toggle, clear } = useShortlist();

  const saved = useMemo(() => universities.filter((u) => list.includes(u.slug)), [universities, list]);

  return (
    <>
      <PageHeader eyebrow="Shortlist" title="Your saved universities" description="Universities you've bookmarked while browsing. Your shortlist is saved on this device." />
      <section className="section-y">
        <div className="container-x">
          {saved.length === 0 ? (
            <EmptyState title="No saved universities yet" text="Tap the heart icon on any university card to save it here for later comparison." />
          ) : (
            <>
              <div className="mb-6 flex items-center justify-between gap-4">
                <p className="text-sm text-muted" aria-live="polite"><strong className="text-navy">{saved.length}</strong> saved</p>
                <Button variant="outline" size="sm" onClick={clear}><Trash2 className="h-3.5 w-3.5" aria-hidden /> Clear all</Button>
              </div>
              <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                {saved.map((u, i) => (
                  <Reveal key={u.slug} delay={(i % 3) * 0.06} className="h-full">
                    <div className="relative h-full">
                      <button
                        type="button"
                        onClick={() => toggle(u.slug)}
                        aria-label="Remove from shortlist"
                        className="absolute right-3 top-3 z-10 flex h-7 w-7 items-center justify-center rounded-md bg-gold text-navy-deep shadow-soft"
                      >
                        <Heart className="h-3.5 w-3.5 fill-current" aria-hidden />
                      </button>
                      <UniversityCard university={u} />
                    </div>
                  </Reveal>
                ))}
              </div>
              <div className="mt-10 flex flex-col items-center gap-3 sm:flex-row sm:justify-center">
                <Button to="/universities" variant="outline">Browse more universities</Button>
                <Button to="/book-consultation" arrow>Book a Consultation</Button>
              </div>
            </>
          )}
        </div>
      </section>
    </>
  );
}
