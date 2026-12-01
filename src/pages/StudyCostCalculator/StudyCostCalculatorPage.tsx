import { useState } from "react";
import { Button } from "@/components/ui/Button";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SelectField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { COURSES } from "@/data/courses";
import { useApiData } from "@/hooks/useApiData";
import type { Course, Destination, University } from "@/types";
import {
  DURATION_OPTIONS,
  EXCHANGE_RATES_TO_NPR,
  formatMoney,
  formatNPR,
  LIVING_COSTS,
  tuitionFor,
} from "@/data/costs";

export function StudyCostCalculatorPage() {
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: universities } = useApiData<University[]>("/universities", []);
  const { data: courses } = useApiData<Course[]>("/courses", COURSES);

  const [country, setCountry] = useState("");
  const [universitySlug, setUniversitySlug] = useState("");
  const [courseSlug, setCourseSlug] = useState("");
  const [months, setMonths] = useState(24);

  const countryDestinations = destinations;
  const universitiesForCountry = universities.filter((u) => {
    const dest = destinations.find((d) => d.slug === country);
    return dest ? u.destination === country : false;
  });
  const coursesForSelection = courses.filter((c) => {
    if (country && !c.destinations.includes(country)) return false;
    if (universitySlug) {
      const u = universities.find((x) => x.slug === universitySlug);
      if (u && !c.destinations.includes(u.destination)) return false;
    }
    return true;
  });

  const selectedUniversity = universities.find((u) => u.slug === universitySlug);
  const selectedCourse = courses.find((c) => c.slug === courseSlug);
  const living = country ? LIVING_COSTS[country] : null;
  const tuitionRange = country ? tuitionFor(country, selectedCourse?.level ?? "", universitySlug) : null;
  const tuitionMid = tuitionRange ? (tuitionRange.min + tuitionRange.max) / 2 : 0;
  const tuitionAnnual = tuitionMid;
  const tuitionTotal = tuitionAnnual * (months / 12);

  const accommodationTotal = living ? living.accommodationMonthly * months : 0;
  const foodTotal = living ? living.foodMonthly * months : 0;
  const transportTotal = living ? living.transportMonthly * months : 0;
  const otherTotal = living ? living.otherMonthly * months : 0;
  const livingTotal = accommodationTotal + foodTotal + transportTotal + otherTotal;
  const grandTotal = tuitionTotal + livingTotal;

  const rate = living ? (EXCHANGE_RATES_TO_NPR[living.currency] ?? 1) : 1;
  const currency = living?.currency ?? "USD";

  const hasSelection = !!country && !!living;

  return (
    <>
      <PageHeader eyebrow="Study Cost Calculator" title="Estimate your study costs" description="Build a realistic budget estimate for tuition, accommodation, living expenses and more. Figures are indicative — actual costs vary by institution, city and intake year." />
      <section className="section-y">
        <div className="container-x">
          <div className="grid gap-8 lg:grid-cols-[1fr_1.1fr]">
            <div className="rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8">
              <h2 className="text-xl font-extrabold text-navy">Your study plan</h2>
              <p className="mt-1.5 text-[13px] text-muted">Select a country, university, course and duration.</p>

              <div className="mt-6 space-y-5">
                <SelectField
                  label="Country"
                  required
                  options={countryDestinations.map((d) => d.name)}
                  value={countryDestinations.find((d) => d.slug === country)?.name ?? ""}
                  onChange={(e) => {
                    const slug = countryDestinations.find((d) => d.name === e.target.value)?.slug ?? "";
                    setCountry(slug);
                    setUniversitySlug("");
                    setCourseSlug("");
                  }}
                  placeholder="Choose a country"
                />
                <SelectField
                  label="University"
                  options={universitiesForCountry.map((u) => u.name)}
                  value={selectedUniversity?.name ?? ""}
                  onChange={(e) => {
                    const slug = universitiesForCountry.find((u) => u.name === e.target.value)?.slug ?? "";
                    setUniversitySlug(slug);
                  }}
                  placeholder="Any university (optional)"
                />
                <SelectField
                  label="Course"
                  options={coursesForSelection.map((c) => c.title)}
                  value={selectedCourse?.title ?? ""}
                  onChange={(e) => {
                    const slug = coursesForSelection.find((c) => c.title === e.target.value)?.slug ?? "";
                    setCourseSlug(slug);
                  }}
                  placeholder="Any course (optional)"
                />
                <SelectField
                  label="Study duration"
                  required
                  options={DURATION_OPTIONS.map((d) => d.label)}
                  value={DURATION_OPTIONS.find((d) => d.months === months)?.label ?? ""}
                  onChange={(e) => {
                    const opt = DURATION_OPTIONS.find((d) => d.label === e.target.value);
                    if (opt) setMonths(opt.months);
                  }}
                />
              </div>

              <p className="mt-6 text-[12px] text-muted">
                Tuition figures are indicative ranges drawn from public sources and our experience; they are not quotes. Living costs are monthly estimates for a single student.
              </p>
            </div>

            <div className="rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8">
              <h2 className="text-xl font-extrabold text-navy">Estimated cost breakdown</h2>
              {!hasSelection ? (
                <p className="mt-4 text-[13px] text-muted">Choose a country to see your estimate.</p>
              ) : (
                <>
                  <div className="mt-4 space-y-3">
                    <Row label="Tuition fees" hint={tuitionRange ? `${formatMoney(tuitionRange.min, currency)} – ${formatMoney(tuitionRange.max, currency)} per year` : "Not available"} value={tuitionTotal} currency={currency} rate={rate} />
                    <Row label="Accommodation" hint={`${formatMoney(living!.accommodationMonthly, currency)}/month`} value={accommodationTotal} currency={currency} rate={rate} />
                    <Row label="Food & groceries" hint={`${formatMoney(living!.foodMonthly, currency)}/month`} value={foodTotal} currency={currency} rate={rate} />
                    <Row label="Transport" hint={`${formatMoney(living!.transportMonthly, currency)}/month`} value={transportTotal} currency={currency} rate={rate} />
                    <Row label="Other expenses" hint={`${formatMoney(living!.otherMonthly, currency)}/month`} value={otherTotal} currency={currency} rate={rate} />
                  </div>
                  <div className="mt-4 border-t border-line pt-4">
                    <div className="flex items-center justify-between">
                      <p className="text-sm font-extrabold text-navy">Total estimated cost</p>
                      <div className="text-right">
                        <p className="text-lg font-extrabold text-navy">{formatMoney(grandTotal, currency)}</p>
                        <p className="text-[12px] text-muted">{formatNPR(grandTotal * rate)}</p>
                      </div>
                    </div>
                    <p className="mt-2 text-[11px] text-muted">
                      Based on {months} months of study. Tuition uses the midpoint of the indicative range. Excludes visa fees, insurance, flights and personal spending.
                    </p>
                  </div>

                  {tuitionRange && (
                    <div className="mt-6 rounded-[12px] border border-line bg-ivory/60 p-4">
                      <p className="text-[12px] font-bold text-navy">Tuition range for {selectedCourse?.level || "your level"} in {countryDestinations.find((d) => d.slug === country)?.name}</p>
                      <p className="mt-1 text-[12px] text-muted">{formatMoney(tuitionRange.min, currency)} – {formatMoney(tuitionRange.max, currency)} per year (indicative).</p>
                    </div>
                  )}
                </>
              )}
            </div>
          </div>

          <Reveal className="mt-12">
            <div className="rounded-[18px] border border-line bg-navy p-6 text-white sm:p-8">
              <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <p className="text-sm font-extrabold">Need a precise, personalised budget?</p>
                  <p className="mt-1 text-[13px] text-white/70">A counsellor will build a tailored cost plan around your chosen university, course and lifestyle.</p>
                </div>
                <Button to="/book-consultation" variant="gold" size="md" arrow>Book a Consultation</Button>
              </div>
            </div>
          </Reveal>
        </div>
      </section>
    </>
  );
}

function Row({ label, hint, value, currency, rate }: { label: string; hint: string; value: number; currency: string; rate: number }) {
  return (
    <div className="flex items-center justify-between gap-4">
      <div className="min-w-0">
        <p className="text-[13px] font-bold text-navy">{label}</p>
        <p className="text-[11px] text-muted">{hint}</p>
      </div>
      <div className="text-right">
        <p className="text-[13px] font-bold text-navy">{formatMoney(value, currency)}</p>
        <p className="text-[11px] text-muted">{formatNPR(value * rate)}</p>
      </div>
    </div>
  );
}
