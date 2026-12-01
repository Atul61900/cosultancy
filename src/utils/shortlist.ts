const STORAGE_KEY = "eduvista:shortlist";
const EVENT_NAME = "eduvista:shortlist-changed";

function read(): string[] {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return [];
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed.filter((x) => typeof x === "string") : [];
  } catch {
    return [];
  }
}

function write(list: string[]): void {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
  window.dispatchEvent(new CustomEvent(EVENT_NAME, { detail: list }));
}

export function getShortlist(): string[] {
  return read();
}

export function isShortlisted(slug: string): boolean {
  return read().includes(slug);
}

export function toggleShortlist(slug: string): boolean {
  const list = read();
  const index = list.indexOf(slug);
  if (index >= 0) list.splice(index, 1);
  else list.push(slug);
  write(list);
  return list.includes(slug);
}

export function clearShortlist(): void {
  localStorage.removeItem(STORAGE_KEY);
  window.dispatchEvent(new CustomEvent(EVENT_NAME, { detail: [] }));
}

export { EVENT_NAME as SHORTLIST_EVENT };
