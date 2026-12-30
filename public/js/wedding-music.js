/**
 * InviteSpace Indonesian Wedding Song Player
 * Plays full Indonesian wedding songs with vocals via YouTube IFrame Player API,
 * with automatic fallback YouTube video retry and offline Web Audio synthesizer backup.
 */
(function (window, document) {
    'use strict';

    // Default Indonesian Wedding Songs Catalog (can be overridden from Laravel Theme::musicCatalog())
    const DEFAULT_TRACKS = {
        'akad-payung-teduh': {
            preset: 'akad-payung-teduh',
            title: 'Akad',
            artist: 'Payung Teduh',
            subtitle: 'Payung Teduh • Pop Indie Wedding',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'Lnjrr7ZmZmY',
            fallback_youtube_id: 'viW0M5R2BLo',
            synth_preset: 'canon-in-d'
        },
        'teman-hidup-tulus': {
            preset: 'teman-hidup-tulus',
            title: 'Teman Hidup',
            artist: 'Tulus',
            subtitle: 'Tulus • Pop Romantis Indonesia',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'QaqoC9pZu9Q',
            fallback_youtube_id: 'dt4Ueda_h6Y',
            synth_preset: 'garden-harp'
        },
        'janji-suci-yovie-nuno': {
            preset: 'janji-suci-yovie-nuno',
            title: 'Janji Suci',
            artist: 'Yovie & Nuno',
            subtitle: 'Yovie & Nuno • Klasik Wedding Indo',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'O7mESrvNdLE',
            fallback_youtube_id: 'hQ-wYw4hP84',
            synth_preset: 'royal-waltz'
        },
        'menikahimu-kahitna': {
            preset: 'menikahimu-kahitna',
            title: 'Menikahimu',
            artist: 'Kahitna',
            subtitle: 'Kahitna • Romantis Nusantara',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'XCasOuavjLc',
            fallback_youtube_id: 'O7mESrvNdLE',
            synth_preset: 'gamelan-pelog'
        },
        'sepanjang-hidup-maher-zain': {
            preset: 'sepanjang-hidup-maher-zain',
            title: 'Sepanjang Hidup',
            artist: 'Maher Zain',
            subtitle: 'Maher Zain • Versi Bahasa Indonesia',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'moZNGtKcOFg',
            fallback_youtube_id: null,
            synth_preset: 'islamic-oud'
        },
        'sampai-jadi-debu-banda-neira': {
            preset: 'sampai-jadi-debu-banda-neira',
            title: 'Sampai Jadi Debu',
            artist: 'Banda Neira',
            subtitle: 'Banda Neira • Folk Akustik Syahdu',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'JjFeJ608VKc',
            fallback_youtube_id: 'qkNHIcwrNxg',
            synth_preset: 'vintage-musicbox'
        },
        'penjaga-hati-nadhif': {
            preset: 'penjaga-hati-nadhif',
            title: 'Penjaga Hati',
            artist: 'Nadhif Basalamah',
            subtitle: 'Nadhif Basalamah • Pop Modern Indo',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'jia3fhBQ8qI',
            fallback_youtube_id: 'QaqoC9pZu9Q',
            synth_preset: 'fairytale-celesta'
        },
        'cinta-luar-biasa-andmesh': {
            preset: 'cinta-luar-biasa-andmesh',
            title: 'Cinta Luar Biasa',
            artist: 'Andmesh',
            subtitle: 'Andmesh • Pop Ballad Romantis',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'FcOctsNXyjk',
            fallback_youtube_id: 'MAOecza31aU',
            synth_preset: 'moonlight-nocturne'
        },
        'kita-bikin-romantis-maliq': {
            preset: 'kita-bikin-romantis-maliq',
            title: 'Kita Bikin Romantis',
            artist: "MALIQ & D'Essentials",
            subtitle: "MALIQ & D'Essentials • Groove Pop Indo",
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'uWsRz7uApj4',
            fallback_youtube_id: '3U6dynVEKBU',
            synth_preset: 'chiptune-march'
        },
        'kasmaran-jaz': {
            preset: 'kasmaran-jaz',
            title: 'Kasmaran',
            artist: 'Jaz',
            subtitle: 'Jaz • Pop R&B Manis',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: '3U6dynVEKBU',
            fallback_youtube_id: '4q24Qpn52CA',
            synth_preset: 'garden-harp'
        },
        'kita-usahakan-rumah-itu-sal-priadi': {
            preset: 'kita-usahakan-rumah-itu-sal-priadi',
            title: 'Kita Usahakan Rumah Itu',
            artist: 'Sal Priadi',
            subtitle: 'Sal Priadi • Indie Hangat Indonesia',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'qkNHIcwrNxg',
            fallback_youtube_id: 'JjFeJ608VKc',
            synth_preset: 'vintage-musicbox'
        },
        'cintanya-aku-tiara-arsy': {
            preset: 'cintanya-aku-tiara-arsy',
            title: 'Cintanya Aku',
            artist: 'Tiara Andini & Arsy Widianto',
            subtitle: 'Tiara Andini & Arsy Widianto • Duet Romantis',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'eAa32W5F51Y',
            fallback_youtube_id: 'sfuq3y_zuGw',
            synth_preset: 'royal-waltz'
        },
        'jatuh-hati-raisa': {
            preset: 'jatuh-hati-raisa',
            title: 'Jatuh Hati',
            artist: 'Raisa',
            subtitle: 'Raisa • Pop Akustik Elegan',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: '9gY0vpjbDuA',
            fallback_youtube_id: 'QaqoC9pZu9Q',
            synth_preset: 'canon-in-d'
        },
        'bukti-virgoun': {
            preset: 'bukti-virgoun',
            title: 'Bukti',
            artist: 'Virgoun',
            subtitle: 'Virgoun • Pop Ballad Penuh Makna',
            group: 'Lagu Pernikahan Indonesia',
            type: 'youtube',
            youtube_id: 'MAOecza31aU',
            fallback_youtube_id: 'FcOctsNXyjk',
            synth_preset: 'moonlight-nocturne'
        },
        'gamelan-pelog': {
            preset: 'gamelan-pelog',
            title: 'Gending Kebo Giro Lembut',
            artist: 'Instrumen Nusantara',
            subtitle: 'Gamelan Pelog Jawa (Offline)',
            group: 'Instrumen Latar (Offline)',
            type: 'synth',
            youtube_id: null,
            fallback_youtube_id: null,
            synth_preset: 'gamelan-pelog'
        },
        'canon-in-d': {
            preset: 'canon-in-d',
            title: 'Canon in D Major',
            artist: 'Instrumen Piano',
            subtitle: 'Acoustic Wedding Piano (Offline)',
            group: 'Instrumen Latar (Offline)',
            type: 'synth',
            youtube_id: null,
            fallback_youtube_id: null,
            synth_preset: 'canon-in-d'
        }
    };

    // Offline Web Audio Synthesizer Compositions (used for offline presets & automatic fallback)
    const NOTE_MAP = {
        'C': 0, 'C#': 1, 'Db': 1, 'D': 2, 'D#': 3, 'Eb': 3,
        'E': 4, 'F': 5, 'F#': 6, 'Gb': 6, 'G': 7, 'G#': 8,
        'Ab': 8, 'A': 9, 'A#': 10, 'Bb': 10, 'B': 11
    };

    function freq(note) {
        if (typeof note === 'number') return note;
        if (!note || note === '-') return null;
        const match = /^([A-G][#b]?)(\d)$/.exec(note.trim());
        if (!match) return null;
        const semitone = NOTE_MAP[match[1]];
        const octave = parseInt(match[2], 10);
        const midi = (octave + 1) * 12 + semitone;
        return 440 * Math.pow(2, (midi - 69) / 12);
    }

    const SYNTH_TRACKS = {
        'canon-in-d': {
            bpm: 74,
            stepBeats: 0.5,
            instrument: 'piano',
            padInstrument: 'warmPad',
            bass: [
                'D3', '-', '-', '-', 'A2', '-', '-', '-',
                'B2', '-', '-', '-', 'F#2', '-', '-', '-',
                'G2', '-', '-', '-', 'D2', '-', '-', '-',
                'G2', '-', '-', '-', 'A2', '-', '-', '-'
            ],
            chords: {
                0: ['D4', 'F#4', 'A4'],
                4: ['C#4', 'E4', 'A4'],
                8: ['D4', 'F#4', 'B4'],
                12: ['C#4', 'F#4', 'A4'],
                16: ['B3', 'D4', 'G4'],
                20: ['A3', 'D4', 'F#4'],
                24: ['B3', 'D4', 'G4'],
                28: ['C#4', 'E4', 'A4']
            },
            melody: [
                'F#5', '-', 'A4', 'D5', 'E5', '-', 'A4', 'C#5',
                'D5', '-', 'F#4', 'B4', 'C#5', '-', 'F#4', 'A4',
                'B4', '-', 'D4', 'G4', 'A4', '-', 'D4', 'F#4',
                'B4', 'G4', 'B4', 'D5', 'C#5', 'A4', 'E5', 'G5'
            ]
        },
        'garden-harp': {
            bpm: 96,
            stepBeats: 0.5,
            instrument: 'harp',
            padInstrument: 'warmPad',
            bass: [
                'G2', '-', '-', '-', '-', '-',
                'E2', '-', '-', '-', '-', '-',
                'C3', '-', '-', '-', '-', '-',
                'D3', '-', '-', '-', '-', '-'
            ],
            chords: {
                0: ['G3', 'B3', 'D4'],
                6: ['E3', 'G3', 'B3'],
                12: ['C4', 'E4', 'G4'],
                18: ['D3', 'F#3', 'A3']
            },
            melody: [
                'B4', 'D5', 'G5', 'F#5', 'D5', 'B4',
                'G4', 'B4', 'E5', 'D5', 'B4', 'G4',
                'E4', 'G4', 'C5', 'E5', 'D5', 'C5',
                'A4', 'D5', 'F#5', 'A5', 'F#5', 'D5'
            ]
        },
        'royal-waltz': {
            bpm: 78,
            stepBeats: 0.5,
            instrument: 'piano',
            padInstrument: 'strings',
            bass: [
                'F2', '-', '-', '-', 'F2', '-', 'C3', '-',
                'F2', '-', 'Bb2', '-', 'C3', '-', 'C2', '-',
                'F2', '-', 'D2', '-', 'G2', '-', 'C3', '-',
                'Bb2', '-', 'C3', '-', 'F2', '-', '-', '-'
            ],
            chords: {
                0: ['F3', 'A3', 'C4'],
                8: ['F3', 'A3', 'C4'],
                12: ['E3', 'G3', 'C4'],
                16: ['F3', 'A3', 'D4'],
                20: ['G3', 'Bb3', 'D4'],
                24: ['F3', 'Bb3', 'D4'],
                28: ['F3', 'A3', 'C4']
            },
            melody: [
                'C5', '-', 'F5', 'F5', 'F5', '-', '-', '-',
                'C5', '-', 'G5', 'E5', 'F5', '-', '-', '-',
                'C5', 'F5', 'Bb5', 'A5', 'G5', 'F5', 'E5', 'F5',
                'G5', '-', 'E5', 'C5', 'F5', '-', 'A5', '-'
            ]
        },
        'gamelan-pelog': {
            bpm: 84,
            stepBeats: 0.5,
            instrument: 'gamelan',
            padInstrument: 'gong',
            bass: [
                131, '-', '-', '-', 196, '-', '-', '-',
                131, '-', '-', '-', 212.5, '-', '-', '-',
                196, '-', '-', '-', 157, '-', '-', '-',
                144.5, '-', '-', '-', 131, '-', '-', '-'
            ],
            chords: {
                0: [262, 392],
                8: [314, 425],
                16: [289, 392],
                24: [262, 392]
            },
            melody: [
                524, 578, 628, 578, 784, '-', 628, 578,
                524, 425, 392, 425, 524, '-', 425, 392,
                628, 578, 628, 784, 850, '-', 784, 628,
                578, 524, 425, 392, 524, '-', '-', '-'
            ]
        },
        'islamic-oud': {
            bpm: 82,
            stepBeats: 0.5,
            instrument: 'oud',
            padInstrument: 'warmPad',
            bass: [
                'D3', '-', '-', 'A2', 'D3', '-', '-', '-',
                'G2', '-', '-', 'D3', 'G2', '-', '-', '-',
                'Bb2', '-', '-', 'F2', 'A2', '-', '-', '-',
                'A2', '-', 'E2', '-', 'D3', '-', '-', '-'
            ],
            chords: {
                0: ['D3', 'F3', 'A3'],
                8: ['G3', 'Bb3', 'D4'],
                16: ['F3', 'Bb3', 'D4'],
                20: ['E3', 'A3', 'C#4'],
                28: ['D3', 'F3', 'A3']
            },
            melody: [
                'A4', '-', 'Bb4', 'A4', 'G4', 'F4', 'E4', 'D4',
                'G4', '-', 'A4', 'Bb4', 'A4', '-', 'G4', '-',
                'F4', 'G4', 'A4', 'Bb4', 'C#5', '-', 'A4', 'G4',
                'F4', 'E4', 'F4', 'G4', 'D4', '-', 'A4', '-'
            ]
        },
        'vintage-musicbox': {
            bpm: 86,
            stepBeats: 0.5,
            instrument: 'musicbox',
            padInstrument: 'warmPad',
            bass: [
                'C3', '-', '-', '-', '-', '-',
                'A2', '-', '-', '-', '-', '-',
                'D3', '-', '-', '-', '-', '-',
                'G2', '-', '-', '-', '-', '-'
            ],
            chords: {
                0: ['E4', 'G4', 'B4'],
                6: ['C4', 'E4', 'A4'],
                12: ['F4', 'A4', 'C5'],
                18: ['D4', 'F4', 'B4']
            },
            melody: [
                'C6', '-', 'B5', 'A5', 'G5', 'E5',
                'C6', '-', 'B5', 'A5', 'G5', 'E5',
                'A5', '-', 'G5', 'F5', 'E5', 'D5',
                'B5', '-', 'A5', 'G5', 'E5', 'D5'
            ]
        },
        'fairytale-celesta': {
            bpm: 92,
            stepBeats: 0.5,
            instrument: 'celesta',
            padInstrument: 'strings',
            bass: [
                'F2', '-', '-', '-', '-', '-',
                'E2', '-', '-', '-', '-', '-',
                'D2', '-', '-', '-', '-', '-',
                'C2', '-', '-', '-', '-', '-'
            ],
            chords: {
                0: ['A3', 'C4', 'E4'],
                6: ['G3', 'B3', 'D4'],
                12: ['F3', 'A3', 'C4'],
                18: ['E3', 'G3', 'C4']
            },
            melody: [
                'C5', 'E5', 'A5', 'G5', 'E5', 'C5',
                'B4', 'D5', 'G5', 'F5', 'D5', 'B4',
                'A4', 'C5', 'F5', 'E5', 'C5', 'A4',
                'G4', 'C5', 'E5', 'G5', 'C6', 'G5'
            ]
        },
        'moonlight-nocturne': {
            bpm: 66,
            stepBeats: 0.5,
            instrument: 'piano',
            padInstrument: 'strings',
            bass: [
                'C#2', '-', '-', '-', 'G#2', '-', '-', '-',
                'A2', '-', '-', '-', 'E2', '-', '-', '-',
                'E2', '-', '-', '-', 'B2', '-', '-', '-',
                'B2', '-', '-', '-', 'F#2', '-', '-', '-'
            ],
            chords: {
                0: ['G#3', 'B3', 'E4'],
                8: ['A3', 'C#4', 'E4'],
                16: ['G#3', 'B3', 'E4'],
                24: ['F#3', 'B3', 'D#4']
            },
            melody: [
                'G#4', 'B4', 'E5', '-', 'D#5', 'C#5', 'B4', '-',
                'C#5', 'E5', 'A5', '-', 'G#5', 'F#5', 'E5', '-',
                'B4', 'E5', 'G#5', '-', 'F#5', 'E5', 'D#5', '-',
                'F#5', '-', 'D#5', 'B4', 'C#5', '-', '-', '-'
            ]
        },
        'chiptune-march': {
            bpm: 120,
            stepBeats: 0.5,
            instrument: 'chiptune',
            padInstrument: 'chipBass',
            bass: [
                'C3', '-', 'C3', '-', 'F3', '-', 'C3', '-',
                'C3', '-', 'C3', '-', 'F3', '-', 'C3', '-',
                'F3', '-', 'A3', '-', 'Bb3', '-', 'G3', '-',
                'C3', '-', 'G3', '-', 'F3', '-', 'C3', '-'
            ],
            chords: {
                0: ['C4', 'E4', 'G4'],
                4: ['C4', 'F4', 'A4'],
                12: ['C4', 'F4', 'A4'],
                16: ['F4', 'A4', 'C5'],
                20: ['D4', 'F4', 'Bb4'],
                24: ['E4', 'G4', 'C5'],
                28: ['F4', 'A4', 'C5']
            },
            melody: [
                'C5', 'C5', 'C5', '-', 'F5', '-', '-', '-',
                'C5', 'C5', 'C5', '-', 'F5', '-', 'A5', '-',
                'C6', '-', 'Bb5', 'A5', 'G5', 'F5', 'E5', 'D5',
                'C5', 'E5', 'G5', 'E5', 'F5', '-', '-', '-'
            ]
        }
    };

    // Singleton YouTube IFrame API loader
    let ytApiPromise = null;
    function loadYouTubeIframeAPI() {
        if (window.YT && typeof window.YT.Player === 'function') {
            return Promise.resolve(window.YT);
        }
        if (ytApiPromise) {
            return ytApiPromise;
        }

        ytApiPromise = new Promise((resolve, reject) => {
            const timeout = setTimeout(() => {
                reject(new Error('YouTube IFrame API timeout'));
            }, 10000);

            const previousReady = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = function () {
                clearTimeout(timeout);
                if (typeof previousReady === 'function') {
                    try {
                        previousReady();
                    } catch (_) {
                        // ignore chained callback errors
                    }
                }
                resolve(window.YT);
            };

            const existingScript = document.querySelector('script[src*="youtube.com/iframe_api"]');
            if (!existingScript) {
                const tag = document.createElement('script');
                tag.src = 'https://www.youtube.com/iframe_api';
                tag.async = true;
                tag.onerror = () => {
                    clearTimeout(timeout);
                    reject(new Error('Failed to load YouTube IFrame API'));
                };
                document.head.appendChild(tag);
            }
        });

        return ytApiPromise;
    }

    // Offline Web Audio Synthesizer Engine
    class OfflineSynthEngine {
        constructor() {
            this.ctx = null;
            this.masterGain = null;
            this.inputBus = null;
            this.timer = null;
            this.stepIndex = 0;
            this.preset = 'canon-in-d';
            this.volume = 0.55;
            this.isPlaying = false;
        }

        initAudio() {
            if (this.ctx) return;
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            this.ctx = new AudioCtx();

            this.masterGain = this.ctx.createGain();
            this.masterGain.gain.value = this.volume;

            const masterFilter = this.ctx.createBiquadFilter();
            masterFilter.type = 'lowpass';
            masterFilter.frequency.value = 4200;

            const delayL = this.ctx.createDelay(1.0);
            delayL.delayTime.value = 0.32;
            const feedback = this.ctx.createGain();
            feedback.gain.value = 0.26;
            const wetGain = this.ctx.createGain();
            wetGain.gain.value = 0.28;
            const wetFilter = this.ctx.createBiquadFilter();
            wetFilter.type = 'lowpass';
            wetFilter.frequency.value = 2200;

            delayL.connect(wetFilter);
            wetFilter.connect(feedback);
            feedback.connect(delayL);
            wetFilter.connect(wetGain);

            this.inputBus = this.ctx.createGain();
            this.inputBus.connect(masterFilter);
            this.inputBus.connect(delayL);

            masterFilter.connect(this.masterGain);
            wetGain.connect(this.masterGain);
            this.masterGain.connect(this.ctx.destination);
        }

        setVolume(percent) {
            this.volume = Math.max(0, Math.min(1, percent / 100)) * 0.65;
            if (this.masterGain && this.ctx) {
                this.masterGain.gain.setTargetAtTime(this.volume, this.ctx.currentTime, 0.05);
            }
        }

        playVoice(frequency, duration, type, volume = 0.14, delayOffset = 0) {
            if (!frequency || !this.ctx) return;
            const now = this.ctx.currentTime + delayOffset;
            const gain = this.ctx.createGain();
            const filter = this.ctx.createBiquadFilter();

            if (type === 'piano') {
                const osc1 = this.ctx.createOscillator();
                const osc2 = this.ctx.createOscillator();
                osc1.type = 'triangle';
                osc2.type = 'sine';
                osc1.frequency.setValueAtTime(frequency, now);
                osc2.frequency.setValueAtTime(frequency * 2, now);

                const overtoneGain = this.ctx.createGain();
                overtoneGain.gain.setValueAtTime(0.22, now);
                overtoneGain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);

                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(2600, now);
                filter.frequency.exponentialRampToValueAtTime(750, now + duration);

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume, now + 0.018);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc1.connect(filter);
                osc2.connect(overtoneGain);
                overtoneGain.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);

                osc1.start(now);
                osc2.start(now);
                osc1.stop(now + duration + 0.05);
                osc2.stop(now + duration + 0.05);
            } else if (type === 'harp') {
                const osc = this.ctx.createOscillator();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(frequency, now);

                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(3200, now);
                filter.frequency.exponentialRampToValueAtTime(600, now + duration);

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 1.1, now + 0.01);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);
                osc.start(now);
                osc.stop(now + duration + 0.05);
            } else if (type === 'gamelan') {
                const osc1 = this.ctx.createOscillator();
                const osc2 = this.ctx.createOscillator();
                osc1.type = 'sine';
                osc2.type = 'sine';
                osc1.frequency.setValueAtTime(frequency, now);
                osc2.frequency.setValueAtTime(frequency * 2.756, now);

                const metalGain = this.ctx.createGain();
                metalGain.gain.setValueAtTime(0.24, now);
                metalGain.gain.exponentialRampToValueAtTime(0.001, now + 0.45);

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 1.05, now + 0.012);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration * 1.45);

                osc1.connect(gain);
                osc2.connect(metalGain);
                metalGain.connect(gain);
                gain.connect(this.inputBus);

                osc1.start(now);
                osc2.start(now);
                osc1.stop(now + duration * 1.5);
                osc2.stop(now + duration * 1.5);
            } else if (type === 'gong') {
                const osc = this.ctx.createOscillator();
                const osc2 = this.ctx.createOscillator();
                osc.type = 'sine';
                osc2.type = 'triangle';
                osc.frequency.setValueAtTime(frequency * 0.5, now);
                osc2.frequency.setValueAtTime(frequency * 0.75, now);

                filter.type = 'lowpass';
                filter.frequency.value = 420;

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 1.35, now + 0.08);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + 2.8);

                osc.connect(filter);
                osc2.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);
                osc.start(now);
                osc2.start(now);
                osc.stop(now + 2.9);
                osc2.stop(now + 2.9);
            } else if (type === 'oud') {
                const osc = this.ctx.createOscillator();
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(frequency, now);

                filter.type = 'bandpass';
                filter.frequency.setValueAtTime(frequency * 2.2, now);
                filter.Q.value = 1.6;

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 1.15, now + 0.014);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);
                osc.start(now);
                osc.stop(now + duration + 0.05);
            } else if (type === 'musicbox' || type === 'celesta') {
                const osc1 = this.ctx.createOscillator();
                const osc2 = this.ctx.createOscillator();
                osc1.type = 'sine';
                osc2.type = 'triangle';
                osc1.frequency.setValueAtTime(frequency, now);
                osc2.frequency.setValueAtTime(frequency * 3, now);

                const chimeGain = this.ctx.createGain();
                chimeGain.gain.setValueAtTime(type === 'musicbox' ? 0.18 : 0.1, now);
                chimeGain.gain.exponentialRampToValueAtTime(0.001, now + 0.25);

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 0.9, now + 0.008);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration * 1.2);

                osc1.connect(gain);
                osc2.connect(chimeGain);
                chimeGain.connect(gain);
                gain.connect(this.inputBus);
                osc1.start(now);
                osc2.start(now);
                osc1.stop(now + duration * 1.25);
                osc2.stop(now + duration * 1.25);
            } else if (type === 'chiptune') {
                const osc = this.ctx.createOscillator();
                osc.type = 'square';
                osc.frequency.setValueAtTime(frequency, now);

                filter.type = 'lowpass';
                filter.frequency.value = 1800;

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 0.55, now + 0.008);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + Math.min(duration, 0.35));

                osc.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);
                osc.start(now);
                osc.stop(now + Math.min(duration, 0.38));
            } else if (type === 'strings' || type === 'warmPad') {
                const osc1 = this.ctx.createOscillator();
                const osc2 = this.ctx.createOscillator();
                osc1.type = type === 'strings' ? 'sawtooth' : 'triangle';
                osc2.type = 'sine';
                osc1.frequency.setValueAtTime(frequency, now);
                osc2.frequency.setValueAtTime(frequency * 1.003, now);

                filter.type = 'lowpass';
                filter.frequency.value = type === 'strings' ? 880 : 650;

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 0.45, now + 0.45);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc1.connect(filter);
                osc2.connect(filter);
                filter.connect(gain);
                gain.connect(this.inputBus);
                osc1.start(now);
                osc2.start(now);
                osc1.stop(now + duration + 0.1);
                osc2.stop(now + duration + 0.1);
            } else {
                const osc = this.ctx.createOscillator();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(frequency, now);

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(volume * 0.8, now + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

                osc.connect(gain);
                gain.connect(this.inputBus);
                osc.start(now);
                osc.stop(now + duration + 0.05);
            }
        }

        tick() {
            const track = SYNTH_TRACKS[this.preset] || SYNTH_TRACKS['canon-in-d'];
            const len = track.melody.length;
            const i = this.stepIndex % len;
            const stepSec = (60 / track.bpm) * track.stepBeats;

            const melFreq = freq(track.melody[i]);
            if (melFreq) {
                this.playVoice(melFreq, stepSec * 3.1, track.instrument, 0.15);
            }

            const bassFreq = freq(track.bass[i]);
            if (bassFreq) {
                const bassType = track.padInstrument === 'gong'
                    ? 'gong'
                    : (track.instrument === 'chiptune' ? 'chipBass' : 'piano');
                this.playVoice(bassFreq, stepSec * 4.2, bassType, 0.12);
            }

            if (track.chords && track.chords[i]) {
                track.chords[i].forEach((chordNote, idx) => {
                    const cFreq = freq(chordNote);
                    if (cFreq) {
                        const padVoice = track.instrument === 'chiptune' ? 'chiptune' : track.padInstrument;
                        const dur = padVoice === 'chiptune' ? stepSec * 1.4 : stepSec * 5.2;
                        const vol = padVoice === 'chiptune' ? 0.045 : 0.06;
                        this.playVoice(cFreq, dur, padVoice, vol, idx * 0.045);
                    }
                });
            }

            this.stepIndex = (this.stepIndex + 1) % len;
        }

        start(synthPreset) {
            this.stop();
            this.preset = SYNTH_TRACKS[synthPreset] ? synthPreset : 'canon-in-d';
            this.initAudio();
            if (!this.ctx) return;
            if (this.ctx.state === 'suspended') {
                this.ctx.resume();
            }

            const track = SYNTH_TRACKS[this.preset];
            const intervalMs = (60 / track.bpm) * track.stepBeats * 1000;
            this.stepIndex = 0;
            this.isPlaying = true;
            this.tick();
            this.timer = setInterval(() => this.tick(), intervalMs);
        }

        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
            this.isPlaying = false;
        }
    }

    // Hybrid Indonesian Wedding Music Player
    class WeddingMusicPlayer {
        constructor(initialPreset, options = {}) {
            this.tracks = (options.tracks && Object.keys(options.tracks).length > 0)
                ? options.tracks
                : DEFAULT_TRACKS;
            this.trackKeys = Object.keys(this.tracks);
            this.preset = this.tracks[initialPreset] ? initialPreset : this.trackKeys[0];
            this.mountElementId = options.mountElementId || null;

            this.synth = new OfflineSynthEngine();
            this.ytPlayer = null;
            this.ytReady = false;
            this.ytInitStarted = false;
            this.ytLoadedVideoId = null;
            this.usedFallbackVideo = false;
            this.audio = null;
            this.activeMode = this.getCurrentTrack().type;
            this.fallbackActive = false;

            this.isPlaying = false;
            this.isLoading = false;
            this.pendingPlay = false;
            this.wantPlaying = false;
            this.volumePercent = 80;
            this.watchdogTimer = null;
            this.listeners = [];

            // Pre-initialize YouTube player if initial track is a YouTube song
            const initialTrack = this.getCurrentTrack();
            if (initialTrack && initialTrack.type === 'youtube' && initialTrack.youtube_id) {
                this.initYouTubePlayer();
            }
        }

        getTracks() {
            return this.tracks;
        }

        getCurrentTrack() {
            return this.tracks[this.preset];
        }

        onStateChange(cb) {
            this.listeners.push(cb);
            cb(this.getState());
        }

        getState() {
            const track = this.getCurrentTrack();
            return {
                isPlaying: this.isPlaying,
                isLoading: this.isLoading,
                preset: this.preset,
                title: track.title,
                artist: track.artist || '',
                subtitle: this.fallbackActive
                    ? `Mode Offline • ${track.artist || 'Instrumen'}`
                    : track.subtitle,
                type: this.activeMode,
                youtubeId: this.usedFallbackVideo && track.fallback_youtube_id
                    ? track.fallback_youtube_id
                    : track.youtube_id,
                fallbackActive: this.fallbackActive,
                volume: this.volumePercent
            };
        }

        emitState() {
            const state = this.getState();
            this.listeners.forEach((cb) => {
                try {
                    cb(state);
                } catch (_) {
                    // ignore UI callback errors
                }
            });
        }

        ensureMountTarget() {
            if (this.mountElementId) {
                const existing = document.getElementById(this.mountElementId);
                if (existing) {
                    return existing;
                }
            }

            const autoId = 'invitespace-yt-host';
            let container = document.getElementById(autoId);
            if (!container) {
                container = document.createElement('div');
                container.id = autoId;
                container.style.position = 'fixed';
                container.style.bottom = '0';
                container.style.right = '0';
                container.style.width = '200px';
                container.style.height = '112px';
                container.style.opacity = '0.001';
                container.style.pointerEvents = 'none';
                container.style.zIndex = '-1';
                document.body.appendChild(container);
            }
            return container;
        }

        initYouTubePlayer() {
            if (this.ytInitStarted) {
                return;
            }
            this.ytInitStarted = true;

            const track = this.getCurrentTrack();
            const initialVideoId = track.youtube_id || 'Lnjrr7ZmZmY';

            loadYouTubeIframeAPI()
                .then((YT) => {
                    const targetEl = this.ensureMountTarget();
                    let innerEl = targetEl.querySelector('[data-yt-mount]');
                    if (!innerEl) {
                        innerEl = document.createElement('div');
                        innerEl.setAttribute('data-yt-mount', 'true');
                        targetEl.innerHTML = '';
                        targetEl.appendChild(innerEl);
                    }

                    const playerVars = {
                        autoplay: 0,
                        controls: 1,
                        rel: 0,
                        modestbranding: 1,
                        playsinline: 1,
                        enablejsapi: 1,
                        fs: 0,
                        iv_load_policy: 3
                    };

                    if (window.location.origin && window.location.origin.startsWith('http')) {
                        playerVars.origin = window.location.origin;
                    }

                    this.ytLoadedVideoId = initialVideoId;
                    this.ytPlayer = new YT.Player(innerEl, {
                        width: '100%',
                        height: '100%',
                        videoId: initialVideoId,
                        playerVars,
                        events: {
                            onReady: (event) => {
                                this.ytReady = true;
                                try {
                                    event.target.setVolume(this.volumePercent);
                                } catch (_) {
                                    // ignore
                                }
                                if (this.pendingPlay && this.wantPlaying) {
                                    this.pendingPlay = false;
                                    this.playCurrentYouTubeTrack();
                                }
                            },
                            onStateChange: (event) => this.handleYouTubeStateChange(event),
                            onError: () => this.handleYouTubeError()
                        }
                    });
                })
                .catch(() => {
                    this.ytInitStarted = false;
                    if (this.wantPlaying && this.getCurrentTrack().type === 'youtube') {
                        this.activateOfflineFallback();
                    }
                });
        }

        handleYouTubeStateChange(event) {
            if (this.getCurrentTrack().type !== 'youtube' || !window.YT || !window.YT.PlayerState) return;
            const PS = window.YT.PlayerState;

            if (event.data === PS.PLAYING) {
                this.clearWatchdog();
                this.isLoading = false;
                this.isPlaying = true;
                this.activeMode = 'youtube';
                this.fallbackActive = false;
                this.emitState();
            } else if (event.data === PS.BUFFERING) {
                if (this.wantPlaying) {
                    this.isLoading = true;
                    this.emitState();
                }
            } else if (event.data === PS.PAUSED) {
                this.clearWatchdog();
                this.isLoading = false;
                if (this.activeMode === 'youtube') {
                    this.isPlaying = false;
                    this.wantPlaying = false;
                    this.emitState();
                }
            } else if (event.data === PS.ENDED) {
                if (this.wantPlaying && this.activeMode === 'youtube' && this.ytPlayer) {
                    try {
                        this.ytPlayer.seekTo(0, true);
                        this.ytPlayer.playVideo();
                    } catch (_) {
                        // ignore
                    }
                }
            }
        }

        handleYouTubeError() {
            if (this.getCurrentTrack().type !== 'youtube') return;
            this.clearWatchdog();
            if (!this.wantPlaying) {
                return;
            }

            const track = this.getCurrentTrack();
            if (!this.usedFallbackVideo && track.fallback_youtube_id && this.ytPlayer && this.ytReady) {
                this.usedFallbackVideo = true;
                this.ytLoadedVideoId = track.fallback_youtube_id;
                this.isLoading = true;
                this.emitState();
                try {
                    this.ytPlayer.loadVideoById({
                        videoId: track.fallback_youtube_id,
                        startSeconds: 0
                    });
                    this.ytPlayer.unMute();
                    this.ytPlayer.setVolume(this.volumePercent);
                    this.startWatchdog();
                    return;
                } catch (_) {
                    // fall through to offline synth
                }
            }

            this.activateOfflineFallback();
        }

        activateOfflineFallback() {
            this.clearWatchdog();
            const track = this.getCurrentTrack();
            this.activeMode = 'synth';
            this.fallbackActive = track.type !== 'synth';
            this.isLoading = false;
            this.isPlaying = true;
            this.synth.setVolume(this.volumePercent);
            this.synth.start(track.synth_preset || 'canon-in-d');
            this.emitState();
        }

        clearWatchdog() {
            if (this.watchdogTimer) {
                clearTimeout(this.watchdogTimer);
                this.watchdogTimer = null;
            }
        }

        startWatchdog() {
            this.clearWatchdog();
            this.watchdogTimer = setTimeout(() => {
                if (this.wantPlaying && !this.isPlaying && this.activeMode === 'youtube') {
                    this.handleYouTubeError();
                }
            }, 9000);
        }

        playCurrentYouTubeTrack() {
            const track = this.getCurrentTrack();
            const targetId = this.usedFallbackVideo && track.fallback_youtube_id
                ? track.fallback_youtube_id
                : track.youtube_id;

            if (!targetId) {
                this.activateOfflineFallback();
                return;
            }

            this.synth.stop();
            this.activeMode = 'youtube';
            this.fallbackActive = false;
            this.isLoading = true;
            this.emitState();

            if (!this.ytPlayer || !this.ytReady) {
                this.pendingPlay = true;
                this.initYouTubePlayer();
                this.startWatchdog();
                return;
            }

            try {
                this.ytPlayer.unMute();
                this.ytPlayer.setVolume(this.volumePercent);
                if (this.ytLoadedVideoId !== targetId) {
                    this.ytLoadedVideoId = targetId;
                    this.ytPlayer.loadVideoById({
                        videoId: targetId,
                        startSeconds: 0
                    });
                } else {
                    this.ytPlayer.playVideo();
                }
                this.startWatchdog();
            } catch (_) {
                this.handleYouTubeError();
            }
        }

        async playAudio(track) {
            this.pauseYouTubeQuietly();
            this.synth.stop();
            this.activeMode = 'audio';
            this.fallbackActive = false;
            const audio = this.audio ??= new Audio(track.url);
            audio.loop = true;
            audio.volume = this.volumePercent / 100;
            this.isLoading = true;
            this.emitState();

            try {
                await audio.play();
                if (audio !== this.audio || !this.wantPlaying) return;
                this.isLoading = false;
                this.isPlaying = true;
                this.emitState();
            } catch (error) {
                if (audio !== this.audio || !this.wantPlaying || error.name === 'AbortError') return;
                if (track.synth_preset && error.name !== 'NotAllowedError') {
                    this.activateOfflineFallback();
                } else {
                    this.stop();
                }
            }
        }

        start() {
            const track = this.getCurrentTrack();
            this.wantPlaying = true;

            if (track.type === 'audio') {
                this.playAudio(track);
                return;
            }

            if (track.type === 'synth' || !track.youtube_id) {
                this.pauseYouTubeQuietly();
                this.activeMode = 'synth';
                this.fallbackActive = false;
                this.isLoading = false;
                this.isPlaying = true;
                this.synth.setVolume(this.volumePercent);
                this.synth.start(track.synth_preset || track.preset);
                this.emitState();
                return;
            }

            this.playCurrentYouTubeTrack();
        }

        pauseYouTubeQuietly() {
            if (this.ytPlayer && this.ytReady) {
                try {
                    this.ytPlayer.pauseVideo();
                } catch (_) {
                    // ignore
                }
            }
        }

        stop() {
            this.clearWatchdog();
            this.wantPlaying = false;
            this.pendingPlay = false;
            this.isLoading = false;
            this.isPlaying = false;
            this.synth.stop();
            this.audio?.pause();
            this.pauseYouTubeQuietly();
            this.emitState();
        }

        toggle() {
            if (this.isPlaying || this.isLoading) {
                this.stop();
            } else {
                this.start();
            }
        }

        setVolume(percent) {
            this.volumePercent = Math.max(0, Math.min(100, Number(percent) || 0));
            this.synth.setVolume(this.volumePercent);
            if (this.audio) this.audio.volume = this.volumePercent / 100;
            if (this.ytPlayer && this.ytReady) {
                try {
                    this.ytPlayer.setVolume(this.volumePercent);
                } catch (_) {
                    // ignore
                }
            }
            this.emitState();
        }

        setPreset(newPreset, autoStart = true) {
            if (!this.tracks[newPreset]) return;
            const shouldPlay = autoStart || this.wantPlaying || this.isPlaying;
            this.clearWatchdog();
            this.synth.stop();
            this.audio?.pause();
            this.audio = null;
            this.pendingPlay = false;
            this.isPlaying = false;
            this.preset = newPreset;
            this.activeMode = this.getCurrentTrack().type;
            this.usedFallbackVideo = false;
            this.fallbackActive = false;

            if (shouldPlay) {
                this.start();
            } else {
                this.pauseYouTubeQuietly();
                const track = this.getCurrentTrack();
                if (track.type === 'youtube' && track.youtube_id && this.ytPlayer && this.ytReady) {
                    this.ytLoadedVideoId = track.youtube_id;
                    try {
                        this.ytPlayer.cueVideoById(track.youtube_id);
                    } catch (_) {
                        // ignore
                    }
                }
                this.isPlaying = false;
                this.isLoading = false;
                this.emitState();
            }
        }

        stepTrack(direction) {
            const idx = this.trackKeys.indexOf(this.preset);
            const nextIdx = (idx + direction + this.trackKeys.length) % this.trackKeys.length;
            this.setPreset(this.trackKeys[nextIdx], true);
        }

        nextTrack() {
            this.stepTrack(1);
        }

        prevTrack() {
            this.stepTrack(-1);
        }
    }

    window.InviteSpaceMusic = {
        TRACKS: DEFAULT_TRACKS,
        createPlayer: (preset, options) => new WeddingMusicPlayer(preset, options)
    };
})(window, document);
