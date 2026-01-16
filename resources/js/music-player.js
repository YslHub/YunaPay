window.musicPlayer = function(initialTracks = []) {
    return {
        tracks: initialTracks,
        currentIndex: 0,
        isPlaying: false,
        currentTime: 0,
        duration: 0,
        volume: 0.5,
        isDragging: false, // Flag penting agar slider tidak loncat
        isRepeat: false,

        init() {
            // 1. Bersihkan cache playlist lama untuk mencegah error track hilang
            localStorage.removeItem('music_playlist');

            if (!this.tracks || this.tracks.length === 0) return;

            // 2. Restore State (Volume & Repeat)
            this.volume = parseFloat(localStorage.getItem('music_volume')) || 0.5;
            this.isRepeat = localStorage.getItem('music_repeat') === 'true';

            // 3. Restore Last Played Track (Cerdas)
            const lastId = localStorage.getItem('music_active_id');
            if (lastId) {
                const idx = this.tracks.findIndex(t => t.id == lastId);
                if (idx !== -1) {
                    this.currentIndex = idx;
                    // Restore waktu terakhir
                    const savedTime = parseFloat(localStorage.getItem('music_time'));
                    if (savedTime) this.currentTime = savedTime;
                }
            }

            // 4. Setup Audio Element
            this.$refs.audio.volume = this.volume;
            if (this.currentTrack) {
                this.$refs.audio.src = this.currentTrack.url;
                this.$refs.audio.currentTime = this.currentTime;
            }

            // Watcher Simpan Setting
            this.$watch('volume', (val) => localStorage.setItem('music_volume', val));
            this.$watch('isRepeat', (val) => localStorage.setItem('music_repeat', val));
        },

        get currentTrack() {
            if (!this.tracks || this.tracks.length === 0) return null;
            return this.tracks[this.currentIndex] || this.tracks[0];
        },

        // --- PLAYBACK CONTROLS ---
        togglePlay() {
            if (this.isPlaying) this.pause();
            else this.play();
        },

        play() {
            this.isPlaying = true;
            // Promise handling agar tidak error di console
            const playPromise = this.$refs.audio.play();
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.log("Autoplay dicegah browser (normal). User harus klik play manual.", error);
                    this.isPlaying = false;
                });
            }
        },

        pause() {
            this.isPlaying = false;
            this.$refs.audio.pause();
        },

        next() {
            this.currentIndex = (this.currentIndex + 1) % this.tracks.length;
            this.changeTrack();
        },

        prev() {
            this.currentIndex = (this.currentIndex - 1 + this.tracks.length) % this.tracks.length;
            this.changeTrack();
        },

        changeTrack() {
            const track = this.currentTrack;
            if (track) {
                localStorage.setItem('music_active_id', track.id);
                this.isPlaying = true; // Auto play saat ganti lagu
                this.$refs.audio.src = track.url;
                this.$refs.audio.load();
                this.play();
            }
        },

        // --- SCRUBBER LOGIC (PERBAIKAN UTAMA) ---

        // Dipanggil audio tiap detik
        updateTime() {
            // KUNCI: Jangan update visual slider jika user sedang menggeser
            if (!this.isDragging) {
                this.currentTime = this.$refs.audio.currentTime;
                localStorage.setItem('music_time', this.currentTime); // Simpan progres
            }
        },

        updateDuration() {
            this.duration = this.$refs.audio.duration;
        },

        // Saat user menekan slider (Mouse Down / Touch Start)
        startScrub() {
            this.isDragging = true;
        },

        // Saat user menggeser slider (Input)
        scrubbing(e) {
            // Update angka visual saja, audio jangan digeser dulu biar suaranya gak "kresek-kresek"
            this.currentTime = parseFloat(e.target.value);
        },

        // Saat user melepas slider (Mouse Up / Touch End)
        endScrub() {
            this.isDragging = false;
            // Baru update posisi audio di sini
            this.$refs.audio.currentTime = this.currentTime;
            if (!this.isPlaying) this.play();
        },

        handleEnded() {
            if (this.isRepeat) {
                this.$refs.audio.currentTime = 0;
                this.play();
            } else {
                this.next();
            }
        },

        updateVolume() {
            this.$refs.audio.volume = this.volume;
        },

        formatTime(seconds) {
            if (!seconds || isNaN(seconds)) return '0:00';
            const m = Math.floor(seconds / 60);
            const s = Math.floor(seconds % 60);
            return `${m}:${s.toString().padStart(2, '0')}`;
        }
    };
};
