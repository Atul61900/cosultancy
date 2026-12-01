import type { CountryCode } from "@/types";
import { cn } from "@/utils/cn";
import au from "@/assets/flags/au.svg";
import gb from "@/assets/flags/gb.svg";
import us from "@/assets/flags/us.svg";
import ca from "@/assets/flags/ca.svg";
import nz from "@/assets/flags/nz.svg";
import jp from "@/assets/flags/jp.svg";
import kr from "@/assets/flags/kr.svg";
import de from "@/assets/flags/de.svg";
import np from "@/assets/flags/np.svg";

const FLAGS: Record<CountryCode, string> = { au, gb, us, ca, nz, jp, kr, de, np };
const NAMES: Record<CountryCode, string> = {
  au: "Australia",
  gb: "United Kingdom",
  us: "United States",
  ca: "Canada",
  nz: "New Zealand",
  jp: "Japan",
  kr: "South Korea",
  de: "Germany",
  np: "Nepal",
};

interface FlagProps {
  code: CountryCode;
  className?: string;
  size?: "xs" | "sm" | "md" | "lg";
}

const sizes = { xs: "h-3.5 w-5", sm: "h-[18px] w-6", md: "h-6 w-8", lg: "h-8 w-11" };

/** Accurate national flags (flag-icons library SVGs, MIT licence). */
export function Flag({ code, className, size = "sm" }: FlagProps) {
  return (
    <img
      src={FLAGS[code]}
      alt={`Flag of ${NAMES[code]}`}
      width={32}
      height={24}
      loading="lazy"
      className={cn("inline-block shrink-0 rounded-[3px] object-cover shadow-[0_0_0_1px_rgba(16,36,58,0.12)]", sizes[size], className)}
    />
  );
}
