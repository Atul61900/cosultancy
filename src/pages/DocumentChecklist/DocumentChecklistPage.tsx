import { useEffect, useRef, useState } from "react";
import { Link } from "react-router-dom";
import { AlertCircle, CheckCircle2, Upload } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SelectField } from "@/components/ui/Field";
import { cn } from "@/utils/cn";
import { DESTINATIONS } from "@/data/destinations";
import { LEVELS } from "@/data/courses";
import { useApiData } from "@/hooks/useApiData";
import { useAuth } from "@/hooks/useAuth";
import { ApiError, apiFetch } from "@/utils/api";
import type { Destination } from "@/types";

interface DocItem { name: string; description?: string; required?: boolean }
interface Requirement { id: number; country: string; study_level: string; documents: DocItem[]; status: string }

const STORAGE_KEY = (country: string, level: string) => `eduvista:checklist:${country}:${level}`;

export function DocumentChecklistPage() {
  const { user } = useAuth();
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);

  const [country, setCountry] = useState("");
  const [level, setLevel] = useState("");
  const [requirements, setRequirements] = useState<Requirement[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [completed, setCompleted] = useState<Set<string>>(new Set());
  const [uploading, setUploading] = useState<string | null>(null);
  const [uploadError, setUploadError] = useState("");
  const [uploadSuccess, setUploadSuccess] = useState("");
  const fileInputs = useRef<Record<string, HTMLInputElement | null>>({});

  const loadRequirements = (c: string, l: string) => {
    if (!c || !l) { setRequirements([]); return; }
    setLoading(true);
    setError("");
    apiFetch<Requirement[]>(`/document-requirements?country=${encodeURIComponent(c)}&level=${encodeURIComponent(l)}`)
      .then((data) => setRequirements(Array.isArray(data) ? data : []))
      .catch(() => { setRequirements([]); setError("Couldn't load document requirements. Please try again."); })
      .finally(() => setLoading(false));
  };

  useEffect(() => {
    loadRequirements(country, level);
  }, [country, level]);

  useEffect(() => {
    if (!country || !level) { setCompleted(new Set()); return; }
    try {
      const raw = localStorage.getItem(STORAGE_KEY(country, level));
      setCompleted(new Set(raw ? JSON.parse(raw) : []));
    } catch {
      setCompleted(new Set());
    }
  }, [country, level]);

  const persist = (next: Set<string>) => {
    if (!country || !level) return;
    localStorage.setItem(STORAGE_KEY(country, level), JSON.stringify([...next]));
  };

  const toggle = (name: string) => {
    setCompleted((prev) => {
      const next = new Set(prev);
      if (next.has(name)) next.delete(name); else next.add(name);
      persist(next);
      return next;
    });
  };

  const docs: DocItem[] = requirements.flatMap((r) => r.documents ?? []);
  const total = docs.length;
  const done = docs.filter((d) => completed.has(d.name)).length;
  const progress = total ? Math.round((done / total) * 100) : 0;

  const upload = async (docName: string) => {
    const input = fileInputs.current[docName];
    const file = input?.files?.[0];
    if (!file) { setUploadError("Choose a file first."); return; }
    if (!user) { setUploadError("Please sign in to upload documents for review."); return; }
    setUploading(docName);
    setUploadError("");
    setUploadSuccess("");
    try {
      const form = new FormData();
      form.append("country", country);
      form.append("study_level", level);
      form.append("document_name", docName);
      form.append("file", file);
      await apiFetch("/documents", { method: "POST", body: form });
      setUploadSuccess(`"${docName}" submitted for review.`);
      if (input) input.value = "";
    } catch (err) {
      setUploadError(err instanceof ApiError ? err.message : "Upload failed. Please try again.");
    } finally {
      setUploading(null);
    }
  };

  return (
    <>
      <PageHeader eyebrow="Document Checklist" title="Prepare your application documents" description="Select your destination country and study level to see the documents you'll need, track your progress, and submit files for review." />
      <section className="section-y">
        <div className="container-x">
          <div className="grid gap-6 lg:grid-cols-[320px_1fr]">
            <div className="rounded-[14px] border border-line bg-white p-6 shadow-card">
              <h2 className="text-lg font-extrabold text-navy">Your study plan</h2>
              <div className="mt-5 space-y-4">
                <SelectField
                  label="Country"
                  required
                  options={destinations.map((d) => d.name)}
                  value={destinations.find((d) => d.slug === country)?.name ?? ""}
                  onChange={(e) => {
                    const slug = destinations.find((d) => d.name === e.target.value)?.slug ?? "";
                    setCountry(slug);
                  }}
                  placeholder="Choose a country"
                />
                <SelectField
                  label="Study level"
                  required
                  options={LEVELS}
                  value={level}
                  onChange={(e) => setLevel(e.target.value)}
                  placeholder="Choose a level"
                />
              </div>
              {user ? (
                <p className="mt-5 text-[12px] text-muted">Signed in as {user.name}. Uploaded documents will be saved to your account.</p>
              ) : (
                <p className="mt-5 text-[12px] text-muted">
                  <Link to="/login" className="font-bold text-navy underline underline-offset-2">Sign in</Link> to upload documents for review.
                </p>
              )}
            </div>

            <div>
              {!country || !level ? (
                <EmptyState title="Choose a country and study level" text="Select your destination and intended study level to see the required documents." />
              ) : loading ? (
                <p className="text-sm text-muted">Loading document requirements…</p>
              ) : error ? (
                <p role="alert" className="flex items-center gap-1.5 text-[13px] font-medium text-red-600"><AlertCircle className="h-3.5 w-3.5" aria-hidden /> {error}</p>
              ) : docs.length === 0 ? (
                <EmptyState title="No document requirements listed" text="Document requirements for this combination haven't been added yet. Please contact our team." />
              ) : (
                <>
                  <div className="mb-6 rounded-[14px] border border-line bg-white p-5 shadow-soft">
                    <div className="flex items-center justify-between gap-4">
                      <div>
                        <p className="text-sm font-extrabold text-navy">Checklist progress</p>
                        <p className="text-[12px] text-muted">{done} of {total} completed</p>
                      </div>
                      <span className="text-2xl font-extrabold text-navy">{progress}%</span>
                    </div>
                    <div className="mt-3 h-2 overflow-hidden rounded-full bg-line">
                      <div className="h-full rounded-full bg-navy transition-all duration-300" style={{ width: `${progress}%` }} />
                    </div>
                  </div>

                  {uploadError && <p role="alert" className="mb-4 flex items-center gap-1.5 text-[13px] font-medium text-red-600"><AlertCircle className="h-3.5 w-3.5" aria-hidden /> {uploadError}</p>}
                  {uploadSuccess && <p role="status" className="mb-4 flex items-center gap-1.5 text-[13px] font-medium text-green-700"><CheckCircle2 className="h-3.5 w-3.5" aria-hidden /> {uploadSuccess}</p>}

                  <ul className="space-y-3">
                    {docs.map((doc) => {
                      const isDone = completed.has(doc.name);
                      return (
                        <li key={doc.name} className="rounded-[14px] border border-line bg-white p-5 shadow-soft">
                          <div className="flex items-start gap-3">
                            <button
                              type="button"
                              onClick={() => toggle(doc.name)}
                              aria-pressed={isDone}
                              className={cn("mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md border transition-colors", isDone ? "border-navy bg-navy text-white" : "border-line bg-white text-transparent hover:border-navy/40")}
                            >
                              <CheckCircle2 className="h-4 w-4" aria-hidden />
                            </button>
                            <div className="min-w-0 flex-1">
                              <p className={cn("text-[14px] font-bold", isDone ? "text-muted line-through" : "text-navy")}>
                                {doc.name} {doc.required ? <span className="text-red-500">*</span> : null}
                              </p>
                              {doc.description && <p className="mt-1 text-[12px] text-muted">{doc.description}</p>}

                              <div className="mt-3 flex flex-wrap items-center gap-2">
                                <input
                                  ref={(el) => { fileInputs.current[doc.name] = el; }}
                                  type="file"
                                  accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                  className="text-[12px] text-muted file:mr-2 file:rounded-md file:border-0 file:bg-mist file:px-3 file:py-1.5 file:text-[12px] file:font-bold file:text-navy"
                                />
                                <Button size="sm" variant="outline" onClick={() => upload(doc.name)} loading={uploading === doc.name} disabled={uploading === doc.name}>
                                  <Upload className="h-3.5 w-3.5" aria-hidden /> Submit for review
                                </Button>
                              </div>
                            </div>
                          </div>
                        </li>
                      );
                    })}
                  </ul>
                  <p className="mt-4 text-xs text-muted">* Required. Marking a document complete only tracks your own progress; uploaded files are reviewed by our team and are not automatically approved.</p>
                </>
              )}
            </div>
          </div>

          {user && (
            <Reveal className="mt-12">
              <div className="rounded-[18px] border border-line bg-ivory/60 p-6 sm:p-8">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                  <div>
                    <p className="text-sm font-extrabold text-navy">Track your submissions</p>
                    <p className="mt-1 text-[13px] text-muted">View the status of documents you've submitted for review.</p>
                  </div>
                  <Button to="/my-documents" size="md" arrow>My documents</Button>
                </div>
              </div>
            </Reveal>
          )}
        </div>
      </section>
    </>
  );
}
