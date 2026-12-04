import type { FaqItem, NavItem, Service, TeamMember, Testimonial } from "@/types";
import { IMG, img } from "./images";

export const NAV_LINKS: NavItem[] = [
  { label: "Home", to: "/" },
  { label: "Universities", to: "/universities" },
  { label: "Courses", to: "/courses" },
  { label: "About Us", to: "/about" },
  { label: "Contact", to: "/contact" },
];

export const SERVICE_NAV: NavItem[] = [
  { label: "Career Counselling", to: "/services#career-counselling" },
  { label: "University Selection", to: "/services#university-selection" },
  { label: "Application Assistance", to: "/services#application-assistance" },
  { label: "Visa Guidance", to: "/services#visa-guidance" },
  { label: "Test Preparation", to: "/test-preparation" },
  { label: "Scholarship Guidance", to: "/services#scholarship-guidance" },
];

export const WHY_CHOOSE = [
  { n: "01", title: "Personalized Counselling", text: "Get guidance based on your academic background, goals, and budget." },
  { n: "02", title: "University Selection", text: "Find universities and courses that match your future ambitions." },
  { n: "03", title: "Application Assistance", text: "Receive support throughout your application process." },
  { n: "04", title: "Visa Guidance", text: "Understand the documentation and application process." },
];

export const PROCESS = [
  { n: "01", title: "Discover", text: "Understand your goals and academic background." },
  { n: "02", title: "Plan", text: "Choose your destination, course, and university." },
  { n: "03", title: "Apply", text: "Prepare and submit your application." },
  { n: "04", title: "Prepare", text: "Get assistance with documentation and visa guidance." },
  { n: "05", title: "Depart", text: "Prepare for your international education journey." },
];

// DEMO CONTENT – sample testimonials with fictional names. Replace with real, consented testimonials.
export const TESTIMONIALS: Testimonial[] = [
  {
    id: "t1",
    name: "Aastha Rai",
    destination: "Australia",
    code: "au",
    university: "University of Melbourne",
    quote:
      "I arrived with a dozen questions and left my first session with a clear plan. The counsellors explained each step so calmly that the whole process felt manageable.",
    image: img(8720868, 800, 1000),
  },
  {
    id: "t2",
    name: "Sagar Adhikari",
    destination: "Canada",
    code: "ca",
    university: "University of Toronto",
    quote:
      "What I valued most was honest advice. They compared my options openly, including costs, and never pushed me towards a choice I wasn't comfortable with.",
    image: img(20139545, 800, 1000),
  },
  {
    id: "t3",
    name: "Nisha Gurung",
    destination: "United Kingdom",
    code: "gb",
    university: "University of Manchester",
    quote:
      "Help with my personal statement made a real difference. I felt supported at every stage, from document checklists to pre-departure preparation.",
    image: img(29665809, 800, 1000),
  },
  {
    id: "t4",
    name: "Prabin Shrestha",
    destination: "Germany",
    code: "de",
    university: "Heidelberg University",
    quote:
      "Germany felt complicated from home. The team broke down language requirements and paperwork into simple steps I could follow.",
    image: img(15272950, 800, 1000),
  },
];

