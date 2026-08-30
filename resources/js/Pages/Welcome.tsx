import { About } from "@/Components/About";
import { Cta } from "@/Components/Cta";
import { FAQ } from "@/Components/FAQ";
import { Features } from "@/Components/Features";
import { Footer } from "@/Components/Footer";
import { Hero } from "@/Components/Hero";
import { HowItWorks } from "@/Components/HowItWorks";
import { Navbar } from "@/Components/Navbar";
import { Newsletter } from "@/Components/Newsletter";
import { Pricing } from "@/Components/Pricing";
import { ScrollToTop } from "@/Components/ScrollToTop";
import { Services } from "@/Components/Services";
import { Sponsors } from "@/Components/Sponsors";
import { Team } from "@/Components/Team";
import { Testimonials } from "@/Components/Testimonials";
import { Head } from "@inertiajs/react";
// import "./App.css";

export default function Welcome() {
    return (
        <>
            <Head title="SIPER - Sistem Perizinan Siswa By SKANIGA" />
            <Navbar />
            <Hero />
            <Sponsors />
            <About />
            <HowItWorks />
            <Features />
            <Services />
            <Cta />
            <Testimonials />
            <Team />
            <Pricing />
            <Newsletter />
            <FAQ />
            <Footer />
            <ScrollToTop />
        </>
    );
}
