import { useCallback, useEffect, useState } from "react";
import { AlertCircle, CheckCircle2, ClipboardList, GraduationCap, RefreshCw } from "lucide-react";
import { BookingForm } from "@/components/forms/BookingForm";
import { Button } from "@/components/ui/Button";
import { useAuth } from "@/hooks/useAuth";
import type { BookingEligibility } from "@/types";
import { ApiError, apiFetch } from "@/utils/api";

const CARD = "rounded-[18px] border border-line bg-white p-6 shadow-lift sm:p-9";

/**
 * Requirement-form gate for consultation bookings.
 *
 * A logged-in student can only book once their academic requirement form has been
 * submitted with all required details, so counsellors always have the
 * information they need before the first session.
 */
export function BookingGate() {
  const { user } = useAuth();
  const [eligibility, setEligibility] = useState<BookingEligibility | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  const load = useCallback(() => {
    setLoading(true);
    setError("");

    apiFetch<BookingEligibility>("/me/booking-eligibility")
      .then((data) => setEligibility(data))
      .catch((reason: unknown) => {
        setEligibility(null);
        setError(reason instanceof ApiError ? reason.message : "Couldn't check whether your requirement form is complete.");
      })
      .finally(() => setLoading(false));
  }, []);

  useEffect(() => {
    load();
  }, [load]);

  if (loading) {
    return (
      <div className={CARD} aria-busy="true">
        <p className="text-sm font-semibold text-muted">Checking your requirement form…</p>
      </div>
    );
  }

  if (error || !eligibility) {
    return (
      <div className="rounded-[18px] border border-red-200 bg-red-50 p-6 shadow-lift sm:p-9">
        <p role="alert" className="flex items-center gap-2 text-sm font-semibold text-red-700">
          <AlertCircle className="h-4 w-4 shrink-0" aria-hidden /> {error || "Couldn't check whether your requirement form is complete."}
        </p>
        <Button variant="outline" size="sm" className="mt-4" onClick={load}>
          <RefreshCw className="h-4 w-4" aria-hidden /> Try again
        </Button>
      </div>
    );
  }

  if (eligibility.can_book) {
    return (
      <BookingForm
        defaults={{
          name: user?.name ?? "",
          email: user?.email ?? "",
          phone: user?.phone ?? "",
        }}
      />
    );
  }

  return (
    <div className={CARD}>
      <span className="flex h-12 w-12 items-center justify-center rounded-[12px] bg-navy text-gold">
        <ClipboardList className="h-6 w-6" aria-hidden />
      </span>
      <h2 className="mt-4 text-2xl font-extrabold">Complete your requirement form first</h2>
      <p className="mt-2 text-sm leading-relaxed text-muted">
        {eligibility.message ??
          "Tell us about your academic background, English test and study preferences. Booking unlocks as soon as your requirement form is submitted."}
      </p>

      {eligibility.missing.length > 0 && (
        <ul className="mt-5 space-y-2" aria-label="Required details still missing">
          {eligibility.missing.map((item) => (
            <li
              key={item.key}
              className="flex items-start gap-2 rounded-[10px] border border-line bg-ivory/60 px-4 py-2.5 text-[13px] font-semibold text-navy"
            >
              <GraduationCap className="mt-0.5 h-4 w-4 shrink-0 text-gold-dark" aria-hidden /> {item.label}
            </li>
          ))}
        </ul>
      )}

      <div className="mt-7 flex flex-col gap-3 sm:flex-row">
        <Button to="/academic-profile" size="lg">
          Fill the requirement form
        </Button>
        <Button variant="outline" size="lg" onClick={load}>
          <CheckCircle2 className="h-4 w-4" aria-hidden /> I've submitted it — check again
        </Button>
      </div>
      <p className="mt-4 text-[12px] text-muted">
        Consultations are scheduled only after your requirement form has been submitted.
      </p>
    </div>
  );
}
