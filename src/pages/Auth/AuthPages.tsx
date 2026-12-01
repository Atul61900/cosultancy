import { useState, type FormEvent } from "react";
import { Link } from "react-router-dom";
import { AlertCircle, ArrowLeft, CheckCircle2, MailCheck } from "lucide-react";
import { AuthLayout } from "@/components/forms/AuthLayout";
import { LoginForm } from "@/components/forms/LoginForm";
import { RegisterForm } from "@/components/forms/RegisterForm";
import { Button } from "@/components/ui/Button";
import { PasswordField, TextField } from "@/components/ui/Field";
import { IMG } from "@/data/images";
import { useAuth } from "@/hooks/useAuth";
import { usePageTitle } from "@/hooks/usePageTitle";
import { ApiError, fieldError } from "@/utils/api";
import { isEmail } from "@/utils/validation";

export function LoginPage() {
  usePageTitle("Login");
  return (
    <AuthLayout image={IMG.loginSide} imageAlt="Historic library architecture at dusk" heading={<>Your Journey <span className="accent">Continues</span> Here.</>} text="Sign in to pick up where you left off, from consultation notes to application checklists.">
      <LoginForm />
    </AuthLayout>
  );
}

export function RegisterPage() {
  usePageTitle("Create Account");
  return (
    <AuthLayout image={IMG.registerSide} imageAlt="Gothic university chapel at dusk" heading={<>Begin Your <span className="accent">Global</span> Story.</>} text="Create a free account to save your preferences and stay connected with your counsellor.">
      <RegisterForm />
    </AuthLayout>
  );
}

export function ForgotPasswordPage() {
  usePageTitle("Reset Password");
  const { requestPasswordReset } = useAuth();
  const [email, setEmail] = useState("");
  const [error, setError] = useState("");
  const [sent, setSent] = useState(false);
  const [loading, setLoading] = useState(false);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    if (loading) return;

    if (!email.trim()) return setError("Please enter your email address.");
    if (!isEmail(email)) return setError("That doesn't look like a valid email address.");
    setError("");
    setLoading(true);
    try {
      await requestPasswordReset(email.trim());
      setSent(true);
    } catch (cause) {
      if (cause instanceof ApiError) {
        setError(fieldError(cause.errors, "email") || cause.message);
      } else {
        setError("Something went wrong. Please try again.");
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <section className="flex min-h-[calc(100vh-76px)] items-center justify-center bg-ivory px-5 py-16 xl:min-h-[calc(100vh-88px)]">
      <div className="w-full max-w-[460px] rounded-[18px] border border-line bg-white p-7 shadow-lift sm:p-10">
        {sent ? (
          <div className="text-center">
            <span className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mist text-navy"><MailCheck className="h-8 w-8" aria-hidden /></span>
            <h1 className="mt-6 text-2xl font-extrabold">Check your inbox</h1>
            <p className="mt-3 leading-relaxed text-muted">If an account exists for <strong className="text-navy">{email}</strong>, a password reset link has been sent. Check your inbox and spam folder.</p>
            <Button to="/login" full className="mt-7"><ArrowLeft className="h-4 w-4" aria-hidden /> Back to Login</Button>
          </div>
        ) : (
          <form onSubmit={submit} noValidate>
            <p className="eyebrow">Account recovery</p>
            <h1 className="mt-3 text-3xl font-extrabold">Forgot your password?</h1>
            <p className="mt-3 text-muted">Enter your email and we'll send instructions to reset it.</p>
            <TextField wrapperClassName="mt-8" label="Email Address" required type="email" autoComplete="email" placeholder="name@example.com" value={email} onChange={(e) => { setEmail(e.target.value); setError(""); }} error={error} />
            <Button type="submit" size="lg" full loading={loading} className="mt-6">Send Reset Link</Button>
            <Link to="/login" className="mt-6 flex items-center justify-center gap-2 text-sm font-bold text-navy hover:underline"><ArrowLeft className="h-4 w-4" aria-hidden /> Back to Login</Link>
          </form>
        )}
      </div>
    </section>
  );
}

/** Reset links use a hash URL so they work in both dev and single-file builds. */
function resetLinkParams() {
  const hashQuery = window.location.hash.includes("?") ? window.location.hash.split("?")[1] : "";
  const params = new URLSearchParams(window.location.search || hashQuery);

  return { token: params.get("token") || "", email: params.get("email") || "" };
}

export function ResetPasswordPage() {
  usePageTitle("Choose a New Password");
  const { resetPassword } = useAuth();
  const { token, email } = resetLinkParams();
  const [password, setPassword] = useState("");
  const [confirm, setConfirm] = useState("");
  const [error, setError] = useState("");
  const [done, setDone] = useState(false);
  const [loading, setLoading] = useState(false);

  const submit = async (e: FormEvent) => {
    e.preventDefault();
    if (loading) return;

    if (!token || !email) return setError("This reset link is incomplete. Please request a new one.");
    if (password.length < 8) return setError("Use at least 8 characters.");
    if (!/[A-Za-z]/.test(password) || !/\d/.test(password)) return setError("Include at least one letter and one number.");
    if (confirm !== password) return setError("Passwords don't match yet.");

    setError("");
    setLoading(true);
    try {
      await resetPassword({ token, email, password, password_confirmation: confirm });
      setDone(true);
    } catch (cause) {
      setError(cause instanceof ApiError ? cause.message : "Something went wrong. Please try again.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <AuthLayout image={IMG.loginSide} imageAlt="Historic library architecture at dusk" heading={<>A Fresh <span className="accent">Start</span> Awaits.</>} text="Choose a new password to keep your EDUCITY account secure.">
      {done ? (
        <div className="text-center">
          <span className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mist text-navy"><CheckCircle2 className="h-8 w-8" aria-hidden /></span>
          <h1 className="mt-6 text-2xl font-extrabold">Password updated</h1>
          <p className="mt-3 leading-relaxed text-muted">Your password has been reset. You can now sign in with your new password.</p>
          <Button to="/login" full className="mt-7">Continue to Login</Button>
        </div>
      ) : (
        <form onSubmit={submit} noValidate>
          <p className="eyebrow">Account recovery</p>
          <h1 className="mt-3 text-3xl font-extrabold sm:text-4xl">Choose a new password</h1>
          <p className="mt-3 text-muted">Resetting the password for <strong className="text-navy">{email || "your account"}</strong>.</p>

          {error && (
            <p role="alert" className="mt-6 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
              <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {error}
            </p>
          )}

          <div className="mt-8 space-y-5">
            <PasswordField label="New Password" required autoComplete="new-password" hint="8+ characters with a letter and a number" value={password} onChange={(e) => { setPassword(e.target.value); setError(""); }} />
            <PasswordField label="Confirm New Password" required autoComplete="new-password" value={confirm} onChange={(e) => { setConfirm(e.target.value); setError(""); }} />
          </div>

          <Button type="submit" size="lg" full loading={loading} className="mt-7">Reset Password</Button>
          <Link to="/login" className="mt-6 flex items-center justify-center gap-2 text-sm font-bold text-navy hover:underline"><ArrowLeft className="h-4 w-4" aria-hidden /> Back to Login</Link>
        </form>
      )}
    </AuthLayout>
  );
}
