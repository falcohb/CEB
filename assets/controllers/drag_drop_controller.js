import { Controller } from '@hotwired/stimulus';
import Sortable from 'sortablejs';

export default class extends Controller {
    static targets = ['list', 'input'];

    connect() {
        if (!this.hasListTarget) return;

        this.sortable = Sortable.create(this.listTarget, {
            animation: 200,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            onEnd: () => this.updateOrder(),
        });

        this.updateOrder();
    }

    disconnect() {
        if (this.sortable) {
            this.sortable.destroy();
        }
    }

    updateOrder() {
        if (!this.hasInputTarget || !this.hasListTarget) return;

        const items = this.listTarget.querySelectorAll('[data-index]');
        const order = Array.from(items).map(item => item.dataset.index);
        this.inputTarget.value = order.join(',');
        this.inputTarget.dispatchEvent(new Event('change', { bubbles: true }));
    }
}
