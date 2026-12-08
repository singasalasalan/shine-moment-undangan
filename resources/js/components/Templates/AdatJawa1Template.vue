<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import confetti from 'canvas-confetti';

const props = defineProps<{
    invitationData: any;
    events: any[];
    guestbook: any[];
    guestName?: string;
}>();

const emit = defineEmits(['submit-rsvp', 'submit-guestbook']);

const isOpened = ref(false);
const isOpening = ref(false);
const isPlaying = ref(false);
const audioRef = ref<HTMLAudioElement | null>(null);
const copiedText = ref('');
const activeLightboxImg = ref<string | null>(null);
const scrollY = ref(0);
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
    father: 'K.R.T. Hendra Wijaya',
    mother: 'R.Ay. Ratna Kusuma',
    photo: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
});

const bride = computed(() => props.invitationData?.couple?.bride || {
    nickname: 'Shinta',
    fullName: 'Raden Ajeng Shinta Dewi, S.E.',
    father: 'K.R.T. Surya Diningrat',
    mother: 'R.Ay. Dewi Lestari',
    photo: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&q=80',
});

const weddingDateText = computed(() => props.events?.[0]?.starts_at || '28 Desember 2026');
const videoUrl = computed(() => props.invitationData?.videoUrl || '');
const musicSrc = computed(() => props.invitationData?.musicUrl || '/images/templates/adat-jawa-1/audio/gending.mp3');

