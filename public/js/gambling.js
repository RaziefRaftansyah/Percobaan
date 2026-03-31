const lever = document.getElementById("lever");
const statusLight = document.getElementById("statusLight");
let isRunning = false;

window.addEventListener('load', setupSlotContainers);

function setupSlotContainers() {
    const wrap = document.querySelector('.slot-wrap');
    if(!wrap) return;
    const text = wrap.dataset.text;
    wrap.innerHTML = '';
    
    [...text].forEach(() => {
        const reel = document.createElement('div');
        reel.className = 'reel';
        reel.innerHTML = '<div class="reel-inner"><span>&nbsp;</span></div>';
        wrap.appendChild(reel);
    });
}

lever.addEventListener("click", () => {
    if(isRunning) return;
    
    isRunning = true;
    statusLight.style.background = "#ff2b2b";
    statusLight.style.boxShadow = "0 0 15px #ff2b2b";
    lever.classList.add("pull");

    setTimeout(() => {
        lever.classList.remove("pull");
    }, 400);

    startSlotAnimation();
});

function startSlotAnimation() {
    const wrap = document.querySelector('.slot-wrap');
    const text = wrap.dataset.text;
    wrap.innerHTML = ''; 
    let finishedCount = 0;

    [...text].forEach((char, i) => {
        const reel = document.createElement('div');
        reel.className = 'reel';
        
        // Handle Spasi
        if(char === ' ') {
            reel.style.width = "20px";
            wrap.appendChild(reel);
            finishedCount++;
            return;
        }

        const inner = document.createElement('div');
        inner.className = 'reel-inner';
        
        const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        for(let j=0; j<20; j++) {
            const span = document.createElement('span');
            span.innerText = chars[Math.floor(Math.random() * chars.length)];
            inner.appendChild(span);
        }

        const finalSpan = document.createElement('span');
        finalSpan.innerText = char;
        finalSpan.className = "final-char";
        inner.appendChild(finalSpan);

        reel.appendChild(inner);
        wrap.appendChild(reel);

        setTimeout(() => {
            reel.classList.add('stop');
            inner.style.transform = `translateY(-${inner.scrollHeight - 80}px)`;
            
            setTimeout(() => {
                finishedCount++;
                if(finishedCount === text.length) {
                    onAllFinished();
                }
            }, 600);
        }, 800 + (i * 120));
    });
}

function onAllFinished() {
    document.getElementById("heroImage").classList.add("show");
    statusLight.style.background = "#00ff88";
    statusLight.style.boxShadow = "0 0 15px #00ff88";
    isRunning = false;
    
    const label = document.querySelector('.status-label');
    if(label) label.innerText = "JACKPOT! WELCOME ";
}