import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm, usePage } from "@inertiajs/react";
import { useState } from "react";
import { AlertCircleIcon, CheckCircle2Icon } from "lucide-react";
import { Alert, AlertDescription, AlertTitle } from "@/Components/ui/alert";
import { Input } from "@/Components/ui/input";

export default function LoginNumber() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        number_phone: "",
        otp_code: "",
    });

    const handleSendOtp = (e: React.FormEvent) => {
        e.preventDefault();

        post("/sendOtp", {
            onSuccess: () => {
                setIsActive(false);
            },
        });
    };

    const handleLoginOtp = (e: React.FormEvent) => {
        e.preventDefault();

        post("/login/otp");
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        if (isActive) {
            handleSendOtp(e);
        } else {
            handleLoginOtp(e);
        }
    };

    const [isActive, setIsActive] = useState(true);

    return (
        <GuestLayout>
            <Head title="Log in" />

            {flash.error && (
                <Alert variant="destructive" className="max-w-md mb-5">
                    <AlertCircleIcon />
                    <AlertDescription>{flash.error}</AlertDescription>
                </Alert>
            )}

            {flash.success && (
                <div className="max-w-md mb-5 flex justify-center items-center w-full">
                    <Alert>
                        <CheckCircle2Icon />
                        {/* <AlertTitle>Payment successful</AlertTitle> */}
                        <AlertDescription>{flash.success}</AlertDescription>
                    </Alert>
                </div>
            )}

            <form onSubmit={handleSubmit}>
                <div>
                    <InputLabel htmlFor="number_phone" value="Number Phone" />

                    <Input
                        type="number"
                        placeholder="628xxx"
                        name="number_phone"
                        value={data.number_phone}
                        onChange={(e) =>
                            setData("number_phone", e.target.value)
                        }
                    />

                    <InputError
                        message={errors.number_phone}
                        className="mt-2"
                    />
                </div>

                <div
                    className={`mt-4 ${isActive ? "flex" : "hidden"} items-center justify-end buttOtp`}
                >
                    <PrimaryButton className="ms-4" disabled={processing}>
                        {processing ? "Sending.." : "Kirim OTP"}
                    </PrimaryButton>
                </div>

                <div className={`${isActive ? "hidden" : "block mt-5"}`}>
                    <InputLabel htmlFor="otp_code" value="OTP Code" />

                    <Input
                        type="number"
                        name="otp_code"
                        value={data.otp_code}
                        className="mt-1 block w-full"
                        autoComplete="number_phone"
                        onChange={(e) => setData("otp_code", e.target.value)}
                    />

                    <InputError message={errors.otp_code} className="mt-2" />
                </div>

                <div
                    className={`mt-4 ${isActive ? "hidden" : "flex"} items-center justify-end`}
                >
                    <PrimaryButton className="ms-4" disabled={processing}>
                        Log in
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
