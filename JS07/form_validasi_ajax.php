<!DOCTYPE html>
<html>
<head>
    <title>Form Input dengan Validasi AJAX</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .error { 
            color: red; 
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <h1>Form Input dengan Validasi AJAX</h1>
    
    <form id="myForm" method="post" action="proses_validasi.php">
        <label for="nama">Nama: </label>
        <input type="text" id="nama" name="nama">
        <span id="nama-error" class="error"></span><br><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="email">
        <span id="email-error" class="error"></span><br><br>

        <input type="submit" value="Submit">
    </form>
    
    <div id="hasil" style="margin-top: 20px; border-top: 1px solid #ccc; padding-top: 10px;">
        </div>

    <script>
        $(document).ready(function() {
            $("#myForm").submit(function(event) {
                // Mencegah pengiriman form standar
                event.preventDefault(); 
                
                var nama = $("#nama").val().trim();
                var email = $("#email").val().trim();
                var valid = true;
                
                // Reset pesan error
                $(".error").text(""); 

                // 1. Validasi Nama (Client-Side)
                if (nama === "") {
                    $("#nama-error").text("Nama harus diisi.");
                    valid = false;
                }

                // 2. Validasi Email (Client-Side)
                if (email === "") {
                    $("#email-error").text("Email harus diisi.");
                    valid = false;
                } 
                
                // Jika lolos validasi client-side, kirim via AJAX (Implementasi Soal 7.3)
                if (valid) {
                    var formData = $("#myForm").serialize();

                    $.ajax({
                        url: "proses_validasi.php", // Target file PHP
                        type: "POST",
                        data: formData,
                        success: function(response) {
                            // Tampilkan hasil respons server ke div 'hasil'
                            $("#hasil").html("<h3>Hasil dari Server (AJAX):</h3>" + response);
                            // $("#myForm")[0].reset(); // Opsional: Bersihkan form
                        },
                        error: function() {
                            $("#hasil").html("<p class='error'>Terjadi kesalahan saat mengirim data ke server.</p>");
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>