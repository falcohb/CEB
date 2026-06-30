import { Controller } from '@hotwired/stimulus';
import gsap from 'gsap';

export default class extends Controller {
    static targets = ['bullet', 'typewriter', 'counter'];

    connect() {
        if (this.hasBulletTarget) this.animateBullet();
        if (this.hasTypewriterTarget) this.animateTypewriter();
        if (this.hasCounterTarget) this.animateCounters();
    }

    animateBullet() {
        gsap.to(this.bulletTarget, {
            opacity: 0.2,
            boxShadow: '0 0 2px rgba(0,255,136,0.2)',
            duration: 0.6,
            repeat: -1,
            yoyo: true,
            ease: 'power1.inOut',
        });
    }

    animateTypewriter() {
        const el = this.typewriterTarget;
        const text = el.textContent;
        el.textContent = '';
        el.style.visibility = 'visible';

        const chars = text.split('').map((char) => {
            const span = document.createElement('span');
            span.textContent = char;
            span.style.opacity = '0';
            el.appendChild(span);
            return span;
        });

        gsap.to(chars, {
            opacity: 1,
            duration: 0.03,
            stagger: 0.04,
            delay: 0.3,
            ease: 'none',
        });
    }

    animateCounters() {
        this.counterTargets.forEach((el, index) => {
            const target = parseInt(el.dataset.value, 10) || 0;
            const obj = { val: 0 };

            gsap.to(obj, {
                val: target,
                duration: target > 100 ? 1.2 : 0.8,
                delay: 0.2 + index * 0.15,
                ease: 'power2.out',
                onUpdate: () => {
                    el.textContent = Math.round(obj.val);
                },
            });
        });
    }
}
