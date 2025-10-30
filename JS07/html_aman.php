<?php
// Inisialisasi variabel
$output_input_status = "Data belum diproses.";
$output_email_status = "Data belum diproses.";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // SOAL 4.1: Sanitasi Input Biasa 
    if (isset($_POST['input'])) {
        $input = $_POST['input'];
        // KODE SANITASI UTAMA
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }

    // SOAL 4.2: Validasi Email 
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
        
        // KODE VALIDASI UTAMA
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $output_email_status = "Email: " . htmlspecialchars($email) . " adalah VALID.";
        } else {
            $output_email_status = "Email: " . htmlspecialchars($email) . " TIDAK VALID.";
        }
    }
}
?>

<!DOCTYPE html> 
<html>
<head><title>HTML Aman</title></head>
<body>
    <h2>Pengujian Keamanan Input</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label>Input Teks:</label><input type="text" name="input"><br><br>
        <label>Input Email:</label><input type="text" name="email"><br><br>
        <input type="submit" value="Proses Data">
    </form>
    <hr>
    <h3>Hasil:</h3>
    <p>Sanitasi Teks: **<?php echo $output_input_status; ?>**</p>
    <p>Validasi Email: **<?php echo $output_email_status; ?>**</p>
</body>
</html>