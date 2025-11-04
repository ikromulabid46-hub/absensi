@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center">
                    <a href="{{ route('karyawan') }}"
                        class="flex items-center text-gray-600 hover:text-primary transition-colors duration-200 mr-4">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                    <h1 class="text-xl font-semibold text-gray-800">Edit Data Karyawan</h1>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="p-2 text-gray-500 hover:text-primary relative transition-colors duration-300">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="notification-dot"></span>
                    </button>

                    <div class="relative">
                        <button class="flex items-center space-x-2 group">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80"
                                alt="Admin"
                                class="w-8 h-8 rounded-full border-2 border-white shadow-lg group-hover:border-primary transition-all duration-300">
                            <span
                                class="text-gray-700 font-medium group-hover:text-primary transition-colors duration-300">{{ Auth::guard('user')->user()->name }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Edit Data Karyawan</h1>
                            <p class="text-blue-100">Perbarui data karyawan yang sudah ada di sistem</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-user-edit text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <form id="editEmployeeForm" action="{{ route('karyawan.update', $karyawan->nik) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Kolom 1: Data Pribadi -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                                    <i class="fas fa-user-circle mr-2 text-primary"></i>Data Pribadi
                                </h3>

                                <!-- NIK -->
                                <div>
                                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-id-card mr-2 text-primary"></i>NIK
                                    </label>
                                    <input type="text" id="nik" name="nik"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 bg-gray-100"
                                        placeholder="Masukkan 5 digit NIK" maxlength="5" minlength="5"
                                        value="{{ old('nik', $karyawan->nik) }}" readonly>
                                    <div class="text-xs text-gray-500 mt-1">NIK tidak dapat diubah</div>
                                    <div id="nik_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>

                                <!-- Nama Lengkap -->
                                <div>
                                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user mr-2 text-primary"></i>Nama Lengkap
                                    </label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                        placeholder="Masukkan nama lengkap" maxlength="30"
                                        value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}">
                                    <div class="text-xs text-gray-500 mt-1">Maksimal 30 karakter, hanya huruf dan spasi
                                    </div>
                                    <div id="nama_lengkap_error" class="error-message hidden text-red-600 text-sm mt-1">
                                    </div>
                                </div>

                                <!-- No HP -->
                                <div>
                                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-phone mr-2 text-primary"></i>No HP
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <span class="text-gray-500">+62</span>
                                        </div>
                                        <input type="text" id="no_hp_input"
                                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                            placeholder="813 6595 5280"
                                            value="{{ old('no_hp', $karyawan->no_hp ? substr($karyawan->no_hp, 3) : '') }}">
                                        <!-- Hidden input untuk nilai sebenarnya -->
                                        <input type="hidden" id="no_hp" name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}">
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">Format: +62 xxx xxxx xxxx (maksimal 13 digit
                                        setelah +62)</div>
                                    <div id="no_hp_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>
                            </div>

                            <!-- Kolom 2: Data Pekerjaan & Keamanan -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                                    <i class="fas fa-briefcase mr-2 text-primary"></i>Data Pekerjaan & Keamanan
                                </h3>

                                <!-- Jabatan -->
                                <div>
                                    <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-briefcase mr-2 text-primary"></i>Jabatan
                                    </label>
                                    <select id="jabatan" name="jabatan"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                        <option value="">Pilih Jabatan</option>
                                        @foreach ($jabatanList as $jabatan)
                                            <option value="{{ $jabatan }}" {{ old('jabatan', $karyawan->jabatan) == $jabatan ? 'selected' : '' }}>
                                                {{ $jabatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="jabatan_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>

                                <!-- Departemen -->
                                <div>
                                    <label for="kode_dept" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-building mr-2 text-primary"></i>Departemen
                                    </label>
                                    <select id="kode_dept" name="kode_dept"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                        <option value="">Pilih Departemen</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->kode_dept }}" {{ old('kode_dept', $karyawan->kode_dept) == $dept->kode_dept ? 'selected' : '' }}>
                                                {{ $dept->nama_dept }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="kode_dept_error" class="error-message hidden text-red-600 text-sm mt-1">
                                    </div>
                                </div>

                                <!-- Password -->
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-lock mr-2 text-primary"></i>Password
                                    </label>
                                    <input type="password" id="password" name="password"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                        placeholder="Kosongkan jika tidak ingin mengubah password" minlength="6">
                                    <div class="text-xs text-gray-500 mt-1">Minimal 6 karakter (kosongkan jika tidak diubah)</div>
                                    <div id="password_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>

                                <!-- Password Confirmation -->
                                <div>
                                    <label for="password_confirmation"
                                        class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-lock mr-2 text-primary"></i>Konfirmasi Password
                                    </label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                        placeholder="Konfirmasi password" minlength="6">
                                    <div id="password_confirmation_error"
                                        class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Foto Section -->
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                                <i class="fas fa-camera mr-2 text-primary"></i>Upload Foto
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="col-span-1">
                                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-camera mr-2 text-primary"></i>Foto (Opsional)
                                    </label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary transition-all duration-200 cursor-pointer"
                                        onclick="document.getElementById('foto').click()">
                                        <input type="file" id="foto" name="foto"
                                            accept="image/jpeg,image/png,image/jpg" class="hidden"
                                            onchange="previewImage(this)">
                                        <div id="uploadArea" class="{{ $karyawan->foto ? 'hidden' : '' }}">
                                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                            <p class="text-sm text-gray-600 font-medium">Klik untuk upload foto</p>
                                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max 2MB)</p>
                                        </div>
                                        <div id="imagePreview" class="{{ $karyawan->foto ? '' : 'hidden' }} mt-4">
                                            <img id="preview"
                                                class="w-24 h-24 rounded-full mx-auto object-cover border-2 border-white shadow-lg"
                                                src="{{ $karyawan->foto ? asset('uploads/karyawan/' . $karyawan->foto) : '' }}">
                                            <button type="button" onclick="removeImage()"
                                                class="mt-2 text-red-600 text-sm hover:text-red-800 transition-colors">
                                                <i class="fas fa-trash mr-1"></i>Hapus Foto
                                            </button>
                                        </div>
                                    </div>
                                    <div id="foto_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Required Fields Note -->
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <p class="text-sm text-blue-700 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Field dengan tanda <span class="text-red-500 ml-1">*</span> wajib diisi
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('karyawan') }}"
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali ke Daftar
                            </a>
                            <div class="flex space-x-3">
                                <button type="button" onclick="resetForm()"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-redo mr-2"></i>Reset
                                </button>
                                <button type="submit"
                                    class="px-8 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center shadow-lg shadow-blue-200">
                                    <i class="fas fa-save mr-2"></i>
                                    <span>Update Data Karyawan</span>
                                    <div id="loadingSpinner" class="ml-2 hidden">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Modal -->
            @if (session('success'))
                <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-6 max-w-md mx-4 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Sukses!</h3>
                        <p class="text-gray-600 mb-6">{{ session('success') }}</p>
                        <div class="flex space-x-3">
                            <a href="{{ route('karyawan.edit', $karyawan->nik) }}"
                                class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                Edit Lagi
                            </a>
                            <a href="{{ route('karyawan') }}"
                                class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Lihat Daftar
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </main>
    </div>

    <style>
        .required::after {
            content: " *";
            color: #ef4444;
        }

        .border-dashed:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }

        input:focus,
        select:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Style untuk error */
        .border-red-500 {
            border-color: #ef4444 !important;
        }

        .error-message {
            display: block;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tampilkan error dari server jika ada
            displayServerErrors();

            // Validasi real-time untuk Nama Lengkap (hanya huruf dan spasi)
            const namaInput = document.getElementById('nama_lengkap');
            if (namaInput) {
                namaInput.addEventListener('input', function(e) {
                    // Hanya huruf dan spasi
                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                    if (this.value.length > 30) {
                        this.value = this.value.substring(0, 30);
                    }
                    validateField('nama_lengkap');
                });

                namaInput.addEventListener('blur', function() {
                    validateField('nama_lengkap');
                });
            }

            // Validasi real-time untuk No HP
            const noHpInput = document.getElementById('no_hp_input');
            if (noHpInput) {
                noHpInput.addEventListener('input', function(e) {
                    // Hanya angka dan batasi maksimal 13 digit
                    let value = this.value.replace(/[^0-9]/g, '');
                    if (value.length > 13) {
                        value = value.substring(0, 13);
                    }

                    // Format dengan spasi
                    formatPhoneNumber(this, value);
                    validateField('no_hp');
                });

                noHpInput.addEventListener('blur', function() {
                    validateField('no_hp');
                });

                // Format saat halaman dimuat jika ada value
                if (noHpInput.value) {
                    let value = noHpInput.value.replace(/[^0-9]/g, '');
                    formatPhoneNumber(noHpInput, value);
                }
            }

            // Validasi untuk select fields
            const jabatanSelect = document.getElementById('jabatan');
            if (jabatanSelect) {
                jabatanSelect.addEventListener('change', function() {
                    validateField('jabatan');
                });
            }

            const deptSelect = document.getElementById('kode_dept');
            if (deptSelect) {
                deptSelect.addEventListener('change', function() {
                    validateField('kode_dept');
                });
            }

            // Validasi untuk password fields
            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    validateField('password');
                    validatePasswordConfirmation();
                });

                passwordInput.addEventListener('blur', function() {
                    validateField('password');
                    validatePasswordConfirmation();
                });
            }

            const passwordConfirmInput = document.getElementById('password_confirmation');
            if (passwordConfirmInput) {
                passwordConfirmInput.addEventListener('input', function() {
                    validatePasswordConfirmation();
                });

                passwordConfirmInput.addEventListener('blur', function() {
                    validatePasswordConfirmation();
                });
            }

            // Form submission dengan validasi custom
            const form = document.getElementById('editEmployeeForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); // Selalu prevent default dulu

                    // Validasi semua field sebelum submit
                    const isValid = validateAllFields();
                    
                    if (isValid) {
                        // Format no_hp sebelum submit
                        const noHpInput = document.getElementById('no_hp_input');
                        const noHpHidden = document.getElementById('no_hp');
                        if (noHpInput.value) {
                            // Hapus spasi dan tambahkan +62
                            let phoneNumber = noHpInput.value.replace(/\s/g, '');
                            noHpHidden.value = '+62' + phoneNumber;
                        }

                        const submitButton = this.querySelector('button[type="submit"]');
                        const loadingSpinner = document.getElementById('loadingSpinner');

                        submitButton.disabled = true;
                        loadingSpinner.classList.remove('hidden');

                        // Submit form secara manual
                        this.submit();
                    }
                });
            }

            // Auto-close success modal
            const successModal = document.getElementById('successModal');
            if (successModal) {
                setTimeout(() => {
                    successModal.remove();
                }, 5000);
            }
        });

        function validateAllFields() {
            let isValid = true;

            // Validasi Nama Lengkap
            if (!validateField('nama_lengkap')) {
                isValid = false;
            }

            // Validasi No HP
            if (!validateField('no_hp')) {
                isValid = false;
            }

            // Validasi Jabatan
            if (!validateField('jabatan')) {
                isValid = false;
            }

            // Validasi Departemen
            if (!validateField('kode_dept')) {
                isValid = false;
            }

            // Validasi Password (jika diisi)
            const password = document.getElementById('password').value;
            if (password && !validateField('password')) {
                isValid = false;
            }

            // Validasi Konfirmasi Password (jika password diisi)
            if (password && !validatePasswordConfirmation()) {
                isValid = false;
            }

            return isValid;
        }

        function validateField(field) {
            const input = document.getElementById(field);
            let value = input.value.trim();
            let isValid = true;
            let message = '';

            switch (field) {
                case 'nama_lengkap':
                    if (value === '') {
                        message = 'Nama lengkap wajib diisi';
                        isValid = false;
                    } else if (value.length > 30) {
                        message = 'Nama lengkap maksimal 30 karakter';
                        isValid = false;
                    } else if (!/^[a-zA-Z\s]+$/.test(value)) {
                        message = 'Nama lengkap hanya boleh berisi huruf dan spasi';
                        isValid = false;
                    }
                    break;

                case 'no_hp':
                    const noHpValue = document.getElementById('no_hp_input').value.replace(/\s/g, '');
                    if (noHpValue === '') {
                        message = 'No HP wajib diisi';
                        isValid = false;
                    } else if (noHpValue.length < 9 || noHpValue.length > 13) {
                        message = 'No HP harus 9-13 digit setelah +62';
                        isValid = false;
                    } else if (!/^\d{9,13}$/.test(noHpValue)) {
                        message = 'No HP harus berupa angka';
                        isValid = false;
                    }
                    break;

                case 'jabatan':
                    if (value === '') {
                        message = 'Jabatan wajib dipilih';
                        isValid = false;
                    }
                    break;

                case 'kode_dept':
                    if (value === '') {
                        message = 'Departemen wajib dipilih';
                        isValid = false;
                    }
                    break;

                case 'password':
                    // Password hanya divalidasi jika diisi (tidak wajib diisi)
                    if (value !== '' && value.length < 6) {
                        message = 'Password minimal 6 karakter';
                        isValid = false;
                    }
                    break;
            }

            if (!isValid) {
                showError(field, message);
            } else {
                clearError(field);
            }

            return isValid;
        }

        function validatePasswordConfirmation() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            let isValid = true;
            let message = '';

            // Jika password diisi, maka konfirmasi password wajib diisi dan harus sama
            if (password !== '') {
                if (passwordConfirmation === '') {
                    message = 'Konfirmasi password wajib diisi';
                    isValid = false;
                } else if (password !== passwordConfirmation) {
                    message = 'Konfirmasi password tidak sesuai';
                    isValid = false;
                }
            }

            if (!isValid) {
                showError('password_confirmation', message);
            } else {
                clearError('password_confirmation');
            }

            return isValid;
        }

        function displayServerErrors() {
            // Dapatkan semua error dari Laravel
            const errors = @json($errors->getMessages());

            // Tampilkan error untuk setiap field
            for (const [field, messages] of Object.entries(errors)) {
                if (messages.length > 0) {
                    showError(field, messages[0]);
                }
            }
        }

        function showError(field, message) {
            // Tambahkan border merah ke input
            const input = document.getElementById(field);
            if (input) {
                input.classList.add('border-red-500');
                input.classList.remove('border-gray-300');
            }

            // Tampilkan pesan error
            const errorElement = document.getElementById(field + '_error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
        }

        function clearError(field) {
            // Hapus border merah dari input
            const input = document.getElementById(field);
            if (input) {
                input.classList.remove('border-red-500');
                input.classList.add('border-gray-300');
            }

            // Sembunyikan pesan error
            const errorElement = document.getElementById(field + '_error');
            if (errorElement) {
                errorElement.textContent = '';
                errorElement.classList.add('hidden');
            }
        }

        function formatPhoneNumber(input, value) {
            let formatted = '';

            if (value.length > 0) {
                formatted = value.substring(0, 3);
            }
            if (value.length > 3) {
                formatted += ' ' + value.substring(3, 7);
            }
            if (value.length > 7) {
                formatted += ' ' + value.substring(7, 11);
            }
            if (value.length > 11) {
                formatted += ' ' + value.substring(11, 13);
            }

            input.value = formatted;
        }

        function previewImage(input) {
            const uploadArea = document.getElementById('uploadArea');
            const imagePreview = document.getElementById('imagePreview');
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    uploadArea.classList.add('hidden');
                    imagePreview.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            const fileInput = document.getElementById('foto');
            const uploadArea = document.getElementById('uploadArea');
            const imagePreview = document.getElementById('imagePreview');

            fileInput.value = '';
            uploadArea.classList.remove('hidden');
            imagePreview.classList.add('hidden');
        }

        function resetForm() {
            // Reset form ke nilai semula (data dari database)
            document.getElementById('nama_lengkap').value = '{{ $karyawan->nama_lengkap }}';
            document.getElementById('no_hp_input').value = '{{ $karyawan->no_hp ? substr($karyawan->no_hp, 3) : '' }}';
            document.getElementById('jabatan').value = '{{ $karyawan->jabatan }}';
            document.getElementById('kode_dept').value = '{{ $karyawan->kode_dept }}';
            document.getElementById('password').value = '';
            document.getElementById('password_confirmation').value = '';

            // Reset foto ke foto lama
            const uploadArea = document.getElementById('uploadArea');
            const imagePreview = document.getElementById('imagePreview');
            const preview = document.getElementById('preview');

            @if($karyawan->foto)
                uploadArea.classList.add('hidden');
                imagePreview.classList.remove('hidden');
                preview.src = '{{ asset('uploads/karyawan/' . $karyawan->foto) }}';
            @else
                uploadArea.classList.remove('hidden');
                imagePreview.classList.add('hidden');
            @endif

            // Clear semua error
            const fields = ['nama_lengkap', 'no_hp', 'jabatan', 'kode_dept', 'password', 'password_confirmation'];
            fields.forEach(field => clearError(field));
        }
    </script>
@endsection