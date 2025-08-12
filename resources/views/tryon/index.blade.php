@extends('layouts.dashboard')
@section('content')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #000000;
            --secondary-color: #f82323;
            --dark-color: #2C3E50;
            --light-color: #F8F9FA;
            --success-color: #28A745;
            --warning-color: #FFC107;
            --danger-color: #f41c32a2;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: var(--light-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;

        }



        header {
             text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color);
            text-decoration: none;
        }

        .logo i {
            font-size: 1.75rem;
        }

        .user-controls {
            text-align: right;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #4A2EC1;
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #be0618d8;
        }

        main {
            flex: 1;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .page-title {
            color: var(--primary-color);
            margin-bottom: 2rem;
            text-align: center;
            font-size: 2rem;
        }

        .app-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 992px) {
            .app-container {
                grid-template-columns: 1fr 2fr;
            }
        }

        .upload-section {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2.25rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            font-size: 1.4rem;
        }

        .upload-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 600;
            font-size: 1.4rem;
        }

        .form-control {
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1.3rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(93, 63, 211, 0.2);
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            font-size: 100px;
            opacity: 0;
            right: 0;
            top: 0;
            cursor: pointer;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background-color: var(--light-color);
            border: 1px dashed #ccc;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .file-input-label:hover {
            background-color: #e9ecef;
        }

        .file-name {
            margin-top: 0.25rem;
            font-size: 0.85rem;
            color: #666;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .form-actions .btn {
            flex: 1;
            justify-content: center;
        }

        .flash-messages {
            list-style: none;
            margin: 1rem 0;
        }

        .flash-message {
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
        }

        .flash-success {
            background-color: rgba(40, 167, 69, 0.1);
            border-left: 4px solid var(--success-color);
            color: var(--success-color);
        }

        .flash-error {
            background-color: rgba(220, 53, 69, 0.1);
            border-left: 4px solid var(--danger-color);
            color: var(--danger-color);
        }

        .flash-warning {
            background-color: rgba(255, 193, 7, 0.1);
            border-left: 4px solid var(--warning-color);
            color: var(--warning-color);
        }

        .video-section {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
            background-color: #f1f1f1;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .video-feed {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            background-color: black;
        }

        .video-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .video-placeholder i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ccc;
        }

        .control-panel {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }

        .control-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .control-content {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .control-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .control-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .control-value {
            font-family: monospace;
            background-color: var(--light-color);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        .slider-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .slider {
            flex: 1;

            height: 6px;
            border-radius: 3px;
            background: #ddd;
            outline: none;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary-color);
            cursor: pointer;
            transition: var(--transition);
        }

        .slider::-webkit-slider-thumb:hover {
            transform: scale(1.1);
        }

        .slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary-color);
            cursor: pointer;
        }

        .number-input {
            width: 70px;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            text-align: center;
            font-family: monospace;
        }

        .reset-btn {
            margin-top: 1rem;
            width: 100%;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .loading-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(93, 63, 211, 0.2);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }




        .copyright {
            font-size: 0.85rem;
            opacity: 0.8;
        }


        .tooltip {
            position: relative;
            display: inline-block;
            cursor: help;
        }

        .tooltip .tooltip-text {
            visibility: hidden;
            width: 200px;
            background-color: var(--dark-color);
            color: #fff;
            text-align: center;
            border-radius: var(--border-radius);
            padding: 0.5rem;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.8rem;
            font-weight: normal;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }



            .page-title {
                font-size: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
            }
        }

        .scroll-box {
            height: 60%;
            border: 1px solid #ccc;
            padding: 10px;
            overflow-y: scroll;
            background-color: #f9f9f9;
        }
    </style>

    <header>


        <div class="container">
            <div class="row">
                <div class="col">
                </div>
                <div class="col">
                <h3>Virtual Fitting Room</h3>
                </div>
                <div class="col">
                <div class="user-controls mr-3">
                    <button class="btn btn-outline" id="helpBtn" style="font-size: 1rem">
                        <i class="fas fa-question-circle"></i> Help
                    </button>
                </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="app-container">
            <div class="scroll-box">
                <div class="left-panel">
                    <section class="upload-section">
                        <h2 class="section-title">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Garment
                        </h2>

                        <ul class="flash-messages" id="flashMessages"></ul>

                        <form class="upload-form" id="uploadForm" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="file">Select garment image:</label>
                                <div class="file-input-wrapper">
                                    <label for="file" class="file-input-label">
                                        <i class="fas fa-image"></i>
                                        <span id="file-label">Choose an image file</span>
                                    </label>
                                    <input type="file" name="file" id="file" accept="image/*" required>
                                </div>
                                <div id="file-name" class="file-name"></div>
                            </div>

                            <div class="form-group">
                                <label for="clothing_type">Garment type:</label>
                                <select name="clothing_type" id="clothing_type" class="form-control" required>
                                    <option value="">-- Select garment type --</option>
                                    <option value="shirt">Shirt/Top</option>
                                    <option value="pants">Pants</option>
                                    <option value="short_pants">Shorts</option>
                                    <option value="frock">Dress (Long)</option>
                                    <option value="short_frock">Dress (Short)</option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-success" id="submitBtn">
                                    <i class="fas fa-magic"></i> Start Try-On
                                </button>
                                <button type="button" class="btn btn-danger" id="endBtn" disabled>
                                    <i class="fas fa-stop"></i> End Session
                                </button>
                            </div>
                        </form>
                    </section>

                    <section class="control-panel">
                        <div class="control-header">
                            <h2 class="section-title">
                                <i class="fas fa-sliders-h"></i> Adjustment Controls
                            </h2>
                        </div>

                        <div class="control-content" id="controlContent">
                            <div class="control-group">
                                <label class="control-label" for="scaleWidth">
                                    <span>Width Scale</span>
                                    <span class="control-value" id="scaleWidthVal">1.0</span>
                                </label>
                                <div class="slider-container">
                                    <input type="range" min="0.5" max="4.0" step="0.01" value="1.0"
                                        class="slider" id="scaleWidth">
                                    <input type="number" min="0.5" max="4.0" step="0.01" value="1.0"
                                        class="number-input" id="scaleWidthInput">
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label" for="scaleHeight">
                                    <span>Height Scale</span>
                                    <span class="control-value" id="scaleHeightVal">1.0</span>
                                </label>
                                <div class="slider-container">
                                    <input type="range" min="0.5" max="4.0" step="0.01" value="1.0"
                                        class="slider" id="scaleHeight">
                                    <input type="number" min="0.5" max="4.0" step="0.01" value="1.0"
                                        class="number-input" id="scaleHeightInput">
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label" for="offsetX">
                                    <span>Horizontal Position</span>
                                    <span class="control-value" id="offsetXVal">0</span>
                                </label>
                                <div class="slider-container">
                                    <input type="range" min="-200" max="200" step="1" value="0"
                                        class="slider" id="offsetX">
                                    <input type="number" min="-200" max="200" step="1" value="0"
                                        class="number-input" id="offsetXInput">
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label" for="offsetY">
                                    <span>Vertical Position</span>
                                    <span class="control-value" id="offsetYVal">0</span>
                                </label>
                                <div class="slider-container">
                                    <input type="range" min="-200" max="200" step="1" value="0"
                                        class="slider" id="offsetY">
                                    <input type="number" min="-200" max="200" step="1" value="0"
                                        class="number-input" id="offsetYInput">
                                </div>
                            </div>

                            <button class="btn btn-outline reset-btn" id="resetBtn">
                                <i class="fas fa-undo"></i> Reset to Default
                            </button>
                        </div>
                    </section>
                </div>
            </div>
            <div class="right-panel">
                <section class="video-section">
                    <h2 class="section-title">
                        <i class="fas fa-video"></i> Live Preview
                    </h2>

                    <div class="video-container">
                        <img id="videoFeed" class="video-feed"
                            >
                        <div class="video-placeholder" id="videoPlaceholder">
                            <i class="fas fa-tshirt"></i>
                            <h3>No Active Session</h3>
                            <p>Upload a garment image and click "Start Try-On" to begin</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <h3>Processing your garment...</h3>
        <p>This may take a few moments</p>
    </div>

    <script>

        const sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);


        const FLASK_BACKEND = '{{ env("FLASK_BACKEND_URL", "http://localhost:5000") }}';


        const videoFeed = document.getElementById('videoFeed');
        const videoPlaceholder = document.getElementById('videoPlaceholder');
        const fileInput = document.getElementById('file');
        const fileLabel = document.getElementById('file-label');
        const fileName = document.getElementById('file-name');
        const uploadForm = document.getElementById('uploadForm');
        const submitBtn = document.getElementById('submitBtn');
        const endBtn = document.getElementById('endBtn');
        const resetBtn = document.getElementById('resetBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const flashMessages = document.getElementById('flashMessages');


        const controls = {
            scaleWidth: document.getElementById('scaleWidth'),
            scaleWidthInput: document.getElementById('scaleWidthInput'),
            scaleWidthVal: document.getElementById('scaleWidthVal'),
            scaleHeight: document.getElementById('scaleHeight'),
            scaleHeightInput: document.getElementById('scaleHeightInput'),
            scaleHeightVal: document.getElementById('scaleHeightVal'),
            offsetX: document.getElementById('offsetX'),
            offsetXInput: document.getElementById('offsetXInput'),
            offsetXVal: document.getElementById('offsetXVal'),
            offsetY: document.getElementById('offsetY'),
            offsetYInput: document.getElementById('offsetYInput'),
            offsetYVal: document.getElementById('offsetYVal')
        };


        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                fileLabel.textContent = file.name;
                fileName.textContent = `Size: ${formatFileSize(file.size)}`;
            }
        });


        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }


        function showFlash(message, type = 'success') {
            const flashEl = document.createElement('li');
            flashEl.className = `flash-message flash-${type}`;

            let iconClass;
            if (type === 'success') iconClass = 'fas fa-check-circle';
            else if (type === 'error') iconClass = 'fas fa-exclamation-circle';
            else iconClass = 'fas fa-info-circle';

            flashEl.innerHTML = `<i class="${iconClass}"></i> ${message}`;
            flashMessages.appendChild(flashEl);


            setTimeout(() => {
                flashEl.remove();
            }, 5000);
        }


        function showLoading(show) {
            loadingOverlay.style.display = show ? 'flex' : 'none';
        }


        function debounce(func, timeout = 200) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => { func.apply(this, args); }, timeout);
            };
        }


        const updateOverlayParams = debounce(async () => {
            try {
                const response = await fetch(`${FLASK_BACKEND}/update_overlay_params`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        session_id: sessionId,
                        scale_width: parseFloat(controls.scaleWidth.value),
                        scale_height: parseFloat(controls.scaleHeight.value),
                        offset_x: parseInt(controls.offsetX.value),
                        offset_y: parseInt(controls.offsetY.value)
                    })
                });

                if (!response.ok) {
                    const error = await response.json();
                    console.error('Update failed:', error);
                    showFlash('Failed to update parameters', 'error');
                }
            } catch (error) {
                console.error('Update error:', error);
                showFlash('Network error while updating', 'error');
            }
        });


        async function endSession() {
            try {
                const response = await fetch(`${FLASK_BACKEND}/end_session`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ session_id: sessionId })
                });

                if (response.ok) {
                    videoFeed.src = '';
                    videoPlaceholder.style.display = 'flex';
                    endBtn.disabled = true;
                    showFlash('Session ended', 'success');
                }
            } catch (error) {
                showFlash('Failed to end session', 'error');
                console.error('End session error:', error);
            }
        }


        uploadForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!fileInput.files.length) {
                showFlash('Please select an image file', 'error');
                return;
            }

            showLoading(true);

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('clothing_type', document.getElementById('clothing_type').value);
            formData.append('session_id', sessionId);

            try {
                const response = await fetch(`${FLASK_BACKEND}/upload`, {
                    method: 'POST',
                    body: formData
                });

                showLoading(false);

                if (response.ok) {
                    const result = await response.json();
                    showFlash('Garment uploaded successfully', 'success');


                    videoFeed.src = `${FLASK_BACKEND}/video_feed?session_id=${sessionId}`;
                    videoPlaceholder.style.display = 'none';
                    endBtn.disabled = false;
                } else {
                    const error = await response.json();
                    showFlash(error.error || 'Upload failed', 'error');
                }
            } catch (error) {
                showLoading(false);
                showFlash('Network error. Please try again.', 'error');
                console.error('Upload error:', error);
            }
        });


        function setupControlPair(slider, input, display) {

            slider.addEventListener('input', () => {
                input.value = slider.value;
                if (display) display.textContent = slider.value;
                updateOverlayParams();
            });


            input.addEventListener('change', () => {
                const value = clampValue(input.value, input.min, input.max);
                input.value = value;
                slider.value = value;
                if (display) display.textContent = value;
                updateOverlayParams();
            });
        }


        function clampValue(value, min, max) {
            const numValue = parseFloat(value);
            const numMin = parseFloat(min);
            const numMax = parseFloat(max);

            if (isNaN(numValue)) return numMin;
            return Math.min(numMax, Math.max(numMin, numValue));
        }


        function resetControls() {
            controls.scaleWidth.value = 1.0;
            controls.scaleWidthInput.value = 1.0;
            controls.scaleWidthVal.textContent = '1.0';

            controls.scaleHeight.value = 1.0;
            controls.scaleHeightInput.value = 1.0;
            controls.scaleHeightVal.textContent = '1.0';

            controls.offsetX.value = 0;
            controls.offsetXInput.value = 0;
            controls.offsetXVal.textContent = '0';

            controls.offsetY.value = 0;
            controls.offsetYInput.value = 0;
            controls.offsetYVal.textContent = '0';

            updateOverlayParams();
        }


        function initControls() {
            setupControlPair(controls.scaleWidth, controls.scaleWidthInput, controls.scaleWidthVal);
            setupControlPair(controls.scaleHeight, controls.scaleHeightInput, controls.scaleHeightVal);
            setupControlPair(controls.offsetX, controls.offsetXInput, controls.offsetXVal);
            setupControlPair(controls.offsetY, controls.offsetYInput, controls.offsetYVal);

            resetBtn.addEventListener('click', resetControls);
            endBtn.addEventListener('click', endSession);
        }


        document.getElementById('helpBtn').addEventListener('click', () => {
            alert("Virtual Try-On Instructions:\n\n1. Upload garment image\n2. Select clothing type\n3. Click 'Start Try-On'\n4. Adjust fit using controls\n5. Click 'End Session' when finished");
        });

      
        document.addEventListener('DOMContentLoaded', initControls);
    </script>



@endsection
