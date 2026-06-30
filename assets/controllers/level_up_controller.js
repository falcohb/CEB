import { Controller } from '@hotwired/stimulus';
import gsap from 'gsap';

export default class extends Controller {
    static values = {
        active: { type: String, default: 'false' },
        level: { type: Number, default: 1 },
        title: { type: String, default: '' },
        message: { type: String, default: '' },
    };

    static targets = ['overlay'];

    connect() {
        if (this.activeValue === 'true') {
            setTimeout(() => this.showLevelUp(), 800);
        }
    }

    showLevelUp() {
        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm';
        overlay.innerHTML = `
            <div class="text-center level-up-content">
                <div class="text-8xl mb-6 level-up-icon">⬆️</div>
                <h2 class="text-5xl font-bold text-ceb-gold mb-2 level-up-title">LEVEL UP!</h2>
                <p class="text-3xl font-bold text-white mb-2 level-up-level">Niveau ${this.levelValue}</p>
                <p class="text-xl text-ceb-secondary-light mb-2 level-up-rank">${this.titleValue}</p>
                <p class="text-lg text-ceb-gold/80 italic mb-8 level-up-message">"${this.messageValue}"</p>
                <button class="px-8 py-3 bg-gradient-to-r from-ceb-primary to-ceb-secondary rounded-xl text-white font-bold text-lg hover:scale-105 transition-transform level-up-btn">
                    Continuer
                </button>
            </div>
        `;

        document.body.appendChild(overlay);

        const tl = gsap.timeline();

        tl.from('.level-up-icon', {
            scale: 0,
            rotation: 720,
            duration: 0.8,
            ease: 'back.out(1.7)',
        })
        .from('.level-up-title', {
            y: 50,
            opacity: 0,
            duration: 0.5,
            ease: 'power3.out',
        }, '-=0.3')
        .from('.level-up-level', {
            y: 30,
            opacity: 0,
            duration: 0.4,
            ease: 'power2.out',
        }, '-=0.2')
        .from('.level-up-rank', {
            y: 30,
            opacity: 0,
            duration: 0.4,
            ease: 'power2.out',
        }, '-=0.2')
        .from('.level-up-message', {
            y: 30,
            opacity: 0,
            duration: 0.4,
            ease: 'power2.out',
        }, '-=0.2')
        .from('.level-up-btn', {
            y: 20,
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out',
        }, '-=0.1');

        // Particle effects
        this.createParticles(overlay);

        overlay.querySelector('button').addEventListener('click', () => {
            gsap.to(overlay, {
                opacity: 0,
                duration: 0.3,
                onComplete: () => overlay.remove(),
            });
        });
    }

    createParticles(container) {
        const colors = ['#f59e0b', '#6366f1', '#a855f7', '#22c55e', '#ef4444'];
        const emojis = ['⭐', '🎉', '🏆', '✨', '🔥'];

        for (let i = 0; i < 30; i++) {
            const particle = document.createElement('div');
            particle.className = 'fixed pointer-events-none text-2xl';
            particle.textContent = emojis[Math.floor(Math.random() * emojis.length)];
            particle.style.left = `${Math.random() * 100}vw`;
            particle.style.top = `${Math.random() * 100}vh`;
            container.appendChild(particle);

            gsap.from(particle, {
                y: -100,
                opacity: 0,
                scale: 0,
                duration: 0.5,
                delay: Math.random() * 0.5,
            });

            gsap.to(particle, {
                y: `+=${200 + Math.random() * 300}`,
                x: `+=${(Math.random() - 0.5) * 200}`,
                opacity: 0,
                rotation: Math.random() * 360,
                duration: 2 + Math.random() * 2,
                delay: 0.5 + Math.random() * 0.5,
                ease: 'power1.in',
            });
        }
    }
}
