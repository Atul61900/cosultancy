export type CountryCode = "au" | "gb" | "us" | "ca" | "nz" | "jp" | "kr" | "de" | "np";
export type Region = "Asia" | "Europe" | "North America" | "Oceania";
export type StudyLevel = "Foundation" | "Diploma" | "Bachelor's" | "Master's" | "PhD";
export type Subject =
  | "Business & Management"
  | "Information Technology"
  | "Engineering"
  | "Health Sciences"
  | "Hospitality & Tourism"
  | "Social Sciences"
  | "Arts & Design"
  | "Science";

export interface FaqItem {
  q: string;
  a: string;
  category?: string;
}

export interface SiteInfo {
  name: string;
  shortName: string;
  tagline: string;
  description: string | null;
  email: string | null;
  phone: string | null;
  mobile: string | null;
  website: string | null;
  address: string | null;
  addressNote: string | null;
  openingStatus: string | null;
  ratingLabel: string | null;
  hours: { days: string; time: string }[];
  social: { label: string; href: string }[];
}

export interface Destination {
  slug: string;
  name: string;
  code: CountryCode;
  region: Region;
  tagline: string;
  summary: string;
  image: string;
  heroImage: string;
  imageAlt: string;
  fields: Subject[];
  intro: string[];
  why: { title: string; text: string }[];
  admission: string[];
  studentLife: { text: string; points: string[] };
  quickFacts: { label: string; value: string }[];
  tuitionFees?: string | null;
  livingExpenses?: string | null;
  languageRequirements?: string | null;
  cities?: string[];
  faqs: FaqItem[];
}

export interface University {
  slug: string;
  name: string;
  destination: string; // destination slug
  country: string;
  code: CountryCode;
  city: string;
  type: "Public" | "Private";
  levels: StudyLevel[];
  fields: Subject[];
  image: string;
  imageCaption?: string;
  overview: string;
  programs: string[];
  tuitionFee?: string | null;
  admission: string[];
  location: string;
  gallery: string[];
}

export interface Course {
  slug: string;
  title: string;
  subject: Subject;
  level: StudyLevel;
  destinations: string[]; // destination slugs
  summary: string;
  duration: string;
  careers: string[];
  modules: string[];
}

export interface Testimonial {
  id: string;
  name: string;
  destination: string;
  code: CountryCode;
  university: string;
  quote: string;
  image: string;
}

export interface Service {
  slug: string;
  title: string;
  short: string;
  image: string;
  intro: string;
  benefits: string[];
  steps: string[];
}

/* ------------------------------------------------------------------ *
 * Test preparation (IELTS, TOEFL, GMAT, GRE, SAT)
 * ------------------------------------------------------------------ */

export interface TestPrepTable {
  columns: string[];
  rows: string[][];
  caption?: string;
}

export interface TestPrepSection {
  title: string;
  paragraphs?: string[];
  bullets?: string[];
  table?: TestPrepTable;
  /** Footnotes for tables marked with superscript numbers. */
  notes?: string[];
}

export interface TestPrepStat {
  label: string;
  value: string;
}

export interface TestPrepExam {
  slug: string;
  name: string;
  /** Indefinite article for the test name: "an IELTS", "a TOEFL", "an SAT". */
  article: "a" | "an";
  short: string;
  headline: string;
  intro: string[];
  stats: TestPrepStat[];
  image: string;
  sections: TestPrepSection[];
}

/** Page-level copy and exam content served by GET /api/test-prep. */
export interface TestPrepContent {
  eyebrow: string | null;
  heroTitle: string | null;
  heroAccent: string | null;
  description: string | null;
  heroImage: string | null;
  introEyebrow: string | null;
  intro: string | null;
  disclaimerTitle: string | null;
  disclaimer: string | null;
  ctaTitle: string | null;
  ctaText: string | null;
  exams: TestPrepExam[];
}

