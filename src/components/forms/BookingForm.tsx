import { useEffect, useRef, useState, type FormEvent } from "react";
import { Link } from "react-router-dom";
import { AlertCircle, CheckCircle2, MapPinned, Video } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { Modal } from "@/components/ui/Modal";
import { CheckboxField, RadioCards, SelectField, TextAreaField, TextField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { COURSES, LEVELS, SUBJECTS } from "@/data/courses";
import { mergeOptions, useApiData } from "@/hooks/useApiData";
import { focusFirstError, useFormState } from "@/hooks/useFormState";
import type { BookingPayload, Course, Destination } from "@/types";
import { ApiError, apiFetch, fieldError } from "@/utils/api";
import { cn } from "@/utils/cn";
import { isEmail, isNepalPhone, isPastDate, todayISO, type Errors } from "@/utils/validation";

const INITIAL = {
  name: "", email: "", phone: "", country: "", level: "", field: "",
  date: "", time: "", type: "In-person", message: "", consent: false,
};
type Values = typeof INITIAL;

export interface BookingFormProps {
  /** Contact details of the signed-in student, used as editable defaults. */
  defaults?: { name?: string; email?: string; phone?: string };
}

export function BookingForm({ defaults }: BookingFormProps) {
  const { values: v, errors, set, setErrors, reset } = useFormState<Values>({
    ...INITIAL,
    name: defaults?.name ?? "",
    email: defaults?.email ?? "",
    phone: defaults?.phone ?? "",
  });
  const [loading, setLoading] = useState(false);
  const [done, setDone] = useState(false);
  const [formError, setFormError] = useState("");
  const formRef = useRef<HTMLFormElement>(null);
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: courses } = useApiData<Course[]>("/courses", COURSES);
  const countries = mergeOptions(DESTINATIONS.map((d) => d.name), destinations.map((d) => d.name));
  const levels = mergeOptions(LEVELS, courses.map((c) => c.level));
  const fields = mergeOptions(SUBJECTS, courses.map((c) => c.subject));

  interface BookingSlot { time: string; available: boolean }
  const [slots, setSlots] = useState<BookingSlot[] | null>(null);
  const [slotsLoading, setSlotsLoading] = useState(false);
  const [slotsError, setSlotsError] = useState("");

  const loadSlots = (date: string) => {
    if (!date) { setSlots(null); setSlotsError(""); return; }
    setSlotsLoading(true);
    setSlotsError("");
    apiFetch<{ date: string; slots: BookingSlot[] }>(`/bookings/slots?date=${encodeURIComponent(date)}`)
      .then((data) => { setSlots(data.slots ?? []); })
      .catch(() => { setSlots(null); setSlotsError("Couldn't load available times. Please try again."); })
      .finally(() => { setSlotsLoading(false); });
  };

  useEffect(() => {
    loadSlots(v.date);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [v.date]);

  const validate = () => {
    const e: Errors<Values> = {};
    if (!v.name.trim() || v.name.trim().length < 2) e.name = "Please enter your full name.";
    if (!v.email.trim()) e.email = "Please enter your email address.";
    else if (!isEmail(v.email)) e.email = "That email doesn't look right. Try name@example.com.";
    if (!v.phone.trim()) e.phone = "Please enter your phone number.";
    else if (!isNepalPhone(v.phone)) e.phone = "Enter a valid Nepal number, e.g. 98XXXXXXXX or +977 98XXXXXXXX.";
    if (!v.country) e.country = "Choose the country you're interested in.";
    if (!v.level) e.level = "Choose your intended study level.";
    if (!v.field) e.field = "Choose a preferred study field.";
    if (!v.date) e.date = "Pick a preferred date.";
    else if (isPastDate(v.date)) e.date = "Please choose today or a future date.";
    if (!v.time) e.time = "Pick a preferred time.";
    if (!v.consent) e.consent = "Please accept the privacy terms to continue.";
    return e;
  };

  const submit = async (ev: FormEvent) => {
    ev.preventDefault();
    if (loading) return;

    setFormError("");
    const e = validate();
    setErrors(e);
    if (Object.keys(e).length) return focusFirstError(formRef);

    setLoading(true);
    try {
      const payload: BookingPayload = {
        full_name: v.name.trim(),
        email: v.email.trim(),
        phone: v.phone.trim(),
        interested_country: v.country,
        study_level: v.level,
        preferred_field: v.field,
        preferred_date: v.date,
        preferred_time: v.time,
        consultation_type: v.type,
        message: v.message.trim(),
      };

      await apiFetch("/bookings", { method: "POST", body: JSON.stringify(payload) });
      setDone(true);
    } catch (error) {
      if (error instanceof ApiError) {
        const serverErrors: Errors<Values> = {
          name: fieldError(error.errors, "full_name"),
          email: fieldError(error.errors, "email"),
          phone: fieldError(error.errors, "phone"),
          country: fieldError(error.errors, "interested_country"),
          level: fieldError(error.errors, "study_level"),
          field: fieldError(error.errors, "preferred_field"),
          date: fieldError(error.errors, "preferred_date"),
          time: fieldError(error.errors, "preferred_time"),
        };
        setErrors(serverErrors);
        if (serverErrors.time) loadSlots(v.date);
        if (Object.keys(serverErrors).length) {
          focusFirstError(formRef);
        } else {
          setFormError(error.message);
        }
      } else {
        setFormError("Something went wrong. Please try again.");
      }
    } finally {
      setLoading(false);
    }
  };

  const close = () => {
    setDone(false);
    setFormError("");
    reset();
  };

  return (
    <>
      <form ref={formRef} onSubmit={submit} noValidate className="rounded-[18px] border border-line bg-white p-6 shadow-lift sm:p-9">
        <h2 className="text-2xl font-extrabold">Request a consultation</h2>
        <p className="mt-1.5 text-sm text-muted">Fields marked * are required. It takes about two minutes.</p>

        {formError && (
          <p role="alert" className="mt-4 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
            <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {formError}
          </p>
        )}

        <div className="mt-8 grid gap-5 sm:grid-cols-2">
          <TextField wrapperClassName="sm:col-span-2" label="Full Name" required autoComplete="name" placeholder="e.g. Anisha Sharma" value={v.name} onChange={(e) => set("name", e.target.value)} error={errors.name} />
          <TextField label="Email Address" required type="email" autoComplete="email" placeholder="name@example.com" value={v.email} onChange={(e) => set("email", e.target.value)} error={errors.email} />
          <TextField label="Phone Number" required type="tel" autoComplete="tel" placeholder="98XXXXXXXX" value={v.phone} onChange={(e) => set("phone", e.target.value)} error={errors.phone} />
          <SelectField label="Interested Country" required options={countries} value={v.country} onChange={(e) => set("country", e.target.value)} error={errors.country} />
          <SelectField label="Interested Study Level" required options={levels} value={v.level} onChange={(e) => set("level", e.target.value)} error={errors.level} />
          <SelectField wrapperClassName="sm:col-span-2" label="Preferred Study Field" required options={fields} value={v.field} onChange={(e) => set("field", e.target.value)} error={errors.field} />
          <TextField label="Preferred Date" required type="date" min={todayISO()} value={v.date} onChange={(e) => { set("date", e.target.value); set("time", ""); }} error={errors.date} />
          <div className="sm:col-span-2">
            <p className="mb-2 text-[13px] font-bold text-navy">Preferred Time *</p>
            {!v.date && <p className="text-[13px] text-muted">Pick a preferred date to see available times.</p>}
            {v.date && slotsLoading && (
              <div className="flex flex-wrap gap-2" aria-busy="true">
                {Array.from({ length: 7 }).map((_, i) => (
                  <span key={i} className="h-10 w-20 animate-pulse rounded-[10px] bg-navy/5" />
                ))}
              </div>
            )}
            {v.date && slotsError && (
              <p role="alert" className="flex items-center gap-1.5 text-[13px] font-medium text-red-600">
                <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {slotsError}
                <button type="button" onClick={() => loadSlots(v.date)} className="ml-1 underline underline-offset-2">Retry</button>
              </p>
            )}
            {v.date && !slotsLoading && !slotsError && slots && slots.length === 0 && (
              <p className="text-[13px] text-muted">No available times on this date. Please choose another date.</p>
            )}
            {v.date && !slotsLoading && !slotsError && slots && slots.length > 0 && (
              <div className="grid grid-cols-2 gap-2 sm:grid-cols-4" role="radiogroup" aria-label="Preferred time">
                {slots.map((slot) => {
                  const selected = v.time === slot.time;
                  const disabled = !slot.available;
                  return (
                    <label
                      key={slot.time}
                      className={cn(
                        "flex cursor-pointer items-center justify-center rounded-[10px] border px-3 py-2.5 text-[13px] font-semibold transition-colors",
                        disabled
                          ? "cursor-not-allowed border-line bg-ivory text-muted/50 line-through"
                          : selected
                            ? "border-navy bg-navy text-white"
                            : "border-line bg-white text-navy hover:border-navy/40",
                      )}
                    >
                      <input
                        type="radio"
                        name="time"
                        value={slot.time}
                        checked={selected}
                        disabled={disabled}
                        onChange={() => set("time", slot.time)}
                        className="sr-only"
                      />
                      {slot.time}
                    </label>
                  );
                })}
              </div>
            )}
            {errors.time && <p className="mt-2 text-[13px] font-medium text-red-600">{errors.time}</p>}
          </div>
          <div className="sm:col-span-2">
            <RadioCards
              legend="Consultation Type"
              name="type"
              value={v.type}
              onChange={(t) => set("type", t)}
              options={[
                { value: "In-person", label: "In-person", icon: <MapPinned className="h-4 w-4" aria-hidden /> },
                { value: "Online", label: "Online", icon: <Video className="h-4 w-4" aria-hidden /> },
              ]}
            />
          </div>
          <TextAreaField wrapperClassName="sm:col-span-2" label="Additional Message" placeholder="Tell us a little about your goals or questions (optional)" value={v.message} onChange={(e) => set("message", e.target.value)} />
          <div className="sm:col-span-2">
            <CheckboxField checked={v.consent} onChange={(c) => set("consent", c)} error={errors.consent}>
              I agree to the <Link to="/privacy-policy" className="font-semibold text-navy underline underline-offset-2">Privacy Policy</Link> and consent to being contacted about my consultation request. *
            </CheckboxField>
          </div>
        </div>

        <Button type="submit" size="lg" full arrow loading={loading} className="mt-8">{loading ? "Submitting…" : "Request Consultation"}</Button>
        <p className="mt-4 text-center text-xs text-muted">Your request will be reviewed by our team; a counsellor will confirm the appointment details.</p>
      </form>

      <Modal open={done} onClose={close} title="Consultation request submitted">
        <div className="text-center">
          <span className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mist text-navy"><CheckCircle2 className="h-8 w-8" aria-hidden /></span>
          <h2 className="mt-6 text-2xl font-extrabold">Consultation request submitted successfully</h2>
          <p className="mt-3 leading-relaxed text-muted">Thank you{v.name ? `, ${v.name.split(" ")[0]}` : ""}. Your request has been recorded. A counsellor will contact you to arrange a suitable time.</p>
          <dl className="mt-6 divide-y divide-line rounded-[12px] border border-line text-left text-sm">
            {[["Destination", v.country], ["Preferred date", v.date], ["Preferred time", v.time], ["Type", v.type]].map(([k, val]) => (
              <div key={k} className="flex justify-between gap-4 px-4 py-3"><dt className="text-muted">{k}</dt><dd className="font-bold text-navy">{val}</dd></div>
            ))}
          </dl>
          <p className="mt-4 text-xs text-muted">Your preferred date and time are a request; the appointment is confirmed only after our counsellor contacts you.</p>
          <div className="mt-7 flex flex-col gap-3 sm:flex-row">
            <Button to="/" variant="outline" full>Back to Home</Button>
            <Button full onClick={close}>Done</Button>
          </div>
        </div>
      </Modal>
    </>
  );
}
