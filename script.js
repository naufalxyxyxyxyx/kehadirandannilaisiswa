// Validasi form presensi
function validasiPresensi() {
    let tanggal = document.forms["formPresensi"]["tanggal"].value;

    if (tanggal == "") {
        alert("Tanggal harus diisi!");
        return false;
    }

    return true;
}

// Notifikasi berhasil
function sukses() {
    alert("Data berhasil disimpan!");
}

// Konfirmasi hapus
function hapus() {
    return confirm("Yakin ingin menghapus data?");
}

window.onload = function () {

    function hitungAbsensi() {

        let hadir = document.querySelectorAll('input[value="Hadir"]:checked').length;
        let izin = document.querySelectorAll('input[value="Izin"]:checked').length;
        let sakit = document.querySelectorAll('input[value="Sakit"]:checked').length;
        let alfa = document.querySelectorAll('input[value="Alfa"]:checked').length;

        document.getElementById("Hadir").innerText = hadir;
        document.getElementById("Izin").innerText = izin;
        document.getElementById("Sakit").innerText = sakit;
        document.getElementById("Alfa").innerText = alfa;
    }

    let radio = document.querySelectorAll('input[type="radio"]');

    radio.forEach(function(r){
        r.addEventListener('change', hitungAbsensi);
    });

    hitungAbsensi();
}
const judul =
document.getElementById("judul");

if(judul){

    const text =
    "Sistem Informasi Presensi dan Nilai Siswa";

    judul.innerHTML = "";

    let i = 0;

    function ketik(){

        if(i < text.length){

            judul.innerHTML +=
            text.charAt(i);

            i++;

            setTimeout(ketik,60);
        }
    }

    ketik();
}
const counters =
document.querySelectorAll(".stats h3");

counters.forEach(counter=>{

    const target =
    parseInt(counter.innerText);

    let count = 0;

    const speed = target / 50;

    const update = ()=>{

        count += speed;

        if(count < target){

            counter.innerText =
            Math.floor(count) + "+";

            requestAnimationFrame(update);

        }else{

            counter.innerText =
            target + "+";

        }

    }

    update();

});
