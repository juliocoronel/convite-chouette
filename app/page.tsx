
'use client';

import { useState, useEffect } from 'react';
import { InvitationConfig, DEFAULT_CONFIG } from '@/lib/types';
import InvitationCard from '@/components/InvitationCard';
import EditorPanel from '@/components/EditorPanel';
import { motion, AnimatePresence } from 'motion/react';
import { Eye, Edit3, Smartphone, Laptop, Check, Copy } from 'lucide-react';
import { cn } from '@/lib/utils';

export default function Home() {
  const [config, setConfig] = useState<InvitationConfig>(DEFAULT_CONFIG);
  const [viewMode, setViewMode] = useState<'editor' | 'preview'>('editor');
  const [viewport, setViewport] = useState<'mobile' | 'desktop'>('mobile');
  const [isClient, setIsClient] = useState(false);
  const [showCopyFeedback, setShowCopyFeedback] = useState(false);

  // Persistence
  useEffect(() => {
    const saved = localStorage.getItem('chouette_invitation_config');
    if (saved) {
      try {
        const parsed = JSON.parse(saved);
        // Ensure fixed number is always the official one
        const newConfig = { ...parsed, whatsappConfirmationNumber: DEFAULT_CONFIG.whatsappConfirmationNumber };
        setConfig(newConfig);
      } catch (e) {
        console.error('Failed to parse saved config', e);
      }
    }
    setIsClient(true);
  }, []);

  useEffect(() => {
    if (isClient) {
      localStorage.setItem('chouette_invitation_config', JSON.stringify(config));
    }
  }, [config, isClient]);

  const handleReset = () => {
    if (confirm('Tem certeza que deseja resetar todas as configurações?')) {
      setConfig(DEFAULT_CONFIG);
    }
  };

  const handleExport = () => {
    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(config));
    const downloadAnchorNode = document.createElement('a');
    downloadAnchorNode.setAttribute("href", dataStr);
    downloadAnchorNode.setAttribute("download", "convite_chouette.json");
    document.body.appendChild(downloadAnchorNode);
    downloadAnchorNode.click();
    downloadAnchorNode.remove();
  };

  const handleImport = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (event) => {
      try {
        const json = JSON.parse(event.target?.result as string);
        setConfig({ ...json, whatsappConfirmationNumber: DEFAULT_CONFIG.whatsappConfirmationNumber });
      } catch (e) {
        alert('Arquivo inválido.');
      }
    };
    reader.readAsText(file);
  };

  const handleShare = () => {
    const message = config.shareMessage.replace('[LINK DO CONVITE]', config.invitationUrl || window.location.href);
    const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;
    
    if (navigator.share) {
      navigator.share({
        title: config.eventTitle,
        text: message,
        url: config.invitationUrl || window.location.href,
      }).catch(() => {
        window.open(whatsappUrl, '_blank');
      });
    } else {
      window.open(whatsappUrl, '_blank');
    }
  };

  const copyToClipboard = () => {
    navigator.clipboard.writeText(config.invitationUrl || window.location.href);
    setShowCopyFeedback(true);
    setTimeout(() => setShowCopyFeedback(false), 2000);
  };

  if (!isClient) return null;

  return (
    <main className="min-h-screen bg-bg-theme flex flex-col font-sans">
      {/* Top Navbar */}
      <nav className="bg-white/80 backdrop-blur-sm border-b border-border-theme px-8 py-4 flex items-center justify-between sticky top-0 z-50">
        <div className="flex items-center gap-3">
          <div className="w-8 h-8 bg-secondary rounded-sm flex items-center justify-center text-white font-serif text-xl">
            C
          </div>
          <h1 className="text-lg font-medium tracking-tight text-[#2C2C2C]">
            CHOUETTE <span className="text-muted font-light italic ml-1">Event Invitation Studio</span>
          </h1>
        </div>

        <div className="flex items-center bg-[#F0EEE6] p-1 rounded-sm">
           <button 
             onClick={() => setViewMode('editor')}
             className={cn(
               "flex items-center gap-2 px-4 py-1.5 rounded-sm text-[10px] font-bold uppercase tracking-wider transition-all",
               viewMode === 'editor' ? "bg-white text-secondary shadow-sm" : "text-muted hover:text-secondary"
             )}
           >
             <Edit3 className="w-3.5 h-3.5" /> Editor
           </button>
           <button 
             onClick={() => setViewMode('preview')}
             className={cn(
               "flex items-center gap-2 px-4 py-1.5 rounded-sm text-[10px] font-bold uppercase tracking-wider transition-all",
               viewMode === 'preview' ? "bg-white text-secondary shadow-sm" : "text-muted hover:text-secondary"
             )}
           >
             <Eye className="w-3.5 h-3.5" /> Visualizar
           </button>
        </div>

        <div className="flex items-center gap-4">
           <button 
             onClick={copyToClipboard}
             className="hidden sm:flex items-center gap-2 px-4 py-2 border border-border-theme rounded-sm text-[10px] font-bold uppercase tracking-widest text-[#4A5D4E] hover:bg-white transition-all relative"
           >
             {showCopyFeedback ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5" />}
             Link
             <AnimatePresence>
               {showCopyFeedback && (
                 <motion.span 
                   initial={{ opacity: 0, y: 10 }}
                   animate={{ opacity: 1, y: 0 }}
                   exit={{ opacity: 0 }}
                   className="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white px-2 py-1 rounded text-[8px] whitespace-nowrap"
                 >
                   Copiado!
                 </motion.span>
               )}
             </AnimatePresence>
           </button>
           <button 
             onClick={handleShare}
             className="bg-emerald-500 hover:bg-emerald-600 text-white p-2 sm:px-4 sm:py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest flex items-center gap-2 transition-all"
           >
             <Smartphone className="w-3.5 h-3.5" />
             <span className="hidden sm:inline">WhatsApp</span>
           </button>
        </div>
      </nav>

      {/* Main Layout */}
      <div className="flex-1 flex flex-col lg:flex-row overflow-hidden">
        {/* Left Side: Editor */}
        <AnimatePresence mode="wait">
          {viewMode === 'editor' && (
            <motion.div 
              initial={{ x: -300, opacity: 0 }}
              animate={{ x: 0, opacity: 1 }}
              exit={{ x: -300, opacity: 0 }}
              className="w-full lg:w-[450px] p-4 lg:p-6 border-r border-slate-200 bg-white overflow-y-auto"
            >
              <EditorPanel 
                config={config} 
                onChange={setConfig} 
                onReset={handleReset}
                onExport={handleExport}
                onImport={handleImport}
                onShare={handleShare}
              />
            </motion.div>
          )}
        </AnimatePresence>

        {/* Right Side: Preview */}
        <div className="flex-1 bg-[#EBE9E2] p-4 md:p-12 flex flex-col items-center justify-center overflow-y-auto relative">
          {/* Viewport Toggles */}
          <div className="hidden md:flex absolute top-8 left-8 text-[10px] font-bold uppercase tracking-[0.3em] text-muted">
             Live Invitation Preview
          </div>
          
          <div className="hidden md:flex absolute top-8 right-8 bg-white/50 backdrop-blur-sm border border-border-theme p-1 rounded-sm gap-1">
             <button 
               onClick={() => setViewport('mobile')}
               className={cn(
                 "p-2 rounded-sm transition-all",
                 viewport === 'mobile' ? "bg-white text-secondary shadow-sm" : "text-muted"
               )}
             >
               <Smartphone className="w-5 h-5" />
             </button>
             <button 
               onClick={() => setViewport('desktop')}
               className={cn(
                 "p-2 rounded-sm transition-all",
                 viewport === 'desktop' ? "bg-white text-secondary shadow-sm" : "text-muted"
               )}
             >
               <Laptop className="w-5 h-5" />
             </button>
          </div>

          <motion.div 
            layout
            className={cn(
              "transition-all duration-500 ease-in-out relative",
              viewport === 'mobile' ? "w-full max-w-[320px]" : "w-full max-w-[900px]"
            )}
          >
             <InvitationCard config={config} />
          </motion.div>
        </div>
      </div>
    </main>
  );
}
