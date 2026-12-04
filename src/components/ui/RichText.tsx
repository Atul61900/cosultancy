import { Fragment, type ReactNode } from "react";

/**
 * Inline formatting admins can add from the Test Preparation editor:
 * `**bold**` and `*italic*` (the same markers the chat assistant uses).
 */
const INLINE_TOKEN = /(\*\*[^*]+\*\*|\*[^*\n]+\*)/g;

/**
 * Render admin-authored copy with inline bold/italic support.
 *
 * The text is turned into React nodes instead of raw HTML, so stored copy can
 * never inject markup or script into the page — only <strong> and <em> are
 * produced, and everything else stays escaped text.
 */
export function RichText({ text }: { text: string | null | undefined }) {
  if (!text) {
    return null;
  }

  const nodes: ReactNode[] = [];
  let lastIndex = 0;
  let key = 0;
  let match: RegExpExecArray | null;

  INLINE_TOKEN.lastIndex = 0;

  while ((match = INLINE_TOKEN.exec(text)) !== null) {
    if (match.index > lastIndex) {
      nodes.push(<Fragment key={`text-${key++}`}>{text.slice(lastIndex, match.index)}</Fragment>);
    }

    const token = match[0];

    nodes.push(
      token.startsWith("**") ? (
        <strong key={`bold-${key++}`}>{token.slice(2, -2)}</strong>
      ) : (
        <em key={`italic-${key++}`}>{token.slice(1, -1)}</em>
      ),
    );

    lastIndex = match.index + token.length;
  }

  if (lastIndex < text.length) {
    nodes.push(<Fragment key={`text-${key++}`}>{text.slice(lastIndex)}</Fragment>);
  }

  return <>{nodes}</>;
}
