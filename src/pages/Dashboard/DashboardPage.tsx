import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { AlertCircle, Bell, Clock, FileText, GraduationCap, Heart } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { cn } from "@/utils/cn";
import { UNIVERSITIES } from "@/data/universities";
import { useApiData } from "@/hooks/useApiData";
import { useShortlist } from "@/hooks/useShortlist";
import { apiFetch } from "@/utils/api";
import type { AcademicProfileResponse, University } from "@/types";

interface Booking { id: number; full_name: string; preferred_date: string; preferred_time: string; consultation_type: string; status: string }
interface Application { id: number; course_slug?: string | null; university_slug?: string | null; destination_slug?: string | null; status: string; created_at: string }
interface DocSubmission { id: number; document_name: string; status: string; created_at: string }
interface Notification { id: string; type: string; title: string; message: string; created_at: string }

export function DashboardPage() {
  const { list: shortlistSlugs } = useShortlist();
  const { data: universities } = useApiData<University[]>("/universities", UNIVERSITIES);

  const [bookings, setBookings] = useState<Booking[]>([]);
  const [applications, setApplications] = useState<Application[]>([]);
  const [documents, setDocuments] = useState<DocSubmission[]>([]);
  const [notifications, setNotifications] = useState<Notification[]>([]);
  const [academic, setAcademic] = useState<AcademicProfileResponse | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let cancelled = false;
    Promise.allSettled([
      apiFetch<Booking[]>("/me/bookings"),
      apiFetch<Application[]>("/me/applications"),
      apiFetch<DocSubmission[]>("/me/documents"),
      apiFetch<Notification[]>("/me/notifications"),
      apiFetch<AcademicProfileResponse>("/me/academic-profile"),
    ]).then(([b, a, d, n, p]) => {
      if (cancelled) return;
      if (b.status === "fulfilled") setBookings(Array.isArray(b.value) ? b.value : []);
      if (a.status === "fulfilled") setApplications(Array.isArray(a.value) ? a.value : []);
      if (d.status === "fulfilled") setDocuments(Array.isArray(d.value) ? d.value : []);
      if (n.status === "fulfilled") setNotifications(Array.isArray(n.value) ? n.value : []);
      if (p.status === "fulfilled") setAcademic(p.value);
      setLoading(false);
    }).catch(() => { if (!cancelled) { setError("Couldn't load your dashboard."); setLoading(false); } });
    return () => { cancelled = true; };
  }, []);

  const shortlisted = universities.filter((u) => shortlistSlugs.includes(u.slug));
  const upcoming = bookings.filter((b) => b.status === "pending" || b.status === "confirmed").sort((a, b) => a.preferred_date.localeCompare(b.preferred_date));

  const academicCompletion = academic?.completion.percentage ?? 0;
  const academicMissing = academic?.completion.missing ?? [];
  const academicStatus = academic?.profile?.status ?? null;
  const academicStatusLabel =
    academicStatus === "reviewed" ? "Reviewed" : academicStatus === "under_review" ? "Under review" : academicStatus === "pending_review" ? "Pending review" : "Not started";
  const academicStatusClass =
    academicStatus === "reviewed" ? "bg-green-50 text-green-700" : academicStatus === "under_review" ? "bg-amber-50 text-amber-700" : "bg-mist text-navy";

  const statusClass = (s: string) => {
    if (s === "accepted" || s === "approved" || s === "confirmed" || s === "completed") return "bg-green-50 text-green-700";
    if (s === "rejected") return "bg-red-50 text-red-600";
    if (s === "under_review" || s === "needs_revision") return "bg-amber-50 text-amber-700";
    return "bg-mist text-navy";
  };

  return (
    <>
      <PageHeader eyebrow="Student Dashboard" title="Your study journey" description="Track your consultations, applications, documents and shortlisted universities in one place." />
      <section className="section-y">
        <div className="container-x">
          {loading ? (
            <p className="text-sm text-muted">Loading your dashboard…</p>
          ) : error ? (
            <p role="alert" className="flex items-center gap-1.5 text-[13px] font-medium text-red-600"><AlertCircle className="h-3.5 w-3.5" aria-hidden /> {error}</p>
          ) : (
            <div className="grid gap-6 lg:grid-cols-2">
              {/* Notifications */}
              <Reveal className="lg:col-span-2">
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex items-center gap-2">
                    <Bell className="h-5 w-5 text-gold-dark" aria-hidden />
                    <h2 className="text-lg font-extrabold text-navy">Notifications</h2>
                  </div>
                  {notifications.length === 0 ? (
                    <p className="mt-3 text-[13px] text-muted">No new updates. We'll notify you when a status changes.</p>
                  ) : (
                    <ul className="mt-3 space-y-2">
                      {notifications.map((n) => (
                        <li key={n.id} className="rounded-[10px] border border-line bg-ivory/60 px-4 py-3">
                          <p className="text-[13px] font-bold text-navy">{n.title}</p>
                          <p className="text-[12px] text-muted">{n.message}</p>
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </Reveal>

              {/* Academic profile */}
              <Reveal className="lg:col-span-2">
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex flex-wrap items-start justify-between gap-3">
                    <div className="flex items-center gap-2">
                      <GraduationCap className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Academic profile</h2>
                    </div>
                    <Button to="/academic-profile" variant="outline" size="sm">
                      {academic?.profile ? "View / edit" : "Get started"}
                    </Button>
                  </div>

                  <div className="mt-4 grid gap-5 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center">
                    <div>
                      <div className="flex items-center justify-between text-[12px] font-bold text-navy">
                        <span>Profile completion</span>
                        <span>{academicCompletion}%</span>
                      </div>
                      <div className="mt-2 h-2 w-full overflow-hidden rounded-full bg-mist" role="progressbar" aria-valuenow={academicCompletion} aria-valuemin={0} aria-valuemax={100} aria-label="Academic profile completion">
                        <div className="h-full rounded-full bg-navy transition-[width] duration-500" style={{ width: `${academicCompletion}%` }} />
                      </div>
                      <p className="mt-2 text-[12px] text-muted">
                        {academicMissing.length === 0
                          ? "All tracked academic details are complete."
                          : `${academicMissing.length} item${academicMissing.length === 1 ? "" : "s"} still to add — you can save and continue later.`}
                      </p>
                      {academicMissing.length > 0 && (
                        <p className="mt-1 text-[11.5px] text-muted">
                          Next: {academicMissing.slice(0, 3).map((item) => item.label).join(", ")}
                          {academicMissing.length > 3 ? "…" : ""}
                        </p>
                      )}
                    </div>
                    <span className={cn("w-fit rounded-full px-3 py-1 text-[11px] font-bold", academicStatusClass)}>{academicStatusLabel}</span>
                  </div>
                </div>
              </Reveal>

              {/* Upcoming consultations */}
              <Reveal>
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Clock className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Upcoming consultations</h2>
                    </div>
                    <Button to="/book-consultation" variant="outline" size="sm">Book</Button>
                  </div>
                  {upcoming.length === 0 ? (
                    <p className="mt-3 text-[13px] text-muted">No upcoming consultations. <Link to="/book-consultation" className="font-bold text-navy underline underline-offset-2">Book one</Link>.</p>
                  ) : (
                    <ul className="mt-3 space-y-2">
                      {upcoming.map((b) => (
                        <li key={b.id} className="flex items-center justify-between rounded-[10px] border border-line px-4 py-3">
                          <div>
                            <p className="text-[13px] font-bold text-navy">{b.preferred_date} · {b.preferred_time}</p>
                            <p className="text-[12px] text-muted">{b.consultation_type} · {b.status}</p>
                          </div>
                          <span className={cn("rounded-full px-2.5 py-1 text-[11px] font-bold", statusClass(b.status))}>{b.status}</span>
                        </li>
                      ))}
                    </ul>
                  )}
                  <Link to="/bookings" className="mt-3 inline-block text-[12px] font-bold text-navy underline underline-offset-2">View all bookings</Link>
                </div>
              </Reveal>

              {/* Applications */}
              <Reveal>
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <GraduationCap className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Applications</h2>
                    </div>
                    <Button to="/apply" variant="outline" size="sm">Apply</Button>
                  </div>
                  {applications.length === 0 ? (
                    <p className="mt-3 text-[13px] text-muted">No applications yet. <Link to="/apply" className="font-bold text-navy underline underline-offset-2">Submit one</Link>.</p>
                  ) : (
                    <ul className="mt-3 space-y-2">
                      {applications.map((a) => (
                        <li key={a.id} className="flex items-center justify-between rounded-[10px] border border-line px-4 py-3">
                          <div className="min-w-0">
                            <p className="truncate text-[13px] font-bold text-navy">{a.course_slug || a.university_slug || "Application"}</p>
                            <p className="text-[12px] text-muted">{new Date(a.created_at).toLocaleDateString()}</p>
                          </div>
                          <span className={cn("rounded-full px-2.5 py-1 text-[11px] font-bold", statusClass(a.status))}>{a.status.replace("_", " ")}</span>
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </Reveal>

              {/* Documents */}
              <Reveal>
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <FileText className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Document reviews</h2>
                    </div>
                    <Button to="/document-checklist" variant="outline" size="sm">Checklist</Button>
                  </div>
                  {documents.length === 0 ? (
                    <p className="mt-3 text-[13px] text-muted">No documents submitted. <Link to="/document-checklist" className="font-bold text-navy underline underline-offset-2">Upload from checklist</Link>.</p>
                  ) : (
                    <ul className="mt-3 space-y-2">
                      {documents.map((d) => (
                        <li key={d.id} className="flex items-center justify-between rounded-[10px] border border-line px-4 py-3">
                          <div className="min-w-0">
                            <p className="truncate text-[13px] font-bold text-navy">{d.document_name}</p>
                            <p className="text-[12px] text-muted">{new Date(d.created_at).toLocaleDateString()}</p>
                          </div>
                          <span className={cn("rounded-full px-2.5 py-1 text-[11px] font-bold", statusClass(d.status))}>{d.status.replace("_", " ")}</span>
                        </li>
                      ))}
                    </ul>
                  )}
                  <Link to="/my-documents" className="mt-3 inline-block text-[12px] font-bold text-navy underline underline-offset-2">View all documents</Link>
                </div>
              </Reveal>

              {/* Shortlist */}
              <Reveal>
                <div className="rounded-[14px] border border-line bg-white p-6 shadow-soft">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <Heart className="h-5 w-5 text-gold-dark" aria-hidden />
                      <h2 className="text-lg font-extrabold text-navy">Shortlisted universities</h2>
                    </div>
                    <Button to="/shortlist" variant="outline" size="sm">View all</Button>
                  </div>
                  {shortlisted.length === 0 ? (
                    <p className="mt-3 text-[13px] text-muted">No saved universities. <Link to="/universities" className="font-bold text-navy underline underline-offset-2">Browse universities</Link>.</p>
                  ) : (
                    <ul className="mt-3 space-y-2">
                      {shortlisted.map((u) => (
                        <li key={u.slug} className="flex items-center justify-between rounded-[10px] border border-line px-4 py-3">
                          <div className="min-w-0">
                            <p className="truncate text-[13px] font-bold text-navy">{u.name}</p>
                            <p className="text-[12px] text-muted">{u.city}, {u.country}</p>
                          </div>
                          <Link to={`/universities/${u.slug}`} className="text-[12px] font-bold text-navy underline underline-offset-2">View</Link>
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </Reveal>

              {/* Quick links */}
              <Reveal className="lg:col-span-2">
                <div className="rounded-[14px] border border-line bg-ivory/60 p-6">
                  <p className="text-sm font-extrabold text-navy">Quick actions</p>
                  <div className="mt-3 flex flex-wrap gap-2">
                    <Button to="/apply" size="sm">Submit application</Button>
                    <Button to="/document-checklist" variant="outline" size="sm">Document checklist</Button>
                    <Button to="/study-destination-finder" variant="outline" size="sm">Destination finder</Button>
                    <Button to="/study-cost-calculator" variant="outline" size="sm">Cost calculator</Button>
                    <Button to="/scholarship-finder" variant="outline" size="sm">Scholarship finder</Button>
                  </div>
                </div>
              </Reveal>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
