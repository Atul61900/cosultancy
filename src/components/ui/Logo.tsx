import { Link } from "react-router-dom";
import { cn } from "@/utils/cn";
import { useSite } from "@/hooks/useSite";
import educityLogo from "@/assets/educity-logo.png";

interface LogoProps {
  light?: boolean;
  compact?: boolean;
  className?: string;
}

/** Legacy mark kept for any existing import that needs a compact icon. */
export function LogoMark({ light, className }: { light?: boolean; className?: string }) {
  return (
    <svg viewBox="0 0 40 40" className={cn("h-10 w-10", className)} aria-hidden>
      <rect width="40" height="40" rx="10" fill={light ? "#F8F7F3" : "#10243A"} />
      <path d="M10.5 12.5 20 28.5l9.5-16" fill="none" stroke={light ? "#10243A" : "#fff"} strokeWidth="3.2" strokeLinecap="round" strokeLinejoin="round" />
      <path d="M13 32h14" stroke="#C5A46D" strokeWidth="2" strokeLinecap="round" />
      <circle cx="20" cy="9" r="1.8" fill="#C5A46D" />
    </svg>
  );
}

export function Logo({ light, compact, className }: LogoProps) {
  const { name, tagline } = useSite();

  return (
    <Link to="/" aria-label={`${name} home`} className={cn("group inline-flex shrink-0 items-center", className)}>
      <span className={cn("inline-flex items-center", light && "rounded-[6px] bg-white p-1.5 shadow-soft")}>
        <img
          src={educityLogo}
          alt={`${name} — ${tagline}`}
          className={cn(
            "w-auto object-contain transition-transform duration-300 group-hover:-translate-y-0.5",
            // Intermediary size: noticeably larger than the smallest setting but
            // still comfortable inside the 76/88px header.
            compact ? "h-9" : "h-10 sm:h-11",
          )}
        />
      </span>
    </Link>
  );
}
