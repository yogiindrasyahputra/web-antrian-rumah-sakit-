import './bootstrap';

const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

menuButton?.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    mainNav?.classList.toggle('is-open', !expanded);
});

mainNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mainNav.classList.remove('is-open');
        menuButton?.setAttribute('aria-expanded', 'false');
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const inputId = toggle.getAttribute('aria-controls');
    const passwordInput = inputId ? document.getElementById(inputId) : null;
    if (!passwordInput || passwordInput.tagName !== 'INPUT') return;

    toggle.addEventListener('click', () => {
        const isPasswordVisible = passwordInput.type === 'text';
        passwordInput.type = isPasswordVisible ? 'password' : 'text';
        toggle.textContent = isPasswordVisible ? 'Tampilkan' : 'Sembunyikan';
        toggle.setAttribute('aria-label', `${isPasswordVisible ? 'Tampilkan' : 'Sembunyikan'} kata sandi`);
    });
});

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealTargets = document.querySelectorAll(
    '[data-reveal], .hero-grid > *, .trust-item, .section-head, .step-card, .clinic-card, .live-panel > *',
);

revealTargets.forEach((element, index) => {
    element.classList.add('reveal');
    element.style.setProperty('--reveal-delay', `${(index % 5) * 75}ms`);
});

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('reveal-ready');
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    revealTargets.forEach((element) => revealObserver.observe(element));
} else {
    revealTargets.forEach((element) => element.classList.add('is-visible'));
}

const counters = document.querySelectorAll('[data-count-value]');
const animateCount = (element) => {
    if (element.dataset.countAnimated) return;
    element.dataset.countAnimated = 'true';

    const end = Number(element.dataset.countValue);
    if (!Number.isFinite(end) || prefersReducedMotion) return;

    const duration = 800;
    let start;
    const tick = (timestamp) => {
        if (start === undefined) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        const eased = 1 - (1 - progress) ** 3;
        element.textContent = Math.round(end * eased).toLocaleString('id-ID');
        if (progress < 1) window.requestAnimationFrame(tick);
    };

    window.requestAnimationFrame(tick);
};

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const countObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            animateCount(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.5 });

    counters.forEach((counter) => countObserver.observe(counter));
} else {
    counters.forEach(animateCount);
}

if (!prefersReducedMotion && window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.feature-card, .estimate-card, .guide-card').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const bounds = card.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width - 0.5;
            const y = (event.clientY - bounds.top) / bounds.height - 0.5;
            card.style.setProperty('--tilt-x', `${y * -3}deg`);
            card.style.setProperty('--tilt-y', `${x * 3}deg`);
            card.classList.add('is-tilting');
        });

        card.addEventListener('pointerleave', () => {
            card.classList.remove('is-tilting');
            card.style.removeProperty('--tilt-x');
            card.style.removeProperty('--tilt-y');
        });
    });
}

const clock = document.querySelector('[data-live-clock]');
if (clock) {
    const updateClock = () => {
        clock.textContent = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
        }).format(new Date());
    };

    updateClock();
    window.setInterval(updateClock, 30_000);
}

