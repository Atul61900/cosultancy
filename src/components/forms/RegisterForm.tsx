import { useRef, useState, type FormEvent } from "react";
import { Link, useNavigate } from "react-router-dom";
import { AlertCircle } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { CheckboxField, PasswordField, SelectField, TextField } from "@/components/ui/Field";
import { DESTINATIONS } from "@/data/destinations";
import { mergeOptions, useApiData } from "@/hooks/useApiData";
import { useAuth } from "@/hooks/useAuth";
import { focusFirstError, useFormState } from "@/hooks/useFormState";
import type { Destination, RegisterPayload } from "@/types";
import { ApiError, fieldError } from "@/utils/api";
import { isEmail, isNepalPhone, type Errors } from "@/utils/validation";
import { GoogleButton, OrDivider } from "./AuthLayout";

const INITIAL = { name: "", email: "", phone: "", password: "", confirm: "", country: "", agree: false };
type Values = typeof INITIAL;

export function RegisterForm() {
  const { register } = useAuth();
  const navigate = useNavigate();
  const { values: v, errors, set, setErrors } = useFormState<Values>(INITIAL);
  const [loading, setLoading] = useState(false);
  const [formError, setFormError] = useState("");
  const ref = useRef<HTMLFormElement>(null);
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const countries = mergeOptions(DESTINATIONS.map((d) => d.name), destinations.map((d) => d.name));

  const submit = async (ev: FormEvent) => {
    ev.preventDefault();
    if (loading) return;

    setFormError("");
    const e: Errors<Values> = {};
    if (v.name.trim().length < 2) e.name = "Please enter your full name.";
    if (!v.email.trim()) e.email = "Please enter your email address.";
    else if (!isEmail(v.email)) e.email = "That doesn't look like a valid email address.";
    if (!v.phone.trim()) e.phone = "Please enter your phone number.";
    else if (!isNepalPhone(v.phone)) e.phone = "Enter a valid Nepal number, e.g. 98XXXXXXXX.";
    if (v.password.length < 8) e.password = "Use at least 8 characters.";
    else if (!/[A-Za-z]/.test(v.password) || !/\d/.test(v.password)) e.password = "Include at least one letter and one number.";
    if (!v.confirm) e.confirm = "Please confirm your password.";
    else if (v.confirm !== v.password) e.confirm = "Passwords don't match yet.";
    if (!v.country) e.country = "Choose a country of interest.";
    if (!v.agree) e.agree = "Please agree to the Terms to create your account.";
    setErrors(e);
    if (Object.keys(e).length) return focusFirstError(ref);

    setLoading(true);
    try {
      const payload: RegisterPayload = {
        name: v.name.trim(),
        email: v.email.trim(),
        phone: v.phone.trim(),
        password: v.password,
        confirm: v.confirm,
        interested_country: v.country,
      };
      await register(payload);
      navigate("/profile", { replace: true });
    } catch (error) {
      if (error instanceof ApiError) {
        const serverErrors: Errors<Values> = {};
        const mapped: [keyof Values, string][] = [
          ["name", fieldError(error.errors, "name") || ""],
          ["email", fieldError(error.errors, "email") || ""],
          ["phone", fieldError(error.errors, "phone") || ""],
          ["password", fieldError(error.errors, "password") || ""],
          ["confirm", fieldError(error.errors, "confirm") || ""],
          ["country", fieldError(error.errors, "interested_country") || ""],
        ];
        for (const [key, message] of mapped) {
          if (message) serverErrors[key] = message;
        }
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
    <form ref={ref} onSubmit={submit} noValidate>
      <p className="eyebrow">Get started</p>
      <h1 className="mt-3 text-3xl font-extrabold sm:text-4xl">Create your account</h1>
      <p className="mt-3 text-muted">Save your preferences and follow your journey with us.</p>

      {formError && (
        <p role="alert" className="mt-6 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
          <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {formError}
        </p>
      )}

      <div className="mt-8 grid gap-5 sm:grid-cols-2">
        <TextField wrapperClassName="sm:col-span-2" label="Full Name" required autoComplete="name" value={v.name} onChange={(e) => set("name", e.target.value)} error={errors.name} />
        <TextField label="Email" required type="email" autoComplete="email" placeholder="name@example.com" value={v.email} onChange={(e) => set("email", e.target.value)} error={errors.email} />
        <TextField label="Phone Number" required type="tel" autoComplete="tel" placeholder="98XXXXXXXX" value={v.phone} onChange={(e) => set("phone", e.target.value)} error={errors.phone} />
        <PasswordField label="Password" required autoComplete="new-password" hint="8+ characters with a letter and a number" value={v.password} onChange={(e) => set("password", e.target.value)} error={errors.password} />
        <PasswordField label="Confirm Password" required autoComplete="new-password" value={v.confirm} onChange={(e) => set("confirm", e.target.value)} error={errors.confirm} />
        <SelectField wrapperClassName="sm:col-span-2" label="Country of Interest" required options={countries} value={v.country} onChange={(e) => set("country", e.target.value)} error={errors.country} />
        <div className="sm:col-span-2">
          <CheckboxField checked={v.agree} onChange={(c) => set("agree", c)} error={errors.agree}>
            I agree to the <Link to="/terms-and-conditions" className="font-semibold text-navy underline underline-offset-2">Terms &amp; Conditions</Link> and <Link to="/privacy-policy" className="font-semibold text-navy underline underline-offset-2">Privacy Policy</Link>.
          </CheckboxField>
        </div>
      </div>

      <Button type="submit" size="lg" full loading={loading} className="mt-7">Create Account</Button>
      <OrDivider />
      <GoogleButton label="Sign up with Google" />
      <p className="mt-8 text-center text-sm text-muted">Already have an account? <Link to="/login" className="font-bold text-navy underline-offset-4 hover:underline">Login</Link></p>
    </form>
  );
}
