<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Eye Controlled Video (Production Ready)</title>
</head>

<body>
    <video id="videoPlayer" width="640" height="360" controls src="videos/myvideo.mp4"></video>
    <video id="webcam" width="200" height="150" autoplay muted style="border: 1px solid red;"></video>

    <div id="overlay"
        style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:100; display:flex; flex-direction:column; align-items:center; justify-content:center; color:white;">
        <h2>AI Video Control</h2>
        <button id="startBtn" style="padding:15px 30px; font-size:18px; cursor:pointer;">Start Camera & Video</button>
    </div>
    <!-- LIBRARIES -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

    <script>
        const videoPlayer = document.getElementById("videoPlayer");
        const webcam = document.getElementById("webcam");
        const startBtn = document.getElementById("startBtn");
        const overlay = document.getElementById("overlay");

        let isPausedByEye = false;
        let closedFrames = 0;
        let lastAction = 0;
        let modelsReady = false;

        // --- COOLDOWN HELPER ---
        function canAct() {
            const now = Date.now();
            if (now - lastAction > 1500) { // 1.5 second cooldown
                lastAction = now;
                return true;
            }
            return false;
        }

        // --- INITIALIZE EVERYTHING ---
        startBtn.addEventListener('click', async () => {
            overlay.innerText = "Loading Models... Please wait.";

            try {
                // Load models first
                await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
                await faceapi.nets.faceLandmark68Net.loadFromUri(
                    '/models'); // Using standard landmarks for stability

                // Start webcam
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: true
                });
                webcam.srcObject = stream;

                // "Bless" the video player (User gesture lets us play/pause later)
                videoPlayer.play().then(() => {
                    modelsReady = true;
                    overlay.style.display = "none";
                    startDetection();
                });

            } catch (err) {
                overlay.innerText = "Error: " + err.message;
                console.error(err);
            }
        });

        // --- EAR CALCULATION ---
        function getEAR(eye) {
            const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);
            return (dist(eye[1], eye[5]) + dist(eye[2], eye[4])) / (2 * dist(eye[0], eye[3]));
        }

        // --- DETECTION LOOP ---
        function startDetection() {
            setInterval(async () => {
                // Only run if everything is ready
                if (!modelsReady || webcam.readyState !== 4) return;

                const detection = await faceapi
                    .detectSingleFace(webcam, new faceapi.TinyFaceDetectorOptions())
                    .withFaceLandmarks();

                if (!detection) {
                    // If person leaves the frame, pause video
                    if (!videoPlayer.paused) {
                        videoPlayer.pause();
                        isPausedByEye = true;
                        console.log("No face - Paused");
                    }
                    return;
                }

                const leftEye = detection.landmarks.getLeftEye();
                const rightEye = detection.landmarks.getRightEye();
                const ear = (getEAR(leftEye) + getEAR(rightEye)) / 2;

                if (ear < 0.22) { // Sensitivity threshold
                    closedFrames++;
                    if (closedFrames > 2 && !videoPlayer.paused && canAct()) {
                        videoPlayer.pause();
                        isPausedByEye = true;
                        console.log("Eyes Closed - Paused");
                    }
                } else {
                    closedFrames = 0;
                    // RESUME LOGIC
                    if (isPausedByEye && videoPlayer.paused && canAct()) {
                        videoPlayer.play()
                            .then(() => {
                                isPausedByEye = false;
                                console.log("Eyes Open - Resumed");
                            })
                            .catch(e => console.log("Play failed:", e));
                    }
                }
            }, 400); // 400ms is the sweet spot for performance vs. accuracy
        }
    </script>

</body>

</html>
