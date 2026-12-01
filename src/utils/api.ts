const API_URL = (import.meta.env.VITE_API_URL || "/api").replace(/\/$/, "");
const SANCTUM_URL = "/sanctum";

export const UNAUTHORIZED_EVENT = "eduvista:unauthorized";

export type ApiFieldErrors = Record<string, string[]>;

export class ApiError extends Error {
  constructor(
    message: string,
    public status: number,
    public errors: ApiFieldErrors = {},
  ) {
    super(message);
    this.name = "ApiError";
  }
}

interface ApiRequestOptions extends RequestInit {
  skipCsrf?: boolean;
}

let csrfPromise: Promise<void> | null = null;

/** Read a browser cookie by name (returns null outside the browser). */
function readCookie(name: string): string | null {
  if (typeof document === "undefined") {
    return null;
  }

  const prefix = `${name}=`;
  const match = document.cookie
    .split(";")
    .map((part) => part.trim())
    .find((part) => part.startsWith(prefix));

  return match ? decodeURIComponent(match.slice(prefix.length)) : null;
}

/** Sanctum SPA authentication needs this cookie before mutating requests. */
export function ensureCsrfCookie(): Promise<void> {
  if (!csrfPromise) {
    csrfPromise = fetch(`${SANCTUM_URL}/csrf-cookie`, {
      credentials: "include",
      headers: { Accept: "application/json" },
    })
      .then((response) => {
        if (!response.ok) {
          throw new ApiError("Unable to prepare a secure request.", response.status);
        }
      })
      .catch((error: unknown) => {
        csrfPromise = null;
        throw error;
      });
  }

  return csrfPromise;
}

function firstError(errors: ApiFieldErrors): string | undefined {
  const first = Object.values(errors)[0];
  return Array.isArray(first) ? first[0] : undefined;
}

async function request<T>(path: string, options: ApiRequestOptions = {}, retried = false): Promise<T> {
  const { skipCsrf = false, headers, ...rest } = options;
  const method = (rest.method || "GET").toUpperCase();

  if (!skipCsrf && method !== "GET" && method !== "HEAD") {
    await ensureCsrfCookie();
  }

  const defaultHeaders: Record<string, string> = { Accept: "application/json" };
  if (!(rest.body instanceof FormData)) {
    defaultHeaders["Content-Type"] = "application/json";
  }

  // Sanctum validates the session against the XSRF-TOKEN cookie, so the
  // decrypted token must be echoed back on every mutating request.
  if (method !== "GET" && method !== "HEAD") {
    const xsrfToken = readCookie("XSRF-TOKEN");
    if (xsrfToken) {
      defaultHeaders["X-XSRF-TOKEN"] = xsrfToken;
    }
  }

  let response: Response;
  try {
    response = await fetch(`${API_URL}${path.startsWith("/") ? path : `/${path}`}`, {
      ...rest,
      method,
      credentials: "include",
      headers: { ...defaultHeaders, ...headers },
    });
  } catch (error) {
    // A caller-supplied AbortController/timeout is not a network failure, so it
    // must not be reported as "check your connection".
    if (error instanceof Error && error.name === "AbortError") {
      throw new ApiError("The request took too long to complete. Please try again.", 0);
    }

    throw new ApiError("Unable to reach the server. Please check your connection and try again.", 0);
  }

  const body: unknown = await response.json().catch(() => null);
  const data =
    body && typeof body === "object"
      ? (body as { message?: string; errors?: ApiFieldErrors })
      : null;
  const errors = data?.errors || {};
  const message = data?.message || firstError(errors) || "Something went wrong. Please try again.";

  if (!response.ok) {
    if (response.status === 419 && !retried && !skipCsrf) {
      csrfPromise = null;
      await ensureCsrfCookie();
      return request<T>(path, { ...options, skipCsrf: true }, true);
    }

    if (response.status === 401 && typeof window !== "undefined") {
      window.dispatchEvent(new CustomEvent(UNAUTHORIZED_EVENT));
    }

    throw new ApiError(message, response.status, errors);
  }

  return data as T;
}

export function apiFetch<T>(path: string, options: ApiRequestOptions = {}): Promise<T> {
  return request<T>(path, options);
}

/** Maps backend field names onto the names used by a React form. */
export function fieldError(errors: ApiFieldErrors, ...keys: string[]): string | undefined {
  for (const key of keys) {
    const messages = errors[key];
    if (messages?.length) {
      return messages[0];
    }
  }

  return undefined;
}
