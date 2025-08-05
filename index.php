<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raksha Bandhan Wishes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        /* ------------------- */
        /* --- GLOBAL STYLES --- */
        /* ------------------- */
        :root {
            --color-deep-violet: #1a0033;
            --color-navy: #000020;
            --color-magenta: #ff00ff;
            --color-cyan: #00ffff;
            --color-gold: #ffd700;
            --color-dark-bg: #111;
            --whatsapp-green: #25D366;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden; /* Prevents all scrolling */
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-deep-violet);
        }

        /* ------------------- */
        /* --- LANDING SCREEN --- */
        /* ------------------- */
        #landing-screen {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: linear-gradient(45deg, #ff00ff, #00ffff, #ffeb3b, #ff00ff);
            background-size: 400% 400%;
            animation: gradient-shift 15s ease infinite;
            z-index: 100;
            transition: opacity 1.5s ease-out;
        }

        #landing-screen.fade-out {
            opacity: 0;
            pointer-events: none;
        }

        .landing-text {
            color: white;
            font-size: clamp(2rem, 8vw, 4rem);
            text-align: center;
            text-shadow: 0 0 10px rgba(0,0,0,0.5);
            animation: zoom-in-out 4s ease-in-out infinite;
            padding: 0 20px;
        }

        #reveal-button {
            margin-top: 40px;
            padding: 15px 30px;
            font-size: 1.2rem;
            font-weight: bold;
            color: white;
            background-color: transparent;
            border: 2px solid white;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 0 15px var(--color-cyan), inset 0 0 15px var(--color-cyan);
            animation: neon-glow-pulse 2s infinite alternate;
            transition: all 0.3s ease;
        }

        #reveal-button:hover {
            background-color: var(--color-cyan);
            color: var(--color-dark-bg);
            box-shadow: 0 0 25px var(--color-cyan), inset 0 0 25px var(--color-cyan), 0 0 50px var(--color-cyan);
        }

        /* ------------------- */
        /* --- CELEBRATION SCREEN --- */
        /* ------------------- */
        #celebration-screen {
            display: none; /* Hidden by default */
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            padding-top: 2vh;
            background: radial-gradient(circle, var(--color-deep-violet), var(--color-navy));
            opacity: 0;
            transition: opacity 1.5s ease-in;
        }

        #celebration-screen.visible {
            display: flex;
            opacity: 1;
        }

        #main-heading {
            font-family: 'Pacifico', cursive;
            font-size: clamp(2rem, 7vw, 3.5rem);
            text-align: center;
            margin-bottom: 2vh;
            position: relative;
            animation: disco-text 5s linear infinite, blink-light 1s infinite;
            z-index: 10;
        }

        #main-heading::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150%;
            height: 150%;
            background: linear-gradient(45deg, var(--color-magenta), var(--color-cyan));
            filter: blur(40px);
            border-radius: 50%;
            animation: spin 10s linear infinite;
            z-index: -1;
        }

        #rakhi-image-container {
            position: relative;
            animation: pulse-alive 4s ease-in-out infinite;
            width: clamp(200px, 60vw, 350px);
        }

        #rakhi-image {
            width: 100%;
            height: auto;
            border-radius: 20px;
            filter: drop-shadow(0 0 25px var(--color-magenta));
            animation: animated-shadow 6s infinite alternate;
        }

        #greeting-message {
            color: #fff;
            font-size: clamp(1.2rem, 4vw, 1.8rem);
            text-align: center;
            margin: 3vh 20px;
            padding: 15px 25px;
            border-radius: 15px;
            position: relative;
            background-color: rgba(0,0,0,0.2);
            z-index: 5;
        }

        #greeting-message::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 17px;
            background: linear-gradient(90deg, var(--color-gold), var(--color-cyan));
            filter: blur(15px);
            z-index: -1;
            opacity: 0.7;
        }

        #greeting-name {
            font-weight: bold;
            animation:
                color-change-glow 4s linear infinite,
                blink-light 1.5s infinite,
                gentle-zoom 3s ease-in-out infinite;
        }

        /* --- Inputs & Buttons --- */
        .input-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            width: 90%;
            max-width: 500px;
            margin-top: 1vh;
            z-index: 10;
        }

        .styled-input {
            width: 100%;
            padding: 12px;
            background-color: rgba(0, 0, 0, 0.4);
            border: 1px solid var(--color-cyan);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            box-shadow: 0 0 10px var(--color-cyan) inset;
        }
        .styled-input::placeholder { color: #ccc; }

        .button-group {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 2vh;
            width: 100%;
            z-index: 10;
        }
        
        /* 🔥🔥 PASTE YOUR AMAZON AFFILIATE LINK BELOW 🔥🔥 */
        .gift-button {
            padding: 10px 15px;
            background: linear-gradient(45deg, #ff5e62, #ff9966);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 0 15px #ff5e62;
            animation: bounce-pulse 2s infinite;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .gift-button .hand-icon {
            display: inline-block;
            animation: point-down 1s infinite alternate;
        }
        
        #whatsapp-share {
            padding: 10px 20px;
            background-color: var(--whatsapp-green);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        #whatsapp-share:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px var(--whatsapp-green);
        }

        #whatsapp-share svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        /* ------------------- */
        /* --- ANIMATIONS --- */
        /* ------------------- */

        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes zoom-in-out {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes gentle-zoom {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        @keyframes neon-glow-pulse {
            from {
                box-shadow: 0 0 10px var(--color-cyan), inset 0 0 10px var(--color-cyan);
            }
            to {
                box-shadow: 0 0 25px var(--color-cyan), inset 0 0 25px var(--color-cyan);
            }
        }
        
        @keyframes disco-text {
            0%   { color: var(--color-magenta); text-shadow: 0 0 10px var(--color-magenta); }
            25%  { color: var(--color-cyan); text-shadow: 0 0 10px var(--color-cyan); }
            50%  { color: var(--color-gold); text-shadow: 0 0 10px var(--color-gold); }
            75%  { color: #39ff14; text-shadow: 0 0 10px #39ff14; }
            100% { color: var(--color-magenta); text-shadow: 0 0 10px var(--color-magenta); }
        }

        @keyframes blink-light {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        @keyframes spin {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        @keyframes pulse-alive {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }
        
        @keyframes animated-shadow {
            0% { filter: drop-shadow(0 0 25px var(--color-magenta)); }
            33% { filter: drop-shadow(0 0 25px var(--color-cyan)); }
            66% { filter: drop-shadow(0 0 25px var(--color-gold)); }
            100% { filter: drop-shadow(0 0 25px var(--color-magenta)); }
        }

        @keyframes color-change-glow {
            0%   { color: var(--color-magenta); text-shadow: 0 0 7px var(--color-magenta); }
            50%  { color: var(--color-cyan); text-shadow: 0 0 7px var(--color-cyan); }
            100% { color: var(--color-magenta); text-shadow: 0 0 7px var(--color-magenta); }
        }

        @keyframes fall {
            to { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }

        @keyframes drift-down {
            to { transform: translateY(110vh); opacity: 0; }
        }
        
        @keyframes bounce-pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 15px #ff5e62; }
            50% { transform: scale(1.05); box-shadow: 0 0 25px #ff9966; }
        }
        
        @keyframes point-down {
            from { transform: translateY(-3px); }
            to { transform: translateY(3px); }
        }

        /* --- Dynamic Animation Elements --- */
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .flower, .balloon {
            position: absolute;
            top: -10vh;
            font-size: clamp(1rem, 3vw, 2rem);
            pointer-events: none;
            user-select: none;
            opacity: 0.9;
            z-index: 15;
        }

        .balloon {
            opacity: 0.6;
            filter: drop-shadow(0 0 10px currentColor);
            animation: drift-down linear;
        }
    </style>
</head>
<body>

    <!-- Audio element for background music -->
    <audio id="bg-music" src="rakhi.mp3" loop></audio>

    <!-- ======== LANDING SCREEN ======== -->
    <div id="landing-screen">
        <h1 class="landing-text">A Special Raksha Bandhan Message is Waiting For You</h1>
        <button id="reveal-button">Click to Reveal</button>
    </div>

    <!-- ======== MAIN CELEBRATION SCREEN ======== -->
    <div id="celebration-screen">
        <!-- Heading -->
        <h2 id="main-heading">Happy Raksha Bandhan</h2>

        <!-- Rakhi Image -->
        <div id="rakhi-image-container">
            <img id="rakhi-image" src="rakhi.gif" alt="Animated Rakhi">
        </div>

        <!-- Greeting Message -->
        <p id="greeting-message">
            <span id="greeting-name"></span> ki taraf se: <span id="custom-message"></span>
        </p>

        <!-- Input Fields -->
        <div class="input-container">
            <input type="text" id="name-input" class="styled-input" placeholder="Enter your name">
            <input type="text" id="message-input" class="styled-input" placeholder="Type your message">
        </div>

        <!-- Button Group -->
        <div class="button-group">
             <!-- 🔥🔥 PASTE YOUR AMAZON AFFILIATE LINK BELOW 🔥🔥 -->
            <a href=https://amzn.to/41tIQAh="_blank" class="gift-button">
                🎁 Special Gifts <span class="hand-icon">👇</span>
            </a>
            
            <a href="#" id="whatsapp-share" target="_blank">
                <svg viewBox="0 0 24 24"><path d="M12.04 2.01c-5.52 0-9.99 4.47-9.99 9.99 0 1.77.46 3.45 1.28 4.92L2 22l5.25-1.37c1.41.76 3.02 1.18 4.75 1.18h.01c5.52 0 9.99-4.47 9.99-9.99s-4.47-9.99-9.99-9.99zM12.04 20.13c-1.53 0-2.98-.4-4.26-1.12l-.3-.18-3.18.83.85-3.11-.2-.31c-.8-1.33-1.22-2.84-1.22-4.41 0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8zm4.49-5.83c-.26-.13-1.55-.76-1.79-.85s-.41-.13-.59.13c-.17.26-.68.85-.83 1.02s-.3.19-.55.06c-.26-.13-1.08-.4-2.06-1.27s-1.48-1.54-1.66-1.8c-.18-.26-.02-.39.11-.52.12-.12.26-.3.39-.45.13-.15.17-.26.26-.43.08-.17.04-.31-.02-.44s-.59-1.42-.8-1.95c-.22-.53-.44-.46-.59-.46h-.5c-.17 0-.43.06-.66.31s-.89.87-.89 2.12.91 2.45 1.04 2.62c.13.17 1.8 2.75 4.38 3.85 2.58 1.1 2.58.74 3.05.71.47-.03 1.55-.63 1.76-1.24.22-.61.22-1.13.15-1.24-.07-.12-.25-.19-.5-.32z"/></svg>
                Share
            </a>
        </div>
    </div>
<script type="text/javascript">
	atOptions = {
		'key' : 'aee4b9a061d53cc2b6c33a94ca887ae9',
		'format' : 'iframe',
		'height' : 50,
		'width' : 320,
		'params' : {}
	};
</script>
<script type="text/javascript" src="//www.highperformanceformat.com/aee4b9a061d53cc2b6c33a94ca887ae9/invoke.js"></script>
    <script>
        // --- DOM Elements ---
        const revealButton = document.getElementById('reveal-button');
        const landingScreen = document.getElementById('landing-screen');
        const celebrationScreen = document.getElementById('celebration-screen');
        const bgMusic = document.getElementById('bg-music');
        const greetingNameEl = document.getElementById('greeting-name');
        const customMessageEl = document.getElementById('custom-message');
        const nameInput = document.getElementById('name-input');
        const messageInput = document.getElementById('message-input');
        const whatsappShareLink = document.getElementById('whatsapp-share');

        // --- Configuration ---
        const FLOWER_EMOJIS = ['🌺', '💐', '🌸', '🌼', '🌻', '🌟', '🌹'];
        const BALLOON_COLORS = ['var(--color-magenta)', 'var(--color-cyan)', 'var(--color-gold)'];
        
        let audioContext, analyser, source, dataArray;

        // --- Main Initialization Function ---
        const init = () => {
            handleUrlParams();
            addEventListeners();
        };
        
        // --- URL Parameter Handling ---
        const handleUrlParams = () => {
            const params = new URLSearchParams(window.location.search);
            const name = params.get('name') || 'Someone';
            const msg = params.get('msg') || 'wishes you a very Happy Raksha Bandhan!';
            
            updateGreeting(name, msg);
            nameInput.value = name;
            messageInput.value = msg;
            updateWhatsappLink();
        };

        // --- Update UI Text ---
        const updateGreeting = (name, msg) => {
            greetingNameEl.textContent = name;
            customMessageEl.textContent = msg;
        };

        // --- Update WhatsApp Share Link ---
        const updateWhatsappLink = () => {
            const name = nameInput.value;
            const message = messageInput.value;
            const currentUrl = window.location.href.split('?')[0];
            const linkWithMessage = `${currentUrl}?name=${encodeURIComponent(name)}&msg=${encodeURIComponent(message)}`;
            
            const whatsappText = `*${name}* has a special Raksha Bandhan message for you!  राखी की बहुत बहुत बधाई! 🎁✨\n\nClick here to see it: ${linkWithMessage}`;
            whatsappShareLink.href = `https://api.whatsapp.com/send?text=${encodeURIComponent(whatsappText)}`;
        };

        // --- Event Listeners ---
        const addEventListeners = () => {
            revealButton.addEventListener('click', revealCelebration);
            nameInput.addEventListener('input', () => {
                updateGreeting(nameInput.value, messageInput.value);
                updateWhatsappLink();
            });
            messageInput.addEventListener('input', () => {
                updateGreeting(nameInput.value, messageInput.value);
                updateWhatsappLink();
            });
        };

        // --- Reveal Celebration Logic ---
        const revealCelebration = () => {
            // Start music
            bgMusic.play().catch(e => console.error("Audio playback failed:", e));

            // Fade out landing screen
            landingScreen.classList.add('fade-out');

            landingScreen.addEventListener('transitionend', () => {
                landingScreen.style.display = 'none';
                celebrationScreen.classList.add('visible');
                
                // Start continuous animations
                setupMusicReactiveEffects();
                setInterval(createFallingFlower, 800); // Reduced density
                setInterval(createDriftingBalloon, 1500);
            }, { once: true });
        };

        // --- Music Reactive Effects Setup ---
        const setupMusicReactiveEffects = () => {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            analyser = audioContext.createAnalyser();
            source = audioContext.createMediaElementSource(bgMusic);

            source.connect(analyser);
            analyser.connect(audioContext.destination);
            
            analyser.fftSize = 64;
            const bufferLength = analyser.frequencyBinCount;
            dataArray = new Uint8Array(bufferLength);

            renderMusicEffects();
        };
        
        const renderMusicEffects = () => {
            requestAnimationFrame(renderMusicEffects);
            analyser.getByteFrequencyData(dataArray);
            
            let sum = dataArray.reduce((a, b) => a + b, 0);
            let average = sum / dataArray.length;

            // Trigger confetti burst on beats (average > threshold)
            if (average > 50) { // Threshold can be tweaked
                createConfettiBurst(Math.min(average / 10, 5));
            }
        };

        // --- Animation Creation Functions ---

        const createConfettiBurst = (intensity) => {
            const particleCount = 10 * intensity;
            const angle = Math.random() * 360;
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                celebrationScreen.appendChild(particle);

                const size = Math.random() * 5 + 2;
                const color = BALLOON_COLORS[Math.floor(Math.random() * BALLOON_COLORS.length)];
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color.startsWith('var') ? `var(${color.substring(4, color.length-1)})` : color;
                
                const x = window.innerWidth / 2;
                const y = window.innerHeight * 0.7;
                particle.style.left = `${x}px`;
                particle.style.top = `${y}px`;

                const spread = Math.random() * 180 - 90;
                const blastAngle = (angle + spread) * (Math.PI / 180);
                const force = Math.random() * 80 + 50;

                const translateX = Math.cos(blastAngle) * force * (Math.random() * 2 + 1);
                const translateY = Math.sin(blastAngle) * force * (Math.random() * 2 + 1);

                particle.animate([
                    { transform: 'translate(0, 0) scale(1)', opacity: 1 },
                    { transform: `translate(${translateX}px, ${translateY}px) scale(0)`, opacity: 0 }
                ], {
                    duration: Math.random() * 1000 + 800,
                    easing: 'cubic-bezier(0.1, 0.9, 0.2, 1)',
                    fill: 'forwards'
                });

                setTimeout(() => particle.remove(), 2000);
            }
        };
        
        const createFallingFlower = () => {
            const flower = document.createElement('div');
            flower.classList.add('flower');
            flower.textContent = FLOWER_EMOJIS[Math.floor(Math.random() * FLOWER_EMOJIS.length)];
            
            flower.style.left = `${Math.random() * 100}vw`;
            flower.style.animation = `fall ${Math.random() * 5 + 8}s linear forwards`;
            flower.style.animationDelay = `${Math.random() * 2}s`;
            flower.style.fontSize = `${Math.random() * 1.5 + 1}rem`;
            flower.style.filter = `blur(${Math.random() * 1}px)`;
            
            celebrationScreen.appendChild(flower);
            setTimeout(() => flower.remove(), 13000);
        };
        
        const createDriftingBalloon = () => {
            const balloon = document.createElement('div');
            balloon.classList.add('balloon');
            balloon.textContent = '🎈';
            
            const color = BALLOON_COLORS[Math.floor(Math.random() * BALLOON_COLORS.length)];
            balloon.style.color = `var(${color.substring(4, color.length - 1)})`;

            balloon.style.left = `${Math.random() * 100}vw`;
            balloon.style.fontSize = `${Math.random() * 2 + 1.5}rem`; // Random sizes
            balloon.style.animationDuration = `${Math.random() * 8 + 12}s`; // Random speed
            
            celebrationScreen.appendChild(balloon);
            setTimeout(() => balloon.remove(), 20000);
        };

        // --- Run Initializer ---
        init();

    </script>
</body>
</html>
<script type="text/javascript">
	atOptions = {
		'key' : 'aee4b9a061d53cc2b6c33a94ca887ae9',
		'format' : 'iframe',
		'height' : 50,
		'width' : 320,
		'params' : {}
	};
</script>
<script type="text/javascript" src="//www.highperformanceformat.com/aee4b9a061d53cc2b6c33a94ca887ae9/invoke.js"></script>