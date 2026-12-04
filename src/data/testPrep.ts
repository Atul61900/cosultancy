import type { TestPrepExam } from "@/types";
import { IMG } from "./images";

/**
 * Test preparation content for the IELTS, TOEFL, GMAT, GRE and SAT pages.
 * Formats, fees and test dates change regularly — confirm current details with
 * the official test provider before registering.
 */
export const TEST_PREP_INTRO =
  "Prepare for the English-language and admission tests your university asks for. IELTS, TOEFL, GMAT, GRE and SAT classes are taught by internationally certified teachers who know the content of each test and how to help test takers aim for higher scores.";

export const TEST_PREP_DISCLAIMER =
  "Test formats, section timings, fees and dates are indicative and change from time to time. Always confirm current details with British Council, ETS, GMAC or the College Board before you register.";

/** Page-level copy. The backend serves these values from the admin editor. */
export const TEST_PREP_PAGE = {
  eyebrow: "Test preparation",
  heroTitle: "Prepare with ",
  heroAccent: "Confidence.",
  description: "IELTS, TOEFL, GMAT, GRE and SAT classes at EduCity, taught by internationally certified teachers.",
  heroImage: IMG.testPrepHero,
  introEyebrow: "Classes that fit your goals",
  intro: TEST_PREP_INTRO,
  disclaimerTitle: "Please note",
  disclaimer: TEST_PREP_DISCLAIMER,
  ctaTitle: "Let's plan your test preparation.",
  ctaText: "Tell us which test you need and the score you are aiming for, and we will recommend a study plan and class schedule.",
};

