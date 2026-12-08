<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps<{
    invitationData: any;
    events: any[];
    guestbook: any[];
    guestName?: string;
}>();

const emit = defineEmits(['submit-rsvp', 'submit-guestbook']);

const isOpened = ref(false);
const isPlaying = ref(false);
const audioRef = ref<HTMLAudioElement | null>(null);
const copiedText = ref('');
const countdown = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 });
let timerInterval: any = null;

const rsvpForm = ref({
    guest_name: props.guestName || '',
    attendance: 'hadir',
    guests_count: 1,
    message: '',
});

const groom = computed(() => props.invitationData?.couple?.groom || {
    nickname: 'Rama',
    fullName: 'Raden Mas Rama Wijaya, S.T.',
    father: 'Bpk. Hendra Wijaya',
    mother: 'Ibu Ratna Sari',
    photo: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
});

const bride = computed(() => props.invitationData?.couple?.bride || {
    nickname: 'Shinta',
    fullName: 'Raden Ajeng Shinta Dewi, S.E.',
    father: 'Bpk. Surya Kusuma',
    mother: 'Ibu Dewi Lestari',
    photo: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&q=80',
});

const coverPhoto = computed(() => props.invitationData?.coverImage || 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900&q=80');
const videoUrl = computed(() => props.invitationData?.videoUrl || '');

const gallery = computed(() => {
    const g = props.invitationData?.gallery;
    if (Array.isArray(g) && g.length > 0) return g;
    return [
        'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
        'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80',
        'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=800&q=80',
        'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=800&q=80',
        'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&q=80',
    ];
});

const stories = computed(() => {
    const s = props.invitationData?.stories;
    if (Array.isArray(s) && s.length > 0) return s;
    return [
        { year: '2022', title: 'Pertama Bertemu', desc: 'Pertemuan sederhana di Yogyakarta yang menjadi awal dari segala cerita indah kami.' },
        { year: '2024', title: 'Lamaran', desc: 'Dengan restu kedua keluarga besar, kami mengikat janji menuju pelaminan.' },
        { year: '2026', title: 'Hari Bahagia', desc: 'Memulai lembaran baru sebagai keluarga yang sakinah, mawaddah, warahmah.' },
    ];
});

const gifts = computed(() => {
    const g = props.invitationData?.gifts;
    if (Array.isArray(g) && g.length > 0) return g;
    return [
        { bank: 'Bank Mandiri', account: '1370012345678', name: 'Rama Wijaya' },
        { bank: 'Bank BCA', account: '0371234567', name: 'Shinta Dewi' },
    ];
});

const musicSrc = computed(() => props.invitationData?.musicUrl || '/images/templates/adat-jawa-1/audio/gending.mp3');

const openInvitation = () => {
    isOpened.value = true;
    if (audioRef.value) {
        audioRef.value.play().then(() => {
            isPlaying.value = true;
        }).catch(() => {});
    }
};

const toggleMusic = () => {
    if (!audioRef.value) return;
    if (isPlaying.value) {
        audioRef.value.pause();
        isPlaying.value = false;
    } else {
        audioRef.value.play().then(() => {
            isPlaying.value = true;
        }).catch(() => {});
    }
};

const copyAccount = (text: string) => {
    navigator.clipboard?.writeText(text);
    copiedText.value = text;
    setTimeout(() => (copiedText.value = ''), 2000);
};

const submitRsvp = () => {
    if (!rsvpForm.value.guest_name.trim()) return;
    emit('submit-rsvp', { ...rsvpForm.value });
    rsvpForm.value.message = '';
};

const updateCountdown = () => {
    const targetStr = props.events?.[0]?.starts_at || '2026-12-28 08:00:00';
    const target = new Date(targetStr.replace(' ', 'T')).getTime();
    const diff = Math.max(0, target - Date.now());
    countdown.value = {
        days: Math.floor(diff / (1000 * 60 * 60 * 24)),
        hours: Math.floor((diff / (1000 * 60 * 60)) % 24),
        minutes: Math.floor((diff / (1000 * 60)) % 60),
        seconds: Math.floor((diff / 1000) % 60),
    };
};

onMounted(() => {
    updateCountdown();
    timerInterval = setInterval(updateCountdown, 1000);
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
});
</script>

<template>
    <div class="min-h-screen bg-[#1B130E] text-[#2D1E14] font-serif overflow-x-hidden">
        <audio ref="audioRef" :src="musicSrc" loop preload="auto" />

        <!-- Floating Music Control -->
        <button
            v-if="isOpened"
            @click="toggleMusic"
            class="fixed bottom-5 right-5 z-40 w-11 h-11 rounded-full bg-[#D4AF37] text-[#1B130E] shadow-xl flex items-center justify-center font-sans text-xs font-bold hover:scale-105 transition-transform"
            :title="isPlaying ? 'Pause Gending' : 'Play Gending'"
        >
            {{ isPlaying ? '❚❚' : '▶' }}
        </button>

        <div
            class="max-w-[480px] mx-auto min-h-screen relative bg-[#FAF5EB] shadow-[0_0_80px_rgba(0,0,0,0.8)] overflow-hidden"
        >
            <!-- Subtle Batik SVG Pattern -->
            <div
                class="absolute inset-0 pointer-events-none opacity-[0.07]"
                style="background-image: url('/images/templates/adat-jawa-1/patterns/batik.svg'); background-size: 220px;"
            />

            <!-- Cover Screen -->
            <div
                v-if="!isOpened"
                class="fixed inset-0 z-50 max-w-[480px] mx-auto flex flex-col items-center justify-center px-6 text-center bg-[#1B130E] text-[#FAF5EB] overflow-hidden"
            >
                <img :src="coverPhoto" alt="" class="absolute inset-0 w-full h-full object-cover opacity-35" />
                <img src="/images/templates/adat-jawa-1/ornaments/wing-left.webp" alt="" class="absolute left-0 top-1/2 -translate-y-1/2 w-20 opacity-75 pointer-events-none" />
                <img src="/images/templates/adat-jawa-1/ornaments/wing-right.webp" alt="" class="absolute right-0 top-1/2 -translate-y-1/2 w-20 opacity-75 pointer-events-none" />

                <div class="relative z-10 space-y-4">
                    <img src="/images/templates/adat-jawa-1/ornaments/gunungan.webp" alt="Gunungan" class="w-24 mx-auto drop-shadow-[0_10px_25px_rgba(212,175,55,0.45)] animate-pulse" />
                    <p class="text-xs uppercase tracking-[0.35em] text-[#D4AF37] font-sans">The Wedding Of</p>
                    <h1 class="text-4xl font-bold text-[#FAF5EB]">
                        {{ groom.nickname }} <span class="text-[#D4AF37] font-script text-5xl">&amp;</span> {{ bride.nickname }}
                    </h1>

                    <div v-if="guestName" class="my-4 px-6 py-3 rounded-xl border border-[#D4AF37]/40 bg-[#1B130E]/75 backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#E6C96E] font-sans mb-1">Kepada Yth.</p>
                        <p class="text-base font-semibold text-[#FAF5EB]">{{ guestName }}</p>
                    </div>

                    <button
                        @click="openInvitation"
                        class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#B07F3F] via-[#D4AF37] to-[#B07F3F] text-[#1B130E] font-sans font-bold text-xs uppercase tracking-[0.25em] shadow-lg hover:scale-105 transition-transform"
                    >
                        Buka Undangan
                    </button>
                </div>
            </div>

            <!-- Top Fringe Ornament -->
            <img src="/images/templates/adat-jawa-1/ornaments/fringe-band.svg" alt="" class="w-full h-8 object-cover relative z-10" />

            <!-- Main Content -->
            <div class="relative z-10 px-6 py-10 space-y-12 text-center">
                <!-- Hero -->
                <section class="space-y-4">
                    <img src="/images/templates/adat-jawa-1/ornaments/wayang.webp" alt="Wayang" class="w-20 mx-auto opacity-85" />
                    <p class="text-xs uppercase tracking-[0.3em] text-[#8D6034] font-sans font-semibold">Pawiwahan Ageng</p>
                    <h2 class="text-3xl font-bold text-[#2D1E14]">
                        {{ groom.nickname }} &amp; {{ bride.nickname }}
                    </h2>
                    <img src="/images/templates/adat-jawa-1/ornaments/ring.webp" alt="Ring" class="w-12 mx-auto" />
                    <p class="text-sm text-[#5A4638] font-sans leading-relaxed">
                        {{ invitationData?.quote?.text || 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.' }}
                    </p>
                </section>

                <!-- Countdown -->
                <section class="grid grid-cols-4 gap-2.5 font-sans">
                    <div v-for="(val, label) in { Hari: countdown.days, Jam: countdown.hours, Menit: countdown.minutes, Detik: countdown.seconds }" :key="label" class="p-3 rounded-xl bg-[#2D1E14] text-[#FAF5EB] border border-[#D4AF37]/40 shadow-md">
                        <div class="text-xl font-bold text-[#D4AF37]">{{ val }}</div>
                        <div class="text-[10px] uppercase tracking-wider opacity-85">{{ label }}</div>
                    </div>
                </section>

                <!-- Couple -->
                <section class="space-y-6">
                    <img src="/images/templates/adat-jawa-1/ornaments/ribbon.webp" alt="" class="w-36 mx-auto opacity-85" />

                    <div class="p-6 rounded-2xl bg-white/90 border border-[#D4AF37]/35 shadow-lg">
                        <img :src="groom.photo || 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80'" alt="Mempelai Pria" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#D4AF37] shadow-md mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#8D6034] font-sans mb-1">Mempelai Pria</p>
                        <h3 class="text-xl font-bold text-[#2D1E14]">{{ groom.fullName }}</h3>
                        <p class="text-xs text-[#6B5749] font-sans mt-1">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-white/90 border border-[#D4AF37]/35 shadow-lg">
                        <img :src="bride.photo || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&q=80'" alt="Mempelai Wanita" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#D4AF37] shadow-md mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#8D6034] font-sans mb-1">Mempelai Wanita</p>
                        <h3 class="text-xl font-bold text-[#2D1E14]">{{ bride.fullName }}</h3>
                        <p class="text-xs text-[#6B5749] font-sans mt-1">Putri dari {{ bride.father }} &amp; {{ bride.mother }}</p>
                    </div>
                </section>

                <!-- Events -->
                <section v-if="events?.length" class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#2D1E14]">Rangkaian Acara</h2>
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-6 rounded-2xl bg-white/90 border border-[#D4AF37]/35 shadow-md space-y-1.5"
                    >
                        <h3 class="text-lg font-bold text-[#8D6034]">{{ ev.name }}</h3>
                        <p class="text-xs font-semibold text-[#2D1E14] font-sans">{{ ev.starts_at }}</p>
                        <p class="text-sm font-bold text-[#2D1E14] font-sans">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#6B5749] font-sans">{{ ev.address }}</p>
                    </div>
                </section>

                <!-- Love Story -->
                <section class="space-y-4 text-left">
                    <h2 class="text-2xl font-bold text-center text-[#2D1E14]">Kisah Cinta</h2>
                    <div v-for="(item, idx) in stories" :key="idx" class="p-5 rounded-2xl bg-white/90 border border-[#D4AF37]/30 shadow-sm">
                        <span class="text-xs font-bold font-sans text-[#FAF5EB] bg-[#8D6034] px-2.5 py-0.5 rounded-full">{{ item.year }}</span>
                        <h3 class="text-base font-bold text-[#2D1E14] mt-2">{{ item.title }}</h3>
                        <p class="text-xs text-[#6B5749] font-sans mt-1 leading-relaxed">{{ item.desc }}</p>
                    </div>
                </section>

                <!-- Video Embed (if configured) -->
                <section v-if="videoUrl" class="space-y-3">
                    <h2 class="text-2xl font-bold text-[#2D1E14]">Video Prewedding</h2>
                    <div class="rounded-2xl overflow-hidden border-2 border-[#D4AF37]/50 shadow-lg aspect-video">
                        <iframe :src="videoUrl" class="w-full h-full" allowfullscreen />
                    </div>
                </section>

                <!-- Gallery -->
                <section class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#2D1E14]">Galeri Bahagia</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <div v-for="(img, i) in gallery" :key="i" class="rounded-xl overflow-hidden border-2 border-[#D4AF37]/40 shadow-md aspect-[3/4]">
                            <img :src="img" alt="Galeri" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
                        </div>
                    </div>
                </section>

                <!-- Digital Gift -->
                <section class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#2D1E14]">Tanda Kasih</h2>
                    <div v-for="(g, i) in gifts" :key="i" class="p-5 rounded-2xl bg-white/90 border border-[#D4AF37]/35 shadow-md space-y-2">
                        <p class="text-sm font-bold text-[#8D6034]">{{ g.bank }}</p>
                        <p class="text-lg font-bold tracking-wider text-[#2D1E14] font-sans">{{ g.account }}</p>
                        <p class="text-xs text-[#6B5749] font-sans">a.n. {{ g.name }}</p>
                        <button @click="copyAccount(g.account)" class="px-4 py-1.5 rounded-full bg-[#8D6034] text-white font-sans text-xs font-semibold">
                            {{ copiedText === g.account ? 'Tersalin!' : 'Salin Nomor Rekening' }}
                        </button>
                    </div>
                </section>

                <!-- RSVP & Guestbook -->
                <section class="p-6 rounded-2xl bg-white/95 border border-[#D4AF37]/35 shadow-lg space-y-4 text-left font-sans">
                    <h2 class="text-xl font-bold text-center text-[#2D1E14] font-serif">Konfirmasi Kehadiran</h2>
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#FAF5EB] border border-[#D4AF37]/35 text-sm focus:outline-none focus:border-[#8D6034]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#FAF5EB] border border-[#D4AF37]/35 text-sm focus:outline-none focus:border-[#8D6034]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Tidak Hadir</option>
                    </select>
                    <textarea
                        v-model="rsvpForm.message"
                        rows="3"
                        placeholder="Ucapan & Doa Restu..."
                        class="w-full px-4 py-2.5 rounded-xl bg-[#FAF5EB] border border-[#D4AF37]/35 text-sm focus:outline-none focus:border-[#8D6034]"
                    />
                    <button
                        @click="submitRsvp"
                        class="w-full py-3 rounded-full bg-[#8D6034] text-white font-bold text-xs uppercase tracking-widest hover:bg-[#6D4C2F] transition-colors"
                    >
                        Kirim Ucapan
                    </button>

                    <div v-if="guestbook?.length" class="pt-4 border-t border-[#D4AF37]/20 space-y-3 max-h-60 overflow-y-auto">
                        <div v-for="entry in guestbook" :key="entry.id" class="p-3 rounded-xl bg-[#FAF5EB] border border-[#D4AF37]/20">
                            <p class="text-xs font-bold text-[#2D1E14]">{{ entry.guest_name }}</p>
                            <p class="text-xs text-[#6B5749] mt-0.5">{{ entry.message }}</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
