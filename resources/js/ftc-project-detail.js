import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { ScrollToPlugin } from 'gsap/ScrollToPlugin';

gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

const page = document.querySelector('[data-project-detail]');

if (page) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const tabs = Array.from(page.querySelectorAll('[data-detail-tab]')).filter((tab) => tab.offsetParent !== null);
    const gamePanel = page.querySelector('[data-game-panel]');
    const videoPanel = page.querySelector('[data-video-panel]');
    const mediaPanel = page.querySelector('[data-detail-panel]');
    const gameEnabled = page.dataset.gameEnabled === 'true';

    const setTab = (value, animate = true) => {
        tabs.forEach((tab) => {
            const active = tab.dataset.detailTab === value;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
        });
        const game = value === 'game';
        if (gamePanel) gamePanel.hidden = !game;
        if (videoPanel) videoPanel.hidden = game;
        if (mediaPanel) mediaPanel.setAttribute('aria-labelledby', `detail-tab-${value}`);
        if (animate && !reducedMotion) gsap.fromTo(mediaPanel, { opacity: 0 }, { opacity: 1, duration: .3, ease: 'power2.out', clearProps: 'opacity,transform' });
    };
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => setTab(tab.dataset.detailTab));
        tab.addEventListener('keydown', (event) => {
            if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
            event.preventDefault();
            const current = tabs.indexOf(tab);
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : (current + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
            tabs[next].focus();
            setTab(tabs[next].dataset.detailTab);
        });
    });
    if (tabs.length) setTab(page.dataset.initialTab || tabs[0].dataset.detailTab, false);

    if (gameEnabled) {
    const gems = [{x:2,y:1},{x:6,y:1},{x:8,y:3},{x:6,y:5},{x:3,y:6},{x:1,y:3}];
    const trees = new Set(['4,2','4,3','4,4','2,3','7,5','7,4']);
    const board = page.querySelector('[data-game-board]');
    const gameShell = page.querySelector('[data-game-shell]');
    const gameFullscreenButton = page.querySelector('[data-game-fullscreen]');
    const gemCount = page.querySelector('[data-gems-count]');
    const stepsCount = page.querySelector('[data-steps-count]');
    let player = {x:1,y:4};
    let remaining = [...gems];
    let steps = 0;
    let started = false;

    const won = () => remaining.length === 0 && player.x === 8 && player.y === 6;
    const renderGame = () => {
        if (!board) return;
        board.innerHTML = '';
        for (let index = 0; index < 70; index += 1) {
            const x = index % 10, y = Math.floor(index / 10), cell = document.createElement('div');
            cell.className = `ftc-game-cell ${(x + y) % 2 ? 'odd' : 'even'}`;
            if (trees.has(`${x},${y}`)) {
                const trunk = document.createElement('span'), leaf = document.createElement('span');
                trunk.className = 'ftc-tree-trunk'; leaf.className = 'ftc-tree-leaf'; cell.append(trunk, leaf);
            }
            if (x === 8 && y === 6) { const portal = document.createElement('span'); portal.className = `ftc-portal${remaining.length ? '' : ' complete'}`; cell.append(portal); }
            if (remaining.some((gem) => gem.x === x && gem.y === y)) { const crystal = document.createElement('span'); crystal.className = 'ftc-crystal'; cell.append(crystal); }
            if (player.x === x && player.y === y) { const character = document.createElement('span'); character.className = 'ftc-player'; character.textContent = 'C'; cell.append(character); }
            board.append(cell);
        }
        if (!started || won()) {
            const overlay = document.createElement('div'); overlay.className = 'ftc-game-overlay';
            const heading = document.createElement('h2'); heading.textContent = won() ? 'Hebat, misimu selesai!' : 'Petualangan Integritas';
            const description = document.createElement('p'); description.textContent = won() ? `Kamu mengumpulkan ${gems.length} kristal dalam ${steps} langkah.` : 'Kumpulkan 6 kristal, hindari pepohonan, lalu temukan portal biru di kanan bawah.';
            const start = document.createElement('button'); start.type = 'button'; start.className = 'ftc-detail-control'; start.textContent = won() ? 'Main Lagi →' : 'Mulai Game →'; start.addEventListener('click', restart);
            overlay.append(heading, description, start); board.append(overlay);
        }
        gemCount.textContent = String(gems.length - remaining.length); stepsCount.textContent = `${steps} langkah`;
    };
    const restart = () => { player = {x:1,y:4}; remaining = [...gems]; steps = 0; started = true; renderGame(); board?.focus({preventScroll:true}); };
    const move = (dx, dy) => {
        if (!started || won()) return;
        const next = {x:player.x + dx,y:player.y + dy};
        if (next.x < 0 || next.x > 9 || next.y < 0 || next.y > 6 || trees.has(`${next.x},${next.y}`)) return;
        player = next; steps += 1; remaining = remaining.filter((gem) => gem.x !== next.x || gem.y !== next.y); renderGame();
    };
    const directions = {ArrowUp:[0,-1],w:[0,-1],ArrowDown:[0,1],s:[0,1],ArrowLeft:[-1,0],a:[-1,0],ArrowRight:[1,0],d:[1,0]};
    board?.addEventListener('keydown', (event) => { const direction = directions[event.key] || directions[event.key.toLowerCase()]; if (direction) { event.preventDefault(); move(direction[0],direction[1]); } });
    page.querySelectorAll('[data-move]').forEach((button) => button.addEventListener('click', () => { const [dx,dy] = button.dataset.move.split(',').map(Number); move(dx,dy); }));
    page.querySelector('[data-game-restart]')?.addEventListener('click', restart);
    const syncGameFullscreen = () => {
        const active = document.fullscreenElement === gameShell;
        gameFullscreenButton?.setAttribute('aria-pressed', String(active));
        if (gameFullscreenButton) gameFullscreenButton.textContent = active ? 'Keluar layar penuh' : 'Layar penuh';
    };
    gameFullscreenButton?.addEventListener('click', () => {
        if (document.fullscreenElement) void document.exitFullscreen();
        else void gameShell?.requestFullscreen?.();
    });
    document.addEventListener('fullscreenchange', syncGameFullscreen);
    syncGameFullscreen();
    renderGame();
    }

    const video = page.querySelector('[data-video]');
    const videoShell = page.querySelector('[data-video-shell]');
    const playButton = page.querySelector('[data-video-play]');
    const muteButton = page.querySelector('[data-video-mute]');
    const fullscreenButton = page.querySelector('[data-video-fullscreen]');
    const seek = page.querySelector('[data-video-seek]');
    const timeLabel = page.querySelector('[data-video-time]');
    let userSeeking = false;
    let pendingSeekTime = null;
    const clock = (value) => `${Math.floor(value / 60)}:${String(Math.floor(value % 60)).padStart(2,'0')}`;
    const playIcon = (playing) => playing ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h4v14H7Zm6 0h4v14h-4Z" fill="currentColor"/></svg>' : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 4 14 8-14 8Z" fill="currentColor"/></svg>';
    const muteIcon = (muted) => muted ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9h4l5-5v16l-5-5H3Z" fill="currentColor"/><path d="m16 8 6 8m0-8-6 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>' : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9h4l5-5v16l-5-5H3Z" fill="currentColor"/><path d="M16 8q5 4 0 8m3-11q8 7 0 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
    const fullscreenIcon = (active) => active ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h5V3m8 0v5h5M3 16h5v5m8 0v-5h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>' : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3H3v5m13-5h5v5M3 16v5h5m8 0h5v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    const syncVideo = () => {
        if (!video) return;
        const muted = video.muted;
        const fullscreen = document.fullscreenElement === videoShell;
        const currentTime = pendingSeekTime !== null ? pendingSeekTime : (video.currentTime || 0);
        if (pendingSeekTime !== null && !video.seeking) {
            if (Math.abs((video.currentTime || 0) - pendingSeekTime) <= 0.25) pendingSeekTime = null;
            else {
                try { video.currentTime = pendingSeekTime; } catch {}
            }
        }
        if (timeLabel) timeLabel.textContent = `${clock(currentTime)} / ${clock(video.duration || 0)}`;
        if (seek && !userSeeking && pendingSeekTime === null) seek.value = video.duration ? String(video.currentTime / video.duration) : '0';
        if (playButton) { playButton.innerHTML = playIcon(!video.paused); playButton.setAttribute('aria-label', video.paused ? 'Putar video' : 'Jeda video'); }
        if (muteButton) { muteButton.innerHTML = muteIcon(muted); muteButton.setAttribute('aria-label', muted ? 'Nyalakan suara video' : 'Bisukan video'); }
        if (fullscreenButton) { fullscreenButton.innerHTML = fullscreenIcon(fullscreen); fullscreenButton.setAttribute('aria-label', fullscreen ? 'Keluar layar penuh' : 'Layar penuh video'); fullscreenButton.setAttribute('aria-pressed', String(fullscreen)); }
    };
    playButton?.addEventListener('click', () => { if (video.paused) void video.play().catch(() => {}); else video.pause(); });
    muteButton?.addEventListener('click', () => { video.muted = !video.muted; syncVideo(); });
    const lockVideoLandscape = async () => {
        const orientation = window.screen?.orientation;
        if (!window.matchMedia('(max-width: 767px)').matches || !orientation?.lock) return;
        try { await orientation.lock('landscape'); } catch {}
    };
    const unlockVideoOrientation = () => {
        const orientation = window.screen?.orientation;
        if (!orientation?.unlock) return;
        try { orientation.unlock(); } catch {}
    };
    fullscreenButton?.addEventListener('click', async () => {
        if (document.fullscreenElement) {
            await document.exitFullscreen?.();
            return;
        }
        try {
            await videoShell?.requestFullscreen?.();
            await lockVideoLandscape();
        } catch {}
    });
    const seekVideo = (ratio = Number(seek?.value)) => {
        if (!video || !seek || !Number.isFinite(video.duration) || video.duration <= 0 || !Number.isFinite(ratio)) return;
        const nextRatio = Math.min(1, Math.max(0, ratio));
        seek.value = String(nextRatio);
        const nextTime = nextRatio * video.duration;
        pendingSeekTime = nextTime;
        video.currentTime = nextTime;
        if (timeLabel) timeLabel.textContent = `${clock(nextTime)} / ${clock(video.duration)}`;
    };
    const moveVideoBy = (seconds) => {
        if (!video || !Number.isFinite(video.duration) || video.duration <= 0) return;
        const baseTime = pendingSeekTime !== null ? pendingSeekTime : (video.currentTime || 0);
        const nextTime = Math.min(video.duration, Math.max(0, baseTime + seconds));
        seekVideo(nextTime / video.duration);
    };
    const handleVideoSeekKeys = (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        moveVideoBy(event.key === 'ArrowRight' ? 5 : -5);
    };
    const finishPointerSeek = () => {
        if (!userSeeking) return;
        userSeeking = false;
        syncVideo();
    };
    seek?.addEventListener('pointerdown', (event) => {
        userSeeking = true;
        event.stopPropagation();
    });
    seek?.addEventListener('pointerup', finishPointerSeek);
    seek?.addEventListener('pointercancel', finishPointerSeek);
    seek?.addEventListener('lostpointercapture', () => { if (userSeeking) { userSeeking = false; syncVideo(); } });
    seek?.addEventListener('blur', finishPointerSeek);
    seek?.addEventListener('input', () => { seekVideo(); });
    seek?.addEventListener('change', () => { seekVideo(); });
    video?.addEventListener('keydown', handleVideoSeekKeys);
    seek?.addEventListener('keydown', handleVideoSeekKeys);
    const prepareVideoSeek = () => {
        if (!seek) return;
        const hasDuration = video && Number.isFinite(video.duration) && video.duration > 0;
        seek.disabled = !hasDuration;
        seek.setAttribute('aria-valuetext', hasDuration ? `${clock(video.currentTime || 0)} / ${clock(video.duration)}` : 'Memuat durasi video');
    };
    video?.addEventListener('loadedmetadata', () => { prepareVideoSeek(); video.pause(); syncVideo(); });
    video?.addEventListener('seeked', () => {
        if (pendingSeekTime !== null && Math.abs((video.currentTime || 0) - pendingSeekTime) > 0.25) {
            try { video.currentTime = pendingSeekTime; } catch {}
        } else {
            pendingSeekTime = null;
        }
        syncVideo();
    });
    ['durationchange','loadeddata','canplay'].forEach((event) => video?.addEventListener(event, prepareVideoSeek));
    ['timeupdate','play','pause','volumechange'].forEach((event) => video?.addEventListener(event, syncVideo));
    document.addEventListener('fullscreenchange', () => {
        syncVideo();
        if (!document.fullscreenElement) unlockVideoOrientation();
    });
    prepareVideoSeek(); syncVideo();
    if (!reducedMotion) gsap.fromTo(page,{autoAlpha:0},{autoAlpha:1,duration:.45,ease:'power2.out'});
}
