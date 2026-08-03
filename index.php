<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MarketEdge™ | Core</title>

    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <meta name="theme-color" content="#020617">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        edgeDark: '#020617',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #020617;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        video {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
            pointer-events: none;
            transform: translateZ(0);
        }
    </style>
</head>

<body class="transition-opacity duration-1000 ease-in-out bg-edgeDark h-full w-full">

    <section class="relative w-full h-full min-h-screen overflow-hidden flex items-center justify-center bg-edgeDark px-4 sm:px-6 md:px-8">

        <div class="absolute top-1/4 left-1/4 w-[40vw] h-[40vw] max-w-[450px] min-w-[250px] bg-blue-600/10 rounded-full blur-[100px] md:blur-[140px] animate-pulse z-10"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[40vw] h-[40vw] max-w-[450px] min-w-[250px] bg-sky-500/5 rounded-full blur-[100px] md:blur-[140px] animate-pulse z-10" style="animation-delay: 2s;"></div>

        <div class="w-full aspect-video sm:aspect-auto sm:h-[500px] md:h-[580px] lg:h-[620px] max-w-5xl rounded-xl sm:rounded-2xl md:rounded-3xl border border-white/10 bg-white/[0.01] backdrop-blur-xl shadow-2xl shadow-blue-950/20 relative overflow-hidden z-20 transition-all duration-500">

            <div class="absolute inset-0 w-full h-full flex items-center justify-center z-0">
                <video id="introVideo"
                    autoplay
                    muted
                    playsinline
                    preload="auto"
                    class="w-full h-full object-cover select-none">
                    <source src="./images/gg.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="absolute top-4 left-4 sm:top-5 sm:left-5 flex items-center gap-2 text-white/40 text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.15em] pointer-events-none z-30">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-ping"></span>
                System Loading
            </div>

            <div class="absolute bottom-4 left-4 sm:bottom-5 sm:left-5 text-white/20 text-[8px] sm:text-[9px] font-mono tracking-wider pointer-events-none hidden xs:block z-30">
                M-EDGE // CORE_SYS_INITIALIZE_INIT
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-edgeDark via-transparent to-edgeDark/70 z-10 pointer-events-none"></div>

        </div>

    </section>

    <script>
        const video = document.getElementById("introVideo");

        // Autoplay Loop Optimization
        window.addEventListener("load", async () => {
            try {
                if (video) {
                    await video.play();
                }
            } catch (err) {
                console.log("Autoplay paused by client agent layout restrictions:", err);

                // Interaction Fallback Loop Anchor
                document.addEventListener('click', () => {
                    video.play().catch(e => console.log(e));
                }, {
                    once: true
                });
            }
        });

        // Hardware-Accelerated Redirect Timeline (7000ms Execution)
        setTimeout(() => {
            document.body.classList.add("opacity-0");

            setTimeout(() => {
                window.location.href = "home";
            }, 1000);

        }, 7000);
    </script>

</body>

</html>