const displayPage = document.querySelector('[data-display-page]');
if (displayPage) {
    const updatesUrl = displayPage.dataset.updatesUrl;
    const pollSeconds = Number(displayPage.dataset.pollSeconds);
    const clinicsList = displayPage.querySelector('[data-display-clinics]');
    const servingList = displayPage.querySelector('[data-now-serving]');
    const upNextList = displayPage.querySelector('[data-up-next]');
    const connectionStatus = displayPage.querySelector('[data-display-connection]');
    const audioButton = displayPage.querySelector('[data-display-audio-toggle]');
    const audioLabel = displayPage.querySelector('[data-display-audio-label]');
    const audioStatus = displayPage.querySelector('[data-display-audio-status]');
    const speechSupported = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    const knownCallKeys = new Set(
        Array.from(servingList.querySelectorAll('[data-call-key]'), (call) => call.dataset.callKey),
    );
    let audioEnabled = false;
    let isRefreshing = false;

    const setAudioStatus = (message) => { audioStatus.textContent = message; };
    const createEmptyState = (message) => {
        const empty = document.createElement('div');
        empty.className = 'display-empty';
        empty.textContent = message;
        return empty;
    };

    const createTicketRow = (ticket, isCalled) => {
        const row = document.createElement('div');
        row.className = 'display-ticket';
        if (isCalled) row.dataset.callKey = String(ticket.callKey);

        const information = document.createElement('div');
        const code = document.createElement('strong');
        code.textContent = ticket.ticketCode;
        const clinic = document.createElement('span');
        clinic.textContent = ticket.clinicName;
        information.append(code, clinic);

        const note = document.createElement('small');
        note.textContent = isCalled ? ticket.counter : 'Menunggu';
        row.append(information, note);
        return row;
    };

    const speakCall = (ticket) => {
        const announcement = new SpeechSynthesisUtterance(
            `Nomor antrean ${ticket.ticketCode}, Poli ${ticket.clinicName}, silakan menuju ${ticket.counter}.`,
        );
        announcement.lang = 'id-ID';
        announcement.rate = 0.9;
        const indonesianVoice = window.speechSynthesis.getVoices()
            .find((voice) => voice.lang.toLowerCase().startsWith('id'));
        if (indonesianVoice) announcement.voice = indonesianVoice;
        window.speechSynthesis.speak(announcement);
    };

    const renderUpdates = (snapshot) => {
        clinicsList.replaceChildren(...snapshot.clinics.map((clinic) => {
            const item = document.createElement('div');
            item.className = 'display-clinic';
            const name = document.createElement('span');
            name.textContent = clinic.name;
            const count = document.createElement('strong');
            count.append(document.createTextNode(`${clinic.waitingCount} `));
            const waitingLabel = document.createElement('small');
            waitingLabel.textContent = 'menunggu';
            count.append(waitingLabel);
            item.append(name, count);
            return item;
        }));

        servingList.replaceChildren(...(snapshot.nowServing.length
            ? snapshot.nowServing.map((ticket) => createTicketRow(ticket, true))
            : [createEmptyState('Belum ada panggilan aktif. Mohon menunggu nomor Anda.')]));
        upNextList.replaceChildren(...(snapshot.upNext.length
            ? snapshot.upNext.map((ticket) => createTicketRow(ticket, false))
            : [createEmptyState('Belum ada antrian berikutnya.')]));
    };

    const refreshDisplay = async () => {
        if (isRefreshing) return;
        isRefreshing = true;

        try {
            const response = await fetch(updatesUrl, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            if (!response.ok) throw new Error(`Layar antrean merespons ${response.status}.`);

            const snapshot = await response.json();
            if (!Array.isArray(snapshot.clinics)
                || !Array.isArray(snapshot.nowServing)
                || !Array.isArray(snapshot.upNext)) {
                throw new Error('Format data pembaruan layar antrean tidak valid.');
            }

            const newCalls = snapshot.nowServing.filter((ticket) => !knownCallKeys.has(String(ticket.callKey)));
            snapshot.nowServing.forEach((ticket) => knownCallKeys.add(String(ticket.callKey)));
            renderUpdates(snapshot);

            if (audioEnabled) newCalls.reverse().forEach(speakCall);
            connectionStatus.textContent = `Terhubung · diperbarui ${new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            }).format(new Date())}`;
        } catch (error) {
            console.error('Gagal memperbarui layar antrean.', error);
            connectionStatus.textContent = 'Koneksi terganggu · mencoba kembali';
        } finally {
            isRefreshing = false;
        }
    };

    if (!speechSupported) {
        audioButton.disabled = true;
        audioLabel.textContent = 'Suara tidak tersedia';
        setAudioStatus('Browser ini tidak mendukung suara otomatis.');
    } else {
        audioButton.addEventListener('click', () => {
            audioEnabled = !audioEnabled;
            audioButton.setAttribute('aria-pressed', String(audioEnabled));
            audioLabel.textContent = audioEnabled ? 'Matikan suara panggilan' : 'Aktifkan suara panggilan';
            setAudioStatus(audioEnabled ? 'Suara panggilan aktif' : 'Suara belum aktif');
            window.speechSynthesis.cancel();

            if (audioEnabled) {
                const confirmation = new SpeechSynthesisUtterance('Suara panggilan antrean diaktifkan.');
                confirmation.lang = 'id-ID';
                window.speechSynthesis.speak(confirmation);
            }
        });
    }

    if (!updatesUrl || !clinicsList || !servingList || !upNextList
        || !connectionStatus || !audioButton || !audioLabel || !audioStatus
        || !Number.isFinite(pollSeconds) || pollSeconds < 3) {
        throw new Error('Konfigurasi halaman layar antrean tidak lengkap.');
    }

    refreshDisplay();
    window.setInterval(refreshDisplay, pollSeconds * 1000);
}
