<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';

const props = defineProps<{
    invitationData: any;
    events: any[];
    guestbook: any[];
    guestName?: string;
}>();

const emit = defineEmits(['submit-rsvp', 'submit-guestbook']);

const isOpened = ref(false);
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
    isOpened.value = true;
};

const submitRsvp = () => {
    if (!rsvpForm.value.guest_name.trim()) return;
    emit('submit-rsvp', { ...rsvpForm.value });
    rsvpForm.value.message = '';
};

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        },
        { threshold: 0.1 }
    );
    document.querySelectorAll('.inv-atas, .inv-bawah, .inv-kanan, .inv-kiri, .inv-zoom-in').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<template>
    <div class="min-h-screen bg-[#1f0000] text-[#3b2a22] font-sans overflow-x-hidden">
        <div
            class="max-w-[480px] mx-auto min-h-screen relative shadow-[0_0_80px_rgba(0,0,0,0.75)] overflow-hidden"
            style="background: linear-gradient(180deg,rgba(115,0,0,.12),rgba(64,0,0,.22) 60%,rgba(31,0,0,.30)), url('/images/templates/jawa-maroon/bg-frame_m.jpg') repeat-y center/cover, #f0e3cc;"
        >
            <!-- Cover Screen with 3D Mandala, Hanging Lamp & Cover Art -->
            <div
                v-if="!isOpened"
                class="fixed inset-0 z-50 max-w-[480px] mx-auto flex flex-col items-center justify-center px-6 text-center bg-[#400000] text-[#fbf3e6] overflow-hidden"
            >
                <img src="/images/templates/jawa-maroon/cover.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-45" />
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

            <!-- Flying Birds & Floating Ornaments -->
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

                <!-- Couple with Gebyok & Mandala -->
                <section class="relative space-y-6">
                    <img src="/images/templates/jawa-maroon/mandala.png" alt="" class="w-28 mx-auto rotating opacity-40" />

                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-xl inv-kiri active relative overflow-hidden">
                        <img src="/images/templates/jawa-maroon/vine_m.png" alt="" class="absolute top-0 right-0 w-16 opacity-60 pointer-events-none" />
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#730000] mb-1">Mempelai Pria</p>
                        <h3 class="text-xl font-bold text-[#400000] font-cinzel">{{ groom.fullName }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/25 shadow-xl inv-kanan active relative overflow-hidden">
                        <img src="/images/templates/jawa-maroon/vine_m.png" alt="" class="absolute top-0 left-0 w-16 scale-x-[-1] opacity-60 pointer-events-none" />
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

                <!-- RSVP -->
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
