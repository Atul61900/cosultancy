import { useCallback, useEffect, useRef, useState, type FormEvent, type PointerEvent as ReactPointerEvent } from "react";
import { AnimatePresence, motion, useDragControls, useMotionValue, useReducedMotion } from "framer-motion";
import { Bot, ChevronDown, ChevronUp, GripHorizontal, Maximize2, MessageCircle, Minimize2, RotateCcw, Send, Sparkles, X } from "lucide-react";
import { apiFetch, ApiError } from "@/utils/api";
import { ChatMessageBody } from "@/utils/chatMessage";
import type { ChatbotConversationTurn, ChatbotResponse } from "@/types";
import { cn } from "@/utils/cn";

interface ChatMessage {
  id: number;
  role: "bot" | "user";
  text: string;
}

const GREETING: ChatMessage = {
  id: 1,
  role: "bot",
  text: "Hi! I’m the EduCity Assistant. Ask me about courses, documents, visas, fees or booking a consultation.",
};

const STATUS_BY_SOURCE: Record<string, string> = {
  idle: "Ready to help",
  ai: "AI assistant online",
  knowledge: "Help centre answers · AI offline",
  development: "Development mode · help centre answers",
  error: "Assistant offline",
};

const MAX_HISTORY_TURNS = 10;

/** Abort a single answer request after this long so the widget never hangs. */
const REQUEST_TIMEOUT_MS = 45_000;

/**
 * Turn a failed request into a reply a visitor can understand: validation and
 * throttling messages from the API are useful as-is, while server errors and
 * timeouts get the standard fallback instead of raw server text.
 */
const describeError = (error: unknown): string => {
  if (error instanceof ApiError && error.status >= 400 && error.status < 500) {
    return error.message;
  }

  return "The assistant is temporarily unavailable. Please try again in a moment.";
};

/** Breathing room (px) kept between the dragged panel and the viewport edges. */
const DRAG_MARGIN = 12;

const clamp = (value: number, min: number, max: number) => Math.min(Math.max(value, min), max);

/** Visible viewport size, excluding classic scrollbars so the panel cannot hide under them. */
const viewportWidth = () => document.documentElement.clientWidth || window.innerWidth;
const viewportHeight = () => document.documentElement.clientHeight || window.innerHeight;

const SUGGESTIONS: string[] = [
  "What services do you offer?",
  "Which countries can I study in?",
  "How do I book a consultation?",
  "What documents do I need?",
  "Are there scholarships available?",
];

