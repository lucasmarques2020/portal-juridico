import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["content"];

    async open(event) {
        const { url } = event.params;

        this.request?.abort();
        const request = new AbortController();
        this.request = request;
        this.contentTarget.textContent = "Carregando detalhes...";

        try {
            const response = await fetch(url, {
                signal: request.signal
            });

            if (!response.ok) {
                throw new Error("Não foi possível carregar o processo.");
            }

            const html = await response.text();

            if (!request.signal.aborted) {
                this.contentTarget.innerHTML = html;
            }

        } catch (error) {
            if (request.signal.aborted) return;

            this.contentTarget.textContent =
                "Não foi possível carregar os detalhes do processo.";

            console.error(error);
        }
    }

    disconnect() {
        this.request?.abort();
    }
}