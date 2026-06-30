import { Controller } from '@hotwired/stimulus';
import gsap from 'gsap';

export default class extends Controller {
    static targets = ['container', 'image'];

    open(event) {
        const el = event.currentTarget;
        const src = el.dataset.modalSrcParam || el.src;
        if (!src || !this.hasContainerTarget || !this.hasImageTarget) return;

        this.imageTarget.src = src;
        this.containerTarget.classList.remove('hidden');

        gsap.from(this.imageTarget, {
            scale: 0.8,
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out',
        });
    }

    close() {
        if (!this.hasContainerTarget) return;
        this.containerTarget.classList.add('hidden');
    }

    closeOnEscape(event) {
        if (event.key === 'Escape') this.close();
    }

    stopPropagation(event) {
        event.stopPropagation();
    }
}
