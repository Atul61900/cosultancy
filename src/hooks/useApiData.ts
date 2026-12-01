import { useEffect, useRef, useState } from "react";
import { apiFetch } from "@/utils/api";

export type ApiDataSource = "api" | "static";

export interface ApiDataState<T> {
  data: T;
  source: ApiDataSource;
  loading: boolean;
}

const cache = new Map<string, unknown>();
const pending = new Map<string, Promise<unknown>>();

function cachedGet<T>(path: string): Promise<T> {
  if (cache.has(path)) {
    return Promise.resolve(cache.get(path) as T);
  }

  let request = pending.get(path);
  if (!request) {
    request = apiFetch<T>(path)
      .then((data) => {
        cache.set(path, data);
        return data;
      })
      .finally(() => pending.delete(path));
    pending.set(path, request);
  }

  return request as Promise<T>;
}

/**
 * Reads public API data with the existing static content as a safety net.
 * Valid API responses replace the fallback, including intentionally empty lists.
 */
export function useApiData<T>(path: string | null, fallback: T): ApiDataState<T> {
  const fallbackRef = useRef(fallback);
  fallbackRef.current = fallback;
  const [state, setState] = useState<ApiDataState<T>>(() => ({
    data: fallback,
    source: "static",
    loading: path !== null,
  }));

  useEffect(() => {
    if (!path) {
      setState({ data: fallbackRef.current, source: "static", loading: false });
      return;
    }

    let active = true;
    setState((previous) => ({ ...previous, loading: true }));

    cachedGet<T>(path)
      .then((data) => {
        if (active) setState({ data, source: "api", loading: false });
      })
      .catch(() => {
        if (active) setState({ data: fallbackRef.current, source: "static", loading: false });
      });

    return () => {
      active = false;
    };
  }, [path]);

  return state;
}

/** Keeps the original UI order and appends any newly added API values. */
export function mergeOptions(canonical: readonly string[], incoming: readonly (string | null | undefined)[]): string[] {
  const options = [...canonical];
  for (const value of incoming) {
    if (value && !options.includes(value)) options.push(value);
  }
  return options;
}

/** Sorts API records by the original order, appending records added later. */
export function orderByCanonicalSlug<T extends { slug: string }>(canonical: readonly T[], incoming: readonly T[]): T[] {
  const order = new Map(canonical.map((record, index) => [record.slug, index]));
  return [...incoming].sort((a, b) => (order.get(a.slug) ?? Number.MAX_SAFE_INTEGER) - (order.get(b.slug) ?? Number.MAX_SAFE_INTEGER));
}
