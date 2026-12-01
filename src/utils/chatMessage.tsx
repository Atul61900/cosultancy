import { Fragment, type ReactNode } from "react";

interface ChatBlock {
  type: "paragraph" | "ordered" | "unordered";
  lines: string[];
}

const NUMBERED_LINE = /^\s*\d+[.)]\s+/;
const BULLET_LINE = /^\s*[-*]\s+/;
const INLINE_TOKEN = /(\*\*[^*]+\*\*|\*[^*\n]+\*)/g;

/** Render **bold** and *italic* spans inside a single line of text. */
function renderInline(line: string, keyPrefix: string): ReactNode[] {
  const nodes: ReactNode[] = [];
  let lastIndex = 0;
  let match: RegExpExecArray | null;
  let index = 0;

  INLINE_TOKEN.lastIndex = 0;

  while ((match = INLINE_TOKEN.exec(line)) !== null) {
    if (match.index > lastIndex) {
      nodes.push(line.slice(lastIndex, match.index));
    }

    const token = match[0];
    const key = `${keyPrefix}-${index++}`;

    if (token.startsWith("**")) {
      nodes.push(<strong key={key}>{token.slice(2, -2)}</strong>);
    } else {
      nodes.push(<em key={key}>{token.slice(1, -1)}</em>);
    }

    lastIndex = match.index + token.length;
  }

  if (lastIndex < line.length) {
    nodes.push(line.slice(lastIndex));
  }

  return nodes;
}

/** Strip list markers so the list element renders the numbering itself. */
function stripMarker(line: string): string {
  return line.replace(/^\s*(?:\d+[.)]|[-*])\s+/, "");
}

/** Split an assistant reply into paragraphs and ordered/unordered lists. */
function parseBlocks(text: string): ChatBlock[] {
  const blocks: ChatBlock[] = [];
  let paragraph: string[] = [];
  let list: ChatBlock | null = null;

  const flushParagraph = () => {
    if (paragraph.length > 0) {
      blocks.push({ type: "paragraph", lines: paragraph });
      paragraph = [];
    }
  };

  const flushList = () => {
    if (list) {
      blocks.push(list);
      list = null;
    }
  };

  for (const rawLine of text.split(/\r?\n/)) {
    const line = rawLine.trim();

    if (line === "") {
      flushParagraph();
      flushList();
      continue;
    }

    if (NUMBERED_LINE.test(line)) {
      flushParagraph();
      list = list && list.type === "ordered" ? list : { type: "ordered", lines: [] };
      list.lines.push(stripMarker(line));
      continue;
    }

    if (BULLET_LINE.test(line)) {
      flushParagraph();
      list = list && list.type === "unordered" ? list : { type: "unordered", lines: [] };
      list.lines.push(stripMarker(line));
      continue;
    }

    flushList();
    paragraph.push(line);
  }

  flushParagraph();
  flushList();

  return blocks;
}

/**
 * Render an assistant chat message: paragraphs, numbered steps as an
 * ordered list, bullets as an unordered list, with inline bold/italic.
 */
export function ChatMessageBody({ text }: { text: string }) {
  return (
    <>
      {parseBlocks(text).map((block, blockIndex) => {
        const key = `block-${blockIndex}`;

        if (block.type === "ordered") {
          return (
            <ol key={key} className="my-1 list-decimal space-y-1.5 pl-5 marker:font-bold marker:text-gold-dark">
              {block.lines.map((line, lineIndex) => (
                <li key={`${key}-${lineIndex}`}>{renderInline(line, `${key}-${lineIndex}`)}</li>
              ))}
            </ol>
          );
        }

        if (block.type === "unordered") {
          return (
            <ul key={key} className="my-1 list-disc space-y-1.5 pl-5 marker:text-gold-dark">
              {block.lines.map((line, lineIndex) => (
                <li key={`${key}-${lineIndex}`}>{renderInline(line, `${key}-${lineIndex}`)}</li>
              ))}
            </ul>
          );
        }

        return (
          <Fragment key={key}>
            {block.lines.map((line, lineIndex) => (
              <p key={`${key}-${lineIndex}`} className={block.lines.length > 1 && lineIndex > 0 ? "mt-1.5" : undefined}>
                {renderInline(line, `${key}-${lineIndex}`)}
              </p>
            ))}
          </Fragment>
        );
      })}
    </>
  );
}
