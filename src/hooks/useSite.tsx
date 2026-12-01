import { createContext, useContext, useEffect, useState, type ReactNode } from "react";
import { apiFetch } from "@/utils/api";
import { BRAND } from "@/data/brand";
import type { SiteInfo } from "@/types";

interface SiteContextValue {
  site: SiteInfo;
  loading: boolean;
}

const SiteContext = createContext<SiteContextValue>({ site: BRAND, loading: false });

export function SiteProvider({ children }: { children: ReactNode }) {
  const [site, setSite] = useState<SiteInfo>(BRAND);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let alive = true;
    apiFetch<SiteInfo>("/site")
      .then((data) => {
        if (alive && data && typeof data === "object" && data.name) setSite({ ...BRAND, ...data });
      })
      .catch(() => {
        // Keep the bundled fallback when the API is unavailable.
      })
      .finally(() => { if (alive) setLoading(false); });
    return () => { alive = false; };
  }, []);

  return <SiteContext.Provider value={{ site, loading }}>{children}</SiteContext.Provider>;
}

export function useSite(): SiteInfo {
  return useContext(SiteContext).site;
}
