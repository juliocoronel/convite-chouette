
'use client';

import { motion } from 'motion/react';
import { MapPin, Calendar, Clock, Sparkles } from 'lucide-react';
import { InvitationConfig } from '@/lib/types';
import { cn } from '@/lib/utils';

interface InvitationCardProps {
  config: InvitationConfig;
  className?: string;
}

export default function InvitationCard({ config, className }: InvitationCardProps) {
  const whatsappUrl = `https://wa.me/${config.whatsappConfirmationNumber}?text=${encodeURIComponent(config.whatsappMessage)}`;
  const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${config.address}, ${config.neighborhood}, ${config.city}, ${config.state}`)}`;

  return (
    <div className={cn("w-[320px] h-[640px] bg-white shadow-2xl relative flex flex-col border-[8px] border-white overflow-hidden rounded-[2rem] mx-auto", className)}>
      {/* Background Layer */}
      <div className="absolute inset-0 z-0">
        <div 
          className="absolute inset-0 bg-cover bg-center transition-all duration-700"
          style={{ backgroundImage: `url(${config.backgroundImage})` }}
        />
        <div className="absolute inset-0 bg-[#FDFCF7]/95" />
      </div>

      {/* Content */}
      <div className="relative z-10 flex-1 flex flex-col p-8 text-center items-center justify-center">
        {/* Header */}
        <motion.div 
          initial={{ opacity: 0, y: 10 }}
          animate={{ opacity: 1, y: 0 }}
          className="mb-8 border-b border-border-theme pb-4 w-full"
        >
          <p className="font-serif text-3xl tracking-widest uppercase text-secondary">{config.brandName}</p>
          <p className="text-[10px] font-medium tracking-[0.2em] text-muted mt-1 uppercase">{config.collaboration}</p>
        </motion.div>

        {/* Main Content */}
        <motion.div 
          initial={{ opacity: 0 }}
          whileInView={{ opacity: 1 }}
          viewport={{ once: true }}
          className="space-y-6"
        >
          {config.guestName && (
            <p className="text-sm font-serif text-secondary italic">Olá, {config.guestName}!</p>
          )}
          
          <p className="italic font-serif text-secondary text-lg leading-tight px-4">
            &ldquo;{config.headline}&rdquo;
          </p>
          
          <h2 className="text-[11px] font-bold uppercase tracking-[0.25em] text-[#2C2C2C]">
            {config.eventTitle}
          </h2>
          
          <div className="h-px w-12 bg-accent mx-auto my-6"></div>
          
          <div className="space-y-1">
            <p className="text-[28px] font-serif text-secondary leading-none">{config.eventDate}</p>
            <p className="text-[9px] uppercase tracking-widest font-bold">
              {config.eventDay} • {config.eventTime}
            </p>
          </div>

          <div className="text-[10px] text-muted leading-relaxed uppercase tracking-tighter">
            {config.address}<br/>
            {config.neighborhood}, {config.city}<br/>
            <span className="text-secondary font-bold mt-1 inline-block">{config.valetInfo}</span>
          </div>
        </motion.div>

        {/* Action Button */}
        <motion.div 
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="mt-12 w-full space-y-4"
        >
          <a 
            href={whatsappUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="block w-full bg-secondary text-white py-4 text-xs font-bold uppercase tracking-widest shadow-lg shadow-secondary/20 hover:scale-[1.02] transition-transform active:scale-[0.98]"
          >
            Confirmar Presença
          </a>
          
          <div className="space-y-2">
            <a 
              href={mapsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-block text-[8px] uppercase tracking-widest text-muted hover:text-accent transition-colors font-bold"
            >
              Ver localização no mapa
            </a>
            <p className="text-[8px] uppercase tracking-widest text-muted">
              A confirmação será realizada pelo WhatsApp
            </p>
          </div>
        </motion.div>
      </div>

      {/* Decorative Bottom Bar */}
      <div className="h-1.5 w-32 bg-border-theme absolute bottom-2 left-1/2 -translate-x-1/2 rounded-full opacity-50"></div>
    </div>
  );
}
