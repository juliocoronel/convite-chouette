import type {Metadata} from 'next';
import './globals.css';
import { Playfair_Display, DM_Sans } from 'next/font/google';

const playfair = Playfair_Display({
  subsets: ['latin'],
  variable: '--font-playfair',
});

const dmSans = DM_Sans({
  subsets: ['latin'],
  variable: '--font-dm-sans',
});

export const metadata: Metadata = {
  title: 'Chouette Event Invitation',
  description: 'Convite Digital Premium Chouette',
};

export default function RootLayout({children}: {children: React.ReactNode}) {
  return (
    <html lang="pt-BR" className={`${playfair.variable} ${dmSans.variable}`}>
      <body suppressHydrationWarning className="bg-[#fdfcf9] min-h-screen font-sans">
        {children}
      </body>
    </html>
  );
}
