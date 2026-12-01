import { usePageTitle } from "@/hooks/usePageTitle";
import { useSite } from "@/hooks/useSite";
import type { SiteInfo } from "@/types";
import { LegalLayout, type LegalSection } from "./LegalLayout";

const privacy = (site: SiteInfo): LegalSection[] => [
  { id: "introduction", title: "Introduction", body: [`${site.name} ("we", "us") respects your privacy. This policy explains how we may collect, use and protect personal information when you use this website.`] },
  { id: "information-we-collect", title: "Information we collect", body: ["We may collect details you provide through forms, such as your name, email address, phone number, study interests and messages.", "We may also collect limited technical information, such as browser type and pages visited, to improve the website."] },
  { id: "how-we-use", title: "How we use information", body: ["To respond to enquiries and arrange consultations.", "To provide counselling services and relevant updates you have requested.", "To improve our website and services."] },
  { id: "sharing", title: "Sharing of information", body: ["We may share information with universities or service partners only where necessary to provide services you have requested and with appropriate safeguards."] },
  { id: "data-security", title: "Data security and retention", body: ["We take reasonable steps to protect personal information. We retain information only for as long as necessary for the purposes described in this policy."] },
  { id: "your-rights", title: "Your rights", body: ["You may request access to, correction of, or deletion of your personal information, subject to applicable law."] },
  { id: "contact", title: "Contact us", body: [`For privacy questions, contact ${site.email}.`, ...(site.address ? [`Visit us at ${site.address}.`] : [])] },
];

const terms = (site: SiteInfo): LegalSection[] => [
  { id: "acceptance", title: "Acceptance of terms", body: [`By using this website, you agree to these Terms & Conditions. If you do not agree, please do not use the website.`] },
  { id: "services", title: "Our services", body: [`${site.name} provides education counselling and application support. We do not guarantee admission, scholarships or visa outcomes, as these decisions are made by universities and government authorities.`] },
  { id: "accuracy", title: "Information accuracy", body: ["Content on this website is provided for general information. Course, fee and requirement details change often and should be verified with official sources."] },
  { id: "user-responsibilities", title: "User responsibilities", body: ["You agree to provide accurate information and to use the website lawfully."] },
  { id: "intellectual-property", title: "Intellectual property", body: ["Website content, branding and design are owned by us or our licensors and may not be reproduced without permission."] },
  { id: "liability", title: "Limitation of liability", body: ["To the extent permitted by law, we are not liable for losses arising from use of this website or reliance on its content."] },
  { id: "changes", title: "Changes to these terms", body: ["We may update these terms from time to time. Continued use of the website constitutes acceptance of the updated terms."] },
  { id: "governing-law", title: "Governing law", body: ["These terms are governed by the laws of Nepal."] },
];

export function PrivacyPage() {
  usePageTitle("Privacy Policy");
  const site = useSite();
  return <LegalLayout title="Privacy Policy" crumb="Privacy Policy" updated="1 January 2026" sections={privacy(site)} />;
}

export function TermsPage() {
  usePageTitle("Terms & Conditions");
  const site = useSite();
  return <LegalLayout title="Terms & Conditions" crumb="Terms & Conditions" updated="1 January 2026" sections={terms(site)} />;
}
