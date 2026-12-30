// Components
import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { FormEventHandler } from 'react';

import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';

export default function ForgotPassword({ status }: { status?: string }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        post(route('password.email'));
    };

    return (
        <AuthLayout title="استعادة كلمة المرور" description="أدخل بريدك الإلكتروني لاستلام رابط إعادة تعيين كلمة المرور.">
            <Head title="استعادة كلمة المرور" />

            {status && <div role="status" className="masar-alert masar-alert-success text-sm">{status}</div>}

            <div className="space-y-6">
                <form onSubmit={submit}>
                    <div className="grid gap-2">
                        <Label htmlFor="email">البريد الإلكتروني</Label>
                        <Input
                            id="email"
                            type="email" dir="ltr" aria-invalid={Boolean(errors.email)}
                            name="email"
                            autoComplete="off"
                            value={data.email}
                            autoFocus
                            onChange={(e) => setData('email', e.target.value)}
                            placeholder="email@example.com"
                        />

                        <InputError message={errors.email} />
                    </div>

                    <div className="my-6 flex items-center justify-start">
                        <Button className="w-full" type="submit" disabled={processing} aria-busy={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            إرسال رابط الاستعادة
                        </Button>
                    </div>
                </form>

                <div className="text-muted-foreground text-center text-sm">
                    <span>يمكنك العودة إلى</span>
                     <a href={route('login')} className="text-primary underline underline-offset-4">تسجيل الدخول</a>
                </div>
            </div>
        </AuthLayout>
    );
}
