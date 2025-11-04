@extends('layouts.presensi')

@section('header') 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/css/materialize.min.css">
<style>
    .datepicker-modal{
        max-height: 430px !important;
    }

    .datepicker-date-display{
        background-color: #0f3a7e !important;
    }
</style>
    <div class="appHeader bg-primary text-light">
        <div class="left">
            <a href="javascript:;" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">Form Izin</div>
        <div class="right"></div>
    </div>
@endsection

@section('content')
<div class="row" style="margin-top: 70px">
    <div class="col">
        <form method="POST" action="{{ route('simpanizin') }}" id="Frmizin">
            @csrf
            <div class="form-group">
                <input type="text" name="tgl_izin" id="tgl_izin" class="form-control datepicker" placeholder="Tanggal">
            </div>
            <div class="form-group">
                <select name="status" id="status" class="form-control">
                    <option value="">--Pilih Status--</option>
                    <option value="i">Izin</option>
                    <option value="s">Sakit</option>
                </select>
            </div>
            <div class="form-group">
                <textarea name="keterangan" id="keterangan" cols="30" rows="5" class="form-control" placeholder="Keterangan"></textarea>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary w-100">Kirim</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(document).ready(function() {
        // Hitung tanggal minimum (hari ini)
        const today = new Date();
        
        // Format tanggal untuk datepicker
        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };
        
        // Inisialisasi datepicker dengan konfigurasi
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoClose: true,
            minDate: today, // Hanya boleh memilih hari ini dan seterusnya
            container: 'body',
            showClearBtn: false,
            i18n: {
                cancel: 'Batal',
                clear: 'Bersihkan',
                done: 'Pilih',
                months: [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ],
                monthsShort: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
                ],
                weekdays: [
                    'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
                ],
                weekdaysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                weekdaysAbbrev: ['M', 'S', 'S', 'R', 'K', 'J', 'S']
            }
        });

        // Deteksi device
        function isMobileDevice() {
            return /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
        }

        // Validasi form
        $("#Frmizin").submit(function(e) {
            e.preventDefault();
            
            var tgl_izin = $("#tgl_izin").val();
            var status = $("#status").val();
            var keterangan = $("#keterangan").val();
            
            // Reset error message
            $("#error-message").hide().empty();
            
            // Validasi tanggal
            if(tgl_izin == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Tanggal tidak boleh kosong!',
                    confirmButtonColor: '#2196f3'
                });
                return false;
            } else {
                // Validasi range tanggal - hanya boleh hari ini atau masa depan
                const selectedDate = new Date(tgl_izin);
                const today = new Date();
                today.setHours(0, 0, 0, 0); // Set ke awal hari untuk perbandingan yang akurat
                
                if (selectedDate < today) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Tidak dapat mengajukan izin untuk tanggal yang sudah lewat!',
                        confirmButtonColor: '#2196f3'
                    });
                    return false;
                }
            }
            
            if(status == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Status tidak boleh kosong!',
                    confirmButtonColor: '#2196f3'
                });
                return false;
            } 
            
            if(keterangan == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Keterangan tidak boleh kosong!',
                    confirmButtonColor: '#2196f3'
                });
                return false;
            }
            
            // Selalu gunakan AJAX untuk semua device
            var formData = new FormData(this);
            var button = $(this).find('button[type="submit"]');
            
            // Tampilkan loading
            button.prop('disabled', true).html('Loading...');
            
            fetch($(this).attr('action'), {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(response => {
                // Periksa status response
                if (!response.ok) {
                    // Jika status bukan 2xx, lempar error dengan informasi response
                    return response.json().then(errorData => {
                        throw new Error(JSON.stringify({
                            status: response.status,
                            data: errorData
                        }));
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#2196f3'
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else if (data.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message,
                        confirmButtonColor: '#2196f3'
                    });
                } else {
                    // Fallback untuk response tidak terduga
                    this.submit();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                try {
                    // Coba parsing error message sebagai JSON
                    const errorObj = JSON.parse(error.message);
                    if (errorObj.data && errorObj.data.message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: errorObj.data.message,
                            confirmButtonColor: '#2196f3'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan. Silakan coba lagi.',
                            confirmButtonColor: '#2196f3'
                        });
                    }
                } catch (e) {
                    // Jika tidak bisa di-parse, tampilkan pesan umum
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi kesalahan. Silakan coba lagi.',
                        confirmButtonColor: '#2196f3'
                    });
                }
            })
            .finally(() => {
                // Kembalikan state button
                button.prop('disabled', false).html('Kirim');
            });
            
            return false;
        });

        // Set default date to today
        $('#tgl_izin').val(formatDate(today));
    });
</script>
@endpush