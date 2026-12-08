<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue';

const props = defineProps<{
    invitationData: any;
    events: any[];
    guestbook: any[];
    guestName?: string;
    isPreview?: boolean;
}>();

const emit = defineEmits(['submit-rsvp', 'submit-guestbook']);

const isOpened = ref(false);
const isOpening = ref(false);
const canvasRef = ref<HTMLCanvasElement | null>(null);
let animFrameId = 0;

const rsvpForm = ref({
    guest_name: props.guestName || '',
    attendance: 'hadir',
    guests_count: 1,
    message: '',
});

const groom = computed(() => props.invitationData?.couple?.groom || {
    nickname: 'Rama',
    fullName: 'Rama Wijaya, S.T.',
    father: 'Bpk. Hendra Wijaya',
    mother: 'Ibu Ratna Sari',
});

const bride = computed(() => props.invitationData?.couple?.bride || {
    nickname: 'Shinta',
    fullName: 'Shinta Dewi, S.E.',
    father: 'Bpk. Surya Kusuma',
    mother: 'Ibu Dewi Lestari',
});

const openInvitation = () => {
    isOpening.value = true;
    setTimeout(() => {
        isOpened.value = true;
    }, 900);
};

const submitRsvp = () => {
    if (!rsvpForm.value.guest_name.trim()) return;
    emit('submit-rsvp', { ...rsvpForm.value });
    rsvpForm.value.message = '';
};

onMounted(() => {
    const canvas = canvasRef.value;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const resize = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    };
    resize();
    window.addEventListener('resize', resize);

    // Floating Jasmine & Gold Petals
    const petals = Array.from({ length: 42 }, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        size: Math.random() * 4 + 2.5,
        vy: Math.random() * 0.6 + 0.25,
        vx: (Math.random() - 0.5) * 0.4,
        rot: Math.random() * Math.PI * 2,
        isGold: Math.random() > 0.65,
    }));

    const render = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (const p of petals) {
            p.y += p.vy;
            p.x += p.vx + Math.sin(p.y * 0.01) * 0.25;
            p.rot += 0.015;
            if (p.y > canvas.height + 15) {
                p.y = -15;
                p.x = Math.random() * canvas.width;
            }
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.beginPath();
            ctx.ellipse(0, 0, p.size, p.size * 0.55, 0, 0, Math.PI * 2);
            ctx.fillStyle = p.isGold ? 'rgba(197, 154, 79, 0.55)' : 'rgba(255, 255, 255, 0.85)';
            ctx.fill();
            ctx.restore();
        }
        animFrameId = requestAnimationFrame(render);
    };
    render();
});

onUnmounted(() => {
    cancelAnimationFrame(animFrameId);
});
</script>