export const TEST_PREP_EXAMS: TestPrepExam[] = [
  {
    slug: "ielts",
    name: "IELTS",
    article: "an",
    short: "English proficiency for study, work and immigration",
    headline: "IELTS Classes at EduCity – Learn from Internationally Certified Teachers",
    intro: [
      "The International English Language Testing System (IELTS) is a globally recognised English proficiency test for non-native speakers. It assesses skills in Listening, Reading, Writing and Speaking, with each section scored on a band scale from 1 to 9.",
    ],
    stats: [
      { label: "Sections", value: "4 skills" },
      { label: "Band scale", value: "1 – 9" },
      { label: "Modules", value: "Academic & General" },
    ],
    image: IMG.library,
    sections: [
      {
        title: "Types of IELTS Preparation Courses",
        bullets: [
          "Academic Training Module – for students planning to pursue higher education abroad.",
          "General Training Module – for those seeking immigration or professional training overseas.",
        ],
      },
      {
        title: "Where is IELTS Recognised?",
        paragraphs: [
          "IELTS is accepted by universities and institutions in the UK, Australia, Canada and New Zealand. In the United States, it is increasingly recognised as an alternative to TOEFL.",
        ],
      },
      {
        title: "Which IELTS Module Should You Take?",
        bullets: [
          "Academic IELTS – suitable for students aiming for higher education.",
          "General Training IELTS – required for immigration or non-academic training in Australia, Canada and New Zealand.",
        ],
      },
      {
        title: "IELTS Test Dates & Locations",
        bullets: [
          "Tests are conducted by the British Council at centres in Kathmandu, Pokhara, Chitwan and other cities.",
          "The Speaking module may be scheduled up to a week before or after the other sections.",
        ],
      },
    ],
  },
  {
    slug: "toefl",
    name: "TOEFL",
    article: "a",
    short: "Internet-based and paper-based English testing",
    headline: "TOEFL Classes at EduCity – Learn from Internationally Certified Teachers",
    intro: [
      "The Test of English as a Foreign Language (TOEFL) evaluates the English proficiency of non-native speakers. It is available in two formats: the Internet-Based Test (iBT) and the Paper-Based Test (pBT).",
    ],
    stats: [
      { label: "Score validity", value: "2 years" },
      { label: "Accepted by", value: "6,000+ institutions" },
      { label: "Test dates", value: "Up to 50 a year" },
    ],
    image: IMG.library2,
    sections: [
      {
        title: "TOEFL Test Formats",
        bullets: [
          "Internet-Based Test (iBT) – assesses four key skills: Listening, Reading, Writing and Speaking.",
          "Paper-Based Test (pBT) – available in areas without iBT and evaluates Listening Comprehension, Structure and Written Expression, and Reading Comprehension.",
        ],
        paragraphs: [
          "Both versions are available in Nepal, and TOEFL scores remain valid for two years.",
        ],
      },
      {
        title: "Why Take the TOEFL Test?",
        bullets: [
          "TOEFL is accepted by over 6,000 institutions in 110 countries.",
          "Test dates are available 50 times a year.",
          "Results are released within 10–15 days.",
          "Many government agencies, licensing bodies and scholarship programmes require TOEFL scores.",
          "The Speaking section is reviewed by 3 to 4 proctors, ensuring fair evaluation.",
        ],
      },
      {
        title: "Who Should Take the TOEFL Test?",
        paragraphs: [
          "Non-native English speakers at the 11th-grade level or above should take TOEFL to prove their English proficiency before starting academic programmes.",
          "Some applicants may be exempt from TOEFL if they:",
        ],
        bullets: [
          "Hold degrees or diplomas from institutions in English-speaking countries.",
          "Completed at least two years of study in English.",
          "Are transferring from institutions in the US or Canada.",
          "Have taken TOEFL within the past two years.",
          "Studied in an English-medium institution in an English-speaking country for two years.",
        ],
      },
    ],
  },
  {
    slug: "gmat",
    name: "GMAT",
    article: "a",
    short: "Graduate management admission for business schools",
    headline: "GMAT preparation for graduate business programmes",
    intro: [
      "EduCity offers excellent Graduate Management Admission Test (GMAT) preparation training to students who intend to study and win scholarships, assistantships or fellowships at business colleges or universities in the US at graduate level.",
      "Our teachers are both familiar with the content of the test and are skilled and competent to help test takers get higher scores.",
      "The Graduate Management Admission Test, or GMAT, is an important part of the business school application process. The GMAT is a multiple-choice, computer-based and computer-adaptive standardised exam that is often required for admission to graduate business programmes (MBA) globally.",
    ],
    stats: [
      { label: "Total time", value: "3 hr 30 min" },
      { label: "Sections", value: "4" },
      { label: "Optional breaks", value: "2" },
    ],
    image: IMG.counsellor,
    sections: [
      {
        title: "GMAT Structure",
        paragraphs: [
          "The test takes 3 hours and 30 minutes to complete along with two optional breaks. The GMAT has four sections of questions:",
        ],
        bullets: [
          "Analytical Writing Assessment – measures your ability to think critically and to communicate your ideas.",
          "Integrated Reasoning – measures your ability to analyse data and evaluate information presented in multiple formats.",
          "Quantitative Reasoning – measures your ability to analyse data and draw conclusions using reasoning skills.",
          "Verbal Reasoning – measures your ability to read and understand written material, to evaluate arguments and to correct written material to conform to standard written English.",
        ],
      },
      {
        title: "GMAT Section Breakdown",
        table: {
          columns: ["Test section", "Time limit / questions", "Question types", "Score range"],
          rows: [
            ["Analytical Writing Assessment", "30 minutes · 1 question", "Analysis of an Argument", "0–6 (in 0.5-point increments)"],
            ["Integrated Reasoning", "30 minutes · 12 questions", "Graphics Interpretation, Table Analysis, Multi-source Reasoning, Two-part Analysis", "1–8 (in 1-point increments)"],
            ["Quantitative Reasoning", "62 minutes · 31 questions", "Data Sufficiency, Problem Solving", "6–51 (in 1-point increments)"],
            ["Verbal Reasoning", "65 minutes · 36 questions", "Reading Comprehension, Critical Reasoning, Sentence Correction", "6–51 (in 1-point increments)"],
          ],
          caption: "Section order and timing follow the test-maker's current published format.",
        },
      },
      {
        title: "Flexibility",
        paragraphs: [
          "Students have the flexibility to choose the exam section order from the three options below:",
        ],
        bullets: [
          "Analytical Writing Assessment, Integrated Reasoning, Quantitative, Verbal",
          "Verbal, Quantitative, Integrated Reasoning, Analytical Writing Assessment",
          "Quantitative, Verbal, Integrated Reasoning, Analytical Writing Assessment",
        ],
      },
    ],
  },
  {
    slug: "gre",
    name: "GRE",
    article: "a",
    short: "General and subject tests for graduate study",
    headline: "Graduate Record Examination (GRE) preparation at EduCity",
    intro: [
      "EduCity offers excellent GRE preparation training to students who intend to study and win scholarships, assistantships or fellowships at graduate-level colleges or universities in the US.",
      "Our teachers are both familiar with the content of the test and are skilled and competent to help test takers get higher scores.",
    ],
    stats: [
      { label: "Total time", value: "About 3 hr 45 min" },
      { label: "Sections", value: "6" },
      { label: "Subject tests", value: "4 fields" },
    ],
    image: IMG.studentsStairs,
    sections: [
      {
        title: "Types of GRE Exams in Nepal",
        paragraphs: ["There are mainly two types of GRE exams conducted in Nepal. These are:"],
        bullets: ["GRE General Test", "GRE Subject Test"],
      },
      {
        title: "GRE General Test Structure",
        paragraphs: [
          "In order to enroll in a master's programme, doctoral programme or a law programme overseas, students take the GRE General Test. This GRE exam evaluates students' quantitative reasoning, analytical writing, verbal reasoning and critical thinking skills. Most of these skills are developed gradually during schooling and are not specific to any particular subject or field of study. Hence, the GRE aligns with the required skills for successfully enrolling in on-demand graduate programmes, including Law and Business, from top-ranked institutions across the world.",
          "For the GRE General Test, the total test time is about 3 hours and 45 minutes. There are 6 sections, and the structure is given below:",
        ],
        table: {
          columns: ["Measure", "Number of questions", "Allotted time"],
          rows: [
            ["Analytical Writing (one section with two separately timed tasks)", "One “Analyze an Issue” task and one “Analyze an Argument” task", "30 minutes per task"],
            ["Verbal Reasoning (two sections)", "20 questions per section", "30 minutes per section"],
            ["Quantitative Reasoning (two sections)", "20 questions per section", "35 minutes per section"],
            ["Break", "—", "10 minutes"],
            ["Unscored¹", "Varies", "Varies"],
            ["Research²", "Varies", "Varies"],
          ],
        },
        notes: [
          "An unidentified unscored section that does not count toward your score may be included and may appear in any order after the Analytical Writing section. Questions in the unscored section are being tried out either for possible use in future tests or to ensure that scores on new editions of the test are comparable to scores from earlier editions.",
          "An identified research section that does not count toward your score may be included in place of the unscored section. The research section will always appear at the end of the test. Questions in this section are included for ETS research purposes.",
        ],
      },
      {
        title: "GRE Subject Tests",
        paragraphs: [
          "GRE Subject Tests help students prove their in-depth knowledge in a particular field before going abroad to pursue a graduate degree. This is for students who have an undergraduate major or extensive background in one of the following subject areas:",
        ],
        bullets: ["Chemistry", "Mathematics", "Physics", "Psychology"],
      },
    ],
  },
  {
    slug: "sat",
    name: "SAT",
    article: "an",
    short: "Undergraduate admission testing for US colleges",
    headline: "Scholastic Aptitude Test (SAT) at EduCity Pvt. Ltd.",
    intro: [
      "EduCity offers excellent Scholastic Aptitude Test (SAT) preparation training to students who intend to study in US colleges or universities at undergraduate level.",
    ],
    stats: [
      { label: "Without essay", value: "3 hr 10 min" },
      { label: "With essay", value: "4 hours" },
      { label: "Main sections", value: "2" },
    ],
    image: IMG.graduation,
    sections: [
      {
        title: "SAT Format",
        paragraphs: ["There are two main sections in the SAT:"],
        bullets: ["Evidence-Based Reading and Writing", "Mathematics"],
        table: {
          columns: ["Section", "Sub-section", "No. of questions", "Time"],
          rows: [
            ["Evidence-based reading and writing", "Reading", "52 (from 5 passages)", "65 minutes"],
            ["Evidence-based reading and writing", "Writing and Language", "44 (from 4 passages)", "35 minutes"],
            ["Break", "—", "—", "10 minutes"],
            ["Mathematics", "Without calculator", "20", "25 minutes"],
            ["Mathematics", "With calculator", "38", "55 minutes"],
          ],
        },
      },
      {
        title: "SAT Test Detailed Format",
        paragraphs: [
          "The duration of the SAT is 3 hours and 10 minutes without the essay and 4 hours with the essay. It evaluates your skills in three major areas: Math, Critical Reading and Writing.",
        ],
        bullets: [
          "The SAT reading segment comprises reading sentences and passages.",
          "The SAT writing segment includes multiple-choice questions and a short essay.",
          "The SAT math segment comprises questions on probability and statistics, arithmetic operations, geometry and algebra.",
          "Despite most questions being multiple choice, candidates are also asked to draft an essay to evaluate their writing and language skills. The SAT format also evaluates students' critical thinking skills to determine their ability to manage and survive in an overseas institution.",
          "The SAT is ideally taken by students who have completed their schooling and are looking to pursue an undergraduate course overseas. One of the advantages of taking the SAT in Nepal is that it projects the skills and knowledge you have gained throughout your schooling, including solving issues, thinking and communicating effectively with fellow students.",
        ],
      },
    ],
  },
];
