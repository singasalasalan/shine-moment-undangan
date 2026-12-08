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

const copyAccount = (text: string) => {
    navigator.clipboard?.writeText(text);
    copiedText.value = text;
    setTimeout(() => (copiedText.value = ''), 2000);
};

const openInvitation = () => {
    isOpened.value = true;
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

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        },
        { threshold: 0.1 }
    );
    document.querySelectorAll('.inv-atas, .inv-bawah, .inv-kanan, .inv-kiri, .inv-zoom-in').forEach((el) => {
        observer.observe(el);
    });
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
});
</script>

<template>
    <div class="min-h-screen bg-[#1f0000] text-[#3b2a22] font-sans overflow-x-hidden">
        <div
            class="max-w-[480px] mx-auto min-h-screen relative shadow-[0_0_80px_rgba(0,0,0,0.75)] overflow-hidden"
            style="background: linear-gradient(180deg,rgba(115,0,0,.12),rgba(64,0,0,.22) 60%,rgba(31,0,0,.30)), url('/images/templates/jawa-maroon/bg-frame_m.jpg') repeat-y center/cover, #f0e3cc;"
        >
            <!-- Cover Screen -->
            <div
                v-if="!isOpened"
                class="fixed inset-0 z-50 max-w-[480px] mx-auto flex flex-col items-center justify-center px-6 text-center bg-[#400000] text-[#fbf3e6] overflow-hidden"
                style="perspective: 1200px;"
            >
                <img src="/images/templates/jawa-maroon/custom/media_1796732061808_70ad5a8f.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-55" />
                <img src="/images/templates/jawa-maroon/custom/media_1796732062176_71c2ea0f.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-screen" />
                <img src="/images/templates/jawa-maroon/lamp_m.png" alt="" class="absolute top-0 left-1/2 -translate-x-1/2 w-24 opacity-90 lamp-swing" />
                <img src="/images/templates/jawa-maroon/mandala_gold.png" alt="" class="w-40 h-40 mb-4 rotating opacity-85 relative z-10" />

                <div class="relative z-10 space-y-3">
                    <p class="text-xs uppercase tracking-[0.35em] text-[#d4af37] font-cinzel">The Wedding Of</p>
                    <h1 class="text-4xl font-bold text-[#fbf3e6] font-aston">
                        {{ groom.nickname }} &amp; {{ bride.nickname }}
                    </h1>

                    <div v-if="guestName" class="my-5 px-6 py-3 rounded-xl border border-[#d4af37]/40 bg-[#1f0000]/70 backdrop-blur-sm">
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#e6c96e] mb-1">Kepada Yth.</p>
                        <p class="text-base font-semibold text-[#fbf3e6]">{{ guestName }}</p>
                    </div>

                    <button
                        @click="openInvitation"
                        class="mt-2 px-8 py-3 rounded-full bg-gradient-to-r from-[#d4af37] to-[#e6c96e] text-[#1f0000] font-bold text-xs uppercase tracking-[0.25em] shadow-lg hover:scale-105 transition-transform"
                    >
                        Buka Undangan
                    </button>
                </div>

                <img src="/images/templates/jawa-maroon/bouquet_m.png" alt="" class="absolute bottom-0 left-1/2 -translate-x-1/2 w-64 opacity-90 pointer-events-none" />
            </div>

            <!-- Flying Birds & Cloud Ornament -->
            <img src="/images/templates/jawa-maroon/bird_left.png" alt="" class="bird bird-l w-16 top-24 left-0 opacity-85" />
            <img src="/images/templates/jawa-maroon/bird_right.png" alt="" class="bird bird-r w-16 top-40 right-0 opacity-85" />
            <img src="/images/templates/jawa-maroon/xiangyun_m.png" alt="" class="w-36 mx-auto pt-6 opacity-80 inv-bawah active" />

            <!-- Main Content -->
            <div class="relative z-10 px-6 pb-16 space-y-12 text-center">
                <!-- Hero + 3D Floating Joglo -->
                <section class="space-y-4 pt-2 inv-atas active">
                    <p class="text-xs uppercase tracking-[0.3em] text-[#730000] font-cinzel font-semibold">Pawiwahan Ageng</p>
                    <h2 class="text-4xl font-bold text-[#5a0000] font-aston">
                        {{ groom.nickname }} &amp; {{ bride.nickname }}
                    </h2>

                    <div class="relative my-4 rounded-2xl overflow-hidden border-2 border-[#d4af37]/60 shadow-2xl joglo-scene">
                        <img src="/images/templates/jawa-maroon/joglo_m.jpg" alt="Rumah Joglo" class="w-full h-56 object-cover" />
                        <img src="/images/templates/jawa-maroon/roses_m.png" alt="" class="absolute -bottom-3 -left-3 w-24 pointer-events-none" />
                        <img src="/images/templates/jawa-maroon/roses_m.png" alt="" class="absolute -bottom-3 -right-3 w-24 scale-x-[-1] pointer-events-none" />
                    </div>

                    <p class="text-sm text-[#3b2a22] leading-relaxed">
                        {{ invitationData?.quote?.text || 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.' }}
                    </p>
                </section>

                <!-- Countdown -->
                <section class="grid grid-cols-4 gap-2.5 inv-zoom-in active">
                    <div v-for="(val, label) in { Hari: countdown.days, Jam: countdown.hours, Menit: countdown.minutes, Detik: countdown.seconds }" :key="label" class="p-3 rounded-xl bg-[#5a0000] text-[#fbf3e6] border border-[#d4af37]/40 shadow-md">
                        <div class="text-xl font-bold font-cinzel text-[#e6c96e]">{{ val }}</div>
                        <div class="text-[10px] uppercase tracking-wider opacity-85">{{ label }}</div>
                    </div>
                </section>

                <!-- Couple with Photos -->
                <section class="relative space-y-6">
                    <img src="/images/templates/jawa-maroon/mandala.png" alt="" class="w-24 mx-auto rotating opacity-40" />

                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-xl inv-kiri active relative overflow-hidden">
                        <img src="/images/templates/jawa-maroon/vine_m.png" alt="" class="absolute top-0 right-0 w-16 opacity-60 pointer-events-none" />
                        <img :src="groom.photo || 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80'" alt="Mempelai Pria" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#d4af37] shadow-lg mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#730000] mb-1">Mempelai Pria</p>
                        <h3 class="text-xl font-bold text-[#400000] font-cinzel">{{ groom.fullName }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-xl inv-kanan active relative overflow-hidden">
                        <img src="/images/templates/jawa-maroon/vine_m.png" alt="" class="absolute top-0 left-0 w-16 scale-x-[-1] opacity-60 pointer-events-none" />
                        <img :src="bride.photo || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&q=80'" alt="Mempelai Wanita" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-[#d4af37] shadow-lg mb-4" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#730000] mb-1">Mempelai Wanita</p>
                        <h3 class="text-xl font-bold text-[#400000] font-cinzel">{{ bride.fullName }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1">Putri dari {{ bride.father }} &amp; {{ bride.mother }}</p>
                    </div>
                </section>

                <!-- Gebyok Showcase -->
                <div class="rounded-2xl overflow-hidden border-2 border-[#d4af37]/50 shadow-xl inv-zoom-in active">
                    <img src="/images/templates/jawa-maroon/gebyok_m.jpg" alt="Gebyok Jawa" class="w-full h-44 object-cover" />
                </div>

                <!-- Events -->
                <section v-if="events?.length" class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#5a0000] font-cinzel">Rangkaian Acara</h2>
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-md space-y-1.5 inv-atas active"
                    >
                        <h3 class="text-lg font-bold text-[#730000] font-cinzel">{{ ev.name }}</h3>
                        <p class="text-xs font-semibold text-[#3b2a22]">{{ ev.starts_at }}</p>
                        <p class="text-sm font-bold text-[#400000]">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#6a564a]">{{ ev.address }}</p>
                    </div>
                </section>

                <!-- Love Story -->
                <section class="space-y-4 text-left">
                    <h2 class="text-2xl font-bold text-center text-[#5a0000] font-cinzel">Kisah Cinta</h2>
                    <div v-for="(item, idx) in stories" :key="idx" class="p-5 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/20 shadow-sm">
                        <span class="text-xs font-bold text-[#d4af37] bg-[#5a0000] px-2.5 py-0.5 rounded-full">{{ item.year }}</span>
                        <h3 class="text-base font-bold text-[#400000] font-cinzel mt-2">{{ item.title }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1 leading-relaxed">{{ item.desc }}</p>
                    </div>
                </section>

                <!-- Gallery -->
                <section class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#5a0000] font-cinzel">Galeri Bahagia</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <div v-for="(img, i) in gallery" :key="i" class="rounded-xl overflow-hidden border-2 border-[#d4af37]/50 shadow-md aspect-[3/4]">
                            <img :src="img" alt="Galeri Prewedding" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
                        </div>
                    </div>
                </section>

                <!-- Digital Gift -->
                <section class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#5a0000] font-cinzel">Tanda Kasih</h2>
                    <p class="text-xs text-[#6a564a]">Doa restu Anda merupakan karunia yang sangat berarti bagi kami.</p>
                    <div v-for="(g, i) in gifts" :key="i" class="p-5 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-md space-y-2">
                        <p class="text-sm font-bold text-[#730000] font-cinzel">{{ g.bank }}</p>
                        <p class="text-lg font-bold tracking-wider text-[#3b2a22]">{{ g.account }}</p>
                        <p class="text-xs text-[#6a564a]">a.n. {{ g.name }}</p>
                        <button @click="copyAccount(g.account)" class="px-4 py-1.5 rounded-full bg-[#730000] text-[#fbf3e6] text-xs font-semibold">
                            {{ copiedText === g.account ? 'Tersalin!' : 'Salin Nomor Rekening' }}
                        </button>
                    </div>
                </section>

                <!-- RSVP & Guestbook -->
                <section class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-lg space-y-4 text-left inv-zoom-in active">
                    <h2 class="text-xl font-bold text-center text-[#5a0000] font-cinzel">Konfirmasi Kehadiran</h2>
                    <input
                        v-model="rsvpForm.guest_name"
                        type="text"
                        placeholder="Nama Lengkap"
                        class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#730000]/25 text-sm focus:outline-none focus:border-[#730000]"
                    />
                    <select
                        v-model="rsvpForm.attendance"
                        class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#730000]/25 text-sm focus:outline-none focus:border-[#730000]"
                    >
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Tidak Hadir</option>
                    </select>
                    <textarea
                        v-model="rsvpForm.message"
                        rows="3"
                        placeholder="Ucapan & Doa Restu..."
                        class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#730000]/25 text-sm focus:outline-none focus:border-[#730000]"
                    />
                    <button
                        @click="submitRsvp"
                        class="w-full py-3 rounded-full bg-[#730000] text-[#fbf3e6] font-bold text-xs uppercase tracking-widest hover:bg-[#5a0000] transition-colors"
                    >
                        Kirim Ucapan
                    </button>

                    <div v-if="guestbook?.length" class="pt-4 border-t border-[#730000]/15 space-y-3 max-h-60 overflow-y-auto">
                        <div v-for="entry in guestbook" :key="entry.id" class="p-3 rounded-xl bg-white border border-[#730000]/10">
                            <p class="text-xs font-bold text-[#5a0000]">{{ entry.guest_name }}</p>
                            <p class="text-xs text-[#6a564a] mt-0.5">{{ entry.message }}</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>

<style scoped>
@font-face {
    font-family: 'aston-script';
    src: url('/images/templates/jawa-maroon/aston-script.woff2') format('woff2');
    font-weight: normal;
    font-style: normal;
    font-display: swap;
}
.font-aston { font-family: 'aston-script', cursive; }

.inv-atas { transform: translateY(50%); opacity: 0; transition: transform 1.5s ease, opacity 1.5s ease; }
.inv-atas.active { transform: translateY(0); opacity: 1; }
.inv-bawah { transform: translateY(-50%); opacity: 0; transition: transform 1.5s ease, opacity 1.5s ease; }
.inv-bawah.active { transform: translateY(0); opacity: 1; }
.inv-kanan { transform: translateX(100%) scale(.93); opacity: 0; transition: opacity .5s ease, transform 1.5s ease; }
.inv-kanan.active { transform: translateX(0); opacity: 1; }
.inv-kiri { transform: translateX(-100%) scale(.93); opacity: 0; transition: opacity .5s ease, transform 1.5s ease; }
.inv-kiri.active { transform: translateX(0); opacity: 1; }
.inv-zoom-in { transform: scale(.9); opacity: 0; transition: transform 1.5s ease, opacity 1.5s ease; }
.inv-zoom-in.active { transform: scale(1); opacity: 1; }

@keyframes rotating { from { transform: rotate(0); } to { transform: rotate(360deg); } }
.rotating { animation: rotating 40s linear infinite; }

@keyframes houseFloat { 0% { transform: translateY(0) scale(1); } 50% { transform: translateY(-12px) scale(1.02); } 100% { transform: translateY(0) scale(1); } }
.joglo-scene { animation: houseFloat 8s ease-in-out infinite alternate; }

@keyframes lampSwing { 0%, 100% { transform: translateX(-50%) rotate(-3deg); } 50% { transform: translateX(-50%) rotate(3deg); } }
.lamp-swing { animation: lampSwing 5s ease-in-out infinite; transform-origin: top center; }

.bird { position: absolute; pointer-events: none; z-index: 5; }
.bird-l { animation: flyLeft 26s linear infinite; }
.bird-r { animation: flyRight 30s linear infinite; }
@keyframes flyRight { 0% { transform: translate(-130%, 0) rotate(8deg); } 50% { transform: translate(60%, -18px) rotate(-2deg); } 100% { transform: translate(130%, 0) rotate(8deg); } }
@keyframes flyLeft { 0% { transform: translate(130%, 0) rotate(-8deg) scaleX(-1); } 50% { transform: translate(-40%, -20px) rotate(2deg) scaleX(-1); } 100% { transform: translate(-130%, 0) rotate(-8deg) scaleX(-1); } }
</style>
