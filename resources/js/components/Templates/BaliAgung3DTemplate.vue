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
    fullName: 'I Gusti Ngurah Rama, S.T.',
    father: 'I Gusti Ngurah Hendra',
    mother: 'Ni Luh Putu Ratna',
});

const bride = computed(() => props.invitationData?.couple?.bride || {
    nickname: 'Shinta',
    fullName: 'Ni Putu Shinta Dewi, S.E.',
    father: 'I Made Surya',
    mother: 'Ni Ketut Dewi',
});

const openInvitation = () => {
    isOpening.value = true;
    setTimeout(() => {
        isOpened.value = true;
    }, 950);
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

    const embers = Array.from({ length: 50 }, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2.5 + 0.8,
        vy: -Math.random() * 0.5 - 0.15,
        vx: (Math.random() - 0.5) * 0.3,
        alpha: Math.random() * 0.6 + 0.25,
    }));

    const render = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (const e of embers) {
            e.y += e.vy;
            e.x += e.vx;
            if (e.y < -10) {
                e.y = canvas.height + 10;
                e.x = Math.random() * canvas.width;
            }
            ctx.beginPath();
            ctx.arc(e.x, e.y, e.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(229, 184, 75, ${e.alpha})`;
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
    <div class="relative min-h-screen bg-[#1C1212] text-[#FAF6EC] font-serif overflow-x-hidden selection:bg-[#E5B84B] selection:text-[#1C1212]">
        <canvas ref="canvasRef" class="fixed inset-0 pointer-events-none z-10" />

        <!-- 3D Candi Bentar Split Gate Cover -->
        <div
            v-if="!isOpened"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden"
            style="perspective: 1400px;"
        >
            <!-- Left Gate -->
            <div
                class="absolute inset-y-0 left-0 w-1/2 bg-gradient-to-r from-[#2D0D0D] to-[#4A1414] border-r-2 border-[#E5B84B]/50 transition-transform duration-1000 ease-in-out"
                :class="isOpening ? '-translate-x-full' : 'translate-x-0'"
            />
            <!-- Right Gate -->
            <div
                class="absolute inset-y-0 right-0 w-1/2 bg-gradient-to-l from-[#2D0D0D] to-[#4A1414] border-l-2 border-[#E5B84B]/50 transition-transform duration-1000 ease-in-out"
                :class="isOpening ? 'translate-x-full' : 'translate-x-0'"
            />

            <!-- Center Content -->
            <div
                class="relative z-10 px-6 text-center transition-all duration-700"
                :class="isOpening ? 'opacity-0 scale-90' : 'opacity-100 scale-100'"
            >
                <!-- Candi Bentar SVG -->
                <svg class="w-32 h-28 mx-auto mb-5 text-[#E5B84B]" viewBox="0 0 160 120" fill="none">
                    <path d="M25 110L42 15H68V110H25Z" stroke="currentColor" stroke-width="2" fill="rgba(229,184,75,0.12)" />
                    <path d="M135 110L118 15H92V110H135Z" stroke="currentColor" stroke-width="2" fill="rgba(229,184,75,0.12)" />
                    <path d="M35 40H68M32 65H68M28 90H68M92 40H125M92 65H128M92 90H132" stroke="currentColor" stroke-width="1.2" opacity="0.7" />
                </svg>

                <p class="text-xs uppercase tracking-[0.35em] text-[#E5B84B] mb-3">Pawiwahan · Puri Agung Bali</p>
                <h1 class="text-4xl sm:text-5xl font-bold text-[#FAF6EC] mb-4">
                    {{ groom.nickname }} <span class="text-[#E5B84B] font-script text-5xl">&amp;</span> {{ bride.nickname }}
                </h1>

                <div v-if="guestName" class="mb-8 px-6 py-3 rounded-xl border border-[#E5B84B]/40 bg-[#1C1212]/70 backdrop-blur-sm">
                    <p class="text-[11px] uppercase tracking-[0.25em] text-[#E5B84B]/80 mb-1">Kepada Yth.</p>
                    <p class="text-lg font-semibold text-[#FAF6EC]">{{ guestName }}</p>
                </div>

                <button
                    @click="openInvitation"
                    class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#C89E47] via-[#E5B84B] to-[#C89E47] text-[#1C1212] font-sans font-bold text-xs uppercase tracking-[0.25em] shadow-[0_0_30px_rgba(229,184,75,0.45)] hover:scale-105 transition-transform"
                >
                    Buka Undangan
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <main class="relative z-20 max-w-4xl mx-auto px-5 py-16 space-y-20">
            <section class="text-center space-y-6 pt-8">
                <p class="text-xs uppercase tracking-[0.35em] text-[#E5B84B]">Om Swastyastu</p>
                <h2 class="text-3xl sm:text-5xl font-bold text-[#FAF6EC]">
                    {{ groom.nickname }} &amp; {{ bride.nickname }}
                </h2>
                <p class="max-w-xl mx-auto text-sm sm:text-base text-[#E6DCCF]/85 leading-relaxed font-sans">
                    {{ invitationData?.quote?.text || 'Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada upacara Pawiwahan kami.' }}
                </p>
            </section>

            <section class="grid md:grid-cols-2 gap-8">
                <div class="p-8 rounded-2xl border border-[#E5B84B]/30 bg-gradient-to-br from-[#3A1212] to-[#1C1212] shadow-2xl">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#E5B84B] mb-2">Mempelai Pria</p>
                    <h3 class="text-2xl font-bold text-[#FAF6EC] mb-2">{{ groom.fullName }}</h3>
                    <p class="text-sm text-[#D6C7B2] font-sans">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                </div>
                <div class="p-8 rounded-2xl border border-[#E5B84B]/30 bg-gradient-to-br from-[#3A1212] to-[#1C1212] shadow-2xl">
                    <p class="text-[11px] uppercase tracking-[0.3em] text-[#E5B84B] mb-2">Mempelai Wanita</p>
                    <h3 class="text-2xl font-bold text-[#FAF6EC] mb-2">{{ bride.fullName }}</h3>
                    <p class="text-sm text-[#D6C7B2] font-sans">Putri dari {{ bride.father }} &amp; {{ bride.mother }}</p>
                </div>
            </section>

            <section v-if="events?.length" class="space-y-6">
                <h2 class="text-center text-2xl sm:text-3xl font-bold text-[#E5B84B]">Rangkaian Acara</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-7 rounded-2xl border border-[#E5B84B]/25 bg-[#2A1414]/90 space-y-2"
                    >
                        <h3 class="text-xl font-bold text-[#FAF6EC]">{{ ev.name }}</h3>
                        <p class="text-sm text-[#E5B84B] font-sans">{{ ev.starts_at }}</p>
                        <p class="text-sm font-semibold text-[#FAF6EC] font-sans">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#C7B7A3] font-sans">{{ ev.address }}</p>
                    </div>
                </div>
            </section>

            <section class="p-8 rounded-2xl border border-[#E5B84B]/30 bg-[#2A1414]/90 space-y-5">
                <h2 class="text-2xl font-bold text-center text-[#E5B84B]">Konfirmasi Kehadiran (RSVP)</h2>
                <div class="grid sm:grid-cols-2 gap-4 font-sans">
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-3 rounded-xl bg-[#1C1212] border border-[#E5B84B]/30 text-[#FAF6EC] text-sm focus:outline-none focus:border-[#E5B84B]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-3 rounded-xl bg-[#1C1212] border border-[#E5B84B]/30 text-[#FAF6EC] text-sm focus:outline-none focus:border-[#E5B84B]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Berhalangan Hadir</option>
                    </select>
                </div>
                <textarea
                    v-model="rsvpForm.message"
                    rows="3"
                    placeholder="Tuliskan doa & ucapan restu..."
                    class="w-full px-4 py-3 rounded-xl bg-[#1C1212] border border-[#E5B84B]/30 text-[#FAF6EC] text-sm font-sans focus:outline-none focus:border-[#E5B84B]"
                />
                <div class="text-center">
                    <button
                        @click="submitRsvp"
                        class="px-8 py-3 rounded-full bg-[#E5B84B] text-[#1C1212] font-sans font-bold text-xs uppercase tracking-widest hover:bg-[#F0C75E] transition-colors"
                    >
                        Kirim Ucapan
                    </button>
                </div>
            </section>
        </main>
    </div>
</template>
