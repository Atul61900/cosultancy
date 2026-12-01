import { useMemo, useState, type FormEvent } from "react";
import { Link } from "react-router-dom";
import { ArrowLeft, ArrowRight, CheckCircle2, RotateCcw } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SmartImage } from "@/components/ui/SmartImage";
import { cn } from "@/utils/cn";
import { DESTINATIONS } from "@/data/destinations";
import { COURSES, LEVELS, SUBJECTS } from "@/data/courses";
import { useApiData } from "@/hooks/useApiData";
import type { Course, Destination } from "@/types";

const BUDGET_OPTIONS = ["Lower budget", "Mid-range", "Flexible / higher budget", "Not sure yet"];
const QUALIFICATION_OPTIONS = ["High school", "Diploma", "Bachelor's degree", "Master's degree", "Other"];
const START_OPTIONS = ["As soon as possible", "Within 6 months", "Within 1 year", "In 1–2 years", "Not sure yet"];

interface Answers {
  level: string;
  subject: string;
  country: string; // slug or "any"
  budget: string;
  qualification: string;
  start: string;
}

const INITIAL: Answers = { level: "", subject: "", country: "any", budget: "", qualification: "", start: "" };

const QUESTIONS: { id: keyof Answers; title: string; options: string[] }[] = [
  { id: "level", title: "What level of education are you interested in?", options: [...LEVELS] },
  { id: "subject", title: "Which subject do you want to study?", options: SUBJECTS },
  { id: "country", title: "Which country do you prefer?", options: ["Any (show all)", ...DESTINATIONS.map((d) => d.name)] },
  { id: "budget", title: "What is your approximate budget?", options: BUDGET_OPTIONS },
  { id: "qualification", title: "What is your highest academic qualification?", options: QUALIFICATION_OPTIONS },
  { id: "start", title: "When do you want to start studying?", options: START_OPTIONS },
];

function optionValue(questionId: keyof Answers, option: string, destinations: Destination[]): string {
  if (questionId === "country") {
    if (option === "Any (show all)") return "any";
    const match = destinations.find((d) => d.name === option);
    return match ? match.slug : option;
  }
  return option;
}

function optionLabel(questionId: keyof Answers, value: string, destinations: Destination[]): string {
  if (questionId === "country") {
    if (value === "any") return "Any (show all)";
    const match = destinations.find((d) => d.slug === value);
    return match ? match.name : value;
  }
  return value;
}

