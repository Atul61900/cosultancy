import { Search, X } from "lucide-react";
import { cn } from "@/utils/cn";

interface Props {
  value: string;
  onChange: (v: string) => void;
  placeholder: string;
  label: string;
  className?: string;
}

export function SearchInput({ value, onChange, placeholder, label, className }: Props) {
  return (
    <div className={cn("relative", className)} role="search">
      <label htmlFor="search-input" className="sr-only">{label}</label>
      <Search className="pointer-events-none absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" aria-hidden />
      <input
        id="search-input"
        type="search"
        value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        className="h-14 w-full rounded-[12px] border border-transparent bg-white pl-14 pr-12 text-base text-ink shadow-lift placeholder:text-muted/80 focus:border-gold focus:outline-none focus:ring-4 focus:ring-gold/25 [&::-webkit-search-cancel-button]:hidden"
      />
      {value && (
        <button type="button" onClick={() => onChange("")} aria-label="Clear search" className="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full text-muted hover:bg-ivory hover:text-navy">
          <X className="h-4 w-4" />
        </button>
      )}
    </div>
  );
}
