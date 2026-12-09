import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["form", "indicators", "results", "loading"];

    async search(event) {
        event?.preventDefault();

        const data = new FormData(this.formTarget);
        const params = new URLSearchParams(data);
        const url = new URL(this.formTarget.action);

        url.search = params.toString();
        this.request?.abort();

        const request = new AbortController();
        this.request = request;
        this.setLoading(true);

        try {
            const response = await fetch(url, {
                signal: request.signal
            });

            if (!response.ok) {
                throw new Error("Não foi possível buscar os processos.");
            }

            const html = await response.text();

            if (request.signal.aborted) return;

            const parser = new DOMParser();
            const document = parser.parseFromString(html, "text/html");
            const indicators = document.querySelector(
                '[data-process-filters-target="indicators"]'
            );

            const results = document.querySelector(
                '[data-process-filters-target="results"]'
            );

            if (!indicators || !results) {
                throw new Error('Não foi possível identificar os resultados.');
            }

            this.indicatorsTarget.innerHTML = indicators.innerHTML;
            this.resultsTarget.innerHTML = results.innerHTML;

        } catch (error) {
            if (request.signal.aborted) return;

            console.error(error);
        } finally {
            if (this.request === request && !request.signal.aborted) {
                this.setLoading(false);
            }
        }
    }

    clear(event) {
        event.preventDefault();

        const fields = ["process_number", "party", "status"];

        fields.forEach(name => {
            const field = this.formTarget.elements.namedItem(name);

            if (field) {
                field.value = "";
            }
        });

        this.search();
    }

    setLoading(isLoading) {
        this.loadingTarget.hidden = !isLoading;
        this.resultsTarget.hidden = isLoading;
        this.resultsTarget.setAttribute('aria-busy', String(isLoading));
    }

    disconnect() {
        this.request?.abort();
    }
}