export const SERVICES: Service[] = [
  {
    slug: "career-counselling",
    title: "Career Counselling",
    short: "Clarify your goals and match them with the right study path.",
    image: IMG.svcCareer,
    intro:
      "Studying abroad is a major decision. Our one-to-one counselling sessions help you connect your interests, strengths and career goals with the right subject areas and destinations.",
    benefits: ["Personalised profile review", "Subject and career-pathway mapping", "Honest discussion of budget and expectations"],
    steps: ["Share your background and interests", "Explore suitable fields and destinations", "Receive a written summary of recommended next steps"],
  },
  {
    slug: "university-selection",
    title: "University Selection",
    short: "A balanced shortlist built around your profile, not a template.",
    image: IMG.svcSelection,
    intro:
      "With hundreds of institutions to consider, a focused shortlist saves time and improves your chances of finding a good fit. We compare universities by course content, location, cost and entry requirements.",
    benefits: ["Shortlist across ambitious, realistic and safe options", "Clear comparison of courses and costs", "Guidance on intakes and deadlines"],
    steps: ["Define priorities together", "Review course and university options", "Finalise your application list"],
  },
  {
    slug: "application-assistance",
    title: "Application Assistance",
    short: "Structured support from documents to submission.",
    image: IMG.svcApplication,
    intro:
      "A well-prepared application tells your story clearly. Our team helps you gather documents, structure statements of purpose and submit applications accurately and on time.",
    benefits: ["Document checklists tailored to each university", "Feedback on statements and CVs", "Application tracking and follow-up"],
    steps: ["Prepare documents and statements", "Review and refine each application", "Submit and monitor progress"],
  },
  {
    slug: "visa-guidance",
    title: "Visa Documentation Guidance",
    short: "Understand documentation requirements and prepare with confidence.",
    image: IMG.svcVisa,
    intro:
      "Visa requirements differ by country and change over time. We help you understand official documentation requirements and organise your paperwork. We do not guarantee visa outcomes, as decisions rest solely with the relevant authorities.",
    benefits: ["Up-to-date documentation checklists", "Support organising financial and academic documents", "Preparation for common interview topics where applicable"],
    steps: ["Review official requirements together", "Collect and organise documents", "Final review before you apply"],
  },
  {
    slug: "scholarship-guidance",
    title: "Scholarship Guidance",
    short: "Discover funding opportunities that you may be eligible for.",
    image: IMG.svcScholarship,
    intro:
      "Scholarships can ease the cost of study, but each has its own criteria and deadlines. We help you identify potential opportunities and prepare strong, timely applications. Scholarships are never guaranteed.",
    benefits: ["Overview of institutional and external funding options", "Deadline tracking", "Help preparing essays and supporting material"],
    steps: ["Identify scholarships matching your profile", "Prepare materials and references", "Apply before deadlines"],
  },
  {
    slug: "pre-departure-support",
    title: "Pre-Departure Support",
    short: "Practical preparation so you arrive confident and ready.",
    image: IMG.svcDeparture,
    intro:
      "Before you fly, there is much to organise, from accommodation and travel to budgeting and cultural expectations. Our pre-departure sessions help you land prepared.",
    benefits: ["Accommodation and travel planning tips", "Budgeting and banking basics", "Cultural orientation and safety information"],
    steps: ["Join a pre-departure briefing", "Complete your readiness checklist", "Connect with other departing students"],
  },
];

export const TEST_PREP = {
  title: "Test Preparation",
  text: "Prepare for IELTS, TOEFL, GMAT, GRE and SAT with internationally certified teachers. Explore test formats, modules, dates and class options on our Test Preparation page.",
  image: IMG.svcTest,
  to: "/test-preparation",
  tests: ["IELTS", "TOEFL", "GMAT", "GRE", "SAT"],
};

// DEMO PROFILES – editable names and positions.
export const TEAM: TeamMember[] = [
  { name: "Rajan Thapa", role: "Founder & Managing Director", bio: "Demo profile. Leads strategy and university partnerships.", image: img(17582358, 700, 860) },
  { name: "Ananya Sharma", role: "Head of Counselling", bio: "Demo profile. Guides students through destination and course selection.", image: img(1181521, 700, 860) },
  { name: "Sushma Karki", role: "Visa & Documentation Lead", bio: "Demo profile. Oversees documentation checklists and compliance.", image: img(8559932, 700, 860) },
  { name: "Bikash Gurung", role: "University Relations Manager", bio: "Demo profile. Coordinates with partner institutions.", image: img(37148308, 700, 860) },
];

