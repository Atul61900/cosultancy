import { Link } from "react-router-dom";
import { AlertTriangle } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";

export interface LegalSection {
  id: string;
  title: string;
  body: string[];
}

export function LegalLayout({ title, updated, sections, crumb }: { title: string; updated: string; sections: LegalSection[]; crumb: string }) {
  return (
    <>
      <PageHeader eyebrow="Legal" title={title} description={`Last updated: ${updated} (placeholder date)`} crumbs={[{ label: "Home", to: "/" }, { label: crumb }]} />
      <section className="section-y bg-ivory">
        <div className="container-x grid gap-10 lg:grid-cols-[280px_1fr] lg:gap-20">
          <aside className="lg:sticky lg:top-28 lg:self-start">
            <nav aria-label="Table of contents" className="rounded-[14px] border border-line bg-white p-6">
              <p className="eyebrow mb-4">On this page</p>
              <ol className="space-y-1">
                {sections.map((s, i) => (
                  <li key={s.id}>
                    <Link to={`#${s.id}`} className="flex gap-3 rounded-lg px-2 py-2 text-sm font-semibold text-ink/80 transition-colors hover:bg-mist hover:text-navy">
                      <span className="font-serif italic text-gold-dark">{String(i + 1).padStart(2, "0")}</span> {s.title}
                    </Link>
                  </li>
                ))}
              </ol>
            </nav>
          </aside>
          <article className="max-w-3xl">
            <div role="note" className="mb-10 flex gap-3 rounded-[12px] border border-gold/50 bg-white p-5 text-sm leading-relaxed text-ink">
              <AlertTriangle className="mt-0.5 h-5 w-5 shrink-0 text-gold-dark" aria-hidden />
              <p><strong>Placeholder content.</strong> This text is a template only and must be reviewed by a qualified legal professional before publication.</p>
            </div>
            {sections.map((s, i) => (
              <section key={s.id} id={s.id} className="mb-10 border-b border-line pb-10 last:border-0">
                <h2 className="flex items-baseline gap-3 text-2xl font-extrabold">
                  <span className="font-serif text-lg italic text-gold-dark">{String(i + 1).padStart(2, "0")}</span> {s.title}
                </h2>
                <div className="mt-4 space-y-4 text-[1.02rem] leading-[1.85] text-muted">{s.body.map((p) => <p key={p}>{p}</p>)}</div>
              </section>
            ))}
          </article>
        </div>
      </section>
    </>
  );
}
