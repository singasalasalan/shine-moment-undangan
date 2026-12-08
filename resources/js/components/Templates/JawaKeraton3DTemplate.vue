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
    fullName: 'Raden Mas Rama Wijaya, S.T.',
    father: 'K.R.T. Hendra Wijaya',
    mother: 'R.Ay. Ratna Kusuma',
});

const bride = computed(() => props.invitationData?.couple?.bride || {
    nickname: 'Shinta',
    fullName: 'Raden Ajeng Shinta Dewi, S.E.',
    father: 'K.R.T. Surya Diningrat',
    mother: 'R.Ay. Dewi Lestari',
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

    const particles = Array.from({ length: 55 }, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2.2 + 0.6,
        vx: (Math.random() - 0.5) * 0.35,
        vy: -Math.random() * 0.45 - 0.15,
        alpha: Math.random() * 0.65 + 0.2,
    }));

    const render = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            if (p.y < -10) {
                p.y = canvas.height + 10;
                p.x = Math.random() * canvas.width;
            }
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(212, 175, 55, ${p.alpha})`;
            ctx.fill();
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
    <div class="relative min-h-screen bg-[#1A120E] text-[#F5EFE6] font-serif overflow-x-hidden selection:bg-[#D4AF37] selection:text-[#1A120E]">
        <!-- Subtle Batik Parang Pattern Overlay -->
        <div
            class="fixed inset-0 pointer-events-none opacity-[0.06]"
            style="background-image: repeating-linear-gradient(45deg, #D4AF37 0, #D4AF37 1px, transparent 1px, transparent 22px), repeating-linear-gradient(-45deg, #D4AF37 0, #D4AF37 1px, transparent 1px, transparent 22px);"
        />

        <!-- 3D Gold Dust Canvas -->
        <canvas ref="canvasRef" class="fixed inset-0 pointer-events-none z-10" />

        <!-- 3D Pendopo Gate Cover -->
        <div
            v-if="!isOpened"
            class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gradient-to-b from-[#1A120E] via-[#2B1D16] to-[#140D0A] px-6 text-center transition-all duration-1000"
            :class="isOpening ? 'opacity-0 scale-110 pointer-events-none' : 'opacity-100 scale-100'"
            style="perspective: 1200px;"
        >
            <!-- Gunungan Wayang SVG -->
            <div class="mb-6 transform transition-transform duration-700 hover:rotate-y-12" style="filter: drop-shadow(0 12px 30px rgba(212, 175, 55, 0.35));">
                <svg class="w-28 h-36 mx-auto text-[#D4AF37]" viewBox="0 0 120 160" fill="none">
                    <path d="M60 6C42 34 18 68 18 112C18 134 36 150 60 154C84 150 102 134 102 112C102 68 78 34 60 6Z" stroke="currentColor" stroke-width="2.2" fill="rgba(212,175,55,0.08)" />
                    <path d="M60 20C47 44 30 72 30 110C30 126 43 138 60 142C77 138 90 126 90 110C90 72 73 44 60 20Z" stroke="currentColor" stroke-width="1.2" stroke-dasharray="3 3" />
                    <path d="M60 36V138M40 96H80M46 76H74M52 56H68" stroke="currentColor" stroke-width="1.2" opacity="0.8" />
                    <circle cx="60" cy="108" r="10" stroke="currentColor" stroke-width="1.5" fill="rgba(212,175,55,0.2)" />
                </svg>
            </div>

            <p class="text-xs uppercase tracking-[0.35em] text-[#D4AF37] mb-3">Pawiwahan Ageng · Keraton</p>
            <h1 class="text-4xl sm:text-5xl font-bold tracking-wide text-[#FDFBF7] mb-4">
                {{ groom.nickname }} <span class="text-[#D4AF37] font-script text-5xl">&amp;</span> {{ bride.nickname }}
            </h1>

            <div v-if="guestName" class="mb-8 px-6 py-3 rounded-xl border border-[#D4AF37]/30 bg-[#2A1D17]/80 backdrop-blur-sm">
                <p class="text-[11px] uppercase tracking-[0.25em] text-[#D4AF37]/80 mb-1">Kagem / Kepada Yth.</p>
                <p class="text-lg font-semibold text-[#FDFBF7]">{{ guestName }}</p>
            </div>

            <button
                @click="openInvitation"
                class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#B07F3F] via-[#D4AF37] to-[#B07F3F] text-[#1A120E] font-sans font-bold text-xs uppercase tracking-[0.25em] shadow-[0_0_30px_rgba(212,175,55,0.4)] hover:scale-105 transition-transform"
            >
                Buka Undangan
            </button>
        </div>

        <!-- Main Content -->
        <main class="relative z-20 max-w-4xl mx-auto px-5 py-16 space-y-20">
            <!-- Hero Section -->
            <section class="text-center space-y-6 pt-8">
                <p class="text-xs uppercase tracking-[0.35em] text-[#D4AF37]">Atur Pambagyo</p>
                <h2 class="text-3xl sm:text-5xl font-bold text-[#FDFBF7]">
                    {{ groom.nickname }} &amp; {{ bride.nickname }}
                </h2>
                <p class="max-w-xl mx-auto text-sm sm:text-base text-[#E6DCCF]/85 leading-relaxed font-sans">
                    {{ invitationData?.quote?.text || 'Mugi Gusti Kang Murbeng Dumadi tansah maringi berkah lan rahayu dhumateng kulawarga enggal menika.' }}
                </p>
                <p class="text-xs tracking-widest text-[#D4AF37]">{{ invitationData?.quote?.source || '— Adat Keraton Yogyakarta —' }}</p>
            </section>

            <!-- Couple 3D Cards -->
            <section class="grid md:grid-cols-2 gap-8" style="perspective: 1000px;">
                <div class="p-8 rounded-2xl border border-[#D4AF37]/30 bg-gradient-to-br from-[#2B1D16] to-[#1A120E] shadow-2xl transform transition-transform duration-500 hover:-translate-y-1">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#D4AF37] mb-2">Mempelai Pria</p>
                    <h3 class="text-2xl font-bold text-[#FDFBF7] mb-2">{{ groom.fullName }}</h3>
                    <p class="text-sm text-[#D6C7B2] font-sans">Putra saking {{ groom.father }} &amp; {{ groom.mother }}</p>
                </div>
                <div class="p-8 rounded-2xl border border-[#D4AF37]/30 bg-gradient-to-br from-[#2B1D16] to-[#1A120E] shadow-2xl transform transition-transform duration-500 hover:-translate-y-1">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#D4AF37] mb-2">Mempelai Wanita</p>
                    <h3 class="text-2xl font-bold text-[#FDFBF7] mb-2">{{ bride.fullName }}</h3>
                    <p class="text-sm text-[#D6C7B2] font-sans">Putri saking {{ bride.father }} &amp; {{ bride.mother }}</p>
                </div>
            </section>

            <!-- Events -->
            <section v-if="events?.length" class="space-y-6">
                <h2 class="text-center text-2xl sm:text-3xl font-bold text-[#D4AF37] tracking-wide">Rangkaian Acara</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-7 rounded-2xl border border-[#D4AF37]/25 bg-[#241812]/90 space-y-2"
                    >
                        <h3 class="text-xl font-bold text-[#FDFBF7]">{{ ev.name }}</h3>
                        <p class="text-sm text-[#D4AF37] font-sans">{{ ev.starts_at }}</p>
                        <p class="text-sm font-semibold text-[#EFE6D8] font-sans">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#C7B7A3] font-sans">{{ ev.address }}</p>
                    </div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="p-8 rounded-2xl border border-[#D4AF37]/30 bg-[#241812]/90 space-y-5">
                <h2 class="text-2xl font-bold text-center text-[#D4AF37]">Konfirmasi Kehadiran (RSVP)</h2>
                <div class="grid sm:grid-cols-2 gap-4 font-sans">
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-3 rounded-xl bg-[#1A120E] border border-[#D4AF37]/30 text-[#FDFBF7] text-sm focus:outline-none focus:border-[#D4AF37]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-3 rounded-xl bg-[#1A120E] border border-[#D4AF37]/30 text-[#FDFBF7] text-sm focus:outline-none focus:border-[#D4AF37]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Berhalangan Hadir</option>
                    </select>
                </div>
                <textarea
                    v-model="rsvpForm.message"
                    rows="3"
                    placeholder="Tuliskan doa & ucapan restu..."
                    class="w-full px-4 py-3 rounded-xl bg-[#1A120E] border border-[#D4AF37]/30 text-[#FDFBF7] text-sm font-sans focus:outline-none focus:border-[#D4AF37]"
                />
                <div class="text-center">
                    <button
                        @click="submitRsvp"
                        class="px-8 py-3 rounded-full bg-[#D4AF37] text-[#1A120E] font-sans font-bold text-xs uppercase tracking-widest hover:bg-[#E5C158] transition-colors"
                    >
                        Kirim Ucapan
                    </button>
                </div>
            </section>
        </main>
    </div>
</template>
