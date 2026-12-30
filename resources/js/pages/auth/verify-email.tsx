// Components
import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { FormEventHandler } from 'react';

import { Button } from '@/components/ui/button';
import AuthLayout from '@/layouts/auth-layout';

export default function VerifyEmail({ status }: { status?: string }) {
    const { post, processing } = useForm({});

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        post(route('verification.send'));
    };

    return (
        <AuthLayout title="تأكيد البريد الإلكتروني" description="افتح رابط التحقق الذي أرسلناه إلى بريدك الإلكتروني.">
            <Head title="تأكيد البريد الإلكتروني" />

            {status === 'verification-link-sent' && (
                <div role="status" className="masar-alert masar-alert-success text-sm">
                    أُرسل رابط تحقق جديد إلى بريدك الإلكتروني.
                </div>
            )}

            <form onSubmit={submit} className="space-y-6 text-center">
                <Button type="submit" disabled={processing} aria-busy={processing}>
                    {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                    إعادة إرسال رابط التحقق
                </Button>

                <Button type="submit" form="masar-logout" variant="outline" className="mx-auto flex">
                    تسجيل الخروج
                </Button>
            </form>
        </AuthLayout>
    );
}
