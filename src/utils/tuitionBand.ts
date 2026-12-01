import { EXCHANGE_RATES_TO_NPR, LIVING_COSTS, TUITION_BY_COUNTRY_LEVEL } from "@/data/costs";
import type { University } from "@/types";

export type TuitionBand = "low" | "mid" | "high";

export function tuitionBandFor(university: University): TuitionBand | null {
  const costs = LIVING_COSTS[university.destination];
  if (!costs) return null;
  const level = university.levels?.[0] ?? "Bachelor's";
  const range = TUITION_BY_COUNTRY_LEVEL[university.destination]?.[level];
  if (!range) return null;
  const mid = (range.min + range.max) / 2;
  const rate = EXCHANGE_RATES_TO_NPR[costs.currency] ?? 1;
  const npr = mid * rate;
  if (npr < 1_500_000) return "low";
  if (npr < 3_000_000) return "mid";
  return "high";
}

export const TUITION_BAND_LABELS: Record<TuitionBand, string> = {
  low: "Lower tuition",
  mid: "Mid-range tuition",
  high: "Higher tuition",
};
