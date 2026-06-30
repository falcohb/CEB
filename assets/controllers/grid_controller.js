import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['output'];

    connect() {
        this.element.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
            input.checked = false;
        });
    }

    update() {
        const selections = {};
        this.element.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked').forEach(input => {
            const row = input.dataset.row;
            if (!selections[row]) {
                selections[row] = [];
            }
            selections[row].push(parseInt(input.value));
        });

        if (this.hasOutputTarget) {
            this.outputTarget.value = JSON.stringify(selections);
            this.outputTarget.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}
