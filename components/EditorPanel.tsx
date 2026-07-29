
'use client';

import { useState } from 'react';
import { 
  Settings, 
  Palette, 
  MessageSquare, 
  Share2, 
  Eye, 
  Download, 
  Upload, 
  RotateCcw,
  Plus,
  Check
} from 'lucide-react';
import { InvitationConfig, DEFAULT_CONFIG } from '@/lib/types';
import { cn } from '@/lib/utils';

interface EditorPanelProps {
  config: InvitationConfig;
  onChange: (config: InvitationConfig) => void;
  onReset: () => void;
  onExport: () => void;
  onImport: (e: React.ChangeEvent<HTMLInputElement>) => void;
  onShare: () => void;
}

export default function EditorPanel({ 
  config, 
  onChange, 
  onReset, 
  onExport, 
  onImport,
  onShare 
}: EditorPanelProps) {
  const [activeTab, setActiveTab] = useState<'event' | 'design' | 'whatsapp' | 'share'>('event');

  const updateField = (field: keyof InvitationConfig, value: string) => {
    // Prevent editing the fixed number
    if (field === 'whatsappConfirmationNumber') return;
    onChange({ ...config, [field]: value });
  };

  const tabs = [
    { id: 'event', label: 'Evento', icon: Settings },
    { id: 'design', label: 'Design', icon: Palette },
    { id: 'whatsapp', label: 'WhatsApp', icon: MessageSquare },
    { id: 'share', label: 'Preview', icon: Share2 },
  ];

  return (
    <div className="bg-white border-r border-border-theme h-full flex flex-col">
      {/* Tab Header */}
      <div className="flex border-b border-[#F0EEE6]">
        {tabs.map((tab) => (
          <button
            key={tab.id}
            onClick={() => setActiveTab(tab.id as any)}
            className={cn(
              "flex-1 py-4 text-[10px] font-bold uppercase tracking-tighter transition-all border-b-2",
              activeTab === tab.id 
                ? "border-secondary text-secondary" 
                : "border-transparent text-muted hover:text-secondary"
            )}
          >
            {tab.label}
          </button>
        ))}
      </div>

      {/* Content Area */}
      <div className="flex-1 overflow-y-auto p-6 space-y-6">
        {activeTab === 'event' && (
          <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2">
            <h3 className="text-[11px] font-black uppercase text-secondary tracking-widest border-l-2 border-accent pl-2">Identidade do Evento</h3>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <InputGroup label="Marca Principal" value={config.brandName} onChange={(v) => updateField('brandName', v)} placeholder="Ex: CHOUETTE" />
              <InputGroup label="Parceria / Collab" value={config.collaboration} onChange={(v) => updateField('collaboration', v)} placeholder="Ex: Óticas Rio Preto" />
            </div>
            <InputGroup label="Título do Evento" value={config.eventTitle} onChange={(v) => updateField('eventTitle', v)} />
            <InputGroup label="Headline" value={config.headline} onChange={(v) => updateField('headline', v)} />
            
            <h3 className="text-[11px] font-black uppercase text-secondary tracking-widest border-l-2 border-accent pl-2 pt-4">Data e Local</h3>
            <div className="grid grid-cols-3 gap-3">
              <InputGroup label="Data" value={config.eventDate} onChange={(v) => updateField('eventDate', v)} placeholder="Ex: 20/8" />
              <InputGroup label="Dia da Semana" value={config.eventDay} onChange={(v) => updateField('eventDay', v)} placeholder="Ex: Quinta-feira" />
              <InputGroup label="Horário" value={config.eventTime} onChange={(v) => updateField('eventTime', v)} placeholder="Ex: 19:00" />
            </div>

            <div className="space-y-3">
              <InputGroup label="Endereço" value={config.address} onChange={(v) => updateField('address', v)} />
              <div className="grid grid-cols-3 gap-3">
                <div className="col-span-1"><InputGroup label="Bairro" value={config.neighborhood} onChange={(v) => updateField('neighborhood', v)} /></div>
                <div className="col-span-1"><InputGroup label="Cidade" value={config.city} onChange={(v) => updateField('city', v)} /></div>
                <div className="col-span-1"><InputGroup label="Estado" value={config.state} onChange={(v) => updateField('state', v)} /></div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'design' && (
          <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2">
            <h3 className="text-[11px] font-black uppercase text-secondary tracking-widest border-l-2 border-accent pl-2">Estilo Visual</h3>
            <InputGroup label="Texto de Apresentação" value={config.presentationText} onChange={(v) => updateField('presentationText', v)} type="textarea" />
            <InputGroup label="URL da Imagem de Fundo" value={config.backgroundImage} onChange={(v) => updateField('backgroundImage', v)} placeholder="https://..." />
            <InputGroup label="Nome do Convidado (Preview)" value={config.guestName} onChange={(v) => updateField('guestName', v)} placeholder="Ex: Maria" />
            <InputGroup label="Informação de Valet/Serviço" value={config.valetInfo} onChange={(v) => updateField('valetInfo', v)} />
          </div>
        )}

        {activeTab === 'whatsapp' && (
          <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2">
            <h3 className="text-[11px] font-black uppercase text-secondary tracking-widest border-l-2 border-accent pl-2">RSVP WhatsApp</h3>
            <div className="p-4 bg-bg-theme border border-border-theme rounded-sm space-y-2">
              <div className="flex items-center justify-between">
                <span className="text-[10px] font-bold text-secondary uppercase">WhatsApp Oficial</span>
                <span className="px-2 py-0.5 bg-secondary text-white text-[8px] rounded-full">PROTEGIDO</span>
              </div>
              <p className="text-xs text-[#2C2C2C] font-mono tracking-tighter">+55 17 98143-0356</p>
              <p className="text-[9px] text-muted mt-2 italic leading-tight">
                Este número é fixo para o sistema e não pode ser alterado pelo administrador.
              </p>
            </div>

            <InputGroup label="Chamada Confirmação" value={config.confirmationText} onChange={(v) => updateField('confirmationText', v)} />
            <InputGroup label="Mensagem Pré-preenchida" value={config.whatsappMessage} onChange={(v) => updateField('whatsappMessage', v)} type="textarea" />
          </div>
        )}

        {activeTab === 'share' && (
          <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2">
            <h3 className="text-[11px] font-black uppercase text-secondary tracking-widest border-l-2 border-accent pl-2">Compartilhamento</h3>
            <InputGroup label="URL do Convite" value={config.invitationUrl} onChange={(v) => updateField('invitationUrl', v)} placeholder="https://..." />
            <InputGroup label="Mensagem de Envio" value={config.shareMessage} onChange={(v) => updateField('shareMessage', v)} type="textarea" />
          </div>
        )}
      </div>

      {/* Footer Actions */}
      <div className="p-6 border-t border-[#F0EEE6] bg-[#FBFBFA] space-y-2">
        <button 
          onClick={onShare}
          className="w-full bg-secondary text-white py-3 text-xs font-bold uppercase tracking-widest hover:bg-[#3d4d40] transition-all active:scale-[0.98]"
        >
          Gerar Convite
        </button>
        <div className="grid grid-cols-2 gap-2">
          <button onClick={onExport} className="border border-border-theme py-2 text-[10px] font-bold uppercase bg-white hover:bg-bg-theme transition-all">Exportar</button>
          <label className="border border-border-theme py-2 text-[10px] font-bold uppercase bg-white hover:bg-bg-theme transition-all cursor-pointer text-center">
            Importar
            <input type="file" onChange={onImport} className="hidden" accept=".json" />
          </label>
        </div>
        <button onClick={onReset} className="w-full text-[9px] text-muted font-bold uppercase tracking-widest pt-2 hover:text-rose-600 transition-colors">
          Resetar Configurações
        </button>
      </div>
    </div>
  );
}

function InputGroup({ label, value, onChange, type = 'text', placeholder = '' }: { label: string, value: string, onChange: (v: string) => void, type?: 'text' | 'textarea', placeholder?: string }) {
  return (
    <div className="space-y-1">
      <label className="block text-[10px] font-bold text-muted uppercase tracking-wider">
        {label}
      </label>
      {type === 'text' ? (
        <input 
          type="text" 
          value={value} 
          onChange={(e) => onChange(e.target.value)}
          placeholder={placeholder}
          className="w-full bg-[#FBFBFA] border border-border-theme px-3 py-2 text-sm focus:outline-none focus:border-secondary transition-all"
        />
      ) : (
        <textarea 
          value={value} 
          onChange={(e) => onChange(e.target.value)}
          placeholder={placeholder}
          rows={3}
          className="w-full bg-[#FBFBFA] border border-border-theme px-3 py-2 text-sm focus:outline-none focus:border-secondary transition-all resize-none"
        />
      )}
    </div>
  );
}
