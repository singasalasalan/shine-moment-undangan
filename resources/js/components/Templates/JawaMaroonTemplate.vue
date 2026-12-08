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
        { threshold: 0.12 }
    );
    document.querySelectorAll('.inv-atas, .inv-bawah, .inv-kanan, .inv-kiri, .inv-zoom-in').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<template>
    <div class="min-h-screen bg-[#1f0000] text-[#3b2a22] font-sans overflow-x-hidden">
        <div
            class="max-w-[480px] mx-auto min-h-screen relative shadow-[0_0_80px_rgba(0,0,0,0.7)] overflow-x-hidden"
            style="background: linear-gradient(180deg,rgba(115,0,0,.12),rgba(64,0,0,.22) 60%,rgba(31,0,0,.30)), url('/images/templates/jawa-maroon/bg-frame_m.jpg') repeat-y center/cover, #f0e3cc;"
        >
            <!-- Cover Screen -->
            <div
                v-if="!isOpened"
                class="fixed inset-0 z-50 max-w-[480px] mx-auto flex flex-col items-center justify-center px-6 text-center bg-[#400000]/95 text-[#fbf3e6]"
                style="background-image: url('/images/templates/jawa-maroon/bg-frame_m.jpg'); background-size: cover; background-blend-mode: multiply;"
            >
                <p class="text-xs uppercase tracking-[0.35em] text-[#d4af37] mb-3 font-cinzel">The Wedding Of</p>
                <h1 class="text-4xl font-bold text-[#fbf3e6] mb-4 font-cinzel">
                    {{ groom.nickname }} &amp; {{ bride.nickname }}
                </h1>

                <div v-if="guestName" class="mb-7 px-6 py-3 rounded-xl border border-[#d4af37]/40 bg-[#1f0000]/60 backdrop-blur-sm">
                    <p class="text-[11px] uppercase tracking-[0.25em] text-[#e6c96e] mb-1">Kepada Yth.</p>
                    <p class="text-base font-semibold text-[#fbf3e6]">{{ guestName }}</p>
                </div>

                <button
                    @click="openInvitation"
                    class="px-8 py-3 rounded-full bg-gradient-to-r from-[#d4af37] to-[#e6c96e] text-[#1f0000] font-bold text-xs uppercase tracking-[0.25em] shadow-lg hover:scale-105 transition-transform"
                >
                    Buka Undangan
                </button>
            </div>

            <!-- Main Content -->
            <div class="px-6 py-14 space-y-12 text-center">
                <!-- Hero -->
                <section class="space-y-4 pt-6 inv-atas active">
                    <p class="text-xs uppercase tracking-[0.3em] text-[#730000] font-cinzel font-semibold">Pawiwahan Ageng</p>
                    <h2 class="text-3xl font-bold text-[#5a0000] font-cinzel">
                        {{ groom.nickname }} &amp; {{ bride.nickname }}
                    </h2>
                    <p class="text-sm text-[#3b2a22] leading-relaxed">
                        {{ invitationData?.quote?.text || 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya.' }}
                    </p>
                </section>

                <!-- Couple -->
                <section class="space-y-6">
                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/20 shadow-lg inv-zoom-in active">
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#730000] mb-1">Mempelai Pria</p>
                        <h3 class="text-xl font-bold text-[#400000] font-cinzel">{{ groom.fullName }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1">Putra dari {{ groom.father }} &amp; {{ groom.mother }}</p>
                    </div>
                    <div class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/20 shadow-lg inv-zoom-in active">
                        <p class="text-[11px] uppercase tracking-[0.25em] text-[#730000] mb-1">Mempelai Wanita</p>
                        <h3 class="text-xl font-bold text-[#400000] font-cinzel">{{ bride.fullName }}</h3>
                        <p class="text-xs text-[#6a564a] mt-1">Putri dari {{ bride.father }} &amp; {{ bride.mother }}</p>
                    </div>
                </section>

                <!-- Events -->
                <section v-if="events?.length" class="space-y-4">
                    <h2 class="text-2xl font-bold text-[#5a0000] font-cinzel">Rangkaian Acara</h2>
                    <div
                        v-for="ev in events"
                        :key="ev.id || ev.name"
                        class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/20 shadow-md space-y-1.5"
                    >
                        <h3 class="text-lg font-bold text-[#730000] font-cinzel">{{ ev.name }}</h3>
                        <p class="text-xs font-semibold text-[#3b2a22]">{{ ev.starts_at }}</p>
                        <p class="text-sm font-bold text-[#400000]">{{ ev.venue_name }}</p>
                        <p class="text-xs text-[#6a564a]">{{ ev.address }}</p>
                    </div>
                </section>

                <!-- RSVP -->
                <section class="p-6 rounded-2xl bg-[#fffaf2]/95 border border-[#730000]/20 shadow-lg space-y-4 text-left">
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
