import { useNamaAplikasi } from '@/hooks/use-identitas-aplikasi';
import { Head, useForm, usePage } from '@inertiajs/react';
import { ArrowRight, LoaderCircle, PlayCircle } from 'lucide-react';
import { FormEventHandler, useEffect, useState } from 'react';

import EduVideoPlayer from '@/components/edu-video-player';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { PasswordInput } from '@/components/ui/password-input';
import { QrCodeWithLogo } from '@/components/ui/qr-code-with-logo';
import AuthLayout from '@/layouts/auth-layout';
import { useEduVideo } from '@/lib/edu-video';
import { muatBunyiSplash } from '@/lib/splash-bunyi';
import { muatSplashLebihDulu } from '@/lib/splash-logo';

type LoginForm = {
    username: string;
    password: string;
    remember: boolean;
};

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    const { data, setData, post, processing, errors, reset } = useForm<LoginForm>({
        username: '',
        password: '',
        remember: false,
    });
    const [videoOpen, setVideoOpen] = useState(false);
    const namaAplikasi = useNamaAplikasi();
    // Origin baru diketahui di peramban; render pertama memakai path relatif
    // (pola yang sama dengan lapor-qr-code.tsx supaya aman untuk SSR).
    const [laporUrl, setLaporUrl] = useState('/login/lapor-kejadian');
    useEffect(() => setLaporUrl(`${window.location.origin}/login/lapor-kejadian`), []);

    // Lapisan splash sesudah login dimuat selagi pengguna mengetik sandi, supaya
    // animasinya langsung mulai dari cache begitu masuk. Hanya bila splash
    // bawaan yang akan dipakai (aktif dan tanpa video unggahan Admin). Efek
    // suaranya ikut didekode kalau splash tidak dibisukan: halaman ini dan
    // dasbor sesudahnya satu muatan JavaScript, jadi hasilnya langsung terpakai.
    const splash = (
        usePage().props as { setting?: { login_splash_enabled?: boolean; login_splash_video?: string | null; login_splash_muted?: boolean } }
    ).setting;
    useEffect(() => {
        if (splash?.login_splash_enabled === false || splash?.login_splash_video) return;
        const id = window.setTimeout(() => {
            muatSplashLebihDulu();
            if (splash?.login_splash_muted === false) muatBunyiSplash();
        }, 1200);
        return () => window.clearTimeout(id);
    }, [splash?.login_splash_enabled, splash?.login_splash_video, splash?.login_splash_muted]);

    const video = useEduVideo();

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <AuthLayout title="Masuk ke akun Anda" description="Masukkan username dan kata sandi untuk melanjutkan">
            <Head title="Masuk" />

            <form className="flex flex-col gap-6" onSubmit={submit}>
                <div className="grid gap-5">
                    <div className="grid gap-2">
                        <Label htmlFor="username">Username</Label>
                        <Input
                            id="username"
                            type="text"
                            required
                            autoFocus
                            tabIndex={1}
                            autoComplete="username"
                            value={data.username}
                            onChange={(e) => setData('username', e.target.value)}
                            placeholder="Username"
                            className="h-11"
                        />
                        <InputError message={errors.username} />
                    </div>

                    <div className="grid gap-2">
                        <div className="flex items-center">
                            <Label htmlFor="password">Kata sandi</Label>
                            {canResetPassword && (
                                <TextLink href={route('password.request')} className="ml-auto text-sm" tabIndex={5}>
                                    Lupa kata sandi?
                                </TextLink>
                            )}
                        </div>
                        <PasswordInput
                            id="password"
                            required
                            tabIndex={2}
                            autoComplete="current-password"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            placeholder="Kata sandi"
                            className="h-11"
                        />
                        <InputError message={errors.password} />
                    </div>

                    <div className="flex items-center space-x-3">
                        <Checkbox
                            id="remember"
                            name="remember"
                            tabIndex={3}
                            checked={data.remember}
                            onCheckedChange={(checked) => setData('remember', checked === true)}
                        />
                        {/* text-foreground: was text-aceh-black/70 dark:text-aceh-cream/70,
                            which resolved to near-invisible text in dark mode. */}
                        <Label htmlFor="remember" className="text-foreground text-sm font-normal">
                            Ingat saya
                        </Label>
                    </div>

                    <Button
                        type="submit"
                        className="mt-2 h-11 w-full bg-[var(--primary)] text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90"
                        tabIndex={4}
                        disabled={processing}
                    >
                        {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                        Masuk
                    </Button>
                </div>
            </form>

            {status && <div className="mb-4 text-center text-sm font-medium text-green-600">{status}</div>}

            <div className="flex flex-wrap items-center justify-end gap-2 text-right">
                <TextLink href={route('panduan.public')} className="text-sm">
                    Apa itu {namaAplikasi} / Manajemen Risiko?
                </TextLink>
                {video.enabled && (
                    // Sebelumnya ikon telanjang ber-`text-primary opacity-70`:
                    // di mode gelap warnanya nyaris menyatu dengan kartu login
                    // sehingga tombolnya tidak terlihat sama sekali. Sekarang
                    // dibuat pil bergaris dengan warna teks yang mengikuti tema
                    // (border + foreground), plus label teks — selain terbaca di
                    // kedua mode, keberadaannya juga jauh lebih jelas daripada
                    // ikon kecil tanpa keterangan.
                    <button
                        type="button"
                        onClick={() => setVideoOpen(true)}
                        className="border-border bg-background/60 text-foreground hover:border-primary hover:bg-primary/10 hover:text-primary focus-visible:ring-primary inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium transition-colors focus-visible:ring-2 focus-visible:outline-none"
                        title={`Tonton video edukasi ${namaAplikasi}`}
                        aria-label={`Tonton video edukasi ${namaAplikasi}`}
                    >
                        <PlayCircle className="h-4 w-4" aria-hidden="true" />
                        Tonton video
                    </button>
                )}
            </div>

            {/* Pintu Lapor untuk masyarakat — tanpa akun. Ditaruh di kartu login
                karena inilah halaman yang paling sering dibuka orang luar; QR-nya
                sama persis dengan yang tercetak di selebaran dan halaman Panduan
                (satu QR untuk Kejadian Risiko dan Dugaan Kecurangan). Dibuat
                sebagai panel tenang di bawah formulir supaya tidak bersaing
                dengan tombol Masuk. */}
            <section
                aria-labelledby="lapor-judul"
                className="border-border/70 bg-background/55 flex items-center gap-4 rounded-xl border p-3.5 backdrop-blur-sm"
            >
                <a
                    href="/login/lapor-kejadian"
                    className="ring-border/60 shrink-0 rounded-lg bg-white p-1.5 ring-1 transition-transform hover:scale-[1.03]"
                    aria-label="Pindai atau klik untuk membuka formulir Lapor"
                >
                    <QrCodeWithLogo value={laporUrl} size={88} />
                </a>
                <div className="min-w-0 flex-1 space-y-1">
                    <p className="text-muted-foreground text-[10px] font-semibold tracking-[0.14em] uppercase">Layanan publik</p>
                    <h2 id="lapor-judul" className="text-foreground text-sm leading-snug font-semibold">
                        Lapor Kejadian Risiko &amp; Dugaan Kecurangan
                    </h2>
                    <p className="text-muted-foreground text-xs leading-relaxed">
                        Pindai dengan kamera HP — tanpa akun, boleh anonim. Laporan Anda langsung diterima Inspektorat.
                    </p>
                    <a
                        href="/login/lapor-kejadian"
                        className="text-foreground hover:text-primary inline-flex items-center gap-1 text-xs font-medium underline decoration-current/40 underline-offset-4 transition-colors hover:decoration-current"
                    >
                        Buka formulir Lapor
                        <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                    </a>
                </div>
            </section>

            {video.enabled && (
                <Dialog open={videoOpen} onOpenChange={setVideoOpen}>
                    <DialogContent className="max-w-5xl p-0">
                        <DialogHeader className="p-4 pb-0">
                            <DialogTitle>Video Edukasi: Manajemen Risiko &amp; {namaAplikasi}</DialogTitle>
                        </DialogHeader>
                        <div className="p-4 pt-2">
                            <EduVideoPlayer
                                src={video.src}
                                stems={video.stems}
                                gains={video.gains}
                                vtt={video.vtt}
                                subtitleEnabled={video.subtitleEnabled}
                                subtitleSize={video.subtitleSize}
                                chapterNav={video.bawaan}
                            />
                            <p className="text-muted-foreground mt-3 text-xs">
                                {video.bawaan && 'Durasi 15 menit. '}
                                Versi dengan daftar bab, penyaring per peran, dan uji pemahaman tersedia di menu{' '}
                                <span className="font-medium">Panduan</span> setelah Anda masuk.
                            </p>
                        </div>
                    </DialogContent>
                </Dialog>
            )}
        </AuthLayout>
    );
}
