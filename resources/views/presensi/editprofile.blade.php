@extends('layouts.presensi')

@section('header') 
    <div class="appHeader bg-primary text-light">
        <div class="left">
            <a href="javascript:;" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">Edit Profile</div>
        <div class="right"></div>
    </div>
@endsection

@section('content')
<div class="row" style="margin-top: 4rem">
    <div class="col">
        <div id="successAlert" class="alert alert-success" style="display: none;"></div>
        <div id="errorAlert" class="alert alert-danger" style="display: none;"></div>
        
        @if(Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if(Session::has('error'))
            <div class="alert alert-danger">
                {{ Session::get('error') }}
            </div>
        @endif
    </div>
</div>

<form id="profileForm" enctype="multipart/form-data">
    @csrf

    <div class="col">
        <div class="form-group boxed">
            <div class="input-wrapper">
                <input type="text" class="form-control" value="{{ $karyawan->nama_lengkap }}" name="nama_lengkap" placeholder="Nama Lengkap" autocomplete="off" required>
            </div>
        </div>
        <div class="form-group boxed">
            <div class="input-wrapper">
                <input type="text" class="form-control" value="{{ $karyawan->no_hp }}" name="no_hp" placeholder="No. HP" autocomplete="off" required>
            </div>
        </div>
        <div class="form-group boxed">
            <div class="input-wrapper">
                <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="off">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
            </div>
        </div>
        <div class="custom-file-upload" id="fileUpload1">
            <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg">
            <label for="fileuploadInput">
                <span>
                    <strong>
                        <ion-icon name="cloud-upload-outline" role="img" class="md hydrated" aria-label="cloud upload outline"></ion-icon>
                        <i>Tap to Upload</i>
                    </strong>
                </span>
            </label>
        </div>
        <div class="form-group boxed">
            <div class="input-wrapper">
                <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                    <ion-icon name="refresh-outline"></ion-icon>
                    Update
                </button>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');
    const successAlert = document.getElementById('successAlert');
    const errorAlert = document.getElementById('errorAlert');
    const fileInput = document.getElementById('fileuploadInput');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Sembunyikan alert sebelumnya
        successAlert.style.display = 'none';
        errorAlert.style.display = 'none';
        
        // Tampilkan loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Loading...';
        
        // Kirim data via AJAX
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('nama_lengkap', form.querySelector('[name="nama_lengkap"]').value);
        formData.append('no_hp', form.querySelector('[name="no_hp"]').value);
        
        const password = form.querySelector('[name="password"]').value;
        if (password) {
            formData.append('password', password);
        }
        
        // Tambahkan file jika ada
        if (fileInput.files.length > 0) {
            formData.append('foto', fileInput.files[0]);
        }
        
        fetch('{{ route('updateprofile', ['nik' => $karyawan->nik]) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
                // Jangan set Content-Type karena FormData akan mengatur sendiri
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                successAlert.textContent = data.message;
                successAlert.style.display = 'block';
                
                // Redirect setelah 2 detik
                setTimeout(() => {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.reload();
                    }
                }, 2000);
            } else {
                errorAlert.textContent = data.message;
                errorAlert.style.display = 'block';
            }
        })
        .catch(error => {
            errorAlert.textContent = 'Terjadi kesalahan saat mengupdate profile';
            errorAlert.style.display = 'block';
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Update';
        });
    });
});
</script>
@endsection