import { Button } from "@/Components/ui/button";
import { buttonVariants } from "./ui/button";
import { HeroCards } from "./HeroCards";
import { Link } from "@inertiajs/react";
// import { GitHubLogoIcon } from "@radix-ui/react-icons";

export const Hero = () => {
  return (
    <section className="flex justify-center items-center py-20 md:py-52 gap-10">
      <div className="text-center space-y-6">
        <main className="text-5xl md:text-6xl font-bold">
          <h1 className="inline">
            <span className="inline bg-gradient-to-r from-[#F596D3]  to-[#D247BF] text-transparent bg-clip-text">
              Siper
            </span>{" "}
            Sistem
          </h1>{" "}
          Perizinan{" "}
          <h2 className="inline">
            Siswa
          </h2>
        </main>

        <p className="text-xl text-center text-muted-foreground md:w-10/12 mx-auto">
          Sistem perizinan siswa yang terintegrasi ke seminar, Memudahkah wali murid untuk pengajuan izin
        </p>

        <div className="flex justify-center items-center gap-2 px-32">
          <Link href="/login" className="w-full">
            <Button className="w-[100%]">Login</Button>
          </Link>

          <a
            rel="noreferrer noopener"
            href="https://wa.me/6281336886574"
            target="_blank"
            className={`w-full ${buttonVariants({
              variant: "outline",
            })}`}
          >
            Hubungi Kami
          </a>
        </div>
      </div>

      {/* Hero cards sections */}
      {/* <div className="z-10">
        <HeroCards />
      </div> */}

      {/* Shadow effect */}
      <div className="shadow"></div>
    </section>
  );
};
