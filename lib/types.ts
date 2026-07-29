
export interface InvitationConfig {
  brandName: string;
  collaboration: string;
  eventTitle: string;
  headline: string;
  presentationText: string;
  eventDate: string;
  eventDay: string;
  eventTime: string;
  address: string;
  neighborhood: string;
  city: string;
  state: string;
  valetInfo: string;
  confirmationText: string;
  whatsappMessage: string;
  shareMessage: string;
  guestName: string;
  primaryColor: string;
  secondaryColor: string;
  accentColor: string;
  backgroundImage: string;
  logoUrl: string;
  invitationUrl: string;
  // Fixed number - cannot be edited via UI
  readonly whatsappConfirmationNumber: string;
}

export const DEFAULT_CONFIG: InvitationConfig = {
  brandName: "CHOUETTE",
  collaboration: "Óticas Rio Preto",
  eventTitle: "Coquetel de lançamento Primavera-Verão Chouette",
  headline: "Uma nova estação está prestes a florescer.",
  presentationText: "Venha celebrar conosco as tendências que irão marcar a nova temporada.",
  eventDate: "20/8",
  eventDay: "Quinta-feira",
  eventTime: "19:00 horas",
  address: "Rua XV de Novembro, 4125",
  neighborhood: "Redentora",
  city: "São José do Rio Preto",
  state: "SP",
  valetInfo: "Valet no local.",
  confirmationText: "Por gentileza, confirme sua presença com a nossa equipe.",
  whatsappMessage: "Olá! Gostaria de confirmar minha presença no Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto, no dia 20/8, às 19:00 horas.",
  shareMessage: "Olá! Tenho o prazer de convidar você para o Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto.\n\nUma nova estação está prestes a florescer.\n\nConfira todos os detalhes do evento e confirme sua presença:\n\n[LINK DO CONVITE]",
  guestName: "",
  primaryColor: "#fdfcf9", // Off-white
  secondaryColor: "#556b2f", // Dark Olive
  accentColor: "#b8860b", // Dark Goldenrod
  backgroundImage: "/images/chouette_bg.jpg",
  logoUrl: "",
  invitationUrl: "",
  whatsappConfirmationNumber: "5517981430356",
};
