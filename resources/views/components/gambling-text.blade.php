<div class="slot-wrap" data-text="{{ $text }}"></div>

<style>
.slot-wrap{
    display:inline-flex;
    gap:0.15em;
    font-family:monospace;
    font-weight:900;
    font-size:2.5rem;
    color:#ff0000;
}

.reel{
    position:relative;
    overflow:hidden;
}

.track{
    position:absolute;
    top:0;
    left:0;
    right:0;
}

.track div{
    display:flex;
    align-items:center;
    justify-content:center;
}
</style>

<script>
const CHARS = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

function randChar(){
    return CHARS[Math.floor(Math.random()*CHARS.length)];
}

function easeOutCubic(t){
    return 1 - Math.pow(1 - t, 3);
}

function measureCharSize(parent){
    const probe = document.createElement('span');
    probe.textContent = 'M';
    probe.style.visibility = 'hidden';
    parent.appendChild(probe);

    const rect = probe.getBoundingClientRect();
    parent.removeChild(probe);

    return {
        height: rect.height,
        width: rect.width
    };
}

function buildReel(finalChar, delay, charSize, onDone){
    const reel = document.createElement('div');
    reel.className = 'reel';
    reel.style.height = charSize.height + 'px';
    reel.style.width  = charSize.width  + 'px';

    const track = document.createElement('div');
    track.className = 'track';

    for(let i=0;i<120;i++){
        const d=document.createElement('div');
        d.textContent = randChar();
        d.style.height = charSize.height + 'px';
        track.appendChild(d);
    }

    reel.appendChild(track);

    let y = -(track.scrollHeight / 2);
    let speed = 30;

    let stopping = false;
    let stopStart = null;
    let stopDuration = 1200;
    let targetY = 0;

    function animate(time){
        if(!stopping){
            y += speed;
            if(y > 0) y = -(track.scrollHeight/2);
            track.style.transform = `translateY(${y}px)`;
        } else {
            let progress = (time - stopStart) / stopDuration;
            if(progress > 1) progress = 1;

            let eased = easeOutCubic(progress);
            let current = y + (targetY - y) * eased;
            track.style.transform = `translateY(${current}px)`;

            if(progress === 1){
                if(onDone) onDone();
                return;
            }
        }

        requestAnimationFrame(animate);
    }

    requestAnimationFrame(animate);

    setTimeout(()=>{
        stopping = true;
        stopStart = performance.now();

        const target = document.createElement('div');
        target.textContent = finalChar;
        target.style.height = charSize.height + 'px';
        track.appendChild(target);

        const pos = target.offsetTop;
        const center = pos - reel.clientHeight/2 + target.clientHeight/2;
        targetY = -center;

    }, delay);

    return reel;
}
</script>