export interface TeamMember {
  name: string;
  role: string;
  bio: string;
  image: string;
}

export interface NavItem {
  label: string;
  to: string;
}

export interface AuthUser {
  id: number;
  name: string;
  email: string;
  phone: string | null;
  role: "student" | "admin";
  interested_country: string | null;
  email_verified_at: string | null;
  created_at: string | null;
}

export interface LoginPayload {
  email: string;
  password: string;
  remember: boolean;
}

export interface RegisterPayload {
  name: string;
  email: string;
  phone: string;
  password: string;
  confirm: string;
  interested_country: string;
}

export interface ResetPasswordPayload {
  token: string;
  email: string;
  password: string;
  password_confirmation: string;
}

export interface BookingPayload {
  full_name: string;
  email: string;
  phone: string;
  interested_country: string;
  study_level: string;
  preferred_field: string;
  preferred_date: string;
  preferred_time: string;
  consultation_type: string;
  message: string;
}

export interface BookingRecord {
  id: number;
  full_name: string;
  email: string;
  phone: string;
  interested_country: string;
  study_level: string;
  preferred_field: string;
  preferred_date: string;
  preferred_time: string;
  consultation_type: string;
  message: string | null;
  status: "pending" | "confirmed" | "completed" | "cancelled";
  created_at: string | null;
}

export interface BookingEligibilityMissingItem {
  key: string;
  label: string;
  required: boolean;
}

/**
 * Whether the signed-in student may book a consultation. Booking opens only
 * after the academic requirement form has been submitted with its required
 * details.
 */
export interface BookingEligibility {
  can_book: boolean;
  reason: "profile_missing" | "profile_incomplete" | null;
  message: string | null;
  missing: BookingEligibilityMissingItem[];
}

export interface ContactPayload {
  name: string;
  email: string;
  phone: string;
  subject: string;
  message: string;
}

export interface ChatbotConversationTurn {
  role: "user" | "assistant";
  content: string;
}

export interface ChatbotResponse {
  message: string;
  source: "ai" | "knowledge" | "development" | "error";
}

/* ------------------------------------------------------------------ *
 * Student academic requirements profile
 * ------------------------------------------------------------------ */

export type AcademicReviewStatus = "pending_review" | "under_review" | "reviewed";

export interface AcademicProfileMissingItem {
  key: string;
  label: string;
  required: boolean;
}

export interface AcademicProfileCompletion {
  percentage: number;
  missing: AcademicProfileMissingItem[];
}

export interface AcademicProfile {
  id: number;
  education_level: string | null;
  institution_name: string | null;
  course_major: string | null;
  see_gpa: number | null;
  plus_two_gpa: number | null;
  bachelor_gpa: number | null;
  masters_gpa: number | null;
  graduation_year: number | null;
  academic_backlogs: number | null;
  study_gap_years: number | null;
  english_test_status: string | null;
  english_test: string | null;
  english_test_date: string | null;
  ielts_overall: number | null;
  ielts_listening: number | null;
  ielts_reading: number | null;
  ielts_writing: number | null;
  ielts_speaking: number | null;
  pte_score: number | null;
  toefl_score: number | null;
  duolingo_score: number | null;
  preferred_country: string | null;
  preferred_university: string | null;
  preferred_course: string | null;
  desired_degree_level: string | null;
  preferred_intake: string | null;
  preferred_city: string | null;
  tuition_budget: string | null;
  status: AcademicReviewStatus;
  reviewed_at: string | null;
  created_at: string | null;
  updated_at: string | null;
}

export interface AcademicProfileOptions {
  education_levels: string[];
  degree_levels: string[];
  english_tests: Record<string, string>;
  english_test_statuses: Record<string, string>;
  review_statuses: Record<string, string>;
}

export interface AcademicProfileResponse {
  profile: AcademicProfile | null;
  completion: AcademicProfileCompletion;
  options: AcademicProfileOptions;
}

