import type { ReactNode } from "react";

// Minimal inline brand glyphs (brand icons are not part of the installed icon set).
const base = { viewBox: "0 0 24 24", width: 18, height: 18, fill: "none", stroke: "currentColor", strokeWidth: 1.8, strokeLinecap: "round" as const, strokeLinejoin: "round" as const, "aria-hidden": true };

export const SOCIAL_ICONS: Record<string, ReactNode> = {
  Facebook: (
    <svg {...base}>
      <path d="M14 8h2.5V4.5H14a4 4 0 0 0-4 4V11H7.5v3.5H10V21h3.5v-6.5H16l.5-3.5h-3V8.8c0-.5.3-.8.8-.8Z" fill="currentColor" stroke="none" />
    </svg>
  ),
  Instagram: (
    <svg {...base}>
      <rect x="3.5" y="3.5" width="17" height="17" rx="5" />
      <circle cx="12" cy="12" r="4" />
      <circle cx="17.2" cy="6.8" r="0.8" fill="currentColor" />
    </svg>
  ),
  LinkedIn: (
    <svg {...base}>
      <path d="M6.5 9.5V18M6.5 6v.01M10.5 18V9.5M10.5 13c0-2 1.3-3.5 3.2-3.5S17 11 17 13v5" />
    </svg>
  ),
  YouTube: (
    <svg {...base}>
      <rect x="2.5" y="5.5" width="19" height="13" rx="4" />
      <path d="m10 9.5 5 2.5-5 2.5v-5Z" fill="currentColor" />
    </svg>
  ),
};
