/**
 * URL safety helpers for links and image sources that come from the API.
 *
 * Site settings, scholarships, documents and content records are authored in
 * the administration panel. If a stored value such as
 * `javascript:alert(document.cookie)` were used as an `href`, clicking it would
 * run script on the public site (stored XSS), so every API-provided URL is
 * filtered here before it reaches an anchor.
 */
const ALLOWED_LINK_PROTOCOLS = new Set(["http:", "https:", "mailto:", "tel:"]);

const baseUrl = (): string =>
  typeof window !== "undefined" && window.location?.origin
    ? window.location.origin
    : "https://localhost";

/**
 * Return `href` when it is safe to render as a link, otherwise `undefined`.
 *
 * Same-origin paths ("/api/documents/1/file") are returned unchanged; absolute
 * URLs must use http, https, mailto or tel. Anything else (javascript:, data:,
 * vbscript:, blob:) is dropped so the caller can skip the link entirely.
 */
export function safeExternalUrl(href: string | null | undefined): string | undefined {
  if (typeof href !== "string") {
    return undefined;
  }

  const value = href.trim();

  if (!value) {
    return undefined;
  }

  // Root-relative paths only: "//evil.example" is protocol-relative, so it is
  // validated as an absolute URL below instead.
  if (value.startsWith("/") && !value.startsWith("//")) {
    return value;
  }

  try {
    const url = new URL(value, baseUrl());
    return ALLOWED_LINK_PROTOCOLS.has(url.protocol) ? url.href : undefined;
  } catch {
    return undefined;
  }
}
