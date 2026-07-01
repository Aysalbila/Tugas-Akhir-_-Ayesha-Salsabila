$(document).ready(function() {
    function loadHistory() {
        let bulan = $("#bulan").val();
        let tahun = $("#tahun").val();
        
        if(!bulan || !tahun) return; // Prevent searching if one is empty

        $.ajax({
            type: "POST",
            url: window.izinConfig.searchRoute,
            data: {
                _token: window.izinConfig.csrfToken,
                bulan: bulan,
                tahun: tahun
            },
            cache: false,
            success: function(res) {
                $("#searchPresensi").html(res);
            }
        });
    }

    let tsBulan = new TomSelect("#bulan", {
        create: false,
        controlInput: null,
        valueField: 'value',
        labelField: 'text',
        searchField: 'text'
    });
    let tsTahun = new TomSelect("#tahun", {
        create: false,
        controlInput: null
    });

    const allMonths = [
        {value: '1', text: 'Januari'}, {value: '2', text: 'Februari'}, {value: '3', text: 'Maret'},
        {value: '4', text: 'April'}, {value: '5', text: 'Mei'}, {value: '6', text: 'Juni'},
        {value: '7', text: 'Juli'}, {value: '8', text: 'Agustus'}, {value: '9', text: 'September'},
        {value: '10', text: 'Oktober'}, {value: '11', text: 'November'}, {value: '12', text: 'Desember'}
    ];

    function limitMonths() {
        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth() + 1;
        let selectedYear = parseInt(tsTahun.getValue());
        let selectedMonth = parseInt(tsBulan.getValue());
        
        let maxMonth = (selectedYear === currentYear) ? currentMonth : 12;
        
        // Determine the new valid month carefully
        let newValidMonth = selectedMonth;
        if (!selectedMonth || selectedMonth > maxMonth) {
            newValidMonth = currentMonth;
        }

        // Update TomSelect Options natively
        tsBulan.clearOptions();
        allMonths.forEach(function(m) {
            if (parseInt(m.value) <= maxMonth) {
                tsBulan.addOption(m);
            }
        });
        
        tsBulan.setValue(newValidMonth.toString(), true);
        tsBulan.refreshOptions(false);
    }

    tsTahun.on('change', function() {
        limitMonths();
        loadHistory();
    });
    tsBulan.on('change', loadHistory);
    
    // Run on load
    limitMonths();

    // Initialize Flatpickr for Tanggal Pengajuan
    flatpickr("#tanggal_pengajuan", {
        locale: "id",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "j F Y",
        minDate: "today", // optional: prevents backdating too far
        static: true
    });

    flatpickr("#tanggal_selesai", {
        locale: "id",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "j F Y",
        minDate: "today",
        static: true
    });

    $("#status_pengajuan").on('change', function() {
        if ($(this).val() == 'C') {
            $('#jenis_cuti_container').slideDown(200);
            $('#jenis_cuti').prop('required', true);
        } else {
            $('#jenis_cuti_container').slideUp(200);
            $('#jenis_cuti').prop('required', false);
            $('#jenis_cuti').val('');
        }
    });
    
    // Trigger pada awal pemuatan jika old() status adalah C
    if ($("#status_pengajuan").val() == 'C') {
        $("#status_pengajuan").trigger("change");
    }
    
    if(window.izinConfig.sessionSuccess) {
        Swal.fire({icon: 'success', title: 'Berhasil', text: window.izinConfig.sessionSuccess, confirmButtonColor: '#2563eb'});
    }

    if(window.izinConfig.sessionError) {
        Swal.fire({icon: 'error', title: 'Gagal', text: window.izinConfig.sessionError, confirmButtonColor: '#ef4444'});
    }

    if(window.izinConfig.sisaCuti <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Sisa kuota cuti tahunan Anda sudah habis!',
            confirmButtonColor: '#f59e0b'
        });
    }
});
