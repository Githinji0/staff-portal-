import { ref, onMounted } from 'vue';

export function useAnimate(animationClass = 'animate-fade-in', threshold = 0.1) {
    const el = ref<HTMLElement | null>(null);

    onMounted(() => {
        if (!el.value) return;
        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add(animationClass);
                    observer.unobserve(entry.target);
                }
            },
            { threshold },
        );
        observer.observe(el.value);
    });

    return el;
}
