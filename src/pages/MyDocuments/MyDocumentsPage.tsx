import { useEffect, useState } from "react";
import { AlertCircle, CheckCircle2, Clock, XCircle } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { EmptyState } from "@/components/ui/EmptyState";
import { PageHeader } from "@/components/ui/PageHeader";
import { cn } from "@/utils/cn";
import { safeExternalUrl } from "@/utils/url";
import { ApiError, apiFetch } from "@/utils/api";

interface DocSubmission {
  id: number;
  country: string;
  study_level: string;
  document_name: string;
  original_name: string;
  /** Authenticated, same-origin download URL (owner or administrator only). */
  file_url?: string | null;
  file_path: string;
  status: string;
  reviewer_notes?: string | null;
  reviewed_at?: string | null;
  created_at: string;
}

const STATUS_LABEL: Record<string, string> = {
  pending_review: "Pending review",
  approved: "Approved",
  rejected: "Rejected",
  needs_revision: "Needs revision",
};

const STATUS_CLASS: Record<string, string> = {
  pending_review: "bg-mist text-navy",
  approved: "bg-green-50 text-green-700",
  rejected: "bg-red-50 text-red-600",
  needs_revision: "bg-amber-50 text-amber-700",
};

export function MyDocumentsPage() {
  const [docs, setDocs] = useState<DocSubmission[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  const load = () => {
    setLoading(true);
    setError("");
    apiFetch<DocSubmission[]>("/me/documents")
      .then((data) => setDocs(Array.isArray(data) ? data : []))
      .catch((err) => setError(err instanceof ApiError ? err.message : "Couldn't load your documents."))
      .finally(() => setLoading(false));
  };

  useEffect(() => { load(); }, []);

  const remove = async (id: number) => {
    try {
      await apiFetch(`/documents/${id}`, { method: "DELETE" });
      setDocs((prev) => prev.filter((d) => d.id !== id));
    } catch (err) {
      setError(err instanceof ApiError ? err.message : "Couldn't delete the document.");
    }
  };

  const iconFor = (status: string) => {
    if (status === "approved") return <CheckCircle2 className="h-4 w-4" aria-hidden />;
    if (status === "rejected") return <XCircle className="h-4 w-4" aria-hidden />;
    return <Clock className="h-4 w-4" aria-hidden />;
  };

  /**
   * Safe download link for a submission. The API sends an authenticated,
   * same-origin URL; the record's storage path is only a last-resort fallback
   * and any other scheme is dropped by safeExternalUrl.
   */
  const fileHref = (doc: DocSubmission) => safeExternalUrl(doc.file_url ?? doc.file_path);

  return (
    <>
      <PageHeader eyebrow="My Documents" title="Your document submissions" description="Track the review status of documents you've uploaded for our team." />
      <section className="section-y">
        <div className="container-x">
          {loading ? (
            <p className="text-sm text-muted">Loading your documents…</p>
          ) : error ? (
            <p role="alert" className="flex items-center gap-1.5 text-[13px] font-medium text-red-600"><AlertCircle className="h-3.5 w-3.5" aria-hidden /> {error}</p>
          ) : docs.length === 0 ? (
            <EmptyState title="No documents submitted yet" text="Upload documents from the checklist to have them reviewed by our team." />
          ) : (
            <ul className="space-y-3">
              {docs.map((doc) => (
                <li key={doc.id} className="rounded-[14px] border border-line bg-white p-5 shadow-soft">
                  <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div className="min-w-0">
                      <p className="text-[14px] font-bold text-navy">{doc.document_name}</p>
                      <p className="text-[12px] text-muted">{doc.original_name} · {doc.country} · {doc.study_level}</p>
                      <p className="mt-1 text-[12px] text-muted">Submitted {new Date(doc.created_at).toLocaleDateString()}</p>
                      {doc.reviewer_notes && <p className="mt-2 text-[13px] text-ink"><span className="font-bold">Reviewer notes:</span> {doc.reviewer_notes}</p>}
                    </div>
                    <div className="flex items-center gap-2">
                      <span className={cn("inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[12px] font-bold", STATUS_CLASS[doc.status] ?? "bg-mist text-navy")}>
                        {iconFor(doc.status)} {STATUS_LABEL[doc.status] ?? doc.status}
                      </span>
                      {/* The download URL comes from the API: only real web or
                          site-relative URLs are turned into a link. */}
                      {fileHref(doc) && (
                        <a href={fileHref(doc)} target="_blank" rel="noopener noreferrer" className="text-[12px] font-bold text-navy underline underline-offset-2">Open</a>
                      )}
                      <button type="button" onClick={() => remove(doc.id)} className="text-[12px] font-bold text-red-600 hover:underline">Delete</button>
                    </div>
                  </div>
                </li>
              ))}
            </ul>
          )}
          <div className="mt-8 flex justify-center">
            <Button to="/document-checklist" variant="outline">Back to checklist</Button>
          </div>
        </div>
      </section>
    </>
  );
}
