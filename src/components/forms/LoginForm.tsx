import { useRef, useState, type FormEvent } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { AlertCircle } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { CheckboxField, PasswordField, TextField } from "@/components/ui/Field";
import { useAuth } from "@/hooks/useAuth";
import { focusFirstError, useFormState } from "@/hooks/useFormState";
import type { LoginPayload } from "@/types";
import { ApiError, fieldError } from "@/utils/api";
import { isEmail, type Errors } from "@/utils/validation";
import { GoogleButton, OrDivider } from "./AuthLayout";

const INITIAL = { email: "", password: "", remember: false };
type Values = typeof INITIAL;

export function LoginForm() {
  const { login } = useAuth();
  const navigate = useNavigate();
  const location = useLocation();
  const { values: v, errors, set, setErrors } = useFormState<Values>(INITIAL);
  const [loading, setLoading] = useState(false);
  const [formError, setFormError] = useState("");
  const ref = useRef<HTMLFormElement>(null);
  const from = (location.state as { from?: string } | null)?.from || "/profile";

  const submit = async (ev: FormEvent) => {
    ev.preventDefault();
    if (loading) return;

    setFormError("");
    const e: Errors<Values> = {};
    if (!v.email.trim()) e.email = "Please enter the email address linked to your account.";
    else if (!isEmail(v.email)) e.email = "That doesn't look like a valid email address.";
    if (!v.password) e.password = "Please enter your password.";
    else if (v.password.length < 6) e.password = "Passwords are at least 6 characters long.";
    setErrors(e);
    if (Object.keys(e).length) return focusFirstError(ref);

    setLoading(true);
    try {
      const payload: LoginPayload = {
        email: v.email.trim(),
        password: v.password,
        remember: v.remember,
      };
      await login(payload);
      navigate(from, { replace: true });
    } catch (error) {
      if (error instanceof ApiError) {
        const serverErrors: Errors<Values> = {};
        const emailError = fieldError(error.errors, "email");
        const passwordError = fieldError(error.errors, "password");
        if (emailError) serverErrors.email = emailError;
        if (passwordError) serverErrors.password = passwordError;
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
      <p className="eyebrow">Welcome back</p>
      <h1 className="mt-3 text-3xl font-extrabold sm:text-4xl">Log in to your account</h1>
      <p className="mt-3 text-muted">Track your consultations and applications in one place.</p>

      {formError && (
        <p role="alert" className="mt-6 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
          <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {formError}
        </p>
      )}

      <div className="mt-8 space-y-5">
        <TextField label="Email Address" required type="email" autoComplete="email" placeholder="name@example.com" value={v.email} onChange={(e) => set("email", e.target.value)} error={errors.email} />
        <PasswordField label="Password" required autoComplete="current-password" placeholder="Enter your password" value={v.password} onChange={(e) => set("password", e.target.value)} error={errors.password} />
        <div className="flex items-center justify-between gap-4">
          <CheckboxField checked={v.remember} onChange={(c) => set("remember", c)}>Remember me</CheckboxField>
          <Link to="/forgot-password" className="text-sm font-semibold text-navy underline-offset-4 hover:underline">Forgot password?</Link>
        </div>
      </div>

      <Button type="submit" size="lg" full loading={loading} className="mt-7">Login</Button>
      <OrDivider />
      <GoogleButton />
      <p className="mt-8 text-center text-sm text-muted">New to EDUCITY? <Link to="/register" className="font-bold text-navy underline-offset-4 hover:underline">Create an account</Link></p>
    </form>
  );
}
