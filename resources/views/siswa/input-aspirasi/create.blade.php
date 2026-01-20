@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Tambah Input Aspirasi - Pengaduan Sarana & Prasarana</h4>
        </div>
        <form action="{{ route('siswa.input-aspirasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="form-group row">
                    <label for="kategoris_id" class="col-sm-3 col-form-label">Kategori</label>
                    <div class="col-sm-9">
                        <select class="form-control @error('kategoris_id') is-invalid @enderror" id="kategoris_id"
                            name="kategoris_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategoris_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->keterangan }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategoris_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="lokasi" class="col-sm-3 col-form-label">Lokasi</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi"
                            name="lokasi" placeholder="Contoh: Ruang Kelas X-1, Toilet Lantai 2"
                            value="{{ old('lokasi') }}" maxlength="50" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tanggal</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" value="{{ now()->format('d M Y') }}" readonly>
                        <small class="form-text text-muted">Tanggal otomatis: hari ini</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="kamera" class="col-sm-3 col-form-label">Foto Bukti</label>
                    <div class="col-sm-9">
                        <!-- Camera Controls -->
                        <div class="mb-3">
                            <button type="button" class="btn btn-info btn-sm" id="switchCamera">
                                <i class="fas fa-sync-alt"></i> Ganti Kamera
                            </button>
                            <button type="button" class="btn btn-success btn-sm" id="startCamera">
                                <i class="fas fa-camera"></i> Buka Kamera
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" id="stopCamera" style="display:none;">
                                <i class="fas fa-stop"></i> Tutup Kamera
                            </button>
                        </div>

                        <!-- Camera Preview -->
                        <div id="cameraContainer" style="display:none;">
                            <video id="video" width="100%" height="auto" autoplay playsinline
                                style="border: 2px solid #ddd; border-radius: 5px;"></video>
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-primary" id="captureBtn">
                                    <i class="fas fa-camera"></i> Ambil Foto
                                </button>
                            </div>
                        </div>

                        <!-- Captured Photo Preview -->
                        <div id="photoPreview" style="display:none;">
                            <img id="capturedImage" src="" alt="Captured"
                                style="max-width: 100%; border: 2px solid #ddd; border-radius: 5px;">
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-warning btn-sm" id="retakeBtn">
                                    <i class="fas fa-redo"></i> Ambil Ulang
                                </button>
                            </div>
                        </div>

                        <!-- Hidden input for base64 image data -->
                        <input type="hidden" name="kamera" id="kamera" required>

                        @error('kamera')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Foto bukti pengaduan sarana/prasarana wajib diisi</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="keterangan" class="col-sm-3 col-form-label">Keterangan</label>
                    <div class="col-sm-9">
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                            placeholder="Jelaskan kondisi atau masalah yang ditemukan..." rows="4" maxlength="255" required>{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Maksimal 255 karakter</small>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Simpan Aspirasi
                </button>
                <a href="{{ route('siswa.input-aspirasi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>

    <style>
        #video {
            max-height: 400px;
            object-fit: cover;
        }

        #capturedImage {
            max-height: 400px;
        }
    </style>

    <script>
        let stream = null;
        let currentFacingMode = 'environment'; // Default to back camera
        const video = document.getElementById('video');
        const captureBtn = document.getElementById('captureBtn');
        const retakeBtn = document.getElementById('retakeBtn');
        const startCameraBtn = document.getElementById('startCamera');
        const stopCameraBtn = document.getElementById('stopCamera');
        const switchCameraBtn = document.getElementById('switchCamera');
        const cameraContainer = document.getElementById('cameraContainer');
        const photoPreview = document.getElementById('photoPreview');
        const capturedImage = document.getElementById('capturedImage');
        const kameraInput = document.getElementById('kamera');
        const submitBtn = document.getElementById('submitBtn');

        // Start Camera
        async function startCamera() {
            try {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }

                const constraints = {
                    video: {
                        facingMode: currentFacingMode,
                        width: {
                            ideal: 1280
                        },
                        height: {
                            ideal: 720
                        }
                    }
                };

                stream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = stream;
                cameraContainer.style.display = 'block';
                photoPreview.style.display = 'none';
                startCameraBtn.style.display = 'none';
                stopCameraBtn.style.display = 'inline-block';
            } catch (err) {
                alert('Error accessing camera: ' + err.message);
                console.error(err);
            }
        }

        // Stop Camera
        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            cameraContainer.style.display = 'none';
            startCameraBtn.style.display = 'inline-block';
            stopCameraBtn.style.display = 'none';
        }

        // Switch Camera (Front/Back)
        switchCameraBtn.addEventListener('click', () => {
            currentFacingMode = currentFacingMode === 'environment' ? 'user' : 'environment';
            if (stream) {
                startCamera();
            }
        });

        // Start Camera Button
        startCameraBtn.addEventListener('click', startCamera);

        // Stop Camera Button
        stopCameraBtn.addEventListener('click', stopCamera);

        // Capture Photo
        captureBtn.addEventListener('click', () => {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Convert to base64
            const imageData = canvas.toDataURL('image/jpeg', 0.8);
            capturedImage.src = imageData;
            kameraInput.value = imageData;

            // Show preview, hide camera
            cameraContainer.style.display = 'none';
            photoPreview.style.display = 'block';
            stopCamera();
        });

        // Retake Photo
        retakeBtn.addEventListener('click', () => {
            photoPreview.style.display = 'none';
            kameraInput.value = '';
            startCamera();
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', (e) => {
            if (!kameraInput.value) {
                e.preventDefault();
                alert('Silakan ambil foto terlebih dahulu!');
                return false;
            }
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            stopCamera();
        });
    </script>
@endsection
