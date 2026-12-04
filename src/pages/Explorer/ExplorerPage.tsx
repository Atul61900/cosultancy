import { useMemo, useState } from "react";
import { useSearchParams } from "react-router-dom";
import { motion } from "framer-motion";
import { ArrowLeft, BookOpen, Building2, Compass, GraduationCap, MapPin, Sparkles } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { Flag } from "@/components/ui/Flag";
import { PageHeader } from "@/components/ui/PageHeader";
import { SearchInput } from "@/components/ui/SearchInput";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { WorldMap } from "@/components/explorer/WorldMap";
import { DESTINATIONS } from "@/data/destinations";
import { COURSES } from "@/data/courses";
import { useApiData } from "@/hooks/useApiData";
import type { Course, Destination, University } from "@/types";
import { cn } from "@/utils/cn";
import { safeExternalUrl } from "@/utils/url";

interface Scholarship {
  id: number;
  title: string;
  provider: string;
  country: string;
  study_level: string;
  eligibility: string;
  official_link: string;
}

const POPULAR = ["australia", "uk", "usa", "canada", "new-zealand"];

const ease = [0.22, 1, 0.36, 1] as const;

export function ExplorerPage() {
  const { data: destinations, loading: destinationsLoading } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: universities, loading: universitiesLoading } = useApiData<University[]>("/universities", []);
  const { data: courses, loading: coursesLoading } = useApiData<Course[]>("/courses", COURSES);
  const { data: scholarships } = useApiData<Scholarship[]>("/scholarships", []);

  const [searchParams] = useSearchParams();
  const [selectedSlug, setSelectedSlug] = useState<string | null>(searchParams.get("country"));
  const [query, setQuery] = useState("");
  const [popularOnly, setPopularOnly] = useState(false);
  const [courseQuery, setCourseQuery] = useState("");
  const [view, setView] = useState<"overview" | "universities" | "courses">("overview");

  const selected = destinations.find((d) => d.slug === selectedSlug) ?? null;

  const visibleCountries = useMemo(() => {
    const term = query.trim().toLowerCase();
    return destinations.filter((d) => (!popularOnly || POPULAR.includes(d.slug)) && (!term || d.name.toLowerCase().includes(term)));
  }, [destinations, query, popularOnly]);

  const countryUniversities = useMemo(
    () => (selected ? universities.filter((u) => u.destination === selected.slug) : []),
    [universities, selected],
  );
  const countryCourses = useMemo(() => {
    if (!selected) return [];
    const term = courseQuery.trim().toLowerCase();
    return courses.filter((c) => c.destinations.includes(selected.slug) && (!term || `${c.title} ${c.subject}`.toLowerCase().includes(term)));
  }, [courses, selected, courseQuery]);
  const countryScholarships = useMemo(
    () => (selected ? scholarships.filter((s) => s.country === selected.slug) : []),
    [scholarships, selected],
  );

  const reset = () => {
    setSelectedSlug(null);
    setQuery("");
    setPopularOnly(false);
    setCourseQuery("");
    setView("overview");
  };

  const selectCountry = (slug: string) => {
    setSelectedSlug(slug);
    setView("overview");
    setCourseQuery("");
    document.getElementById("explorer-panel")?.scrollIntoView({ behavior: "smooth", block: "start" });
  };

  const loading = destinationsLoading || universitiesLoading || coursesLoading;

  return (
    <>
      <PageHeader
        eyebrow="Interactive Destination Explorer"
        title={<>Explore the World with <span className="accent">Confidence.</span></>}
        description="Select a country on the map to discover its universities, courses, costs, admission requirements and scholarships — all from our live study catalogue."
        crumbs={[{ label: "Home", to: "/" }, { label: "Destination Explorer" }]}
      />

      <section className="section-y">
        <div className="container-x">
          <div className="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <SearchInput value={query} onChange={setQuery} label="Search countries" placeholder="Search countries by name" className="max-w-sm" />
            <div className="flex flex-wrap items-center gap-2">
              <button
                type="button"
                aria-pressed={popularOnly}
                onClick={() => setPopularOnly((v) => !v)}
                className={cn("h-10 rounded-lg border px-3.5 text-[13px] font-semibold transition-colors", popularOnly ? "border-navy bg-navy text-white" : "border-line bg-white text-navy hover:border-navy/40")}
              >
                Popular only
              </button>
              <Button variant="outline" size="sm" onClick={reset}>Clear filters</Button>
            </div>
          </div>

          <WorldMap countries={visibleCountries} selectedSlug={selectedSlug} onSelect={selectCountry} />

          {!selected ? (
            <motion.div key="popular" initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.3, ease }}>
              <div className="mt-12">
                  <SectionHeading eyebrow="Popular destinations" title="Start with a destination" subtitle="Choose one of our most popular study destinations below, or select a highlighted country on the map." />
                  {visibleCountries.length === 0 ? (
                    <div className="mt-8">
                      <EmptyState
                        title="No countries found"
                        text="Try a different name or clear the popular-only filter."
                        onReset={reset}
                      />
                    </div>
                  ) : (
                    <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                      {visibleCountries.map((destination) => (
                        <button
                          key={destination.slug}
                          type="button"
                          onClick={() => selectCountry(destination.slug)}
                          className="group overflow-hidden rounded-[14px] border border-line bg-white text-left shadow-card transition-shadow hover:shadow-lift"
                        >
                          <div className="relative aspect-[16/9] overflow-hidden">
                            <SmartImage src={destination.image} alt={destination.imageAlt} className="h-full w-full" imgClassName="transition-transform duration-700 group-hover:scale-[1.05]" />
                            <span className="absolute bottom-3 left-3 flex items-center gap-2 rounded-md bg-white/95 px-2.5 py-1.5 text-xs font-bold text-navy">
                              <Flag code={destination.code} size="sm" /> {destination.name}
                            </span>
                          </div>
                          <div className="p-5">
                            <p className="eyebrow">{destination.region}</p>
                            <p className="mt-2 line-clamp-2 text-[13px] text-muted">{destination.tagline}</p>
                            <span className="mt-4 inline-flex items-center gap-1 text-[13px] font-bold text-navy">Explore {destination.name} <Compass className="h-3.5 w-3.5" aria-hidden /></span>
                          </div>
                        </button>
                      ))}
                    </div>
                  )}
                </div>
              </motion.div>
            ) : (
              <motion.div
                key={selected.slug}
                id="explorer-panel"
                initial={{ opacity: 0, y: 16 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.35, ease }}
                className="mt-10 scroll-mt-28"
              >
                <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
                  <Button variant="outline" onClick={() => setSelectedSlug(null)}><ArrowLeft className="h-4 w-4" aria-hidden /> Back to world map</Button>
                  <div className="flex flex-wrap gap-2">
                    <Button variant="outline" onClick={() => { setView("universities"); document.getElementById("explorer-universities")?.scrollIntoView({ behavior: "smooth", block: "start" }); }}>
                      <Building2 className="h-4 w-4" aria-hidden /> Explore Universities
                    </Button>
                    <Button to={`/book-consultation?country=${encodeURIComponent(selected.name)}`} arrow>Book a Consultation</Button>
                  </div>
                </div>

                {loading ? (
                  <div className="grid gap-4 sm:grid-cols-2">
                    {Array.from({ length: 4 }).map((_, i) => (
                      <div key={i} className="h-40 animate-pulse rounded-[14px] border border-line bg-white" />
                    ))}
                  </div>
                ) : (
                  <>
                    {/* Country header */}
                    <div className="grid gap-6 rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8 lg:grid-cols-[1.2fr_1fr]">
                      <div>
                        <div className="flex items-center gap-3">
                          <Flag code={selected.code} size="lg" />
                          <div>
                            <p className="eyebrow">{selected.region}</p>
                            <h2 className="text-2xl font-extrabold text-navy sm:text-3xl">{selected.name}</h2>
                          </div>
                        </div>
                        <p className="mt-4 text-[14px] font-semibold text-navy">{selected.tagline}</p>
                        {selected.intro.map((paragraph, i) => <p key={i} className="mt-2 text-[13px] leading-relaxed text-muted">{paragraph}</p>)}
                      </div>
                      <div className="relative min-h-[180px] overflow-hidden rounded-[14px]">
                        <SmartImage src={selected.heroImage} alt={selected.imageAlt} className="h-full w-full" />
                      </div>
                    </div>

                    {/* Key information cards */}
                    <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                      <InfoCard icon={GraduationCap} label="Average annual tuition" value={selected.tuitionFees} />
                      <InfoCard icon={BookOpen} label="Living expenses" value={selected.livingExpenses} />
                      <InfoCard icon={Sparkles} label="Scholarships" value={countryScholarships.length ? `${countryScholarships.length} listed — see below` : "Contact our team for options"} />
                      <InfoCard icon={MapPin} label="Popular cities" value={selected.cities?.join(", ")} />
                    </div>

                    {/* Tabs */}
                    <div className="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Country information sections">
                      {(["overview", "universities", "courses"] as const).map((tab) => (
                        <button
                          key={tab}
                          type="button"
                          role="tab"
                          aria-selected={view === tab}
                          onClick={() => setView(tab)}
                          className={cn("h-10 rounded-lg border px-4 text-[13px] font-bold capitalize transition-colors", view === tab ? "border-navy bg-navy text-white" : "border-line bg-white text-navy hover:border-navy/40")}
                        >
                          {tab}
                        </button>
                      ))}
                    </div>

                      <motion.div key={view} initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.25, ease }} className="mt-5">
                        {view === "overview" && (
                          <div className="grid gap-5 lg:grid-cols-2">
                            <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                              <h3 className="text-lg font-extrabold text-navy">Admission requirements</h3>
                              <ul className="mt-4 space-y-2">
                                {selected.admission.length ? selected.admission.map((item, i) => (
                                  <li key={i} className="flex gap-2 text-[13px] text-ink"><span className="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden /> {item}</li>
                                )) : <li className="text-[13px] text-muted">Contact our team for current requirements.</li>}
                              </ul>
                              <h3 className="mt-6 text-lg font-extrabold text-navy">Language requirements</h3>
                              <p className="mt-2 text-[13px] leading-relaxed text-muted">{selected.languageRequirements ?? "Language requirements vary by institution — please confirm with the university."}</p>
                            </div>
                            <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                              <h3 className="text-lg font-extrabold text-navy">Study fields</h3>
                              <ul className="mt-4 flex flex-wrap gap-2">
                                {selected.fields.map((field) => <li key={field} className="rounded-md bg-mist px-3 py-1.5 text-[12px] font-semibold text-navy">{field}</li>)}
                              </ul>
                              <h3 className="mt-6 text-lg font-extrabold text-navy">Scholarships</h3>
                              {countryScholarships.length === 0 ? (
                                <p className="mt-2 text-[13px] text-muted">No scholarships listed yet. Our counsellors can advise on funding options.</p>
                              ) : (
                                <ul className="mt-3 space-y-3">
                                  {countryScholarships.slice(0, 6).map((s) => {
                                    // Scholarship links are entered in the admin
                                    // panel: render only genuine web URLs.
                                    const href = safeExternalUrl(s.official_link);

                                    return (
                                      <li key={s.id} className="rounded-[10px] border border-line p-3">
                                        <p className="text-[13px] font-bold text-navy">{s.title}</p>
                                        <p className="text-[11px] text-muted">{s.provider}</p>
                                        {href && (
                                          <a href={href} target="_blank" rel="noopener noreferrer" className="mt-1 inline-block text-[12px] font-bold text-navy underline underline-offset-2">Official information</a>
                                        )}
                                      </li>
                                    );
                                  })}
                                </ul>
                              )}
                            </div>
                          </div>
                        )}

                        {view === "universities" && (
                          <div id="explorer-universities" className="scroll-mt-28">
                            <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                              <p className="text-sm text-muted" aria-live="polite"><strong className="text-navy">{countryUniversities.length}</strong> universities in {selected.name}</p>
                            </div>
                            {countryUniversities.length === 0 ? (
                              <EmptyState title="No universities listed" text="We haven't added universities for this destination yet. Please check back soon." />
                            ) : (
                              <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                {countryUniversities.map((u) => (
                                  <article key={u.slug} className="group overflow-hidden rounded-[14px] border border-line bg-white shadow-card transition-shadow hover:shadow-lift">
                                    <div className="relative aspect-[4/3] overflow-hidden">
                                      <SmartImage src={u.image} alt={u.name} className="h-full w-full" imgClassName="transition-transform duration-700 group-hover:scale-[1.05]" />
                                      <span className="absolute right-3 top-3 rounded-md bg-navy/80 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">{u.type}</span>
                                    </div>
                                    <div className="p-5">
                                      <h3 className="text-[1.05rem] font-extrabold text-navy">{u.name}</h3>
                                      <p className="mt-1 flex items-center gap-1.5 text-[12px] text-muted"><MapPin className="h-3.5 w-3.5 text-gold-dark" aria-hidden /> {u.city}, {u.country}</p>
                                      {u.tuitionFee && <p className="mt-2 text-[12px] font-semibold text-navy">{u.tuitionFee}</p>}
                                      <div className="mt-3 flex flex-wrap gap-1.5">
                                        {u.programs.slice(0, 3).map((p) => <span key={p} className="rounded-md bg-mist px-2 py-1 text-[11px] font-semibold text-navy">{p}</span>)}
                                      </div>
                                      {u.admission.length > 0 && (
                                        <ul className="mt-3 space-y-1">
                                          {u.admission.slice(0, 2).map((item, i) => <li key={i} className="text-[12px] text-muted">• {item}</li>)}
                                        </ul>
                                      )}
                                      <Button to={`/universities/${u.slug}`} variant="outline" size="sm" className="mt-4">View University</Button>
                                    </div>
                                  </article>
                                ))}
                              </div>
                            )}
                          </div>
                        )}

                        {view === "courses" && (
                          <div>
                            <div className="mb-4 max-w-sm">
                              <SearchInput value={courseQuery} onChange={setCourseQuery} label="Search courses" placeholder="Search courses by name or subject" />
                            </div>
                            <p className="mb-4 text-sm text-muted" aria-live="polite"><strong className="text-navy">{countryCourses.length}</strong> courses found</p>
                            {countryCourses.length === 0 ? (
                              <EmptyState title="No courses found" text="Try a different search term or browse all courses." onReset={() => setCourseQuery("")} />
                            ) : (
                              <ul className="grid gap-3 sm:grid-cols-2">
                                {countryCourses.map((c) => (
                                  <li key={c.slug}>
                                    <a href={`/courses/${c.slug}`} className="flex items-center justify-between gap-3 rounded-[12px] border border-line bg-white px-4 py-3 transition-shadow hover:shadow-soft">
                                      <div className="min-w-0">
                                        <p className="truncate text-[14px] font-bold text-navy">{c.title}</p>
                                        <p className="text-[12px] text-muted">{c.level} · {c.duration}</p>
                                      </div>
                                      <span className="shrink-0 text-[12px] font-bold text-navy">View →</span>
                                    </a>
                                  </li>
                                ))}
                              </ul>
                            )}
                          </div>
                        )}
                      </motion.div>
                  </>
                )}
              </motion.div>
            )}
        </div>
      </section>
    </>
  );
}

function InfoCard({ icon: Icon, label, value }: { icon: typeof GraduationCap; label: string; value?: string | null }) {
  return (
    <div className="rounded-[14px] border border-line bg-white p-5 shadow-soft">
      <span className="flex h-9 w-9 items-center justify-center rounded-md bg-mist text-gold-dark"><Icon className="h-4 w-4" aria-hidden /></span>
      <p className="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted">{label}</p>
      <p className="mt-1 text-[13px] font-bold leading-relaxed text-navy">{value || "Not listed — contact our team"}</p>
    </div>
  );
}