export function ChatWidget() {
  const [open, setOpen] = useState(false);
  const [messages, setMessages] = useState<ChatMessage[]>([{ ...GREETING }]);
  const [source, setSource] = useState<string | null>(null);
  const [draft, setDraft] = useState("");
  const [thinking, setThinking] = useState(false);
  const [collapsed, setCollapsed] = useState(false);
  const [expanded, setExpanded] = useState(false);
  const [dragConstraints, setDragConstraints] = useState({ left: 0, right: 0, top: 0, bottom: 0 });
  const inputRef = useRef<HTMLInputElement>(null);
  const transcriptRef = useRef<HTMLDivElement>(null);
  const nextId = useRef(2);
  const panelRef = useRef<HTMLElement>(null);
  const dragX = useMotionValue(0);
  const dragY = useMotionValue(0);
  const dragControls = useDragControls();
  const reduceMotion = useReducedMotion();

  /**
   * Recompute how far the panel may be dragged so it always stays inside the
   * viewport, then pull the stored offset back in range.
   */
  const measureDragBounds = useCallback(() => {
    const panel = panelRef.current;
    if (!panel) return;

    const rect = panel.getBoundingClientRect();
    const width = panel.offsetWidth;
    const height = panel.offsetHeight;
    const offsetX = dragX.get();
    const offsetY = dragY.get();

    // The measured rect already includes the drag offset and any in-flight
    // scale animation, so strip both to recover the panel's anchored box.
    const layoutLeft = rect.left - offsetX - (width - rect.width) / 2;
    const layoutTop = rect.top - offsetY - (height - rect.height) / 2;

    const bounds = {
      left: Math.min(0, DRAG_MARGIN - layoutLeft),
      right: Math.max(0, viewportWidth() - DRAG_MARGIN - (layoutLeft + width)),
      top: Math.min(0, DRAG_MARGIN - layoutTop),
      bottom: Math.max(0, viewportHeight() - DRAG_MARGIN - (layoutTop + height)),
    };

    dragX.set(clamp(offsetX, bounds.left, bounds.right));
    dragY.set(clamp(offsetY, bounds.top, bounds.bottom));
    setDragConstraints(bounds);
  }, [dragX, dragY]);

  useEffect(() => {
    if (!open) return;
    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") setOpen(false);
    };
    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, [open]);

  useEffect(() => {
    if (!open || collapsed) return;
    inputRef.current?.focus();
  }, [open, collapsed]);

  useEffect(() => {
    const transcript = transcriptRef.current;
    if (transcript) transcript.scrollTop = transcript.scrollHeight;
  }, [messages, thinking, open, collapsed]);

  useEffect(() => {
    if (!open) return;
    const panel = panelRef.current;
    const frame = window.requestAnimationFrame(measureDragBounds);
    // Re-measure whenever the panel changes size (minimize/maximize, new messages)
    // so the drag bounds never let it slip outside the viewport.
    const observer = panel ? new ResizeObserver(measureDragBounds) : null;
    if (panel) observer?.observe(panel);
    window.addEventListener("resize", measureDragBounds);
    return () => {
      window.cancelAnimationFrame(frame);
      observer?.disconnect();
      window.removeEventListener("resize", measureDragBounds);
    };
  }, [open, measureDragBounds]);

  const startDrag = (event: ReactPointerEvent<HTMLElement>) => {
    // Let the header's own buttons keep their normal click behaviour.
    if ((event.target as HTMLElement).closest("button, a, input, select, textarea")) return;
    dragControls.start(event);
  };

  const send = async (question: string) => {
    const trimmed = question.trim();
    if (!trimmed || thinking) return;

    const history: ChatbotConversationTurn[] = messages
      .filter((message) => message.id !== GREETING.id)
      .slice(-MAX_HISTORY_TURNS)
      .map((message) => ({
        role: message.role === "user" ? "user" : "assistant",
        content: message.text,
      }));

    setMessages((current) => [...current, { id: nextId.current++, role: "user", text: trimmed }]);
    setDraft("");
    setThinking(true);

    // Without a client-side deadline a stalled request leaves the "typing"
    // indicator spinning forever and the composer unusable.
    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), REQUEST_TIMEOUT_MS);

    try {
      const response = await apiFetch<ChatbotResponse>("/chatbot", {
        method: "POST",
        body: JSON.stringify({ question: trimmed, conversation_history: history }),
        signal: controller.signal,
      });

      setSource(response.source);
      setMessages((current) => [...current, { id: nextId.current++, role: "bot", text: response.message }]);
    } catch (error) {
      setSource("error");
      setMessages((current) => [...current, { id: nextId.current++, role: "bot", text: describeError(error) }]);
    } finally {
      window.clearTimeout(timeout);
      setThinking(false);
    }
  };

  const submit = (event: FormEvent) => {
    event.preventDefault();
    void send(draft);
  };

  const clearConversation = () => {
    setMessages([{ ...GREETING }]);
    setSource(null);
    setThinking(false);
  };

  /** Snap the panel back to its original spot and default size. */
  const resetChatView = () => {
    dragX.set(0);
    dragY.set(0);
    setCollapsed(false);
    setExpanded(false);
  };

  const toggleOpen = () => {
    // Every fresh open starts from the original bottom-right position.
    if (!open) resetChatView();
    setOpen(!open);
  };

  return (
    <div className="fixed bottom-[72px] right-5 z-50 flex flex-col items-end gap-3 sm:bottom-[84px] sm:right-8">
      <AnimatePresence>
        {open && (
          <motion.section
            ref={panelRef}
            role="dialog"
            aria-label="EduCity Assistant"
            drag
            dragControls={dragControls}
            dragListener={false}
            dragConstraints={dragConstraints}
            dragMomentum={false}
            dragElastic={0}
            style={{ x: dragX, y: dragY }}
            initial={{ opacity: 0, scale: 0.97 }}
            animate={{ opacity: 1, scale: 1 }}
            exit={{ opacity: 0, scale: 0.97 }}
            transition={{ duration: 0.25, ease: [0.22, 1, 0.36, 1] }}
            className={cn(
              "flex flex-col overflow-hidden rounded-[18px] border border-line bg-white shadow-lift",
              expanded ? "w-[min(560px,calc(100vw-2.5rem))]" : "w-[min(360px,calc(100vw-2.5rem))]",
            )}
          >
            <p className="sr-only">Drag the navy header to move this panel anywhere on the screen. Use the header buttons to minimize, maximize or close it.</p>
            <header
              onPointerDown={startDrag}
              title="Drag to move"
              className="flex cursor-grab touch-none select-none items-center gap-2 bg-navy px-3 py-3.5 text-white active:cursor-grabbing sm:gap-2.5 sm:px-4"
            >
              <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold text-navy-deep">
                <Bot className="h-5 w-5" aria-hidden />
              </span>
              <div className="min-w-0 flex-1">
                <p className="truncate text-sm font-extrabold leading-tight">EduCity Assistant</p>
                <p className="mt-0.5 flex items-center gap-1.5 text-[11px] text-white/70">
                  <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden />
                  <span className="truncate">{STATUS_BY_SOURCE[source ?? "idle"] ?? STATUS_BY_SOURCE.development}</span>
                </p>
              </div>
              <span className="hidden h-8 w-8 shrink-0 items-center justify-center rounded-full text-white/40 sm:flex" aria-hidden>
                <GripHorizontal className="h-4 w-4" />
              </span>
              <button
                type="button"
                onClick={() => setCollapsed((value) => !value)}
                aria-label={collapsed ? "Expand chat" : "Minimize chat"}
                aria-expanded={!collapsed}
                aria-controls="chat-body"
                title={collapsed ? "Expand" : "Minimize"}
                className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/10 hover:text-white sm:h-8 sm:w-8"
              >
                {collapsed ? <ChevronUp className="h-4 w-4" aria-hidden /> : <ChevronDown className="h-4 w-4" aria-hidden />}
              </button>
              <button
                type="button"
                onClick={() => setExpanded((value) => !value)}
                aria-label={expanded ? "Restore chat size" : "Maximize chat"}
                aria-pressed={expanded}
                title={expanded ? "Restore size" : "Maximize"}
                disabled={collapsed}
                className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/10 hover:text-white disabled:cursor-not-allowed disabled:opacity-40 sm:h-8 sm:w-8"
              >
                {expanded ? <Minimize2 className="h-4 w-4" aria-hidden /> : <Maximize2 className="h-4 w-4" aria-hidden />}
              </button>
              <button type="button" onClick={() => setOpen(false)} aria-label="Close chat" className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/10 hover:text-white sm:h-8 sm:w-8">
                <X className="h-4 w-4" aria-hidden />
              </button>
            </header>

            <AnimatePresence initial={false}>
              {!collapsed && (
                <motion.div
                  key="chat-body"
                  id="chat-body"
                  initial={{ height: 0, opacity: 0 }}
                  animate={{ height: "auto", opacity: 1 }}
                  exit={{ height: 0, opacity: 0 }}
                  transition={{ duration: 0.25, ease: [0.22, 1, 0.36, 1] }}
                  className="flex min-h-0 flex-col overflow-hidden"
                >
                  <div
                    ref={transcriptRef}
                    className={cn(
                      "hide-scrollbar space-y-3 overflow-y-auto bg-ivory/60 px-4 py-4",
                      expanded ? "max-h-[min(52vh,560px,calc(100dvh-340px))] min-h-[min(240px,calc(100dvh-340px))]" : "max-h-[min(48vh,340px,calc(100dvh-340px))] min-h-[min(220px,calc(100dvh-340px))]",
                    )}
                    aria-live="polite"
                    aria-atomic="false"
                  >
                    {messages.map((message) => (
                      <div key={message.id} className={cn("flex", message.role === "user" ? "justify-end" : "justify-start")}>
                        <div className={cn("max-w-[85%] rounded-[14px] px-3.5 py-2.5 text-[13px] leading-relaxed", message.role === "user" ? "rounded-br-sm bg-navy text-white" : "rounded-bl-sm border border-line bg-white text-ink shadow-soft")}>
                          <ChatMessageBody text={message.text} />
                        </div>
                      </div>
                    ))}

                    {thinking && (
                      <div className="flex justify-start">
                        <div
                          className="flex items-center gap-[5px] rounded-[14px] rounded-bl-sm border border-line bg-white px-4 py-3.5 shadow-soft"
                          role="status"
                          aria-label="Assistant is typing"
                        >
                          {[0, 1, 2].map((dot) => (
                            <span key={dot} className="chat-typing-dot block h-[7px] w-[7px] rounded-full bg-gold-dark" />
                          ))}
                        </div>
                      </div>
                    )}

                    {messages.length === 1 && !thinking && (
                      <motion.div
                        initial={{ opacity: 0, y: 6 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.25, delay: 0.1 }}
                        className="flex flex-wrap gap-1.5 pl-1"
                        aria-label="Suggested questions"
                      >
                        {SUGGESTIONS.map((question) => (
                          <button
                            key={question}
                            type="button"
                            onClick={() => void send(question)}
                            className="rounded-full border border-line bg-white px-3 py-1.5 text-left text-[12px] font-semibold text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white"
                          >
                            {question}
                          </button>
                        ))}
                      </motion.div>
                    )}
                  </div>

                  <form onSubmit={submit} className="flex items-center gap-2 border-t border-line bg-white p-3">
                    <label htmlFor="chat-question" className="sr-only">Ask a question</label>
                    <button
                      type="button"
                      onClick={clearConversation}
                      aria-label="Clear conversation"
                      title="Clear conversation"
                      className="flex h-10 w-9 shrink-0 items-center justify-center rounded-[10px] text-muted transition-colors hover:bg-ivory hover:text-navy"
                    >
                      <RotateCcw className="h-4 w-4" aria-hidden />
                    </button>
                    <input
                      id="chat-question"
                      ref={inputRef}
                      value={draft}
                      onChange={(event) => setDraft(event.target.value)}
                      placeholder="Type your question…"
                      autoComplete="off"
                      className="h-10 min-w-0 flex-1 rounded-[10px] border border-line bg-ivory/60 px-3 text-[13px] text-ink placeholder:text-muted/80 focus:border-navy focus:outline-none focus:ring-4 focus:ring-navy/10"
                    />
                    <button type="submit" disabled={!draft.trim() || thinking} aria-label="Send question" className="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-navy text-gold transition-colors hover:bg-navy-deep disabled:cursor-not-allowed disabled:opacity-50">
                      <Send className="h-4 w-4" aria-hidden />
                    </button>
                  </form>
                  <p className="flex items-center gap-1.5 border-t border-line bg-white px-4 pb-3 pt-0 text-[10.5px] leading-snug text-muted">
                    <Sparkles className="h-3 w-3 shrink-0 text-gold-dark" aria-hidden />
                    General guidance only. Admission and visa decisions are made by the relevant authorities.
                  </p>
                </motion.div>
              )}
            </AnimatePresence>
          </motion.section>
        )}
      </AnimatePresence>

      {/* Attention cue: small prompt above the bubble until the chat is opened. */}
      <AnimatePresence>
        {!open && (
          <motion.div
            key="chat-hint"
            initial={{ opacity: 0, y: 8, scale: 0.94 }}
            animate={{ opacity: 1, y: 0, scale: 1, transition: { duration: 0.4, delay: 0.9, ease: [0.22, 1, 0.36, 1] } }}
            exit={{ opacity: 0, y: 6, scale: 0.94, transition: { duration: 0.2, ease: "easeIn" } }}
            className="pointer-events-none relative mr-1 flex items-center"
          >
            <motion.span
              className="absolute -left-9 top-1/2 -translate-y-1/2 origin-bottom-right text-[26px] drop-shadow-[0_2px_5px_rgba(56,189,248,0.55)]"
              animate={reduceMotion ? undefined : { rotate: [0, 20, -10, 20, -10, 0] }}
              transition={reduceMotion ? undefined : { duration: 1.5, times: [0, 0.2, 0.4, 0.6, 0.8, 1], repeat: Infinity, repeatDelay: 2.6, ease: "easeInOut", delay: 0.9 }}
              role="img"
              aria-label="waving hand"
            >
              👋
            </motion.span>
            <div className="relative rounded-[12px] border border-sky-300 bg-white px-3.5 py-2 text-[12.5px] font-semibold leading-snug text-navy shadow-[0_0_16px_rgba(56,189,248,0.45)]">
              {!reduceMotion && (
                <motion.span
                  className="pointer-events-none absolute -inset-[2px] rounded-[14px] border border-sky-300/70"
                  animate={{ opacity: [0.4, 0.85, 0.4], boxShadow: ['0 0 8px rgba(56,189,248,0.25)', '0 0 20px rgba(56,189,248,0.65)', '0 0 8px rgba(56,189,248,0.25)'] }}
                  transition={{ duration: 2.2, repeat: Infinity, ease: "easeInOut", delay: 1 }}
                  aria-hidden
                />
              )}
              How may I help you?
              <span className="absolute -bottom-[6px] right-4 h-3 w-3 rotate-45 border-b border-r border-sky-300 bg-white" aria-hidden />
            </div>
          </motion.div>
        )}
      </AnimatePresence>

      <motion.div initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.3, delay: 0.35 }}>
        <motion.button
          type="button"
          onClick={toggleOpen}
          aria-label={open ? "Close chat assistant" : "Open chat assistant"}
          aria-expanded={open}
          animate={!open && !reduceMotion ? { y: [0, -6, 0, -3, 0] } : { y: 0 }}
          transition={
            !open && !reduceMotion
              ? { duration: 1.5, times: [0, 0.28, 0.5, 0.68, 1], repeat: Infinity, repeatDelay: 2.6, delay: 1.2, ease: "easeInOut" }
              : { duration: 0.25, ease: "easeOut" }
          }
          className="group relative flex h-14 w-14 items-center justify-center rounded-full bg-navy text-gold shadow-lift transition-colors hover:bg-navy-deep"
        >
          {!open && !reduceMotion && (
            <>
              <motion.span
                className="pointer-events-none absolute inset-0 rounded-full border-2 border-gold/70"
                initial={{ opacity: 0.55, scale: 1 }}
                animate={{ opacity: [0.55, 0], scale: [1, 1.6] }}
                transition={{ duration: 2, repeat: Infinity, repeatDelay: 0.9, ease: "easeOut" }}
                aria-hidden
              />
              <motion.span
                className="pointer-events-none absolute inset-0 rounded-full border-2 border-gold/50"
                initial={{ opacity: 0, scale: 1 }}
                animate={{ opacity: [0, 0.45, 0], scale: [1, 1.45] }}
                transition={{ duration: 2, repeat: Infinity, repeatDelay: 0.9, delay: 1.1, ease: "easeOut" }}
                aria-hidden
              />
            </>
          )}
          <AnimatePresence mode="wait" initial={false}>
            {open ? (
              <motion.span key="close" initial={{ opacity: 0, rotate: -90 }} animate={{ opacity: 1, rotate: 0 }} exit={{ opacity: 0, rotate: 90 }} transition={{ duration: 0.18 }}>
                <X className="h-6 w-6" aria-hidden />
              </motion.span>
            ) : (
              <motion.span key="open" initial={{ opacity: 0, rotate: 90 }} animate={{ opacity: 1, rotate: 0 }} exit={{ opacity: 0, rotate: -90 }} transition={{ duration: 0.18 }}>
                <MessageCircle className="h-6 w-6" aria-hidden />
              </motion.span>
            )}
          </AnimatePresence>
          {!open && (
            <motion.span
              className="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-ivory bg-gold"
              animate={reduceMotion ? undefined : { opacity: [1, 0.3, 1], scale: [1, 0.85, 1] }}
              transition={reduceMotion ? undefined : { duration: 1.6, repeat: Infinity, ease: "easeInOut" }}
              aria-hidden
            />
          )}
          <span className="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-[8px] bg-navy px-3 py-1.5 text-xs font-bold text-white opacity-0 shadow-soft transition-opacity group-hover:opacity-100 sm:block">Ask EduCity</span>
        </motion.button>
      </motion.div>
    </div>
  );
}
