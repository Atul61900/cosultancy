// Configurable study-cost data used by the Study Cost Calculator.
// These are indicative estimates only — actual tuition and living costs vary by
// institution, city and intake year. Replace with verified figures before launch.

export interface LivingCosts {
  currency: string;
  accommodationMonthly: number;
  foodMonthly: number;
  transportMonthly: number;
  otherMonthly: number;
}

export interface TuitionRange {
  min: number;
  max: number;
}

export interface DurationOption {
  label: string;
  months: number;
}

// Exchange rate: 1 unit of local currency -> NPR. Update regularly.
export const EXCHANGE_RATES_TO_NPR: Record<string, number> = {
  AUD: 86,
  GBP: 172,
  USD: 133,
  CAD: 97,
  NZD: 80,
  JPY: 0.9,
  KRW: 0.1,
  EUR: 145,
  NPR: 1,
};

export const LIVING_COSTS: Record<string, LivingCosts> = {
  australia: { currency: "AUD", accommodationMonthly: 900, foodMonthly: 450, transportMonthly: 120, otherMonthly: 200 },
  "united-kingdom": { currency: "GBP", accommodationMonthly: 700, foodMonthly: 300, transportMonthly: 90, otherMonthly: 180 },
  usa: { currency: "USD", accommodationMonthly: 800, foodMonthly: 400, transportMonthly: 100, otherMonthly: 200 },
  canada: { currency: "CAD", accommodationMonthly: 750, foodMonthly: 350, transportMonthly: 90, otherMonthly: 170 },
  "new-zealand": { currency: "NZD", accommodationMonthly: 700, foodMonthly: 350, transportMonthly: 90, otherMonthly: 160 },
  japan: { currency: "JPY", accommodationMonthly: 60000, foodMonthly: 35000, transportMonthly: 8000, otherMonthly: 15000 },
  "south-korea": { currency: "KRW", accommodationMonthly: 500000, foodMonthly: 300000, transportMonthly: 70000, otherMonthly: 120000 },
  germany: { currency: "EUR", accommodationMonthly: 500, foodMonthly: 250, transportMonthly: 60, otherMonthly: 150 },
};

// Indicative annual tuition range by country + level (local currency).
export const TUITION_BY_COUNTRY_LEVEL: Record<string, Partial<Record<string, TuitionRange>>> = {
  australia: { "Diploma": { min: 12000, max: 18000 }, "Bachelor's": { min: 20000, max: 35000 }, "Master's": { min: 22000, max: 38000 }, "PhD": { min: 20000, max: 32000 }, "Foundation": { min: 10000, max: 16000 } },
  "united-kingdom": { "Diploma": { min: 9000, max: 14000 }, "Bachelor's": { min: 15000, max: 28000 }, "Master's": { min: 16000, max: 30000 }, "PhD": { min: 15000, max: 26000 }, "Foundation": { min: 8000, max: 13000 } },
  usa: { "Diploma": { min: 8000, max: 15000 }, "Bachelor's": { min: 20000, max: 45000 }, "Master's": { min: 20000, max: 40000 }, "PhD": { min: 18000, max: 35000 }, "Foundation": { min: 7000, max: 12000 } },
  canada: { "Diploma": { min: 10000, max: 16000 }, "Bachelor's": { min: 18000, max: 32000 }, "Master's": { min: 18000, max: 30000 }, "PhD": { min: 15000, max: 26000 }, "Foundation": { min: 9000, max: 14000 } },
  "new-zealand": { "Diploma": { min: 12000, max: 18000 }, "Bachelor's": { min: 20000, max: 32000 }, "Master's": { min: 22000, max: 35000 }, "PhD": { min: 18000, max: 30000 }, "Foundation": { min: 10000, max: 16000 } },
  japan: { "Diploma": { min: 600000, max: 900000 }, "Bachelor's": { min: 700000, max: 1200000 }, "Master's": { min: 700000, max: 1300000 }, "PhD": { min: 600000, max: 1100000 }, "Foundation": { min: 500000, max: 800000 } },
  "south-korea": { "Diploma": { min: 3000000, max: 5000000 }, "Bachelor's": { min: 4000000, max: 8000000 }, "Master's": { min: 4000000, max: 8000000 }, "PhD": { min: 4000000, max: 7000000 }, "Foundation": { min: 2500000, max: 4000000 } },
  germany: { "Diploma": { min: 0, max: 500 }, "Bachelor's": { min: 0, max: 500 }, "Master's": { min: 0, max: 800 }, "PhD": { min: 0, max: 500 }, "Foundation": { min: 0, max: 500 } },
};

// Per-university annual tuition override (local currency). Falls back to country+level range.
export const UNIVERSITY_TUITION_OVERRIDE: Record<string, number> = {};

export const DURATION_OPTIONS: DurationOption[] = [
  { label: "6 months", months: 6 },
  { label: "1 year", months: 12 },
  { label: "1.5 years", months: 18 },
  { label: "2 years", months: 24 },
  { label: "3 years", months: 36 },
  { label: "4 years", months: 48 },
];

export function formatMoney(amount: number, currency: string): string {
  const rounded = Math.round(amount);
  return new Intl.NumberFormat("en-US", { style: "currency", currency, maximumFractionDigits: 0 }).format(rounded);
}

export function formatNPR(amount: number): string {
  return new Intl.NumberFormat("en-NP", { style: "currency", currency: "NPR", maximumFractionDigits: 0 }).format(Math.round(amount));
}

export function tuitionFor(country: string, level: string, universitySlug?: string): TuitionRange | null {
  if (universitySlug && UNIVERSITY_TUITION_OVERRIDE[universitySlug] !== undefined) {
    const v = UNIVERSITY_TUITION_OVERRIDE[universitySlug];
    return { min: v, max: v };
  }
  const countryData = TUITION_BY_COUNTRY_LEVEL[country];
  if (!countryData) return null;
  return countryData[level] ?? null;
}
