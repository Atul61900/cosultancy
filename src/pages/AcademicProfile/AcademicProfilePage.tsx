import { useEffect, useRef, useState, type FormEvent } from "react";
import { AlertCircle, CheckCircle2, FileText, Pencil, Sparkles } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { PageHeader } from "@/components/ui/PageHeader";
import { SelectField, TextField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { mergeOptions } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import { focusFirstError } from "@/hooks/useFormState";
import { ApiError, apiFetch, fieldError } from "@/utils/api";
import { cn } from "@/utils/cn";
import type { AcademicProfile, AcademicProfileResponse } from "@/types";

interface DocSummary {
  id: number;
  status: string;
}

const FORM_KEYS = [
  "education_level",
  "institution_name",
  "course_major",
  "see_gpa",
  "plus_two_gpa",
  "bachelor_gpa",
  "masters_gpa",
  "graduation_year",
  "academic_backlogs",
  "study_gap_years",
  "english_test_status",
  "english_test",
  "english_test_date",
  "ielts_overall",
  "ielts_listening",
  "ielts_reading",
  "ielts_writing",
  "ielts_speaking",
  "pte_score",
  "toefl_score",
  "duolingo_score",
  "preferred_country",
  "preferred_university",
  "preferred_course",
  "desired_degree_level",
  "preferred_intake",
  "preferred_city",
  "tuition_budget",
] as const;

type FormKey = (typeof FORM_KEYS)[number];
type FormValues = Record<FormKey, string>;
type FormErrors = Partial<Record<FormKey, string>>;

const EMPTY_FORM: FormValues = {
  education_level: "",
  institution_name: "",
  course_major: "",
  see_gpa: "",
  plus_two_gpa: "",
  bachelor_gpa: "",
  masters_gpa: "",
  graduation_year: "",
  academic_backlogs: "",
  study_gap_years: "",
  english_test_status: "",
  english_test: "",
  english_test_date: "",
  ielts_overall: "",
  ielts_listening: "",
  ielts_reading: "",
  ielts_writing: "",
  ielts_speaking: "",
  pte_score: "",
  toefl_score: "",
  duolingo_score: "",
  preferred_country: "",
  preferred_university: "",
  preferred_course: "",
  desired_degree_level: "",
  preferred_intake: "",
  preferred_city: "",
  tuition_budget: "",
};

const NUMERIC_KEYS = new Set<FormKey>([
  "see_gpa",
  "plus_two_gpa",
  "bachelor_gpa",
  "masters_gpa",
  "graduation_year",
  "academic_backlogs",
  "study_gap_years",
  "ielts_overall",
  "ielts_listening",
  "ielts_reading",
  "ielts_writing",
  "ielts_speaking",
  "pte_score",
  "toefl_score",
  "duolingo_score",
]);

const GPA_INPUTS: { key: FormKey; label: string }[] = [
  { key: "see_gpa", label: "SEE GPA" },
  { key: "plus_two_gpa", label: "+2 GPA" },
  { key: "bachelor_gpa", label: "Bachelor's GPA" },
  { key: "masters_gpa", label: "Master's GPA" },
];

const GPA_FIELDS_BY_LEVEL: Record<string, FormKey[]> = {
  SEE: ["see_gpa"],
  "+2 / Intermediate": ["see_gpa", "plus_two_gpa"],
  "Bachelor's": ["see_gpa", "plus_two_gpa", "bachelor_gpa"],
  "Master's": ["see_gpa", "plus_two_gpa", "bachelor_gpa", "masters_gpa"],
};

const IELTS_BANDS: { key: FormKey; label: string }[] = [
  { key: "ielts_listening", label: "IELTS listening band" },
  { key: "ielts_reading", label: "IELTS reading band" },
  { key: "ielts_writing", label: "IELTS writing band" },
  { key: "ielts_speaking", label: "IELTS speaking band" },
];

const SCORE_INPUTS: Record<string, { key: FormKey; label: string; hint: string }[]> = {
  ielts: [{ key: "ielts_overall", label: "IELTS overall band", hint: "0 – 9" }],
  pte: [{ key: "pte_score", label: "PTE score", hint: "10 – 90" }],
  toefl: [{ key: "toefl_score", label: "TOEFL score", hint: "0 – 120" }],
  duolingo: [{ key: "duolingo_score", label: "Duolingo score", hint: "10 – 160" }],
};

const STATUS_META: Record<string, { label: string; className: string }> = {
  pending_review: { label: "Pending review", className: "bg-amber-50 text-amber-700" },
  under_review: { label: "Under review", className: "bg-mist text-navy" },
  reviewed: { label: "Reviewed", className: "bg-green-50 text-green-700" },
};

function relevantGpaFields(level: string): { key: FormKey; label: string }[] {
  const allowed = GPA_FIELDS_BY_LEVEL[level] ?? [];
  return GPA_INPUTS.filter((field) => allowed.includes(field.key));
}

function profileToForm(profile: AcademicProfile | null): FormValues {
  const form: FormValues = { ...EMPTY_FORM };
  if (!profile) return form;

  for (const key of FORM_KEYS) {
    const value = profile[key];
    form[key] = value === null || value === undefined ? "" : String(value);
  }

  return form;
}

function buildPayload(values: FormValues): Record<string, string | number | null> {
  const payload: Record<string, string | number | null> = {};

  for (const key of FORM_KEYS) {
    const raw = values[key].trim();
    payload[key] = raw === "" ? null : NUMERIC_KEYS.has(key) ? Number(raw) : raw;
  }

  return payload;
}

function validate(values: FormValues): FormErrors {
  const errors: FormErrors = {};

  const checkNumber = (key: FormKey, min: number, max: number, label: string) => {
    const raw = values[key].trim();
    if (raw === "") return;

    const value = Number(raw);
    if (!Number.isFinite(value)) {
      errors[key] = `${label} must be a number.`;
    } else if (value < min || value > max) {
      errors[key] = `${label} must be between ${min} and ${max}.`;
    }
  };

  for (const field of GPA_INPUTS) checkNumber(field.key, 0, 100, field.label);
  checkNumber("graduation_year", 1980, new Date().getFullYear() + 6, "Graduation year");
  checkNumber("academic_backlogs", 0, 50, "Academic backlogs");
  checkNumber("study_gap_years", 0, 30, "Study gap");
  checkNumber("ielts_overall", 0, 9, "IELTS overall band");
  for (const band of IELTS_BANDS) checkNumber(band.key, 0, 9, band.label);
  checkNumber("pte_score", 10, 90, "PTE score");
  checkNumber("toefl_score", 0, 120, "TOEFL score");
  checkNumber("duolingo_score", 10, 160, "Duolingo score");

  if (values.english_test_status === "completed") {
    if (!values.english_test) {
      errors.english_test = "Choose the English test you have completed.";
    } else {
      const score = SCORE_INPUTS[values.english_test]?.[0];
      if (score && !values[score.key].trim()) {
        errors[score.key] = `${score.label} is required when the test is completed.`;
      }
    }
  }

  return errors;
}

function labelFor(map: Record<string, string>, value: string | null): string {
  return value && map[value] ? map[value] : "";
}

function keyFor(map: Record<string, string>, label: string): string {
  const entry = Object.entries(map).find(([, text]) => text === label);
  return entry ? entry[0] : "";
}

function ViewCard({
  title,
  description,
  rows,
}: {
  title: string;
  description?: string;
  rows: { label: string; value: string; filled: boolean }[];
}) {
  return (
    <section className="h-full rounded-[14px] border border-line bg-white p-6 shadow-soft sm:p-7">
      <h2 className="text-lg font-extrabold text-navy">{title}</h2>
      {description && <p className="mt-1 text-[12px] text-muted">{description}</p>}
      <dl className="mt-4 divide-y divide-line">
        {rows.map((row) => (
          <div key={row.label} className="flex items-start justify-between gap-4 py-2.5">
            <dt className="text-[12px] font-semibold text-muted">{row.label}</dt>
            <dd className={cn("max-w-[62%] text-right text-[13px] font-semibold", row.filled ? "text-ink" : "text-muted/70")}>{row.value}</dd>
          </div>
        ))}
      </dl>
    </section>
  );
}

export function AcademicProfilePage() {
  usePageTitle("Academic Profile");

  const [data, setData] = useState<AcademicProfileResponse | null>(null);
  const [documents, setDocuments] = useState<DocSummary[]>([]);
  const [loading, setLoading] = useState(true);
  const [loadError, setLoadError] = useState("");
  const [editing, setEditing] = useState(false);
  const [values, setValues] = useState<FormValues>(EMPTY_FORM);
  const [fieldErrors, setFieldErrors] = useState<FormErrors>({});
  const [formError, setFormError] = useState("");
  const [saved, setSaved] = useState("");
  const [saving, setSaving] = useState(false);
  const formRef = useRef<HTMLFormElement>(null);

  const load = () => {
    setLoading(true);
    setLoadError("");

    Promise.allSettled([
      apiFetch<AcademicProfileResponse>("/me/academic-profile"),
      apiFetch<DocSummary[]>("/me/documents"),
    ])
      .then(([profileResult, documentsResult]) => {
        if (profileResult.status === "fulfilled") {
          setData(profileResult.value);
          setValues(profileToForm(profileResult.value.profile));
          setEditing(!profileResult.value.profile);
        } else {
          setLoadError(profileResult.reason instanceof ApiError ? profileResult.reason.message : "Couldn't load your academic profile.");
        }

        if (documentsResult.status === "fulfilled" && Array.isArray(documentsResult.value)) {
          setDocuments(documentsResult.value);
        }
      })
      .finally(() => setLoading(false));
  };

  useEffect(() => {
    load();
  }, []);

  const profile = data?.profile ?? null;
  const options = data?.options;
  const completion = data?.completion ?? { percentage: 0, missing: [] };
  const status = profile
    ? STATUS_META[profile.status] ?? STATUS_META.pending_review
    : { label: "Not started", className: "bg-mist text-navy" };
  const countryOptions = mergeOptions(
    DESTINATIONS.map((destination) => destination.name),
    profile?.preferred_country ? [profile.preferred_country] : [],
  );
  const gpaFields = relevantGpaFields(values.education_level);
  const completedTest = values.english_test_status === "completed";
  const planningTest = values.english_test_status === "planning";
  const scoreInputs = SCORE_INPUTS[values.english_test] ?? [];
  const documentsPending = documents.filter((document) => document.status === "pending_review").length;
  const documentsApproved = documents.filter((document) => document.status === "approved").length;

  const update = (key: FormKey, value: string) => {
    setValues((current) => ({ ...current, [key]: value }));
    setFieldErrors((current) => (current[key] ? { ...current, [key]: undefined } : current));
  };

  const startEditing = () => {
    setValues(profileToForm(profile));
    setFieldErrors({});
    setFormError("");
    setSaved("");
    setEditing(true);
  };

  const cancelEditing = () => {
    setValues(profileToForm(profile));
    setFieldErrors({});
    setFormError("");
    setEditing(false);
  };

  const submit = async (event: FormEvent) => {
    event.preventDefault();
    if (saving) return;

    setFormError("");
    setSaved("");

    const nextErrors = validate(values);
    setFieldErrors(nextErrors);
    if (Object.keys(nextErrors).length > 0) {
      focusFirstError(formRef);
      return;
    }

    setSaving(true);
    try {
      const response = await apiFetch<AcademicProfileResponse>("/me/academic-profile", {
        method: "PUT",
        body: JSON.stringify(buildPayload(values)),
      });
      setData(response);
      setValues(profileToForm(response.profile));
      setEditing(false);
      setSaved("Your academic profile has been saved.");
    } catch (error) {
      if (error instanceof ApiError) {
        const serverErrors: FormErrors = {};
        for (const key of FORM_KEYS) {
          const message = fieldError(error.errors, key);
          if (message) serverErrors[key] = message;
        }
        setFieldErrors(serverErrors);
        if (Object.keys(serverErrors).length > 0) focusFirstError(formRef);
        else setFormError(error.message);
      } else {
        setFormError("Something went wrong. Please try again.");
      }
    } finally {
      setSaving(false);
    }
  };

  return (
    <>
      <PageHeader
        eyebrow="Student profile"
        title="Academic profile"
        description="Share your academic background, English test results, study preferences and financial situation so our counsellors can advise you accurately."
        crumbs={[{ label: "Home", to: "/" }, { label: "Dashboard", to: "/dashboard" }, { label: "Academic profile" }]}
      />

      <section className="section-y">
        <div className="container-x max-w-5xl">
          {saved && (
            <p role="status" className="mb-6 flex items-center gap-2 rounded-[12px] border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">
              <CheckCircle2 className="h-4 w-4 shrink-0" aria-hidden /> {saved}
            </p>
          )}

          {loading ? (
            <p className="text-sm font-semibold text-muted">Loading your academic profile…</p>
          ) : loadError ? (
            <div className="rounded-[14px] border border-red-200 bg-red-50 p-6">
              <p role="alert" className="flex items-center gap-2 text-sm font-semibold text-red-700">
                <AlertCircle className="h-4 w-4 shrink-0" aria-hidden /> {loadError}
              </p>
              <Button variant="outline" size="sm" className="mt-4" onClick={load}>
                Try again
              </Button>
            </div>
          ) : !options ? null : (
            <>
              <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft sm:p-8">
                <div className="flex flex-wrap items-start justify-between gap-4">
                  <div>
                    <p className="eyebrow">Profile status</p>
                    <div className="mt-2 flex flex-wrap items-center gap-2">
                      <span className={cn("rounded-full px-3 py-1 text-xs font-bold", status.className)}>{status.label}</span>
                      <span className="text-[12px] font-medium text-muted">
                        {completion.missing.length === 0
                          ? "All tracked details are complete."
                          : `${completion.missing.length} item${completion.missing.length === 1 ? "" : "s"} still to add`}
                      </span>
                    </div>
                  </div>
                  {!editing && (
                    <Button onClick={startEditing} className="shrink-0">
                      <Pencil className="h-4 w-4" aria-hidden /> {profile ? "Edit details" : "Add details"}
                    </Button>
                  )}
                </div>

                <div className="mt-5">
                  <div className="flex items-center justify-between text-[12px] font-bold text-navy">
                    <span>Profile completion</span>
                    <span>{completion.percentage}%</span>
                  </div>
                  <div
                    className="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-mist"
                    role="progressbar"
                    aria-valuenow={completion.percentage}
                    aria-valuemin={0}
                    aria-valuemax={100}
                    aria-label="Profile completion"
                  >
                    <div className="h-full rounded-full bg-navy transition-[width] duration-500" style={{ width: `${completion.percentage}%` }} />
                  </div>
                  {profile?.reviewed_at && (
                    <p className="mt-2 text-[11.5px] text-muted">Last reviewed {new Date(profile.reviewed_at).toLocaleDateString()}</p>
                  )}
                </div>
              </div>

              {!editing && completion.missing.length > 0 && (
                <section className="mt-6 rounded-[14px] border border-amber-200 bg-amber-50/70 p-6">
                  <h2 className="flex items-center gap-2 text-lg font-extrabold text-navy">
                    <Sparkles className="h-5 w-5 text-gold-dark" aria-hidden /> Missing information
                  </h2>
                  <p className="mt-1 text-[12.5px] text-muted">
                    Add these details to complete your profile. Items marked required help our counsellors review your application.
                  </p>
                  <ul className="mt-4 flex flex-wrap gap-2">
                    {completion.missing.map((item) => (
                      <li key={item.key} className="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-semibold text-navy">
                        {item.label}
                        {item.required && <span className="ml-1.5 text-[10px] font-bold uppercase tracking-[0.08em] text-gold-dark">Required</span>}
                      </li>
                    ))}
                  </ul>
                </section>
              )}

              {editing ? (
                <form ref={formRef} onSubmit={submit} noValidate className="mt-6 space-y-6">
                  {/* form sections */}
                  <section className="rounded-[14px] border border-line bg-white p-6 shadow-soft sm:p-7">
                    <p className="eyebrow">Academic background</p>
                    <h2 className="mt-1 text-lg font-extrabold text-navy">Your education</h2>
                    <p className="mt-1 text-[12.5px] text-muted">
                      Only the GPA fields for your highest qualification are shown. You can save what you have and come back later.
                    </p>

                    <div className="mt-5 grid gap-5 sm:grid-cols-2">
                      <SelectField
                        label="Highest education level"
                        options={options.education_levels}
                        value={values.education_level}
                        onChange={(event) => update("education_level", event.target.value)}
                        error={fieldErrors.education_level}
                        required
                      />
                      <TextField
                        label="School / college / university name"
                        placeholder="e.g. Kathmandu Model College"
                        value={values.institution_name}
                        onChange={(event) => update("institution_name", event.target.value)}
                        error={fieldErrors.institution_name}
                        required
                      />
                      <TextField
                        label="Course or major / stream"
                        placeholder="e.g. Computer Science"
                        value={values.course_major}
                        onChange={(event) => update("course_major", event.target.value)}
                        error={fieldErrors.course_major}
                      />

                      {gpaFields.length === 0 ? (
                        <p className="rounded-[10px] border border-line bg-ivory/70 px-4 py-3 text-[12.5px] text-muted sm:col-span-2">
                          Select your highest education level to show the GPA fields that apply to you.
                        </p>
                      ) : (
                        gpaFields.map((field) => (
                          <TextField
                            key={field.key}
                            label={field.label}
                            type="number"
                            inputMode="decimal"
                            step="0.01"
                            min={0}
                            max={100}
                            placeholder="e.g. 3.60"
                            value={values[field.key]}
                            onChange={(event) => update(field.key, event.target.value)}
                            error={fieldErrors[field.key]}
                          />
                        ))
                      )}

                      <TextField
                        label="Graduation / completion year"
                        type="number"
                        min={1980}
                        max={new Date().getFullYear() + 6}
                        placeholder="e.g. 2025"
                        value={values.graduation_year}
                        onChange={(event) => update("graduation_year", event.target.value)}
                        error={fieldErrors.graduation_year}
                        required
                      />
                      <TextField
                        label="Academic backlogs"
                        type="number"
                        min={0}
                        max={50}
                        placeholder="0"
                        hint="Enter 0 if you have no backlogs."
                        value={values.academic_backlogs}
                        onChange={(event) => update("academic_backlogs", event.target.value)}
                        error={fieldErrors.academic_backlogs}
                      />
                      <TextField
                        label="Study gap (years)"
                        type="number"
                        min={0}
                        max={30}
                        placeholder="0"
                        hint="Total gap between qualifications, in years."
                        value={values.study_gap_years}
                        onChange={(event) => update("study_gap_years", event.target.value)}
                        error={fieldErrors.study_gap_years}
                      />
                    </div>
                  </section>
                  {/* form continues */}
                  <section className="rounded-[14px] border border-line bg-white p-6 shadow-soft sm:p-7">
                    <p className="eyebrow">English proficiency</p>
                    <h2 className="mt-1 text-lg font-extrabold text-navy">English language test</h2>
                    <p className="mt-1 text-[12.5px] text-muted">
                      Choose the test that applies to you — you only need to enter scores for that test.
                    </p>

                    <div className="mt-5 grid gap-5 sm:grid-cols-2">
                      <SelectField
                        label="Test status"
                        options={Object.values(options.english_test_statuses)}
                        value={labelFor(options.english_test_statuses, values.english_test_status)}
                        onChange={(event) => {
                          const nextStatus = keyFor(options.english_test_statuses, event.target.value);
                          update("english_test_status", nextStatus);

                          if (nextStatus !== "completed") {
                            for (const scoreKey of [
                              "ielts_overall",
                              "ielts_listening",
                              "ielts_reading",
                              "ielts_writing",
                              "ielts_speaking",
                              "pte_score",
                              "toefl_score",
                              "duolingo_score",
                            ] as const) {
                              update(scoreKey, "");
                            }
                          }

                          if (nextStatus === "not_taken") {
                            update("english_test", "");
                            update("english_test_date", "");
                          }
                        }}
                        error={fieldErrors.english_test_status}
                        required
                      />

                      {(completedTest || planningTest) && (
                        <SelectField
                          label={completedTest ? "English test completed" : "English test you plan to take"}
                          options={Object.values(options.english_tests)}
                          placeholder="Select a test"
                          value={labelFor(options.english_tests, values.english_test)}
                          onChange={(event) => update("english_test", keyFor(options.english_tests, event.target.value))}
                          error={fieldErrors.english_test}
                          required={completedTest}
                        />
                      )}

                      {completedTest &&
                        values.english_test &&
                        scoreInputs.map((score) => (
                          <TextField
                            key={score.key}
                            label={score.label}
                            hint={`Scale: ${score.hint}`}
                            type="number"
                            inputMode="decimal"
                            step={score.key === "ielts_overall" ? "0.5" : "1"}
                            min={score.key === "ielts_overall" ? 0 : score.key === "pte_score" ? 10 : score.key === "toefl_score" ? 0 : 10}
                            max={score.key === "ielts_overall" ? 9 : score.key === "pte_score" ? 90 : score.key === "toefl_score" ? 120 : 160}
                            placeholder="Your score"
                            value={values[score.key]}
                            onChange={(event) => update(score.key, event.target.value)}
                            error={fieldErrors[score.key]}
                            required
                          />
                        ))}

                      {completedTest &&
                        values.english_test === "ielts" &&
                        IELTS_BANDS.map((band) => (
                          <TextField
                            key={band.key}
                            label={band.label}
                            hint="Scale: 0 – 9"
                            type="number"
                            inputMode="decimal"
                            step="0.5"
                            min={0}
                            max={9}
                            placeholder="Band score"
                            value={values[band.key]}
                            onChange={(event) => update(band.key, event.target.value)}
                            error={fieldErrors[band.key]}
                          />
                        ))}

                      {(completedTest || planningTest) && (
                        <TextField
                          label={planningTest ? "Planned test date" : "Test date"}
                          type="date"
                          value={values.english_test_date}
                          onChange={(event) => update("english_test_date", event.target.value)}
                          error={fieldErrors.english_test_date}
                        />
                      )}
                    </div>

                    {values.english_test_status === "not_taken" && (
                      <p className="mt-4 rounded-[10px] border border-line bg-ivory/70 px-4 py-3 text-[12.5px] text-muted">
                        No problem — update this section once you book or complete an English test.
                      </p>
                    )}
                  </section>
                  {/* form continues 2 */}
                  <section className="rounded-[14px] border border-line bg-white p-6 shadow-soft sm:p-7">
                    <p className="eyebrow">Study preferences</p>
                    <h2 className="mt-1 text-lg font-extrabold text-navy">Where and what would you like to study?</h2>

                    <div className="mt-5 grid gap-5 sm:grid-cols-2">
                      <SelectField
                        label="Preferred destination country"
                        options={countryOptions}
                        value={values.preferred_country}
                        onChange={(event) => update("preferred_country", event.target.value)}
                        error={fieldErrors.preferred_country}
                        required
                      />
                      <SelectField
                        label="Desired degree level"
                        options={options.degree_levels}
                        value={values.desired_degree_level}
                        onChange={(event) => update("desired_degree_level", event.target.value)}
                        error={fieldErrors.desired_degree_level}
                        required
                      />
                      <TextField
                        label="Preferred university"
                        placeholder="e.g. University of Sydney"
                        value={values.preferred_university}
                        onChange={(event) => update("preferred_university", event.target.value)}
                        error={fieldErrors.preferred_university}
                      />
                      <TextField
                        label="Preferred course"
                        placeholder="e.g. Master of Information Technology"
                        value={values.preferred_course}
                        onChange={(event) => update("preferred_course", event.target.value)}
                        error={fieldErrors.preferred_course}
                      />
                      <TextField
                        label="Preferred intake"
                        placeholder="e.g. February 2027"
                        value={values.preferred_intake}
                        onChange={(event) => update("preferred_intake", event.target.value)}
                        error={fieldErrors.preferred_intake}
                      />
                      <TextField
                        label="Preferred city"
                        placeholder="e.g. Sydney"
                        value={values.preferred_city}
                        onChange={(event) => update("preferred_city", event.target.value)}
                        error={fieldErrors.preferred_city}
                      />
                      <TextField
                        label="Estimated annual tuition budget"
                        placeholder="e.g. AUD 30,000 per year"
                        value={values.tuition_budget}
                        onChange={(event) => update("tuition_budget", event.target.value)}
                        error={fieldErrors.tuition_budget}
                      />
                    </div>
                  </section>
                  {/* form continues 3 */}

                  {formError && (
                    <p role="alert" className="flex items-center gap-1.5 text-[13px] font-medium text-red-600">
                      <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {formError}
                    </p>
                  )}

                  <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <Button type="submit" size="lg" loading={saving}>
                      {saving ? "Saving…" : "Save profile"}
                    </Button>
                    {profile && (
                      <Button type="button" variant="outline" size="lg" onClick={cancelEditing} disabled={saving}>
                        Cancel
                      </Button>
                    )}
                    <p className="text-[12px] text-muted sm:ml-auto">You can save an incomplete profile and continue later.</p>
                  </div>
                </form>
              ) : (
                <div className="mt-6 space-y-6">
                  {/* profile view */}
                  <div className="grid gap-6 lg:grid-cols-2">
                    <ViewCard
                      title="Academic background"
                      rows={[
                        {
                          label: "Highest education level",
                          value: profile?.education_level ?? "Not provided",
                          filled: Boolean(profile?.education_level),
                        },
                        {
                          label: "School / college / university",
                          value: profile?.institution_name ?? "Not provided",
                          filled: Boolean(profile?.institution_name),
                        },
                        {
                          label: "Course or major / stream",
                          value: profile?.course_major ?? "Not provided",
                          filled: Boolean(profile?.course_major),
                        },
                        ...relevantGpaFields(profile?.education_level ?? "").map((field) => {
                          const value = profile?.[field.key];
                          return {
                            label: field.label,
                            value: value === null || value === undefined ? "Not provided" : String(value),
                            filled: value !== null && value !== undefined,
                          };
                        }),
                        {
                          label: "Graduation / completion year",
                          value: profile?.graduation_year != null ? String(profile.graduation_year) : "Not provided",
                          filled: profile?.graduation_year != null,
                        },
                        {
                          label: "Academic backlogs",
                          value: profile?.academic_backlogs != null ? String(profile.academic_backlogs) : "Not provided",
                          filled: profile?.academic_backlogs != null,
                        },
                        {
                          label: "Study gap",
                          value: profile?.study_gap_years != null ? `${profile.study_gap_years} year(s)` : "Not provided",
                          filled: profile?.study_gap_years != null,
                        },
                      ]}
                    />

                    <ViewCard
                      title="English language proficiency"
                      description="Only the test you selected is shown."
                      rows={[
                        {
                          label: "Test status",
                          value: labelFor(options.english_test_statuses, profile?.english_test_status ?? null) || "Not provided",
                          filled: Boolean(profile?.english_test_status),
                        },
                        {
                          label: "English test",
                          value: labelFor(options.english_tests, profile?.english_test ?? null) || "Not provided",
                          filled: Boolean(profile?.english_test),
                        },
                        ...(profile?.english_test
                          ? (SCORE_INPUTS[profile.english_test] ?? []).map((score) => {
                              const value = profile[score.key];
                              return {
                                label: score.label,
                                value: value === null || value === undefined ? "Not provided" : String(value),
                                filled: value !== null && value !== undefined,
                              };
                            })
                          : []),
                        ...(profile?.english_test === "ielts"
                          ? IELTS_BANDS.map((band) => {
                              const value = profile[band.key];
                              return {
                                label: band.label,
                                value: value === null || value === undefined ? "Not provided" : String(value),
                                filled: value !== null && value !== undefined,
                              };
                            })
                          : []),
                        {
                          label: profile?.english_test_status === "planning" ? "Planned test date" : "Test date",
                          value: profile?.english_test_date ? new Date(profile.english_test_date).toLocaleDateString() : "Not provided",
                          filled: Boolean(profile?.english_test_date),
                        },
                      ]}
                    />
                  </div>
                  {/* profile view continues */}
                  <ViewCard
                    title="Study preferences"
                    rows={[
                      { label: "Preferred destination country", value: profile?.preferred_country ?? "Not provided", filled: Boolean(profile?.preferred_country) },
                      { label: "Preferred university", value: profile?.preferred_university ?? "Not provided", filled: Boolean(profile?.preferred_university) },
                      { label: "Preferred course", value: profile?.preferred_course ?? "Not provided", filled: Boolean(profile?.preferred_course) },
                      { label: "Desired degree level", value: profile?.desired_degree_level ?? "Not provided", filled: Boolean(profile?.desired_degree_level) },
                      { label: "Preferred intake", value: profile?.preferred_intake ?? "Not provided", filled: Boolean(profile?.preferred_intake) },
                      { label: "Preferred city", value: profile?.preferred_city ?? "Not provided", filled: Boolean(profile?.preferred_city) },
                      {
                        label: "Estimated annual tuition budget",
                        value: profile?.tuition_budget ?? "Not provided",
                        filled: Boolean(profile?.tuition_budget),
                      },
                    ]}
                  />

                  <section className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                    <div className="flex items-center gap-2">
                      <FileText className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Supporting documents</h2>
                    </div>
                    <p className="mt-2 text-[13px] leading-relaxed text-muted">
                      {documents.length === 0
                        ? "No documents uploaded yet. Upload transcripts, passports and test certificates from the document checklist."
                        : `${documents.length} document${documents.length === 1 ? "" : "s"} uploaded · ${documentsPending} awaiting review · ${documentsApproved} approved.`}
                    </p>
                    <div className="mt-4 flex flex-wrap gap-2">
                      <Button to="/document-checklist" variant="outline" size="sm">
                        Document checklist
                      </Button>
                      <Button to="/my-documents" variant="outline" size="sm">
                        My documents
                      </Button>
                    </div>
                  </section>
                </div>
              )}
            </>
          )}
        </div>
      </section>
    </>
  );
}
