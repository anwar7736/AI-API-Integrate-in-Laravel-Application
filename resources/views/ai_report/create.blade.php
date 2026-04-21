<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AI Report Generator</title>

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

                    <form id="sqlForm" method="POST" action="{{ route('ai-report-generate.execute') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Your Query</label>
                            <textarea name="query" id="query" class="form-control w-50" rows="3" required
                                placeholder="Write your query here..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <span class="btn-text">Run Query »</span>
                            <span class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="voiceBtn">
                            <span class="btn-text">🎤 Start</span>
                            <span class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                        </button>
                        <button type="reset" class="btn btn-outline-success" id="resetBtn">
                            <span class="btn-text">🧹 Clear</span>
                        </button>

                    </form>

                </div>
            </div>
        </section>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $("#sqlForm").submit(function(e) {
            e.preventDefault();

            const $form = $(this);
            const $btn = $("#submitBtn");
            const $spinner = $btn.find(".spinner-border");
            const $text = $btn.find(".btn-text");

            const data = new FormData(this);

            if ($.trim(data.get('query')) !== '') {

                // =====================
                // BUTTON LOADING STATE
                // =====================
                $btn.prop('disabled', true);
                $spinner.removeClass('d-none');

                $.ajax({
                    method: $form.attr('method'),
                    url: $form.attr('action'),
                    data: data,
                    cache: false,
                    processData: false,
                    contentType: false,

                    success: function(res) {

                        // reset button
                        $btn.prop('disabled', false);
                        $spinner.addClass('d-none');

                        if (res.success) {

                            if (res.download) {
                                const binary = atob(res.download.replace(/\s/g, ''));
                                const len = binary.length;
                                const bytes = new Uint8Array(len);

                                for (let i = 0; i < len; i++) {
                                    bytes[i] = binary.charCodeAt(i);
                                }

                                const blob = new Blob([bytes], {
                                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                });

                                const link = document.createElement('a');
                                link.href = URL.createObjectURL(blob);
                                link.download = res.filename;

                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);
                            }

                            $form[0].reset();
                            toastr.success(res.message);

                        } else {
                            toastr.error(res.message);
                        }
                    },

                    error: function() {

                        // reset button on error too
                        $btn.prop('disabled', false);
                        $spinner.addClass('d-none');

                        toastr.error("Something went wrong!");
                    }
                });
            }
        });

        //Voice recognition
        const SpeechRecognition =
            window.SpeechRecognition || window.webkitSpeechRecognition;

        const recognition = new SpeechRecognition();

        recognition.lang = "en-US"; // bn-BD for Bangla
        recognition.continuous = false;
        recognition.interimResults = false;

        $("#voiceBtn").click(function() {
            recognition.start();
        });

        recognition.onresult = function(event) {
            let transcript = event.results[0][0].transcript;
            if (transcript.trim().length > 0) {
                $("#query").val(transcript);
                // $("#sqlForm").submit();
            }
        };

        recognition.onerror = function(e) {
            console.log(e);
        };
    </script>

</body>

</html>
