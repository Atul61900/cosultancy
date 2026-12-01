export const isEmail = (v: string) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim());

/** Accepts Nepal mobile (97/98 + 8 digits) or Kathmandu-style landline (01 + 7 digits), optional +977 prefix. */
export const isNepalPhone = (v: string) => {
  const clean = v.replace(/[\s\-()]/g, "");
  return /^(\+?977)?9[78]\d{8}$/.test(clean) || /^(\+?977)?0?1\d{7}$/.test(clean);
};

export const todayISO = () => {
  const d = new Date();
  const m = String(d.getMonth() + 1).padStart(2, "0");
  const day = String(d.getDate()).padStart(2, "0");
  return `${d.getFullYear()}-${m}-${day}`;
};

export const isPastDate = (iso: string) => iso < todayISO();

export type Errors<T> = Partial<Record<keyof T, string>>;
