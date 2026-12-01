import { useEffect, useState } from "react";
import { getShortlist, toggleShortlist, clearShortlist, SHORTLIST_EVENT } from "@/utils/shortlist";

export function useShortlist() {
  const [list, setList] = useState<string[]>(() => getShortlist());

  useEffect(() => {
    const handler = (event: Event) => {
      const detail = (event as CustomEvent<string[]>).detail;
      setList(Array.isArray(detail) ? detail : getShortlist());
    };
    window.addEventListener(SHORTLIST_EVENT, handler);
    window.addEventListener("storage", handler);
    return () => {
      window.removeEventListener(SHORTLIST_EVENT, handler);
      window.removeEventListener("storage", handler);
    };
  }, []);

  return {
    list,
    isShortlisted: (slug: string) => list.includes(slug),
    toggle: (slug: string) => {
      const next = toggleShortlist(slug);
      setList(getShortlist());
      return next;
    },
    clear: () => {
      clearShortlist();
      setList([]);
    },
  };
}
