<?php
session_start();
// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Drishti - Real-Time Object Detection</title>
    <style>
        /* Your entire original CSS copied as-is */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 30px 0;
            flex-direction: column;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .logo-icon::before {
            content: '';
            width: 30px;
            height: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
            position: relative;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
            margin-top: 6px;
        }

        .brand-name {
            font-size: 2.5em;
            font-weight: 300;
            letter-spacing: -1px;
        }

        .tagline {
            font-size: 1.1em;
            opacity: 0.9;
            font-weight: 300;
            text-align: center;
        }

        .detection-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 800px;
            width: 90%;
            text-align: center;
            position: relative;
        }

        /* Logout button styles */
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border: none;
            padding: 10px 18px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
            font-size: 0.95em;
        }
        .logout-btn:hover {
            background: white;
        }

        .video-section {
            margin-bottom: 30px;
        }

        video {
            width: 100%;
            max-width: 640px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: #000;
        }

        canvas {
            display: none;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 25px 0;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: white;
            transform: translateY(-2px);
        }

        .detection-results {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .detection-title {
            font-size: 1.3em;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .detected-objects {
            font-size: 1.1em;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 0.95em;
            opacity: 0.8;
        }

        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ff6b6b;
            animation: pulse 2s infinite;
        }

        .status-dot.active {
            background: #51cf66;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .object-item {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            margin: 5px;
            font-size: 0.9em;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .detection-container {
                padding: 25px;
                margin: 20px;
            }
            
            .brand-name {
                font-size: 2em;
            }
            
            .controls {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 200px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <div class="logo-icon"></div>
            <div class="brand-name">drishti</div>
        </div>
        <div class="tagline">Empowering the Blind Through Real-Time Object Detection</div>
    </div>

    <div class="detection-container">
        <!-- Logout Button -->
        <form method="POST" action="logout.php" style="position:absolute; top:20px; right:20px;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>

        <div class="status-indicator">
            <div class="status-dot" id="statusDot"></div>
            <span id="statusText">Camera Disconnected</span>
        </div>

        <div class="video-section">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas"></canvas>
        </div>

        <div class="controls">
            <button class="btn btn-primary" id="startBtn">
                <span>📹</span> Start Detection
            </button>
            <button class="btn btn-secondary" id="stopBtn" disabled>
                <span>⏹️</span> Stop Detection
            </button>
        </div>

        <div class="detection-results">
            <div class="detection-title">🔍 Detected Objects</div>
            <div class="detected-objects" id="detectedObjects">
                Click "Start Detection" to begin scanning...
            </div>
        </div>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const detectedObjectsDiv = document.getElementById('detectedObjects');
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');
        const statusDot = document.getElementById('statusDot');
        const statusText = document.getElementById('statusText');

        let detectionInterval;
        let stream;
        let isDetecting = false;

        async function initCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    }
                });
                video.srcObject = stream;

                video.onloadedmetadata = () => {
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    statusDot.classList.add('active');
                    statusText.textContent = 'Camera Connected';
                    startBtn.disabled = false;
                };
            } catch (err) {
                console.error("Camera error:", err);
                statusText.textContent = 'Camera Access Denied';
                detectedObjectsDiv.innerHTML = '<span style="color: #ff6b6b;">❌ Camera access required for object detection</span>';
            }
        }

        function startDetection() {
            if (!stream || isDetecting) return;

            isDetecting = true;
            startBtn.disabled = true;
            stopBtn.disabled = false;
            statusText.textContent = 'Detecting Objects...';

            detectedObjectsDiv.innerHTML = '<span style="opacity: 0.7;">🔄 Analyzing video feed...</span>';

            detectionInterval = setInterval(() => {
                if (video.readyState === video.HAVE_ENOUGH_DATA) {
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                    canvas.toBlob(blob => {
                        const formData = new FormData();
                        formData.append('image', blob, 'frame.jpg');

                        fetch('/api/detect/', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.detected_objects && data.detected_objects.length > 0) {
                                const objectsHTML = data.detected_objects
                                    .map(obj => `<span class="object-item">${obj}</span>`)
                                    .join('');
                                detectedObjectsDiv.innerHTML = objectsHTML;
                            } else {
                                detectedObjectsDiv.innerHTML = '<span style="opacity: 0.7;">No objects detected</span>';
                            }
                        })
                        .catch(err => {
                            console.error('Detection error:', err);
                            detectedObjectsDiv.innerHTML = '<span style="color: #ff6b6b;">⚠️ Detection service unavailable</span>';
                        });
                    }, 'image/jpeg', 0.8);
                }
            }, 1000);
        }

        function stopDetection() {
            if (!isDetecting) return;

            isDetecting = false;
            clearInterval(detectionInterval);
            startBtn.disabled = false;
            stopBtn.disabled = true;
            statusText.textContent = 'Camera Connected';
            detectedObjectsDiv.innerHTML = 'Click "Start Detection" to begin scanning...';
        }

        startBtn.addEventListener('click', startDetection);
        stopBtn.addEventListener('click', stopDetection);

        window.addEventListener('load', initCamera);

        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>
</html>