<template>
    <div class="relative min-h-screen bg-[#FDFBF7] text-[#3B2F2F] font-serif overflow-x-hidden selection:bg-[#C59A4F] selection:text-white">
        <!-- 3D Jasmine & Gold Petal Canvas -->
        <canvas ref="canvasRef" class="fixed inset-0 pointer-events-none z-10" />

        <!-- 3D Siger Sunda Cover -->
        <div
            v-if="!isOpened"
            class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gradient-to-b from-[#FAF6EC] via-[#FDFBF7] to-[#F3EAD8] px-6 text-center transition-all duration-1000"
            :class="isOpening ? 'opacity-0 scale-105 pointer-events-none' : 'opacity-100 scale-100'"
        >
            <!-- Siger Sunda Crown SVG -->
            <div class="mb-6" style="filter: drop-shadow(0 10px 25px rgba(197, 154, 79, 0.3));">
                <svg class="w-36 h-24 mx-auto text-[#B07F3F]" viewBox="0 0 180 110" fill="none">
                    <path d="M20 90C35 55 55 30 90 12C125 30 145 55 160 90C132 82 112 80 90 88C68 80 48 82 20 90Z" stroke="currentColor" stroke-width="2.2" fill="rgba(197,154,79,0.14)" />
                    <path d="M45 84C56 60 72 42 90 28C108 42 124 60 135 84" stroke="currentColor" stroke-width="1.4" />
                    <circle cx="90" cy="48" r="6" fill="currentColor" />
                    <circle cx="65" cy="64" r="4" fill="currentColor" opacity="0.7" />
                    <circle cx="115" cy="64" r="4" fill="currentColor" opacity="0.7" />
                </svg>
            </div>

            <p class="text-xs uppercase tracking-[0.35em] text-[#8D6034] mb-3">Walimatul Ursy · Adat Sunda</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-[#3B2F2F] mb-4">
                {{ groom.nickname }} <span class="text-[#C59A4F] font-script text-5xl">&amp;</span> {{ bride.nickname }}
            </h1>

            <div v-if="guestName" class="mb-8 px-6 py-3 rounded-2xl border border-[#C59A4F]/35 bg-white/80 shadow-sm">
                <p class="text-[11px] uppercase tracking-[0.25em] text-[#8D6034] mb-1">Kahatur / Kepada Yth.</p>
                <p class="text-lg font-semibold text-[#3B2F2F]">{{ guestName }}</p>
            </div>

            <button
                @click="openInvitation"
                class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#B07F3F] to-[#D2B16E] text-white font-sans font-bold text-xs uppercase tracking-[0.25em] shadow-lg shadow-[#C59A4F]/30 hover:scale-105 transition-transform"
            >
                Buka Undangan
            </button>
        </div>

        <!-- Main Content -->
        <main class="relative z-20 max-w-4xl mx-auto px-5 py-16 space-y-20">
            <section class="text-center space-y-6 pt-8">
                <p class="text-xs uppercase tracking-[0.35em] text-[#8D6034]">Sampurasun</p>
                <h2 class="text-3xl sm:text-5xl font-bold text-[#3B2F2F]">
                    {{ groom.nickname }} &amp; {{ bride.nickname }}
                </h2>
                <p class="max-w-xl mx-auto text-sm sm:text-base text-[#5E4F4F] leading-relaxed font-sans">
                    {{ invitationData?.quote?.text || 'Mugia rahmat sarta berkah Gusti Allah salawasna nyarengan lengkah rumah tangga urang.' }}
                </p>
            </section>

            <section class="grid md:grid-cols-2 gap-8">
                <div class="p-8 rounded-2xl border border-[#C59A4F]/30 bg-white/85 shadow-lg">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#8D6034] mb-2">Mempelai Pria</p>
                    <h3 class="text-2xl font-bold text-[#3B2F2F] mb-2">{{ groom.fullName }}</h3>
                    <p class="text-sm text-[#6B5B5B] font-sans">Putra ti {{ groom.father }} &amp; {{ groom.mother }}</p>
                </div>
                <div class="p-8 rounded-2xl border border-[#C59A4F]/30 bg-white/85 shadow-lg">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#8D6034] mb-2">Mempelai Wanita</p>
                    <h3 class="text-2xl font-bold text-[#3B2F2F] mb-2">{{ bride.fullName }}</h3>
                    <p class="text-sm text-[#6B5B5B] font-sans">Putri ti {{ bride.father }} &amp; {{ bride.mother }}</p>
                </div>
            </section>

            <section v-if="events?.length" class="space-y-6">
                <h2 class="text-center text-2xl sm:text-3xl font-bold text-[#8D6034]">Rangkaian Acara</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-7 rounded-2xl border border-[#C59A4F]/25 bg-white/90 shadow-sm space-y-2"
                    >
                        <h3 class="text-xl font-bold text-[#3B2F2F]">{{ ev.name }}</h3>
                        <p class="text-sm text-[#B07F3F] font-sans font-medium">{{ ev.starts_at }}</p>
                        <p class="text-sm font-semibold text-[#3B2F2F] font-sans">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#6B5B5B] font-sans">{{ ev.address }}</p>
                    </div>
                </div>
            </section>

            <section class="p-8 rounded-2xl border border-[#C59A4F]/30 bg-white/90 shadow-md space-y-5">
                <h2 class="text-2xl font-bold text-center text-[#8D6034]">Konfirmasi Kehadiran (RSVP)</h2>
                <div class="grid sm:grid-cols-2 gap-4 font-sans">
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-3 rounded-xl bg-[#FDFBF7] border border-[#C59A4F]/30 text-[#3B2F2F] text-sm focus:outline-none focus:border-[#B07F3F]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-3 rounded-xl bg-[#FDFBF7] border border-[#C59A4F]/30 text-[#3B2F2F] text-sm focus:outline-none focus:border-[#B07F3F]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Berhalangan Hadir</option>
                    </select>
                </div>
                <textarea
                    v-model="rsvpForm.message"
                    rows="3"
                    placeholder="Tuliskan doa & ucapan restu..."
                    class="w-full px-4 py-3 rounded-xl bg-[#FDFBF7] border border-[#C59A4F]/30 text-[#3B2F2F] text-sm font-sans focus:outline-none focus:border-[#B07F3F]"
                />
                <div class="text-center">
                    <button
                        @click="submitRsvp"
                        class="px-8 py-3 rounded-full bg-[#B07F3F] text-white font-sans font-bold text-xs uppercase tracking-widest hover:bg-[#8D6034] transition-colors"
                    >
                        Kirim Ucapan
                    </button>
                </div>
            </section>
        </main>
    </div>
</template>
