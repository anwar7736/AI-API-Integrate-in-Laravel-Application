<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AI Age Gender Calculator</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>
    <div class="container mt-5">
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <video id="video" width="640" height="480" autoplay></video>
                    <canvas id="canvas" style="display:none;"></canvas>
                    <div id="result" class="text-left"></div>
                </div>
                <div class="col-md-12 mt-3" align="left">
                    <button id="captureBtn" class="btn btn-danger">Capture</button>
                </div>
        </section>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(async function() {

            const video = document.getElementById('video');

            // start webcam
            navigator.mediaDevices.getUserMedia({
                    video: true
                })
                .then(stream => video.srcObject = stream);

            // load models
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri('/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                faceapi.nets.ageGenderNet.loadFromUri('/models')
            ]);

            $('#captureBtn').click(async function() {

                const $btn = $(this);
                $btn.prop('disabled', true).text('Detecting...');

                const detection = await faceapi
                    .detectSingleFace(video)
                    .withFaceLandmarks()
                    .withAgeAndGender();

                if (!detection) {
                    alert('No face detected');
                    $btn.prop('disabled', false).text('Capture');
                    return;
                }

                const age = Math.round(detection.age);
                const gender = detection.gender;
                const confidence = (detection.genderProbability * 100).toFixed(1);

                $('#result').html(`
                    Age: ${age} <br>
                    Gender: ${gender} <br>
                    Confidence: ${confidence}%
                `);

                $btn.prop('disabled', false).text('Capture');

            });
        });
    </script>

</body>

</html>
