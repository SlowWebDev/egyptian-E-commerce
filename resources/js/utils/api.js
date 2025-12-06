/**
 * API Utility for Admin Panel
 * Centralizes fetch logic and headers
 */
export class API {
    static get headers() {
        return {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
        };
    }

    static async request(url, method = 'GET', body = null) {
        const options = {
            method,
            headers: this.headers
        };

        if (body) {
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);
        return response.json();
    }

    static get(url) {
        return this.request(url, 'GET');
    }

    static post(url, body) {
        return this.request(url, 'POST', body);
    }

    static patch(url, body) {
        return this.request(url, 'PATCH', body);
    }

    static delete(url, body) {
        return this.request(url, 'DELETE', body);
    }
}
