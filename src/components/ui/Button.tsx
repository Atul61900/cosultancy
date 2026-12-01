import type { ButtonHTMLAttributes, ReactNode } from "react";
import { Link } from "react-router-dom";
import { ArrowRight, Loader2 } from "lucide-react";
import { cn } from "@/utils/cn";

type Variant = "primary" | "gold" | "outline" | "outlineLight" | "light" | "ghost";
type Size = "md" | "lg" | "sm";

interface ButtonProps extends Omit<ButtonHTMLAttributes<HTMLButtonElement>, "className"> {
  variant?: Variant;
  size?: Size;
  to?: string;
  href?: string;
  arrow?: boolean;
  loading?: boolean;
  full?: boolean;
  className?: string;
  children: ReactNode;
}

const variants: Record<Variant, string> = {
  primary: "bg-navy text-white hover:bg-navy-deep shadow-[0_8px_20px_-10px_rgba(16,36,58,0.6)] hover:shadow-[0_14px_26px_-12px_rgba(16,36,58,0.7)]",
  gold: "bg-gold text-navy-deep hover:bg-[#d2b47f] shadow-[0_8px_20px_-10px_rgba(197,164,109,0.8)]",
  outline: "border border-navy/25 text-navy hover:border-navy hover:bg-navy hover:text-white",
  outlineLight: "border border-white/40 text-white hover:bg-white hover:text-navy",
  light: "bg-white text-navy hover:bg-ivory",
  ghost: "text-navy hover:bg-navy/5",
};
const sizes: Record<Size, string> = {
  sm: "h-10 px-4 text-sm",
  md: "h-12 px-6 text-[15px]",
  lg: "h-14 px-8 text-base",
};

export function Button({ variant = "primary", size = "md", to, href, arrow, loading, full, className, children, ...rest }: ButtonProps) {
  const cls = cn(
    "group inline-flex items-center justify-center gap-2 rounded-[10px] font-semibold tracking-[0.005em] whitespace-nowrap",
    "transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 disabled:pointer-events-none disabled:opacity-60",
    variants[variant],
    sizes[size],
    full && "w-full",
    className,
  );
  const inner = (
    <>
      {children}
      {loading ? (
        <Loader2 className="h-4 w-4 animate-spin" aria-hidden />
      ) : (
        arrow && <ArrowRight className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden />
      )}
    </>
  );
  if (to) {
    return (
      <Link to={to} className={cls}>
        {inner}
      </Link>
    );
  }
  if (href) {
    return (
      <a href={href} className={cls}>
        {inner}
      </a>
    );
  }
  return (
    <button className={cls} disabled={loading || rest.disabled} {...rest}>
      {inner}
    </button>
  );
}