export function StudyDestinationFinderPage() {
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: courses } = useApiData<Course[]>("/courses", COURSES);

  const [step, setStep] = useState(0);
  const [answers, setAnswers] = useState<Answers>(INITIAL);
  const [submitted, setSubmitted] = useState(false);

  const current = QUESTIONS[step];
  const total = QUESTIONS.length;
  const progress = ((step + 1) / total) * 100;
  const currentAnswer = answers[current.id];
  const canContinue = currentAnswer.trim() !== "";

  const results = useMemo(() => {
    if (!submitted) return null;
    const matchedCourses = courses.filter((course) => {
      if (answers.subject && course.subject !== answers.subject) return false;
      if (answers.level && course.level !== answers.level) return false;
      if (answers.country !== "any" && !course.destinations.includes(answers.country)) return false;
      return true;
    });
    const matchedDestinationSlugs = new Set(matchedCourses.flatMap((c) => c.destinations));
    if (answers.country !== "any") matchedDestinationSlugs.add(answers.country);
    const matchedDestinations = destinations.filter((d) => matchedDestinationSlugs.has(d.slug));
    return { courses: matchedCourses, destinations: matchedDestinations };
  }, [submitted, answers, courses, destinations]);

  const reset = () => {
    setStep(0);
    setAnswers(INITIAL);
    setSubmitted(false);
  };

  const submit = (event: FormEvent) => {
    event.preventDefault();
    if (!canContinue) return;
    if (step === total - 1) setSubmitted(true);
    else setStep((s) => s + 1);
  };

  if (submitted && results) {
    return (
      <>
        <PageHeader eyebrow="Study Destination Finder" title="Your personalised suggestions" description="Based on your answers, here are the destinations and courses that best match your profile. These are starting points — a counsellor will refine them with you." />
        <section className="section-y">
          <div className="container-x">
            <div className="mb-8 flex flex-wrap items-center gap-3">
              <span className="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-bold text-navy">Level: {answers.level}</span>
              <span className="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-bold text-navy">Subject: {answers.subject}</span>
              <span className="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-bold text-navy">Country: {optionLabel("country", answers.country, destinations)}</span>
              <span className="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-bold text-navy">Start: {answers.start}</span>
              <Button variant="outline" size="sm" onClick={reset}><RotateCcw className="h-3.5 w-3.5" aria-hidden /> Start over</Button>
            </div>

            {results.destinations.length === 0 ? (
              <EmptyState title="No matching destinations" text="We couldn't find a direct match for that combination. Try broadening your country or subject choice, or speak with a counsellor." onReset={reset} />
            ) : (
              <>
                <SectionHeading eyebrow="Destinations" title="Recommended study destinations" subtitle="Countries that offer courses in your chosen subject and level." />
                <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                  {results.destinations.map((destination, index) => (
                    <Reveal key={destination.slug} delay={index * 0.05}>
                      <article className="group overflow-hidden rounded-[14px] border border-line bg-white shadow-soft transition-shadow hover:shadow-lift">
                        <Link to={`/destinations/${destination.slug}`} className="block">
                          <div className="relative aspect-[4/3] overflow-hidden">
                            <SmartImage src={destination.image} alt={destination.imageAlt} className="h-full w-full" imgClassName="transition-transform duration-700 group-hover:scale-[1.04]" />
                          </div>
                          <div className="p-5">
                            <p className="eyebrow">{destination.region}</p>
                            <h3 className="mt-1 text-lg font-extrabold text-navy">{destination.name}</h3>
                            <p className="mt-2 line-clamp-2 text-[13px] text-muted">{destination.tagline}</p>
                            <span className="mt-3 inline-flex items-center gap-1 text-[13px] font-bold text-navy">Explore destination <ArrowRight className="h-3.5 w-3.5" aria-hidden /></span>
                          </div>
                        </Link>
                      </article>
                    </Reveal>
                  ))}
                </div>

                {results.courses.length > 0 && (
                  <>
                    <SectionHeading className="mt-14" eyebrow="Courses" title="Matching courses" subtitle="Courses available in your chosen subject and level." />
                    <ul className="mt-8 grid gap-3 sm:grid-cols-2">
                      {results.courses.slice(0, 12).map((course) => (
                        <li key={course.slug}>
                          <Link to={`/courses/${course.slug}`} className="flex items-center justify-between gap-3 rounded-[12px] border border-line bg-white px-4 py-3 transition-shadow hover:shadow-soft">
                            <div className="min-w-0">
                              <p className="truncate text-[14px] font-bold text-navy">{course.title}</p>
                              <p className="text-[12px] text-muted">{course.level} · {course.duration}</p>
                            </div>
                            <ArrowRight className="h-4 w-4 shrink-0 text-muted" aria-hidden />
                          </Link>
                        </li>
                      ))}
                    </ul>
                  </>
                )}
              </>
            )}

            <div className="mt-12 rounded-[18px] border border-line bg-ivory/60 p-6 sm:p-8">
              <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <p className="text-sm font-extrabold text-navy">Want a personalised plan?</p>
                  <p className="mt-1 text-[13px] text-muted">A counsellor will review your profile, budget and goals and build a tailored study plan.</p>
                </div>
                <Button to="/book-consultation" size="md" arrow>Book a Consultation</Button>
              </div>
            </div>
          </div>
        </section>
      </>
    );
  }

  return (
    <>
      <PageHeader eyebrow="Study Destination Finder" title="Find your ideal study destination" description="Answer six quick questions and we'll match you with destinations and courses that fit your goals, subject and timeline." />
      <section className="section-y">
        <div className="container-x max-w-3xl">
          <div className="mb-6">
            <div className="flex items-center justify-between text-[12px] font-bold text-muted">
              <span>Question {step + 1} of {total}</span>
              <span>{Math.round(progress)}%</span>
            </div>
            <div className="mt-2 h-2 overflow-hidden rounded-full bg-line">
              <div className="h-full rounded-full bg-navy transition-all duration-300" style={{ width: `${progress}%` }} />
            </div>
          </div>

          <form onSubmit={submit} className="rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8">
            <h2 className="text-xl font-extrabold text-navy sm:text-2xl">{current.title}</h2>
            <p className="mt-1.5 text-[13px] text-muted">Select the option that best describes you.</p>

            <div className="mt-6 grid gap-2 sm:grid-cols-2">
              {current.options.map((option) => {
                const value = optionValue(current.id, option, destinations);
                const selected = currentAnswer === value;
                return (
                  <button
                    key={option}
                    type="button"
                    onClick={() => setAnswers((prev) => ({ ...prev, [current.id]: value }))}
                    className={cn(
                      "flex items-center gap-3 rounded-[12px] border px-4 py-3 text-left text-[14px] font-semibold transition-colors",
                      selected
                        ? "border-navy bg-navy text-white"
                        : "border-line bg-white text-navy hover:border-navy/40",
                    )}
                  >
                    <span className={cn("flex h-5 w-5 shrink-0 items-center justify-center rounded-full border", selected ? "border-gold bg-gold text-navy-deep" : "border-line")}>
                      {selected && <CheckCircle2 className="h-3.5 w-3.5" aria-hidden />}
                    </span>
                    {option}
                  </button>
                );
              })}
            </div>

            <div className="mt-8 flex items-center justify-between gap-3">
              <Button type="button" variant="outline" onClick={() => setStep((s) => Math.max(0, s - 1))} disabled={step === 0}>
                <ArrowLeft className="h-4 w-4" aria-hidden /> Previous
              </Button>
              <Button type="submit" disabled={!canContinue} arrow>
                {step === total - 1 ? "See my suggestions" : "Continue"} <ArrowRight className="h-4 w-4" aria-hidden />
              </Button>
            </div>
          </form>

          <p className="mt-4 text-center text-xs text-muted">Your answers stay on your device and are only used to personalise these suggestions.</p>
        </div>
      </section>
    </>
  );
}
