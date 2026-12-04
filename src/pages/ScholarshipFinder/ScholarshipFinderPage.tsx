import { useMemo, useState } from "react";
import { ExternalLink } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SelectField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { LEVELS, SUBJECTS } from "@/data/courses";
import { useApiData } from "@/hooks/useApiData";
import { safeExternalUrl } from "@/utils/url";
import type { Destination } from "@/types";

interface Scholarship {
  id: number;
  title: string;
  provider: string;
  country: string;
  study_level: string;
  subject: string;
  min_grade_percentage: number | null;
  eligibility: string;
  benefits?: string | null;
  application_deadline?: string | null;
  official_link: string;
}

export function ScholarshipFinderPage() {
  const { data: scholarships } = useApiData<Scholarship[]>("/scholarships", []);
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);

  const [grade, setGrade] = useState("");
  const [gradeType, setGradeType] = useState<"percentage" | "gpa">("percentage");
  const [country, setCountry] = useState("");
  const [level, setLevel] = useState("");
  const [subject, setSubject] = useState("");
  const [searched, setSearched] = useState(false);

  const gradePercentage = useMemo(() => {
    const n = parseFloat(grade);
    if (isNaN(n)) return null;
    if (gradeType === "percentage") return Math.min(100, Math.max(0, n));
    // approximate GPA (4.0 scale) -> percentage
    return Math.min(100, Math.max(0, (n / 4) * 100));
  }, [grade, gradeType]);

  const matches = useMemo(() => {
    if (!searched) return [];
    return scholarships.filter((s) => {
      if (country && s.country !== country) return false;
      if (level && s.study_level !== level && s.study_level !== "Any") return false;
      if (subject && s.subject !== "Any" && s.subject !== subject) return false;
      if (gradePercentage !== null && s.min_grade_percentage !== null && gradePercentage < s.min_grade_percentage) return false;
      return true;
    });
  }, [searched, scholarships, country, level, subject, gradePercentage]);

  const submit = (e: React.FormEvent) => {
    e.preventDefault();
    setSearched(true);
  };

  const reset = () => {
    setGrade(""); setCountry(""); setLevel(""); setSubject(""); setSearched(false);
  };

  return (
    <>
      <PageHeader eyebrow="Scholarship Finder" title="Find scholarships for your studies" description="Enter your grades, preferred country, study level and subject to see scholarships you may be eligible for. Eligibility is determined by the offering institutions." />
      <section className="section-y">
        <div className="container-x">
          <form onSubmit={submit} className="rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8">
            <div className="grid gap-5 sm:grid-cols-2">
              <div>
                <label className="mb-1.5 block text-[13px] font-bold text-navy">Academic grade</label>
                <div className="flex gap-2">
                  <input
                    type="number"
                    step="0.01"
                    value={grade}
                    onChange={(e) => setGrade(e.target.value)}
                    placeholder={gradeType === "percentage" ? "e.g. 75" : "e.g. 3.5"}
                    className="h-11 min-w-0 flex-1 rounded-[10px] border border-line bg-white px-3 text-[14px] focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/10"
                  />
                  <select value={gradeType} onChange={(e) => setGradeType(e.target.value as "percentage" | "gpa")} className="h-11 rounded-[10px] border border-line bg-white px-3 text-[14px] focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/10">
                    <option value="percentage">%</option>
                    <option value="gpa">GPA</option>
                  </select>
                </div>
                <p className="mt-1 text-[11px] text-muted">Optional. Used to filter scholarships with a grade threshold.</p>
              </div>
              <SelectField label="Preferred country" options={destinations.map((d) => d.name)} value={destinations.find((d) => d.slug === country)?.name ?? ""} onChange={(e) => setCountry(destinations.find((d) => d.name === e.target.value)?.slug ?? "")} placeholder="Any country" />
              <SelectField label="Study level" options={LEVELS} value={level} onChange={(e) => setLevel(e.target.value)} placeholder="Any level" />
              <SelectField label="Subject of interest" options={SUBJECTS} value={subject} onChange={(e) => setSubject(e.target.value)} placeholder="Any subject" />
            </div>
            <div className="mt-6 flex flex-wrap items-center gap-3">
              <Button type="submit" arrow>Find scholarships</Button>
              <Button type="button" variant="outline" onClick={reset}>Reset</Button>
            </div>
          </form>

          {searched && (
            <div className="mt-10">
              <h2 className="text-xl font-extrabold text-navy">{matches.length} {matches.length === 1 ? "scholarship" : "scholarships"} found</h2>
              {matches.length === 0 ? (
                <div className="mt-4">
                  <EmptyState title="No matching scholarships" text="Try broadening your country, level or subject, or speak with a counsellor about funding options." onReset={reset} />
                </div>
              ) : (
                <ul className="mt-6 space-y-4">
                  {matches.map((s, i) => (
                    <Reveal key={s.id} delay={i * 0.04}>
                      <li className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                        <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                          <div className="min-w-0">
                            <p className="text-[11px] font-bold uppercase tracking-[0.16em] text-gold-dark">{s.provider}</p>
                            <h3 className="mt-1 text-lg font-extrabold text-navy">{s.title}</h3>
                            <p className="mt-1 text-[13px] text-muted">{destinations.find((d) => d.slug === s.country)?.name ?? s.country} · {s.study_level} · {s.subject}</p>
                          </div>
                          {s.application_deadline && <span className="shrink-0 rounded-full border border-line bg-ivory px-3 py-1 text-[11px] font-bold text-navy">Deadline: {s.application_deadline}</span>}
                        </div>
                        <div className="mt-4 grid gap-3 sm:grid-cols-2">
                          <div>
                            <p className="text-[12px] font-bold text-navy">Eligibility</p>
                            <p className="mt-1 text-[13px] text-muted">{s.eligibility}</p>
                            {s.min_grade_percentage !== null && <p className="mt-1 text-[12px] text-muted">Minimum grade: {s.min_grade_percentage}%</p>}
                          </div>
                          {s.benefits && (
                            <div>
                              <p className="text-[12px] font-bold text-navy">Benefits</p>
                              <p className="mt-1 text-[13px] text-muted">{s.benefits}</p>
                            </div>
                          )}
                        </div>
                        <div className="mt-4">
                          {safeExternalUrl(s.official_link) && (
                            <a href={safeExternalUrl(s.official_link)} target="_blank" rel="noopener noreferrer" className="inline-flex items-center gap-1.5 text-[13px] font-bold text-navy underline underline-offset-2">
                              Official information <ExternalLink className="h-3.5 w-3.5" aria-hidden />
                            </a>
                          )}
                        </div>
                      </li>
                    </Reveal>
                  ))}
                </ul>
              )}
              <p className="mt-6 text-xs text-muted">Scholarship details change frequently. Always confirm current eligibility, deadlines and amounts on the official provider website before applying. EDUCITY does not guarantee scholarship outcomes.</p>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
