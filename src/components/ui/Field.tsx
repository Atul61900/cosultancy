import { forwardRef, useId, useState, type InputHTMLAttributes, type ReactNode, type SelectHTMLAttributes, type TextareaHTMLAttributes } from "react";
import { AlertCircle, Check, ChevronDown, Eye, EyeOff } from "lucide-react";
import { cn } from "@/utils/cn";

const control =
  "w-full rounded-[10px] border bg-white px-4 text-[15px] text-ink placeholder:text-muted/70 transition-all duration-200 focus:outline-none focus:ring-4";
const ok = "border-line focus:border-navy focus:ring-navy/10";
const bad = "border-red-400 focus:border-red-500 focus:ring-red-500/10";

interface WrapProps {
  label: string;
  error?: string;
  hint?: string;
  required?: boolean;
  id: string;
  children: ReactNode;
  className?: string;
}

function FieldWrap({ label, error, hint, required, id, children, className }: WrapProps) {
  return (
    <div className={className}>
      <label htmlFor={id} className="mb-2 block text-sm font-semibold text-navy">
        {label}
        {required && <span className="ml-0.5 text-gold-dark" aria-hidden> *</span>}
      </label>
      {children}
      {hint && !error && <p className="mt-1.5 text-xs text-muted">{hint}</p>}
      {error && (
        <p id={`${id}-err`} role="alert" className="mt-1.5 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
          <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden /> {error}
        </p>
      )}
    </div>
  );
}

interface BaseExtra {
  label: string;
  error?: string;
  hint?: string;
  wrapperClassName?: string;
}

export const TextField = forwardRef<HTMLInputElement, BaseExtra & InputHTMLAttributes<HTMLInputElement>>(function TextField(
  { label, error, hint, wrapperClassName, className, required, ...props },
  ref,
) {
  const id = useId();
  return (
    <FieldWrap id={id} label={label} error={error} hint={hint} required={required} className={wrapperClassName}>
      <input
        ref={ref}
        id={id}
        required={false}
        aria-required={required}
        aria-invalid={!!error}
        aria-describedby={error ? `${id}-err` : undefined}
        className={cn(control, "h-12", error ? bad : ok, className)}
        {...props}
      />
    </FieldWrap>
  );
});

export function PasswordField({ label, error, hint, wrapperClassName, required, ...props }: BaseExtra & InputHTMLAttributes<HTMLInputElement>) {
  const id = useId();
  const [show, setShow] = useState(false);
  return (
    <FieldWrap id={id} label={label} error={error} hint={hint} required={required} className={wrapperClassName}>
      <div className="relative">
        <input
          id={id}
          type={show ? "text" : "password"}
          aria-required={required}
          aria-invalid={!!error}
          aria-describedby={error ? `${id}-err` : undefined}
          className={cn(control, "h-12 pr-12", error ? bad : ok)}
          {...props}
        />
        <button
          type="button"
          onClick={() => setShow((s) => !s)}
          aria-label={show ? "Hide password" : "Show password"}
          className="absolute right-1.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-muted hover:bg-ivory hover:text-navy"
        >
          {show ? <EyeOff className="h-[18px] w-[18px]" /> : <Eye className="h-[18px] w-[18px]" />}
        </button>
      </div>
    </FieldWrap>
  );
}

export function SelectField({
  label,
  error,
  hint,
  wrapperClassName,
  required,
  options,
  placeholder = "Select an option",
  ...props
}: BaseExtra & SelectHTMLAttributes<HTMLSelectElement> & { options: readonly string[]; placeholder?: string }) {
  const id = useId();
  return (
    <FieldWrap id={id} label={label} error={error} hint={hint} required={required} className={wrapperClassName}>
      <div className="relative">
        <select
          id={id}
          aria-required={required}
          aria-invalid={!!error}
          aria-describedby={error ? `${id}-err` : undefined}
          className={cn(control, "h-12 appearance-none pr-10", error ? bad : ok, !props.value && "text-muted/80")}
          {...props}
        >
          <option value="">{placeholder}</option>
          {options.map((o) => (
            <option key={o} value={o}>
              {o}
            </option>
          ))}
        </select>
        <ChevronDown className="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" aria-hidden />
      </div>
    </FieldWrap>
  );
}

export function TextAreaField({ label, error, hint, wrapperClassName, required, ...props }: BaseExtra & TextareaHTMLAttributes<HTMLTextAreaElement>) {
  const id = useId();
  return (
    <FieldWrap id={id} label={label} error={error} hint={hint} required={required} className={wrapperClassName}>
      <textarea
        id={id}
        rows={4}
        aria-required={required}
        aria-invalid={!!error}
        aria-describedby={error ? `${id}-err` : undefined}
        className={cn(control, "resize-y py-3 leading-relaxed", error ? bad : ok)}
        {...props}
      />
    </FieldWrap>
  );
}

export function CheckboxField({
  children,
  error,
  checked,
  onChange,
  name,
}: {
  children: ReactNode;
  error?: string;
  checked: boolean;
  onChange: (v: boolean) => void;
  name?: string;
}) {
  const id = useId();
  return (
    <div>
      <label htmlFor={id} className="flex cursor-pointer items-start gap-3 text-sm leading-relaxed text-muted">
        <input id={id} name={name} type="checkbox" checked={checked} onChange={(e) => onChange(e.target.checked)} className="peer sr-only" aria-invalid={!!error} />
        <span
          className={cn(
            "mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-[5px] border bg-white text-white transition-all peer-focus-visible:ring-4 peer-focus-visible:ring-gold/30",
            checked ? "border-navy bg-navy" : error ? "border-red-400" : "border-navy/30",
          )}
        >
          {checked && <Check className="h-3.5 w-3.5" strokeWidth={3} aria-hidden />}
        </span>
        <span>{children}</span>
      </label>
      {error && (
        <p role="alert" className="mt-1.5 flex items-center gap-1.5 text-[13px] font-medium text-red-600">
          <AlertCircle className="h-3.5 w-3.5" aria-hidden /> {error}
        </p>
      )}
    </div>
  );
}

export function RadioCards({
  legend,
  name,
  value,
  onChange,
  options,
}: {
  legend: string;
  name: string;
  value: string;
  onChange: (v: string) => void;
  options: { value: string; label: string; icon: ReactNode }[];
}) {
  return (
    <fieldset>
      <legend className="mb-2 text-sm font-semibold text-navy">{legend}</legend>
      <div className="grid grid-cols-2 gap-3">
        {options.map((o) => {
          const active = value === o.value;
          return (
            <label
              key={o.value}
              className={cn(
                "flex h-12 cursor-pointer items-center justify-center gap-2 rounded-[10px] border text-[15px] font-semibold transition-all focus-within:ring-4 focus-within:ring-gold/30",
                active ? "border-navy bg-navy text-white" : "border-line bg-white text-navy hover:border-navy/40",
              )}
            >
              <input type="radio" name={name} value={o.value} checked={active} onChange={() => onChange(o.value)} className="sr-only" />
              {o.icon}
              {o.label}
            </label>
          );
        })}
      </div>
    </fieldset>
  );
}
