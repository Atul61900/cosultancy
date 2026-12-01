import { useEffect, useState } from "react";
import { useSearchParams } from "react-router-dom";
import { AlertCircle, CheckCircle2 } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { Modal } from "@/components/ui/Modal";
import { PageHeader } from "@/components/ui/PageHeader";
import { SelectField, TextAreaField, TextField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { COURSES } from "@/data/courses";
import { UNIVERSITIES } from "@/data/universities";
import { useApiData } from "@/hooks/useApiData";
import type { Course, Destination, University } from "@/types";
import { ApiError, apiFetch } from "@/utils/api";

export function ApplyPage() {
  const [params] = useSearchParams();
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: universities } = useApiData<University[]>("/universities", UNIVERSITIES);
  const { data: courses } = useApiData<Course[]>("/courses", COURSES);

  const [destination, setDestination] = useState(params.get("destination") ?? "");
  const [university, setUniversity] = useState(params.get("university") ?? "");
  const [course, setCourse] = useState(params.get("course") ?? "");
  const [intake, setIntake] = useState("");
  const [statement, setStatement] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [done, setDone] = useState(false);

  useEffect(() => {
    const c = params.get("course");
    if (c) setCourse(c);
    const u = params.get("university");
    if (u) setUniversity(u);
    const d = params.get("destination");
    if (d) setDestination(d);
  }, [params]);

  const universitiesForDest = universities.filter((u) => !destination || u.destination === destination);
  const coursesForSelection = courses.filter((c) => {
    if (destination && !c.destinations.includes(destination)) return false;
    if (university) {
      const u = universities.find((x) => x.slug === university);
      if (u && !c.destinations.includes(u.destination)) return false;
    }
    return true;
  });

  const submit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError("");
    try {
      await apiFetch("/applications", {
        method: "POST",
        body: JSON.stringify({
          destination_slug: destination || null,
          university_slug: university || null,
          course_slug: course || null,
          intake: intake || null,
          statement: statement || null,
        }),
      });
      setDone(true);
    } catch (err) {
      setError(err instanceof ApiError ? err.message : "Couldn't submit your application. Please try again.");
    } finally {
      setLoading(false);
    }
  };

  const close = () => {
    setDone(false);
    setDestination(""); setUniversity(""); setCourse(""); setIntake(""); setStatement("");
  };

  return (
    <>
      <PageHeader eyebrow="Apply" title="Submit an application" description="Tell us about the course and university you're interested in. Our team will review your application and follow up." />
      <section className="section-y">
        <div className="container-x max-w-3xl">
          <form onSubmit={submit} className="rounded-[18px] border border-line bg-white p-6 shadow-soft sm:p-8">
            {error && <p role="alert" className="mb-4 flex items-center gap-1.5 text-[13px] font-medium text-red-600"><AlertCircle className="h-3.5 w-3.5" aria-hidden /> {error}</p>}
            <div className="grid gap-5 sm:grid-cols-2">
              <SelectField label="Destination" options={destinations.map((d) => d.name)} value={destinations.find((d) => d.slug === destination)?.name ?? ""} onChange={(e) => { setDestination(destinations.find((d) => d.name === e.target.value)?.slug ?? ""); setUniversity(""); setCourse(""); }} placeholder="Any destination" />
              <SelectField label="University" options={universitiesForDest.map((u) => u.name)} value={universities.find((u) => u.slug === university)?.name ?? ""} onChange={(e) => { setUniversity(universitiesForDest.find((u) => u.name === e.target.value)?.slug ?? ""); setCourse(""); }} placeholder="Any university" />
              <SelectField wrapperClassName="sm:col-span-2" label="Course" options={coursesForSelection.map((c) => c.title)} value={courses.find((c) => c.slug === course)?.title ?? ""} onChange={(e) => setCourse(coursesForSelection.find((c) => c.title === e.target.value)?.slug ?? "")} placeholder="Any course" />
              <TextField label="Intended intake" placeholder="e.g. September 2027" value={intake} onChange={(e) => setIntake(e.target.value)} />
              <TextAreaField wrapperClassName="sm:col-span-2" label="Personal statement" placeholder="Tell us about your goals and background (optional)" value={statement} onChange={(e) => setStatement(e.target.value)} />
            </div>
            <Button type="submit" size="lg" full arrow loading={loading} className="mt-8">{loading ? "Submitting…" : "Submit application"}</Button>
          </form>
        </div>
      </section>

      <Modal open={done} onClose={close} title="Application submitted">
        <div className="text-center">
          <span className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mist text-navy"><CheckCircle2 className="h-8 w-8" aria-hidden /></span>
          <h2 className="mt-6 text-2xl font-extrabold">Application submitted</h2>
          <p className="mt-3 leading-relaxed text-muted">Thank you. Our team will review your application and follow up with next steps.</p>
          <div className="mt-7 flex flex-col gap-3 sm:flex-row">
            <Button to="/dashboard" variant="outline" full>Go to dashboard</Button>
            <Button full onClick={close}>Done</Button>
          </div>
        </div>
      </Modal>
    </>
  );
}
