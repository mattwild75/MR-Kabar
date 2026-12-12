import { TroubleshootDialog } from '@/components/troubleshoot-dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { useNamaAplikasi } from '@/hooks/use-identitas-aplikasi';
import { Link } from '@inertiajs/react';
import { Headset, Mail, MessageCircle } from 'lucide-react';

// Kontak default bila tidak diatur lewat Application Settings.
const DEFAULT_CONTACT_EMAIL = 'Mehmet.muhammad@gmail.com';
const CONTACT_WHATSAPP = '6285277878936';

interface AppFooterProps {
    contactEmail?: string | null;
    contactEmailSecondary?: string | null;
    footerCredit?: string | null;
}

/** Link Gmail web compose (bukan mailto:) — langsung buka gmail.com draft baru, mendukung >1 penerima. */
function gmailComposeUrl(to: string[]): string {
    const params = new URLSearchParams({ view: 'cm', fs: '1', to: to.join(',') });
    return `https://mail.google.com/mail/?${params.toString()}`;
}

export function AppFooter({ contactEmail, contactEmailSecondary, footerCredit }: AppFooterProps) {
    const year = new Date().getFullYear();
    const namaAplikasi = useNamaAplikasi();
    const recipients = [contactEmail || DEFAULT_CONTACT_EMAIL, contactEmailSecondary].filter((v): v is string => !!v);

    return (
        // print:hidden — footer ini ikut tercetak di setiap Form Cetak dan, pada
        // lembar yang pendek, sendirian menghasilkan satu halaman tambahan yang
        // kosong. Kertas kerja tidak butuh alamat surel kontak di kakinya.
        <footer className="border-border/70 bg-background/95 text-muted-foreground flex flex-col items-center justify-between gap-3 border-t px-4 py-3 text-sm md:flex-row md:px-6 print:hidden">
            <div className="flex flex-col items-center gap-1 md:items-start">
                <div className="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 md:justify-start">
                    <span className="text-foreground font-medium">Copyright © {year}</span>
                    {footerCredit && <span className="text-foreground font-medium">{footerCredit}</span>}
                </div>
                <div className="flex items-baseline gap-2">
                    <Link href="/dashboard" className="text-foreground font-semibold hover:underline">
                        {namaAplikasi}
                    </Link>
                    <span className="text-muted-foreground text-xs italic">&ldquo;Risiko TerKabar, Daerah Terjaga&rdquo;</span>
                </div>
            </div>

            <div className="flex items-center gap-4">
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <button type="button" className="hover:text-foreground flex items-center gap-1.5 font-medium">
                            <Headset className="h-4 w-4" />
                            Contact Us
                        </button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end">
                        <DropdownMenuItem asChild>
                            <a href={`https://wa.me/${CONTACT_WHATSAPP}`} target="_blank" rel="noopener noreferrer" className="cursor-pointer">
                                <MessageCircle className="mr-2 h-4 w-4" />
                                WhatsApp
                            </a>
                        </DropdownMenuItem>
                        <DropdownMenuItem asChild>
                            <a href={gmailComposeUrl(recipients)} target="_blank" rel="noopener noreferrer" className="cursor-pointer">
                                <Mail className="mr-2 h-4 w-4" />
                                Email
                            </a>
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
                {/* Dulu link mailto; kini form laporan in-app untuk semua user login.
            Rekapannya di menu Utilities => Troubleshoot (admin/super-admin). */}
                <TroubleshootDialog />
            </div>
        </footer>
    );
}
