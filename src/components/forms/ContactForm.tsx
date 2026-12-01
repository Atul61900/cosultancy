import { useRef, useState, type FormEvent } from "react";
import { AlertCircle, CheckCircle2 } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { TextAreaField, TextField } from "@/components/ui/Field";
import { focusFirstError, useFormState } from "@/hooks/useFormState";
import type { ContactPayload } from "@/types";
import { ApiError, apiFetch, fieldError } from "@/utils/api";
import { isEmail, isNepalPhone, type Errors } from "@/utils/validation";

const INITIAL = { name: "", email: "", phone: "", subject: "", message: "" };
type Values = typeof INITIAL;

export function ContactForm() {
  const { values: v, errors, set, setErrors, reset } = useFormState<Values>(INITIAL);
  const [loading, setLoading] = useState(false);
  const [sent, setSent] = useState(false);
  const [formError, setFormError] = useState("");
  const ref = useRef<HTMLFormElement>(null);

  const submit = async (ev: FormEvent) => {
    ev.preventDefault();
    if (loading) return;

    setFormError("");
    const e: Errors<Values> = {};
    if (!v.name.trim()) e.name = "Please enter your name.";
    if (!v.email.trim()) e.email = "Please enter your email address.";
    else if (!isEmail(v.email)) e.email = "That email doesn't look right. Try name@example.com.";
    if (v.phone.trim() && !isNepalPhone(v.phone)) e.phone = "Enter a valid Nepal number, e.g. 98XXXXXXXX.";
    if (!v.subject.trim()) e.subject = "Please add a subject.";
    if (v.message.trim().length < 10) e.message = "Please write a short message (at least 10 characters).";
    setErrors(e);
    if (Object.keys(e).length) return focusFirstError(ref);

    setLoading(true);
    try {
      const payload: ContactPayload = {
        name: v.name.trim(),
        email: v.email.trim(),
        phone: v.phone.trim(),
        subject: v.subject.trim(),
        message: v.message.trim(),
      };
      await apiFetch("/contact", { method: "POST", body: JSON.stringify(payload) });
      setSent(true);
      reset();
    } catch (error) {
      if (error instanceof ApiError) {
        const serverErrors: Errors<Values> = {
          name: fieldError(error.errors, "name"),
          email: fieldError(error.errors, "email"),
          phone: fieldError(error.errors, "phone"),
          subject: fieldError(error.errors, "subject"),
          message: fieldError(error.errors, "message"),
        };
        setErrors(serverErrors);
        if (Object.keys(serverErrors).length) {
          focusFirstError(ref);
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

  return (
    <form ref={ref} onSubmit={submit} noValidate className="rounded-[18px] border border-line bg-white p-6 shadow-card sm:p-9">
      <h2 className="text-2xl font-extrabold">Send us a message</h2>
      <p className="mt-1.5 text-sm text-muted">We'll aim to respond within one business day.</p>

      {sent && (
        <div role="status" className="mt-6 flex gap-3 rounded-[12px] border border-green-200 bg-green-50 p-4 text-sm text-green-900">
          <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-green-600" aria-hidden />
          <p><strong>Message sent successfully.</strong> Thank you for getting in touch. We have received your enquiry and will get back to you.</p>
        </div>
      )}

      {formError && (
        <p role="alert" className="mt-6 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
          <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {formError}
        </p>
      )}

      <div className="mt-7 grid gap-5 sm:grid-cols-2">
        <TextField label="Full Name" required autoComplete="name" value={v.name} onChange={(e) => set("name", e.target.value)} error={errors.name} />
        <TextField label="Email" required type="email" autoComplete="email" value={v.email} onChange={(e) => set("email", e.target.value)} error={errors.email} />
        <TextField label="Phone" type="tel" autoComplete="tel" placeholder="98XXXXXXXX (optional)" value={v.phone} onChange={(e) => set("phone", e.target.value)} error={errors.phone} />
        <TextField label="Subject" required value={v.subject} onChange={(e) => set("subject", e.target.value)} error={errors.subject} />
        <TextAreaField wrapperClassName="sm:col-span-2" label="Message" required rows={5} value={v.message} onChange={(e) => set("message", e.target.value)} error={errors.message} />
      </div>
      <Button type="submit" size="lg" arrow loading={loading} className="mt-7 w-full sm:w-auto">Send Message</Button>
    </form>
  );
}