export const VALUES = [
  { title: "Integrity", text: "Honest, transparent advice, even when it is not what you hoped to hear." },
  { title: "Student First", text: "Every recommendation is based on your goals, never on targets." },
  { title: "Clarity", text: "Plain language, clear timelines and no hidden steps." },
  { title: "Care", text: "Support that continues long after the application is submitted." },
];

export const FAQ_CATEGORIES = [
  "General Questions",
  "Study Destinations",
  "University Applications",
  "Documentation",
  "Visa Guidance",
  "Consultation",
] as const;

// Sample FAQ content – editable. No outcome guarantees are made.
export const FAQS: FaqItem[] = [
  { category: "General Questions", q: "What does an education consultancy do?", a: "We help students explore study options abroad, shortlist universities, prepare applications and understand documentation requirements. Final decisions on admission and visas are made by universities and government authorities." },
  { category: "General Questions", q: "Do you charge for your services?", a: "Your initial counselling session is a sample free offering that can be edited. Details of any service fees are shared transparently before you commit to anything." },
  { category: "General Questions", q: "How early should I begin planning?", a: "Ideally 9–12 months before your intended start date. This leaves time for language tests, documents and applications." },
  { category: "Study Destinations", q: "How do I choose the right country?", a: "Compare course availability, costs, language requirements, climate and lifestyle. We help you weigh each factor against your own goals." },
  { category: "Study Destinations", q: "Can I study in English in non-English-speaking countries?", a: "Yes, countries such as Germany, Japan and South Korea offer English-taught programs, though the range is smaller than in English-speaking countries." },
  { category: "Study Destinations", q: "Which destination is the most affordable?", a: "Costs depend on tuition, city and lifestyle. We provide a comparison sheet during counselling, based on current published information." },
  { category: "University Applications", q: "How many universities should I apply to?", a: "Most students apply to a balanced list of ambitious, realistic and safe options. The ideal number depends on the destination and course." },
  { category: "University Applications", q: "Can you guarantee admission?", a: "No. Admission decisions belong to the universities. We help you prepare the strongest application possible." },
  { category: "University Applications", q: "What is a statement of purpose?", a: "It is a short essay explaining your academic background, goals and why you chose a course and university. We provide feedback on drafts." },
  { category: "Documentation", q: "Which documents will I typically need?", a: "Commonly requested documents include transcripts, certificates, passport, English-test results, references and a statement of purpose. Requirements differ by university and country." },
  { category: "Documentation", q: "Do documents need to be translated?", a: "Some countries and institutions request certified translations. We will advise based on the institution's current policy." },
  { category: "Documentation", q: "How should I organise my documents?", a: "We provide a digital checklist and folder structure so you can track what is complete and what is pending." },
  { category: "Visa Guidance", q: "Do you guarantee visa approval?", a: "No. Visa decisions are made solely by the relevant government authorities. We support you in understanding official requirements and preparing documents accurately." },
  { category: "Visa Guidance", q: "Where can I find official visa information?", a: "We direct you to the official government websites for each country so that you always see the latest requirements." },
  { category: "Visa Guidance", q: "Will you help me prepare for a visa interview?", a: "Where an interview is part of the process, we can share general preparation tips. We cannot predict questions or outcomes." },
  { category: "Consultation", q: "How do I book a consultation?", a: "Use the Book a Consultation page to share your preferences. Our team will receive your request and contact you to arrange a time." },
  { category: "Consultation", q: "Can I meet online?", a: "Yes. You can choose between in-person and online consultation types when you submit a request." },
  { category: "Consultation", q: "What should I bring to my first session?", a: "Bring your latest transcripts, any English-test results and a list of questions. It is fine if you don't have everything yet." },
];

export const CONTACT_FAQS: FaqItem[] = FAQS.filter((f) =>
  ["Do you charge for your services?", "Can I meet online?", "How do I book a consultation?", "What should I bring to my first session?"].includes(f.q),
);