const gallery = computed(() => {
    const g = props.invitationData?.gallery;
    if (Array.isArray(g) && g.length > 0) return g;
    return [
        'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80',
        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80',
        'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80',
        'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=800&q=80',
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

const openInvitation = () => {
    isOpening.value = true;
    if (audioRef.value) {
        audioRef.value.play().then(() => { isPlaying.value = true; }).catch(() => {});
    }
    setTimeout(() => {
        isOpened.value = true;
    }, 900);
};

const toggleMusic = () => {
    if (!audioRef.value) return;
    if (isPlaying.value) {
        audioRef.value.pause();
        isPlaying.value = false;
    } else {
        audioRef.value.play().then(() => { isPlaying.value = true; }).catch(() => {});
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
    confetti({ particleCount: 55, spread: 70, origin: { y: 0.7 }, colors: ['#E99A43', '#C76B27', '#F4EBDD'] });
};

const handleScroll = () => {
    scrollY.value = window.scrollY || 0;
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
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <div class="min-h-screen bg-[#24120D] text-[#35190F] font-serif overflow-x-hidden selection:bg-[#E99A43] selection:text-[#24120D]">
        <audio ref="audioRef" :src="musicSrc" loop preload="auto" />

        <!-- Floating Music Control -->
        <button
            v-if="isOpened"
            @click="toggleMusic"
            class="fixed bottom-5 right-5 z-40 w-12 h-12 rounded-full bg-[#C76B27] text-[#F4EBDD] border-2 border-[#E99A43] shadow-2xl flex items-center justify-center font-sans text-xs font-bold hover:scale-105 transition-transform"
            :title="isPlaying ? 'Pause Gending' : 'Play Gending'"
        >
            {{ isPlaying ? '❚❚' : '▶' }}
        </button>

        <!-- 1. CINEMATIC COVER (Referensi 1: Wayang & Cahaya Jingga) -->
        <div
            v-if="!isOpened"
            class="fixed inset-0 z-50 flex flex-col items-center justify-center px-6 text-center bg-[#24120D] text-[#F4EBDD] transition-all duration-1000 overflow-hidden"
            :class="isOpening ? 'opacity-0 scale-110 pointer-events-none' : 'opacity-100 scale-100'"
        >
            <img
                src="/images/templates/adat-jawa-1/ref-cover.jpg"
                alt="Wayang Heritage"
                class="absolute inset-0 w-full h-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#24120D]/90 via-[#24120D]/35 to-[#24120D]/60" />

            <div class="relative z-10 max-w-md w-full space-y-4">
                <p class="text-xs uppercase tracking-[0.4em] text-[#E99A43] font-sans font-semibold">The Wedding Of</p>
                <h1 class="text-4xl sm:text-5xl font-bold text-[#F4EBDD] drop-shadow-[0_4px_16px_rgba(36,18,13,0.9)]">
                    {{ groom.nickname }} <span class="text-[#E99A43]">&amp;</span> {{ bride.nickname }}
                </h1>
                <p class="text-xs tracking-[0.25em] text-[#E7D5BB] font-sans">{{ weddingDateText }}</p>

                <div v-if="guestName" class="my-5 px-6 py-3 rounded-xl border border-[#E99A43]/50 bg-[#24120D]/75 backdrop-blur-sm">
                    <p class="text-[11px] uppercase tracking-[0.25em] text-[#E99A43] font-sans mb-1">Kepada Yth.</p>
                    <p class="text-base font-semibold text-[#F4EBDD]">{{ guestName }}</p>
                </div>

                <button
                    @click="openInvitation"
                    class="mt-3 px-9 py-3.5 rounded-full bg-gradient-to-r from-[#C76B27] via-[#E99A43] to-[#C76B27] text-[#24120D] font-sans font-bold text-xs uppercase tracking-[0.25em] shadow-[0_0_30px_rgba(233,154,67,0.5)] hover:scale-105 transition-transform"
                >
                    Buka Undangan
                </button>
            </div>
        </div>

        <!-- MAIN CONTAINER -->
        <div class="max-w-[480px] mx-auto min-h-screen relative shadow-[0_0_90px_rgba(0,0,0,0.85)] overflow-hidden">
            <!-- 2. HERO (Dark Brown & Burnt Orange) -->
            <section class="relative py-20 px-6 text-center bg-[#24120D] text-[#F4EBDD] overflow-hidden">
                <img
                    src="/images/templates/adat-jawa-1/ref-cover.jpg"
                    alt=""
                    class="absolute inset-0 w-full h-full object-cover opacity-35"
                    :style="{ transform: `translateY(${scrollY * 0.12}px)` }"
                />
                <div class="relative z-10 space-y-4">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#E99A43] font-sans">Assalamu'alaikum Wr. Wb.</p>
                    <h2 class="text-3xl font-bold text-[#F4EBDD]">{{ groom.nickname }} &amp; {{ bride.nickname }}</h2>
                    <p class="text-xs sm:text-sm text-[#E7D5BB] font-sans leading-relaxed">
                        {{ invitationData?.quote?.text || 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.' }}
                    </p>
                </div>
            </section>

            <!-- MEGA MENDUNG DIVIDER (Referensi 2) -->
            <div class="relative h-24 bg-[#24120D] overflow-hidden">
                <img
                    src="/images/templates/adat-jawa-1/ref-megamendung.jpg"
                    alt="Mega Mendung"
                    class="w-full h-full object-cover opacity-90"
                    :style="{ transform: `translateX(${Math.sin(scrollY * 0.005) * 10}px)` }"
                />
            </div>

            <!-- 3. PROFIL MEMPELAI (Referensi 3: Cream Ivory & Wayang) -->
            <section class="relative py-16 px-6 text-center bg-[#F4EBDD] overflow-hidden">
                <img src="/images/templates/adat-jawa-1/ref-cream.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-85" />
                <div class="relative z-10 space-y-8">
                    <h2 class="text-2xl font-bold text-[#35190F]">Mempelai Berbahagia</h2>

                    <div class="p-6 rounded-2xl bg-[#F4EBDD]/90 border border-[#B68A52]/50 shadow-xl">
                        <img :src="groom.photo || 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80'" alt="Mempelai Pria" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#C76B27] shadow-lg mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#C76B27] font-sans font-semibold mb-1">Mempelai Pria</p>
                        <h3 class="text-xl font-bold text-[#35190F]">{{ groom.fullName }}</h3>
                        <p class="text-xs text-[#35190F]/80 font-sans mt-1">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F4EBDD]/90 border border-[#B68A52]/50 shadow-xl">
                        <img :src="bride.photo || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&q=80'" alt="Mempelai Wanita" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#C76B27] shadow-lg mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#C76B27] font-sans font-semibold mb-1">Mempelai Wanita</p>
                        <h3 class="text-xl font-bold text-[#35190F]">{{ bride.fullName }}</h3>
                        <p class="text-xs text-[#35190F]/80 font-sans mt-1">Putri dari {{ bride.father }} &amp; {{ bride.mother }}</p>
                    </div>
                </div>
            </section>

            <!-- 4. COUNTDOWN & ACARA (Dark Chocolate & Golden Amber) -->
            <section class="relative py-16 px-6 text-center bg-[#35190F] text-[#F4EBDD] space-y-8">
                <h2 class="text-2xl font-bold text-[#E99A43]">Menuju Hari Bahagia</h2>
                <div class="grid grid-cols-4 gap-2.5 font-sans">
                    <div v-for="(val, label) in { Hari: countdown.days, Jam: countdown.hours, Menit: countdown.minutes, Detik: countdown.seconds }" :key="label" class="p-3 rounded-xl bg-[#24120D] border border-[#B68A52]/50">
                        <div class="text-xl font-bold text-[#E99A43]">{{ val }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-[#E7D5BB]">{{ label }}</div>
                    </div>
                </div>

                <div v-if="events?.length" class="space-y-4">
                    <div v-for="ev in events" :key="ev.id || ev.name" class="p-6 rounded-2xl bg-[#24120D]/90 border border-[#B68A52]/40 space-y-2">
                        <h3 class="text-lg font-bold text-[#E99A43]">{{ ev.name }}</h3>
                        <p class="text-xs font-semibold text-[#F4EBDD] font-sans">{{ ev.starts_at }}</p>
                        <p class="text-sm font-bold text-[#E7D5BB] font-sans">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#E7D5BB]/80 font-sans">{{ ev.address }}</p>
                        <a
                            v-if="ev.map_url"
                            :href="ev.map_url"
                            target="_blank"
                            class="inline-block mt-2 px-5 py-2 rounded-full bg-[#C76B27] text-[#F4EBDD] font-sans text-xs font-bold uppercase tracking-wider"
                        >
                            Buka Google Maps
                        </a>
                    </div>
                </div>
            </section>

            <!-- 5. LOVE STORY & GALERI (Cream Ivory) -->
            <section class="relative py-16 px-6 bg-[#E7D5BB] space-y-10">
                <div class="space-y-4">
                    <h2 class="text-2xl font-bold text-center text-[#35190F]">Kisah Cinta</h2>
                    <div v-for="(item, idx) in stories" :key="idx" class="p-5 rounded-2xl bg-[#F4EBDD] border border-[#B68A52]/40 shadow-sm">
                        <span class="text-xs font-bold font-sans text-[#F4EBDD] bg-[#C76B27] px-2.5 py-0.5 rounded-full">{{ item.year }}</span>
                        <h3 class="text-base font-bold text-[#35190F] mt-2">{{ item.title }}</h3>
                        <p class="text-xs text-[#35190F]/80 font-sans mt-1 leading-relaxed">{{ item.desc }}</p>
                    </div>
                </div>

                <div v-if="videoUrl" class="space-y-3">
                    <h2 class="text-2xl font-bold text-center text-[#35190F]">Video Prewedding</h2>
                    <div class="rounded-2xl overflow-hidden border-2 border-[#B68A52] shadow-lg aspect-video">
                        <iframe :src="videoUrl" class="w-full h-full" allowfullscreen />
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="text-2xl font-bold text-center text-[#35190F]">Galeri Foto</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <div
                            v-for="(img, i) in gallery"
                            :key="i"
                            @click="activeLightboxImg = img"
                            class="cursor-pointer rounded-xl overflow-hidden border-2 border-[#B68A52]/60 shadow-md aspect-[3/4]"
                        >
                            <img :src="img" alt="Galeri" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- 6. HADIAH & RSVP (Dark Brown & Burnt Orange) -->
            <section class="relative py-16 px-6 bg-[#24120D] text-[#F4EBDD] space-y-8">
                <div class="space-y-4 text-center">
                    <h2 class="text-2xl font-bold text-[#E99A43]">Tanda Kasih</h2>
                    <div v-for="(g, i) in gifts" :key="i" class="p-5 rounded-2xl bg-[#35190F] border border-[#B68A52]/40 space-y-2">
                        <p class="text-sm font-bold text-[#E99A43]">{{ g.bank }}</p>
                        <p class="text-lg font-bold tracking-wider text-[#F4EBDD] font-sans">{{ g.account }}</p>
                        <p class="text-xs text-[#E7D5BB] font-sans">a.n. {{ g.name }}</p>
                        <button @click="copyAccount(g.account)" class="px-5 py-2 rounded-full bg-[#C76B27] text-[#F4EBDD] font-sans text-xs font-bold">
                            {{ copiedText === g.account ? 'Tersalin!' : 'Salin Nomor Rekening' }}
                        </button>
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-[#35190F] border border-[#B68A52]/40 space-y-4 font-sans">
                    <h2 class="text-xl font-bold text-center text-[#E99A43] font-serif">RSVP &amp; Ucapan</h2>
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#24120D] border border-[#B68A52]/40 text-[#F4EBDD] text-sm focus:outline-none focus:border-[#E99A43]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#24120D] border border-[#B68A52]/40 text-[#F4EBDD] text-sm focus:outline-none focus:border-[#E99A43]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Tidak Hadir</option>
                    </select>
                    <textarea
                        v-model="rsvpForm.message"
                        rows="3"
                        placeholder="Tuliskan doa & ucapan restu..."
                        class="w-full px-4 py-2.5 rounded-xl bg-[#24120D] border border-[#B68A52]/40 text-[#F4EBDD] text-sm focus:outline-none focus:border-[#E99A43]"
                    />
                    <button
                        @click="submitRsvp"
                        class="w-full py-3 rounded-full bg-gradient-to-r from-[#C76B27] to-[#E99A43] text-[#24120D] font-bold text-xs uppercase tracking-widest"
                    >
                        Kirim Ucapan
                    </button>

                    <div v-if="guestbook?.length" class="pt-4 border-t border-[#B68A52]/30 space-y-3 max-h-60 overflow-y-auto">
                        <div v-for="entry in guestbook" :key="entry.id" class="p-3 rounded-xl bg-[#24120D] border border-[#B68A52]/20">
                            <p class="text-xs font-bold text-[#E99A43]">{{ entry.guest_name }}</p>
                            <p class="text-xs text-[#E7D5BB] mt-0.5">{{ entry.message }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FOOTER DEKORATIF MEGA MENDUNG -->
            <footer class="relative py-12 px-6 text-center bg-[#24120D] text-[#E7D5BB] overflow-hidden">
                <img src="/images/templates/adat-jawa-1/ref-megamendung.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25" />
                <div class="relative z-10 space-y-2">
                    <p class="text-xs uppercase tracking-[0.3em] text-[#E99A43] font-sans">Terima Kasih</p>
                    <h3 class="text-2xl font-bold text-[#F4EBDD]">{{ groom.nickname }} &amp; {{ bride.nickname }}</h3>
                </div>
            </footer>
        </div>

        <!-- Gallery Lightbox Modal -->
        <div
            v-if="activeLightboxImg"
            @click="activeLightboxImg = null"
            class="fixed inset-0 z-50 bg-black/90 backdrop-blur-sm flex items-center justify-center p-4"
        >
            <img :src="activeLightboxImg" alt="Preview" class="max-w-full max-h-[88vh] rounded-2xl border-2 border-[#E99A43] shadow-2xl" />
        </div>
    </div>
</template>
