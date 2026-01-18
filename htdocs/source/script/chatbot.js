const toggle = document.getElementById("chatbot-toggle");
const chatbot = document.getElementById("chatbot");
const close = document.getElementById("chatbot-close");

const messages = document.getElementById("chatbot-messages");
const choices = document.getElementById("chatbot-choices");

toggle.onclick = () => chatbot.style.display = "flex";
close.onclick = () => chatbot.style.display = "none";

const flow = {
    start: {
        text: "Que souhaitez-vous faire ?",
        choices: [
            { label: "🚗 Acheter une voiture", next: "buy" },
            { label: "🏷️ Vendre une voiture", next: "sell" },
            { label: "💬 Contacter un vendeur", next: "contact" },
            { label: "⚖️ Paiement & légal", next: "legal" }
        ]
    },

    buy: {
        text: "Acheter une voiture sur CaRoule",
        choices: [
            { label: "Comment contacter un vendeur ?", answer: "Cliquez sur le bouton « Contacter » sur l’annonce." },
            { label: "Puis-je négocier le prix ?", answer: "Oui, la négociation se fait directement avec le vendeur." },
            { label: "⬅ Retour", next: "start" }
        ]
    },

    sell: {
        text: "Vendre une voiture",
        choices: [
            { label: "Comment publier une annonce ?", answer: "Connectez-vous puis cliquez sur « Publier une annonce »." },
            { label: "⬅ Retour", next: "start" }
        ]
    },

    contact: {
        text: "Contacter un vendeur",
        choices: [
            { label: "Où est le bouton Contacter ?", answer: "Il se trouve sur la page de l’annonce." },
            { label: "⬅ Retour", next: "start" }
        ]
    },

    legal: {
        text: "Paiement & responsabilité",
        choices: [
            { label: "Le paiement est-il sécurisé ?", answer: "CaRoule ne gère aucun paiement." },
            { label: "⬅ Retour", next: "start" }
        ]
    }
};

function renderStep(step) {
    messages.innerHTML += `<div class="bot">${flow[step].text}</div>`;
    choices.innerHTML = "";

    flow[step].choices.forEach(c => {
        const btn = document.createElement("button");
        btn.textContent = c.label;
        btn.onclick = () => {
            if (c.answer) {
                messages.innerHTML += `<div class="bot">${c.answer}</div>`;
            }
            if (c.next) renderStep(c.next);
        };
        choices.appendChild(btn);
    });

    messages.scrollTop = messages.scrollHeight;
}

renderStep("start");