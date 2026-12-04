import { Link } from "react-router-dom";
import { ArrowRight, Check } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { RichText } from "@/components/ui/RichText";
import { SmartImage } from "@/components/ui/SmartImage";
import { Button } from "@/components/ui/Button";
import { ConsultationCTA } from "@/components/sections/ConsultationCTA";
import { TEST_PREP_DISCLAIMER, TEST_PREP_EXAMS, TEST_PREP_INTRO, TEST_PREP_PAGE } from "@/data/testPrep";
import { IMG } from "@/data/images";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { TestPrepContent, TestPrepExam, TestPrepTable } from "@/types";
import { cn } from "@/utils/cn";

function DataTable({ table }: { table: TestPrepTable }) {
  return (
    <div className="mt-5 overflow-hidden rounded-[12px] border border-line">
      {/* Phones: stack each row so nothing scrolls sideways. */}
      <ul className="divide-y divide-line md:hidden">
        {table.rows.map((row, rowIndex) => (
          <li key={rowIndex} className="p-4">
            <p className="text-[14px] font-extrabold leading-snug text-navy">{row[0]}</p>
            <dl className="mt-2.5 space-y-2">
              {row.slice(1).map((cell, cellIndex) => (
                <div key={cellIndex} className="text-[13px] leading-relaxed">
                  <dt className="text-[10.5px] font-bold uppercase tracking-[0.12em] text-gold-dark">
                    {table.columns[cellIndex + 1]}
                  </dt>
                  <dd className="mt-0.5 text-ink/85">{cell}</dd>
                </div>
              ))}
            </dl>
          </li>
        ))}
      </ul>

      {/* Tablet and up: the full comparison table. */}
      <div className="hidden overflow-x-auto md:block">
        <table className="w-full min-w-[560px] border-collapse text-left text-[13.5px]">
          <thead>
            <tr className="bg-ivory">
              {table.columns.map((column) => (
                <th
                  key={column}
                  scope="col"
                  className="border-b border-line px-4 py-3 text-[11px] font-bold uppercase tracking-[0.13em] text-gold-dark"
                >
                  {column}
                </th>
              ))}
            </tr>
          </thead>
          <tbody>
            {table.rows.map((row, rowIndex) => (
              <tr key={rowIndex} className={cn("border-b border-line last:border-0", rowIndex % 2 === 1 && "bg-ivory/60")}>
                {row.map((cell, cellIndex) => (
                  <td
                    key={cellIndex}
                    className={cn("px-4 py-3 align-top leading-relaxed", cellIndex === 0 ? "font-bold text-navy" : "text-muted")}
                  >
                    {cell}
                  </td>
                ))}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {table.caption && <p className="border-t border-line px-4 py-2.5 text-xs text-muted">{table.caption}</p>}
    </div>
  );
}

function ExamSection({ exam, index }: { exam: TestPrepExam; index: number }) {
  const flip = index % 2 === 1;

  return (
    <section
      id={exam.slug}
      aria-labelledby={`${exam.slug}-title`}
      className={cn("section-y border-t border-line", flip ? "bg-ivory" : "bg-white")}
    >
      <div className="container-x">
        <div className="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-start lg:gap-16">
          <div className={cn(flip && "lg:order-2")}>
            <Reveal>
              <p className="eyebrow mb-4 flex items-center gap-3">
                <span className="h-px w-8 bg-gold" aria-hidden /> Test 0{index + 1}
              </p>
              <h2 id={`${exam.slug}-title`} className="text-3xl font-extrabold sm:text-4xl">
                {exam.name}
              </h2>
              {exam.headline && <p className="mt-3 font-serif text-lg italic text-gold-dark">{exam.headline}</p>}
            </Reveal>

            {exam.intro.length > 0 && (
              <Reveal delay={0.08} className="mt-6 space-y-4 text-[1.03rem] leading-[1.8] text-muted">
                {exam.intro.map((paragraph, paragraphIndex) => (
                  <p key={paragraphIndex}><RichText text={paragraph} /></p>
                ))}
              </Reveal>
            )}

            {exam.stats.length > 0 && (
              <Reveal delay={0.12} className="mt-8">
                <dl className="grid gap-px overflow-hidden rounded-[12px] border border-line bg-line sm:grid-cols-3">
                  {exam.stats.map((stat) => (
                    <div key={stat.label} className="bg-white px-4 py-4">
                      <dt className="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">{stat.label}</dt>
                      <dd className="mt-1 text-[15px] font-extrabold text-navy">{stat.value}</dd>
                    </div>
                  ))}
                </dl>
              </Reveal>
            )}
          </div>

          {exam.image && (
            <Reveal delay={0.1} className={cn("relative", flip && "lg:order-1")}>
              <div
                className={cn(
                  "absolute -top-4 hidden h-full w-full rounded-[16px] border border-gold/45 sm:block",
                  flip ? "-right-4" : "-left-4",
                )}
                aria-hidden
              />
              <SmartImage
                src={exam.image}
                alt={`Students preparing for the ${exam.name} test`}
                className="relative aspect-[4/3] rounded-[16px] shadow-card"
                sizes="(min-width:1024px) 42vw, 100vw"
              />
              <span className="absolute bottom-4 left-4 flex h-11 items-center rounded-[10px] bg-white px-4 font-serif text-lg font-semibold italic text-gold-dark shadow-card">
                {exam.name}
              </span>
            </Reveal>
          )}
        </div>

        <div className="mt-12 grid gap-6 md:grid-cols-2 lg:gap-8">
          {exam.sections.map((section, sectionIndex) => (
            <Reveal
              key={section.title}
              delay={(sectionIndex % 3) * 0.05}
              className={cn(
                "flex h-full min-w-0 flex-col rounded-[14px] border border-line bg-white p-6 shadow-card sm:p-8",
                section.table && "md:col-span-2",
              )}
            >
              <h3 className="text-xl font-extrabold">{section.title}</h3>

              {section.paragraphs && (
                <div className="mt-3 space-y-3 text-[15px] leading-relaxed text-muted">
                  {section.paragraphs.map((paragraph, paragraphIndex) => (
                    <p key={paragraphIndex}><RichText text={paragraph} /></p>
                  ))}
                </div>
              )}

              {section.bullets && (
                <ul className="mt-4 space-y-2.5">
                  {section.bullets.map((bullet, bulletIndex) => (
                    <li key={bulletIndex} className="flex gap-3 text-[15px] leading-relaxed text-ink/85">
                      <span className="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-navy text-white">
                        <Check className="h-3 w-3" strokeWidth={3} aria-hidden />
                      </span>
                      <span><RichText text={bullet} /></span>
                    </li>
                  ))}
                </ul>
              )}

              {section.table && <DataTable table={section.table} />}

              {section.notes && (
                <ol className="mt-5 space-y-2 border-t border-line pt-4 text-xs leading-relaxed text-muted">
                  {section.notes.map((note, noteIndex) => (
                    <li key={noteIndex} className="flex gap-2">
                      <span className="font-bold text-gold-dark">{noteIndex + 1}.</span>
                      <span><RichText text={note} /></span>
                    </li>
                  ))}
                </ol>
              )}
            </Reveal>
          ))}
        </div>

        <Reveal className="mt-9 flex flex-col gap-3 sm:flex-row">
          <Button to="/book-consultation" arrow>Book {exam.article} {exam.name} Consultation</Button>
          <Button to="/contact" variant="outline">Ask About {exam.name} Classes</Button>
        </Reveal>
      </div>
    </section>
  );
}

export default function TestPreparationPage() {
  usePageTitle("Test Preparation");

  const { data: content } = useApiData<TestPrepContent>("/test-prep", {
    eyebrow: TEST_PREP_PAGE.eyebrow,
    heroTitle: TEST_PREP_PAGE.heroTitle,
    heroAccent: TEST_PREP_PAGE.heroAccent,
    description: TEST_PREP_PAGE.description,
    heroImage: TEST_PREP_PAGE.heroImage,
    introEyebrow: TEST_PREP_PAGE.introEyebrow,
    intro: TEST_PREP_PAGE.intro,
    disclaimerTitle: TEST_PREP_PAGE.disclaimerTitle,
    disclaimer: TEST_PREP_PAGE.disclaimer,
    ctaTitle: TEST_PREP_PAGE.ctaTitle,
    ctaText: TEST_PREP_PAGE.ctaText,
    exams: TEST_PREP_EXAMS,
  });

  // Keep the page usable before the backend is seeded; the admin content wins as
  // soon as exams are present.
  const exams = content.exams.length > 0 ? content.exams : TEST_PREP_EXAMS;
  const eyebrow = content.eyebrow || TEST_PREP_PAGE.eyebrow;
  const heroTitle = content.heroTitle || TEST_PREP_PAGE.heroTitle;
  const heroAccent = content.heroAccent || TEST_PREP_PAGE.heroAccent;
  const description = content.description || TEST_PREP_PAGE.description;
  const heroImage = content.heroImage || TEST_PREP_PAGE.heroImage || IMG.testPrepHero;
  const introEyebrow = content.introEyebrow || TEST_PREP_PAGE.introEyebrow;
  const intro = content.intro || TEST_PREP_INTRO;
  const disclaimerTitle = content.disclaimerTitle || TEST_PREP_PAGE.disclaimerTitle;
  const disclaimer = content.disclaimer || TEST_PREP_DISCLAIMER;
  const ctaTitle = content.ctaTitle || TEST_PREP_PAGE.ctaTitle;
  const ctaText = content.ctaText || TEST_PREP_PAGE.ctaText;

  return (
    <>
      <PageHeader
        tall
        eyebrow={eyebrow}
        title={<>{heroTitle.trim()} <span className="accent">{heroAccent}</span></>}
        description={<RichText text={description} />}
        image={heroImage}
        imageAlt="Students preparing for international English and admission tests"
        crumbs={[{ label: "Home", to: "/" }, { label: "Services", to: "/services" }, { label: "Test Preparation" }]}
      />

      <section aria-label="Tests we prepare you for" className="border-b border-line bg-white">
        <div className="container-x grid gap-8 py-10 lg:grid-cols-[1fr_1.15fr] lg:items-center lg:gap-16 lg:py-12">
          <div>
            <p className="eyebrow mb-3">{introEyebrow}</p>
            <p className="max-w-xl text-[1.02rem] leading-relaxed text-muted"><RichText text={intro} /></p>
          </div>
          <nav aria-label="Jump to a test">
            <ul className="flex flex-wrap gap-2.5 lg:justify-end">
              {exams.map((exam) => (
                <li key={exam.slug}>
                  <Link
                    to={`/test-preparation#${exam.slug}`}
                    title={exam.short}
                    className="group flex h-11 items-center gap-2 rounded-[10px] border border-line bg-ivory px-4 text-sm font-bold text-navy transition-all duration-300 hover:-translate-y-0.5 hover:border-gold hover:shadow-soft"
                  >
                    {exam.name}
                    <ArrowRight className="h-3.5 w-3.5 text-gold-dark transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden />
                  </Link>
                </li>
              ))}
            </ul>
          </nav>
        </div>
      </section>

      {exams.map((exam, index) => (
        <ExamSection key={exam.slug} exam={exam} index={index} />
      ))}

      <section className="bg-white py-12 md:py-14">
        <div className="container-x">
          <Reveal className="rounded-[14px] border border-line bg-ivory p-6 sm:p-8">
            <p className="eyebrow mb-2">{disclaimerTitle}</p>
            <p className="max-w-4xl text-[15px] leading-relaxed text-muted"><RichText text={disclaimer} /></p>
          </Reveal>
        </div>
      </section>

      <div className="bg-ivory pt-10">
        <ConsultationCTA title={ctaTitle} text={<RichText text={ctaText} />} />
      </div>
    </>
  );
}
