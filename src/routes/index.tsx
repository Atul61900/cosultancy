import { BrowserRouter, HashRouter, Route, Routes } from "react-router-dom";
import { RedirectIfAuthenticated, RequireAuth } from "@/components/RequireAuth";
import { Layout } from "@/components/layout/Layout";
import HomePage from "@/pages/Home/HomePage";
import DestinationsPage from "@/pages/Destinations/DestinationsPage";
import DestinationDetailPage from "@/pages/Destinations/DestinationDetailPage";
import UniversitiesPage from "@/pages/Universities/UniversitiesPage";
import UniversityDetailPage from "@/pages/Universities/UniversityDetailPage";
import CoursesPage from "@/pages/Courses/CoursesPage";
import CourseDetailPage from "@/pages/Courses/CourseDetailPage";
import ServicesPage from "@/pages/Services/ServicesPage";
import TestPreparationPage from "@/pages/TestPreparation/TestPreparationPage";
import AboutPage from "@/pages/About/AboutPage";
import BookingPage from "@/pages/Booking/BookingPage";
import { BookingsPage, ProfilePage } from "@/pages/Auth/AccountPages";
import { ForgotPasswordPage, LoginPage, RegisterPage, ResetPasswordPage } from "@/pages/Auth/AuthPages";
import ContactPage from "@/pages/Contact/ContactPage";
import FaqPage from "@/pages/FAQ/FaqPage";
import { PrivacyPage, TermsPage } from "@/pages/Legal/LegalPages";
import { ScholarshipFinderPage } from "@/pages/ScholarshipFinder/ScholarshipFinderPage";
import { ShortlistPage } from "@/pages/Shortlist/ShortlistPage";
import { ApplyPage } from "@/pages/Apply/ApplyPage";
import { DashboardPage } from "@/pages/Dashboard/DashboardPage";
import { ExplorerPage } from "@/pages/Explorer/ExplorerPage";
import { DocumentChecklistPage } from "@/pages/DocumentChecklist/DocumentChecklistPage";
import { MyDocumentsPage } from "@/pages/MyDocuments/MyDocumentsPage";
import { AcademicProfilePage } from "@/pages/AcademicProfile/AcademicProfilePage";
import { StudyCostCalculatorPage } from "@/pages/StudyCostCalculator/StudyCostCalculatorPage";
import { StudyDestinationFinderPage } from "@/pages/StudyDestinationFinder/StudyDestinationFinderPage";
import NotFoundPage from "@/pages/NotFoundPage";

/**
 * `npm run dev` uses clean URLs (/destinations). The single-file production build uses hash URLs
 * (#/destinations) so it works from any host or path. Set VITE_ROUTER=browser to force clean URLs
 * when deploying behind a server with an SPA fallback (e.g. Laravel).
 */
const Router = import.meta.env.DEV || import.meta.env.VITE_ROUTER === "browser" ? BrowserRouter : HashRouter;

export function AppRoutes() {
  // Dev uses BrowserRouter but generated reset links are hash URLs so single-file builds work too.
  const hashReset = window.location.hash.startsWith("#/reset-password");

  return (
    <Router>
      <Routes>
        <Route element={<Layout />}>
          <Route index element={hashReset ? <ResetPasswordPage /> : <HomePage />} />
          <Route path="destinations" element={<DestinationsPage />} />
          <Route path="destinations/:slug" element={<DestinationDetailPage />} />
          <Route path="explorer" element={<ExplorerPage />} />
          <Route path="universities" element={<UniversitiesPage />} />
          <Route path="universities/:slug" element={<UniversityDetailPage />} />
          <Route path="shortlist" element={<ShortlistPage />} />
          <Route path="courses" element={<CoursesPage />} />
          <Route path="courses/:slug" element={<CourseDetailPage />} />
          <Route path="services" element={<ServicesPage />} />
          <Route path="test-preparation" element={<TestPreparationPage />} />
          <Route path="about" element={<AboutPage />} />
          <Route path="document-checklist" element={<DocumentChecklistPage />} />
          <Route path="scholarship-finder" element={<ScholarshipFinderPage />} />
          <Route path="study-destination-finder" element={<StudyDestinationFinderPage />} />
          <Route path="study-cost-calculator" element={<StudyCostCalculatorPage />} />
          <Route element={<RequireAuth />}>
            <Route path="profile" element={<ProfilePage />} />
            <Route path="bookings" element={<BookingsPage />} />
            <Route path="my-documents" element={<MyDocumentsPage />} />
            <Route path="academic-profile" element={<AcademicProfilePage />} />
            <Route path="dashboard" element={<DashboardPage />} />
            <Route path="apply" element={<ApplyPage />} />
            {/* Login and a submitted requirement form are both required to book. */}
            <Route path="book-consultation" element={<BookingPage />} />
          </Route>
          <Route element={<RedirectIfAuthenticated />}>
            <Route path="login" element={<LoginPage />} />
            <Route path="register" element={<RegisterPage />} />
          </Route>
          <Route path="forgot-password" element={<ForgotPasswordPage />} />
          <Route path="reset-password" element={<ResetPasswordPage />} />
          <Route path="contact" element={<ContactPage />} />
          <Route path="faq" element={<FaqPage />} />
          <Route path="privacy-policy" element={<PrivacyPage />} />
          <Route path="terms-and-conditions" element={<TermsPage />} />
          <Route path="*" element={<NotFoundPage />} />
        </Route>
      </Routes>
    </Router>
  );
}
