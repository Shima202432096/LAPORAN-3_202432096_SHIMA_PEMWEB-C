
document.addEventListener('DOMContentLoaded', function() {
    const btnHitung = document.getElementById('btnHitung');
    const hasilDiv = document.getElementById('hasil');

    btnHitung.addEventListener('click', function() {
        // Ambil nilai
        const tugas = parseFloat(document.getElementById('tugas').value);
        const uts = parseFloat(document.getElementById('uts').value);
        const uas = parseFloat(document.getElementById('uas').value);

        if (isNaN(tugas) || isNaN(uts) || isNaN(uas)) {
            alert("Harap masukkan angka di semua kolom!");
            return;
        }

      
        const nilaiAkhir = (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
        
     
        let grade = 'E';
        if (nilaiAkhir >= 80) grade = 'A';
        else if (nilaiAkhir >= 70) grade = 'B';
        else if (nilaiAkhir >= 60) grade = 'C';
        else if (nilaiAkhir >= 50) grade = 'D';

       
        hasilDiv.style.display = 'block';
        hasilDiv.className = 'result-box grade-' + grade;
        hasilDiv.innerHTML = `<strong>Nilai Akhir: ${nilaiAkhir.toFixed(2)}</strong><br>Grade: ${grade}`;
        
        console.log("Nilai Akhir:", nilaiAkhir);
    });
});
